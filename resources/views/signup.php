<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/csrf.php';
require_once __DIR__ . '/../../utils/auth.php';

if (current_user()) { header('Location: /'); exit; }

$baseUrl = "http://localhost:8000";
$canonical = $baseUrl . ($_SERVER['REQUEST_URI'] ?? '/');
$ogImage = $baseUrl . '/images/logo.png';
$pageTitle = 'Sign Up | Bookhub';
$pageDesc = 'Sign up to Bookhub';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	csrf_check();

	$name     = trim($_POST['name'] ?? '');
	$email    = trim($_POST['email'] ?? '');
	$password = $_POST['password'] ?? '';
	$confirm  = $_POST['confirm'] ?? '';

	if ($password !== $confirm) {
		$errors['confirm'] = 'Passwords do not match.';
	}

	if (!$errors) {
		$res = register_user($name, $email, $password); // từ includes/auth.php (MySQL)
		if (!empty($res['ok'])) {
			login_user($email, $password);
			header('Location: /'); exit;
		}
		$errors = $res['errors'] ?? ['general' => 'Register failed'];
	}
}

$view_file = __DIR__ . '/components/signup_form.php';
require __DIR__ . '/layout.php';
?>
