<?php
session_start();
require_once '../db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $contact_id = $_POST['contact_id'];
    $user_id = $_POST['user_id'];
    $platform_name = trim($_POST['platform_name']);
    $link_url = $_POST['link_url'];
    $status = $_POST['status'];

    $params = [$user_id, $platform_name, $link_url, $status];
    $sql = "UPDATE contacts SET user_id=?, platform_name=?, link_url=?, status=? ";

    // 如果上传了新的 Icon
    if (isset($_FILES['icon_image']) && $_FILES['icon_image']['error'] == 0) {
        $ext = pathinfo($_FILES['icon_image']['name'], PATHINFO_EXTENSION);
        $icon_image = uniqid('icon_') . '.' . $ext;
        
        $dir = '../Uploads/Contact_Icon';
        if (!is_dir($dir)) { mkdir($dir, 0777, true); }
        
        $upload_path = $dir . '/' . $icon_image;
        move_uploaded_file($_FILES['icon_image']['tmp_name'], $upload_path);
        
        $sql .= ", icon_image=? ";
        $params[] = $icon_image;
    }

    $sql .= "WHERE contact_id=?";
    $params[] = $contact_id;

    $stmt = $pdo->prepare($sql);
    if($stmt->execute($params)){
        $_SESSION['msg'] = "Contact updated successfully!";
    } else {
        $_SESSION['error'] = "System error, failed to update.";
    }
    
    header("Location: Contact_Index.php");
    exit;
}