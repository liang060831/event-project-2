<?php
require 'auth.php';
requireLogin(['admin', 'boss']);
require_once '../db.php'; // 引入上一级的 db.php

// ---------------- 处理状态切换 (Disable/Enable) ----------------
if (isset($_GET['action']) && $_GET['action'] == 'toggle' && isset($_GET['id'])) {
    $id = $_GET['id'];
    // 获取当前状态
    $stmt = $pdo->prepare("SELECT status FROM events WHERE event_id = ?");
    $stmt->execute([$id]);
    $event = $stmt->fetch();
    
    if ($event) {
        $new_status = ($event['status'] == 'active') ? 'inactive' : 'active';
        $update = $pdo->prepare("UPDATE events SET status = ? WHERE event_id = ?");
        $update->execute([$new_status, $id]);
        $_SESSION['msg'] = "状态已更新！";
    }
    header("Location: Event_Index.php");
    exit;
}

// ---------------- 获取数据 ----------------
// 获取所有分类供下拉选单使用
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

// 获取所有活动并关联分类名称
$events = $pdo->query("
    SELECT e.*, c.category_name 
    FROM events e 
    LEFT JOIN categories c ON e.category_id = c.category_id 
    ORDER BY e.created_at DESC
")->fetchAll();

include 'header.php'; // 引入你的 header
?>

<!-- 引入 Bootstrap 5 (如果你的 header 没加的话，最好加上) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    /* 简单的图片预览和放大效果 CSS */
    .table-img { width: 80px; height: 80px; object-fit: cover; cursor: pointer; border-radius: 5px; transition: 0.3s; }
    .table-img:hover { opacity: 0.8; }
    .img-preview { max-width: 100%; height: 200px; object-fit: cover; display: none; margin-top: 10px; border-radius: 8px; }
</style>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Event Management</h2>
        <a href="<?= dashboardLink() ?>">Home</a>
        <!-- 触发添加事件的 Modal -->
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
            + Add New Event
        </button>
    </div>

    <?php if(isset($_SESSION['msg'])): ?>
        <div class="alert alert-info"><?= $_SESSION['msg']; unset($_SESSION['msg']); ?></div>
    <?php endif; ?>
    <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <!-- 数据表格 -->
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Title</th>
                <th>Category</th>
                <th>Status</th>
                <th>Featured</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($events as $row): ?>
            <tr>
                <td><?= $row['event_id'] ?></td>
                <td>
                    <?php if($row['cover_image']): ?>
                        <img src="../Uploads/<?= htmlspecialchars($row['cover_image']) ?>" class="table-img" onclick="showLightbox(this.src)">
                    <?php else: ?>
                        No Image
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($row['title']) ?></td>
                <td><?= htmlspecialchars($row['category_name']) ?></td>
                <td>
                    <span class="badge bg-<?= $row['status'] == 'active' ? 'success' : 'secondary' ?>">
                        <?= ucfirst($row['status']) ?>
                    </span>
                </td>
                <td><?= ucfirst($row['featured']) ?></td>
                <td>
                    <!-- 编辑按钮触发 Modal，并传递数据 -->
                    <button class="btn btn-sm btn-warning edit-btn" 
                        data-bs-toggle="modal" data-bs-target="#editModal"
                        data-id="<?= $row['event_id'] ?>"
                        data-category="<?= $row['category_id'] ?>"
                        data-title="<?= htmlspecialchars($row['title']) ?>"
                        data-short="<?= htmlspecialchars($row['short_description']) ?>"
                        data-full="<?= htmlspecialchars($row['full_description']) ?>"
                        data-location="<?= htmlspecialchars($row['location']) ?>"
                        data-price="<?= htmlspecialchars($row['price']) ?>"
                        data-whatsapp="<?= htmlspecialchars($row['whatsapp_number']) ?>"
                        data-status="<?= $row['status'] ?>"
                        data-featured="<?= $row['featured'] ?>"
                        data-image="<?= $row['cover_image'] ? '../Uploads/'.$row['cover_image'] : '' ?>"
                    >Edit</button>
                    
                    <!-- 禁用/启用按钮 (取代 Delete) -->
                    <a href="Event_Index.php?action=toggle&id=<?= $row['event_id'] ?>" class="btn btn-sm <?= $row['status'] == 'active' ? 'btn-danger' : 'btn-success' ?>">
                        <?= $row['status'] == 'active' ? 'Disable' : 'Enable' ?>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- ================= Create Modal ================= -->
<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="Event_Create.php" method="POST" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create New Event</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label>Category</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Select Category</option>
                            <?php foreach($categories as $cat): ?>
                                <option value="<?= $cat['category_id'] ?>"><?= htmlspecialchars($cat['category_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label>Cover Image</label>
                        <input type="file" name="cover_image" class="form-control" accept="image/*" onchange="previewImage(this, 'createPreview')" required>
                        <img id="createPreview" class="img-preview">
                    </div>
                    <div class="col-md-6">
                        <label>Location</label>
                        <input type="text" name="location" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label>Price</label>
                        <input type="text" name="price" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label>WhatsApp Number</label>
                        <input type="text" name="whatsapp_number" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label>Featured</label>
                        <select name="featured" class="form-select">
                            <option value="no">No</option>
                            <option value="yes">Yes</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label>Status</label>
                        <select name="status" class="form-select">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label>Short Description</label>
                        <textarea name="short_description" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="col-12">
                        <label>Full Description</label>
                        <textarea name="full_description" class="form-control" rows="4"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save Event</button>
            </div>
        </form>
    </div>
</div>

<!-- ================= Edit Modal ================= -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="Event_Edit.php" method="POST" enctype="multipart/form-data" class="modal-content">
            <input type="hidden" name="event_id" id="edit_id">
            <div class="modal-header">
                <h5 class="modal-title">Edit Event</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label>Title</label>
                        <input type="text" name="title" id="edit_title" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label>Category</label>
                        <select name="category_id" id="edit_category" class="form-select" required>
                            <?php foreach($categories as $cat): ?>
                                <option value="<?= $cat['category_id'] ?>"><?= htmlspecialchars($cat['category_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label>Cover Image (Leave blank to keep current)</label>
                        <input type="file" name="cover_image" class="form-control" accept="image/*" onchange="previewImage(this, 'editPreview')">
                        <img id="editPreview" class="img-preview" style="display:block;">
                    </div>
                    <div class="col-md-6">
                        <label>Location</label>
                        <input type="text" name="location" id="edit_location" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label>Price</label>
                        <input type="text" name="price" id="edit_price" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label>WhatsApp Number</label>
                        <input type="text" name="whatsapp_number" id="edit_whatsapp" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label>Featured</label>
                        <select name="featured" id="edit_featured" class="form-select">
                            <option value="no">No</option>
                            <option value="yes">Yes</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label>Status</label>
                        <select name="status" id="edit_status" class="form-select">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label>Short Description</label>
                        <textarea name="short_description" id="edit_short" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="col-12">
                        <label>Full Description</label>
                        <textarea name="full_description" id="edit_full" class="form-control" rows="4"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Update Event</button>
            </div>
        </form>
    </div>
</div>

<!-- ================= Lightbox Modal (点击放大图片) ================= -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-body text-center position-relative">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
                <img id="lightboxImg" src="" class="img-fluid rounded" style="max-height: 80vh;">
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // 1. 图片上传预览功能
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

    // 2. Lightbox 放大图片功能
    function showLightbox(src) {
        document.getElementById('lightboxImg').src = src;
        var myModal = new bootstrap.Modal(document.getElementById('imageModal'));
        myModal.show();
    }

    // 3. 将数据填入 Edit Modal
    document.querySelectorAll('.edit-btn').forEach(button => {
        button.addEventListener('click', function() {
            document.getElementById('edit_id').value = this.getAttribute('data-id');
            document.getElementById('edit_title').value = this.getAttribute('data-title');
            document.getElementById('edit_category').value = this.getAttribute('data-category');
            document.getElementById('edit_location').value = this.getAttribute('data-location');
            document.getElementById('edit_price').value = this.getAttribute('data-price');
            document.getElementById('edit_whatsapp').value = this.getAttribute('data-whatsapp');
            document.getElementById('edit_status').value = this.getAttribute('data-status');
            document.getElementById('edit_featured').value = this.getAttribute('data-featured');
            document.getElementById('edit_short').value = this.getAttribute('data-short');
            document.getElementById('edit_full').value = this.getAttribute('data-full');
            
            let imgSrc = this.getAttribute('data-image');
            let preview = document.getElementById('editPreview');
            if(imgSrc) {
                preview.src = imgSrc;
                preview.style.display = 'block';
            } else {
                preview.style.display = 'none';
            }
        });
    });
</script>

<?php include 'footer.php'; // 引入你的 footer ?>
