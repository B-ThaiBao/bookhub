<?php
class AddAuthorsController {
	public function index() {
		$this->render('add_authors');
	}

	public function render($view) {
		include "../resources/views/{$view}.php";
	}
}
?>
