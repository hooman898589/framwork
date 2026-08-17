<?php


use kernel\cmd\make_cmd;

$app->add(new make_cmd());
$app->add(new Cmd\bin\handel());
$app->add(new Cmd\bin\config());
