<?php

/**
 * @TableName=sysah
 */
class ParameterVO extends ValueObjectBase {

    /**
     * @ColumnName=SYSAH_ID
     * @Description=Id
     * @Type=varchar
     * @Size=36
     * @IsRequired
     * @IsKey
     * @IsUUID
     */
    public $Id;

    /**
     * @ColumnName=SYSAH_STORE
     * @Description=Id
     * @Type=varchar
     * @Size=10
     * @IsStoreField
     */
    public $Store;

    /**
     * @ColumnName=SYSAH_CODE
     * @Description=Código
     * @Type=int
     * @Size=11
     * @IsRequired
     * @IsAutoIncrement 
     */
    public $Code;

    /**
     * @ColumnName=SYSAH_NAME
     * @Description=Nome
     * @Type=varchar
     * @Size=50
     * @IsRequired
     */
    public $Name;

    /**
     * @ColumnName=SYSAH_DESCRIPTION
     * @Description=Descrição
     * @Type=varchar
     * @Size=255
     */
    public $Description;

    /**
     * @ColumnName=SYSAH_VALUE
     * @Description=Valor
     * @Type=text
     */
    public $Value;

}
