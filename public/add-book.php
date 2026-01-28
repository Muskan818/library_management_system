<?php
/**
 * Add Book Page
 * Form to add new books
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

// Render add book page
echo $blade->run('books.add', [
    'user' => $authController->getCurrentUser(),
    'csrf_token' => CSRF::token()
]);
