<?php
class AddCategoriesController {
	public function index() {
		$this->render('add_categories');
	}

	public function render($view) {
		include "../resources/views/{$view}.php";
	}
}
?>
