<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../utils/store.php';

$baseUrl = "http://localhost:8000";
$canonical = $baseUrl . ($_SERVER['REQUEST_URI'] ?? '/');

$slug = trim((string)($_GET['slug'] ?? ''));
if ($slug === '') { http_response_code(404); exit('Store not found'); }

$store = store_by_slug(db(), $slug);
if (!$store) { http_response_code(404); exit('Store not found'); }

$gmapsKey = defined('GOOGLE_MAPS_API_KEY') ? GOOGLE_MAPS_API_KEY : '';

$ogImage = $store['image_url'] ?? $baseUrl . '/images/store_placeholder.png';
$pageTitle = $store['name'] . ' | Bookhub';
$pageDesc = 'Information about ' . $store['name'];

$view_file = __DIR__ . '/components/store_show.php';
require __DIR__ . '/layout.php';
