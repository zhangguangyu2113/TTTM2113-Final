<?php

require_once __DIR__ . '/core/controller.php';
require_once __DIR__ . '/core/database.php';
require_once __DIR__ . '/core/identifier.php';

// Start session before any output.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Prevent browser from displaying protected pages after logout.
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Cache-Control: post-check=0, pre-check=0', false);
header('Pragma: no-cache');
header('Expires: 0');

$controllerName = $_GET['controller'] ?? '';
$method = $_GET['action'] ?? 'index';
$params = [];

if ($controllerName === '' && isset($_GET['url'])) {
    $url = explode('/', trim($_GET['url'], '/'));

    $controllerName = $url[0] ?? '';
    $method = $url[1] ?? 'index';

    $params = array_slice($url, 2);
}

if (isset($_GET['id'])) {
    $params[] = $_GET['id'];
}

// Login pages are accessible without authentication.
$isLoginController = strtolower($controllerName) === 'logincontroller';

$isPublicAction = $isLoginController &&
    in_array(strtolower($method), ['index', 'authenticate', 'logout'], true);

// Redirect all unauthenticated users to login.
if (!isset($_SESSION['staff_num']) && !$isPublicAction) {
    header('Location: ' . BASE_URL . 'home.php?controller=logincontroller&action=index');
    exit;
}

// Default route: main application home page.
if ($controllerName === '') {
    require_once __DIR__ . '/view/home.php';
    exit;
}

$controllerFile = __DIR__ . "/controller/$controllerName.php";

if (file_exists($controllerFile)) {

    require_once $controllerFile;

    if (!class_exists($controllerName)) {
        http_response_code(404);
        exit('Controller class not found!');
    }

    $controller = new $controllerName();

    if (method_exists($controller, $method)) {
        call_user_func_array([$controller, $method], $params);
    } else {
        http_response_code(404);
        echo 'Method not found!';
    }

} else {
    http_response_code(404);
    echo 'Controller not found!';
}
?>