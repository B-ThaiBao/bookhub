<?php
class HomeController {
	public function index() {
		$this->render('home');
	}

	public function render($view) {
		include "../resources/views/{$view}.php";
	}
}
?>
