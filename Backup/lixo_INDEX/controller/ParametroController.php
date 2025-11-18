<?php

class ParametroController implements DBAction {
    private $model;

    public function __construct($data) {
        $this->model = new ParametroBO();

        $reflectionClass = new ReflectionClass($this->model);

        $properties = $reflectionClass->getParentClass()->getProperties();

        foreach ($properties as $property) {
            $property->setAccessible(true);
            $property->setValue($this->model, $data[$property->getName()]);
        }
    }
    
    public function show_ui() {
        require $_SESSION["ROOT_PATH_ABS"] . '/view/parametro.php';
    }
    
    public function create() {
        $action = "create";
        $this->show_ui();
    }

    public function edit() {
        $action = "edit";
        $this->show_ui();
    }

    public function remove() {
        $action = "remove";
        $this->show_ui();
    }

    public function view() {
        $action = "view";
        $this->show_ui();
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
        
        $ret = ManagerBO::update($this->model, "SYSAH_ID='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
    }

    public function delete() {
        
        $ret = ManagerBO::delete(ParametroBO::class, "SYSAH_ID='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
    }

    public function find() {
        
        $ret = ManagerBO::findByExpression(ParametroBO::class, "SYSAH_ID='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($ret != null ? "OK" : $ret, $ret);
    }

    public function enum() {
        
        $filter=$_REQUEST['filter']; 
        
        $expression = "SELECT * ";
        $expression .= "FROM sysah ";
        $expression .= "WHERE 1=1 " . (StringUtilities::isEmptyOrNull($filter) ? "" : " AND " . $filter);
        
        $ret = ManagerBO::getListBySelect($expression);

        JSonUtilities::encode(is_array($ret) ? "OK" : $ret, $ret);
    }
    
    public function autocomplete() {

        $term = $_REQUEST["term"];

        $expression = "SELECT SYSAH_ID AS VALUE, SYSAH_NOME AS LABEL ";
        $expression .= "FROM sysah ";
        $expression .= "WHERE SYSAH_NOME LIKE '%$term%'";

        $ret = ManagerDAL::getListBySelect($expression);

        JSonUtilities::encode(is_array($ret) ? "OK" : $ret, $ret);
    }    

}
