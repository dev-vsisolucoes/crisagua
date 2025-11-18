<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

interface DBAction{
    function add();
    function update();
    function delete();
    function find();
    function enum();
    //function autocomplete();
}