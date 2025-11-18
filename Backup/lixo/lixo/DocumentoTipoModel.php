<?php

/**
 * @TableName=quaan
 */
class DocumentoTipoModel extends ValueObjectBase implements JsonSerializable {
    
    /**
     * @ColumnName=QUAAN_ID
     * @Description=Id
     * @Type=char
     * @Size=36
     * @IsRequired
     * @IsKey
     * @IsUUID
     */    
    public $QUAAN_ID;
    
    /**
     * @ColumnName=QUAAN_FILIAL
     * @Description=Filial
     * @Type=int
     * @Size=11
     */
    public $QUAAN_FILIAL;    
    
    /**
     * @ColumnName=QUAAN_NUMERO
     * @Description=Número
     * @Type=varchar
     * @Size=10
     * @IsRequired
     * @IsAutoIncrement 
     */
    public $QUAAN_NUMERO;

    /**
     * @ColumnName=QUAAN_DESCRICAO
     * @Description=Descrição
     * @Type=varchar
     * @Size=50
     * @IsRequired
     */
    public $QUAAN_DESCRICAO;
    
    /**
     * @ColumnName=QUAAN_TAMANHO
     * @Description=Tamanho
     * @Type=int
     * @Size=11
     */
    public $QUAAN_TAMANHO;

    /**
     * @ColumnName=QUAAN_INATIVO
     * @Description=Inativo
     * @Type=tinyint
     * @Size=1
     */    
    public $QUAAN_INATIVO;
    
    public function jsonSerialize() { return get_object_vars($this);}
}
