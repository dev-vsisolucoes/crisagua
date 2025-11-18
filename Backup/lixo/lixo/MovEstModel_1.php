<?php

/**
 * @TableName=tbha
 */
class MovEstModel extends ValueObjectBase implements JsonSerializable {

//    /**
//     * @ColumnName=HA_ID
//     * @Description=Id
//     * @Type=char
//     * @Size=36
//     * @IsRequired
//     * @IsKey
//     * @IsUUID
//     */    
//    public $HA_ID;
//    
    /**
     * @ColumnName=HA_FILIAL
     * @Description=Filial
     * @Type=int
     * @Size=11
     * @IsStoreField
     */
    public $HA_FILIAL;

    /**
     * @ColumnName=HA_CODIGO
     * @Description=Id
     * @Type=varchar
     * @Size=10
     */
    public $HA_CODIGO;

    /**
     * @ColumnName=HA_DOC
     * @Description=Documento
     * @Type=varchar
     * @Size=30
     */
    public $HA_DOC;    
    
    /**
     * @ColumnName=HA_ITEM
     * @Description=Item
     * @Type=int
     * @Size=11
     */
    public $HA_ITEM;    
    
    /**
     * @ColumnName=HA_DT_MOV
     * @Description=Data do movimento
     * @Type=datetime
     * @Size=20
     */    
    public $HA_DT_MOV;
    
    /**
     * @ColumnName=HA_TIPO_EST
     * @Description=Tipo de Estoque
     * @Type=varchar
     * @Size=2
     */
    public $HA_TIPO_EST;
    
    /**
     * @ColumnName=HA_HISTORICO
     * @Description=Histórico
     * @Type=varchar
     * @Size=1000
     */
    public $HA_HISTORICO;      
    
    /**
     * @ColumnName=HA_TP_MOV
     * @Description=Tipo de movimento
     * @Type=varchar
     * @Size=1
     */
    public $HA_TP_MOV;
    
    /**
     * @ColumnName=HA_MODO    
     * @Description=Modo
     * @Type=varchar
     * @Size=1
     */
    public $HA_MODO;
    
    /**
     * @ColumnName=HA_COD_PRODUTO    
     * @Description=Produto
     * @Type=varchar
     * @Size=36
     */
    public $HA_COD_PRODUTO;
    
    /**
     * @ColumnName=HA_QTD    
     * @Description=Qtd do Movimento
     * @Type=float
     * @Size=20
     */
    public $HA_QTD;   
    
    /**
     * @ColumnName=HA_QTD_REST    
     * @Description=Qtd. Restante
     * @Type=float
     * @Size=20
     */
    public $HA_QTD_REST;      
    
    /**
     * @ColumnName=HA_CUSTO    
     * @Description=Custo
     * @Type=float
     * @Size=20
     */
    public $HA_CUSTO;      
    
    /**
     * @ColumnName=HA_COD_LOCAL    
     * @Description=Local
     * @Type=varchar
     * @Size=36
     */
    public $HA_COD_LOCAL;  
    
    /**
     * @ColumnName=HA_STATUS        
     * @Description=Status
     * @Type=varchar
     * @Size=2
     */
    public $HA_STATUS;  
    
    public $produtoBO;
    
    public function jsonSerialize() { return get_object_vars($this);}
}
