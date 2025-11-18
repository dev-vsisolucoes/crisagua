<?php

class ConhecTransporteBO extends ConhecTransporteModel{
    public function getAutoIncrement($store, $table) {
        return CustomUtilities::getAutoIncrement($store, $table);
    }

    public function validate() {
        return parent::validate();
    }
}