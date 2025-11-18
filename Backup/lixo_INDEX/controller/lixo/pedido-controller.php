<?php

class PedidoController implements DBAction {
    private $model;

    public function __construct($data) {
        $this->model = new PedidoBO();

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
            $data = $_SESSION["item"];

            if ($data != null) {
                $x = 1;
                foreach ($data as $value) {
                    $pedidoItemBO = new PedidoItemBO();
                    $pedidoItemBO->BQ_FILIAL = $this->model->BP_FILIAL;
                    $pedidoItemBO->BQ_COD_PED = $this->model->BP_CODIGO;
                    $pedidoItemBO->BQ_TIPO_CAD = $this->model->BP_TIPO_CAD;
                    $pedidoItemBO->BQ_ITEM = x;
                    $pedidoItemBO->BQ_SEQ = x;
                    $pedidoItemBO->BQ_COD_PRODUTO = $value["BQ_COD_PRODUTO"];
                    $pedidoItemBO->BQ_QTD_TOTAL = $value["BQ_QTD_TOTAL"];
                    
                    $ret = ManagerBO::add($pedidoItemBO);

                    if ($ret != null) {
                        break;
                    }
                    
                    $x++;
                }
            }            
        }

        if ($ret != null) {
            ManagerBO::rollBackTransaction();
        } else {
            ManagerBO::commitTransaction();
        }        

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
    }

    public function update() {
        ManagerBO::beginTransaction();
        
        $ret = ManagerBO::update($this->model, "BP_CODIGO='" . $_REQUEST['code'] . "'");
        
        if ($ret == null) {
            ManagerDAL::execute("DELETE FROM tbbq WHERE BQ_FILIAL = '" . $this->model->BQ_FILIAL . "' AND BQ_COD_PED = '" . $this->model->BP_CODIGO . "' AND BQ_TIPO_CAD = '" . $this->model->BP_TIPO_CAD . "'");

            foreach ($data as $value) {
                $pedidoItemBO->BQ_FILIAL = $this->model->BP_FILIAL;
                $pedidoItemBO->BQ_COD_PED = $this->model->BP_CODIGO;
                $pedidoItemBO->BQ_TIPO_CAD = $this->model->BP_TIPO_CAD;
                $pedidoItemBO->BQ_ITEM = x;
                $pedidoItemBO->BQ_SEQ = x;
                $pedidoItemBO->BQ_COD_PRODUTO = $value["BQ_COD_PRODUTO"];
                $pedidoItemBO->BQ_QTD_TOTAL = $value["BQ_QTD_TOTAL"];

                $ret = ManagerBO::add($pedidoItemBO);

                if ($ret != null) {
                    break;
                }
            }            
        }

        if ($ret != null) {
            ManagerBO::rollBackTransaction();
        } else {
            ManagerBO::commitTransaction();
        }        

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);        
    }

    public function delete() {
        $ret = ManagerBO::delete(PedidoBO::class, "BP_CODIGO='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
    }

    public function find() {
        $ret = ManagerBO::findByExpression(PedidoBO::class, "BP_CODIGO='" . $_REQUEST['code'] . "'");

        if ($ret != null) {
            $ret->clienteBO = ManagerBO::findByExpression(ParceiroBO::class, "AN_CODIGO='" . $ret->BP_COD_CLI_FOR . "'");
        }
        
        JSonUtilities::encode($ret != null ? "OK" : $ret, $ret);
    }

    public function enum() {
        $filter=$_REQUEST['filter']; 
        
        $expression = "SELECT * ";
        $expression .= "FROM tbbp ";
        $expression .= "LEFT JOIN tban ON AN_CODIGO=BP_COD_CLI_FOR ";
        $expression .= "WHERE 1=1 " . (StringUtilities::isEmptyOrNull($filter) ? "" : " AND " . $filter);
        
        $ret = ManagerBO::getListBySelect($expression);

        JSonUtilities::encode(is_array($ret) ? "OK" : $ret, $ret);
    }

    public function autocomplete() {

//        $term = $_REQUEST["term"];
//
//        $expression = "SELECT SYSAH_ID AS VALUE, SYSAH_NOME AS LABEL ";
//        $expression .= "FROM sysah ";
//        $expression .= "WHERE SYSAH_NOME LIKE '%$term%'";
//
//        $ret = ManagerDAL::getListBySelect($expression);
//
//        JSonUtilities::encode(is_array($ret) ? "OK" : $ret, $ret);
    }
    
    public function addItem() {

        $ret = array();

        if (isset($_SESSION["item"])) {
            $ret = $_SESSION["item"];
        }

        $ret[] = array(
            "BQ_FILIAL" => $_REQUEST["BQ_FILIAL"],
            "BQ_COD_PED" => $_REQUEST["BQ_COD_PED"],
            "BQ_TIPO_CAD" => $_REQUEST["BQ_TIPO_CAD"],
            "BQ_ITEM" => $_REQUEST["BQ_ITEM"],
            "BQ_SEQ" => $_REQUEST["BQ_SEQ"],
            "BQ_COD_PRODUTO" => $_REQUEST["BQ_COD_PRODUTO"],
            "BQ_DESCRICAO" => $_REQUEST["BQ_DESCRICAO"],
            "BQ_QTD_TOTAL" => $_REQUEST["BQ_QTD_TOTAL"],
        );

        $_SESSION["item"] = $ret;

        JSonUtilities::encode("OK", $ret);
    }

    public function updateItem() {

        $ret = array();

        if (isset($_SESSION["item"])) {
            $ret = $_SESSION["item"];
        }

        $index = $_REQUEST["index"];

        $ret[$index] = array(
            "BQ_FILIAL" => $_REQUEST["BQ_FILIAL"],
            "BQ_COD_PED" => $_REQUEST["BQ_COD_PED"],
            "BQ_TIPO_CAD" => $_REQUEST["BQ_TIPO_CAD"],
            "BQ_ITEM" => $_REQUEST["BQ_ITEM"],
            "BQ_SEQ" => $_REQUEST["BQ_SEQ"],
            "BQ_COD_PRODUTO" => $_REQUEST["BQ_COD_PRODUTO"],
            "BQ_DESCRICAO" => $_REQUEST["BQ_DESCRICAO"],
            "BQ_QTD_TOTAL" => $_REQUEST["BQ_QTD_TOTAL"],
        );

        $_SESSION["item"] = $ret;

        JSonUtilities::encode("OK", $ret);
    }

    public function deleteItem() {

        $ret = array();

        if (isset($_SESSION["item"])) {
            $ret = $_SESSION["item"];
        }

        $index = $_REQUEST["index"];

        unset($ret[$index]);

        $ret = array_values($ret);

        $_SESSION["item"] = $ret;

        JSonUtilities::encode("OK", $ret);
    }

    public function enumItem() {

        $id = $_REQUEST['id'];

        $ret = ManagerBO::getList(PedidoItemBO::class, "BQ_COD_PED=" . $id);

        $_SESSION["item"] = $ret;

        JSonUtilities::encode("OK", $ret);
    }    
    
    public function report() {

        $code = $_REQUEST['imprimir-pedido-popup-numero'];

//        //define("OMIE_APP_KEY", ManagerBO::findByExpression(new ParametroBO(), "SYSAH_NOME='PARAM_0001'")->SYSAH_VALOR);
//        define("OMIE_APP_KEY", CustomUtilities::getParameterValue("PARAM_0001"));
//        //define("OMIE_APP_SECRET", ManagerBO::findByExpression(new ParametroBO(), "SYSAH_NOME='PARAM_0002'")->SYSAH_VALOR);
//        define("OMIE_APP_SECRET", CustomUtilities::getParameterValue("PARAM_0002"));
        
        $_SESSION["OMIE_APP_KEY"] = CustomUtilities::getParameterValue("PARAM_0001");
        $_SESSION["OMIE_APP_SECRET"] = CustomUtilities::getParameterValue("PARAM_0002");

        //
        // Pedido
        //
        $pedidoVendaProdutoSoapClient = new PedidoVendaProdutoSoapClient();

        $pvpConsultarRequest = new pvpConsultarRequest();
        $pvpConsultarRequest->numero_pedido = $code;

        $pvpConsultarRequest = $pedidoVendaProdutoSoapClient->ConsultarPedido($pvpConsultarRequest);

        $pedido = $pvpConsultarRequest->pedido_venda_produto;

        //
        // Cliente
        //
        $clientesCadastroSoapClient = new ClientesCadastroSoapClient();

        $clientes_cadastro_chave = new clientes_cadastro_chave();
        $clientes_cadastro_chave->codigo_cliente_omie = $pedido->cabecalho->codigo_cliente;

        $cliente = $clientesCadastroSoapClient->ConsultarCliente($clientes_cadastro_chave);

        //$cliente = $clientesCadastroSoapClient->ConsultarCliente($clientes_cadastro_chave)->enderecoEntrega->entEndereco;
        //$cliente = $clientesCadastroSoapClient->ConsultarCliente($clientes_cadastro_chave)->;
        //$cliente = $clientesCadastroSoapClient->ConsultarCliente($clientes_cadastro_chave)->enderecoEntrega->entBairro;
        //$cliente = $clientesCadastroSoapClient->ConsultarCliente($clientes_cadastro_chave)->enderecoEntrega->entCidade;
        //$cliente = $clientesCadastroSoapClient->ConsultarCliente($clientes_cadastro_chave)->enderecoEntrega->entComplemento;
        $enderecoEntrega = $cliente->enderecoEntrega;
        
        //
        // Vendedor
        //
        if ($pedido->informacoes_adicionais->codVend != null) {
            $vendedoresCadastroSoapClient = new VendedoresCadastroSoapClient();

            $vendConsultarRequest = new vendConsultarRequest();
            $vendConsultarRequest->codigo = $pedido->informacoes_adicionais->codVend;

            $vendedor = $vendedoresCadastroSoapClient->ConsultarVendedor($vendConsultarRequest);
        }
        //
        //
        //
        if ($pedido->frete->codigo_transportadora != null) {
            
            $clientes_cadastro_chave->codigo_cliente_omie = $pedido->frete->codigo_transportadora;

            $transportadora = $clientesCadastroSoapClient->ConsultarCliente($clientes_cadastro_chave);
            
            $dadosTransportadora = ($transportadora != null ? ($transportadora->nome_fantasia != null ? $transportadora->nome_fantasia : $transportadora->razao_social) . ' Bairro: ' . $transportadora->bairro . ' - ' . $transportadora->cidade : '');
                
        } else {
            
            $dadosTransportadora = "FROTA PROPRIA CRIS AGUA";
            
            $tags = $cliente->tags;
            
            foreach ($tags as $tag){
                if (strpos($tag->tag, 'TP.') !== false) {
                    $dadosTransportadora = $tag->tag;
                    
                    break;
                }
            }
        }

        $volumes = $pedido->frete->quantidade_volumes;
        if ($volumes == null) {
            //$volumes = count($pedido->det);
            foreach ($pedido->det as $item) {
                $volumes += $item->produto->quantidade;
            }
        }

        //
        //
        //
        $pagina = 1;

        $formasPagVendasSoapClient = new FormasPagVendasSoapClient();

        $venparListarRequest = new venparListarRequest();
        $venparListarRequest->pagina = $pagina;

        $venparListarResponse = $formasPagVendasSoapClient->ListarFormasPagVendas($venparListarRequest);

        $paginas = $venparListarResponse->total_de_paginas;

        $descCondPgto = null;

        do {
            $cadastros = $venparListarResponse->cadastros;

            foreach ($cadastros as $cadastro) {
                if ($cadastro->cCodigo == $pedido->cabecalho->codigo_parcela) {
                    $descCondPgto = $cadastro->cDescricao;
                    break;
                }
            }

            if ($descCondPgto != null) {
                break;
            }

            $pagina++;

            if ($pagina > $paginas) {
                break;
            }

            $venparListarRequest->pagina = $pagina;

            $venparListarResponse = $formasPagVendasSoapClient->ListarFormasPagVendas($venparListarRequest);
        } while (true);

        //
        //
        //
        $contaCorrenteCadastroSoapClient = new ContaCorrenteCadastroSoapClient();

        $fin_conta_corrente_chave = new fin_conta_corrente_chave();
        $fin_conta_corrente_chave->nCodCC = $pedido->informacoes_adicionais->codigo_conta_corrente;

        $fin_conta_corrente_cadastro = $contaCorrenteCadastroSoapClient->ConsultarContaCorrente($fin_conta_corrente_chave);

        $contaCorrente = $fin_conta_corrente_cadastro->descricao;

        //
        // Cria o PDF
        //
        $PDF_MARGIN_TOP = 2;
        $PDF_MARGIN_LEFT = 2;
        $PDF_MARGIN_RIGHT = 2;
        $BORDER = 0;
        $INC = 4;

        $pdf = new CustomReport(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetTitle('');
        $pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE, PDF_HEADER_STRING);
        //$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
        $pdf->SetMargins($PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $PDF_MARGIN_RIGHT);
        $pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
        $pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
        $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

        $pdf->AddPage();

        //
        $pdf->SetFontSize(9);
        
        $PDF_MARGIN_TOP = $INC;
        $html = ($pedido->cabecalho->codigo_cenario_impostos == "1367804403") ? '<b>Orçamento Nº ' . $pedido->cabecalho->numero_pedido . '</b>' : '<b>Pedido de Venda Nº ' . $pedido->cabecalho->numero_pedido . '</b>';
        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'L');

        $PDF_MARGIN_TOP += $INC;
        $html = 'Dt. Emissão: ' . $pedido->infoCadastro->dInc . ' Dt. Entrega: ' . $pedido->cabecalho->data_previsao;
        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'L');

        $PDF_MARGIN_TOP += $INC;
        $html = 'Razão Social: ' . $cliente->razao_social;
        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'L');

        $PDF_MARGIN_TOP += $INC;
        $html = 'Nome Fantasia: ' . $cliente->nome_fantasia;
        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'L');

        $PDF_MARGIN_TOP += $INC;
        $html = 'CNPJ: ' . $cliente->cnpj_cpf . ' - IE: ' . $cliente->inscricao_estadual;
        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'L');
        
        $PDF_MARGIN_TOP += $INC;
        $html = $cliente->endereco . ', ' . $cliente->endereco_numero . ' - ' . $cliente->bairro;
        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'L');

        $PDF_MARGIN_TOP += $INC;
        $html = str_replace('(' . $cliente->estado . ')', '', $cliente->cidade) . ' - ' . $cliente->estado . ' - CEP:' . $cliente->cep;
        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'L');

        $PDF_MARGIN_TOP += $INC;
        $html = '<b>Telefone: (' . $cliente->telefone1_ddd . ')' . $cliente->telefone1_numero . '</b>';
        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'L');

        $PDF_MARGIN_TOP += $INC + 4;
        $html = '<b>Dados da Transportadora</b>';
        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'L');

        $PDF_MARGIN_TOP += $INC;
        $html = 'Transportador: ' . $dadosTransportadora;
        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'L');

        //
        //
        //
        $pdf->Image($_SESSION["ROOT_PATH"] . '/img/logo-crisagua.png', $PDF_MARGIN_LEFT + 140, 4, 20, 15, 'PNG');

        $PDF_MARGIN_TOP = $INC;
        $html = '<b>CRISAGUA DO BRASIL</b>';
        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'R');

        $PDF_MARGIN_TOP += $INC;
        $html = '<b>www.crisagua.ind.br</b>';
        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'R');

        $PDF_MARGIN_TOP += $INC;
        $html = 'CNPJ: 04.442.598/0001-20';
        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'R');

        $PDF_MARGIN_TOP += $INC;
        $html = 'IE: 190.153.131.110';
        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'R');

        $PDF_MARGIN_TOP += $INC;
        $html = 'R. JOAO PAULINO DOS SANTOS, 150 - ATIBAIA JARDIM';
        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'R');

        $PDF_MARGIN_TOP += $INC;
        $html = 'ATIBAIA - SP - CEP: 12942-650';
        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'R');

        $PDF_MARGIN_TOP += $INC;
        $html = 'Telefone: (11) 4412-7291';
        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'R');

        $PDF_MARGIN_TOP += $INC;
        $html = 'Email: ' . $vendedor->email;
        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'R');

        $PDF_MARGIN_TOP += $INC;
        $html = '<b>Vendedor: </b>' . $vendedor->nome;
        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'R');

        //
        //
        //
        $PDF_MARGIN_TOP += $INC + 12;
        $html = '<b>Itens do Pedido de Venda</b>';
        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'L');

        $html = '<b>Peso: Bruto ' . NumberUtilities::format($pedido->frete->peso_bruto, 3) . 'Kg; Liquido ' . NumberUtilities::format($pedido->frete->peso_liquido, 3) . 'Kg; Volumes ' . $volumes . '</b>';
        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'R');

        $line = 1;
        $PDF_MARGIN_TOP += $INC;
        $html = '';
        $html .= '<table width="520" border="0" cellpadding="1" cellspacing="1">';
        $html .= '  <tr>';
        $html .= '      <td bgcolor="#FFAE4E" width="35"><strong>Cód.</strong></td>';
        $html .= '      <td bgcolor="#FFAE4E" width="350"><strong>Descrição</strong></td>';
        $html .= '      <td bgcolor="#FFAE4E" width="35" align="right" ><strong>Qtd.</strong></td>';
        $html .= '      <td bgcolor="#FFAE4E" width="35" ><strong>Und.</strong></td>';
        $html .= '      <td bgcolor="#FFAE4E" align="right" ><strong>Valor Unit.</strong></td>';
        $html .= '      <td bgcolor="#FFAE4E" align="right"><strong>Desconto</strong></td>';
        $html .= '      <td bgcolor="#FFAE4E"><strong>NCM</strong></td>';
        $html .= '      <td bgcolor="#FFAE4E" align="right"><strong>Valor Total</strong></td>';
        $html .= '  </tr>';

        foreach ($pedido->det as $item) {
            
            $obsItem = $item->observacao->obs_item;
            if ($obsItem != null) {
                $obsItem = '<br><i>' . $obsItem . '</i>';
            }

            $html .= '  <tr>';
            $html .= '  <td bgcolor="#FFF4E8" align="center">' . $item->produto->codigo . '</td>';
            $html .= '  <td bgcolor="#FFF4E8" >' . $item->produto->descricao . $obsItem . '</td>';
            $html .= '  <td bgcolor="#FFF4E8" align="right">' . $item->produto->quantidade . '</td>';
            $html .= '  <td bgcolor="#FFF4E8" >' . $item->produto->unidade . '</td>';
            $html .= '  <td bgcolor="#FFF4E8" align="right">' . NumberUtilities::format($item->produto->valor_unitario, 2) . '</td>';
            $html .= '  <td bgcolor="#FFF4E8" align="right">' . NumberUtilities::format($item->produto->valor_desconto, 2) . '</td>';
            $html .= '  <td bgcolor="#FFF4E8" >' . $item->produto->ncm . '</td>';
            $html .= '  <td bgcolor="#FFF4E8" align="right">' . NumberUtilities::format($item->produto->valor_total, 2) . '</td>';
            $html .= '  </tr>';
            
            $line++;
        }
        
        $line++;
        $html .= '        <tr>';
        $html .= '          <td>&nbsp;</td>';
        $html .= '          <td>&nbsp;</td>';
        $html .= '          <td>&nbsp;</td>';
        $html .= '          <td>&nbsp;</td>';
        $html .= '          <td>&nbsp;</td>';
        $html .= '          <td>&nbsp;</td>';
        $html .= '          <td>&nbsp;</td>';
        $html .= '          <td>&nbsp;</td>';
        $html .= '        </tr>';

        //
        //
        //
        $line++;
        $html .= '  <tr>';
        $html .= '      <td colspan="5" rowspan="7">';

        if ($descCondPgto != null) {
            //$html .= '  <br><br>';
            $html .= '  <b>Condição de Pagamento: </b>' . $descCondPgto . ", <b>Forma de Pagamento: </b>" . $contaCorrente;
            $html .= '<br>';
        }

        if ($pedido->lista_parcelas->parcela != null) {
            $html .= '  <table border="0" cellpadding="1" cellspacing="1">';
            $html .= '      <tr>';
            $html .= '          <td width="60" align="right" bgcolor="#FFE1BC"><strong>Parcela</strong></td>';
            foreach ($pedido->lista_parcelas->parcela as $parcela) {
                $html .= '      <td bgcolor="#FFF4E8" width="60" align="right">' . $parcela->numero_parcela . '</td>';
            }
            $html .= '      </tr>';
            $html .= '      <tr>';
            $html .= '          <td width="60" align="right" bgcolor="#FFE1BC"><strong>Vencto.</strong></td>';
            foreach ($pedido->lista_parcelas->parcela as $parcela) {
                $html .= '      <td bgcolor="#FFF4E8" width="60" align="right">' . DateUtilities::format($parcela->data_vencimento, 'd/m/y') . '</td>';
            }
            $html .= '      </tr>';
            $html .= '      <tr>';
            $html .= '          <td width="60" align="right" bgcolor="#FFE1BC"><strong>Valor</strong></td>';
            foreach ($pedido->lista_parcelas->parcela as $parcela) {
                $html .= '      <td bgcolor="#FFF4E8" width="60" align="right">' . NumberUtilities::format($parcela->valor, 2) . '</td>';
            }
            $html .= '      </tr>';
            $html .= '  </table>';
        }

        if ($enderecoEntrega->entEndereco != null) {
            $html .= '  <br><br>';
            $html .= '  <b>Endereço de Entrega:</b> ' . $enderecoEntrega->entEndereco . ', ' . $enderecoEntrega->entNumero . ', ' . $enderecoEntrega->entBairro . ', ' . $enderecoEntrega->entCidade;
        }

        if ($pedido->observacoes->obs_venda != null) {
            $html .= '  <br>';
            $html .= '  <b>Observações:</b> ' . $pedido->observacoes->obs_venda;
        }

        $html .= '      </td>';
        $html .= '      <td align="right" colspan="2"><strong>SubTotal:</strong></td>';
        $html .= '      <td bgcolor="#FFF4E8" align="right">' . NumberUtilities::format($pedido->total_pedido->valor_mercadorias, 2) . '</td>';
        $html .= '  </tr>';

        //
        //
        //
        $line++;
        if ($pedido->frete->valor_frete != 0) {
            $html .= '  <tr>';
            $html .= '      <td align="right" colspan="2"><strong>Frete:</strong></td>';
            $html .= '      <td bgcolor="#FFF4E8" align="right">' . NumberUtilities::format($pedido->frete->valor_frete, 2) . '</td>';
            $html .= '  </tr>';
        }
        
        $line++;
        if ($pedido->frete->outras_despesas != 0) {
            $html .= '  <tr>';
            $html .= '      <td align="right" colspan="2"><strong>Outras Desp.:</strong></td>';
            $html .= '      <td bgcolor="#FFF4E8" align="right">' . NumberUtilities::format($pedido->frete->outras_despesas, 2) . '</td>';
            $html .= '  </tr>';
        }        

        $line++;
        if ($pedido->total_pedido->valor_IPI != 0) {
            $html .= '  <tr>';
            $html .= '      <td align="right" colspan="2"><strong>IPI:</strong></td>';
            $html .= '      <td bgcolor="#FFF4E8" align="right">' . NumberUtilities::format($pedido->total_pedido->valor_IPI, 2) . '</td>';
            $html .= '  </tr>';
        }

        $line++;
        if ($pedido->total_pedido->valor_st != 0) {
            $html .= '  <tr>';
            $html .= '      <td align="right" colspan="2"><strong>ICMS ST:</strong></td>';
            $html .= '      <td bgcolor="#FFF4E8" align="right">' . NumberUtilities::format($pedido->total_pedido->valor_st, 2) . '</td>';
            $html .= '  </tr>';
        }

        $line++;
        if ($pedido->total_pedido->valor_descontos != 0) {
            $html .= '  <tr>';
            $html .= '      <td align="right" colspan="2"><strong>Desconto:</strong></td>';
            $html .= '      <td bgcolor="#FFF4E8" align="right">(' . NumberUtilities::format($pedido->total_pedido->valor_descontos, 2) . ')</td>';
            $html .= '  </tr>';
        }

        $line++;
        $html .= '  <tr>';
        $html .= '      <td align="right" colspan="2"><strong>Total:</strong></td>';
        $html .= '      <td bgcolor="#FFF4E8" align="right"><strong>' . NumberUtilities::format($pedido->total_pedido->valor_total_pedido, 2) . '</strong></td>';
        $html .= '  </tr>';

        $html .= '</table>';

        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'L');
        
        //$x = $pdf->getb;
        //
        //
        //
        $PDF_MARGIN_TOP += $line*$INC;
        
        if($PDF_MARGIN_TOP <= 132) {
            
            $PDF_MARGIN_TOP = 132;
            
            $html = "...";
        
            $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'L');
        }

        $file = uniqid();
        
        $absFile = $_SESSION["ROOT_PATH_ABS"] . "/tmp/$file.pdf";

        $pdf->Output($absFile, 'F');

        $file = $_SESSION["ROOT_PATH"] . "/tmp/$file.pdf";
        
        //
        //
        //
        $body = str_replace("{NUMERO}", $code, CustomUtilities::getParameterValue("PARAM_0004"));
        
        if(!StringUtilities::isEmptyOrNull($cliente->contato)){
            $body = str_replace("{NOME}", ucwords($cliente->contato), $body);
        }
        
        if(!StringUtilities::isEmptyOrNull($cliente->nome_fantasia)){
            $body = str_replace("{NOME}", ucwords($cliente->nome_fantasia), $body);
        }

        //
        //
        //
        $ret = array(
            "to" => $cliente->email, 
            "subject" => str_replace("{NUMERO}", $code, CustomUtilities::getParameterValue("PARAM_0003")), 
            "body" => $body, 
            "attachment1" => $file,
            "attachment2" => $absFile,
            );

        JSonUtilities::encode("OK", $ret);
    }

    public function sendmail() {

        try {

            $para = $_REQUEST["mail-pedido-popup-para"];
            $assunto = $_REQUEST["mail-pedido-popup-assunto"];
            $corpo = $_REQUEST["mail-pedido-popup-corpo"];
            $anexo = $_REQUEST["mail-pedido-popup-anexo2"];

            $mail = new PHPMailer();
            $mail->CharSet = "UTF-8";
            $mail->IsSMTP();
            $mail->SMTPAuth = true;
            $mail->IsHTML(true);
            
            //Enable SMTP debugging
            // 0 = off (for production use)
            // 1 = client messages
            // 2 = client and server messages
            //$mail->SMTPDebug = 2;

            ////$mail->SMTPSecure = 'tls'; // Enable TLS encryption, `ssl` also accepted
            //$mail->SMTPSecure = 'ssl';
            $mail->SMTPSecure = strtolower(StringUtilities::ifEmptyOrNull(CustomUtilities::getParameterValue("PARAM_0010"), ""));
             
            $mail->SMTPOptions = array(
                'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                )
            );

            //$mail->Host = "smtp.uhserver.com";
            //$mail->Host = "smtp.csimontagens.com.br"; 
            //$mail->Host = "tls://smtp.csimontagens.com.br:587"; ; 	        
            //$mail->Host = CustomUtilities::getParameterValue(0, "EMAIL_SERVIDOR_SMTP");
            //$mail->Host = "email-ssl.com.br"; 	        
            //$mail->Host = CustomUtilities::getParameterValue("PARAM_0005");
            //$mail->Host = "smtp.vsisolucoes.com.br";
            $mail->Host = StringUtilities::ifEmptyOrNull(CustomUtilities::getParameterValue("PARAM_0005"), "smtp.vsisolucoes.com.br");
            
            //$mail->Username = 'valter.batista@sotisolutions.com';
            //$mail->Username = "proposta@csimontagens.com.br";
            //$mail->Username = CustomUtilities::getParameterValue(0, "EMAIL_USUARIO");
            //$mail->Username = CustomUtilities::getParameterValue("PARAM_0006");
            //$mail->Username = "crisagua@vsisolucoes.com.br";
            $mail->Username = StringUtilities::ifEmptyOrNull(CustomUtilities::getParameterValue("PARAM_0006"), "crisagua@vsisolucoes.com.br");

            //$mail->Password = 'fev@030277@';
            //$mail->Password = "comercial.com23";
            //$mail->Password = CustomUtilities::getParameterValue(0, "EMAIL_SENHA");
            //$mail->Password = CustomUtilities::getParameterValue("PARAM_0007");
            //$mail->Password = "fev@030277";
            $mail->Password = StringUtilities::ifEmptyOrNull(CustomUtilities::getParameterValue("PARAM_0007"), "fev@030277");

            //$mail->Port = 587;
            //$mail->Port = CustomUtilities::getParameterValue("PARAM_0008");
            //$mail->Port = 587;
            $mail->Port = StringUtilities::ifEmptyOrNull(CustomUtilities::getParameterValue("PARAM_0008"), "587");

//            $mail->AddReplyTo(CustomUtilities::getParameterValue(0, "EMAIL_RESPONDER_PARA"));
            //$mail->FromName = 'Valter Batista'; 		
            //$mail->FromName = $mail->Username;
            //$mail->FromName = "CRISAGUA DO BRASIL";
            $mail->FromName = StringUtilities::ifEmptyOrNull(CustomUtilities::getParameterValue("PARAM_0009"), "CRISAGUA DO BRASIL");

            //$mail->From = 'valter.batista@sotisolutions.com'; 
            //$mail->From = $mail->Username;
            //$mail->From = "crisagua@vsisolucoes.com.br";
            //$mail->From = StringUtilities::ifEmptyOrNull(CustomUtilities::getParameterValue("PARAM_0010"), "crisagua@vsisolucoes.com.br");
            $mail->From = $mail->Username;
            
            //$mail->AddAddress($to);
            //$mail->AddAddress("valter.batista@sotisolutions.com");
            //$mail->Subject  = "Teste de email"; 
            $mail->Subject = $assunto;

            //$mail->addAttachment('/var/tmp/file.tar.gz');         // Add attachments
            $mail->addAttachment($anexo);
            
            $mail->AddAddress($para);

            $mail->Body = nl2br($corpo);

            if (!$mail->Send()) {
                $ret = $mail->ErrorInfo;
            }
            
        } catch (Exception $ex) {
            $ret = $ex->getMessage();
        }

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
    }

}

class CustomReport extends TCPDF {

    public $data;

//    public function __construct($orientation = 'P', $unit = 'mm', $format = 'A4', $unicode = true, $encoding = 'UTF-8', $diskcache = false, $pdfa = false, $data) {
//        $this->data = $data;
//
//        parent::__construct($orientation, $unit, $format, $unicode, $encoding, $diskcache, $pdfa);
//    }
    //function __construct($data) {
    //    
    //}
    //Page header
    public function Header() {

//        if ($this->getPage() == 1) {
////            
//////            $filename = '../tmp/' . $this->data->getMODELO()->getDOCAH_IMG_CABEC();
////            
////            if(file_exists($filename) != null){
//            $this->SetMargins(15, 15);
////                // Logo
////                //$image_file = K_PATH_IMAGES.'logo_example.jpg';
////                //$this->Image("$image_file", 10, 10, 15, '', 'JPG', '', 'T', false, 300, '', false, false, 0, false, false, false);
////                $this->Image($filename, '', -5, 230, '', 'JPG', '', 'T', false, 300, 'C', false, false, 0, false, false, false);
////
////                // Set font
////                //$this->SetFont('helvetica', 'B', 20);
////                // Title
////                //$this->Cell(0, 15, '<< TCPDF Example 003 >>', 0, false, 'C', 0, '', 0, false, 'M', 'M');
////            }
////            $html = '';
////            $html .= '<table width="100%" border="1">';
////            $html .= '  <tr>';
////            $html .= '    <td width="9%" rowspan="2">&nbsp;</td>';
////            $html .= '    <td width="79%" rowspan="2"><div align="center">GUIA DE REMESSA DE DOCUMENTOS</div></td>';
////            $html .= '    <td width="12%">Guia N°.:</td>';
////            $html .= '  </tr>';
////            $html .= '';
////            $html .= '  <tr>';
////            $html .= '    <td width="12%">Data:</td>';
////            $html .= '  </tr>';
////            $html .= '</table><br><br><br>';                
////            
////            $this->printHTML($html, true);
//        }
    }

    // Page footer
    public function Footer() {

////        if ($this->getPage() != 1) {
//        // Position at 15 mm from bottom
//        //$this->SetX(-150);
//        $this->SetY(-15);
//        //$this->SetMargins(0, 0, 0);
//        //$this->SetFooterMargin(15);
//        $this->SetRightMargin(-10);
//
//        // Set font
//        //$this->SetFont('verdana', 'I', 12);
////            $fontname = TCPDF_FONTS::addTTFfont('../tmp/Core Sans M W01 35 Light.ttf', 'TrueTypeUnicode', '', 32);
////            //$pdf->SetFont('CoreSansMW01-35Light', 'BI', 12);
////            $this->SetFont($fontname, '', 11);
//        // Page number
//        //$this->Cell(0, 20, 'Pagina ' . $this->getAliasNumPage() . '/' . $this->getAliasNbPages(), 1, false, 'R', 0, '', 1, false, 'T', 'M');
//        //$this->writeHTML('teste', true, false, true, false, '');
//        //$this->Cell(0, 10, 'Pagina ' . ($this->getPage()-1) .'/'. ($this->getNumPages()-1) , 0, false, 'R', 0, '', 0, false, 'T', 'M');
////            $html .= '<p style="text-align: right;">';
////            $html .= '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Pagina ' . $this->getAliasNumPage() . '/' . $this->getAliasNbPages();
////            $html .= '</p>'; 
////            
////            $this->writeHTML($html, true, false, true, false, '');
//
//        $this->Cell(-2, 10, 'Pagina ' . $this->getAliasNumPage() . '/' . $this->getAliasNbPages(), 0, false, 'R', 0, '', 0, true, 'T', 'M');
////        }
    }

    public function printHTML($html, $paggingLeft) {
        parent::writeHTMLCell(0, 0, $paggingLeft, '', $html, '', 1, 0, true, 'L', true);
    }

}
