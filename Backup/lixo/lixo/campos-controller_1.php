<?php

//session_start();

//set_time_limit(0);

//define("ABS_PATH", $_SESSION["ABS_PATH"]);

//require_once ABS_PATH . "/loader.php";

class CamposController {
//    private $action;
    private $model;
    private $modelList;
    
    public function __construct($data) {
//        $this->action = $action;
        $this->model = new CamposBO();
        
        $reflectionClass = new ReflectionClass($this->model);
        
        $properties = $reflectionClass->getParentClass()->getProperties();
        
        foreach ($properties as $property) {
            $property->setAccessible(true);
            
            $property->setValue($this->model, $data[$property->getName()]);
        }
    }
    
    public function show_ui(){
        $action = $this->action;
        
        require_once ABS_PATH . "/views/campos-view.php";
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
        $error = ManagerBO::add($this->model);
        
        $status_code = "200";
        $status_message = $error == null ? "Success" : $error;
        $status_data = $error;

        JSonUtilities::encode($status_code, $status_message, $status_data);  
    }     
    
    public function update_record() {
        $error = ManagerBO::update($this->model, "LTAD_COD_FILIAL=" . $this->model->getLTAD_COD_FILIAL() . " AND LTAD_CODIGO=" . $this->model->getLTAD_CODIGO() . "");
        
        $status_code = "200";
        $status_message = $error == null ? "Success" : $error;
        $status_data = $error;

        JSonUtilities::encode($status_code, $status_message, $status_data);  
    }     

    public function delete_record() {        
        $error = ManagerBO::delete($this->model, "LTAD_COD_FILIAL=" . $this->model->getLTAD_COD_FILIAL() . " AND LTAD_CODIGO=" . $this->model->getLTAD_CODIGO() . "");
        
        $status_code = "200";
        $status_message = $error == null ? "Success" : $error;
        $status_data = $error;

        JSonUtilities::encode($status_code, $status_message, $status_data);   
    }     

    public function find_record() {
        $this->model = ManagerBO::findByExpression($this->model, "LTAD_COD_FILIAL=" . $this->model->getLTAD_COD_FILIAL() . " AND LTAD_CODIGO=" . $this->model->getLTAD_CODIGO() . "");
        
        $status_code = "200";
        $status_message = is_a($this->model, CamposBO) ? "Success" : $this->model;
        $status_data = $this->model;
        
        JSonUtilities::encode($status_code, $status_message, $status_data);   
    }

    public function get_list() {
        $this->modelList = ManagerBO::getList($this->model, null);
        
        $status_code = "200";
        $status_message = "Success";
        $status_data = $this->modelList;

        JSonUtilities::encode($status_code, $status_message, $status_data);    
    }   
    
}