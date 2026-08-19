<?php
namespace bootstrap\application\context;


class context{
   
    public static function set_context($request){
      
        \Swoole\Coroutine::getContext()['request']=$request;
    }
    public static function get_request(){
        return \Swoole\Coroutine::getContext()['request'];
    }

}

