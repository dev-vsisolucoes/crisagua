<?php
    
    include_once '../commons/Functions.php';

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

$connection = new PDO("mysql:host=localhost;port=3301;dbname=tspro", "root", "fev@030277@");

$act = $_REQUEST["act"];

if(!isset($act)){
    $act='';
}

if ($act == '') { ?>
    
<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="">
        <meta name="author" content="">

        <title></title>
    </head>
    <body>
        <label>Tabela: </label>
        <select id="tables">
        </select>

        <script src="../plugins/bower_components/jquery/dist/jquery.min.js"></script>
        <script type="text/javascript">
    //        $(document).ready(function(){
    //            $('#tables').on('change', function (){
    //    //          $.getJSON()('select.php', {customerId: $(this).val()}, function(data){
    //    //
    //    //            var options = '';
    //    //            for (var x = 0; x < data.length; x++) {
    //    //              options += '<option value="' + data[x]['id'] + '">' + data[x]['name'] + '</option>';
    //    //            }
    //    //            $('#vehicle').html(options);
    //    //          });
    //                alert('epa');
    //            });       

                $.ajax({
    //                type: 'post',
                    //enctype: 'multipart/form-data',
                    url: 'BuilderUI.php?act=lt',
                    //data: null,
                    //dataType: 'json',
    //                processData: false,
    //                contentType: false,

                    success: function(data){
                        //alert(data.status_data);
                        //alert(data.status_data.length);
    //                    var len = response.length;
    //
    //                    $("#sel_user").empty();
                        for( var i = 0; i<data.status_data.length; i++){
                            //var id = data.status_data[i]['id'];
                            //var name = data.status_data[i]['name'];
                            var value=data.status_data[i];

                            $("#tables").append("<option value='"+value+"'>"+value+"</option>");
                        }
                    },
                    error: function (e) {
                        alert(e.responseText);
                    }                
                });
    //        });
        </script>
    </body>
</html>       
<?php 
} else if ($act == 'lt') { //list tables
    
    //echo($act);
    

    
    
    //$query = $connection->query('SHOW FULL COLUMNS FROM esam');
                          //  ^
    //$results = $query->fetchAll(PDO::FETCH_ASSOC);
    //echo '<pre>';
    //print_r($results);
    //print_r($results[0]);
    //print_r($results[0]['Comment']);    
    
    
    
} else if ($act == 'create') {
    
    echo($act);
    
    define("NEW_LINE", "\n");

    $name = "Usuario"; //ucfirst( );
    $description = "Usuário";
    $tableName = "syag";
    $filename = stripAccents($name);
    $className = stripAccents($name);

    $statement = $connection->prepare("SELECT * FROM $tableName LIMIT 1");

    $result = $statement->execute();

//
//Criacao do MODEL
//

    $str = '<?php' . NEW_LINE . NEW_LINE;

    $str .= '/**' . NEW_LINE;
    $str .= ' * @TableName=' . $tableName . NEW_LINE;
    $str .= ' */' . NEW_LINE;
    $str .= 'class ' . $className . 'Model extends ValueObjectBase{' . NEW_LINE;

    foreach (range(0, $statement->columnCount() - 1) as $columnIndex) {

        $meta = $statement->getColumnMeta($columnIndex);

        $fieldName = $meta['name'];
        $description = $meta['name'];

        //
        //type
        //
        $type = $meta['native_type'];

        if ($type === 'LONG') {
            $type = "Integer";
        } else if ($type === 'VAR_STRING') {
            $type = "String";
        } else if ($type === 'TINY') {
            $type = "Boolean";
        } else if ($type === 'DATETIME') {
            $type = "DateTime";
        }

        //
        //
        //
        $size = $meta['len'];

        //
        //Required
        //
        $required = 'false';

        $ret = array_search('not_null', $meta['flags']);

        if ($ret !== false) {
            $required = 'true';
        }

        //
        //key
        //
        $key = 'false';

        $ret = array_search('primary_key', $meta['flags']);

        if ($ret !== false) {
            $key = 'true';
        }

        $str .= '    /**' . NEW_LINE;
        $str .= '     * @ColumnName=' . $fieldName . NEW_LINE;
        $str .= '     * @Description=' . $description . NEW_LINE;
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

//$myfile = fopen('test/' . $name . 'Model.class.php', 'w');
//fwrite($myfile, $str);
//fclose($myfile);
    writeFile('test/' . ucfirst($filename) . 'Model.php', $str);

//
//Criacao do BO
//
    $str = '<?php' . NEW_LINE . NEW_LINE;

    $str .= 'class ' . $name . 'BO extends ' . $name . 'Model{' . NEW_LINE;
    $str .= '    public function validate() {' . NEW_LINE;
    $str .= '        parent::validate();' . NEW_LINE;
    $str .= '    }' . NEW_LINE;
    $str .= '}';

    writeFile('test/' . ucfirst($filename) . 'BO.php', $str);


//
//UI List
//
    $str = '<!DOCTYPE html>' . NEW_LINE;
    $str .= '<html lang="en">' . NEW_LINE;
    $str .= '' . NEW_LINE;
    $str .= '<head>' . NEW_LINE;
    $str .= '    <meta charset="utf-8">' . NEW_LINE;
    $str .= '    <meta http-equiv="X-UA-Compatible" content="IE=edge">' . NEW_LINE;
    $str .= '    <meta name="viewport" content="width=device-width, initial-scale=1">' . NEW_LINE;
    $str .= '    <meta name="description" content="">' . NEW_LINE;
    $str .= '    <meta name="author" content="">' . NEW_LINE;
    $str .= '' . NEW_LINE;
    $str .= '    <title></title>' . NEW_LINE;
    $str .= '' . NEW_LINE;
    $str .= '    <!-- Bootstrap Core CSS -->' . NEW_LINE;
    $str .= '    <link href="../../plugins/bower_components/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">' . NEW_LINE;
    $str .= '' . NEW_LINE;
    $str .= '    <!-- MetisMenu CSS -->' . NEW_LINE;
    $str .= '    <link href="../../plugins/bower_components/metisMenu/dist/metisMenu.min.css" rel="stylesheet">' . NEW_LINE;
    $str .= '' . NEW_LINE;
    $str .= '    <!-- Timeline CSS -->' . NEW_LINE;
    $str .= '    <link href="../../plugins/dist/css/timeline.css" rel="stylesheet">' . NEW_LINE;
    $str .= '' . NEW_LINE;
    $str .= '    <!-- Custom CSS -->' . NEW_LINE;
    $str .= '    <link href="../../plugins/dist/css/sb-admin-2.css" rel="stylesheet">' . NEW_LINE;
    $str .= '' . NEW_LINE;
    $str .= '    <!-- Morris Charts CSS -->' . NEW_LINE;
    $str .= '    <link href="../../plugins/bower_components/morrisjs/morris.css" rel="stylesheet">' . NEW_LINE;
    $str .= '' . NEW_LINE;
    $str .= '    <!-- Custom Fonts -->' . NEW_LINE;
    $str .= '    <link href="http://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.css" rel="stylesheet">' . NEW_LINE;
    $str .= '' . NEW_LINE;
    $str .= '    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->' . NEW_LINE;
    $str .= '    <!-- WARNING: Respond.js doesnt work if you view the page via file:// -->' . NEW_LINE;
    $str .= '    <!--[if lt IE 9]>' . NEW_LINE;
    $str .= '        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>' . NEW_LINE;
    $str .= '        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>' . NEW_LINE;
    $str .= '    <![endif]-->' . NEW_LINE;
    $str .= '    ' . NEW_LINE;
    $str .= '    <script src="../../plugins/bower_components/jquery/dist/jquery.min.js"></script>' . NEW_LINE;
    $str .= '    <script src="https://momentjs.com/downloads/moment.min.js"></script>' . NEW_LINE;
    $str .= '    <script src="//cdnjs.cloudflare.com/ajax/libs/numeral.js/2.0.4/numeral.min.js"></script>' . NEW_LINE;
    $str .= '    <script src="../../plugins/maskmoney/jquery.maskMoney.js"></script>' . NEW_LINE;
    $str .= '    ' . NEW_LINE;
    $str .= '    <style>' . NEW_LINE;
    $str .= '        .btn-separator:after {' . NEW_LINE;
    $str .= '            content: \' \';' . NEW_LINE;
    $str .= '            display: block;' . NEW_LINE;
    $str .= '            float: left;' . NEW_LINE;
    $str .= '            background: #ffffff;' . NEW_LINE;
    $str .= '            margin: 0 5px;' . NEW_LINE;
    $str .= '            height: 34px;' . NEW_LINE;
    $str .= '            width: 1px;' . NEW_LINE;
    $str .= '        }' . NEW_LINE;
    $str .= '    </style>' . NEW_LINE;
    $str .= '' . NEW_LINE;
    $str .= '</head>' . NEW_LINE;
    $str .= '    <body>' . NEW_LINE;
    $str .= '        ' . NEW_LINE;
    $str .= '        <?php include_once \'../../header.php\'?>' . NEW_LINE;
    $str .= '        ' . NEW_LINE;
    $str .= '        <div id="page-wrapper" style="min-height: 908px;">' . NEW_LINE;
    $str .= '            <div class="row">' . NEW_LINE;
    $str .= '                <div class="col-lg-12">' . NEW_LINE;
    $str .= '                    <h3 class="page-header">Veículos</h3>' . NEW_LINE;
    $str .= '                </div>' . NEW_LINE;
    $str .= '                <!-- /.col-lg-12 -->' . NEW_LINE;
    $str .= '            </div>' . NEW_LINE;
    $str .= '            <!-- /.row -->' . NEW_LINE;
    $str .= '            <div class="row">' . NEW_LINE;
    $str .= '                <div class="col-lg-12">' . NEW_LINE;
    $str .= '                    <div class="fixed-table-toolbar">' . NEW_LINE;
    $str .= '                        <div class="columns btn-group columns-left pull-left">' . NEW_LINE;
    $str .= '                            <button class="btn btn-default" type="button" id="add" aria-label="add" title="Add">' . NEW_LINE;
    $str .= '                                <i class="glyphicon glyphicon-plus"></i>' . NEW_LINE;
    $str .= '                                <span>Criar novo veículo</span>' . NEW_LINE;
    $str .= '                            </button>' . NEW_LINE;
    $str .= '                        </div>' . NEW_LINE;
    $str .= '' . NEW_LINE;
    $str .= '                        <table id="table" class="table table-striped" data-pagination="true" data-search="true" data-show-refresh="true" data-page-list="[10, 25, 50, 100, ALL]">' . NEW_LINE;
    $str .= '                            <thead>' . NEW_LINE;
    $str .= '                                <tr>' . NEW_LINE;
    $str .= '                                    <th data-sortable="true" data-field="GEAM_CODIGO" data-align="left" data-width="10" >Código</th>' . NEW_LINE;
    $str .= '                                    <th data-sortable="true" data-field="GEAM_MARCA">Marca</th>' . NEW_LINE;
    $str .= '                                </tr>' . NEW_LINE;
    $str .= '                            </thead>' . NEW_LINE;
    $str .= '                        </table>' . NEW_LINE;
    $str .= '                    </div>' . NEW_LINE;
    $str .= '                </div>' . NEW_LINE;
    $str .= '                <!-- /.col-lg-12 -->' . NEW_LINE;
    $str .= '            </div>' . NEW_LINE;
    $str .= '            <!-- /.row -->' . NEW_LINE;
    $str .= '        </div>' . NEW_LINE;
    $str .= '' . NEW_LINE;
    $str .= '        <!-- jQuery -->' . NEW_LINE;
    $str .= '        <script src="../../plugins/bower_components/jquery/dist/jquery.min.js"></script>' . NEW_LINE;
    $str .= '' . NEW_LINE;
    $str .= '        <!-- Bootstrap Core JavaScript -->' . NEW_LINE;
    $str .= '        <script src="../../plugins/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>' . NEW_LINE;
    $str .= '' . NEW_LINE;
    $str .= '        <!-- Metis Menu Plugin JavaScript -->' . NEW_LINE;
    $str .= '        <script src="../../plugins/bower_components/metisMenu/dist/metisMenu.min.js"></script>' . NEW_LINE;
    $str .= '' . NEW_LINE;
    $str .= '        <!-- Custom Theme JavaScript -->' . NEW_LINE;
    $str .= '        <script src="../../plugins/dist/js/sb-admin-2.js"></script>' . NEW_LINE;
    $str .= '        ' . NEW_LINE;
    $str .= '        <link rel="stylesheet" type="text/css" href="https://rawgit.com/wenzhixin/bootstrap-table/master/src/bootstrap-table.css">' . NEW_LINE;
    $str .= '        ' . NEW_LINE;
    $str .= '        <script type="text/javascript" src="https://rawgit.com/wenzhixin/bootstrap-table/master/src/bootstrap-table.js"></script>' . NEW_LINE;
    $str .= '        ' . NEW_LINE;
    $str .= '        <script src="../../plugins/maskmoney/jquery.maskMoney.js"></script>' . NEW_LINE;
    $str .= '        ' . NEW_LINE;
    $str .= '        <script type="text/javascript" src="Veiculo.script.js"></script>' . NEW_LINE;
    $str .= '    </body>' . NEW_LINE;
    $str .= '</html>' . NEW_LINE;
    
    writeFile('test/' . strtolower($filename) . '.php', $str);
}

function writeFile($fileName, $str) {
    $myfile = fopen($fileName, 'w');
    fwrite($myfile, $str);
    fclose($myfile);
}

function stripAccents($stripAccents) {
    //return strtr($stripAccents,'àáâãäçèéêëìíîïñòóôõöùúûüýÿÀÁÂÃÄÇÈÉÊËÌÍÎÏÑÒÓÔÕÖÙÚÛÜÝ','aaaaaceeeeiiiinooooouuuuyyAAAAACEEEEIIIINOOOOOUUUUY');
    return strtr(utf8_decode($stripAccents), utf8_decode('àáâãäçèéêëìíîïñòóôõöùúûüýÿÀÁÂÃÄÇÈÉÊËÌÍÎÏÑÒÓÔÕÖÙÚÛÜÝ'), 'aaaaaceeeeiiiinooooouuuuyyAAAAACEEEEIIIINOOOOOUUUUY');
}
