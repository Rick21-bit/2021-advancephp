<?php
require_once "../src/BasicClass.php";

$user = new User("rick","rick@example.com","mypassword123");

echo $user->intro();
echo "<br>";

if($user->isValidEmail()){
    echo "email is valid";
} else {
    echo "email is not valid";
}
