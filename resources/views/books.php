<?php
// public/books.php
declare(strict_types=1);
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../utils/category.php';
require_once __DIR__ . '/../../utils/book.php';
require_once __DIR__ . '/../../utils/auth.php';

if (!current_user()) { header('Location: /login'); exit; }

$baseUrl = 'http://localhost:8000';
$canonical = $baseUrl . ($_SERVER['REQUEST_URI'] ?? '/');
$slug = trim((string)($_GET['slug'] ?? ''));

if ($slug === '') {
	// Do it later
	$active = 'books';

	$catId = isset($_GET['cat']) ? max(0, (int)$_GET['cat']) : 0;
	$q     = trim((string)($_GET['q'] ?? ''));
	$sort  = (string)($_GET['sort'] ?? 'newest');
	$page  = max(1, (int)($_GET['page'] ?? 1));
	$size  = min(48, max(1, (int)($_GET['size'] ?? 12)));
	$catLimit = 12;

	/* ---- Partial: lazy categories ---- */
	if (isset($_GET['partial']) && $_GET['partial'] === 'categories') {
		$offset = max(0, (int)($_GET['offset'] ?? 0));
		$limit  = max(1, min(48, (int)($_GET['limit'] ?? $catLimit)));
		$total  = categories_count(db());
		if ($offset >= $total) { exit; }                 // hết dữ liệu
		$rows   = categories_chunk(db(), $offset, $limit);
		header('Content-Type: text/html; charset=utf-8');
		foreach ($rows as $c) {
			$href = '/books?'.http_build_query(['cat'=>$c['id'],'q'=>$q,'sort'=>$sort,'size'=>$size,'page'=>1]);
			echo '<li><a class="cat-link" href="'.$href.'">'.htmlspecialchars($c['name']).'</a></li>';
		}
		exit;
	}

	/* ---- Partial: search suggest (dropdown) ---- */
	if (isset($_GET['partial']) && $_GET['partial'] === 'suggest') {
		$term = (string)($_GET['q'] ?? '');
		header('Content-Type: text/html; charset=utf-8');
		if (trim($term) === '') { exit; }
		$sugs = products_suggest(db(), $term, 8);
		if (!$sugs) { exit; }
		echo '<ul class="sugg-list">';
		foreach ($sugs as $s) {
			$url = '/books?slug='.urlencode($s['slug']);
			$img = htmlspecialchars($s['image_url'] ?? '');
			$ttl = htmlspecialchars($s['title']);
			$price = number_format((float)$s['price'], 0, '.', ',');
			echo '<li class="sugg-item"><a href="'.$url.'">
				<img class="sugg-thumb" src="'.$img.'" alt="'.$ttl.'">
				<span class="sugg-ttl">'.$ttl.'</span>
				<span class="sugg-price">'.$price.'</span>
				</a></li>';
		}
		echo '</ul>';
		exit;
	}

	/* ---- Data cho trang list ---- */
	$totalCats = categories_count(db());
	$cats  = categories_chunk(db(), 0, $catLimit);
	$total = products_count(db(), $catId ?: null, $q);
	$items = products_list(db(), $page, $size, $sort, $catId ?: null, $q);
	$pages = (int)ceil($total / $size);

	// SEO
	$ogImage = $baseUrl . '/images/logo.png';
	$pageTitle = 'Books | Bookhub';
	$pageDesc = 'List of books';

	$view_file = __DIR__ . '/components/books_index.php';
} else {
	$book = book_by_slug(db(), $slug);
	if (!$book) { http_response_code(404); exit('Book not found'); }

	$active = 'books';

	$more = [];
	if (!empty($book['author_id'])) {
		$more = more_from_author(db(), (int)$book['author_id'], (int)$book['id'], 6);
	}

	// SEO
	$ogImage = $book['image_url'] ?? 'https://cdn-icons-png.flaticon.com/512/149/149071.png';
	$pageTitle = $book['title'] . ' | Bookhub';
	$pageDesc = 'Information of ' . $book['title'];

	$view_file = __DIR__ . '/components/book_show.php';
}

require __DIR__ . '/layout.php';
