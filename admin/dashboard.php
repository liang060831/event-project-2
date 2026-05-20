<?php
require 'auth.php';
requireLogin(['admin', 'boss']);
require '../db.php'; // 引入数据库连接以获取统计数据
require 'header.php';

// 准备用户数据
$role = $_SESSION['role'];
$email = htmlspecialchars($_SESSION['gmail']);
$isBoss = ($role === 'boss');
$dashboardTitle = $isBoss ? 'Boss Dashboard' : 'Admin Dashboard';

// 如果是 Boss，抓取统计信息
if ($isBoss) {
    $totalAdmins = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();
    // 假设你有 status 字段，如果没有可以删掉 active 的统计
    $activeAdmins = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin' AND status = 'active'")->fetchColumn() ?? 0;
    $totalCategories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
    $totalEvents = $pdo->query("SELECT COUNT(*) FROM events")->fetchColumn();
    $activeEvents = $pdo->query("SELECT COUNT(*) FROM events WHERE status = 'active'")->fetchColumn() ?? 0;
}
?>

<!-- FontAwesome CDN for Professional Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* Modern Dashboard CSS */
    .dashboard-wrapper {
        font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        max-width: 1200px;
        margin: 2rem auto;
        padding: 0 1.5rem;
    }

    /* Header & User Profile Banner */
    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #ffffff;
        padding: 1.5rem 2rem;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        margin-bottom: 2rem;
    }

    .dashboard-header h1 {
        margin: 0;
        color: #2c3e50;
        font-size: 1.6rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .user-profile {
        display: flex;
        align-items: center;
        gap: 15px;
        color: #7f8c8d;
        font-size: 0.95rem;
    }

    .role-badge {
        background: #3498db;
        color: #ffffff;
        padding: 0.4rem 1rem;
        border-radius: 30px;
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .role-badge.boss-badge { background: #e74c3c; }

    /* Boss Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2.5rem;
    }

    .stat-card {
        background: #ffffff;
        padding: 1.5rem;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
        border-left: 4px solid #3498db;
    }

    .stat-card.boss-stat { border-left-color: #e74c3c; }

    .stat-card h4 {
        margin: 0 0 0.5rem 0;
        color: #7f8c8d;
        font-size: 0.9rem;
        text-transform: uppercase;
    }

    .stat-card .stat-value {
        font-size: 1.8rem;
        font-weight: 700;
        color: #2c3e50;
        margin: 0;
    }

    /* Grid Layout for Cards */
    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 1.5rem;
    }

    /* Individual Card Styling */
    .dashboard-card {
        background: #ffffff;
        border-radius: 12px;
        padding: 2.5rem 1.5rem;
        text-align: center;
        text-decoration: none;
        color: #34495e;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        border: 1px solid transparent;
    }

    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(52, 152, 219, 0.15);
        border-color: #3498db;
        color: #3498db;
    }

    .card-icon {
        font-size: 3rem;
        margin-bottom: 1.2rem;
        color: #95a5a6;
        transition: color 0.3s ease;
    }

    .dashboard-card:hover .card-icon { color: #3498db; }

    .dashboard-card h3 { margin: 0; font-size: 1.1rem; font-weight: 600; }

    /* Special Boss Card */
    .boss-card {
        background: #fffafa;
        border: 2px dashed #ffbaba;
    }
    .boss-card .card-icon { color: #e74c3c; }
    .boss-card:hover {
        border-color: #e74c3c;
        color: #e74c3c;
        box-shadow: 0 10px 25px rgba(231, 76, 60, 0.15);
    }
</style>

<div class="dashboard-wrapper">
    
    <!-- Welcome Header Section -->
    <div class="dashboard-header">
        <div>
            <h1><i class="fa-solid fa-chart-pie" style="color: <?php echo $isBoss ? '#e74c3c' : '#3498db'; ?>;"></i> <?php echo $dashboardTitle; ?></h1>
        </div>
        <div class="user-profile">
            <span class="role-badge <?php echo $isBoss ? 'boss-badge' : ''; ?>">
                <?php echo htmlspecialchars($role); ?>
            </span>
            <span>
                <i class="fa-solid fa-circle-user fa-lg"></i> 
                <?php echo $email; ?>
            </span>
        </div>
    </div>

    <!-- Boss Quick Statistics (Only visible to Boss) -->
    <?php if ($isBoss): ?>
        <h3 style="color: #2c3e50; margin-bottom: 1rem;"><i class="fa-solid fa-bolt" style="color:#e74c3c;"></i> System Overview</h3>
        <div class="stats-grid">
            <div class="stat-card boss-stat">
                <h4>Total Admins</h4>
                <p class="stat-value"><?php echo $totalAdmins; ?></p>
            </div>
            <div class="stat-card">
                <h4>Total Categories</h4>
                <p class="stat-value"><?php echo $totalCategories; ?></p>
            </div>
            <div class="stat-card">
                <h4>Total Events</h4>
                <p class="stat-value"><?php echo $totalEvents; ?></p>
            </div>
            <div class="stat-card">
                <h4>Active Events</h4>
                <p class="stat-value"><?php echo $activeEvents; ?></p>
            </div>
        </div>
    <?php endif; ?>

    <!-- Quick Access Modules Grid -->
    <h3 style="color: #2c3e50; margin-bottom: 1rem;"><i class="fa-solid fa-grip" style="color:#3498db;"></i> Quick Actions</h3>
    <div class="dashboard-grid">
        
        <a href="CategoriesIndex.php" class="dashboard-card">
            <i class="fa-solid fa-layer-group card-icon"></i>
            <h3>Category Management</h3>
        </a>

        <a href="Event_Index.php" class="dashboard-card">
            <i class="fa-regular fa-calendar-check card-icon"></i>
            <h3>Event Management</h3>
        </a>

        <a href="Services_Index.php" class="dashboard-card">
            <i class="fa-solid fa-concierge-bell card-icon"></i>
            <h3>Service Management</h3>
        </a>

        <a href="Client_Index.php" class="dashboard-card">
            <i class="fa-solid fa-handshake card-icon"></i>
            <h3>Client Overview</h3>
        </a>

        <a href="Contact_Index.php" class="dashboard-card">
            <i class="fa-solid fa-address-book card-icon"></i>
            <h3>Our Information & Contact</h3>
        </a>

        <a href="Enquiries_Index.php" class="dashboard-card">
            <i class="fa-solid fa-envelope-open-text card-icon"></i>
            <h3>Customer Enquiries</h3>
        </a>

        <!-- Boss Only Module -->
        <?php if ($isBoss): ?>
        <a href="boss/UsersIndex.php" class="dashboard-card boss-card">
            <i class="fa-solid fa-user-shield card-icon"></i>
            <h3 style="color: inherit;">Administrator Settings</h3>
        </a>
        <?php endif; ?>

    </div>
</div>

<?php require 'footer.php'; ?>