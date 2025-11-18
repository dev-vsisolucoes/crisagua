<?php

class EmpresaController implements DBAction {

    private $model;

    public function __construct($data) {
        $this->model = new EmpresaBO();

        $reflectionClass = new ReflectionClass($this->model);

        $properties = $reflectionClass->getParentClass()->getProperties();

        foreach ($properties as $property) {
            $property->setAccessible(true);
            $property->setValue($this->model, $data[$property->getName()]);
        }
    }
    
    public function show_ui() {
        require $_SESSION["ROOT_PATH_ABS"] . '/view/empresa.php';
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

        if ($ret != null) {
            ManagerBO::rollBackTransaction();
        } else {
            ManagerBO::commitTransaction();
        }
        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
    }

    public function update() {
        ManagerBO::beginTransaction();

        $ret = ManagerBO::update($this->model, "SYSAA_ID='" . $_REQUEST["code"] . "'");

        if ($ret != null) {
            ManagerBO::rollBackTransaction();
        } else {
            ManagerBO::commitTransaction();
        }

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
    }    
    
    public function delete() {
        $ret = ManagerBO::delete(EmpresaBO::class, "SYSAA_ID='" . $_REQUEST["code"] . "'");

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
    }    

    public function find() {
        $ret = ManagerBO::findByExpression(EmpresaBO::class, "SYSAA_ID='" . $_REQUEST["code"] . "'");

        JSonUtilities::encode($ret != null ? "OK" : $ret, $ret);
    }

    public function enum() {
        $filter = $_REQUEST['filter'];
        $order = $_REQUEST['$order'];

        $expression = "";
        $expression .= "SELECT * ";
        $expression .= "FROM sysaa ";
        $expression .= "WHERE 1=1 ";

        if (!StringUtilities::isEmptyOrNull($filter)) {
            $expression .= " AND " . $filter;
        }

        if (!StringUtilities::isEmptyOrNull($order)) {
            $expression .= $order;
        }

        $ret = ManagerBO::getListBySelect($expression);

        JSonUtilities::encode(is_array($ret) ? "OK" : $ret, $ret);
    }
    
    public function autocomplete() {

        $term = $_REQUEST["term"];

        $expression = "SELECT SYSAA_ID, SYSAA_APELIDO ";
        $expression .= "FROM sysaa ";
        $expression .= "WHERE SYSAA_APELIDO LIKE '%$term%'";

        $modelList = ManagerDAL::getListBySelect($expression);

        JSonUtilities::encode("OK", $modelList);
    }
}
