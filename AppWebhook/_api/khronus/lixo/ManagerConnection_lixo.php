<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

//include_once 'DebugUtilities.php';

class ManagerConnection_lixo{
    private function __construct() { 
    }
    
    public static function getInstance(){
        static $connection = null;
        
        if($connection === null){
            
            //$connection = new PDO("mysql:host=localhost;port=3301;dbname=tspro", "root", "fev@030277@");
            //$connection = new PDO("mysql:host=".$_SESSION["DATABASE_HOST"].";port=".$_SESSION["DATABASE_PORT"].";dbname=".$_SESSION["DATABASE_NAME"], $_SESSION["DATABASE_USER"], $_SESSION["DATABASE_PWD"]);
            $connection = new PDO("mysql:host=tspro.mysql.uhserver.com;dbname=tspro;charset=utf8", "tspro", "fev@030277@");
            //DebugUtilities::debug("conexao criada");
            
        }
        
        return $connection;
    }
    
//    public static function beginTransaction(){
//        getInstance()->beginTransaction();
//        
//        DebugUtilities::debug("transacao iniciada");
//    }
//    
//    public static function commit(){
//        getInstance()->commit();
//        
//        DebugUtilities::debug("transacao comitada");
//    }
//
//    public static function rollBack(){
//        getInstance()->rollBack();
//        
//        DebugUtilities::debug("transacao desfeita");
//    }      
}