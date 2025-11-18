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

    public function show_ui() {
        require $_SESSION["ROOT_PATH_ABS"] . '/view/pedido.php';
    }

    public function show_print_ui() {
        //$action = "show_ui";
        require $_SESSION["ROOT_PATH_ABS"] . '/view/pedido-omie.php';
    }

    public function show_ui_fi() {
        $action = "show_ui_fi";
        require $_SESSION["ROOT_PATH_ABS"] . '/view/pedido.php';
    }

    public function create() {
        $action = "create";

        $_SESSION["item"] = null;

        $this->show_ui();
    }

    public function edit() {

        $_SESSION["ROOT_PATH_ABS"];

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

    public function view_fi() {
        $action = "view_fi";

        $this->show_ui_fi();
    }

    public function add() {

        $usuarioBO = unserialize($_SESSION["USER"]);

        ManagerBO::beginTransaction();

        $this->model->BP_STATUS_DATA = date("Y-m-d");
        $this->model->BP_STATUS_MOTIVO = '';
        $this->model->BP_USU_ULT_ALT = $usuarioBO->SYSAQ_NOME;
        $this->model->pedidoItemBOList = $_SESSION["item"];

        $this->model->BP_VL_DESC = number_format($this->model->BP_VL_DESC, 4, ",", ".");
        $this->model->BP_ALI_DESC = number_format($this->model->BP_ALI_DESC, 4, ",", ".");
        $this->model->BP_VL_OUT_DESP = number_format($this->model->BP_VL_OUT_DESP, 4, ",", ".");
        $this->model->BP_ALI_OUT_DESP = number_format($this->model->BP_ALI_OUT_DESP, 4, ",", ".");
        $this->model->BP_VL_FRETE = number_format($this->model->BP_VL_FRETE, 4, ",", ".");

        $ret = ManagerBO::add($this->model);

        if ($ret == null) {
            //$data = $_SESSION["item"];
            //if ($data != null) {
            if ($this->model->pedidoItemBOList != null) {
                $x = 1;
                //foreach ($data as $value) {
                foreach ($this->model->pedidoItemBOList as $value) {
                    $pedidoItemBO = new PedidoItemBO();
                    //$pedidoItemBO->BQ_FILIAL = $this->model->BP_FILIAL;
                    $pedidoItemBO->BQ_COD_PED = $this->model->BP_CODIGO;
                    $pedidoItemBO->BQ_TIPO_CAD = $this->model->BP_TIPO_CAD;
                    $pedidoItemBO->BQ_ITEM = $x;
                    $pedidoItemBO->BQ_SEQ = $x;
                    $pedidoItemBO->BQ_COD_PRODUTO = $value["BQ_COD_PRODUTO"];
                    $pedidoItemBO->BQ_DESCRICAO = $value["BQ_COD_PRODUTO_DESC"];
                    $pedidoItemBO->BQ_QTD_TOTAL = $value["BQ_QTD_TOTAL"];
                    $pedidoItemBO->BQ_PRC_UNIT = $value["BQ_PRC_UNIT"];

                    $pedidoItemBO->BQ_PERC_IPI = $value["BQ_PERC_IPI"];
                    $pedidoItemBO->BQ_VL_IPI = $value["BQ_VL_IPI"];
                    $pedidoItemBO->BQ_PERC_ST = $value["BQ_PERC_ST"];
                    $pedidoItemBO->BQ_VL_ST = $value["BQ_VL_ST"];

                    $pedidoItemBO->BQ_PRC_TOTAL = $value["BQ_PRC_TOTAL"];
                    $pedidoItemBO->BQ_PESO_LIQUIDO = $value["BQ_PESO_LIQUIDO"];
                    $pedidoItemBO->BQ_PESO_BRUTO = $value["BQ_PESO_BRUTO"];
                    $pedidoItemBO->BQ_OBS = $value["BQ_OBS"];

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

            $_SESSION["item"] = null;
        }

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
    }

    public function update() {

        ManagerBO::beginTransaction();

        $usuarioBO = unserialize($_SESSION["USER"]);

//        $pedido = ManagerBO::findByExpression(PedidoBO::class, "BP_CODIGO='" . $this->model->BP_CODIGO . "'");
//        if ($pedido != null && $pedido->BP_STATUS != "00" && $usuarioBO->SYSAQ_TIPO === 'US'){
//            JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
//        }//        
        $ret = null;
        $permitido = true;
        $mensagem = "OK";

        if (!StringUtilities::isEmptyOrNull($this->model->BP_NUM_PED) && $usuarioBO->SYSAQ_TIPO === 'US') {

            $permitido = false;

            $mensagem = "Usuário não autorizado";
//            JSonUtilities::encode($ret == null ? "Usuário não autorizado" : $ret, $ret);
        }

        if ($permitido) {

            $this->model->BP_STATUS_DATA = date("Y-m-d");

            if ($this->model->BP_STATUS == '01') {
                $this->model->BP_STATUS_MOTIVO = 'Aguardando processamento';
            } else {
                $this->model->BP_STATUS_MOTIVO = '';
            }

            $this->model->pedidoItemBOList = $_SESSION["item"];

            $this->model->BP_VL_OUT_DESP = number_format($this->model->BP_VL_OUT_DESP, 4, ",", ".");
            $this->model->BP_ALI_OUT_DESP = number_format($this->model->BP_ALI_OUT_DESP, 4, ",", ".");

            $this->model->BP_VL_DESC = number_format($this->model->BP_VL_DESC, 4, ",", ".");
            $this->model->BP_ALI_DESC = number_format($this->model->BP_ALI_DESC, 4, ",", ".");
            $this->model->BP_VL_FRETE = number_format($this->model->BP_VL_FRETE, 4, ",", ".");

            $ret = ManagerBO::update($this->model, "BP_CODIGO='" . $_REQUEST['code'] . "'");

            if ($ret == null) {
                ManagerDAL::execute("DELETE FROM tbbq WHERE BQ_FILIAL = '" . $this->model->BP_FILIAL . "' AND BQ_COD_PED = '" . $this->model->BP_CODIGO . "' AND BQ_TIPO_CAD = '" . $this->model->BP_TIPO_CAD . "'");

                //$data = $_SESSION["item"];
                //if ($data != null) {
                if ($this->model->pedidoItemBOList != null) {
                    $x = 1;
                    //foreach ($data as $value) {
                    foreach ($this->model->pedidoItemBOList as $value) {
                        $pedidoItemBO = new PedidoItemBO();
//                    $pedidoItemBO->BQ_FILIAL = $this->model->BP_FILIAL;
                        $pedidoItemBO->BQ_COD_PED = $this->model->BP_CODIGO;
                        $pedidoItemBO->BQ_TIPO_CAD = $this->model->BP_TIPO_CAD;
                        $pedidoItemBO->BQ_ITEM = $x;
                        $pedidoItemBO->BQ_SEQ = $x;
                        $pedidoItemBO->BQ_COD_PRODUTO = $value["BQ_COD_PRODUTO"];
                        $pedidoItemBO->BQ_DESCRICAO = $value["BQ_COD_PRODUTO_DESC"];
                        $pedidoItemBO->BQ_QTD_TOTAL = $value["BQ_QTD_TOTAL"];
                        $pedidoItemBO->BQ_PRC_UNIT = $value["BQ_PRC_UNIT"];

                        $pedidoItemBO->BQ_PERC_IPI = $value["BQ_PERC_IPI"];
                        $pedidoItemBO->BQ_VL_IPI = $value["BQ_VL_IPI"];
                        $pedidoItemBO->BQ_PERC_ST = $value["BQ_PERC_ST"];
                        $pedidoItemBO->BQ_VL_ST = $value["BQ_VL_ST"];

                        $pedidoItemBO->BQ_PRC_TOTAL = $value["BQ_PRC_TOTAL"];
//                    $pedidoItemBO->BQ_PESO_BRUTO = number_format($value["BQ_PESO_LIQUIDO"], 3, ",", ".");
                        $pedidoItemBO->BQ_PESO_LIQUIDO = $value["BQ_PESO_LIQUIDO"];
                        $pedidoItemBO->BQ_PESO_BRUTO = $value["BQ_PESO_BRUTO"];
                        $pedidoItemBO->BQ_OBS = $value["BQ_OBS"];

                        $ret = ManagerBO::add($pedidoItemBO);

                        if ($ret != null) {
                            break;
                        }

                        $x++;
                    }
                }
            }
        }

        if ($ret != null) {
            ManagerBO::rollBackTransaction();
        } else {
            ManagerBO::commitTransaction();

            $_SESSION["item"] = null;
        }

        JSonUtilities::encode($ret == null ? $mensagem : $ret, $ret);
    }

    public function delete() {
        $ret = ManagerBO::delete(PedidoBO::class, "BP_CODIGO='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
    }

    public function find() {
        $ret = ManagerBO::findByExpression(PedidoBO::class, "BP_CODIGO='" . $_REQUEST['code'] . "'");

        if ($ret != null) {
            $ret->clienteBO = ManagerBO::findByExpression(ParceiroBO::class, "AN_CODIGO='" . $ret->BP_COD_CLI_FOR . "'");
            $ret->vendedorBO = ManagerBO::findByExpression(ParceiroBO::class, "AN_CODIGO='" . $ret->BP_COD_COMP_VEND . "'");
            $ret->transportadoraBO = ManagerBO::findByExpression(ParceiroBO::class, "AN_CODIGO='" . $ret->BP_COD_TRANSP . "'");
            $ret->condPgtoBO = ManagerBO::findByExpression(CondPgtoBO::class, "AB_COD_CON_PAG='" . $ret->BP_COD_COND_PGTO . "'");
            $ret->formaPgtoBO = ManagerBO::findByExpression(FormaPgtoBO::class, "FIAF_CODIGO='" . $ret->BP_COD_FORMA_PGTO . "'");

            $expression = "SELECT BQ_COD_PRODUTO, CONCAT(ESAO_FAMILIA, ' - ', ESAO_NUM_PROD, ' - ' , ESAO_DESCRICAO) AS BQ_COD_PRODUTO_DESC, ESAO_PESO_LIQUIDO, "
                    . "BQ_QTD_TOTAL, "
                    . "BQ_PRC_UNIT, "
                    . "BQ_PERC_IPI,"
                    . "BQ_VL_IPI, "
                    . "BQ_PERC_ST, "
                    . "BQ_VL_ST, "
                    . "BQ_PRC_UNIT * BQ_QTD_TOTAL AS BQ_PRC_TOTAL_SEM_IMPOSTO, "
                    . "BQ_PRC_TOTAL, "
                    . "BQ_PESO_BRUTO, "
                    . "BQ_PESO_LIQUIDO, "
                    . "BQ_OBS ";
            $expression .= "FROM tbbq ";
            $expression .= "LEFT JOIN esao ON ESAO_FILIAL=BQ_FILIAL AND ESAO_COD_PRO=BQ_COD_PRODUTO ";
            $expression .= "WHERE BQ_COD_PED='" . $ret->BP_CODIGO . "' ";
            $expression .= "ORDER BY ESAO_NUM_PROD";

            $ret->pedidoItemBOList = ManagerBO::getListBySelect($expression);

            $_SESSION["item"] = $ret->pedidoItemBOList;
        }

        JSonUtilities::encode($ret != null ? "OK" : $ret, $ret);
    }

    public function enum() {

        $filter = $_REQUEST['filter'];
        $order = $_REQUEST['order'];
        $usuarioBO = unserialize($_SESSION["USER"]);

        $expression = "SELECT *, cliente.AN_NOME_FANTASIA AS CLIENTE, vendedor.AN_NOME AS VENDEDOR, cliente.AN_EMAIL AS EMAIL ";
        $expression .= "FROM tbbp ";
        $expression .= "LEFT JOIN tban AS cliente ON cliente.AN_FILIAL=BP_FILIAL AND cliente.AN_CODIGO=BP_COD_CLI_FOR ";
        $expression .= "LEFT JOIN tban AS vendedor ON vendedor.AN_FILIAL=BP_FILIAL AND vendedor.AN_CODIGO=BP_COD_COMP_VEND ";
        $expression .= "WHERE 1=1 AND  BP_DT_EMISSAO >= '2021-01-01'";

        if ($usuarioBO->SYSAQ_PARCEIRO_ID != null) {
            $expression .= " AND BP_COD_COMP_VEND = '" . $usuarioBO->SYSAQ_PARCEIRO_ID . "'";
        }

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
            "BQ_COD_PRODUTO_DESC" => $_REQUEST["BQ_COD_PRODUTO_DESC"],
            "BQ_QTD_TOTAL" => NumberUtilities::parseFloat($_REQUEST["BQ_QTD_TOTAL"]),
            "BQ_PRC_UNIT" => NumberUtilities::parseFloat($_REQUEST["BQ_PRC_UNIT"]),
            "BQ_PERC_IPI" => NumberUtilities::parseFloat($_REQUEST["BQ_PERC_IPI"]),
//            "BQ_VL_IPI" => NumberUtilities::parseFloat($_REQUEST["BQ_VL_IPI"]),
//            "BQ_VL_IPI" => NumberUtilities::parseFloat($_REQUEST["BQ_QTD_TOTAL"]) * NumberUtilities::parseFloat($_REQUEST["BQ_VL_IPI"]),
            "BQ_VL_IPI" => (NumberUtilities::parseFloat($_REQUEST["BQ_QTD_TOTAL"]) * NumberUtilities::parseFloat($_REQUEST["BQ_PRC_UNIT"])) * NumberUtilities::parseFloat($_REQUEST["BQ_PERC_IPI"]) / 100,
            "BQ_PERC_ST" => NumberUtilities::parseFloat($_REQUEST["BQ_PERC_ST"]),
//            "BQ_VL_ST" => NumberUtilities::parseFloat($_REQUEST["BQ_QTD_TOTAL"]) * NumberUtilities::parseFloat($_REQUEST["BQ_VL_ST"]),
            "BQ_VL_ST" => (NumberUtilities::parseFloat($_REQUEST["BQ_QTD_TOTAL"]) * NumberUtilities::parseFloat($_REQUEST["BQ_PRC_UNIT"])) * NumberUtilities::parseFloat($_REQUEST["BQ_PERC_ST"]) / 100,
//            "BQ_PRC_TOTAL" => NumberUtilities::parseFloat($_REQUEST["BQ_QTD_TOTAL"]) * NumberUtilities::parseFloat($_REQUEST["BQ_PRC_UNIT"]),
            //
            //EIMILI
            //
            "BQ_PRC_TOTAL_SEM_IMPOSTO" => NumberUtilities::parseFloat($_REQUEST["BQ_QTD_TOTAL"]) * NumberUtilities::parseFloat($_REQUEST["BQ_PRC_UNIT"]),
            "BQ_PRC_TOTAL" => NumberUtilities::parseFloat($_REQUEST["BQ_QTD_TOTAL"]) * NumberUtilities::parseFloat($_REQUEST["BQ_PRC_UNIT"]) + NumberUtilities::parseFloat($_REQUEST["BQ_VL_IPI"]) + NumberUtilities::parseFloat($_REQUEST["BQ_VL_ST"]),
            //alterado Eimili 13/02/2020
//            "BQ_PESO_LIQUIDO" => NumberUtilities::parseFloat($_REQUEST["BQ_QTD_TOTAL"]) * NumberUtilities::parseFloat($_REQUEST["BQ_PESO_LIQUIDO"]),
//            "BQ_PESO_BRUTO" => NumberUtilities::parseFloat($_REQUEST["BQ_QTD_TOTAL"]) * NumberUtilities::parseFloat($_REQUEST["BQ_PESO_BRUTO"]),
//            "BQ_PESO_LIQUIDO" => NumberUtilities::parseFloat($_REQUEST["BQ_PESO_LIQUIDO"]),
//            "BQ_PESO_BRUTO" => NumberUtilities::parseFloat($_REQUEST["BQ_PESO_BRUTO"]),
            "BQ_PESO_LIQUIDO" => $_REQUEST["BQ_PESO_LIQUIDO"],
            "BQ_PESO_BRUTO" => $_REQUEST["BQ_PESO_BRUTO"],
            "BQ_OBS" => $_REQUEST["BQ_OBS"],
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
            "BQ_COD_PRODUTO_DESC" => $_REQUEST["BQ_COD_PRODUTO_DESC"],
            "BQ_QTD_TOTAL" => NumberUtilities::parseFloat($_REQUEST["BQ_QTD_TOTAL"]),
            "BQ_PRC_UNIT" => NumberUtilities::parseFloat($_REQUEST["BQ_PRC_UNIT"]),
            "BQ_PERC_IPI" => NumberUtilities::parseFloat($_REQUEST["BQ_PERC_IPI"]),
//            "BQ_VL_IPI" => NumberUtilities::parseFloat($_REQUEST["BQ_QTD_TOTAL"]) * NumberUtilities::parseFloat($_REQUEST["BQ_VL_IPI"]),
//            "BQ_PERC_ST" => NumberUtilities::parseFloat($_REQUEST["BQ_PERC_ST"]),
//            "BQ_VL_ST" => NumberUtilities::parseFloat($_REQUEST["BQ_QTD_TOTAL"]) * NumberUtilities::parseFloat($_REQUEST["BQ_VL_ST"]),
            "BQ_VL_IPI" => (NumberUtilities::parseFloat($_REQUEST["BQ_QTD_TOTAL"]) * NumberUtilities::parseFloat($_REQUEST["BQ_PRC_UNIT"])) * NumberUtilities::parseFloat($_REQUEST["BQ_PERC_IPI"]) / 100,
            "BQ_PERC_ST" => NumberUtilities::parseFloat($_REQUEST["BQ_PERC_ST"]),
//            "BQ_VL_ST" => NumberUtilities::parseFloat($_REQUEST["BQ_QTD_TOTAL"]) * NumberUtilities::parseFloat($_REQUEST["BQ_VL_ST"]),
            "BQ_VL_ST" => (NumberUtilities::parseFloat($_REQUEST["BQ_QTD_TOTAL"]) * NumberUtilities::parseFloat($_REQUEST["BQ_PRC_UNIT"])) * NumberUtilities::parseFloat($_REQUEST["BQ_PERC_ST"]) / 100,
            //
            //EIMILI
            //
            "BQ_PRC_TOTAL_SEM_IMPOSTO" => NumberUtilities::parseFloat($_REQUEST["BQ_QTD_TOTAL"]) * NumberUtilities::parseFloat($_REQUEST["BQ_PRC_UNIT"]),
            "BQ_PRC_TOTAL" => NumberUtilities::parseFloat($_REQUEST["BQ_QTD_TOTAL"]) * NumberUtilities::parseFloat($_REQUEST["BQ_PRC_UNIT"]) + NumberUtilities::parseFloat($_REQUEST["BQ_VL_IPI"]) + NumberUtilities::parseFloat($_REQUEST["BQ_VL_ST"]),
//            "BQ_PRC_TOTAL" => NumberUtilities::parseFloat($_REQUEST["BQ_QTD_TOTAL"]) * NumberUtilities::parseFloat($_REQUEST["BQ_PRC_UNIT"]),
//            "BQ_PRC_TOTAL" =>numberFormatter(numberParse($('#BQ_QTD_TOTAL').val()) * numberParse($('#BQ_PRC_UNIT').val()));
//            "BQ_PRC_TOTAL" => numberFormatter(numberParse($_REQUEST["BQ_QTD_TOTAL"])) * numberParse(NumberUtilities::parseFloat($_REQUEST["BQ_PRC_UNIT"])),
            "BQ_PESO_LIQUIDO" => $_REQUEST["BQ_PESO_LIQUIDO"],
            "BQ_PESO_BRUTO" => $_REQUEST["BQ_PESO_BRUTO"],
            "BQ_OBS" => $_REQUEST["BQ_OBS"],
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

        $codeVsi = $_REQUEST['imprimir-pedido-popup-codigo'];

//        define("OMIE_APP_KEY", CustomUtilities::getParameterValue("PARAM_0001"));
//        define("OMIE_APP_SECRET", CustomUtilities::getParameterValue("PARAM_0002"));

        $_SESSION["OMIE_APP_KEY"] = CustomUtilities::getParameterValue("PARAM_0001");
        $_SESSION["OMIE_APP_SECRET"] = CustomUtilities::getParameterValue("PARAM_0002");

        $pedidoBO = ManagerBO::findByExpression(PedidoBO::Class, "BP_NUM_PED='" . $code . "'");

        if ($pedidoBO == null) {
            $pedidoBO = ManagerBO::findByExpression(PedidoBO::Class, "BP_CODIGO='" . $codeVsi . "'");
        }

        $ret = null;

        if ($pedidoBO != null) {

            $tipoPedido = $pedidoBO->BP_TIPO_CAD;
            $totalPedidoSemImposto = $pedidoBO->BP_VL_PROD - $pedidoBO->BP_VL_DESC + $pedidoBO->BP_VL_OUT_DESP + $pedidoBO->BP_VL_FRETE;
//            $totalPedido = $totalPedidoSemImposto + $pedidoBO->BP_VL_IPI + $pedidoBO->BP_VL_ST;
            $totalPedido = $pedidoBO->BP_TOTAL_PEDIDO;

            $totalPedido = $tipoPedido == "P" ? $totalPedido : $totalPedidoSemImposto;

            $pedidoItemBOList = ManagerBO::getList(PedidoItemBO::Class, "BQ_COD_PED='" . $pedidoBO->BP_CODIGO . "' ORDER BY BQ_NUM_PRODUTO");

//            $pedidoItemBOList = ManagerBO::getList(PedidoItemBO::Class, "BQ_COD_PED='" . $pedidoBO->BP_CODIGO . "' LEFT JOIN esao ON ESAO_FILIAL=BQ_FILIAL AND ESAO_COD_PRO=BQ_COD_PRODUTO ORDER BY BQ_NUM_PRODUTO");
//            $expression .= "LEFT JOIN esao ON ESAO_FILIAL=BQ_FILIAL AND ESAO_COD_PRO=BQ_COD_PRODUTO ";
//            $expression .= "WHERE BQ_COD_PED='" . $ret->BP_CODIGO . "' ";
//            $expression .= "ORDER BY ESAO_NUM_PROD";
            //
            //Cliente
            //
            $clienteBO = ManagerBO::findByExpression(ParceiroBO::Class, "AN_CODIGO='" . $pedidoBO->BP_COD_CLI_FOR . "'");

            //
            // Vendedor
            //       
            $vendedorBO = ManagerBO::findByExpression(ParceiroBO::class, "AN_CODIGO = '" . $pedidoBO->BP_COD_COMP_VEND . "'");

            if ($pedidoBO->BP_COD_TRANSP != null) {

                $transportadoraBO = ManagerBO::findByExpression(ParceiroBO::class, "AN_CODIGO = '" . $pedidoBO->BP_COD_TRANSP . "'");

                $dadosTransportadora = ($transportadoraBO != null ? ($transportadoraBO->AN_NOME_FANTASIA != null ? $transportadoraBO->AN_NOME_FANTASIA : $transportadoraBO->AN_NOME) . ' Bairro: ' . $transportadoraBO->AN_BAIRRO . ' - ' . $transportadoraBO->AN_CIDADE : '');
            } else {

                $dadosTransportadora = "FROTA PROPRIA CRIS AGUA";
            }

            //
            // Volumes
            //
            $volumes = $pedidoBO->BP_VOLUMES;

            $condPgtoBO = ManagerBO::findByExpression(CondPgtoBO::class, "AB_COD_CON_PAG = '" . $pedidoBO->BP_COD_COND_PGTO . "'");

            $descCondPgto = $condPgtoBO->AB_DES_CON_PAG;

            $contaCorrenteBO = ManagerBO::findByExpression(ContaCorrenteBO::Class, "FIAF_CODIGO='" . $pedidoBO->BP_COD_FORMA_PGTO . "'");

            $descContaCorrente = $contaCorrenteBO->FIAF_DESCRICAO;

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
            $pdf->SetMargins($PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $PDF_MARGIN_RIGHT);
            $pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
            $pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
            $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
            $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

            $pdf->AddPage();

            //
            $pdf->SetFontSize(9);

            $PDF_MARGIN_TOP = $INC;
            $html = ($pedidoBO->BP_COD_CENARIO_IMP == "1367804403") ? '<b>Orçamento Nº ' . $pedidoBO->BP_NUM_PED . '</b>' : '<b>Pedido de Venda Nº ' . $pedidoBO->BP_NUM_PED . '</b>';
            $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'L');

            $PDF_MARGIN_TOP += $INC;

            $html = 'Dt. Emissão: ' . DateUtilities::format($pedidoBO->BP_DT_EMISSAO, 'd/m/Y') . ' Dt. Entrega: ' . DateUtilities::format($pedidoBO->BP_DT_ENTREGA, 'd/m/Y');

            $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'L');

            $PDF_MARGIN_TOP += $INC;
            $html = 'Razão Social: ' . $clienteBO->AN_NOME;
            $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'L');

            $PDF_MARGIN_TOP += $INC;
            $html = '<b>Nome Fantasia: ' . $clienteBO->AN_NOME_FANTASIA . "</b>";
            $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'L');

            $PDF_MARGIN_TOP += $INC;
            $html = 'CNPJ: ' . $clienteBO->AN_CNPJ_CPF . ' - IE: ' . $clienteBO->AN_IE_RG;
            $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'L');

            $PDF_MARGIN_TOP += $INC;
            $html = $clienteBO->AN_ENDERECO . ', ' . $clienteBO->AN_NUMERO . ' - ' . $clienteBO->AN_BAIRRO;
            $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'L');

            $PDF_MARGIN_TOP += $INC;
            $html = str_replace('(' . $clienteBO->AN_COD_UF . ')', '', $clienteBO->AN_CIDADE) . ' - ' . $clienteBO->AN_COD_UF . ' - CEP:' . $clienteBO->AN_CEP_NUMERO;
            $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'L');

            $PDF_MARGIN_TOP += $INC;

            $html = '<b>Telefone: ' . $clienteBO->AN_FONE1 . ' / ' . $clienteBO->AN_FONE2 . '</b>';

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
            //$pdf->Image($_SESSION["ROOT_PATH"] . '/img/logo-crisagua.png', $PDF_MARGIN_LEFT + 140, 4, 20, 15, 'PNG');
			//$pdf->Image('https://www.vsisolucoes.com.br/clientes/crisagua/img/logo-crisagua.png', $PDF_MARGIN_LEFT + 140, 4, 20, 15, 'PNG');
			$pdf->Image($_SERVER['DOCUMENT_ROOT'] . '/clientes/crisagua/img/logo-crisagua.png', $PDF_MARGIN_LEFT + 140, 4, 20, 15, 'PNG');
			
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
            //$html = 'Telefone: (11) 4412-7291';
            $html = 'Telefone: ' . $vendedorBO->AN_FONE1;
            $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'R');

            $PDF_MARGIN_TOP += $INC;
            $html = 'Email: ' . $vendedorBO->AN_EMAIL;
            $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'R');

            $PDF_MARGIN_TOP += $INC;
            $html = '<b>Vendedor: </b>' . $vendedorBO->AN_NOME;
            $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'R');

            //
            //
            //
            $PDF_MARGIN_TOP += $INC + 12;
            $html = '<b>Itens do Pedido de Venda</b>';
            $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'L');

            //$html = '<b>Peso: Bruto ' . NumberUtilities::format($pedido->frete->peso_bruto, 3) . 'Kg; Liquido ' . NumberUtilities::format($pedido->frete->peso_liquido, 3) . 'Kg; Volumes ' . $volumes . '</b>';
            $html = '<b>Peso: Bruto ' . NumberUtilities::format($pedidoBO->BP_PESO_BRUTO, 3) . 'Kg; Liquido ' . NumberUtilities::format($pedidoBO->BP_PESO_LIQUIDO, 3) . 'Kg; Volumes ' . $volumes . '</b>';
            $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'R');

            $line = 1;
            $PDF_MARGIN_TOP += $INC;
            $html = '';
            $html .= '<table width="520" border="0" cellpadding="1" cellspacing="1">';
            $html .= '  <tr>';
            $html .= '      <td bgcolor="#FFAE4E" width="50"><strong>Cód.</strong></td>';
            $html .= '      <td bgcolor="#FFAE4E" width="335"><strong>Descrição</strong></td>';
            $html .= '      <td bgcolor="#FFAE4E" width="35" align="right" ><strong>Qtd.</strong></td>';
            $html .= '      <td bgcolor="#FFAE4E" width="35" ><strong>Und.</strong></td>';
            $html .= '      <td bgcolor="#FFAE4E" align="right" ><strong>Valor Unit.</strong></td>';
            $html .= '      <td bgcolor="#FFAE4E" align="right"><strong>Desconto</strong></td>';
            $html .= '      <td bgcolor="#FFAE4E"><strong>NCM</strong></td>';
            $html .= '      <td bgcolor="#FFAE4E" align="right"><strong>Valor Total</strong></td>';
            $html .= '  </tr>';

            foreach ($pedidoItemBOList as $itemBO) {

                $produtoBO = ManagerBO::findByExpression(ProdutoBO::Class, "ESAO_COD_PRO='" . $itemBO["BQ_COD_PRODUTO"] . "'");

                $obsItem = $itemBO["BQ_OBS"];

                if ($obsItem != null) {
                    $obsItem = '<br><i>' . $obsItem . '</i>';
                }

                $precoTotal = $tipoPedido == "P" ? $itemBO["BQ_PRC_TOTAL"] : $itemBO["BQ_QTD_TOTAL"] * $itemBO["BQ_PRC_UNIT"];

                $html .= '  <tr>';
                $html .= '  <td bgcolor="#FFF4E8" align="center">' . $produtoBO->ESAO_NUM_PROD . '</td>';
                $html .= '  <td bgcolor="#FFF4E8" >' . $produtoBO->ESAO_DESCRICAO . $obsItem . '</td>';
                $html .= '  <td bgcolor="#FFF4E8" align="right">' . $itemBO["BQ_QTD_TOTAL"] . '</td>';
                $html .= '  <td bgcolor="#FFF4E8" >' . $produtoBO->ESAO_COD_UNI_MED . '</td>';
                $html .= '  <td bgcolor="#FFF4E8" align="right">' . NumberUtilities::format($itemBO["BQ_PRC_UNIT"], 2) . '</td>';
                $html .= '  <td bgcolor="#FFF4E8" align="right">' . NumberUtilities::format($itemBO["BQ_DESCONTO_VALOR"], 2) . '</td>';
                $html .= '  <td bgcolor="#FFF4E8" >' . $produtoBO->ESAO_NCM_PROD . '</td>';
                $html .= '  <td bgcolor="#FFF4E8" align="right">' . NumberUtilities::format($precoTotal, 2) . '</td>';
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
                $html .= '  <b>Condição de Pagamento: </b>' . $descCondPgto . ", <b>Forma de Pagamento: </b>" . $descContaCorrente;
                $html .= '<br>';
            }

            if ($pedidoBO->BP_STATUS != "00") {
                $listaParcelas = explode(";", $pedidoBO->BP_PARCELAS);

                $html .= '  <table border="0" cellpadding="1" cellspacing="1">';
                $html .= '      <tr>';
                $html .= '          <td width="60" align="right" bgcolor="#FFE1BC"><strong>Parcela</strong></td>';
                foreach ($listaParcelas as $parcelas) {

                    $parcela = explode("-", $parcelas);

                    $html .= '      <td bgcolor="#FFF4E8" width="60" align="right">' . str_replace("Parcela: ", "", $parcela[0]) . '</td>';
                }
                $html .= '      </tr>';

                $html .= '      <tr>';
                $html .= '          <td width="60" align="right" bgcolor="#FFE1BC"><strong>Vencto.</strong></td>';
                foreach ($listaParcelas as $parcelas) {

                    $parcela = explode("-", $parcelas);

                    $html .= '      <td bgcolor="#FFF4E8" width="60" align="right">' . DateUtilities::format(str_replace("Vencimento: ", "", $parcela[1]), 'd/m/y') . '</td>';
                }
                $html .= '      </tr>';
                $html .= '      <tr>';
                $html .= '          <td width="60" align="right" bgcolor="#FFE1BC"><strong>Valor</strong></td>';
                foreach ($listaParcelas as $parcelas) {

                    $parcela = explode("-", $parcelas);
                    $html .= '      <td bgcolor="#FFF4E8" width="60" align="right">' . str_replace("Valor: ", "", $parcela[2]) . '</td>';
                }

                $html .= '      </tr>';

                $html .= '  </table>';
            }

            if ($clienteBO->AN_ENDERECO_ENTREGA != null) {
                $html .= '  <br><br>';
                $html .= '  <b>Endereço de Entrega:</b> ' . $clienteBO->AN_ENDERECO_ENTREGA;
            }

            if ($pedidoBO->BP_OBS != null) {
                $html .= '  <br>';
                $html .= '  <b>Observações:</b> ' . $pedidoBO->BP_OBS;
            }

            $html .= '      </td>';
            $html .= '      <td align="right" colspan="2"><strong>SubTotal:</strong></td>';
            $html .= '      <td bgcolor="#FFF4E8" align="right">' . NumberUtilities::format($pedidoBO->BP_VL_PROD, 2) . '</td>';
            $html .= '  </tr>';

            //
            //
            //
            $line++;
            if ($pedidoBO->BP_VL_FRETE != 0) {
                $html .= '  <tr>';
                $html .= '      <td align="right" colspan="2"><strong>Frete:</strong></td>';
                $html .= '      <td bgcolor="#FFF4E8" align="right">' . NumberUtilities::format($pedidoBO->BP_VL_FRETE, 2) . '</td>';
                $html .= '  </tr>';
            }

            $line++;
            if ($pedidoBO->BP_VL_OUT_DESP != 0) {
                $html .= '  <tr>';
                $html .= '      <td align="right" colspan="2"><strong>Outras Desp.:</strong></td>';
                $html .= '      <td bgcolor="#FFF4E8" align="right">' . NumberUtilities::format($pedidoBO->BP_VL_OUT_DESP, 2) . '</td>';
                $html .= '  </tr>';
            }

            if ($tipoPedido == "P") {
                $line++;
                if ($pedidoBO->BP_VL_IPI != 0) {
                    $html .= '  <tr>';
                    $html .= '      <td align="right" colspan="2"><strong>IPI:</strong></td>';
                    $html .= '      <td bgcolor="#FFF4E8" align="right">' . NumberUtilities::format($pedidoBO->BP_VL_IPI, 2) . '</td>';
                    $html .= '  </tr>';
                }

                $line++;
                if ($pedidoBO->BP_VL_ST != 0) {
                    $html .= '  <tr>';
                    $html .= '      <td align="right" colspan="2"><strong>ICMS ST:</strong></td>';
                    $html .= '      <td bgcolor="#FFF4E8" align="right">' . NumberUtilities::format($pedidoBO->BP_VL_ST, 2) . '</td>';
                    $html .= '  </tr>';
                }
            }

            $line++;
            if ($pedidoBO->BP_VL_DESC != 0) {
                $html .= '  <tr>';
                $html .= '      <td align="right" colspan="2"><strong>Desconto:</strong></td>';
                $html .= '      <td bgcolor="#FFF4E8" align="right">(' . NumberUtilities::format($pedidoBO->BP_VL_DESC, 2) . ')</td>';
                $html .= '  </tr>';
            }


//            $line++;
//            $html .= '  <tr>';
//            $html .= '      <td align="right" colspan="2"><strong>Total:</strong></td>';
//            $html .= '      <td bgcolor="#FFF4E8" align="right"><strong>' . NumberUtilities::format($pedidoBO->BP_TOTAL_PEDIDO, 2) . '</strong></td>';
//            $html .= '  </tr>';

            $line++;
            $html .= '  <tr>';
            $html .= '      <td align="right" colspan="2"><strong>Total:</strong></td>';
            $html .= '      <td bgcolor="#FFF4E8" align="right"><strong>' . NumberUtilities::format($totalPedido, 2) . '</strong></td>';
            $html .= '  </tr>';
//
            $html .= '</table>';

            $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'L');

            //
            //
            //
            $PDF_MARGIN_TOP += $line * $INC;

            if ($PDF_MARGIN_TOP >= 136) {

                $PDF_MARGIN_TOP = 136;

                $html = "...";

                $pdf->writeHTMLCell(0, 0, 0, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'L');
            }

            $file = uniqid();

            $absFile = $_SESSION["ROOT_PATH_ABS"] . "/tmp/$file.pdf";

            $pdf->Output($absFile, 'F');

            $file = $_SESSION["ROOT_PATH"] . "/tmp/$file.pdf";

            //
            //
            //
            $body = str_replace("{NUMERO}", $code, CustomUtilities::getParameterValue("PARAM_0004"));

            if (!StringUtilities::isEmptyOrNull($clienteBO->AN_CONTATO)) {
                $body = str_replace("{NOME}", ucwords($clienteBO->AN_CONTATO), $body);
            }

            if (!StringUtilities::isEmptyOrNull($clienteBO->AN_NOME_FANTASIA)) {
                $body = str_replace("{NOME}", ucwords($clienteBO->AN_NOME_FANTASIA), $body);
            }

            //
            //
            //
            $ret = array(
                //"to" => $cliente->email,
                "to" => $clienteBO->AN_EMAIL,
                //"cc" => $vendedorBO->AN_EMAIL,
                "cc" => $vendedorBO->AN_EMAIL,
                "subject" => str_replace("{NUMERO}", $code, CustomUtilities::getParameterValue("PARAM_0003")),
                "body" => $body,
                "attachment1" => $file,
                "attachment2" => $absFile,
            );
        }


        JSonUtilities::encode("OK", $ret);

//        JSonUtilities::encode($ret == null ? "Pedido não encontrado" : "OK", $ret);
    }

    public function sendmail() {

        try {

            $para = $_REQUEST["mail-pedido-popup-para"];
            $cc = $_REQUEST["mail-pedido-popup-cc"];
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

            if (!StringUtilities::isEmptyOrNull($cc)) {
                $mail->AddCC($cc);
            }

            //$corpo = $corpo . '<br><br><img src="http://crisagua.vsisolucoes.com.br/img/mail-sign.jpg" />'; 

            $mail->Body = nl2br($corpo);

            $ret = $mail->Send();

            //if (!$mail->Send()) {
            if (!$ret) {
                $ret = $mail->ErrorInfo;
            } else {
                $ret = null;
            }
        } catch (Exception $ex) {
            $ret = $ex->getMessage();
        }

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
        //var_dump($ret);
    }

//    public function report() {
//
//        $code = $_REQUEST['imprimir-pedido-popup-numero'];
//
////        define("OMIE_APP_KEY", CustomUtilities::getParameterValue("PARAM_0001"));
////        define("OMIE_APP_SECRET", CustomUtilities::getParameterValue("PARAM_0002"));
//
//        $_SESSION["OMIE_APP_KEY"] = CustomUtilities::getParameterValue("PARAM_0001");
//        $_SESSION["OMIE_APP_SECRET"] = CustomUtilities::getParameterValue("PARAM_0002");
//
////        //
////        // Pedido/Item
////        //
////        $pedidoVendaProdutoSoapClient = new PedidoVendaProdutoSoapClient();
////
////        $pvpConsultarRequest = new pvpConsultarRequest();
////        $pvpConsultarRequest->numero_pedido = $code;
////
////        $pvpConsultarRequest = $pedidoVendaProdutoSoapClient->ConsultarPedido($pvpConsultarRequest);
////
////        $pedido = $pvpConsultarRequest->pedido_venda_produto;
//
//        $pedidoBO = ManagerBO::findByExpression(PedidoBO::Class, "BP_NUM_PED='" . $code . "'");
//        //$pedidoBO = ManagerBO::findByExpression(PedidoBO::Class, "BP_CODIGO='" . $code . "'");
//
//        $pedidoItemBOList = ManagerBO::getList(PedidoItemBO::Class, "BQ_COD_PED='" . $pedidoBO->BP_CODIGO . "'");
//
//        //
//        // Cliente
//        //
////        $clientesCadastroSoapClient = new ClientesCadastroSoapClient();
////
////        $clientes_cadastro_chave = new clientes_cadastro_chave();
////        $clientes_cadastro_chave->codigo_cliente_omie = $pedido->cabecalho->codigo_cliente;
////
////        $cliente = $clientesCadastroSoapClient->ConsultarCliente($clientes_cadastro_chave);
////
////        $enderecoEntrega = $cliente->enderecoEntrega;
////        &enderecoEntrega = $clientes
////        
//        //$cliente = ManagerBO::findByExpression(ParceiroBO::Class, "AN_CODIGO='" . $pedido->cabecalho->codigo_cliente . "'");
//        $clienteBO = ManagerBO::findByExpression(ParceiroBO::Class, "AN_CODIGO='" . $pedidoBO->BP_COD_CLI_FOR . "'");
//
//        //
//        // Vendedor
//        //
//        //if ($pedido->informacoes_adicionais->codVend != null) {
//        //$vendedorBO = ManagerBO::findByExpression(ParceiroBO::class, "AN_CODIGO = '" . $pedido->informacoes_adicionais->codVend . "'");
//        $vendedorBO = ManagerBO::findByExpression(ParceiroBO::class, "AN_CODIGO = '" . $pedidoBO->BP_COD_COMP_VEND . "'");
//        //}
//        //
//        // Transportadora
//        //
//        //if ($pedido->frete->codigo_transportadora != null) {
//        if ($pedidoBO->BP_COD_TRANSP != null) {
//
////            //$clientes_cadastro_chave->codigo_cliente_omie = $pedido->frete->codigo_transportadora;
////            ///$transportadora = $clientesCadastroSoapClient->ConsultarCliente($clientes_cadastro_chave);
////            //$dadosTransportadora = ($transportadora != null ? ($transportadora->nome_fantasia != null ? $transportadora->nome_fantasia : $transportadora->razao_social) . ' Bairro: ' . $transportadora->bairro . ' - ' . $transportadora->cidade : '');
////            $transportadoraBO = ManagerBO::findByExpression(ParceiroBO::class, "AN_CODIGO = '" . $pedido->frete->codigo_transportadora . "'");
//            $transportadoraBO = ManagerBO::findByExpression(ParceiroBO::class, "AN_CODIGO = '" . $pedidoBO->BP_COD_TRANSP . "'");
//
//            $dadosTransportadora = ($transportadoraBO != null ? ($transportadoraBO->AN_NOME_FANTASIA != null ? $transportadoraBO->AN_NOME_FANTASIA : $transportadoraBO->AN_NOME) . ' Bairro: ' . $transportadoraBO->AN_BAIRRO . ' - ' . $transportadoraBO->AN_CIDADE : '');
//        } else {
//
//            $dadosTransportadora = "FROTA PROPRIA CRIS AGUA";
//
////            $tags = $cliente->tags;
////
////            foreach ($tags as $tag) {
////                if (strpos($tag->tag, 'TP.') !== false) {
////                    $dadosTransportadora = $tag->tag;
////
////                    break;
////                }
////            }
//        }
//
//        //
//        // Volumes
//        //
//        //$volumes = $pedido->frete->quantidade_volumes;
//        $volumes = $pedidoBO->BP_VOLUMES;
//
////        if ($volumes == null) {
////            foreach ($pedido->det as $item) {
////                $volumes += $item->produto->quantidade;
////            }
////        }
////        foreach ($pedido->det as $item) {
////                $pesoLiquido += $item->produto->quantidade;
////            }
////            
//        //
//        // Cond Pgto
//        //
//////        $pagina = 1;
//////
//////        $formasPagVendasSoapClient = new FormasPagVendasSoapClient();
//////
//////        $venparListarRequest = new venparListarRequest();
//////        $venparListarRequest->pagina = $pagina;
//////
//////        $venparListarResponse = $formasPagVendasSoapClient->ListarFormasPagVendas($venparListarRequest);
//////
//////        $paginas = $venparListarResponse->total_de_paginas;
//////
//////        $descCondPgto = null;
//////
//////        do {
//////            $cadastros = $venparListarResponse->cadastros;
//////
//////            foreach ($cadastros as $cadastro) {
//////                if ($cadastro->cCodigo == $pedido->cabecalho->codigo_parcela) {
//////                    $descCondPgto = $cadastro->cDescricao;
//////                    break;
//////                }
//////            }
//////
//////            if ($descCondPgto != null) {
//////                break;
//////            }
//////
//////            $pagina++;
//////
//////            if ($pagina > $paginas) {
//////                break;
//////            }
//////
//////            $venparListarRequest->pagina = $pagina;
//////
//////            $venparListarResponse = $formasPagVendasSoapClient->ListarFormasPagVendas($venparListarRequest);
//////            
//////        } while (true);
////
////        $condPgtoBO = ManagerBO::findByExpression(CondPgtoBO::class, "AB_COD_CON_PAG = '" . $pedido->cabecalho->codigo_parcela . "'");
//        $condPgtoBO = ManagerBO::findByExpression(CondPgtoBO::class, "AB_COD_CON_PAG = '" . $pedidoBO->BP_COD_COND_PGTO . "'");
//
//        $descCondPgto = $condPgtoBO->AB_DES_CON_PAG;
//
//        //
//        // Conta Corrente
//        //
//////        $contaCorrenteCadastroSoapClient = new ContaCorrenteCadastroSoapClient();
//////
//////        $fin_conta_corrente_chave = new fin_conta_corrente_chave();
//////        $fin_conta_corrente_chave->nCodCC = $pedido->informacoes_adicionais->codigo_conta_corrente;
//////
//////        $fin_conta_corrente_cadastro = $contaCorrenteCadastroSoapClient->ConsultarContaCorrente($fin_conta_corrente_chave);
//////
//////        $contaCorrente = $fin_conta_corrente_cadastro->descricao;        
////
////        $contaCorrente = ManagerBO::findByExpression(ContaCorrenteBO::Class, "FIAF_CODIGO='" . $pedido->informacoes_adicionais->codigo_conta_corrente . "'");
//        $contaCorrenteBO = ManagerBO::findByExpression(ContaCorrenteBO::Class, "FIAF_CODIGO='" . $pedidoBO->BP_COD_FORMA_PGTO . "'");
//
//        $descContaCorrente = $contaCorrenteBO->FIAF_DESCRICAO;
//
//        //
//        // Cria o PDF
//        //
//        $PDF_MARGIN_TOP = 2;
//        $PDF_MARGIN_LEFT = 2;
//        $PDF_MARGIN_RIGHT = 2;
//        $BORDER = 0;
//        $INC = 4;
//
//        $pdf = new CustomReport(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
//        $pdf->SetCreator(PDF_CREATOR);
//        $pdf->SetTitle('');
//        $pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE, PDF_HEADER_STRING);
//        $pdf->SetMargins($PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $PDF_MARGIN_RIGHT);
//        $pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
//        $pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
//        $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
//        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
//
//        $pdf->AddPage();
//
//        //
//        $pdf->SetFontSize(9);
//
//        $PDF_MARGIN_TOP = $INC;
//        //$html = ($pedido->cabecalho->codigo_cenario_impostos == "1367804403") ? '<b>Orçamento Nº ' . $pedido->cabecalho->numero_pedido . '</b>' : '<b>Pedido de Venda Nº ' . $pedido->cabecalho->numero_pedido . '</b>';
//        $html = ($pedidoBO->BP_COD_CENARIO_IMP == "1367804403") ? '<b>Orçamento Nº ' . $pedidoBO->BP_NUM_PED . '</b>' : '<b>Pedido de Venda Nº ' . $pedidoBO->BP_NUM_PED . '</b>';
//        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'L');
//
//        $PDF_MARGIN_TOP += $INC;
//        //$html = 'Dt. Emissão: ' . $pedido->infoCadastro->dInc . ' Dt. Entrega: ' . $pedido->cabecalho->data_previsao;
////        $html = 'Dt. Emissão: ' . $pedidoBO->BP_DT_EMISSAO . ' Dt. Entrega: ' . $pedidoBO->BP_DT_ENTREGA;
//
//        $html = 'Dt. Emissão: ' . DateUtilities::format($pedidoBO->BP_DT_EMISSAO, 'd/m/Y') . ' Dt. Entrega: ' . DateUtilities::format($pedidoBO->BP_DT_ENTREGA, 'd/m/Y');
//
//        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'L');
//
//        $PDF_MARGIN_TOP += $INC;
//        $html = 'Razão Social: ' . $clienteBO->AN_NOME;
//        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'L');
//
//        $PDF_MARGIN_TOP += $INC;
//        $html = '<b>Nome Fantasia: ' . $clienteBO->AN_NOME_FANTASIA . "</b>";
//        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'L');
//
//        $PDF_MARGIN_TOP += $INC;
//        $html = 'CNPJ: ' . $clienteBO->AN_CNPJ_CPF . ' - IE: ' . $clienteBO->AN_IE_RG;
//        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'L');
//
//        $PDF_MARGIN_TOP += $INC;
//        $html = $clienteBO->AN_ENDERECO . ', ' . $clienteBO->AN_NUMERO . ' - ' . $clienteBO->AN_BAIRRO;
//        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'L');
//
//        $PDF_MARGIN_TOP += $INC;
//        $html = str_replace('(' . $clienteBO->AN_COD_UF . ')', '', $clienteBO->AN_CIDADE) . ' - ' . $clienteBO->AN_COD_UF . ' - CEP:' . $clienteBO->AN_CEP_NUMERO;
//        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'L');
//
//        $PDF_MARGIN_TOP += $INC;
//
//        $html = '<b>Telefone: ' . $clienteBO->AN_FONE1 . ' / ' . $clienteBO->AN_FONE2 . '</b>';
//
////        $html = '<b>';
////        if($clienteBO->AN_FONE1 != null){
////            $html = 'Telefone: ' . $clienteBO->AN_FONE1 . ' ';
////        }
////         
////        if($clienteBO->AN_FONE2 != null){
////            $html = 'Telefone: ' . $clienteBO->AN_FONE2 . ' ';
////        }
////        $html = '</b>';
//
//        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'L');
//
//        $PDF_MARGIN_TOP += $INC + 4;
//        $html = '<b>Dados da Transportadora</b>';
//        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'L');
//
//        $PDF_MARGIN_TOP += $INC;
//        $html = 'Transportador: ' . $dadosTransportadora;
//        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'L');
//
//        //
//        //
//        //
//        $pdf->Image($_SESSION["ROOT_PATH"] . '/img/logo-crisagua.png', $PDF_MARGIN_LEFT + 140, 4, 20, 15, 'PNG');
//
//        $PDF_MARGIN_TOP = $INC;
//        $html = '<b>CRISAGUA DO BRASIL</b>';
//        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'R');
//
//        $PDF_MARGIN_TOP += $INC;
//        $html = '<b>www.crisagua.ind.br</b>';
//        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'R');
//
//        $PDF_MARGIN_TOP += $INC;
//        $html = 'CNPJ: 04.442.598/0001-20';
//        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'R');
//
//        $PDF_MARGIN_TOP += $INC;
//        $html = 'IE: 190.153.131.110';
//        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'R');
//
//        $PDF_MARGIN_TOP += $INC;
//        $html = 'R. JOAO PAULINO DOS SANTOS, 150 - ATIBAIA JARDIM';
//        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'R');
//
//        $PDF_MARGIN_TOP += $INC;
//        $html = 'ATIBAIA - SP - CEP: 12942-650';
//        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'R');
//
//        $PDF_MARGIN_TOP += $INC;
//        //$html = 'Telefone: (11) 4412-7291';
//        $html = 'Telefone: ' . $vendedorBO->AN_FONE1;
//        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'R');
//
//        $PDF_MARGIN_TOP += $INC;
//        $html = 'Email: ' . $vendedorBO->AN_EMAIL;
//        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'R');
//
//        $PDF_MARGIN_TOP += $INC;
//        $html = '<b>Vendedor: </b>' . $vendedorBO->AN_NOME;
//        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'R');
//
//        //
//        //
//        //
//        $PDF_MARGIN_TOP += $INC + 12;
//        $html = '<b>Itens do Pedido de Venda</b>';
//        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'L');
//
//        //$html = '<b>Peso: Bruto ' . NumberUtilities::format($pedido->frete->peso_bruto, 3) . 'Kg; Liquido ' . NumberUtilities::format($pedido->frete->peso_liquido, 3) . 'Kg; Volumes ' . $volumes . '</b>';
//        $html = '<b>Peso: Bruto ' . NumberUtilities::format($pedidoBO->BP_PESO_BRUTO, 3) . 'Kg; Liquido ' . NumberUtilities::format($pedidoBO->BP_PESO_LIQUIDO, 3) . 'Kg; Volumes ' . $volumes . '</b>';
//        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'R');
//
//        $line = 1;
//        $PDF_MARGIN_TOP += $INC;
//        $html = '';
//        $html .= '<table width="520" border="0" cellpadding="1" cellspacing="1">';
//        $html .= '  <tr>';
//        $html .= '      <td bgcolor="#FFAE4E" width="50"><strong>Cód.</strong></td>';
//        $html .= '      <td bgcolor="#FFAE4E" width="335"><strong>Descrição</strong></td>';
//        $html .= '      <td bgcolor="#FFAE4E" width="35" align="right" ><strong>Qtd.</strong></td>';
//        $html .= '      <td bgcolor="#FFAE4E" width="35" ><strong>Und.</strong></td>';
//        $html .= '      <td bgcolor="#FFAE4E" align="right" ><strong>Valor Unit.</strong></td>';
//        $html .= '      <td bgcolor="#FFAE4E" align="right"><strong>Desconto</strong></td>';
//        $html .= '      <td bgcolor="#FFAE4E"><strong>NCM</strong></td>';
//        $html .= '      <td bgcolor="#FFAE4E" align="right"><strong>Valor Total</strong></td>';
//        $html .= '  </tr>';
//
//        //foreach ($pedido->det as $item) {
//        foreach ($pedidoItemBOList as $itemBO) {
//
//            $produtoBO = ManagerBO::findByExpression(ProdutoBO::Class, "ESAO_COD_PRO='" . $itemBO["BQ_COD_PRODUTO"] . "'");
//
//            //$obsItem = $item->observacao->obs_item;
//            $obsItem = $itemBO["BQ_OBS"];
//
//            if ($obsItem != null) {
//                $obsItem = '<br><i>' . $obsItem . '</i>';
//            }
//            
//
//            $html .= '  <tr>';
//            //$html .= '  <td bgcolor="#FFF4E8" align="center">' . $item->produto->codigo . '</td>';
////            $html .= '  <td bgcolor="#FFF4E8" align="center">' . $itemBO["BQ_COD_PRODUTO"] . '</td>';
//            $html .= '  <td bgcolor="#FFF4E8" align="center">' . $produtoBO->ESAO_NUM_PROD . '</td>';
//            //$html .= '  <td bgcolor="#FFF4E8" >' . $item->produto->descricao . $obsItem . '</td>';
////            $html .= '  <td bgcolor="#FFF4E8" >' . $itemBO["BQ_DESCRICAO"] . $obsItem . '</td>';
//            $html .= '  <td bgcolor="#FFF4E8" >' . $produtoBO->ESAO_DESCRICAO . $obsItem . '</td>';
//            //$html .= '  <td bgcolor="#FFF4E8" align="right">' . $item->produto->quantidade . '</td>';
//            $html .= '  <td bgcolor="#FFF4E8" align="right">' . $itemBO["BQ_QTD_TOTAL"] . '</td>';
//            //$html .= '  <td bgcolor="#FFF4E8" >' . $item->produto->unidade . '</td>';
//            $html .= '  <td bgcolor="#FFF4E8" >' . $produtoBO->ESAO_COD_UNI_MED . '</td>';
//            //$html .= '  <td bgcolor="#FFF4E8" align="right">' . NumberUtilities::format($item->produto->valor_unitario, 2) . '</td>';
//            $html .= '  <td bgcolor="#FFF4E8" align="right">' . NumberUtilities::format($itemBO["BQ_PRC_UNIT"], 2) . '</td>';
//            //$html .= '  <td bgcolor="#FFF4E8" align="right">' . NumberUtilities::format($item->produto->valor_desconto, 2) . '</td>';
//            $html .= '  <td bgcolor="#FFF4E8" align="right">' . NumberUtilities::format($itemBO["BQ_DESCONTO_VALOR"], 2) . '</td>';
//            //$html .= '  <td bgcolor="#FFF4E8" >' . $item->produto->ncm . '</td>';
//            $html .= '  <td bgcolor="#FFF4E8" >' . $produtoBO->ESAO_NCM_PROD . '</td>';
//            //$html .= '  <td bgcolor="#FFF4E8" align="right">' . NumberUtilities::format($item->produto->valor_total, 2) . '</td>';
//            $html .= '  <td bgcolor="#FFF4E8" align="right">' . NumberUtilities::format($itemBO["BQ_PRC_TOTAL"], 2) . '</td>';
//            $html .= '  </tr>';
//
//            $line++;
//        }
//
//        $line++;
//        $html .= '        <tr>';
//        $html .= '          <td>&nbsp;</td>';
//        $html .= '          <td>&nbsp;</td>';
//        $html .= '          <td>&nbsp;</td>';
//        $html .= '          <td>&nbsp;</td>';
//        $html .= '          <td>&nbsp;</td>';
//        $html .= '          <td>&nbsp;</td>';
//        $html .= '          <td>&nbsp;</td>';
//        $html .= '          <td>&nbsp;</td>';
//        $html .= '        </tr>';
//
//        //
//        //
//        //
//        $line++;
//        $html .= '  <tr>';
//        $html .= '      <td colspan="5" rowspan="7">';
//
//        if ($descCondPgto != null) {
//            $html .= '  <b>Condição de Pagamento: </b>' . $descCondPgto . ", <b>Forma de Pagamento: </b>" . $descContaCorrente;
//            $html .= '<br>';
//        }
//
////        $parcelas = str_split($pedidoBO->BP_PARCELAS);
//
//        $listaParcelas = explode(";", $pedidoBO->BP_PARCELAS);
//        
////        $listaParcelas = explode(";", "Parcela: 1 - Vencimento: 26/08/2020 - Valor: 676,67; Parcela: 2 - Vencimento: 26/08/2020 - Valor: 676,67");
//
//        $html .= '  <table border="0" cellpadding="1" cellspacing="1">';
//        $html .= '      <tr>';
//        $html .= '          <td width="60" align="right" bgcolor="#FFE1BC"><strong>Parcela</strong></td>';
//        foreach ($listaParcelas as $parcelas) {
//
////            $parcela = explode(",", $parcelas);
//            
////            $parcela = str_replace("Valor: ","",$parcelas);
////            $parcela = str_replace("Parcela: ","",$parcela);
////            $parcela = str_replace("Vencimento: ","",$parcela);
//            
//            $parcela = explode("-", $parcelas);
//            
//            $html .= '      <td bgcolor="#FFF4E8" width="60" align="right">' . str_replace("Parcela: ","",$parcela[0]) . '</td>';
//        }
//        $html .= '      </tr>';
//
//        $html .= '      <tr>';
//        $html .= '          <td width="60" align="right" bgcolor="#FFE1BC"><strong>Vencto.</strong></td>';
//        foreach ($listaParcelas as $parcelas) {
//            
////            $parcela = str_replace("Valor: ","",$parcelas);
////            $parcela = str_replace("Parcela: ","",$parcela);
////            $parcela = str_replace("Vencimento: ","",$parcela);
//            
//            $parcela = explode("-", $parcelas);
//            
////            $parcela = explode(",", $parcelas);
//            $html .= '      <td bgcolor="#FFF4E8" width="60" align="right">' . DateUtilities::format(str_replace("Vencimento: ","",$parcela[1]), 'd/m/y') . '</td>';
//        }
//        $html .= '      </tr>';
//        $html .= '      <tr>';
//        $html .= '          <td width="60" align="right" bgcolor="#FFE1BC"><strong>Valor</strong></td>';
//        foreach ($listaParcelas as $parcelas) {
////            $parcela = str_replace("Valor: ","",$parcelas);
////            $parcela = str_replace("Parcela: ","",$parcela);
////            $parcela = str_replace("Vencimento: ","",$parcela);
//            
//            $parcela = explode("-", $parcelas);
////            $parcela = explode(",", $parcelas);
////            $html .= '      <td bgcolor="#FFF4E8" width="60" align="right">' . str_replace("Valor: ","",$parcela[2]) . '</td>';
//            $html .= '      <td bgcolor="#FFF4E8" width="60" align="right">' . str_replace("Valor: ","",$parcela[2]) . '</td>';
//        }
//        $html .= '      </tr>';
//
//        $html .= '  </table>';
//
////        if ($pedido->lista_parcelas->parcela != null) {
////            $html .= '  <table border="0" cellpadding="1" cellspacing="1">';
////            $html .= '      <tr>';
////            $html .= '          <td width="60" align="right" bgcolor="#FFE1BC"><strong>Parcela</strong></td>';
////            foreach ($pedido->lista_parcelas->parcela as $parcela) {
////                $html .= '      <td bgcolor="#FFF4E8" width="60" align="right">' . $parcela->numero_parcela . '</td>';
////            }
////            $html .= '      </tr>';
////            $html .= '      <tr>';
////            $html .= '          <td width="60" align="right" bgcolor="#FFE1BC"><strong>Vencto.</strong></td>';
////            foreach ($pedido->lista_parcelas->parcela as $parcela) {
////                $html .= '      <td bgcolor="#FFF4E8" width="60" align="right">' . DateUtilities::format($parcela->data_vencimento, 'd/m/y') . '</td>';
////            }
////            $html .= '      </tr>';
////            $html .= '      <tr>';
////            $html .= '          <td width="60" align="right" bgcolor="#FFE1BC"><strong>Valor</strong></td>';
////            foreach ($pedido->lista_parcelas->parcela as $parcela) {
////                $html .= '      <td bgcolor="#FFF4E8" width="60" align="right">' . NumberUtilities::format($parcela->valor, 2) . '</td>';
////            }
////            $html .= '      </tr>';
////            $html .= '  </table>';
////        }
////        if ($enderecoEntrega->entEndereco != null) {
////            $html .= '  <br><br>';
////            $html .= '  <b>Endereço de Entrega:</b> ' . $enderecoEntrega->entEndereco . ', ' . $enderecoEntrega->entNumero . ', ' . $enderecoEntrega->entBairro . ', ' . $enderecoEntrega->entCidade;
////        }
////        if ($cliente->AN_ENDERECO != null) {
////            $html .= '  <br><br>';
////            $html .= '  <b>Endereço de Entrega:</b> ' . $cliente->AN_ENDERECO . ', ' . $cliente->AN_NUMERO . ', ' . $cliente->AN_BAIRRO . ', ' . $cliente->AN_CIDADE;
////        }
//
//        if ($clienteBO->AN_ENDERECO_ENTREGA != null) {
//            $html .= '  <br><br>';
//            $html .= '  <b>Endereço de Entrega:</b> ' . $clienteBO->AN_ENDERECO_ENTREGA;
//        }
//
//        //if ($pedido->observacoes->obs_venda != null) {
//        if ($pedidoBO->BP_OBS != null) {
//            $html .= '  <br>';
//            //$html .= '  <b>Observações:</b> ' . $pedido->observacoes->obs_venda;
//            $html .= '  <b>Observações:</b> ' . $pedidoBO->BP_OBS;
//        }
//
//        $html .= '      </td>';
//        $html .= '      <td align="right" colspan="2"><strong>SubTotal:</strong></td>';
//        //$html .= '      <td bgcolor="#FFF4E8" align="right">' . NumberUtilities::format($pedido->total_pedido->valor_mercadorias, 2) . '</td>';
//        $html .= '      <td bgcolor="#FFF4E8" align="right">' . NumberUtilities::format($pedidoBO->BP_VL_PROD, 2) . '</td>';
//        $html .= '  </tr>';
//
//        //
//        //
//        //
//        $line++;
//        //if ($pedido->frete->valor_frete != 0) {
//        if ($pedidoBO->BP_VL_FRETE != 0) {
//            $html .= '  <tr>';
//            $html .= '      <td align="right" colspan="2"><strong>Frete:</strong></td>';
//            //$html .= '      <td bgcolor="#FFF4E8" align="right">' . NumberUtilities::format($pedido->frete->valor_frete, 2) . '</td>';
//            $html .= '      <td bgcolor="#FFF4E8" align="right">' . NumberUtilities::format($pedidoBO->BP_VL_FRETE, 2) . '</td>';
//            $html .= '  </tr>';
//        }
//
//        $line++;
//        //if ($pedido->frete->outras_despesas != 0) {
//        if ($pedidoBO->BP_VL_OUT_DESP != 0) {
//            $html .= '  <tr>';
//            $html .= '      <td align="right" colspan="2"><strong>Outras Desp.:</strong></td>';
//            //$html .= '      <td bgcolor="#FFF4E8" align="right">' . NumberUtilities::format($pedido->frete->outras_despesas, 2) . '</td>';
//            $html .= '      <td bgcolor="#FFF4E8" align="right">' . NumberUtilities::format($pedidoBO->BP_VL_OUT_DESP, 2) . '</td>';
//            $html .= '  </tr>';
//        }
//
//        $line++;
//        //if ($pedido->total_pedido->valor_IPI != 0) {
//        if ($pedidoBO->BP_VL_IPI != 0) {
//            $html .= '  <tr>';
//            $html .= '      <td align="right" colspan="2"><strong>IPI:</strong></td>';
//            //$html .= '      <td bgcolor="#FFF4E8" align="right">' . NumberUtilities::format($pedido->total_pedido->valor_IPI, 2) . '</td>';
//            $html .= '      <td bgcolor="#FFF4E8" align="right">' . NumberUtilities::format($pedidoBO->BP_VL_IPI, 2) . '</td>';
//            $html .= '  </tr>';
//        }
//
//        $line++;
//        //if ($pedido->total_pedido->valor_st != 0) {
//        if ($pedidoBO->BP_VL_ST != 0) {
//            $html .= '  <tr>';
//            $html .= '      <td align="right" colspan="2"><strong>ICMS ST:</strong></td>';
//            //$html .= '      <td bgcolor="#FFF4E8" align="right">' . NumberUtilities::format($pedido->total_pedido->valor_st, 2) . '</td>';
//            $html .= '      <td bgcolor="#FFF4E8" align="right">' . NumberUtilities::format($pedidoBO->BP_VL_ST, 2) . '</td>';
//            $html .= '  </tr>';
//        }
//
//        $line++;
//        //if ($pedido->total_pedido->valor_descontos != 0) {
//        if ($pedidoBO->BP_VL_DESC != 0) {
//            $html .= '  <tr>';
//            $html .= '      <td align="right" colspan="2"><strong>Desconto:</strong></td>';
//            //$html .= '      <td bgcolor="#FFF4E8" align="right">(' . NumberUtilities::format($pedido->total_pedido->valor_descontos, 2) . ')</td>';
//            $html .= '      <td bgcolor="#FFF4E8" align="right">(' . NumberUtilities::format($pedidoBO->BP_VL_DESC, 2) . ')</td>';
//            $html .= '  </tr>';
//        }
//
//        $line++;
//        $html .= '  <tr>';
//        $html .= '      <td align="right" colspan="2"><strong>Total:</strong></td>';
//        //$html .= '      <td bgcolor="#FFF4E8" align="right"><strong>' . NumberUtilities::format($pedido->total_pedido->valor_total_pedido, 2) . '</strong></td>';
//        $html .= '      <td bgcolor="#FFF4E8" align="right"><strong>' . NumberUtilities::format($pedidoBO->BP_TOTAL_PEDIDO, 2) . '</strong></td>';
//        $html .= '  </tr>';
//
//        $html .= '</table>';
//
//        $pdf->writeHTMLCell(0, 0, $PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'L');
//
//        //
//        //
//        //
//        $PDF_MARGIN_TOP += $line * $INC;
//
//        if ($PDF_MARGIN_TOP >= 136) {
//
//            $PDF_MARGIN_TOP = 136;
//
//            $html = "...";
//
//            $pdf->writeHTMLCell(0, 0, 0, $PDF_MARGIN_TOP, $html, $BORDER, 0, false, true, 'L');
//        }
//
//        $file = uniqid();
//
//        $absFile = $_SESSION["ROOT_PATH_ABS"] . "/tmp/$file.pdf";
//
//        $pdf->Output($absFile, 'F');
//
//        $file = $_SESSION["ROOT_PATH"] . "/tmp/$file.pdf";
//
//        //
//        //
//        //
//        $body = str_replace("{NUMERO}", $code, CustomUtilities::getParameterValue("PARAM_0004"));
//
//        //if (!StringUtilities::isEmptyOrNull($cliente->contato)) {
//        if (!StringUtilities::isEmptyOrNull($clienteBO->AN_CONTATO)) {
//            //$body = str_replace("{NOME}", ucwords($cliente->contato), $body);
//            $body = str_replace("{NOME}", ucwords($clienteBO->AN_CONTATO), $body);
//        }
//
//        //if (!StringUtilities::isEmptyOrNull($cliente->nome_fantasia)) {
//        if (!StringUtilities::isEmptyOrNull($clienteBO->AN_NOME_FANTASIA)) {
//            //$body = str_replace("{NOME}", ucwords($cliente->nome_fantasia), $body);
//            $body = str_replace("{NOME}", ucwords($clienteBO->AN_NOME_FANTASIA), $body);
//        }
//
//        //
//        //
//        //
//        $ret = array(
//            //"to" => $cliente->email,
//            "to" => $clienteBO->AN_EMAIL,
//            //"cc" => $vendedorBO->AN_EMAIL,
//            "cc" => $vendedorBO->AN_EMAIL,
//            "subject" => str_replace("{NUMERO}", $code, CustomUtilities::getParameterValue("PARAM_0003")),
//            "body" => $body,
//            "attachment1" => $file,
//            "attachment2" => $absFile,
//        );
//
//        JSonUtilities::encode("OK", $ret);
//    }

    public function incluir() {

        $data = json_decode(file_get_contents('php://input'), true);

        //$usuarioBO = unserialize($_SESSION["USER"]);
        $_SESSION["STORE"] = 12;

        $codigoPedido = 0;

        ManagerBO::beginTransaction();

        $cliente = ManagerBO::findByExpression(ParceiroBO::Class, "AN_CODIGO='" . $data["cliForId"] . "'");

        $pedidoBO = new PedidoBO();
        //$pedidoBO->BP_FILIAL = 12;
        $pedidoBO->BP_CODIGO = null;
        $pedidoBO->BP_TIPO_CAD = $data["tipoCad"];
        $pedidoBO->BP_COD_CENARIO_IMP = $data["tipoCad"] == "O" ? "1367804403" : "1360538014";
        $pedidoBO->BP_REVISAO = 0;
        //$pedidoBO->BP_TIPO = null;
        //$pedidoBO->BP_NUM_PED = null;
        $pedidoBO->BP_COD_CLI_FOR = $data["cliForId"];
        //$pedidoBO->BP_COD_COTA = null;
        //$pedidoBO->BP_TIPO_COTA = null;
        //$pedidoBO->BP_COD_ORCA = null;
        //$pedidoBO->BP_TIPO_CAD_CLI_FOR = null;
        //$pedidoBO->BP_COD_CONTATO = null;
        //$pedidoBO->BP_TIPO_CAD_CONTATO = null;
        $pedidoBO->BP_COD_COMP_VEND = $data["vendedorId"] != null ? $data["vendedorId"] : $cliente->AN_COD_VENDEDOR;
        //$pedidoBO->BP_TIPO_CAD_COMP_VEND = null;
        $pedidoBO->BP_COD_TRANSP = $data["transportadoraId"] != null ? $data["transportadoraId"] : $cliente->AN_COD_TRANSPORTADORA;
        //$pedidoBO->BP_TIPO_CAD_TRANSP = null;
        $pedidoBO->BP_DT_EMISSAO = $data["dataEmissao"];
        //$pedidoBO->BP_DT_ENTREGA = null;
        $pedidoBO->BP_COD_COND_PGTO = $data["condPgtoId"];
        $pedidoBO->BP_COD_FORMA_PGTO = $data["formaPgtoId"];
        //$pedidoBO->BP_COND_COMERCIAL_TEXTO = null;
        //$pedidoBO->BP_COND_COMERCIAL_TOPICO = null;
        //$pedidoBO->BP_DESTINACAO = null;
        //$pedidoBO->BP_PED_CLI = null;
        //$pedidoBO->BP_PRAZO = null;
        //$pedidoBO->BP_ESPECIE = null;
        //$pedidoBO->BP_COD_PROPOSTA = null;
        //$pedidoBO->BP_REV_PROPOSTA = null;
        //$pedidoBO->BP_COD_CLI_FINAL = null;
        //$pedidoBO->BP_TIPO_CAD_CLI_FINAL = null;
        //$pedidoBO->BP_COD_REG_CLIENTE = null;
        //$pedidoBO->BP_COD_END_FATURA = null;
        //$pedidoBO->BP_TIPO_CAD_FATURA = null;
        //$pedidoBO->BP_COD_REG_FATURA = null;
        //$pedidoBO->BP_COD_END_ENTREGA = null;
        //$pedidoBO->BP_TIPO_CAD_ENTREGA = null;
        //$pedidoBO->BP_COD_END_COBRANCA = null;
        //$pedidoBO->BP_TIPO_CAD_COBRANCA = null;
        //$pedidoBO->BP_REF_CLIENTE = null;
        //$pedidoBO->BP_COD_NAT_OPER = null;
        //$pedidoBO->BP_NOME_APROV_REPROV = null;
        //$pedidoBO->BP_DATA_APROV_REPROV = null;
        //$pedidoBO->BP_DATA_LIB_FAT = null;
        //$pedidoBO->BP_USU_LIB_FAT = null;
        //$pedidoBO->BP_DATA_OBS_PROD = null;
        //$pedidoBO->BP_OBS_PRODUCAO = null;
        //$pedidoBO->BP_VEICULO_FABRICANTE = null;
        //$pedidoBO->BP_VEICULO_MARCA = null;
        //$pedidoBO->BP_VEICULO_MODELO = null;
        //$pedidoBO->BP_VEICULO_COR = null;
        //$pedidoBO->BP_VEICULO_ANO = null;
        //$pedidoBO->BP_VEICULO_PLACA = null;
        //$pedidoBO->BP_VEICULO_KM = null;
        //$pedidoBO->BP_OBS_NF = null;
        $pedidoBO->BP_TABELA_PRECO = $data["tablePreco"] != null ? $data["tablePreco"] : $cliente->AN_TABELA_PRECO;
        //$pedidoBO->BP_COD_CENARIO_IMP = null;
        $pedidoBO->BP_VL_PROD = $data["vlProduto"];
        $pedidoBO->BP_VL_IPI = $data["vlIpi"];
        $pedidoBO->BP_VL_ST = $data["vlSt"];
        //$this->model->BP_VL_DESC = number_format($this->model->BP_VL_DESC, 4, ",", ".");
        $pedidoBO->BP_VL_DESC = $data["vlDesc"];
        $pedidoBO->BP_ALI_DESC = $data["aliDesc"];
        //$this->model->BP_ALI_DESC = number_format($this->model->BP_ALI_DESC, 4, ",", ".");
        $pedidoBO->BP_VL_ENCARGO = $data["vlEncargo"];
        //$pedidoBO->BP_VL_OUT_DESP = $data["vlOutrasDesp"];
//        $this->model->BP_VL_OUT_DESP = number_format($this->model->BP_VL_OUT_DESP, 4, ",", ".");
        //$pedidoBO->BP_ALI_OUT_DESP = $data["aliOutrasDesp"];
//        $this->model->BP_ALI_OUT_DESP = number_format($this->model->BP_ALI_OUT_DESP, 4, ",", ".");
        $pedidoBO->BP_VL_OUT_DESP = $data["vlOutrasDesp"];

        $pedidoBO->BP_TP_FRETE = $data["tpFrete"] != null ? $data["tpFrete"] : 0;
        //$pedidoBO->BP_VL_FRETE = $data["vlFrete"];
//        $this->model->BP_VL_FRETE = number_format($this->model->BP_VL_FRETE, 4, ",", ".");

        $pedidoBO->BP_VL_FRETE = $data["vlFrete"];
        $pedidoBO->BP_TOTAL_PEDIDO = $data["totalPedido"];
        $pedidoBO->BP_PESO_BRUTO = $data["pesoBruto"];
        $pedidoBO->BP_VOLUMES = $data["volumes"];
        $pedidoBO->BP_PESO_LIQUIDO = $data["pesoLiquido"];
        $pedidoBO->BP_PARCELAS = $data["parcelas"];
        $pedidoBO->BP_OBS = $data["obs"];
        $pedidoBO->BP_OBS_NF = $data["obsNf"];
        $pedidoBO->BP_STATUS = "00";
        $pedidoBO->BP_STATUS_MOTIVO = null;
        $pedidoBO->BP_STATUS_DATA = date("Y-m-d");
        $pedidoBO->BP_USU_ULT_ALT = "API";
        $pedidoBO->BP_DT_ULT_ALT = null;

        $ret = ManagerBO::add($pedidoBO);

        if ($ret == null) {

            $codigoPedido = $pedidoBO->BP_CODIGO;

            $vlProduto = 0.0;
            $totalPedido = 0.0;
            $vlIpi = 0.0;
            $vlSt = 0.0;

            $pesoBruto1 = 0.0; //$pedidoItemBO->BQ_PESO_BRUTO;
            $volumes = 0.0;
            $pesoLiquido1 = 0.0;

            if ($data["itens"] != null) {
                $x = 1;

                foreach ($data["itens"] as $value) {

//                    $cliente = $_REQUEST["BP_COD_CLI_FOR"];
//        $produto = $_REQUEST["BQ_COD_PRODUTO"];
//
//        $this->model->parceiroBO = ManagerBO::findByExpression(ParceiroBO::class, "AN_CODIGO='$cliente'");
//                    $this->model->produtoBO = ManagerBO::findByExpression(ProdutoBO::class, "ESAO_COD_PRO='$produto'");

                    $produtos = ManagerBO::findByExpression(ProdutoBO::Class, "ESAO_COD_PRO='" . $value["produtoId"] . "'");

                    $tabelaPrecoBO = ManagerBO::findByExpression(TabelaPrecoBO::class, "VENAF_DESCRICAO='" . $cliente->AN_TABELA_PRECO . "'");

                    $tabelaPrecoItemBO = ManagerBO::findByExpression(TabelaPrecoItemBO::class, "VENAG_TABELA_ID='" . $tabelaPrecoBO->VENAF_ID . "' AND VENAG_PRODUTO_ID='$produtos->ESAO_COD_PRO'");

//                    $ret = $this->model;

                    $qtdTotal = $value["qtd"];

//                    $prcUnit = $value["prcUnit"] != null ? $value["prcUnit"] : $produtos->ESAO_CUSTO_LIQ;
                    $prcUnit = $value["prcUnit"] != null ? $value["prcUnit"] : $tabelaPrecoItemBO->VENAG_PRECO;
                    $aliqIPI = $value["aliIpi"] != null ? $value["aliIpi"] : $produtos->ESAO_ALI_IPI;
//                    $vIpi = (float) (qtdTotal * (aliqIPI / 100) * prcUnit);
                    $vIpi = (qtdTotal * (aliqIPI / 100) * prcUnit);
                    $aliqST = $value["aliSt"] != null ? $value["aliSt"] : $produtos->ESAO_ALI_ST;
//                    $vSt = (float)  (qtdTotal * (aliqST / 100) * prcUnit);
                    $vSt = (qtdTotal * (aliqST / 100) * prcUnit);

                    $pesoLiquido = $produtos->ESAO_PESO_LIQUIDO * $qtdTotal;

                    $pesoBruto = $produtos->ESAO_PESO_BRUTO * $qtdTotal;

//                    "BQ_VL_IPI" => (NumberUtilities::parseFloat($_REQUEST["BQ_QTD_TOTAL"]) * NumberUtilities::parseFloat($_REQUEST["BQ_PRC_UNIT"])) * NumberUtilities::parseFloat($_REQUEST["BQ_PERC_IPI"]) / 100,
//                    $vTotalItemSemImpostos = NumberUtilities::parseFloat(number_format($qtdTotal,2,'.',',')) * number_format($prcUnit,2);

                    $vTotalItemSemImpostos = ($qtdTotal * $prcUnit);

//                    "BQ_PRC_TOTAL" => numberFormatter(numberParse($_REQUEST["BQ_QTD_TOTAL"])) * numberParse(NumberUtilities::parseFloat($_REQUEST["BQ_PRC_UNIT"])),

                    $vTotalItem = $vTotalItemSemImpostos + $vSt + $vIpi;

                    $pedidoItemBO = new PedidoItemBO();
                    $pedidoItemBO->BQ_COD_PED = $pedidoBO->BP_CODIGO;
                    $pedidoItemBO->BQ_TIPO_CAD = $pedidoBO->BP_TIPO_CAD;
                    $pedidoItemBO->BQ_ITEM = $x;
                    $pedidoItemBO->BQ_SEQ = $x;
                    $pedidoItemBO->BQ_COD_PRODUTO = $value["produtoId"];
                    $pedidoItemBO->BQ_QTD_TOTAL = $qtdTotal;
                    $pedidoItemBO->BQ_OBS = $value["obs"];

                    $pedidoItemBO->BQ_DESCRICAO = $produtos->ESAO_DESCRICAO; // $value["produtoDescricao"];
                    $pedidoItemBO->BQ_PRC_UNIT = $prcUnit;
                    $pedidoItemBO->BQ_PERC_IPI = $aliqIPI;
                    $pedidoItemBO->BQ_VL_IPI = $value["vlIpi"] != null ? $value["vlIpi"] : $vIpi;
                    $pedidoItemBO->BQ_PERC_ST = $aliqST;
                    $pedidoItemBO->BQ_VL_ST = $value["aliIpi"] != null ? $value["aliIpi"] : $vSt;

                    $pedidoItemBO->BQ_PRC_TOTAL_SEM_IMPOSTO = $value["prcTotal"] != null ? $value["prcTotal"] : $vTotalItemSemImpostos;
                    $pedidoItemBO->BQ_PRC_TOTAL = $value["prcTotal"] != null ? $value["prcTotal"] : $vTotalItem;
                    $pedidoItemBO->BQ_PESO_LIQUIDO = $value["pesoLiquido"] != null ? $value["pesoLiquido"] : $produtos->ESAO_PESO_LIQUIDO;
                    $pedidoItemBO->BQ_PESO_BRUTO = $value["pesoBruto"] != null ? $value["pesoBruto"] : $produtos->ESAO_PESO_BRUTO;

                    $ret = ManagerBO::add($pedidoItemBO);

                    if ($ret != null) {
                        break;
                    }

                    $x++;

                    $vlProduto = $vlProduto + $vTotalItemSemImpostos;
//                $totalPedido .= $vTotalItem;
                    $totalPedido = $totalPedido + $vTotalItem;
                    $vlIpi = $vlIpi + $vIpi;
                    $vlSt = $vlSt + $vSt;

                    $pesoBrutoPedido = $pesoBrutoPedido + $pesoBruto; //$pedidoItemBO->BQ_PESO_BRUTO;
                    $volumes = $volumes + $qtdTotal;
                    $pesoLiquidoPedido = $pesoLiquidoPedido + $pesoLiquido; //$pedidoItemBO->BQ_PESO_LIQUIDO;
                }
            }
        }

        $vlProduto = $vlProduto; //($vTotalItemSemImpostos + $pedidoBO->BP_VL_FRETE + 
        //$pedidoBO->BP_VL_OUT_DESP + $pedidoBO->BP_VL_ENCARGO)
        //- $pedidoBO->BP_VL_DESC;

        $totalPedidoSemImpostos = ($vTotalItemSemImpostos + $pedidoBO->BP_VL_FRETE +
                $pedidoBO->BP_VL_OUT_DESP + $pedidoBO->BP_VL_ENCARGO) - $pedidoBO->BP_VL_DESC;
        $totalPedido = ($vTotalItem + $pedidoBO->BP_VL_FRETE +
                $pedidoBO->BP_VL_OUT_DESP + $pedidoBO->BP_VL_ENCARGO) - $pedidoBO->BP_VL_DESC;

        $pedidoBO->BQ_PRC_TOTAL_SEM_IMPOSTO = $totalPedidoSemImpostos;
        $pedidoBO->BP_VL_PROD = $data["vlProduto"] != null ? $data["vlProduto"] : $vlProduto;
        $pedidoBO->BP_VL_IPI = $data["vlIpi"] != null ? $data["vlIpi"] : $vlIpi;
        $pedidoBO->BP_VL_ST = $data["vlSt"] != null ? $data["vlSt"] : $vlSt;
        $pedidoBO->BP_TOTAL_PEDIDO = $data["totalPedido"] != null ? $data["totalPedido"] : $totalPedido;
        $pedidoBO->BP_PESO_BRUTO = $data["pesoBruto"] != null ? $data["pesoBruto"] : $pesoBrutoPedido;
        $pedidoBO->BP_VOLUMES = $data["volumes"] != null ? $data["volumes"] : $volumes;
        $pedidoBO->BP_PESO_LIQUIDO = $data["pesoLiquido"] != null ? $data["pesoLiquido"] : $pesoLiquidoPedido;

        $ret = ManagerBO::update($pedidoBO);

        if ($ret != null) {
            ManagerBO::rollBackTransaction();
        } else {
            ManagerBO::commitTransaction();

            //$_SESSION["item"] = null;
        }

        JSonUtilities::encode($ret == null ? "OK-Pedido $codigoPedido" : $ret, $ret);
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
