<?php

require 'vendor/autoload.php';

class route
{
    private static ?route $instance = null;
    private $routes = [];
    private static $dispatcher = null;
    private function __construct(){

    }
    private function __clone(){}
    public static function getInstance(){
        if(is_null(self::$instance)){
            self::$instance = new self();
        }
        return self::$instance;
    }
    public function get($url , $class){
        $this->routes[] = ['GET', $url, $class];
    }
    public function post($url , $class){
        $this->routes[] = ['POST', $url, $class];
    }
    public function put($url , $class){
        $this->routes[] = ['PUT', $url, $class];
    }
    public function delete($url , $class){
        $this->routes[] = ['DELETE', $url, $class];
    }
    public function build_dispatcher(){
        if (is_null(self::$dispatcher)){
        self::$dispatcher=FastRoute\simpleDispatcher(function ($r){
            foreach ($this->routes as $route) {
                $r->addRoute($route[0], $route[1], $route[2]);
            }

        });
        }


// Fetch method and URI from somewhere
        $httpMethod = $_SERVER['REQUEST_METHOD'];
        $uri = $_SERVER['REQUEST_URI'];

// Strip query string (?foo=bar) and decode URI
        if (false !== $pos = strpos($uri, '?')) {
            $uri = substr($uri, 0, $pos);
        }



        $routeInfo = self::$dispatcher->dispatch($httpMethod, $uri);


        return $routeInfo;
    }

}

$dispatcher=route::getInstance();


$dispatcher->get('/users',"handler\Api\Userhandeler@getAllUsers");

$routeInfo=$dispatcher->build_dispatcher();

require_once "base.php";