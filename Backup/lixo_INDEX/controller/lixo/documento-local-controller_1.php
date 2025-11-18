<?php

class DocumentoLocalController implements DBAction {

    private $model;

    public function __construct($data) {

        $this->model = new DocumentoLocalBO();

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
        
        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
        
    }

    public function update() {
        
        $ret = ManagerBO::update($this->model, "QUAAM_ID='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
        
    }

    public function delete() {
        
        $ret = ManagerBO::delete(DocumentoLocalBO::class, "QUAAM_ID='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
        
    }

    public function find() {
        
        $ret = ManagerBO::findByExpression(DocumentoLocalBO::class, "QUAAM_ID='" . $_REQUEST['code'] . "'");
        
        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
        
    }

    public function enum() {
        
        $filter=$_REQUEST['filter']; 

        $ret = ManagerBO::getList(DocumentoLocalBO::class, $filter);
        
        JSonUtilities::encode(is_array($ret) ? "OK" : $ret, $ret);
        
    }
    
    public function autocomplete() {

        $term = $_REQUEST["term"];

        $expression = "SELECT QUAAM_ID AS VALUE, QUAAM_DESCRICAO AS LABEL FROM quaam ";
        $expression .= "WHERE QUAAM_DESCRICAO LIKE '%$term%'";

        $modelList = ManagerDAL::getListBySelect($expression);

        JSonUtilities::encode("200", $modelList);
        
    }      
    
}
