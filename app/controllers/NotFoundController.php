<?php
class NotFoundController {
	public function index() {
		$this->render('not_found');
	}

	public function render($view) {
		include "../resources/views/{$view}.php";
	}
}
?>
