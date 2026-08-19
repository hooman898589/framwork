<?php

use bootstrap\application\context\context as ApplicationContext;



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

        $request=ApplicationContext::get_request();
        // var_dump($request);
// Fetch method and URI from somewhere
        $httpMethod = $request->server['request_method'];
        $uri = $request->server['request_uri'];

// Strip query string (?foo=bar) and decode URI
        if (false !== $pos = strpos($uri, '?')) {
            $uri = substr($uri, 0, $pos);
        }



        $routeInfo = self::$dispatcher->dispatch($httpMethod, $uri);


        return $routeInfo;
    }

}
