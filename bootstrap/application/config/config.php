<?php
namespace bootstrap\application\config;

use const Dom\VALIDATION_ERR;


class config {
    private static ?config $app=null;
    private static $config;
    private function __construct($config) {
       
        self::$config=$config;
    }


    public static function setup_config() {
        

        if (self::$app===null) {

            if (self::$config==null) {
                require_once __DIR__."/../../config/config.php";
                self::$config=$config;
                self::$app = new config($config);
            }
        }
        return self::$app; 
    }

        public function get_config(){
        return self::$config;
    }  
}


\bootstrap\application\config\config::setup_config();
