<?php
session_start();
require_once '../db.php';

// 检查是否传入ID
if (!isset($_GET['id']) && $_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: Services_Index.php");
    exit;
}

// 处理表单提交
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $service_id = $_POST['service_id'];
    $title = trim($_POST['title']);
    $category_id = $_POST['category_id'];
    $description = $_POST['description'];
    
    // 检查标题重复 (排除当前正在编辑的 ID)
    $check = $pdo->prepare("SELECT COUNT(*) FROM services WHERE title = ? AND service_id != ?");
    $check->execute([$title, $service_id]);
    if ($check->fetchColumn() > 0) {
        $_SESSION['error'] = "更新失败：Title 已存在！";
        header("Location: Services_Edit.php?id=" . $service_id);
        exit;
    }

    // 更新基础数据
    $sql = "UPDATE services SET title=?, category_id=?, description=? WHERE service_id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$title, $category_id, $description, $service_id]);

    // 处理图片更新函数
    function updateImage($pdo, $service_id, $file_input_name, $db_column) {
        if (isset($_FILES[$file_input_name]) && $_FILES[$file_input_name]['error'] == 0) {
            $ext = pathinfo($_FILES[$file_input_name]['name'], PATHINFO_EXTENSION);
            $filename = uniqid('svc_') . '.' . $ext;
            $upload_path = '../Uploads/' . $filename;
            
            if (move_uploaded_file($_FILES[$file_input_name]['tmp_name'], $upload_path)) {
                $upd = $pdo->prepare("UPDATE services SET $db_column = ? WHERE service_id = ?");
                $upd->execute([$filename, $service_id]);
            }
        }
    }

    updateImage($pdo, $service_id, 'cover_image', 'cover_image');
    updateImage($pdo, $service_id, 'image_1', 'image_1');
    updateImage($pdo, $service_id, 'image_2', 'image_2');
    updateImage($pdo, $service_id, 'image_3', 'image_3');

    $_SESSION['msg'] = "Service 更新成功！";
    header("Location: Services_Index.php");
    exit;
}

// ---------------- 获取当前数据渲染表单 ----------------
$service_id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM services WHERE service_id = ?");
$stmt->execute([$service_id]);
$service = $stmt->fetch();

if (!$service) {
    header("Location: Services_Index.php");
    exit;
}

$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
include 'header.php';
?>

<style>
    .preview-box { width: 100%; height: 200px; border: 1px dashed #ccc; border-radius: 8px; display: flex; align-items: center; justify-content: center; overflow: hidden; margin-top: 10px; background: #f8f9fa;}
    .preview-box img { max-width: 100%; max-height: 100%; object-fit: cover; }
</style>

<div class="container mt-4">
    <h2>Edit Service</h2>
    <a href="Services_Index.php" class="btn btn-secondary mb-3">Back to List</a>

    <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <form action="Services_Edit.php" method="POST" enctype="multipart/form-data" class="card p-4">
        <input type="hidden" name="service_id" value="<?= $service['service_id'] ?>">
        
        <div class="row g-3">
            <div class="col-md-6">
                <label>Title</label>
                <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($service['title']) ?>" required>
            </div>
            <div class="col-md-6">
                <label>Category</label>
                <select name="category_id" class="form-select" required>
                    <?php foreach($categories as $cat): ?>
                        <option value="<?= $cat['category_id'] ?>" <?= $cat['category_id'] == $service['category_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['category_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="col-12">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($service['description']) ?></textarea>
            </div>

            <!-- Images -->
            <div class="col-md-3">
                <label>Cover Image</label>
                <input type="file" name="cover_image" class="form-control" accept="image/*" onchange="previewImage(this, 'preview_cover')">
                <div class="preview-box">
                    <img id="preview_cover" src="<?= $service['cover_image'] ? '../Uploads/'.$service['cover_image'] : '' ?>" style="display: <?= $service['cover_image'] ? 'block' : 'none' ?>;">
                </div>
            </div>
            <div class="col-md-3">
                <label>Small Image 1</label>
                <input type="file" name="image_1" class="form-control" accept="image/*" onchange="previewImage(this, 'preview_1')">
                <div class="preview-box">
                    <img id="preview_1" src="<?= $service['image_1'] ? '../Uploads/'.$service['image_1'] : '' ?>" style="display: <?= $service['image_1'] ? 'block' : 'none' ?>;">
                </div>
            </div>
            <div class="col-md-3">
                <label>Small Image 2</label>
                <input type="file" name="image_2" class="form-control" accept="image/*" onchange="previewImage(this, 'preview_2')">
                <div class="preview-box">
                    <img id="preview_2" src="<?= $service['image_2'] ? '../Uploads/'.$service['image_2'] : '' ?>" style="display: <?= $service['image_2'] ? 'block' : 'none' ?>;">
                </div>
            </div>
            <div class="col-md-3">
                <label>Small Image 3</label>
                <input type="file" name="image_3" class="form-control" accept="image/*" onchange="previewImage(this, 'preview_3')">
                <div class="preview-box">
                    <img id="preview_3" src="<?= $service['image_3'] ? '../Uploads/'.$service['image_3'] : '' ?>" style="display: <?= $service['image_3'] ? 'block' : 'none' ?>;">
                </div>
            </div>
            <small class="text-muted">If you don't select a new image, the existing one will be kept.</small>
        </div>
        <button type="submit" class="btn btn-warning mt-4">Update Service</button>
    </form>
</div>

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
</script>

<?php include 'footer.php'; ?>