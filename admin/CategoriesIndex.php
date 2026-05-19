<?php
require 'auth.php';
requireLogin(['admin', 'boss']);
require 'header.php'; // 引入你的头部
require '../db.php';  // 引入数据库连接 (根据实际情况调整路径)

// 获取所有分类
$stmt = $pdo->query("SELECT * FROM categories ORDER BY created_at DESC");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
    /* 弹窗样式 */
    .modal { display: none; position: fixed; z-index: 1050; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); }
    .modal-content { background-color: #fff; margin: 5% auto; padding: 25px; border-radius: 8px; width: 450px; box-shadow: 0 5px 15px rgba(0,0,0,0.3); }
    .close-btn { float: right; font-size: 24px; font-weight: bold; cursor: pointer; color: #888; border: none; background: none; margin-top: -10px; }
    .close-btn:hover { color: #333; }
    .form-group { margin-bottom: 15px; }
    .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
    .form-group input { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
    .btn-blue { background-color: #007bff; color: white; padding: 8px 15px; border: none; border-radius: 4px; cursor: pointer; }
    .btn-gray { background-color: #6c757d; color: white; padding: 5px 10px; border: none; border-radius: 4px; cursor: pointer; }
    .alert { padding: 10px; background: #f8d7da; color: #721c24; margin-bottom: 15px; border-radius: 4px; }
</style>

<div class="container" style="padding: 30px;">
    <?php if (isset($_GET['error']) && $_GET['error'] == 'duplicate'): ?>
        <div class="alert">Oops! 类别名字或 Slug 已经存在，请换一个哦！</div>
    <?php endif; ?>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <a href="<?= dashboardLink() ?>">BACK to home</a>
        <h2>Manage Categories</h2>
        <button class="btn-blue" onclick="openModal('createModal')">+ Add Category</button>
    </div>

    <table style="width: 100%; border-collapse: collapse; background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
        <thead style="background: #f4f4f4;">
            <tr>
                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #ddd;">ID</th>
                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #ddd;">Image</th>
                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #ddd;">Name</th>
                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #ddd;">Slug</th>
                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #ddd;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $cat): ?>
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 12px;"><?= $cat['category_id'] ?></td>
                <td style="padding: 12px;">
                    <?php if ($cat['category_image']): ?>
                        <img src="../<?= htmlspecialchars($cat['category_image']) ?>" alt="img" style="height: 50px; border-radius: 5px;">
                    <?php else: ?>
                        <span style="color: #999;">No Image</span>
                    <?php endif; ?>
                </td>
                <td style="padding: 12px;"><strong><?= htmlspecialchars($cat['category_name']) ?></strong></td>
                <td style="padding: 12px; color: #666;"><?= htmlspecialchars($cat['slug']) ?></td>
                <td style="padding: 12px;">
                    <button class="btn-gray" onclick="openEditModal(
                        <?= $cat['category_id'] ?>, 
                        '<?= htmlspecialchars(addslashes($cat['category_name'])) ?>',
                        '<?= htmlspecialchars(addslashes($cat['category_image'])) ?>'
                    )">✏️ Edit</button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div id="createModal" class="modal">
    <div class="modal-content">
        <button class="close-btn" onclick="closeModal('createModal')">&times;</button>
        <h3>Add New Category</h3>
        <form action="CategoriesCreate.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Category Name:</label>
                <input type="text" name="category_name" required placeholder="e.g. Smart Watches">
            </div>
            <div class="form-group">
                <label>Upload Image:</label>
                <input 
                    type="file" 
                    name="category_image" 
                    accept="image/*"
                    required
                    onchange="previewCreateImage(event)"
                >

                <img 
                    id="create_preview"
                    src=""
                    style="
                    width:100%;
                    margin-top:10px;
                    display:none;
                    border-radius:8px;
                    "
                >
            </div>
            <button type="submit" class="btn-blue" style="width: 100%; margin-top: 10px;">Save Category</button>
        </form>
    </div>
</div>

<div id="editModal" class="modal">
    <div class="modal-content">
        <button class="close-btn" onclick="closeModal('editModal')">&times;</button>
        <h3>Edit Category</h3>
        <form action="CategoriesEdit.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="category_id" id="edit_category_id">
            <input type="hidden" name="old_image" id="edit_old_image">
            
            <div class="form-group">
                <label>Category Name:</label>
                <input type="text" name="category_name" id="edit_category_name" required>
            </div>
            <div class="form-group">
                <label>Update Image (Leave empty to keep current):</label>
                <input 
    type="file" 
    name="category_image" 
    accept="image/*"
    onchange="previewEditImage(event)"
>

<img 
    id="edit_preview"
    src=""
    style="
        width:100%;
        margin-top:10px;
        border-radius:8px;
    "
>
                <small style="color: #666; display: block; margin-top: 5px;">Current: <span id="current_image_text"></span></small>
            </div>
            <button type="submit" class="btn-blue" style="width: 100%; margin-top: 10px;">Update Changes</button>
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

    function openEditModal(id, name, image) {
        document.getElementById('edit_category_id').value = id;
        document.getElementById('edit_category_name').value = name;
        document.getElementById('edit_old_image').value = image;
        document.getElementById('current_image_text').innerText = image ? image : 'None';
        if(image){
    document.getElementById('edit_preview').src = '../' + image;
}else{
    document.getElementById('edit_preview').src = '';
}
        openModal('editModal');
    }

    window.onclick = function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.style.display = "none";
        }
    }
    function previewCreateImage(event){

    const reader = new FileReader();

    reader.onload = function(){

        const output = document.getElementById('create_preview');

        output.src = reader.result;
        output.style.display = 'block';
    }

    reader.readAsDataURL(event.target.files[0]);
}

function previewEditImage(event){

    const reader = new FileReader();

    reader.onload = function(){

        const output = document.getElementById('edit_preview');

        output.src = reader.result;
    }

    reader.readAsDataURL(event.target.files[0]);
}
</script>

<?php require 'footer.php'; ?>
