<?php
session_start();
require_once '../db.php';

// ---------------- 1. 切换状态 (Active / Disabled) ----------------
if (isset($_GET['action']) && $_GET['action'] == 'toggle' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT status FROM clients WHERE client_id = ?");
    $stmt->execute([$id]);
    $client = $stmt->fetch();
    
    if ($client) {
        $new_status = ($client['status'] == 'active') ? 'disabled' : 'active';
        $update = $pdo->prepare("UPDATE clients SET status = ? WHERE client_id = ?");
        $update->execute([$new_status, $id]);
        $_SESSION['msg'] = "状态已更新！";
    }
    header("Location: Client_Index.php");
    exit;
}

// ---------------- 2. AJAX 搜索与过滤逻辑 ----------------
$where_clauses = ["1=1"];
$params = [];

$filter_name = $_GET['client_name'] ?? '';
$filter_rating = $_GET['rating'] ?? '';
$filter_sort = $_GET['sort'] ?? 'DESC'; // 默认最新

// 防止 SQL 注入的排序设定
$sort_order = ($filter_sort === 'ASC') ? 'ASC' : 'DESC';

if ($filter_name !== '') {
    $where_clauses[] = "c.client_name LIKE ?";
    $params[] = "%" . $filter_name . "%";
}
if ($filter_rating !== '') {
    $where_clauses[] = "c.rating = ?";
    $params[] = $filter_rating;
}

$where_sql = implode(' AND ', $where_clauses);

// 获取 Clients 数据并连接 Events 表
$sql = "SELECT c.*, e.title as event_title, e.cover_image as event_image, e.short_description as event_desc 
        FROM clients c 
        LEFT JOIN events e ON c.event_id = e.event_id 
        WHERE $where_sql 
        ORDER BY c.created_at $sort_order";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$clients = $stmt->fetchAll();

// ⭐ AJAX 请求拦截：只输出表格 <tbody> 内容，然后立刻退出
if (isset($_GET['ajax']) && $_GET['ajax'] == 1) {
    if (empty($clients)) {
        echo '<tr><td colspan="7" class="text-center text-muted py-4">No clients found matching your criteria.</td></tr>';
    } else {
        foreach ($clients as $row) {
            $logo_html = $row['client_logo'] 
                ? '<img src="../Uploads/Client_Logo/'.htmlspecialchars($row['client_logo']).'" class="table-img" onclick="showLightbox(this.src)">' 
                : '<span class="text-muted small">No Logo</span>';
                
            $stars = str_repeat('★', $row['rating']) . str_repeat('☆', 5 - $row['rating']);
            $status_badge = $row['status'] == 'active' ? 'success' : 'secondary';
            $btn_class = $row['status'] == 'active' ? 'btn-danger' : 'btn-success';
            $btn_text = $row['status'] == 'active' ? 'Disable' : 'Enable';
            
            echo '<tr>
                <td>' . $logo_html . '</td>
                <td>' . htmlspecialchars($row['client_name']) . '</td>
                <td>
                    <button class="btn btn-sm btn-outline-info view-event-btn"
                        data-title="' . htmlspecialchars($row['event_title']) . '"
                        data-desc="' . htmlspecialchars($row['event_desc']) . '"
                        data-img="' . ($row['event_image'] ? '../Uploads/'.$row['event_image'] : '') . '">
                        ' . htmlspecialchars($row['event_title']) . ' <small>(View)</small>
                    </button>
                </td>
                <td class="text-warning fs-5">' . $stars . '</td>
                <td>' . date('Y-m-d', strtotime($row['created_at'])) . '</td>
                <td><span class="badge bg-' . $status_badge . '">' . ucfirst($row['status']) . '</span></td>
                <td>
                    <button class="btn btn-sm btn-info text-white view-client-btn"
                        data-name="' . htmlspecialchars($row['client_name']) . '"
                        data-address="' . htmlspecialchars($row['address']) . '"
                        data-review="' . htmlspecialchars($row['review']) . '"
                        data-rating="' . $row['rating'] . '"
                        data-logo="' . ($row['client_logo'] ? '../Uploads/Client_Logo/'.$row['client_logo'] : '') . '">
                        View
                    </button>
                    <button class="btn btn-sm btn-warning edit-btn"
                        data-id="' . $row['client_id'] . '"
                        data-event="' . $row['event_id'] . '"
                        data-name="' . htmlspecialchars($row['client_name']) . '"
                        data-address="' . htmlspecialchars($row['address']) . '"
                        data-review="' . htmlspecialchars($row['review']) . '"
                        data-rating="' . $row['rating'] . '"
                        data-status="' . $row['status'] . '"
                        data-logo="' . ($row['client_logo'] ? '../Uploads/Client_Logo/'.$row['client_logo'] : '') . '">
                        Edit
                    </button>
                    <a href="Client_Index.php?action=toggle&id=' . $row['client_id'] . '" class="btn btn-sm ' . $btn_class . '">' . $btn_text . '</a>
                </td>
            </tr>';
        }
    }
    exit;
}

// ---------------- 3. 正常页面渲染 ----------------
// 获取所有 active 的 Events 供 Dropdown Option 使用
$events_list = $pdo->query("SELECT event_id, title FROM events WHERE status = 'active' ORDER BY created_at DESC")->fetchAll();

include 'header.php';
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    .table-img { width: 50px; height: 50px; object-fit: contain; cursor: pointer; border-radius: 5px; background: #f8f9fa; border: 1px solid #ddd; }
    /* 纯 CSS 星星打分 UI */
    .star-rating { display: inline-flex; flex-direction: row-reverse; justify-content: flex-end; }
    .star-rating input[type="radio"] { display: none; }
    .star-rating label { font-size: 2rem; color: #ccc; cursor: pointer; transition: 0.2s; margin-right: 5px; }
    .star-rating label:hover,
    .star-rating label:hover ~ label,
    .star-rating input[type="radio"]:checked ~ label { color: #ffc107; }
</style>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Client Management</h2>
        <a href="dashboard.php">Home</a>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
            + Add New Client
        </button>
    </div>

    <?php if(isset($_SESSION['msg'])): ?>
        <div class="alert alert-success"><?= $_SESSION['msg']; unset($_SESSION['msg']); ?></div>
    <?php endif; ?>
    <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <!-- AJAX Search Bar (即时搜索 + 星级 + 排序) -->
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <form id="searchForm" class="row g-3 align-items-end" onsubmit="return false;"> <!-- 阻止默认提交 -->
                <div class="col-md-4">
                    <label class="fw-bold text-primary">Live Search Name</label>
                    <!-- 注意这里，移除了单独的 search 按钮，完全靠打字触发 -->
                    <input type="text" id="client_name" class="form-control" placeholder="Type letters to auto search...">
                </div>
                <div class="col-md-3">
                    <label class="fw-bold">Filter by Rating</label>
                    <select id="rating" class="form-select">
                        <option value="">All Ratings</option>
                        <option value="5">⭐⭐⭐⭐⭐ (5 Stars)</option>
                        <option value="4">⭐⭐⭐⭐ (4 Stars)</option>
                        <option value="3">⭐⭐⭐ (3 Stars)</option>
                        <option value="2">⭐⭐ (2 Stars)</option>
                        <option value="1">⭐ (1 Star)</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="fw-bold">Sort By</label>
                    <select id="sort" class="form-select">
                        <option value="DESC">Newest First</option>
                        <option value="ASC">Oldest First</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="button" id="resetBtn" class="btn btn-outline-secondary w-100">Reset</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Data Table -->
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>Logo</th>
                <th>Client Name</th>
                <th>Linked Event</th>
                <th>Rating</th>
                <th>Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="tableBody">
            <!-- 初始加载时循环输出 -->
            <?php foreach ($clients as $row): ?>
            <tr>
                <td>
                    <?php if($row['client_logo']): ?>
                        <img src="../Uploads/Client_Logo/<?= htmlspecialchars($row['client_logo']) ?>" class="table-img" onclick="showLightbox(this.src)">
                    <?php else: ?>
                        <span class="text-muted small">No Logo</span>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($row['client_name']) ?></td>
                <td>
                    <button class="btn btn-sm btn-outline-info view-event-btn"
                        data-title="<?= htmlspecialchars($row['event_title']) ?>"
                        data-desc="<?= htmlspecialchars($row['event_desc']) ?>"
                        data-img="<?= $row['event_image'] ? '../Uploads/'.$row['event_image'] : '' ?>">
                        <?= htmlspecialchars($row['event_title']) ?> <small>(View)</small>
                    </button>
                </td>
                <td class="text-warning fs-5">
                    <?= str_repeat('★', $row['rating']) ?><?= str_repeat('☆', 5 - $row['rating']) ?>
                </td>
                <td><?= date('Y-m-d', strtotime($row['created_at'])) ?></td>
                <td>
                    <span class="badge bg-<?= $row['status'] == 'active' ? 'success' : 'secondary' ?>">
                        <?= ucfirst($row['status']) ?>
                    </span>
                </td>
                <td>
                    <!-- View Client Details -->
                    <button class="btn btn-sm btn-info text-white view-client-btn"
                        data-name="<?= htmlspecialchars($row['client_name']) ?>"
                        data-address="<?= htmlspecialchars($row['address']) ?>"
                        data-review="<?= htmlspecialchars($row['review']) ?>"
                        data-rating="<?= $row['rating'] ?>"
                        data-logo="<?= $row['client_logo'] ? '../Uploads/Client_Logo/'.$row['client_logo'] : '' ?>">
                        View
                    </button>

                    <!-- Edit Client -->
                    <button class="btn btn-sm btn-warning edit-btn"
                        data-id="<?= $row['client_id'] ?>"
                        data-event="<?= $row['event_id'] ?>"
                        data-name="<?= htmlspecialchars($row['client_name']) ?>"
                        data-address="<?= htmlspecialchars($row['address']) ?>"
                        data-review="<?= htmlspecialchars($row['review']) ?>"
                        data-rating="<?= $row['rating'] ?>"
                        data-status="<?= $row['status'] ?>"
                        data-logo="<?= $row['client_logo'] ? '../Uploads/Client_Logo/'.$row['client_logo'] : '' ?>">
                        Edit
                    </button>

                    <!-- Toggle Status -->
                    <a href="Client_Index.php?action=toggle&id=<?= $row['client_id'] ?>" class="btn btn-sm <?= $row['status'] == 'active' ? 'btn-danger' : 'btn-success' ?>">
                        <?= $row['status'] == 'active' ? 'Disable' : 'Enable' ?>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if(empty($clients)): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">No clients found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- ================= 1. Create Client Modal ================= -->
<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="Client_Create.php" method="POST" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Client</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label>Linked Event</label>
                        <select name="event_id" class="form-select" required>
                            <option value="">Select an Event</option>
                            <?php foreach($events_list as $ev): ?>
                                <option value="<?= $ev['event_id'] ?>"><?= htmlspecialchars($ev['title']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label>Client Name</label>
                        <input type="text" name="client_name" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label>Client Logo (Optional)</label>
                        <input type="file" name="client_logo" class="form-control" accept="image/*" onchange="previewImage(this, 'createPreview')">
                        <img id="createPreview" class="img-fluid mt-2 rounded border" style="max-height: 100px; display:none; background:#f8f9fa;">
                    </div>
                    <div class="col-md-6">
                        <label>Address</label>
                        <input type="text" name="address" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="d-block">Rating (Stars)</label>
                        <div class="star-rating">
                            <input type="radio" id="star5" name="rating" value="5" checked><label for="star5">★</label>
                            <input type="radio" id="star4" name="rating" value="4"><label for="star4">★</label>
                            <input type="radio" id="star3" name="rating" value="3"><label for="star3">★</label>
                            <input type="radio" id="star2" name="rating" value="2"><label for="star2">★</label>
                            <input type="radio" id="star1" name="rating" value="1"><label for="star1">★</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <label>Review / Feedback</label>
                        <textarea name="review" class="form-control" rows="3"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save Client</button>
            </div>
        </form>
    </div>
</div>

<!-- ================= 2. Edit Client Modal ================= -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="Client_Edit.php" method="POST" enctype="multipart/form-data" class="modal-content">
            <input type="hidden" name="client_id" id="edit_id">
            <div class="modal-header">
                <h5 class="modal-title">Edit Client Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label>Linked Event</label>
                        <select name="event_id" id="edit_event" class="form-select" required>
                            <?php foreach($events_list as $ev): ?>
                                <option value="<?= $ev['event_id'] ?>"><?= htmlspecialchars($ev['title']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label>Client Name</label>
                        <input type="text" name="client_name" id="edit_name" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label>Client Logo (Leave blank to keep current)</label>
                        <input type="file" name="client_logo" class="form-control" accept="image/*" onchange="previewImage(this, 'editPreview')">
                        <img id="editPreview" class="img-fluid mt-2 rounded border" style="max-height: 100px; display:block; background:#f8f9fa;">
                    </div>
                    <div class="col-md-6">
                        <label>Address</label>
                        <input type="text" name="address" id="edit_address" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="d-block">Rating (Stars)</label>
                        <div class="star-rating">
                            <input type="radio" id="estar5" name="rating" value="5"><label for="estar5">★</label>
                            <input type="radio" id="estar4" name="rating" value="4"><label for="estar4">★</label>
                            <input type="radio" id="estar3" name="rating" value="3"><label for="estar3">★</label>
                            <input type="radio" id="estar2" name="rating" value="2"><label for="estar2">★</label>
                            <input type="radio" id="estar1" name="rating" value="1"><label for="estar1">★</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <label>Review / Feedback</label>
                        <textarea name="review" id="edit_review" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="col-md-6">
                        <label>Status</label>
                        <select name="status" id="edit_status" class="form-select">
                            <option value="active">Active</option>
                            <option value="disabled">Disabled</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-warning">Update Client</button>
            </div>
        </form>
    </div>
</div>

<!-- ================= 3. View Client Details Modal ================= -->
<div class="modal fade" id="viewClientModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Client Information</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="view_client_logo" src="" class="img-fluid mb-3 rounded border" style="max-height:120px; display:none; background:#f8f9fa;">
                <h4 id="view_client_name" class="fw-bold"></h4>
                <p class="text-muted mb-2"><i class="bi bi-geo-alt"></i> <span id="view_client_address"></span></p>
                <div id="view_client_rating" class="text-warning fs-3 mb-3"></div>
                <div class="bg-light p-3 rounded text-start">
                    <strong>Review:</strong><br>
                    <span id="view_client_review"></span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ================= 4. View Event Details Modal ================= -->
<div class="modal fade" id="viewEventModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Associated Event</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <img id="view_ev_img" src="" class="img-fluid rounded mb-3 w-100" style="object-fit:cover; display:none;">
                <h4 id="view_ev_title" class="fw-bold"></h4>
                <p id="view_ev_desc" class="text-secondary mt-2"></p>
            </div>
        </div>
    </div>
</div>

<!-- ================= 5. Lightbox Modal ================= -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-body text-center position-relative">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal"></button>
                <img id="lightboxImg" src="" class="img-fluid rounded bg-light" style="max-height: 80vh;">
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // 图片预览功能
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

    // Lightbox 功能
    function showLightbox(src) {
        document.getElementById('lightboxImg').src = src;
        new bootstrap.Modal(document.getElementById('imageModal')).show();
    }

    document.addEventListener("DOMContentLoaded", function() {
        const tableBody = document.getElementById('tableBody');
        const resetBtn = document.getElementById('resetBtn');

        // 执行 AJAX 搜索
        function fetchResults() {
            const clientName = document.getElementById('client_name').value;
            const rating = document.getElementById('rating').value;
            const sort = document.getElementById('sort').value;

            fetch(`Client_Index.php?ajax=1&client_name=${encodeURIComponent(clientName)}&rating=${rating}&sort=${sort}`)
                .then(response => response.text())
                .then(html => {
                    tableBody.innerHTML = html;
                })
                .catch(err => console.error('AJAX Error:', err));
        }

        // ⭐ 监听打字瞬间 (input) 和下拉菜单变更 (change)
        // input 事件代表：只要用户输入一个字母，或者删除一个字母，都会立刻触发搜索！
        document.getElementById('client_name').addEventListener('input', fetchResults);
        document.getElementById('rating').addEventListener('change', fetchResults);
        document.getElementById('sort').addEventListener('change', fetchResults);

        // 重置按钮：清空数值并自动搜索一次
        resetBtn.addEventListener('click', function() {
            document.getElementById('client_name').value = '';
            document.getElementById('rating').value = '';
            document.getElementById('sort').value = 'DESC'; // 默认回最新
            fetchResults();
        });

        // ⭐ 事件委托 (由于 AJAX 会重写 tbody 内容，必须绑定在 tbody 上)
        tableBody.addEventListener('click', function(e) {
            
            // 1. Edit 按钮点击
            if (e.target.closest('.edit-btn')) {
                let btn = e.target.closest('.edit-btn');
                document.getElementById('edit_id').value = btn.getAttribute('data-id');
                document.getElementById('edit_event').value = btn.getAttribute('data-event');
                document.getElementById('edit_name').value = btn.getAttribute('data-name');
                document.getElementById('edit_address').value = btn.getAttribute('data-address');
                document.getElementById('edit_review').value = btn.getAttribute('data-review');
                document.getElementById('edit_status').value = btn.getAttribute('data-status');
                
                let rating = btn.getAttribute('data-rating');
                if(rating) document.getElementById('estar' + rating).checked = true;

                let logo = btn.getAttribute('data-logo');
                let preview = document.getElementById('editPreview');
                if(logo) { preview.src = logo; preview.style.display = 'block'; } 
                else { preview.style.display = 'none'; }
                
                new bootstrap.Modal(document.getElementById('editModal')).show();
            }

            // 2. View Client 按钮点击
            if (e.target.closest('.view-client-btn')) {
                let btn = e.target.closest('.view-client-btn');
                document.getElementById('view_client_name').textContent = btn.getAttribute('data-name');
                document.getElementById('view_client_address').textContent = btn.getAttribute('data-address') || 'N/A';
                document.getElementById('view_client_review').textContent = btn.getAttribute('data-review') || 'No review provided.';
                
                let rating = parseInt(btn.getAttribute('data-rating')) || 5;
                document.getElementById('view_client_rating').textContent = '★'.repeat(rating) + '☆'.repeat(5 - rating);

                let logo = btn.getAttribute('data-logo');
                let logoImg = document.getElementById('view_client_logo');
                if(logo) { logoImg.src = logo; logoImg.style.display = 'inline-block'; } 
                else { logoImg.style.display = 'none'; }

                new bootstrap.Modal(document.getElementById('viewClientModal')).show();
            }

            // 3. View Event 按钮点击
            if (e.target.closest('.view-event-btn')) {
                let btn = e.target.closest('.view-event-btn');
                document.getElementById('view_ev_title').textContent = btn.getAttribute('data-title');
                document.getElementById('view_ev_desc').textContent = btn.getAttribute('data-desc') || 'No description available.';
                
                let img = btn.getAttribute('data-img');
                let evImg = document.getElementById('view_ev_img');
                if(img) { evImg.src = img; evImg.style.display = 'block'; } 
                else { evImg.style.display = 'none'; }

                new bootstrap.Modal(document.getElementById('viewEventModal')).show();
            }
        });
    });
</script>

<?php include 'footer.php'; ?>