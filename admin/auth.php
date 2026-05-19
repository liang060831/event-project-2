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
        die("Access Denied!");
    }
}

function dashboardLink() {
    return ($_SESSION['role'] ?? '') === 'boss' ? 'boss/dashboard.php' : 'dashboard.php';
}
?>
