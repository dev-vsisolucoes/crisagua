<?php

spl_autoload_register(function($class) {
    $list = array(
        $_SESSION["ABS_ROOT_PATH_API"] . "/_api/khronus-3.0.0/$class.php",
        $_SESSION["ABS_ROOT_PATH_API"] . "/_api/khronus-3.0.0/util/$class.php",
        $_SESSION["ABS_ROOT_PATH_API"] . "/_api/omie/$class.php",
        $_SESSION["ABS_ROOT_PATH_API"] . "/_api/tcpdf/$class.php",
        $_SESSION["ABS_ROOT_PATH_API"] . "/_api/phpmailer/$class.php",
        
        $_SESSION["ABS_ROOT_PATH_CORE"] . "/core/rest/v1.0/controller/$class.php",
        $_SESSION["ABS_ROOT_PATH_CORE"] . "/core/rest/v1.0/bo/$class.php",
        $_SESSION["ABS_ROOT_PATH_CORE"] . "/core/rest/v1.0/model/$class.php",
        $_SESSION["ABS_ROOT_PATH_CORE"] . "/core/rest/v1.0/utilities/$class.php",
    );

    foreach ($list as $k) {
        if (file_exists($k)) {
            require_once $k;
            
            break;
        }
    }
});