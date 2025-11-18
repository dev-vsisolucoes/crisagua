<?php

class ConhecTransporteController implements DBAction {

    private $model;

    public function __construct($data) {

        $this->model = new ConhecTransporteBO();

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
        $ret = ManagerBO::update($this->model, "TRAAT_ID='" . $this->model->getTRAAT_ID() . "'");

        encode($ret);
    }

    public function delete() {
        $ret = ManagerBO::delete($this->model, "TRAAT_ID='" . $this->model->getTRAAT_ID() . "'");

        encode($ret);
    }

    public function find() {
        $this->model = ManagerBO::findByExpression($this->model, "TRAAT_ID='" . $this->model->getTRAAT_ID() . "'");

        $status_code = "200";
        $status_data = $this->model;

        JSonUtilities::encode($status_code, $status_data);
    }

    public function enum() {
        $filter=$_REQUEST['filter']; 

        $this->modelList = ManagerBO::getList($this->model, $filter);

        $status_code = "200";
        $status_data = $this->modelList;

        JSonUtilities::encode($status_code, $status_data);
    }

    private function encode($ret){
        $status_code = $ret == null ? "200" : "500";
        $status_data = $ret == null ? "OK" : $ret;

        JSonUtilities::encode($status_code, $status_data);
    }
}

