<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($pdo)) {
    require_once 'db.php';
}

$wa_stmt = $pdo->prepare("SELECT icon_image, link_url FROM contacts WHERE platform_name LIKE '%WhatsApp%' AND status = 'active' LIMIT 1");
$wa_stmt->execute();
$wa_contact = $wa_stmt->fetch(PDO::FETCH_ASSOC);

$wa_link = "";
$wa_icon_path = "";

if ($wa_contact) {
    // 处理号码
    $num = preg_replace('/[^0-9]/', '', $wa_contact['link_url']);
    if (strpos($num, '0') === 0) { 
        $num = '6' . $num; 
    }
    
    // 🔥 加入专业的中英双语预设信息
    $wa_message = urlencode("Hello Sweetie Event Solutions! 👋 I am interested in your services and would like to learn more details. / 您好，我对你们的服务很感兴趣，希望能了解更多详情。");
    
    // 拼接成最终的 WhatsApp 链接
    $wa_link = "https://wa.me/" . $num . "?text=" . $wa_message;
    
    // 处理 Icon
    if (!empty($wa_contact['icon_image'])) {
        $wa_icon_path = "Uploads/Contact_Icon/" . htmlspecialchars($wa_contact['icon_image']);
    } else {
        $wa_icon_path = "https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sweetie Event Solution | sweetieeventsolution</title>
    <meta name="description" content="Sweetie Event Solution (sweetieeventsolution) creates weddings, corporate events, team building and event production experiences in Malaysia.">
    <meta name="keywords" content="sweetieeventsolution, Sweetie Event Solution, event planner, wedding event, corporate event, Malaysia event production">
    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: 'Poppins', Arial, sans-serif;
        }
        
        /* 🔥 全新配色方案：完美还原 Logo 的 红、金、奶油白 */
        :root{
            --ink:#2C2424; /* 深暖灰代替纯黑，更柔和 */
            --muted:#7A7272;
            --line:#E8E3DD;
            --paper:#FFFFFF;
            --soft:#F8F5F0; /* 贴合 Logo 的奶油白背景 */
            --brand:#D32126; /* Sweetie 经典红 */
            --brand-dark:#A6171B; /* 深红色 (Hover 用) */
            --brand-gold:#F5A623; /* 欢快暖金 */
        }
        
        body{
            background:var(--soft);
            color:var(--ink);
            line-height:1.5;
        }
        a{
            color:inherit;
        }
        
        header{
            position:sticky;
            top:0;
            z-index: 1000;
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding: 10px max(24px, calc((100% - 1200px) / 2)); 
            background: rgba(248, 245, 240, 0.9); /* 半透明奶油白 */
            border-bottom: 1px solid rgba(211, 33, 38, 0.1);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.03);
        }
        
        .logo{
            display:flex;
            align-items:center;
            gap:15px;
            color:var(--brand);
            font-size: 24px;
            font-weight: 800;
            letter-spacing: 0;
            font-family: 'Playfair Display', serif;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .logo:hover {
            color: var(--brand-gold);
        }
        
        /* 美化后的 Logo 样式 */
        .logo img{
            width: 65px;
            height: 65px;
            object-fit: cover;
            border-radius: 50%;
            border: none;
            /* 暖金微光 + 浮动动画 */
            box-shadow: 0 0 15px rgba(245, 166, 35, 0.3), 0 0 25px rgba(211, 33, 38, 0.2);
            animation: goldenBreathe 4s ease-in-out infinite;
            /* 完美融入奶油底色 */
            mix-blend-mode: multiply; 
        }

        @keyframes goldenBreathe {
            0%, 100% {
                transform: translateY(0) scale(1);
                box-shadow: 0 0 15px rgba(245, 166, 35, 0.3), 0 0 20px rgba(211, 33, 38, 0.2);
            }
            50% {
                transform: translateY(-4px) scale(1.05); 
                box-shadow: 0 0 20px rgba(245, 166, 35, 0.5), 0 0 30px rgba(211, 33, 38, 0.3); 
            }
        }
        
        .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        nav{
            display:flex;
            gap: 4px;
        }
        
        nav a{
            color: var(--ink);
            text-decoration:none;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14.5px;
            transition: all 0.3s ease;
        }
        
        nav a:hover{
            background: rgba(245, 166, 35, 0.15); /* 悬浮时呈现淡金色背景 */
            color: var(--brand); /* 字体变红 */
            transform: translateY(-1px);
        }

        .wa-chat-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            overflow: hidden;
            text-decoration: none;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 4px 10px rgba(37, 211, 102, 0.2);
            background: #fff;
            border: 2px solid transparent;
        }

        .wa-chat-btn img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.3s;
        }

        .wa-chat-btn:hover {
            transform: scale(1.15) rotate(5deg);
            box-shadow: 0 8px 20px rgba(37, 211, 102, 0.4);
            border-color: #25d366; 
        }

        footer{
            background:#101820;
            color:#dce4ed;
            text-align:center;
            padding:28px 20px;
            margin-top:56px;
        }
        
        /* ... 保留原有内容布局的 CSS ... */
        .home-hero{ width:min(1120px, calc(100% - 32px)); min-height:520px; margin:0 auto; display:grid; grid-template-columns:minmax(0, 1fr) minmax(320px, 520px); gap:42px; align-items:center; padding:58px 0 38px; }
        .home-hero-copy h1{ font-size:clamp(38px, 6vw, 68px); line-height:1.02; color:var(--ink); margin:8px 0 16px; }
        .home-hero-copy p{ color:var(--muted); font-size:18px; max-width:620px; }
        .home-hero-image{ width:100%; aspect-ratio:4 / 3; object-fit:cover; border-radius:8px; box-shadow:0 22px 55px rgba(24, 32, 43, 0.2); background:#e9edf2; }
        .hero-actions{ display:flex; align-items:center; gap:16px; margin-top:24px; flex-wrap:wrap; }
        .section-title-row{ display:flex; align-items:end; justify-content:space-between; gap:16px; margin-bottom:20px; }
        .section-title-row h2{ color:var(--ink); font-size:32px; line-height:1.15; }
        .page-wrap{ width:min(1120px, calc(100% - 32px)); margin:0 auto; padding:44px 0; }
        .page-heading{ max-width:720px; margin-bottom:28px; }
        .page-heading h1, .detail-title h1{ font-size:clamp(32px, 5vw, 54px); line-height:1.05; margin:4px 0 12px; color:#111; }
        .page-heading p, .event-card p, .event-description, .empty-state p{ color:var(--muted); }
        .eyebrow{ color:var(--brand); font-weight:bold; text-transform:uppercase; font-size:13px; letter-spacing:0; }
        .event-filter{ display:grid; grid-template-columns:1fr 220px 120px auto; gap:12px; align-items:center; margin-bottom:28px; }
        .event-filter input, .event-filter select{ width:100%; min-height:46px; border:1px solid var(--line); border-radius:6px; padding:0 14px; background:var(--paper); font-size:15px; }
        .event-filter button, .event-button{ display:inline-flex; align-items:center; justify-content:center; min-height:46px; padding:0 18px; border:0; border-radius:6px; background:var(--brand); color:#fff; text-decoration:none; font-weight:bold; cursor:pointer; transition:.2s ease; }
        .event-filter button:hover, .event-button:hover{ background:var(--brand-dark); transform:translateY(-1px); box-shadow:0 10px 22px rgba(211, 33, 38, .22); }
        .whatsapp-button{ display:flex; align-items:center; justify-content:center; min-height:76px; width:100%; padding:0 18px; border-radius:6px; background:#25d366; color:#062d17; text-decoration:none; font-weight:800; box-shadow:0 10px 22px rgba(37, 211, 102, .22); transition:.2s ease; }
        .whatsapp-button:hover{ transform:translateY(-1px); box-shadow:0 14px 28px rgba(37, 211, 102, .32); }
        .whatsapp-note{ margin-top:10px; color:var(--muted); font-size:13px; line-height:1.4; }
        .event-filter button{ width:100%; }
        .event-actions{ display:flex; gap:10px; flex-wrap:wrap; }
        .event-actions .event-button{ flex:1 1 130px; }
        .whatsapp-card-button{ background:#25d366; color:#062d17; }
        .clear-link, .back-link{ color:var(--brand); font-weight:bold; text-decoration:none; }
        .event-grid{ display:grid; grid-template-columns:repeat(3, minmax(0, 1fr)); gap:22px; }
        .event-card{ background:var(--paper); border:1px solid var(--line); border-radius:8px; overflow:hidden; box-shadow:0 10px 28px rgba(44, 36, 36, 0.05); transition:.2s ease; }
        .event-card:hover{ transform:translateY(-3px); box-shadow:0 16px 34px rgba(44, 36, 36, 0.08); border-color: rgba(245, 166, 35, 0.3); }
        .event-image{ display:block; aspect-ratio:16 / 10; background:#e9edf2; overflow:hidden; }
        .event-image img, .detail-cover, .gallery-grid img{ width:100%; height:100%; object-fit:cover; display:block; }
        .image-placeholder{ min-height:100%; display:flex; align-items:center; justify-content:center; background:#dfe7ea; color:#31424d; font-weight:bold; }
        .event-card-body{ padding:20px; }
        .event-meta-row{ min-height:24px; display:flex; justify-content:space-between; gap:10px; margin-bottom:8px; color:var(--brand-gold); font-size:13px; font-weight:bold; }
        .event-card h2{ font-size:22px; line-height:1.2; margin-bottom:10px; }
        .event-card h2 a{ text-decoration:none; transition: color 0.2s; }
        .event-card h2 a:hover { color: var(--brand); }
        .event-facts, .detail-facts{ display:grid; gap:10px; margin:18px 0; }
        .event-facts div, .detail-facts div{ display:grid; gap:2px; }
        dt{ color:var(--brand-gold); font-size:13px; font-weight:bold; text-transform:uppercase; }
        dd{ margin:0; color:var(--ink); }
        .detail-layout{ display:grid; grid-template-columns:minmax(0, 1fr) 320px; gap:28px; align-items:start; }
        .detail-main, .info-panel, .empty-state{ background:var(--paper); border:1px solid var(--line); border-radius:8px; padding:24px; box-shadow:0 10px 28px rgba(44, 36, 36, 0.05); }
        .detail-cover{ aspect-ratio:16 / 8; border-radius:8px; margin:18px 0 24px; background:#e9edf2; }
        .event-description{ font-size:17px; margin-top:16px; }
        .info-panel{ position:sticky; top:100px; }
        .info-panel h2, .gallery-section h2, .empty-state h2{ margin-bottom:16px; }
        .gallery-section{ margin-top:30px; }
        .gallery-grid{ display:grid; grid-template-columns:repeat(3, minmax(0, 1fr)); gap:12px; }
        .gallery-grid img{ aspect-ratio:1 / 1; border-radius:6px; background:#e9edf2; }
        .empty-state{ text-align:center; }
        .empty-state .event-button{ margin-top:18px; }
        .category-section{ padding-top:10px; }
        .category-grid{ display:grid; grid-template-columns:repeat(3, minmax(0, 1fr)); gap:18px; }
        .category-tile{ min-height:190px; position:relative; display:flex; flex-direction:column; justify-content:flex-end; gap:4px; padding:18px; overflow:hidden; border-radius:8px; color:#fff; text-decoration:none; background:#18222b; box-shadow:0 10px 28px rgba(24, 32, 43, 0.12); }
        .category-tile:before{ content:""; position:absolute; inset:0; background:linear-gradient(to top, rgba(211, 33, 38,.8), rgba(0,0,0,.12)); z-index:1; }
        .category-tile img{ position:absolute; inset:0; width:100%; height:100%; object-fit:cover; transition: transform 0.4s ease; }
        .category-tile:hover img { transform: scale(1.05); }
        .category-tile span, .category-tile small{ position:relative; z-index:2; }
        .category-tile span{ font-size:22px; font-weight:bold; }
        .category-tile small{ color:#F8F5F0; }
        
        .hide-scroll::-webkit-scrollbar { display: none; }
        .hide-scroll { -ms-overflow-style: none; scrollbar-width: none; }

        @media (max-width:800px){
            header{
                padding: 10px 20px;
            }
            .logo span {
                display: none; 
            }
            .header-right {
                width: auto;
            }
            nav {
                position: fixed;
                bottom: 25px; 
                left: 50%;
                transform: translateX(-50%);
                width: 90%;
                max-width: 400px;
                background: rgba(248, 245, 240, 0.95);
                backdrop-filter: blur(20px);
                -webkit-backdrop-filter: blur(20px);
                border: 1px solid rgba(245, 166, 35, 0.3);
                border-radius: 40px; 
                padding: 8px 12px;
                box-shadow: 0 10px 30px rgba(211, 33, 38, 0.15);
                z-index: 9999;
                
                overflow-x: auto;
                flex-wrap: nowrap;
                gap: 8px;
                scroll-behavior: smooth;
            }
            
            nav a { 
                white-space: nowrap; 
                background: rgba(211, 33, 38, 0.05); 
                padding: 8px 18px;
            }
            nav a:active, nav a:hover {
                background: var(--brand);
                color: #fff;
            }

            body {
                padding-bottom: 90px;
            }
            
            .event-filter, .event-grid, .detail-layout, .gallery-grid, .home-hero, .category-grid{ grid-template-columns:1fr; }
            .home-hero{ min-height:auto; padding-top:32px; }
            .info-panel{ position:static; }
        }
    </style>
</head>
<body>

<header>

    <a href="index.php" class="logo" title="sweetieeventsolution">
        <img src="logo.jpeg" alt="Sweetie Event Solution logo">
        <span>Sweetie Event Solution</span>
    </a>
    
    <div class="header-right">
        <nav class="hide-scroll">
            <a href="index.php">Home</a>
            <a href="events.php">Past Events</a>
            <a href="events.php?category=wedding">Wedding</a>
            <a href="Services.php">Our Services</a>
            <a href="our_clients.php">Our Client</a>
            <a href="Contact.php">Contact US</a>
        </nav>

        <?php if (!empty($wa_link)): ?>
            <a href="<?= htmlspecialchars($wa_link) ?>" target="_blank" class="wa-chat-btn" title="Chat with us on WhatsApp">
                <img src="<?= $wa_icon_path ?>" alt="WhatsApp">
            </a>
        <?php endif; ?>
    </div>
</header>