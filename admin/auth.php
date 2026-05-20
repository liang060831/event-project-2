<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

function requireLogin($allowedRoles = []) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }

    if (!empty($allowedRoles) && !in_array($_SESSION['role'], $allowedRoles, true)) {
        die("Access Denied! You do not have permission to view this page.");
    }
}

// 统一跳转到 dashboard.php
function dashboardLink() {
    return 'dashboard.php'; 
}
?>