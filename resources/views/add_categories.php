<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../utils/category.php';
require_once __DIR__ . '/../../utils/auth.php';

if (!current_user()) { header('Location: /login'); exit; }
if (!is_admin()) { header('Location: /not-found'); exit; }

$baseUrl = 'http://localhost:8000';
$canonical = $baseUrl . ($_SERVER['REQUEST_URI'] ?? '/');
$ogImage = $baseUrl . '/images/logo.png';
$pageTitle  = 'Add Categories | Bookhub';
$pageDesc = 'Add one or many categories';

$active = ''; // không highlight menu chính

if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(16)); }
$csrf = $_SESSION['csrf'];

$messages = ['ok'=>[], 'err'=>[]];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
		$messages['err'][] = 'Invalid CSRF token, please try again.';
	} else {
		$raw = (string)($_POST['names'] ?? '');
		// tách theo dòng hoặc dấu phẩy
		$parts = preg_split('/[\r\n,]+/u', $raw);
		$parts = array_values(array_filter(array_map('trim', $parts), fn($s) => $s !== ''));

		if (!$parts) {
			$messages['err'][] = 'Please enter at least one category name.';
		} else {
			$pdo = db();
			$created = 0; $skipped = 0;

			foreach ($parts as $name) {
				[$ok, $msg] = category_create($pdo, $name);
				if ($ok) $created++; else $skipped++;
			}
			if ($created > 0) {
				$messages['ok'][] = "Added {$created} categor" . ($created>1?'ies':'y') . " successfully.";
			}
			if ($skipped > 0) {
				$messages['err'][] = "{$skipped} item(s) skipped (duplicate or invalid).";
			}
		}
	}
}

$recent = categories_recent(db(), 20);

$view_file = __DIR__ . '/components/add_categories_index.php';
require __DIR__ . '/layout.php';
