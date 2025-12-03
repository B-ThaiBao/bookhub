<?php
class ContactController {
	public function index() {
		$this->render('contact');
	}

	public function render($view) {
		include "../resources/views/{$view}.php";
	}
}
?>
