<?php

session_start();

set_time_limit(0);

$_SESSION["ABS_PATH"] = __DIR__;

define("ABS_PATH", $_SESSION["ABS_PATH"]);

$host = $_SERVER["HTTP_HOST"];

$api_khronus_path = ABS_PATH . "/../../../";
$api_jquery_path = "http://sotisolutions.web1208.kinghost.net/programas/facility-erp/_plugins/";
$api_rest_path = "http://sotisolutions.web1208.kinghost.net/programas/facility-erp/core/rest/v1.0/?";

if(stripos($host, "localhost") !== false){
    $api_khronus_path = "d:\\onedrive\\desenvolvimento\\projetos\\khronus-framework\\v3.0.0";
    $api_jquery_path = "http://localhost/jquery-framework/";
    $api_rest_path = "http://localhost/facility-erp/core/rest/v1.0/?";
}

$_SESSION["API_KHRONUS_PATH"] = $api_khronus_path;
$_SESSION["API_JQUERY_PATH"] = $api_jquery_path;
$_SESSION["API_REST_PATH"] = $api_rest_path;

//$_SESSION["DB_CONNECTION"] = "mysql:host=allservices.mysql.uhserver.com;port=3306;dbname=allservices;charset=utf8;";
$_SESSION["DB_CONNECTION"] = "mysql:host=187.11.201.151;port=3306;dbname=sgcv;charset=utf8;";
//$_SESSION["DB_USER"] = "allservices";
$_SESSION["DB_USER"] = "root";
//$_SESSION["DB_PWD"] = "fev@030277@";
$_SESSION["DB_PWD"] = "xpto001";

$url = "http://" . $_SERVER['HTTP_HOST'] . "/" . explode("/", substr(dirname($_SERVER['REQUEST_URI']), 1))[0];
//$url = $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
//$url_dir = explode("/", preg_replace('/[^\/]+\.php(\?.*)?$/i', '', $url));
        
$_SESSION["ROOT_PATH"] = $url;

//
//require_once ABS_PATH . "/loader.php";

//header('Location: views/parceiro-view.php?action=show_ui');

//header('Location: views/main-view.php');
header('Location: views/login-view.php');





