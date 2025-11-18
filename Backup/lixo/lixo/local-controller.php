<?php

class LocalController implements DBAction {

    private $model;

    public function __construct($data) {

        $this->model = new LocalBO();

        $reflectionClass = new ReflectionClass($this->model);

        $properties = $reflectionClass->getParentClass()->getProperties();

        foreach ($properties as $property) {
            $property->setAccessible(true);
            $property->setValue($this->model, $data[$property->getName()]);
        }
        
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
        
        $ret = ManagerBO::update($this->model, "AZ_ID='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
        
    }

    public function delete() {
        
        $ret = ManagerBO::delete(LocalBO::class, "AZ_ID='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
        
    }

    public function find() {
        
        $ret = ManagerBO::findByExpression(LocalBO::class, "AZ_ID='" . $_REQUEST['code'] . "'");
        
        JSonUtilities::encode($ret != null ? "OK" : $ret, $ret);
        
    }

    public function enum() {
        
        $filter=$_REQUEST['filter']; 
        
        $expression = "";
        $expression .= "SELECT * ";
        $expression .= "FROM tbaz ";
        $expression .= "WHERE 1=1 " . (StringUtilities::isEmptyOrNull($filter) ? "" : " AND " . $filter);        

        $ret = ManagerBO::getListBySelect($expression);
        
        JSonUtilities::encode(is_array($ret) ? "OK" : $ret, $ret);
        
    }
    
    public function autocomplete() {

        $term = $_REQUEST["term"];

        $expression = "SELECT AZ_CODIGO AS VALUE, AZ_DESCRICAO AS LABEL ";
        $expression .= "FROM tbaz ";
        $expression .= "WHERE AZ_DESCRICAO LIKE '%$term%'";

        $ret = ManagerDAL::getListBySelect($expression);

        JSonUtilities::encode(is_array($ret) ? "OK" : $ret, $ret);
        
    }      
    
}
