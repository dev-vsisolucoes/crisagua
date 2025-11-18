<?php

class ReflectionUtilities {

    public static function getAnnotation($class) {
        $annotation = array();

        $comment = $class->getDocComment();
        if (trim($comment) != '') {
            //$comment = str_replace("*", "", $comment);
            //$comment = str_replace("/", "", $comment);
            //$annotation = trim($comment);
            $comment = str_replace("/**", "", $comment);
            $comment = str_replace("*/", "", $comment);
            //$comment = str_replace("*", "", $comment);
            //$comment = trim($comment);

            $comment_array1 = explode("\n", $comment);

            //echo(count($comment_array1));

            foreach ($comment_array1 as $value) {
                //echo("$value - teste <br>");
                $value = str_replace("*", "", $value);
                $value = trim($value);

                if (trim($value) != '') {
                    $v = explode("=", $value);

                    if (count($v) > 1) {
                        $annotation[trim($v[0])] = trim($v[1]);
                        
                    } else {
                        //$annotation[trim($v[0])] = str_replace("@", "", trim($v[0]));
                        $annotation[trim($v[0])] = true;
                    }
                }
            }

            //echo("<pre>" . $comment_array2['@ColumnName']);             
            //echo("<pre>" . $annotation['@Size']);         
        }

        return $annotation;
    }

}
