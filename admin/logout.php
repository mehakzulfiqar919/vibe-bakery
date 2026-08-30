<?php
/**
 * ============================================================
 * ADMIN LOGOUT
 * ============================================================
 * Fully destroys the session (data + cookie) and redirects to login.
 */

require_once __DIR__ . '/../config/security.php';
secureSessionStart();

$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}

session_destroy();

header('Location: login.php');
exit;
