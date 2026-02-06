<?php
session_start();
require_once __DIR__ . '/config/db.php';
//carrega as rotas
$rotas = require __DIR__ . '/routes.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

if (!isset($rotas[$method][$uri])) {
    http_response_code(404);
    echo 'Página não encontrada';
    exit;
}

[$controllerName, $action] = $rotas[$method][$uri];

// carrega o controller correto
require_once __DIR__ . '/app/controller/' . $controllerName . '.php';

$controller = new $controllerName($conn);

//  chama o método
$controller->$action();
?>