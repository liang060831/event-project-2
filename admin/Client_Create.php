<?php
session_start();
require_once '../db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $event_id = $_POST['event_id'];
    $client_name = trim($_POST['client_name']);
    $address = $_POST['address'];
    $rating = $_POST['rating'] ?? 5;
    $review = $_POST['review'];
    $status = 'active'; // 默认状态为 active

    // 处理 Logo 上传
    $client_logo = null;
    if (isset($_FILES['client_logo']) && $_FILES['client_logo']['error'] == 0) {
        $ext = pathinfo($_FILES['client_logo']['name'], PATHINFO_EXTENSION);
        $client_logo = uniqid('client_') . '.' . $ext;
        
        // 自动创建文件夹以防报错
        $dir = '../Uploads/Client_Logo';
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        
        $upload_path = $dir . '/' . $client_logo;
        move_uploaded_file($_FILES['client_logo']['tmp_name'], $upload_path);
    }

    $sql = "INSERT INTO clients (event_id, client_name, client_logo, address, rating, review, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    
    if($stmt->execute([$event_id, $client_name, $client_logo, $address, $rating, $review, $status])){
        $_SESSION['msg'] = "Client 添加成功！";
    } else {
        $_SESSION['error'] = "添加失败，系统错误。";
    }
    
    header("Location: Client_Index.php");
    exit;
}