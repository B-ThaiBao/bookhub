<?php
class FeedbacksController {
	public function index() {
		$this->render('feedbacks');
	}

	public function render($view) {
		include "../resources/views/{$view}.php";
	}
}
?>
