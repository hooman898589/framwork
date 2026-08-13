<?php


class router{
    private static ?router $router=null;
    private static $dispatch=null;
private function __construct()
{

}

static function get_instance($dispatcher){
    if (self::$router===null){
        self::$router=new router();
     
    }
    self::$dispatch=$dispatcher->build_dispatcher();
    return self::$router;
}


public function router_case()  {
    

switch (self::$dispatch[0]) {
    case FastRoute\Dispatcher::NOT_FOUND:


        return json_encode(["error" => "404 Not Found"]);
        break;
    case FastRoute\Dispatcher::METHOD_NOT_ALLOWED:
        $allowedMethods = self::$dispatch[1];


        return json_encode(["error" => "405 Method Not Allowed"]);
        break;
    case FastRoute\Dispatcher::FOUND:

        $handler = self::$dispatch[1];
        $vars = self::$dispatch[2];

        $str=strpos($handler,"@");
        $className=substr($handler,0,$str);
        $method=substr($handler,$str+1);
        $filename=str_replace("\\", '/',$className);

        require_once __DIR__."/../$filename.php";
//        var_dump($className, $method);
        return json_encode(call_user_func_array([new $className,$method ], $vars));

        break;
}
}
}

