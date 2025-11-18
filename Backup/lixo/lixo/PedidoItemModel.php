<?php

/**
 * @TableName=tbbq
 */
class PedidoItemModel extends ValueObjectBase implements JsonSerializable {

    /**
     * @ColumnName=BQ_FILIAL
     * @Description=Filial
     * @Type=int
     * @Size=10
     * @IsRequired
     * @IsKey
     * @IsStoreField
     */
    public $BQ_FILIAL;

    /**
     * @ColumnName=BQ_COD_PED
     * @Description=Código
     * @Type=varchar
     * @Size=10
     * @IsRequired
     * @IsKey
     * @IsAutoIncrement 
     */
    public $BQ_COD_PED;    

    /**
     * @ColumnName=BQ_TIPO_CAD
     * @Description=Tipo
     * @Type=varchar
     * @Size=1
     * @IsRequired
     */
    public $BQ_TIPO_CAD;    
    
    /**
     * @ColumnName=BQ_TIPO_CAD
     * @Description=Tipo
     * @Type=varchar
     * @Size=1
     * @IsRequired
     */    
    public $BQ_ITEM;

    /**
     * @ColumnName=BQ_TIPO_CAD
     * @Description=Tipo
     * @Type=varchar
     * @Size=1
     * @IsRequired
     */
    public $BQ_SEQ;

    /**
     * @ColumnName=BQ_TIPO_CAD
     * @Description=Tipo
     * @Type=varchar
     * @Size=1
     * @IsRequired
     */
    public $BQ_COD_PRODUTO;

    /**
     * @ColumnName=BQ_TIPO_CAD
     * @Description=Tipo
     * @Type=varchar
     * @Size=1
     * @IsRequired
     */
    public $BQ_QTD_TOTAL;

    public function jsonSerialize() { return get_object_vars($this);}
}