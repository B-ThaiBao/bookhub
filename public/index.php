<?php
session_start();

require_once '../config/config.php';
require_once '../app/controllers/HomeController.php';
require_once '../app/controllers/LoginController.php';
require_once '../app/controllers/SignupController.php';
require_once '../app/controllers/LogoutController.php';
require_once '../app/controllers/OAuthStartControllers.php';
require_once '../app/controllers/OAuthCallbackController.php';
require_once '../app/controllers/ForgotController.php';
require_once '../app/controllers/ResetController.php';
require_once '../app/controllers/AuthorController.php';
require_once '../app/controllers/StoreController.php';
require_once '../app/controllers/BookController.php';
require_once '../app/controllers/NotFoundController.php';
require_once '../app/controllers/LoginFailedController.php';
require_once '../app/controllers/AdminController.php';
require_once '../app/controllers/AddCategoriesController.php';
require_once '../app/controllers/AddAuthorsController.php';
require_once '../app/controllers/AddStoresController.php';
require_once '../app/controllers/FeedbacksController.php';
require_once '../app/controllers/ContactController.php';
require_once '../app/controllers/AddBooksController.php';

$request = $_SERVER['REQUEST_URI'];
$request = parse_url($request, PHP_URL_PATH) ?? '/';
$request = rtrim($request, '/') ?: '/';

switch ($request) {
	case '/':
		$controller = new HomeController();
		$controller->index();
		break;

	case '/login':
		$controller = new LoginController();
		$controller->index();
		break;

	case '/signup':
		$controller = new SignupController();
		$controller->index();
		break;

	case '/logout':
		$controller = new LogoutController();
		$controller->index();
		break;

	case '/oauth_start':
		$controller = new OAuthStartController();
		$controller->index();
		break;
		
	case '/oauth_callback':
		$controller = new OAuthCallbackController();
		$controller->index();
		break;

	case '/forgot':
		$controller = new ForgotController();
		$controller->index();
		break;

	case '/reset':
		$controller = new ResetController();
		$controller->index();
		break;

	case '/authors':
		$controller = new AuthorController();
		$controller->index();
		break;

	case '/stores':
		$controller = new StoreController();
		$controller->index();
		break;

	case '/books':
		$controller = new BookController();
		$controller->index();
		break;

	case '/not-found':
		$controller = new NotFoundController();
		$controller->index();
		break;

	case '/login-failed':
		$controller = new LoginFailedController();
		$controller->index();
		break;

	case '/admin':
		$controller = new AdminController();
		$controller->index();
		break;

	case '/add-categories':
		$controller = new AddCategoriesController();
		$controller->index();
		break;

	case '/add-authors':
		$controller = new AddAuthorsController();
		$controller->index();
		break;

	case '/add-stores':
		$controller = new AddStoresController();
		$controller->index();
		break;

	case '/feedbacks':
		$controller = new FeedbacksController();
		$controller->index();
		break;

	case '/contact':
		$controller = new ContactController();
		$controller->index();
		break;

	case '/add-books':
		$controller = new AddBooksController();
		$controller->index();
		break;
	
	default:
		$controller = new NotFoundController();
		$controller->index();
		break;
}
?>
