<?php

class Router {
    protected $controller = 'AuthController'; // Default controller
    protected $method = 'index'; // Default method
    protected $params = [];

    public function __construct() {
        $url = $this->parseUrl();

        // Check if controller exists
        if (isset($url[0])) {
            $controllerName = ucfirst($url[0]) . 'Controller';
            if (file_exists('../app/controllers/' . $controllerName . '.php')) {
                $this->controller = $controllerName;
                unset($url[0]);
            }
        }

        require_once '../app/controllers/' . $this->controller . '.php';
        $this->controller = new $this->controller;

        // Check if method exists
        if (isset($url[1])) {
            if (method_exists($this->controller, $url[1])) {
                $this->method = $url[1];
                unset($url[1]);
            }
        }

        // Params
        $this->params = $url ? array_values($url) : [];

        // Call method
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    public function parseUrl() {
        if (isset($_GET['url'])) {
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            return explode('/', $url);
        } elseif (isset($_SERVER['REQUEST_URI'])) {
             // Fallback for when .htaccess is not processed or using php -S without router script
            $url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
            $url = trim($url, '/');
            return explode('/', $url);
        }
        return [];
    }
}
