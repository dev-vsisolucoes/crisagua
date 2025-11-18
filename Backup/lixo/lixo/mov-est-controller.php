<?php

class MovEstController implements DBAction {

    private $model;

    public function __construct($data) {

        $this->model = new MovEstBO();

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

        $ret = ManagerBO::update($this->model, "HA_CODIGO='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
    }

    public function delete() {

        $ret = ManagerBO::delete(MovEstBO::class, "HA_CODIGO='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
    }

    public function find() {

        $ret = ManagerBO::findByExpression(MovEstBO::class, "HA_CODIGO='" . $_REQUEST['code'] . "'");
        
        if($ret != null){
            $ret->produtoBO = ManagerBO::findByExpression(ProdutoBO::class, "ESAO_COD_PRO='" . $ret->HA_COD_PRODUTO . "'");
        }

        JSonUtilities::encode($ret != null ? "OK" : $ret, $ret);
    }

    public function enum() {

        $filter = $_REQUEST['filter'];

        $expression = "";
        $expression .= "SELECT * ";
        $expression .= "FROM tbha ";
        $expression .= "LEFT JOIN esao ON ESAO_COD_PRO=HA_COD_PRODUTO ";
        $expression .= "LEFT JOIN tbaz ON AZ_ID=HA_COD_LOCAL ";
        $expression .= "WHERE 1=1 " . (StringUtilities::isEmptyOrNull($filter) ? "" : " AND " . $filter) . " "; //
        $expression .= "ORDER BY HA_DT_MOV DESC";
        
        $ret = ManagerBO::getListBySelect($expression);

        JSonUtilities::encode(is_array($ret) ? "OK" : $ret, $ret);
    }

    public function autocomplete() {

        $term = $_REQUEST["term"];

        $expression = "SELECT HA_CODIGO AS VALUE, HA_HISTORICO AS LABEL FROM estaf ";
        $expression .= "WHERE HA_HISTORICO LIKE '%$term%'";

        $ret = ManagerDAL::getListBySelect($expression);

        JSonUtilities::encode(is_array($ret) ? "OK" : $ret, $ret);
    }

    public function sync() {

//        define("OMIE_APP_KEY", ManagerDAL::find(ParametroBO::class, "SYSAH_NOME='PARAM_0001'")->SYSAH_VALOR);
//        define("OMIE_APP_SECRET", ManagerDAL::find(ParametroBO::class, "SYSAH_NOME='PARAM_0002'")->SYSAH_VALOR);
        
        $_SESSION["OMIE_APP_KEY"] = CustomUtilities::getParameterValue("PARAM_0001");
        $_SESSION["OMIE_APP_SECRET"] = CustomUtilities::getParameterValue("PARAM_0002");

        $parametroBO = ManagerDAL::find(ParametroBO::class, "SYSAH_NOME='PARAM_0009'");

        //if ($parametroBO == null) {
            $dataInicial = "01/01/2018";
            
        //}else{
        //    $dataInicial = $parametroBO->SYSAH_VALOR;
        //}
        
        $dataFinal = date("d/m/Y");

        $pagina = 1;

        $produtosCadastroSoapClient = new ProdutosCadastroSoapClient();

        $movimentoEstoqueSoapClient = new MovimentoEstoqueSoapClient();

        $consultaEstoqueSoapClient = new ConsultaEstoqueSoapClient();

        $epListarRequest = new epListarRequest();
        $epListarRequest->pagina = $pagina;
        $epListarRequest->registros_por_pagina = 50;
        $epListarRequest->apenas_importado_api = "N";
        $epListarRequest->data_inicial = $dataInicial;
        $epListarRequest->data_final = $dataFinal;

        $epListarResponse = $movimentoEstoqueSoapClient->ListarMovimentos($epListarRequest);

        $paginas = $epListarResponse->total_de_paginas;

        do {

            $cadastros = $epListarResponse->cadastros;

            foreach ($cadastros as $item) {

                //
                // produto
                //
                $produto_servico_cadastro_chave = new produto_servico_cadastro_chave();
                $produto_servico_cadastro_chave->codigo_produto = $item->nCodProd;

                $produto = $produtosCadastroSoapClient->ConsultarProduto($produto_servico_cadastro_chave);

                $produtoBO = ManagerDAL::find(ProdutoBO::class, "ESAO_COD_PRO='" . $produto->codigo_produto . "'");

                if ($produtoBO == null) {

                    $produtoBO = new ProdutoBO();

                    $produtoBO->ESAO_FILIAL = $_SESSION["store"];
                    $produtoBO->ESAO_COD_PRO = $produto->codigo_produto;
                    $produtoBO->ESAO_NUM_PROD = $produto->codigo_produto;
                    $produtoBO->ESAO_DESCRICAO = $produto->descricao;

                    $ret = ManagerDAL::add($produtoBO);
                    
                } //else {

//                    $model->ESAO_FILIAL = $_SESSION["store"];
//                    $model->ESAO_COD_PRO = $produto->codigo_produto;
//                    $model->ESAO_NUM_PROD = $produto->codigo_produto;
//                    $model->ESAO_DESCRICAO = $produto->descricao;
//
//                    $ret = ManagerDAL::update($model, "ESAO_COD_PRO='" . $produto->codigo_produto . "'");
//                }

                if ($ret != null) {
                    break;
                }

                //
                // movimento
                //
                foreach ($item->movimentos as $movimento) {

                    $estoqueMovimentoRequest = new estoqueMovimentoRequest();
                    $estoqueMovimentoRequest->id_prod = $item->nCodProd;
                    $estoqueMovimentoRequest->dataInicial = $movimento->dDataMovimento;
                    $estoqueMovimentoRequest->dataFinal = $movimento->dDataMovimento;

                    $estoqueMovimentoRequest = $consultaEstoqueSoapClient->MovimentoEstoque($estoqueMovimentoRequest);

                    $movProdutos = $estoqueMovimentoRequest->movProduto;

                    foreach ($movProdutos as $movProduto) {

                        $qtdEnt = NumberUtilities::format(abs($movProduto->movPeriodo[1]->qtde), 3);
                        $qtdSai = NumberUtilities::format(abs($movProduto->movPeriodo[2]->qtde), 3);

//                        if ($qtdEnt > 0 || $qtdSai > 0) {

                            $movEstBO = ManagerDAL::find(MovEstBO::class, "HA_CODIGO='" . $movProduto->idMov . "'");

                            if ($movEstBO == null) {

                                $movEstBO = new MovEstBO();

                                $movEstBO->HA_FILIAL = $_SESSION["store"];
                                $movEstBO->HA_CODIGO = $movProduto->idMov;
                                $movEstBO->HA_DOC = $movProduto->numDoc;
                                $movEstBO->HA_ITEM = 1;
                                $movEstBO->HA_DT_MOV = $movProduto->dtMov; // . " " . date("H:i:s");
                                $movEstBO->HA_TIPO_EST = null;
                                $movEstBO->HA_HISTORICO = $movProduto->desOrigem;
                                $movEstBO->HA_TP_MOV = $qtdEnt > 0 ? "E" : "S";
                                $movEstBO->HA_MODO = null;
                                $movEstBO->HA_COD_PRODUTO = $produto->codigo_produto;
                                $movEstBO->HA_QTD = $qtdEnt > 0 ? $qtdEnt : $qtdSai;
                                $movEstBO->HA_QTD_REST = $movEstBO->HA_QTD;
                                $movEstBO->HA_CUSTO = null;
                                $movEstBO->HA_COD_LOCAL = null;
                                $movEstBO->HA_STATUS = "AD";
                                
                                $ret = ManagerDAL::add($movEstBO);
                                
                            } //else {
                                
//                                $movEstBO->HA_FILIAL = $_SESSION["store"];
//                                $movEstBO->HA_CODIGO = $movProduto->idMov;
//                                $movEstBO->HA_DOC = $movProduto->numDoc;
//                                $movEstBO->HA_ITEM = 1;
//                                $movEstBO->HA_DT_MOV = $movProduto->dtMov; // . " " . date("H:i:s");
//                                $movEstBO->HA_TIPO_EST = null;
//                                $movEstBO->HA_HISTORICO = $movProduto->desOrigem;
//                                $movEstBO->HA_TP_MOV = $qtdEnt > 0 ? "E" : "S";
//                                $movEstBO->HA_MODO = null;
//                                $movEstBO->HA_QTD = $qtdEnt > 0 ? $qtdEnt : $qtdSai;
//                                $movEstBO->HA_CUSTO = null;
//                                $movEstBO->HA_COD_LOCAL = null;
//                                
//                                $ret = ManagerDAL::update($movEstBO, "HA_CODIGO='" . $movProduto->idMov . "'");
//                                
//                            }

                            if ($ret != null) {
                                break;
                            }
//                        }
                    }

                    if ($ret != null) {
                        break;
                    }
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

            $epListarRequest->pagina = $pagina;
            $epListarRequest->registros_por_pagina = 50;
            $epListarRequest->apenas_importado_api = "N";
            $epListarRequest->data_inicial = $dataInicial;
            $epListarRequest->data_final = $dataFinal;

            $epListarResponse = $movimentoEstoqueSoapClient->ListarMovimentos($epListarRequest);
        } while (true);

        if ($ret == null) {

            if ($parametroBO == null) {

                $parametroBO = new ParametroBO();
                $parametroBO->SYSAH_NOME = "PARAM_0009";
                $parametroBO->SYSAH_DESCRICAO = "Data da ultima sincronização do movimento de estoque";
                $parametroBO->SYSAH_VALOR = $dataFinal;

                $ret = ManagerDAL::add($parametroBO);
            } else {

                $parametroBO->SYSAH_VALOR = $dataFinal;

                $ret = ManagerDAL::update($parametroBO, "SYSAH_NOME='PARAM_0009'");
            }
        }

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
    }

}
