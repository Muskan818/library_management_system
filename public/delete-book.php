<?php
/**
 * Delete Book Handler
 * This endpoint is handled via AJAX in books.php
 * This file exists for consistency but redirects to books API
 */

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../app/Controllers/AuthController.php';

use App\Controllers\AuthController;

// Check authentication
$authController = new AuthController($pdo);
$authController->requireAuth();

// Delete is handled via AJAX through books.php?action=delete
// This file redirects to home if accessed directly
header('Location: /library_management_system/public/index.php');
exit;
