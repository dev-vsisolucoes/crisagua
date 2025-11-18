<?php

session_start();
//error_reporting(E_ERROR | E_PARSE); // | E_NOTICE | E_WARNING 
ini_set('memory_limit', '-1');
set_time_limit(0);
date_default_timezone_set('America/Sao_Paulo');

//
// Cors
//
if (isset($_SERVER['HTTP_ORIGIN'])) {
    header("Access-Control-Allow-Origin: {$_SERVER['HTTP_ORIGIN']}");
    header('Access-Control-Allow-Credentials: true');
    header('Access-Control-Max-Age: 86400');    // cache for 1 day
}

// Access-Control headers are received during OPTIONS requests
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {

    if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_METHOD']))
        header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");

    if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']))
        header("Access-Control-Allow-Headers: {$_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']}");

    exit(0);
}

try {
    //
    //
    //
    $host = "http://" . $_SERVER["HTTP_HOST"];

    $rootPathRemote = "/clientes/crisagua-webhook/";
    $rootPathLocal = "/crisagua-webhook/";

    $rootPath = $host . $rootPathRemote;

    if (stripos($host, "localhost") !== false) {
        $rootPath = $host . $rootPathLocal;
    }

    $rootPathAbs = realpath(dirname($_SERVER["SCRIPT_FILENAME"]) . "/../");

    $_SESSION["ROOT_PATH"] = $rootPath;
    $_SESSION["ROOT_PATH_ABS"] = $rootPathAbs;
    $_SESSION["KHRONUS_FRAMEWORK_PATH"] = (stripos($host, "localhost") !== false) ? "Y:\\Dev\\VSISolucoes\\Khronus.Framework\\Php\\v3.0.4" : $rootPathAbs;
//    $_SESSION["GERAN_BD_SERVIDOR"] = "mysql.vsisolucoes.com.br";
//    $_SESSION["GERAN_BD_PORTA"] = "3306";
//    $_SESSION["GERAN_BD_NOME"] = "vsisolucoe165";
//    $_SESSION["GERAN_BD_USUARIO"] = "vsisolucoe165";
//    $_SESSION["GERAN_BD_SENHA"] = "V123456";
//    $_SESSION["GERAN_BD_OPCOES"] = "charset=utf8";

    $_SESSION["GERAN_BD_SERVIDOR"] = "srv94.prodns.com.br";
    $_SESSION["GERAN_BD_PORTA"] = "3306";
    $_SESSION["GERAN_BD_NOME"] = "crisagua_02";
    $_SESSION["GERAN_BD_USUARIO"] = "crisagua_02";
    $_SESSION["GERAN_BD_SENHA"] = "SysCrisAgua2021OK10";
    $_SESSION["GERAN_BD_OPCOES"] = "charset=utf8";

    //
    // API
    //
    require_once "loader.php";

    require $_SESSION["KHRONUS_FRAMEWORK_PATH"] . "/_api/slim/Slim/Slim.php";

    $apiController = new ApiController("controllers");
    $apiController->run();
} catch (Exception $ex) {
    echo($ex);
}
