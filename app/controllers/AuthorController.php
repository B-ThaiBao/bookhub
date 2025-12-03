<?php
class AuthorController {
	public function index() {
		$this->render('authors');
	}

	public function render($view) {
		include "../resources/views/{$view}.php";
	}
}
?>
