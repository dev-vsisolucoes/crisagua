<?php

/**
 * @TableName=quaam
 */
class DocumentoLocalModel extends ValueObjectBase implements JsonSerializable {
    
    /**
     * @ColumnName=QUAAM_ID
     * @Description=Id
     * @Type=char
     * @Size=36
     * @IsRequired
     * @IsKey
     * @IsUUID
     */    
    public $QUAAM_ID;
    
    /**
     * @ColumnName=QUAAM_FILIAL_COD
     * @Description=Filial
     * @Type=int
     * @Size=11
     */
    public $QUAAM_FILIAL_COD;    
    
    /**
     * @ColumnName=QUAAM_NUMERO
     * @Description=Número
     * @Type=varchar
     * @Size=10
     * @IsRequired
     * @IsAutoIncrement 
     */
    public $QUAAM_NUMERO;

    /**
     * @ColumnName=QUAAM_DESCRICAO
     * @Description=Descrição
     * @Type=varchar
     * @Size=50
     * @IsRequired
     */
    public $QUAAM_DESCRICAO;
    
    /**
     * @ColumnName=QUAAM_INATIVO
     * @Description=Inativo
     * @Type=tinyint
     * @Size=1
     */    
    public $QUAAM_INATIVO;
    
    public function jsonSerialize() { return get_object_vars($this);}
}
