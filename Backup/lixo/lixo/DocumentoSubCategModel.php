<?php

/**
 * @TableName=quaap
 */
class DocumentoSubCategModel extends ValueObjectBase implements JsonSerializable {
    
    /**
     * @ColumnName=QUAAP_ID
     * @Description=Id
     * @Type=char
     * @Size=36
     * @IsRequired
     * @IsKey
     * @IsUUID
     */    
    public $QUAAP_ID;
    
    /**
     * @ColumnName=QUAAP_FILIAL
     * @Description=Filial
     * @Type=int
     * @Size=11
     */
    public $QUAAP_FILIAL;    
    
    /**
     * @ColumnName=QUAAP_NUMERO
     * @Description=Número
     * @Type=varchar
     * @Size=10
     * @IsRequired
     * @IsAutoIncrement 
     */
    public $QUAAP_NUMERO;

    /**
     * @ColumnName=QUAAP_DESCRICAO
     * @Description=Descrição
     * @Type=varchar
     * @Size=50
     * @IsRequired
     */
    public $QUAAP_DESCRICAO;
    
    /**
     * @ColumnName=QUAAP_CATEG_ID
     * @Description=Categoria
     * @Type=char
     * @Size=36
     */    
    public $QUAAP_CATEG_ID;

    /**
     * @ColumnName=QUAAP_INATIVO
     * @Description=Inativo
     * @Type=tinyint
     * @Size=1
     */    
    public $QUAAP_INATIVO;
    
    public function jsonSerialize() { return get_object_vars($this);}
}
