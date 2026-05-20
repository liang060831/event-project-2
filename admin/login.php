<?php
session_start();
require '../db.php';

$error = '';

function loginUser($userId, $role, $gmail) {
    $_SESSION['user_id'] = $userId;
    $_SESSION['role'] = $role;
    $_SESSION['gmail'] = $gmail;

    // 统一跳转到整合后的 dashboard
    header("Location: dashboard.php");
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
    } elseif (isset($user['status']) && $user['status'] === 'disabled') {
        $error = "This account is disabled. Please contact the boss.";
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

<style>
    /* Modern Login UI */
    .login-container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 80vh;
        font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .modern-login-card {
        background: #ffffff;
        width: 100%;
        max-width: 420px;
        padding: 3rem 2.5rem;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        border: 1px solid rgba(0,0,0,0.05);
    }

    .modern-login-card h3 {
        margin: 0 0 0.5rem 0;
        color: #2c3e50;
        font-size: 1.8rem;
        font-weight: 700;
        text-align: center;
    }

    .login-subtitle {
        text-align: center;
        color: #7f8c8d;
        font-size: 0.95rem;
        margin-bottom: 2rem;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        color: #34495e;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .form-group input {
        width: 100%;
        padding: 0.8rem 1rem;
        border: 1.5px solid #dfe6e9;
        border-radius: 8px;
        font-size: 1rem;
        color: #2c3e50;
        transition: all 0.3s ease;
        box-sizing: border-box;
    }

    .form-group input:focus {
        border-color: #3498db;
        box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.15);
        outline: none;
    }

    .btn-login {
        width: 100%;
        padding: 0.9rem;
        background: #3498db;
        color: #ffffff;
        border: none;
        border-radius: 8px;
        font-size: 1.05rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-top: 1rem;
    }

    .btn-login:hover {
        background: #2980b9;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(41, 128, 185, 0.3);
    }

    .modern-error-msg {
        background: #fdf0ed;
        color: #e74c3c;
        padding: 1rem;
        border-radius: 8px;
        font-size: 0.9rem;
        font-weight: 500;
        margin-bottom: 1.5rem;
        border-left: 4px solid #e74c3c;
        display: flex;
        align-items: center;
        gap: 10px;
    }
</style>

<div class="login-container">
    <div class="modern-login-card">
        <h3>Welcome Back</h3>
        <p class="login-subtitle">Sign in to the administration panel</p>

        <?php if ($error): ?>
            <div class="modern-error-msg">
                <i class="fa-solid fa-circle-exclamation"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="gmail" required placeholder="admin@helloworld.com" autocomplete="email">
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="Enter your password" autocomplete="current-password">
            </div>

            <button type="submit" class="btn-login">Sign In</button>
        </form>
    </div>
</div>

<?php require 'footer.php'; ?>