<?php
require_once "../src/Inheritance.php";

$admin = new Admin("admin","admin@site.com","admin123","superadmin");

// fixed typo after first commit
$user = new User("rick","rick@site.com","pass123");

echo $admin->intro();
echo "<br>";
echo $admin->banUser($user);
