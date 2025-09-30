<?php

require_once 'Controller.php';
class HomeController extends Controller
{

     static function index() 
{   
    return self::view("views/home.php");
}
static function home() 
{   
    $datalogin = $_SESSION["is_login"];
     if (isset($datalogin)){       
    return self::view("views/admin/dashboard.php");
    }
    header("location:http://localhost:8000/auth");
}
}