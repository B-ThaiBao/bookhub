<?php
class LoginFailedController {
	public function index() {
		$this->render('login_failed');
	}

	public function render($view) {
		include "../resources/views/{$view}.php";
	}
}
?>
