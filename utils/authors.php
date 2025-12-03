<?php
// utils/author.php
declare(strict_types=1);

/** Lấy tổng số author (có lọc q) */
function authors_count(PDO $db, string $q = ''): int {
	if ($q !== '') {
		$st = $db->prepare('SELECT COUNT(*) FROM authors WHERE name LIKE :q');
		$st->execute([':q' => $q.'%']);
	} else {
		$st = $db->query('SELECT COUNT(*) FROM authors');
	}
	return (int) $st->fetchColumn();
}

/** Lấy danh sách author (phân trang + sort + q)
 * $sort: name_asc|name_desc|books_desc|recent_desc
 */
function authors_list(PDO $db, int $page = 1, int $size = 12, string $sort = 'name_asc', string $q = ''): array {
	$page   = max(1, $page);
	$size   = min(48, max(1, $size));
	$offset = ($page - 1) * $size;

	$orderBy = match ($sort) {
		'name_desc'  => 'a.name DESC',
		'books_desc' => 'books_count DESC, a.name ASC',
		'recent_desc'=> 'a.id DESC',
		default      => 'a.name ASC',
	};

	$params = [];
	$where  = '1=1';
	if ($q !== '') {
		$where .= ' AND a.name LIKE :q';
		$params[':q'] = $q.'%';
	}

	$sql = "
	SELECT a.id, a.name, a.slug, a.image_url, a.bio,
	COALESCE(p.books_count, 0) AS books_count
	FROM authors a
	LEFT JOIN (
	SELECT author_id, COUNT(*) AS books_count
	FROM products
	GROUP BY author_id
	) p ON p.author_id = a.id
	WHERE $where
	ORDER BY $orderBy
	LIMIT :limit OFFSET :offset
	";
	$st = $db->prepare($sql);
	foreach ($params as $k=>$v) $st->bindValue($k, $v, PDO::PARAM_STR);
	$st->bindValue(':limit',  $size, PDO::PARAM_INT);
	$st->bindValue(':offset', $offset, PDO::PARAM_INT);
	$st->execute();
	return $st->fetchAll(PDO::FETCH_ASSOC);
}

/** Gợi ý nhanh (dropdown) – gọi ngay trong authors.php khi ?partial=suggest */
function authors_suggest(PDO $db, string $q, int $limit = 8): array {
	if ($q === '') return [];
	$st = $db->prepare('SELECT id, name, slug FROM authors WHERE name LIKE :q ORDER BY name ASC LIMIT :lim');
	$st->bindValue(':q', $q.'%', PDO::PARAM_STR);
	$st->bindValue(':lim', $limit, PDO::PARAM_INT);
	$st->execute();
	return $st->fetchAll(PDO::FETCH_ASSOC);
}

function author_by_slug(PDO $db, string $slug): ?array {
	$st = $db->prepare('SELECT id, name, slug, image_url, bio FROM authors WHERE slug = ? LIMIT 1');
	$st->execute([$slug]);
	$r = $st->fetch(PDO::FETCH_ASSOC);
	return $r ?: null;
}

/** Đếm số sách của 1 author (có thể lọc q theo tiêu đề) */
function author_books_count(PDO $db, int $authorId, string $q = ''): int {
	if ($q !== '') {
		$st = $db->prepare('SELECT COUNT(*) FROM products WHERE author_id = :aid AND title LIKE :q');
		$st->execute([':aid'=>$authorId, ':q'=>$q.'%']);
	} else {
		$st = $db->prepare('SELECT COUNT(*) FROM products WHERE author_id = ?');
		$st->execute([$authorId]);
	}
	return (int)$st->fetchColumn();
}

/** Lấy một vài sách của tác giả (mặc định 6 cuốn) */
function author_books_sample(PDO $db, int $authorId, int $limit = 6): array {
	$limit = max(1, min(12, (int)$limit));
	$sql = "
	SELECT id, title, slug, image_url, price, published_at, views_count
	FROM products
	WHERE author_id = :aid
	ORDER BY published_at DESC, views_count DESC, id DESC
	LIMIT :lim
	";
	$st = $db->prepare($sql);
	$st->bindValue(':aid', $authorId, PDO::PARAM_INT);
	$st->bindValue(':lim', $limit, PDO::PARAM_INT);
	$st->execute();
	return $st->fetchAll(PDO::FETCH_ASSOC);
}

/** Tạo slug thân thiện từ name (ASCII + -) */
function slugify(string $str): string {
	$s = trim(mb_strtolower($str, 'UTF-8'));
	$s = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s);
	$s = preg_replace('/[^a-z0-9]+/i', '-', $s);
	$s = trim($s, '-');
	$s = preg_replace('/-+/', '-', $s);
	return $s ?: 'author';
}

function author_exists_by_slug(PDO $db, string $slug): bool {
	$st = $db->prepare('SELECT 1 FROM authors WHERE slug = ? LIMIT 1');
	$st->execute([$slug]);
	return (bool)$st->fetchColumn();
}

function author_create(
	PDO $db,
	string $name,
	?string $slug = null,
	?string $image_url = null,  // now can be URL or relative path (e.g. /uploads/authors/xxx.jpg)
	?string $bio = null
): array {
	$name = trim($name);
	if ($name === '') return [false, 'Name is required'];
	if (mb_strlen($name) > 255) return [false, 'Name must be ≤ 255 chars'];

	$slug = trim($slug ?? '');
	if ($slug === '') $slug = slugify($name);
	if (mb_strlen($slug) > 255) return [false, 'Slug must be ≤ 255 chars'];

	// ensure unique slug (append -2, -3, ...)
	$try = $slug; $i = 2;
	while (author_exists_by_slug($db, $try)) {
		$try = $slug . '-' . $i;
		$i++;
		if ($i > 9999) return [false, 'Cannot generate unique slug'];
	}
	$slug = $try;

	$image_url = trim((string)$image_url);
	if ($image_url !== '' && mb_strlen($image_url) > 255) {
		return [false, 'Image URL/path must be ≤ 255 chars'];
	}

	$bio = $bio !== null ? trim($bio) : null;

	$st = $db->prepare('INSERT INTO authors (name, slug, image_url, bio) VALUES (?,?,?,?)');
	$st->execute([
		$name,
		$slug,
		$image_url !== '' ? $image_url : null,
		$bio !== '' ? $bio : null,
	]);

	return [true, 'Author created'];
}

/** 10 tác giả mới nhất */
function authors_recent(PDO $db, int $limit = 10): array {
	$limit = max(1, min(50, $limit));
	$st = $db->prepare('SELECT id, name, slug, image_url FROM authors ORDER BY id DESC LIMIT :lim');
	$st->bindValue(':lim', $limit, PDO::PARAM_INT);
	$st->execute();
	return $st->fetchAll(PDO::FETCH_ASSOC);
}
