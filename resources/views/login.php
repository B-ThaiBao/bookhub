<?php
// public/auth/login.php
declare(strict_types=1);
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/csrf.php';
require_once __DIR__ . '/../../utils/auth.php';

if (current_user()) { header('Location: /'); exit; }

$baseUrl = "http://localhost:8000";
$canonical = $baseUrl . ($_SERVER['REQUEST_URI'] ?? '/');
$ogImage = $baseUrl . '/images/logo.png';
$pageTitle = 'Login | Bookhub';
$pageDesc = 'Login to Bookhub';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	csrf_check(); // bắt buộc

	$email = trim($_POST['email'] ?? '');
	$pass  = $_POST['password'] ?? '';

	$res = login_user($email, $pass);
	if (!empty($res['ok'])) {
		header('Location: /'); exit;
	}
	$errors = $res['errors'] ?? ['general' => 'Login failed'];
}

// chỉ định view
$view_file = __DIR__ . '/components/login_form.php';
require __DIR__ . '/layout.php';
?>
