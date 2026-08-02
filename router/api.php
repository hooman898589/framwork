<?php
require_once "engin.php";

$dispatcher=route::getInstance();

$dispatcher->put('/users',"handler\Api\Userhandeler@getAllUsers");
$dispatcher->get('/hooman',"handler\hooman@run");


require_once "base.php";