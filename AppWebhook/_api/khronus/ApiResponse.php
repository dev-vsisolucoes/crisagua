<?php

class ApiResponse {
    public $Code;
    public $Message;
    public $Content;
    public $ContentType;
    
    public function __construct($code, $message) {
        $this->Code = $code;
        $this->Message = $message;
        $this->Content = null;
        $this->ContentType = "Content-Type: application/json;charset=utf-8";
    }
}