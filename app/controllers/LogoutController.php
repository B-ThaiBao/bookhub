<?php
class LogoutController {
	public function index() {
		$this->render('logout');
	}

	public function render($view) {
		include "../resources/views/{$view}.php";
	}
}
?>
