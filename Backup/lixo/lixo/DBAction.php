<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

interface DBAction{
    public function add();
    public function update();
    public function delete();
    public function find();
    public function enum();
}