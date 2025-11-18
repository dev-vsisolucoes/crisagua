<?php

/**
 * @TableName=geraf
 */
class DepartamentoModel extends ValueObjectBase implements JsonSerializable {
    
    /**
     * @ColumnName=GERAF_ID
     * @Description=Id
     * @Type=char
     * @Size=36
     * @IsRequired
     * @IsKey
     * @IsUUID
     */    
    public $GERAF_ID;
    
    /**
     * @ColumnName=GERAF_FILIAL_COD
     * @Description=Filial
     * @Type=int
     * @Size=11
     */
    public $GERAF_FILIAL_COD;    
    
    /**
     * @ColumnName=GERAF_NUMERO
     * @Description=Número
     * @Type=varchar
     * @Size=10
     * @IsRequired
     * @IsAutoIncrement 
     */
    public $GERAF_NUMERO;

    /**
     * @ColumnName=GERAF_DESCRICAO
     * @Description=Descrição
     * @Type=varchar
     * @Size=50
     * @IsRequired
     */
    public $GERAF_DESCRICAO;
    
    /**
     * @ColumnName=GERAF_INATIVO
     * @Description=Inativo
     * @Type=tinyint
     * @Size=1
     */    
    public $GERAF_INATIVO;
    
    public function jsonSerialize() { return get_object_vars($this);}
}
