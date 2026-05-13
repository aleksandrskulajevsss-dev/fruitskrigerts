<?php

$controller = new FruitController();

$uri = parse_url($_SERVER['REQUEST_URI'])['path'];

switch ($uri) {

    case '/':
        $controller->index();
        break;

    case '/create':
        $controller->create();
        break;

    case '/show':
        $controller->show();
        break;

    case '/edit':
        $controller->edit();
        break;

    case '/delete':
        $controller->delete();
        break;

    default:
        require 'views/fruits/404.php';
}