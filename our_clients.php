<?php
session_start();
require_once 'db.php';

// 获取 Active 的客户，利用 GROUP BY 过滤掉重复的名字
// ⭐ 核心修改：新增 MAX(rating) as max_rating，并在 ORDER BY 优先以最高评分排序！
$sql = "SELECT client_name, MAX(client_logo) as client_logo, MAX(rating) as max_rating 
        FROM clients 
        WHERE status = 'active' 
        GROUP BY client_name 
        ORDER BY max_rating DESC, MAX(created_at) DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$clients = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'header.php';
?>

<!-- 引入高级英文字体 -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;1,400&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

<style>
    /* ========== 整体页面与背景 ========== */
    body {
        background-color: #ffffff; /* 干净的纯白背景 */
        position: relative;
        overflow-x: hidden;
    }

    .clients-container {
        position: relative;
        z-index: 10; /* 确保内容在樱花上面 */
        padding: 80px 20px;
        min-height: 80vh;
        max-width: 1200px;
        margin: 0 auto;
        text-align: center;
        font-family: 'Poppins', sans-serif;
    }

    /* ========== 英文感谢语 ========== */
    .gratitude-title {
        font-family: 'Playfair Display', serif;
        font-size: 2.8rem;
        color: #2c3e50;
        margin-bottom: 15px;
        font-weight: 600;
    }

    .gratitude-text {
        font-size: 1.1rem;
        color: #7f8c8d;
        max-width: 700px;
        margin: 0 auto 60px auto;
        line-height: 1.8;
        font-style: italic;
    }

    /* ========== Logo 网格布局 ========== */
    .client-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 40px;
        align-items: center;
    }

    .client-card {
        background: transparent;
        padding: 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    /* ========== 核心装逼：黑白到彩色的呼吸动画 ========== */
    .client-logo-img {
        width: 110px;
        height: 110px;
        object-fit: contain;
        /* 默认全黑白，带一点点透明 */
        filter: grayscale(100%) opacity(60%);
        margin-bottom: 15px;
        /* 执行轮流变色动画 */
        animation: colorBreathe 5s infinite;
        transition: transform 0.3s ease;
    }

    .no-logo-text {
        width: 110px;
        height: 110px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        font-family: 'Playfair Display', serif;
        color: #bdc3c7;
        border: 1px solid #ecf0f1;
        border-radius: 50%;
        margin-bottom: 15px;
        animation: colorBreatheText 5s infinite;
    }

    .client-name {
        font-size: 0.9rem;
        font-weight: 500;
        color: #34495e;
        letter-spacing: 1px;
    }

    /* 悬浮时强制全彩放大 */
    .client-card:hover .client-logo-img {
        filter: grayscale(0%) opacity(100%);
        transform: scale(1.1);
        animation: none; /* 悬浮时停止呼吸，直接高亮 */
    }

    @keyframes colorBreathe {
        0%, 100% {
            filter: grayscale(100%) opacity(60%);
            transform: scale(1);
        }
        50% {
            /* 轮到它的时候，恢复全彩并微微放大 */
            filter: grayscale(0%) opacity(100%);
            transform: scale(1.08);
            filter: drop-shadow(0px 10px 15px rgba(255, 183, 197, 0.4)); /* 带一点樱花粉的投影 */
        }
    }

    @keyframes colorBreatheText {
        0%, 100% { color: #bdc3c7; border-color: #ecf0f1; }
        50% { color: #e74c3c; border-color: #ffb7c5; transform: scale(1.08); }
    }

    /* ========== 樱花飘落 CSS ========== */
    #cherry-blossom-container {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none; /* 绝对不能阻挡滑鼠点击 */
        z-index: 0;
        overflow: hidden;
    }

    .petal {
        position: absolute;
        top: -20px;
        background: linear-gradient(135deg, #ffc0cb, #ffb7c5); /* 樱花粉色渐变 */
        /* 用 border-radius 塑造花瓣形状 */
        border-radius: 15px 0 15px 0;
        opacity: 0.8;
        animation: fall linear forwards;
    }

    @keyframes fall {
        to {
            transform: translateY(110vh) rotate(720deg);
        }
    }
</style>

<!-- 樱花特效的容器 -->
<div id="cherry-blossom-container"></div>

<div class="clients-container">
    
    <!-- 英文感谢语 -->
    <h1 class="gratitude-title">Our Honored Clients</h1>
    <p class="gratitude-text">
        "We extend our deepest gratitude to our valued clients. Thank you for your unwavering trust, continuous support, and for giving us the precious opportunity to grow together."
    </p>

    <div class="client-grid">
        <?php if(empty($clients)): ?>
            <div style="grid-column: 1 / -1; color: #95a5a6; padding: 40px;">
                Our partnership portfolio is updating soon.
            </div>
        <?php else: ?>
            <?php 
            $delay = 0; 
            foreach ($clients as $client): 
                // 每个卡片错开 0.3 秒，形成水波纹般的上色效果
                $delay += 0.3; 
            ?>
                <div class="client-card">
                    <?php if(!empty($client['client_logo'])): ?>
                        <!-- 动态注入 animation-delay -->
                        <img src="Uploads/Client_Logo/<?= htmlspecialchars($client['client_logo']) ?>" 
                             alt="<?= htmlspecialchars($client['client_name']) ?>" 
                             class="client-logo-img" 
                             style="animation-delay: <?= $delay ?>s;">
                    <?php else: ?>
                        <div class="no-logo-text" style="animation-delay: <?= $delay ?>s;">
                            <?= strtoupper(substr($client['client_name'], 0, 1)) ?>
                        </div>
                    <?php endif; ?>
                    <span class="client-name"><?= htmlspecialchars($client['client_name']) ?></span>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- 樱花飘落的 JavaScript -->
<script>
    function createPetal() {
        const container = document.getElementById('cherry-blossom-container');
        const petal = document.createElement('div');
        petal.classList.add('petal');
        
        // 随机生成大小 (8px 到 18px)
        const size = Math.random() * 10 + 8;
        petal.style.width = size + 'px';
        petal.style.height = size + 'px';
        
        // 随机出生在屏幕顶部的哪个水平位置
        petal.style.left = Math.random() * 100 + 'vw';
        
        // 随机下落时间 (5秒到10秒之间)，制造参差不齐的感觉
        petal.style.animationDuration = Math.random() * 5 + 5 + 's';
        
        // 随机初始旋转角度
        petal.style.transform = `rotate(${Math.random() * 360}deg)`;
        
        container.appendChild(petal);
        
        // 当花瓣掉出屏幕外后，自动清除 DOM 节点，防止浏览器卡顿
        setTimeout(() => {
            petal.remove();
        }, 10000); 
    }

    // 每 100 毫秒生成一片新樱花
    setInterval(createPetal, 100);
</script>

<?php include 'footer.php'; ?>