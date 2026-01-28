<?php
/**
 * Cloudinary Configuration
 * Handles image upload to Cloudinary cloud storage
 */

require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use Cloudinary\Configuration\Configuration;
use Cloudinary\Api\Upload\UploadApi;

/**
 * --------------------------------------------------
 * Load Environment Variables
 * --------------------------------------------------
 */
$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

/**
 * --------------------------------------------------
 * Cloudinary Global Configuration (RUN ONCE)
 * --------------------------------------------------
 */
Configuration::instance([
    'cloud' => [
        'cloud_name' => $_ENV['CLOUDINARY_CLOUD_NAME'],
        'api_key'    => $_ENV['CLOUDINARY_API_KEY'],
        'api_secret' => $_ENV['CLOUDINARY_API_SECRET'],
    ]
]);

/**
 * --------------------------------------------------
 * Upload image to Cloudinary
 * --------------------------------------------------
 * @param string $filePath Temporary file path
 * @param string $folder   Optional folder name
 * @return string          Secure HTTPS URL
 * @throws Exception
 */
function uploadToCloudinary($filePath, $folder = 'library_management')
{
    try {
        if (!file_exists($filePath)) {
            throw new Exception("File not found: " . $filePath);
        }

        $uploadApi = new UploadApi();

        $result = $uploadApi->upload($filePath, [
            'folder'        => $folder,
            'resource_type' => 'image',
            'overwrite'     => true,
            'invalidate'    => true,
        ]);

        return $result['secure_url'];

    } catch (Exception $e) {
        throw new Exception("Cloudinary upload failed: " . $e->getMessage());
    }
}
?>