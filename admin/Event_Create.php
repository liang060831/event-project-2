<?php
require 'auth.php';
requireLogin(['admin', 'boss']);
require_once '../db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $category_id = $_POST['category_id'];
    $title = trim($_POST['title']);
    $short_description = $_POST['short_description'];
    $full_description = $_POST['full_description'];
    $location = $_POST['location'];
    $price = $_POST['price'];
    $whatsapp_number = $_POST['whatsapp_number'];
    $status = $_POST['status'];
    $featured = $_POST['featured'];
    
    // 生成 Slug 并检查是否重复 (转换为小写并替换空格为横杠)
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
    
    $check = $pdo->prepare("SELECT COUNT(*) FROM events WHERE slug = ? OR title = ?");
    $check->execute([$slug, $title]);
    if ($check->fetchColumn() > 0) {
        $_SESSION['error'] = "Updated fail! Title are duplicated!";
        header("Location: Event_Index.php");
        exit;
    }

    // 处理图片上传
    $cover_image = '';
    if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] == 0) {
        $ext = pathinfo($_FILES['cover_image']['name'], PATHINFO_EXTENSION);
        $cover_image = uniqid('event_') . '.' . $ext; // 防止重名覆盖
        $upload_path = '../Uploads/' . $cover_image;
        move_uploaded_file($_FILES['cover_image']['tmp_name'], $upload_path);
    }

    // 插入数据库
    $sql = "INSERT INTO events (category_id, title, slug, short_description, full_description, location, price, cover_image, whatsapp_number, status, featured) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    
    if($stmt->execute([$category_id, $title, $slug, $short_description, $full_description, $location, $price, $cover_image, $whatsapp_number, $status, $featured])){
        $_SESSION['msg'] = "Event create successful";
    } else {
        $_SESSION['error'] = "Unable to Craeted";
    }
    
    header("Location: Event_Index.php");
    exit;
}
