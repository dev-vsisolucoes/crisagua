<?php session_start(); ?>
<?php $action = $_REQUEST['action'];?>

<!DOCTYPE html>
<html lang="en">
    <head>
        
        <?php include_once '_header.php'; ?> 
        
        <?php include_once '_css.php'; ?> 
        
        <link rel="stylesheet" type="text/css" href="<?php echo($_SESSION["ROOT_PATH"]); ?>/css/contrato-view.css">        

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
                                <h3>Contratos</h3>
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
                                                        <span>Criar novo contrato</span>
                                                    </button>
<!--                                                    <button class="btn btn-primary" type="button" id="edit" aria-label="edit" title="Alterar">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>       -->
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
                                                            <th data-sortable="true" data-field="CTRAF_NUMERO" data-align="left" data-width="50">Número</th>
                                                            <th data-sortable="true" data-field="CTRAF_CLIENTE" data-align="left">Cliente</th>
                                                            <th data-sortable="true" data-field="CTRAF_VIGENCIA_DT_INICIO" data-align="left" data-width="50" data-formatter="dateFormatter">Inicio da Vigência</th>
                                                            <th data-sortable="true" data-field="CTRAF_VIGENCIA_DT_FIM" data-align="left" data-width="50" data-formatter="dateFormatter">Fim da Vigência</th>
                                                            <th data-sortable="true" data-field="CTRAF_PERIODICIDADE" data-align="left" data-width="50" data-formatter="periodicidadeFormatter">Periodicidade</th>
                                                            <th data-sortable="true" data-field="CTRAF_STATUS" data-align="left" data-width="50" data-formatter="statusFormatter">Status</th>
                                                            <!--<th data-field="action" data-formatter="actionFormatter" data-events="actionEvents" data-width="150"></th>-->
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
                                                                            <div class='col-sm-2'>
                                                                                <div class='form-group'>
                                                                                    <label for="CTRAF_NUMERO">Número</label>
                                                                                    <input type="text" class="form-control" id="CTRAF_NUMERO" name="CTRAF_NUMERO" />
                                                                                </div>
                                                                            </div>
                                                                            <div class='col-sm-10'>
                                                                                <div class='form-group'>
                                                                                    <label for="CTRAF_CLIENTE">Cliente</label>
                                                                                    <input type="text" class="form-control" id="CTRAF_CLIENTE" name="CTRAF_CLIENTE" />
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class='col-sm-3'>
                                                                                <div class='form-group'>
                                                                                    <label for="CTRAF_VIGENCIA_DT_INICIO">Inicio da Vigência</label>
                                                                                    <input type="date" class="form-control" id="CTRAF_VIGENCIA_DT_INICIO" name="CTRAF_VIGENCIA_DT_INICIO" />
                                                                                </div>
                                                                            </div>
                                                                            <div class='col-sm-3'>
                                                                                <div class='form-group'>
                                                                                    <label for="CTRAF_VIGENCIA_DT_FIM">Fim da Vigência</label>
                                                                                    <input type="date" class="form-control" id="CTRAF_VIGENCIA_DT_FIM" name="CTRAF_VIGENCIA_DT_FIM" />
                                                                                </div>
                                                                            </div>           
                                                                            <div class='col-sm-3'>
                                                                                <div class='form-group'>
                                                                                    <label for="CTRAF_PERIODICIDADE">Periodicidade</label>
                                                                                    <select class="form-control" id="CTRAF_PERIODICIDADE" name="CTRAF_PERIODICIDADE">
                                                                                        <option value="AN">Anual</option>
                                                                                        <option value="ME" selected="selected">Mensal</option> 
                                                                                        <option value="QU">Quinzenal</option>
                                                                                        <option value="SE">Semanal</option>
                                                                                    </select>                                                                                     
                                                                                </div>
                                                                            </div> 
                                                                            <div class='col-sm-3'>
                                                                                <div class='form-group'>
                                                                                    <label for="CTRAF_STATUS">Status</label>
                                                                                    <select class="form-control" id="CTRAF_STATUS" name="CTRAF_STATUS">
                                                                                        <option value="VI">Vigente</option> 
                                                                                        <option value="EN">Encerrado</option>
                                                                                        <option value="CA">Cancelado</option>
                                                                                    </select>                                                                                     
                                                                                </div>
                                                                            </div>                                                                             
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class='col-sm-12'>
                                                                                <div class="panel panel-default">
                                                                                    <div class="panel-heading">Equipamentos</div>
                                                                                    <div class="panel-body">
                                                                                        <div class="fixed-table-toolbar">
                                                                                            <div class="columns btn-group columns-left pull-left">
                                                                                                <button class="btn btn-primary" type="button" id="add-item" aria-label="add" title="Add">
                                                                                                    <i class="glyphicon glyphicon-plus"></i>
                                                                                                    <span>Adicionar novo equipamento</span>
                                                                                                </button>  
                                                                                            </div>            

                                                                                            <table id="table-item" class="table table-striped">
                                                                                                <thead>
                                                                                                    <tr>
                                                                                                        <th data-sortable="true" data-field="CTRAG_PRODUTO_ID" data-align="left">Equipamento</th>
                                                                                                        <th data-sortable="true" data-field="CTRAG_NUM_COPIAS" data-align="right" data-width="50" >Copias</th>
                                                                                                        <th data-sortable="true" data-field="CTRAG_VALOR_UNIT" data-align="right" data-width="50" data-formatter="numberFormatter">Valor Unit.</th>
                                                                                                        <th data-sortable="true" data-field="CTRAG_VALOR_TOTAL" data-align="right" data-width="50" data-formatter="numberFormatter">Valor Total</th>
                                                                                                        <!--<th data-field="action" data-formatter="actionFormatter" data-events="actionEvents" data-width="150"></th>-->
                                                                                                    </tr>
                                                                                                </thead>
                                                                                            </table>  
                                                                                        </div>        

                                                                                    </div>
                                                                                </div>  
                                                                            </div>
                                                                        </div>                                                                         
                                                                    </div>                
                                                                </div>
                                                                <div role="tabpanel" class="tab-pane fade" id="tab_content2" aria-labelledby="profile-tab">
                                                                    <div id="panel2">
                                                                        <div class="row">
                                                                            <div class='col-sm-2'>
                                                                                <div class='form-group'>
                                                                                    <label for="CTRAF_ID">ID</label>
                                                                                    <input type="text" class="form-control" id="CTRAF_ID" name="CTRAF_ID" value="0" readonly="readonly" />
                                                                                </div>
                                                                            </div>                                                                            
                                                                            <div class='col-sm-2'>
                                                                                <div class='form-group'>
                                                                                    <label for="FILIAL">Filial</label>
                                                                                    <input type="text" class="form-control" id="FILIAL" name="FILIAL" value="0" readonly="readonly" />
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
                                        
                                            <div class="modal fade" id="contrato-item-popup" data-backdrop="static" data-keyboard="false">
                                                <div class="modal-dialog ui-front modal-dialog-center">
                                                    <form id="form2" method="post">
                                                        <div class="modal-content">
                                                            <!-- Modal Header -->
                                                            <div class="modal-header">
                                                                <h4 class="modal-title" id="myModalLabel">Novo Equipamento</h4>
                                                            </div>

                                                            <!-- Modal Body -->
                                                            <div class="modal-body">
                                                                
                                                                <input type="hidden" name="action" id="action" class="form-control">
                                                                <input type="hidden" name="index" id="index" class="form-control">
                                                                
                                                                <div class="row">
                                                                    <div class='col-sm-12'>
                                                                        <div class='form-group'>
                                                                            <label for="CTRAG_PRODUTO_ID">Equipamento</label>
                                                                            <input type="text" class="form-control" id="CTRAG_PRODUTO_ID" name="CTRAG_PRODUTO_ID" />
                                                                        </div>
                                                                    </div>  
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-sm-4">
                                                                        <div class='form-group'>
                                                                            <label for="CTRAG_NUM_COPIAS">Nº Copias</label>
                                                                            <input type="number" step="any" class="form-control" id="CTRAG_NUM_COPIAS" name="CTRAG_NUM_COPIAS" value="0"/>                                                    
                                                                        </div> 
                                                                    </div>
                                                                    <div class="col-sm-4">
                                                                        <div class='form-group'>
                                                                            <label for="CTRAG_VALOR_UNIT">Valor Unitário</label>
                                                                            <input type="number" step="any" class="form-control" id="CTRAG_VALOR_UNIT" name="CTRAG_VALOR_UNIT" value="0.00"/>                                                    
                                                                        </div> 
                                                                    </div>
                                                                    <div class="col-sm-4">
                                                                        <div class='form-group'>
                                                                            <label for="CTRAG_VALOR_TOTAL">Valor Total</label>
                                                                            <input type="text" class="form-control" id="CTRAG_VALOR_TOTAL" name="CTRAG_VALOR_TOTAL" readonly="readonly" value="0,00"/>                                                    
                                                                        </div> 
                                                                    </div>
                                                                </div>                                 
                                                            </div>

                                                            <!-- Modal Footer -->
                                                            <div class="modal-footer">
                                                                <input type="submit" name="contrato-item-popup-submit" id="contrato-item-popup-submit" value="  OK  " class="form-submit btn btn-primary"> 
                                                                <input type="button" name="contrato-item-popup-cancel" id="contrato-item-popup-cancel" value="Cancelar" class="form-submit btn btn-default" data-dismiss="modal">     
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

        <script type="text/javascript" src="<?php echo($_SESSION["ROOT_PATH"]); ?>/js/contrato-view.js"></script>           
    </body>
</html>
