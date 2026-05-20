<?php
// 安全拦截：确保只有 Boss 可以访问
require '../auth.php';
requireLogin(['boss']);
require '../header.php';
require '../../db.php';

$stmt = $pdo->prepare("SELECT * FROM users WHERE role = 'admin' ORDER BY created_at DESC");
$stmt->execute();
$admins = $stmt->fetchAll(PDO::FETCH_ASSOC);

$messages = [
    'created' => 'Admin account created successfully.',
    'updated' => 'Admin account updated successfully.',
];

$errors = [
    'duplicate' => 'That Gmail is already used by another account.',
    'missing' => 'Please fill in all required fields.',
    'failed' => 'Something went wrong. Please try again.',
];
?>

<!-- 引入 FontAwesome 图标库 -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* 页面基础布局 */
    .admin-wrapper {
        font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        max-width: 1200px;
        margin: 2rem auto;
        padding: 0 1.5rem;
    }

    /* 顶部导航与标题区 */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }

    .page-header h2 {
        margin: 0;
        color: #2c3e50;
        font-size: 1.8rem;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .header-actions {
        display: flex;
        gap: 15px;
        align-items: center;
    }

    .btn {
        padding: 0.6rem 1.2rem;
        border-radius: 8px;
        font-size: 0.95rem;
        font-weight: 600;
        cursor: pointer;
        border: none;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
    }

    .btn-back { background: #f1f2f6; color: #2f3640; }
    .btn-back:hover { background: #dfe4ea; }
    
    .btn-primary { background: #3498db; color: #fff; }
    .btn-primary:hover { background: #2980b9; transform: translateY(-2px); box-shadow: 0 4px 10px rgba(52, 152, 219, 0.3); }
    
    .btn-edit { background: #f39c12; color: white; padding: 0.4rem 0.8rem; font-size: 0.85rem; }
    .btn-edit:hover { background: #d68910; }

    /* 通知栏提示 */
    .alert { padding: 1rem 1.2rem; border-radius: 8px; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 10px; font-weight: 500; }
    .alert-success { background: #e8f8f5; color: #16a085; border: 1px solid #1abc9c; }
    .alert-danger { background: #fdedec; color: #c0392b; border: 1px solid #e74c3c; }

    /* 现代化表格容器 */
    .table-container {
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }

    table { width: 100%; border-collapse: collapse; text-align: left; }
    th { background: #f8f9fa; color: #7f8c8d; font-weight: 600; padding: 1rem 1.5rem; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.5px; border-bottom: 2px solid #ecf0f1; }
    td { padding: 1.2rem 1.5rem; color: #2c3e50; border-bottom: 1px solid #ecf0f1; vertical-align: middle; }
    tbody tr:hover { background-color: #fdfdfd; }
    tbody tr:last-child td { border-bottom: none; }

    /* 状态徽章 */
    .status-badge { padding: 0.4rem 0.8rem; border-radius: 30px; font-size: 0.8rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; display: inline-block; }
    .badge-active { background: #d1fae5; color: #065f46; }
    .badge-disabled { background: #fee2e2; color: #991b1b; }

    /* 弹窗样式 */
    .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); backdrop-filter: blur(4px); }
    .modal-content { background-color: white; margin: 5% auto; padding: 2rem; border-radius: 12px; width: 450px; max-width: 90%; box-shadow: 0 15px 30px rgba(0,0,0,0.2); animation: slideDown 0.3s ease-out; position: relative; }
    
    @keyframes slideDown { from { transform: translateY(-20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

    .close-btn { position: absolute; right: 1.5rem; top: 1.5rem; font-size: 1.5rem; cursor: pointer; color: #95a5a6; border: none; background: none; transition: color 0.2s; }
    .close-btn:hover { color: #e74c3c; }

    .modal-content h3 { margin-top: 0; margin-bottom: 1.5rem; color: #2c3e50; display: flex; align-items: center; gap: 10px; }
    
    .form-group { margin-bottom: 1.2rem; }
    .form-group label { display: block; margin-bottom: 0.5rem; font-weight: 600; color: #34495e; font-size: 0.9rem; }
    .form-group input, .form-group select { width: 100%; padding: 0.8rem 1rem; border: 1px solid #dfe6e9; border-radius: 8px; box-sizing: border-box; font-size: 0.95rem; transition: border-color 0.3s; }
    .form-group input:focus, .form-group select:focus { outline: none; border-color: #3498db; box-shadow: 0 0 5px rgba(52, 152, 219, 0.3); }
    .modal-content .btn { width: 100%; justify-content: center; margin-top: 10px; padding: 0.8rem; font-size: 1rem; }
</style>

<div class="admin-wrapper">
    
    <!-- 头部区域 -->
    <div class="page-header">
        <h2><i class="fa-solid fa-users-gear" style="color: #3498db;"></i> Manage Administrators</h2>
        <div class="header-actions">
            <!-- 路径已经更新为指向合并后的 dashboard.php -->
            <a href="../dashboard.php" class="btn btn-back"><i class="fa-solid fa-arrow-left"></i> Back to Dashboard</a>
            <button class="btn btn-primary" onclick="openModal('createModal')"><i class="fa-solid fa-plus"></i> Add New Admin</button>
        </div>
    </div>

    <!-- 提示信息 -->
    <?php if (isset($_GET['msg'], $messages[$_GET['msg']])): ?>
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars($messages[$_GET['msg']]); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'], $errors[$_GET['error']])): ?>
        <div class="alert alert-danger">
            <i class="fa-solid fa-circle-exclamation"></i> <?php echo htmlspecialchars($errors[$_GET['error']]); ?>
        </div>
    <?php endif; ?>

    <!-- 数据表格 -->
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Email Address</th>
                    <th>Status</th>
                    <th>Date Created</th>
                    <th style="text-align: center;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($admins)): ?>
                    <tr><td colspan="5" style="text-align:center; padding: 2rem; color: #7f8c8d;">No admins found.</td></tr>
                <?php else: ?>
                    <?php foreach ($admins as $admin): ?>
                    <tr>
                        <td style="font-weight: 600; color: #7f8c8d;">#<?php echo htmlspecialchars($admin['user_id']); ?></td>
                        <td>
                            <i class="fa-solid fa-envelope" style="color: #bdc3c7; margin-right: 8px;"></i>
                            <?php echo htmlspecialchars($admin['gmail']); ?>
                        </td>
                        <td>
                            <span class="status-badge <?php echo $admin['status'] == 'active' ? 'badge-active' : 'badge-disabled'; ?>">
                                <?php echo ucfirst(htmlspecialchars($admin['status'])); ?>
                            </span>
                        </td>
                        <td><i class="fa-regular fa-clock" style="color: #bdc3c7; margin-right: 5px;"></i> <?php echo date('M d, Y', strtotime($admin['created_at'])); ?></td>
                        <td style="text-align: center;">
                            <button class="btn btn-edit" 
                                onclick='openEditModal(<?php echo json_encode((int) $admin["user_id"]); ?>, <?php echo json_encode($admin["gmail"]); ?>, <?php echo json_encode($admin["status"]); ?>)'>
                                <i class="fa-solid fa-pen-to-square"></i> Edit
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- 添加管理员弹窗 -->
<div id="createModal" class="modal">
    <div class="modal-content">
        <button class="close-btn" onclick="closeModal('createModal')"><i class="fa-solid fa-xmark"></i></button>
        <h3><i class="fa-solid fa-user-plus" style="color: #3498db;"></i> Add New Admin</h3>
        <form action="UsersCreate.php" method="POST">
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="gmail" required placeholder="admin@example.com">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="Enter secure password">
            </div>
            <button type="submit" class="btn btn-primary">Create Account</button>
        </form>
    </div>
</div>

<!-- 编辑管理员弹窗 -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <button class="close-btn" onclick="closeModal('editModal')"><i class="fa-solid fa-xmark"></i></button>
        <h3><i class="fa-solid fa-user-pen" style="color: #f39c12;"></i> Edit Admin Settings</h3>
        <form action="UsersEdit.php" method="POST">
            <input type="hidden" name="user_id" id="edit_user_id">

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="gmail" id="edit_gmail" required>
            </div>
            <div class="form-group">
                <label>New Password <small style="color:#95a5a6; font-weight:normal;">(Leave blank to keep current)</small></label>
                <input type="password" name="password" placeholder="New password">
            </div>
            <div class="form-group">
                <label>Account Status</label>
                <select name="status" id="edit_status">
                    <option value="active">Active (Can login)</option>
                    <option value="disabled">Disabled (Cannot login)</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="background:#f39c12;">Save Changes</button>
        </form>
    </div>
</div>

<script>
    function openModal(modalId) {
        document.getElementById(modalId).style.display = 'block';
    }

    function closeModal(modalId) {
        document.getElementById(modalId).style.display = 'none';
    }

    function openEditModal(id, gmail, status) {
        document.getElementById('edit_user_id').value = id;
        document.getElementById('edit_gmail').value = gmail;
        document.getElementById('edit_status').value = status;
        openModal('editModal');
    }

    window.onclick = function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.style.display = 'none';
        }
    }
</script>

<?php require '../footer.php'; ?>