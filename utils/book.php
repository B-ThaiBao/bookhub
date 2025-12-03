<?php
declare(strict_types=1);

function book_by_slug(PDO $db, string $slug): ?array {
	$sql = "
	SELECT
	p.id, p.title, p.subtitle, p.slug, p.description, p.price, p.views_count,
	p.image_url, p.published_at,
	a.id  AS author_id, a.name AS author_name, a.slug AS author_slug, a.image_url AS author_image,
	s.id  AS store_id,  s.name AS store_name,  s.slug AS store_slug,
	s.phone, s.email, s.address, s.postcode, s.latitude, s.longitude
	FROM products p
	LEFT JOIN authors a ON a.id = p.author_id
	LEFT JOIN stores  s ON s.id = p.store_id
	WHERE p.slug = ?
	LIMIT 1
	";
	$st = $db->prepare($sql);
	$st->execute([$slug]);
	$row = $st->fetch(PDO::FETCH_ASSOC);

	// tăng view đơn giản (tuỳ chọn)
	if ($row) {
		$up = $db->prepare("UPDATE products SET views_count = views_count + 1 WHERE id = ?");
		$up->execute([$row['id']]);
		$row['views_count']++;
	}
	return $row ?: null;
}

/** Một vài sách khác cùng tác giả (loại trừ sách hiện tại) */
function more_from_author(PDO $db, int $authorId, int $excludeProductId, int $limit = 6): array {
	$limit = max(1, min(12, $limit));
	$st = $db->prepare("
		SELECT id, title, slug, image_url, price, published_at
		FROM products
		WHERE author_id = :aid AND id <> :pid
		ORDER BY published_at DESC, id DESC
		LIMIT :lim
		");
	$st->bindValue(':aid', $authorId, PDO::PARAM_INT);
	$st->bindValue(':pid', $excludeProductId, PDO::PARAM_INT);
	$st->bindValue(':lim', $limit, PDO::PARAM_INT);
	$st->execute();
	return $st->fetchAll(PDO::FETCH_ASSOC);
}


/** Đếm products theo bộ lọc */
function products_count(PDO $db, ?int $categoryId = null, string $q = ''): int {
	$where = '1=1';
	$params = [];
	if ($categoryId) {
		$where .= ' AND p.id IN (SELECT product_id FROM product_categories WHERE category_id = :cid)';
		$params[':cid'] = $categoryId;
	}
	if ($q !== '') {
		$where .= ' AND p.title LIKE :q';
		$params[':q'] = $q.'%';
	}
	$sql = "SELECT COUNT(*) FROM products p WHERE $where";
	$st = $db->prepare($sql);
	foreach ($params as $k=>$v) {
		$st->bindValue($k, $v, is_int($v)?PDO::PARAM_INT:PDO::PARAM_STR);
	}
	$st->execute();
	return (int)$st->fetchColumn();
}

/** List products theo bộ lọc + sort + phân trang
 * $sort: newest|price_asc|price_desc|views_desc
 */
function products_list(
	PDO $db, int $page = 1, int $size = 12, string $sort = 'newest', ?int $categoryId = null, string $q = ''
): array {
	$page   = max(1, $page);
	$size   = min(48, max(1, $size));
	$offset = ($page - 1) * $size;

	$orderBy = match ($sort) {
		'price_asc'  => 'p.price ASC, p.id DESC',
		'price_desc' => 'p.price DESC, p.id DESC',
		'views_desc' => 'p.views_count DESC, p.id DESC',
		default      => 'p.published_at DESC, p.id DESC',
	};

	$where = '1=1';
	$params = [];
	if ($categoryId) {
		$where .= ' AND p.id IN (SELECT product_id FROM product_categories WHERE category_id = :cid)';
		$params[':cid'] = $categoryId;
	}
	if ($q !== '') {
		$where .= ' AND p.title LIKE :q';
		$params[':q'] = $q.'%';
	}

	$sql = "
	SELECT p.id, p.title, p.subtitle, p.slug, p.price, p.image_url, p.published_at, p.views_count
	FROM products p
	WHERE $where
	ORDER BY $orderBy
	LIMIT :lim OFFSET :off
	";
	$st = $db->prepare($sql);
	foreach ($params as $k=>$v) {
		$st->bindValue($k, $v, is_int($v)?PDO::PARAM_INT:PDO::PARAM_STR);
	}
	$st->bindValue(':lim', $size, PDO::PARAM_INT);
	$st->bindValue(':off', $offset, PDO::PARAM_INT);
	$st->execute();
	return $st->fetchAll(PDO::FETCH_ASSOC);
}

/** Gợi ý tìm kiếm theo tiêu đề (dropdown) */
function products_suggest(PDO $db, string $q, int $limit=8): array {
	$q = trim($q);
	if ($q==='') return [];
	$limit = max(1, min(15, $limit));
	$st = $db->prepare("
		SELECT p.title, p.slug, p.image_url, p.price
		FROM products p
		WHERE p.title LIKE :q
		ORDER BY p.views_count DESC, p.published_at DESC
		LIMIT :lim
		");
	$st->bindValue(':q', $q.'%', PDO::PARAM_STR);
	$st->bindValue(':lim', $limit, PDO::PARAM_INT);
	$st->execute();
	return $st->fetchAll(PDO::FETCH_ASSOC);
}

/* Helpers chung */
function slugify_book(string $str): string {
	$s = trim(mb_strtolower($str, 'UTF-8'));
	$s = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s);
	$s = preg_replace('/[^a-z0-9]+/i', '-', $s);
	$s = trim($s, '-');
	$s = preg_replace('/-+/', '-', $s);
	return $s ?: 'book';
}

function book_exists_by_slug(PDO $db, string $slug): bool {
	$st = $db->prepare('SELECT 1 FROM products WHERE slug = ? LIMIT 1');
	$st->execute([$slug]);
	return (bool)$st->fetchColumn();
}

/**
 * Tạo 1 book + gán nhiều categories
 * $payload keys:
 *  - title (string, required)
 *  - slug? (string)
 *  - subtitle? (string)
 *  - author_id? (int)
 *  - store_id? (int)
 *  - description? (string)
 *  - price (string/float, required, ≥0)
 *  - image_url? (string)   // giờ có thể là URL hoặc đường dẫn file đã upload (vd: /uploads/books/xxx.jpg)
 *  - categories[] (array of category_id)
 */
function book_create(PDO $db, array $payload): array {
	$title = trim((string)($payload['title'] ?? ''));
	if ($title === '') return [false, 'Title is required'];
	if (mb_strlen($title) > 255) return [false, 'Title must be ≤ 255 chars'];

	$slug = trim((string)($payload['slug'] ?? ''));
	if ($slug === '') $slug = slugify_book($title);
	if (mb_strlen($slug) > 255) return [false, 'Slug must be ≤ 255 chars'];

	// unique slug
	$try = $slug; $i = 2;
	while (book_exists_by_slug($db, $try)) {
		$try = $slug . '-' . $i;
		$i++;
		if ($i > 9999) return [false, 'Cannot generate unique slug'];
	}
	$slug = $try;

	$subtitle    = trim((string)($payload['subtitle'] ?? ''));
	$author_id   = isset($payload['author_id']) && $payload['author_id'] !== '' ? (int)$payload['author_id'] : null;
	$store_id    = isset($payload['store_id']) && $payload['store_id'] !== ''  ? (int)$payload['store_id']  : null;
	$description = trim((string)($payload['description'] ?? ''));
	$price       = (string)($payload['price'] ?? '');
	$image_url   = trim((string)($payload['image_url'] ?? ''));  // <- nhận path từ upload

	if ($price === '' || !is_numeric($price) || (float)$price < 0) {
		return [false, 'Price must be a non-negative number'];
	}

	// Kiểm tra độ dài path/URL ảnh (optional)
	if ($image_url !== '' && mb_strlen($image_url) > 255) {
		return [false, 'Image URL/path must be ≤ 255 chars'];
	}

	$cats = array_filter(array_map('intval', (array)($payload['categories'] ?? [])));
	$cats = array_values(array_unique($cats)); // loại trùng

	try {
		$db->beginTransaction();

		$st = $db->prepare('INSERT INTO products
			(title, subtitle, slug, author_id, store_id, description, price, image_url)
			VALUES (?,?,?,?,?,?,?,?)');
		$st->execute([
			$title,
			$subtitle !== '' ? $subtitle : null,
			$slug,
			$author_id ?: null,
			$store_id ?: null,
			$description !== '' ? $description : null,
			(float)$price,
			$image_url !== '' ? $image_url : null,
		]);
		$book_id = (int)$db->lastInsertId();

		if ($cats) {
			$ins = $db->prepare('INSERT INTO product_categories (product_id, category_id) VALUES (?,?)');
			foreach ($cats as $cid) {
				$ins->execute([$book_id, $cid]);
			}
		}

		$db->commit();
		return [true, 'Book created'];
	} catch (Throwable $e) {
		if ($db->inTransaction()) $db->rollBack();
		return [false, 'Failed to create book: '.$e->getMessage()];
	}
}

/* Lists cho select */
function authors_all(PDO $db): array {
	return $db->query('SELECT id, name FROM authors ORDER BY name ASC')->fetchAll(PDO::FETCH_ASSOC);
}
function stores_all(PDO $db): array {
	return $db->query('SELECT id, name FROM stores ORDER BY name ASC')->fetchAll(PDO::FETCH_ASSOC);
}

/* 10 sách mới nhất */
function books_recent(PDO $db, int $limit = 10): array {
	$st = $db->prepare('
		SELECT p.id, p.title, p.slug, p.price, p.image_url,
		a.name AS author_name
		FROM products p
		LEFT JOIN authors a ON a.id = p.author_id
		ORDER BY p.id DESC
		LIMIT :lim
		');
	$st->bindValue(':lim', max(1, min(50, $limit)), PDO::PARAM_INT);
	$st->execute();
	return $st->fetchAll(PDO::FETCH_ASSOC);
}
