<?php

namespace handler\Api;


use Model\User;

class  Userhandeler {
    function getAllUsers() {
        $user=new  User();
        $users=$user->where("id","=",'1');
        $users=$user->select(['phone','firstname','lastname']);
        return ["data"=>$users];
    }
}