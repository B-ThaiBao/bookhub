<?php
// utils/store.php
declare(strict_types=1);

function store_by_slug(PDO $db, string $slug): ?array {
	$st = $db->prepare('
		SELECT id, name, slug, phone, email, address, postcode, image_url, latitude, longitude
		FROM stores
		WHERE slug = ?
		LIMIT 1
		');
	$st->execute([$slug]);
	$row = $st->fetch(PDO::FETCH_ASSOC);
	return $row ?: null;
}

function slugify_store(string $str): string {
	$s = trim(mb_strtolower($str, 'UTF-8'));
	$s = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s);
	$s = preg_replace('/[^a-z0-9]+/i', '-', $s);
	$s = trim($s, '-');
	$s = preg_replace('/-+/', '-', $s);
	return $s ?: 'store';
}

function store_exists_by_slug(PDO $db, string $slug): bool {
	$st = $db->prepare('SELECT 1 FROM stores WHERE slug = ? LIMIT 1');
	$st->execute([$slug]);
	return (bool)$st->fetchColumn();
}

/** Validate lat/lng range */
function is_lat($v): bool { return is_numeric($v) && $v >= -90 && $v <= 90; }
function is_lng($v): bool { return is_numeric($v) && $v >= -180 && $v <= 180; }

/** Create 1 store; return [ok, msg] */
function store_create(
	PDO $db,
	string $name,
	?string $slug,
	string $phone,
	string $email,
	string $address,
	string $postcode,
	$latitude,
	$longitude
): array {
	$name = trim($name);
	if ($name === '') return [false, 'Name is required'];
	if (mb_strlen($name) > 255) return [false, 'Name must be ≤ 255 chars'];

	$slug = trim((string)$slug);
	if ($slug === '') $slug = slugify_store($name);
	if (mb_strlen($slug) > 255) return [false, 'Slug must be ≤ 255 chars'];

	// đảm bảo slug duy nhất bằng cách thêm -2, -3...
	$try = $slug; $i = 2;
	while (store_exists_by_slug($db, $try)) {
		$try = $slug . '-' . $i;
		$i++;
		if ($i > 9999) return [false, 'Cannot generate unique slug'];
	}
	$slug = $try;

	$phone = trim($phone);
	$email = trim($email);
	$address = trim($address);
	$postcode = trim($postcode);

	if ($phone === '' || mb_strlen($phone) > 40) return [false, 'Phone is required (≤ 40 chars)'];
	if ($email === '' || mb_strlen($email) > 255 || !filter_var($email, FILTER_VALIDATE_EMAIL)) return [false, 'Valid email is required'];
	if ($address === '' || mb_strlen($address) > 255) return [false, 'Address is required (≤ 255 chars)'];
	if ($postcode === '' || mb_strlen($postcode) > 255) return [false, 'Postcode is required (≤ 255 chars)'];

	if (!is_lat($latitude) || !is_lng($longitude)) return [false, 'Latitude/Longitude out of range'];

	$st = $db->prepare('INSERT INTO stores (name, slug, phone, email, address, postcode, latitude, longitude)
		VALUES (?,?,?,?,?,?,?,?)');
	$st->execute([$name, $slug, $phone, $email, $address, $postcode, $latitude, $longitude]);

	return [true, 'Store created'];
}

/** 10 store mới nhất */
function stores_recent(PDO $db, int $limit = 10): array {
	$limit = max(1, min(50, $limit));
	$st = $db->prepare('SELECT id, name, slug, address, latitude, longitude FROM stores ORDER BY id DESC LIMIT :lim');
	$st->bindValue(':lim', $limit, PDO::PARAM_INT);
	$st->execute();
	return $st->fetchAll(PDO::FETCH_ASSOC);
}

function stores_count(PDO $db): int {
	return (int)$db->query('SELECT COUNT(*) FROM stores')->fetchColumn();
}
