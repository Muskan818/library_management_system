<?php
/**
 * Books API Endpoint
 * Handles AJAX requests for book operations
 */

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/BookController.php';

use App\Controllers\AuthController;
use App\Controllers\BookController;

// Check authentication
$authController = new AuthController($pdo);
$authController->requireAuth();

$bookController = new BookController($pdo);

// Route based on action
$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'index':
        $bookController->index();
        break;
    case 'show':
        $bookController->show();
        break;
    case 'create':
        $bookController->create();
        break;
    case 'update':
        $bookController->update();
        break;
    case 'delete':
        $bookController->delete();
        break;
    case 'categories':
        $bookController->getCategories();
        break;
    default:
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Action not found']);
        break;
}
