<?php
namespace bootstrap;


use bootstrap\application\config\config;

class app{
    //    write your vars to be bootstrap

    public $config=null;

    //    end write /  With love, Hooman ❤️
    public function __construct(){
    //  set up your class
    $this->config=config::setup_config(null);

    //  end setup
    }


    public function start(){
    //        and show the power of your class
    $result['config']=$this->config->get_config();

    //        end show time
        return $result;
    }
}
