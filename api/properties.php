<?php
/**
 * Properties API Endpoint
 */

require_once '../config.php';
require_once '../classes/Property.php';

header('Content-Type: application/json');

$propertyManager = new Property();
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

switch ($method) {
    case 'GET':
        if ($action === 'single' && isset($_GET['id'])) {
            $property = $propertyManager->getById($_GET['id']);
            if ($property) {
                jsonResponse($property);
            } else {
                jsonResponse(['error' => 'Property not found'], 404);
            }
        } elseif ($action === 'tags') {
            jsonResponse($propertyManager->getTags());
        } else {
            $tag = $_GET['tag'] ?? 'All';
            jsonResponse($propertyManager->getByTag($tag));
        }
        break;

    case 'POST':
        requireLogin();
        
        try {
            $data = [
                'title' => sanitize($_POST['title'] ?? ''),
                'location' => sanitize($_POST['location'] ?? ''),
                'price' => sanitize($_POST['price'] ?? ''),
                'bedrooms' => (int)($_POST['bedrooms'] ?? 1),
                'bathrooms' => (int)($_POST['bathrooms'] ?? 1),
                'area' => sanitize($_POST['area'] ?? ''),
                'tag' => sanitize($_POST['tag'] ?? 'New Listing'),
                'description' => sanitize($_POST['description'] ?? ''),
                'image' => ''
            ];

            // Handle image upload
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $data['image'] = $propertyManager->uploadImage($_FILES['image']);
            } elseif (!empty($_POST['existing_image'])) {
                $data['image'] = $_POST['existing_image'];
            }

            if (empty($data['title']) || empty($data['location']) || empty($data['price'])) {
                jsonResponse(['error' => 'Missing required fields'], 400);
            }

            $property = $propertyManager->add($data);
            jsonResponse(['success' => true, 'property' => $property]);
        } catch (Exception $e) {
            jsonResponse(['error' => $e->getMessage()], 400);
        }
        break;

    case 'PUT':
        requireLogin();
        
        parse_str(file_get_contents('php://input'), $_PUT);
        $id = $_GET['id'] ?? '';
        
        if (empty($id)) {
            jsonResponse(['error' => 'Property ID required'], 400);
        }

        $existing = $propertyManager->getById($id);
        if (!$existing) {
            jsonResponse(['error' => 'Property not found'], 404);
        }

        $data = [
            'title' => sanitize($_PUT['title'] ?? $existing['title']),
            'location' => sanitize($_PUT['location'] ?? $existing['location']),
            'price' => sanitize($_PUT['price'] ?? $existing['price']),
            'bedrooms' => (int)($_PUT['bedrooms'] ?? $existing['bedrooms']),
            'bathrooms' => (int)($_PUT['bathrooms'] ?? $existing['bathrooms']),
            'area' => sanitize($_PUT['area'] ?? $existing['area']),
            'tag' => sanitize($_PUT['tag'] ?? $existing['tag']),
            'description' => sanitize($_PUT['description'] ?? $existing['description']),
            'image' => $_PUT['image'] ?? $existing['image']
        ];

        $property = $propertyManager->update($id, $data);
        jsonResponse(['success' => true, 'property' => $property]);
        break;

    case 'DELETE':
        requireLogin();
        
        $id = $_GET['id'] ?? '';
        
        if (empty($id)) {
            jsonResponse(['error' => 'Property ID required'], 400);
        }

        if ($propertyManager->delete($id)) {
            jsonResponse(['success' => true]);
        } else {
            jsonResponse(['error' => 'Failed to delete property'], 500);
        }
        break;

    default:
        jsonResponse(['error' => 'Method not allowed'], 405);
}
