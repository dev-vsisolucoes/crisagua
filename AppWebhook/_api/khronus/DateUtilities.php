<?php

class DateUtilities {
    
    public static function format() {
        if (func_num_args() == 1) {
            return DateUtilities::format1(func_get_arg(0));
            
        } else if (func_num_args() == 2) {
            return DateUtilities::format2(func_get_arg(0), func_get_arg(1));
            
        } else {
            throw new Exception("Número de argumentos inválido");
        }
    }

    private static function format1($date) {
        if ($date == null) {
            return null;
        }

        return date('Y-m-d H:i:s', strtotime(str_replace("/", "-", $date)));
    }

    private static function format2($date, $format) {
        if ($date == null) {
            return null;
        }

        return date($format, strtotime(str_replace("/", "-", $date)));
    }

    public static function parseDate($date) {
        if ($date == null) {
            return null;
        }
        
        //$date = '15/05/2019 05:18:18';
        //$date = '15/05/19 05:18:18';
        //$date = '15/05/19';

        if (strlen($date) > 15) {
            $date = preg_replace('/([0-9]+)\/([0-9]+)\/([0-9]+) (\d{2}):(\d{2}):(\d{2})/', '$3-$2-$1 $4:$5:$6', $date);
        } else {
            $date = preg_replace('/([0-9]+)\/([0-9]+)\/([0-9]+)/', '$3-$2-$1', $date);
        }

        $timestamp = strtotime($date);
        if ($timestamp === false) {
            $timestamp = strtotime(str_replace('/', '-', $date));
        }

        $date = date('Y-m-d H:i:s', $timestamp);

        //return new DateTime($date);
        return $date;
    }

    public static function getDate() {
        return date('Y-m-d');
    }
    
    public static function getDateTime() {
        return date('Y-m-d H:i:s');
    }    
}
