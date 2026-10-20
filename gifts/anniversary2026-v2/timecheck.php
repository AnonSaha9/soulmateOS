<?php
// timecheck.php - Server time API

// Prevent caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// Set JSON header
header('Content-Type: application/json');

// Get current server time
$server_time = time();

// Validate request (optional security)
$is_valid = true;

// Simple validation - check referer if needed
if (isset($_SERVER['HTTP_REFERER'])) {
    $referer = parse_url($_SERVER['HTTP_REFERER'], PHP_URL_HOST);
    $server = $_SERVER['SERVER_NAME'];
    // You can add more validation here
}

// Return server time
echo json_encode([
    'success' => $is_valid,
    'timestamp' => $server_time,
    'date' => date('Y-m-d H:i:s', $server_time),
    'timezone' => date_default_timezone_get()
]);

exit;
?>