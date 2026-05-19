<?php
session_start();
require_once '../db.php';

// 处理表单提交
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $category_id = $_POST['category_id'];
    $description = $_POST['description'];
    $status = 'active'; // 默认 Active
    
    // 检查标题是否重复
    $check = $pdo->prepare("SELECT COUNT(*) FROM services WHERE title = ?");
    $check->execute([$title]);
    if ($check->fetchColumn() > 0) {
        $_SESSION['error'] = "添加失败：Title已存在，不可重复！";
        header("Location: Services_Create.php");
        exit;
    }

    // 处理图片上传函数
    function uploadImage($file_input_name) {
        if (isset($_FILES[$file_input_name]) && $_FILES[$file_input_name]['error'] == 0) {
            $ext = pathinfo($_FILES[$file_input_name]['name'], PATHINFO_EXTENSION);
            $filename = uniqid('svc_') . '.' . $ext;
            $upload_path = '../Uploads/' . $filename;
            if (move_uploaded_file($_FILES[$file_input_name]['tmp_name'], $upload_path)) {
                return $filename;
            }
        }
        return null;
    }

    $cover_image = uploadImage('cover_image');
    $image_1 = uploadImage('image_1');
    $image_2 = uploadImage('image_2');
    $image_3 = uploadImage('image_3');

    $sql = "INSERT INTO services (category_id, title, description, cover_image, image_1, image_2, image_3, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    
    if($stmt->execute([$category_id, $title, $description, $cover_image, $image_1, $image_2, $image_3, $status])){
        $_SESSION['msg'] = "Service 添加成功！";
        header("Location: Services_Index.php");
        exit;
    } else {
        $error = "系统错误，添加失败。";
    }
}

$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
include 'header.php';
?>

<style>
    .preview-box { width: 100%; height: 200px; border: 1px dashed #ccc; border-radius: 8px; display: flex; align-items: center; justify-content: center; overflow: hidden; margin-top: 10px; background: #f8f9fa;}
    .preview-box img { max-width: 100%; max-height: 100%; object-fit: cover; display: none; }
</style>

<div class="container mt-4">
    <h2>Create New Service</h2>
    <a href="Services_Index.php" class="btn btn-secondary mb-3">Back to List</a>

    <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>
    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form action="Services_Create.php" method="POST" enctype="multipart/form-data" class="card p-4">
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
            
            <div class="col-12">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="4"></textarea>
            </div>

            <!-- Images -->
            <div class="col-md-3">
                <label>Cover Image (Main)</label>
                <input type="file" name="cover_image" class="form-control" accept="image/*" onchange="previewImage(this, 'preview_cover')">
                <div class="preview-box"><img id="preview_cover"></div>
            </div>
            <div class="col-md-3">
                <label>Small Image 1</label>
                <input type="file" name="image_1" class="form-control" accept="image/*" onchange="previewImage(this, 'preview_1')">
                <div class="preview-box"><img id="preview_1"></div>
            </div>
            <div class="col-md-3">
                <label>Small Image 2</label>
                <input type="file" name="image_2" class="form-control" accept="image/*" onchange="previewImage(this, 'preview_2')">
                <div class="preview-box"><img id="preview_2"></div>
            </div>
            <div class="col-md-3">
                <label>Small Image 3</label>
                <input type="file" name="image_3" class="form-control" accept="image/*" onchange="previewImage(this, 'preview_3')">
                <div class="preview-box"><img id="preview_3"></div>
            </div>
        </div>
        <button type="submit" class="btn btn-primary mt-4">Save Service</button>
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