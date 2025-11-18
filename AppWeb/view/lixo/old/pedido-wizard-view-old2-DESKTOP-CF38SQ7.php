<?php 
    session_start(); 
    
    if($_SESSION["GERAN_BD_SERVIDOR"] == null) {
        header("location: ../index.php");
    }
    
    $action = $_REQUEST['action'];
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <?php include_once '_header.php'; ?> 

        <?php include_once '_css.php'; ?> 

        <link rel="stylesheet" type="text/css" href="<?php echo($_SESSION["ROOT_PATH"]); ?>/css/pedido-view.css">        
        
        <!-- CSS Files -->
        <link href="assets/css/bootstrap.min.css" rel="stylesheet" />
        <link href="assets/css/paper-bootstrap-wizard.css" rel="stylesheet" />

        <!-- CSS Just for demo purpose, don't include it in your project -->
        <link href="assets/css/demo.css" rel="stylesheet" />

        <!-- Fonts and Icons -->
        <link href="https://netdna.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.css" rel="stylesheet">
        <link href='https://fonts.googleapis.com/css?family=Muli:400,300' rel='stylesheet' type='text/css'>
        <link href="assets/css/themify-icons.css" rel="stylesheet">
        
    </head>

    <body class="nav-md">
        <div class="container body">
            <div class="main_container">
                <!-- sidebar menu -->
                <?php include_once '_side-menu.php'; ?>
                <!-- /sidebar menu -->

                <!-- top navigation -->
                <?php include_once '_top-menu.php'; ?>
                <!-- /top navigation -->

                <!-- page content -->
                <div class="right_col" role="main">
                    <div class="">
                        <!--                        <div class="page-title">
                                                    <div class="title_left">
                                                        <h3>Parâmetros</h3>
                                                    </div>
                        
                                                    <div class="title_right">
                                                        <div class="col-md-5 col-sm-5 col-xs-12 form-group pull-right top_search">
                                                            <div class="input-group">
                                                                <input type="text" class="form-control" placeholder="Search for...">
                                                                <span class="input-group-btn">
                                                                    <button class="btn btn-default" type="button">Go!</button>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>-->

                        <div class="clearfix"></div>

                        <div class="row">
                            <div class="col-md-12 col-sm-12 col-xs-12">
                                <div class="x_panel">
                                    <div class="x_title">
                                        <h2>Pedidos</h2>
                                        <!--                                        <ul class="nav navbar-right panel_toolbox">
                                                                                    <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                                                                                    </li>
                                                                                    <li class="dropdown">
                                                                                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><i class="fa fa-wrench"></i></a>
                                                                                        <ul class="dropdown-menu" role="menu">
                                                                                            <li><a href="#">Settings 1</a>
                                                                                            </li>
                                                                                            <li><a href="#">Settings 2</a>
                                                                                            </li>
                                                                                        </ul>
                                                                                    </li>
                                                                                    <li><a class="close-link"><i class="fa fa-close"></i></a>
                                                                                    </li>
                                                                                </ul>-->
                                        <div class="clearfix"></div>
                                    </div>

                                    <div class="x_content">

                                        <?php if ($action == 'show_ui') { ?>

                                            <div class="fixed-table-toolbar">
                                                <div class="columns btn-group columns-left pull-left">
                                                    <button class="btn btn-primary" type="button" id="print" aria-label="print" title="Imprimir">
                                                        <i class="fa fa-print"></i>
                                                        <span>Imprimir pedido</span>
                                                    </button>  
                                                </div>

    <!--                                                <table id="table" class="table table-striped" data-search="true" data-show-refresh="true" data-pagination="true" data-page-list="[10, 25, 50, 100, ALL]">
                                                        <thead>
                                                            <tr>
                                                                <th data-sortable="true" data-field="SYSAH_NUMERO" data-align="left" data-width="50">Número</th>
                                                                <th data-sortable="true" data-field="SYSAH_NOME" data-align="left">Nome</th>
                                                                <th data-sortable="true" data-field="SYSAH_DESCRICAO" data-align="left">Descrição</th>
                                                                <th data-sortable="true" data-field="SYSAH_VALOR" data-align="left">Valor</th>
                                                            </tr>
                                                        </thead>
                                                    </table>-->
                                            </div>


                                        <?php } else if ($action == "new" || $action == "edit" || $action == "remove" || $action == "view") { ?> 

                                            <!--      Wizard container        -->
                                            <div class="wizard-container">
                                                <div class="card wizard-card" data-color="red" id="wizard">
                                                    <form action="" method="">
                                                        <!--        You can switch " data-color="green" "  with one of the next bright colors: "blue", "azure", "orange", "red"       -->

                                                        <div class="wizard-header">
                                                            <h3 class="wizard-title">List your place</h3>
                                                            <p class="category">This information will let us know more about your place.</p>
                                                        </div>
                                                        <div class="wizard-navigation">
                                                            <div class="progress-with-circle">
                                                                <div class="progress-bar" role="progressbar" aria-valuenow="1" aria-valuemin="1" aria-valuemax="4" style="width: 15%;"></div>
                                                            </div>
                                                            <ul>
                                                                <li>
                                                                    <a href="#location" data-toggle="tab">
                                                                        <div class="icon-circle">
                                                                            <i class="ti-map"></i>
                                                                        </div>
                                                                        Location
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <a href="#type" data-toggle="tab">
                                                                        <div class="icon-circle">
                                                                            <i class="ti-direction-alt"></i>
                                                                        </div>
                                                                        Type
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <a href="#facilities" data-toggle="tab">
                                                                        <div class="icon-circle">
                                                                            <i class="ti-panel"></i>
                                                                        </div>
                                                                        Facilities
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <a href="#description" data-toggle="tab">
                                                                        <div class="icon-circle">
                                                                            <i class="ti-comments"></i>
                                                                        </div>
                                                                        Comments
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                        <div class="tab-content">
                                                            <div class="tab-pane" id="location">
                                                                <div class="row">
                                                                    <div class="col-sm-12">
                                                                        <h5 class="info-text"> Let's start with the basic details</h5>
                                                                    </div>
                                                                    <div class="col-sm-5 col-sm-offset-1">
                                                                        <div class="form-group">
                                                                            <label>City</label>
                                                                            <input type="text" class="form-control" id="exampleInputEmail1" placeholder="Where is your place located?">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-5">
                                                                        <div class="form-group">
                                                                            <label>Country</label><br>
                                                                            <select name="country" class="form-control">
                                                                                <option disabled="" selected="">- country -</option>
                                                                                <option value="Afghanistan"> Afghanistan </option>
                                                                                <option value="Albania"> Albania </option>
                                                                                <option value="Algeria"> Algeria </option>
                                                                                <option value="American Samoa"> American Samoa </option>
                                                                                <option value="Andorra"> Andorra </option>
                                                                                <option value="Angola"> Angola </option>
                                                                                <option value="Anguilla"> Anguilla </option>
                                                                                <option value="Antarctica"> Antarctica </option>
                                                                                <option value="...">...</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-5 col-sm-offset-1">
                                                                        <div class="form-group">
                                                                            <label>Accommodates</label>
                                                                            <select class="form-control">
                                                                                <option disabled="" selected="">- persons -</option>
                                                                                <option>1 Person</option>
                                                                                <option>2 Persons </option>
                                                                                <option>3 Persons</option>
                                                                                <option>4 Persons</option>
                                                                                <option>5 Persons</option>
                                                                                <option>6+ Persons</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-5">
                                                                        <div class="form-group">
                                                                            <label>Rent price</label>
                                                                            <div class="input-group">
                                                                                <input type="text" class="form-control" placeholder="Rent price per day">
                                                                                <span class="input-group-addon">$</span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="tab-pane" id="type">
                                                                <h5 class="info-text">What type of location do you have? </h5>
                                                                <div class="row">
                                                                    <div class="col-sm-8 col-sm-offset-2">
                                                                        <div class="col-sm-4 col-sm-offset-2">
                                                                            <div class="choice" data-toggle="wizard-checkbox">
                                                                                <input type="checkbox" name="jobb" value="Design">
                                                                                <div class="card card-checkboxes card-hover-effect">
                                                                                    <i class="ti-home"></i>
                                                                                    <p>Home</p>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-sm-4">
                                                                            <div class="choice" data-toggle="wizard-checkbox">
                                                                                <input type="checkbox" name="jobb" value="Design">
                                                                                <div class="card card-checkboxes card-hover-effect">
                                                                                    <i class="ti-package"></i>
                                                                                    <p>Apartment</p>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="tab-pane" id="facilities">
                                                                <h5 class="info-text">Tell us more about facilities. </h5>
                                                                <div class="row">
                                                                    <div class="col-sm-5 col-sm-offset-1">
                                                                        <div class="form-group">
                                                                            <label>Your place is good for</label>
                                                                            <select class="form-control">
                                                                                <option disabled="" selected="">- type -</option>
                                                                                <option>Business</option>
                                                                                <option>Vacation </option>
                                                                                <option>Work</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-5">
                                                                        <div class="form-group">
                                                                            <label>Is air conditioning included ?</label>
                                                                            <select class="form-control">
                                                                                <option disabled="" selected="">- response -</option>
                                                                                <option>Yes</option>
                                                                                <option>No </option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-5 col-sm-offset-1">
                                                                        <div class="form-group">
                                                                            <label>Does your place have wi-fi?</label>
                                                                            <select class="form-control">
                                                                                <option disabled="" selected="">- response -</option>
                                                                                <option>Yes</option>
                                                                                <option>No </option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-5">
                                                                        <div class="form-group">
                                                                            <label>Is breakfast included?</label>
                                                                            <select class="form-control">
                                                                                <option disabled="" selected="">- response -</option>
                                                                                <option>Yes</option>
                                                                                <option>No </option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="tab-pane" id="description">
                                                                <div class="row">
                                                                    <h5 class="info-text"> Drop us a small description. </h5>
                                                                    <div class="col-sm-6 col-sm-offset-1">
                                                                        <div class="form-group">
                                                                            <label>Place description</label>
                                                                            <textarea class="form-control" placeholder="" rows="9"></textarea>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-4">
                                                                        <div class="form-group">
                                                                            <label>Example</label>
                                                                            <p class="description">"The place is really nice. We use it every sunday when we go fishing. It is so awesome."</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="wizard-footer">
                                                            <div class="pull-right">
                                                                <input type='button' class='btn btn-next btn-fill btn-danger btn-wd' name='next' value='Next' />
                                                                <input type='button' class='btn btn-finish btn-fill btn-danger btn-wd' name='finish' value='Finish' />
                                                            </div>

                                                            <div class="pull-left">
                                                                <input type='button' class='btn btn-previous btn-default btn-wd' name='previous' value='Previous' />
                                                            </div>
                                                            <div class="clearfix"></div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div> <!-- wizard container -->
                                            
                                            
                                        
                                            <!--                                            <form id="form1" enctype="multipart/form-data">    
                                                                                            <div class="" role="tabpanel" data-example-id="togglable-tabs">
                                                                                                <ul id="myTab" class="nav nav-tabs bar_tabs" role="tablist">
                                                                                                    <li role="presentation" class="active"><a href="#tab_content1" id="home-tab" role="tab" data-toggle="tab" aria-expanded="true">Geral</a></li>
                                                                                                    <li role="presentation" class=""><a href="#tab_content2" role="tab" id="profile-tab" data-toggle="tab" aria-expanded="false">Outros</a></li>
                                                                                                </ul>
                                                                                                <div id="myTabContent" class="tab-content">
                                                                                                    <div role="tabpanel" class="tab-pane fade active in" id="tab_content1" aria-labelledby="home-tab">
                                                                                                        <div id="panel1">
                                                                                                            <div class="row">
                                                                                                                <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                                                                    <label for="SYSAH_NUMERO">Número</label>
                                                                                                                    <input type="text" class="form-control" id="SYSAH_NUMERO" name="SYSAH_NUMERO" readonly="readonly" />
                                                                                                                </div>                                                                    
                                                                                                                <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                                                                    <label for="SYSAH_NOME">Nome</label>
                                                                                                                    <input type="text" class="form-control" id="SYSAH_NOME" name="SYSAH_NOME" />
                                                                                                                </div>
                                                                                                                <div class="col-md-8 col-sm-12 col-xs-12 form-group">
                                                                                                                    <label for="SYSAH_DESCRICAO">Descrição</label>
                                                                                                                    <input type="text" class="form-control" id="SYSAH_DESCRICAO" name="SYSAH_DESCRICAO" />
                                                                                                                </div>                                                                    
                                                                                                            </div>
                                                                                                            <div class="row">
                                                                                                                <div class="col-md-12 col-sm-12 col-xs-12 form-group">
                                                                                                                    <label for="SYSAH_VALOR">Valor</label>
                                                                                                                    <input type="text" class="form-control" id="SYSAH_VALOR" name="SYSAH_VALOR" />
                                                                                                                </div>                                                                    
                                                                                                            </div>                                                                
                                                                                                        </div>                
                                                                                                    </div>
                                                                                                    <div role="tabpanel" class="tab-pane fade" id="tab_content2" aria-labelledby="profile-tab">
                                                                                                        <div id="panel2">
                                                                                                            <div class="row">
                                                                                                                <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                                                                    <label for="SYSAH_NUMERO">Código</label>
                                                                                                                    <input type="text" class="form-control" id="SYSAH_NUMERO" name="SYSAH_NUMERO" value="0" readonly="readonly" />
                                                                                                                </div>
                                                                                                                <div class='col-md-2 col-sm-12 col-xs-12 form-group'>
                                                                                                                    <label for="AN_FILIAL">Filial</label>
                                                                                                                    <input type="text" class="form-control" id="AN_FILIAL" name="AN_FILIAL" value="0" readonly="readonly" />
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="row">
                                                                                                        <div class="col-md-12 col-sm-12 col-xs-12 form-group">
                                                                                                            <hr>
                                                                                                            <div class="pull-right">
                                                                                                                <input type="submit" name="submit" id="submit" value="  OK  " class="form-submit btn btn-primary"> 
                                                                                                                <input type="button" name="cancel" id="cancel" value="Cancelar" class="form-submit btn btn-default">
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>             
                                                                                                </div>
                                                                                            </div> 
                                                                                        </form> -->

                                        <?php } ?>     

                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /page content -->

                <!-- footer content -->
                <?php include_once '_footer.php'; ?>
                <!-- /footer content -->
            </div>
        </div>

        <div class="modal fade" id="imprimir-pedido-popup" data-backdrop="static" data-keyboard="false">
            <form id="imprimir-pedido-popup-form" enctype="multipart/form-data">
                <div class="modal-dialog ui-front modal-dialog-center">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title" id="myModalLabel">Imprimir Pedido</h4>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-12 col-sm-12 col-xs-12 form-group">
                                    <label for="imprimir-pedido-popup-numero">Número do Pedido</label>
                                    <input type="text" class="form-control" id="imprimir-pedido-popup-numero" name="imprimir-pedido-popup-numero" required="required"/>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 col-sm-12 col-xs-12 form-group">
                                    <label class='checkbox-inline' for="imprimir-pedido-popup-enviar-email">
                                        <input type="checkbox" class="checkbox" id="imprimir-pedido-popup-enviar-email" name="imprimir-pedido-popup-enviar-email" value="0" />
                                        Enviar email
                                    </label>
                                </div>
                            </div>                            
<!--                            <table id="faturar-popup-table" class="table table-striped" data-search="true" data-show-refresh="true" data-pagination="true" data-page-list="[10, 25, 50, 100, ALL]">
                                <thead>
                                    <tr>
                                        <th data-checkbox="true" ></th>
                                        <th data-sortable="true" data-field="SERAL_NUMERO" data-align="left" data-width="50">Número</th>
                                        <th data-sortable="true" data-field="SERAL_DATA_EMISSAO" data-align="left" data-width="50" data-formatter="dateFormatter">Emissão</th>
                                        <th data-sortable="true" data-field="ESAO_DESCRICAO" data-align="left">Serviço</th>
                                    </tr>
                                </thead>
                            </table>-->
                        </div>
                        <div class="modal-footer">
                            <input type="submit" name="imprimir-pedido-popup-submit" id="imprimir-pedido-popup-submit" value="  OK  " class="form-submit btn btn-primary"> 
                            <input type="button" name="imprimir-pedido-popup-cancel" id="imprimir-pedido-popup-cancel" value="Cancelar" class="form-submit btn btn-default" data-dismiss="modal">     
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="modal fade" id="mail-pedido-popup" data-backdrop="static" data-keyboard="false">
            <form id="mail-pedido-popup-form" enctype="multipart/form-data">
                <div class="modal-dialog ui-front modal-dialog-center">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title" id="myModalLabel">Enviar pedido por email</h4>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-12 col-sm-12 col-xs-12 form-group">
                                    <label for="mail-pedido-popup-para">Para</label>
                                    <input type="mail" class="form-control" id="mail-pedido-popup-para" name="mail-pedido-popup-para" required="required"/>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 col-sm-12 col-xs-12 form-group">
                                    <label for="mail-pedido-popup-assunto">Assunto</label>
                                    <input type="text" class="form-control" id="mail-pedido-popup-assunto" name="mail-pedido-popup-assunto" required="required"/>
                                </div>
                            </div>                            
                            <div class="row">
                                <div class="col-md-12 col-sm-12 col-xs-12 form-group">
                                    <label for="mail-pedido-popup-corpo">Observações</label>
                                    <textarea rows="5" class="form-control" id="mail-pedido-popup-corpo" name="mail-pedido-popup-corpo" ></textarea>
                                </div>
                            </div>      
                            <div class="row">
                                <div class="col-md-12 col-sm-12 col-xs-12 form-group">
                                    <i class="fa fa-paperclip"></i><a href="#" id="mail-pedido-popup-anexo1" name="mail-pedido-popup-anexo1" target="_blank"> anexo</a>
                                    <input type="hidden" class="form-control" id="mail-pedido-popup-anexo2" name="mail-pedido-popup-anexo2" required="required"/>
                                </div>
                            </div>                            
                        </div>
                        <div class="modal-footer">
                            <input type="submit" name="mail-pedido-popup-submit" id="mail-pedido-popup-submit" value="Enviar" class="form-submit btn btn-primary"> 
                            <input type="button" name="mail-pedido-popup-cancel" id="mail-pedido-popup-cancel" value="Cancelar" class="form-submit btn btn-default" data-dismiss="modal">     
                        </div>
                    </div>
                </div>                
            </form>
        </div>          

        <?php include_once "_dialogs.php"; ?>

        <?php include_once '_script.php'; ?> 
        
        <!--   Core JS Files   -->
        <script src="assets/js/jquery-2.2.4.min.js" type="text/javascript"></script>
        <script src="assets/js/bootstrap.min.js" type="text/javascript"></script>
        <script src="assets/js/jquery.bootstrap.wizard.js" type="text/javascript"></script>

        <!--  Plugin for the Wizard -->
        <script src="assets/js/demo.js" type="text/javascript"></script>
        <script src="assets/js/paper-bootstrap-wizard.js" type="text/javascript"></script>

        <!--  More information about jquery.validate here: https://jqueryvalidation.org/	 -->
        <script src="assets/js/jquery.validate.min.js" type="text/javascript"></script>        

        <script type="text/javascript" src="<?php echo($_SESSION["ROOT_PATH"]); ?>/js/pedido-view.js"></script>           
    </body>
</html>
