<?php

class DocumentoSubCategController implements DBAction {

    private $model;

    public function __construct($data) {

        $this->model = new DocumentoSubCategBO();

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
        
        $ret = ManagerBO::update($this->model, "QUAAP_ID='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
        
    }

    public function delete() {
        
        $ret = ManagerBO::delete(DocumentoSubCategBO::class, "QUAAP_ID='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($ret == null ? "OK" : $ret);
        
    }

    public function find() {
        
        $ret = ManagerBO::findByExpression(DocumentoSubCategBO::class, "QUAAP_ID='" . $_REQUEST['code'] . "'");
        
        JSonUtilities::encode("OK", $ret);
        
    }

    public function enum() {
        
        $filter=$_REQUEST['filter']; 

        $ret = ManagerBO::getList(DocumentoSubCategBO::class, $filter);
        
        JSonUtilities::encode(is_array($ret) ? "OK" : $ret, $ret);
        
    }
    
}
