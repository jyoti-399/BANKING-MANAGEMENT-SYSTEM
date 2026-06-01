<?php
session_start();

require_once '../core/Database.php';
require_once '../core/Controller.php';

// Simple Router
$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : 'dashboard/index';
$url = filter_var($url, FILTER_SANITIZE_URL);
$url = explode('/', $url);

$controllerName = ucfirst($url[0]) . 'Controller';
$methodName = isset($url[1]) ? $url[1] : 'index';

$controllerFile = '../controllers/' . $controllerName . '.php';

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controller = new $controllerName();

    if (method_exists($controller, $methodName)) {
        unset($url[0]);
        unset($url[1]);
        $params = $url ? array_values($url) : [];
        call_user_func_array([$controller, $methodName], $params);
    } else {
        die("Method $methodName not found in controller $controllerName");
    }
} else {
    // 404 or default to login
    die("Controller $controllerName not found");
}
