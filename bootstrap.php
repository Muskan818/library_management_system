<?php
/**
 * Bootstrap File
 * Initializes sessions and CSRF protection
 * Include this file at the beginning of all PHP files
 */

require_once __DIR__ . '/vendor/autoload.php';

use App\Helpers\Session;
use App\Helpers\CSRF;

// Start secure session
Session::start();

// Generate CSRF token if not exists
CSRF::generate();

