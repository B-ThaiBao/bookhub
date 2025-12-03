<?php
class LoginController {
	public function index() {
		$this->render('login');
	}

	public function render($view) {
		include "../resources/views/{$view}.php";
	}
}
?>
