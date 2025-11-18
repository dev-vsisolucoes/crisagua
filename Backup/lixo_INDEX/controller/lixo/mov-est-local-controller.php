<?php

class MovEstLocalController implements DBAction {

    private $model;

    public function __construct($data) {

        $this->model = new MovEstLocalBO();

        $reflectionClass = new ReflectionClass($this->model);

        $properties = $reflectionClass->getParentClass()->getProperties();

        foreach ($properties as $property) {
            $property->setAccessible(true);
            $property->setValue($this->model, $data[$property->getName()]);
        }
    }

    public function add() {

        ManagerBO::beginTransaction();

        $movEstBO = ManagerBO::findByExpression(MovEstBO::class, "HA_CODIGO='" . $_REQUEST['code'] . "'");

        if ($movEstBO != null) {

            $codProd = $movEstBO->HA_COD_PRODUTO;
            $tpMov = $movEstBO->HA_TP_MOV;
            //$local = $_REQUEST['ESAU_COD_LOCAL'];
            $qtd = ($tpMov == "E") ? $this->model->ESAU_QTD : $this->model->ESAU_QTD * -1;
            
            if($movEstBO->HA_QTD_REST >= $this->model->ESAU_QTD){
                
                $movEstLocalBO = ManagerBO::findByExpression(MovEstLocalBO::class, "ESAU_COD_LOCAL='" . $this->model->ESAU_COD_LOCAL . "' AND ESAU_COD_PRODUTO = '" . $this->model->ESAU_COD_PRODUTO . "'");

                if ($movEstLocalBO == null) {
                    $this->model->ESAU_QTD = $qtd;

                    $ret = ManagerBO::add($this->model);
                } else {
                    $this->model->ESAU_QTD = $movEstLocalBO->ESAU_QTD + $qtd;

                    $ret = ManagerBO::update($this->model, "ESAU_COD_LOCAL='" . $this->model->ESAU_COD_LOCAL . "' AND ESAU_COD_PRODUTO = '" . $this->model->ESAU_COD_PRODUTO . "'");
                }

                $movEstBO->HA_QTD_REST = $movEstBO->HA_QTD_REST - abs($qtd);
                
                if($movEstBO->HA_QTD_REST == 0){
                    $movEstBO->HA_STATUS = "DI";
                    
                }else if($movEstBO->HA_QTD_REST == $movEstBO->HA_QTD){
                    $movEstBO->HA_STATUS = "AD";
                    
                }else{
                    $movEstBO->HA_STATUS = "DP";
                }

                $ret = ManagerBO::update($movEstBO, "HA_CODIGO='" . $_REQUEST['code'] . "'");
                
            }else{
                $ret = "Não existe quantidade suficiente para a distribuição";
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

        $ret = ManagerBO::update($this->model, "ESAU_ID='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
    }

    public function delete() {

        $ret = ManagerBO::delete(MovEstLocalBO::class, "ESAU_ID='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
    }

    public function find() {

        $ret = ManagerBO::findByExpression(MovEstLocalBO::class, "ESAU_ID='" . $_REQUEST['code'] . "'");

        if ($ret != null) {
            $ret->produtoBO = ManagerBO::findByExpression(ProdutoBO::class, "ESAO_COD_PRO='" . $ret->ESAU_COD_PRODUTO . "'");
        }

        JSonUtilities::encode($ret != null ? "OK" : $ret, $ret);
    }

    public function enum() {

        $filter = $_REQUEST['filter'];

        $expression = "";
        $expression .= "SELECT * ";
        $expression .= "FROM esau ";
        //$expression .= "LEFT JOIN esao ON ESAO_COD_PRO=HA_COD_PRODUTO ";
        $expression .= "LEFT JOIN tbaz ON AZ_CODIGO=ESAU_COD_LOCAL ";
        $expression .= "WHERE 1=1 " . (StringUtilities::isEmptyOrNull($filter) ? "" : " AND " . $filter) . " "; //
        //$expression .= "ORDER BY HA_DT_MOV DESC";

        $ret = ManagerBO::getListBySelect($expression);

        JSonUtilities::encode(is_array($ret) ? "OK" : $ret, $ret);
    }

    public function autocomplete() {

        $term = $_REQUEST["term"];

        $expression = "SELECT ESAU_ID AS VALUE, ESAU_ID AS LABEL ";
        $expression .= "FROM estaf ";
        $expression .= "WHERE ESAU_ID LIKE '%$term%'";

        $ret = ManagerDAL::getListBySelect($expression);

        JSonUtilities::encode(is_array($ret) ? "OK" : $ret, $ret);
    }

}
