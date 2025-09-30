<?php

require_once 'Controller.php';
require_once __DIR__ . '/../models/category.php';

class BookController extends Controller
{

    static function index()
    {
        $data = new category();
        return self::view("views/book.php", $data->getData());
    }
}
