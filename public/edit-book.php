<?php
/**
 * Edit Book Page
 * Form to edit existing books
 */

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../app/Controllers/AuthController.php';

use App\Controllers\AuthController;
use App\Helpers\CSRF;
use eftec\bladeone\BladeOne;

// Check authentication
$authController = new AuthController($pdo);
$authController->requireAuth();

// Initialize BladeOne
$views = __DIR__ . '/../templates';
$cache = __DIR__ . '/../cache';
$blade = new BladeOne($views, $cache, BladeOne::MODE_AUTO);

// Get book ID from query string
$bookId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Render edit book page
echo $blade->run('books.edit', [
    'user' => $authController->getCurrentUser(),
    'book_id' => $bookId,
    'csrf_token' => CSRF::token()
]);
