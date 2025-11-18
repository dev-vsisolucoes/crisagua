<?php

header('Access-Control-Allow-Origin: *');

ini_set('memory_limit', '-1');

session_start();

set_time_limit(0);

//
//
//
require_once "loader.php";

//
//
//
//$_SESSION["DB_CONNECTION"] = "mysql:host=187.11.201.151;port=3306;dbname=sgcv;charset=utf8;";
//$_SESSION["DB_CONNECTION"] = "mysql:host=mysql06-farm56.kinghost.net;port=3306;dbname=sotisolutions21;charset=utf8;";
//$_SESSION["DB_USER"] = "root";
//$_SESSION["DB_USER"] = "sotisolutions21";
//$_SESSION["DB_PWD"] = "xpto001";
//$_SESSION["DB_PWD"] = "sotisolutions21";

if($_SESSION["DB_CONNECTION"] == null){
    
}

//
//
//
$action = $_REQUEST["action"];

//if (!isset($action)) {
//    $action = 'show-ui';
//}

if ($action == 'show-ui') { ?>

        <!DOCTYPE html>
        <html lang="en">
            <head>

            </head>

            <body>
                <div class="container">
                    <div class="row">
                        <div class="col-md-4 col-md-offset-4">
                            <div class="login-panel panel panel-default">
                                <div class="panel-heading">
                                    <h3 class="panel-title">Escolha abaixo o que deseja criar</h3>
                                </div>
                                <div class="panel-body">
                                    <form role="form" id="form1">

                                        <div class='form-group'>
                                            <label for="name">Nome</label>
                                            <input type="text" class="form-control" id="name" name="name" required="required" placeholder="Test"/>
                                        </div>                                          

                                        <div class='form-group'>
                                            <label for="description">Descrição</label>
                                            <input type="text" class="form-control" id="description" name="description" required="required" placeholder="Test"/>
                                        </div>                                          

                                        <div class='form-group'>
                                            <label for="table">Tabela</label>
                                            <select class="form-control" id="table" name="table">
                                            </select>                                                    
                                        </div>                                 

                                        <div class="checkbox">
                                            <label>
                                                <input name="createClassModel" type="checkbox" value="true" checked="checked">Modelo
                                            </label>
                                        </div>

                                        <div class="checkbox">
                                            <label>
                                                <input name="createClassBO" type="checkbox" value="true" checked="checked">Classe de negócio
                                            </label>
                                        </div>

                                        <div class="checkbox">
                                            <label>
                                                <input name="createController" type="checkbox" value="true" checked="checked">Controlador 
                                            </label>
                                        </div>                                      

<!--                                        <div class="checkbox">
                                            <label>
                                                <input name="createUIList" type="checkbox" value="true">Tela de Lista 
                                            </label>
                                        </div> 

                                        <div class="checkbox">
                                            <label>
                                                <input name="createUIListScript" type="checkbox" value="true">Tela de Lista(Script) 
                                            </label>
                                        </div>                                           

                                        <div class="checkbox">
                                            <label>
                                                <input name="createUIMain" type="checkbox" value="true">Tela de Manutenção
                                            </label>
                                        </div>                                

                                        <div class="checkbox">
                                            <label>
                                                <input name="createUIMainScript" type="checkbox" value="true">Tela de Manutenção(Script)
                                            </label>
                                        </div>                                -->

                                        <input type="submit" id="submit" name="submit" value="Criar" class="btn btn-lg btn-success btn-block" />
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php // include_once '../views/dialogs.php'; ?>

                <!-- jQuery -->
                <script src="https://code.jquery.com/jquery-1.12.4.min.js" integrity="sha256-ZosEbRLbNQzLpnKIkEdrPv7lOy9C27hHQ+Xp8a4MxAQ=" crossorigin="anonymous"></script>

                <script type="text/javascript">

                    $(document).ready(function () {
                        $.ajax({
                            url: 'index.php?action=lt',
                            success: function (data) {
                                if (data["status_message"] === "Success") {
                                    for (var i = 0; i < data.status_data.length; i++) {
                                        var value = data.status_data[i];

                                        $("#table").append("<option value='" + value + "'>" + value + "</option>");
                                    }
                                } else {
                                    if (data["status_message"] !== undefined) {
                                        data = data["status_message"];
                                    }

                                    //$("#modalAlertMessage").contents().find('body').html(data);
                                    //$("#modalAlert").modal("show");
                                    alert(data);
                                }
                            },
                            error: function (e) {
                                //$("#modalErrorMessage").contents().find('body').html(e.responseText);
                                //$("#modalError").modal("show");
                                alert(e.responseText);
                            },
                            beforeSend: function () {
                                //$('#submit').attr("disabled", true);
                                //$.blockUI({message: ''});
                            },
                            complete: function () {
                                //$('#submit').attr("disabled", false);

                                //$.unblockUI();
                            }
                        });

                        $("#form1").submit(function (e) {

                            e.preventDefault();

                            var formData = new FormData($(this)[0]);

                            $.ajax({
                                type: "post",
                                enctype: 'multipart/form-data',
                                //url: "_api/khronus-3.0.0/util/BuilderUserInterfaceUtilities.php?act=create",
                                url: "index.php?action=create",
                                data: formData,
                                processData: false,
                                contentType: false,
                                success: function (data) {
                                    if (data["status_message"] === "Success") {
                                        alert(data["status_message"]);

                                    } else {
                                        if (data["status_message"] !== null) {
                                            data = data["status_message"];
                                        }

                                        alert(data);
                                    }
                                },
                                error: function (e) {
//                                    $("#modalErrorMessage").contents().find('body').html(e.responseText);
//                                    $("#modalError").modal("show");
                                    alert(data);
                                },
                                beforeSend: function () {
                                    //$('#submit').attr("disabled", true);
                                    //$.blockUI({message: ''});
                                },
                                complete: function () {
                                    //$('#submit').attr("disabled", false);
                                    //$.unblockUI();
                                }
                            });
                        });

                    });
                </script>        
            </body>
        </html> 
    
<?php } else if ($action == 'lt') {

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
    
} else if ($action == 'create') {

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

    $filename = stripAccents($name);
    $className = ucfirst(stripAccents($name));

    $rootPath = realpath("");

    $statement = ManagerConnection::getInstance()->query("SHOW FULL COLUMNS FROM $tableName");
    
//    try {
        //$pdo = new PDO($_SESSION["DB_CONNECTION"], $_SESSION["DB_USER"], $_SESSION["DB_PWD"], array(PDO::ATTR_PERSISTENT => true));
    
        $results = $statement->fetchAll(PDO::FETCH_ASSOC);
        
        //echo("SHOW FULL COLUMNS FROM $tableName");

//    } catch (Exception $exc) {
//        //echo $exc->getTraceAsString();
//    }    
    
    $keysName = array();
    
    $types = array();

    /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //Criacao do MODEL
    //
    if ($createClassModel != null) {

        $str = '<?php' . NEW_LINE . NEW_LINE;

        $str .= '/**' . NEW_LINE;
        $str .= ' * @TableName=' . $tableName . NEW_LINE;
        $str .= ' */' . NEW_LINE;
        $str .= 'class ' . $className . 'Model extends ValueObjectBase implements JsonSerializable {' . NEW_LINE;
        $str .= '' . NEW_LINE;
        
//foreach (range(0, $statement->columnCount() - 1) as $columnIndex) {
        foreach ($results as $meta) {

            //$meta = $statement->getColumnMeta($columnIndex);
            //$fieldName = $meta['name'];
            $fieldName = $meta['Field'];

            //$description = $meta['name'];
            $label = $meta['Comment'];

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
            if($type==='date'){
                $size = 10;
                
            }else{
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

            //
            //key
            //
            $key = $meta['Key'] === '' ? "false" : "true";

            if ($key === "true") {
                $keysName[] = $fieldName;
                $types[] = $type;
            }

            $str .= '    /**' . NEW_LINE;
            $str .= '     * @ColumnName=' . $fieldName . NEW_LINE;
            $str .= '     * @Description=' . $label . NEW_LINE;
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

        $file = "$rootPath/model/" . ucfirst($filename) . "Model.php";

        writeFile($file, $str);
    }

    /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //Criacao do BO
    //
    if ($createClassBO != null) {

        $str = '<?php' . NEW_LINE . NEW_LINE;

        $str .= 'class ' . $className . 'BO extends ' . $name . 'Model{' . NEW_LINE;
        $str .= '    public function getAutoIncrement($store, $table) {' . NEW_LINE;
        $str .= '        return CustomUtilities::getAutoIncrement($store, $table);' . NEW_LINE;
        $str .= '    }' . NEW_LINE;        
        $str .= '' . NEW_LINE;
        $str .= '    public function validate() {' . NEW_LINE;
        $str .= '        return parent::validate();' . NEW_LINE;
        $str .= '    }' . NEW_LINE;
        $str .= '}';
        $str .= '' . NEW_LINE;
        
        $file = "$rootPath/bo/" . ucfirst($filename) . "BO.php";

        writeFile($file, $str);
    }

    /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //Criacao do CONTROLLER
    //
    if ($createController != null) {
        
        $key = "";
        $x=0;
        foreach ($keysName as $keyName){
            $char = "";
            if($types[$x] === "char" || $types[$x] === "varchar"){
                $char="'";
            }
            
            $key = $key . '' . $keyName . '=' . $char . '" . $this->model->get' . $keyName . '() . "' . $char . ' AND ';
            
            $x++;
        }
        
        if(strlen($key)>0){
            $key = substr($key, 0, strlen($key)-5);
        }
        
        $str = '<?php' . NEW_LINE;
//        $str .= '' . NEW_LINE;
//        $str .= 'session_start();' . NEW_LINE;
//        $str .= '' . NEW_LINE;
//        $str .= 'set_time_limit(0);' . NEW_LINE;
////        $str .= '' . NEW_LINE;
//        //$str .= 'define("ABS_PATH", $_SESSION["ABS_PATH"]);' . NEW_LINE;
////        $str .= '' . NEW_LINE;
////        $str .= 'require_once ABS_PATH . "/loader.php";' . NEW_LINE;
//        //$str .= '' . NEW_LINE;
//        //$str .= 'require_once ABS_PATH . "/_api/khronus/commons/functions.php";' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= 'class ' . $className . 'Controller implements DBAction {' . NEW_LINE;
        $str .= '' . NEW_LINE;
//        $str .= '    private $action;' . NEW_LINE;
        $str .= '    private $model;' . NEW_LINE;
//        $str .= '    private $modelList;' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '    public function __construct($data) {' . NEW_LINE;
        $str .= '' . NEW_LINE;
//        $str .= '        $this->action = $action;' . NEW_LINE;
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
//        $str .= '    public function show_ui(){' . NEW_LINE;
//        $str .= '        $action = $this->action;' . NEW_LINE;
//        $str .= '        require ABS_PATH . "/views/' . strtolower($filename) . '-view.php";' . NEW_LINE;
//        $str .= '    }' . NEW_LINE;
//        $str .= '' . NEW_LINE;
//        $str .= '    public function show_list() {' . NEW_LINE;
//        $str .= '        $this->show_ui();' . NEW_LINE;
//        $str .= '    }' . NEW_LINE;
//        $str .= '' . NEW_LINE;
//        $str .= '    public function new_record() {' . NEW_LINE;
//        $str .= '        $this->show_ui();' . NEW_LINE;
//        $str .= '    }' . NEW_LINE;
//        $str .= '' . NEW_LINE;
//        $str .= '    public function edit_record() {' . NEW_LINE;
//        $str .= '        $this->show_ui();' . NEW_LINE;
//        $str .= '    }' . NEW_LINE;
//        $str .= '' . NEW_LINE;
//        $str .= '    public function remove_record() {' . NEW_LINE;
//        $str .= '        $this->show_ui();' . NEW_LINE;
//        $str .= '    }' . NEW_LINE;
//        $str .= '' . NEW_LINE;
//        $str .= '    public function view_record() {' . NEW_LINE;
//        $str .= '        $this->show_ui();' . NEW_LINE;
//        $str .= '    }' . NEW_LINE;
//        $str .= '' . NEW_LINE;
        $str .= '    public function add() {' . NEW_LINE;
        $str .= '        $ret = ManagerBO::add($this->model);' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        encode($ret);' . NEW_LINE;
////        $str .= '        $status_message = $error == null ? "Success" : $error;' . NEW_LINE;
//        $str .= '        $status_data = $ret == null ? "OK" : $ret;' . NEW_LINE;
//        $str .= '' . NEW_LINE;
//        $str .= '        JSonUtilities::encode($status_code, $status_data);' . NEW_LINE;
        $str .= '    }' . NEW_LINE;
        $str .= '' . NEW_LINE;
        
        $str .= '    public function update() {' . NEW_LINE;
        $str .= '        $ret = ManagerBO::update($this->model, "' . $key . '");' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        encode($ret);' . NEW_LINE;
//        $str .= '        $status_message = $error == null ? "Success" : $error;' . NEW_LINE;
//        $str .= '        $status_data = $error;' . NEW_LINE;
//        $str .= '' . NEW_LINE;
//        $str .= '        JSonUtilities::encode($status_code, $status_message, $status_data);' . NEW_LINE;
        $str .= '    }' . NEW_LINE;
        $str .= '' . NEW_LINE;
        
        $str .= '    public function delete() {' . NEW_LINE;
        $str .= '        $ret = ManagerBO::delete($this->model, "' . $key . '");' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        encode($ret);' . NEW_LINE;
//        $str .= '        $status_message = $error == null ? "Success" : $error;' . NEW_LINE;
//        $str .= '        $status_data = $error;' . NEW_LINE;
//        $str .= '' . NEW_LINE;
//        $str .= '        JSonUtilities::encode($status_code, $status_message, $status_data);' . NEW_LINE;
        $str .= '    }' . NEW_LINE;
        $str .= '' . NEW_LINE;
        
        $str .= '    public function find() {' . NEW_LINE;
        $str .= '        $this->model = ManagerBO::findByExpression($this->model, "' . $key . '");' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        $status_code = "200";' . NEW_LINE;
//        $str .= '        $status_message = "Success";' . NEW_LINE;
        $str .= '        $status_data = $this->model;' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        JSonUtilities::encode($status_code, $status_data);' . NEW_LINE;
        $str .= '    }' . NEW_LINE;
        $str .= '' . NEW_LINE;
        
        $str .= '    public function enum() {' . NEW_LINE;
        $str .= '        $filter=$_REQUEST[\'filter\']; ' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        $this->modelList = ManagerBO::getList($this->model, $filter);' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        $status_code = "200";' . NEW_LINE;
//        $str .= '        $status_message = "Success";' . NEW_LINE;
        $str .= '        $status_data = $this->modelList;' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        JSonUtilities::encode($status_code, $status_data);' . NEW_LINE;
        $str .= '    }' . NEW_LINE;
        $str .= '' . NEW_LINE;
        
        $str .= '    private function encode($ret){' . NEW_LINE;
        $str .= '        $status_code = $ret == null ? "200" : "500";' . NEW_LINE;
        $str .= '        $status_data = $ret == null ? "OK" : $ret;' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        JSonUtilities::encode($status_code, $status_data);' . NEW_LINE;           
        $str .= '    }' . NEW_LINE;        
    
        $str .= '}' . NEW_LINE;
        $str .= '' . NEW_LINE;
        
        $file = "$rootPath/controller/" . strtolower($filename) . "-controller.php";

        writeFile($file, $str);
    }

    /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //UI List
    //
    if ($createUIList != null) {

        $str = '<!DOCTYPE html>' . NEW_LINE;
        $str .= '<html lang="en">' . NEW_LINE;
        $str .= '    <head>' . NEW_LINE;
        $str .= '        <title>' . $description . '</title>' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        <?php include "_header.php"; ?>'. NEW_LINE;
        $str .= '' . NEW_LINE;    
        $str .= '        <link rel="stylesheet" type="text/css" href="../css/'. strtolower($filename) .'-view.css" >' . NEW_LINE;
        $str .= '        <script type="text/javascript" src="../scripts/'. strtolower($filename) .'-view.js"></script>' . NEW_LINE;         
        $str .= '    </head>' . NEW_LINE;
        $str .= '    <body>' . NEW_LINE;
        $str .= '' . NEW_LINE;        
        $str .= '        <?php include "_menu.php"; ?>' . NEW_LINE;
        $str .= '' . NEW_LINE;    
        $str .= '        <div class="container">' . NEW_LINE;
        $str .= '            <div class="row">' . NEW_LINE;
        $str .= '                <div class="col-lg-12">' . NEW_LINE;
        $str .= '                    <h3 class="page-header">' . $description . '</h3>' . NEW_LINE;
        $str .= '                </div>' . NEW_LINE;
        $str .= '            </div>' . NEW_LINE;
        $str .= '' . NEW_LINE;         
        $str .= '            <?php if($action == "show_ui"){ ?>' . NEW_LINE;
        $str .= '' . NEW_LINE;         
        $str .= '            <div class="row">' . NEW_LINE;
        $str .= '                <div class="col-lg-12">' . NEW_LINE;
        $str .= '                    <div class="fixed-table-toolbar">' . NEW_LINE;
        $str .= '                        <div class="columns btn-group columns-left pull-left">' . NEW_LINE;
        $str .= '                            <button class="btn btn-default" type="button" id="add" aria-label="add" title="Add">' . NEW_LINE;
        $str .= '                                <i class="glyphicon glyphicon-plus"></i>' . NEW_LINE;
        $str .= '                                <span>Criar novo registro</span>' . NEW_LINE;
        $str .= '                            </button>' . NEW_LINE;
        $str .= '                        </div>' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '                        <table id="table" class="table table-striped" data-search="true" data-show-refresh="true" data-pagination="true" data-page-list="[10, 25, 50, 100, ALL]">' . NEW_LINE;
        $str .= '                            <thead>' . NEW_LINE;
        $str .= '                                <tr>' . NEW_LINE;
        
        foreach ($results as $meta) {
            $fieldName = $meta['Field'];
            $label = $meta['Comment'];
            $type = $meta['Type'];

            $size = $meta['Type'];

            preg_match('/\((.*?)\)/', $meta['Type'], $match);

            $size = preg_replace('/[()]/i', '', $match[0]);

            if (strstr($size, ",")) {
                $s = split(",", $size);

                $size = $s[0];// + $s[1];
            }
            
            $size += 5;
            
            $align = "left";
            if($types[$x] === "int" || $types[$x] === "float" || $types[$x] === "double"){
                $align = "right";
                
            }else if($types[$x] === "date" || $types[$x] === "datetime"){
                $align = "center";
            }
            
            $str .= '                                    <th data-sortable="true" data-field="' . $fieldName . '" data-align="'. $align .'" data-width="'. $size .'">'. $label .'</th>' . NEW_LINE;
        }

        $str .= '                                    <th data-field="action" data-formatter="actionFormatter" data-events="actionEvents" data-width="150"></th>' . NEW_LINE;                                        
        $str .= '                                </tr>' . NEW_LINE;
        $str .= '                            </thead>' . NEW_LINE;
        $str .= '                        </table>' . NEW_LINE;
        $str .= '' . NEW_LINE;        
        $str .= '                    </div>' . NEW_LINE;
        $str .= '                </div>' . NEW_LINE;
        $str .= '            </div>' . NEW_LINE;    
        $str .= '' . NEW_LINE;         
        $str .= '            <?php } else if($action == "new_record" || $action == "edit_record" || $action == "remove_record" || $action == "view_record"){ ?>' . NEW_LINE;
        $str .= '' . NEW_LINE;         
        $str .= '            <div class="row">' . NEW_LINE;
        $str .= '                <div class="col-lg-12">' . NEW_LINE;            
        $str .= '                    <form id="form1" enctype="multipart/form-data">' . NEW_LINE;
        $str .= '                        <ul class="nav nav-tabs">' . NEW_LINE;
        $str .= '                            <li class="active">' . NEW_LINE;
        $str .= '                                <a data-toggle="tab" href="#menu1">Geral</a>' . NEW_LINE;
        $str .= '                            </li>' . NEW_LINE;
//        $str .= '                            <li>' . NEW_LINE;
//        $str .= '                                <a data-toggle="tab" href="#menu2">Outros</a>' . NEW_LINE;
//        $str .= '                            </li>' . NEW_LINE;
        $str .= '                        </ul>' . NEW_LINE;                              
        $str .= '                        <div class="tab-content">' . NEW_LINE;
        $str .= '                            <div id="menu1" class="tab-pane fade in active">' . NEW_LINE;
        $str .= '                                <div id="panel1">' . NEW_LINE;
        $str .= '                                    <br/>' . NEW_LINE;
        
        foreach ($results as $meta) {
            $fieldName = $meta['Field'];
            $label = $meta['Comment'];
            $type = $meta['Type'];

            $size = $meta['Type'];

            preg_match('/\((.*?)\)/', $meta['Type'], $match);

            $size = preg_replace('/[()]/i', '', $match[0]);

            if (strstr($size, ",")) {
                $s = split(",", $size);

                $size = $s[0];// + $s[1];
            }
            
            $size += 5;
            
            $required = $meta['Null'] === "NO" ? 'required="required"' : '';
            
//            $align = "left";
//            if($types[$x] === "int" || $types[$x] === "float" || $types[$x] === "double"){
//                $align = "right";
//                
//            }else if($types[$x] === "date" || $types[$x] === "datetime"){
//                $align = "center";
//            }
            
            $str .= '                                    <div class="row">' . NEW_LINE;
            $str .= '                                        <div class="col-sm-4">' . NEW_LINE;
            $str .= '                                            <div class="form-group">' . NEW_LINE;
            $str .= '                                                <label for="'. $fieldName .'">'. $label .'</label>' . NEW_LINE;
            $str .= '                                                <input type="text" class="form-control" id="'. $fieldName .'" name="'. $fieldName .'" maxlength="'. $size .'" '. $required .' />' . NEW_LINE;
            $str .= '                                            </div>' . NEW_LINE;                                    
            $str .= '                                        </div>' . NEW_LINE;   
            $str .= '                                    </div>' . NEW_LINE;              
        }        

        $str .= '                                </div>' . NEW_LINE;
        $str .= '                            </div>' . NEW_LINE;
//        $str .= '                            <div id="menu2" class="tab-pane fade">' . NEW_LINE;
//        $str .= '                                <div id="panel2">' . NEW_LINE;
//        $str .= '                                    <br/>' . NEW_LINE;
//        $str .= '                                </div>' . NEW_LINE;
//        $str .= '                            </div>' . NEW_LINE;
        $str .= '                        </div>' . NEW_LINE;
        $str .= '                        <div class="row">' . NEW_LINE;
        $str .= '                            <div class="col-sm-12">' . NEW_LINE;
        $str .= '                                <hr>' . NEW_LINE;
        $str .= '                                <div class="pull-right">' . NEW_LINE;
        $str .= '                                    <input type="submit" name="submit" id="submit" value="  OK  " class="form-submit btn btn-primary">' . NEW_LINE;
        $str .= '                                    <input type="button" name="cancel" id="cancel" value="Cancelar" class="form-submit btn btn-default">' . NEW_LINE;
        $str .= '                                </div>' . NEW_LINE;
        $str .= '                            </div>' . NEW_LINE;
        $str .= '                        </div>' . NEW_LINE;                               
        $str .= '                    </form>' . NEW_LINE;                
        $str .= '                </div>' . NEW_LINE;
        $str .= '            </div>' . NEW_LINE;        
        $str .= '' . NEW_LINE;         
        $str .= '            <?php } ?>' . NEW_LINE;        
        $str .= '' . NEW_LINE;         
        $str .= '        </div>' . NEW_LINE;                
        $str .= '' . NEW_LINE;                        
        $str .= '        <?php include_once "_dialogs.php"; ?>' . NEW_LINE;
        $str .= '' . NEW_LINE;        
        $str .= '    </body>' . NEW_LINE;
        $str .= '</html>' . NEW_LINE;

        $file = "$rootPath/tmp/" . strtolower($filename) . "-view.php";

        writeFile($file, $str);
    }

    /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //UI List Script
    //
    if ($createUIListScript != null) {

        $str = 'var url = "../controllers/app-controller.php?controller=' . strtolower($filename) . '-controller";' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '$(document).ready(function () {' . NEW_LINE;
        $str .= '    $.ajax({' . NEW_LINE;
        $str .= '        url: url + "&action=list_data",' . NEW_LINE;
        $str .= '        dataType: "json",' . NEW_LINE;
        $str .= '        success: function (data) {' . NEW_LINE;
        $str .= '            if (data["status_message"] === "Success") {' . NEW_LINE;
        $str .= '                $("#table").bootstrapTable("destroy");' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '                $("#table").bootstrapTable({' . NEW_LINE;
        $str .= '                    data: data["status_data"],' . NEW_LINE;
        $str .= '                });' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '            } else {' . NEW_LINE;
        $str .= '                if (data["status_message"] !== null) {' . NEW_LINE;
        $str .= '                    data = data["status_message"];' . NEW_LINE;
        $str .= '                }' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '                $("#modalAlertMessage").contents().find("body").html(data);' . NEW_LINE;
        $str .= '                $("#modalAlert").modal("show")' . NEW_LINE;
        $str .= '            }' . NEW_LINE;
        $str .= '        },' . NEW_LINE;
        $str .= '        error: function (e) {' . NEW_LINE;
        $str .= '            $("#modalErrorMessage").contents().find("body").html(e.responseText);' . NEW_LINE;
        $str .= '            $("#modalError").modal("show");' . NEW_LINE;
        $str .= '        }' . NEW_LINE;
        $str .= '    });' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '    $("#add").on("click", function () {' . NEW_LINE;
        $str .= '        $(location).attr("href", url + "&action=new_record");' . NEW_LINE;
        $str .= '    });' . NEW_LINE;
        $str .= '});' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= 'function actionFormatter(value, row, index) {' . NEW_LINE;
        $str .= '    return [' . NEW_LINE;
        $str .= '        \'<table border="0" cellpadding="10"><tr>\',' . NEW_LINE;
        $str .= '        //\'<td align="center"><a href="#" class="btn btn-info btn-xs edit"><i class="fa fa-pencil"></i></a></td>\',' . NEW_LINE;
        $str .= '        \'<td align="center"><a href="#" class="btn btn-danger btn-xs delete"><i class="fa fa-trash-o"></i></a></td>\',' . NEW_LINE;
        $str .= '        \'<td align="center"><a href="#" class="btn btn-warning btn-xs view"><i class="fa fa-id-card-o"></i></a></td>\',' . NEW_LINE;
        $str .= '        \'</tr></table>\'' . NEW_LINE;
        $str .= '    ].join("");' . NEW_LINE;
        $str .= '}' . NEW_LINE;
        $str .= '' . NEW_LINE;

//foreach ($keysName as $keyName){
//    $keys = $keys . $keyName;
//}

        $str .= 'window.actionEvents = {' . NEW_LINE;
        $str .= '    "click .edit": function (e, value, row, index) {' . NEW_LINE;
        $str .= '        $(location).attr("href", url + "&action=edit_record&GEAN_COD_FILIAL=0&GEAN_CODIGO=" + row.GEAN_CODIGO);' . NEW_LINE;
//$str .= '        $(location).attr("href", url + "&action=edit_record&'.$keys.');' . NEW_LINE;
        $str .= '    },' . NEW_LINE;
        $str .= '    "click .delete": function (e, value, row, index) {' . NEW_LINE;
        $str .= '        $(location).attr("href", url + "&action=remove_record&GEAN_COD_FILIAL=0&GEAN_CODIGO=" + row.GEAN_CODIGO);' . NEW_LINE;
//$str .= '        $(location).attr("href", url + "&action=remove_record&'.$keys.');' . NEW_LINE;
        $str .= '    },' . NEW_LINE;
        $str .= '    "click .view": function (e, value, row, index) {' . NEW_LINE;
        $str .= '        $(location).attr("href", url + "&action=view_record&GEAN_COD_FILIAL=0&GEAN_CODIGO=" + row.GEAN_CODIGO);' . NEW_LINE;
//$str .= '        $(location).attr("href", url + "&action=view_record&'.$keys.');' . NEW_LINE;
        $str .= '    }' . NEW_LINE;
        $str .= '};' . NEW_LINE;

        $file = "$rootPath/tmp/" . strtolower($filename) . "-list-view.script.js";

        writeFile($file, $str);
    }

    if ($createUIMainScript != null) {
        $str = '<!DOCTYPE html>' . NEW_LINE;
        $str .= '<html lang="en">' . NEW_LINE;

        $str .= '    <head>' . NEW_LINE;
        $str .= '        <meta charset="utf-8">' . NEW_LINE;
        $str .= '        <meta http-equiv="X-UA-Compatible" content="IE=edge">' . NEW_LINE;
        $str .= '        <meta name="viewport" content="width=device-width, initial-scale=1">' . NEW_LINE;
        $str .= '        <meta name="description" content="">' . NEW_LINE;
        $str .= '        <meta name="author" content="">' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        <title></title>' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        <link href="../plugins/bower_components/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        <link href="../plugins/bower_components/metisMenu/dist/metisMenu.min.css" rel="stylesheet">' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        <link href="../plugins/dist/css/timeline.css" rel="stylesheet">' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        <link href="../plugins/dist/css/sb-admin-2.css" rel="stylesheet">' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        <link href="../plugins/bower_components/morrisjs/morris.css" rel="stylesheet">' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        <link href="http://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.css" rel="stylesheet">' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->' . NEW_LINE;
        $str .= '        <!-- WARNING: Respond.js doesnt work if you view the page via file:// -->' . NEW_LINE;
        $str .= '        <!--[if lt IE 9]>' . NEW_LINE;
        $str .= '            <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>' . NEW_LINE;
        $str .= '            <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>' . NEW_LINE;
        $str .= '        <![endif]-->' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        <script src="../plugins/bower_components/jquery/dist/jquery.min.js"></script>' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        <script src="https://momentjs.com/downloads/moment.min.js"></script>' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        <script src="//cdnjs.cloudflare.com/ajax/libs/numeral.js/2.0.4/numeral.min.js"></script>' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        <script src="../plugins/maskmoney/jquery.maskMoney.js"></script>' . NEW_LINE;
        $str .= '        ' . NEW_LINE;
        $str .= '        <script src="https://cdnjs.cloudflare.com/ajax/libs/purl/2.3.1/purl.js"></script>' . NEW_LINE;
        $str .= '        ' . NEW_LINE;
        $str .= '        <script type="text/javascript" src="../scripts/veiculo-main-view.script.js"></script>' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '    </head>' . NEW_LINE;
        $str .= '    <body>' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        <div id="wrapper">' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '            <?php include_once "header.php"; ?>' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '            <?php include_once "sidebar.php"; ?>' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '            <div id="page-wrapper" style="min-height: 908px;">' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '                <div class="row">' . NEW_LINE;
        $str .= '                    <div class="col-lg-12">' . NEW_LINE;
        $str .= '                        <h3 class="page-header">Veículo</h3>' . NEW_LINE;
        $str .= '                    </div>' . NEW_LINE;
        $str .= '                </div>' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '                <div class="row">' . NEW_LINE;
        $str .= '                    <div class="col-lg-12">' . NEW_LINE;
        $str .= '                        <form id="form1" enctype="multipart/form-data">' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '                            <ul class="nav nav-tabs">' . NEW_LINE;
        $str .= '                                <li class="active">' . NEW_LINE;
        $str .= '                                    <a data-toggle="tab" href="#menu1">Geral</a>' . NEW_LINE;
        $str .= '                                </li>' . NEW_LINE;
        $str .= '                                <li>' . NEW_LINE;
        $str .= '                                    <a data-toggle="tab" href="#menu2">Outros</a>' . NEW_LINE;
        $str .= '                                </li>' . NEW_LINE;
        $str .= '                            </ul>' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '                            <div class="tab-content">' . NEW_LINE;
        $str .= '                                <div id="menu1" class="tab-pane fade in active">' . NEW_LINE;
        $str .= '                                    <div id="panel1">' . NEW_LINE;
        $str .= '                                        <br/>' . NEW_LINE;
        $str .= '                                        <div class="row">' . NEW_LINE;
        $str .= '                                            <div class="col-sm-4">' . NEW_LINE;
        $str .= '                                                <div class="form-group">' . NEW_LINE;
        $str .= '                                                    <label for="TRAM_CODIGO">Código*</label>' . NEW_LINE;
        $str .= '                                                    <input type="text" class="form-control" id="TRAM_CODIGO" name="TRAM_CODIGO" maxlength="11" value="0" readonly="readonly" />' . NEW_LINE;
        $str .= '                                                </div>' . NEW_LINE;
        $str .= '                                            </div>' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '                                            <div class="col-sm-4">' . NEW_LINE;
        $str .= '                                                <div class="form-group">' . NEW_LINE;
        $str .= '                                                    <label for="TRAM_MARCA">Marca*</label>' . NEW_LINE;
        $str .= '                                                    <input type="text" class="form-control" id="TRAM_MARCA" name="TRAM_MARCA" maxlength="20" />' . NEW_LINE;
        $str .= '                                                </div>' . NEW_LINE;
        $str .= '                                            </div>' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '                                            <div class="col-sm-4">' . NEW_LINE;
        $str .= '                                                <div class="form-group">' . NEW_LINE;
        $str .= '                                                    <label for="TRAM_MODELO">Modelo*</label>' . NEW_LINE;
        $str .= '                                                    <input type="text" class="form-control" id="TRAM_MODELO" name="TRAM_MODELO" maxlength="20" />' . NEW_LINE;
        $str .= '                                                </div>' . NEW_LINE;
        $str .= '                                            </div>' . NEW_LINE;
        $str .= '                                        </div>' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '                                        <div class="row">' . NEW_LINE;
        $str .= '                                            <div class="col-sm-4">' . NEW_LINE;
        $str .= '                                                <div class="form-group">' . NEW_LINE;
        $str .= '                                                    <label for="TRAM_PLACA">Placa</label>' . NEW_LINE;
        $str .= '                                                    <input type="text" class="form-control" id="TRAM_PLACA" name="TRAM_PLACA" maxlength="10"/>' . NEW_LINE;
        $str .= '                                                </div>' . NEW_LINE;
        $str .= '                                            </div>' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '                                            <div class="col-sm-4">' . NEW_LINE;
        $str .= '                                                <div class="form-group">' . NEW_LINE;
        $str .= '                                                    <label for="TRAM_RENAVAM">Renavam</label>' . NEW_LINE;
        $str .= '                                                    <input type="text" class="form-control" id="TRAM_RENAVAM" name="TRAM_RENAVAM" maxlength="20"/>' . NEW_LINE;
        $str .= '                                                </div>' . NEW_LINE;
        $str .= '                                            </div>' . NEW_LINE;
        $str .= '                                        </div>' . NEW_LINE;
        $str .= '                                    </div>' . NEW_LINE;
        $str .= '                                </div>' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '                                <div id="menu2" class="tab-pane fade">' . NEW_LINE;
        $str .= '                                    <div id="panel2">' . NEW_LINE;
        $str .= '                                        <br/>' . NEW_LINE;
        $str .= '                                        <div class="col-sm-4">' . NEW_LINE;
        $str .= '                                            <div class="form-group">' . NEW_LINE;
        $str .= '                                                <label for="TRAM_COD_FILIAL">Filial*</label>' . NEW_LINE;
        $str .= '                                                <input type="text" class="form-control" id="TRAM_COD_FILIAL" name="TRAM_COD_FILIAL" maxlength="11" value="0" readonly="readonly" />' . NEW_LINE;
        $str .= '                                            </div>' . NEW_LINE;
        $str .= '                                        </div>' . NEW_LINE;
        $str .= '                                    </div>' . NEW_LINE;
        $str .= '                                </div>' . NEW_LINE;
        $str .= '                            </div>' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '                            <div class="row">' . NEW_LINE;
        $str .= '                                <div class="col-sm-12">' . NEW_LINE;
        $str .= '                                    <hr>' . NEW_LINE;
        $str .= '                                    <div class="pull-right">' . NEW_LINE;
        $str .= '                                        <input type="submit" name="submit" id="submit" value="  OK  " class="form-submit btn btn-primary"> ' . NEW_LINE;
        $str .= '                                        <input type="button" name="cancel" id="cancel" value="Cancelar" class="form-submit btn btn-default">' . NEW_LINE;
        $str .= '                                    </div>' . NEW_LINE;
        $str .= '                                </div>' . NEW_LINE;
        $str .= '                            </div>' . NEW_LINE;
        $str .= '                        </form>' . NEW_LINE;
        $str .= '                    </div>' . NEW_LINE;
        $str .= '                </div>' . NEW_LINE;
        $str .= '            </div>' . NEW_LINE;
        $str .= '        </div>' . NEW_LINE;
        $str .= '        <?php include_once "dialogs.php"; ?>' . NEW_LINE;
        $str .= '    </body>' . NEW_LINE;
        $str .= '</html>' . NEW_LINE;
    }

    $status_code = "200";
    $status_message = "Success";
    $status_data = $_REQUEST;

    JSonUtilities::encode($status_code, $status_message, $status_data);
    
}else {

    processRequest();
}

function processRequest(){
//    $_SESSION["ABS_ROOT_PATH"] = substr(__DIR__, 0,  strpos(__DIR__, "ionix-erp")) . "ionix-erp";
    
//    $_SESSION["ABS_ROOT_PATH_API"] = $_SESSION["ABS_ROOT_PATH"] . "\\_api";
//
//    $appName = explode("/", $_SERVER['REQUEST_URI']);
//
//    $_SESSION["ABS_ROOT_PATH_APP"] = $_SESSION["ABS_ROOT_PATH"] . "\\" . $appName[count($appName)-5];
//
//    $host = $_SERVER["HTTP_HOST"];
//
//    if(stripos($host, "localhost") !== false){
//        $_SESSION["ABS_ROOT_PATH"] = "d:\\onedrive\\desenvolvimento\\projetos\\khronus-framework\\v3.0\\_api";
//        $_SESSION["ABS_ROOT_PATH"] = "D:\OneDrive\desenvolvimento\projetos\ionix-erp\ionix-erp-core";
//    }

    $_SESSION["ABS_ROOT_PATH_API"] = __DIR__ . "/../../../";
    $_SESSION["ABS_ROOT_PATH_CORE"] = __DIR__ . "/../../../";

    $host = $_SERVER["HTTP_HOST"];

    if(stripos($host, "localhost") !== false){
        $_SESSION["ABS_ROOT_PATH_API"] = "D:\\OneDrive\\projetos\\khronus-framework\\v3.0.0\\";
        //$_SESSION["ABS_ROOT_PATH_CORE"] = "D:\OneDrive\desenvolvimento\projetos\ionix-erp\ionix-erp-core";
    }    

    $data = $_REQUEST;
    $endpoint = $data["endpoint"];
    $action = $data["action"];

    try {

        if($endpoint == null){
            throw new Exception("No endpoint");
        }

        if($action == null){
            $action = "enum";
        }

       $endpoint = "$endpoint-controller";

        //$file = $_SESSION["ABS_ROOT_PATH_CORE"] . "/core/rest/v1.0/controller/$endpoint.php";
        $file = __DIR__ . "/controller/$endpoint.php";

        if (!file_exists($file)) {
            throw new Exception("Endpoint not found");
        }

        require_once $file;

        $controller = preg_replace('/[^a-zA-Z]/i', '', $endpoint);

        $controller = new $controller($data);

        $controller->{$action}();
        
        //echo($controller);

    } catch (Exception $exc) {
        $status_code = "500";
//        $status_message = "Fail";
        $status_data = $exc->getMessage();

        JSonUtilities::encode($status_code, $status_data);   
    }    
}

function stripAccents($str) {
    return strtr(utf8_decode($str), utf8_decode('ÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝßàáâãäåæçèéêëìíîïñòóôõöøùúûüýÿĀāĂăĄąĆćĈĉĊċČčĎďĐđĒēĔĕĖėĘęĚěĜĝĞğĠġĢģĤĥĦħĨĩĪīĬĭĮįİıĲĳĴĵĶķĹĺĻļĽľĿŀŁłŃńŅņŇňŉŌōŎŏŐőŒœŔŕŖŗŘřŚśŜŝŞşŠšŢţŤťŦŧŨũŪūŬŭŮůŰűŲųŴŵŶŷŸŹźŻżŽžſƒƠơƯưǍǎǏǐǑǒǓǔǕǖǗǘǙǚǛǜǺǻǼǽǾǿ'), 'AAAAAAAECEEEEIIIIDNOOOOOOUUUUYsaaaaaaaeceeeeiiiinoooooouuuuyyAaAaAaCcCcCcCcDdDdEeEeEeEeEeGgGgGgGgHhHhIiIiIiIiIiIJijJjKkLlLlLlLlllNnNnNnnOoOoOoOEoeRrRrRrSsSsSsSsTtTtTtUuUuUuUuUuUuWwYyYZzZzZzsfOoUuAaIiOoUuUuUuUuUuAaAEaeOo');
}

function writeFile($file, $str){
    $f = fopen($file, "w");
    fwrite($f, $str);
    fclose($f);
}
