<?php
// public/auth/reset.php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/csrf.php';
require_once __DIR__ . '/../../utils/auth.php';

if (current_user()) { header('Location: /'); exit; }

$baseUrl = "http://localhost:8000";
$canonical = $baseUrl . ($_SERVER['REQUEST_URI'] ?? '/');
$ogImage = $baseUrl . '/images/logo.png';
$pageTitle = 'Reset Password | Bookhub';
$pageDesc = 'Reset your password';

$errors = [];
$done   = false;

$token = $_GET['token'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	csrf_check();
	$token = $_POST['token'] ?? '';
	$pass  = $_POST['password'] ?? '';
	$confirm = $_POST['confirm'] ?? '';

	if (mb_strlen($pass) < 6) {
		$errors['password'] = 'Min 6 characters.';
	}
	if ($pass !== $confirm) {
		$errors['confirm'] = 'Passwords do not match.';
	}

	if (!$errors) {
		$res = reset_password($token, $pass); // từ includes/auth.php
		if (!empty($res['ok'])) {
			$done = true;
		} else {
			$errors = $res['errors'] ?? ['general' => 'Reset failed'];
		}
	}
}

$view_file = __DIR__ . '/components/reset_form.php';
require __DIR__ . '/layout.php';
