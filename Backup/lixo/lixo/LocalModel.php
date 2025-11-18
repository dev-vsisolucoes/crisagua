<?php

/**
 * @TableName=tbaz
 */
class LocalModel extends ValueObjectBase implements JsonSerializable {
    
    /**
     * @ColumnName=AZ_ID
     * @Description=Id
     * @Type=char
     * @Size=36
     * @IsRequired
     * @IsKey
     * @IsUUID
     */    
    public $AZ_ID;
    
    /**
     * @ColumnName=AZ_FILIAL
     * @Description=Filial
     * @Type=int
     * @Size=11
     */
    public $AZ_FILIAL;    
    
    /**
     * @ColumnName=AZ_CODIGO
     * @Description=Número
     * @Type=varchar
     * @Size=10
     * @IsRequired
     * @IsAutoIncrement 
     */
    public $AZ_CODIGO;

    /**
     * @ColumnName=AZ_DESCRICAO
     * @Description=Descrição
     * @Type=varchar
     * @Size=50
     * @IsRequired
     */
    public $AZ_DESCRICAO;
    
    /**
     * @ColumnName=AZ_INATIVO
     * @Description=Inativo
     * @Type=tinyint
     * @Size=1
     */    
    public $AZ_INATIVO;
    
    public function jsonSerialize() { return get_object_vars($this);}
}
