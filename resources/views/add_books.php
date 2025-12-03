<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../utils/book.php';
require_once __DIR__ . '/../../utils/category.php';
require_once __DIR__ . '/../../utils/auth.php';

if (!current_user()) {
	header('Location: /login');
	exit;
}
if (!is_admin()) {
	header('Location: /not-found');
	exit;
}

// Basic meta variables (optional)
$baseUrl   = 'http://localhost:8000'; // change to your actual base URL
$canonical = $baseUrl . ($_SERVER['REQUEST_URI'] ?? '/');
$ogImage   = $baseUrl . '/images/logo.png';
$pageTitle = 'Add Books | Bookhub';
$pageDesc  = 'Add one or many books';
$active    = '';

// CSRF token
if (empty($_SESSION['csrf'])) {
	$_SESSION['csrf'] = bin2hex(random_bytes(16));
}
$csrf = $_SESSION['csrf'];

$pdo     = db();
$authors = authors_all($pdo);
$stores  = stores_all($pdo);
$cats    = categories_all($pdo);

$messages = ['ok' => [], 'err' => []];

/**
 * Current file is in:  resources/views/add_books.php
 * Project root is:     dirname(__DIR__, 2)
 * Public dir is:       <project_root>/public
 * Upload dir:          <project_root>/public/uploads/books
 */
$projectRoot   = dirname(__DIR__, 2);
$uploadDir     = $projectRoot . '/public/uploads/books';
$uploadUrlBase = '/uploads/books';

if (!is_dir($uploadDir)) {
	@mkdir($uploadDir, 0775, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	// CSRF
	if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
		$messages['err'][] = 'Invalid CSRF token. Please try again.';
	} else {

		// --- Handle image upload (optional) ---
		$imagePath = ''; // value saved into DB (e.g. /uploads/books/abc.jpg)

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
						// Build file name from title (slug) + timestamp
						$baseName = slugify_book((string)($_POST['title'] ?? 'book'));
						$baseName = $baseName ?: 'book';
						$fileName = $baseName . '-' . time() . '-' . random_int(1000, 9999) . $ext;

						$destPath = rtrim($uploadDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $fileName;

						if (!move_uploaded_file($file['tmp_name'], $destPath)) {
							$messages['err'][] = 'Failed to move uploaded image to server directory.';
						} else {
							// Relative URL path to be stored in DB and used in <img src="...">
							$imagePath = rtrim($uploadUrlBase, '/') . '/' . $fileName;
						}
					}
				}
			}
		}

		// If you want to force image upload, uncomment this:
		// if ($imagePath === '') { $messages['err'][] = 'Please upload a cover image.'; }

		// --- Build payload for book_create() ---
		$payload = [
			'title'       => $_POST['title'] ?? '',
			'slug'        => $_POST['slug'] ?? '',
			'subtitle'    => $_POST['subtitle'] ?? '',
			'author_id'   => $_POST['author_id'] ?? '',
			'store_id'    => $_POST['store_id'] ?? '',
			'description' => $_POST['description'] ?? '',
			'price'       => $_POST['price'] ?? '',
			'image_url'   => $imagePath,            // relative URL path (can be empty)
			'categories'  => $_POST['categories'] ?? [],
		];

		// Only create book if there is no upload/validation error above
		if (!$messages['err']) {
			[$ok, $msg] = book_create($pdo, $payload);
			if ($ok) {
				$messages['ok'][] = $msg;
				$_POST = []; // clear form after successful creation
			} else {
				$messages['err'][] = $msg;
			}
		}
	}
}

// Recent books for the sidebar
$recent = books_recent($pdo, 10);

$view_file = __DIR__ . '/components/add_books_index.php';
require __DIR__ . '/layout.php';
