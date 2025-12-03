<?php
class OAuthCallbackController {
	public function index() {
		$this->render('oauth_callback');
	}

	public function render($view) {
		include "../resources/views/{$view}.php";
	}
}
?>
