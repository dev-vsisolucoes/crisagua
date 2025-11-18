<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

class NumberUtilities {

    public static function format($number, $decimals = 0) {
        if ($number == null) {
            $number = 0;
        }

        $number = number_format($number, $decimals, ",", ".");

        //$number = str_replace("-", ".", str_replace(".", ",", str_replace(",", "-", $number)));

        return $number;
    }

    public static function format_number($number) {
        if ($number == null) {
            return 0;
        }

        //return str_replace(",", ".", $number);
        return str_replace(",", ".", str_replace(".", "", $number));
    }

    public static function parseInt($number) {
        if ($number == null) {
            return 0;
        }

        return intval($number);
    }

    //
    // O $number deve ser um numero no formato 9.999,99(PT-br)
    //
    public static function parseFloat($number) {

        if ($number == null) {
            return 0.0;
        }

//        if (!is_float($number)) {
//
//            $number = str_replace(".", "", $number);
//
//            $number = str_replace(",", ".", $number);
//
//            $number = floatval($number);
//        }

        $posComma = strpos($number, ",");
        $posDot = strpos($number, ".");

        if ($posComma) {
            if ($posComma > $posDot) {
                $number = str_replace(".", "", $number);

                $number = str_replace(",", ".", $number);
            } else {
                $number = str_replace(",", "", $number);
            }
        }
        
        $number = floatval($number);

        return $number;
    }

}
