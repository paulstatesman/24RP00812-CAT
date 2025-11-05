<?php
// One-time script to seed an admin user directly into the database.
// Visit: http://localhost/karongi-library/scripts/seed_admin.php
// Afterwards, DELETE this file for security.
require_once __DIR__ . '/../config/db.php';

$email = 'admin@rpk.rw';
$username = 'Administrator';
$user_code = 'ADMIN001';
$password_plain = 'Admin@123';

try {
    // Check if admin already exists
    $stmt = $conn->prepare('SELECT id FROM users WHERE email = ? OR user_id = ?');
    $stmt->bind_param('ss', $email, $user_code);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        echo 'Admin user already exists.';
        exit;
    }
    $stmt->close();

    $hash = password_hash($password_plain, PASSWORD_DEFAULT);
    $role = 'admin';

    $stmt = $conn->prepare('INSERT INTO users (username, email, password_hash, user_id, role) VALUES (?,?,?,?,?)');
    $stmt->bind_param('sssss', $username, $email, $hash, $user_code, $role);
    $stmt->execute();

    echo 'Admin user created successfully. Email: ' . htmlspecialchars($email) . ' Password: ' . htmlspecialchars($password_plain);
} catch (Throwable $e) {
    http_response_code(500);
    echo 'Failed to create admin user.';
}
