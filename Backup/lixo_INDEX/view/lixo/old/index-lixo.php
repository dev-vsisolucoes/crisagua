<?php

//session_start();
//
//set_time_limit(0);
//
//$_SESSION["ABS_PATH"] = __DIR__;
//
//define("ABS_PATH", $_SESSION["ABS_PATH"]);
//
//$host = $_SERVER["HTTP_HOST"];
//
//$api_khronus_path = ABS_PATH . "/../../../";
//$api_jquery_path = "http://sotisolutions.web1208.kinghost.net/programas/facility-erp/";
//
//if(stripos($host, "localhost") !== false){
//    $api_khronus_path = "d:\\onedrive\\desenvolvimento\\projetos\\khronus-framework\\v3.0.0";
//    $api_jquery_path = "http://localhost/jquery-framework/";
//}
//
////$_SESSION["DB_CONNECTION"] = "mysql:host=allservices.mysql.uhserver.com;port=3306;dbname=allservices;charset=utf8;";
//$_SESSION["DB_CONNECTION"] = "mysql:host=187.11.201.151;port=3306;dbname=sgcv;charset=utf8;";
////$_SESSION["DB_USER"] = "allservices";
//$_SESSION["DB_USER"] = "root";
////$_SESSION["DB_PWD"] = "fev@030277@";
//$_SESSION["DB_PWD"] = "xpto001";
//
//$_SESSION["API_KHRONUS_PATH"] = $api_khronus_path;
//$_SESSION["API_JQUERY_PATH"] = $api_jquery_path;
//
////
////require_once ABS_PATH . "/loader.php";
//
////header('Location: views/parceiro-view.php?action=show_ui');
//
////header('Location: ui/index.html');

header('Location: rest/v1.0/index.php');



