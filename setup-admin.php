<?php
/**
 * One-time script: Set admin password to admin123
 * Run once: http://localhost/sparklesprout-kids/database/setup-admin.php
 * DELETE this file after running!
 */
require_once __DIR__ . '/../includes/db.php';

$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $mysqli->prepare('UPDATE admin SET password = ? WHERE username = ?');
$username = 'admin';
$stmt->bind_param('ss', $hash, $username);

if ($stmt->execute()) {
    echo '<h2>✅ Admin password updated!</h2>';
    echo '<p>Username: <strong>admin</strong><br>Password: <strong>admin123</strong></p>';
    echo '<p style="color:red;"><strong>Delete this file now for security!</strong></p>';
} else {
    echo 'Failed. Import schema.sql first.';
}
