<?php

namespace Core;

class Session {
    public static function has($key) {

        return (bool) Session::get($key);
    }

    public static function get($key, $default = '') {

        return $_SESSION['_flash'][$key] ?? $_SESSION[$key] ?? $default;
    }

    public static function put($key, $value) {
        
        $_SESSSION[$key] = $value;

    }

    public static function flash($key, $value){
        $_SESSION['_flash'][$key]=$value;
    }

    public static function unflash(){
        unset($_SESSION['_flash']);
    }

    public static function flush(){
        $_SESSION=[];

    }

    public static function destroy(){
        static::flush();

        session_destroy();

        session_get_cookie_params();
        setcookie(session_name(), '', time() - 360, $_SESSION['COOKIE_PATH'], null);
    }





}