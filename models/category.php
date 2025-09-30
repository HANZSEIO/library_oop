<?php
require 'model.php';

    class category extends model {
        private $id, $category_name, $table_name = "categories";
        public function getData()
        {
            $query = $this->connect();
            $data = $query->query("SELECT * FROM " . $this->table_name);
            return $data->fetchAll();
        }
    }