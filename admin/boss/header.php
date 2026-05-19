<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 没登录
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

// 不是 boss
if ($_SESSION['role'] != 'boss') {
    die("Access Denied!");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boss Dashboard</title>
    <style>
        body{ margin:0; font-family:Arial; background:#f4f7f6; }
        .navbar{ background:#111; color:white; padding:15px 30px; display:flex; justify-content:space-between; align-items:center; }
        .navbar a{ color:yellow; text-decoration:none; margin-left:15px; font-weight:bold; }
        .navbar a.home-btn { background: #333; padding: 5px 12px; border-radius: 5px; color: white; }
        .navbar a:hover { opacity: 0.8; }
        .container{ padding:40px; }
        .card{ background:white; padding:30px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1); }
        .btn { padding: 8px 15px; color: white; text-decoration: none; border-radius: 4px; border:none; cursor: pointer; display: inline-block;}
        .btn-green { background: #28a745; }
        .btn-red { background: #dc3545; }
        .btn-gray { background: #6c757d; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px;}
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background-color: #f8f9fa; }
        .badge-active { background: #28a745; color: white; padding: 3px 8px; border-radius: 12px; font-size: 12px; }
        .badge-disabled { background: #dc3545; color: white; padding: 3px 8px; border-radius: 12px; font-size: 12px; }
    </style>
</head>
<body>

<div class="navbar">
    <div style="display:flex; align-items:center;">
        <h2 style="margin:0;">Boss Control Panel</h2>
        <a href="dashboard.php" class="home-btn" style="margin-left: 30px;">Home</a>
        <a href="../CategoriesIndex.php">Categories</a>
        <a href="../Event_Index.php">Events</a>
        <a href="UsersIndex.php">Manage Admins</a>
    </div>

    <div>
        User: <strong><?php echo htmlspecialchars($_SESSION['gmail']); ?></strong>
        (<?php echo htmlspecialchars(strtoupper($_SESSION['role'])); ?>)
        <a href="logout.php" style="color: #ff4d4d;">Logout</a>
    </div>
</div>
