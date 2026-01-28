<?php
/**
 * Authentication Controller
 * Handles login and logout operations
 */

namespace App\Controllers;

use App\Models\User;
use App\Helpers\Session;
use App\Helpers\CSRF;

class AuthController
{
    private $userModel;
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
        $this->userModel = new User($pdo);
        
        // Start secure session
        Session::start();
    }

    /**
     * Handle login request
     */
    public function login()
    {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            return;
        }

        // Validate CSRF token
        $input = json_decode(file_get_contents('php://input'), true);
        $csrfToken = $input['csrf_token'] ?? null;
        
        if (!CSRF::validate($csrfToken)) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Invalid CSRF token. Please refresh the page and try again.']);
            return;
        }

        $email = trim($input['email'] ?? '');
        $password = $input['password'] ?? '';

        // Validation
        if (empty($email) || empty($password)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Email and password are required']);
            return;
        }

        // Find user by email
        $user = $this->userModel->findByEmail($email);
        
        if (!$user) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Incorrect email']);
            return;
        }

        // Verify password
        if (!$this->userModel->verifyPassword($password, $user['password'])) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Incorrect password']);
            return;
        }

        // Login successful - set session
        Session::set('user_id', $user['id']);
        Session::set('user_email', $user['email']);
        Session::set('logged_in', true);
        
        // Regenerate session ID after login for security
        Session::regenerate(true);

        // Set secure cookies
        $cookieParams = [
            'expires' => time() + (86400 * 30), // 30 days
            'path' => '/',
            'domain' => '',
            'secure' => isset($_SERVER['HTTPS']),
            'httponly' => true,
            'samesite' => 'Strict'
        ];
        
        setcookie('user_id', $user['id'], $cookieParams);
        setcookie('logged_in', '1', $cookieParams);

        echo json_encode([
            'success' => true,
            'message' => 'Login successful',
            'redirect' => '/library_management_system/public/index.php'
        ]);
    }

    /**
     * Handle logout request
     */
    public function logout()
    {
        // Destroy session
        Session::destroy();

        // Unset all cookies
        if (isset($_COOKIE['user_id'])) {
            setcookie('user_id', '', time() - 3600, '/');
        }
        if (isset($_COOKIE['logged_in'])) {
            setcookie('logged_in', '', time() - 3600, '/');
        }

        header('Location: /library_management_system/public/login.php');
        exit;
    }

    /**
     * Check if user is authenticated
     * @return bool
     */
    public function isAuthenticated()
    {
        Session::start();
        return Session::get('logged_in', false) === true;
    }

    /**
     * Require authentication - redirect if not logged in
     */
    public function requireAuth()
    {
        if (!$this->isAuthenticated()) {
            header('Location: /library_management_system/public/login.php');
            exit;
        }
    }

    /**
     * Get current user
     * @return array|null
     */
    public function getCurrentUser()
    {
        if (!$this->isAuthenticated()) {
            return null;
        }
        
        return $this->userModel->findById(Session::get('user_id'));
    }
}
