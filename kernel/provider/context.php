<?php
namespace kernel\provider;


class context{
    private static  $request=null;
    public static function set_context($request){
        self::$request=$request;
        \Swoole\Coroutine::getContext()['request']=$request;
    }
    public static function get_request(){
        return \Swoole\Coroutine::getContext()['request'];
    }

    public static function clear(){
        self::$request=null;    
    }
}

