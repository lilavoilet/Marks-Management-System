<?php
require_once __DIR__ . '/config.php';

if (session_status() === PHP_SESSION_NONE) {
	session_start();
}

// Unset all session variables
$_SESSION = [];

// If it's desired to kill the session, also delete the session cookie.
if (ini_get('session.use_cookies')) {
	$params = session_get_cookie_params();
	setcookie(session_name(), '', time() - 42000,
		$params['path'], $params['domain'],
		$params['secure'], $params['httponly']
	);
}

// Finally destroy the session.
session_destroy();

// Redirect back to login with a short query flag the UI can show as a message.
header('Location: login.php?logged_out=1');
exit;
