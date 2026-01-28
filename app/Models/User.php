<?php
/**
 * User Model
 * Handles user authentication and data operations
 */

namespace App\Models;

use PDO;

class User
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Find user by email
     * @param string $email
     * @return array|false
     */
    public function findByEmail($email)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }

    /**
     * Find user by ID
     * @param int $id
     * @return array|false
     */
    public function findById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Verify password
     * @param string $password Plain text password
     * @param string $hash Hashed password from database
     * @return bool
     */
    public function verifyPassword($password, $hash)
    {
        return password_verify($password, $hash);
    }

    /**
     * Update user profile image
     * @param int $userId
     * @param string $imageUrl
     * @return bool
     */
    public function updateProfileImage($userId, $imageUrl)
    {
        $stmt = $this->pdo->prepare("UPDATE users SET profile_image = :image_url WHERE id = :id");
        return $stmt->execute([
            'image_url' => $imageUrl,
            'id' => $userId
        ]);
    }
}
