<?php
// public/auth/logout.php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../utils/auth.php';

logout_user();
header('Location: /');
exit;
