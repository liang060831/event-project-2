<?php
session_start();
require_once '../db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $client_id = $_POST['client_id'];
    $event_id = $_POST['event_id'];
    $client_name = trim($_POST['client_name']);
    $address = $_POST['address'];
    $rating = $_POST['rating'] ?? 5;
    $review = $_POST['review'];
    $status = $_POST['status'];

    $params = [$event_id, $client_name, $address, $rating, $review, $status];
    $sql = "UPDATE clients SET event_id=?, client_name=?, address=?, rating=?, review=?, status=? ";

    // 处理如果有新上传的 Logo
    if (isset($_FILES['client_logo']) && $_FILES['client_logo']['error'] == 0) {
        $ext = pathinfo($_FILES['client_logo']['name'], PATHINFO_EXTENSION);
        $client_logo = uniqid('client_') . '.' . $ext;
        
        $dir = '../Uploads/Client_Logo';
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        
        $upload_path = $dir . '/' . $client_logo;
        move_uploaded_file($_FILES['client_logo']['tmp_name'], $upload_path);
        
        $sql .= ", client_logo=? ";
        $params[] = $client_logo;
    }

    $sql .= "WHERE client_id=?";
    $params[] = $client_id;

    $stmt = $pdo->prepare($sql);
    if($stmt->execute($params)){
        $_SESSION['msg'] = "Client 更新成功！";
    } else {
        $_SESSION['error'] = "更新失败，系统错误。";
    }
    
    header("Location: Client_Index.php");
    exit;
}