<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

class ManagerNFe {

//    private static $rootPath = __DIR__ . "/../../../../..";

    public static function createNFe($nfe) {
        $ret = new DFeReturn();

        try {

//            $nfe = (object)$nfe;
//            $rootPath = realpath("../../");

            if ($nfe == null) {
                throw new Exception("O objeto NFe é nulo");
            }
            
            //$nfe = (array) $nfe;
            $nfe = json_decode(json_encode($nfe, JSON_FORCE_OBJECT), false);

            $doc = new DOMDocument('1.0', 'utf-8');
            $doc->formatOutput = false;

            $nfeNode = $doc->createElement("NFe");

            $infNFeNode = $doc->createElement("infNFe");

            $versionNode = $doc->createAttribute("versao");
            $versionNode->value = "3.10";

            $infNFeNode->appendChild($versionNode);

            $infNFeNode->appendChild(ManagerNFe::createIde($doc, $nfe));
            
            $infNFeNode->appendChild(ManagerNFe::createEmit($doc, $nfe));
            
            $infNFeNode->appendChild(ManagerNFe::createDest($doc, $nfe));
            
            $dets = $nfe->infNFe->det;
            
            if($dets != null){
                foreach ($dets as $det) {
                    $infNFeNode->appendChild(ManagerNFe::createDet($doc, $det));
                }            
            }

            $nfeNode->appendChild($infNFeNode);

            $doc->appendChild($nfeNode);

//            //
//            //Remove todas as tags vazias
//            //
//            $xpath = new DOMXPath($doc);
//
//            while (($nodeList = $xpath->query('//*[not(*) and not(@*) and not(text()[normalize-space()])]')) && $nodeList->length) {
//                foreach ($nodeList as $node) {
//                    $node->parentNode->removeChild($node);
//                }
//            }

            //$doc->save(ManagerNFe::$rootPath . "/../tmp/nfe.xml");

            //
            //
            //
            //$dom->load($rootPath . "/nfe.xml");
            //$xml = $dom->saveXML();
            //header('Content-Type: application/xml');
            //echo($xml);
            //return $xml;

            $xml = $doc->saveXML();
            
            //$xml = ManagerNFe::$rootPath . "/tmp/nfe.xml";

            $ret->cStat = "Success";
            $ret->xMotivo = "Xml file generated successfully";
            $ret->xml = $xml;
            
        } catch (Exception $e) {
            //return $exc->getMessage();

            $ret->cStat = "Fail";
            $ret->xMotivo = $e->getMessage();
            $ret->xml = null;
        }

        return $ret;
    }

    private static function createIde($doc, $nfe) {

        $ide = $nfe->infNFe->ide;

        $dhEmi = $ide->dhEmi;
        
        if($dhEmi != null){
            $dhEmi = date('Y-m-d\TH:i:s', strtotime(str_replace("/", "-", $dhEmi))) . ManagerNFe::getUTCOffset();
        }
        
        $dhSaiEnt = $ide->dhSaiEnt;
        
        if($dhSaiEnt != null){
            $dhSaiEnt = date('Y-m-d\TH:i:s', strtotime(str_replace("/", "-", $dhSaiEnt))) . ManagerNFe::getUTCOffset();
        }
        
        $dhCont = $ide->dhCont;
        
        if ($dhCont != null) {
            $dhCont = date('Y-m-d\TH:i:s', strtotime(str_replace("/", "-", $dhCont))) . ManagerNFe::getUTCOffset();
        }

        $ideNode = $doc->createElement("ide");

        $ideNode->appendChild($doc->createElement("cUF", $ide->cUF));
        $ideNode->appendChild($doc->createElement("cNF", $ide->cNF));
        $ideNode->appendChild($doc->createElement("natOp", $ide->natOp));
        $ideNode->appendChild($doc->createElement("indPag", $ide->indPag));
        $ideNode->appendChild($doc->createElement("mod", $ide->mod));
        $ideNode->appendChild($doc->createElement("serie", $ide->serie));
        $ideNode->appendChild($doc->createElement("nNF", $ide->nNF));
        $ideNode->appendChild($doc->createElement("dhEmi", $dhEmi));
        $ideNode->appendChild($doc->createElement("dhSaiEnt", $dhSaiEnt));
        $ideNode->appendChild($doc->createElement("tpNF", $ide->tpNF));
        $ideNode->appendChild($doc->createElement("idDest", $ide->idDest));
        $ideNode->appendChild($doc->createElement("cMunFG", $ide->cMunFG));
        $ideNode->appendChild($doc->createElement("tpImp", $ide->tpImp));
        $ideNode->appendChild($doc->createElement("tpEmis", $ide->tpEmis));
        $ideNode->appendChild($doc->createElement("cDV", $ide->cDV));
        $ideNode->appendChild($doc->createElement("tpAmb", $ide->tpAmb));
        $ideNode->appendChild($doc->createElement("finNFe", $ide->finNFe));
        $ideNode->appendChild($doc->createElement("indFinal", $ide->indFinal));
        $ideNode->appendChild($doc->createElement("indPres", $ide->indPres));
        $ideNode->appendChild($doc->createElement("procEmi", $ide->procEmi));
        $ideNode->appendChild($doc->createElement("verProc", $ide->verProc));
        $ideNode->appendChild($doc->createElement("dhCont", $dhCont));
        $ideNode->appendChild($doc->createElement("xJust", $ide->xJust));

        return $ideNode;
    }

    private static function createEmit($doc, $nfe) {
        
        $nodeEmit = $doc->createElement("emit");
        
        $ide = $nfe->infNFe->ide;
        
        $emit = $nfe->infNFe->emit;
        
        $tpEmit = $nfe->infNFe->emit->tpEmit;
        
        $ender = $nfe->infNFe->emit->ender;
        
        $tpAmb = $ide->tpAmb;
        
        $cnpj = $emit->CNPJ;
        $cpf = $emit->CPF;
        
        if($tpEmit=="F"){
            
            if($tpAmb!="1"){
                $cpf = "999.999.999-99";                     
            }
            
            $nodeEmit->appendChild($doc->createElement("CPF", ManagerNFe::cleanString($cpf)));
            
        }else{
            
            if($tpAmb!="1"){
                $cnpj = "99.999.999/9999-99";
            }
            
            $nodeEmit->appendChild($doc->createElement("CNPJ", ManagerNFe::cleanString($cnpj)));
        }
        
        $nodeEmit->appendChild($doc->createElement("xNome", $emit->xNome));
        $nodeEmit->appendChild($doc->createElement("xFant", $emit->xFant));
        
        $nodeEnder = $doc->createElement("enderEmit");
        $nodeEnder->appendChild($doc->createElement("xLgr", $ender->xLgr));
        $nodeEnder->appendChild($doc->createElement("nro", $ender->nro));
        $nodeEnder->appendChild($doc->createElement("xCpl", $ender->xCpl));
        $nodeEnder->appendChild($doc->createElement("xBairro", $ender->xBairro));
        $nodeEnder->appendChild($doc->createElement("cMun", $ender->xMun));
        $nodeEnder->appendChild($doc->createElement("UF", $ender->UF));
        $nodeEnder->appendChild($doc->createElement("CEP", $ender->CEP));
        $nodeEnder->appendChild($doc->createElement("cPais", $ender->cPais));
        $nodeEnder->appendChild($doc->createElement("xPais", $ender->xPais));
        $nodeEnder->appendChild($doc->createElement("fone", $ender->fone));
        
        $nodeEmit->appendChild($nodeEnder);
        
        $nodeEmit->appendChild($doc->createElement("IE", $emit->IE));
        $nodeEmit->appendChild($doc->createElement("IEST", $emit->IEST));
        $nodeEmit->appendChild($doc->createElement("IM", $emit->IM));
        $nodeEmit->appendChild($doc->createElement("CNAE", $emit->CNAE));
        $nodeEmit->appendChild($doc->createElement("CRT", $emit->CRT));

        return $nodeEmit;        
    }
    
    private static function createDest($doc, $nfe) {
        
        $nodeDest = $doc->createElement("dest");
        
        $dest = $nfe->infNFe->dest;
        
        $tpDest = $nfe->infNFe->dest->tpDest;
        
        $ender = $nfe->infNFe->dest->ender;

        $cnpj = $dest->CNPJ;
        $cpf = $dest->CPF;
        $idEstrangeiro = $dest->idEstrangeiro;
        
        if($tpDest=="F"){
            $nodeDest->appendChild($doc->createElement("CPF", ManagerNFe::cleanString($cpf)));
            
        }else if($tpDest=="E"){
            $nodeDest->appendChild($doc->createElement("idEstrangeiro", ManagerNFe::cleanString($idEstrangeiro)));
            
        }else{
            $nodeDest->appendChild($doc->createElement("CNPJ", ManagerNFe::cleanString($cnpj)));
        }
        
        $nodeDest->appendChild($doc->createElement("xNome", $dest->xNome));
        
        $nodeEnder = $doc->createElement("enderDest");
        $nodeEnder->appendChild($doc->createElement("xLgr", $ender->xLgr));
        $nodeEnder->appendChild($doc->createElement("nro", $ender->nro));
        $nodeEnder->appendChild($doc->createElement("xCpl", $ender->xCpl));
        $nodeEnder->appendChild($doc->createElement("xBairro", $ender->xBairro));
        $nodeEnder->appendChild($doc->createElement("cMun", $ender->xMun));
        $nodeEnder->appendChild($doc->createElement("UF", $ender->UF));
        $nodeEnder->appendChild($doc->createElement("CEP", $ender->CEP));
        $nodeEnder->appendChild($doc->createElement("cPais", $ender->cPais));
        $nodeEnder->appendChild($doc->createElement("xPais", $ender->xPais));
        $nodeEnder->appendChild($doc->createElement("fone", $ender->fone));
        
        $nodeDest->appendChild($nodeEnder);
        
        $nodeDest->appendChild($doc->createElement("indIEDest", $dest->indIEDest));
        $nodeDest->appendChild($doc->createElement("IE", $dest->IE));
        $nodeDest->appendChild($doc->createElement("ISUF", $dest->ISUF));
        $nodeDest->appendChild($doc->createElement("IM", $dest->IM));
        $nodeDest->appendChild($doc->createElement("email", $dest->email));

        return $nodeDest;        
    }    
    
    private static function createDet($doc, $det) {

        $detNode = $doc->createElement("det");
        
        $nItemNode = $doc->createAttribute("nItem");
        $nItemNode->value = $det->nItem;     
        
        $detNode->appendChild($nItemNode);

        $detNode->appendChild($doc->createElement("prod", $det->prod));

        return $detNode;
    }    
    
    private static function getUTCOffset() {
//        $oldDefaultTime = date_default_timezone_get();
//        
//        date_default_timezone_set('America/Sao_Paulo');
//
//        $dataLocal = date('d/m/Y H:i:s', time());
//
//        ManagerNFe::getUTCOffset_OOP(date_default_timezone_get());

        $current = timezone_open('America/Sao_Paulo');
        $utcTime = new \DateTime('now', new \DateTimeZone('UTC'));
        $offsetInSecs = $current->getOffset($utcTime);
        $hoursAndSec = gmdate('H:i', abs($offsetInSecs));
        return stripos($offsetInSecs, '-') === false ? "+{$hoursAndSec}" : "-{$hoursAndSec}";
    }
    
    private static function cleanString($str){
        $str = preg_replace("/[\/\&%#\$.-]/", "", $str);
        $str = preg_replace("/[\"\']/", "", $str);
        
        return $str;
    }

}
