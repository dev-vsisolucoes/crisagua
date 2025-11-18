<?php

session_start();

set_time_limit(0);

define("ABS_PATH", $_SESSION["ABS_PATH"]);

class FormaPgtoController {
    private $model;
    private $modelList;

    public function __construct($data) {
        $this->model = new FormaPgtoBO();

        $reflectionClass = new ReflectionClass($this->model);

        $properties = $reflectionClass->getParentClass()->getProperties();

        foreach ($properties as $property) {
            $property->setAccessible(true);
            
            $property->setValue($this->model, $data[$property->getName()]);
        }
    }

    public function show_ui(){
        $action = $this->action;
        
        require ABS_PATH . "/view/forma-pgto-view.php";
    }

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
        
        $status_code = "200";
        
        $error = ManagerBO::add($this->model);

        $status_message = $error == null ? "Success" : $error;
        $status_data = $error;

        JSonUtilities::encode($status_code, $status_message, $status_data); 
    }

    public function update_record() {
        
        $status_code = "200";
        
        $store = $_REQUEST['store'];
        $code = $_REQUEST['code'];
        
        $error = ManagerBO::update($this->model, "FIAF_FILIAL=" . $store . " AND FIAF_CODIGO='" . $code . "'");

        $status_message = $error == null ? "Success" : $error;
        $status_data = $error;

        JSonUtilities::encode($status_code, $status_message, $status_data); 
    }

    public function delete_record() {
        
        $status_code = "200";
        
        $store = $_REQUEST['store'];
        $code = $_REQUEST['code'];

        $error = ManagerBO::delete($this->model, "FIAF_FILIAL=" . $store . " AND FIAF_CODIGO='" . $code . "'");

        $status_message = $error == null ? "Success" : $error;
        $status_data = $error;

        JSonUtilities::encode($status_code, $status_message, $status_data); 
    }

    public function find_record() {
        
        $status_code = "200";
        
        $store = $_REQUEST['store'];
        $code = $_REQUEST['code'];
        
        $this->model = ManagerBO::findByExpression($this->model, "FIAF_FILIAL=" . $store . " AND FIAF_CODIGO='" . $code . "'");

        $status_message = is_a($this->model, FormaPgtoBO::class) ? "Success" : $this->model;
        $status_data = $this->model;

        JSonUtilities::encode($status_code, $status_message, $status_data); 
    }

    public function enum() {
        
        $status_code = "200";
        
        $filter=$_REQUEST['filter'];
        
        $this->modelList = ManagerBO::getList($this->model, $filter);

        $status_message = "Success";
        $status_data = $this->modelList;

        JSonUtilities::encode($status_code, $status_message, $status_data); 
    }
}