<?php
// includes/auth.php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';

/**
 * Lấy user hiện tại (từ session)
 */
function current_user(): ?array {
	if (!empty($_SESSION['uid'])) {
		$stmt = db()->prepare('SELECT id, name, email, image_url FROM users WHERE id = ? LIMIT 1');
		$stmt->execute([$_SESSION['uid']]);
		return $stmt->fetch() ?: null;
	}
	return null;
}

function is_admin(): bool {
	if (!current_user()) return false;
	$stmt = db()->prepare('SELECT name FROM roles WHERE id = (SELECT role_id FROM users WHERE id = ? LIMIT 1) LIMIT 1');
	$stmt->execute([$_SESSION['uid']]);
	return $stmt->fetch()['name'] === 'ADMIN';
}

/**
 * Middleware nhỏ
 */
function require_guest(): void {
	if (current_user()) { header('Location: ' . BASE_URL); exit; }
}
function require_auth(): void {
	if (!current_user()) { header('Location: ' . BASE_URL . 'login'); exit; }
}

/**
 * Đăng ký
 */
function register_user(string $name, string $email, string $password): array {
	$errors = [];

	// Validate
	$name = trim($name);
	$email = strtolower(trim($email));
	if (mb_strlen($name) < 2) $errors['name'] = 'Name must be at least 2 characters.';
	if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Invalid email.';
	if (mb_strlen($password) < 6) $errors['password'] = 'Password must be at least 6 characters.';
	if ($errors) return ['ok' => false, 'errors' => $errors];

	// Insert
	try {
		$hash = password_hash($password, PASSWORD_DEFAULT);
		$stmt = db()->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
		$stmt->execute([$name, $email, $hash]);
		return ['ok' => true];
	} catch (PDOException $e) {
		echo $e->getMessage();
		if ($e->errorInfo[1] === 1062) { // duplicate key
			return ['ok' => false, 'errors' => ['email' => 'Email already registered.']];
		}
		return ['ok' => false, 'errors' => ['general' => 'Server error']];
	}
}

/**
 * Đăng nhập bằng email + password
 */
function login_user(string $email, string $password): array {
	$email = strtolower(trim($email));
	$errors = [];
	if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Invalid email.';
	if ($password === '') $errors['password'] = 'Password is required.';
	if ($errors) return ['ok' => false, 'errors' => $errors];

	$stmt = db()->prepare('SELECT id, password FROM users WHERE email = ? LIMIT 1');
	$stmt->execute([$email]);
	$u = $stmt->fetch();

	if (!$u || empty($u['password']) || !password_verify($password, $u['password'])) {
		return ['ok' => false, 'errors' => ['general' => 'Email or password is incorrect.']];
	}

	$_SESSION['uid'] = (int)$u['id'];
	return ['ok' => true];
}

/**
 * Đăng xuất
 */
function logout_user(): void {
	$_SESSION = [];
	if (ini_get('session.use_cookies')) {
		$params = session_get_cookie_params();
		setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
	}
	session_destroy();
}

/**
 * Tạo token reset password (gửi qua email)
 * Trả về luôn token để bạn log ra file / gửi mail (tuỳ bạn cài mailer)
 */
function create_reset_token(string $email): array {
	$email = strtolower(trim($email));
	if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
		return ['ok' => false, 'errors' => ['email' => 'Invalid email']];
	}

	// Kiểm tra user
	$stmt = db()->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
	$stmt->execute([$email]);
	$u = $stmt->fetch();
	if (!$u) {
		// Không lộ email tồn tại: vẫn báo ok
		return ['ok' => true];
	}

	$token = bin2hex(random_bytes(32));
	$exp   = time() + 60 * 30; // 30 phút

	$upd = db()->prepare('UPDATE users SET reset_token = ?, reset_expires = FROM_UNIXTIME(?) WHERE id = ?');
	$upd->execute([$token, $exp, $u['id']]);

	return ['ok' => true, 'token' => $token, 'expires' => $exp];
}

/**
 * Đổi mật khẩu theo token
 */
function reset_password(string $token, string $newpass): array {
	if (mb_strlen($newpass) < 6) return ['ok' => false, 'errors' => ['password' => 'Min 6 characters']];

	$stmt = db()->prepare('SELECT id FROM users WHERE reset_token = ? AND reset_expires > NOW() LIMIT 1');
	$stmt->execute([$token]);
	$u = $stmt->fetch();
	if (!$u) return ['ok' => false, 'errors' => ['token' => 'Invalid or expired token']];

	$hash = password_hash($newpass, PASSWORD_DEFAULT);
	$upd = db()->prepare('UPDATE users SET password = ?, reset_token = NULL, reset_expires = NULL WHERE id = ?');
	$upd->execute([$hash, $u['id']]);

	return ['ok' => true];
}

/**
 * (Tuỳ chọn) Upsert user từ OAuth provider
 */
function upsert_oauth_user(string $provider, string $provider_id, string $email, string $name): int {
	$email = strtolower(trim($email));
	$pdo = db();

	// Tìm theo provider
	$stmt = $pdo->prepare('SELECT id FROM users WHERE provider = ? AND provider_id = ? LIMIT 1');
	$stmt->execute([$provider, $provider_id]);
	$u = $stmt->fetch();
	if ($u) return (int)$u['id'];

	// Nếu email đã tồn tại → gán provider vào user đó
	$stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
	$stmt->execute([$email]);
	$existed = $stmt->fetch();

	if ($existed) {
		$upd = $pdo->prepare('UPDATE users SET provider = ?, provider_id = ? WHERE id = ?');
		$upd->execute([$provider, $provider_id, $existed['id']]);
		return (int)$existed['id'];
	}

	// Tạo mới
	$ins = $pdo->prepare('INSERT INTO users (name, email, provider, provider_id) VALUES (?,?,?,?)');
	$ins->execute([$name ?: 'User', $email, $provider, $provider_id]);
	return (int)$pdo->lastInsertId();
}

function users_count(PDO $db): int {
	return (int)$db->query('SELECT COUNT(*) FROM users')->fetchColumn();
}
