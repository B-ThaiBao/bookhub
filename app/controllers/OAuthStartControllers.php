<?php
class OAuthStartController {
	public function index() {
		$this->render('oauth_start');
	}

	public function render($view) {
		include "../resources/views/{$view}.php";
	}
}
?>
