<?php 
//    session_start(); 
//    
//    if($_SESSION["USER"] == null) {
//        header("location: index.php");
//    }
//    
//    $action = $_REQUEST['action'];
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
        
        <link rel="stylesheet" type="text/css" href="<?php echo($_SESSION["ROOT_PATH"]); ?>/css/login.css">
    </head>
    <body class="login">
        <div>
            <a class="hiddenanchor" id="signup"></a>
            <a class="hiddenanchor" id="signin"></a>

            <div class="login_wrapper">
                <div class="animate form login_form">
                    <section class="login_content">
                        <form id="form1" class="form-horizontal">
                            
                            <!--<h1><i class="fa fa-paw"></i> <?php echo($_SESSION["APP_TITLE"])?></h1>-->
                            <img src="img/logo-crisagua.png"/><h1> <?php echo($_SESSION["APP_TITLE"])?></h1>
                            <h1>Acesso ao Sistema</h1>

                            <div class="form-group">
                                <!--<div class="col-md-9 col-sm-9 col-xs-12">-->
                                <select id="Store" name="Store" class="form-control" >

                                </select>
                                <!--</div>-->
                            </div>       

                            <div class="form-group">
                                <input type="text" id="SYSAQ_NOME" name="SYSAQ_NOME" class="form-control" placeholder="Usuário" required="" />
                            </div>

                            <div class="form-group">
                                <input type="password" id="SYSAQ_SENHA" name="SYSAQ_SENHA"  class="form-control" placeholder="Senha" required="" />
                            </div>                            

                            <div>
                                <!--<a class="btn btn-default submit" href="main-view.php">Entrar</a>-->
                                <input type="submit" id="submit" class="btn btn-default submit" value="Entrar"/>
                                <a class="reset_pass" href="#">Esqueceu sua senha?</a>
                            </div>

                            <div class="clearfix"></div>

                            <div class="separator">
<!--                                <p class="change_link">Se você é novo por aqui,
                                    <a href="#signup" class="to_register"> clique aqui para criar uma nova conta </a>
                                </p>-->

                                <div class="clearfix"></div>
                                
                                <br />

                                <div>
                                    <p>©2018 Todos os direitos reservados. SotiSolutions. Privacidade e Termos de Uso</p>
                                </div>
                            </div>
                        </form>
                    </section>
                </div>

<!--                <div id="register" class="animate form registration_form">
                    <section class="login_content">
                        <form>
                            <h1>Create Account</h1>
                            <div>
                                <input type="text" class="form-control" placeholder="Username" required="" />
                            </div>
                            <div>
                                <input type="email" class="form-control" placeholder="Email" required="" />
                            </div>
                            <div>
                                <input type="password" class="form-control" placeholder="Password" required="" />
                            </div>
                            <div>
                                <a class="btn btn-default submit" href="index.html">Submit</a>
                                <input type="submit" value=""/>
                            </div>

                            <div class="clearfix"></div>

                            <div class="separator">
                                <p class="change_link">Already a member ?
                                    <a href="#signin" class="to_register"> Log in </a>
                                </p>

                                <div class="clearfix"></div>
                                <br />

                                <div>
                                    <h1><i class="fa fa-paw"></i> Gentelella Alela!</h1>
                                    <p>©2016 All Rights Reserved. Gentelella Alela! is a Bootstrap 3 template. Privacy and Terms</p>
                                </div>
                            </div>
                        </form>
                    </section>
                </div>-->
            </div>
        </div>

        <?php include_once "_dialogs.php"; ?>
        
        <?php include_once '_script.php'; ?> 
        
        <script type="text/javascript" src="<?php echo($_SESSION["ROOT_PATH"]); ?>/js/login.js"></script>
    </body>
</html>
