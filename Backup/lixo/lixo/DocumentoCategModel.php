<?php

/**
 * @TableName=quaao
 */
class DocumentoCategModel extends ValueObjectBase implements JsonSerializable {
    
    /**
     * @ColumnName=QUAAO_ID
     * @Description=Id
     * @Type=char
     * @Size=36
     * @IsRequired
     * @IsKey
     * @IsUUID
     */    
    public $QUAAO_ID;
    
    /**
     * @ColumnName=QUAAO_FILIAL
     * @Description=Filial
     * @Type=int
     * @Size=11
     */
    public $QUAAO_FILIAL;    
    
    /**
     * @ColumnName=QUAAO_NUMERO
     * @Description=Número
     * @Type=varchar
     * @Size=10
     * @IsRequired
     * @IsAutoIncrement 
     */
    public $QUAAO_NUMERO;

    /**
     * @ColumnName=QUAAO_DESCRICAO
     * @Description=Descrição
     * @Type=varchar
     * @Size=50
     * @IsRequired
     */
    public $QUAAO_DESCRICAO;
    
    /**
     * @ColumnName=QUAAO_TIPO_ID
     * @Description=Tipo
     * @Type=char
     * @Size=36
     */    
    public $QUAAO_TIPO_ID;

    /**
     * @ColumnName=QUAAO_INATIVO
     * @Description=Inativo
     * @Type=tinyint
     * @Size=1
     */    
    public $QUAAO_INATIVO;
    
    public function jsonSerialize() { return get_object_vars($this);}
}
