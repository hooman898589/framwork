<?php
namespace Model;
include 'model.php';
use Model\crud;
class User{
    use crud;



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