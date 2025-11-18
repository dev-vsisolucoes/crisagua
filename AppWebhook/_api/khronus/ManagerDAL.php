<?php

final class ManagerDAL {

    private function __construct() {
        
    }

    public static function add($valueObjectBase) {

        try {
            $command = "INSERT INTO ";

            $reflectionClass = new ReflectionClass($valueObjectBase);

            $annotation = ReflectionUtilities::getAnnotation($reflectionClass->getParentClass());

            $tableName = StringUtilities::$EMPTY;
            if (isset($annotation["@TableName"])) {
                $tableName = strtolower($annotation["@TableName"]);
            }

            $command = $command . $tableName;

            $command = $command . "(";

            $properties = $reflectionClass->getParentClass()->getProperties();

            $fields = "";
            $values = "";
            $propertyNames = array();
            $propertyValues = array();

            //
            //
            //
            foreach ($properties as $property) {

                $property->setAccessible(true);

                $annotation = ReflectionUtilities::getAnnotation($property);

                if (count($annotation) > 0) {

                    $propertyName = $property->getName();

                    if (isset($annotation["@ColumnName"])) {

                        if (!isset($annotation["@OneToMany"])) {
                            $propertyName = $annotation["@ColumnName"];

                            $propertyName = trim($propertyName);

                            $propertyNames[] = $propertyName;

                            $fields = $fields . $propertyName . ", ";

                            $value = $property->getValue($valueObjectBase);

                            $type = StringUtilities::$EMPTY;
                            if (isset($annotation["@Type"])) {
                                $type = strtolower($annotation["@Type"]);
                            }

                            if ($type == "int") {
                                $value = NumberUtilities::parseInt($value);

                                if (isset($annotation["@IsNull"])) {
                                    if ($value == 0) {
                                        $value = null;
                                    }
                                }
                            } else if ($type === "char" || $type === "varchar") {
                                if (StringUtilities::isEmptyOrNull($value)) {
                                    $value = null;
                                }
                            } else if ($type === "float" || $type === "decimal") {
                                //$value = floatval($value);
                                $value = NumberUtilities::parseFloat($value);
                                
                            } else if ($type === "date") {
                                //$value = DateUtilities::format($value, 'Y-m-d');
                                //$value = DateUtilities::format(DateUtilities::parseDate($value), 'Y-m-d');
                            } else if ($type === "datetime") {
                                //$value = DateUtilities::format($value, 'Y-m-d H:i:s');
                                //$value = DateUtilities::format(DateUtilities::parseDate($value), 'Y-m-d H:i:s');
                            } else if ($type == "tinyint" || $type == "bit") {
                                $value = BooleanUtilities::parse($value); // == false ? 0 : 1;
                            }

                            $propertyValues[":$propertyName"] = $value;

                            $values = "$values :$propertyName, ";
                        }
                    }
                }
            }

            if (strlen($fields) > 0) {
                $fields = substr($fields, 0, strlen($fields) - 2);
            }

            if (strlen($values) > 0) {
                $values = substr($values, 0, strlen($values) - 2);
            }

            $command = $command . $fields . ") VALUES (" . $values . ")";

            $statement = ManagerConnection::getInstance()->prepare($command);

            $x = -1;
            foreach ($propertyValues as $value) {

                $name = $propertyNames[++$x];
                $value = $propertyValues[":$name"];

                $statement->bindValue(":$name", $value);
            }

            $statement->execute();

            $ret = $statement->errorInfo();

            if ($ret[2] != null) {
                throw new Exception($ret[2]);
            }
        } catch (Exception $ex) {
            throw new Exception($ex->getMessage());
        }

        return $ret[2];
    }

    public static function update($valueObjectBase, $expression) {

        $reflectionClass = new ReflectionClass($valueObjectBase);

        $annotation = ReflectionUtilities::getAnnotation($reflectionClass->getParentClass());

        //$tableName = StringUtilities::$EMPTY;

        $tableName = strtolower($annotation["@TableName"]);

        $command = "UPDATE $tableName SET ";

        $fields = StringUtilities::$EMPTY;

        $properties = $reflectionClass->getParentClass()->getProperties();

        foreach ($properties as $property) {

            $property->setAccessible(true);

            $annotation = ReflectionUtilities::getAnnotation($property);

            if (count($annotation) > 0) {

                $propertyName = $property->getName();

                if (isset($annotation["@ColumnName"])) {
                    $propertyName = $annotation["@ColumnName"];

                    $propertyName = trim($propertyName);

                    $value = $property->getValue($valueObjectBase);

                    $type = StringUtilities::$EMPTY;
                    if (isset($annotation["@Type"])) {
                        $type = strtolower($annotation["@Type"]);
                    }

                    if ($type === "int") {
                        $value = NumberUtilities::parseInt($value);

                        if (isset($annotation["@IsNull"])) {
                            if ($value == 0) {
                                $value = null;
                            }
                        }
                    } else if ($type === "char" || $type === "varchar") {
                        if (StringUtilities::isEmptyOrNull($value)) {
                            $value = null;
                        }
                    } else if ($type === "float" || $type === "decimal") {
                        //$value = NumberUtilities::parseFloat(NumberUtilities::format_number($value));
                        //$value = NumberUtilities::parseFloat(NumberUtilities::format_number($value));
                        $value = NumberUtilities::parseFloat($value);
                        
                    } else if ($type === "date") {
                        //$value = DateUtilities::format($value, 'Y-m-d');
                        //$value = DateUtilities::format(DateUtilities::parseDate($value), 'Y-m-d');
                        
                    } else if ($type === "datetime") {
                        //$value = DateUtilities::format($value, 'Y-m-d H:i:s');
                        //$value = DateUtilities::format(DateUtilities::parseDate($value), 'Y-m-d H:i:s');
                        
                    } else if ($type === "tinyint" || $type == "bit") {
                        $value = BooleanUtilities::parse($value); // == false ? 0 : 1;
                    }

                    if (!isset($annotation["@IsKey"])) {

                        if (!isset($annotation["@OneToMany"])) {
                            $propertyNames[] = $propertyName;

                            $fields = "$fields $propertyName=:$propertyName, ";

                            $propertyValues[":$propertyName"] = $value;
                        }
                    } else {
                        if (isset($annotation["@IsStoreField"])) {
                            $expression = $propertyName . "='" . $_SESSION["STORE"] . "'" . (($expression != null) ? " AND " . $expression : "");
                        } else {
                            $expression = (($expression != null) ? $expression . " AND " : "") . $propertyName . "='" . $value . "'";
                        }
                    }
                }
            }
        }

        if (strlen($fields) > 0) {
            $fields = substr($fields, 0, strlen($fields) - 2);
        }

        $command = "$command $fields ";

        $command = "$command WHERE $expression";

        $statement = ManagerConnection::getInstance()->prepare($command);

        $x = -1;
        foreach ($propertyValues as $value) {

            $name = $propertyNames[++$x];
            $value = $propertyValues[":$name"];

            $statement->bindValue(":$name", $value);
        }

        $statement->execute();

        $ret = $statement->errorInfo();

        if ($ret[2] != null) {
            throw new Exception($ret[2]);
        }

        return $ret[2];
    }

    public static function delete($valueObjectBase, $expression) {

//        if (is_string($valueObjectBase)) {
//            $valueObjectBase = new $valueObjectBase();
//        }

        $reflectionClass = new ReflectionClass($valueObjectBase);

        $annotation = ReflectionUtilities::getAnnotation($reflectionClass->getParentClass());

        $tableName = StringUtilities::$EMPTY;

        if (isset($annotation["@TableName"])) {
            $tableName = strtolower($annotation["@TableName"]);
        }

        $exp = "";

        $properties = $reflectionClass->getParentClass()->getProperties();

        foreach ($properties as $property) {

            $property->setAccessible(true);

            $value = $property->getValue($valueObjectBase);

            $annotation = ReflectionUtilities::getAnnotation($property);

            if (count($annotation) > 0) {

                $propertyName = $property->getName();

                if (isset($annotation["@ColumnName"])) {

                    if (!isset($annotation["@OneToMany"])) {
                        $propertyName = $annotation["@ColumnName"];

                        $propertyName = trim($propertyName);

                        $fields = $fields . $propertyName . ", ";
                    }
                }

                if (isset($annotation["@IsKey"])) {
                    if (isset($annotation["@IsStoreField"])) {
                        $exp = $propertyName . "='" . $_SESSION["STORE"] . "'" . (($exp != null) ? " AND " . $exp : "");
                    } else {
                        $exp = (($exp != null) ? $exp . " AND " : "") . $propertyName . "='" . $value . "'";
                    }
                }
            }
        }

        $command = "DELETE FROM $tableName ";

        if ($expression != null) {
            $exp = $expression;
        }

        $command = "$command WHERE $exp";

        $statement = ManagerConnection::getInstance()->prepare($command);

        $statement->execute();

        $ret = $statement->errorInfo();

        if ($ret[2] != null) {
            throw new Exception($ret[2]);
        }

        return $ret[2];
    }

    public static function find($valueObjectBase, $expression) {

        if (is_string($valueObjectBase)) {
            $valueObjectBase = new $valueObjectBase();
        }

        $reflectionClass = new ReflectionClass($valueObjectBase);

        $annotation = ReflectionUtilities::getAnnotation($reflectionClass->getParentClass());

        $tableName = StringUtilities::$EMPTY;

        if (isset($annotation["@TableName"])) {
            $tableName = strtolower($annotation["@TableName"]);
        }

        $command = "SELECT ";

        $fields = StringUtilities::$EMPTY;

        $properties = $reflectionClass->getParentClass()->getProperties();

        $exp = "";

        foreach ($properties as $property) {

            $property->setAccessible(true);

            $value = $property->getValue($valueObjectBase);

            $annotation = ReflectionUtilities::getAnnotation($property);

            if (count($annotation) > 0) {

                $propertyName = lcfirst($property->getName());

                if (isset($annotation["@ColumnName"])) {

                    if (!isset($annotation["@OneToMany"])) {
                        $propertyName = $annotation["@ColumnName"];

                        $propertyName = trim($propertyName);

                        $fields = $fields . $propertyName . ", ";
                    }
                }

                if (isset($annotation["@IsKey"])) {
                    if (isset($annotation["@IsStoreField"])) {
                        $exp = $propertyName . "='" . $_SESSION["STORE"] . "'" . (($exp != null) ? " AND " . $exp : "");
                    } else {
                        $exp = (($exp != null) ? $exp . " AND " : "") . $propertyName . "='" . $value . "'";
                    }
                }
            }
        }

        if (strlen($fields) > 0) {
            $fields = substr($fields, 0, strlen($fields) - 2);
        }

        $command = "$command $fields FROM $tableName ";

        if ($expression != null) {
            $exp = $expression;
        }

        $command = "$command WHERE $exp";

        $statement = ManagerConnection::getInstance()->prepare($command);

        $statement->execute();

        $ret = $statement->errorInfo();

        if ($ret[2] == null) {
            $ret = $statement->fetchAll(PDO::FETCH_ASSOC);

            if (count($ret) != 0) {

                foreach ($properties as $property) {
                    $property->setAccessible(true);

                    $annotation = ReflectionUtilities::getAnnotation($property);

                    if (count($annotation) > 0) {

                        //$propertyName = lcfirst($property->getName());
                        $propertyName = lcfirst($property->getName());

                        if (isset($annotation["@ColumnName"])) {
                            $propertyName = $annotation["@ColumnName"];

                            $propertyName = trim($propertyName);

                            $value = $ret[0][$propertyName];

                            $type = StringUtilities::$EMPTY;
                            if (isset($annotation["@Type"])) {
                                $type = strtolower($annotation["@Type"]);
                            }

                            if ($type == "int") {
                                //$value = NumberUtilities::parseInt($value);
                                $value = intval($value);
                            } else if ($type === "varchar") {
                                
                            } else if ($type === "float" || $type === "decimal") {
                                //$value = NumberUtilities::parseFloat(NumberUtilities::format_number($value));
                                //$value = NumberUtilities::parseFloat($value);
                                //$value = floatval($value);
                            } else if ($type === "date") {
                                //$value = DateUtilities::format($value, 'Y-m-d');
                            } else if ($type === "datetime") {
                                //$value = DateUtilities::format($value, 'Y-m-d H:i:s');
                            } else if ($type == "tinyint" || $type == "bit") {
                                //$value = boolval($value);
                                $value = BooleanUtilities::parse($value); // == false ? 0 : 1;
                            }
                            
                            $property->setValue($valueObjectBase, $value);
                            
                            if(lcfirst($property->getName()) !== $property->getName()) {
                                $valueObjectBase->{lcfirst($property->getName())} = $property->getValue($valueObjectBase);
                                unset($valueObjectBase->{$property->getName()});
                            }
                        }
                    }
                }

                $ret = $valueObjectBase;
                
            } else {

                $ret = null;
            }
        } else {
            throw new Exception($ret[2]);
        }

        return $ret;
    }

    public static function getList($valueObjectBase, $expression) {

        $reflectionClass = new ReflectionClass($valueObjectBase);

        $annotation = ReflectionUtilities::getAnnotation($reflectionClass->getParentClass());

        $tableName = StringUtilities::$EMPTY;

        if (isset($annotation["@TableName"])) {
            $tableName = strtolower($annotation["@TableName"]);
        }

        $command = "SELECT ";

        $fields = StringUtilities::$EMPTY;

        $properties = $reflectionClass->getParentClass()->getProperties();

        foreach ($properties as $property) {

            $property->setAccessible(true);

            $annotation = ReflectionUtilities::getAnnotation($property);

            if (count($annotation) > 0) {

                $propertyName = lcfirst($property->getName());

                if (isset($annotation["@ColumnName"])) {
                    $columnName = $annotation["@ColumnName"];

                    $columnName = trim($columnName);

                    $fields = $fields . " $columnName AS $propertyName, ";
                }
            }
        }

        if (strlen($fields) > 0) {
            $fields = substr($fields, 0, strlen($fields) - 2);
        }

        $command = "$command $fields FROM $tableName ";

        if (!StringUtilities::isEmptyOrNull($expression)) {
            $command = "$command WHERE $expression";
        }

        $connection = ManagerConnection::getInstance();

        $statement = $connection->prepare($command);

        $statement->execute();

        $ret = $statement->errorInfo();

        if ($ret[0] == '0000') {
            $rows = $statement->fetchAll(PDO::FETCH_ASSOC);
        } else {

            $rows = $ret[2];
        }

        return $rows;
    }

    public static function getListBySelect($expression) {
        try {

            $connection = ManagerConnection::getInstance();

            $statement = $connection->prepare($expression);

            $statement->execute();

            $ret = $statement->errorInfo();

            if ($ret[2] != null) {
                throw new Exception($ret[2]);
            }

            $ret = $statement->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            throw new Exception($ex->getMessage());
        }

        return $ret;
    }

    public static function execute($expression) {

        $command = $expression;

        $statement = ManagerConnection::getInstance()->prepare($command);

        $statement->execute();

        $ret = $statement->errorInfo();

        if ($ret[2] != null) {
            throw new Exception($ret[2]);
        }

        return $ret[2];
    }

}
