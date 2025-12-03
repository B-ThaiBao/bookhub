<?php
$baseUrl = 'http://localhost:8000';
$ogImage = 'https://cohota.com/images/404_notfound.svg';

$pageTitle = 'Not Found | Bookhub';
$pageDesc  = 'Page Not Found';
$canonical = $baseUrl . '/not-found';

$view_file = __DIR__ . '/components/not_found_index.php';
require __DIR__ . '/layout.php';
?>
