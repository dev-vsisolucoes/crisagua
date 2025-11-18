<?php
include_once '../commons/Functions.php';
include_once 'ManagerConnection.php';

$act = $_REQUEST["act"];

if (!isset($act)) {
    $act = '';
}

if ($act == '') {
    ?>

    <!DOCTYPE html>
    <html lang="en">

        <head>
            <meta charset="utf-8">
            <meta http-equiv="X-UA-Compatible" content="IE=edge">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <meta name="description" content="">
            <meta name="author" content="">

            <title><?php echo(TITLE) ?></title>

            <!-- Bootstrap Core CSS -->
            <link href="../plugins/bower_components/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">

            <!-- MetisMenu CSS -->
            <link href="../plugins/bower_components/metisMenu/dist/metisMenu.min.css" rel="stylesheet">

            <!-- Timeline CSS -->
            <link href="../plugins/dist/css/timeline.css" rel="stylesheet">

            <!-- Custom CSS -->
            <link href="../plugins/dist/css/sb-admin-2.css" rel="stylesheet">

            <!-- Morris Charts CSS -->
            <link href="../plugins/bower_components/morrisjs/morris.css" rel="stylesheet">

            <!-- Custom Fonts -->
            <link href="../plugins/bower_components/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">

            <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
            <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
            <!--[if lt IE 9]>
                <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
                <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
            <![endif]-->

            <script src="../plugins/bower_components/jquery/dist/jquery.min.js"></script>

            <script src="../plugins/maskmoney/jquery.maskMoney.js"></script>

            <script src="https://cdnjs.cloudflare.com/ajax/libs/purl/2.3.1/purl.js"></script>

            <script src="https://momentjs.com/downloads/moment.min.js"></script>   

            <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>   

            <link href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css" rel="stylesheet" type="text/css">

            <script src="../plugins/block-ui/jquery.blockUI.js"></script>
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
                                        <label for="tables">Nome</label>
                                        <input type="text" class="form-control" id="name" name="name" required="required" placeholder="Test"/>
                                    </div>                                          

                                    <div class='form-group'>
                                        <label for="tables">Descrição</label>
                                        <input type="text" class="form-control" id="description" name="description" required="required" placeholder="Test"/>
                                    </div>                                          

                                    <div class='form-group'>
                                        <label for="tables">Tabela</label>
                                        <select class="form-control" id="tables" name="tables">
                                        </select>                                                    
                                    </div>                                 

                                    <div class="checkbox">
                                        <label>
                                            <input name="createClassModel" type="checkbox" value="true">Modelo
                                        </label>
                                    </div>

                                    <div class="checkbox">
                                        <label>
                                            <input name="createClassBO" type="checkbox" value="true">Classe de negócio
                                        </label>
                                    </div>

                                    <div class="checkbox">
                                        <label>
                                            <input name="createController" type="checkbox" value="true">Controlador 
                                        </label>
                                    </div>                                      

                                    <div class="checkbox">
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
                                    </div>                                

                                    <input type="submit" id="submit" name="submit" value="Criar" class="btn btn-lg btn-success btn-block" />
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php include_once '../views/dialogs.php'; ?>

            <!-- jQuery -->
            <script src="../plugins/bower_components/jquery/dist/jquery.min.js"></script>

            <!-- Bootstrap Core JavaScript -->
            <script src="../plugins/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>

            <!-- Metis Menu Plugin JavaScript -->
            <script src="../plugins/bower_components/metisMenu/dist/metisMenu.min.js"></script>

            <!-- Custom Theme JavaScript -->
            <script src="../plugins/dist/js/sb-admin-2.js"></script>

            <link rel="stylesheet" type="text/css" href="https://rawgit.com/wenzhixin/bootstrap-table/master/src/bootstrap-table.css">

            <script type="text/javascript" src="https://rawgit.com/wenzhixin/bootstrap-table/master/src/bootstrap-table.js"></script>

            <script src="../plugins/maskmoney/jquery.maskMoney.js"></script>

            <script src="https://cdnjs.cloudflare.com/ajax/libs/purl/2.3.1/purl.js"></script>          

            <script src="../plugins/block-ui/jquery.blockUI.js"></script>

            <script type="text/javascript">

                $(document).ready(function () {
                    $.ajax({
                        url: 'BuilderUI.php?act=lt',
                        success: function (data) {
                            for (var i = 0; i < data.status_data.length; i++) {
                                var value = data.status_data[i];

                                $("#tables").append("<option value='" + value + "'>" + value + "</option>");
                            }
                        },
                        error: function (e) {
                            $("#modalErrorMessage").contents().find('body').html(e.responseText);
                            $("#modalError").modal("show");
                        },
                        beforeSend: function () {
                            //$('#submit').attr("disabled", true);
                            $.blockUI({message: '<h5>Carregando</h5>'});
                        },
                        complete: function () {
                            //$('#submit').attr("disabled", false);

                            $.unblockUI();
                        }
                    });

                    $("#form1").submit(function (e) {

                        e.preventDefault();

                        var formData = new FormData($(this)[0]);

                        $.ajax({
                            type: "post",
                            enctype: 'multipart/form-data',
                            url: "BuilderUI.php?act=create",
                            data: formData,
                            processData: false,
                            contentType: false,
                            success: function (data) {
                                if (data["status_message"] === "Success") {
                                    //$(location).attr('href', url + "&action=show_list");
                                    $("#modalAlertMessage").contents().find('body').html(data["status_message"]);
                                    $("#modalAlert").modal("show")

                                } else {
                                    if (data["status_message"] !== null) {
                                        data = data["status_message"];
                                    }

                                    $("#modalAlertMessage").contents().find('body').html(data);
                                    $("#modalAlert").modal("show")
                                }
                            },
                            error: function (e) {
                                $("#modalErrorMessage").contents().find('body').html(e.responseText);
                                $("#modalError").modal("show");
                            },
                            beforeSend: function () {
                                $('#submit').attr("disabled", true);
                            },
                            complete: function () {
                                $('#submit').attr("disabled", false);
                            }
                        });
                    });

                });
            </script>        
        </body>
    </html>

    <?php
} else if ($act == 'lt') {

    $query = ManagerConnection::getInstance()->prepare('show tables');
    $query->execute();

    $results = $query->fetchAll(PDO::FETCH_ASSOC);

    $rows = array();

    foreach ($results as $row) {
        $rows[] = $row['Tables_in_tspro'];
    }

    $status_code = "200";
    $status_message = "Operação efetuada com sucesso.";
    $status_data = $rows;

    response($status_code, $status_message, $status_data);
} else if ($act == 'create') {

    define("NEW_LINE", "\n");

    $name = $_REQUEST["name"];
    ;
    $description = $_REQUEST["description"];
    ;
    $tableName = $_REQUEST["tables"];
    $createClassModel = $_REQUEST["createClassModel"];
    $createClassBO = $_REQUEST["createClassBO"];
    $createController = $_REQUEST["createController"];
    $createUIList = $_REQUEST["createUIList"];
    $createUIListScript = $_REQUEST["createUIListScript"];
    $createUIMain = $_REQUEST["createUIMain"];
    $createUIMainScript = $_REQUEST["createUIMainScript"];

    $filename = stripAccents($name);
    $className = stripAccents($name);

    $rootPath = realpath("../");

//$statement = $connection->prepare("SELECT * FROM $tableName LIMIT 1");
    $statement = ManagerConnection::getInstance()->query("SHOW FULL COLUMNS FROM $tableName");

//$result = $statement->execute();
    $results = $statement->fetchAll(PDO::FETCH_ASSOC);

    $keysName = array();

    /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //Criacao do MODEL
    //
    if ($createClassModel != null) {

        $str = '<?php' . NEW_LINE . NEW_LINE;

        $str .= '/**' . NEW_LINE;
        $str .= ' * @TableName=' . $tableName . NEW_LINE;
        $str .= ' */' . NEW_LINE;
        $str .= 'class ' . $className . 'Model extends ValueObjectBase{' . NEW_LINE;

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
            }

            $str .= '    /**' . NEW_LINE;
            $str .= '     * @ColumnName=' . $fieldName . NEW_LINE;
            $str .= '     * @Description=' . $label . NEW_LINE;
            $str .= '     * @Type=' . $type . NEW_LINE;
            $str .= '     * @Size=' . $size . NEW_LINE;
            $str .= '     * @Required=' . $required . NEW_LINE;
            $str .= '     * @Key=' . $key . NEW_LINE;
            $str .= '     */' . NEW_LINE;
            $str .= '    private $' . $fieldName . ';' . NEW_LINE;
            $str .= '    public function set' . $fieldName . '($' . $fieldName . '){$this->' . $fieldName . '=$' . $fieldName . ';}' . NEW_LINE;
            $str .= '    public function get' . $fieldName . '(){return $this->' . $fieldName . ';}' . NEW_LINE . NEW_LINE;

            //echo($key);
        }

        $str .= '}';


        $file = "$rootPath/models/" . ucfirst($filename) . "Model.php";

//echo $filename;

        writeFile($file, $str);
    }

    /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //Criacao do BO
    //
    if ($createClassBO != null) {

        $str = '<?php' . NEW_LINE . NEW_LINE;

        $str .= 'class ' . $className . 'BO extends ' . $name . 'Model{' . NEW_LINE;
        $str .= '    public function validate() {' . NEW_LINE;
        $str .= '        return parent::validate();' . NEW_LINE;
        $str .= '    }' . NEW_LINE;
        $str .= '}';

        $file = "$rootPath/businessobjects/" . ucfirst($filename) . "BO.php";

        writeFile($file, $str);
    }

    /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //Criacao do CONTROLLER
    //
    if ($createController != null) {

        $str = '<?php' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= 'session_start();' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= 'define("ABS_PATH", $_SESSION["ABS_PATH"]);' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= 'require_once ABS_PATH . "/loader.php";' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= 'require_once ABS_PATH . "/commons/functions.php";' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= 'class ' . $className . 'Controller {' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '    private $action;' . NEW_LINE;
        $str .= '    private $model;' . NEW_LINE;
        $str .= '    private $modelList;' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '    public function __construct($action, $data) {' . NEW_LINE;
        $str .= '        $this->action = $action;' . NEW_LINE;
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
        $str .= '    public function show_list() {' . NEW_LINE;
        $str .= '        require ABS_PATH . "/views/' . strtolower($filename) . '-list-view.php";' . NEW_LINE;
        $str .= '    }' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '    public function new_record() {' . NEW_LINE;
        $str .= '        require ABS_PATH . "/views/' . strtolower($filename) . '-main-view.php";' . NEW_LINE;
        $str .= '    }' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '    public function remove_record() {' . NEW_LINE;
        $str .= '        require ABS_PATH . "/views/' . strtolower($filename) . '-main-view.php";' . NEW_LINE;
        $str .= '    }' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '    public function view_record() {' . NEW_LINE;
        $str .= '        require ABS_PATH . "/views/' . strtolower($filename) . '-main-view.php";' . NEW_LINE;
        $str .= '    }' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '    public function add_record() {' . NEW_LINE;
        $str .= '        $error = ManagerBO::add($this->model);' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        $status_code = "200";' . NEW_LINE;
        $str .= '        $status_message = $error == null ? "Success" : $error;' . NEW_LINE;
        $str .= '        $status_data = $error;' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        response($status_code, $status_message, $status_data);' . NEW_LINE;
        $str .= '    }' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '    public function update_record() {' . NEW_LINE;
        $str .= '        $error = ManagerBO::update($this->model, "");' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        $status_code = "200";' . NEW_LINE;
        $str .= '        $status_message = "Success";' . NEW_LINE;
        $str .= '        $status_data = $error;' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        response($status_code, $status_message, $status_data);' . NEW_LINE;
        $str .= '    }' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '    public function delete_record() {' . NEW_LINE;
        $str .= '        $error = ManagerBO::delete($this->model, "");' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        $status_code = "200";' . NEW_LINE;
        $str .= '        $status_message = "Success";' . NEW_LINE;
        $str .= '        $status_data = $error;' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        response($status_code, $status_message, $status_data);' . NEW_LINE;
        $str .= '    }' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '    public function find_record() {' . NEW_LINE;
        $str .= '        $this->model = ManagerBO::findByExpression($this->model, "");' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        $status_code = "200";' . NEW_LINE;
        $str .= '        $status_message = "Success";' . NEW_LINE;
        $str .= '        $status_data = $this->model;' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        response($status_code, $status_message, $status_data);' . NEW_LINE;
        $str .= '    }' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '    public function list_data() {' . NEW_LINE;
        $str .= '        $this->modelList = ManagerBO::getList($this->model, "");' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        $status_code = "200";' . NEW_LINE;
        $str .= '        $status_message = "Success";' . NEW_LINE;
        $str .= '        $status_data = $this->modelList;' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        response($status_code, $status_message, $status_data);' . NEW_LINE;
        $str .= '    }' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '}' . NEW_LINE;

        $file = "$rootPath/controllers/" . strtolower($filename) . "-controller.php";

        writeFile($file, $str);
    }

    /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //UI List
    //
    if ($createUIList != null) {

        $str = '<!DOCTYPE html>' . NEW_LINE;
        $str .= '<html lang="en">' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '    <head>' . NEW_LINE;
        $str .= '        <meta charset="utf-8">' . NEW_LINE;
        $str .= '        <meta http-equiv="X-UA-Compatible" content="IE=edge">' . NEW_LINE;
        $str .= '        <meta name="viewport" content="width=device-width, initial-scale=1">' . NEW_LINE;
        $str .= '        <meta name="description" content="">' . NEW_LINE;
        $str .= '        <meta name="author" content="">' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        <title>' . $description . '</title>' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        <!-- Bootstrap Core CSS -->' . NEW_LINE;
        $str .= '        <link href="../plugins/bower_components/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        <!-- MetisMenu CSS -->' . NEW_LINE;
        $str .= '        <link href="../plugins/bower_components/metisMenu/dist/metisMenu.min.css" rel="stylesheet">' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        <!-- Timeline CSS -->' . NEW_LINE;
        $str .= '        <link href="../plugins/dist/css/timeline.css" rel="stylesheet">' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        <!-- Custom CSS -->' . NEW_LINE;
        $str .= '        <link href="../plugins/dist/css/sb-admin-2.css" rel="stylesheet">' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        <!-- Morris Charts CSS -->' . NEW_LINE;
        $str .= '        <link href="../plugins/bower_components/morrisjs/morris.css" rel="stylesheet">' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        <!-- Custom Fonts -->' . NEW_LINE;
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
        $str .= '' . NEW_LINE;
        $str .= '        <style>' . NEW_LINE;
        $str .= '            .btn-separator:after {' . NEW_LINE;
        $str .= '                content: " ";' . NEW_LINE;
        $str .= '                display: block;' . NEW_LINE;
        $str .= '                float: left;' . NEW_LINE;
        $str .= '                background: #ffffff;' . NEW_LINE;
        $str .= '                margin: 0 5px;' . NEW_LINE;
        $str .= '                height: 34px;' . NEW_LINE;
        $str .= '                width: 1px;' . NEW_LINE;
        $str .= '            }' . NEW_LINE;
        $str .= '        </style>' . NEW_LINE;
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
        $str .= '                        <h3 class="page-header">' . $description . '</h3>' . NEW_LINE;
        $str .= '                    </div>' . NEW_LINE;
        $str .= '                    <!-- /.col-lg-12 -->' . NEW_LINE;
        $str .= '                </div>' . NEW_LINE;
        $str .= '                <!-- /.row -->' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '                <div class="row">' . NEW_LINE;
        $str .= '                    <div class="col-lg-12">' . NEW_LINE;
        $str .= '                        <div class="fixed-table-toolbar">' . NEW_LINE;
        $str .= '                            <div class="columns btn-group columns-left pull-left">' . NEW_LINE;
        $str .= '                                <button class="btn btn-default" type="button" id="add" aria-label="add" title="Add">' . NEW_LINE;
        $str .= '                                    <i class="glyphicon glyphicon-plus"></i>' . NEW_LINE;
        $str .= '                                    <span>Criar novo ' . $name . '</span>' . NEW_LINE;
        $str .= '                                </button>' . NEW_LINE;
        $str .= '                            </div>' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '                            <table id="table" class="table table-striped" data-pagination="true" data-search="true" data-show-refresh="true" data-page-list="[10, 25, 50, 100, ALL]">' . NEW_LINE;
        $str .= '                                <thead>' . NEW_LINE;
        $str .= '                                    <tr>' . NEW_LINE;
        foreach ($results as $meta) {
            $str .= '                                    <th data-sortable="true" data-field="' . $meta['Field'] . '" data-align="left" data-width="10">' . $meta['Comment'] . '</th>' . NEW_LINE;
        }
        $str .= '                                    <th data-field="action" data-formatter="actionFormatter" data-events="actionEvents" data-width="150"></th>' . NEW_LINE;
        $str .= '                                    </tr>' . NEW_LINE;
        $str .= '                                </thead>' . NEW_LINE;
        $str .= '                            </table>' . NEW_LINE;
        $str .= '                        </div>' . NEW_LINE;
        $str .= '                    </div>' . NEW_LINE;
        $str .= '                    <!-- /.col-lg-12 -->' . NEW_LINE;
        $str .= '                </div>' . NEW_LINE;
        $str .= '                <!-- /.row -->' . NEW_LINE;
        $str .= '            </div>' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '            <?php include_once "dialogs.php"; ?>' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        </div>' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        <!-- jQuery -->' . NEW_LINE;
        $str .= '        <script src="../plugins/bower_components/jquery/dist/jquery.min.js"></script>' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        <!-- Bootstrap Core JavaScript -->' . NEW_LINE;
        $str .= '        <script src="../plugins/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        <!-- Metis Menu Plugin JavaScript -->' . NEW_LINE;
        $str .= '        <script src="../plugins/bower_components/metisMenu/dist/metisMenu.min.js"></script>' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        <!-- Custom Theme JavaScript -->' . NEW_LINE;
        $str .= '        <script src="../plugins/dist/js/sb-admin-2.js"></script>' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        <link rel="stylesheet" type="text/css" href="https://rawgit.com/wenzhixin/bootstrap-table/master/src/bootstrap-table.css">' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        <script type="text/javascript" src="https://rawgit.com/wenzhixin/bootstrap-table/master/src/bootstrap-table.js"></script>' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        <script src="../plugins/maskmoney/jquery.maskMoney.js"></script>' . NEW_LINE;
        $str .= '' . NEW_LINE;
        $str .= '        <script type="text/javascript" src="../scripts/' . strtolower($filename) . '-list-view.script.js"></script>' . NEW_LINE;
        $str .= '    </body>' . NEW_LINE;
        $str .= '</html>' . NEW_LINE;

        $file = "$rootPath/views/" . strtolower($filename) . "-list-view.php";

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

        $file = "$rootPath/scripts/" . strtolower($filename) . "-list-view.script.js";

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

    response($status_code, $status_message, $status_data);
}

