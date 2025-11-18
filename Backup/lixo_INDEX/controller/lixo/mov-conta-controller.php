<?php

class MovContaController implements DBAction {

    private $model;

    public function __construct($data) {
        $this->model = new MovContaBO();

        $reflectionClass = new ReflectionClass($this->model);

        $properties = $reflectionClass->getParentClass()->getProperties();

        foreach ($properties as $property) {
            $property->setAccessible(true);

            $property->setValue($this->model, $data[$property->getName()]);
        }
    }
    
    public function add() {
        
        $ret = ManagerBO::add($this->model);

        encode($ret);        
    }
    
    public function update() {
        $ret = ManagerBO::update($this->model, "FIAP_FILIAL=" . $this->model->FIAP_FILIAL . " AND FIAP_CODIGO='" . $this->model->FIAP_CODIGO . "'");

        $status_code = $ret == null ? "200" : "500";
        $status_data = $ret == null ? "OK" : $ret;

        JSonUtilities::encode($status_code, $status_data);        
    }    

    public function delete() {
        $ret = ManagerBO::delete($this->model, "FIAP_FILIAL=" . $this->model->FIAP_FILIAL . " AND FIAP_CODIGO='" . $this->model->FIAP_CODIGO . "'");

        $status_code = $ret == null ? "200" : "500";
        $status_data = $ret == null ? "OK" : $ret;

        JSonUtilities::encode($status_code, $status_data);        
    }
    
    public function find() {
        $ret = ManagerBO::findByExpression($this->model, "FIAP_FILIAL=" . $this->model->FIAP_FILIAL . " AND FIAP_CODIGO='" . $this->model->FIAP_CODIGO . "'");

        $status_code = "200";
        $status_data = $ret;
        
        JSonUtilities::encode($status_code, $status_data);        
    }    

    public function enum() {
        $filter = $_REQUEST['filter'];

        $ret = ManagerBO::getList($this->model, $filter);
        
        $status_code = is_array($ret) ? "200" : "500";
        $status_data = $ret;        

        JSonUtilities::encode($status_code, $status_data);        
    }
    
    private function encode($ret){
        $status_code = $ret == null ? "200" : "500";
        $status_data = $ret == null ? "OK" : $ret;

        JSonUtilities::encode($status_code, $status_data);           
    }
}
