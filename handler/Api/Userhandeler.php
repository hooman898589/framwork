<?php

namespace handler\Api;


use kernel\validate\validate;
use Model\User;


class  Userhandeler {
    function getAllUsers() {
        $input=file_get_contents("php://input");
        $input=json_decode($input);
        $validate=validate::validate([
            "id"=>"required|int|greater:0",
            "name"=>"required|string",
        ]);
        if ($validate->failed()){
            return $validate->errors();
        }
        $user=new  User();
        $users=$user->where("id","=",$input->id);
        $users=$user->select(['phone','firstname','lastname']);
        return ["data"=>$users];
    }
}