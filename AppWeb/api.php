<?php

session_start();

header('Access-Control-Allow-Origin: *');

ini_set('memory_limit', '-1');

set_time_limit(0);

date_default_timezone_set('America/Sao_Paulo');

//
//
//
$host = "http://" . $_SERVER["HTTP_HOST"];

$_SESSION["ROOT_PATH"] = $host . dirname($_SERVER['SCRIPT_NAME']);
$_SESSION["ROOT_PATH_ABS"] = __DIR__;
$_SESSION["JQUERY_FRAMEWORK_PATH"] = $host . dirname($_SERVER['SCRIPT_NAME']);
$_SESSION["KHRONUS_FRAMEWORK_PATH"] = __DIR__;

if (stripos($host, "localhost") !== false) {
//    $_SESSION["JQUERY_FRAMEWORK_PATH"] = $host . "/jquery-framework-v200/";
//    $_SESSION["KHRONUS_FRAMEWORK_PATH"] = "Y:\\khronus-framework\\v3.0.0";

    $_SESSION["JQUERY_FRAMEWORK_PATH"] = $host . "/jquery-framework-v200/";
    $_SESSION["KHRONUS_FRAMEWORK_PATH"] = "Y:\Dev\VSISolucoes\Khronus.Framework\Php\\v3.0.0";
}

//if (!isset($_SESSION['APP_INITIALIZED']) || stripos($host, "localhost") !== false || $_SESSION['CURRENT_PATH'] != $_SESSION["ROOT_PATH"]) {
//    
//    //
//    //
//    //
//    $document = new DOMDocument('1.0', 'utf-8');
//    $document->load("app-cfg.xml");
//
//    $node = $document->getElementsByTagName("ActivationCode");
//
//    $id = $node->item(0)->nodeValue;
//
//    //
//    //
//    //
//    $json = file_get_contents("http://www.vsisolucoes.com.br/app/cmanager/core/rest/v1.0/index.php?endpoint=aplicacao&filter=GERAN_CODIGO='$id'");
//    //$json = file_get_contents("http://sotisolutions.web1208.kinghost.net/app/cmanager/core/rest/v1.0/index.php?endpoint=aplicacao&filter=GERAN_CODIGO='$id'");
//    //$json = file_get_contents("https://vsisolucoes.000webhostapp.com/app/cmanager/core/rest/v1.0/index.php?endpoint=aplicacao&filter=GERAN_CODIGO='$id'");
//    
//    $obj = json_decode($json);
//
//    $_SESSION["GERAN_APLICACAO_TITULO"] = $obj->status_message[0]->GERAN_APLICACAO_TITULO;
//    $_SESSION["GERAN_APLICACAO_SUB_TITULO"] = $obj->status_message[0]->GERAN_APLICACAO_SUB_TITULO;
//    $_SESSION["GERAN_APLICACAO_DESCRICAO"] = $obj->status_message[0]->GERAN_APLICACAO_DESCRICAO;
//
//    $_SESSION["GERAN_BD_SERVIDOR"] = $obj->status_message[0]->GERAN_BD_SERVIDOR;
//    $_SESSION["GERAN_BD_PORTA"] = $obj->status_message[0]->GERAN_BD_PORTA;
//    $_SESSION["GERAN_BD_NOME"] = $obj->status_message[0]->GERAN_BD_NOME;
//    $_SESSION["GERAN_BD_USUARIO"] = $obj->status_message[0]->GERAN_BD_USUARIO;
//    $_SESSION["GERAN_BD_SENHA"] = $obj->status_message[0]->GERAN_BD_SENHA;
//    $_SESSION["GERAN_BD_OPCOES"] = $obj->status_message[0]->GERAN_BD_OPCOES;
//    
//    $_SESSION['APP_INITIALIZED'] = true;
//    
//    $_SESSION['CURRENT_PATH'] = $_SESSION["ROOT_PATH"];
//}

//$_SESSION["GERAN_BD_SERVIDOR"] = "srv94.prodns.com.br";
//$_SESSION["GERAN_BD_PORTA"] = "3306";
//$_SESSION["GERAN_BD_NOME"] = "crisagua_02";
//$_SESSION["GERAN_BD_USUARIO"] = "crisagua_02";
//$_SESSION["GERAN_BD_SENHA"] = "SysCrisAgua2021OK10";
//$_SESSION["GERAN_BD_OPCOES"] = "charset=utf8";

$_SESSION["GERAN_BD_SERVIDOR"] = "mysql.vsisolucoes.com.br";
$_SESSION["GERAN_BD_PORTA"] = "3306";
$_SESSION["GERAN_BD_NOME"] = "vsisolucoes13";
$_SESSION["GERAN_BD_USUARIO"] = "vsisolucoes13";
$_SESSION["GERAN_BD_SENHA"] = "V123456";
$_SESSION["GERAN_BD_OPCOES"] = "charset=utf8";

//
//
//
require_once "loader.php";

$action = $_REQUEST["action"];

if ($action == 'builder') {
    builder();
} else if ($action == 'list_tables') {
    list_tables();
} else if ($action == 'create_ui') {
    create_ui();
} else {
    processRequest();
}

//
//
//
function builder() {

    define("NEW_LINE", "\n");

    $html = '<!DOCTYPE html>' . NEW_LINE;
    $html .= '<html lang="en">' . NEW_LINE;
    $html .= '    <head>' . NEW_LINE;
    $html .= '' . NEW_LINE;
    $html .= '    </head>' . NEW_LINE;
    $html .= '' . NEW_LINE;
    $html .= '    <body>' . NEW_LINE;
    $html .= '        <div class="container">' . NEW_LINE;
    $html .= '            <div class="row">' . NEW_LINE;
    $html .= '                <div class="col-md-4 col-md-offset-4">' . NEW_LINE;
    $html .= '                    <div class="login-panel panel panel-default">' . NEW_LINE;
    $html .= '                        <div class="panel-heading">' . NEW_LINE;
    $html .= '                            <h3 class="panel-title">Escolha abaixo o que deseja criar</h3>' . NEW_LINE;
    $html .= '                        </div>' . NEW_LINE;
    $html .= '                        <div class="panel-body">' . NEW_LINE;
    $html .= '                            <form role="form" id="form1">' . NEW_LINE;
    $html .= '' . NEW_LINE;
    $html .= '                                <div class="form-group">' . NEW_LINE;
    $html .= '                                    <label for="name">Nome</label>' . NEW_LINE;
    $html .= '                                    <input type="text" class="form-control" id="name" name="name" required="required" placeholder="Test"/>' . NEW_LINE;
    $html .= '                                </div>' . NEW_LINE;
    $html .= '' . NEW_LINE;
    $html .= '                                <div class="form-group">' . NEW_LINE;
    $html .= '                                    <label for="description">Descrição</label>' . NEW_LINE;
    $html .= '                                    <input type="text" class="form-control" id="description" name="description" required="required" placeholder="Test"/>' . NEW_LINE;
    $html .= '                                </div>' . NEW_LINE;
    $html .= '' . NEW_LINE;
    $html .= '                                <div class="form-group">' . NEW_LINE;
    $html .= '                                    <label for="table">Tabela</label>' . NEW_LINE;
    $html .= '                                    <select class="form-control" id="table" name="table">' . NEW_LINE;
    $html .= '                                    </select>' . NEW_LINE;
    $html .= '                                </div>' . NEW_LINE;
    $html .= '' . NEW_LINE;
    $html .= '                                <div class="checkbox">' . NEW_LINE;
    $html .= '                                    <label>' . NEW_LINE;
    $html .= '                                        <input name="createClassModel" type="checkbox" value="true" >Modelo' . NEW_LINE;
    $html .= '                                    </label>' . NEW_LINE;
    $html .= '                                </div>' . NEW_LINE;
    $html .= '' . NEW_LINE;
    $html .= '                                <div class="checkbox">' . NEW_LINE;
    $html .= '                                    <label>' . NEW_LINE;
    $html .= '                                        <input name="createClassBO" type="checkbox" value="true" >Classe de negócio' . NEW_LINE;
    $html .= '                                    </label>' . NEW_LINE;
    $html .= '                                </div>' . NEW_LINE;
    $html .= '' . NEW_LINE;
    $html .= '                                <div class="checkbox">' . NEW_LINE;
    $html .= '                                    <label>' . NEW_LINE;
    $html .= '                                        <input name="createController" type="checkbox" value="true" >Controlador ' . NEW_LINE;
    $html .= '                                    </label>' . NEW_LINE;
    $html .= '                                </div>' . NEW_LINE;
    $html .= '' . NEW_LINE;
    $html .= '                                <div class="checkbox">' . NEW_LINE;
    $html .= '                                    <label>' . NEW_LINE;
    $html .= '                                        <input name="createUIList" type="checkbox" value="true">Tela' . NEW_LINE;
    $html .= '                                    </label>' . NEW_LINE;
    $html .= '                                </div>' . NEW_LINE;
    $html .= '' . NEW_LINE;
    $html .= '                                <div class="checkbox">' . NEW_LINE;
    $html .= '                                    <label>' . NEW_LINE;
    $html .= '                                        <input name="createUIListScript" type="checkbox" value="true">Script' . NEW_LINE;
    $html .= '                                    </label>' . NEW_LINE;
    $html .= '                                </div>' . NEW_LINE;
    $html .= '' . NEW_LINE;
//    $html .= '                                <div class="checkbox">' . NEW_LINE;
//    $html .= '                                    <label>' . NEW_LINE;
//    $html .= '                                        <input name="createUIMain" type="checkbox" value="true">Tela de Manutenção' . NEW_LINE;
//    $html .= '                                    </label>' . NEW_LINE;
//    $html .= '                                </div>' . NEW_LINE;
//    $html .= '' . NEW_LINE;
//    $html .= '                                <div class="checkbox">' . NEW_LINE;
//    $html .= '                                    <label>' . NEW_LINE;
//    $html .= '                                        <input name="createUIMainScript" type="checkbox" value="true">Tela de Manutenção(Script)' . NEW_LINE;
//    $html .= '                                    </label>' . NEW_LINE;
//    $html .= '                                </div>' . NEW_LINE;
//    $html .= '' . NEW_LINE;
    $html .= '                                <input type="submit" id="submit" name="submit" value="Criar" class="btn btn-lg btn-success btn-block" />' . NEW_LINE;
    $html .= '                            </form>' . NEW_LINE;
    $html .= '                        </div>' . NEW_LINE;
    $html .= '                    </div>' . NEW_LINE;
    $html .= '                </div>' . NEW_LINE;
    $html .= '            </div>' . NEW_LINE;
    $html .= '        </div>' . NEW_LINE;
    $html .= '' . NEW_LINE;
    $html .= '        <?php // include_once "../views/dialogs.php"; ?>' . NEW_LINE;
    $html .= '' . NEW_LINE;
    $html .= '        <!-- jQuery -->' . NEW_LINE;
    $html .= '        <script src="https://code.jquery.com/jquery-1.12.4.min.js" integrity="sha256-ZosEbRLbNQzLpnKIkEdrPv7lOy9C27hHQ+Xp8a4MxAQ=" crossorigin="anonymous"></script>' . NEW_LINE;
    $html .= '' . NEW_LINE;
    $html .= '        <script type="text/javascript">' . NEW_LINE;
    $html .= '' . NEW_LINE;
    $html .= '            $(document).ready(function () {' . NEW_LINE;
    $html .= '                $.ajax({' . NEW_LINE;
    $html .= '                    url: "index.php?action=list_tables",' . NEW_LINE;
    $html .= '                    success: function (data) {' . NEW_LINE;
    $html .= '                        if (data["status_message"] === "Success") {' . NEW_LINE;
    $html .= '                            for (var i = 0; i < data.status_data.length; i++) {' . NEW_LINE;
    $html .= '                                var value = data.status_data[i];' . NEW_LINE;
    $html .= '' . NEW_LINE;
    $html .= '                                $("#table").append("<option value=\"" + value + "\">" + value + "</option>");' . NEW_LINE;
    $html .= '                            }' . NEW_LINE;
    $html .= '                        } else {' . NEW_LINE;
    $html .= '                            if (data["status_message"] !== undefined) {' . NEW_LINE;
    $html .= '                                data = data["status_message"];' . NEW_LINE;
    $html .= '                            }' . NEW_LINE;
    $html .= '' . NEW_LINE;
    $html .= '                            //$("#modalAlertMessage").contents().find("body").html(data);' . NEW_LINE;
    $html .= '                            //$("#modalAlert").modal("show");' . NEW_LINE;
    $html .= '                            alert(data);' . NEW_LINE;
    $html .= '                        }' . NEW_LINE;
    $html .= '                    },' . NEW_LINE;
    $html .= '                    error: function (e) {' . NEW_LINE;
    $html .= '                        //$("#modalErrorMessage").contents().find("body").html(e.responseText);' . NEW_LINE;
    $html .= '                        //$("#modalError").modal("show");' . NEW_LINE;
    $html .= '                        alert(e.responseText);' . NEW_LINE;
    $html .= '                    },' . NEW_LINE;
    $html .= '                    beforeSend: function () {' . NEW_LINE;
    $html .= '                        //$("#submit").attr("disabled", true);' . NEW_LINE;
    $html .= '                        //$.blockUI({message: ""});' . NEW_LINE;
    $html .= '                    },' . NEW_LINE;
    $html .= '                    complete: function () {' . NEW_LINE;
    $html .= '                        //$("#submit").attr("disabled", false);' . NEW_LINE;
    $html .= '' . NEW_LINE;
    $html .= '                        //$.unblockUI();' . NEW_LINE;
    $html .= '                    }' . NEW_LINE;
    $html .= '                });' . NEW_LINE;
    $html .= '' . NEW_LINE;
    $html .= '                $("#form1").submit(function (e) {' . NEW_LINE;
    $html .= '' . NEW_LINE;
    $html .= '                    e.preventDefault();' . NEW_LINE;
    $html .= '' . NEW_LINE;
    $html .= '                    var formData = new FormData($(this)[0]);' . NEW_LINE;
    $html .= '' . NEW_LINE;
    $html .= '                    $.ajax({' . NEW_LINE;
    $html .= '                        type: "post",' . NEW_LINE;
    $html .= '                        enctype: "multipart/form-data",' . NEW_LINE;
    $html .= '                        url: "index.php?action=create_ui",' . NEW_LINE;
    $html .= '                        data: formData,' . NEW_LINE;
    $html .= '                        processData: false,' . NEW_LINE;
    $html .= '                        contentType: false,' . NEW_LINE;
    $html .= '                        success: function (data) {' . NEW_LINE;
    $html .= '                            if (data["status_message"] === "Success") {' . NEW_LINE;
    $html .= '                                alert(data["status_message"]);' . NEW_LINE;
    $html .= '' . NEW_LINE;
    $html .= '                            } else {' . NEW_LINE;
    $html .= '                                if (data["status_message"] !== null) {' . NEW_LINE;
    $html .= '                                    data = data["status_message"];' . NEW_LINE;
    $html .= '                                }' . NEW_LINE;
    $html .= '' . NEW_LINE;
    $html .= '                                alert(data);' . NEW_LINE;
    $html .= '                            }' . NEW_LINE;
    $html .= '                        },' . NEW_LINE;
    $html .= '                        error: function (e) {' . NEW_LINE;
    $html .= '//                                    $("#modalErrorMessage").contents().find("body").html(e.responseText);' . NEW_LINE;
    $html .= '//                                    $("#modalError").modal("show");' . NEW_LINE;
    $html .= '                            alert(data);' . NEW_LINE;
    $html .= '                        },' . NEW_LINE;
    $html .= '                        beforeSend: function () {' . NEW_LINE;
    $html .= '                            //$("#submit").attr("disabled", true);' . NEW_LINE;
    $html .= '                            //$.blockUI({message: ""});' . NEW_LINE;
    $html .= '                        },' . NEW_LINE;
    $html .= '                        complete: function () {' . NEW_LINE;
    $html .= '                            //$("#submit").attr("disabled", false);' . NEW_LINE;
    $html .= '                            //$.unblockUI();' . NEW_LINE;
    $html .= '                        }' . NEW_LINE;
    $html .= '                    });' . NEW_LINE;
    $html .= '                });' . NEW_LINE;
    $html .= '' . NEW_LINE;
    $html .= '            });' . NEW_LINE;
    $html .= '        </script>' . NEW_LINE;
    $html .= '    </body>' . NEW_LINE;
    $html .= '</html>' . NEW_LINE;

    echo($html);
}

function list_tables() {
    $query = ManagerConnection::getInstance()->prepare('show tables');
    $query->execute();

    $results = $query->fetchAll(PDO::FETCH_NUM);

    $rows = array();

    foreach ($results as $row) {
        $rows[] = $row[0];
    }

    $status_code = "200";
    $status_message = "Success";
    $status_data = $rows;

    JSonUtilities::encode($status_code, $status_message, $status_data);
}

function create_ui() {
    define("NEW_LINE", "\n");

    $name = $_REQUEST["name"];
    $description = $_REQUEST["description"];
    $tableName = $_REQUEST["table"];
    $createClassModel = $_REQUEST["createClassModel"];
    $createClassBO = $_REQUEST["createClassBO"];
    $createController = $_REQUEST["createController"];
    $createUIList = $_REQUEST["createUIList"];
    $createUIListScript = $_REQUEST["createUIListScript"];
    $createUIMain = $_REQUEST["createUIMain"];
    $createUIMainScript = $_REQUEST["createUIMainScript"];

    $filename = StringUtilities::stripAccents($name);
    $className = ucfirst(StringUtilities::stripAccents($name));

    $rootPath = $_SESSION["ROOT_PATH_ABS"];
    $corePath = $rootPath . "/core/rest/v1.0";

    $statement = ManagerConnection::getInstance()->query("SHOW FULL COLUMNS FROM $tableName");

    $results = $statement->fetchAll(PDO::FETCH_ASSOC);

    $keysName = array();

    $types = array();

    foreach ($results as $meta) {

        $fieldName = $meta['Field'];

        $type = $meta['Type'];

        $type = preg_replace('/[0-9(),]/i', '', $type);

        //
        // key
        //
        $key = $meta['Key'] === '' ? "false" : "true";

        if ($key === "true") {
            $keysName[] = $fieldName;
            $types[] = $type;
        }
    }

    //
    // Criacao do MODEL
    //
    if ($createClassModel != null) {

        $str = '<?php' . NEW_LINE . NEW_LINE;

        $str .= '/**' . NEW_LINE;
        $str .= ' * @TableName=' . $tableName . NEW_LINE;
        $str .= ' */' . NEW_LINE;
        $str .= 'class ' . $className . 'Model extends ValueObjectBase implements JsonSerializable {' . NEW_LINE;
//        $str .= '' . NEW_LINE;
//foreach (range(0, $statement->columnCount() - 1) as $columnIndex) {
        foreach ($results as $meta) {

            //$meta = $statement->getColumnMeta($columnIndex);
            //$fieldName = $meta['name'];
            $fieldName = $meta['Field'];

            //$description = $meta['name'];
            $comment = $meta['Comment'];

            //
            //type
            //
            //$type = $meta['native_type'];
            $type = $meta['Type'];

//    if ($type === 'LONG') {
//        $type = "Integer";
//    } else if ($type === 'VAR_STRING') {
//        $type = "String";
//    } else if ($type === 'TINY') {
//        $type = "Boolean";
//    } else if ($type === 'DATETIME') {
//        $type = "DateTime";
//    }
            $type = preg_replace('/[0-9(),]/i', '', $type);

            //$type = preg_replace('/[(),]/', '', $type); 
            //
            //Size
            //
            if ($type === 'date') {
                $size = 10;
            } else if ($type === 'datetime') {
                $size = 20;
            } else {
                //$size = $meta['len'];
                $size = $meta['Type'];

                //$in = "hello (world), my name (is andrew) and my number is (845) 235-0184";
                //$size = preg_match_all('/\(([A-Za-z0-9 ]+?)\)/', $size);
                //$size = preg_match('/\((.*?)\)/', $size);
                preg_match('/\((.*?)\)/', $size, $match);

                $size = preg_replace('/[()]/i', '', $match[0]);

                if (strstr($size, ",")) {
                    $s = split(",", $size);

                    $size = $s[0] + $s[1];
                }
            }

            //
            //Required
            //
            $required = $meta['Null'] === "NO" ? "true" : "false";

//            //
//            //key
//            //
//            $key = $meta['Key'] === '' ? "false" : "true";
//
//            if ($key === "true") {
//                $keysName[] = $fieldName;
//                $types[] = $type;
//            }

            $str .= '    /**' . NEW_LINE;
            $str .= '     * @ColumnName=' . $fieldName . NEW_LINE;
            $str .= '     * @Description=' . $comment . NEW_LINE;
            $str .= '     * @Type=' . $type . NEW_LINE;
            $str .= '     * @Size=' . $size . NEW_LINE;
            //$str .= '     * @Required=' . $required . NEW_LINE;
            if ($required === "true") {
                $str .= '     * @IsRequired' . NEW_LINE;
            }
            //$str .= '     * @Key=' . $key . NEW_LINE;
            if ($key === "true") {
                $str .= '     * @IsKey' . NEW_LINE;
            }

            $str .= '     */' . NEW_LINE;
            //$str .= '    private $' . $fieldName . ';' . NEW_LINE;
            $str .= '    public $' . $fieldName . ';' . NEW_LINE;
//            $str .= '    public function set' . $fieldName . '($' . $fieldName . '){$this->' . $fieldName . '=$' . $fieldName . ';}' . NEW_LINE;
//            $str .= '    public function get' . $fieldName . '(){return $this->' . $fieldName . ';}' . NEW_LINE . NEW_LINE;
            $str .= '' . NEW_LINE;
        }

//        $str .= '' . NEW_LINE;

        $str .= '    public function jsonSerialize() { return get_object_vars($this);}' . NEW_LINE;
        $str .= '}';
        $str .= '' . NEW_LINE;

        $file = "$corePath/model/" . ucfirst($filename) . "Model.php";

        FileUtilities::writeFile($file, $str);
    }

    /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //Criacao do BO
    //
    if ($createClassBO != null) {

        $str = '<?php' . NEW_LINE . NEW_LINE;

        $str .= 'class ' . $className . 'BO extends ' . $name . 'Model {' . NEW_LINE;
//        $str .= '' . NEW_LINE;
        $str .= '    public function getAutoIncrement($store, $table) {' . NEW_LINE;
        $str .= '        return CustomUtilities::getAutoIncrement($store, $table);' . NEW_LINE;
        $str .= '    }' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '    public function validate() {' . NEW_LINE;
        $str .= '        return parent::validate();' . NEW_LINE;
        $str .= '    }' . NEW_LINE;
//        $str .= '' . NEW_LINE;
        $str .= '}';
        $str .= '' . NEW_LINE;

        $file = "$corePath/bo/" . ucfirst($filename) . "BO.php";

        FileUtilities::writeFile($file, $str);
    }

    /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //Criacao do CONTROLLER
    //
    if ($createController != null) {

        $key = "";
        $x = 0;
        foreach ($keysName as $keyName) {
            $char = "";
            if ($types[$x] === "char" || $types[$x] === "varchar") {
                $char = "'";
            }

            //$key = $key . '"' . $keyName . '=' . $char . '" . $this->model->get' . $keyName . '() . "' . $char . '" AND ';
            $key .= $keyName . '=\'" . $_REQUEST["' . $keyName . '"] . "\' AND ';

            $x++;
        }

        if (strlen($key) > 0) {
            $key = '"' . substr($key, 0, strlen($key) - 5) . '"';
        }

        $str = '<?php' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= 'class ' . $className . 'Controller implements DBAction {' . NEW_LINE;
//        $str .= '' . NEW_LINE;
        $str .= '    private $model;' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '    public function __construct($data) {' . NEW_LINE;
        $str .= '        $this->model = new ' . $className . 'BO();' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        $reflectionClass = new ReflectionClass($this->model);' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        $properties = $reflectionClass->getParentClass()->getProperties();' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        foreach ($properties as $property) {' . NEW_LINE;
        $str .= '            $property->setAccessible(true);' . NEW_LINE;
        $str .= '            $property->setValue($this->model, $data[$property->getName()]);' . NEW_LINE;
        $str .= '        }' . NEW_LINE;
        $str .= '    }' . NEW_LINE;
        $str .= '' . NEW_LINE;

        $str .= '    private function show_ui($act){' . NEW_LINE;
        $str .= '        $action = $act;' . NEW_LINE;
        $str .= '        require $_SESSION["ROOT_PATH_ABS"] . "/view/' . strtolower($filename) . '.php";' . NEW_LINE;
        $str .= '    }' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '    public function show_list() {' . NEW_LINE;
        $str .= '        $this->show_ui("show_list");' . NEW_LINE;
        $str .= '    }' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '    public function create() {' . NEW_LINE;
        $str .= '        $this->show_ui("create");' . NEW_LINE;
        $str .= '    }' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '    public function edit() {' . NEW_LINE;
        $str .= '        $this->show_ui("edit");' . NEW_LINE;
        $str .= '    }' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '    public function remove() {' . NEW_LINE;
        $str .= '        $this->show_ui("remove");' . NEW_LINE;
        $str .= '    }' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '    public function view() {' . NEW_LINE;
        $str .= '        $this->show_ui("view");' . NEW_LINE;
        $str .= '    }' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '    public function cancel() {' . NEW_LINE;
        $str .= '        $this->show_ui("cancel");' . NEW_LINE;
        $str .= '    }' . NEW_LINE;
        $str .= '' . NEW_LINE;

        $str .= '    public function add() {' . NEW_LINE;
        $str .= '        ManagerBO::beginTransaction();' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        $ret = ManagerBO::add($this->model);' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        if ($ret != null) {' . NEW_LINE;
        $str .= '            ManagerBO::rollBackTransaction();' . NEW_LINE;
        $str .= '        } else {' . NEW_LINE;
        $str .= '            ManagerBO::commitTransaction();' . NEW_LINE;
        $str .= '        }' . NEW_LINE;
        $str .= '        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);' . NEW_LINE;
        $str .= '    }' . NEW_LINE;

        $str .= '' . NEW_LINE;

        $str .= '    public function update() {' . NEW_LINE;
        $str .= '        ManagerBO::beginTransaction();' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        $ret = ManagerBO::update($this->model, ' . $key . ');' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        if ($ret != null) {' . NEW_LINE;
        $str .= '            ManagerBO::rollBackTransaction();' . NEW_LINE;
        $str .= '        } else {' . NEW_LINE;
        $str .= '            ManagerBO::commitTransaction();' . NEW_LINE;
        $str .= '        }' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);' . NEW_LINE;
        $str .= '    } ' . NEW_LINE;

        $str .= '' . NEW_LINE;

        $str .= '    public function delete() {' . NEW_LINE;
        $str .= '        $ret = ManagerBO::delete(' . $className . 'BO::class, ' . $key . ');' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);' . NEW_LINE;
        $str .= '    }' . NEW_LINE;

        $str .= '' . NEW_LINE;

        $str .= '    public function find() {' . NEW_LINE;
        $str .= '        $ret = ManagerBO::findByExpression(' . $className . 'BO::class, ' . $key . ');' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        JSonUtilities::encode($ret != null ? "OK" : $ret, $ret);' . NEW_LINE;
        $str .= '    }' . NEW_LINE;

        $str .= '' . NEW_LINE;

        $str .= '    public function enum() {' . NEW_LINE;
        $str .= '        $filter=$_REQUEST[\'filter\']; ' . NEW_LINE;
        $str .= '        $order=$_REQUEST[\'order\']; ' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        $expression = "";' . NEW_LINE;
        $str .= '        $expression .= "SELECT * ";' . NEW_LINE;
        $str .= '        $expression .= "FROM ' . $tableName . ' ";' . NEW_LINE;
        $str .= '        $expression .= "WHERE 1=1 ";' . NEW_LINE;
        $str .= '' . NEW_LINE;

        $str .= '        if (!StringUtilities::isEmptyOrNull($filter)) {' . NEW_LINE;
        $str .= '            $expression .= " AND " . $filter;' . NEW_LINE;
        $str .= '        }' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        if (!StringUtilities::isEmptyOrNull($order)) {' . NEW_LINE;
        $str .= '            $expression .= $order;' . NEW_LINE;
        $str .= '        }' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        $ret = ManagerBO::getListBySelect($expression);' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        JSonUtilities::encode(is_array($ret) ? "OK" : $ret, $ret);' . NEW_LINE;
        $str .= '    }' . NEW_LINE;

//        $str .= '' . NEW_LINE;

        $str .= '}' . NEW_LINE;

        //$file = "$corePath/controller/" . strtolower($filename) . "-controller.php";
        $file = "$corePath/controller/" . $filename . "Controller.php";

        FileUtilities::writeFile($file, $str);
    }

    /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //UI List
    //
    if ($createUIList != null) {

        //
        //
        //
        $str = '<?php' . NEW_LINE;
        $str .= '    session_start();' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '    if ($_SESSION["GERAN_BD_SERVIDOR"] == null) {' . NEW_LINE;
        $str .= '        header("location: " . $_SESSION["ROOT_PATH"] . "/index.php");' . NEW_LINE;
        $str .= '    }' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '    $action = $_REQUEST["action"];' . NEW_LINE;
        $str .= '?>' . NEW_LINE;
        //$str .= '' . NEW_LINE;
        $str .= '<!DOCTYPE html>' . NEW_LINE;
        $str .= '<html>' . NEW_LINE;
        $str .= '    <head>' . NEW_LINE;
        $str .= '        <?php include_once "_header.php"; ?> ' . NEW_LINE;
        $str .= '        <link rel="stylesheet" type="text/css" href="<?php echo($_SESSION["ROOT_PATH"]) ?>/css/' . strtolower($filename) . '.css">' . NEW_LINE;
        $str .= '    </head>' . NEW_LINE;
        $str .= '    <body class="hold-transition skin-blue sidebar-mini sidebar-collapse">' . NEW_LINE;
        $str .= '        <div class="wrapper">' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '            <header class="main-header">' . NEW_LINE;
        $str .= '                <?php include_once "_menu_top.php"; ?> ' . NEW_LINE;
        $str .= '            </header>' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '            <!-- Left side column. contains the logo and sidebar -->' . NEW_LINE;
        $str .= '            <aside class="main-sidebar">' . NEW_LINE;
        $str .= '                <?php include_once "_sidebar_left.php"; ?>' . NEW_LINE;
        $str .= '                <!-- /.sidebar -->' . NEW_LINE;
        $str .= '            </aside>' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '            <!-- Content Wrapper. Contains page content -->' . NEW_LINE;
        $str .= '            <div class="content-wrapper">' . NEW_LINE;
        $str .= '                <!-- Content Header (Page header) -->' . NEW_LINE;
        $str .= '                <section class="content-header">' . NEW_LINE;
        $str .= '                    <h1>' . $name . '</h1>' . NEW_LINE;
        $str .= '                    <small>' . $description . '</small>' . NEW_LINE;
        $str .= '                    <!--                    <ol class="breadcrumb">' . NEW_LINE;
        $str .= '                                            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>' . NEW_LINE;
        $str .= '                                            <li><a href="#">Forms</a></li>' . NEW_LINE;
        $str .= '                                            <li class="active">General Elements</li>' . NEW_LINE;
        $str .= '                                        </ol>-->' . NEW_LINE;
        $str .= '                </section>' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '                <!-- Main content -->' . NEW_LINE;
        $str .= '                <section class="content">' . NEW_LINE;
        $str .= '                    <div class="row">' . NEW_LINE;
        $str .= '                        <!-- left column -->' . NEW_LINE;
        $str .= '                        <div class="col-md-12">' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '                            <?php if ($action == null) { ?>' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '                                <div class="box box-primary">' . NEW_LINE;
        $str .= '                                    <div class="box-header with-border">' . NEW_LINE;
        $str .= '                                        <!--<h3 class="box-title">Different Width</h3>-->' . NEW_LINE;
        $str .= '                                    </div>' . NEW_LINE;
        $str .= '                                    <div class="box-body">' . NEW_LINE;
        $str .= '                                        <div class="row">' . NEW_LINE;
        $str .= '                                            <div class="col-lg-12">' . NEW_LINE;
        $str .= '                                                <div id="toolbar">' . NEW_LINE;
        $str .= '                                                    <button class="btn btn-primary" type="button" id="add" aria-label="add" title="Incluir">' . NEW_LINE;
        $str .= '                                                        <i class="glyphicon glyphicon-plus"></i>' . NEW_LINE;
        $str .= '                                                    </button>' . NEW_LINE;
        $str .= '                                                    <button class="btn btn-primary" type="button" id="edit" aria-label="edit" title="Alterar">' . NEW_LINE;
        $str .= '                                                        <i class="fa fa-pencil"></i>' . NEW_LINE;
        $str .= '                                                    </button>' . NEW_LINE;
        $str .= '                                                    <button class="btn btn-primary" type="button" id="remove" aria-label="remove" title="Excluir">' . NEW_LINE;
        $str .= '                                                        <i class="fa fa-trash-o"></i>' . NEW_LINE;
        $str .= '                                                    </button>' . NEW_LINE;
        $str .= '                                                    <button class="btn btn-primary" type="button" id="view" aria-label="view" title="Visualizar">' . NEW_LINE;
        $str .= '                                                        <i class="fa fa-credit-card"></i>' . NEW_LINE;
        $str .= '                                                    </button>' . NEW_LINE;
        $str .= '                                                </div>' . NEW_LINE;
        $str .= '                                                <table id="table" class="table table-striped table-bordered" data-search="true" data-show-refresh="true" data-pagination="true" data-page-list="[10, 25, 50, 100, ALL]" data-toolbar="#toolbar">' . NEW_LINE;
        $str .= '                                                    <thead>' . NEW_LINE;
        $str .= '                                                        <tr>' . NEW_LINE;
        foreach ($results as $meta) {

            $fieldName = $meta['Field'];

            $comment = $meta['Comment'];

            //
            //
            //
            $type = $meta['Type'];

            $type = preg_replace('/[0-9(),]/i', '', $type);

            if ($type == "int") {
                $formatter = '';
                $align = 'right';
            } else if ($type == "float" || $type == "decimal") {
                $formatter = 'data-formatter="numberFormatter"';
                $align = 'right';
            } else if ($type == "date") {
                $formatter = 'data-formatter="dateFormatter"';
                $align = 'center';
            } else if ($type == "datetime") {
                $formatter = 'data-formatter="dateTimeFormatter"';
                $align = 'center';
            } else {
                $formatter = '';
                $align = 'left';
            }

            $str .= '                                                               <th data-sortable="true" data-field="' . $fieldName . '" data-align="' . $align . '" ' . $formatter . '>' . $comment . '</th>' . NEW_LINE;
        }
        $str .= '                                                        </tr>' . NEW_LINE;
        $str .= '                                                    </thead>' . NEW_LINE;
        $str .= '                                                </table>' . NEW_LINE;
        $str .= '                                            </div>' . NEW_LINE;
        $str .= '                                        </div>' . NEW_LINE;
        $str .= '                                    </div>' . NEW_LINE;
        $str .= '                                    <!-- /.box-body -->' . NEW_LINE;
        $str .= '                                    <div class="box-footer">' . NEW_LINE;
        $str .= '                                    </div>' . NEW_LINE;
        $str .= '                                </div>' . NEW_LINE;
        $str .= '                                <!-- /.box -->' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '                            <?php } else { ?>' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '                                <form id="form1">' . NEW_LINE;
        $str .= '                                    <div class="box box-primary">' . NEW_LINE;
        $str .= '                                        <div class="box-header with-border">' . NEW_LINE;
        $str .= '                                            <!--<h3 class="box-title">Different Width</h3>-->' . NEW_LINE;
        $str .= '                                        </div>' . NEW_LINE;
        $str .= '                                        <div class="box-body">' . NEW_LINE;
        $str .= '                                            <fieldset id="panel1">' . NEW_LINE;
        $x = 1;

        $row = 0;

        $str .= '                                                <div class="row">' . NEW_LINE;

        do {

            $meta = $results[$row];

            $fieldName = $meta['Field'];

            $comment = $meta['Comment'];

            //
            //
            //
            $type = $meta['Type'];

            $type = preg_replace('/[0-9(),]/i', '', $type);

            if ($type == "int") {
                $type = 'type="number" step="1"';
            } else if ($type == "float" || $type == "decimal") {
                $type = 'type="number" step="0.01"';
            } else if ($type == "date") {
                $type = 'type="date"';
            } else if ($type == "datetime") {
                $type = 'type="date"';
            } else {
                $type = 'type="text"';
            }

//            //
//            // key
//            //
//            $key = $meta['Key'] === '' ? "false" : "true";
//
//            if ($key === "true") {
//                $keysName[] = $fieldName;
//                $types[] = $type;
//            }

            $str .= '                                                    <div class="col-md-3 col-sm-12 col-xs-12 form-group">' . NEW_LINE;
            $str .= '                                                        <label for="' . $fieldName . '">' . $comment . '</label>' . NEW_LINE;
            $str .= '                                                        <input ' . $type . ' class="form-control" id="' . $fieldName . '" name="' . $fieldName . '" />' . NEW_LINE;
            $str .= '                                                    </div>' . NEW_LINE;

            if ($x >= 4) {
                $str .= '                                                </div>' . NEW_LINE;
                $str .= '                                                <div class="row">' . NEW_LINE;

                $x = 0;
            }

            $x++;

            $row++;

            if ($row >= count($results)) {

                break;
            }
        } while ($row < count($results));

        $str .= '                                                </div>' . NEW_LINE;
        $str .= '                                            </fieldset>' . NEW_LINE;
        $str .= '                                        </div>' . NEW_LINE;
        $str .= '                                        <!-- /.box-body -->' . NEW_LINE;
        $str .= '                                        <div class="box-footer">' . NEW_LINE;
        $str .= '                                            <div class="pull-right">' . NEW_LINE;
        $str .= '                                                <input type="submit" class="btn btn-primary" id="submit" value="OK">' . NEW_LINE;
        $str .= '                                                <input type="button" class="btn btn-default" id="cancel" value="Cancelar">' . NEW_LINE;
        $str .= '                                            </div>' . NEW_LINE;
        $str .= '                                        </div>' . NEW_LINE;
        $str .= '                                    </div>' . NEW_LINE;
        $str .= '                                </form>' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '                            <?php } ?>' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '                            <!-- /.box -->' . NEW_LINE;
        $str .= '                        </div>' . NEW_LINE;
        $str .= '                        <!--/.col (left) -->' . NEW_LINE;
        $str .= '                    </div>' . NEW_LINE;
        $str .= '                    <!-- /.row -->' . NEW_LINE;
        $str .= '                </section>' . NEW_LINE;
        $str .= '                <!-- /.content -->' . NEW_LINE;
        $str .= '            </div>' . NEW_LINE;
        $str .= '            <!-- /.content-wrapper -->' . NEW_LINE;
        $str .= '            <footer class="main-footer">' . NEW_LINE;
        $str .= '                <div class="pull-right hidden-xs">' . NEW_LINE;
        $str .= '                    <b>Version</b> 2.4.0' . NEW_LINE;
        $str .= '                </div>' . NEW_LINE;
        $str .= '                <strong>Copyright &copy; 2014-2016 <a href="https://adminlte.io">Almsaeed Studio</a>.</strong> All rights' . NEW_LINE;
        $str .= '                reserved.' . NEW_LINE;
        $str .= '            </footer>' . NEW_LINE;
        //$str .= '' . NEW_LINE;
        $str .= '            <!-- Control Sidebar -->' . NEW_LINE;
        $str .= '            <aside class="control-sidebar control-sidebar-dark">' . NEW_LINE;
        $str .= '                <?php include_once "_sidebar_right.php"; ?>' . NEW_LINE;
        $str .= '            </aside>' . NEW_LINE;
        //$str .= '' . NEW_LINE;
        $str .= '            <!-- /.control-sidebar -->' . NEW_LINE;
        $str .= '            <!-- Add the sidebars background. This div must be placed' . NEW_LINE;
        $str .= '                 immediately after the control sidebar -->' . NEW_LINE;
        $str .= '            <div class="control-sidebar-bg"></div>' . NEW_LINE;
        $str .= '        </div>' . NEW_LINE;
        $str .= '        <!-- ./wrapper -->' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        <?php include_once "_dialogs.php"; ?>' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        <?php include_once "_script.php"; ?>' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        <script type="text/javascript" language="javascript" src="<?php echo($_SESSION["ROOT_PATH"]) ?>/js/' . strtolower($filename) . '.js"></script>' . NEW_LINE;
        $str .= '    </body>' . NEW_LINE;
        $str .= '</html>' . NEW_LINE;

        $file = "$rootPath/view/" . strtolower($filename) . ".php";

        FileUtilities::writeFile($file, $str);
    }

    //
    // script
    //    
    if ($createUIListScript != null) {

        $key1 = "";
        $key2 = "";
        $x = 0;
        foreach ($keysName as $keyName) {
//            $char = "";
//            if ($types[$x] === "char" || $types[$x] === "varchar") {
//                $char = "'";
//            }
            //$key = $key . '"' . $keyName . '=' . $char . '" . $this->model->get' . $keyName . '() . "' . $char . '" AND ';
            $key1 .= $keyName . '=" + row.' . $keyName . ' + "&';
            $key2 .= $keyName . '=" + $.url().param("' . $keyName . '") + "&';

            $x++;
        }

        if (strlen($key1) > 0) {
            $key1 = substr($key1, 0, strlen($key1) - 5);
        }

        if (strlen($key2) > 0) {
            $key2 = substr($key2, 0, strlen($key2) - 5);
        }

        $str = '';
        $str .= 'var action = $.url().param("action");' . NEW_LINE;
        $str .= 'var code = $.url().param("code");' . NEW_LINE;
//        $str .= 'var url = loadURL();' . NEW_LINE;
        $str .= 'var row = null;' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '$(document).ready(function () {' . NEW_LINE;
        $str .= '    $("header").block({ message: null });' . NEW_LINE;
        $str .= '    $("div.wrapper").block({ message: "Carregando..." });' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '    if (action === undefined) {' . NEW_LINE;
        $str .= '        $.ajax({' . NEW_LINE;
        //$str .= '            url: "?endpoint=' . strtolower($filename) . '&action=enum",' . NEW_LINE;
        $str .= '            url: "?endpoint=' . $filename . '&action=enum",' . NEW_LINE;
        $str .= '            dataType: "json",' . NEW_LINE;
        $str .= '            success: function (data) {' . NEW_LINE;
        $str .= '                if (data["status_code"] !== undefined) {' . NEW_LINE;
        $str .= '                    if (data["status_code"] === "OK") {' . NEW_LINE;
        $str .= '                        $("#table").bootstrapTable("destroy");' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '                        $("#table").bootstrapTable({' . NEW_LINE;
        $str .= '                            filterControl: true,' . NEW_LINE;
        $str .= '                            data: data["status_message"],' . NEW_LINE;
        $str .= '                            formatLoadingMessage: function () {' . NEW_LINE;
        $str .= '                                return "Carregando, por favor aguarde...";' . NEW_LINE;
        $str .= '                            },' . NEW_LINE;
        $str .= '                            formatRecordsPerPage: function (pageNumber) {' . NEW_LINE;
        $str .= '                                return pageNumber + " linhas por pagina";' . NEW_LINE;
        $str .= '                            },' . NEW_LINE;
        $str .= '                            formatShowingRows: function (pageFrom, pageTo, totalRows) {' . NEW_LINE;
        $str .= '                                return "Exibindo de " + pageFrom + " a " + pageTo + " de " + totalRows + " linhas";' . NEW_LINE;
        $str .= '                            },' . NEW_LINE;
        $str .= '                            formatSearch: function () {' . NEW_LINE;
        $str .= '                                return "Buscar";' . NEW_LINE;
        $str .= '                            },' . NEW_LINE;
        $str .= '                            formatNoMatches: function () {' . NEW_LINE;
        $str .= '                                return "Nenhum registro encontrado";' . NEW_LINE;
        $str .= '                            },' . NEW_LINE;
        $str .= '                            formatRefresh: function () {' . NEW_LINE;
        $str .= '                                return "Atualizar";' . NEW_LINE;
        $str .= '                            },' . NEW_LINE;
        $str .= '                            formatAllRows: function () {' . NEW_LINE;
        $str .= '                                return "Todos";' . NEW_LINE;
        $str .= '                            }' . NEW_LINE;
        $str .= '                        });' . NEW_LINE;
        $str .= '                    } else {' . NEW_LINE;
        $str .= '                        if (data["status_message"] !== null) {' . NEW_LINE;
        $str .= '                            data = data["status_message"];' . NEW_LINE;
        $str .= '                        }' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '                        $("#modalAlertMessage").contents().find("body").html(data);' . NEW_LINE;
        $str .= '                        $("#modalAlert").modal("show");' . NEW_LINE;
        $str .= '                    }' . NEW_LINE;
        $str .= '                } else {' . NEW_LINE;
        $str .= '                    $("#modalAlertMessage").contents().find("body").html(data);' . NEW_LINE;
        $str .= '                    $("#modalAlert").modal("show");' . NEW_LINE;
        $str .= '                }' . NEW_LINE;
        $str .= '            },' . NEW_LINE;
        $str .= '            error: function (e) {' . NEW_LINE;
        $str .= '                $("#modalErrorMessage").contents().find("body").html(e.responseText);' . NEW_LINE;
        $str .= '                $("#modalError").modal("show");' . NEW_LINE;
        $str .= '            },' . NEW_LINE;
        $str .= '            beforeSend: function () {' . NEW_LINE;
        $str .= '                //$.blockUI({message: ""});' . NEW_LINE;
        $str .= '            },' . NEW_LINE;
        $str .= '            complete: function () {' . NEW_LINE;
        $str .= '                //$.unblockUI();' . NEW_LINE;
        $str .= '                //window.parent.$.unblockUI();' . NEW_LINE;
        $str .= '            }' . NEW_LINE;
        $str .= '        });' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        $("#table").on("click-row.bs.table", function (e, r, $element) {' . NEW_LINE;
        $str .= '            $(".success").removeClass("success");' . NEW_LINE;
        $str .= '            $($element).addClass("success");' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '            row = r;' . NEW_LINE;
        $str .= '        });' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        $("#add").on("click", function () {' . NEW_LINE;
        //$str .= '            $(location).attr("href", "?endpoint=' . strtolower($filename) . '&action=create");' . NEW_LINE;
        $str .= '            $(location).attr("href", "?endpoint=' . $filename . '&action=create");' . NEW_LINE;
        $str .= '        });' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        $("#edit").on("click", function () {' . NEW_LINE;
        $str .= '            if (row === null) {' . NEW_LINE;
        $str .= '                alert("Para essa ação selecione um registro");' . NEW_LINE;
        $str .= '                return;' . NEW_LINE;
        $str .= '            }' . NEW_LINE;
        $str .= '' . NEW_LINE;
        //$str .= '            $(location).attr("href", "?endpoint=' . strtolower($filename) . '&action=edit&' . $key1 . ');' . NEW_LINE;
        $str .= '            $(location).attr("href", "?endpoint=' . $filename . '&action=edit&' . $key1 . ');' . NEW_LINE;
        $str .= '        });' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        $("#remove").on("click", function () {' . NEW_LINE;
        $str .= '            if (row === null) {' . NEW_LINE;
        $str .= '                alert("Para essa ação selecione um registro");' . NEW_LINE;
        $str .= '                return;' . NEW_LINE;
        $str .= '            }' . NEW_LINE;
        $str .= '' . NEW_LINE;
        //$str .= '            $(location).attr("href", "?endpoint=' . strtolower($filename) . '&action=remove&' . $key1 . ');' . NEW_LINE;
        $str .= '            $(location).attr("href", "?endpoint=' . $filename . '&action=remove&' . $key1 . ');' . NEW_LINE;
        $str .= '        });' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        $("#view").on("click", function () {' . NEW_LINE;
        $str .= '            if (row === null) {' . NEW_LINE;
        $str .= '                alert("Para essa ação selecione um registro");' . NEW_LINE;
        $str .= '                return;' . NEW_LINE;
        $str .= '            }' . NEW_LINE;
        $str .= '' . NEW_LINE;
        //$str .= '            $(location).attr("href", "?endpoint=' . strtolower($filename) . '&action=view&' . $key1 . ');' . NEW_LINE;
        $str .= '            $(location).attr("href", "?endpoint=' . $filename . '&action=view&' . $key1 . ');' . NEW_LINE;
        $str .= '        });' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '    } else if (action === "create" || action === "edit" || action === "remove" || action === "view") {' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        if (action === "create") {' . NEW_LINE;
        $str .= '' . NEW_LINE;

        foreach ($results as $meta) {

            $fieldName = $meta['Field'];

            $comment = $meta['Comment'];

            //
            //
            //
            $type = $meta['Type'];

            $type = preg_replace('/[0-9(),]/i', '', $type);

            if ($type == "int") {
                $value = '"0"';
            } else if ($type == "float" || $type == "decimal") {
                $value = '"0,00"';
            } else if ($type == "datetime") {
                $value = 'moment(new Date()).format("YYYY-MM-DD")';
            } else {
                $value = '""';
            }

//            //
//            // key
//            //
//            $key = $meta['Key'] === '' ? "false" : "true";
//
//            if ($key === "true") {
//                $keysName[] = $fieldName;
//                $types[] = $type;
//            }

            $str .= '            $("#' . $fieldName . '").val(' . $value . ');' . NEW_LINE;
        }

        $str .= '            //$("#submit").attr("value", "Incluir");' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        } else if (action === "edit" || action === "remove" || action === "view") {' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '            if (action === "edit") {' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '                //$("#submit").attr("value", "Alterar");' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '            } else if (action === "remove" || action === "view") {' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '                $("#panel1").attr("disabled", "disabled");' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '                if (action === "remove") {' . NEW_LINE;
        $str .= '                    //$("#submit").attr("value", "Excluir");' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '                } else if (action === "view") {' . NEW_LINE;
        $str .= '                    $("#submit").hide();' . NEW_LINE;
        $str .= '                }' . NEW_LINE;
        $str .= '            }' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '            $.ajax({' . NEW_LINE;
        $str .= '                type: "post",' . NEW_LINE;
        //$str .= '                url: "?endpoint=' . strtolower($filename) . '&action=find&' . $key2 . ',' . NEW_LINE;
        $str .= '                url: "?endpoint=' . $filename . '&action=find&' . $key2 . ',' . NEW_LINE;
        $str .= '                dataType: "json",' . NEW_LINE;
        $str .= '                success: function (data) {' . NEW_LINE;
        $str .= '                    if (data["status_code"] !== undefined) {' . NEW_LINE;
        $str .= '                        if (data["status_code"] === "OK") {' . NEW_LINE;
        $str .= '' . NEW_LINE;

        foreach ($results as $meta) {

            $fieldName = $meta['Field'];

            $comment = $meta['Comment'];

            //
            //
            //
            $type = $meta['Type'];

            $type = preg_replace('/[0-9(),]/i', '', $type);

            if ($type == "int") {
                
            } else if ($type == "float" || $type == "decimal") {
                
            } else if ($type == "datetime") {
                
            } else {
                
            }

//            //
//            // key
//            //
//            $key = $meta['Key'] === '' ? "false" : "true";
//
//            if ($key === "true") {
//                $keysName[] = $fieldName;
//                $types[] = $type;
//            }

            $str .= '                            $("#' . $fieldName . '").val(data.status_message["' . $fieldName . '"]);' . NEW_LINE;
        }

        $str .= '' . NEW_LINE;
        $str .= '                        } else {' . NEW_LINE;
        $str .= '                            if (data["status_message"] !== null) {' . NEW_LINE;
        $str .= '                                data = data["status_message"];' . NEW_LINE;
        $str .= '                            }' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '                            $("#modalAlertMessage").contents().find("body").html(data);' . NEW_LINE;
        $str .= '                            $("#modalAlert").modal("show");' . NEW_LINE;
        $str .= '                        }' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '                    } else {' . NEW_LINE;
        $str .= '                        $("#modalAlertMessage").contents().find("body").html(data);' . NEW_LINE;
        $str .= '                        $("#modalAlert").modal("show");' . NEW_LINE;
        $str .= '                    }' . NEW_LINE;
        $str .= '                },' . NEW_LINE;
        $str .= '                error: function (e) {' . NEW_LINE;
        $str .= '                    $("#modalErrorMessage").contents().find("body").html(e.responseText);' . NEW_LINE;
        $str .= '                    $("#modalError").modal("show");' . NEW_LINE;
        $str .= '                }' . NEW_LINE;
        $str .= '            });' . NEW_LINE;
        $str .= '        }' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        $("#form1").submit(function (e) {' . NEW_LINE;
        $str .= '            if (action === "create") {' . NEW_LINE;
        $str .= '                action = "add";' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '            } else if (action === "edit") {' . NEW_LINE;
        $str .= '                action = "update";' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '            } else if (action === "remove") {' . NEW_LINE;
        $str .= '                var ret = confirm("Confirma a exclusão do registro selecionado?");' . NEW_LINE;
        $str .= '                if (!ret) {' . NEW_LINE;
        $str .= '                    return false;' . NEW_LINE;
        $str .= '                }' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '                action = "delete";' . NEW_LINE;
        $str .= '            }' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '            e.preventDefault();' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '            var formData = new FormData($(this)[0]);' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '            $.ajax({' . NEW_LINE;
        $str .= '                type: "post",' . NEW_LINE;
        $str .= '                enctype: "multipart/form-data",' . NEW_LINE;
        //$str .= '                url: "?endpoint=' . strtolower($filename) . '&action=" + action + "&' . $key2 . ',' . NEW_LINE;
        $str .= '                url: "?endpoint=' . $filename . '&action=" + action + "&' . $key2 . ',' . NEW_LINE;
        $str .= '                data: formData,' . NEW_LINE;
        $str .= '                processData: false,' . NEW_LINE;
        $str .= '                contentType: false,' . NEW_LINE;
        $str .= '                success: function (data) {' . NEW_LINE;
        $str .= '                    if (data["status_code"] !== undefined) {' . NEW_LINE;
        $str .= '                        if (data["status_code"] === "OK") {' . NEW_LINE;
        //$str .= '                            $(location).attr("href", "?endpoint=' . strtolower($filename) . '&action=show_list");' . NEW_LINE;
        $str .= '                            $(location).attr("href", "?endpoint=' . $filename . '");' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '                        } else {' . NEW_LINE;
        $str .= '                            if (data["status_message"] !== null) {' . NEW_LINE;
        $str .= '                                data = data["status_message"];' . NEW_LINE;
        $str .= '                            }' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '                            $("#modalAlertMessage").contents().find("body").html(data);' . NEW_LINE;
        $str .= '                            $("#modalAlert").modal("show");' . NEW_LINE;
        $str .= '                        }' . NEW_LINE;
        $str .= '                    } else {' . NEW_LINE;
        $str .= '                        $("#modalAlertMessage").contents().find("body").html(data);' . NEW_LINE;
        $str .= '                        $("#modalAlert").modal("show");' . NEW_LINE;
        $str .= '                    }' . NEW_LINE;
        $str .= '                },' . NEW_LINE;
        $str .= '                error: function (e) {' . NEW_LINE;
        $str .= '                    $("#modalErrorMessage").contents().find("body").html(e.responseText);' . NEW_LINE;
        $str .= '                    $("#modalError").modal("show");' . NEW_LINE;
        $str .= '                },' . NEW_LINE;
        $str .= '                beforeSend: function () {' . NEW_LINE;
        $str .= '                    $("#submit").attr("disabled", true);' . NEW_LINE;
        $str .= '                },' . NEW_LINE;
        $str .= '                complete: function () {' . NEW_LINE;
        $str .= '                    $("#submit").attr("disabled", false);' . NEW_LINE;
        $str .= '                }' . NEW_LINE;
        $str .= '            });' . NEW_LINE;
        $str .= '        });' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        $("#cancel").on("click", function () {' . NEW_LINE;
        //$str .= '            $(location).attr("href", "?endpoint=' . strtolower($filename) . '&action=show_list");' . NEW_LINE;
        $str .= '            $(location).attr("href", "?endpoint=' . $filename . '");' . NEW_LINE;
        $str .= '        });' . NEW_LINE;
        $str .= '    }' . NEW_LINE;
        $str .= '});' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '$(document).ajaxStop(function() {' . NEW_LINE;
        $str .= '    $("header").unblock();' . NEW_LINE;
        $str .= '    $("div.wrapper").unblock();' . NEW_LINE;
        $str .= '});' . NEW_LINE;

        $file = "$rootPath/js/" . strtolower($filename) . ".js";

        FileUtilities::writeFile($file, $str);
    }

    $status_code = "200";
    $status_message = "Success";
    $status_data = $_REQUEST;

    JSonUtilities::encode($status_code, $status_message, $status_data);
}

function processRequest() {
    try {
        
        $bearerToken = getBearerToken();
        
        if($bearerToken == null) {
            throw new Exception("Unauthorized", 401);
        }
        
        // 
        if($bearerToken != "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxM2UxNTkzNTI5OTIyIiwibmFtZSI6ImNyaWFndWEiLCJpYXQiOjE1MTYyMzkwMjJ9.b92xr9LAnhqcRiUWhZkQuZWY6gf60P5w8zeq28DWQZo") {
            throw new Exception("Unauthorized", 401);
        }
        
        $data = $_REQUEST;
        $endpoint = $data["endpoint"];
        $action = $data["action"];

        if ($endpoint == null) {
            $endpoint = "Usuario";
            $action = "show_login";
        }

        if ($action == null) {
            $action = "show_list";
        } else if ($action == "logout") {
            $action = "show_login";
        }

        $filename = $endpoint . "Controller";

        $file = $_SESSION["ROOT_PATH_ABS"] . "/core/rest/v1.0/controller/$filename.php";

        if (!file_exists($file)) {
            throw new Exception("Endpoint not found");
        }

        require_once $file;

        $controller = preg_replace('/[^a-zA-Z]/i', '', $filename);

        $controller = new $controller($data);

        $controller->{$action}();
        
    } catch (Exception $exc) {
        
        $status_code = $exc->getCode() == 0 ? "Fail" : $exc->getCode();
        $status_message = $exc->getMessage();

        JSonUtilities::encode($status_code, $status_message);
    }
}

/**
 * Get header Authorization
 * */
function getAuthorizationHeader() {

    $headers = null;

    if (isset($_SERVER['Authorization'])) {
        $headers = trim($_SERVER["Authorization"]);
        
    } else if (isset($_SERVER['HTTP_AUTHORIZATION'])) { //Nginx or fast CGI
        $headers = trim($_SERVER["HTTP_AUTHORIZATION"]);
        
    } elseif (function_exists('apache_request_headers')) {
        $requestHeaders = apache_request_headers();

        // Server-side fix for bug in old Android versions (a nice side-effect of this fix means we don't care about capitalization for Authorization)
        $requestHeaders = array_combine(array_map('ucwords', array_keys($requestHeaders)), array_values($requestHeaders));

        //print_r($requestHeaders);
        if (isset($requestHeaders['Authorization'])) {
            $headers = trim($requestHeaders['Authorization']);
        }
    }

    return $headers;
}

/**
 * get access token from header
 * */
function getBearerToken() {

    $headers = getAuthorizationHeader();

    // HEADER: Get the access token from the header
    if (!empty($headers)) {
        if (preg_match('/Bearer\s(\S+)/', $headers, $matches)) {
            return $matches[1];
        }
    }
    
    return null;
}
