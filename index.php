<?php
session_start();
require 'db.php';

// ==========================================
// 1. 获取 Events (最新活动)
// ==========================================
$featuredStmt = $pdo->query("
    SELECT e.event_id, e.title, e.slug, e.short_description, e.location, e.price, e.cover_image, e.featured, c.category_name
    FROM events e
    LEFT JOIN categories c ON e.category_id = c.category_id
    WHERE e.status = 'active'
    ORDER BY e.featured = 'yes' DESC, e.created_at DESC
    LIMIT 8
");
$events = $featuredStmt->fetchAll();

// ==========================================
// 2. 获取 Services (服务项目)
// ==========================================
$servicesStmt = $pdo->query("
    SELECT s.service_id, s.title, s.cover_image, s.description, c.slug AS cat_slug, c.category_name 
    FROM services s
    LEFT JOIN categories c ON s.category_id = c.category_id
    WHERE s.status = 'active'
    ORDER BY s.created_at DESC
    LIMIT 10
");
$services = $servicesStmt->fetchAll();

// ==========================================
// 3. 获取 Clients (合作客户 - 最高星级排前面，但不显示星星)
// ==========================================
$clientsStmt = $pdo->query("
    SELECT client_name, MAX(client_logo) as client_logo, MAX(rating) as max_rating 
    FROM clients 
    WHERE status = 'active' 
    GROUP BY client_name 
    ORDER BY max_rating DESC, MAX(created_at) DESC
    LIMIT 15
");
$clients = $clientsStmt->fetchAll();

// ==========================================
// 图片路径处理函数
// ==========================================
function assetPath($imagePath, $folder = '') {
    if (empty($imagePath)) return '';
    if (preg_match('/^(https?:)?\/\//', $imagePath) || strpos($imagePath, 'Uploads/') === 0) {
        return $imagePath;
    }
    // 如果没有斜杠结尾，补上
    if (!empty($folder) && substr($folder, -1) !== '/') {
        $folder .= '/';
    }
    return 'Uploads/' . $folder . $imagePath;
}
?>

<?php include 'header.php'; ?>

<!-- 引入高级字体与 Icon -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<style>
    /* ==============================================================
       全局与基础 UI 设定
       ============================================================== */
    body { font-family: 'Poppins', sans-serif; background-color: #fcfcfc; overflow-x: hidden; margin: 0; }
    
    .section-header { text-align: center; margin-bottom: 50px; margin-top: 80px; }
    .section-header .eyebrow { 
        font-size: 0.9rem; font-weight: 600; color: #3b82f6; 
        text-transform: uppercase; letter-spacing: 3px; margin-bottom: 12px; display: block; 
    }
    .section-header h2 { 
        font-family: 'Playfair Display', serif; font-size: 3rem; color: #1e293b; font-weight: 700; 
    }

    /* ==============================================================
       丝滑滚动轨道 (Infinite Marquee)
       ============================================================== */
    .slider-container { width: 100%; overflow: hidden; position: relative; padding: 20px 0; }
    
    .slider-container::before, .slider-container::after {
        content: ''; position: absolute; top: 0; width: 150px; height: 100%; z-index: 2; pointer-events: none;
    }
    .slider-container::before { left: 0; background: linear-gradient(to right, #fcfcfc 0%, transparent 100%); }
    .slider-container::after { right: 0; background: linear-gradient(to left, #fcfcfc 0%, transparent 100%); }

    .slider-track { display: flex; gap: 30px; width: max-content; }
    .slider-track:hover { animation-play-state: paused !important; }

    .scroll-left { animation: scrollLeft 40s linear infinite; }
    .scroll-right { animation: scrollRight 40s linear infinite; }

    @keyframes scrollLeft {
        0% { transform: translateX(0); }
        100% { transform: translateX(calc(-50% - 15px)); }
    }
    @keyframes scrollRight {
        0% { transform: translateX(calc(-50% - 15px)); }
        100% { transform: translateX(0); }
    }

    /* ==============================================================
       卡片设计 (Glassmorphism + 悬浮浮雕)
       ============================================================== */
    .wow-card {
        width: 340px; background: #fff; border-radius: 16px; overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03); transition: all 0.4s ease;
        border: 1px solid rgba(0,0,0,0.02); cursor: pointer; text-decoration: none !important;
        display: block; color: inherit;
    }
    .wow-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.08); }

    .wow-card-img-wrap { width: 100%; height: 220px; overflow: hidden; position: relative; }
    .wow-card-img-wrap img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s ease; }
    .wow-card:hover .wow-card-img-wrap img { transform: scale(1.08); }

    .wow-card-badge {
        position: absolute; top: 15px; right: 15px; background: rgba(255,255,255,0.95); backdrop-filter: blur(5px);
        padding: 6px 14px; border-radius: 30px; font-size: 0.75rem; font-weight: 600; color: #1e293b; letter-spacing: 1px;
    }

    .wow-card-body { padding: 25px; }
    .wow-card-body h3 { font-size: 1.25rem; font-weight: 700; color: #0f172a; margin-bottom: 10px; line-height: 1.4; }
    .wow-card-body p { font-size: 0.9rem; color: #64748b; margin-bottom: 0; line-height: 1.6; }

    /* Client 专属卡片 (去掉星星) */
    .client-card {
        width: 260px; padding: 40px 20px; text-align: center; border-radius: 16px; background: #fff;
        box-shadow: 0 10px 20px rgba(0,0,0,0.02); border: 1px solid #f1f5f9; transition: all 0.4s ease;
    }
    .client-card:hover { transform: translateY(-8px); box-shadow: 0 15px 30px rgba(0,0,0,0.06); }
    .client-logo { width: 110px; height: 110px; object-fit: contain; filter: grayscale(100%) opacity(80%); transition: 0.4s; margin-bottom: 20px; }
    .client-card:hover .client-logo { filter: grayscale(0%) opacity(100%); transform: scale(1.1); }
    .client-name { font-size: 1.05rem; font-weight: 600; color: #334155; letter-spacing: 1px; }

    /* ==============================================================
       高级 Hero Section (漂浮照片墙 Masonry Effect)
       ============================================================== */
    .hero-creative {
        position: relative;
        width: 100%;
        min-height: 90vh;
        background-color: #f8fafc;
        display: flex;
        align-items: center;
        overflow: hidden;
    }

    /* 动态照片墙背景层 */
    .hero-gallery-bg {
        position: absolute;
        top: -10%; left: 0;
        width: 100%; height: 120%;
        display: flex;
        gap: 20px;
        opacity: 0.15; /* 透明度降低，当成背景，不会抢字体的风头 */
        transform: rotate(-10deg) scale(1.2); /* 倾斜一点，更有动态感 */
        pointer-events: none;
    }

    /* 单独的照片列，制造上下交错移动的效果 */
    .gallery-column {
        display: flex;
        flex-direction: column;
        gap: 20px;
        width: 300px;
        animation: marqueeVertical 40s linear infinite;
    }
    
    .gallery-column.reverse { animation-direction: reverse; }

    .gallery-column img {
        width: 100%;
        height: 350px;
        object-fit: cover;
        border-radius: 16px;
    }

    @keyframes marqueeVertical {
        0% { transform: translateY(0); }
        100% { transform: translateY(-50%); }
    }

    /* 前面的文字层 */
    .hero-creative-content {
        position: relative;
        z-index: 10;
        max-width: 800px;
        margin: 0 auto;
        text-align: center;
        padding: 0 20px;
    }

    .hero-creative-content h1 {
        font-family: 'Playfair Display', serif;
        font-size: 4.5rem;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.1;
        margin-bottom: 25px;
    }

    .hero-creative-content h1 span {
        color: #3b82f6; /* 主题蓝 */
        font-style: italic;
    }

    .hero-creative-content p {
        font-size: 1.25rem;
        color: #475569;
        margin-bottom: 40px;
    }

    .hero-tags {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 15px;
        margin-bottom: 40px;
    }

    .hero-tags span {
        background: #fff;
        color: #3b82f6;
        padding: 8px 20px;
        border-radius: 30px;
        font-size: 0.9rem;
        font-weight: 600;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
    }

</style>

<main>
    <!-- ================= HERO SECTION (动态事件照片墙) ================= -->
    <section class="hero-creative">
        
        <!-- 背景：动态浮动的 Event 照片列 -->
        <div class="hero-gallery-bg">
            <!-- Column 1 (向上滚) -->
            <div class="gallery-column">
                <img src="https://images.unsplash.com/photo-1511795409834-ef04bbd61622?w=600" alt="Wedding">
                <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=600" alt="Conference">
                <img src="https://images.unsplash.com/photo-1519671482749-fd098f3f2a56?w=600" alt="Exhibition">
                <!-- 复制一遍实现无缝 -->
                <img src="https://images.unsplash.com/photo-1511795409834-ef04bbd61622?w=600" alt="Wedding">
                <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=600" alt="Conference">
            </div>
            <!-- Column 2 (向下滚 reverse) -->
            <div class="gallery-column reverse">
                <img src="https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?w=600" alt="Party">
                <img src="https://images.unsplash.com/photo-1528605248644-14dd04022da1?w=600" alt="Team Building">
                <img src="https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?w=600" alt="Concert">
                <img src="https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?w=600" alt="Party">
                <img src="https://images.unsplash.com/photo-1528605248644-14dd04022da1?w=600" alt="Team Building">
            </div>
            <!-- Column 3 (向上滚) -->
            <div class="gallery-column">
                <img src="https://images.unsplash.com/photo-1511556532299-8f662fc26c06?w=600" alt="Crowd">
                <img src="https://images.unsplash.com/photo-1478146896981-b80fe463b330?w=600" alt="Stage">
                <img src="https://images.unsplash.com/photo-1505236858219-8359eb29e325?w=600" alt="Lighting">
                <img src="https://images.unsplash.com/photo-1511556532299-8f662fc26c06?w=600" alt="Crowd">
                <img src="https://images.unsplash.com/photo-1478146896981-b80fe463b330?w=600" alt="Stage">
            </div>
            <!-- Column 4 (向下滚 reverse) -->
            <div class="gallery-column reverse">
                <img src="https://images.unsplash.com/photo-1542382156909-9ae37b3f56fd?w=600" alt="Corporate">
                <img src="https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?w=600" alt="Workshop">
                <img src="https://images.unsplash.com/photo-1519167758481-83f550bb49b3?w=600" alt="Decor">
                <img src="https://images.unsplash.com/photo-1542382156909-9ae37b3f56fd?w=600" alt="Corporate">
                <img src="https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?w=600" alt="Workshop">
            </div>
            <!-- Column 5 (向上滚) -->
            <div class="gallery-column">
                <img src="https://images.unsplash.com/photo-1469371670807-013ccf25f16a?w=600" alt="Wedding Outdoor">
                <img src="https://images.unsplash.com/photo-1507504031003-b417219a0fde?w=600" alt="Festival">
                <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=600" alt="Live Event">
                <img src="https://images.unsplash.com/photo-1469371670807-013ccf25f16a?w=600" alt="Wedding Outdoor">
                <img src="https://images.unsplash.com/photo-1507504031003-b417219a0fde?w=600" alt="Festival">
            </div>
        </div>

        <div class="hero-creative-content">
            <span class="eyebrow" style="color:#3b82f6; font-weight:600; letter-spacing:2px; display:block; margin-bottom:15px;">Vigaran Event & Production</span>
            <h1>Crafting Unforgettable <span>Experiences</span></h1>
            <p>From breathtaking weddings to dynamic corporate events, explore the magic we bring to life.</p>
            
            <!-- 加入 Event 元素的 Tags -->
            <div class="hero-tags">
                <span><i class="bi bi-balloon-heart"></i> Weddings</span>
                <span><i class="bi bi-buildings"></i> Ground Breaking</span>
                <span><i class="bi bi-people"></i> Team Building</span>
                <span><i class="bi bi-easel"></i> Workshops</span>
                <span><i class="bi bi-mic"></i> Conferences</span>
            </div>

            <a class="btn btn-dark btn-lg px-5 py-3 rounded-pill fw-bold shadow" href="events.php" style="background:#3b82f6;">
                Explore Our Events
            </a>
        </div>
    </section>

    <!-- ================= 1. SERVICES (向左滚动) ================= -->
    <?php if (count($services) > 0): ?>
    <section class="page-wrap">
        <div class="section-header">
            <span class="eyebrow">What We Do</span>
            <h2>Our Premium Services</h2>
        </div>
        
        <div class="slider-container">
            <div class="slider-track scroll-left">
                <?php for($i=0; $i<2; $i++): ?>
                    <?php foreach ($services as $srv): ?>
                        <a href="Services.php?category_id=<?php echo urlencode($srv['cat_slug']); ?>" class="wow-card">
                            <div class="wow-card-img-wrap">
                                <?php if (!empty($srv['cover_image'])): ?>
                                    <img src="<?php echo htmlspecialchars(assetPath($srv['cover_image'])); ?>" alt="Service">
                                <?php else: ?>
                                    <img src="https://via.placeholder.com/400x300?text=Service" alt="No Image">
                                <?php endif; ?>
                                <div class="wow-card-badge"><?php echo htmlspecialchars($srv['category_name']); ?></div>
                            </div>
                            <div class="wow-card-body">
                                <h3><?php echo htmlspecialchars($srv['title']); ?></h3>
                                <p><?php echo htmlspecialchars(mb_strimwidth(strip_tags($srv['description']), 0, 80, '...')); ?></p>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php endfor; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- ================= 2. EVENTS (向右滚动 - 交错美感) ================= -->
    <?php if (count($events) > 0): ?>
    <section class="page-wrap" style="background-color: #ffffff; padding: 40px 0;">
        <div class="section-header">
            <span class="eyebrow">Our Portfolio</span>
            <h2>Latest & Featured Events</h2>
        </div>
        
        <div class="slider-container">
            <div class="slider-track scroll-right">
                <?php for($i=0; $i<2; $i++): ?>
                    <?php foreach ($events as $event): ?>
                        <a href="event-detail.php?slug=<?php echo urlencode($event['slug']); ?>" class="wow-card">
                            <div class="wow-card-img-wrap">
                                <?php if (!empty($event['cover_image'])): ?>
                                    <img src="<?php echo htmlspecialchars(assetPath($event['cover_image'])); ?>" alt="Event">
                                <?php else: ?>
                                    <img src="https://via.placeholder.com/400x300?text=Event" alt="No Image">
                                <?php endif; ?>
                                
                                <?php if ($event['featured'] === 'yes'): ?>
                                    <div class="wow-card-badge" style="background:#ef4444; color:#fff;">Featured</div>
                                <?php else: ?>
                                    <div class="wow-card-badge"><?php echo htmlspecialchars($event['category_name'] ?? 'Event'); ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="wow-card-body">
                                <h3><?php echo htmlspecialchars($event['title']); ?></h3>
                                <p class="mb-2" style="color:#3b82f6; font-size:0.85rem;"><i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($event['location'] ?? 'Various'); ?></p>
                                <p><?php echo htmlspecialchars(mb_strimwidth($event['short_description'], 0, 80, '...')); ?></p>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php endfor; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- ================= 3. CLIENTS (向左滚动 - 无星星版) ================= -->
    <?php if (count($clients) > 0): ?>
    <section class="page-wrap" style="padding-bottom: 80px;">
        <div class="section-header">
            <span class="eyebrow">Trusted By</span>
            <h2>Our Honored Clients</h2>
        </div>
        
        <div class="slider-container">
            <div class="slider-track scroll-left" style="animation-duration: 45s;">
                <?php for($i=0; $i<2; $i++): ?>
                    <?php foreach ($clients as $client): ?>
                        <div class="client-card">
                            <?php if(!empty($client['client_logo'])): ?>
                                <img src="<?php echo htmlspecialchars(assetPath($client['client_logo'], 'Client_Logo')); ?>" class="client-logo" alt="Client Logo">
                            <?php else: ?>
                                <div style="width:110px; height:110px; border-radius:50%; background:#f8fafc; border:1px solid #e2e8f0; display:flex; align-items:center; justify-content:center; margin: 0 auto 20px auto; font-family:'Playfair Display'; font-size:2.5rem; color:#94a3b8;">
                                    <?= strtoupper(substr($client['client_name'], 0, 1)) ?>
                                </div>
                            <?php endif; ?>
                            
                            <!-- 仅显示名字，去掉星星 -->
                            <div class="client-name">
                                <?= htmlspecialchars($client['client_name']) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endfor; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

</main>

<?php include 'footer.php'; ?>