<?php
session_start();
require_once '../db.php';

// 确保你有拿当前操作者的 ID (配合你登录系统里的 session)
$current_user_id = $_SESSION['user_id'] ?? 1; // 如果没有登入系统，预设为 1

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['enquiry_id'])) {
    $enquiry_id = $_POST['enquiry_id'];

    // 更新状态为 'read'，并记录是谁点击了查看
    $sql = "UPDATE enquiries SET status = 'read', read_by = ? WHERE enquiry_id = ?";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$current_user_id, $enquiry_id])) {
        $_SESSION['msg'] = "Enquiry marked as read successfully.";
    } else {
        $_SESSION['msg'] = "Failed to update enquiry status.";
    }
}

// 瞬间跳转回列表
header("Location: Enquiries_Index.php");
exit;