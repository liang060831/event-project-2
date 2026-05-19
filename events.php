<?php
require 'db.php';

$categorySlug = isset($_GET['category']) ? trim($_GET['category']) : '';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$categoryStmt = $pdo->query("SELECT category_name, slug FROM categories ORDER BY category_name ASC");
$categories = $categoryStmt->fetchAll();

$sql = "
    SELECT
        e.event_id,
        e.title,
        e.slug,
        e.short_description,
        e.location,
        e.price,
        e.cover_image,
        e.whatsapp_number,
        e.featured,
        c.category_name,
        c.slug AS category_slug
    FROM events e
    LEFT JOIN categories c ON e.category_id = c.category_id
    WHERE e.status = 'active'
";

$params = [];

if ($categorySlug !== '') {
    $sql .= " AND c.slug = :category_slug";
    $params['category_slug'] = $categorySlug;
}

if ($search !== '') {
    $sql .= " AND (e.title LIKE :search OR e.short_description LIKE :search OR e.location LIKE :search)";
    $params['search'] = '%' . $search . '%';
}

$sql .= " ORDER BY e.featured = 'yes' DESC, e.created_at DESC";

$eventStmt = $pdo->prepare($sql);
$eventStmt->execute($params);
$events = $eventStmt->fetchAll();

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

function eventWhatsappLink($event) {
    if (empty($event['whatsapp_number'])) {
        return '';
    }

    $eventPath = 'event-detail.php?slug=' . urlencode($event['slug']);
    $imageUrl = !empty($event['cover_image']) ? absoluteUrl(eventImagePath($event['cover_image'])) : '';
    $messageLines = [
        'Hi, I want to enquire about this event:',
        $event['title'],
    ];

    if (!empty($event['short_description'])) {
        $messageLines[] = $event['short_description'];
    }

    $messageLines[] = 'Event link: ' . absoluteUrl($eventPath);

    if ($imageUrl !== '') {
        $messageLines[] = 'Event photo: ' . $imageUrl;
    }

    return 'https://wa.me/' . whatsappNumber($event['whatsapp_number']) . '?text=' . urlencode(implode("\n", $messageLines));
}
?>

<?php include 'header.php'; ?>

<main class="page-wrap">
    <section class="page-heading">
        <p class="eyebrow">Upcoming Events</p>
        <h1>Find Your Next Event</h1>
        <p>Browse active events, view details, and contact the organiser directly from the event page.</p>
    </section>

    <form class="event-filter" method="GET" action="events.php">
        <input
            type="text"
            name="search"
            value="<?php echo htmlspecialchars($search); ?>"
            placeholder="Search events or location"
        >

        <select name="category">
            <option value="">All categories</option>
            <?php foreach ($categories as $category): ?>
                <option
                    value="<?php echo htmlspecialchars($category['slug']); ?>"
                    <?php echo $categorySlug === $category['slug'] ? 'selected' : ''; ?>
                >
                    <?php echo htmlspecialchars($category['category_name']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Search</button>
        <?php if ($search !== '' || $categorySlug !== ''): ?>
            <a class="clear-link" href="events.php">Clear</a>
        <?php endif; ?>
    </form>

    <?php if (count($events) > 0): ?>
        <section class="event-grid">
            <?php foreach ($events as $event): ?>
                <article class="event-card">
                    <a class="event-image" href="event-detail.php?slug=<?php echo urlencode($event['slug']); ?>">
                        <?php if (!empty($event['cover_image'])): ?>
                            <img src="<?php echo htmlspecialchars(eventImagePath($event['cover_image'])); ?>" alt="<?php echo htmlspecialchars($event['title']); ?>">
                        <?php else: ?>
                            <div class="image-placeholder">Event</div>
                        <?php endif; ?>
                    </a>

                    <div class="event-card-body">
                        <div class="event-meta-row">
                            <?php if (!empty($event['category_name'])): ?>
                                <span><?php echo htmlspecialchars($event['category_name']); ?></span>
                            <?php endif; ?>

                            <?php if ($event['featured'] === 'yes'): ?>
                                <strong>Featured</strong>
                            <?php endif; ?>
                        </div>

                        <h2>
                            <a href="event-detail.php?slug=<?php echo urlencode($event['slug']); ?>">
                                <?php echo htmlspecialchars($event['title']); ?>
                            </a>
                        </h2>

                        <?php if (!empty($event['short_description'])): ?>
                            <p><?php echo htmlspecialchars($event['short_description']); ?></p>
                        <?php endif; ?>

                        <dl class="event-facts">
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

                        <div class="event-actions">
                            <a class="event-button" href="event-detail.php?slug=<?php echo urlencode($event['slug']); ?>">View Details</a>
                            <?php $cardWhatsappLink = eventWhatsappLink($event); ?>
                            <?php if ($cardWhatsappLink !== ''): ?>
                                <a class="event-button whatsapp-card-button" href="<?php echo htmlspecialchars($cardWhatsappLink); ?>" target="_blank" rel="noopener">WhatsApp</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>
    <?php else: ?>
        <section class="empty-state">
            <h2>No events found</h2>
            <p>Try another search or category.</p>
        </section>
    <?php endif; ?>
</main>

<?php include 'footer.php'; ?>


