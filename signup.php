<?php
require './config/db.php';

// User data to be inserted
$email = "officialmuskan176@gmail.com";
$plain_password = "muskan@123";
$phone = "9876543210";
$address = "Biratnagar";

// 1. Hash the password using DEFAULT algorithm
$hashed_password = password_hash($plain_password, PASSWORD_DEFAULT);

// 2. Prepare the SQL statement to prevent SQL injection
$sql = "INSERT INTO users (email, password, phone_number, address) VALUES (?, ?, ?, ?)";
$stmt = $pdo->prepare($sql);

try {
    $stmt->execute([$email, $hashed_password, $phone, $address]);
    echo "User created successfully!";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
