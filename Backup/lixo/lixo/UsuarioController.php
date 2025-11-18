<?php

//session_start();
//
//set_time_limit(0);
//
//define("ABS_PATH", $_SESSION["ABS_PATH"]);
//
//require_once ABS_PATH . "/loader.php";

class UsuarioController {
    private $action;
    private $model;
//    private $modelList;
    
    public function __construct($data) {
        $this->action=$action;
        $this->model = new UsuarioBO();
        
        $reflectionClass = new ReflectionClass($this->model);
        
        $properties = $reflectionClass->getParentClass()->getProperties();
        
        foreach ($properties as $property) {
            $property->setAccessible(true);
            $property->setValue($this->model, $data[$property->getName()]);
        }
    }

    public function show_ui() {
        $action = $this->action;
        require ABS_PATH . '/views/login-view.php';
    }
    
    public function show_main() {
        $action = $this->action;
        require ABS_PATH . '/views/main-view.php';
    } 
    
    public function enum() {
        
        $filter=$_REQUEST['filter'];
        
        $this->modelList = ManagerBO::getList($this->model, $filter);

        $status_code = "200";
        $status_message = "Success";
        $status_data = $this->modelList;

        JSonUtilities::encode($status_code, $status_message, $status_data); 
    }    
    
    public function validate(){ 
        
        $status_code = "200";
        $status_message = "Success";

        //$valueObjectBase = ManagerBO::findByExpression($this->model, "SYAG_COD_FILIAL=" . $this->model->Store . " AND SYAG_LOGIN='" . $this->model->UserName . "' AND SYAG_SENHA='" . md5($this->model->PassWord) . "'");
        $valueObjectBase = ManagerBO::findByExpression($this->model, "Store=" . $this->model->Store . " AND UserName='" . $this->model->UserName . "' AND PassWord='" . $this->model->PassWord . "'");

        if ($valueObjectBase == null) {
            $status_message = "Usuário ou senha invalidos";

        }else if ($valueObjectBase->Inactive === "1") {
            
            $status_message = "Usuário informado está inativo";
            
        } else{
            
            $_SESSION["STORE"] = $this->model->Store;
            $_SESSION["USER"] = serialize($valueObjectBase);

            //$status_data = $valueObjectBase;
            //$status_data = $_SESSION["ROOT_PATH"] . "view/main-view.php?store=" . $this->model->Store;
            //$status_data = $_SESSION["ROOT_PATH"] . "/view/main-view.php?store=" . $this->model->Store;
            $status_data = $_SESSION["ROOT_PATH"] . "/view/main-view.php";
        }

        JSonUtilities::encode($status_code, $status_message, $status_data);        
    }
}