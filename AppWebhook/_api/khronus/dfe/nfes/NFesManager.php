<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

class NFesManager {
    
    public static function create($nfes) {
        $ret = new NFesReturn();

        try {

            if ($nfes == null) {
                throw new Exception("NFes object is null");
            }

//            $nfe = (object)$nfe;
//            $rootPath = realpath("../../");
            
            //$nfe = (array) $nfe;
            $nfes = json_decode(json_encode($nfes, JSON_FORCE_OBJECT), false);
            
            $ret = NFesBuilder::createNFes($nfes);
            
        } catch (Exception $e) {
            //return $exc->getMessage();

            $ret->cStat = "Fail";
            $ret->xMotivo = $e->getMessage();
            $ret->xml = null;
        }

        return $ret;
    }    
    
}
