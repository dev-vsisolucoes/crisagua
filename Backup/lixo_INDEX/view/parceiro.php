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

        <link rel="stylesheet" type="text/css" href="<?php echo($_SESSION["ROOT_PATH"]); ?>/css/parceiro.css">        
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
                        <div class="clearfix"></div>
                        <div class="row">
                            <div class="col-md-12 col-sm-12 col-xs-12">
                                <div class="x_panel">
                                    <div class="x_title">
                                        <h2>Parceiros</h2>
                                        <div class="clearfix"></div>
                                    </div>
                                    <div class="x_content">
                                        
                                        <?php if($action == 'show_ui') { ?>
                                        
                                            <div class="fixed-table-toolbar">
                                                <div class="columns btn-group columns-left pull-left">
<!--                                                    <button class="btn btn-primary" type="button" id="add" aria-label="add" title="Incluir">
                                                        <i class="glyphicon glyphicon-plus"></i>
                                                    </button>
                                                    <button class="btn btn-primary" type="button" id="remove" aria-label="remove" title="Excluir">
                                                        <i class="fa fa-trash-o"></i>
                                                    </button>
-->                                                    
<!--                                                    <button class="btn btn-primary" type="button" id="sync" aria-label="sync" title="Sincronizar">
                                                        <span>Sincronizar</span>
                                                    </button>                                                            -->
                                                    <button class="btn btn-primary" type="button" id="edit" aria-label="edit" title="Alterar">
                                                        <i class="fa fa-pencil"></i>
                                                    </button> 
                                                    <button class="btn btn-primary" type="button" id="view" aria-label="view" title="Visualizar">
                                                        <i class="fa fa-credit-card"></i>
                                                    </button>
                                                </div>
                                                <table id="table" class="table table-striped" data-search="true" data-show-refresh="true" data-pagination="true" data-page-list="[10, 25, 50, 100, ALL]">
                                                    <thead>
                                                        <tr>
                                                            <th data-sortable="true" data-field="AN_CODIGO" data-align="left" data-width="50">Código</th>
                                                            <th data-sortable="true" data-field="AN_TIPO_CAD" data-align="left" data-width="50" data-formatter="tipoFormatter">Tipo</th>
                                                            <th data-sortable="true" data-field="AN_NOME_FANTASIA" data-align="left">Nome</th>
                                                            <th data-sortable="true" data-field="AN_CIDADE" data-align="left">Cidade</th>
                                                            <th data-sortable="true" data-field="AN_COD_UF" data-align="left">UF.</th>
                                                            <th data-sortable="true" data-field="AN_EMAIL" data-align="left" data-width="150">Email</th>
                                                            <th data-sortable="true" data-field="AN_FONE1" data-align="left" data-width="150">Telefone</th>
                                                            <th data-sortable="true" data-field="AN_CNPJ_CPF" data-align="left" data-width="150">CNPJ./CPF.</th>
                                                            <th data-sortable="true" data-field="AN_NOME" data-align="left">Razão Social</th>
                                                            <th data-sortable="true" data-field="AN_TABELA_PRECO" data-align="left" data-width="250">Tabela de Preço</th>
                                                        </tr>
                                                    </thead>
                                                </table>
                                            </div>

                                        <?php } else if($action == "create" || $action == "edit" || $action == "remove" || $action == "view"){ ?> 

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
                                                                    <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_CODIGO">Código</label>
                                                                        <input type="text" class="form-control" id="AN_CODIGO" name="AN_CODIGO" value="0" readonly="readonly" />
                                                                    </div> 
                                                                    <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_TIPO_CAD">Tipo</label>
<!--                                                                        <select id="AN_TIPO_CAD" name="AN_TIPO_CAD" class="form-control" >
                                                                            <option value="CL">Clientes</option>
                                                                            <option value="VE">Vendedor</option>
                                                                            <option value="TR">Transportadora</option>
                                                                        </select> -->
                                                                        <input type="text" class="form-control" id="AN_TIPO_CAD" name="AN_TIPO_CAD" />
                                                                    </div>                                                                    
                                                                    <div class="col-md-8 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_NOME">Nome</label>
                                                                        <input type="text" class="form-control" id="AN_NOME" name="AN_NOME" />
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-8 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_NOME_FANTASIA">Nome Fantasia</label>
                                                                        <input type="text" class="form-control" id="AN_NOME_FANTASIA" name="AN_NOME_FANTASIA" />
                                                                    </div>
                                                                    <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_CNPJ_CPF">CNPJ./CPF;</label>
                                                                        <input type="text" class="form-control" id="AN_CNPJ_CPF" name="AN_CNPJ_CPF" />
                                                                    </div>
                                                                    <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_IE_RG">IE./RG.</label>
                                                                        <input type="text" class="form-control" id="AN_IE_RG" name="AN_IE_RG" />
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_CEP_NUMERO">CEP.</label>
                                                                        <input type="text" class="form-control" id="AN_CEP_NUMERO" name="AN_CEP_NUMERO" />
                                                                    </div>
                                                                    <div class="col-md-8 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_ENDERECO">Endereço</label>
                                                                        <input type="text" class="form-control" id="AN_ENDERECO" name="AN_ENDERECO" />
                                                                    </div>
                                                                    <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_NUMERO">Número</label>
                                                                        <input type="text" class="form-control" id="AN_NUMERO" name="AN_NUMERO" />
                                                                    </div>
                                                                </div>     
                                                                <div class="row">
                                                                    <div class="col-md-4 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_COMPLEMENTO">Complemento</label>
                                                                        <input type="text" class="form-control" id="AN_COMPLEMENTO" name="AN_COMPLEMENTO" />
                                                                    </div>
                                                                    <div class="col-md-4 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_BAIRRO">Bairro</label>
                                                                        <input type="text" class="form-control" id="AN_BAIRRO" name="AN_BAIRRO" />
                                                                    </div>  
                                                                    <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_CIDADE">Cidade</label>
                                                                        <input type="text" class="form-control" id="AN_CIDADE" name="AN_CIDADE" />
                                                                    </div>
                                                                    <div class="col-md-1 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_COD_UF">UF.</label>
                                                                        <input type="text" class="form-control" id="AN_COD_UF" name="AN_COD_UF" />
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
                                                                        <label for="AN_CEL">Celular</label>
                                                                        <input type="text" class="form-control" id="AN_CEL" name="AN_CEL" />
                                                                    </div>
                                                                    <div class="col-md-4 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_EMAIL">E-mail</label>
                                                                        <input type="text" class="form-control" id="AN_EMAIL" name="AN_EMAIL" />
                                                                    </div>
                                                                    <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_CONTATO">Contato</label>
                                                                        <input type="text" class="form-control" id="AN_CONTATO" name="AN_CONTATO" />
                                                                    </div>                                                                    
                                                                </div> 
                                                                <div class="row">
                                                                    <div class="col-md-4 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_TABELA_PRECO">Tabela de Preço</label>
                                                                        <select class="form-control" id="AN_TABELA_PRECO" name="AN_TABELA_PRECO"></select>
                                                                    </div>
                                                                    <div class="col-md-4 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_COD_VENDEDOR">Vendedor</label>
                                                                        <select class="form-control" id="AN_COD_VENDEDOR" name="AN_COD_VENDEDOR"></select>
                                                                    </div> 
                                                                    <div class="col-md-4 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_COD_TRANSPORTADORA">Transportadora</label>
                                                                        <select class="form-control" id="AN_COD_TRANSPORTADORA" name="AN_COD_TRANSPORTADORA"></select>
                                                                    </div>                                                                    
                                                                </div>
                                                                
<!--                                                                <div class="row">
                                                                    <div class="col-md-12 col-sm-12 col-xs-12 form-group">
                                                                        <label for="AN_ASSINATURA">Assinatura</label>
                                                                        <input type="file" class="form-control" id="file-upload" name="file-upload" />
                                                                        <a href="#" class="label label-info" id="AN_ASSINATURA" name="AN_ASSINATURA" target="_blank"></a>
                                                                    </div>
                                                                </div>-->
<!--                                                                <div class="row">
                                                                    <div class='col-md-12 col-sm-12 col-xs-12 form-group'>
                                                                        <div class="panel panel-default">
                                                                            <div class="panel-heading">Contatos</div>
                                                                            <div class="panel-body">
                                                                                <div class="fixed-table-toolbar">
                                                                                    <div class="columns btn-group columns-left pull-left">
                                                                                        <button class="btn btn-primary" type="button" id="parceiro-contato-popup-add" aria-label="add" title="Add">
                                                                                            <i class="glyphicon glyphicon-plus"></i>
                                                                                            <span>Adicionar novo contato</span>
                                                                                        </button>  
                                                                                    </div> 
                                                                                    <br>
                                                                                    <br>
                                                                                    <table id="table-item" class="table table-striped">
                                                                                        <thead>
                                                                                            <tr>
                                                                                                <th data-sortable="true" data-field="CRMAO_NOME" data-align="left">Nome</th>
                                                                                                <th data-sortable="true" data-field="CRMAO_FONE" data-align="left">Fone</th>
                                                                                                <th data-sortable="true" data-field="CRMAO_EMAIL" data-align="left">Email</th>
                                                                                                <th data-sortable="true" data-field="CRMAO_SETOR" data-align="left">Setor</th>
                                                                                                <th data-field="action" data-formatter="actionFormatter" data-events="actionEvents" data-width="50"></th>
                                                                                            </tr>
                                                                                        </thead>
                                                                                    </table>  
                                                                                </div>        
                                                                            </div>
                                                                        </div>  
                                                                    </div>
                                                                </div>                                                                 -->
                                                            </fieldset>                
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

        <script type="text/javascript" src="<?php echo($_SESSION["ROOT_PATH"]); ?>/js/parceiro.js"></script>           
    </body>
</html>
