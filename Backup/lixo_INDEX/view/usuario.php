<?php 
    session_start(); 
    
    if($_SESSION["USER"] == null) {
        header("location: index.php");
    }
    
    $action = $_REQUEST['action'];
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <?php include_once '_header.php'; ?> 
        
        <?php include_once '_css.php'; ?> 
        
        <link rel="stylesheet" type="text/css" href="<?php echo($_SESSION["ROOT_PATH"]); ?>/css/usuario.css">        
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
                                <h3>Usuário</h3>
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
                                        <h2>Usuário</h2>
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
                                                    <button class="btn btn-primary" type="button" id="add" aria-label="add" title="Incluir">
                                                        <i class="glyphicon glyphicon-plus"></i>
                                                        <span>Criar novo usuario</span>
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
                                                            <th data-sortable="true" data-field="SYSAQ_NUMERO" data-align="left" data-width="50">Número</th>
                                                            <th data-sortable="true" data-field="SYSAQ_NOME" data-align="left">Usuário</th>
                                                            <!--<th data-field="action" data-formatter="actionFormatter" data-events="actionEvents" data-width="150"></th>-->
                                                        </tr>
                                                    </thead>
                                                </table>
                                            </div>

                                        <?php } else if($action == "create" || $action == "edit" || $action == "remove" || $action == "view"){ ?> 

                                            <form id="form1" enctype="multipart/form-data">    
                                                <input type="hidden" class="form-control" id="SYSAQ_ID" name="SYSAQ_ID" />
                                                <div class="" role="tabpanel" data-example-id="togglable-tabs">
                                                    <ul id="myTab" class="nav nav-tabs bar_tabs" role="tablist">
                                                        <li role="presentation" class="active"><a href="#tab_content1" id="home-tab" role="tab" data-toggle="tab" aria-expanded="true">Geral</a></li>
                                                        <!--<li role="presentation" class=""><a href="#tab_content2" role="tab" id="profile-tab" data-toggle="tab" aria-expanded="false">Outros</a></li>-->
                                                    </ul>
                                                    <div id="myTabContent" class="tab-content">
                                                        <div role="tabpanel" class="tab-pane fade active in" id="tab_content1" aria-labelledby="home-tab">
                                                            <fieldset id="panel1">
                                                                <div class="row">
                                                                    <div class="col-md-2 col-sm-2 col-xs-2 form-group">
                                                                        <label for="SYSAQ_NUMERO">Número</label>
                                                                        <input type="text" class="form-control" id="SYSAQ_NUMERO" name="SYSAQ_NUMERO" value="0" readonly="readonly" />
                                                                    </div>
                                                                    <div class="col-md-4 col-sm-12 col-xs-12 form-group">
                                                                        <label for="SYSAQ_NOME">Usuário</label>
                                                                        <input type="text" class="form-control" id="SYSAQ_NOME" name="SYSAQ_NOME" />
                                                                    </div>
                                                                    <div class="col-md-4 col-sm-12 col-xs-12 form-group">
                                                                        <label for="SYSAQ_SENHA">Senha</label>
                                                                        <input type="password" class="form-control" id="SYSAQ_SENHA" name="SYSAQ_SENHA" />
                                                                    </div>
                                                                    <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                        <label for="SYSAQ_TIPO">Tipo de Acesso</label>
                                                                        <select id="SYSAQ_TIPO" name="SYSAQ_TIPO" class="form-control" >
                                                                            <option value="US">Usuário</option>
                                                                            <option value="AD">Administrador</option>
                                                                        </select>                                                                        
                                                                    </div>                                                                    
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-12 col-sm-12 col-xs-12 form-group">
                                                                        <label for="SYSAQ_PARCEIRO_ID">Vendedor</label>
                                                                        <select class="form-control" id="SYSAQ_PARCEIRO_ID" name="SYSAQ_PARCEIRO_ID"></select>
                                                                    </div>                                                                     
                                                                </div>                                                                
<!--                                                                <div class="row">
                                                                    <div class="x_panel">
                                                                        <div class="x_title">
                                                                            <h2>Acessar Rotinas</h2>
                                                                            <div class="clearfix"></div>
                                                                        </div>
                                                                        <div class="x_content">
                                                                            <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                                <label class='checkbox-inline' for="SYSAQ_MOSTRA_CENTRO_RESULTADO">
                                                                                    <input type="checkbox" class="checkbox" id="SYSAQ_MOSTRA_CENTRO_RESULTADO" name="SYSAQ_MOSTRA_CENTRO_RESULTADO" value="1" />
                                                                                    Centro de Resultado
                                                                                </label>
                                                                            </div>
                                                                            <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                                <label class='checkbox-inline' for="SYSAQ_MOSTRA_DEPARTAMENTO">
                                                                                    <input type="checkbox" class="checkbox" id="SYSAQ_MOSTRA_DEPARTAMENTO" name="SYSAQ_MOSTRA_DEPARTAMENTO" value="1" />
                                                                                    Departamento
                                                                                </label>
                                                                            </div>
                                                                            <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                                <label class='checkbox-inline' for="SYSAQ_MOSTRA_PARCEIRO">
                                                                                    <input type="checkbox" class="checkbox" id="SYSAQ_MOSTRA_PARCEIRO" name="SYSAQ_MOSTRA_PARCEIRO" value="1" />
                                                                                    Parceiro
                                                                                </label>
                                                                            </div>
                                                                            <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                                <label class='checkbox-inline' for="SYSAQ_MOSTRA_DOCUMENTO_TIPO">
                                                                                    <input type="checkbox" class="checkbox" id="SYSAQ_MOSTRA_DOCUMENTO_TIPO" name="SYSAQ_MOSTRA_DOCUMENTO_TIPO" value="1" />
                                                                                    Tipo de Documento
                                                                                </label>
                                                                            </div>                                                                            
                                                                            <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                                <label class='checkbox-inline' for="SYSAQ_MOSTRA_DOCUMENTO_CATEG">
                                                                                    <input type="checkbox" class="checkbox" id="SYSAQ_MOSTRA_DOCUMENTO_CATEG" name="SYSAQ_MOSTRA_DOCUMENTO_CATEG" value="1" />
                                                                                    Categoria de Documento
                                                                                </label>
                                                                            </div>                                                                            
                                                                            <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                                <label class='checkbox-inline' for="SYSAQ_MOSTRA_DOCUMENTO_SUBCATEG">
                                                                                    <input type="checkbox" class="checkbox" id="SYSAQ_MOSTRA_DOCUMENTO_SUBCATEG" name="SYSAQ_MOSTRA_DOCUMENTO_SUBCATEG" value="1" />
                                                                                    SubCategoria de Documento
                                                                                </label>
                                                                            </div>                                                                            
                                                                            <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                                <label class='checkbox-inline' for="SYSAQ_MOSTRA_LOCAL_ARMAZENAMENTO">
                                                                                    <input type="checkbox" class="checkbox" id="SYSAQ_MOSTRA_LOCAL_ARMAZENAMENTO" name="SYSAQ_MOSTRA_LOCAL_ARMAZENAMENTO" value="1" />
                                                                                    Local de Armazenamento
                                                                                </label>
                                                                            </div>                                                                            
                                                                            <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                                <label class='checkbox-inline' for="SYSAQ_MOSTRA_DOCUMENTOS">
                                                                                    <input type="checkbox" class="checkbox" id="SYSAQ_MOSTRA_DOCUMENTOS" name="SYSAQ_MOSTRA_DOCUMENTOS" value="1" />
                                                                                    Documentos
                                                                                </label>
                                                                            </div>                                                                            
                                                                            <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                                <label class='checkbox-inline' for="SYSAQ_MOSTRA_CONTROLE_DIST">
                                                                                    <input type="checkbox" class="checkbox" id="SYSAQ_MOSTRA_CONTROLE_DIST" name="SYSAQ_MOSTRA_CONTROLE_DIST" value="1" />
                                                                                    Controle de Distribuição
                                                                                </label>
                                                                            </div>                                                                            
                                                                            <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                                <label class='checkbox-inline' for="SYSAQ_MOSTRA_PARAMETRO">
                                                                                    <input type="checkbox" class="checkbox" id="SYSAQ_MOSTRA_PARAMETRO" name="SYSAQ_MOSTRA_PARAMETRO" value="1" />
                                                                                    Parâmetro
                                                                                </label>
                                                                            </div>                                                                            
                                                                            <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                                <label class='checkbox-inline' for="SYSAQ_MOSTRA_USUARIO">
                                                                                    <input type="checkbox" class="checkbox" id="SYSAQ_MOSTRA_USUARIO" name="SYSAQ_MOSTRA_USUARIO" value="1" />
                                                                                    Usuário
                                                                                </label>
                                                                            </div>                                                                            
                                                                        </div>
                                                                    </div>
                                                                </div>-->
<!--                                                                <div class="row">
                                                                    <div class="col-md-12 col-sm-12 col-xs-12 form-group">
                                                                        <label for="SYSAQ_CR">Centro de Resultado</label>
                                                                        <select id="SYSAQ_CR" name="SYSAQ_CR" multiple="multiple" data-toggle="select">
                                                                        </select>
                                                                    </div>
                                                                </div>  
                                                                <div class="row">
                                                                    <div class="col-md-12 col-sm-12 col-xs-12 form-group">
                                                                        <label for="SYSAQ_DEPART">Departamento</label>
                                                                        <select id="SYSAQ_DEPART" name="SYSAQ_DEPART" multiple="multiple" data-toggle="select">
                                                                        </select>
                                                                    </div>
                                                                </div> 
                                                                <div class="row">
                                                                    <div class="col-md-12 col-sm-12 col-xs-12 form-group">
                                                                        <label for="SYSAQ_TP_DOC">Tipo de Documento</label>
                                                                        <select id="SYSAQ_TP_DOC" name="SYSAQ_TP_DOC" multiple="multiple" data-toggle="select" style="width: 500px">
                                                                        </select>
                                                                    </div>
                                                                </div>                                                                 -->
<!--                                                                <div class="row">
                                                                    <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                        <label class='checkbox-inline' for="SYSAQ_INATIVO">
                                                                            <input type="checkbox" class="checkbox" id="SYSAQ_INATIVO" name="SYSAQ_INATIVO" value="1" />
                                                                            Inativo
                                                                        </label>
                                                                    </div>
                                                                </div>-->
                                                            </fieldset>                
                                                        </div>
<!--                                                        <div role="tabpanel" class="tab-pane fade" id="tab_content2" aria-labelledby="profile-tab">
                                                            <div id="panel2">
                                                                <div class="row">
                                                                    <div class='col-md-2 col-sm-6 col-xs-6 form-group'>
                                                                        <label for="GERAF_ID">Id</label>
                                                                        <input type="text" class="form-control" id="GERAF_ID" name="GERAF_ID" value="0" readonly="readonly" />
                                                                    </div>                                                                    
                                                                    <div class='col-md-2 col-sm-6 col-xs-6 form-group'>
                                                                        <label for="GERAF_FILIAL_COD">Filial</label>
                                                                        <input type="text" class="form-control" id="GERAF_FILIAL_COD" name="GERAF_FILIAL_COD" value="0" readonly="readonly" />
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>-->
                                                        <div class="row">
                                                            <div class="col-md-12 col-sm-12 col-xs-12">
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

        <script type="text/javascript" src="<?php echo($_SESSION["ROOT_PATH"]); ?>/js/usuario.js"></script>           
    </body>
</html>
