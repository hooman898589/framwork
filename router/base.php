<?php
$routeInfo=$dispatcher->build_dispatcher();
header('Content-type: application/json');

switch ($routeInfo[0]) {
    case FastRoute\Dispatcher::NOT_FOUND:

        http_response_code(404);
        echo json_encode(["error" => "404 Not Found"]);
        break;
    case FastRoute\Dispatcher::METHOD_NOT_ALLOWED:
        $allowedMethods = $routeInfo[1];

        http_response_code(405);
        echo json_encode(["error" => "405 Method Not Allowed"]);
        break;
    case FastRoute\Dispatcher::FOUND:

        $handler = $routeInfo[1];
        $vars = $routeInfo[2];

        $str=strpos($handler,"@");
        $className=substr($handler,0,$str);
        $method=substr($handler,$str+1);

        require_once "$className.php";
//        var_dump($className, $method);
        echo json_encode(call_user_func_array([new $className,$method ], $vars));

        break;
}