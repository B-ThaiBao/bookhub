<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../utils/authors.php';
require_once __DIR__ . '/../../utils/auth.php';

if (!current_user()) {
	header('Location: /login');
	exit;
}
if (!is_admin()) {
	header('Location: /not-found');
	exit;
}

$baseUrl   = 'http://localhost:8000'; // change this if you have a BASE_URL config
$canonical = $baseUrl . ($_SERVER['REQUEST_URI'] ?? '/');
$ogImage   = $baseUrl . '/images/logo.png';
$pageTitle = 'Add Authors | Bookhub';
$pageDesc  = 'Add one or many authors';
$active    = '';

if (empty($_SESSION['csrf'])) {
	$_SESSION['csrf'] = bin2hex(random_bytes(16));
}
$csrf = $_SESSION['csrf'];

$messages = ['ok' => [], 'err' => []];

$pdo = db();

/**
 * This file lives at something like:
 *   resources/views/add_authors.php  OR  public/add-authors.php
 *
 * In both cases, project root is dirname(__DIR__, 2)
 *   projectRoot: <root>
 *   public dir:  <root>/public
 *   upload dir:  <root>/public/uploads/authors
 */
$projectRoot   = dirname(__DIR__, 2);
$uploadDir     = $projectRoot . '/public/uploads/authors';
$uploadUrlBase = '/uploads/authors';

if (!is_dir($uploadDir)) {
	@mkdir($uploadDir, 0775, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
		$messages['err'][] = 'Invalid CSRF token, please try again.';
	} else {

		// --- Handle avatar upload (optional) ---
		$imagePath = ''; // relative URL path to store in DB, e.g. /uploads/authors/abc.jpg

		if (!empty($_FILES['image']['name'])) {
			$file = $_FILES['image'];

			if ($file['error'] !== UPLOAD_ERR_OK) {
				$messages['err'][] = 'Image upload error (code: ' . (int)$file['error'] . ').';
			} else {
				// Max size: 2MB
				$maxSize = 2 * 1024 * 1024;
				if ($file['size'] > $maxSize) {
					$messages['err'][] = 'Image is too large. Maximum size is 2MB.';
				} else {
					// Check MIME type
					$finfo = new finfo(FILEINFO_MIME_TYPE);
					$mime  = $finfo->file($file['tmp_name']);
					$ext   = match ($mime) {
						'image/jpeg' => '.jpg',
						'image/png'  => '.png',
						'image/webp' => '.webp',
						default      => '',
					};

					if ($ext === '') {
						$messages['err'][] = 'Unsupported image format. Please use JPG, PNG, or WEBP.';
					} else {
						// Build file name from slugified name + timestamp
						$baseName = slugify((string)($_POST['name'] ?? 'author'));
						$baseName = $baseName ?: 'author';
						$fileName = $baseName . '-' . time() . '-' . random_int(1000, 9999) . $ext;

						$destPath = rtrim($uploadDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $fileName;

						if (!move_uploaded_file($file['tmp_name'], $destPath)) {
							$messages['err'][] = 'Failed to move uploaded image to server directory.';
						} else {
							$imagePath = rtrim($uploadUrlBase, '/') . '/' . $fileName;
						}
					}
				}
			}
		}

		// If you want to force avatar upload, uncomment this:
		// if ($imagePath === '') { $messages['err'][] = 'Please upload an avatar image.'; }

		$name = (string)($_POST['name'] ?? '');
		$slug = (string)($_POST['slug'] ?? '');
		$bio  = (string)($_POST['bio'] ?? '');

		if (!$messages['err']) {
			[$ok, $msg] = author_create($pdo, $name, $slug, $imagePath, $bio);
			if ($ok) {
				$messages['ok'][] = $msg;
				// reset form after successful creation
				$_POST = [];
			} else {
				$messages['err'][] = $msg;
			}
		}
	}
}

$recent = authors_recent($pdo, 10);

$view_file = __DIR__ . '/components/add_authors_index.php';
require __DIR__ . '/layout.php';
