<?php

class UsuarioController implements DBAction {
    private $model;

    public function __construct($data) {
        $this->model = new UsuarioBO();

        $reflectionClass = new ReflectionClass($this->model);

        $properties = $reflectionClass->getParentClass()->getProperties();

        foreach ($properties as $property) {
            $property->setAccessible(true);
            $property->setValue($this->model, $data[$property->getName()]);
        }
    }
    
    public function show_ui() {
        require $_SESSION["ROOT_PATH_ABS"] . '/view/usuario.php';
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

        $ret = ManagerBO::update($this->model, "SYSAQ_ID='" . $_REQUEST['code'] . "'");

        if ($ret != null) {
            ManagerBO::rollBackTransaction();
        } else {
            ManagerBO::commitTransaction();
        }

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
    }

    public function delete() {

        $ret = ManagerBO::delete(UsuarioBO::class, "SYSAQ_ID='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
    }

    public function find() {

        $ret = ManagerBO::findByExpression(UsuarioBO::class, "SYSAQ_ID='" . $_REQUEST['code'] . "'");

//        if ($ret != null) {
//            $ret->parceiroBO = ManagerBO::findByExpression(ParceiroBO::class, "AN_ID='" . $ret->SYSAQ_PARCEIRO_ID . "'");
//        }

        JSonUtilities::encode($ret != null ? "OK" : $ret, $ret);
    }

    public function enum() {

        $filter = $_REQUEST['filter'];
        $order = $_REQUEST['order'];

        $expression = "";
        $expression .= "SELECT * ";
        $expression .= "FROM sysaq ";
        $expression .= "LEFT JOIN tban ON AN_CODIGO = SYSAQ_PARCEIRO_ID ";
        $expression .= "WHERE 1=1 ";

        if (!StringUtilities::isEmptyOrNull($filter)) {
            $expression .= " AND " . $filter;
        }

        if (!StringUtilities::isEmptyOrNull($order)) {
            $expression .= " ORDER BY " . $order;
        }

        $ret = ManagerBO::getListBySelect($expression);

        JSonUtilities::encode(is_array($ret) ? "OK" : $ret, $ret);
    }

    public function autocomplete() {
       $term = $_REQUEST["term"];

        $expression = "SELECT SYSAQ_ID AS VALUE, SYSAQ_NOME AS LABEL ";
        $expression .= "FROM sysaq ";
        $expression .= "WHERE SYSAQ_NOME LIKE '%$term%'";

        $ret = ManagerDAL::getListBySelect($expression);

        JSonUtilities::encode(is_array($ret) ? "OK" : $ret, $ret);
    }
    
    public function show_login() {
        
        $action = "show_login";
        
        require $_SESSION["ROOT_PATH_ABS"] . '/view/login.php';
    }
    
    public function logout() {
        
        $path = $_SESSION["ROOT_PATH_ABS"];
        
        session_destroy();
        
        $action = "show_login";
        
        require_once $path . '/index.php';
    }    

    public function validate() {
//        $xEnv = $_REQUEST["modulo"];
        $env = $_REQUEST["modulos"];

        $valueObjectBase = ManagerBO::findByExpression($this->model, " SYSAQ_NOME='" . $this->model->SYSAQ_NOME . "' AND SYSAQ_SENHA='" . $this->model->SYSAQ_SENHA . "'");

        if ($valueObjectBase == null) {
            $ret = "Usuário ou senha invalidos";

        } else if ($valueObjectBase->SYSAQ_INATIVO === "1") {
            $ret = "Usuário informado está inativo";

//        } else if (strpos($valueObjectBase->SYSAQ_AMBIENTE, $xEnv) === false) {
//            $ret = "Usuário sem permissão para acessar o módulo";

        } else {
            //$_SESSION["STORE"] = $this->model->SYSAQ_FILIAL_COD;
            $_SESSION["STORE"] = 12;
            $_SESSION["ENV"] = $env;
            $_SESSION["USER"] = serialize($valueObjectBase);
            
            $ret = "OK";
        }

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
    }
    
    public function busca_parceiro() {
        $usuarioBO = unserialize($_SESSION["USER"]);
        
        if($usuarioBO->SYSAQ_PARCEIRO_ID != null) {
            $usuarioBO->parceiroBO = ManagerBO::findByExpression(ParceiroBO::class, "AN_CODIGO='" . $usuarioBO->SYSAQ_PARCEIRO_ID . "'");
            
        } else {
            $usuarioBO->parceiroBO = null;
        }
        
        $ret = $usuarioBO;
        
        JSonUtilities::encode($ret != null ? "OK" : $ret, $ret);
    }    
}
