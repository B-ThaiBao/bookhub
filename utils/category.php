<?php
declare(strict_types=1);

/** Lấy một “chunk” category để lazy load */
function categories_chunk(PDO $db, int $offset = 0, int $limit = 12): array {
	$offset = max(0, $offset);
	$limit  = min(48, max(1, $limit));
	$st = $db->prepare('SELECT id, name FROM categories ORDER BY name ASC LIMIT :lim OFFSET :off');
	$st->bindValue(':lim', $limit, PDO::PARAM_INT);
	$st->bindValue(':off', $offset, PDO::PARAM_INT);
	$st->execute();
	return $st->fetchAll(PDO::FETCH_ASSOC);
}

/** Kiểm tra tồn tại theo tên (case-insensitive) */
function category_exists(PDO $db, string $name): bool {
	$st = $db->prepare('SELECT 1 FROM categories WHERE LOWER(name) = LOWER(?) LIMIT 1');
	$st->execute([$name]);
	return (bool)$st->fetchColumn();
}

/** Tạo 1 category, trả về [ok, message] */
function category_create(PDO $db, string $name): array {
	$name = trim($name);
	if ($name === '') return [false, 'Name is required'];
	if (mb_strlen($name) > 160) return [false, 'Name must be ≤ 160 characters'];
	if (category_exists($db, $name)) return [false, 'Category already exists'];

	$st = $db->prepare('INSERT INTO categories (name) VALUES (?)');
	$st->execute([$name]);
	return [true, 'Created'];
}

/** 20 category mới nhất để hiển thị */
function categories_recent(PDO $db, int $limit = 20): array {
	$limit = max(1, min(50, $limit));
	$sql = "SELECT id, name FROM categories ORDER BY id DESC LIMIT :lim";
	$st = $db->prepare($sql);
	$st->bindValue(':lim', $limit, PDO::PARAM_INT);
	$st->execute();
	return $st->fetchAll(PDO::FETCH_ASSOC);
}

/** Tổng số category để biết khi nào hết */
function categories_count(PDO $db): int {
	return (int)$db->query('SELECT COUNT(*) FROM categories')->fetchColumn();
}

function categories_all(PDO $db): array {
	return $db->query('SELECT id, name FROM categories ORDER BY name ASC')->fetchAll(PDO::FETCH_ASSOC);
}
