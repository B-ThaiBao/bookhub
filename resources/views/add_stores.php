<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../utils/store.php';
require_once __DIR__ . '/../../utils/auth.php';

if (!current_user()) { header('Location: /login'); exit; }
if (!is_admin()) { header('Location: /not-found'); exit; }

$baseUrl = 'http://localhost:8000';
$canonical = $baseUrl . ($_SERVER['REQUEST_URI'] ?? '/');
$ogImage = $baseUrl . '/images/logo.png';
$pageTitle  = 'Add Stores | Bookhub';
$pageDesc = 'Add one or many stores';

$active = '';

if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(16)); }
$csrf = $_SESSION['csrf'];

$messages = ['ok'=>[], 'err'=>[]];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
		$messages['err'][] = 'Invalid CSRF token, please try again.';
	} else {
		$name     = (string)($_POST['name'] ?? '');
		$slug     = (string)($_POST['slug'] ?? '');
		$phone    = (string)($_POST['phone'] ?? '');
		$email    = (string)($_POST['email'] ?? '');
		$address  = (string)($_POST['address'] ?? '');
		$postcode = (string)($_POST['postcode'] ?? '');
		$lat      = $_POST['latitude'] ?? '';
		$lng      = $_POST['longitude'] ?? '';

		[$ok, $msg] = store_create(db(), $name, $slug, $phone, $email, $address, $postcode, $lat, $lng);
		if ($ok) {
			$messages['ok'][] = $msg;
			$_POST = []; // clear form
		} else {
			$messages['err'][] = $msg;
		}
	}
}

$recent = stores_recent(db(), 10);

$view_file = __DIR__ . '/components/add_stores_index.php';
require __DIR__ . '/layout.php';
