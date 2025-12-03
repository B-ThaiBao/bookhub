<?php
// public/auth/forgot.php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/csrf.php';
require_once __DIR__ . '/../../utils/auth.php';
require_once __DIR__ . '/../../utils/mailer.php';

if (current_user()) { header('Location: /'); exit; }

$baseUrl = 'https://localhost:8000';
$canonical = $baseUrl . ($_SERVER['REQUEST_URI'] ?? '/');
$ogImage = $baseUrl . '/images/logo.png';
$pageTitle = 'Forgot password | Bookhub';
$pageDesc  = 'Reset your password';

$errors = [];
$sent   = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	csrf_check();
	$email = trim($_POST['email'] ?? '');

	if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
		$errors['email'] = 'Invalid email.';
	} else {
		$res = create_reset_token($email); // từ includes/auth.php (MySQL)
		// Luôn hiển thị "đã gửi" để tránh dò email tồn tại
		$sent = true;

		// Nếu có token (email tồn tại), gửi link
		if (!empty($res['token'])) {
			$resetUrl = (isset($_SERVER['HTTPS'])?'https':'http').'://'.$_SERVER['HTTP_HOST']
				. BASE_URL . 'reset?token=' . urlencode($res['token']);
			send_reset_email($email, $resetUrl); // ở includes/mailer.php
		}
	}
}

$view_file = __DIR__ . '/components/forgot_form.php';
require __DIR__ . '/layout.php';
