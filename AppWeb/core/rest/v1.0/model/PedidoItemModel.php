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
     * @ColumnName=BQ_ITEM
     * @Description=Item
     * @Type=int
     * @Size=11
     * @IsRequired
     */    
    public $BQ_ITEM;

    /**
     * @ColumnName=BQ_SEQ
     * @Description=Sequência
     * @Type=int
     * @Size=11
     * @IsRequired
     */
    public $BQ_SEQ;

    /**
     * @ColumnName=BQ_COD_PRODUTO
     * @Description=Produto
     * @Type=varchar
     * @Size=36
     * @IsRequired
     */
    public $BQ_COD_PRODUTO;

     /**
     * @ColumnName=BQ_NUM_PRODUTO
     * @Description=Número produto
     * @Type=varchar
     * @Size=45
     */
    public $BQ_NUM_PRODUTO;
    
    /**
     * @ColumnName=BQ_QTD_TOTAL
     * @Description=Quantidade
     * @Type=float
     * @Size=20
     * @IsRequired
     */
    public $BQ_QTD_TOTAL;
    
    /**
     * @ColumnName=BQ_PRC_UNIT
     * @Description=Preço Unitário
     * @Type=float
     * @Size=20
     * @IsRequired
     */
    public $BQ_PRC_UNIT;
    
    /**
     * @ColumnName=BQ_PERC_IPI
     * @Description=%IPI
     * @Type=float
     * @Size=20
     */
    public $BQ_PERC_IPI;
    
    /**
     * @ColumnName=BQ_VL_IPI
     * @Description=Valor IPI
     * @Type=float
     * @Size=20
     */
    public $BQ_VL_IPI;
    
    
    /**
     * @ColumnName=BQ_PERC_ST
     * @Description=%ST
     * @Type=float
     * @Size=20
     */
    public $BQ_PERC_ST;
    
    /**
     * @ColumnName=BQ_VL_ST
     * @Description=Valor ST
     * @Type=float
     * @Size=20
     */
    public $BQ_VL_ST;       

    /**
     * @ColumnName=BQ_PRC_TOTAL
     * @Description=Preço Total
     * @Type=float
     * @Size=20
     * @IsRequired
     */
    public $BQ_PRC_TOTAL;   
    
    /**
     * @ColumnName=BQ_PESO_LIQUIDO
     * @Description=Peso Líquido
     * @Type=decimal
     * @Size=20
     */    
    public $BQ_PESO_LIQUIDO;
    
    /**
     * @ColumnName=BQ_PESO_BRUTO
     * @Description=Peso Bruto
     * @Type=decimal
     * @Size=20
     */     
    public $BQ_PESO_BRUTO;
    
    /**
     * @ColumnName=BQ_OBS
     * @Description=Observações
     * @Type=varchar
     * @Size=8000
     */
    public $BQ_OBS;

    public function jsonSerialize() { return get_object_vars($this);}
}