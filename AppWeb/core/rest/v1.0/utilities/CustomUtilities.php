<?php

class CustomUtilities{
    
    public static function getAutoIncrement($store, $tableName) {

        $command = "SELECT AA_VALOR FROM tbaa WHERE AA_FILIAL=:AA_FILIAL AND AA_CODIGO=:AA_CODIGO";

        $statement = ManagerConnection::getInstance()->prepare($command);

        $statement->bindValue(":AA_FILIAL", $store);
        $statement->bindValue(":AA_CODIGO", $tableName);

        $statement->execute();

        $row = $statement->fetchAll(PDO::FETCH_ASSOC);

        $ret = 1;

        if (count($row) == 0) {

            $command = "INSERT INTO tbaa(AA_FILIAL, AA_CODIGO, AA_VALOR) VALUES(:AA_FILIAL, :AA_CODIGO, :AA_VALOR)";
        } else {

            $ret = $row[0]["AA_VALOR"] + 1;

            $command = "UPDATE tbaa SET AA_VALOR=:AA_VALOR WHERE AA_FILIAL=:AA_FILIAL AND AA_CODIGO=:AA_CODIGO";
        }

        $statement = ManagerConnection::getInstance()->prepare($command);

        $statement->bindValue(":AA_FILIAL", $store);
        $statement->bindValue(":AA_CODIGO", $tableName);
        $statement->bindValue(":AA_VALOR", $ret);

        $statement->execute();

        return $ret;
    }    
    
    public static function getParameterValue($parameterName){
        $ret = null;
        
        $parameterBO = ManagerBO::findByExpression(new ParametroBO(), "SYSAH_NOME='$parameterName'");
        
        if($parameterBO == null){
            
        }else{
            $ret = $parameterBO->SYSAH_VALOR;
        }
        
        return $ret;
    }
}