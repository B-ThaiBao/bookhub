<?php
class ResetController {
	public function index() {
		$this->render('reset');
	}

	public function render($view) {
		include "../resources/views/{$view}.php";
	}
}
?>
