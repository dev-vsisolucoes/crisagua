<?php

/**
 * @TableName=venag
 */
class TabelaPrecoItemModel extends ValueObjectBase implements JsonSerializable {

    /**
     * @ColumnName=VENAG_ID
     * @Description=Id.
     * @Type=varchar
     * @Size=36
     * @IsRequired
     * @IsKey
     * @IsUUID
     */
    public $VENAG_ID;     

    /**
     * @ColumnName=VENAG_FILIAL_ID
     * @Description=Filial
     * @Type=int
     * @Size=10
     * @IsRequired
     * @IsStoreField
     */
    public $VENAG_FILIAL_ID;
    
    /**
     * @ColumnName=VENAG_TABELA_ID
     * @Description=Id. Tabela
     * @Type=varchar
     * @Size=36
     * @IsRequired
     */
    public $VENAG_TABELA_ID;    

    /**
     * @ColumnName=VENAG_PRODUTO_ID
     * @Description=Produto
     * @Type=varchar
     * @Size=36
     * @IsRequired
     */
    public $VENAG_PRODUTO_ID;    

    /**
     * @ColumnName=VENAG_PRECO
     * @Description=Preço
     * @Type=float
     * @Size=20
     */
    public $VENAG_PRECO;     
    
    public function jsonSerialize() { return get_object_vars($this);}
}