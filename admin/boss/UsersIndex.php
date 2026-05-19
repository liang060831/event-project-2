<?php
require 'header.php';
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

<style>
    .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); }
    .modal-content { background-color: white; margin: 8% auto; padding: 25px; border-radius: 8px; width: 420px; max-width: calc(100% - 32px); box-shadow: 0 4px 15px rgba(0,0,0,0.2); }
    .close-btn { float: right; font-size: 24px; cursor: pointer; color: #aaa; border: none; background: none; margin-top: -10px; width: auto; padding: 0; }
    .close-btn:hover { color: #333; background: none; }
    .form-group { margin-bottom: 15px; }
    .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
    .form-group input, .form-group select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
    .notice { padding: 10px 12px; border-radius: 5px; margin-bottom: 16px; }
    .notice-ok { background: #e8f6ee; color: #1f6b3a; border: 1px solid #9fd8b5; }
    .notice-error { background: #fdecec; color: #8a2424; border: 1px solid #f3b2b2; }
</style>

<div class="container">
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; gap: 16px;">
            <h3 style="margin:0;">Manage Admins</h3>
            <a href="dashboard.php">Home</a>
            <button class="btn btn-green" style="width:auto;" onclick="openModal('createModal')">+ Add Admin</button>
        </div>

        <?php if (isset($_GET['msg'], $messages[$_GET['msg']])): ?>
            <div class="notice notice-ok"><?php echo htmlspecialchars($messages[$_GET['msg']]); ?></div>
        <?php endif; ?>

        <?php if (isset($_GET['error'], $errors[$_GET['error']])): ?>
            <div class="notice notice-error"><?php echo htmlspecialchars($errors[$_GET['error']]); ?></div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Gmail</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($admins as $admin): ?>
                <tr>
                    <td><?php echo htmlspecialchars($admin['user_id']); ?></td>
                    <td><?php echo htmlspecialchars($admin['gmail']); ?></td>
                    <td>
                        <span class="<?php echo $admin['status'] == 'active' ? 'badge-active' : 'badge-disabled'; ?>">
                            <?php echo ucfirst(htmlspecialchars($admin['status'])); ?>
                        </span>
                    </td>
                    <td><?php echo htmlspecialchars($admin['created_at']); ?></td>
                    <td>
                        <button
                            class="btn btn-gray"
                            style="width:auto;"
                            onclick='openEditModal(<?php echo json_encode((int) $admin["user_id"]); ?>, <?php echo json_encode($admin["gmail"]); ?>, <?php echo json_encode($admin["status"]); ?>)'
                        >Edit</button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="createModal" class="modal">
    <div class="modal-content">
        <button class="close-btn" onclick="closeModal('createModal')">&times;</button>
        <h3>Add New Admin</h3>
        <form action="UsersCreate.php" method="POST">
            <div class="form-group">
                <label>Gmail</label>
                <input type="email" name="gmail" required placeholder="admin@example.com">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="Enter password">
            </div>
            <button type="submit" class="btn btn-green" style="width: 100%;">Create Admin</button>
        </form>
    </div>
</div>

<div id="editModal" class="modal">
    <div class="modal-content">
        <button class="close-btn" onclick="closeModal('editModal')">&times;</button>
        <h3>Edit Admin</h3>
        <form action="UsersEdit.php" method="POST">
            <input type="hidden" name="user_id" id="edit_user_id">

            <div class="form-group">
                <label>Gmail</label>
                <input type="email" name="gmail" id="edit_gmail" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Leave blank to keep current password">
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status" id="edit_status">
                    <option value="active">Active</option>
                    <option value="disabled">Disabled</option>
                </select>
            </div>
            <button type="submit" class="btn btn-green" style="width: 100%;">Save Changes</button>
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

<?php require 'footer.php'; ?>
