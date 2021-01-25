<?php

interface Payment {
    public function pay($amount);
    public function refund($amount);
}

class Paypal implements Payment {
    public function pay($amount){
        return "paid $" . $amount . " with paypal";
    }

    public function refund($amount){
        return "refunded $" . $amount . " with paypal";
    }
}

class Bank implements Payment {
    public function pay($amount){
        return "paid $" . $amount . " with bank transfer";
    }

    public function refund($amount){
        return "refunded $" . $amount . " with bank transfer";
    }
}
