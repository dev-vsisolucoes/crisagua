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

        <link rel="stylesheet" type="text/css" href="../css/main.css">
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

                    <?php if ($action == 'show_ui') { ?>

                        <?php
//                        $produtoBOList = ManagerBO::getList(ProdutoBO::class, null);
//
//                        $col = 0;
//                        foreach ($produtoBOList as $produtoBO) {
//
//                            if ($col == 0) {
//                                echo('                    <div class="row">');
//                            }
//
//                            echo('                        <div class="col-sm-3">');
//                            echo('                            <article class="col-item">');
//                            echo('                                <div class="photo">');
//                            echo('                                    <a href="#"> <img src="' . $produtoBO["ESAO_IMAGEM_URL"] . '" class="img-responsive" alt="Product Image" /> </a>');
//                            echo('                                </div>');
//                            echo('                                <div class="info">');
//                            echo('                                    <div class="row">');
//                            echo('                                        <div>');
//                            //echo('                                            <h1>Samsung Galaxy S4 I337 16GB 4G LTE Unlocked GSM Android Cell Phone</h1>');
//                            echo('                                            <h1>' . $produtoBO["ESAO_DESCRICAO"] . '</h1>');
//                            echo('                                            <p class="details">');
//                            echo('                                                ' . $produtoBO["ESAO_DET_PRO"] . '');
//                            echo('                                            </p>');
//                            echo('                                            <span class="price-tax pull-right">R$ ' . NumberUtilities::format($produtoBO["ESAO_CUSTO_LIQ"], 2) . '</span><p></p>');
//                            echo('                                        </div>');
//                            echo('                                    </div>');
//                            echo('                                    <br>');
//                            echo('                                    <p class="pull-right">');
//                            echo('                                        <a href="main-view.php?action=show_det&id=' . $produtoBO["ESAO_ID"] . '" class="btn btn-success"> Detalhes</a>');
//                            echo('                                    </p>');
//                            echo('                                    <br><br>');
//                            echo('                                    <div class="separator clear-left">');
//                            echo('                                    </div>');
//                            echo('                                    <div class="clearfix"></div>');
//                            echo('                                </div>');
//                            echo('                            </article>');
//                            echo('                        </div>');
//
//                            $col++;
//
//                            if ($col > 3) {
//                                echo('                    </div>');
//
//                                $col = 0;
//                            }
//                        }
                        ?>

                    <?php } else if ($action == 'show_det') { ?>

                        <?php 
                            
//                            $produtoBO = ManagerBO::findByExpression(ProdutoBO::class, "ESAO_ID='" . $_REQUEST["id"] . "'"); 
                            
                        ?>
                    
                        <div class="row">
                            <div class="col-sm-12 col-xs-12 col-lg-3">
                                <img style="max-width:100%;" src="<?php echo($produtoBO->ESAO_IMAGEM_URL)?>" />
                            </div>
                            <div class="col-sm-12 col-xs-12 col-lg-3" style="border:0px solid gray">
                                <h3><?php //echo($produtoBO->ESAO_DESCRICAO)?></h3>    
                                <!--<h5 style="color:#337ab7">vendido por <a href="#">Samsung</a> · <small style="color:#337ab7">(5054 ventas)</small></h5>-->

                                <!-- Precios -->
                                <h6 class="title-price"><small>PREÇO</small></h6>
                                <h3 style="margin-top:0px;">R$ <?php //echo(NumberUtilities::format($produtoBO->ESAO_CUSTO_LIQ, 2))?></h3>

<!--                                 Detalles especificos del producto 
                                <div class="section">
                                    <h6 class="title-attr" style="margin-top:15px;" ><small>COLOR</small></h6>                    
                                    <div>
                                        <div class="attr" style="width:25px;background:#5a5a5a;"></div>
                                        <div class="attr" style="width:25px;background:white;"></div>
                                    </div>
                                </div>
                                <div class="section" style="padding-bottom:5px;">
                                    <h6 class="title-attr"><small>CAPACIDAD</small></h6>                    
                                    <div>
                                        <div class="attr2">16 GB</div>
                                        <div class="attr2">32 GB</div>
                                    </div>
                                </div>   
                                <div class="section" style="padding-bottom:20px;">
                                    <h6 class="title-attr"><small>CANTIDAD</small></h6>                    
                                    <div>
                                        <div class="btn-minus"><span class="glyphicon glyphicon-minus"></span></div>
                                        <input value="1" />
                                        <div class="btn-plus"><span class="glyphicon glyphicon-plus"></span></div>
                                    </div>
                                </div>                -->

                                <!-- Botones de compra -->
                                <div class="section" style="padding-bottom:20px;">
                                    <!--<button class="btn btn-success"><span style="margin-right:20px" class="glyphicon glyphicon-shopping-cart" aria-hidden="true"></span> Agregar al carro</button>-->
                                    <h6><a href="#" class="btn btn-success disabled"><span class="glyphicon glyphicon-shopping-cart" style="cursor:pointer;"></span> Adicionar ao carrinho</a></h6>
                                </div>                                        
                            </div>                              
                        </div>
                        <div class="row">
                            <div class="col-sm-12 col-xs-12 col-lg-12">
<!--                                <ul class="menu-items">
                                    <li class="active">Detalhes do produto</li>
                                    <li>Garantía</li>
                                    <li>Vendedor</li>
                                    <li>Envío</li>
                                </ul>-->
                                <h3>Detalhes do produto</h3>
                                <div style="width:100%;border-top:1px solid silver">
                                    <p style="padding:15px;">
                                        <small><?php echo($produtoBO->ESAO_DET_PRO)?></small>
                                    </p>
<!--                                    <small>
                                        <ul>
                                            <li>Super AMOLED capacitive touchscreen display with 16M colors</li>
                                            <li>Available on GSM, AT&T, T-Mobile and other carriers</li>
                                            <li>Compatible with GSM 850 / 900 / 1800; HSDPA 850 / 1900 / 2100 LTE; 700 MHz Class 17 / 1700 / 2100 networks</li>
                                            <li>MicroUSB and USB connectivity</li>
                                            <li>Interfaces with Wi-Fi 802.11 a/b/g/n/ac, dual band and Bluetooth</li>
                                            <li>Wi-Fi hotspot to keep other devices online when a connection is not available</li>
                                            <li>SMS, MMS, email, Push Mail, IM and RSS messaging</li>
                                            <li>Front-facing camera features autofocus, an LED flash, dual video call capability and a sharp 4128 x 3096 pixel picture</li>
                                            <li>Features 16 GB memory and 2 GB RAM</li>
                                            <li>Upgradeable Jelly Bean v4.2.2 to Jelly Bean v4.3 Android OS</li>
                                            <li>17 hours of talk time, 350 hours standby time on one charge</li>
                                            <li>Available in white or black</li>
                                            <li>Model I337</li>
                                            <li>Package includes phone, charger, battery and user manual</li>
                                            <li>Phone is 5.38 inches high x 2.75 inches wide x 0.13 inches deep and weighs a mere 4.59 oz </li>
                                        </ul>  
                                    </small>-->
                                </div>
                            </div>		
                        </div>                    

                    <?php } ?>





                    <!--                     top tiles 
                                        <div class="row tile_count">
                                            <div class="col-md-2 col-sm-4 col-xs-6 tile_stats_count">
                                                <span class="count_top"><i class="fa fa-user"></i> Total Users</span>
                                                <div class="count">2500</div>
                                                <span class="count_bottom"><i class="green">4% </i> From last Week</span>
                                            </div>
                                            <div class="col-md-2 col-sm-4 col-xs-6 tile_stats_count">
                                                <span class="count_top"><i class="fa fa-clock-o"></i> Average Time</span>
                                                <div class="count">123.50</div>
                                                <span class="count_bottom"><i class="green"><i class="fa fa-sort-asc"></i>3% </i> From last Week</span>
                                            </div>
                                            <div class="col-md-2 col-sm-4 col-xs-6 tile_stats_count">
                                                <span class="count_top"><i class="fa fa-user"></i> Total Males</span>
                                                <div class="count green">2,500</div>
                                                <span class="count_bottom"><i class="green"><i class="fa fa-sort-asc"></i>34% </i> From last Week</span>
                                            </div>
                                            <div class="col-md-2 col-sm-4 col-xs-6 tile_stats_count">
                                                <span class="count_top"><i class="fa fa-user"></i> Total Females</span>
                                                <div class="count">4,567</div>
                                                <span class="count_bottom"><i class="red"><i class="fa fa-sort-desc"></i>12% </i> From last Week</span>
                                            </div>
                                            <div class="col-md-2 col-sm-4 col-xs-6 tile_stats_count">
                                                <span class="count_top"><i class="fa fa-user"></i> Total Collections</span>
                                                <div class="count">2,315</div>
                                                <span class="count_bottom"><i class="green"><i class="fa fa-sort-asc"></i>34% </i> From last Week</span>
                                            </div>
                                            <div class="col-md-2 col-sm-4 col-xs-6 tile_stats_count">
                                                <span class="count_top"><i class="fa fa-user"></i> Total Connections</span>
                                                <div class="count">7,325</div>
                                                <span class="count_bottom"><i class="green"><i class="fa fa-sort-asc"></i>34% </i> From last Week</span>
                                            </div>
                                        </div>
                                         /top tiles 
                    
                                        <div class="row">
                                            <div class="col-md-12 col-sm-12 col-xs-12">
                                                <div class="dashboard_graph">
                    
                                                    <div class="row x_title">
                                                        <div class="col-md-6">
                                                            <h3>Network Activities <small>Graph title sub-title</small></h3>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div id="reportrange" class="pull-right" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc">
                                                                <i class="glyphicon glyphicon-calendar fa fa-calendar"></i>
                                                                <span>December 30, 2014 - January 28, 2015</span> <b class="caret"></b>
                                                            </div>
                                                        </div>
                                                    </div>
                    
                                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                                        <div id="chart_plot_01" class="demo-placeholder"></div>
                                                    </div>
                                                    <div class="col-md-3 col-sm-3 col-xs-12 bg-white">
                                                        <div class="x_title">
                                                            <h2>Top Campaign Performance</h2>
                                                            <div class="clearfix"></div>
                                                        </div>
                    
                                                        <div class="col-md-12 col-sm-12 col-xs-6">
                                                            <div>
                                                                <p>Facebook Campaign</p>
                                                                <div class="">
                                                                    <div class="progress progress_sm" style="width: 76%;">
                                                                        <div class="progress-bar bg-green" role="progressbar" data-transitiongoal="80"></div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <p>Twitter Campaign</p>
                                                                <div class="">
                                                                    <div class="progress progress_sm" style="width: 76%;">
                                                                        <div class="progress-bar bg-green" role="progressbar" data-transitiongoal="60"></div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12 col-sm-12 col-xs-6">
                                                            <div>
                                                                <p>Conventional Media</p>
                                                                <div class="">
                                                                    <div class="progress progress_sm" style="width: 76%;">
                                                                        <div class="progress-bar bg-green" role="progressbar" data-transitiongoal="40"></div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <p>Bill boards</p>
                                                                <div class="">
                                                                    <div class="progress progress_sm" style="width: 76%;">
                                                                        <div class="progress-bar bg-green" role="progressbar" data-transitiongoal="50"></div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                    
                                                    </div>
                    
                                                    <div class="clearfix"></div>
                                                </div>
                                            </div>
                    
                                        </div>
                                        <br />
                    
                                        <div class="row">
                                            <div class="col-md-4 col-sm-4 col-xs-12">
                                                <div class="x_panel tile fixed_height_320">
                                                    <div class="x_title">
                                                        <h2>App Versions</h2>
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
                                                        <h4>App Usage across versions</h4>
                                                        <div class="widget_summary">
                                                            <div class="w_left w_25">
                                                                <span>0.1.5.2</span>
                                                            </div>
                                                            <div class="w_center w_55">
                                                                <div class="progress">
                                                                    <div class="progress-bar bg-green" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 66%;">
                                                                        <span class="sr-only">60% Complete</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="w_right w_20">
                                                                <span>123k</span>
                                                            </div>
                                                            <div class="clearfix"></div>
                                                        </div>
                    
                                                        <div class="widget_summary">
                                                            <div class="w_left w_25">
                                                                <span>0.1.5.3</span>
                                                            </div>
                                                            <div class="w_center w_55">
                                                                <div class="progress">
                                                                    <div class="progress-bar bg-green" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 45%;">
                                                                        <span class="sr-only">60% Complete</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="w_right w_20">
                                                                <span>53k</span>
                                                            </div>
                                                            <div class="clearfix"></div>
                                                        </div>
                                                        <div class="widget_summary">
                                                            <div class="w_left w_25">
                                                                <span>0.1.5.4</span>
                                                            </div>
                                                            <div class="w_center w_55">
                                                                <div class="progress">
                                                                    <div class="progress-bar bg-green" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 25%;">
                                                                        <span class="sr-only">60% Complete</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="w_right w_20">
                                                                <span>23k</span>
                                                            </div>
                                                            <div class="clearfix"></div>
                                                        </div>
                                                        <div class="widget_summary">
                                                            <div class="w_left w_25">
                                                                <span>0.1.5.5</span>
                                                            </div>
                                                            <div class="w_center w_55">
                                                                <div class="progress">
                                                                    <div class="progress-bar bg-green" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 5%;">
                                                                        <span class="sr-only">60% Complete</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="w_right w_20">
                                                                <span>3k</span>
                                                            </div>
                                                            <div class="clearfix"></div>
                                                        </div>
                                                        <div class="widget_summary">
                                                            <div class="w_left w_25">
                                                                <span>0.1.5.6</span>
                                                            </div>
                                                            <div class="w_center w_55">
                                                                <div class="progress">
                                                                    <div class="progress-bar bg-green" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 2%;">
                                                                        <span class="sr-only">60% Complete</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="w_right w_20">
                                                                <span>1k</span>
                                                            </div>
                                                            <div class="clearfix"></div>
                                                        </div>
                    
                                                    </div>
                                                </div>
                                            </div>
                    
                                            <div class="col-md-4 col-sm-4 col-xs-12">
                                                <div class="x_panel tile fixed_height_320 overflow_hidden">
                                                    <div class="x_title">
                                                        <h2>Device Usage</h2>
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
                                                        <table class="" style="width:100%">
                                                            <tr>
                                                                <th style="width:37%;">
                                                                    <p>Top 5</p>
                                                                </th>
                                                                <th>
                                                                    <div class="col-lg-7 col-md-7 col-sm-7 col-xs-7">
                                                                        <p class="">Device</p>
                                                                    </div>
                                                                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-5">
                                                                        <p class="">Progress</p>
                                                                    </div>
                                                                </th>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    <canvas class="canvasDoughnut" height="140" width="140" style="margin: 15px 10px 10px 0"></canvas>
                                                                </td>
                                                                <td>
                                                                    <table class="tile_info">
                                                                        <tr>
                                                                            <td>
                                                                                <p><i class="fa fa-square blue"></i>IOS </p>
                                                                            </td>
                                                                            <td>30%</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>
                                                                                <p><i class="fa fa-square green"></i>Android </p>
                                                                            </td>
                                                                            <td>10%</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>
                                                                                <p><i class="fa fa-square purple"></i>Blackberry </p>
                                                                            </td>
                                                                            <td>20%</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>
                                                                                <p><i class="fa fa-square aero"></i>Symbian </p>
                                                                            </td>
                                                                            <td>15%</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>
                                                                                <p><i class="fa fa-square red"></i>Others </p>
                                                                            </td>
                                                                            <td>30%</td>
                                                                        </tr>
                                                                    </table>
                                                                </td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                    
                    
                                            <div class="col-md-4 col-sm-4 col-xs-12">
                                                <div class="x_panel tile fixed_height_320">
                                                    <div class="x_title">
                                                        <h2>Quick Settings</h2>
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
                                                        <div class="dashboard-widget-content">
                                                            <ul class="quick-list">
                                                                <li><i class="fa fa-calendar-o"></i><a href="#">Settings</a>
                                                                </li>
                                                                <li><i class="fa fa-bars"></i><a href="#">Subscription</a>
                                                                </li>
                                                                <li><i class="fa fa-bar-chart"></i><a href="#">Auto Renewal</a> </li>
                                                                <li><i class="fa fa-line-chart"></i><a href="#">Achievements</a>
                                                                </li>
                                                                <li><i class="fa fa-bar-chart"></i><a href="#">Auto Renewal</a> </li>
                                                                <li><i class="fa fa-line-chart"></i><a href="#">Achievements</a>
                                                                </li>
                                                                <li><i class="fa fa-area-chart"></i><a href="#">Logout</a>
                                                                </li>
                                                            </ul>
                    
                                                            <div class="sidebar-widget">
                                                                <h4>Profile Completion</h4>
                                                                <canvas width="150" height="80" id="chart_gauge_01" class="" style="width: 160px; height: 100px;"></canvas>
                                                                <div class="goal-wrapper">
                                                                    <span id="gauge-text" class="gauge-value pull-left">0</span>
                                                                    <span class="gauge-value pull-left">%</span>
                                                                    <span id="goal-text" class="goal-value pull-right">100%</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                    
                                        </div>
                    
                                        <div class="row">
                                            <div class="col-md-4 col-sm-4 col-xs-12">
                                                <div class="x_panel">
                                                    <div class="x_title">
                                                        <h2>Recent Activities <small>Sessions</small></h2>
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
                                                        <div class="dashboard-widget-content">
                    
                                                            <ul class="list-unstyled timeline widget">
                                                                <li>
                                                                    <div class="block">
                                                                        <div class="block_content">
                                                                            <h2 class="title">
                                                                                <a>Who Needs Sundance When You’ve Got&nbsp;Crowdfunding?</a>
                                                                            </h2>
                                                                            <div class="byline">
                                                                                <span>13 hours ago</span> by <a>Jane Smith</a>
                                                                            </div>
                                                                            <p class="excerpt">Film festivals used to be do-or-die moments for movie makers. They were where you met the producers that could fund your project, and if the buyers liked your flick, they’d pay to Fast-forward and… <a>Read&nbsp;More</a>
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li>
                                                                    <div class="block">
                                                                        <div class="block_content">
                                                                            <h2 class="title">
                                                                                <a>Who Needs Sundance When You’ve Got&nbsp;Crowdfunding?</a>
                                                                            </h2>
                                                                            <div class="byline">
                                                                                <span>13 hours ago</span> by <a>Jane Smith</a>
                                                                            </div>
                                                                            <p class="excerpt">Film festivals used to be do-or-die moments for movie makers. They were where you met the producers that could fund your project, and if the buyers liked your flick, they’d pay to Fast-forward and… <a>Read&nbsp;More</a>
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li>
                                                                    <div class="block">
                                                                        <div class="block_content">
                                                                            <h2 class="title">
                                                                                <a>Who Needs Sundance When You’ve Got&nbsp;Crowdfunding?</a>
                                                                            </h2>
                                                                            <div class="byline">
                                                                                <span>13 hours ago</span> by <a>Jane Smith</a>
                                                                            </div>
                                                                            <p class="excerpt">Film festivals used to be do-or-die moments for movie makers. They were where you met the producers that could fund your project, and if the buyers liked your flick, they’d pay to Fast-forward and… <a>Read&nbsp;More</a>
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li>
                                                                    <div class="block">
                                                                        <div class="block_content">
                                                                            <h2 class="title">
                                                                                <a>Who Needs Sundance When You’ve Got&nbsp;Crowdfunding?</a>
                                                                            </h2>
                                                                            <div class="byline">
                                                                                <span>13 hours ago</span> by <a>Jane Smith</a>
                                                                            </div>
                                                                            <p class="excerpt">Film festivals used to be do-or-die moments for movie makers. They were where you met the producers that could fund your project, and if the buyers liked your flick, they’d pay to Fast-forward and… <a>Read&nbsp;More</a>
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                    
                    
                                            <div class="col-md-8 col-sm-8 col-xs-12">
                    
                    
                    
                                                <div class="row">
                    
                                                    <div class="col-md-12 col-sm-12 col-xs-12">
                                                        <div class="x_panel">
                                                            <div class="x_title">
                                                                <h2>Visitors location <small>geo-presentation</small></h2>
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
                                                                <div class="dashboard-widget-content">
                                                                    <div class="col-md-4 hidden-small">
                                                                        <h2 class="line_30">125.7k Views from 60 countries</h2>
                    
                                                                        <table class="countries_list">
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td>United States</td>
                                                                                    <td class="fs15 fw700 text-right">33%</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>France</td>
                                                                                    <td class="fs15 fw700 text-right">27%</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>Germany</td>
                                                                                    <td class="fs15 fw700 text-right">16%</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>Spain</td>
                                                                                    <td class="fs15 fw700 text-right">11%</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>Britain</td>
                                                                                    <td class="fs15 fw700 text-right">10%</td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                    <div id="world-map-gdp" class="col-md-8 col-sm-12 col-xs-12" style="height:230px;"></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                    
                                                </div>
                                                <div class="row">
                    
                    
                                                     Start to do list 
                                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                                        <div class="x_panel">
                                                            <div class="x_title">
                                                                <h2>To Do List <small>Sample tasks</small></h2>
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
                    
                                                                <div class="">
                                                                    <ul class="to_do">
                                                                        <li>
                                                                            <p>
                                                                                <input type="checkbox" class="flat"> Schedule meeting with new client </p>
                                                                        </li>
                                                                        <li>
                                                                            <p>
                                                                                <input type="checkbox" class="flat"> Create email address for new intern</p>
                                                                        </li>
                                                                        <li>
                                                                            <p>
                                                                                <input type="checkbox" class="flat"> Have IT fix the network printer</p>
                                                                        </li>
                                                                        <li>
                                                                            <p>
                                                                                <input type="checkbox" class="flat"> Copy backups to offsite location</p>
                                                                        </li>
                                                                        <li>
                                                                            <p>
                                                                                <input type="checkbox" class="flat"> Food truck fixie locavors mcsweeney</p>
                                                                        </li>
                                                                        <li>
                                                                            <p>
                                                                                <input type="checkbox" class="flat"> Food truck fixie locavors mcsweeney</p>
                                                                        </li>
                                                                        <li>
                                                                            <p>
                                                                                <input type="checkbox" class="flat"> Create email address for new intern</p>
                                                                        </li>
                                                                        <li>
                                                                            <p>
                                                                                <input type="checkbox" class="flat"> Have IT fix the network printer</p>
                                                                        </li>
                                                                        <li>
                                                                            <p>
                                                                                <input type="checkbox" class="flat"> Copy backups to offsite location</p>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                     End to do list 
                    
                                                     start of weather widget 
                                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                                        <div class="x_panel">
                                                            <div class="x_title">
                                                                <h2>Daily active users <small>Sessions</small></h2>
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
                                                                <div class="row">
                                                                    <div class="col-sm-12">
                                                                        <div class="temperature"><b>Monday</b>, 07:30 AM
                                                                            <span>F</span>
                                                                            <span><b>C</b></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-sm-4">
                                                                        <div class="weather-icon">
                                                                            <canvas height="84" width="84" id="partly-cloudy-day"></canvas>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-8">
                                                                        <div class="weather-text">
                                                                            <h2>Texas <br><i>Partly Cloudy Day</i></h2>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-12">
                                                                    <div class="weather-text pull-right">
                                                                        <h3 class="degrees">23</h3>
                                                                    </div>
                                                                </div>
                    
                                                                <div class="clearfix"></div>
                    
                                                                <div class="row weather-days">
                                                                    <div class="col-sm-2">
                                                                        <div class="daily-weather">
                                                                            <h2 class="day">Mon</h2>
                                                                            <h3 class="degrees">25</h3>
                                                                            <canvas id="clear-day" width="32" height="32"></canvas>
                                                                            <h5>15 <i>km/h</i></h5>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-2">
                                                                        <div class="daily-weather">
                                                                            <h2 class="day">Tue</h2>
                                                                            <h3 class="degrees">25</h3>
                                                                            <canvas height="32" width="32" id="rain"></canvas>
                                                                            <h5>12 <i>km/h</i></h5>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-2">
                                                                        <div class="daily-weather">
                                                                            <h2 class="day">Wed</h2>
                                                                            <h3 class="degrees">27</h3>
                                                                            <canvas height="32" width="32" id="snow"></canvas>
                                                                            <h5>14 <i>km/h</i></h5>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-2">
                                                                        <div class="daily-weather">
                                                                            <h2 class="day">Thu</h2>
                                                                            <h3 class="degrees">28</h3>
                                                                            <canvas height="32" width="32" id="sleet"></canvas>
                                                                            <h5>15 <i>km/h</i></h5>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-2">
                                                                        <div class="daily-weather">
                                                                            <h2 class="day">Fri</h2>
                                                                            <h3 class="degrees">28</h3>
                                                                            <canvas height="32" width="32" id="wind"></canvas>
                                                                            <h5>11 <i>km/h</i></h5>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-2">
                                                                        <div class="daily-weather">
                                                                            <h2 class="day">Sat</h2>
                                                                            <h3 class="degrees">26</h3>
                                                                            <canvas height="32" width="32" id="cloudy"></canvas>
                                                                            <h5>10 <i>km/h</i></h5>
                                                                        </div>
                                                                    </div>
                                                                    <div class="clearfix"></div>
                                                                </div>
                                                            </div>
                                                        </div>
                    
                                                    </div>
                                                     end of weather widget 
                                                </div>
                                            </div>
                                        </div>-->
                </div>
                <!-- /page content -->

                <!-- footer content -->
                <?php include_once '_footer.php'; ?>
                <!-- /footer content -->
            </div>
        </div>

        <?php include_once '_script.php'; ?>
        
        <script type="text/javascript" src="<?php echo($_SESSION["ROOT_PATH"]); ?>/js/main.js"></script>
    </body>
</html>
