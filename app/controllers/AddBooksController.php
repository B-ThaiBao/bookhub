<?php
class AddBooksController {
	public function index() {
		$this->render('add_books');
	}

	public function render($view) {
		include "../resources/views/{$view}.php";
	}
}
?>
