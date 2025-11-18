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
                    <div class="col-md-12">
                        <div class="login-panel panel panel-default">
                            <div class="panel-heading">
                                <h3 class="panel-title">Escreva o script que deseja</h3>
                            </div>
                            <div class="panel-body">
                                <form role="form" id="form1">
                                    
                                    <div class='form-group'>
                                        <label for="tables">Script</label>
                                        <textarea class="form-control" id="script" name="script" required="required" placeholder="" rows="5"></textarea>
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
                    $("#form1").submit(function (e) {

                        e.preventDefault();

                        var formData = new FormData($(this)[0]);

                        $.ajax({
                            type: "post",
                            enctype: 'multipart/form-data',
                            url: "ScriptUI.php?act=create",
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
                                //$.blockUI({ message: 'Aguarde, processando...' }); 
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
    
} else if ($act == 'create') {
    
    $script = $_REQUEST["script"];
    
    $query = ManagerConnection::getInstance()->prepare($script);
    $query->execute();
//
//    $results = $query->fetchAll(PDO::FETCH_ASSOC);
//
//    $rows = array();
//
//    foreach ($results as $row) {
//        $rows[] = $row['Tables_in_tspro'];
//    }

    $status_code = "200";
    $status_message = $query->errorInfo();
    $status_data = $query;

    response($status_code, $status_message, $status_data);
}

