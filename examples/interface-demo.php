<?php
require_once "../src/InterfaceExample.php";

$paypal = new Paypal();
$bank = new Bank();

echo $paypal->pay(100);
echo "<br>";
echo $bank->refund(50);
