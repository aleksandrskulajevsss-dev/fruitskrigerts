<?php

class Router
{
    private $routes = [];

    public function get($uri, $action)
    {
        $this->routes['GET'][$uri] = $action;
    }

    public function post($uri, $action)
    {
        $this->routes['POST'][$uri] = $action;
    }

    public function route($uri, $method)
    {
        if (isset($this->routes[$method][$uri])) {

            [$controller, $function] =
                explode('@', $this->routes[$method][$uri]);

                require BASE_PATH . "/controllers/fruits/{$controller}.php";

            $controller = new $controller();

            $controller->$function();

        } else {

            http_response_code(404);

            require BASE_PATH . "/views/errors/404.view.php";
        }
    }
}