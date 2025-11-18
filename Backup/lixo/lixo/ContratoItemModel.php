<?php

/**
 * @TableName=ctrag
 */
class ContratoItemModel extends ValueObjectBase implements JsonSerializable {
    
    /**
     * @ColumnName=CTRAG_ID
     * @Description=
     * @Type=varchar
     * @Size=36
     * @IsRequired
     * @IsKey
     * @IsUUID
     */
    public $CTRAG_ID;
    
    /**
     * @ColumnName=CTRAG_CONTRATO_ID
     * @Description=
     * @Type=varchar
     * @Size=36
     */
    public $CTRAG_CONTRATO_ID;

    /**
     * @ColumnName=CTRAG_PRODUTO_ID
     * @Description=
     * @Type=varchar
     * @Size=255
     */
    public $CTRAG_PRODUTO_ID;    
    
    /**
     * @ColumnName=CTRAG_NUM_COPIAS
     * @Description=
     * @Type=int
     * @Size=11
     */
    public $CTRAG_NUM_COPIAS;
    
    /**
     * @ColumnName=CTRAG_VALOR_UNIT
     * @Description=
     * @Type=float
     * @Size=20
     */
    public $CTRAG_VALOR_UNIT;  
    
    /**
     * @ColumnName=CTRAG_VALOR_TOTAL
     * @Description=
     * @Type=float
     * @Size=20
     */
    public $CTRAG_VALOR_TOTAL;      

    public function jsonSerialize() { return get_object_vars($this);}
}
