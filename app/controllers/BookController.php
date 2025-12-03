<?php
class BookController {
	public function index() {
		$this->render('books');
	}

	public function render($view) {
		include "../resources/views/{$view}.php";
	}
}
?>
