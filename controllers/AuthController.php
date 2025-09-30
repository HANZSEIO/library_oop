<?php

require_once 'Controller.php';
require_once 'models/user.php';

class AuthController extends Controller
{

    static function index()
    {
        return self::view("views/auth.php");
    }
    static function store()
    {
        // $request = $_POST;
        var_dump($_REQUEST);
        if (
            $_REQUEST["full_name"] == "" ||
            $_REQUEST["email"] == "" ||
            $_REQUEST["phone"] == "" ||
            $_REQUEST["password"] == ""
        ) {
            session_start();
            $_SESSION["error"] = "All fields are required";
            return header("Location: http://localhost:8000/auth");
        }
        $user = new user();
        $user->register(
        $_REQUEST["full_name"],
        $_REQUEST["email"],
        $_REQUEST["password"], 
        $_REQUEST["phone"]
            
        );
        
    }
    //echo "METHOD AKAN MENJALANKAN FUNCTION POST";a
}
