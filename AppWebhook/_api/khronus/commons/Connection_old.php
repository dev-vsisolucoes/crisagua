<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

//$connection = mysqli_connect("179.188.16.67:3306","valroc","valroc");
//$connection = mysqli_connect("localhost:3307","valroc","valroc");
$connection = mysqli_connect("179.188.16.67:3306","valroc","valroc");

$ret = mysqli_select_db($connection, "valroc");