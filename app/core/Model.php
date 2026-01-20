<?php

require_once __DIR__ . "/../core/Database.php";

abstract class Model{
    protected $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }
}