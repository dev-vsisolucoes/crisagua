<?php

/**
 * @Controller=eventos
 * @BusinessClass=EventBO
 * @Description=Mantem informações sobre os eventos ocorridos no sistema
 */
class EventController extends ApiBaseController {

    public function __construct($data, $model) {
        parent::__construct($data, $model);
    }

    /**
     * @POST
     * @Description=
     */
    public function add() {

        ManagerBO::beginTransaction();

        $ret = ManagerBO::add($this->Model);

        if ($ret == null) {
            
        }

        if ($ret != null) {
            $this->Response->Code = 500;
            $this->Response->Message = $ret;

            ManagerBO::rollBackTransaction();
        } else {
            ManagerBO::commitTransaction();

            $this->Response->Message = "Ação executada com sucesso";
        }
    }

    /**
     * @PUT
     * @Description=
     */
    public function update() {

        ManagerBO::beginTransaction();

        $ret = ManagerBO::update($this->Model);

        if ($ret == null) {
            
        }

        if ($ret != null) {
            $this->Response->Code = 500;
            $this->Response->Message = $ret;

            ManagerBO::rollBackTransaction();
        } else {
            ManagerBO::commitTransaction();

            $this->Response->Message = "Ação executada com sucesso";
        }
    }

    /**
     * @GET=/buscar
     * @Description=
     */
    public function find() {

        $ret = ManagerBO::find($this->Model);

        if ($ret == null) {
            $this->Response->Code = 500;
            $this->Response->Message = "Registro não encontrado";
        } else {
            $this->Response->Content = $ret;
        }
    }


  /**
     * @GET
     * @Description=
     */
    public function enum() {

        //
        // Parte 1, obtenho a paginacao
        //
        $limit = $this->Request['limit'];

        if ($limit == null) {
            $limit = 9999999;
        }

        $page = $this->Request['page'];

        if ($page == null) {
            $page = 0;
        }

        if ($page < 0) {
            $page = 0;
        }

        $page = $page * $limit;

        $expression = "SELECT COUNT(*) AS NUM_RECORDS ";
        $expression .= "FROM " . ManagerBO::getTableName($this->Model);
        $expression .= " WHERE 1=1 ";

        //
        // filtro
        //
        $filter = $this->Request['filter'];

        if (!StringUtilities::isEmptyOrNull($filter)) {

            $fields = "CONVERT(CONCAT_WS(SYSAT_STORE, SYSAT_CODE,SYSAT_TYPE, SYSAT_STATUS,SYSAT_STATUS_MOTIVO, SYSAT_EVENT, SYSAT_STATUS_REASON), CHAR)";

            $searchText = explode(" ", $filter);

            $filter = "";

            foreach ($searchText as $text) {
                $filter .= $fields . " LIKE '%" . $text . "%' AND ";
            }

            $filter = substr($filter, 0, strlen($filter) - 5);

            $expression .= " AND " . $filter;
        }

        $filterStatus = $this->Request['filterStatus'];

        if ($filterStatus != '') {
            $expression .= " AND SYSAT_STATUS='" . $filterStatus . "'";
        }

        $ret = ManagerBO::getListBySelect($this->Model, $expression);

        $totalRows = $ret[0]["NUM_RECORDS"];

        $totalPages = ceil($totalRows / $limit);

        //
        // Parte 2, a consulta em si
        //

        $expression = "SELECT * ";
        $expression .= "FROM " . ManagerBO::getTableName($this->Model);
        $expression .= " WHERE 1=1 ";

        //
        // filtro
        //
        $filter = $this->Request['filter'];

        if (!StringUtilities::isEmptyOrNull($filter)) {

            if ($totalPages < $page) {
                $page = 0;
            }

            $fields = "CONVERT(CONCAT_WS(SYSAT_STORE, SYSAT_CODE,SYSAT_TYPE, SYSAT_STATUS,SYSAT_STATUS_DETAIL, SYSAT_EVENT, SYSAT_STATUS_REASON), CHAR)";

            $searchText = explode(" ", $filter);

            $filter = "";

            foreach ($searchText as $text) {
                $filter .= $fields . " LIKE '%" . $text . "%' AND ";
            }

            $filter = substr($filter, 0, strlen($filter) - 5);

            $expression .= " AND " . $filter;
        }

        if ($filterStatus != '') {
            $expression .= " AND SYSAT_STATUS='" . $filterStatus . "'";
        }

        $order = $this->Request['order'];

        if (!StringUtilities::isEmptyOrNull($order)) {
            $expression .= " ORDER BY " . $order;
        }

        $expression .= " LIMIT $page, $limit";

        $ret = ManagerBO::getListBySelect($this->Model, $expression);

        if (!is_array($ret)) {
            $this->Response->Code = 500;
            $this->Response->Message = "Registro não encontrado";
        } else {
            $this->Response->Content = array("totalRows" => $totalRows, "totalPages" => $totalPages, "rows" => $ret);
        }
    }

    /**
     * @POST=/webhook1
     * @Description=
     */
    public function webhook1() {

        ManagerBO::beginTransaction();

        $event = $this->Request["raw"];

        $eventBO = new EventBO();
        $eventBO->Store = "12";
        $eventBO->Type = 0; //Created e Update
        $eventBO->DateTime = DateUtilities::getDateTime();
        $eventBO->Event = $event;
        $eventBO->Status = "00";
        $eventBO->StatusReason = "Aguardando processamento";
        $eventBO->StatusDetail = null;

        $ret = ManagerBO::add($eventBO);

        if ($ret != null) {
            $this->Response->Code = 500;
            $this->Response->Message = $ret;

            ManagerBO::rollBackTransaction();
        } else {
            ManagerBO::commitTransaction();
        }

    }   
    
    /**
     * @POST=/webhook2
     * @Description=
     */
    public function webhook2() {

        ManagerBO::beginTransaction();

        $event = $this->Request["raw"];

        $eventBO = new EventBO();
        $eventBO->Store = "12";
        $eventBO->Type = 1; //stageChanged e update
        $eventBO->DateTime = DateUtilities::getDateTime();
        $eventBO->Event = $event;
        $eventBO->Status = "00";
        $eventBO->StatusReason = "Aguardando processamento";
        $eventBO->StatusDetail = null;

        $ret = ManagerBO::add($eventBO);

        if ($ret != null) {
            $this->Response->Code = 500;
            $this->Response->Message = $ret;

            ManagerBO::rollBackTransaction();
        } else {
            ManagerBO::commitTransaction();
        }

    }   
    
    /**
     * @POST=/webhook3
     * @Description=
     */
    public function webhook3() {

        ManagerBO::beginTransaction();

        $event = $this->Request["raw"];

        $eventBO = new EventBO();
        $eventBO->Type = 2; //Atividades
        $eventBO->DateTime = DateUtilities::getDateTime();
        $eventBO->Event = $event;
        $eventBO->Status = "00";
        $eventBO->StatusReason = "Aguardando processamento";
        $eventBO->StatusDetail = null;

        $ret = ManagerBO::add($eventBO);

        if ($ret != null) {
            $this->Response->Code = 500;
            $this->Response->Message = $ret;

            ManagerBO::rollBackTransaction();
        } else {
            ManagerBO::commitTransaction();
        }

    }   
}
