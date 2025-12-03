<?php
class AdminController {
	public function index() {
		$this->render('admin');
	}

	public function render($view) {
		include "../resources/views/{$view}.php";
	}
}
?>
