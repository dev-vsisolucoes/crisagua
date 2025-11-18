<?php
session_start();

if ($_SESSION["USER"] == null) {
    header("location: index.php");
}

$action = $_REQUEST['action'];
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <?php include_once '_header.php'; ?> 

        <?php include_once '_css.php'; ?> 

        <link rel="stylesheet" type="text/css" href="<?php echo($_SESSION["ROOT_PATH"]); ?>/css/produto.css">        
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
                                                        <h3>Equipamentos</h3>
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
                                        <h2>Produtos</h2>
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
                                                    <!--                                                    <button class="btn btn-primary" type="button" id="sync" aria-label="add" title="Sincronizar">
                                                                                                            <span>Sincronizar</span>
                                                                                                        </button>                                                    -->
                                                    <!--                                                    <button class="btn btn-primary" type="button" id="add" aria-label="add" title="Incluir">
                                                                                                            <i class="glyphicon glyphicon-plus"></i>
                                                                                                            <span>Criar novo equipamento</span>
                                                                                                        </button>
                                                    -->                                                    <button class="btn btn-primary" type="button" id="edit" aria-label="edit" title="Alterar">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>       <!--
                                                    <button class="btn btn-primary" type="button" id="remove" aria-label="remove" title="Excluir">
                                                        <i class="fa fa-trash-o"></i>
                                                    </button>
                                                    -->
                                                    <button class="btn btn-primary" type="button" id="view" aria-label="view" title="Visualizar">
                                                        <i class="fa fa-credit-card"></i>
                                                    </button>

                                                </div>

                                                <table id="table" class="table table-striped" data-search="true" data-show-refresh="true" data-pagination="true" data-page-list="[10, 25, 50, 100, ALL]">
                                                <!--<table id="table" class="table table-striped" data-search="true" data-show-refresh="true" data-pagination="true" data-page-list="[10, 25, 50, 100, ALL]">-->
                                                    <thead>
                                                        <tr>
                                                            <th data-sortable="true" data-field="ESAO_FAMILIA" data-align="left" data-width="200">Familia</th>
                                                            <th data-sortable="true" data-field="ESAO_NUM_PROD" data-align="left" data-width="50">Número</th>
                                                            <th data-sortable="true" data-field="ESAO_DESCRICAO" data-align="left">Descrição</th>
                                                            <th data-sortable="true" data-field="ESAO_NCM_PROD" data-align="left" data-width="50">NCM</th>
                                                            <th data-sortable="true" data-field="ESAO_COD_BARRA" data-align="left" data-width="50">EAN</th>
                                                            <th data-sortable="true" data-field="ESAO_PESO_LIQUIDO" data-align="left" data-width="50">Peso Liq.</th>
                                                            <th data-sortable="true" data-field="ESAO_PESO_BRUTO" data-align="left" data-width="50">Peso Bruto</th>
                                                            <th data-sortable="true" data-field="ESAO_ALI_IPI" data-align="left" data-width="50">%IPI</th>
                                                            <th data-sortable="true" data-field="ESAO_ALI_ST" data-align="left" data-width="50">%ST</th>
                                                            <th data-sortable="true" data-field="ESAO_SERIAL" data-align="left" data-width="150" >Serial</th>
                                                        </tr>
                                                    </thead>
                                                </table>
                                            </div>

                                        <?php } else if ($action == "create" || $action == "edit" || $action == "remove" || $action == "view") { ?> 

                                            <form id="form1" enctype="multipart/form-data">
                                                <div class="" role="tabpanel" data-example-id="togglable-tabs">
                                                    <ul id="myTab" class="nav nav-tabs bar_tabs" role="tablist">
                                                        <li role="presentation" class="active"><a href="#tab_content1" id="home-tab" role="tab" data-toggle="tab" aria-expanded="true">Geral</a></li>
                                                        <!--<li role="presentation" class=""><a href="#tab_content2" role="tab" id="profile-tab" data-toggle="tab" aria-expanded="false">Outros</a></li>-->
                                                    </ul>
                                                    <div id="myTabContent" class="tab-content">
                                                        <div role="tabpanel" class="tab-pane fade active in" id="tab_content1" aria-labelledby="home-tab">
                                                            <fieldset id="panel1">
                                                                <input type="hidden" class="form-control" id="ESAO_FILIAL" name="ESAO_FILIAL" readonly="readonly" />
                                                                <input type="hidden" class="form-control" id="ESAO_ID" name="ESAO_ID" readonly="readonly" />
                                                                <div class="row">
                                                                    <div class='col-md-2 col-sm-12 col-xs-12 form-group'>
                                                                        <div class='form-group'>
                                                                            <label for="ESAO_COD_PRO">Código</label>
                                                                            <input type="text" class="form-control" id="ESAO_COD_PRO" name="ESAO_COD_PRO" readonly="readonly" />
                                                                        </div>
                                                                    </div>                                                                    
                                                                    <div class='col-md-2 col-sm-12 col-xs-12 form-group'>
                                                                        <div class='form-group'>
                                                                            <label for="ESAO_NUM_PROD">Número</label>
                                                                            <input type="text" class="form-control" id="ESAO_NUM_PROD" name="ESAO_NUM_PROD" readonly="readonly" />
                                                                        </div>
                                                                    </div>
                                                                    <div class='col-md-8 col-sm-12 col-xs-12 form-group'>
                                                                        <div class='form-group'>
                                                                            <label for="ESAO_DESCRICAO">Descrição</label>
                                                                            <input type="text" class="form-control" id="ESAO_DESCRICAO" name="ESAO_DESCRICAO" readonly="readonly" />
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">                                                                      
                                                                    <div class='col-md-6 col-sm-12 col-xs-12 form-group'>
                                                                        <div class='form-group'>
                                                                            <label for="ESAO_PESO_LIQUIDO">Peso Líquido</label>
                                                                            <input type="text" class="form-control" id="ESAO_PESO_LIQUIDO" name="ESAO_PESO_LIQUIDO" readonly="readonly" />
                                                                        </div>
                                                                    </div>
                                                                    <div class='col-md-6 col-sm-12 col-xs-12 form-group'>
                                                                        <div class='form-group'>
                                                                            <label for="ESAO_PESO_BRUTO">Peso Bruto</label>
                                                                            <input type="text" class="form-control" id="ESAO_PESO_BRUTO" name="ESAO_PESO_BRUTO" readonly="readonly" />
                                                                        </div>
                                                                    </div>
                                                                    <div class='col-md-6 col-sm-12 col-xs-12 form-group'>
                                                                        <div class='form-group'>
                                                                            <label for="ESAO_ALI_IPI">%IPI</label>
                                                                            <input type="number" step="0.0001" class="form-control" id="ESAO_ALI_IPI" name="ESAO_ALI_IPI" />
                                                                        </div>
                                                                    </div>
                                                                    <div class='col-md-6 col-sm-12 col-xs-12 form-group'>
                                                                        <div class='form-group'>
                                                                            <label for="ESAO_ALI_ST">%ST</label>
                                                                            <input type="number" step="0.0001" class="form-control" id="ESAO_ALI_ST" name="ESAO_ALI_ST" />
                                                                        </div>
                                                                    </div>
                                                                    <!--                                                                    <div class='col-sm-2'>
                                                                                                                                            <div class='form-group'>
                                                                                                                                                <label for="ESAO_SERIAL">Serial</label>
                                                                                                                                                <input type="text" class="form-control" id="ESAO_SERIAL" name="ESAO_SERIAL" />
                                                                                                                                            </div>
                                                                                                                                        </div>                                                                            -->
                                                                </div>
                                                            </fieldset>                
                                                        </div>
                                                        <!--                                                        <div role="tabpanel" class="tab-pane fade" id="tab_content2" aria-labelledby="profile-tab">
                                                                                                                    <div id="panel2">
                                                                                                                        <div class="row">
                                                                                                                            <div class='col-sm-2'>
                                                                                                                                <div class='form-group'>
                                                                                                                                    <label for="ESAO_COD_PRO">ID</label>
                                                                                                                                    <input type="text" class="form-control" id="ESAO_COD_PRO" name="ESAO_COD_PRO" value="0" readonly="readonly" />
                                                                                                                                </div>
                                                                                                                            </div>                                                                            
                                                                                                                            <div class='col-sm-2'>
                                                                                                                                <div class='form-group'>
                                                                                                                                    <label for="ESAO_FILIAL">Filial</label>
                                                                                                                                    <input type="text" class="form-control" id="ESAO_FILIAL" name="ESAO_FILIAL" value="0" readonly="readonly" />
                                                                                                                                </div>
                                                                                                                            </div>
                                                                                                                        </div>
                                                                                                                    </div>
                                                                                                                </div>-->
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
                                            </form>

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

        <?php include_once '_dialogs.php'; ?> 

        <?php include_once '_script.php'; ?> 

        <script type="text/javascript" src="<?php echo($_SESSION["ROOT_PATH"]); ?>/js/produto.js"></script>           
    </body>
</html>
