<?php
require 'auth.php';
requireLogin(['admin', 'boss']);
// 这里可以加你的权限验证逻辑...
require '../db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $category_name = trim($_POST['category_name']);
    
    // 自动把名字转换成 slug (例如 "My Phones" 变成 "my-phones")
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $category_name)));
    $image_path = null;

    // 处理照片上传
    if (isset($_FILES['category_image']) && $_FILES['category_image']['error'] == 0) {
        $upload_dir = '../Uploads/'; // 确保你在根目录创建了这个文件夹！
        
        // 生成唯一文件名，防止重名覆盖
        $file_name = time() . '_' . basename($_FILES["category_image"]["name"]);
        $target_file = $upload_dir . $file_name;
        
        if (move_uploaded_file($_FILES["category_image"]["tmp_name"], $target_file)) {
            // 存入数据库的路径 (去掉前面的 ../ 方便前端调用)
            $image_path = 'Uploads/' . $file_name; 
        }
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO categories (category_name, slug, category_image) VALUES (?, ?, ?)");
        $stmt->execute([$category_name, $slug, $image_path]);
        
        header("Location: CategoriesIndex.php?msg=created");
        exit;
    } catch (PDOException $e) {
        // 如果名字或 slug 重复，会触发 23000 错误
        if ($e->getCode() == 23000) {
            header("Location: CategoriesIndex.php?error=duplicate");
            exit;
        } else {
            die("Error: " . $e->getMessage());
        }
    }
}
