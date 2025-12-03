<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../utils/authors.php';

$active = 'authors';
$baseUrl = 'https://localhost:8000';
$canonical = $baseUrl . ($_SERVER['REQUEST_URI'] ?? '/');

$slug = trim((string)($_GET['slug'] ?? ''));
if ($slug === '') {
	/** Inline “partial” cho dropdown gợi ý (không cần file API riêng) */
	if (isset($_GET['partial']) && $_GET['partial'] === 'suggest') {
		header('Content-Type: application/json; charset=utf-8');
		echo json_encode(authors_suggest(db(), trim($_GET['q'] ?? '')), JSON_UNESCAPED_UNICODE);
		exit;
	}

	/** Tham số trang */
	$page = max(1, (int)($_GET['page'] ?? 1));
	$size = min(48, max(1, (int)($_GET['size'] ?? 12)));
	$sort = (string)($_GET['sort'] ?? 'name_asc');
	$q    = trim((string)($_GET['q'] ?? ''));

	$total  = authors_count(db(), $q);
	$items  = authors_list(db(), $page, $size, $sort, $q);
	$pages  = (int)ceil($total / $size);

	// SEO
	$ogImage = $baseUrl . '/images/logo.png';
	$pageTitle = 'Authors | Bookhub';
	$pageDesc = 'List of authors';

	$view_file = __DIR__ . '/components/authors_index.php';
} else {
	$author = author_by_slug(db(), $slug);
	if (!$author) { http_response_code(404); exit('Author not found'); }

	$books = author_books_sample(db(), (int)$author['id'], 6);

	// SEO
	$ogImage = $author['image_url'] ?? 'https://cdn-icons-png.flaticon.com/512/149/149071.png';
	$pageTitle = $author['name'] . ' | Bookhub';
	$pageDesc = 'Biological information of ' . $author['name'];

	$view_file = __DIR__ . '/components/author_show.php';
}
require __DIR__ . '/layout.php';
