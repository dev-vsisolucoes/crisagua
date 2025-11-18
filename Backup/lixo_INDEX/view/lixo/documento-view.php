<?php session_start(); ?>
<?php $action = $_REQUEST['action'];?>

<!DOCTYPE html>
<html lang="en">
    <head>

        <?php include_once '_header.php'; ?> 
        
        <?php include_once '_css.php'; ?> 
        
        <link rel="stylesheet" type="text/css" href="<?php echo($_SESSION["ROOT_PATH"]); ?>/css/documento-view.css">        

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
                                <h3>Documento</h3>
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
                                    </div>-->
                                    
                                    <div class="x_content">

                                        <?php if($action == 'show_ui') { ?>

                                            <div class="fixed-table-toolbar">
                                                <div class="columns btn-group columns-left pull-left">
                                                    <button class="btn btn-primary" type="button" id="add" aria-label="add" title="Incluir">
                                                        <i class="glyphicon glyphicon-plus"></i>
                                                        <span>Cria novo documento</span>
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
                                                    <button class="btn btn-primary" type="button" id="revision" aria-label="revision" title="Revisão">
                                                        <i class="glyphicon glyphicon-plus"></i>
                                                        <span>Revisão</span>
                                                    </button>                                                    
                                                </div>

                                                <table id="table" class="table table-striped" data-search="true" data-show-refresh="true" data-pagination="true" data-page-list="[10, 25, 50, 100, ALL]">
                                                    <thead>
                                                        <tr>
                                                            <th data-sortable="true" data-field="QUAAQ_NUMERO" data-align="left" data-width="200">Número</th>
                                                            <th data-sortable="true" data-field="QUAAQ_NUM_REV" data-align="left" data-width="50">Rev.</th>
                                                            <th data-sortable="true" data-field="QUAAQ_DESCRICAO" data-align="left">Descrição</th>
                                                            <th data-sortable="true" data-field="QUAAQ_ARQUIVO_NOME" data-align="left" data-width="50" data-formatter="fileFormatter">Arquivo</th>
                                                            <th data-sortable="true" data-field="QUAAQ_STATUS" data-align="left" data-width="50">Status</th>
                                                            <!--<th data-field="action" data-formatter="actionFormatter" data-events="actionEvents" data-width="150"></th>-->
                                                        </tr>
                                                    </thead>
                                                </table>
                                            </div>

                                        <?php } else if($action == "new" || $action == "edit" || $action == "remove" || $action == "view"){ ?> 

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
                                                                        <label for="QUAAQ_NUMERO">Número</label>
                                                                        <input type="text" class="form-control" id="QUAAQ_NUMERO" name="QUAAQ_NUMERO" />
                                                                    </div>
                                                                    <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                        <label for="QUAAQ_NUM_REV">Revisão</label>
                                                                        <input type="text" class="form-control" id="QUAAQ_NUM_REV" name="QUAAQ_NUM_REV" value="0" readonly="readonly" />
                                                                    </div>                                                                    
                                                                    <div class="col-md-8 col-sm-12 col-xs-12 form-group">
                                                                        <label for="QUAAQ_DESCRICAO">Descrição</label>
                                                                        <input type="text" class="form-control" id="QUAAQ_DESCRICAO" name="QUAAQ_DESCRICAO" />
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-6 col-sm-12 col-xs-12 form-group">
                                                                        <label for="QUAAQ_TIPO_ID">Tipo</label>
                                                                        <input type="text" class="form-control" id="QUAAQ_TIPO_ID" name="QUAAQ_TIPO_ID" />
                                                                    </div>
                                                                    <div class="col-md-6 col-sm-12 col-xs-12 form-group">
                                                                        <label for="QUAAQ_CATEG_ID">Categoria</label>
                                                                        <input type="text" class="form-control" id="QUAAQ_CATEG_ID" name="QUAAQ_CATEG_ID" readonly="readonly"/>
                                                                    </div>
                                                                </div>  
                                                                <div class="row">
                                                                    <div class="col-md-6 col-sm-12 col-xs-12 form-group">
                                                                        <label for="QUAAQ_CATEG_SUB_ID">Sub. Categoria</label>
                                                                        <input type="text" class="form-control" id="QUAAQ_CATEG_SUB_ID" name="QUAAQ_CATEG_SUB_ID" readonly="readonly"/>
                                                                    </div>
                                                                    <div class="col-md-6 col-sm-12 col-xs-12 form-group">
                                                                        <label for="QUAAQ_PROP_ID">Proprietário</label>
                                                                        <input type="text" class="form-control" id="QUAAQ_PROP_ID" name="QUAAQ_PROP_ID" />
                                                                    </div>
                                                                </div>    
                                                                <div class="row">
                                                                    <div class="col-md-6 col-sm-12 col-xs-12 form-group">
                                                                        <label for="QUAAQ_DEPART_ID">Departamento</label>
                                                                        <input type="text" class="form-control" id="QUAAQ_DEPART_ID" name="QUAAQ_DEPART_ID" />
                                                                    </div>
                                                                    <div class="col-md-6 col-sm-12 col-xs-12 form-group">
                                                                        <label for="QUAAQ_LOCAL_ID">Local de Armazenamento</label>
                                                                        <input type="text" class="form-control" id="QUAAQ_LOCAL_ID" name="QUAAQ_LOCAL_ID" />
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-12 col-sm-12 col-xs-12 form-group">
                                                                        <label for="QUAAQ_ARQUIVO_NOME">Arquivo</label>
                                                                        <br>
                                                                        <input type="file" id="file-upload" name="file-upload" />
                                                                        <a href="#" class="label label-info" id="QUAAQ_ARQUIVO_NOME" name="QUAAQ_ARQUIVO_NOME" target="_blank">&nbsp;<i class="fa fa-cloud"></i>&nbsp;Nenhum arquivo selecionado</a>
                                                                    </div>
                                                                </div>   
                                                                <div class="row">
                                                                    <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                        <label for="QUAAQ_STATUS">Status</label>
                                                                        <select id="QUAAQ_STATUS" name="QUAAQ_STATUS" class="form-control" >
                                                                            <option value="AT">Ativo</option>
                                                                            <option value="PE">Pendente</option>
                                                                            <option value="AM">Arquivo Morto</option>
                                                                            <option value="CA">Cancelado</option>
                                                                        </select>                                                                        
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                        <label class='checkbox-inline' for="QUAAQ_INATIVO">
                                                                            <input type="checkbox" class="checkbox" id="QUAAQ_INATIVO" name="QUAAQ_INATIVO" value="1" />
                                                                            Inativo
                                                                        </label>
                                                                    </div>
                                                                </div>
                                                            </div>                
                                                        </div>
                                                        <div role="tabpanel" class="tab-pane fade" id="tab_content2" aria-labelledby="profile-tab">
                                                            <div id="panel2">
                                                                <div class="row">
                                                                    <div class='col-md-2 col-sm-6 col-xs-6 form-group'>
                                                                        <label for="QUAAQ_ID">Id</label>
                                                                        <input type="text" class="form-control" id="QUAAQ_ID" name="QUAAQ_ID" value="0" readonly="readonly" />
                                                                    </div>                                                                    
                                                                    <div class='col-md-2 col-sm-6 col-xs-6 form-group'>
                                                                        <label for="QUAAQ_FILIAL_COD">Filial</label>
                                                                        <input type="text" class="form-control" id="QUAAQ_FILIAL_COD" name="QUAAQ_FILIAL_COD" value="0" readonly="readonly" />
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
                                        
                                        <?php } else if($action == "revision"){ ?> 
                                        
                                            <form id="form2" enctype="multipart/form-data">    
                                                
                                                <div class="" role="tabpanel" data-example-id="togglable-tabs">
                                                    <ul id="myTab" class="nav nav-tabs bar_tabs" role="tablist">
                                                        <li role="presentation" class="active"><a href="#tab_content1" id="home-tab" role="tab" data-toggle="tab" aria-expanded="true">Revisões Anteriores</a></li>
                                                    </ul>
                                                    <div id="myTabContent" class="tab-content">
                                                        <div role="tabpanel" class="tab-pane fade active in" id="tab_content1" aria-labelledby="home-tab">
                                                            <div id="panel1">
                                                                <table id="revision-table" class="table table-striped" data-search="true" data-show-refresh="true" data-pagination="true" data-page-list="[10, 25, 50, 100, ALL]">
                                                                    <thead>
                                                                        <tr>
                                                                            <th data-sortable="true" data-field="QUAAQ_NUMERO" data-align="left" data-width="200">Número</th>
                                                                            <th data-sortable="true" data-field="QUAAQ_NUM_REV" data-align="left" data-width="50">Rev.</th>
                                                                            <th data-sortable="true" data-field="QUAAQ_DESCRICAO" data-align="left">Descrição</th>
                                                                            <th data-sortable="true" data-field="QUAAQ_ARQUIVO_NOME" data-align="left" data-width="50" data-formatter="fileFormatter">Arquivo</th>
                                                                            <!--<th data-sortable="true" data-field="QUAAQ_STATUS" data-align="left" data-width="50">Status</th>-->
                                                                            <!--<th data-field="action" data-formatter="actionFormatter" data-events="actionEvents" data-width="150"></th>-->
                                                                        </tr>
                                                                    </thead>
                                                                </table>
                                                            </div>                
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-sm-12">
                                                                <hr>
                                                                <div class="pull-right">
                                                                    <input type="submit" name="revision-submit" id="revision-submit" value="Criar uma nova revisão" class="form-submit btn btn-primary"> 
                                                                    <input type="button" name="revision-cancel" id="revision-cancel" value="Cancelar" class="form-submit btn btn-default">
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

        <script type="text/javascript" src="<?php echo($_SESSION["ROOT_PATH"]); ?>/js/documento-view.js"></script>           
    </body>
</html>
