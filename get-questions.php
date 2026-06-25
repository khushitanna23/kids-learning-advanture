<?php
/**
 * API: Fetch active quiz questions
 */
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/db.php';

$result = $mysqli->query("SELECT id, question, option_a, option_b, option_c, option_d, correct_option, category FROM quiz_questions WHERE is_active = 1 ORDER BY RAND() LIMIT 8");

$questions = [];
while ($row = $result->fetch_assoc()) {
    $questions[] = [
        'id' => (int)$row['id'],
        'question' => $row['question'],
        'options' => [
            ['key' => 'a', 'text' => $row['option_a']],
            ['key' => 'b', 'text' => $row['option_b']],
            ['key' => 'c', 'text' => $row['option_c']],
            ['key' => 'd', 'text' => $row['option_d']]
        ],
        'correct' => strtolower($row['correct_option']),
        'category' => $row['category']
    ];
}

echo json_encode(['success' => true, 'questions' => $questions]);
