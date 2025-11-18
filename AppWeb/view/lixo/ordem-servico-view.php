<?php session_start(); ?>
<?php $action = $_REQUEST['action'];?>

<!DOCTYPE html>
<html lang="en">
    <head>

        <?php include_once '_header.php'; ?> 
        
        <?php include_once '_css.php'; ?> 
        
        <link rel="stylesheet" type="text/css" href="<?php echo($_SESSION["ROOT_PATH"]); ?>/css/ordem-servico-view.css">        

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
                                <h3>Ordem de Serviço</h3>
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
                                        <h2>Ordem de Serviço</h2>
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
                                                        <span>Criar nova ordem de servico</span>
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
                                                    
                                                    <span class="btn-separator"></span>
                                                    <!--<div class="btn-group" role="group"></div>-->
                                                    
                                                    <button class="btn btn-success" type="button" id="process" aria-label="process" title="Faturar">
                                                        <i class="fa fa-gear"></i>
                                                        <span>Faturar</span>
                                                    </button>                                                    
                                                </div>

                                                <table id="table" class="table table-striped" data-search="true" data-show-refresh="true" data-pagination="true" data-page-list="[10, 25, 50, 100, ALL]">
                                                    <thead>
                                                        <tr>
                                                            <th data-sortable="true" data-field="SERAL_NUMERO" data-align="left" data-width="50">Número</th>
                                                            <th data-sortable="true" data-field="SERAL_DATA_EMISSAO" data-align="left" data-width="50" data-formatter="dateFormatter">Emissão</th>
                                                            <th data-sortable="true" data-field="AN_NOME" data-align="left">Cliente</th>
                                                            <!--<th data-sortable="true" data-field="SERAL_VALOR" data-align="right" data-width="100" data-formatter="numberFormatter">Valor</th>-->
                                                            <th data-sortable="true" data-field="SERAL_STATUS" data-align="left" data-width="50" data-formatter="statusFormatter">Status</th>
                                                        </tr>
                                                    </thead>
                                                </table>
                                            </div>
                                        
                                            <div class="modal fade" id="faturar-popup" data-backdrop="static" data-keyboard="false">
                                                <form id="faturar-popup-form" enctype="multipart/form-data">
                                                    <div class="modal-dialog ui-front modal-dialog-center">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h4 class="modal-title" id="myModalLabel">Faturar OS</h4>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="row">
                                                                    <div class="col-sm-12">
                                                                        <label for="faturar-popup-cliente">Cliente</label>
                                                                        <input type="text" class="form-control" id="faturar-popup-cliente" name="faturar-popup-cliente" readonly="readonly"/>
                                                                    </div>
                                                                </div>
                                                                <table id="faturar-popup-table" class="table table-striped" data-search="true" data-show-refresh="true" data-pagination="true" data-page-list="[10, 25, 50, 100, ALL]">
                                                                    <thead>
                                                                        <tr>
                                                                            <th data-checkbox="true" ></th>
                                                                            <th data-sortable="true" data-field="SERAL_NUMERO" data-align="left" data-width="50">Número</th>
                                                                            <th data-sortable="true" data-field="SERAL_DATA_EMISSAO" data-align="left" data-width="50" data-formatter="dateFormatter">Emissão</th>
                                                                            <th data-sortable="true" data-field="ESAO_DESCRICAO" data-align="left">Serviço</th>
                                                                        </tr>
                                                                    </thead>
                                                                </table>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <input type="submit" name="faturar-popup-submit" id="faturar-popup-submit" value="  OK  " class="form-submit btn btn-primary"> 
                                                                <input type="button" name="faturar-popup-cancel" id="faturar-popup-cancel" value="Cancelar" class="form-submit btn btn-default" data-dismiss="modal">     
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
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
                                                                    <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                        <label for="SERAL_NUMERO">Número</label>
                                                                        <input type="text" class="form-control" id="SERAL_NUMERO" name="SERAL_NUMERO" value="0" readonly="readonly" />
                                                                    </div>
                                                                    <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                        <label for="SERAL_DATA_EMISSAO">Data de Emissão</label>
                                                                        <input type="date" class="form-control" id="SERAL_DATA_EMISSAO" name="SERAL_DATA_EMISSAO" />
                                                                    </div>
                                                                    <div class="col-md-8 col-sm-12 col-xs-12 form-group">
                                                                        <label for="SERAL_CLIENTE_ID">Cliente</label>
                                                                        <input type="text" class="form-control" id="SERAL_CLIENTE_ID" name="SERAL_CLIENTE_ID" />
                                                                    </div>                                                                    
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-6 col-sm-12 col-xs-12 form-group">
                                                                        <label for="SERAL_SOLIC_POR_ID">Solicitado por</label>
                                                                        <input type="text" class="form-control" id="SERAL_SOLIC_POR_ID" name="SERAL_SOLIC_POR_ID" />
                                                                    </div>
                                                                    <div class="col-md-6 col-sm-12 col-xs-12 form-group">
                                                                        <label for="SERAL_ACOMP_POR_ID">Acompanhado por</label>
                                                                        <input type="text" class="form-control" id="SERAL_ACOMP_POR_ID" name="SERAL_ACOMP_POR_ID" />
                                                                    </div>
                                                                </div>  
                                                                <div class="row">
                                                                    <div class="col-md-6 col-sm-12 col-xs-12 form-group">
                                                                        <label for="SERAL_EQUIPAMENTO_ID">Equipamento</label>
                                                                        <input type="text" class="form-control" id="SERAL_EQUIPAMENTO_ID" name="SERAL_EQUIPAMENTO_ID" />
                                                                    </div>
                                                                    <div class="col-md-6 col-sm-12 col-xs-12 form-group">
                                                                        <label for="SERAL_FUNCIONARIO_ID">Funcionario</label>
                                                                        <input type="text" class="form-control" id="SERAL_FUNCIONARIO_ID" name="SERAL_FUNCIONARIO_ID" />
                                                                    </div>
                                                                </div>   
                                                                <div class="row">
                                                                    <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                                                        <label for="SERAL_HR_CHEGA_PORTARIA">Hora de Chegada na Portaria</label>
                                                                        <input type="text" class="form-control" id="SERAL_HR_CHEGA_PORTARIA" name="SERAL_HR_CHEGA_PORTARIA" />
                                                                    </div>
                                                                    <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                                                        <label for="SERAL_HR_SAIDA_PORTARIA">Hora de Saida da Portaria</label>
                                                                        <input type="text" class="form-control" id="SERAL_HR_SAIDA_PORTARIA" name="SERAL_HR_SAIDA_PORTARIA" />
                                                                    </div>
                                                                    <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                                                        <label for="SERAL_HR_INICIO_SERVICO">Hora de Inicio do Serviço</label>
                                                                        <input type="text" class="form-control" id="SERAL_HR_INICIO_SERVICO" name="SERAL_HR_INICIO_SERVICO" />
                                                                    </div>
                                                                    <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                                                        <label for="SERAL_HR_TERMINO_SERVICO">Hora de Término do Serviço</label>
                                                                        <input type="text" class="form-control" id="SERAL_HR_TERMINO_SERVICO" name="SERAL_HR_TERMINO_SERVICO" />
                                                                    </div>                                                                    
                                                                </div> 
                                                                <div class="row">
                                                                    <div class="col-md-10 col-sm-12 col-xs-12 form-group">
                                                                        <label for="SERAL_SERVICO_ID">Serviço</label>
                                                                        <input type="text" class="form-control" id="SERAL_SERVICO_ID" name="SERAL_SERVICO_ID" />
                                                                    </div>
                                                                    <div class='col-md-2 col-sm-12 col-xs-12 form-group'>
                                                                        <label for="SERAL_VALOR">Valor</label>
                                                                        <input type="number" step="any" class="form-control" id="SERAL_VALOR" name="SERAL_VALOR" />
                                                                    </div>                                                                     
                                                                </div>                                                                 
                                                                <div class="row">
                                                                    <div class="col-md-12 col-sm-12 col-xs-12 form-group">
                                                                        <label for="SERAL_OBSERVACOES">Observações</label>
                                                                        <textarea class="form-control" id="SERAL_OBSERVACOES" name="SERAL_OBSERVACOES" rows="5"></textarea>
                                                                    </div>
                                                                </div>   
                                                                <div class="row">
                                                                    <div class="col-md-4 col-sm-12 col-xs-12 form-group">
                                                                        <label for="SERAL_RESPONSAVEL_ID">Responsável</label>
                                                                        <input type="text" class="form-control" id="SERAL_RESPONSAVEL_ID" name="SERAL_RESPONSAVEL_ID" />
                                                                    </div>
                                                                    <div class="col-md-4 col-sm-12 col-xs-12 form-group">
                                                                        <label for="SERAL_RESPONSAVEL_CARGO">Cargo</label>
                                                                        <input type="text" class="form-control" id="SERAL_RESPONSAVEL_CARGO" name="SERAL_RESPONSAVEL_CARGO" />
                                                                    </div>
                                                                    <div class="col-md-4 col-sm-12 col-xs-12 form-group">
                                                                        <label for="SERAL_RESPONSAVEL_SETOR">Setor</label>
                                                                        <input type="text" class="form-control" id="SERAL_RESPONSAVEL_SETOR" name="SERAL_RESPONSAVEL_SETOR" />
                                                                    </div>
                                                                </div>                                                                  
                                                                <div class="row">
                                                                    <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                        <label for="SERAL_STATUS">Status</label>
                                                                        <select id="SERAL_STATUS" name="SERAL_STATUS" class="form-control" >
                                                                            <option value="AB">Em aberto</option>
                                                                            <option value="EN">Encerrada</option>
                                                                            <option value="CA">Cancelada</option>
                                                                        </select>                                                                        
                                                                    </div>
                                                                </div>
                                                            </fieldset>                
                                                        </div>
<!--                                                        <div role="tabpanel" class="tab-pane fade" id="tab_content2" aria-labelledby="profile-tab">
                                                            <div id="panel2">
                                                                <div class="row">
                                                                    <div class='col-md-2 col-sm-6 col-xs-6 form-group'>
                                                                        <label for="SERAL_ID">Id</label>
                                                                        <input type="text" class="form-control" id="SERAL_ID" name="SERAL_ID" value="0" readonly="readonly" />
                                                                    </div>                                                                    
                                                                    <div class='col-md-2 col-sm-6 col-xs-6 form-group'>
                                                                        <label for="SERAL_FILIAL_COD">Filial</label>
                                                                        <input type="text" class="form-control" id="SERAL_FILIAL_COD" name="SERAL_FILIAL_COD" value="0" readonly="readonly" />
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

        <script type="text/javascript" src="<?php echo($_SESSION["ROOT_PATH"]); ?>/js/ordem-servico-view.js"></script>           
    </body>
</html>
