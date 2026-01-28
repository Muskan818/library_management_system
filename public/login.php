<?php
/**
 * Login Page
 * Handles user authentication (GET: show form, POST: process login via AJAX)
 */

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../app/Controllers/AuthController.php';

use App\Controllers\AuthController;
use App\Helpers\CSRF;
use eftec\bladeone\BladeOne;

$authController = new AuthController($pdo);

// Handle POST request (AJAX login)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $authController->login();
    exit;
}

// Check if already logged in (GET request)
if ($authController->isAuthenticated()) {
    header('Location: /library_management_system/public/index.php');
    exit;
}

// Initialize BladeOne
$views = __DIR__ . '/../templates';
$cache = __DIR__ . '/../cache';
$blade = new BladeOne($views, $cache, BladeOne::MODE_AUTO);

// Render login page
echo $blade->run('auth.login', [
    'csrf_token' => CSRF::token()
]);
