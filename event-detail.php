<?php
require 'db.php';

$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';

if ($slug === '') {
    header('Location: events.php');
    exit;
}

$eventStmt = $pdo->prepare("
    SELECT
        e.*,
        c.category_name,
        c.slug AS category_slug
    FROM events e
    LEFT JOIN categories c ON e.category_id = c.category_id
    WHERE e.slug = :slug AND e.status = 'active'
    LIMIT 1
");
$eventStmt->execute(['slug' => $slug]);
$event = $eventStmt->fetch();

if (!$event) {
    http_response_code(404);
}

function eventImagePath($imagePath) {
    if (empty($imagePath)) {
        return '';
    }

    if (preg_match('/^(https?:)?\/\//', $imagePath) || strpos($imagePath, 'Uploads/') === 0) {
        return $imagePath;
    }

    return 'Uploads/' . $imagePath;
}

function absoluteUrl($path) {
    if ($path === '' || preg_match('/^(https?:)?\/\//', $path)) {
        return $path;
    }

    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? '';

    if ($host === '') {
        return $path;
    }

    $basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
    return $scheme . '://' . $host . $basePath . '/' . ltrim($path, '/');
}

function whatsappNumber($number) {
    $number = preg_replace('/[^0-9]/', '', (string) $number);

    if (strpos($number, '0') === 0) {
        $number = '6' . $number;
    }

    return $number;
}

$whatsappLink = '';

if ($event && !empty($event['whatsapp_number'])) {
    $eventUrl = absoluteUrl('event-detail.php?slug=' . urlencode($event['slug']));
    $imageUrl = !empty($event['cover_image']) ? absoluteUrl(eventImagePath($event['cover_image'])) : '';
    $messageLines = [
        'Hi, I want to enquire about this event:',
        $event['title'],
    ];

    if (!empty($event['short_description'])) {
        $messageLines[] = $event['short_description'];
    }

    if (!empty($event['location'])) {
        $messageLines[] = 'Location: ' . $event['location'];
    }

    if (!empty($event['price'])) {
        $messageLines[] = 'Price: ' . $event['price'];
    }

    $messageLines[] = 'Event link: ' . $eventUrl;

    if ($imageUrl !== '') {
        $messageLines[] = 'Event photo: ' . $imageUrl;
    }

    $whatsappLink = 'https://wa.me/' . whatsappNumber($event['whatsapp_number']) . '?text=' . urlencode(implode("\n", $messageLines));
}
?>

<?php include 'header.php'; ?>

<main class="page-wrap">
    <?php if ($event): ?>
        <article class="detail-layout">
            <section class="detail-main">
                <a class="back-link" href="events.php">Back to Events</a>

                <?php if (!empty($event['cover_image'])): ?>
                    <img class="detail-cover" src="<?php echo htmlspecialchars(eventImagePath($event['cover_image'])); ?>" alt="<?php echo htmlspecialchars($event['title']); ?>">
                <?php else: ?>
                    <div class="detail-cover image-placeholder">Event</div>
                <?php endif; ?>

                <div class="detail-title">
                    <?php if (!empty($event['category_name'])): ?>
                        <p class="eyebrow"><?php echo htmlspecialchars($event['category_name']); ?></p>
                    <?php endif; ?>

                    <h1><?php echo htmlspecialchars($event['title']); ?></h1>
                </div>

                <?php if (!empty($event['full_description'])): ?>
                    <div class="event-description">
                        <?php echo nl2br(htmlspecialchars($event['full_description'])); ?>
                    </div>
                <?php elseif (!empty($event['short_description'])): ?>
                    <div class="event-description">
                        <?php echo nl2br(htmlspecialchars($event['short_description'])); ?>
                    </div>
                <?php endif; ?>

            </section>

            <aside class="detail-sidebar">
                <div class="info-panel">
                    <h2>Event Information</h2>

                    <dl class="detail-facts">
                        <?php if (!empty($event['location'])): ?>
                            <div>
                                <dt>Location</dt>
                                <dd><?php echo htmlspecialchars($event['location']); ?></dd>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($event['price'])): ?>
                            <div>
                                <dt>Price</dt>
                                <dd><?php echo htmlspecialchars($event['price']); ?></dd>
                            </div>
                        <?php endif; ?>
                    </dl>

                    <?php if ($whatsappLink !== ''): ?>
                        <a class="whatsapp-button" href="<?php echo htmlspecialchars($whatsappLink); ?>" target="_blank" rel="noopener">
                            Enquire on WhatsApp
                        </a>
                        <p class="whatsapp-note">Includes event details, page link, and photo link in the WhatsApp message.</p>
                    <?php endif; ?>
                </div>
            </aside>
        </article>
    <?php else: ?>
        <section class="empty-state">
            <h1>Event not found</h1>
            <p>The event may be unavailable or inactive.</p>
            <a class="event-button" href="events.php">Back to Events</a>
        </section>
    <?php endif; ?>
</main>

<?php include 'footer.php'; ?>

