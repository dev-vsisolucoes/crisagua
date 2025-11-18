<?php

class ContratoItemLeituraController implements DBAction {

    private $model;

    public function __construct($data) {

        $this->model = new ContratoItemLeituraBO();

        $reflectionClass = new ReflectionClass($this->model);

        $properties = $reflectionClass->getParentClass()->getProperties();

        foreach ($properties as $property) {
            $property->setAccessible(true);
            $property->setValue($this->model, $data[$property->getName()]);
        }
    }

    public function add() {
        
        ManagerBO::beginTransaction();
        
        $error = ManagerBO::add($this->model);
        
        if ($error != null) {
            ManagerBO::rollBackTransaction();
        } else {
            ManagerBO::commitTransaction();
        }
        
        JSonUtilities::encode($error == null ? "OK" : $error);
    }

    public function update() {
        $error = ManagerBO::update($this->model, "CTRAH_ID='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($error == null ? "OK" : $error);
    }

    public function delete() {
        $error = ManagerBO::delete(ContratoItemLeituraBO::class, "CTRAH_ID='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($error == null ? "OK" : $error);
    }

    public function find() {
        
        $this->model = ManagerBO::findByExpression(ContratoItemLeituraBO::class, "CTRAH_ID='" . $_REQUEST['code'] . "'");
        
        JSonUtilities::encode("OK", $this->model);
    }

    public function enum() {
        
        $filter=$_REQUEST['filter']; 
        
        $expression = "SELECT CTRAH_ID, CTRAF_NUMERO, CTRAF_CLIENTE, CTRAG_PRODUTO_ID, CTRAH_DATA_LEITURA, CTRAH_MES_REF, CTRAH_LEITURA_ANTERIOR, CTRAH_LEITURA_ATUAL, CTRAH_COPIAS_UTILIZADAS ";
        $expression .= "FROM ctrah ";
        $expression .= "INNER JOIN ctrag ON CTRAG_ID=CTRAH_CONTRATO_ITEM_ID ";
        $expression .= "INNER JOIN ctraf ON CTRAF_ID=CTRAG_CONTRATO_ID ";
        $expression .= "";

        $this->modelList = ManagerBO::getListBySelect($expression);

        JSonUtilities::encode("OK", $this->modelList);
        
    }
    
}
