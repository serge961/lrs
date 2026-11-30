<?php
use Core\Response;
use Core\Session;
function dd($value){
    echo "<pre>";
    var_dump($value);
    echo "</pre>";
    die();
}

function urlIs($value){
    return $_SERVER['REQUEST_URI'] === $value;
}

function authorize($condition, $status = Response::FORBIDDEN){
    if(!$condition){
        abort($status);
    }

}

function base_path($path){
    return BASE_PATH.$path;
}

function view($path, $params){
    
    extract ($params);

    require base_path("/views/".$path);
}

function abort($code = '404'){
       http_response_code($code);

    require_once base_path("views/{$code}.view.php");
    
    die();


}

function redirect(string $url) {
    header ("Location: {$url}");
    exit();
}

function old($key, $default=''){

    return Session::get('old')[$key] ?? $default;
    
    }