<?php

session_start();

$api_khronus_path = __DIR__ . "/../../../../../";

if(stripos($_SERVER["HTTP_HOST"], "localhost") !== false){
    $api_khronus_path = "D:\Meus Arquivos\Projetos\khronus-frameword-web-php";
}

$_SESSION["API_KHRONUS_PATH"] = $api_khronus_path;

require_once ($_SESSION["API_KHRONUS_PATH"] . '/_api/nusoap-0.9.5/nusoap.php');
require_once ($_SESSION["API_KHRONUS_PATH"] . '/_api/khronus-1.0.0/dfe/nfe/ManagerNFe.php');
require_once ($_SESSION["API_KHRONUS_PATH"] . '/_api/khronus-1.0.0/dfe/DFeReturn.php');

$server = new soap_server();

$server->configureWSDL("NFeWS", "http://www.sotisolutions.com/_api/khronus-1.0.0/dfe/nfe/ws/nfe-ws.php?wsdl");
$server->wsdl->schemaTargetNamespace = "urn:NFeWS.createNFe";
$server->soap_defencoding = "utf-8";

$server->wsdl->addComplexType('NFeInfNFeIde', 'complexType', 'struct', 'sequence', '',
    array(
        'cUF' => array('type' => 'xsd:string'),
        'cNF' => array('type' => 'xsd:string'),
        'natOp' => array('type' => 'xsd:string'),
        'indPag' => array('type' => 'xsd:string'),
        'mod' => array('type' => 'xsd:string'),
        'serie' => array('type' => 'xsd:string'),
        'nNF' => array('type' => 'xsd:string'),
        'dhEmi' => array('type' => 'xsd:string'),
        'dhSaiEnt' => array('type' => 'xsd:string'),
        'tpNF' => array('type' => 'xsd:string'),
        'idDest' => array('type' => 'xsd:string'),
        'cMunFG' => array('type' => 'xsd:string'),
        'tpImp' => array('type' => 'xsd:string'),
        'tpEmis' => array('type' => 'xsd:string'),
        'cDV' => array('type' => 'xsd:string'),
        'tpAmb' => array('type' => 'xsd:string'),
        'finNFe' => array('type' => 'xsd:string'),
        'indFinal' => array('type' => 'xsd:string'),
        'indPres' => array('type' => 'xsd:string'),
        'procEmi' => array('type' => 'xsd:string'),
        'verProc' => array('type' => 'xsd:string'),
        'dhCont' => array('type' => 'xsd:string'),
        'xJust' => array('type' => 'xsd:string'),
    )
);

$server->wsdl->addComplexType('NFeInfNFeEmit', 'complexType', 'struct', 'sequence', '',
    array(
        'tpEmit' => array('type' => 'xsd:string'),
        'CNPJ' => array('type' => 'xsd:string'),
        'CPF' => array('type' => 'xsd:string'),
        'xNome' => array('type' => 'xsd:string'),
        'xFant' => array('type' => 'xsd:string'),
        'ender' => array('type' => 'tns:NFeInfNFeEnder'),
        'IE' => array('type' => 'xsd:string'),
        'IEST' => array('type' => 'xsd:string'),
        'IM' => array('type' => 'xsd:string'),
        'CNAE' => array('type' => 'xsd:string'),
        'CRT' => array('type' => 'xsd:string'),
    )
);

$server->wsdl->addComplexType('NFeInfNFeDest', 'complexType', 'struct', 'sequence', '',
    array(
        'tpDest' => array('type' => 'xsd:string'),
        'CNPJ' => array('type' => 'xsd:string'),
        'CPF' => array('type' => 'xsd:string'),
        'idEstrangeiro' => array('type' => 'xsd:string'),
        'xNome' => array('type' => 'xsd:string'),
        'ender' => array('type' => 'tns:NFeInfNFeEnder'),
        'indIEDest' => array('type' => 'xsd:string'),        
        'IE' => array('type' => 'xsd:string'),
        'ISUF' => array('type' => 'xsd:string'),
        'IM' => array('type' => 'xsd:string'),
        'email' => array('type' => 'xsd:string'),
    )
);

$server->wsdl->addComplexType('NFeInfNFeEnder', 'complexType', 'struct', 'sequence', '',
    array(
        'xLgr' => array('type' => 'xsd:string'),
        'nro' => array('type' => 'xsd:string'),
        'xCpl' => array('type' => 'xsd:string'),
        'xBairro' => array('type' => 'xsd:string'),
        'cMun' => array('type' => 'xsd:string'),
        'xMun' => array('type' => 'xsd:string'),
        'UF' => array('type' => 'xsd:string'),
        'CEP' => array('type' => 'xsd:string'),
        'cPais' => array('type' => 'xsd:string'),
        'xPais' => array('type' => 'xsd:string'),
        'fone' => array('type' => 'xsd:string'),
    )
);

$server->wsdl->addComplexType('NFeInfNFeDet', 'complexType', 'struct', 'sequence', '',
    array(
        'nItem' => array('type' => 'xsd:string'),
        'prod' => array('type' => 'xsd:string'),
    )
);

$server->wsdl->addComplexType(
    'det',
    'complexType',
    'array',
    '',
    'SOAP-ENC:Array',
    array(),
    array(
        array('ref'=>'SOAP-ENC:arrayType','wsdl:arrayType'=>'tns:NFeInfNFeDet[]')
    ),
    'tns:NFeInfNFeDet'        
);

$server->wsdl->addComplexType(
        'NFeInfNFe', 
        'complexType', 
        'struct', 
        'sequence', 
        '', 
        array(
            'ide' => array('type' => 'tns:NFeInfNFeIde'),
            'emit' => array('type' => 'tns:NFeInfNFeEmit'),
            'dest' => array('type' => 'tns:NFeInfNFeDest'),
            'det' => array('type' => 'tns:det')
        )
);

$server->wsdl->addComplexType('NFe', 'complexType', 'struct', 'sequence', '', 
    array(
        'infNFe' => array('type' => 'tns:NFeInfNFe'),
    )
);

$server->wsdl->addComplexType('DFeReturn', 'complexType', 'struct', 'sequence', '', 
    array(
        'cStat' => array('type' => 'xsd:string'),
        'xMotivo' => array('type' => 'xsd:string'),
        'xml' => array('type' => 'xsd:string'),
    )
);

$server->register(
        "createNFe",
        array("nfe" => "tns:NFe"),
        array("return" => "tns:DFeReturn"),
        "urn:NFeWS.createNFe",
        "urn:NFeWS.createNFe#createNFe",
        "rpc",
        "encoded",
        "Create a NFe Document"
);

$server->service(isset($HTTP_RAW_POST_DATA) ? $HTTP_RAW_POST_DATA : "");

exit();

function createNFe($nfe) {
    return ManagerNFe::createNFe($nfe);
}