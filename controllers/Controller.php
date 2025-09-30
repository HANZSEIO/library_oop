<?php
 class Controller{

    static function view(string $page, array $data = [])
    {
    require $page;
    }

}