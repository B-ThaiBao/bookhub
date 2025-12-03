<?php
class SignupController {
	public function index() {
		$this->render('signup');
	}

	public function render($view) {
		include "../resources/views/{$view}.php";
	}
}
?>
