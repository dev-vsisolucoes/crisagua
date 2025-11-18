<?php

function writeFile($fileName, $str) {
    $myfile = fopen($fileName, 'w');
    fwrite($myfile, $str);
    fclose($myfile);
}

function stripAccents($stripAccents) {
    //return strtr($stripAccents,'àáâãäçèéêëìíîïñòóôõöùúûüýÿÀÁÂÃÄÇÈÉÊËÌÍÎÏÑÒÓÔÕÖÙÚÛÜÝ','aaaaaceeeeiiiinooooouuuuyyAAAAACEEEEIIIINOOOOOUUUUY');
    return strtr(utf8_decode($stripAccents), utf8_decode('àáâãäçèéêëìíîïñòóôõöùúûüýÿÀÁÂÃÄÇÈÉÊËÌÍÎÏÑÒÓÔÕÖÙÚÛÜÝ'), 'aaaaaceeeeiiiinooooouuuuyyAAAAACEEEEIIIINOOOOOUUUUY');
}

function format_date($date){
    if($date==NULL){
        return NULL;
    }
    
    return date('Y-m-d H:i:s', strtotime(str_replace("/", "-", $date)));
}

function format_number($number){
    if($number==NULL){
        return NULL;
    }
    
    return str_replace(",", ".", $number);
}

//function response($status_code, $status_message, $status_data) {
//    header("HTTP/1.1 $status_code $status_message");
//    header("Content-Type: application/json; charset=utf-8"); // ISO-8859-1
//    //header("Content-Type:application/json");
//
//    $response['status_code'] = $status_code;
//    $response['status_message'] = $status_message;
//    $response['status_data'] = $status_data;
//
//    $json_response = json_encode($response);
//    
//    //json_encode(array("d" => $status_data));
//
//    echo $json_response;
//}