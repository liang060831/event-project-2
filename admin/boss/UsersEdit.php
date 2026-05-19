<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'boss') {
    die("Access Denied!");
}

require '../../db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = (int) $_POST['user_id'];
    $gmail = trim($_POST['gmail']);
    $status = in_array($_POST['status'], ['active', 'disabled'], true) ? $_POST['status'] : 'active';
    $password = $_POST['password'];

    if ($user_id <= 0 || $gmail === '') {
        header("Location: UsersIndex.php?error=missing");
        exit;
    }

    try {
        if ($password !== '') {
            $stmt = $pdo->prepare("UPDATE users SET gmail = ?, password = ?, status = ? WHERE user_id = ? AND role = 'admin'");
            $stmt->execute([$gmail, password_hash($password, PASSWORD_DEFAULT), $status, $user_id]);
        } else {
            $stmt = $pdo->prepare("UPDATE users SET gmail = ?, status = ? WHERE user_id = ? AND role = 'admin'");
            $stmt->execute([$gmail, $status, $user_id]);
        }

        header("Location: UsersIndex.php?msg=updated");
        exit;
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            header("Location: UsersIndex.php?error=duplicate");
            exit;
        }

        header("Location: UsersIndex.php?error=failed");
        exit;
    }
}

header("Location: UsersIndex.php");
exit;
