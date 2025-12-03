<?php
class StoreController {
	public function index() {
		$this->render('stores');
	}

	public function render($view) {
		include "../resources/views/{$view}.php";
	}
}
?>
