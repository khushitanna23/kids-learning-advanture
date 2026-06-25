<?php
/**
 * SparkleSprout - Helper Functions
 * FULL FIXED VERSION
 */

require_once __DIR__ . '/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Clean Input
 */
function clean_input($data) {
    global $mysqli;

    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');

    return $mysqli->real_escape_string($data);
}

/**
 * Flash Message
 */
function set_flash($type, $message) {
    $_SESSION['flash_type'] = $type;
    $_SESSION['flash_message'] = $message;
}

function get_flash() {

    if (isset($_SESSION['flash_message'])) {

        $flash = [
            'type' => $_SESSION['flash_type'],
            'message' => $_SESSION['flash_message']
        ];

        unset($_SESSION['flash_type']);
        unset($_SESSION['flash_message']);

        return $flash;
    }

    return null;
}

/**
 * Check Login
 */
function is_logged_in() {

    return isset($_SESSION['user_id']);
}

/**
 * Require Login
 */
function require_login() {

    if (!is_logged_in()) {

        header("Location: login.php");
        exit();
    }
}

/**
 * Get Current User
 */
function get_current_user_data() {

    global $mysqli;

    if (!is_logged_in()) {
        return null;
    }

    $user_id = $_SESSION['user_id'];

    $stmt = $mysqli->prepare("
        SELECT id, name, email, total_stars, created_at
        FROM users
        WHERE id = ?
    ");

    if (!$stmt) {
        return null;
    }

    $stmt->bind_param("i", $user_id);

    $stmt->execute();

    $result = $stmt->get_result();

    return $result->fetch_assoc();
}

/**
 * Add Stars
 */
function add_stars($user_id, $stars, $activity_type, $activity_name) {

    global $mysqli;

    $user_id = (int)$user_id;
    $stars = (int)$stars;

    // Update user stars
    $stmt = $mysqli->prepare("
        UPDATE users
        SET total_stars = total_stars + ?
        WHERE id = ?
    ");

    if ($stmt) {

        $stmt->bind_param("ii", $stars, $user_id);

        $stmt->execute();
    }

    // Insert activity
    $stmt2 = $mysqli->prepare("
        INSERT INTO activities
        (user_id, activity_type, activity_name, stars_earned)
        VALUES (?, ?, ?, ?)
    ");

    if ($stmt2) {

        $stmt2->bind_param(
            "issi",
            $user_id,
            $activity_type,
            $activity_name,
            $stars
        );

        $stmt2->execute();
    }

    return true;
}

/**
 * Log Activity
 */
function log_activity($user_id, $activity_type, $activity_name, $stars = 0) {

    global $mysqli;

    $stmt = $mysqli->prepare("
        INSERT INTO activities
        (user_id, activity_type, activity_name, stars_earned)
        VALUES (?, ?, ?, ?)
    ");

    if ($stmt) {

        $stmt->bind_param(
            "issi",
            $user_id,
            $activity_type,
            $activity_name,
            $stars
        );

        $stmt->execute();
    }
}

/**
 * Save Quiz Score
 */
function save_quiz_score($user_id, $score, $stars) {

    global $mysqli;

    $stmt = $mysqli->prepare("
        INSERT INTO quiz_scores
        (user_id, score, stars)
        VALUES (?, ?, ?)
    ");

    if ($stmt) {

        $stmt->bind_param(
            "iii",
            $user_id,
            $score,
            $stars
        );

        $stmt->execute();
    }

    add_stars(
        $user_id,
        $stars,
        'quiz',
        'Completed Quiz'
    );
}

/**
 * Achievements
 */
function get_achievements($total_stars) {

    $badges = [];

    if ($total_stars >= 5) {

        $badges[] = [
            'name' => 'First Spark',
            'icon' => '✨',
            'desc' => 'Earned 5 stars'
        ];
    }

    if ($total_stars >= 15) {

        $badges[] = [
            'name' => 'Bright Star',
            'icon' => '🌟',
            'desc' => 'Earned 15 stars'
        ];
    }

    if ($total_stars >= 30) {

        $badges[] = [
            'name' => 'Super Learner',
            'icon' => '🚀',
            'desc' => 'Earned 30 stars'
        ];
    }

    if ($total_stars >= 50) {

        $badges[] = [
            'name' => 'Rainbow Hero',
            'icon' => '🌈',
            'desc' => 'Earned 50 stars'
        ];
    }

    if ($total_stars >= 100) {

        $badges[] = [
            'name' => 'Cosmic Champion',
            'icon' => '👑',
            'desc' => 'Earned 100 stars'
        ];
    }

    return $badges;
}

/**
 * Learning Progress
 */
function learning_progress($activity_count) {

    $max = 20;

    return min(
        100,
        round(($activity_count / $max) * 100)
    );
}

?>