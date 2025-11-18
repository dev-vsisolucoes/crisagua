<?php 
    session_start(); 
    
    if($_SESSION["GERAN_BD_SERVIDOR"] == null) {
        header("location: ../index.php");
    }
    
    $action = $_REQUEST['action'];
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <?php include_once '_header.php'; ?> 

        <?php include_once '_css.php'; ?> 

        <link rel="stylesheet" type="text/css" href="<?php echo($_SESSION["ROOT_PATH"]); ?>/css/pedido-view.css">        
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
                                                        <h3>Form Wizards</h3>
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
                                        <h2>Pedidos <small></small></h2>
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
                                        <div class="x_panel">
                                            <div class="x_title">
                                                <h2>Utilize essa rotina para criar um novo pedido</h2>
                                                <div class="clearfix"></div>
                                            </div>
                                            <div class="x_content">

                                                <fieldset id="fieldset1" style="display: block">
                                                    <div class="row">
                                                        <div class="col-md-12 col-sm-12 col-xs-12 form-group">
                                                            <label for="SYSAH_DESCRICAO">Informe o cliente e clique em proximo</label>
                                                            <input type="text" class="form-control" id="SYSAH_DESCRICAO" name="SYSAH_DESCRICAO" />
                                                        </div>                                                                    
                                                    </div>                                                
                                                </fieldset>

                                                <fieldset id="fieldset2" style="display: none">
                                                    <div class="row">
                                                        <div class="col-md-12 col-sm-12 col-xs-12 form-group">
                                                            <label for="SYSAH_DESCRICAO">Informe se é pedido ou orçamento</label>
                                                            <select type="text" class="form-control" id="SYSAH_DESCRICAO" name="SYSAH_DESCRICAO">
                                                                <option>Orçamento</option>
                                                                <option>Pedido</option>
                                                            </select>
                                                        </div>                                                                    
                                                    </div>
                                                </fieldset>
                                                
                                                <fieldset id="fieldset3" style="display: none">
                                                    <div class="row">
                                                        <div class="col-md-12 col-sm-12 col-xs-12 form-group">
                                                            <label for="SYSAH_DESCRICAO">Escolha a familia de produto que deseja</label>
                                                            <select type="text" class="form-control" id="SYSAH_DESCRICAO" name="SYSAH_DESCRICAO">
                                                                <option>Limpeza pesada</option>
                                                                <option>Líquidos</option>
                                                                <option>Pó químico</option>
                                                                <option>Reagentes</option>
                                                                <option>Cloros</option>
                                                                <option>Acessórios</option>
                                                            </select>
                                                        </div>                                                                    
                                                    </div>
                                                </fieldset>                                                
                                                
                                            </div>
                                            <div class="x_footer">
                                                <hr>
                                                <div class="pull-right">
                                                    <input type="button" name="previous" id="previous" value="<" class="form-submit btn btn-primary" disabled="disabled"> 
                                                    <input type="button" name="next" id="next" value=">" class="form-submit btn btn-primary"> 
                                                    <input type="button" name="finish" id="finish" value="Finalizar" class="form-submit btn btn-success" disabled="disabled"> 
                                                    <!--<input type="button" name="cancel-step" id="cancel-step" value="Cancelar" class="form-submit btn btn-default">-->
                                                </div>
                                            </div>
                                        </div>                                          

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

        <?php include_once "_dialogs.php"; ?>

        <?php include_once '_script.php'; ?> 

        <script type="text/javascript" src="<?php echo($_SESSION["ROOT_PATH"]); ?>/js/pedido-view.js"></script>
    </body>
</html>