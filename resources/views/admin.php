<?php
// public/admin.php
declare(strict_types=1);
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../utils/auth.php';
require_once __DIR__ . '/../../utils/category.php';
require_once __DIR__ . '/../../utils/book.php';
require_once __DIR__ . '/../../utils/authors.php';
require_once __DIR__ . '/../../utils/store.php';

if (!current_user()) { header('Location: /login'); exit; }
if (!is_admin()) { header('Location: /not-found'); exit; }

$baseUrl = 'http://localhost:8000';
$canonical = $baseUrl . ($_SERVER['REQUEST_URI'] ?? '/');
$ogImage = $baseUrl . '/images/logo.png';
$pageTitle  = 'Admin | Bookhub';
$pageDesc = 'Admin dashboard';

$active = '';

$stats = [
	'users' => users_count(db()),
	'books' => products_count(db()),
	'authors' => authors_count(db()),
	'categories' => categories_count(db()),
	'stores' => stores_count(db()),
];

$view_file = __DIR__ . '/components/admin_dashboard.php';
require __DIR__ . '/layout.php';
