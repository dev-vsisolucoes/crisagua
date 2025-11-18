<?php

class DocumentoTipoController implements DBAction {

    private $model;

    public function __construct($data) {

        $this->model = new DocumentoTipoBO();

        $reflectionClass = new ReflectionClass($this->model);

        $properties = $reflectionClass->getParentClass()->getProperties();

        foreach ($properties as $property) {
            $property->setAccessible(true);
            $property->setValue($this->model, $data[$property->getName()]);
        }
    }

    public function add() {
        
        ManagerBO::beginTransaction();
        
        $ret = ManagerBO::add($this->model);
        
        if ($ret == null) {
            
        }

        if ($ret != null) {
            ManagerBO::rollBackTransaction();
        } else {
            ManagerBO::commitTransaction();
        }
        
        JSonUtilities::encode($ret == null ? "OK" : $ret);
    }

    public function update() {
        $ret = ManagerBO::update($this->model, "QUAAN_ID='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($ret == null ? "OK" : $ret);
    }

    public function delete() {
        $ret = ManagerBO::delete(DocumentoTipoBO::class, "QUAAN_ID='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($ret == null ? "OK" : $ret);
    }

    public function find() {
        
        $model = ManagerBO::findByExpression(DocumentoTipoBO::class, "QUAAN_ID='" . $_REQUEST['code'] . "'");
        
        JSonUtilities::encode("OK", $model);
    }

    public function enum() {
        $filter=$_REQUEST['filter']; 

        $modelList = ManagerBO::getList(DocumentoTipoBO::class, $filter);

        JSonUtilities::encode("OK", $modelList);
    }

    public function autocomplete() {

        $term = $_REQUEST["term"];

        $expression = "SELECT QUAAN_ID AS VALUE, QUAAN_DESCRICAO AS LABEL FROM quaan ";
        $expression .= "WHERE QUAAN_DESCRICAO LIKE '%$term%'";

        $modelList = ManagerDAL::getListBySelect($expression);

        JSonUtilities::encode("200", $modelList);
        
    }
    
}
