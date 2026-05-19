<?php
// 智能尝试从数据库获取活跃的社交媒体链接 (如果上方页面已经连接了 $pdo)
$footer_socials = [];
if (isset($pdo)) {
    try {
        $socialStmt = $pdo->prepare("SELECT platform_name, icon_image, link_url FROM contacts WHERE status = 'active'");
        $socialStmt->execute();
        $all_contacts = $socialStmt->fetchAll(PDO::FETCH_ASSOC);
        
        // 只筛选常见的社交媒体来当 Icon (或者你想放出来的特定平台)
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
    /* ==============================================================
       高级 Footer 专属 CSS
       ============================================================== */
    .premium-footer {
        background: #2a0f1c; /* 极具质感的深岩蓝色 */
        color: #94a3b8; /* 高级灰字 */
        font-family: 'Poppins', sans-serif;
        padding: 80px 20px 30px;
        position: relative;
        overflow: hidden;
        border-top: 1px solid #4a1833;
    }

    /* 顶部微弱的光晕点缀 */
    .premium-footer::before {
        content: '';
        position: absolute;
        top: 0; left: 50%;
        transform: translateX(-50%);
        width: 60%; height: 1px;
        background: linear-gradient(90deg, transparent, rgba(232, 67, 147, 0.5), transparent);
        box-shadow: 0 0 20px 2px rgba(232, 67, 147, 0.4);
    }

    .footer-grid {
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1.5fr;
        gap: 50px;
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
        max-width: 350px;
    }

    .footer-heading {
        color: #f8fafc;
        font-weight: 600;
        font-size: 1.15rem;
        margin-bottom: 25px;
        position: relative;
        padding-bottom: 10px;
    }

    /* 标题下方的精致小金线 */
    .footer-heading::after {
        content: '';
        position: absolute;
        left: 0; bottom: 0;
        width: 30px; height: 2px;
        background-color: #e84393;
        border-radius: 2px;
    }

    .footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-links li {
        margin-bottom: 15px;
    }

    .footer-links a {
        color: #94a3b8;
        text-decoration: none;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        display: inline-block;
    }

    /* 悬浮时，文字变白并向右滑出一点，满满的互动感 */
    .footer-links a:hover {
        color: #ffffff;
        transform: translateX(8px);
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
        gap: 12px;
        margin-bottom: 18px;
        font-size: 0.95rem;
        line-height: 1.6;
    }

    .footer-contact-info i {
        color: #e84393;
        font-size: 1.2rem;
        margin-top: 2px;
    }

    /* 专属 WhatsApp 电话链接效果 */
    .wa-text-link {
        color: #94a3b8;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: 0.3s ease;
    }
    
    .wa-text-link i {
        font-size: 1rem;
        color: #25d366; /* WhatsApp 原色绿 */
        margin-top: 0;
    }

    .wa-text-link:hover {
        color: #25d366;
        transform: translateX(5px);
    }

    /* ========== 底部版权与社交栏 ========== */
    .footer-bottom {
        max-width: 1200px;
        margin: 0 auto;
        border-top: 1px solid rgba(255, 255, 255, 0.08);
        padding-top: 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .copyright {
        font-size: 0.9rem;
    }

    .social-icons {
        display: flex;
        gap: 15px;
    }

    .social-icons a {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.05);
        color: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        text-decoration: none;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        overflow: hidden;
    }
    
    .social-icons a img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
        padding: 2px;
    }

    .social-icons a:hover {
        background: #e84393;
        color: #fff;
        transform: translateY(-5px) rotate(8deg);
        box-shadow: 0 10px 20px rgba(232, 67, 147, 0.3);
    }

    /* 手机端响应式处理 */
    @media (max-width: 992px) {
        .footer-grid { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 768px) {
        .footer-grid { grid-template-columns: 1fr; gap: 40px; }
        .footer-bottom { flex-direction: column; text-align: center; justify-content: center; }
        .social-icons { justify-content: center; }
    }
</style>

<footer class="premium-footer">
    <div class="footer-grid">
        
        <div class="footer-brand">
            <h2>Sweetie Event Solution</h2>
            <p>Sweetie Event Solution creates beautiful weddings, corporate events, team building and premium event experiences.</p>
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
                // 预设好你要客人传的 WhatsApp 开场白，经过 urlencode() 处理避免乱码
                $wa_message = urlencode("Hello Sweetie Entertainment, I am interested in collaborating with you!");
            ?>
            <ul class="footer-contact-info">
                <li>
                    <i class="bi bi-telephone"></i>
                    <div style="display:flex; flex-direction:column; gap:8px;">
                        <a href="https://wa.me/60146114319?text=<?= $wa_message ?>" target="_blank" class="wa-text-link">
                            014-6114 319 <i class="bi bi-whatsapp"></i>
                        </a>
                        <a href="https://wa.me/60143256882?text=<?= $wa_message ?>" target="_blank" class="wa-text-link">
                            014-325 6882 <i class="bi bi-whatsapp"></i>
                        </a>
                    </div>
                </li>
                <li>
                    <i class="bi bi-geo-alt"></i>
                    <span>G-07 Blok P ,lake view suite, austin perdana 1, Johor Bahru, Malaysia, 81100</span>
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
                    
                    // 智能处理如果是后台填写的 WhatsApp 链接 (如果是其他的则保持原样)
                    $href = htmlspecialchars($soc['link_url']);
                    if (strpos($platform, 'whatsapp') !== false) {
                        $num = preg_replace('/[^0-9]/', '', $href);
                        if (strpos($num, '0') === 0) { $num = '6' . $num; }
                        // 如果后台来的号码，也帮它加上开场白
                        $href = "https://wa.me/" . $num . "?text=" . $wa_message;
                    }

                    // 预设 Icon class
                    $icon_class = "bi bi-link-45deg"; 
                    if (strpos($platform, 'facebook') !== false) $icon_class = "bi bi-facebook";
                    elseif (strpos($platform, 'instagram') !== false) $icon_class = "bi bi-instagram";
                    elseif (strpos($platform, 'twitter') !== false) $icon_class = "bi bi-twitter-x";
                    elseif (strpos($platform, 'youtube') !== false) $icon_class = "bi bi-youtube";
                    elseif (strpos($platform, 'tiktok') !== false) $icon_class = "bi bi-tiktok";
                    elseif (strpos($platform, 'linkedin') !== false) $icon_class = "bi bi-linkedin";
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