<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

$url = "http://localhost/prosis-erp/api/rest/v1.0.0/";
$data = "endpoint=campos";

$ch = curl_init();

curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");  //for updating we have to use PUT method.
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

$result = curl_exec($ch);

$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

echo($result);


//echo($_SESSION["APP_ROOT_PATH"]);

//$appName=$app[count($app)-5];

//echo($_SESSION["ROOT_PATH"]);
//echo("<br>");
//echo($_SESSION["API_ROOT_PATH"]);
//echo("<br>");
//echo($_SESSION["APP_ROOT_PATH"]);




//echo($_SESSION["API_KHRONUS_PATH"]);

//

//$_SESSION["ABS_PATH"] = __DIR__;

//echo(__DIR__);

//echo(basename(__FILE__));

//echo(dirname(__FILE__));

//echo(substr(__DIR__, 0,  strpos(__DIR__, "ionix-erp")));
//$_SESSION["ABS_ROOT_PATH"] = substr(__DIR__, 0,  strpos(__DIR__, "ionix-erp"));



//$_SESSION["API_KHRONUS_PATH"] = substr(__DIR__, 0,  strpos(__DIR__, "ionix-erp")) . "ionix-erp\\$appName\\";


//echo($_SESSION["ABS_ROOT_PATH"]);

//$url = "http://" . $_SERVER['HTTP_HOST'] . "/" . explode("/", substr(dirname($_SERVER['REQUEST_URI']), 1))[0];

//echo($_SERVER['HTTP_HOST']);
//echo($_SERVER['REQUEST_URI']);
//echo(explode("/", $_SERVER['REQUEST_URI']));
//echo(dirname("index.php"));

        

//define("ABS_PATH", $_SESSION["ABS_PATH"]);
//echo($_SESSION["ABS_PATH"]);

////
////
////
//$api_khronus_path = ABS_PATH . "/../../../";
////$api_jquery_path = "http://sotisolutions.web1208.kinghost.net/programas/facility-erp/";
////
////if(stripos($host, "localhost") !== false){
////    $api_khronus_path = "d:\\onedrive\\desenvolvimento\\projetos\\khronus-framework\\v3.0.0";
////    $api_jquery_path = "http://localhost/jquery-framework/";
////}
////
//$_SESSION["DB_CONNECTION"] = "mysql:host=allservices.mysql.uhserver.com;port=3306;dbname=allservices;charset=utf8;";
////
//$_SESSION["API_KHRONUS_PATH"] = $api_khronus_path;
////$_SESSION["API_JQUERY_PATH"] = $api_jquery_path;
//
//require_once $_SESSION["APP_ROOT_PATH"] . "/core/rest/v1.0/bo/AtividadeBO.php";
//$k = $_SESSION["APP_ROOT_PATH"] . "/core/rest/v1.0/bo/AtividadeBO.php";

//require_once $k;

//$x = new AtividadeBO();