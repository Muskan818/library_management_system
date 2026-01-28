<?php
/**
 * Home Page - Book Listing
 * Displays paginated list of books with search functionality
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

// Render home page
echo $blade->run('books.index', [
    'user' => $authController->getCurrentUser(),
    'csrf_token' => CSRF::token()
]);
