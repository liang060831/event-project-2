<?php
session_start();
require_once '../db.php';

// ---------------- 1. 切换状态 (Active / Disabled) ----------------
if (isset($_GET['action']) && $_GET['action'] == 'toggle' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT status FROM contacts WHERE contact_id = ?");
    $stmt->execute([$id]);
    $contact = $stmt->fetch();
    
    if ($contact) {
        $new_status = ($contact['status'] == 'active') ? 'disabled' : 'active';
        $update = $pdo->prepare("UPDATE contacts SET status = ? WHERE contact_id = ?");
        $update->execute([$new_status, $id]);
        $_SESSION['msg'] = "状态已更新！";
    }
    header("Location: Contact_Index.php");
    exit;
}

// ---------------- 2. AJAX 搜索与过滤逻辑 ----------------
$where_clauses = ["1=1"];
$params = [];

$filter_search = $_GET['search'] ?? '';
$filter_user = $_GET['user_id'] ?? '';
$filter_status = $_GET['status'] ?? '';

if ($filter_search !== '') {
    $where_clauses[] = "(c.platform_name LIKE ? OR c.link_url LIKE ?)";
    $params[] = "%" . $filter_search . "%";
    $params[] = "%" . $filter_search . "%";
}
if ($filter_user !== '') {
    $where_clauses[] = "c.user_id = ?";
    $params[] = $filter_user;
}
if ($filter_status !== '') {
    $where_clauses[] = "c.status = ?";
    $params[] = $filter_status;
}

$where_sql = implode(' AND ', $where_clauses);

// 获取 Contacts 并关联 Users 表获取 Gmail
$sql = "SELECT c.*, u.gmail 
        FROM contacts c 
        LEFT JOIN users u ON c.user_id = u.user_id 
        WHERE $where_sql 
        ORDER BY c.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$contacts = $stmt->fetchAll();

// ⭐ AJAX 拦截：只输出 tbody 内容
if (isset($_GET['ajax']) && $_GET['ajax'] == 1) {
    if (empty($contacts)) {
        echo '<tr><td colspan="6" class="text-center text-muted py-4">No contact info found.</td></tr>';
    } else {
        foreach ($contacts as $row) {
            $icon_html = $row['icon_image'] 
                ? '<img src="../Uploads/Contact_Icon/'.htmlspecialchars($row['icon_image']).'" class="table-img" onclick="showLightbox(this.src)">' 
                : '<span class="text-muted small">No Icon</span>';
                
            $status_badge = $row['status'] == 'active' ? 'success' : 'secondary';
            $btn_class = $row['status'] == 'active' ? 'btn-danger' : 'btn-success';
            $btn_text = $row['status'] == 'active' ? 'Disable' : 'Enable';
            
            // 截断过长的 URL/Address
            $short_link = mb_strimwidth($row['link_url'], 0, 40, '...');
            
            echo '<tr>
                <td>' . $icon_html . '</td>
                <td class="fw-bold">' . htmlspecialchars($row['platform_name']) . '</td>
                <td><span class="badge bg-dark">' . htmlspecialchars($row['gmail'] ?? 'Unknown User') . '</span></td>
                <td class="text-break" style="max-width: 200px;">' . htmlspecialchars($short_link) . '</td>
                <td><span class="badge bg-' . $status_badge . '">' . ucfirst($row['status']) . '</span></td>
                <td>
                    <button class="btn btn-sm btn-info text-white view-btn"
                        data-platform="' . htmlspecialchars($row['platform_name']) . '"
                        data-link="' . htmlspecialchars($row['link_url']) . '"
                        data-gmail="' . htmlspecialchars($row['gmail']) . '"
                        data-icon="' . ($row['icon_image'] ? '../Uploads/Contact_Icon/'.$row['icon_image'] : '') . '">
                        View
                    </button>
                    <button class="btn btn-sm btn-warning edit-btn"
                        data-id="' . $row['contact_id'] . '"
                        data-userid="' . $row['user_id'] . '"
                        data-platform="' . htmlspecialchars($row['platform_name']) . '"
                        data-link="' . htmlspecialchars($row['link_url']) . '"
                        data-status="' . $row['status'] . '"
                        data-icon="' . ($row['icon_image'] ? '../Uploads/Contact_Icon/'.$row['icon_image'] : '') . '">
                        Edit
                    </button>
                    <a href="Contact_Index.php?action=toggle&id=' . $row['contact_id'] . '" class="btn btn-sm ' . $btn_class . '">' . $btn_text . '</a>
                </td>
            </tr>';
        }
    }
    exit;
}

// ---------------- 3. 正常页面渲染 ----------------
// 获取所有 User 供添加时选择
$users_list = $pdo->query("SELECT user_id, gmail FROM users ORDER BY created_at DESC")->fetchAll();

include 'header.php';
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    .table-img { width: 45px; height: 45px; object-fit: contain; cursor: pointer; border-radius: 8px; background: #f8f9fa; border: 1px solid #eaeaea; padding: 3px; }
    .form-text { font-size: 0.85rem; color: #6c757d; }
</style>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Contact Info & Links</h2>
        <a href="dashboard.php">Home</a>
        <button type="button" class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#createModal">
            + Add Contact / Link
        </button>
    </div>

    <?php if(isset($_SESSION['msg'])): ?>
        <div class="alert alert-success"><?= $_SESSION['msg']; unset($_SESSION['msg']); ?></div>
    <?php endif; ?>

    <!-- AJAX Search Bar -->
    <div class="card mb-4 shadow-sm border-0">
        <div class="card-body bg-light rounded">
            <form id="searchForm" class="row g-3 align-items-end" onsubmit="return false;">
                <div class="col-md-4">
                    <label class="fw-bold text-primary">Live Search (Platform/Link)</label>
                    <input type="text" id="search_query" class="form-control" placeholder="Type WhatsApp, Map, Address...">
                </div>
                <div class="col-md-3">
                    <label class="fw-bold">Filter by User</label>
                    <select id="user_id" class="form-select">
                        <option value="">All Users</option>
                        <?php foreach($users_list as $u): ?>
                            <option value="<?= $u['user_id'] ?>"><?= htmlspecialchars($u['gmail']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="fw-bold">Status</label>
                    <select id="status" class="form-select">
                        <option value="">All</option>
                        <option value="active">Active</option>
                        <option value="disabled">Disabled</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="button" id="resetBtn" class="btn btn-outline-secondary w-100">Reset</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Data Table -->
    <div class="table-responsive">
        <table class="table table-hover align-middle bg-white shadow-sm rounded">
            <thead class="table-dark">
                <tr>
                    <th>Icon</th>
                    <th>Platform</th>
                    <th>Linked User (Gmail)</th>
                    <th>Value / URL / Address</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                <!-- 初次加载数据，后续由 AJAX 接管 -->
                <?php foreach ($contacts as $row): 
                    $short_link = mb_strimwidth($row['link_url'], 0, 40, '...');
                ?>
                <tr>
                    <td>
                        <?php if($row['icon_image']): ?>
                            <img src="../Uploads/Contact_Icon/<?= htmlspecialchars($row['icon_image']) ?>" class="table-img" onclick="showLightbox(this.src)">
                        <?php else: ?>
                            <span class="text-muted small">No Icon</span>
                        <?php endif; ?>
                    </td>
                    <td class="fw-bold"><?= htmlspecialchars($row['platform_name']) ?></td>
                    <td><span class="badge bg-dark"><?= htmlspecialchars($row['gmail'] ?? 'Unknown User') ?></span></td>
                    <td class="text-break" style="max-width: 200px;"><?= htmlspecialchars($short_link) ?></td>
                    <td>
                        <span class="badge bg-<?= $row['status'] == 'active' ? 'success' : 'secondary' ?>">
                            <?= ucfirst($row['status']) ?>
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-info text-white view-btn"
                            data-platform="<?= htmlspecialchars($row['platform_name']) ?>"
                            data-link="<?= htmlspecialchars($row['link_url']) ?>"
                            data-gmail="<?= htmlspecialchars($row['gmail'] ?? '') ?>"
                            data-icon="<?= $row['icon_image'] ? '../Uploads/Contact_Icon/'.$row['icon_image'] : '' ?>">
                            View
                        </button>
                        <button class="btn btn-sm btn-warning edit-btn"
                            data-id="<?= $row['contact_id'] ?>"
                            data-userid="<?= $row['user_id'] ?>"
                            data-platform="<?= htmlspecialchars($row['platform_name']) ?>"
                            data-link="<?= htmlspecialchars($row['link_url']) ?>"
                            data-status="<?= $row['status'] ?>"
                            data-icon="<?= $row['icon_image'] ? '../Uploads/Contact_Icon/'.$row['icon_image'] : '' ?>">
                            Edit
                        </button>
                        <a href="Contact_Index.php?action=toggle&id=<?= $row['contact_id'] ?>" class="btn btn-sm <?= $row['status'] == 'active' ? 'btn-danger' : 'btn-success' ?>">
                            <?= $row['status'] == 'active' ? 'Disable' : 'Enable' ?>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ================= 1. Create Modal ================= -->
<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="Contact_Create.php" method="POST" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold">Add Contact or Link</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="fw-bold">Link to User</label>
                        <select name="user_id" class="form-select" required>
                            <option value="">Select Account (Gmail)</option>
                            <?php foreach($users_list as $u): ?>
                                <option value="<?= $u['user_id'] ?>"><?= htmlspecialchars($u['gmail']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="fw-bold">Platform / Type</label>
                        <!-- 可以自己打字，也可以用来提示常见选项 -->
                        <input type="text" name="platform_name" class="form-control" placeholder="e.g., Facebook, WhatsApp, Office Address" list="platformsList" required>
                        <datalist id="platformsList">
                            <option value="WhatsApp">
                            <option value="Facebook">
                            <option value="Instagram">
                            <option value="Google Maps">
                            <option value="Waze">
                            <option value="Physical Address">
                        </datalist>
                    </div>
                    <div class="col-12">
                        <label class="fw-bold">Value / Link / Address</label>
                        <!-- 使用 Textarea，方便放长的 iframe 或者是多行地址 -->
                        <textarea name="link_url" class="form-control" rows="3" placeholder="Enter Phone Number, URL, Map iframe code, or Full Address..." required></textarea>
                        <div class="form-text">For WhatsApp: Enter number (e.g. 60123456789). For Waze/Maps: Paste the link or iframe.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="fw-bold">Icon Image (Optional)</label>
                        <input type="file" name="icon_image" class="form-control" accept="image/*" onchange="previewImage(this, 'createPreview')">
                        <img id="createPreview" class="img-fluid mt-2 rounded border" style="max-height: 80px; display:none; background:#fff; padding:5px;">
                    </div>
                    <div class="col-md-6">
                        <label class="fw-bold">Status</label>
                        <select name="status" class="form-select">
                            <option value="active">Active</option>
                            <option value="disabled">Disabled</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save Data</button>
            </div>
        </form>
    </div>
</div>

<!-- ================= 2. Edit Modal ================= -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="Contact_Edit.php" method="POST" enctype="multipart/form-data" class="modal-content">
            <input type="hidden" name="contact_id" id="edit_id">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold">Edit Contact</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="fw-bold">Link to User</label>
                        <select name="user_id" id="edit_userid" class="form-select" required>
                            <?php foreach($users_list as $u): ?>
                                <option value="<?= $u['user_id'] ?>"><?= htmlspecialchars($u['gmail']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="fw-bold">Platform / Type</label>
                        <input type="text" name="platform_name" id="edit_platform" class="form-control" list="platformsList" required>
                    </div>
                    <div class="col-12">
                        <label class="fw-bold">Value / Link / Address</label>
                        <textarea name="link_url" id="edit_link" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="fw-bold">Update Icon (Leave blank to keep)</label>
                        <input type="file" name="icon_image" class="form-control" accept="image/*" onchange="previewImage(this, 'editPreview')">
                        <img id="editPreview" class="img-fluid mt-2 rounded border" style="max-height: 80px; display:block; background:#fff; padding:5px;">
                    </div>
                    <div class="col-md-6">
                        <label class="fw-bold">Status</label>
                        <select name="status" id="edit_status" class="form-select">
                            <option value="active">Active</option>
                            <option value="disabled">Disabled</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-warning">Update Data</button>
            </div>
        </form>
    </div>
</div>

<!-- ================= 3. View Full Details Modal ================= -->
<div class="modal fade" id="viewModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Full Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="view_icon" src="" class="img-fluid mb-3 rounded" style="max-height:100px; display:none;">
                <h4 id="view_platform" class="fw-bold text-primary"></h4>
                <p class="text-muted mb-2">User: <span id="view_gmail" class="badge bg-dark"></span></p>
                <hr>
                <div class="bg-light p-3 rounded text-start" style="word-wrap: break-word;">
                    <strong>Value / URL / Address:</strong><br><br>
                    <span id="view_link" style="white-space: pre-wrap;"></span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ================= 4. Lightbox ================= -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-body text-center position-relative">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal"></button>
                <img id="lightboxImg" src="" class="img-fluid rounded bg-white p-3" style="max-height: 50vh;">
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function previewImage(input, previewId) {
        var preview = document.getElementById(previewId);
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function showLightbox(src) {
        document.getElementById('lightboxImg').src = src;
        new bootstrap.Modal(document.getElementById('imageModal')).show();
    }

    document.addEventListener("DOMContentLoaded", function() {
        const tableBody = document.getElementById('tableBody');
        const resetBtn = document.getElementById('resetBtn');

        // 发送 AJAX 请求更新表格
        function fetchResults() {
            const searchQ = document.getElementById('search_query').value;
            const userId = document.getElementById('user_id').value;
            const status = document.getElementById('status').value;

            fetch(`Contact_Index.php?ajax=1&search=${encodeURIComponent(searchQ)}&user_id=${userId}&status=${status}`)
                .then(res => res.text())
                .then(html => { tableBody.innerHTML = html; })
                .catch(err => console.error(err));
        }

        // 打字瞬间触发搜索
        document.getElementById('search_query').addEventListener('input', fetchResults);
        document.getElementById('user_id').addEventListener('change', fetchResults);
        document.getElementById('status').addEventListener('change', fetchResults);

        resetBtn.addEventListener('click', function() {
            document.getElementById('search_query').value = '';
            document.getElementById('user_id').value = '';
            document.getElementById('status').value = '';
            fetchResults();
        });

        // ⭐ 事件委托 (由于 AJAX 会重写 tbody 内容)
        tableBody.addEventListener('click', function(e) {
            // Edit 按钮
            if (e.target.closest('.edit-btn')) {
                let btn = e.target.closest('.edit-btn');
                document.getElementById('edit_id').value = btn.getAttribute('data-id');
                document.getElementById('edit_userid').value = btn.getAttribute('data-userid');
                document.getElementById('edit_platform').value = btn.getAttribute('data-platform');
                document.getElementById('edit_link').value = btn.getAttribute('data-link');
                document.getElementById('edit_status').value = btn.getAttribute('data-status');
                
                let icon = btn.getAttribute('data-icon');
                let preview = document.getElementById('editPreview');
                if(icon) { preview.src = icon; preview.style.display = 'block'; } 
                else { preview.style.display = 'none'; }
                
                new bootstrap.Modal(document.getElementById('editModal')).show();
            }

            // View 按钮
            if (e.target.closest('.view-btn')) {
                let btn = e.target.closest('.view-btn');
                document.getElementById('view_platform').textContent = btn.getAttribute('data-platform');
                document.getElementById('view_gmail').textContent = btn.getAttribute('data-gmail');
                document.getElementById('view_link').textContent = btn.getAttribute('data-link');
                
                let icon = btn.getAttribute('data-icon');
                let iconImg = document.getElementById('view_icon');
                if(icon) { iconImg.src = icon; iconImg.style.display = 'inline-block'; } 
                else { iconImg.style.display = 'none'; }

                new bootstrap.Modal(document.getElementById('viewModal')).show();
            }
        });
    });
</script>

<?php include 'footer.php'; ?>