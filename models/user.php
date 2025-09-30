<?php
require_once "model.php";
class user extends model
{
    public function register(    
    $full_name, 
    $email, 
    $password, 
    $phone, ) 

    {
    try{
        $hashed_password = password_hash("$password", PASSWORD_DEFAULT);
        $query = $this->connect();
        $data = "INSERT INTO
        user(full_name, email, password, phone)
        VALUES('$full_name', '$email', '$hashed_password', '$phone')";

        $query->exec($data);
        session_start();
        $_SESSION['succsess'] = "Register Succsess";
        header('Location: /auth');
    } catch (\Throwable $th) {
        throw $th;
    
    }
    }
}