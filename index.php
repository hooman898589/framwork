<?php

use kernel\provider\context;

$server = new OpenSwoole\HTTP\Server("127.0.0.1", 8000);
require __DIR__ . '/vendor/autoload.php';

require_once __DIR__.'/router/api.php';
require_once __DIR__."/router/base.php";

$server->on("start", function (OpenSwoole\Http\Server $server) {

    echo "heloo fdf\n";

});

$server->on("request", function (OpenSwoole\Http\Request $request, OpenSwoole\Http\Response $response) use ($dispatcher) {
   
    context::set_context($request);
    $route=router::get_instance($dispatcher);
    $output=$route->router_case();
            
    $response->status(200);
    $response->header("Content-Type", "text/plain");
    $response->end($output);
    context::clear();
});

$server->start();