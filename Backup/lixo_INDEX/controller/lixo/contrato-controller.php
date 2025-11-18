<?php

class ContratoController implements DBAction {

    private $model;

    public function __construct($data) {

        $this->model = new ContratoBO();

        $reflectionClass = new ReflectionClass($this->model);

        $properties = $reflectionClass->getParentClass()->getProperties();

        foreach ($properties as $property) {
            $property->setAccessible(true);
            $property->setValue($this->model, $data[$property->getName()]);
        }
    }

    public function add() {
        
        ManagerBO::beginTransaction();
        
        $error = ManagerBO::add($this->model);
        
        if ($error == null) {
            $data = $_SESSION["item"];
            
            if ($data != null) {
                foreach ($data as $value) {
                    
                    $contratoItemBO = new ContratoItemBO();
                    $contratoItemBO->CTRAG_CONTRATO_ID = $this->model->CTRAF_ID;
                    $contratoItemBO->CTRAG_PRODUTO_ID = $value["CTRAG_PRODUTO_ID"];
                    $contratoItemBO->CTRAG_NUM_COPIAS = $value["CTRAG_NUM_COPIAS"];
                    $contratoItemBO->CTRAG_VALOR_UNIT = $value["CTRAG_VALOR_UNIT"];
                    $contratoItemBO->CTRAG_VALOR_TOTAL = $value["CTRAG_VALOR_TOTAL"];
                    
                    $error = ManagerBO::add($contratoItemBO);
                    
                    if ($error != null) {
                        break;
                    }                    
                }
            }
        }

        if ($error != null) {
            ManagerBO::rollBackTransaction();
        } else {
            ManagerBO::commitTransaction();
        }
        
        JSonUtilities::encode($error == null ? "OK" : $error);
    }

    public function update() {
        $error = ManagerBO::update($this->model, "CTRAF_ID='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($error == null ? "OK" : $error);
    }

    public function delete() {
        $error = ManagerBO::delete($this->model, "CTRAF_ID='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($error == null ? "OK" : $error);
    }

    public function find() {
        
        $this->model = ManagerBO::findByExpression($this->model, "CTRAF_ID='" . $_REQUEST['code'] . "'");
        
        $this->model->ContratoItemBOList = ManagerBO::getList(ContratoItemBO::class, "CTRAG_CONTRATO_ID='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode("OK", $this->model);
    }

    public function enum() {
        $filter=$_REQUEST['filter']; 

        $this->modelList = ManagerBO::getList($this->model, $filter);

        JSonUtilities::encode("OK", $this->modelList);
    }
    
    public function autocomplete() {

        $term = $_REQUEST["term"];

        $expression = "SELECT CTRAG_ID AS VALUE, CONCAT('Equipamento: ', CTRAG_PRODUTO_ID, ' Contrato nº: ', CTRAF_NUMERO, ' Cliente: ', CTRAF_CLIENTE) AS LABEL ";
        $expression .= "FROM ctrag ";
        $expression .= "INNER JOIN ctraf ON CTRAF_ID=CTRAG_CONTRATO_ID ";
        $expression .= "WHERE CONCAT('Equipamento: ', CTRAG_PRODUTO_ID, ' Contrato nº: ', CTRAF_NUMERO, ' Cliente: ', CTRAF_CLIENTE) LIKE '%$term%'";

        $modelList = ManagerDAL::getListBySelect($expression);

        JSonUtilities::encode("OK", $modelList);
    }       

    public function addItem() {
        
        $data = array();

        if (isset($_SESSION["item"])) {
            $data = $_SESSION["item"];
        }

        $CTRAG_PRODUTO_ID = $_REQUEST["CTRAG_PRODUTO_ID"];
        $CTRAG_PRODUTO_ID_DESC = $_REQUEST["CTRAG_PRODUTO_ID_DESC"];
        $CTRAG_NUM_COPIAS = $_REQUEST["CTRAG_NUM_COPIAS"];
        $CTRAG_VALOR_UNIT = $_REQUEST["CTRAG_VALOR_UNIT"];
        $CTRAG_VALOR_TOTAL = $_REQUEST["CTRAG_VALOR_TOTAL"];

        $data[] = array(
            "CTRAG_PRODUTO_ID" => $CTRAG_PRODUTO_ID,
            "CTRAG_PRODUTO_ID_DESC" => $CTRAG_PRODUTO_ID_DESC,
            "CTRAG_NUM_COPIAS" => $CTRAG_NUM_COPIAS,
            "CTRAG_VALOR_UNIT" => $CTRAG_VALOR_UNIT,
            "CTRAG_VALOR_TOTAL" => NumberUtilities::parseFloat($CTRAG_VALOR_TOTAL)
        );

        $_SESSION["item"] = $data;

        JSonUtilities::encode("OK", $data);
    }

    public function updateItem() {
        
        $data = array();

        if (isset($_SESSION["item"])) {
            $data = $_SESSION["item"];
        }

        $index = $_REQUEST["index"];

        $DOCAG_ITEM = $_REQUEST["DOCAG_ITEM"];
        $DOCAG_DESCRICAO = $_REQUEST["DOCAG_DESCRICAO"];
        $DOCAG_IMP_SUBTOPICO = $_REQUEST["DOCAG_IMP_SUBTOPICO"];

        $data[$index] = array(
            "DOCAG_FILIAL_COD" => $DOCAG_FILIAL_COD,
            "DOCAG_TOPICO_COD" => $DOCAG_TOPICO_COD,
            "DOCAG_ITEM" => $DOCAG_ITEM,
            "DOCAG_DESCRICAO" => $DOCAG_DESCRICAO,
            "DOCAG_IMP_SUBTOPICO" => $DOCAG_IMP_SUBTOPICO,
        );

        $_SESSION["item"] = $data;

        JSonUtilities::encode("OK", $data);
    }

    public function deleteItem() {
        
        $data = array();

        if (isset($_SESSION["item"])) {
            $data = $_SESSION["item"];
        }

        $index = $_REQUEST["index"];

        unset($data[$index]);

        $data = array_values($data);

        $_SESSION["item"] = $data;

        JSonUtilities::encode("OK", $data);
    }    
    
    public function enumItem(){

        $id=$_REQUEST['id']; 
        
        $contratoItemList = ManagerBO::getList(ContratoItemBO::class, "CTRAG_CONTRATO_ID=" . $id);

        $_SESSION["item"] = $contratoItemList;
        
        JSonUtilities::encode("OK", $_SESSION["item"]);
    }
}
