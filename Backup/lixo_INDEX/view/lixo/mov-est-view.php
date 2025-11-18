<?php session_start(); ?>
<?php $action = $_REQUEST['action'];?>

<!DOCTYPE html>
<html lang="en">
    <head>

        <?php include_once '_header.php'; ?> 
        
        <?php include_once '_css.php'; ?> 
        
        <link rel="stylesheet" type="text/css" href="<?php echo($_SESSION["ROOT_PATH"]); ?>/css/mov-est-view.css">        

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
<!--                        <div class="page-title">
                            <div class="title_left">
                                <h3>Local de Armazenamento</h3>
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
                                        <h2>Movimento de Estoque</h2>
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

                                        <?php if($action == 'show_ui') { ?>

                                            <div class="fixed-table-toolbar">
                                                <div class="columns btn-group columns-left pull-left">
<!--                                                    <button class="btn btn-primary" type="button" id="add" aria-label="add" title="Incluir">
                                                        <i class="glyphicon glyphicon-plus"></i>
                                                        <span>Cria novo mov-est</span>
                                                    </button>
                                                    <button class="btn btn-primary" type="button" id="edit" aria-label="edit" title="Alterar">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>       
                                                    <button class="btn btn-primary" type="button" id="remove" aria-label="remove" title="Excluir">
                                                        <i class="fa fa-trash-o"></i>
                                                    </button>
                                                    <button class="btn btn-primary" type="button" id="view" aria-label="view" title="Visualizar">
                                                        <i class="fa fa-credit-card"></i>
                                                    </button> -->

                                                    <button class="btn btn-primary" type="button" id="sync" aria-label="add" title="Sincronizar">
                                                        <span>Sincronizar</span>
                                                    </button>                                                    

                                                    <button class="btn btn-success" type="button" id="dist" aria-label="dist" title="Distribuir">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </div>

                                                <table id="table" class="table table-striped" data-search="true" data-show-refresh="true" data-pagination="true" data-page-list="[10, 25, 50, 100, ALL]">
                                                    <thead>
                                                        <tr>
                                                            <th data-sortable="true" data-field="HA_CODIGO" data-align="left" data-width="50">Número</th>
                                                            <th data-sortable="true" data-field="HA_DOC" data-align="left" data-width="50">Documento</th>
                                                            <th data-sortable="true" data-field="HA_HISTORICO" data-align="left">Histórico</th>
                                                            <th data-sortable="true" data-field="HA_DT_MOV" data-align="center" data-width="50" data-formatter="dateFormatter">Data</th>
                                                            <th data-sortable="true" data-field="HA_TP_MOV" data-align="center" data-width="50">Tipo</th>
                                                            <th data-sortable="true" data-field="ESAO_DESCRICAO" data-align="left" >Produto</th>
                                                            <th data-sortable="true" data-field="HA_QTD" data-align="right" data-width="50" data-formatter="qtdFormatter">Qtd.</th>
                                                            <th data-sortable="true" data-field="HA_QTD_REST" data-align="right" data-width="50" data-formatter="qtdFormatter">Qtd. Rest.</th>
                                                            <th data-sortable="true" data-field="HA_STATUS" data-align="left" data-width="50" data-formatter="statusFormatter">Status</th>
                                                        </tr>
                                                    </thead>
                                                </table>
                                            </div>

                                        <?php } else if($action == "new" || $action == "edit" || $action == "remove" || $action == "view"){ ?> 

                                            <form id="form1" enctype="multipart/form-data">    
                                                
                                                <div class="" role="tabpanel" data-example-id="togglable-tabs">
                                                    <ul id="myTab" class="nav nav-tabs bar_tabs" role="tablist">
                                                        <li role="presentation" class="active"><a href="#tab_content1" id="home-tab" role="tab" data-toggle="tab" aria-expanded="true">Geral</a></li>
                                                        <!--<li role="presentation" class=""><a href="#tab_content2" role="tab" id="profile-tab" data-toggle="tab" aria-expanded="false">Outros</a></li>-->
                                                    </ul>
                                                    <div id="myTabContent" class="tab-content">
                                                        <div role="tabpanel" class="tab-pane fade active in" id="tab_content1" aria-labelledby="home-tab">
                                                            <fieldset id="panel1">
                                                                <div class="row">
                                                                    <div class="col-md-8 col-sm-2 col-xs-2 form-group">
                                                                        <label for="HA_COD_PRODUTO">Produto</label>
                                                                        <input type="text" class="form-control" id="HA_COD_PRODUTO" name="HA_COD_PRODUTO" value="0" readonly="readonly" />
                                                                    </div>
                                                                    <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                        <label for="HA_TP_MOV">Tp Mov.</label>
                                                                        <select id="HA_TP_MOV" name="HA_TP_MOV" class="form-control" readonly="readonly" >
                                                                            <option value="E">Entrada</option>
                                                                            <option value="S">Saida</option>
                                                                        </select>                                                                         
                                                                    </div> 
                                                                    <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                        <label for="HA_QTD">Qtd</label>
                                                                        <input type="text" class="form-control" id="HA_QTD" name="HA_QTD" readonly="readonly" />
                                                                    </div>
                                                                </div>
                                                            </fieldset> 
                                                            <div class="row">
                                                                <div class='col-sm-12'>
                                                                    <div class="panel panel-default">
                                                                        <div class="panel-heading">Locais</div>
                                                                        <div class="panel-body">
                                                                            <div class="fixed-table-toolbar">
                                                                                <div class="columns btn-group columns-left pull-left">
                                                                                    <button class="btn btn-primary" type="button" id="add-item" aria-label="add" title="Add">
                                                                                        <i class="glyphicon glyphicon-plus"></i>
                                                                                        <span>Adicionar local</span>
                                                                                    </button>  
                                                                                </div>            

                                                                                <table id="table-item" class="table table-striped">
                                                                                    <thead>
                                                                                        <tr>
                                                                                            <th data-sortable="true" data-field="LOCAL" data-align="left">Local</th>
                                                                                            <th data-sortable="true" data-field="QTD" data-align="right" data-width="50" >Qtd.</th>
                                                                                            <th data-field="action" data-formatter="actionFormatter" data-events="actionEvents" data-width="150"></th>
                                                                                        </tr>
                                                                                    </thead>
                                                                                </table>  
                                                                            </div>        

                                                                        </div>
                                                                    </div>  
                                                                </div>
                                                            </div>                                                            
                                                        </div>
<!--                                                        <div role="tabpanel" class="tab-pane fade" id="tab_content2" aria-labelledby="profile-tab">
                                                            <div id="panel2">
                                                                <div class="row">
                                                                    <div class='col-md-2 col-sm-6 col-xs-6 form-group'>
                                                                        <label for="QUAAM_ID">Id</label>
                                                                        <input type="text" class="form-control" id="QUAAM_ID" name="QUAAM_ID" value="0" readonly="readonly" />
                                                                    </div>                                                                    
                                                                    <div class='col-md-2 col-sm-6 col-xs-6 form-group'>
                                                                        <label for="QUAAM_FILIAL_COD">Filial</label>
                                                                        <input type="text" class="form-control" id="QUAAM_FILIAL_COD" name="QUAAM_FILIAL_COD" value="0" readonly="readonly" />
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
                                        
                                        <?php } else if($action == "dist"){ ?>
                                        
                                            <div class="" role="tabpanel" data-example-id="togglable-tabs">
                                                <ul id="myTab" class="nav nav-tabs bar_tabs" role="tablist">
                                                    <li role="presentation" class="active"><a href="#tab_content1" id="home-tab" role="tab" data-toggle="tab" aria-expanded="true">Geral</a></li>
                                                </ul>
                                                <div id="myTabContent" class="tab-content">
                                                    <div role="tabpanel" class="tab-pane fade active in" id="tab_content1" aria-labelledby="home-tab">
                                                        <fieldset id="panel1">
                                                            <div class="row">
                                                                <div class="col-md-8 col-sm-2 col-xs-2 form-group">
                                                                    <label for="HA_COD_PRODUTO">Produto</label>
                                                                    <input type="text" class="form-control" id="HA_COD_PRODUTO" name="HA_COD_PRODUTO" value="0" readonly="readonly" />
                                                                </div>
                                                                <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                    <label for="HA_TP_MOV">Tp Mov.</label>
                                                                    <input type="text" class="form-control" id="HA_TP_MOV" name="HA_TP_MOV" readonly="readonly" />
                                                                </div> 
                                                                <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                    <label for="HA_QTD">Qtd</label>
                                                                    <input type="text" class="form-control" id="HA_QTD" name="HA_QTD" readonly="readonly" />
                                                                </div>
                                                            </div>
                                                        </fieldset> 
                                                        <div class="row">
                                                            <div class='col-sm-12'>
                                                                <div class="panel panel-default">
                                                                    <div class="panel-heading">Locais</div>
                                                                    <div class="panel-body">
                                                                        <table id="dist-table" class="table table-striped">
                                                                            <thead>
                                                                                <tr>
                                                                                    <th data-sortable="true" data-field="AZ_DESCRICAO" data-align="left">Local</th>
                                                                                    <th data-sortable="true" data-field="ESAU_QTD" data-align="right" data-width="50" >Qtd.</th>
                                                                                    <!--<th data-field="action" data-formatter="actionFormatter" data-events="actionEvents" data-width="150"></th>-->
                                                                                </tr>
                                                                            </thead>
                                                                        </table>  
                                                                    </div>
                                                                </div>  
                                                            </div>
                                                        </div>                                                            
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-12 col-sm-12 col-xs-12 form-group">
                                                            <hr>
                                                            <div class="pull-right">
                                                                <input type="button" name="dist-ok" id="dist-ok" value="Adicionar Local" class="form-submit btn btn-primary"> 
                                                                <input type="button" name="dist-cancel" id="dist-cancel" value="Fechar" class="form-submit btn btn-default">
                                                            </div>
                                                        </div>
                                                    </div>             
                                                </div>
                                            </div>
                                        
                                            <form id="form2" enctype="multipart/form-data">
                                                <div class="modal fade" id="dist-popup" data-backdrop="static" data-keyboard="false">
                                                    <div class="modal-dialog ui-front modal-dialog-center">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h4 class="modal-title" id="myModalLabel">Locais</h4>
                                                            </div>
                                                            <div class="modal-body">
                                                                
                                                                <!--<input type="hidden" name="action" id="action" class="form-control">-->
                                                                <!--<input type="hidden" name="index" id="index" class="form-control">-->
                                                                <input type="hidden" name="ESAU_COD_PRODUTO" id="ESAU_COD_PRODUTO" class="form-control">
                                                                
                                                                <div class="row">
                                                                    <div class="col-sm-8">
                                                                        <label for="ESAU_COD_LOCAL">Local</label>
                                                                        <input type="text" class="form-control" id="ESAU_COD_LOCAL" name="ESAU_COD_LOCAL" />
                                                                    </div>
                                                                    <div class="col-sm-4">
                                                                        <label for="ESAU_QTD">Qtd</label>
                                                                        <input type="number" step="any" name="ESAU_QTD" id="ESAU_QTD" class="form-control" value="0">
                                                                    </div>                                                                    
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <input type="submit" name="dist-popup-submit" id="dist-popup-submit" value="  OK  " class="form-submit btn btn-primary"> 
                                                                <input type="button" name="dist-popup-cancel" id="dist-popup-cancel" value="Cancelar" class="form-submit btn btn-default" data-dismiss="modal">     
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
                <?php  include_once '_footer.php'; ?>
                <!-- /footer content -->
            </div>
        </div>
        
        <?php include_once "_dialogs.php"; ?>
        
        <?php include_once '_script.php'; ?> 

        <script type="text/javascript" src="<?php echo($_SESSION["ROOT_PATH"]); ?>/js/mov-est-view.js"></script>           
    </body>
</html>
