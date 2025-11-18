<?php session_start();?>
<?php $action = $_REQUEST['action'];?>

<!DOCTYPE html>
<html lang="en">
    <head>

        <?php include_once '_header.php'; ?> 
        
        <?php include_once '_css.php'; ?> 
        
        <link rel="stylesheet" type="text/css" href="<?php echo($_SESSION["ROOT_PATH"]); ?>/css/plano-conta-view.css">        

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
                                <h3>Plano de Contas</h3>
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
                        </div>

                        <div class="clearfix"></div>

                        <div class="row">
                            <div class="col-md-12 col-sm-12 col-xs-12">
                                <div class="x_panel">
                                    <div class="x_title">
                                        <h2></h2>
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
                                    </div>
                                    
                                    <div class="x_content">

                                        <?php if($action == 'show_ui') { ?>

                                            <div class="fixed-table-toolbar">
                                                <div class="columns btn-group columns-left pull-left">
                                                    <button class="btn btn-primary" type="button" id="add" aria-label="add" title="Incluir">
                                                        <i class="glyphicon glyphicon-plus"></i>
                                                        <!--<span>Criar novo plano de contas</span>-->
                                                    </button>
                                                    <button class="btn btn-primary" type="button" id="edit" aria-label="edit" title="Alterar">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>       
                                                    <button class="btn btn-primary" type="button" id="remove" aria-label="remove" title="Excluir">
                                                        <i class="fa fa-trash-o"></i>
                                                    </button>
                                                    <button class="btn btn-primary" type="button" id="view" aria-label="view" title="Visualizar">
                                                        <i class="fa fa-credit-card"></i>
                                                    </button>                                                    
                                                </div>

                                                <table id="table" class="table table-striped" data-search="true" data-show-refresh="true" data-pagination="true" data-page-list="[10, 25, 50, 100, ALL]">
                                                    <thead>
                                                        <tr>
                                                            <th data-sortable="true" data-field="FIAC_CODIGO" data-align="left" data-width="50">Código</th>
                                                            <th data-sortable="true" data-field="FIAC_TIPO" data-align="left" data-width="50">Tipo</th>
                                                            <th data-sortable="true" data-field="FIAC_NUMERO" data-align="left" data-width="80">Número</th>
                                                            <th data-sortable="true" data-field="FIAC_DESCRICAO" data-align="left">Descrição</th>
                                                            <th data-sortable="true" data-field="FIAC_CONTA_SUPERIOR" data-align="left" data-width="80">Conta Superior</th>
                                                            <!--<th data-field="action" data-formatter="actionFormatter" data-events="actionEvents" data-width="150"></th>-->
                                                        </tr>
                                                    </thead>
                                                </table>
                                            </div>

                                        <?php } else if($action == "new_record" || $action == "edit_record" || $action == "remove_record" || $action == "view_record"){ ?> 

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
                                                                    <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                        <label for="FIAC_CODIGO">Código</label>
                                                                        <input type="text" class="form-control" id="FIAC_CODIGO" name="FIAC_CODIGO" value="0" readonly="readonly" />
                                                                    </div>

                                                                    <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                        <label for="FIAC_TIPO">Tipo</label>
                                                                        <select id="FIAC_TIPO" name="FIAC_TIPO" class="form-control" >
                                                                            <option value="D">Débito</option>
                                                                            <option value="C">Crédito</option>
                                                                        </select> 
                                                                    </div>
                                                                    
                                                                    <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                        <label for="FIAC_NUMERO">Número</label>
                                                                        <input type="text" class="form-control" id="FIAC_NUMERO" name="FIAC_NUMERO" />
                                                                    </div>

                                                                    <div class="col-md-6 col-sm-12 col-xs-12 form-group">
                                                                        <label for="FIAC_DESCRICAO">Descrição</label>
                                                                        <input type="text" class="form-control" id="FIAC_DESCRICAO" name="FIAC_DESCRICAO" />
                                                                    </div>
                                                                </div>

                                                                <div class="row">
                                                                    <div class="col-md-4 col-sm-12 col-xs-12 form-group">
                                                                        <label for="FIAC_CONTA_SUPERIOR">Conta Superior</label>
                                                                        <input type="text" class="form-control" id="FIAC_CONTA_SUPERIOR" name="FIAC_CONTA_SUPERIOR" />
                                                                    </div>
                                                                    <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                        <label for="FIAC_CLASS_DRE">Class. DRE.</label>
                                                                        <input type="text" class="form-control" id="FIAC_CLASS_DRE" name="FIAC_CLASS_DRE" />
                                                                    </div>
                                                                </div>
                                                                
                                                                <div class="row">
                                                                    <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                        <label class='checkbox-inline' for="FIAC_CONTA_TITULO">
                                                                            <input type="checkbox" class="checkbox" id="FIAC_CONTA_TITULO" name="FIAC_CONTA_TITULO" value="1" />
                                                                            Conta Título
                                                                        </label>
                                                                    </div>
                                                                    <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                        <label class='checkbox-inline' for="FIAC_NAO_EXIBIR_NO_FLUXO_CAIXA">
                                                                            <input type="checkbox" class="checkbox" id="FIAC_NAO_EXIBIR_NO_FLUXO_CAIXA" name="FIAC_NAO_EXIBIR_NO_FLUXO_CAIXA" value="1" />
                                                                            Não Exibir no Fluxo de Caixa
                                                                        </label>
                                                                    </div>

                                                                    <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                        <label class='checkbox-inline' for="FIAC_INATIVO">
                                                                            <input type="checkbox" class="checkbox" id="FIAC_INATIVO" name="FIAC_INATIVO" value="1" />
                                                                            Inativo
                                                                        </label>
                                                                    </div>
                                                                </div>    
                                                            </div>                
                                                        </div>
                                                        <div role="tabpanel" class="tab-pane fade" id="tab_content2" aria-labelledby="profile-tab">
                                                            <div id="panel2">
                                                                <div class="row">
                                                                    <div class='col-md-2 col-sm-12 col-xs-12 form-group'>
                                                                        <label for="FIAC_FILIAL">Filial</label>
                                                                        <input type="text" class="form-control" id="FIAC_FILIAL" name="FIAC_FILIAL" value="0" readonly="readonly" />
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

        <script type="text/javascript" src="<?php echo($_SESSION["ROOT_PATH"]); ?>/js/plano-conta-view.js"></script>           
    </body>
</html>
