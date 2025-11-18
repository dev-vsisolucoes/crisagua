<?php

class CondPgtoController implements DBAction {

    private $model;

    public function __construct($data) {
        $this->model = new CondPgtoBO();

        $reflectionClass = new ReflectionClass($this->model);

        $properties = $reflectionClass->getParentClass()->getProperties();

        foreach ($properties as $property) {
            $property->setAccessible(true);
            $property->setValue($this->model, $data[$property->getName()]);
        }
    }
    
    public function show_ui() {
        require $_SESSION["ROOT_PATH_ABS"] . '/view/cond-pgto.php';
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

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
    }

    public function update() {
        $ret = ManagerBO::update($this->model, "AB_ID='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
    }

    public function delete() {
        $ret = ManagerBO::delete(CondPgtoBO::class, "AB_ID='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
    }

    public function find() {
        $ret = ManagerBO::findByExpression(CondPgtoBO::class, "AB_ID='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($ret != null ? "OK" : $ret, $ret);
    }

    public function enum() {
        
        $filter = $_REQUEST['filter'];
        $order = $_REQUEST['order'];
        
        $expression = "";
        $expression .= "SELECT * ";
        $expression .= "FROM tbab ";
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

        $expression = "SELECT AB_ID AS VALUE, AB_DES_CON_PAG AS LABEL ";
        $expression .= "FROM tbab ";
        $expression .= "WHERE AB_DES_CON_PAG LIKE '%$term%'";

        $ret = ManagerDAL::getListBySelect($expression);

        JSonUtilities::encode(is_array($ret) ? "OK" : $ret, $ret);
    }

    public function sync() {
        //
        //
        //
        ManagerDAL::execute("DELETE FROM tbab");

//        define("OMIE_APP_KEY", CustomUtilities::getParameterValue("PARAM_0001"));
//        define("OMIE_APP_SECRET", CustomUtilities::getParameterValue("PARAM_0002"));
        
        $_SESSION["OMIE_APP_KEY"] = CustomUtilities::getParameterValue("PARAM_0001");
        $_SESSION["OMIE_APP_SECRET"] = CustomUtilities::getParameterValue("PARAM_0002");

        $pagina = 1;

        $parcelasSoapClient = new ParcelasSoapClient();

        $parcelaListarRequest = new parcelaListarRequest();
        $parcelaListarRequest->pagina = $pagina;

        $parcelaListarResponse = $parcelasSoapClient->ListarParcelas($parcelaListarRequest);

        $paginas = $parcelaListarResponse->total_de_paginas;

        do {

            $cadastros = $parcelaListarResponse->cadastros;

            foreach ($cadastros as $cadastro) {
                $condicaoPagamentoBO = new CondPgtoBO();

                $condicaoPagamentoBO->AB_ID = null;
                $condicaoPagamentoBO->AB_FILIAL = $_SESSION["STORE"];
                $condicaoPagamentoBO->AB_COD_CON_PAG = $cadastro->nCodigo;
                $condicaoPagamentoBO->AB_DES_CON_PAG = $cadastro->cDescricao;
                $condicaoPagamentoBO->AB_FLO_1 = 1;

                $ret = ManagerBO::add($condicaoPagamentoBO);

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

            $parcelaListarRequest->pagina = $pagina;

            $parcelaListarResponse = $parcelasSoapClient->ListarParcelas($parcelaListarRequest);
            
        } while (true);

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
    }
    
    public function buscaParcelas() {
        
//        $cliente = $_REQUEST["AB_COD_CON_PAG"];
        
        $ret = ManagerBO::findByExpression(CondPgtoBO::class, "AB_COD_CON_PAG='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($ret != null ? "OK" : $ret, $ret);
    }

}
