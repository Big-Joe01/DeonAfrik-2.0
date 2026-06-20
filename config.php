<?php
/**
 * DeonAfrik Configuration
 */

// Site settings
define('SITE_NAME',    'DeonAfrik');
define('SITE_TAGLINE', 'Premium Luxury Real Estate in Africa');
define('SITE_EMAIL',   'info@deonafrik.com');
define('SITE_PHONE',   '+234 701 376 3504');
define('SITE_ADDRESS', 'Victoria Island, Lagos, Nigeria');

// File paths
define('ROOT_PATH',          __DIR__);
define('UPLOADS_PATH',       ROOT_PATH . '/uploads/properties/');
define('UPLOADS_VIDEOS_PATH', ROOT_PATH . '/uploads/videos/');
define('DATA_PATH',          ROOT_PATH . '/data/');
define('INCLUDES_PATH',      ROOT_PATH . '/includes/');

// ─── Database Configuration ───────────────────────────────
// Update these values to match your hosting MySQL credentials
define('DB_HOST',    'localhost');
define('DB_NAME',    'deonafrik_db');   // your database name
define('DB_USER',    'root');           // your DB username
define('DB_PASS',    '');               // your DB password
define('DB_CHARSET', 'utf8mb4');

// Admin credentials
define('ADMIN_PASSWORD', 'Gideon@deonAfrik');

// Session settings
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
session_start();

// Error reporting (disable display in production)
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Ensure upload directories exist
foreach ([UPLOADS_PATH, UPLOADS_VIDEOS_PATH, DATA_PATH] as $dir) {
    if (!file_exists($dir)) mkdir($dir, 0755, true);
}

// ─── Helper functions ─────────────────────────────────────

function sanitize(string $input): string {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function generateId(string $prefix = 'id'): string {
    return $prefix . '-' . uniqid();
}

function jsonResponse(array $data, int $status = 200): void {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function isLoggedIn(): bool {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function verifyPassword(string $password): bool {
    return $password === ADMIN_PASSWORD;
}
