<?php
declare(strict_types=1);

/**
 * Khởi tạo session (SameSite + HttpOnly)
 */
$secure   = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
$lifetime = 60 * 60 * 24 * 7; // 7 ngày
session_set_cookie_params([
	'lifetime' => $lifetime,
	'path'     => '/',
	'domain'   => '',
	'secure'   => $secure,
	'httponly' => true,
	'samesite' => 'Lax',
]);
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

/**
 * App config
 */
define('APP_NAME', 'Bookhub');
define('BASE_URL', '/'); // nếu chạy trong subdir: '/bookhub/public/'

/**
 * MySQL config
 */
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'bookhub');
define('DB_USER', 'thaibao');
define('DB_PASS', 'Th@ib@o0309');

/**
 * OAuth (placeholder)
 */
define('GOOGLE_CLIENT_ID',     '995321888913-g2rqhh9rri6evc944v6kblmd0baljaog.apps.googleusercontent.com');
define('GOOGLE_CLIENT_SECRET', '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');
define('FACEBOOK_APP_ID',      '1571905390823059');
define('FACEBOOK_APP_SECRET',  'ab389c63282793992699ffee4e5bed22');

// === SMTP config ===
define('SMTP_HOST', 'smtp.gmail.com');   // hoặc SMTP của bạn
define('SMTP_PORT', 587);                // 587 (TLS) hoặc 465 (SSL)
define('SMTP_USER', 'buithaibao0309@gmail.com');   // tài khoản SMTP
define('SMTP_PASS', 'iacuuesyvchmtvbz');
define('SMTP_FROM', 'buithaibao0309@gmail.com');   // From
define('SMTP_FROM_NAME', 'Bookhub');
define('SMTP_ENCRYPTION', 'tls');        // 'tls' hoặc 'ssl'

define('GOOGLE_MAPS_API_KEY', 'AIzaSyCiXcQnd5VwhadqzwAU1sbRu3MrgSodxz8');

/**
 * PDO kết nối MySQL
 */
function db(): PDO {
	static $pdo = null;
	if ($pdo instanceof PDO) return $pdo;

	$dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_PORT, DB_NAME);
	$pdo = new PDO($dsn, DB_USER, DB_PASS, [
		PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
		PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
		PDO::ATTR_EMULATE_PREPARES   => false,
	]);
	return $pdo;
}
?>
