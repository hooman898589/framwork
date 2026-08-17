<?php

require_once 'vendor/autoload.php';


$app=new \bootstrap\app();
var_dump($app->start());

require_once "router/api.php";