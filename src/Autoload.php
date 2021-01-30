<?php

spl_autoload_register(function($class){
    $file = __DIR__ . "/" . $class . ".php";
    if(file_exists($file)){
        require_once $file;
    }
});

// autoload demo
$user = new User("rick","rick@test.com","123456");
echo $user->intro();
