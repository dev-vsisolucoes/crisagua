<?php

/**
 * @TableName=sysah
 */
class ParametroModel extends ValueObjectBase implements JsonSerializable {

    /**
     * @ColumnName=SYSAH_ID
     * @Description=Id
     * @Type=varchar
     * @Size=36
     * @IsRequired
     * @IsKey
     * @IsUUID
     */
    public $SYSAH_ID;

    /**
     * @ColumnName=SYSAH_FILIAL_COD
     * @Description=Id
     * @Type=varchar
     * @Size=10
     */
    public $SYSAH_FILIAL_COD;

    /**
     * @ColumnName=SYSAH_NUMERO
     * @Description=Número
     * @Type=varchar
     * @Size=10
     * @IsRequired
     * @IsAutoIncrement 
     */
    public $SYSAH_NUMERO;

    /**
     * @ColumnName=SYSAH_NOME
     * @Description=Nome
     * @Type=varchar
     * @Size=50
     * @IsRequired
     */
    public $SYSAH_NOME;
    
    /**
     * @ColumnName=SYSAH_DESCRICAO
     * @Description=Descrição
     * @Type=varchar
     * @Size=255
     */
    public $SYSAH_DESCRICAO;      
    
    /**
     * @ColumnName=SYSAH_VALOR
     * @Description=Valor
     * @Type=text
     * @Size=8000
     */
    public $SYSAH_VALOR;        
  

    public function jsonSerialize() { return get_object_vars($this);}
}