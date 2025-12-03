<?php
$baseUrl = 'http://localhost:8000';
$ogImage = $baseUrl . '/images/logo.png';

$pageTitle = 'Bookhub | Discover books, prices, stores, and authors';
$pageDesc  = 'Explore new releases and bestsellers, compare prices, find nearby stores, and follow your favorite authors.';
$canonical = $baseUrl . '/';

if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(16)); }
$csrf = $_SESSION['csrf'];

$view_file = __DIR__ . '/components/intro.php';
require __DIR__ . '/layout.php';
?>
