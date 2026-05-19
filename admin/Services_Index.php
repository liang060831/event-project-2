<?php
session_start();
require_once '../db.php';

// ---------------- 切换状态 (Active / Disabled) ----------------
if (isset($_GET['action']) && $_GET['action'] == 'toggle' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT status FROM services WHERE service_id = ?");
    $stmt->execute([$id]);
    $service = $stmt->fetch();
    
    if ($service) {
        $new_status = ($service['status'] == 'active') ? 'disabled' : 'active';
        $update = $pdo->prepare("UPDATE services SET status = ? WHERE service_id = ?");
        $update->execute([$new_status, $id]);
        $_SESSION['msg'] = "状态已更新！";
    }
    header("Location: Services_Index.php");
    exit;
}

// ---------------- 搜索过滤逻辑 (供首次加载和 AJAX 共同使用) ----------------
$where_clauses = ["1=1"];
$params = [];

$filter_category = $_GET['category_id'] ?? '';
$filter_status = $_GET['status'] ?? '';

if ($filter_category !== '') {
    $where_clauses[] = "s.category_id = ?";
    $params[] = $filter_category;
}
if ($filter_status !== '') {
    $where_clauses[] = "s.status = ?";
    $params[] = $filter_status;
}

$where_sql = implode(' AND ', $where_clauses);

// 获取服务列表
$sql = "SELECT s.*, c.category_name 
        FROM services s 
        LEFT JOIN categories c ON s.category_id = c.category_id 
        WHERE $where_sql 
        ORDER BY s.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$services = $stmt->fetchAll();

// =========================================================================
// ⭐ 核心逻辑：如果是 AJAX 请求，只输出表格内容，然后立刻退出！
// =========================================================================
if (isset($_GET['ajax']) && $_GET['ajax'] == 1) {
    if (empty($services)) {
        echo '<tr><td colspan="5" class="text-center">No services found.</td></tr>';
    } else {
        foreach ($services as $row) {
            $cover_html = $row['cover_image'] 
                ? '<img src="../Uploads/'.htmlspecialchars($row['cover_image']).'" class="table-img" onclick="showLightbox(this.src)">' 
                : '<span class="text-muted">No Image</span>';
            
            $status_badge = $row['status'] == 'active' ? 'success' : 'secondary';
            $btn_class = $row['status'] == 'active' ? 'btn-danger' : 'btn-success';
            $btn_text = $row['status'] == 'active' ? 'Disable' : 'Enable';
            
            echo '<tr>
                    <td>' . htmlspecialchars($row['title']) . '</td>
                    <td>' . htmlspecialchars($row['category_name']) . '</td>
                    <td>' . $cover_html . '</td>
                    <td>
                        <span class="badge bg-' . $status_badge . '">' . ucfirst($row['status']) . '</span>
                    </td>
                    <td>
                        <a href="Services_Edit.php?id=' . $row['service_id'] . '" class="btn btn-sm btn-warning">Edit</a>
                        <a href="Services_Index.php?action=toggle&id=' . $row['service_id'] . '" class="btn btn-sm ' . $btn_class . '">' . $btn_text . '</a>
                    </td>
                  </tr>';
        }
    }
    exit; // 必须 exit，防止后续加载 header.php 和网页整体框架
}
// =========================================================================

// 获取所有分类供 Search Bar 使用
$categories = $pdo->query("SELECT * FROM categories ORDER BY category_name ASC")->fetchAll();

include 'header.php';
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    .table-img { width: 60px; height: 60px; object-fit: cover; cursor: pointer; border-radius: 5px; transition: 0.3s; margin-right: 5px; }
    .table-img:hover { opacity: 0.8; }
</style>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Services Management</h2>
        <div>
            <a href="dashboard.php" class="btn btn-outline-dark me-2">Home</a>
            <a href="Services_Create.php" class="btn btn-primary">+ Add New Service</a>
        </div>
    </div>

    <?php if(isset($_SESSION['msg'])): ?>
        <div class="alert alert-success"><?= $_SESSION['msg']; unset($_SESSION['msg']); ?></div>
    <?php endif; ?>
    <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <!-- Search Bar -->
    <div class="card mb-4">
        <div class="card-body">
            <!-- 给 form 加个 id，方便 JS 控制，不需要 action 了，因为是 ajax -->
            <form id="searchForm" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label>Category</label>
                    <select id="category_id" name="category_id" class="form-select">
                        <option value="">All Categories</option>
                        <?php foreach($categories as $cat): ?>
                            <option value="<?= $cat['category_id'] ?>">
                                <?= htmlspecialchars($cat['category_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label>Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="disabled">Disabled</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-secondary">Search</button>
                    <!-- 将 Reset 改成 button，利用 JS 清空数据并触发 AJAX -->
                    <button type="button" id="resetBtn" class="btn btn-outline-secondary">Reset</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Data Table -->
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>Title</th>
                <th>Category</th>
                <th>Cover Image</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <!-- 给 tbody 加上 ID，AJAX 会把数据塞进这里 -->
        <tbody id="tableData">
            <!-- 初次加载时，直接输出从上面获取的数据 -->
            <?php foreach ($services as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['title']) ?></td>
                <td><?= htmlspecialchars($row['category_name']) ?></td>
                <td>
                    <?php if($row['cover_image']): ?>
                        <img src="../Uploads/<?= htmlspecialchars($row['cover_image']) ?>" class="table-img" onclick="showLightbox(this.src)">
                    <?php else: ?>
                        <span class="text-muted">No Image</span>
                    <?php endif; ?>
                </td>
                <td>
                    <span class="badge bg-<?= $row['status'] == 'active' ? 'success' : 'secondary' ?>">
                        <?= ucfirst($row['status']) ?>
                    </span>
                </td>
                <td>
                    <a href="Services_Edit.php?id=<?= $row['service_id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="Services_Index.php?action=toggle&id=<?= $row['service_id'] ?>" class="btn btn-sm <?= $row['status'] == 'active' ? 'btn-danger' : 'btn-success' ?>">
                        <?= $row['status'] == 'active' ? 'Disable' : 'Enable' ?>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if(empty($services)): ?>
                <tr><td colspan="5" class="text-center">No services found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Lightbox Modal -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-body text-center position-relative">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal"></button>
                <img id="lightboxImg" src="" class="img-fluid rounded" style="max-height: 80vh;">
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- ================= AJAX 脚本 ================= -->
<script>
    function showLightbox(src) {
        document.getElementById('lightboxImg').src = src;
        new bootstrap.Modal(document.getElementById('imageModal')).show();
    }

    document.addEventListener("DOMContentLoaded", function() {
        const categorySelect = document.getElementById('category_id');
        const statusSelect = document.getElementById('status');
        const searchForm = document.getElementById('searchForm');
        const resetBtn = document.getElementById('resetBtn');
        const tableData = document.getElementById('tableData');

        // 执行 AJAX 获取数据并更新表格
        function fetchResults() {
            const catId = categorySelect.value;
            const status = statusSelect.value;
            
            // 发送 AJAX 请求，带上 ajax=1 参数
            fetch(`Services_Index.php?ajax=1&category_id=${catId}&status=${status}`)
                .then(response => response.text())
                .then(html => {
                    // 替换表格内容
                    tableData.innerHTML = html;
                })
                .catch(err => console.error("AJAX Error:", err));
        }

        // 监听表单提交（阻止页面刷新，改为 AJAX）
        searchForm.addEventListener('submit', function(e) {
            e.preventDefault();
            fetchResults();
        });

        // (可选) 如果你想要切换下拉菜单时直接搜索，可以加上这两行：
        categorySelect.addEventListener('change', fetchResults);
        statusSelect.addEventListener('change', fetchResults);

        // 监听重置按钮
        resetBtn.addEventListener('click', function() {
            categorySelect.value = '';
            statusSelect.value = '';
            fetchResults();
        });
    });
</script>

<?php include 'footer.php'; ?>