<?php
namespace Model;
include 'model.php';
use Model\model;
class User extends Model{



    public function __construct(){

        $this->set_setting(
            'users',

            [
                'firstname',
                'lastname',
                'phone',
            ]

        );
    }


}