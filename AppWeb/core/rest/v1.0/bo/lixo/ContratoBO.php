<?php

class ContratoBO extends ContratoModel {

    public function getAutoIncrement($store, $table) {
        return CustomUtilities::getAutoIncrement($store, $table);
    }

    public function validate() {
//        $error = parent::validate();
//
//        if ($error == null) {
//            if(count($this->ContratoItemBOList
//        }
        
        return parent::validate();
    }

}
