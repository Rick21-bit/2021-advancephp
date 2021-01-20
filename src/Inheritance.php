<?php

require_once "BasicClass.php";

class Admin extends User {
    public $role;

    public function __construct($name,$email,$password,$role){
        parent::__construct($name,$email,$password);
        $this->role = $role;
    }

    public function intro(){
        return "hi i am " . $this->name . " and i am an " . $this->role;
    }

    public function banUser($user){
        return $user->name . " has been banned by " . $this->name;
    }
}
