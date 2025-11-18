<?php

class ManagerConnection{
    private static $instance;
    
    private function __construct() { }
    
    public static function getInstance(){
        if (!self::$instance) {
            $connection = "mysql:host=" . $_SESSION["GERAN_BD_SERVIDOR"] . ";port=" . $_SESSION["GERAN_BD_PORTA"] . ";dbname=" . $_SESSION["GERAN_BD_NOME"] . ";" . $_SESSION["GERAN_BD_OPCOES"];

            self::$instance = new PDO($connection, $_SESSION["GERAN_BD_USUARIO"], $_SESSION["GERAN_BD_SENHA"]);
            self::$instance->setAttribute(PDO::ATTR_PERSISTENT, true);
            self::$instance->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
            self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        
        return self::$instance;
    }    
}