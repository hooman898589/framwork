<?php
require_once __DIR__."/engin.php";


$dispatcher=route::getInstance();

$dispatcher->post('/users',"handler\Api\Userhandeler@getAllUsers");
$dispatcher->get('/hooman',"handler\hooman@run");
