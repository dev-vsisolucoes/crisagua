<?php

session_start();

set_time_limit(0);

class TipoContaController {

    private $model;
    private $modelList;

    public function __construct($data) {

        $this->model = new TipoContaBO();

        $reflectionClass = new ReflectionClass($this->model);

        $properties = $reflectionClass->getParentClass()->getProperties();

        foreach ($properties as $property) {
            $property->setAccessible(true);
            $property->setValue($this->model, $data[$property->getName()]);
        }
    }

    public function add_record() {
        $error = ManagerBO::add($this->model);

        $status_code = "200";
        $status_message = $error == null ? "Success" : $error;
        $status_data = $error;

        JSonUtilities::encode($status_code, $status_message, $status_data);
    }

    public function update_record() {
        $error = ManagerBO::update($this->model, "FIAH_FILIAL=" . $this->model->getFIAH_FILIAL() . " AND FIAH_CODIGO='" . $this->model->getFIAH_CODIGO() . "'");

        $status_code = "200";
        $status_message = $error == null ? "Success" : $error;
        $status_data = $error;

        JSonUtilities::encode($status_code, $status_message, $status_data);
    }

    public function delete_record() {
        $error = ManagerBO::delete($this->model, "FIAH_FILIAL=" . $this->model->getFIAH_FILIAL() . " AND FIAH_CODIGO='" . $this->model->getFIAH_CODIGO() . "'");

        $status_code = "200";
        $status_message = $error == null ? "Success" : $error;
        $status_data = $error;

        JSonUtilities::encode($status_code, $status_message, $status_data);
    }

    public function find_record() {
        $this->model = ManagerBO::findByExpression($this->model, "FIAH_FILIAL=" . $this->model->getFIAH_FILIAL() . " AND FIAH_CODIGO='" . $this->model->getFIAH_CODIGO() . "'");

        $status_code = "200";
        $status_message = "Success";
        $status_data = $this->model;

        JSonUtilities::encode($status_code, $status_message, $status_data);
    }

    public function enum() {
        $filter=$_REQUEST['filter']; 

        $this->modelList = ManagerBO::getList($this->model, $filter);

        $status_code = "200";
        $status_message = "Success";
        $status_data = $this->modelList;

        JSonUtilities::encode($status_code, $status_message, $status_data);
    }

}
