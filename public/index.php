<?php

declare(strict_types=1);

use Alura\Mvc\Repository\UserRepository;
use Alura\Mvc\Controller\{
    Error404Controller,
    VideoFormController,
    VideoRemoveController,
    VideoListController,
    NewVideoController,
    VideoUpdateController,
    Controller
};
use Alura\Mvc\Repository\VideoRepository;

require_once __DIR__ . '/../vendor/autoload.php';

$dbPath = __DIR__ . '/../banco.sqlite';
$pdo = new PDO("sqlite:$dbPath");
$routes = require_once __DIR__ . '/../config/routes.php';
$pathInfo = $_SERVER["PATH_INFO"] ?? '/';
$requestMethod = $_SERVER["REQUEST_METHOD"];

session_start();
session_regenerate_id(true);
if(!array_key_exists('logado', $_SESSION) && $pathInfo !== '/login'){
    header('location: /login');
    return;
}

if($pathInfo == '/login'){
    $repository = new UserRepository($pdo);
} else {
    $repository = new VideoRepository($pdo);
}

if(array_key_exists("$requestMethod|$pathInfo", $routes)){
    $controllerClass = $routes["$requestMethod|$pathInfo"];
    $controller = new $controllerClass($repository);
} else {
    $controller = new Error404Controller();
}

/** @var Controller $controller */
$psr17Factory = new \Nyholm\Psr7\Factory\Psr17Factory();
$creator = new \Nyholm\Psr7Server\ServerRequestCreator(
    $psr17Factory, // ServerRequestFactory
    $psr17Factory, // UriFactory
    $psr17Factory, // UploadedFileFactory
    $psr17Factory  // StreamFactory
);
$request = $creator->fromGlobals();

$response = $controller->processaRequisicao($request);

http_response_code($response->getStatusCode());
foreach ($response->getHeaders() as $name => $values) {
    foreach ($values as $value) {
        header(sprintf('%s: %s', $name, $value), false);
    }
}

echo $response->getBody();
