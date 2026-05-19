<?php
session_start();
require '../db.php';

$error = '';

function loginUser($userId, $role, $gmail) {
    $_SESSION['user_id'] = $userId;
    $_SESSION['role'] = $role;
    $_SESSION['gmail'] = $gmail;

    header($role === 'boss' ? "Location: boss/dashboard.php" : "Location: dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $gmail = trim($_POST['gmail'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE gmail = :gmail LIMIT 1");
    $stmt->execute(['gmail' => $gmail]);
    $user = $stmt->fetch();

    if (!$user) {
        $error = "Cannot find this Gmail account.";
    } elseif ($user['status'] === 'disabled') {
        $error = "This account is disabled.";
    } elseif (!password_verify($password, $user['password'])) {
        $error = "Wrong password. Please try again.";
    } elseif (!in_array($user['role'], ['boss', 'admin'], true)) {
        $error = "You do not have permission to enter the admin panel.";
    } else {
        loginUser($user['user_id'], $user['role'], $user['gmail']);
    }
}

require 'header.php';
?>

<div class="container login-card">

    <h3>Admin Login</h3>
    <p class="login-help">Use an active boss/admin account from the database.</p>

    <?php if ($error): ?>
        <div class="error-msg">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="login.php">

        <label>Email (Gmail)</label>
        <input type="email" name="gmail" required placeholder="admin@gmail.com" autocomplete="email">

        <label>Password</label>
        <input type="password" name="password" required placeholder="Enter password" autocomplete="current-password">

        <button type="submit">Login</button>

    </form>

</div>

<?php require 'footer.php'; ?>
