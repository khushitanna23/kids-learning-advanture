<?php
/**
 * API: Track learning activity and award stars
 */
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/functions.php';

if (!is_logged_in()) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$type = clean_input($input['activity_type'] ?? '');
$name = clean_input($input['activity_name'] ?? '');
$stars = (int)($input['stars'] ?? 1);

if (empty($type) || empty($name)) {
    echo json_encode(['success' => false]);
    exit;
}

$user_id = (int)$_SESSION['user_id'];
add_stars($user_id, $stars, $type, $name);

$user = get_current_user_data();
echo json_encode([
    'success' => true,
    'total_stars' => $user['total_stars'] ?? 0
]);
