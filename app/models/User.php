<?php 

abstract class User{

    protected $id;
    protected $username;
    protected $email;
    protected $password;
    protected string $role;


    public function __construct(string $username, string $email, string $password, string $role)
    {
        $this->username = $username;
        $this->email = $email;
        $this->password = $password;
        $this->role = $role;
    }




    public function getUsername(){
        return $this->username;
    }

    public function getEmail(){
        return $this->email;
    }

    public function getRole(){
        return $this->role;
    }

    public function getPassword(){
        return $this->password;
    }

    // abstract public function getRole() : string;
 
}