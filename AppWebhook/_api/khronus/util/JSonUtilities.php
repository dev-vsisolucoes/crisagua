<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

class JSonUtilities{
    private function __construct() {
        
    }
    
    public static function encode(...$args) {
        
        $count = count($args);
        
        header("HTTP/1.1 200 OK");
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Headers: Content-Type');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header("Content-Type: application/json; charset=utf-8"); // ISO-8859-1 
            
        if ($count == 1) {
            $response['status_code'] = $args[0];
        
        }else if ($count == 2) {
            $response['status_code'] = $args[0];
            $response['status_message'] = $args[1];
            
        } else if ($count == 3) {
            
            $response['status_code'] = $args[0];
            $response['status_message'] = $args[1];
            $response['status_data'] = $args[2];
            
        } else {
            throw new Exception("Invalid args number");
        }        

        $json_response = json_encode($response);

        echo $json_response;
    }
    
//    private static function encode($status_code, $status_message) {
//        //public static function encode($status_code, $status_message) {
//        header("HTTP/1.1 $status_code $status_message");
//        header("Content-Type: application/json; charset=utf-8"); // ISO-8859-1
//        //header("Content-Type:application/json");
//
//        $response['status_code'] = $status_code;
//        $response['status_message'] = $status_message;
//        $response['status_data'] = $status_data;
//
//        $json_response = json_encode($response);
//
//        //json_encode(array("d" => $status_data));
//
//        echo $json_response;
//    }    
    
//    private static function encode($status_code, $status_message, $status_data) {
//        //public static function encode($status_code, $status_message) {
//        header("HTTP/1.1 $status_code $status_message");
//        header("Content-Type: application/json; charset=utf-8"); // ISO-8859-1
//        //header("Content-Type:application/json");
//
//        $response['status_code'] = $status_code;
//        $response['status_message'] = $status_message;
//        $response['status_data'] = $status_data;
//
//        $json_response = json_encode($response);
//
//        //json_encode(array("d" => $status_data));
//
//        echo $json_response;
//    }    
}