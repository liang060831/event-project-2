<?php
session_start();
require_once 'db.php'; // 连接数据库

// ==========================================================
// 1. 处理表单提交 (Enquiries)
// ==========================================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_enquiry'])) {
    $name = trim($_POST['customer_name']);
    $phone = trim($_POST['customer_phone']);
    $email = trim($_POST['customer_email']);
    $message = trim($_POST['message']);

    $sql = "INSERT INTO enquiries (customer_name, customer_phone, customer_email, message) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$name, $phone, $email, $message])) {
        $_SESSION['msg'] = "Thank you! Your enquiry has been sent successfully. We will get back to you soon.";
        $_SESSION['msg_type'] = "success";
    } else {
        $_SESSION['msg'] = "Oops! Something went wrong. Please try again.";
        $_SESSION['msg_type'] = "danger";
    }
    
    // 刷新页面防止重新提交
    header("Location: Contact.php#enquiry-section");
    exit;
}

// ==========================================================
// 2. 获取 Contact 资料并分类
// ==========================================================
$sql = "SELECT * FROM contacts WHERE status = 'active' ORDER BY created_at ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);

$map_iframe = '';
$contact_list = [];

foreach ($contacts as $c) {
    $url = trim($c['link_url']);
    
    // 如果包含 <iframe，判定为地图，抽出来放在顶部
    if (strpos($url, '<iframe') !== false) {
        $map_iframe = $url;
    } else {
        // 其他的放进联络列表
        $platform = strtolower($c['platform_name']);
        $href = $url;
        $display_text = "Visit " . htmlspecialchars($c['platform_name']);
        
        // 智能处理 WhatsApp 号码变 Link
        if (strpos($platform, 'whatsapp') !== false) {
            $phone = preg_replace('/[^0-9]/', '', $url);
            // 如果是 0 开头，换成马来西亚 60 (假设你的客户群体在马)
            if (substr($phone, 0, 1) === '0') {
                $phone = '6' . $phone;
            }
            $href = "https://wa.me/" . $phone;
            $display_text = htmlspecialchars($url); // 显示原本的号码
        } else if (filter_var($url, FILTER_VALIDATE_URL)) {
            // 如果是完整的网址，把 http 去掉当作显示文字，比较好看
            $display_text = preg_replace('#^https?://#', '', $url);
            $display_text = rtrim($display_text, '/');
            if(strlen($display_text) > 35) $display_text = substr($display_text, 0, 35) . '...';
        } else {
            // 普通文字 (例如单纯写地址)
            $display_text = htmlspecialchars($url);
            $href = "#"; 
        }

        $contact_list[] = [
            'platform' => $c['platform_name'],
            'icon' => $c['icon_image'],
            'href' => $href,
            'text' => $display_text
        ];
    }
}

include 'header.php';
?>

<!-- 引入 Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
<!-- 引入 Bootstrap 5 (如果 header 没加的话) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background-color: #f8f9fa;
        font-family: 'Outfit', sans-serif;
    }

    /* ========== 1. 顶部地图全宽拉满 ========== */
    .hero-map-wrapper {
        width: 100%;
        height: 50vh; /* 占据半个屏幕高度 */
        min-height: 400px;
        background: #e9ecef;
        position: relative;
    }
    
    .hero-map-wrapper iframe {
        width: 100% !important;
        height: 100% !important;
        border: none !important;
        /* 加入一个微弱的蒙版，让网页看起来更和谐，不那么刺眼 */
        filter: contrast(1.1) saturate(1.2) hue-rotate(-5deg);
    }

    /* ========== 2. 联络与表单区域 ========== */
    .contact-section {
        padding: 80px 0;
        margin-top: -60px; /* 往上叠一点在地图上，制造层次感 */
        position: relative;
        z-index: 10;
    }

    /* 高级卡片阴影与质感 */
    .premium-card {
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.06);
        padding: 40px;
        height: 100%;
        border: 1px solid rgba(0,0,0,0.02);
    }

    .section-title {
        font-size: 2.2rem;
        font-weight: 700;
        color: #212529;
        margin-bottom: 30px;
        position: relative;
    }
    
    .section-title::after {
        content: "";
        display: block;
        width: 60px;
        height: 4px;
        background: #0d6efd;
        margin-top: 10px;
        border-radius: 2px;
    }

    /* ========== 3. 左侧 Contact List (取代旧的排版) ========== */
    .contact-item {
        display: flex;
        align-items: center;
        margin-bottom: 25px;
        padding: 15px;
        border-radius: 12px;
        transition: all 0.3s ease;
        text-decoration: none;
        color: #495057;
        background: #f8f9fa;
    }

    .contact-item:hover {
        background: #ffffff;
        box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        transform: translateY(-3px);
        color: #0d6efd;
    }

    .contact-icon-box {
        width: 55px;
        height: 55px;
        border-radius: 50%;
        background: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        flex-shrink: 0;
    }

    .contact-icon-box img {
        width: 28px;
        height: 28px;
        object-fit: contain;
    }

    .contact-info h5 {
        font-size: 1.1rem;
        font-weight: 600;
        margin: 0 0 5px 0;
        color: #212529;
    }

    .contact-info p {
        margin: 0;
        font-size: 0.95rem;
        opacity: 0.8;
        word-break: break-word;
    }

    /* ========== 4. 右侧 Form UI (Floating Labels) ========== */
    .form-floating > .form-control {
        border-radius: 12px;
        border: 1px solid #dee2e6;
        background-color: #f8f9fa;
    }
    
    .form-floating > .form-control:focus {
        background-color: #ffffff;
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
    }

    .btn-submit {
        border-radius: 12px;
        padding: 15px 30px;
        font-weight: 600;
        font-size: 1.1rem;
        background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
        border: none;
        transition: 0.3s;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(13, 110, 253, 0.3);
    }
</style>

<!-- 如果资料库里有 <iframe，全宽显示在这里 -->
<?php if(!empty($map_iframe)): ?>
    <div class="hero-map-wrapper">
        <!-- 直接输出用户的 iframe code -->
        <?= $map_iframe ?>
    </div>
<?php endif; ?>

<div class="container contact-section" id="enquiry-section">
    <!-- 提示信息 -->
    <?php if(isset($_SESSION['msg'])): ?>
        <div class="alert alert-<?= $_SESSION['msg_type'] ?> alert-dismissible fade show shadow-sm rounded-3 mb-5" role="alert">
            <?= $_SESSION['msg']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['msg']); unset($_SESSION['msg_type']); ?>
    <?php endif; ?>

    <div class="row g-5">
        <!-- 左侧：Contact Info (排版升级) -->
        <div class="col-lg-5">
            <div class="premium-card">
                <h2 class="section-title">Get In Touch</h2>
                <p class="text-muted mb-4">We'd love to hear from you. Reach out to us through any of our official platforms below.</p>
                
                <div class="contact-list-wrapper mt-4">
                    <?php if(empty($contact_list)): ?>
                        <p class="text-muted">Contact information is currently being updated.</p>
                    <?php else: ?>
                        <?php foreach($contact_list as $item): ?>
                            <!-- 判断如果 href 是 #，就不使用 target="_blank" -->
                            <a href="<?= $item['href'] ?>" class="contact-item" <?= $item['href'] !== '#' ? 'target="_blank"' : '' ?>>
                                <div class="contact-icon-box">
                                    <?php if($item['icon']): ?>
                                        <img src="Uploads/Contact_Icon/<?= htmlspecialchars($item['icon']) ?>" alt="Icon">
                                    <?php else: ?>
                                        <!-- 如果没有 Icon，显示首字母 -->
                                        <span class="fw-bold fs-5"><?= strtoupper(substr($item['platform'], 0, 1)) ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="contact-info">
                                    <h5><?= htmlspecialchars($item['platform']) ?></h5>
                                    <p><?= $item['text'] ?></p>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- 右侧：Enquiries Form (原本可怜的 Enquiry 升级成了主角) -->
        <div class="col-lg-7">
            <div class="premium-card">
                <h2 class="section-title">Send an Enquiry</h2>
                <p class="text-muted mb-4">Have a question or a project in mind? Drop us a message and our team will get back to you promptly.</p>
                
                <form action="Contact.php" method="POST" class="mt-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="customer_name" name="customer_name" placeholder="John Doe" required>
                                <label for="customer_name">Your Name *</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="tel" class="form-control" id="customer_phone" name="customer_phone" placeholder="+60123456789" required>
                                <label for="customer_phone">Contact Number *</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="email" class="form-control" id="customer_email" name="customer_email" placeholder="name@example.com" required>
                                <label for="customer_email">Email Address *</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <textarea class="form-control" id="message" name="message" placeholder="Leave a message here" style="height: 150px" required></textarea>
                                <label for="message">How can we help you? *</label>
                            </div>
                        </div>
                        <div class="col-12 mt-4">
                            <button type="submit" name="submit_enquiry" class="btn btn-primary btn-submit w-100 text-white">
                                Send Message
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php include 'footer.php'; ?>