<?php

class User {
    public $name;
    public $email;
    private $password;

    public function __construct($name,$email,$password){
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
    }

    public function getPassword(){
        return $this->password;
    }

    public function setPassword($pass){
        $this->password = $pass;
    }

    public function intro(){
        return "hi i am " . $this->name . " my email is " . $this->email;
    }

    public function isValidEmail(){
        if(strpos($this->email,"@") !== false){
            return true;
        } else {
            return false;
        }
    }
}
