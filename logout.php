<?php
require_once 'includes/config.php';
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}
session_destroy();
session_start();
$_SESSION['flash_type'] = 'success';
$_SESSION['flash_message'] = 'You have been logged out. See you soon!';
header('Location: index.php');
exit;
