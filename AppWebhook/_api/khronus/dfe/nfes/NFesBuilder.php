<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

class NFesBuilder {

    public static function createNFes($nfes) {
        $ret = new NFesReturn();

        try {
            
            $doc = new DOMDocument('1.0', 'utf-8');
            //$doc->formatOutput = false;

            $root = $doc->createElement("ReqEnvioLoteRPS");

//            $infNFeNode = $doc->createElement("infNFe");
//
//            $versionNode = $doc->createAttribute("versao");
//            $versionNode->value = "3.10";
//
//            $infNFeNode->appendChild($versionNode);
//
            $root->appendChild(NFesBuilder::createCabecalho($doc, $nfes));
            $root->appendChild(NFesBuilder::createLote($doc, $nfes));
//            
//            $infNFeNode->appendChild(ManagerNFe::createEmit($doc, $nfe));
//            
//            $infNFeNode->appendChild(ManagerNFe::createDest($doc, $nfe));
//            
//            $dets = $nfe->infNFe->det;
//            
//            if($dets != null){
//                foreach ($dets as $det) {
//                    $infNFeNode->appendChild(ManagerNFe::createDet($doc, $det));
//                }            
//            }
//
//            $nfeNode->appendChild($infNFeNode);

            $doc->appendChild($root);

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

    public static function createCabecalho($doc, $nfes) {

        $tag = $doc->createElement("Cabecalho");

        $tag->appendChild($doc->createElement("CodCidade", $nfes->cabecalho->CodCidade));
        $tag->appendChild($doc->createElement("CPFCNPJRemetente", $nfes->cabecalho->CPFCNPJRemetente));
        $tag->appendChild($doc->createElement("RazaoSocialRemetente", $nfes->cabecalho->RazaoSocialRemetente));
        $tag->appendChild($doc->createElement("transacao", $nfes->cabecalho->transacao));
        $tag->appendChild($doc->createElement("dtInicio", $nfes->cabecalho->dtInicio));
        $tag->appendChild($doc->createElement("dtFim", $nfes->cabecalho->dtFim));
        $tag->appendChild($doc->createElement("QtdRPS", $nfes->cabecalho->QtdRPS));
        $tag->appendChild($doc->createElement("ValorTotalServicos", $nfes->cabecalho->ValorTotalServicos));
        $tag->appendChild($doc->createElement("ValorTotalDeducoes", $nfes->cabecalho->ValorTotalDeducoes));
        $tag->appendChild($doc->createElement("Versao", $nfes->cabecalho->Versao));
        $tag->appendChild($doc->createElement("MetodoEnvio", $nfes->cabecalho->MetodoEnvio));

        return $tag;
    }

    public static function createLote($doc, $nfes) {

        $tag = $doc->createElement("Lote");

        $tag->appendChild(NFesBuilder::createRPS($doc, $nfes));

        return $tag;
    }    
    
    public static function createRPS($doc, $nfes) {

        $rpsList = $nfes->lote;
        foreach ($rpsList as $rps) {
            
            $tag = $doc->createElement("RPS");
            
            
        }

        return $tag;
    }    
}
