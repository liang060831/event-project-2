<?php
require 'auth.php';
requireLogin(['admin', 'boss']);
require_once '../db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $event_id = $_POST['event_id'];
    $category_id = $_POST['category_id'];
    $title = trim($_POST['title']);
    $short_description = $_POST['short_description'];
    $full_description = $_POST['full_description'];
    $location = $_POST['location'];
    $price = $_POST['price'];
    $whatsapp_number = $_POST['whatsapp_number'];
    $status = $_POST['status'];
    $featured = $_POST['featured'];
    
    // 生成 Slug
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
    
    // 检查重复标题 (排除自己当前的 event_id)
    $check = $pdo->prepare("SELECT COUNT(*) FROM events WHERE (slug = ? OR title = ?) AND event_id != ?");
    $check->execute([$slug, $title, $event_id]);
    if ($check->fetchColumn() > 0) {
        $_SESSION['error'] = "Updated fail! Title are duplicated!";
        header("Location: Event_Index.php");
        exit;
    }

    // 预设参数数组
    $params = [$category_id, $title, $slug, $short_description, $full_description, $location, $price, $whatsapp_number, $status, $featured];
    $sql = "UPDATE events SET category_id=?, title=?, slug=?, short_description=?, full_description=?, location=?, price=?, whatsapp_number=?, status=?, featured=? ";

    // 如果有上传新图片
    if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] == 0) {
        $ext = pathinfo($_FILES['cover_image']['name'], PATHINFO_EXTENSION);
        $cover_image = uniqid('event_') . '.' . $ext;
        $upload_path = '../Uploads/' . $cover_image;
        move_uploaded_file($_FILES['cover_image']['tmp_name'], $upload_path);
        
        $sql .= ", cover_image=? ";
        $params[] = $cover_image;
    }

    $sql .= "WHERE event_id=?";
    $params[] = $event_id;

    $stmt = $pdo->prepare($sql);
    if($stmt->execute($params)){
        $_SESSION['msg'] = "Event Updated!";
    } else {
        $_SESSION['error'] = "Event Update failed.";
    }
    
    header("Location: Event_Index.php");
    exit;
}
