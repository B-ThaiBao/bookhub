<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../utils/feedback.php';
require_once __DIR__ . '/../../utils/auth.php';

if (!current_user()) { header('Location: /login'); exit; }
if (!is_admin()) { header('Location: /not-found'); exit; }

$baseUrl = 'http://localhost:8000';
$canonical = $baseUrl . ($_SERVER['REQUEST_URI'] ?? '/');
$ogImage = $baseUrl . '/images/logo.png';
$pageTitle  = 'Feedbacks | Bookhub';
$pageDesc = 'Show all feedbacks';
$active = '';

$pdo   = db();
$limit = 12;                                // số item mỗi lần tải
$total = feedbacks_count($pdo);
$list  = feedbacks_chunk($pdo, 0, $limit);

// Partial lazy-load
if (isset($_GET['partial']) && $_GET['partial'] === 'items') {
	$offset = max(0, (int)($_GET['offset'] ?? 0));
	$limitQ = max(1, min(60, (int)($_GET['limit'] ?? $limit)));
	if ($offset >= $total) { exit; }
	$chunk = feedbacks_chunk($pdo, $offset, $limitQ);
	header('Content-Type: text/html; charset=utf-8');
	foreach ($chunk as $f) {
		$name = htmlspecialchars($f['name']);
		$mail = htmlspecialchars($f['email']);
		$subj = htmlspecialchars($f['subject']);
		// cắt message để list gọn gàng (phần đầy đủ xem trong card mở rộng)
		$msg  = htmlspecialchars($f['message']);
		echo '<li class="fb-item">'
			.  '<div class="fb-head">'
			.    '<div class="fb-who">'
			.      '<span class="fb-name">'.$name.'</span>'
			.      '<span class="fb-email">&lt;'.$mail.'&gt;</span>'
			.    '</div>'
			.    '<span class="fb-id">#'.(int)$f['id'].'</span>'
			.  '</div>'
			.  '<div class="fb-subj">'.$subj.'</div>'
			.  '<div class="fb-msg">'.$msg.'</div>'
			.'</li>';
	}
	exit;
}

$view_file = __DIR__ . '/components/feedbacks_list.php';
require __DIR__ . '/layout.php';
