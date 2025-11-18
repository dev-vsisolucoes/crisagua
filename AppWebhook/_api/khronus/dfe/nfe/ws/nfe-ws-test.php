<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

$api_khronus_path = __DIR__ . "/../";

if(stripos($_SERVER["HTTP_HOST"], "localhost") !== false){
    $api_khronus_path = "D:\Meus Arquivos\Projetos\khronus-frameword-web-php";
}

require_once $api_khronus_path . '/_api/nusoap-0.9.5/nusoap.php';
require_once $api_khronus_path . '/_api/khronus-1.0.0/dfe/nfe/ManagerNFe.php';
require_once $api_khronus_path . '/_api/khronus-1.0.0/dfe/DFeReturn.php';
require_once $api_khronus_path . '/_api/khronus-1.0.0/dfe/nfe/model/NFe.php';
require_once $api_khronus_path . '/_api/khronus-1.0.0/dfe/nfe/model/NFeInfNFe.php';
require_once $api_khronus_path . '/_api/khronus-1.0.0/dfe/nfe/model/NFeInfNFeIde.php';
require_once $api_khronus_path . '/_api/khronus-1.0.0/dfe/nfe/model/NFeInfNFeEmit.php';
require_once $api_khronus_path . '/_api/khronus-1.0.0/dfe/nfe/model/NFeInfNFeEnder.php';
require_once $api_khronus_path . '/_api/khronus-1.0.0/dfe/nfe/model/NFeInfNFeDet.php';
require_once $api_khronus_path . '/_api/khronus-1.0.0/dfe/nfe/ManagerNFe.php';
require_once $api_khronus_path . '/_api/khronus-1.0.0/dfe/DFeReturn.php';

$ide = new NFeInfNFeIde();
$ide->cUF = 35;
$ide->cNF = 123;
$ide->natOp = "VENDA";
$ide->dhEmi = date('d/m/Y H:i:s');

$emit = new NFeInfNFeEmit();
$emit->CNPJ = "99.999.999/9999-99";

$infNFe = new NFeInfNFe();
$infNFe->ide = $ide;

$nfe = new NFe();
$nfe->infNFe = $infNFe;

//$client = new SoapClient("http://www.sotisolutions.com/_api/khronus-1.0.0/dfe/nfe/ws/nfe-ws.php?wsdl");
$client = new SoapClient("http://localhost/khronus-php/_api/khronus-1.0.0/dfe/nfe/ws/nfe-ws.php?wsdl");

try {
    
//    $root = dirname( __FILE__ );
//
//$rootDir = __DIR__;
//
//$filePath = realpath(dirname(__FILE__));
//
//$rootPath = realpath($_SERVER['DOCUMENT_ROOT']);
//
//$htmlPath = str_replace($rootDir, '', $filePath);
//    
//    echo($htmlPath);
    
    $ret = $client->__soapCall("createNFe", array($nfe));

    var_dump($ret);

} catch (Exception $exc) {
    
//    echo $exc->getTraceAsString();
//    echo $exc->getTraceAsString();
    
$response = $client->__getLastResponse();
    $response = str_replace("&#x1A",'',$response); ///My Invalid Symbol
    $response = str_ireplace(array('SOAP-ENV:','SOAP:'),'',$response);
    $response = simplexml_load_string($response);  
    
   var_dump($client);
}

