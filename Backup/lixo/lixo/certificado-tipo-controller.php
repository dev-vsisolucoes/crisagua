<?php

class CertificadoTipoController implements DBAction {

    private $model;

    public function __construct($data) {
        $this->model = new CertificadoTipoBO();

        $reflectionClass = new ReflectionClass($this->model);

        $properties = $reflectionClass->getParentClass()->getProperties();

        foreach ($properties as $property) {
            $property->setAccessible(true);

            $property->setValue($this->model, $data[$property->getName()]);
        }
    }

    public function add() {
        $error = ManagerBO::add($this->model);

        $status_code = "200";
        //$status_message = $error == null ? "Success" : $error;
        $status_data = $error == null ? "Success" : $error;

        JSonUtilities::encode($status_code, $status_data);
    }

    public function update() {
        $error = ManagerBO::update($this->model, "FIAI_FILIAL=" . $this->model->getFIAI_FILIAL() . " AND FIAI_CODIGO='" . $this->model->getFIAI_CODIGO() . "'");

        $status_code = "200";
        //$status_message = $error == null ? "Success" : $error;
        $status_data = $error == null ? "Success" : $error;

        JSonUtilities::encode($status_code, $status_data);
    }

    public function delete() {
        $error = ManagerBO::delete($this->model, "FIAI_FILIAL=" . $this->model->getFIAI_FILIAL() . " AND FIAI_CODIGO='" . $this->model->getFIAI_CODIGO() . "'");

        $status_code = "200";
        //$status_message = $error == null ? "Success" : $error;
        $status_data = $error == null ? "Success" : $error;

        JSonUtilities::encode($status_code, $status_data);
    }

    public function find() {
        $this->model = ManagerBO::findByExpression($this->model, "FIAI_FILIAL=" . $this->model->getFIAI_FILIAL() . " AND FIAI_CODIGO='" . $this->model->getFIAI_CODIGO() . "'");

        $status_code = "200";
        $status_data = $this->model;

        JSonUtilities::encode($status_code, $status_data);
    }

    public function enum() {
        $filter = $_REQUEST['filter'];

        $modelList = ManagerBO::getList($this->model, $filter);

        $status_code = "200";
        $status_data = $modelList;

        JSonUtilities::encode($status_code, $status_data);
    }

}
