<?php

session_start();

set_time_limit(0);

date_default_timezone_set('America/Sao_Paulo');

//
//
//
$host = "http://" . $_SERVER["HTTP_HOST"];

$_SESSION["ROOT_PATH"] = $host . dirname($_SERVER['SCRIPT_NAME']);
$_SESSION["ROOT_PATH_ABS"] = __DIR__;
$_SESSION["JQUERY_FRAMEWORK_PATH"] = $host . dirname($_SERVER['SCRIPT_NAME']);

if(stripos($host, "localhost") !== false){
    $_SESSION["JQUERY_FRAMEWORK_PATH"] = $host . "/jquery-framework-v200";
}

//
//
//
$document = new DOMDocument('1.0', 'utf-8');
$document->load("app-cfg.xml");

$node = $document->getElementsByTagName("ActivationCode");

$id = $node->item(0)->nodeValue;

//
//
//
$json = file_get_contents("http://vsisolucoes.com.br/app/cmanager/core/rest/v1.0/index.php?endpoint=aplicacao&filter=GERAN_CODIGO='$id'");

$obj = json_decode($json);

$_SESSION["GERAN_APLICACAO_TITULO"] = $obj->status_message[0]->GERAN_APLICACAO_TITULO;
$_SESSION["GERAN_APLICACAO_SUB_TITULO"] = $obj->status_message[0]->GERAN_APLICACAO_SUB_TITULO;
$_SESSION["GERAN_APLICACAO_DESCRICAO"] = $obj->status_message[0]->GERAN_APLICACAO_DESCRICAO;

$_SESSION["GERAN_BD_SERVIDOR"] = $obj->status_message[0]->GERAN_BD_SERVIDOR;
$_SESSION["GERAN_BD_PORTA"] = $obj->status_message[0]->GERAN_BD_PORTA;
$_SESSION["GERAN_BD_NOME"] = $obj->status_message[0]->GERAN_BD_NOME;
$_SESSION["GERAN_BD_USUARIO"] = $obj->status_message[0]->GERAN_BD_USUARIO;
$_SESSION["GERAN_BD_SENHA"] = $obj->status_message[0]->GERAN_BD_SENHA;
$_SESSION["GERAN_BD_OPCOES"] = $obj->status_message[0]->GERAN_BD_OPCOES;

//
//
//
header('Location: view/login-view.php');
