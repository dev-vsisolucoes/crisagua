<?php

session_start();

//include_once 'DateUtilities.php';
//include_once 'ReflectionUtlities.php';
//include_once 'ManagerDAL.class.php';

class ManagerBO {

    public static function beginTransaction() {
        ManagerConnection::getInstance()->beginTransaction();
    }

    public static function commitTransaction() {
        ManagerConnection::getInstance()->commit();
    }

    public static function rollBackTransaction() {
        ManagerConnection::getInstance()->rollBack();
    }

    public static function add($valueObjectBase) {

        $valueObjectBase = ManagerBO::completeBO($valueObjectBase);

        $ret = $valueObjectBase->validate();

        if ($ret == "") {
            $ret = ManagerDAL::add($valueObjectBase)[2];
        }

        return $ret;
    }

    public static function update() {
        if (func_num_args() == 1) {
            return ManagerBO::update1(func_get_arg(0));
            
        } else if (func_num_args() == 2) {
            return ManagerBO::update2(func_get_arg(0), func_get_arg(1));
            
        } else {
            throw new Exception("Número de argumentos inválido");
        }
    }

    private static function update1($valueObjectBase) {

        //$valueObjectBase = ManagerBO::completeBO($valueObjectBase);

        $ret = $valueObjectBase->validate();

        if ($ret == "") {
            $ret = ManagerDAL::update($valueObjectBase, null)[2];
        }

        return $ret;
    }

    private static function update2($valueObjectBase, $expression) {

        //$valueObjectBase = ManagerBO::completeBO($valueObjectBase);

        $ret = $valueObjectBase->validate();

        if ($ret == "") {
            $ret = ManagerDAL::update($valueObjectBase, $expression)[2];
        }

        return $ret;
    }

    public static function delete() {
        if (func_num_args() == 1) {
            return ManagerBO::delete1(func_get_arg(0));
        } else if (func_num_args() == 2) {
            return ManagerBO::delete2(func_get_arg(0), func_get_arg(1));
        } else {
            throw new Exception("Número de argumentos inválido");
        }
    }

    private static function delete1($valueObjectBase) {
        $ret = ManagerDAL::delete($valueObjectBase, null);

        return $ret;
    }

    private static function delete2($valueObjectBase, $expression) {
        $ret = ManagerDAL::delete($valueObjectBase, $expression);

        return $ret;
    }

    public static function getList($valueObjectBase, $expression) {
        $ret = ManagerDAL::getList($valueObjectBase, $expression);

        return $ret;
    }

    public static function getListBySelect() {

        if (func_num_args() == 1) {
            return ManagerBO::getListBySelect1(func_get_arg(0));
        } else if (func_num_args() == 2) {
            return ManagerBO::getListBySelect2(func_get_arg(0), func_get_arg(1));
        } else {
            throw new Exception("Número de argumentos inválidos");
        }
    }

    private static function getListBySelect1($expression) {
        $ret = ManagerDAL::getListBySelect($expression);

        return $ret;
    }

    private static function getListBySelect2($valueObjectBase, $expression) {

        $posWhere = strpos($expression, "WHERE");
        
        if ($posWhere !== false) {
            $whereExpression = substr($expression, $posWhere);
            
            $expression = substr($expression, 0, $posWhere);
        }
        
        $reflectionClass = new ReflectionClass($valueObjectBase);

        $properties = $reflectionClass->getParentClass()->getProperties();

        $fields = StringUtilities::$EMPTY;

        $properties = $reflectionClass->getParentClass()->getProperties();

        $storeField = "";
        
        foreach ($properties as $property) {

            $property->setAccessible(true);

            $annotation = ReflectionUtilities::getAnnotation($property);

            if (count($annotation) > 0) {

                $propertyName = lcfirst($property->getName());

                if (isset($annotation["@ColumnName"])) {
                    $columnName = $annotation["@ColumnName"];

                    $columnName = trim($columnName);

                    $fields = $fields . " $columnName AS $propertyName, ";
                    
                    $whereExpression = str_replace($propertyName, $columnName, $whereExpression);
                }
                
                if (isset($annotation["@IsStoreField"]) && $_SESSION["STORE"] != null) {
                    $storeField = "$columnName='" . $_SESSION["STORE"] . "'";
                }                
            }
        }

        if (strlen($fields) > 0) {
            $fields = substr($fields, 0, strlen($fields) - 2);
        }

        if (strpos($expression, "SELECT *") !== false) {
            $expression = str_replace("SELECT *", "SELECT " . $fields, $expression);
        }
        
        if ($posWhere !== false) {
            if (strlen($storeField) > 0) {
                $whereExpression = str_replace("WHERE ", "WHERE " . $storeField . " AND ", $whereExpression);
            }            
            
        } else {
            if (strlen($storeField) > 0) {
                $whereExpression = "WHERE " . $storeField;
            }             
        }
        
        $expression = $expression . " " . $whereExpression;

        $ret = ManagerDAL::getListBySelect($expression);

        return $ret;
    }

//    public static function find($valueObjectBase) {
//        $ret = ManagerDAL::find($valueObjectBase, null);
//
//        return $ret;
//    }
    
    public static function find() {
        if (func_num_args() == 1) {
            return ManagerBO::find1(func_get_arg(0));
            
        } else if (func_num_args() == 2) {
            return ManagerBO::find2(func_get_arg(0), func_get_arg(1));
            
        } else {
            throw new Exception("Número de argumentos inválido");
        }
    }    
    
    private static function find1($valueObjectBase) {
        $ret = ManagerDAL::find($valueObjectBase, null);

        return $ret;
    }  
    
    private static function find2($valueObjectBase, $expression) {
        $ret = ManagerDAL::find($valueObjectBase, $expression);

        return $ret;
    }        

    public static function findByExpression($valueObjectBase, $expression) {
        $ret = ManagerDAL::find($valueObjectBase, $expression);

        return $ret;
    }

    private static function completeBO($valueObjectBase) {

        $reflectionClass = new ReflectionClass($valueObjectBase);

        $annotation = ReflectionUtilities::getAnnotation($reflectionClass->getParentClass());

        $tableName = StringUtilities::$EMPTY;
        if (isset($annotation["@TableName"])) {
            $tableName = strtolower($annotation["@TableName"]);
        }

        $properties = $reflectionClass->getParentClass()->getProperties();

        foreach ($properties as $property) {

            $property->setAccessible(true);

            $annotation = ReflectionUtilities::getAnnotation($property);

            if (count($annotation) > 0) {

                $propertyName = $property->getName();

                if (isset($annotation["@IsStoreField"])) {
                    $property->setValue($valueObjectBase, $_SESSION["STORE"]);
                }

                if (isset($annotation["@IsAutoIncrement"]) || isset($annotation["@AutoIncrement"])) {
                    if ($valueObjectBase->{$propertyName} == 0 || $valueObjectBase->{$propertyName} == NULL) {

                        $value = $valueObjectBase->getAutoIncrement($_SESSION["STORE"], $tableName);

                        $property->setValue($valueObjectBase, $value);
                    }
                }

                if (isset($annotation["@IsUUID"])) {
                    $value = uniqid();

                    $property->setValue($valueObjectBase, $value);
                }
            }
        }

        return $valueObjectBase;
    }

    public static function getTableName($valueObjectBase) {
        $reflectionClass = new ReflectionClass($valueObjectBase);

        $annotation = ReflectionUtilities::getAnnotation($reflectionClass->getParentClass());

        $tableName = StringUtilities::$EMPTY;
        if (isset($annotation["@TableName"])) {
            $tableName = strtolower($annotation["@TableName"]);
        }

        return $tableName;
    }

}
