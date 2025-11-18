<?php

class DocumentoController implements DBAction {

    private $model;

    public function __construct($data) {

        $this->model = new DocumentoBO();

        $reflectionClass = new ReflectionClass($this->model);

        $properties = $reflectionClass->getParentClass()->getProperties();

        foreach ($properties as $property) {
            $property->setAccessible(true);
            $property->setValue($this->model, $data[$property->getName()]);
        }
        
    }

    public function add() {
        
        ManagerBO::beginTransaction();
        
        $uploadDir = '../../../tmp/';
        
        if ($_FILES["file-upload"]["name"] != '') {
            $this->model->QUAAQ_ARQUIVO_NOME = $_SESSION["ROOT_PATH"] . "/tmp/" . $_FILES["file-upload"]["name"];
        } 
        
        if ($_FILES["file-upload"]["name"] != '') {
            move_uploaded_file($_FILES["file-upload"]["tmp_name"], $uploadDir . $_FILES["file-upload"]["name"]);
        }        
        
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
        
        $uploadDir = '../../../tmp/';
        
        if ($_FILES["file-upload"]["name"] != '') {
            $this->model->QUAAQ_ARQUIVO_NOME = $_SESSION["ROOT_PATH"] . "/tmp/" . $_FILES["file-upload"]["name"];
        } 
        
        if ($_FILES["file-upload"]["name"] != '') {
            move_uploaded_file($_FILES["file-upload"]["tmp_name"], $uploadDir . $_FILES["file-upload"]["name"]);
        }        
        
        $ret = ManagerBO::update($this->model, "QUAAQ_ID='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
        
    }

    public function delete() {
        
        $ret = ManagerBO::delete(DocumentoBO::class, "QUAAQ_ID='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($ret == null ? "OK" : $ret);
        
    }

    public function find() {
        
        $ret = ManagerBO::findByExpression(DocumentoBO::class, "QUAAQ_ID='" . $_REQUEST['code'] . "'");
        
        if($ret != null){
            $ret->documentoTipoBO = ManagerBO::findByExpression(DocumentoTipoBO::class, "QUAAN_ID='" . $ret->QUAAQ_TIPO_ID . "'");
            
            $ret->parceiroBO = ManagerBO::findByExpression(ParceiroBO::class, "AN_CODIGO='" . $ret->QUAAQ_PROP_ID . "'");
            
            $ret->departamentoBO = ManagerBO::findByExpression(DepartamentoBO::class, "GERAF_ID='" . $ret->QUAAQ_DEPART_ID . "'");
            
            $ret->localBO = ManagerBO::findByExpression(DocumentoLocalBO::class, "QUAAM_ID='" . $ret->QUAAQ_LOCAL_ID . "'");
        }
        
        JSonUtilities::encode($ret != null ? "OK" : $ret, $ret);
        
    }

    public function enum() {
        
        $filter=$_REQUEST['filter']; 
        
        $expression = "";
        $expression .= "SELECT  QUAAQ_STATUS, QUAAQ_ID, QUAAQ_FILIAL_COD, QUAAQ_NUMERO, QUAAQ_NUM_REV, QUAAQ_DATA_REV, QUAAQ_DESCRICAO, QUAAP_DESCRICAO, QUAAO_DESCRICAO, QUAAN_DESCRICAO, AN_NOME_FANTASIA, QUAAQ_ARQUIVO_NOME, QUAAQ_INATIVO ";
        $expression .= "FROM quaaq ";
        $expression .= "LEFT JOIN tban ON AN_FILIAL=QUAAQ_FILIAL_COD AND AN_CODIGO=QUAAQ_PROP_ID ";
        $expression .= "LEFT JOIN quaap ON QUAAP_ID = QUAAQ_CATEG_SUB_ID LEFT JOIN quaao ON QUAAO_ID = QUAAP_CATEG_ID ";
        $expression .= "LEFT JOIN quaan ON QUAAN_ID = QUAAQ_TIPO_ID ";
        $expression .= "WHERE QUAAQ_NUM_REV = (SELECT MAX(QUAAQ_NUM_REV) FROM quaaq AS t WHERE quaaq.QUAAQ_NUMERO=t.QUAAQ_NUMERO) " . $filter;

        //$ret = ManagerBO::getList(DocumentoBO::class, $filter);
        $ret = ManagerBO::getListBySelect($expression);
        
        JSonUtilities::encode(is_array($ret) ? "OK" : $ret, $ret);
        
    }
    
    public function revision(){
        
        $ret = ManagerBO::findByExpression(DocumentoBO::class, "QUAAQ_ID='" . $_REQUEST['code'] . "'");
        
        if($ret != null){
            
            $ret->QUAAQ_NUM_REV = $ret->QUAAQ_NUM_REV + 1;
            $ret->QUAAQ_DATA_REV = date("d/m/Y");
            
            $ret = ManagerBO::add($ret);
            
        }
        
        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
    }
}
