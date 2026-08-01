<?php

namespace handler\Api;


use Model\User;

class  Userhandeler {
    function getAllUsers() {
        $user=new  User();
        $users=$user->all();
        return ["data"=>$users];
    }
}