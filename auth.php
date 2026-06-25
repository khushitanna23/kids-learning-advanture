<?php
/**
 * SparkleSprout - Authentication Handlers
 */

require_once __DIR__ . '/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Register new user */
function register_user($name, $email, $password, $confirm) {
    global $mysqli;

    if (empty($name) || empty($email) || empty($password) || empty($confirm)) {
        return [
            'success' => false,
            'message' => 'All fields are required.'
        ];
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return [
            'success' => false,
            'message' => 'Please enter a valid email address.'
        ];
    }

    if (strlen($password) < 6) {
        return [
            'success' => false,
            'message' => 'Password must be at least 6 characters.'
        ];
    }

    if ($password !== $confirm) {
        return [
            'success' => false,
            'message' => 'Passwords do not match.'
        ];
    }

    // Check email exists
    $stmt = $mysqli->prepare("SELECT id FROM users WHERE email = ?");

    if (!$stmt) {
        return [
            'success' => false,
            'message' => 'SQL Error: ' . $mysqli->error
        ];
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        return [
            'success' => false,
            'message' => 'This email is already registered.'
        ];
    }

    // Insert user
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $mysqli->prepare("INSERT INTO users (name, email, password, total_stars) VALUES (?, ?, ?, 0)");

    if (!$stmt) {
        return [
            'success' => false,
            'message' => 'SQL Error: ' . $mysqli->error
        ];
    }

    $stmt->bind_param("sss", $name, $email, $hashed_password);

    if ($stmt->execute()) {
        return [
            'success' => true,
            'message' => 'Registration successful! Please login.'
        ];
    } else {
        return [
            'success' => false,
            'message' => 'Registration failed.'
        ];
    }
}

/** Login user */
function login_user($email, $password) {
    global $mysqli;

    if (empty($email) || empty($password)) {
        return [
            'success' => false,
            'message' => 'Email and password are required.'
        ];
    }

    $stmt = $mysqli->prepare("SELECT id, name, email, password, total_stars FROM users WHERE email = ?");

    if (!$stmt) {
        return [
            'success' => false,
            'message' => 'SQL Error: ' . $mysqli->error
        ];
    }

    $stmt->bind_param("s", $email);

    $stmt->execute();

    $result = $stmt->get_result();

    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_stars'] = $user['total_stars'];

        return [
            'success' => true,
            'message' => 'Welcome back, ' . $user['name'] . '!'
        ];
    } else {
        return [
            'success' => false,
            'message' => 'Invalid email or password.'
        ];
    }
}

/** Admin login */
function admin_login($username, $password) {
    global $mysqli;

    $stmt = $mysqli->prepare("SELECT id, username, password FROM admin WHERE username = ?");

    if (!$stmt) {
        return false;
    }

    $stmt->bind_param("s", $username);

    $stmt->execute();

    $result = $stmt->get_result();

    $admin = $result->fetch_assoc();

    if ($admin && password_verify($password, $admin['password'])) {

        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];

        return true;
    }

    return false;
}
?>