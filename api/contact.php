<?php
/**
 * Contact Form API Endpoint
 */

require_once '../config.php';
require_once '../classes/Contact.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Method not allowed'], 405);
}

$contact = new Contact();
$result = $contact->submit($_POST);

jsonResponse($result, $result['success'] ? 200 : 400);
