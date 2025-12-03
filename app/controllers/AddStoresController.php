<?php
class AddStoresController {
	public function index() {
		$this->render('add_stores');
	}

	public function render($view) {
		include "../resources/views/{$view}.php";
	}
}
?>
