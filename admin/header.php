<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$isLoggedIn = isset($_SESSION['user_id']);
$role = $_SESSION['role'] ?? '';
$isBoss = ($role === 'boss');

// 【关键修复】动态计算路径
// 判断当前运行的脚本是否在 'boss' 文件夹内。如果是，则将相对路径退回上一层('../')
$currentDir = basename(dirname($_SERVER['SCRIPT_NAME']));
$basePath = ($currentDir === 'boss') ? '../' : '';

// 统一 Dashboard 和 Logout 路径
$dashboardUrl = $basePath . 'dashboard.php';
$logoutUrl = $basePath . 'boss/logout.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal - Event Project</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* 全局基础样式 */
        body { 
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: #f4f7f6; 
            margin: 0; 
            padding: 0; 
            color: #2c3e50; 
        }
        
        /* 现代化顶部导航栏 */
        .navbar { 
            background: #ffffff; 
            padding: 0 2rem; 
            height: 70px;
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .navbar-brand { 
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 1.25rem; 
            font-weight: 700;
            color: #2c3e50;
            text-decoration: none;
        }

        .navbar-brand i { color: #3498db; font-size: 1.5rem; }
        
        .navbar-menu {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .navbar-menu a { 
            color: #576574; 
            text-decoration: none; 
            font-weight: 600; 
            font-size: 0.95rem;
            padding: 8px 15px;
            border-radius: 6px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .navbar-menu a:hover { 
            background: #f1f2f6; 
            color: #3498db; 
        }

        /* 给 Boss 专属菜单加点特殊颜色 */
        .navbar-menu a.boss-menu-item {
            color: #d35400;
        }
        .navbar-menu a.boss-menu-item:hover {
            background: #fdf2e9;
            color: #e67e22;
        }

        /* 退出按钮样式 */
        .navbar-menu a.logout-btn {
            color: #e74c3c;
            margin-left: 10px;
            border: 1px solid #ffcccc;
        }

        .navbar-menu a.logout-btn:hover {
            background: #e74c3c;
            color: #ffffff;
            border-color: #e74c3c;
        }

        /* 手机端响应式 */
        @media (max-width: 768px) {
            .navbar { padding: 1rem; flex-direction: column; height: auto; gap: 15px; }
            .navbar-menu { flex-wrap: wrap; justify-content: center; }
        }
    </style>
</head>
<body>

<div class="navbar">
    <a href="<?php echo $isLoggedIn ? $dashboardUrl : '#'; ?>" class="navbar-brand">
        <i class="fa-solid fa-cube"></i> 
        Event Project Portal
    </a>
    
    <?php if ($isLoggedIn): ?>
        <div class="navbar-menu">
            <a href="<?php echo $dashboardUrl; ?>"><i class="fa-solid fa-chart-pie"></i> Dashboard</a>
            <a href="<?php echo $basePath; ?>CategoriesIndex.php"><i class="fa-solid fa-layer-group"></i> Categories</a>
            <a href="<?php echo $basePath; ?>Event_Index.php"><i class="fa-regular fa-calendar-check"></i> Events</a>
            
            <?php if ($isBoss): ?>
                <a href="<?php echo $basePath; ?>boss/UsersIndex.php" class="boss-menu-item">
                    <i class="fa-solid fa-user-shield"></i> Manage Admins
                </a>
            <?php endif; ?>
            
            <a href="<?php echo $logoutUrl; ?>" class="logout-btn"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>
    <?php endif; ?>
</div>