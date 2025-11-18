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

        <link rel="stylesheet" type="text/css" href="<?php echo($_SESSION["ROOT_PATH"]); ?>/css/pedido.css">        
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
                                    <!--                                    <div class="x_title">
                                                                            <h2>Pedidos</h2>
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
                                        <?php if ($action == 'show_ui') { ?>
                                            <div class="x_title">
                                                <h2>Pedidos</h2>
                                                <div class="clearfix"></div>
                                            </div>
                                            <div class="fixed-table-toolbar">
                                                <div class="columns btn-group columns-left pull-left">
                                                    <button class="btn btn-primary" type="button" id="add" aria-label="add" title="Incluir">
                                                        <i class="glyphicon glyphicon-plus"></i>
                                                        <span>Criar novo pedido</span>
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
                                                    <button class="btn btn-primary" type="button" id="print" aria-label="print" title="Imprimir">
                                                        <i class="fa fa-print"></i>
                                                        <span>Imprimir pedido</span>
                                                    </button>                                                     
                                                </div>                       
                                                <table id="table" class="table table-striped" data-search="true" data-show-refresh="true" data-pagination="true" data-page-size="50" data-page-list="[50, 100, 150, 200, ALL]">
                                                    <thead>
                                                        <tr>
                                                            <th data-sortable="true" data-field="BP_CODIGO" data-align="left" data-width="50">Ped. VSI</th>
                                                            <th data-sortable="true" data-field="BP_NUM_PED" data-align="left" data-width="50">Ped. OMIE</th>
                                                            <th data-sortable="true" data-field="BP_DT_EMISSAO" data-align="left" data-width="50" data-formatter="dateFormatter">Emissão</th>
                                                            <th data-sortable="true" data-field="BP_TIPO_CAD" data-align="left" data-width="50" data-formatter="tipoFormatter">Tipo</th>
                                                            <th data-sortable="true" data-field="CLIENTE" data-align="left">Cliente</th>
                                                            <th data-sortable="true" data-field="EMAIL" data-align="left" width="50">Email</th>                                                            
                                                            <th data-sortable="true" data-field="VENDEDOR" data-align="left" width="50">Vendedor</th>
                                                            <th data-sortable="true" data-field="BP_TOTAL_PEDIDO" data-align="right" data-width="50" data-formatter="numberFormatter">Preço Total</th>
                                                            <th data-sortable="true" data-field="BP_USU_ULT_ALT" data-align="left">Criado por</th>
                                                            <th data-sortable="true" data-field="BP_STATUS" data-align="left" data-width="150" data-formatter="statusFormatter">Status</th>
                                                            <th data-sortable="true" data-field="BP_STATUS_DATA" data-align="left" data-width="50" data-formatter="dateFormatter">Data Status</th>
                                                            <th data-sortable="true" data-field="BP_STATUS_MOTIVO" data-align="left">Situação</th>
                                                        </tr>
                                                    </thead>
                                                </table>
                                            </div>
                                        <?php } else if ($action == "create" || $action == "edit" || $action == "remove" || $action == "view") { ?> 
                                            <div class="" role="tabpanel" data-example-id="togglable-tabs">
                                                <form id="form1" enctype="multipart/form-data">    
                                                    <ul id="myTab" class="nav nav-tabs bar_tabs" role="tablist">
                                                        <li role="presentation" class="active"><a href="#tab_content1" id="home-tab" role="tab" data-toggle="tab" aria-expanded="true">Geral</a></li>
                                                        <!--<li role="presentation" class=""><a href="#tab_content2" role="tab" id="profile-tab" data-toggle="tab" aria-expanded="false">Outros</a></li>-->
                                                    </ul>
                                                    <div id="myTabContent" class="tab-content">
                                                        <div role="tabpanel" class="tab-pane fade active in" id="tab_content1" aria-labelledby="home-tab">
                                                            <fieldset id="panel1">
                                                                <input type="hidden" class="form-control" id="BP_FILIAL" name="BP_FILIAL" readonly="readonly" />
                                                                <div class="row">
                                                                    <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                                                        <label for="BP_CODIGO">Código</label>
                                                                        <input type="text" class="form-control" id="BP_CODIGO" name="BP_CODIGO" readonly="readonly" />
                                                                    </div> 
                                                                    <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                                                        <label for="BP_NUM_PED">Número</label>
                                                                        <input type="text" class="form-control" id="BP_NUM_PED" name="BP_NUM_PED" readonly="readonly" />
                                                                    </div>
                                                                    <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                                                        <label for="BP_TIPO_CAD">Tipo</label>
                                                                        <select class="form-control" id="BP_TIPO_CAD" name="BP_TIPO_CAD">
                                                                            <option value="O">Orçamento</option>
                                                                            <option value="P">Pedido</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                                                        <label for="BP_DT_EMISSAO">Data de Emissão</label>
                                                                        <input type="date" class="form-control" id="BP_DT_EMISSAO" name="BP_DT_EMISSAO" />
                                                                    </div>  
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-6 col-sm-12 col-xs-12 form-group">
                                                                        <label for="BP_COD_CLI_FOR">Cliente</label>
                                                                        <input type="text" class="form-control" id="BP_COD_CLI_FOR" name="BP_COD_CLI_FOR" />
                                                                    </div> 
                                                                    <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                                                        <label for="BP_TABELA_PRECO">Tabela de Preço</label>
                                                                        <select class="form-control" id="BP_TABELA_PRECO" name="BP_TABELA_PRECO"></select>
                                                                    </div>                                                                     
                                                                    <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                                                        <label for="BP_COD_COMP_VEND">Vendedor</label>
                                                                        <select class="form-control" id="BP_COD_COMP_VEND" name="BP_COD_COMP_VEND"></select>
                                                                    </div>                                                                      
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-12 col-sm-12 col-xs-12">
                                                                        <div class="panel panel-default">
                                                                            <div class="panel-heading">Itens do Pedido</div>
                                                                            <div class="panel-body">
                                                                                <div class="fixed-table-toolbar">
                                                                                    <div class="columns btn-group columns-left pull-left">
                                                                                        <button class="btn btn-primary" type="button" id="add-item" aria-label="add" title="Add">
                                                                                            <i class="glyphicon glyphicon-plus"></i>
                                                                                            <span>Adicionar novo item</span>
                                                                                        </button>  
                                                                                    </div>  
                                                                                    <br><br>
                                                                                    <table id="table-item" class="table table-striped" >
                                                                                        <thead>
                                                                                            <tr>
                                                                                                <th data-sortable="true" data-field="BQ_COD_PRODUTO_DESC" data-align="left">Produto</th>
                                                                                                <th data-sortable="true" data-field="BQ_OBS" data-align="left">Observações</th>                                                                                                
                                                                                                <th data-sortable="true" data-field="BQ_QTD_TOTAL" data-align="right" data-width="45" data-formatter="qtdFormatter">Qtd.</th>                                                                                                
                                                                                                <th data-sortable="true" data-field="BQ_PRC_UNIT" data-align="right" data-width="50"  data-formatter="numberFormatter">Preço Unit.</th>
                                                                                                <th data-sortable="true" data-field="BQ_VL_IPI" data-align="right" data-width="50"  data-formatter="numberFormatter">Vl. IPI</th>
                                                                                                <th data-sortable="true" data-field="BQ_VL_ST" data-align="right" datBQ_VL_IPIa-width="50"  data-formatter="numberFormatter">Vl. ST</th>
                                                                                                <th data-sortable="true" data-field="BQ_PRC_TOTAL" data-align="right" data-width="50" data-formatter="numberFormatter">Preço Total</th>
                                                                                                <th data-sortable="true" data-field="BQ_PESO_LIQUIDO" data-align="right" data-width="50" data-formatter="numberFormatter">Peso Liq.</th>
                                                                                                <th data-field="action" data-formatter="actionFormatter" data-events="actionEvents" data-width="50"></th>
                                                                                            </tr>
                                                                                        </thead>
                                                                                    </table>                                                                                    
                                                                                    <div class="pull-right">
                                                                                        <!--<div class="pull-right">-->
                                                                                        <div class="col-md-2 col-sm-12 col-xs-12">
                                                                                            <br>
                                                                                            <label for="BP_VL_PROD">Valor da Mercadoria</label>
                                                                                            <input type="text" class="form-control" id="BP_VL_PROD" name="BP_VL_PROD" readonly="readonly" >
                                                                                        </div>  
                                                                                        <!--                                                                                        <div class="col-md-2 col-sm-12 col-xs-12">
                                                                                                                                                                                        <br>
                                                                                                                                                                                        <label for="BP_VL_DESC">Valor Desconto</label>
                                                                                                                                                                                        <input type="number" step="0.0001" class="form-control" id="BP_VL_DESC" name="BP_VL_DESC" />
                                                                                                                                                                                    </div>-->
                                                                                        <div class="col-md-2 col-sm-12 col-xs-12">
                                                                                            <br>
                                                                                            <label for="BP_VL_DESC">Valor Desconto</label>
                                                                                            <input type="number" step="0.0001" class="form-control" id="BP_VL_DESC" name="BP_VL_DESC" />
                                                                                            <!--<br>;-->
                                                                                            <!--                                                                                            <label for="BP_ALI_DESC">% Desconto</label>
                                                                                                                                                                                        <input type="number" step="0.0001" class="form-control" id="BP_ALI_DESC" name="BP_ALI_DESC" readonly="readonly"/>-->
                                                                                        </div>                                                                                       
                                                                                        <div class="col-md-2 col-sm-12 col-xs-12">
                                                                                            <br>
                                                                                            <!--                                                                                            <label for="BP_VL_DESC">Valor Desconto</label>
                                                                                                                                                                                        <input type="number" step="0.0001" class="form-control" id="BP_VL_DESC" name="BP_VL_DESC" />-->
                                                                                            <!--<br>;-->
                                                                                            <label for="BP_ALI_DESC">% Desconto</label>
                                                                                            <input type="number" step="0.0001" class="form-control" id="BP_ALI_DESC" name="BP_ALI_DESC" readonly="readonly"/>
                                                                                        </div>
                                                                                        <!--                                                                                        <div class="col-md-2 col-sm-12 col-xs-12">
                                                                                                                                                                                    <br>
                                                                                                                                                                                    <label for="BP_VL_OUT_DESP">Outras Despesas</label>
                                                                                                                                                                                    <input type="number" step="0.0001" class="form-control" id="BP_VL_OUT_DESP" name="BP_VL_OUT_DESP" />
                                                                                                                                                                                </div>-->
                                                                                        <div class="col-md-2 col-sm-12 col-xs-12">
                                                                                            <br>
                                                                                            <label for="BP_VL_OUT_DESP">Outras Despesas</label>
                                                                                            <input type="number" step="0.0001" class="form-control" id="BP_VL_OUT_DESP" name="BP_VL_OUT_DESP" />
                                                                                            <!--                                                                                            <br>
                                                                                                                                                                                        <label for="BP_ALI_OUT_DESP">% Outras Despesas</label>
                                                                                                                                                                                        <input type="number" step="0.0001" class="form-control" id="BP_ALI_OUT_DESP" name="BP_ALI_OUT_DESP" readonly="readonly"/>-->
                                                                                        </div> 
                                                                                        <div class="col-md-2 col-sm-12 col-xs-12">
                                                                                            <br>
                                                                                            <label for="BP_VL_FRETE">Valor Frete</label>
                                                                                            <!--<input type="text" class="form-control" id="BP_VL_FRETE" name="BP_VL_FRETE" >-->
                                                                                            <input type="number" step="0.0001" class="form-control" id="BP_VL_FRETE" name="BP_VL_FRETE" />
                                                                                        </div>
                                                                                        <div class="col-md-1 col-sm-12 col-xs-12">
                                                                                            <br>
                                                                                            <label for="BP_VL_IPI">Valor IPI</label>
                                                                                            <input type="text" class="form-control" id="BP_VL_IPI" name="BP_VL_IPI" readonly="readonly">
                                                                                        </div>
                                                                                        <div class="col-md-1 col-sm-12 col-xs-12">
                                                                                            <br>
                                                                                            <label for="BP_VL_ST">Valor ST</label>
                                                                                            <input type="text" class="form-control" id="BP_VL_ST" name="BP_VL_ST" readonly="readonly">
                                                                                        </div>
                                                                                        <!--                                                                                        <div class="col-md-2 col-sm-12 col-xs-12">
                                                                                                                                                                                        <br>
                                                                                                                                                                                        <label for="BP_TOTAL_PEDIDO">Valor Total</label>
                                                                                                                                                                                        <input type="text" class="form-control" id="BP_TOTAL_PEDIDO" name="BP_TOTAL_PEDIDO" readonly="readonly">
                                                                                                                                                                                    </div>-->
                                                                                    </div>

                                                                                    <div class="pull-right">
                                                                                        <br>
                                                                                        <label for="BP_TOTAL_PEDIDO">Valor Total</label>
                                                                                        <input type="text" class="form-control" id="BP_TOTAL_PEDIDO" name="BP_TOTAL_PEDIDO" readonly="readonly">
                                                                                    </div>
                                                                                </div>   
                                                                            </div>
                                                                            <!--</div>-->  
                                                                        </div>
                                                                    </div> 
                                                                    <div class="row">
                                                                        <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                                                            <label for="BP_COD_TRANSP">Transportadora</label>
                                                                            <select class="form-control" id="BP_COD_TRANSP" name="BP_COD_TRANSP"></select>
                                                                        </div> 
                                                                        <!--                                                                     <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                                                                                                                                <label for="BP_TP_FRETE">Tipo de Frete</label>
                                                                                                                                                <select class="form-control" id="BP_TP_FRETE" name="BP_TP_FRETE"></select>
                                                                                                                                            </div> -->
                                                                        <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                                                            <label for="BP_TP_FRETE">Tipo de Frete</label>
                                                                            <select class="form-control" id="BP_TP_FRETE" name="BP_TP_FRETE">
                                                                                <option value="9">9 - Sem Ocorrência de Transporte view</option>
                                                                                <option value="0">0 - Contratação do Frete por conta do Remetente (CIF)</option>
                                                                                <option value="1">1 - Contratação do Frete por conta do Destinatário (FOB)</option>
                                                                                <option value="2">2 - Contratação do Frete por conta de Terceiros</option>
                                                                                <option value="3">3 - Transporte Próprio por conta do Remetente</option>
                                                                                <option value="4">4 - Transporte Próprio por conta do Destinatário</option>

                                                                            </select>                                                                        
                                                                        </div>
                                                                        <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                            <label for="BP_VOLUMES">Volumes</label>
                                                                            <input type="number" step="1" class="form-control" id="BP_VOLUMES" name="BP_VOLUMES">
                                                                        </div>
                                                                        <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                            <label for="BP_PESO_LIQUIDO">Peso Líquido</label>
                                                                            <input type="text" class="form-control" id="BP_PESO_LIQUIDO" name="BP_PESO_LIQUIDO" readonly="readonly">
                                                                        </div>
                                                                        <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                            <label for="BP_PESO_BRUTO">Peso Bruto</label>
                                                                            <input type="text" class="form-control" id="BP_PESO_BRUTO" name="BP_PESO_BRUTO" readonly="readonly">
                                                                        </div>                                                                        
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-6 col-sm-12 col-xs-12 form-group">
                                                                            <label for="BP_COD_COND_PGTO">Condição de Pagamento</label>
                                                                            <select class="form-control" id="BP_COD_COND_PGTO" name="BP_COD_COND_PGTO"></select>
                                                                        </div>       
                                                                        <div class="col-md-6 col-sm-12 col-xs-12 form-group">
                                                                            <label for="BP_COD_FORMA_PGTO">Forma de Pagamento</label>
                                                                            <select class="form-control" id="BP_COD_FORMA_PGTO" name="BP_COD_FORMA_PGTO"></select>
                                                                        </div>                                                                     
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-12 col-sm-12 col-xs-12 form-group">
                                                                            <label for="BP_PARCELAS">Parcelas</label>
                                                                            <textarea class="form-control" id="BP_PARCELAS" name="BP_PARCELAS" readonly="readonly"></textarea>    
                                                                            <!--<input class="form-control" id="BP_PARCELAS" name="BP_PARCELAS"  readonly="readonly"></input>-->                                                                        
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-12 col-sm-12 col-xs-12 form-group">
                                                                            <label for="BP_OBS">Observações para o pedido</label>
                                                                            <textarea class="form-control" id="BP_OBS" name="BP_OBS"></textarea>                                                                        
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-12 col-sm-12 col-xs-12 form-group">
                                                                            <label for="BP_OBS_NF">Informações para a nota fiscal</label>
                                                                            <textarea class="form-control" id="BP_OBS_NF" name="BP_OBS_NF"></textarea>                                                                        
                                                                        </div>
                                                                    </div>                                                                
                                                                    <div class="row">
                                                                        <div class="col-md-4 col-sm-12 col-xs-12 form-group">
                                                                            <label for="BP_USU_ULT_ALT">Criado por</label>
                                                                            <input type="text" class="form-control" id="BP_USU_ULT_ALT" name="BP_USU_ULT_ALT" readonly="readonly">
                                                                        </div>                                                                     
                                                                        <div class="col-md-4 col-sm-12 col-xs-12 form-group">
                                                                            <label for="BP_STATUS">Status</label>
                                                                            <select class="form-control" id="BP_STATUS" name="BP_STATUS">
                                                                                <option value="00">Em aberto</option>
                                                                                <option value="01">Finalizado</option>
                                                                                <option value="02">Processado</option>
                                                                            </select>                                                                        
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-4 col-sm-12 col-xs-12">
                                                                            <label for="BP_PED_CLI">Número do Pedido do Cliente</label>
                                                                            <input type="text" class="form-control" id="BP_PED_CLI" name="BP_PED_CLI" maxlength="25" >
                                                                        </div>                                                                
                                                                    </div>
                                                                    <input type="hidden" class="form-control" id="BP_STATUS_MOTIVO" name="BP_STATUS_MOTIVO" />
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
                                                </form>
                                            </div> 
                                        <?php } else if ($action == "show_ui_fi") { ?>
                                            <div class="x_title">
                                                <h2>Pedidos Finalizados</h2>                                       
                                                <div class="clearfix"></div>
                                            </div>
                                            <div class="fixed-table-toolbar">
                                                <table id="table" class="table table-striped" data-search="true" data-show-refresh="true" data-pagination="true" data-page-size="50" data-page-list="[50, 100, 150, 200, ALL]">
                                                    <thead>
                                                    <button class="btn btn-primary" type="button" id="view" aria-label="view" title="Visualizar">
                                                        <i class="fa fa-credit-card"></i>
                                                    </button> 
                                                    <button class="btn btn-primary" type="button" id="print" aria-label="print" title="Imprimir">
                                                        <i class="fa fa-print"></i>
                                                        <span>Imprimir pedido</span>
                                                    </button> 
                                                    <tr>
                                                        <th data-sortable="true" data-field="BP_CODIGO" data-align="left" data-width="50">Código</th>
                                                        <th data-sortable="true" data-field="BP_NUM_PED" data-align="left" data-width="50">Número</th>
                                                        <th data-sortable="true" data-field="BP_DT_EMISSAO" data-align="left" data-width="50" data-formatter="dateFormatter">Emissão</th>
                                                        <th data-sortable="true" data-field="BP_TIPO_CAD" data-align="left" data-width="50" data-formatter="tipoFormatter">Tipo</th>
                                                        <th data-sortable="true" data-field="CLIENTE" data-align="left">Cliente</th>
                                                        <th data-sortable="true" data-field="EMAIL" data-align="left" width="50">Email</th>
                                                        <th data-sortable="true" data-field="VENDEDOR" data-align="left">Vendedor</th>
                                                        <th data-sortable="true" data-field="BP_TOTAL_PEDIDO" data-align="right" data-width="50" data-formatter="numberFormatter">Preço Total</th>
                                                        <th data-sortable="true" data-field="BP_USU_ULT_ALT" data-align="left">Criado por</th>
                                                        <th data-sortable="true" data-field="BP_STATUS" data-align="left" data-width="150" data-formatter="statusFormatter">Status</th>
                                                        <th data-sortable="true" data-field="BP_STATUS_DATA" data-align="left" data-width="50" data-formatter="dateFormatter">Data Status</th>
                                                        <th data-sortable="true" data-field="BP_STATUS_MOTIVO" data-align="left">Situação</th>
                                                    </tr>
                                                    </thead>
                                                </table>
                                            </div>
                                        <?php } else if ($action == "view_fi") { ?>
                                            <div class="" role="tabpanel" data-example-id="togglable-tabs">
                                                <form id="form1" enctype="multipart/form-data">    
                                                    <ul id="myTab" class="nav nav-tabs bar_tabs" role="tablist">
                                                        <li role="presentation" class="active"><a href="#tab_content1" id="home-tab" role="tab" data-toggle="tab" aria-expanded="true">Geral</a></li>
                                                        <!--<li role="presentation" class=""><a href="#tab_content2" role="tab" id="profile-tab" data-toggle="tab" aria-expanded="false">Outros</a></li>-->
                                                    </ul>
                                                    <div id="myTabContent" class="tab-content">
                                                        <div role="tabpanel" class="tab-pane fade active in" id="tab_content1" aria-labelledby="home-tab">
                                                            <fieldset id="panel1">
                                                                <input type="hidden" class="form-control" id="BP_FILIAL" name="BP_FILIAL" readonly="readonly" />
                                                                <div class="row">
                                                                    <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                                                        <label for="BP_CODIGO">Código</label>
                                                                        <input type="text" class="form-control" id="BP_CODIGO" name="BP_CODIGO" readonly="readonly" />
                                                                    </div> 
                                                                    <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                                                        <label for="BP_NUM_PED">Número</label>
                                                                        <input type="text" class="form-control" id="BP_NUM_PED" name="BP_NUM_PED" readonly="readonly" />
                                                                    </div>
                                                                    <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                                                        <label for="BP_TIPO_CAD">Tipo</label>
                                                                        <select class="form-control" id="BP_TIPO_CAD" name="BP_TIPO_CAD">
                                                                            <option value="O">Orçamento</option>
                                                                            <option value="P">Pedido</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                                                        <label for="BP_DT_EMISSAO">Data de Emissão</label>
                                                                        <input type="date" class="form-control" id="BP_DT_EMISSAO" name="BP_DT_EMISSAO" />
                                                                    </div>  
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-6 col-sm-12 col-xs-12 form-group">
                                                                        <label for="BP_COD_CLI_FOR">Cliente</label>
                                                                        <input type="text" class="form-control" id="BP_COD_CLI_FOR" name="BP_COD_CLI_FOR" />
                                                                    </div> 
                                                                    <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                                                        <label for="BP_TABELA_PRECO">Tabela de Preço</label>
                                                                        <select class="form-control" id="BP_TABELA_PRECO" name="BP_TABELA_PRECO"></select>
                                                                    </div>                                                                     
                                                                    <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                                                        <label for="BP_COD_COMP_VEND">Vendedor</label>
                                                                        <select class="form-control" id="BP_COD_COMP_VEND" name="BP_COD_COMP_VEND"></select>
                                                                    </div>                                                                      
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-12 col-sm-12 col-xs-12">
                                                                        <div class="panel panel-default">
                                                                            <div class="panel-heading">Itens do Pedido</div>
                                                                            <div class="panel-body">
                                                                                <div class="fixed-table-toolbar">
                                                                                    <div class="columns btn-group columns-left pull-left">
                                                                                        <button class="btn btn-primary" type="button" id="add-item" aria-label="add" title="Add">
                                                                                            <i class="glyphicon glyphicon-plus"></i>
                                                                                            <span>Adicionar novo item</span>
                                                                                        </button>  
                                                                                    </div>  
                                                                                    <br><br>
                                                                                    <table id="table-item" class="table table-striped" >
                                                                                        <thead>
                                                                                            <tr>
                                                                                                <th data-sortable="true" data-field="BQ_COD_PRODUTO_DESC" data-align="left">Produto</th>
                                                                                                <th data-sortable="true" data-field="BQ_OBS" data-align="left">Observações</th>
                                                                                                <th data-sortable="true" data-field="BQ_QTD_TOTAL" data-align="right" data-width="50" data-formatter="qtdFormatter">Qtd.</th>
                                                                                                <th data-sortable="true" data-field="BQ_PRC_UNIT" data-align="right" data-width="50"  data-formatter="numberFormatter">Preço Unit.</th>
                                                                                                <th data-sortable="true" data-field="BQ_VL_IPI" data-align="right" data-width="50" data-formatter="numberFormatter">Vl IPI</th><!-- comment -->
                                                                                                <th data-sortable="true" data-field="BQ_VL_ST" data-align="right" data-width="50" data-formatter="numberFormatter">Vl ST</th>
                                                                                                <th data-sortable="true" data-field="BQ_PRC_TOTAL" data-align="right" data-width="50" data-formatter="numberFormatter">Preço Total</th>
                                                                                                <th data-sortable="true" data-field="BQ_PESO_LIQUIDO" data-align="right" data-width="50" data-formatter="numberFormatter">Peso Liq.</th>
                                                                                                <th data-field="action" data-formatter="actionFormatter" data-events="actionEvents" data-width="50"></th>
                                                                                            </tr>
                                                                                        </thead>
                                                                                    </table>
                                                                                    <div class="pull-right">
                                                                                        <br>
                                                                                        <label for="BP_TOTAL_PEDIDO">Valor Total</label>
                                                                                        <input type="text" class="form-control" id="BP_TOTAL_PEDIDO" name="BP_TOTAL_PEDIDO" readonly="readonly">
                                                                                    </div>
                                                                                </div>   
                                                                            </div>
                                                                        </div>  
                                                                    </div>
                                                                </div> 
                                                                <div class="row">
                                                                    <div class="col-md-6 col-sm-12 col-xs-12 form-group">
                                                                        <label for="BP_COD_TRANSP">Transportadora</label>
                                                                        <select class="form-control" id="BP_COD_TRANSP" name="BP_COD_TRANSP"></select>
                                                                    </div>                                                                     
                                                                    <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                        <label for="BP_VOLUMES">Volumes</label>
                                                                        <input type="number" step="1" class="form-control" id="BP_VOLUMES" name="BP_VOLUMES">
                                                                    </div>
                                                                    <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                        <label for="BP_PESO_LIQUIDO">Peso Líquido</label>
                                                                        <input type="text" class="form-control" id="BP_PESO_LIQUIDO" name="BP_PESO_LIQUIDO" readonly="readonly">
                                                                    </div>
                                                                    <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                                                        <label for="BP_PESO_BRUTO">Peso Bruto</label>
                                                                        <input type="text" class="form-control" id="BP_PESO_BRUTO" name="BP_PESO_BRUTO" readonly="readonly">
                                                                    </div>                                                                        
                                                                </div>                                                                <div class="row">
                                                                    <div class="col-md-6 col-sm-12 col-xs-12 form-group">
                                                                        <label for="BP_COD_COND_PGTO">Condição de Pagamento</label>
                                                                        <select class="form-control" id="BP_COD_COND_PGTO" name="BP_COD_COND_PGTO"></select>
                                                                    </div>       
                                                                    <div class="col-md-6 col-sm-12 col-xs-12 form-group">
                                                                        <label for="BP_COD_FORMA_PGTO">Forma de Pagamento</label>
                                                                        <select class="form-control" id="BP_COD_FORMA_PGTO" name="BP_COD_FORMA_PGTO"></select>
                                                                    </div>                                                                     
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-12 col-sm-12 col-xs-12 form-group">
                                                                        <label for="BP_OBS">Observações para o pedido</label>
                                                                        <textarea class="form-control" id="BP_OBS" name="BP_OBS"></textarea>                                                                        
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-12 col-sm-12 col-xs-12 form-group">
                                                                        <label for="BP_OBS_NF">Informações para a nota fiscal</label>
                                                                        <textarea class="form-control" id="BP_OBS_NF" name="BP_OBS_NF"></textarea>                                                                        
                                                                    </div>
                                                                </div>                                                                
                                                                <div class="row">
                                                                    <div class="col-md-4 col-sm-12 col-xs-12 form-group">
                                                                        <label for="BP_USU_ULT_ALT">Criado por</label>
                                                                        <input type="text" class="form-control" id="BP_USU_ULT_ALT" name="BP_USU_ULT_ALT" readonly="readonly">
                                                                    </div>                                                                     
                                                                    <div class="col-md-4 col-sm-12 col-xs-12 form-group">
                                                                        <label for="BP_STATUS">Status</label>
                                                                        <select class="form-control" id="BP_STATUS" name="BP_STATUS">
                                                                            <option value="00">Em aberto</option>
                                                                            <option value="01">Finalizado</option>
                                                                            <option value="02">Processado</option>
                                                                        </select>                                                                        
                                                                    </div>
                                                                </div>
                                                                <input type="hidden" class="form-control" id="BP_STATUS_MOTIVO" name="BP_STATUS_MOTIVO" />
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
                                                </form>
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
                <?php include_once '_footer.php'; ?>
                <!-- /footer content -->
            </div>
        </div>

        <div class="modal fade" id="popup-item" data-backdrop="static" data-keyboard="false">
            <form id="form2" method="post">
                <div class="modal-dialog ui-front modal-dialog-center">
                    <div class="modal-content">
                        <!-- Modal Header -->
                        <div class="modal-header">
                            <h4 class="modal-title" id="myModalLabel">Item</h4>
                        </div>
                        <!-- Modal Body -->
                        <div class="modal-body">
                            <input type="hidden" name="action" id="action">
                            <input type="hidden" name="index" id="index">
                            <input type="hidden" name="BQ_PESO_LIQUIDO" id="BQ_PESO_LIQUIDO">
                            <input type="hidden" name="BQ_PESO_BRUTO" id="BQ_PESO_BRUTO">
<!--                            <input type="hidden" name="BQ_VL_IPI" id="BQ_VL_IPI">
                            <input type="hidden" name="BQ_VL_ST" id="BQ_VL_ST">-->
                            <input type="hidden" name="BQ_PERC_IPI" id="BQ_PERC_IPI">
                            <input type="hidden" name="BQ_PERC_ST" id="BQ_PERC_ST">
                            <div class="row">
                                <div class="col-md-12 col-sm-12 col-xs-12 form-group">
                                    <label for="BQ_COD_PRODUTO">Produto</label>
                                    <input type="text" class="form-control" id="BQ_COD_PRODUTO" name="BQ_COD_PRODUTO" required="required"/>
                                    <span id="search" class="glyphicon glyphicon-search btn"></span>
                                </div>  
                            </div>
                            <div class="row">
                                <div class="col-md-4 col-sm-12 col-xs-12 form-group">
                                    <label for="BQ_QTD_TOTAL">Quantidade</label>
                                    <!--<input type="text" step="1" class="form-control" id="BQ_QTD_TOTAL" name="BQ_QTD_TOTAL" value="1" data-role="spinbox" min="0" max="100" data-options="{type:horizontal}"/>-->
                                    <div class="input-group number-spinner">
                                        <span class="input-group-btn">
                                            <button type="button" class="btn btn-default" data-dir="dwn"><span class="glyphicon glyphicon-minus"></span></button>
                                        </span>
                                        <input type="text" class="form-control text-center" id="BQ_QTD_TOTAL" name="BQ_QTD_TOTAL" value="1" >
                                        <span class="input-group-btn">
                                            <button type="button" class="btn btn-default" data-dir="up"><span class="glyphicon glyphicon-plus"></span></button>
                                        </span>
                                    </div>
                                </div>  
                                <div class="col-md-4 col-sm-12 col-xs-12 form-group">
                                    <label for="BQ_PRC_UNIT">Preço Unit.</label>
                                    <input type="text" class="form-control" id="BQ_PRC_UNIT" name="BQ_PRC_UNIT" value="0,00" readonly="readonly" />
                                </div>  
                                <div class="col-md-4 col-sm-12 col-xs-12 form-group">
                                    <label for="BQ_VL_IPI">Vl IPI</label>
                                    <input type="text" class="form-control" id="BQ_VL_IPI" name="BQ_VL_IPI" value="0,00" readonly="readonly" />
                                </div>  
                                <div class="col-md-4 col-sm-12 col-xs-12 form-group">
                                    <label for="BQ_VL_ST">Vl ST</label>
                                    <input type="text" class="form-control" id="BQ_VL_ST" name="BQ_VL_ST" value="0,00" readonly="readonly" />
                                </div>


                                <div class="col-md-4 col-sm-12 col-xs-12 form-group">
                                    <label for="BQ_PRC_TOTAL">Preço Total</label>
                                    <input type="text" class="form-control" id="BQ_PRC_TOTAL" name="BQ_PRC_TOTAL" value="0,00" readonly="readonly" />
                                </div>                                
                            </div> 
                            <div class="row">
                                <div class="col-md-12 col-sm-12 col-xs-12 form-group">
                                    <label for="BQ_OBS">Observações</label>
                                    <textarea rows="5" class="form-control" id="BQ_OBS" name="BQ_OBS" ></textarea>
                                </div>
                            </div>      
                        </div>
                        <!-- Modal Footer -->
                        <div class="modal-footer">
                            <input type="submit" name="popup-item-submit" id="popup-item-submit" value="  OK  " class="form-submit btn btn-primary"> 
                            <input type="button" name="popup-item-cancel" id="popup-item-cancel" value="Cancelar" class="form-submit btn btn-default" data-dismiss="modal">     
                        </div>   
                    </div>
                </div>
            </form>  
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

        <script type="text/javascript" src="<?php echo($_SESSION["ROOT_PATH"]); ?>/js/pedido.js"></script>           
    </body>
</html>
