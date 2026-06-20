<?php
/**
 * Authentication API Endpoint
 */

require_once '../config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Method not allowed'], 405);
}

$password = $_POST['password'] ?? '';

if (verifyPassword($password)) {
    $_SESSION['admin_logged_in'] = true;
    jsonResponse(['success' => true, 'message' => 'Authentication successful']);
} else {
    jsonResponse(['success' => false, 'message' => 'Invalid password'], 401);
}
