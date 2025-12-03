<?php
class ForgotController {
	public function index() {
		$this->render('forgot');
	}

	public function render($view) {
		include "../resources/views/{$view}.php";
	}
}
?>
