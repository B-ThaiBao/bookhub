<?php
// public/auth/oauth_start.php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../vendor/autoload.php';

$provider = $_GET['provider'] ?? '';
if (!in_array($provider, ['google','facebook'], true)) {
	http_response_code(400); exit('Unknown provider');
}

// Tạo state chống CSRF
$_SESSION['oauth_state'] = bin2hex(random_bytes(16));

if ($provider === 'google') {
	$client = new Google\Client();
	$client->setClientId(GOOGLE_CLIENT_ID);
	$client->setClientSecret(GOOGLE_CLIENT_SECRET);
	$client->setRedirectUri((isset($_SERVER['HTTPS'])?'https':'http').'://'.$_SERVER['HTTP_HOST'].BASE_URL.'oauth_callback?provider=google');
	$client->setAccessType('offline');
	/* $client->setPrompt('select_account'); */
	/* $client->setIncludeGrantedScopes(true); */
	$client->addScope(['email','profile']);
	// Google không dùng state qua SDK trực tiếp -> tự nối state vào URL
	$authUrl = $client->createAuthUrl();
	header('Location: '.$authUrl); exit;
}

if ($provider === 'facebook') {
	$fb = new Facebook\Facebook([
		'app_id'                => FACEBOOK_APP_ID,
		'app_secret'            => FACEBOOK_APP_SECRET,
		'default_graph_version' => 'v19.0', // hoặc version hiện hành
	]);
	$helper = $fb->getRedirectLoginHelper();
	$redirect = (isset($_SERVER['HTTPS'])?'https':'http').'://'.$_SERVER['HTTP_HOST'].BASE_URL.'oauth_callback?provider=facebook';
	$permissions = ['email']; // cần email
	// Facebook helper sẽ tự quản state trong session
	$loginUrl = $helper->getLoginUrl($redirect, $permissions);
	header('Location: '.$loginUrl); exit;
}
