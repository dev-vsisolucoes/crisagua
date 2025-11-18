<?php

/**
 * @Controller=usuarios
 * @BusinessClass=UserBO
 * @Description=Mantem informações sobre os usuários do sistema
 */
class UserController extends ApiBaseController {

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
//            if ($this->Model->itens != null) {
//                $itens = json_decode($this->Model->itens);
//
//                foreach ($itens as $item) {
//                    $usuarioProjetoBO = new UsuarioProjetoBO();
//                    $usuarioProjetoBO->id = "";
//                    $usuarioProjetoBO->filial = 0;
//                    $usuarioProjetoBO->usuarioId = $this->Model->id;
//                    $usuarioProjetoBO->projetoId = $item->projetoId;
//                    $usuarioProjetoBO->projetoNome = $item->projetoNome;
//
//                    $ret = ManagerBO::add($usuarioProjetoBO);
//
//                    if ($ret != null) {
//                        break;
//                    }
//                }
//            }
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

        $this->Model->integrado = false;

        $ret = ManagerBO::update($this->Model);

        if ($ret == null) {

//            $ret = ManagerDAL::execute("DELETE FROM " . ManagerBO::getTableName(UsuarioProjetoBO::class) . " WHERE SYSAL_USUARIO_ID = '" . $this->Model->id . "'");
//            if ($ret == null) {
//
//                if ($this->Model->itens != null) {
//                    $itens = json_decode($this->Model->itens);
//
//                    foreach ($itens as $item) {
//                        $usuarioProjetoBO = new UsuarioProjetoBO();
//                        $usuarioProjetoBO->id = "";
//                        $usuarioProjetoBO->filial = 0;
//                        $usuarioProjetoBO->usuarioId = $this->Model->id;
//                        $usuarioProjetoBO->projetoId = $item->projetoId;
//                        $usuarioProjetoBO->projetoNome = $item->projetoNome;
//
//                        $ret = ManagerBO::add($usuarioProjetoBO);
//
//                        if ($ret != null) {
//                            break;
//                        }
//                    }
//                }
//            }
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
     * @DELETE
     * @Description=
     */
    public function delete() {

        ManagerBO::beginTransaction();

        $ret = ManagerBO::delete($this->Model);

//        if ($ret == null) {
//            $ret = ManagerDAL::execute("DELETE FROM " . ManagerBO::getTableName(UsuarioProjetoBO::class) . " WHERE SYSAL_USUARIO_ID = '" . $this->Model->id . "'");
//        }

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

        $userBO = unserialize($_SESSION["USER"]);
        $tipo = $userBO->tipo;
        $idUser = $userBO->id;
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
        
        if($tipo == "US"){
            $expression .= " AND SYSAQ_ID = '" . $idUser . "' ";
        }


//
// filtro
//
        $filter = $this->Request['filter'];

        if (!StringUtilities::isEmptyOrNull($filter)) {

//$expression .= " AND " . $filter;

            $fields = "CONVERT(CONCAT_WS(SYSAQ_STORE, SYSAQ_CODE, SYSAQ_NAME, SYSAQ_EMAIL, SYSAQ_USERNAME, SYSAQ_PASSWORD), CHAR)";

            $searchText = explode(" ", $filter);

            $filter = "";

            foreach ($searchText as $text) {
                $filter .= $fields . " LIKE '%" . $text . "%' AND ";
            }

            $filter = substr($filter, 0, strlen($filter) - 5);

            $expression .= " AND " . $filter;
        }

        $ret = ManagerBO::getListBySelect($this->Model, $expression);

        $totalRows = $ret[0]["NUM_RECORDS"];

        $totalPages = ceil($totalRows / $limit);

//
// Parte 2, a consulta em si
//

        $expression = "SELECT * ";
        //$expression .= ", (SELECT COUNT(*) FROM usual WHERE USUAL_USUARIO_ID=SYSAQ_ID) AS 'QTD_LOCAIS'";
        $expression .= "FROM " . ManagerBO::getTableName($this->Model);
        $expression .= " WHERE 1=1 ";
        
        if($tipo == "US"){
            $expression .= " AND SYSAQ_ID = '" . $idUser . "' ";
        }

//
// filtro
//
        $filter = $this->Request['filter'];

        if (!StringUtilities::isEmptyOrNull($filter)) {

//$expression .= " AND " . $filter;

            if ($totalPages < $page) {
                $page = 0;
            }

            $fields = "CONVERT(CONCAT_WS(SYSAQ_STORE, SYSAQ_CODE, SYSAQ_NAME, SYSAQ_EMAIL, SYSAQ_USERNAME, SYSAQ_PASSWORD), CHAR)";

            $searchText = explode(" ", $filter);

            $filter = "";

            foreach ($searchText as $text) {
                $filter .= $fields . " LIKE '%" . $text . "%' AND ";
            }

            $filter = substr($filter, 0, strlen($filter) - 5);

            $expression .= " AND " . $filter;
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
     * @POST=/login
     * @Description=
     */
    public function login() {

        //$env = $this->Request["modulo"];
        //$filial = $this->Request["empresa"];

        //$ret = ManagerBO::findByExpression($this->Model, "SYSAQ_USERNAME='" . $this->Model->usuario . "' AND SYSAQ_PASSWORD='" . $this->Model->senha . "' AND SYSAQ_FILIAL_COD='" . $filial . "'");
        $ret = ManagerBO::findByExpression($this->Model, "SYSAQ_USERNAME='" . $this->Model->Username . "' AND SYSAQ_PASSWORD='" . $this->Model->Password . "' ");

        if ($ret == null) {
            $this->Response->Code = 500;
            $this->Response->Message = "Usuário ou senha invalidos";

        } else if ($ret->inativo === "1") {
            $this->Response->Code = 500;
            $this->Response->Message = "Usuário informado está inativo";

//        } else if ($ret->ambiente != null && stripos($ret->ambiente, $env) === false) {
//            $this->Response->Code = 500;
//            $this->Response->Message = "Usuário sem permissão para acessar o módulo";

        } else {
            //$_SESSION["STORE"] = $filial;
            $_SESSION["STORE"] = 0;
            $_SESSION["USER"] = serialize($ret);

            $this->Response->Content = json_encode($ret);
        }
    }

    /**
     * @GET=/logout
     * @Description=
     */
    public function logout() {
        session_destroy();
    }

}
