<?php

/**
 * @TableName=quaac
 */
class ClassificacaoModel extends ValueObjectBase implements JsonSerializable {
    /**
     * @ColumnName=QUAAC_COD_FILIAL
     * @Description=Filial
     * @Type=int
     * @Size=11
     * @IsRequired
     * @IsKey
     * @IsStoreField
     */    
    public $QUAAC_COD_FILIAL;
    
    /**
     * @ColumnName=QUAAC_CODIGO
     * @Description=Código
     * @Type=int
     * @Size=11
     * @IsRequired
     * @IsKey
     * @IsAutoIncrement  
     */    
    public $QUAAC_CODIGO;
    
    /**
     * @ColumnName=QUAAC_DESCRICAO
     * @Description=Descrição
     * @Type=varchar
     * @Size=50
     * @IsRequired
     */    
    public $QUAAC_DESCRICAO;

    public function jsonSerialize() { return get_object_vars($this);}
}