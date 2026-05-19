<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$isLoggedIn = isset($_SESSION['user_id']);
$isBoss = ($_SESSION['role'] ?? '') === 'boss';
$dashboardUrl = $isBoss ? 'boss/dashboard.php' : 'dashboard.php';
$logoutUrl = 'boss/logout.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Event Project</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f6; margin: 0; padding: 0; color: #222; }
        .navbar { background: #111; color: #fff; padding: 15px 24px; display:flex; justify-content:space-between; align-items:center; gap:18px; flex-wrap:wrap; }
        .navbar h2 { margin:0; font-size:22px; }
        .navbar a { color:#ffdf5d; text-decoration:none; margin-left:14px; font-weight:bold; }
        .navbar a:hover { opacity:.8; }
        .container { max-width: <?php echo $isLoggedIn ? '1100px' : '400px'; ?>; margin: <?php echo $isLoggedIn ? '30px auto' : '80px auto'; ?>; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        h3 { text-align: center; margin-bottom: 20px; color: #333; }
        input[type="email"], input[type="password"], input[type="text"], textarea, select { width: 100%; padding: 12px; margin: 10px 0 20px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .container form > button { width: 100%; padding: 12px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        .container form > button:hover { background: #218838; }
        .error-msg { color: #9f1239; text-align: center; margin-bottom: 15px; font-size: 14px; background: #ffe4e6; padding: 10px; border-radius: 6px;} .login-help { margin: -10px 0 22px; color: #667085; text-align: center; font-size: 14px; } .login-card { border-top: 4px solid #28a745; }
        table { width:100%; }
    </style>
</head>
<body>

<div class="navbar">
    <h2>Event Project - Admin Portal</h2>
    <?php if ($isLoggedIn): ?>
        <div>
            <a href="<?php echo $dashboardUrl; ?>">Dashboard</a>
            <a href="CategoriesIndex.php">Categories</a>
            <a href="Event_Index.php">Events</a>
            <?php if ($isBoss): ?>
                <a href="boss/UsersIndex.php">Manage Admins</a>
            <?php endif; ?>
            <a href="<?php echo $logoutUrl; ?>" style="color:#ff7777;">Logout</a>
        </div>
    <?php endif; ?>
</div>

