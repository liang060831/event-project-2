<?php
session_start();
require_once '../db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_POST['user_id'];
    $platform_name = trim($_POST['platform_name']);
    $link_url = $_POST['link_url'];
    $status = $_POST['status'];

    // 处理 Icon 图片上传
    $icon_image = null;
    if (isset($_FILES['icon_image']) && $_FILES['icon_image']['error'] == 0) {
        $ext = pathinfo($_FILES['icon_image']['name'], PATHINFO_EXTENSION);
        $icon_image = uniqid('icon_') . '.' . $ext;
        
        $dir = '../Uploads/Contact_Icon';
        if (!is_dir($dir)) { mkdir($dir, 0777, true); }
        
        $upload_path = $dir . '/' . $icon_image;
        move_uploaded_file($_FILES['icon_image']['tmp_name'], $upload_path);
    }

    $sql = "INSERT INTO contacts (user_id, platform_name, icon_image, link_url, status) 
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    
    if($stmt->execute([$user_id, $platform_name, $icon_image, $link_url, $status])){
        $_SESSION['msg'] = "Contact added successfully!";
    } else {
        $_SESSION['error'] = "System error, failed to add.";
    }
    
    header("Location: Contact_Index.php");
    exit;
}