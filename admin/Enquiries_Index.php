<?php
session_start();
require_once '../db.php';

// 注意：这里假设你登录时有把 user_id 存在 session 里，比如 $_SESSION['user_id'] = 1;
// 如果没有，请确保登录系统有设置这个 session，不然不知道是谁已读的！
$current_user_id = $_SESSION['user_id'] ?? 1; // 临时预设 1 避免报错

// =========================================================================
// ⭐ AJAX 搜索与过滤逻辑
// =========================================================================
$where_clauses = ["1=1"];
$params = [];

$filter_name = $_GET['search_name'] ?? '';
$filter_status = $_GET['status'] ?? '';

if ($filter_name !== '') {
    $where_clauses[] = "(eq.customer_name LIKE ? OR eq.customer_phone LIKE ?)";
    $params[] = "%" . $filter_name . "%";
    $params[] = "%" . $filter_name . "%";
}
if ($filter_status !== '') {
    $where_clauses[] = "eq.status = ?";
    $params[] = $filter_status;
}

$where_sql = implode(' AND ', $where_clauses);

// 获取 Enquiries 数据，并连接 users 表来看是谁已读的，连接 events 表看关联了哪个活动
$sql = "SELECT eq.*, u.gmail as read_by_email, ev.title as event_title 
        FROM enquiries eq 
        LEFT JOIN users u ON eq.read_by = u.user_id 
        LEFT JOIN events ev ON eq.event_id = ev.event_id 
        WHERE $where_sql 
        ORDER BY eq.status ASC, eq.created_at DESC"; // 未读的排在最前面，然后按时间最新排
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$enquiries = $stmt->fetchAll();

// ⭐ AJAX 拦截：只输出 tbody 内容，然后立刻退出
if (isset($_GET['ajax']) && $_GET['ajax'] == 1) {
    if (empty($enquiries)) {
        echo '<tr><td colspan="7" class="text-center text-muted py-4">No enquiries found.</td></tr>';
    } else {
        foreach ($enquiries as $row) {
            // WhatsApp 智能链接转换
            $raw_phone = $row['customer_phone'];
            $num = preg_replace('/[^0-9]/', '', $raw_phone);
            if (strpos($num, '0') === 0) { $num = '6' . $num; }
            $wa_link = "https://wa.me/" . $num;
            
            // 状态徽章与高亮
            $is_unread = ($row['status'] == 'unread');
            $row_class = $is_unread ? 'table-warning fw-bold' : ''; // 未读的数据整行会有浅黄色背景并且加粗
            $status_badge = $is_unread ? '<span class="badge bg-danger pulse-badge">New / Unread</span>' : '<span class="badge bg-secondary">Read</span>';
            
            $read_info = $is_unread ? '-' : '<small class="text-muted">By: '.htmlspecialchars($row['read_by_email']).'</small>';
            
            // 限制字数预览 Message
            $short_msg = mb_strimwidth($row['message'], 0, 30, '...');

            echo '<tr class="'.$row_class.'">
                <td>' . date('Y-m-d H:i', strtotime($row['created_at'])) . '</td>
                <td>' . htmlspecialchars($row['customer_name']) . '</td>
                <td>
                    <div class="d-flex align-items-center">
                        <span class="me-2">' . htmlspecialchars($raw_phone) . '</span>
                        <a href="'.$wa_link.'" target="_blank" class="btn btn-sm btn-success rounded-circle" title="WhatsApp Chat" style="width:28px; height:28px; padding:0; display:flex; align-items:center; justify-content:center;">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                    </div>
                </td>
                <td>' . htmlspecialchars($row['customer_email']) . '</td>
                <td>' . htmlspecialchars($short_msg) . '</td>
                <td>' . $status_badge . '<br>' . $read_info . '</td>
                <td>
                    <button class="btn btn-sm btn-primary view-btn"
                        data-id="' . $row['enquiry_id'] . '"
                        data-name="' . htmlspecialchars($row['customer_name']) . '"
                        data-phone="' . htmlspecialchars($row['customer_phone']) . '"
                        data-email="' . htmlspecialchars($row['customer_email']) . '"
                        data-msg="' . htmlspecialchars($row['message']) . '"
                        data-event="' . htmlspecialchars($row['event_title'] ?? 'None') . '"
                        data-date="' . $row['created_at'] . '"
                        data-status="' . $row['status'] . '">
                        View Details
                    </button>
                </td>
            </tr>';
        }
    }
    exit;
}

// ---------------- 正常页面渲染 ----------------
include 'header.php';
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- 引入 Bootstrap Icons (给 WhatsApp icon 用) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<style>
    /* 未读消息闪烁提示点 */
    @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7); }
        70% { box-shadow: 0 0 0 10px rgba(220, 53, 69, 0); }
        100% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0); }
    }
    .pulse-badge {
        animation: pulse 2s infinite;
    }
</style>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Customer Enquiries / Leads</h2>
        <a href="dashboard.php" class="btn btn-outline-dark">Back to Dashboard</a>
    </div>

    <?php if(isset($_SESSION['msg'])): ?>
        <div class="alert alert-success"><?= $_SESSION['msg']; unset($_SESSION['msg']); ?></div>
    <?php endif; ?>

    <!-- AJAX Search Bar -->
    <div class="card mb-4 shadow-sm border-0">
        <div class="card-body bg-light rounded">
            <form id="searchForm" class="row g-3 align-items-end" onsubmit="return false;">
                <div class="col-md-5">
                    <label class="fw-bold text-primary">Search Name / Phone</label>
                    <input type="text" id="search_name" class="form-control" placeholder="Start typing to search...">
                </div>
                <div class="col-md-4">
                    <label class="fw-bold">Status Filter</label>
                    <select id="status" class="form-select">
                        <option value="">All (Unread First)</option>
                        <option value="unread">Unread Only</option>
                        <option value="read">Read Only</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="button" id="resetBtn" class="btn btn-outline-secondary w-100">Reset Filters</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Data Table -->
    <div class="table-responsive">
        <table class="table table-hover align-middle bg-white shadow-sm rounded">
            <thead class="table-dark">
                <tr>
                    <th>Date</th>
                    <th>Customer Name</th>
                    <th>Contact Phone</th>
                    <th>Email</th>
                    <th>Message Preview</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                <!-- AJAX 资料注入点 -->
            </tbody>
        </table>
    </div>
</div>

<!-- ================= View & Edit Modal ================= -->
<div class="modal fade" id="viewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold">Enquiry Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted fw-bold">Received At:</div>
                    <div class="col-sm-8" id="view_date"></div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted fw-bold">Customer Name:</div>
                    <div class="col-sm-8 fw-bold fs-5" id="view_name"></div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted fw-bold">Phone / WhatsApp:</div>
                    <div class="col-sm-8">
                        <span id="view_phone"></span>
                        <a href="#" id="view_wa_link" target="_blank" class="btn btn-sm btn-success ms-3"><i class="bi bi-whatsapp"></i> Chat Now</a>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted fw-bold">Email:</div>
                    <div class="col-sm-8"><a href="#" id="view_email_link"><span id="view_email"></span></a></div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted fw-bold">Interested Event:</div>
                    <div class="col-sm-8"><span class="badge bg-info text-dark" id="view_event"></span></div>
                </div>
                <hr>
                <div class="mb-2 text-muted fw-bold">Full Message:</div>
                <div class="bg-light p-3 rounded border" style="white-space: pre-wrap; min-height: 100px;" id="view_msg"></div>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <!-- 这里是关键：将状态标记为已读的表单 -->
                <form action="Enquiries_Edit.php" method="POST" id="markReadForm">
                    <input type="hidden" name="enquiry_id" id="edit_id">
                    <button type="submit" class="btn btn-warning fw-bold" id="markReadBtn">
                        <i class="bi bi-check2-all"></i> Mark as Read
                    </button>
                </form>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const tableBody = document.getElementById('tableBody');
        
        function fetchResults() {
            const searchName = document.getElementById('search_name').value;
            const status = document.getElementById('status').value;

            fetch(`Enquiries_Index.php?ajax=1&search_name=${encodeURIComponent(searchName)}&status=${status}`)
                .then(res => res.text())
                .then(html => { tableBody.innerHTML = html; })
                .catch(err => console.error(err));
        }

        // 初始加载
        fetchResults();

        // 监听打字与下拉选择
        document.getElementById('search_name').addEventListener('input', fetchResults);
        document.getElementById('status').addEventListener('change', fetchResults);

        document.getElementById('resetBtn').addEventListener('click', function() {
            document.getElementById('search_name').value = '';
            document.getElementById('status').value = '';
            fetchResults();
        });

        // ⭐ 事件委托监听 View 按钮
        tableBody.addEventListener('click', function(e) {
            if (e.target.closest('.view-btn')) {
                let btn = e.target.closest('.view-btn');
                
                let phone = btn.getAttribute('data-phone');
                let num = phone.replace(/\D/g, '');
                if (num.startsWith('0')) { num = '6' + num; }
                
                document.getElementById('edit_id').value = btn.getAttribute('data-id');
                document.getElementById('view_name').textContent = btn.getAttribute('data-name');
                document.getElementById('view_phone').textContent = phone;
                document.getElementById('view_wa_link').href = "https://wa.me/" + num;
                document.getElementById('view_email').textContent = btn.getAttribute('data-email');
                document.getElementById('view_email_link').href = "mailto:" + btn.getAttribute('data-email');
                document.getElementById('view_msg').textContent = btn.getAttribute('data-msg');
                document.getElementById('view_event').textContent = btn.getAttribute('data-event');
                document.getElementById('view_date').textContent = btn.getAttribute('data-date');

                // 如果已经是 read 状态，隐藏 "Mark as Read" 按钮
                let status = btn.getAttribute('data-status');
                if (status === 'read') {
                    document.getElementById('markReadBtn').style.display = 'none';
                } else {
                    document.getElementById('markReadBtn').style.display = 'inline-block';
                }

                new bootstrap.Modal(document.getElementById('viewModal')).show();
            }
        });
    });
</script>

<?php include 'footer.php'; ?>