<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

class DebugUtilities {

    public static function log($statement) {
       
        //echo(func_get_args());
        //echo(func_num_args());
        //echo(func_get_arg(0));
        
        if (DEBUG) {
            //echo("Statement: $statement <br/>");
            var_dump($statement);
        }
    }

}
