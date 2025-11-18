<?php

class CustomUtilities {

    public static function getAutoIncrement($store, $tableName) {

        if ($store == null) {
            $store = 12;
        }

        $command = "SELECT SYSAB_COUNTER FROM sysab WHERE SYSAB_COMPANY_ID=:SYSAB_COMPANY_ID AND SYSAB_TABLE=:SYSAB_TABLE";

        $statement = ManagerConnection::getInstance()->prepare($command);

        $statement->bindValue(":SYSAB_COMPANY_ID", $store);
        $statement->bindValue(":SYSAB_TABLE", $tableName);

        $statement->execute();

        $row = $statement->fetchAll(PDO::FETCH_ASSOC);

        $ret = 1;

        if (count($row) == 0) {

            $command = "INSERT INTO sysab(SYSAB_ID, SYSAB_COMPANY_ID, SYSAB_TABLE, SYSAB_COUNTER) VALUES(:SYSAB_ID, :SYSAB_COMPANY_ID, :SYSAB_TABLE, :SYSAB_COUNTER)";

            $statement = ManagerConnection::getInstance()->prepare($command);
            $statement->bindValue(":SYSAB_ID", uniqid());
        } else {

            $ret = $row[0]["SYSAB_COUNTER"] + 1;

            $command = "UPDATE sysab SET SYSAB_COUNTER=:SYSAB_COUNTER WHERE SYSAB_COMPANY_ID=:SYSAB_COMPANY_ID AND SYSAB_TABLE=:SYSAB_TABLE";

            $statement = ManagerConnection::getInstance()->prepare($command);
        }
        
        $statement->bindValue(":SYSAB_COMPANY_ID", $store);
        $statement->bindValue(":SYSAB_TABLE", $tableName);
        $statement->bindValue(":SYSAB_COUNTER", $ret);

        $statement->execute();

        return $ret;
    }

    public static function getParameterValue($parameterName) {

        $ret = null;

        $parameterBO = ManagerBO::findByExpression(new ParametroBO(), "SYSAH_NAME='$parameterName'");

        if ($parameterBO == null) {
            
        } else {
            $ret = $parameterBO->SYSAH_VALOR;
        }

        return $ret;
    }

}
