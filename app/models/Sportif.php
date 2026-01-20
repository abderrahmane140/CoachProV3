<?php

require_once __DIR__ . "/User.php";



class Sportif extends User{


    public function __construct(string $username, string $email,string $role, string $password)
    {
        parent::__construct($username, $email, 'athlete', $password);
    }

    public function getRole(): string
    {
        return 'athlete';
    }
}