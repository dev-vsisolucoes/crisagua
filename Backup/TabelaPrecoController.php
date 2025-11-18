<?php

class TabelaPrecoController implements DBAction {

    private $model;

    public function __construct($data) {
        $this->model = new TabelaPrecoBO();

        $reflectionClass = new ReflectionClass($this->model);

        $properties = $reflectionClass->getParentClass()->getProperties();

        foreach ($properties as $property) {
            $property->setAccessible(true);
            $property->setValue($this->model, $data[$property->getName()]);
        }
    }

    public function show_ui() {
        require $_SESSION["ROOT_PATH_ABS"] . '/view/tabela-preco.php';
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
        $ret = ManagerBO::update($this->model, "VENAF_ID='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($ret == null ? "OK" : $ret);
    }

    public function delete() {
        $ret = ManagerBO::delete(TabelaPrecoBO::class, "VENAF_ID='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($ret == null ? "OK" : $ret);
    }

    public function find() {
        
        $ret = ManagerBO::findByExpression(TabelaPrecoBO::class, "VENAF_ID='" . $_REQUEST['code'] . "'");
        
        if($ret != null) {
            
            $expression = "";
            $expression .= "SELECT ESAO_FAMILIA, ESAO_NUM_PROD, ESAO_DESCRICAO, VENAG_PRECO, ESAO_NCM_PROD, ESAO_COD_BARRA ";
            $expression .= "FROM venag ";
            $expression .= "INNER JOIN esao ON ESAO_COD_PRO=VENAG_PRODUTO_ID ";
            $expression .= "WHERE VENAG_TABELA_ID='" . $_REQUEST['code'] . "'";
        
            $ret->tabelaPrecoItemBO = ManagerBO::getListBySelect($expression);
        }

        JSonUtilities::encode($ret != null ? "OK" : $ret, $ret);
    }

    public function enum() {
        $filter = $_REQUEST['filter'];

        $expression = "";
        $expression .= "SELECT * ";
        $expression .= "FROM venaf ";
        $expression .= "WHERE 1=1 " . (StringUtilities::isEmptyOrNull($filter) ? "" : " AND " . $filter);

        $ret = ManagerBO::getListBySelect($expression);

        JSonUtilities::encode(is_array($ret) ? "OK" : $ret, $ret);
    }

    public function autocomplete() {

        $term = $_REQUEST["term"];

        $expression = "SELECT VENAF_ID AS VALUE, ESAO_DESCRICAO AS LABEL ";
        $expression .= "FROM venaf ";
        $expression .= "WHERE ESAO_DESCRICAO LIKE '%$term%'";

        $ret = ManagerDAL::getListBySelect($expression);

        JSonUtilities::encode(is_array($ret) ? "OK" : $ret, $ret);
    }

    public function sync() {
        //
        //
        //
//        define("OMIE_APP_KEY", CustomUtilities::getParameterValue("PARAM_0001"));
//        define("OMIE_APP_SECRET", CustomUtilities::getParameterValue("PARAM_0002"));
        
        $_SESSION["OMIE_APP_KEY"] = CustomUtilities::getParameterValue("PARAM_0001");
        $_SESSION["OMIE_APP_SECRET"] = CustomUtilities::getParameterValue("PARAM_0002");

        ManagerDAL::execute("DELETE FROM venaf");
        ManagerDAL::execute("DELETE FROM esao");

        $produtosCadastroSoapClient = new ProdutosCadastroSoapClient();

        $pagina = 1;

        $tabelaPrecosSoapClient = new TabelaPrecosSoapClient();

        $tprListarRequest = new tprListarRequest();
        $tprListarRequest->nPagina = $pagina;
        $tprListarRequest->nRegPorPagina = 50;

        $tprListarResponse = $tabelaPrecosSoapClient->ListarTabelasPreco($tprListarRequest);

        $paginas = $tprListarResponse->nTotPaginas;

        do {

            $listaTabelasPreco = $tprListarResponse->listaTabelasPreco;

            foreach ($listaTabelasPreco as $tabelaPreco) {
                //
                //
                //
                //$tabelaPrecoBO = ManagerBO::findByExpression(TabelaPrecoBO::class, "VENAF_CODIGO='" . $tabelaPreco->nCodTabPreco . "'");
                //if ($tabelaPrecoBO == null) {
                $tabelaPrecoBO = new TabelaPrecoBO();

                $tabelaPrecoBO->VENAF_ID = $tabelaPreco->nCodTabPreco;
                $tabelaPrecoBO->VENAF_FILIAL_ID = $_SESSION["STORE"];
                $tabelaPrecoBO->VENAF_CODIGO = $tabelaPreco->cCodigo;
                $tabelaPrecoBO->VENAF_DESCRICAO = $tabelaPreco->cNome;
                $tabelaPrecoBO->VENAF_INATIVO = 0;

                $ret = ManagerBO::add($tabelaPrecoBO);

                //} 
//                else {
//
//                    $model->VENAF_FILIAL_ID = $_SESSION["STORE"];
//                    $model->VENAF_CODIGO = $tabelaPreco->cCodigo;
//                    $model->VENAF_DESCRICAO = $tabelaPreco->cNome;
//                    $model->VENAF_INATIVO = 0;
//                    
//                    $ret = ManagerBO::update($model, "VENAF_CODIGO='" . $tabelaPreco->cCodigo . "'");
//                }

                if ($ret != null) {
                    break;
                }

                //
                //
                //
//                try {
                $paginaItem = 1;

                $tprItensListarRequest = new tprItensListarRequest();
                $tprItensListarRequest->nPagina = $paginaItem;
                $tprItensListarRequest->nRegPorPagina = 50;
                $tprItensListarRequest->nCodTabPreco = $tabelaPreco->nCodTabPreco;

                $tprItensListarResponse = $tabelaPrecosSoapClient->ListarTabelaItens($tprItensListarRequest);

                $paginasItem = $tprItensListarResponse->nTotPaginas;

                do {
                    $itensTabela = $tprItensListarResponse->listaTabelaPreco->itensTabela;

                    foreach ($itensTabela as $itemTabela) {

                        if ($itemTabela->nCodProd != null && $itemTabela->nValorTabela != 0) {

//                            if($itemTabela->nCodProd == 'CR317') {
//                                $i=0;
//                            }
                            //
                            //
                            //
                            $model = ManagerBO::findByExpression(ProdutoBO::class, "ESAO_COD_PRO='" . $itemTabela->nCodProd . "'");
                            if ($model == null) {

                                $produto_servico_cadastro_chave = new produto_servico_cadastro_chave();
                                $produto_servico_cadastro_chave->codigo_produto = $itemTabela->nCodProd;

                                $produto = $produtosCadastroSoapClient->ConsultarProduto($produto_servico_cadastro_chave);

                                if ($produto->descricao_familia != "LIMPEZA PESADA" &&
                                        $produto->descricao_familia != "LIQUIDOS" &&
                                        $produto->descricao_familia != "PO QUIMICOS" &&
                                        $produto->descricao_familia != "REAGENTES" &&
                                        $produto->descricao_familia != "CLOROS" &&
                                        $produto->descricao_familia != "ACESSORIOS") {
                                    continue;
                                }

                                $image = null;
                                $imagens = $produto->imagens;
                                if (count($imagens) > 0) {
                                    $image = $imagens[0]->url_imagem;
                                }

                                $model = new ProdutoBO();

                                $model->ESAO_ID = null;
                                $model->ESAO_FILIAL = $_SESSION["STORE"];
                                $model->ESAO_COD_PRO = $produto->codigo_produto;
                                $model->ESAO_TIPO_CAD_PROD = "PR";
                                $model->ESAO_REV_PROD = 0;
                                $model->ESAO_NUM_PROD = $produto->codigo;
                                $model->ESAO_TIP_PRO = "AC";
                                $model->ESAO_DESCRICAO = $produto->descricao;
                                $model->ESAO_DET_PRO = $produto->descr_detalhada;
                                $model->ESAO_CUSTO_LIQ = $produto->valor_unitario;
                                $model->ESAO_IMAGEM_URL = $image;
                                $model->ESAO_NCM_PROD = $produto->ncm;
                                $model->ESAO_FAMILIA = $produto->descricao_familia;
                                $model->ESAO_COD_BARRA = $produto->ean;
//                                $model->ESAO_PESO_LIQUIDO = $produto->peso_liq;
                                $model->ESAO_PESO_LIQUIDO = NumberUtilities::format($produto->peso_liq, 3);
//                                $model->ESAO_PESO_BRUTO = $produto->peso_bruto;
                                $model->ESAO_PESO_BRUTO = NumberUtilities::format($produto->peso_bruto, 3);                                
                    
                                $ret = ManagerBO::add($model);

                                if ($ret != null) {
                                    break;
                                }
                            }

                            //$produto = ManagerBO::findByExpression(ProdutoBO::class, "ESAO_COD_PRO='" . $itemTabela->nCodProd . "'");
                            $produtoId = $model->ESAO_COD_PRO;
                            
//                            if($model->ESAO_COD_PRO == "1360140458") {
//                                $x=0;
//                            }

                            $model = new TabelaPrecoItemBO();

                            $model->VENAG_ID = null;
                            $model->VENAG_FILIAL_ID = $_SESSION["STORE"];
                            $model->VENAG_TABELA_ID = $tabelaPreco->nCodTabPreco;
                            $model->VENAG_PRODUTO_ID = $produtoId;
                            $model->VENAG_PRECO = NumberUtilities::format($itemTabela->nValorTabela, 4);

                            $ret = ManagerBO::add($model);

                            if ($ret != null) {
                                break;
                            }
                        }
                    }

                    if ($ret != null) {
                        break;
                    }

                    $paginaItem++;

                    if ($paginaItem > $paginasItem) {
                        break;
                    }

                    $tprItensListarRequest->nPagina = $paginaItem;
//                    $tprItensListarRequest->nRegPorPagina = 50;

                    $tprItensListarResponse = $tabelaPrecosSoapClient->ListarTabelaItens($tprItensListarRequest);
                    
                } while (true);

//                } catch (Exception $ex) {
//                    
//                }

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

            $tprListarRequest->pagina = $pagina;
//            $tprListarRequest->nRegPorPagina = 50;

            $tprListarResponse = $tabelaPrecosSoapClient->ListarTabelasPreco($tprListarRequest);
            
        } while (true);

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
    }

    public function busca_preco() {

        $cliente = $_REQUEST["BP_COD_CLI_FOR"];
        $produto = $_REQUEST["BQ_COD_PRODUTO"];

        $this->model->parceiroBO = ManagerBO::findByExpression(ParceiroBO::class, "AN_CODIGO='$cliente'");

        $this->model->tabelaPrecoBO = ManagerBO::findByExpression(TabelaPrecoBO::class, "VENAF_DESCRICAO='" . $this->model->parceiroBO->AN_TABELA_PRECO . "'");

        $this->model->tabelaPrecoItemBO = ManagerBO::findByExpression(TabelaPrecoItemBO::class, "VENAG_TABELA_ID='" . $this->model->tabelaPrecoBO->VENAF_ID . "' AND VENAG_PRODUTO_ID='$produto'");
        
        $this->model->produtoBO = ManagerBO::findByExpression(ProdutoBO::class, "ESAO_COD_PRO='$produto'");
        
        $ret = $this->model;

        JSonUtilities::encode($ret != null ? "OK" : $ret, $ret);
    }

}
