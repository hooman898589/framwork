<?php

namespace handler\Api;

use bootstrap\application\context\context;
use kernel\validate\validate;
use Model\User;

class  Userhandeler {
    function getAllUsers() {
        $input=context::get_request()->rawContent();
        $input=json_decode($input);
        $validate=validate::validate([
            "id"=>"required|int|greater:0",
            "name"=>"required|string",
        ]);
        if ($validate->failed()){
            return [$validate->errors(),'status'=>false];
        }
        $user=new  User();
        $users=$user->where("id","=",$input->id);
        $users=$user->select(['phone','firstname','lastname']);
        return ["data"=>$users, 'status'=>true];
    }
}