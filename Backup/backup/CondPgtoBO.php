<?php

class CondPgtoBO extends CondPgtoModel {
    public function getAutoIncrement($store, $table) {
        return CustomUtilities::getAutoIncrement($store, $table);
    }  
    
    public function validate() {
        return parent::validate();
    }
}