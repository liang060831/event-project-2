<?php
require 'auth.php';
requireLogin(['admin', 'boss']);
// 这里可以加你的权限验证逻辑...
require '../db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $category_id = $_POST['category_id'];
    $category_name = trim($_POST['category_name']);
    $old_image = $_POST['old_image']; // 隐藏字段传过来的旧图片路径
    
    // 重新生成 slug
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $category_name)));
    $image_path = $old_image; // 默认使用旧图片

    // 如果上传了新照片
    if (isset($_FILES['category_image']) && $_FILES['category_image']['error'] == 0) {
        $upload_dir = '../Uploads/';
        $file_name = time() . '_' . basename($_FILES["category_image"]["name"]);
        $target_file = $upload_dir . $file_name;
        
        if (move_uploaded_file($_FILES["category_image"]["tmp_name"], $target_file)) {
            $image_path = 'Uploads/' . $file_name; // 更新为新图片路径
        }
    }

    try {
        $stmt = $pdo->prepare("UPDATE categories SET category_name = ?, slug = ?, category_image = ? WHERE category_id = ?");
        $stmt->execute([$category_name, $slug, $image_path, $category_id]);
        
        header("Location: CategoriesIndex.php?msg=updated");
        exit;
    } catch (PDOException $e) {
        // 捕获重复的 name 或 slug
        if ($e->getCode() == 23000) {
            header("Location: CategoriesIndex.php?error=duplicate");
            exit;
        } else {
            die("Error: " . $e->getMessage());
        }
    }
}
