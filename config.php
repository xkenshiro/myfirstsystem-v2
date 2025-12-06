<?php
// config.php
declare(strict_types=1);
session_start();

$DB_HOST = '127.0.0.1';
$DB_NAME = 'school_portal';
$DB_USER = 'root';
$DB_PASS = ''; // change this to your DB password

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, $options);
} catch (PDOException $e) {
    // In production, do not echo errors like this. Log them.
    die("Database connection failed: " . htmlspecialchars($e->getMessage()));
}
?>
