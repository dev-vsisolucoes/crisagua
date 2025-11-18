<?php

/**
 * @TableName=esau
 */
class MovEstLocalModel extends ValueObjectBase implements JsonSerializable {

    /**
     * @ColumnName=ESAU_ID
     * @Description=Id
     * @Type=char
     * @Size=36
     * @IsRequired
     * @IsKey
     * @IsUUID
     */    
    public $ESAU_ID;
    
    /**
     * @ColumnName=ESAU_FILIAL
     * @Description=Filial
     * @Type=int
     * @Size=11
     * @IsStoreField
     */
    public $ESAU_FILIAL;

    /**
     * @ColumnName=ESAU_COD_LOCAL
     * @Description=Local
     * @Type=varchar
     * @Size=10
     * @IsRequired
     */
    public $ESAU_COD_LOCAL;

    /**
     * @ColumnName=ESAU_COD_PRODUTO
     * @Description=Produto
     * @Type=varchar
     * @Size=10
     * @IsRequired
     */
    public $ESAU_COD_PRODUTO;    
    
    /**
     * @ColumnName=ESAU_TIPO_PRODUTO
     * @Description=Tipo Produto
     * @Type=varchar
     * @Size=1
     * @IsRequired
     */
    public $ESAU_TIPO_PRODUTO;     
    
    /**
     * @ColumnName=ESAU_QTD
     * @Description=Qtd
     * @Type=float
     * @Size=20
     */
    public $ESAU_QTD;    
    
    public function jsonSerialize() { return get_object_vars($this);}
}
