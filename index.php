<?php
require_once 'controllers/HomeController.php';
require_once 'controllers/BookController.php';
require_once 'controllers/MembershipController.php';
require_once 'controllers/BorrowController.php';
require_once 'controllers/AuthController.php';

$server = $_SERVER["REQUEST_URI"];

//var_dump($_SERVER);

if ($server == "/") {
    return HomeController::index();
}
if ($server == "/book") {
    return BookController::index();
}
if ($server == "/membership") {
    return MembershipController::index();
}
if ($server == "/borrow") {
    return BorrowController::index();
}
if ($server == "/dashboard") {
    return HomeController::home();
}
if ($server == "/auth") {
    $method = $_SERVER["REQUEST_METHOD"];
    if ($method == "GET") {
        return AuthController::index();
    }
    return AuthController::store();
}

return require "views/notFoundPage.php";
