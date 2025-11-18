<?php

class FormaPgtoController implements DBAction {

    private $model;

    public function __construct($data) {
        $this->model = new FormaPgtoBO();

        $reflectionClass = new ReflectionClass($this->model);

        $properties = $reflectionClass->getParentClass()->getProperties();

        foreach ($properties as $property) {
            $property->setAccessible(true);
            $property->setValue($this->model, $data[$property->getName()]);
        }
    }
    
    public function show_ui() {
        require $_SESSION["ROOT_PATH_ABS"] . '/view/forma-pgto.php';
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
        $ret = ManagerBO::add($this->model);

        JSonUtilities::encode($ret == null ? "OK" : $ret);
    }

    public function update() {
        $ret = ManagerBO::update($this->model, "FIAF_CODIGO='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($ret == null ? "OK" : $ret);
    }

    public function delete() {
        $ret = ManagerBO::delete(FormaPgtoBO::class, "FIAF_CODIGO='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($ret == null ? "OK" : $ret);
    }

    public function find() {
        $ret = ManagerBO::findByExpression(FormaPgtoBO::class, "FIAF_CODIGO='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($ret != null ? "OK" : $ret, $ret);
    }

    public function enum() {
        
        $filter = $_REQUEST['filter'];
        $order = $_REQUEST['order'];
        
        $expression = "";
        $expression .= "SELECT * ";
        $expression .= "FROM fiaf ";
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

        $expression = "SELECT FIAF_CODIGO AS VALUE, FIAF_DESCRICAO AS LABEL ";
        $expression .= "FROM fiaf ";
        $expression .= "WHERE FIAF_DESCRICAO LIKE '%$term%'";

        $ret = ManagerDAL::getListBySelect($expression);

        JSonUtilities::encode(is_array($ret) ? "OK" : $ret, $ret);
    }

    public function sync() {
        //
        //
        //
        ManagerDAL::execute("DELETE FROM fiaf");

//        define("OMIE_APP_KEY", CustomUtilities::getParameterValue("PARAM_0001"));
//        define("OMIE_APP_SECRET", CustomUtilities::getParameterValue("PARAM_0002"));
        
        $_SESSION["OMIE_APP_KEY"] = CustomUtilities::getParameterValue("PARAM_0001");
        $_SESSION["OMIE_APP_SECRET"] = CustomUtilities::getParameterValue("PARAM_0002");

        $pagina = 1;

        $contaCorrenteCadastroSoapClient = new ContaCorrenteCadastroSoapClient();

        $fin_conta_corrente_listar_request = new fin_conta_corrente_listar_request();
        $fin_conta_corrente_listar_request->pagina = $pagina;

        $fin_conta_corrente_listar_response = $contaCorrenteCadastroSoapClient->ListarContasCorrentes($fin_conta_corrente_listar_request);

        $paginas = $fin_conta_corrente_listar_response->total_de_paginas;

        do {

            $cadastros = $fin_conta_corrente_listar_response->ListarContasCorrentes;

            foreach ($cadastros as $cadastro) {
                $formaPgtoBO = new FormaPgtoBO();

                $formaPgtoBO->FIAF_FILIAL = $_SESSION["STORE"];
                $formaPgtoBO->FIAF_CODIGO = $cadastro->nCodCC;
                $formaPgtoBO->FIAF_DESCRICAO = $cadastro->descricao;
                $formaPgtoBO->FIAF_INATIVO = 1;

                $ret = ManagerBO::add($formaPgtoBO);

                if ($ret != null) {
                    break;
                }
            }

            if ($ret != null) {
                break;
            }
                
            $pagina++;

            if ($pagina > $paginas) {
                break;
            }

            $fin_conta_corrente_listar_request->pagina = $pagina;

            $fin_conta_corrente_listar_response = $contaCorrenteCadastroSoapClient->ListarParcelas($fin_conta_corrente_listar_request);
            
        } while (true);

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
    }

}
