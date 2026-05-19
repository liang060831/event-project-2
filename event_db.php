<?php
$eventHost = 'localhost';
$eventDbName = 'event_management';
$eventUsername = 'root';
$eventPassword = '';

try {
    $eventPdo = new PDO(
        "mysql:host=$eventHost;dbname=$eventDbName;charset=utf8mb4",
        $eventUsername,
        $eventPassword
    );
    $eventPdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $eventPdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('Event database connection failed: ' . $e->getMessage());
}
?>
