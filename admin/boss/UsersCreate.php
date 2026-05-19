<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'boss') {
    die("Access Denied!");
}

require '../../db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $gmail = trim($_POST['gmail']);
    $password = $_POST['password'];

    if ($gmail === '' || $password === '') {
        header("Location: UsersIndex.php?error=missing");
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO users (role, gmail, password, status) VALUES (?, ?, ?, ?)");
        $stmt->execute(['admin', $gmail, password_hash($password, PASSWORD_DEFAULT), 'active']);

        header("Location: UsersIndex.php?msg=created");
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
