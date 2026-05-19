<?php
require 'header.php';
require '../../db.php';

$totalAdmins = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();
$activeAdmins = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin' AND status = 'active'")->fetchColumn();
$totalCategories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$totalEvents = $pdo->query("SELECT COUNT(*) FROM events")->fetchColumn();
$activeEvents = $pdo->query("SELECT COUNT(*) FROM events WHERE status = 'active'")->fetchColumn();
?>

<div class="card">

    <h1>Welcome Boss</h1>

    <p>This dashboard can manage admins, categories, and events.</p>

    <hr>

    <h3>Quick Actions</h3>
    <p>
        <a class="btn btn-green" href="UsersIndex.php">Manage Admins</a>
        <a class="btn btn-gray" href="../CategoriesIndex.php">Manage Categories</a>
        <a class="btn btn-gray" href="../Event_Index.php">Manage Events</a>
    </p>

    <hr>

    <h3>Quick Information</h3>

    <ul>
        <li>Total Admins: <?php echo htmlspecialchars($totalAdmins); ?></li>
        <li>Active Admins: <?php echo htmlspecialchars($activeAdmins); ?></li>
        <li>Total Categories: <?php echo htmlspecialchars($totalCategories); ?></li>
        <li>Total Events: <?php echo htmlspecialchars($totalEvents); ?></li>
        <li>Active Events: <?php echo htmlspecialchars($activeEvents); ?></li>
    </ul>

</div>

<?php
require 'footer.php';
?>
