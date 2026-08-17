<?php
namespace bootstrap\application\config;
require_once __DIR__."/../../config/config.php";
class config {
    private static ?config $app=null;
    private static $config;
    private function __construct($config) {
        self::$config=$config;
    }


    public static function setup_config($config) {


        if (self::$app===null) {

            if (self::$config===null) {
                self::$config=$config;
                self::$app = new config($config);
            }else{
                self::$app = new config(self::$config);
            }
        }

        return self::$app; 
    }

        public function get_config(){
        return self::$config;
    }  
}


\bootstrap\application\config\config::setup_config($config);