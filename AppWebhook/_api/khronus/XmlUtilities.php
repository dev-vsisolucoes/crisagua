<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

class XmlUtilities {

    public static function validate($xml, $xsd) {
        libxml_use_internal_errors(true);

        $dom = new DOMDocument();

        if (is_file($xml)) {
            
            $dom->load($xml, LIBXML_NOBLANKS | LIBXML_NOEMPTYTAG);
            
        } else {
            
            $dom->loadXML($xml, LIBXML_NOBLANKS | LIBXML_NOEMPTYTAG);
            
        }

        if (!$dom->schemaValidate($xsd)) {

            //print '<b>DOMDocument::schemaValidate() Generated Errors!</b>';

            return XmlUtilities::libxml_display_errors();
        }
    }

    static function libxml_display_error($error) {
        $return = "<br/>\n";

        switch ($error->level) {
            case LIBXML_ERR_WARNING:
                $return .= "<b>Warning $error->code</b>: ";
                break;

            case LIBXML_ERR_ERROR:
                $return .= "<b>Error $error->code</b>: ";
                break;

            case LIBXML_ERR_FATAL:
                $return .= "<b>Fatal Error $error->code</b>: ";
                break;
        }

        $return .= trim($error->message);

        if ($error->file) {
            $return .= " in <b>$error->file</b>";
        }

        $return .= " on line <b>$error->line</b>\n";

        return $return;
    }

    static function libxml_display_errors() {
        $ret = "";
        
        $errors = libxml_get_errors();

        foreach ($errors as $error) {
            $ret = $ret . XmlUtilities::libxml_display_error($error);
        }

        libxml_clear_errors();
        
        return $ret;
    }

}
