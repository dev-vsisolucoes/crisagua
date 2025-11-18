<?php session_start();?>
<?php $action = $_REQUEST['action'];?>

<!DOCTYPE html>
<html lang="en">
    <head>

        <?php include_once '_header.php'; ?> 
        
        <?php include_once '_css.php'; ?> 
        
        <link rel="stylesheet" type="text/css" href="<?php echo($_SESSION["ROOT_PATH"]); ?>/css/parceiro-view.css">        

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
                                <h3>Parceiros</h3>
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
                                                        <!--<span>Criar novo parceiro</span>-->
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
                                                            <th data-sortable="true" data-field="AN_CODIGO" data-align="left" data-width="50">Código</th>
                                                            <th data-sortable="true" data-field="AN_TIPO_CAD" data-align="left" data-width="50">Tipo</th>
                                                            <th data-sortable="true" data-field="AN_NOME_FANTASIA" data-align="left">Nome Fantasia</th>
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
                                                                        <label for="AN_CODIGO">Código</label>
                                                                        <input type="text" class="form-control" id="AN_CODIGO" name="AN_CODIGO" value="0" readonly="readonly" />
                                                                    </div>

                                                                    <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_TIPO_CAD">Tipo</label>
                                                                        <select id="AN_TIPO_CAD" name="AN_TIPO_CAD" class="form-control" >
                                                                            <option value="CL">Cliente</option>
                                                                            <option value="FU">Funcionário</option>
                                                                            <option value="FO">Fornecedor</option>
                                                                            <option value="CO">Contato</option>
                                                                            <option value="VE">Vendedor</option>
                                                                            <option value="CP">Comprador</option>
                                                                            <option value="TR">Transportadora</option>
                                                                            <option value="FA">Fabricante</option>
                                                                            <option value="RE">Representada</option>
                                                                        </select> 
                                                                    </div>

                                                                    <div class="col-md-8 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_NOME_FANTASIA">Nome Fantasia</label>
                                                                        <input type="text" class="form-control" id="AN_NOME_FANTASIA" name="AN_NOME_FANTASIA" />
                                                                    </div>
                                                                </div>
                                                                
                                                                <div class="row">
                                                                    <div class="col-md-6 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_COD_CARGO">Cargo</label>
                                                                        <input type="text" class="form-control" id="AN_COD_CARGO" name="AN_COD_CARGO" value="0" />
                                                                    </div>
                                                                    <div class="col-md-6 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_COD_ATIVIDADE">Atividade</label>
                                                                        <input type="text" class="form-control" id="AN_COD_ATIVIDADE" name="AN_COD_ATIVIDADE" value="0" />
                                                                    </div>
                                                                </div>
                                                                
                                                                <div class="row">
                                                                    <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_FONE1">Fone 1</label>
                                                                        <input type="text" class="form-control" id="AN_FONE1" name="AN_FONE1" />
                                                                    </div>
                                                                    <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_FONE2">Fone 2</label>
                                                                        <input type="text" class="form-control" id="AN_FONE2" name="AN_FONE2" />
                                                                    </div>
                                                                    <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_CEL">Cel.</label>
                                                                        <input type="text" class="form-control" id="AN_CEL" name="AN_CEL" />
                                                                    </div>
                                                                    <div class="col-md-6 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_EMAIL">E-mail</label>
                                                                        <input type="text" class="form-control" id="AN_EMAIL" name="AN_EMAIL" />
                                                                    </div>
                                                                </div>
                                                                
                                                                <div class="row">
                                                                    <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_TIPO_PESSOA">Tipo Pessoa</label>
                                                                        <select id="AN_TIPO_PESSOA" name="AN_TIPO_PESSOA" class="form-control" >
                                                                            <option value="J">Jurídica</option>
                                                                            <option value="F">Física</option>
                                                                            <option value="E">Extrangeiro</option>
                                                                            <option value="N">Não Definido</option>
                                                                        </select> 
                                                                    </div>
                                                                    <div class="col-md-6 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_RAZAO_SOCIAL">Razão Social</label>
                                                                        <input type="text" class="form-control" id="AN_RAZAO_SOCIAL" name="AN_RAZAO_SOCIAL" />
                                                                    </div>
                                                                    <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_CNPJ_CPF">CNPJ./CPF.</label>
                                                                        <input type="text" class="form-control" id="AN_CNPJ_CPF" name="AN_CNPJ_CPF" />
                                                                    </div>
                                                                    <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_IE_RG">IE./RG.</label>
                                                                        <input type="text" class="form-control" id="AN_IE_RG" name="AN_IE_RG" />
                                                                    </div>
                                                                </div>
                                                                
                                                                <div class="row">
                                                                    <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_CEP_NUMERO">CEP</label>
                                                                        <input type="text" class="form-control" id="AN_CEP_NUMERO" name="AN_CEP_NUMERO" />
                                                                    </div>
                                                                    <div class="col-md-4 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_ENDERECO">Endereço</label>
                                                                        <input type="text" class="form-control" id="AN_ENDERECO" name="AN_ENDERECO" />
                                                                    </div>
                                                                    <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_BAIRRO">Bairro</label>
                                                                        <input type="text" class="form-control" id="AN_BAIRRO" name="AN_BAIRRO" />
                                                                    </div>
                                                                    <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_NUMERO">Número</label>
                                                                        <input type="text" class="form-control" id="AN_NUMERO" name="AN_NUMERO" />
                                                                    </div>
                                                                    <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_COMPLEMENTO">Complemento</label>
                                                                        <input type="text" class="form-control" id="AN_COMPLEMENTO" name="AN_COMPLEMENTO" />
                                                                    </div>
                                                                </div>
                                                                
                                                                <div class="row">
                                                                    <div class="col-md-4 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_COD_CIDADE">Cidade</label>
                                                                        <input type="text" class="form-control" id="AN_COD_CIDADE" name="AN_COD_CIDADE" />
                                                                    </div>
                                                                    <div class="col-md-4 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_COD_UF">UF</label>
                                                                        <input type="text" class="form-control" id="AN_COD_UF" name="AN_COD_UF" />
                                                                    </div>
                                                                    <div class="col-md-4 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_COD_PAIS">País</label>
                                                                        <input type="text" class="form-control" id="AN_COD_PAIS" name="AN_COD_PAIS" />
                                                                    </div>
                                                                </div>
                                                                
                                                                <div class="row">
                                                                    <div class="col-md-4 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_CRT">Código Regime Tributário</label>
                                                                        <select id="AN_CRT" name="AN_CRT" class="form-control" >
                                                                            <option value="1">1=Simples Nacional</option>
                                                                            <option value="2">2=Simples Nacional, excesso sublimite de receita bruta</option>
                                                                            <option value="3">3=Regime Normal</option>
                                                                        </select> 
                                                                    </div>
                                                                    <div class="col-md-8 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_IND_IE_DEST">Indicador da IE do Destinatário</label>
                                                                        <select id="AN_IND_IE_DEST" name="AN_IND_IE_DEST" class="form-control" >
                                                                            <option value="1">1=Contribuinte ICMS (informar a IE do destinatário)</option>
                                                                            <option value="2">2=Contribuinte isento de Inscrição no cadastro de Contribuintesdo ICMS</option>
                                                                            <option value="9">9=Não Contribuinte, que pode ou não possuir Inscrição Estadual no Cadastro de Contribuintes do ICMS</option>
                                                                        </select> 
                                                                    </div>
                                                                </div>

                                                                <div class="row">
                                                                    <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                        <label class='checkbox-inline' for="AN_INATIVO">
                                                                            <input type="checkbox" class="checkbox" id="AN_INATIVO" name="AN_INATIVO" value="1" />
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
                                                                        <label for="AN_FILIAL">Filial</label>
                                                                        <input type="text" class="form-control" id="AN_FILIAL" name="AN_FILIAL" value="0" readonly="readonly" />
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

        <script type="text/javascript" src="<?php echo($_SESSION["ROOT_PATH"]); ?>/js/parceiro-view.js"></script>           
    </body>
</html>
