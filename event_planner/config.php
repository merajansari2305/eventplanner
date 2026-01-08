<?php
/**
 * Database Configuration
 * AI Event Planner
 */

$DB_HOST = "localhost";
$DB_NAME = "ai_event_planner";
$DB_USER = "root";
$DB_PASS = ""; // set your MySQL password

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    // Do NOT expose DB errors in production
    http_response_code(500);
    die("Database connection failed");
}

/**
 * App Configuration
 */
define("APP_NAME", "AI Event Planner");
define("BASE_URL", "http://localhost"); // change in production
define("TOKEN_EXPIRY_MINUTES", 15);

/**
 * Security Headers (Recommended)
 */
header("X-Frame-Options: SAMEORIGIN");
header("X-Content-Type-Options: nosniff");
header("Referrer-Policy: strict-origin");

/**
 * Session Settings
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start([
        "cookie_httponly" => true,
        "cookie_samesite" => "Strict",
        "use_strict_mode" => true
    ]);
}
