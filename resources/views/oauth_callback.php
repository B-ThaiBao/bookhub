<?php
// public/auth/oauth_callback.php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../utils/auth.php';
require_once __DIR__ . '/../../vendor/autoload.php';

$provider = $_GET['provider'] ?? $_GET['scope'] ?? ''; // fb trả không có provider nếu bạn không nối; ta ưu tiên query provider
if (!$provider && isset($_GET['state']) && isset($_GET['code'])) {
	// Google có thể không giữ provider → thử đoán Google
	$provider = 'google';
}

if (!in_array($provider, ['google','facebook'], true)) {
	http_response_code(400); exit('Unknown provider');
}

try {
	if ($provider === 'google') {
		// Kiểm tra state
		/* if (empty($_GET['state']) || $_GET['state'] !== ($_SESSION['oauth_state'] ?? '')) { */
		/* 	throw new RuntimeException('Invalid state'); */
		/* } */
		/* unset($_SESSION['oauth_state']); */

		$client = new Google\Client();
		$client->setClientId(GOOGLE_CLIENT_ID);
		$client->setClientSecret(GOOGLE_CLIENT_SECRET);
		$client->setRedirectUri((isset($_SERVER['HTTPS'])?'https':'http').'://'.$_SERVER['HTTP_HOST'].BASE_URL.'oauth_callback?provider=google');

		// Đổi code -> access token
		/* error_log($_GET['code']); */
		$token = $client->fetchAccessTokenWithAuthCode($_GET['code'] ?? '');
		/* if (isset($token['error'])) throw new RuntimeException('Token exchange failed'); */
		if (isset($token['error'])) {
			header('Location: /login-failed'); exit;
		}

		$client->setAccessToken($token['access_token']);
		// Lấy userinfo
		$oauth2 = new Google\Service\Oauth2($client);
		$info   = $oauth2->userinfo->get();

		$googleId = $info->id ?? '';
		$email    = $info->email ?? '';
		$name     = $info->name ?? ($info->givenName ?? 'User');
		if (!$googleId || !$email) throw new RuntimeException('Missing Google profile data');

		// Upsert và login
		$uid = upsert_oauth_user('google', $googleId, $email, $name);
		$_SESSION['uid'] = $uid;

		// (tuỳ chọn) lưu avatar
		if (!empty($info->picture)) {
			$stmt = db()->prepare('UPDATE users SET image_url=? WHERE id=?');
			$stmt->execute([$info->picture, $uid]);
		}

		header('Location: /'); exit;
	}

	if ($provider === 'facebook') {
		$fb = new Facebook\Facebook([
			'app_id'                => FACEBOOK_APP_ID,
			'app_secret'            => FACEBOOK_APP_SECRET,
			'default_graph_version' => 'v19.0',
		]);
		$helper = $fb->getRedirectLoginHelper();

		// Đổi code -> access token
		$accessToken = $helper->getAccessToken();
		if (!$accessToken) throw new RuntimeException('Facebook token missing');

		// Lấy profile
		$response = $fb->get('/me?fields=id,name,email', $accessToken);
		$graphUser = $response->getGraphUser();

		$fbId  = $graphUser->getId();
		$name  = $graphUser->getName() ?? 'User';
		$email = $graphUser->getField('email') ?? ''; // có thể trống nếu user ẩn email

		// Nếu email trống, bạn có thể tạo email giả dạng id@facebook.local để map
		if (!$email) $email = $fbId.'@facebook.local';
		else $email = $email . '@facebook.local';

		// Avatar
		$respPic = $fb->get('/me/picture?redirect=false&width=200&height=200', $accessToken);
		$picBody = $respPic->getDecodedBody();
		$picUrl  = $picBody['data']['url'] ?? null;

		$uid = upsert_oauth_user('facebook', $fbId, $email, $name);
		$_SESSION['uid'] = $uid;

		if ($picUrl) {
			$stmt = db()->prepare('UPDATE users SET image_url=? WHERE id=?');
			$stmt->execute([$picUrl, $uid]);
		}

		header('Location: /'); exit;
	}
} catch (Throwable $e) {
	// Ghi log nếu cần
	error_log('OAuth callback failed: '.$e->getMessage());
	header('Location: /login-failed'); exit;
}
