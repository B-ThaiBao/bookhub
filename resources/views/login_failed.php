<?php
declare(strict_types=1);

require_once '../utils/auth.php';

if (current_user()) { header('Location: /'); exit; }

$active = '';

$ogImage = 'https://cohota.com/images/404_notfound.svg';
$pageTitle = 'Login Failed | Bookhub';
$pageDesc  = 'Login Failed';
$canonical = 'http://localhost:8000/login-failed';

$reason = trim((string)($_GET['reason'] ?? ''));

$view_file = __DIR__ . '/components/login_failed_index.php';
require __DIR__ . '/layout.php';
