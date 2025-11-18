<?php

//session_start();
//
//set_time_limit(0);
//
//define("ABS_PATH", $_SESSION["ABS_PATH"]);
//
//require_once ABS_PATH . "/loader.php";

class EmpresaController {
//    private $action;
    private $model;
    private $modelList;

    public function __construct($data) {
//        $this->action = $action;
        $this->model = new EmpresaBO();

        $reflectionClass = new ReflectionClass($this->model);

        $properties = $reflectionClass->getParentClass()->getProperties();

        foreach ($properties as $property) {
            $property->setAccessible(true);
            
            $property->setValue($this->model, $data[$property->getName()]);
        }
    }

//    public function show_ui(){
//        $action = $this->action;
//        
//        require_once ABS_PATH . "/../../../ui/views/classificacao-view.php";
//    }

    public function new_record() {
        $this->show_ui();
    }
    
    public function edit_record() {
        $this->show_ui();
    }    

    public function remove_record() {
        $this->show_ui();
    }

    public function view_record() {
        $this->show_ui();
    }

    public function add_record() {
        $error = ManagerBO::add($this->model);

        $status_code = "200";
        $status_message = $error == null ? "Success" : $error;
        $status_data = $error;

        JSonUtilities::encode($status_code, $status_message, $status_data); 
    }

    public function update_record() {
        
        $store = $_REQUEST['store'];
        $code = $_REQUEST['code'];
        
        $error = ManagerBO::update($this->model, "FILIAL=" . $store . " AND COD_ATIV='" . $code . "'");

        $status_code = "200";
        $status_message = $error == null ? "Success" : $error;
        $status_data = $error;

        JSonUtilities::encode($status_code, $status_message, $status_data); 
    }

    public function delete_record() {
        
        $store = $_REQUEST['store'];
        $code = $_REQUEST['code'];

        $error = ManagerBO::delete($this->model, "FILIAL=" . $store . " AND COD_ATIV='" . $code . "'");

        $status_code = "200";
        $status_message = $error == null ? "Success" : $error;
        $status_data = $error;

        JSonUtilities::encode($status_code, $status_message, $status_data); 
    }

    public function find_record() {
        
        $store = $_REQUEST['store'];
        $code = $_REQUEST['code'];
        
        $this->model = ManagerBO::findByExpression($this->model, "FILIAL=" . $store . " AND COD_ATIV='" . $code . "'");

        $status_code = "200";
        $status_message = is_a($this->model, AtividadeBO::class) ? "Success" : $this->model;
        $status_data = $this->model;

        JSonUtilities::encode($status_code, $status_message, $status_data); 
    }

    public function enum() {
        
        $filter=$_REQUEST['filter'];
        
        $expression = "SELECT * ";
        $expression .= "FROM sys_company ";
        $expression .= "WHERE 1=1 ";
        
        if(!StringUtilities::isEmptyOrNull($filter)){
            $expression .= " AND " . $filter;
        }

        $ret = ManagerDAL::getListBySelect($expression);

        JSonUtilities::encode(is_array($ret) ? "OK" : $ret, $ret);
    }

}