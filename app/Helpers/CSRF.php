<?php
/**
 * CSRF Token Helper Class
 * Generates and validates CSRF tokens
 */

namespace App\Helpers;

use App\Helpers\Session;

class CSRF
{
    const TOKEN_NAME = 'csrf_token';
    const TOKEN_EXPIRY = 3600; // 1 hour

    /**
     * Generate CSRF token
     * @return string
     */
    public static function generate()
    {
        Session::start();
        
        // Generate token if not exists or expired
        if (!Session::has(self::TOKEN_NAME) || 
            (Session::has('csrf_token_time') && time() - Session::get('csrf_token_time') > self::TOKEN_EXPIRY)) {
            $token = bin2hex(random_bytes(32));
            Session::set(self::TOKEN_NAME, $token);
            Session::set('csrf_token_time', time());
        }
        
        return Session::get(self::TOKEN_NAME);
    }

    /**
     * Get current CSRF token (generates if not exists)
     * @return string
     */
    public static function token()
    {
        Session::start();
        $token = Session::get(self::TOKEN_NAME);
        
        // Generate token if it doesn't exist or is expired
        if (empty($token) || 
            (Session::has('csrf_token_time') && time() - Session::get('csrf_token_time') > self::TOKEN_EXPIRY)) {
            return self::generate();
        }
        
        return $token;
    }

    /**
     * Validate CSRF token
     * @param string|null $token
     * @return bool
     */
    public static function validate($token = null)
    {
        Session::start();
        
        // Get token from parameter first (for JSON requests)
        if ($token === null) {
            // Try POST/GET for form submissions
            $token = $_POST[self::TOKEN_NAME] ?? $_GET[self::TOKEN_NAME] ?? null;
        }
        
        // Get token from headers (for AJAX requests) if still null
        if ($token === null) {
            $headers = getallheaders();
            if ($headers) {
                $token = $headers['X-CSRF-Token'] ?? $headers['x-csrf-token'] ?? null;
            }
        }
        
        if (empty($token)) {
            return false;
        }
        
        $sessionToken = Session::get(self::TOKEN_NAME);
        
        // Check if token exists and matches
        if (empty($sessionToken)) {
            return false;
        }
        
        // Check if token expired
        if (Session::has('csrf_token_time') && time() - Session::get('csrf_token_time') > self::TOKEN_EXPIRY) {
            return false;
        }
        
        // Use hash_equals for timing attack prevention
        return hash_equals($sessionToken, $token);
    }

    /**
     * Generate CSRF token field HTML
     * @return string
     */
    public static function field()
    {
        $token = self::generate();
        return '<input type="hidden" name="' . htmlspecialchars(self::TOKEN_NAME) . '" value="' . htmlspecialchars($token) . '">';
    }

    /**
     * Get CSRF token as meta tag (for JavaScript)
     * @return string
     */
    public static function meta()
    {
        $token = self::generate();
        return '<meta name="csrf-token" content="' . htmlspecialchars($token) . '">';
    }
}

