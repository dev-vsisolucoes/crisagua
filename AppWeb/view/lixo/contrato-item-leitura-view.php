<?php session_start(); ?>
<?php $action = $_REQUEST['action'];?>

<!DOCTYPE html>
<html lang="en">
    <head>
        
        <?php include_once '_header.php'; ?> 
        
        <?php include_once '_css.php'; ?> 
        
        <link rel="stylesheet" type="text/css" href="<?php echo($_SESSION["ROOT_PATH"]); ?>/css/contrato-item-leitura-view.css">        

    </head>

    <body class="nav-md">
        <div class="container body">
            <div class="main_container">
                <!-- sidebar menu -->
                <?php  include_once '_side-menu.php'; ?>
                <!-- /sidebar menu -->
                
                <!-- top navigation -->
                <?php  include_once '_top-menu.php'; ?>
                <!-- /top navigation -->

                <!-- page content -->
                <div class="right_col" role="main">
                    <div class="">
                        <div class="page-title">
                            <div class="title_left">
                                <h3>Leituras</h3>
                            </div>

<!--                            <div class="title_right">
                                <div class="col-md-5 col-sm-5 col-xs-12 form-group pull-right top_search">
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="Search for...">
                                        <span class="input-group-btn">
                                            <button class="btn btn-default" type="button">Go!</button>
                                        </span>
                                    </div>
                                </div>
                            </div>-->
                        </div>

                        <div class="clearfix"></div>

                        <div class="row">
                            <div class="col-md-12 col-sm-12 col-xs-12">
                                <div class="x_panel">
<!--                                    <div class="x_title">
                                        <h2>Leituras</h2>
                                        <ul class="nav navbar-right panel_toolbox">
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
                                        </ul>
                                        <div class="clearfix"></div>
                                    </div>-->
                                    
                                    <div class="x_content">

                                        <?php if($action == 'show_ui') { ?>

                                            <div class="fixed-table-toolbar">
                                                <div class="columns btn-group columns-left pull-left">
                                                    <button class="btn btn-primary" type="button" id="add" aria-label="add" title="Incluir">
                                                        <i class="glyphicon glyphicon-plus"></i>
                                                        <span>Criar nova leitura</span>
                                                    </button>
<!--                                                    <button class="btn btn-primary" type="button" id="edit" aria-label="edit" title="Alterar">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>       -->
                                                    <button class="btn btn-primary" type="button" id="remove" aria-label="remove" title="Excluir">
                                                        <i class="fa fa-trash-o"></i>
                                                    </button>
<!--                                                    <button class="btn btn-primary" type="button" id="view" aria-label="view" title="Visualizar">
                                                        <i class="fa fa-credit-card"></i>
                                                    </button>                                                    -->
                                                </div>

                                                <table id="table" class="table table-striped" data-search="true" data-show-refresh="true" data-pagination="true" data-page-list="[10, 25, 50, 100, ALL]">
                                                    <thead>
                                                        <tr>
                                                            <th data-sortable="true" data-field="CTRAG_PRODUTO_ID" data-align="left" >Equipamento</th>
                                                            <th data-sortable="true" data-field="CTRAF_NUMERO" data-align="left" data-width="50">Contrato</th>
                                                            <th data-sortable="true" data-field="CTRAF_CLIENTE" data-align="left">Cliente</th>
                                                            <th data-sortable="true" data-field="CTRAH_DATA_LEITURA" data-align="left" data-width="50" data-formatter="dateFormatter">Data da Leitura</th>
                                                            <th data-sortable="true" data-field="CTRAH_MES_REF" data-align="left" data-width="50" >Ref.</th>
                                                            <th data-sortable="true" data-field="CTRAH_LEITURA_ANTERIOR" data-align="left" data-width="50" >Leitura Anterior</th>
                                                            <th data-sortable="true" data-field="CTRAH_LEITURA_ATUAL" data-align="left" data-width="50" >Leitura Atual</th>
                                                            <th data-sortable="true" data-field="CTRAH_COPIAS_UTILIZADAS" data-align="left" data-width="50" >Copias Utilizadas</th>
                                                        </tr>
                                                    </thead>
                                                </table>
                                            </div>

                                        <?php } else if($action == "new_record" || $action == "edit_record" || $action == "remove_record" || $action == "view_record"){ ?> 

                                            <div class="row">
                                                <div class="col-lg-12"> 
                                                    
                                                    <form id="form1" enctype="multipart/form-data">                               
                                                        <div class="" role="tabpanel" data-example-id="togglable-tabs">
                                                            <ul id="myTab" class="nav nav-tabs bar_tabs" role="tablist">
                                                                <li role="presentation" class="active"><a href="#tab_content1" id="home-tab" role="tab" data-toggle="tab" aria-expanded="true">Geral</a></li>
                                                                <li role="presentation" class=""><a href="#tab_content2" role="tab" id="profile-tab" data-toggle="tab" aria-expanded="false">Outros</a></li>
                                                            </ul>
                                                            <div id="myTabContent" class="tab-content">
                                                                <div role="tabpanel" class="tab-pane fade active in" id="tab_content1" aria-labelledby="home-tab">
                                                                    <div id="panel1">
                                                                        <div class="row">
                                                                            <div class='col-sm-12'>
                                                                                <div class='form-group'>
                                                                                    <label for="CTRAH_CONTRATO_ITEM_ID">Equipamento</label>
                                                                                    <input type="text" class="form-control" id="CTRAH_CONTRATO_ITEM_ID" name="CTRAH_CONTRATO_ITEM_ID" required="required" />
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class='col-sm-4'>
                                                                                <div class='form-group'>
                                                                                    <label for="CTRAH_DATA_LEITURA">Data da Leitura</label>
                                                                                    <input type="date" class="form-control" id="CTRAH_DATA_LEITURA" name="CTRAH_DATA_LEITURA" />
                                                                                </div>
                                                                            </div>
                                                                            <div class='col-sm-4'>
                                                                                <div class='form-group'>
                                                                                    <label for="CTRAH_MES_REF">Mês Ref.</label>
                                                                                    <input type="text" class="form-control" id="CTRAH_MES_REF" name="CTRAH_MES_REF" />
                                                                                </div>
                                                                            </div>           
<!--                                                                            <div class='col-sm-2'>
                                                                                <div class='form-group'>
                                                                                    <label for="CTRAH_LEITURA_ANTERIOR">Leitura Anterior</label>
                                                                                    <input type="number" step="any" class="form-control" id="CTRAH_LEITURA_ANTERIOR" name="CTRAH_LEITURA_ANTERIOR" />
                                                                                </div>
                                                                            </div>-->
                                                                            <div class='col-sm-4'>
                                                                                <div class='form-group'>
                                                                                    <label for="CTRAH_LEITURA_ATUAL">Leitura Atual</label>
                                                                                    <input type="number" step="any" class="form-control" id="CTRAH_LEITURA_ATUAL" name="CTRAH_LEITURA_ATUAL" />
                                                                                </div>
                                                                            </div>    
<!--                                                                            <div class='col-sm-2'>
                                                                                <div class='form-group'>
                                                                                    <label for="CTRAH_COPIAS_UTILIZADAS">Copias Utilizadas</label>
                                                                                    <input type="number" step="any" class="form-control" id="CTRAH_COPIAS_UTILIZADAS" name="CTRAH_COPIAS_UTILIZADAS" />
                                                                                </div>
                                                                            </div>                                                                            -->
                                                                        </div>
                                                                    </div>                
                                                                </div>
                                                                <div role="tabpanel" class="tab-pane fade" id="tab_content2" aria-labelledby="profile-tab">
                                                                    <div id="panel2">
                                                                        <div class="row">
                                                                            <div class='col-sm-2'>
                                                                                <div class='form-group'>
                                                                                    <label for="CTRAH_ID">ID</label>
                                                                                    <input type="text" class="form-control" id="CTRAH_ID" name="CTRAH_ID" value="0" readonly="readonly" />
                                                                                </div>
                                                                            </div>                                                                            
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-sm-12">
                                                                        <hr>
                                                                        <div class="pull-right">
                                                                            <input type="submit" name="submit" id="submit" value="  OK  " class="form-submit btn btn-primary"> 
                                                                            <input type="button" name="cancel" id="cancel" value="Cancelar" class="form-submit btn btn-default">
                                                                        </div>
                                                                    </div>
                                                                </div>             
                                                            </div>
                                                        </div> 
                                                    </form> 
                                                                   
                                                </div>
                                            </div>

                                        <?php } ?>     
                                        
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /page content -->

                <!-- footer content -->
                <?php  include_once '_footer.php'; ?>
                <!-- /footer content -->
            </div>
        </div>
        
        <?php include_once './_dialogs.php'; ?> 
        
        <?php include_once '_script.php'; ?> 

        <script type="text/javascript" src="<?php echo($_SESSION["ROOT_PATH"]); ?>/js/contrato-item-leitura-view.js"></script>           
    </body>
</html>
