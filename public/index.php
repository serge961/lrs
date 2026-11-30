<?php

use Core\Session;
use Core\ValidationException;

session_start();

const BASE_PATH = __DIR__.'/../';

require BASE_PATH."Core/function.php";

spl_autoload_register(function ($class) {
   
    $class= str_replace('\\', DIRECTORY_SEPARATOR, $class);
    require base_path("{$class}.php");
});

require base_path('bootstrap.php');

$routes = new Core\Router();

$uri = parse_url($_SERVER['REQUEST_URI'])['path'];

 require base_path('routes.php');

 $method = $_POST['_method'] ?? $_SERVER["REQUEST_METHOD"];

try{

    $routes->route($uri, $method);

}
catch (ValidationException $expection) {

        Session::flash('errors', $expection->errors);

        Session::flash('old', $expection->old);
    
    redirect($routes -> previousUrl());

}
 

  Session::unflash();