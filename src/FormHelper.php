<?php

class FormHelper {
    public $errors = [];

    public function required($field,$value){
        if(empty($value)){
            $this->errors[$field] = $field . " is required";
            return false;
        }
        return true;
    }

    public function email($field,$value){
        if(!filter_var($value,FILTER_VALIDATE_EMAIL)){
            $this->errors[$field] = $field . " is not a valid email";
            return false;
        }
        return true;
    }

    public function minLength($field,$value,$min){
        if(strlen($value) < $min){
            $this->errors[$field] = $field . " must be at least " . $min . " chars";
            return false;
        }
        return true;
    }

    public function hasErrors(){
        return count($this->errors) > 0;
    }
}
