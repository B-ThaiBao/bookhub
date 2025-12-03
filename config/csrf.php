<?php
declare(strict_types=1);

/**
 * Tạo và trả về CSRF token lưu trong session
 */
function csrf_token(): string {
	if (empty($_SESSION['csrf'])) {
		$_SESSION['csrf'] = bin2hex(random_bytes(32));
	}
	return $_SESSION['csrf'];
}

/**
 * Kiểm tra CSRF token cho request POST
 * Gọi ở đầu handler POST (login/register/forgot/reset…)
 */
function csrf_check(): void {
	if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
	$token = $_POST['csrf'] ?? '';
	if (!hash_equals($_SESSION['csrf'] ?? '', $token)) {
		http_response_code(400);
		exit('Invalid CSRF token');
	}
}
?>
