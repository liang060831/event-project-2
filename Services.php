<?php
session_start();
require_once 'db.php'; // 因为在外面一层，所以直接引用 db.php

// =========================================================================
// ⭐ 1. AJAX 接口逻辑：只负责输出 HTML 卡片，然后退出
// =========================================================================
if (isset($_GET['ajax']) && $_GET['ajax'] == 1) {
    $where_clauses = ["s.status = 'active'"]; // 强制只显示 active 的数据
    $params = [];

    $filter_category = $_GET['category_id'] ?? '';
    if ($filter_category !== '') {
        $where_clauses[] = "s.category_id = ?";
        $params[] = $filter_category;
    }

    $where_sql = implode(' AND ', $where_clauses);

    $sql = "SELECT s.*, c.category_name 
            FROM services s 
            LEFT JOIN categories c ON s.category_id = c.category_id 
            WHERE $where_sql 
            ORDER BY s.created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $services = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($services)) {
        echo '<div class="col-12 text-center py-5 text-muted"><h4>No services found in this category.</h4></div>';
    } else {
        foreach ($services as $row) {
            // 把整行数据转成 JSON，安全地塞进按钮的 data 属性里，方便 JS 读取
            $service_data = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8');
            $cover_img = $row['cover_image'] ? "Uploads/" . htmlspecialchars($row['cover_image']) : "https://via.placeholder.com/400x250?text=No+Image";
            
            echo '
            <div class="col-md-4 col-sm-6 mb-4">
                <div class="card h-100 shadow-sm border-0 service-card">
                    <img src="' . $cover_img . '" class="card-img-top" alt="..." style="height: 200px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <span class="badge bg-primary mb-2 align-self-start">' . htmlspecialchars($row['category_name']) . '</span>
                        <h5 class="card-title text-truncate">' . htmlspecialchars($row['title']) . '</h5>
                        <p class="card-text text-muted small text-truncate" style="max-height: 40px;">' . htmlspecialchars(strip_tags($row['description'])) . '</p>
                        <button class="btn btn-outline-dark mt-auto view-details-btn" data-service="' . $service_data . '">
                            View Details
                        </button>
                    </div>
                </div>
            </div>';
        }
    }
    exit; // AJAX 请求到这里就必须停止，不要输出 header 和 footer
}
// =========================================================================

// 获取所有分类供 Search Bar 使用
$categories = $pdo->query("SELECT * FROM categories ORDER BY category_name ASC")->fetchAll();

include 'header.php';
?>

<!-- 引入 Bootstrap 5 (如果你的 header 没包含的话) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    /* 给卡片加一点悬浮动画 */
    .service-card { transition: transform 0.3s ease, box-shadow 0.3s ease; }
    .service-card:hover { transform: translateY(-5px); box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important; }
    
    /* 详情弹窗里的图片样式 */
    .detail-img { width: 100%; height: 150px; object-fit: cover; border-radius: 8px; cursor: pointer; transition: 0.3s; margin-bottom: 15px; }
    .detail-img:hover { opacity: 0.8; box-shadow: 0 4px 8px rgba(0,0,0,0.2); }
</style>

<div class="container py-5">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="fw-bold mb-0">Our Services</h2>
            <p class="text-muted">Discover what we offer</p>
        </div>
        
        <!-- Search Bar (Category Filter) -->
        <div class="col-md-6 text-md-end">
            <form id="filterForm" class="d-inline-flex align-items-center w-100 justify-content-md-end">
                <label class="me-2 fw-bold text-nowrap">Filter by:</label>
                <select id="categoryFilter" class="form-select w-auto me-2" style="min-width: 200px;">
                    <option value="">All Categories</option>
                    <?php foreach($categories as $cat): ?>
                        <option value="<?= $cat['category_id'] ?>">
                            <?= htmlspecialchars($cat['category_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="button" id="resetBtn" class="btn btn-secondary text-nowrap">Reset</button>
            </form>
        </div>
    </div>

    <!-- 骨架屏加载提示 (Loading) -->
    <div id="loading" class="text-center py-5" style="display: none;">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>

    <!-- 放置 AJAX 获取的卡片列表 -->
    <div class="row" id="servicesGrid">
        <!-- JS 会把内容塞到这里 -->
    </div>
</div>

<!-- ================= 1. Service Details Modal (所有详情弹窗) ================= -->
<div class="modal fade" id="detailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <h4 class="modal-title fw-bold" id="modalTitle">Service Title</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pt-2">
                <span class="badge bg-primary mb-3" id="modalCategory">Category</span>
                <p id="modalDescription" class="text-secondary" style="white-space: pre-wrap;"></p>
                
                <hr>
                <h5 class="fw-bold mb-3">Gallery</h5>
                <div class="row" id="modalImagesContainer">
                    <!-- JS 会把存在的小照片放进这个容器 -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ================= 2. Lightbox Modal (点击图片放大的弹窗) ================= -->
<div class="modal fade" id="lightboxModal" tabindex="-1" style="z-index: 1060;"> <!-- z-index设高一点，盖住详情弹窗 -->
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-body text-center position-relative">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal"></button>
                <img id="lightboxImg" src="" class="img-fluid rounded shadow-lg" style="max-height: 85vh;">
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- ================= AJAX 与交互脚本 ================= -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    const servicesGrid = document.getElementById('servicesGrid');
    const categoryFilter = document.getElementById('categoryFilter');
    const loading = document.getElementById('loading');
    const resetBtn = document.getElementById('resetBtn');

    // 初始化 Modals
    const detailsModal = new bootstrap.Modal(document.getElementById('detailsModal'));
    const lightboxModal = new bootstrap.Modal(document.getElementById('lightboxModal'));

    // 1. 获取数据的 AJAX 函数
    function loadServices() {
        const catId = categoryFilter.value;
        servicesGrid.style.display = 'none';
        loading.style.display = 'block';

        fetch(`services.php?ajax=1&category_id=${catId}`)
            .then(response => response.text())
            .then(html => {
                servicesGrid.innerHTML = html;
                loading.style.display = 'none';
                servicesGrid.style.display = 'flex';
            })
            .catch(error => console.error('Error fetching data:', error));
    }

    // 页面加载完毕后第一次加载数据
    loadServices();

    // 2. 监听下拉选单切换
    categoryFilter.addEventListener('change', loadServices);

    // 3. 监听 Reset 按钮
    resetBtn.addEventListener('click', function() {
        categoryFilter.value = '';
        loadServices();
    });

    // 4. 事件代理：监听卡片上的 "View Details" 按钮点击
    servicesGrid.addEventListener('click', function(e) {
        if (e.target.closest('.view-details-btn')) {
            const btn = e.target.closest('.view-details-btn');
            // 获取之前塞进 button 里面的 JSON 数据
            const serviceData = JSON.parse(btn.getAttribute('data-service'));
            
            // 填充文字信息
            document.getElementById('modalTitle').textContent = serviceData.title;
            document.getElementById('modalCategory').textContent = serviceData.category_name;
            document.getElementById('modalDescription').textContent = serviceData.description;

            // 处理图片 (动态生成存在的图片)
            const imgContainer = document.getElementById('modalImagesContainer');
            imgContainer.innerHTML = ''; // 清空之前的图片
            
            const imageKeys = ['cover_image', 'image_1', 'image_2', 'image_3'];
            imageKeys.forEach(key => {
                if (serviceData[key]) {
                    const imgSrc = 'Uploads/' + serviceData[key];
                    const imgHtml = `
                        <div class="col-6 col-md-4">
                            <img src="${imgSrc}" class="detail-img" onclick="openLightbox('${imgSrc}')" alt="Service Image">
                        </div>
                    `;
                    imgContainer.insertAdjacentHTML('beforeend', imgHtml);
                }
            });

            // 如果连一张照片都没有，显示个提示
            if (imgContainer.innerHTML === '') {
                imgContainer.innerHTML = '<div class="col-12"><p class="text-muted">No images available.</p></div>';
            }

            // 打开详情弹窗
            detailsModal.show();
        }
    });
});

// 5. 放大图片的 Lightbox 函数 (供 img onclick 呼叫)
function openLightbox(src) {
    document.getElementById('lightboxImg').src = src;
    const lightboxModal = new bootstrap.Modal(document.getElementById('lightboxModal'));
    lightboxModal.show();
}
</script>

<?php include 'footer.php'; ?>