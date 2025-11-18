<?php

class ProdutoController implements DBAction {

    private $model;

    public function __construct($data) {

        $this->model = new ProdutoBO();

        $reflectionClass = new ReflectionClass($this->model);

        $properties = $reflectionClass->getParentClass()->getProperties();

        foreach ($properties as $property) {
            $property->setAccessible(true);
            $property->setValue($this->model, $data[$property->getName()]);
        }
    }

    public function show_ui() {
        require $_SESSION["ROOT_PATH_ABS"] . '/view/produto.php';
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
        
        $produtoBO = ManagerBO::findByExpression(ProdutoBO::class, "ESAO_ID='" . $_REQUEST['code'] . "'");
        $produtoBO->ESAO_ALI_IPI = NumberUtilities::parseFloat(str_replace( ".", ",", $this->model->ESAO_ALI_IPI));
        $produtoBO->ESAO_ALI_ST = NumberUtilities::parseFloat(str_replace( ".", ",", $this->model->ESAO_ALI_ST));
        
        //$ret = ManagerBO::update($this->model, "ESAO_ID='" . $_REQUEST['code'] . "'");
        $ret = ManagerBO::update($produtoBO, "ESAO_ID='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
    }

    public function delete() {
        $ret = ManagerBO::delete(ProdutoBO::class, "ESAO_ID='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
    }

    public function find() {
        $ret = ManagerBO::findByExpression(ProdutoBO::class, "ESAO_ID='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($ret != null ? "OK" : $ret, $ret);
    }

    public function enum() {
        
        $filter = $_REQUEST['filter'];
        $order = $_REQUEST['order'];
        
        $expression = "";
        $expression .= "SELECT * ";
        $expression .= "FROM esao ";
        //$expression .= "WHERE ESAO_FILIAL=" . $_SESSION["STORE"] . (StringUtilities::isEmptyOrNull($filter) ? "" : " AND " . $filter);
        $expression .= "WHERE 1=1 ";
        
        if (!StringUtilities::isEmptyOrNull($filter)) {
            $expression .= " AND " . $filter;
        }

        if (!StringUtilities::isEmptyOrNull($order)) {
            $expression .= " ORDER BY " . $order;
        }

        $ret = ManagerBO::getListBySelect($expression);

        JSonUtilities::encode(is_array($ret) ? "OK" : $ret, $ret);
//        
//        $filter = $_REQUEST['filter'];
//
//        $expression = "";
//        $expression .= "SELECT * ";
//        $expression .= "FROM esao ";
//        $expression .= "WHERE 1=1 " . (StringUtilities::isEmptyOrNull($filter) ? "" : " AND " . $filter);
//
//        $ret = ManagerBO::getListBySelect($expression);
//
//        JSonUtilities::encode(is_array($ret) ? "OK" : $ret, $ret);
    }
    
//    public function autocompleteProdutoTabelaPreco() {
//        
//        $term = $_REQUEST["term"];
//
//        $expression = "";
//        $expression .= "SELECT ESAO_ID AS VALUE, CONCAT(ESAO_FAMILIA, ' - ', ESAO_NUM_PROD, ' - ' , ESAO_DESCRICAO) AS LABEL ";
//        $expression .= "FROM venag ";
//        $expression .= "INNER JOIN esao ON ESAO_COD_PRO=VENAG_PRODUTO_ID ";
//        $expression .= "WHERE CONCAT(ESAO_FAMILIA, ' - ', ESAO_NUM_PROD, ' - ' , ESAO_DESCRICAO) LIKE '%$term%'";
//
//        $ret = ManagerBO::getListBySelect($expression);
//
//        JSonUtilities::encode(is_array($ret) ? "OK" : $ret, $ret);
//    }       
    
     public function atualizaSt() {

        $produtoBO = ManagerBO::findByExpression(ProdutoBO::class, "ESAO_ID='" . $_REQUEST["ESAO_ID"] . "'");

        $produtoBO->ESAO_ALI_ST = $_REQUEST["ESAO_ALI_ST"];

        $ret = ManagerBO::update($produtoBO, "ESAO_ID='" . $_REQUEST["ESAO_ID"] . "'");

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
    }

    public function atualizaIpi() {

        $produtoBO = ManagerBO::findByExpression(ProdutoBO::class, "ESAO_ID='" . $_REQUEST["ESAO_ID"] . "'");

        $produtoBO->ESAO_ALI_IPI = $_REQUEST["ESAO_ALI_IPI"];

        $ret = ManagerBO::update($produtoBO, "ESAO_ID='" . $_REQUEST["ESAO_ID"] . "'");

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
    }

    public function autocomplete() {

        $term = $_REQUEST["term"];

        $expression = "SELECT ESAO_COD_PRO AS VALUE, CONCAT(ESAO_FAMILIA, ' - ', ESAO_NUM_PROD, ' - ' , ESAO_DESCRICAO) AS LABEL ";
        $expression .= "FROM esao ";
        $expression .= "WHERE CONCAT(ESAO_FAMILIA, ' - ', ESAO_NUM_PROD, ' - ' , ESAO_DESCRICAO) LIKE '%$term%'";

        $ret = ManagerDAL::getListBySelect($expression);

        JSonUtilities::encode(is_array($ret) ? "OK" : $ret, $ret);
    }

    public function sync() {
        //
        //
        //
        ManagerDAL::execute("DELETE FROM esao");

        //
        //
        //
//        define("OMIE_APP_KEY", CustomUtilities::getParameterValue("PARAM_0001"));
//        define("OMIE_APP_SECRET", CustomUtilities::getParameterValue("PARAM_0002"));
        
        $_SESSION["OMIE_APP_KEY"] = CustomUtilities::getParameterValue("PARAM_0001");
        $_SESSION["OMIE_APP_SECRET"] = CustomUtilities::getParameterValue("PARAM_0002");

        $pagina = 1;

        $produtosCadastroSoapClient = new ProdutosCadastroSoapClient();

        $produto_servico_list_request = new produto_servico_list_request();
        $produto_servico_list_request->pagina = $pagina;
        $produto_servico_list_request->registros_por_pagina = 50;
        $produto_servico_list_request->apenas_importado_api = "N";
        $produto_servico_list_request->filtrar_apenas_omiepdv = "N";

        $produto_servico_listfull_response = $produtosCadastroSoapClient->ListarProdutos($produto_servico_list_request);

        $paginas = $produto_servico_listfull_response->total_de_paginas;

        do {

            $produto_servico_cadastro = $produto_servico_listfull_response->produto_servico_cadastro;

            foreach ($produto_servico_cadastro as $produto) {

                if ($produto->descricao_familia != "LIMPEZA PESADA" &&
                        $produto->descricao_familia != "LIQUIDOS" &&
                        $produto->descricao_familia != "PO QUIMICOS" &&
                        $produto->descricao_familia != "REAGENTES" &&
                        $produto->descricao_familia != "CLOROS" &&
                        $produto->descricao_familia != "ACESSORIOS") {
                    continue;
                }

                //
                //
                //
                $image = null;
                $imagens = $produto->imagens;
                if (count($imagens) > 0) {
                    $image = $imagens[0]->url_imagem;
                }

                //
                //
                //
                $model = ManagerDAL::find(new ProdutoBO(), "ESAO_COD_PRO='" . $produto->codigo_produto . "'");

                if ($model == null) {
                    $model = new ProdutoBO();

                    $model->ESAO_FILIAL = $_SESSION["store"];
                    $model->ESAO_ID = null;
                    $model->ESAO_TIP_PRO = "PR";
                    $model->ESAO_COD_PRO = $produto->codigo_produto;

                    $model->ESAO_NUM_PROD = $produto->codigo;
                    $model->ESAO_DESCRICAO = $produto->descricao;
                    $model->ESAO_DET_PRO = $produto->descr_detalhada;
                    $model->ESAO_CUSTO_LIQ = $produto->valor_unitario;
                    $model->ESAO_IMAGEM_URL = $image;
                    $model->ESAO_NCM_PROD = $produto->ncm;
                    $model->ESAO_FAMILIA = $produto->descricao_familia;
                    $model->ESAO_COD_BARRA = $produto->ean;
                    $model->ESAO_PESO_LIQUIDO = NumberUtilities::format($produto->peso_liquido, 3);
                    $model->ESAO_PESO_BRUTO = NumberUtilities::format($produto->peso_bruto, 3);
                    $model->ESAO_ALI_IPI = NumberUtilities::format($produto->naliq_ipi, 4);
                    $model->ESAO_ALI_ST = NumberUtilities::format($produto->naliq_st, 4);

                    $ret = ManagerBO::add($model);
                } else {

                    $model->ESAO_NUM_PROD = $produto->codigo;
                    $model->ESAO_DESCRICAO = $produto->descricao;
                    $model->ESAO_DET_PRO = $produto->descr_detalhada;
                    $model->ESAO_CUSTO_LIQ = $produto->valor_unitario;
                    $model->ESAO_IMAGEM_URL = $image;
                    $model->ESAO_NCM_PROD = $produto->ncm;
                    $model->ESAO_FAMILIA = $produto->descricao_familia;
                    $model->ESAO_COD_BARRA = $produto->ean;
                    $model->ESAO_PESO_LIQUIDO = NumberUtilities::format($produto->peso_liquido, 3);
                    $model->ESAO_PESO_BRUTO = NumberUtilities::format($produto->peso_bruto, 3);
                    $model->ESAO_ALI_IPI = NumberUtilities::format($produto->naliq_ipi, 4);
                    $model->ESAO_ALI_ST = NumberUtilities::format($produto->naliq_st, 4);

                    $ret = ManagerBO::update($model, "ESAO_COD_PRO='" . $produto->codigo_produto . "'");
                }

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

            $produto_servico_list_request->pagina = $pagina;
            $produto_servico_list_request->registros_por_pagina = 50;
            $produto_servico_list_request->apenas_importado_api = "N";

            $produto_servico_listfull_response = $produtosCadastroSoapClient->ListarProdutos($produto_servico_list_request);
            
        } while (true);

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
    }

}
