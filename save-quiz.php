<?php
/**
 * API: Save quiz score to database
 */
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/functions.php';

if (!is_logged_in()) {
    echo json_encode(['success' => false, 'message' => 'Please log in to save your quiz score.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$score = (int)($input['score'] ?? 0);
$total = (int)($input['total'] ?? 0);

$stars = max(1, (int)round(($score / max($total, 1)) * 5));
$user_id = (int)$_SESSION['user_id'];

save_quiz_score($user_id, $score, $stars);
$user = get_current_user_data();

echo json_encode([
    'success' => true,
    'stars' => $stars,
    'total_stars' => $user['total_stars'] ?? 0
]);
