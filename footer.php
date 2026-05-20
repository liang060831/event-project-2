<?php
// 智能尝试从数据库获取活跃的社交媒体链接 (如果上方页面已经连接了 $pdo)
$footer_socials = [];
if (isset($pdo)) {
    try {
        $socialStmt = $pdo->prepare("SELECT platform_name, icon_image, link_url FROM contacts WHERE status = 'active'");
        $socialStmt->execute();
        $all_contacts = $socialStmt->fetchAll(PDO::FETCH_ASSOC);
        
        // 只筛选常见的社交媒体来当 Icon
        $valid_socials = ['facebook', 'instagram', 'twitter', 'youtube', 'tiktok', 'linkedin', 'whatsapp'];
        foreach ($all_contacts as $contact) {
            if (in_array(strtolower($contact['platform_name']), $valid_socials)) {
                $footer_socials[] = $contact;
            }
        }
    } catch (Exception $e) {
        // 静默处理，防止报错影响页面
    }
}
?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;500;600&display=swap');
    @import url('https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css');

    /* ==============================================================
       高级 Footer 专属 CSS (已优化排版与动画)
       ============================================================== */
    .premium-footer {
        background: #1a0b13; /* 更深邃的背景色，提升质感 */
        color: #94a3b8;
        font-family: 'Poppins', sans-serif;
        padding: 80px 20px 30px;
        position: relative;
        overflow: hidden;
        border-top: 1px solid rgba(232, 67, 147, 0.15);
    }

    /* 顶部微弱的光晕点缀 */
    .premium-footer::before {
        content: '';
        position: absolute;
        top: 0; left: 50%;
        transform: translateX(-50%);
        width: 100%; 
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(232, 67, 147, 0.6), transparent);
        box-shadow: 0 0 30px 3px rgba(232, 67, 147, 0.3);
    }

    .footer-grid {
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 2.5fr 1fr 1fr 1.5fr;
        gap: 40px;
        margin-bottom: 60px;
    }

    .footer-brand h2 {
        font-family: 'Playfair Display', serif;
        color: #ffffff;
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: 20px;
        letter-spacing: 1px;
    }

    .footer-brand p {
        font-size: 0.95rem;
        line-height: 1.8;
        max-width: 380px;
        color: #8f9ba8;
    }

    .footer-heading {
        color: #ffffff;
        font-weight: 600;
        font-size: 1.15rem;
        margin-bottom: 25px;
        position: relative;
        padding-bottom: 12px;
        letter-spacing: 0.5px;
    }

    /* 标题下方的精致小金线 */
    .footer-heading::after {
        content: '';
        position: absolute;
        left: 0; bottom: 0;
        width: 35px; height: 3px;
        background: linear-gradient(90deg, #e84393, #ff7675);
        border-radius: 3px;
    }

    .footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-links li {
        margin-bottom: 16px;
    }

    .footer-links a {
        color: #94a3b8;
        text-decoration: none;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    /* 添加小箭头动画 */
    .footer-links a::before {
        content: '\F285'; /* Bootstrap icon chevron-right */
        font-family: 'bootstrap-icons';
        font-size: 0.75rem;
        color: #e84393;
        opacity: 0;
        transform: translateX(-10px);
        transition: all 0.3s ease;
    }

    .footer-links a:hover {
        color: #ffffff;
        transform: translateX(5px);
    }

    .footer-links a:hover::before {
        opacity: 1;
        transform: translateX(0);
    }

    /* ====== 联络信息专属样式 ====== */
    .footer-contact-info {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-contact-info li {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        margin-bottom: 20px;
        font-size: 0.95rem;
        line-height: 1.6;
    }

    .footer-contact-info i.main-icon {
        color: #e84393;
        font-size: 1.3rem;
        margin-top: 2px;
    }

    /* 专属 WhatsApp 电话链接效果 (强化按钮感) */
    .wa-text-link {
        color: #94a3b8;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 12px;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255,255,255,0.05);
        transition: all 0.3s ease;
    }
    
    .wa-text-link i {
        font-size: 1.1rem;
        color: #25d366;
    }

    .wa-text-link:hover {
        background: rgba(37, 211, 102, 0.1);
        border-color: rgba(37, 211, 102, 0.3);
        color: #ffffff;
        transform: translateY(-2px);
    }

    /* ========== 底部版权与社交栏 ========== */
    .footer-bottom {
        max-width: 1200px;
        margin: 0 auto;
        border-top: 1px solid rgba(255, 255, 255, 0.06);
        padding-top: 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .copyright {
        font-size: 0.9rem;
        color: #64748b;
    }

    .social-icons {
        display: flex;
        gap: 12px;
    }

    .social-icons a {
        width: 40px;
        height: 40px;
        border-radius: 10px; /* 改为现代感微圆角 */
        background: rgba(255, 255, 255, 0.05);
        color: #cbd5e1;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        text-decoration: none;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    
    .social-icons a img {
        width: 22px;
        height: 22px;
        object-fit: contain;
    }

    .social-icons a:hover {
        background: linear-gradient(135deg, #e84393, #ff7675);
        color: #fff;
        transform: translateY(-5px);
        box-shadow: 0 8px 15px rgba(232, 67, 147, 0.25);
    }

    /* 手机端响应式处理 */
    @media (max-width: 992px) {
        .footer-grid { grid-template-columns: 1.5fr 1fr 1fr; }
    }
    @media (max-width: 768px) {
        .footer-grid { grid-template-columns: 1fr; gap: 40px; }
        .footer-bottom { flex-direction: column; text-align: center; justify-content: center; }
        .social-icons { justify-content: center; }
        .footer-brand p { max-width: 100%; }
    }
</style>

<footer class="premium-footer">
    <div class="footer-grid">
        
        <div class="footer-brand">
            <h2>Sweetie Event Solution</h2>
            <p>Crafting unforgettable experiences. From beautiful weddings and corporate events to engaging team building and premium concert management.</p>
        </div>

        <div>
            <h4 class="footer-heading">Quick Links</h4>
            <ul class="footer-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="Services.php">Our Services</a></li>
                <li><a href="events.php">Past Events</a></li>
                <li><a href="our_clients.php">Portfolio</a></li>
            </ul>
        </div>

        <div>
            <h4 class="footer-heading">Categories</h4>
            <ul class="footer-links">
                <li><a href="events.php?category=wedding">Weddings</a></li>
                <li><a href="events.php?category=team-building">Team Building</a></li>
                <li><a href="events.php?category=corporate">Corporate</a></li>
                <li><a href="events.php?category=concert">Concerts</a></li>
            </ul>
        </div>

        <div>
            <h4 class="footer-heading">Get In Touch</h4>
            <?php 
                // WhatsApp 预设信息
                $wa_message = urlencode("Hello Sweetie Entertainment, I am interested in collaborating with you!");
            ?>
            <ul class="footer-contact-info">
                <li>
                    <i class="bi bi-telephone main-icon"></i>
                    <div style="display:flex; flex-direction:column; gap:10px;">
                        <a href="https://wa.me/60146114319?text=<?= $wa_message ?>" target="_blank" class="wa-text-link">
                            014-6114 319 <i class="bi bi-whatsapp"></i>
                        </a>
                        <a href="https://wa.me/60143256882?text=<?= $wa_message ?>" target="_blank" class="wa-text-link">
                            014-325 6882 <i class="bi bi-whatsapp"></i>
                        </a>
                    </div>
                </li>
                <li>
                    <i class="bi bi-geo-alt main-icon"></i>
                    <span style="color: #94a3b8;">G-07 Blok P, Lake View Suite, Austin Perdana 1, Johor Bahru, Malaysia, 81100</span>
                </li>
            </ul>
        </div>

    </div>

    <div class="footer-bottom">
        <div class="copyright">
            &copy; <?php echo date("Y"); ?> Sweetie Event Solution. All Rights Reserved.
        </div>
        
        <div class="social-icons">
            <?php if (!empty($footer_socials)): ?>
                <?php foreach ($footer_socials as $soc): 
                    $platform = strtolower($soc['platform_name']);
                    
                    $href = htmlspecialchars($soc['link_url']);
                    if (strpos($platform, 'whatsapp') !== false) {
                        $num = preg_replace('/[^0-9]/', '', $href);
                        if (strpos($num, '0') === 0) { $num = '6' . $num; }
                        $href = "https://wa.me/" . $num . "?text=" . $wa_message;
                    }

                    // 修复的核心：补全了 WhatsApp 判断！
                    $icon_class = "bi bi-link-45deg"; 
                    if (strpos($platform, 'facebook') !== false) $icon_class = "bi bi-facebook";
                    elseif (strpos($platform, 'instagram') !== false) $icon_class = "bi bi-instagram";
                    elseif (strpos($platform, 'twitter') !== false || strpos($platform, 'x') !== false) $icon_class = "bi bi-twitter-x";
                    elseif (strpos($platform, 'youtube') !== false) $icon_class = "bi bi-youtube";
                    elseif (strpos($platform, 'tiktok') !== false) $icon_class = "bi bi-tiktok";
                    elseif (strpos($platform, 'linkedin') !== false) $icon_class = "bi bi-linkedin";
                    elseif (strpos($platform, 'whatsapp') !== false) $icon_class = "bi bi-whatsapp"; // 这里补上了！
                ?>
                    <a href="<?= $href ?>" target="_blank" title="<?= htmlspecialchars($soc['platform_name']) ?>">
                        <?php if (!empty($soc['icon_image'])): ?>
                            <img src="Uploads/Contact_Icon/<?= htmlspecialchars($soc['icon_image']) ?>" alt="<?= htmlspecialchars($soc['platform_name']) ?>">
                        <?php else: ?>
                            <i class="<?= $icon_class ?>"></i>
                        <?php endif; ?>
                    </a>
                <?php endforeach; ?>
            <?php else: ?>
                <a href="#"><i class="bi bi-facebook"></i></a>
                <a href="#"><i class="bi bi-instagram"></i></a>
                <a href="#"><i class="bi bi-tiktok"></i></a>
            <?php endif; ?>
        </div>
    </div>
</footer>

</body>
</html>