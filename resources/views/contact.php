<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../utils/feedback.php';

$baseUrl = 'http://localhost:8000';
$canonical = $baseUrl . ($_SERVER['REQUEST_URI'] ?? '/');
$ogImage = $baseUrl . '/images/logo.png';
$pageTitle  = 'Contact | Bookhub';
$pageDesc = 'Write me anything';

$active = 'contact';

if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(16)); }
$csrf = $_SESSION['csrf'];

$messages = ['ok'=>[], 'err'=>[]];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
		$messages['err'][] = 'Invalid CSRF token, please try again.';
	} else {
		$name    = (string)($_POST['name'] ?? '');
		$email   = (string)($_POST['email'] ?? '');
		$subject = (string)($_POST['subject'] ?? '');
		$message = (string)($_POST['message'] ?? '');

		[$ok, $msg] = feedback_create(db(), $name, $email, $subject, $message);
		if ($ok) {
			$messages['ok'][] = $msg;
			// Xoá dữ liệu form sau khi gửi thành công
			$_POST = [];
		} else {
			$messages['err'][] = $msg;
		}
	}
}

$view_file = __DIR__ . '/components/contact.php';
require __DIR__ . '/layout.php';
