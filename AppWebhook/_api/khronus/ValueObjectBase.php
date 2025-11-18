<?php

class ValueObjectBase {

    public function getAutoIncrement($store, $tableName) {
        return 0;
    }

    public function validate() {

        $error = StringUtilities::$EMPTY;

        $reflectionClass = new ReflectionClass($this);

        $properties = $reflectionClass->getParentClass()->getProperties();

        foreach ($properties as $property) {
            $property->setAccessible(true);

            $value = $property->getValue($this);

            $annotation = ReflectionUtilities::getAnnotation($property);

            $type = StringUtilities::$EMPTY;
            if (isset($annotation["@Type"])) {
                $type = strtolower($annotation["@Type"]);
            }

            $description = StringUtilities::$EMPTY;
            if (isset($annotation["@Description"])) {

                $description = $annotation["@Description"];

                if (trim($description) === StringUtilities::$EMPTY) {
                    //$description = $annotation["@ColumnName"];
                    $description = $property->name;
                }
            } else {
                if (isset($annotation["@ColumnName"])) {
                    //$description = $annotation["@ColumnName"];
                    $description = $property->name;
                }
            }

            if (isset($annotation["@Size"])) {

                if ($type == "tinyint" || $type == "bit") {
                    $value = BooleanUtilities::parse($value) == false ? 0 : 1;
                }

                if (strlen($value) > $annotation["@Size"]) {
                    $error = $error . "O campo '" . $description . "' tem um tamanho invalido.<br>";
                }
            }

            if (isset($annotation["@IsRequired"]) || (isset($annotation["@Required"]) && $annotation["@Required"]==='true')) {

                //if(!isset($annotation["@IsUUID"])){
                //    if(is_null($value) || trim($value)===StringUtilities::$EMPTY){
                //        $error = $error . "O campo '" . $description . "' é obrigatório.<br>";
                //    }
                //}
                if ($type == "byte" || $type == "int" || $type == "long" || $type == "float" || $type == "double" || $type == "decimal") {
                    if (NumberUtilities::parseFloat($value) == 0) {
                        $error = $error . "O campo '" . $description . "' é obrigatório.<br>";
                    }
                
                }else if ($type == "varchar" || $type == "text") {
                    if (StringUtilities::isEmptyOrNull($value)) {
                        $error = $error . "O campo '" . $description . "' é obrigatório.<br>";
                    }                    
                    
                } else {
                    if (!is_array($value)) {
                        if (StringUtilities::isEmptyOrNull($value)) {
                            $error = $error . "O campo '" . $description . "' é obrigatório.<br>";
                        }
                    }
                }
            }

            if (isset($annotation["@Validation"])) {
                if (!preg_match("/" . $annotation["@Validation"] . "/", $value)) {
                    //if(!preg_match($annotation["@Validation"], $value)){
                    $error = $error . "O campo '" . $description . "' tem um conteúdo invalido.<br>";
                }
            }
        }

        return $error;
    }

    public static function getFieldDescription($valueObjectBase, $field) {

        $description = $field;

        $reflectionClass = new ReflectionClass($valueObjectBase);

        $properties = $reflectionClass->getParentClass()->getProperties();

        foreach ($properties as $property) {
            if ($property->getName() == $field) {

                $annotation = ReflectionUtilities::getAnnotation($property);

                if (isset($annotation["@Description"])) {

                    $description = $annotation["@Description"];

                    if (trim($description) === StringUtilities::$EMPTY) {
                        $description = $annotation["@ColumnName"];
                    }
                } else {
                    if (isset($annotation["@ColumnName"])) {
                        $description = $annotation["@ColumnName"];
                    }
                }

                break;
            }
        }

        return $description;
    }

}
