<?php
class Router {
    protected $currentController = 'Users'; // Changed default to Users (Login)
    protected $currentMethod = 'login'; // Changed default method
    protected $params = [];

    public function __construct() {
        $url = $this->getUrl();

        // Look for controller in first part of URL
        if(isset($url[0]) && file_exists('../app/controllers/' . ucwords($url[0]) . '.php')){
            $this->currentController = ucwords($url[0]);
            unset($url[0]);
            // If controller found, reset method to default 'index' unless specified later
            $this->currentMethod = 'index';
        }

        require_once '../app/controllers/' . $this->currentController . '.php';
        $this->currentController = new $this->currentController;

        // Check for method in second part of URL
        if(isset($url[1])){
            if(method_exists($this->currentController, $url[1])){
                $this->currentMethod = $url[1];
                unset($url[1]);
            }
        }

        // Get params
        $this->params = $url ? array_values($url) : [];

        // Call callback with array of params
        call_user_func_array([$this->currentController, $this->currentMethod], $this->params);
    }

    public function getUrl(){
        if(isset($_GET['url'])){
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            $url = explode('/', $url);
            return $url;
        }

        // Fallback for PHP Built-in Server or missing mod_rewrite
        $requestUri = $_SERVER['REQUEST_URI'];

        // Remove query string
        if (false !== $pos = strpos($requestUri, '?')) {
            $requestUri = substr($requestUri, 0, $pos);
        }

        // Remove script path (e.g. /index.php) if present
        $scriptName = dirname($_SERVER['SCRIPT_NAME']);
        $requestUri = str_replace($scriptName, '', $requestUri);

        $url = trim($requestUri, '/');

        if(!empty($url)) {
             $url = filter_var($url, FILTER_SANITIZE_URL);
             $url = explode('/', $url);
             return $url;
        }

        return [];
    }
}
