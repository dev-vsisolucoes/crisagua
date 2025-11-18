<?php

/**
 * @TableName=ctrah
 */
class ContratoItemLeituraModel extends ValueObjectBase implements JsonSerializable {
    
    /**
     * @ColumnName=CTRAH_ID
     * @Description=Id
     * @Type=varchar
     * @Size=36
     * @IsRequired
     * @IsKey
     * @IsUUID
     */
    public $CTRAH_ID;
    
    /**
     * @ColumnName=CTRAH_CONTRATO_ITEM_ID
     * @Description=Item
     * @Type=varchar
     * @Size=36
     */
    public $CTRAH_CONTRATO_ITEM_ID;

    /**
     * @ColumnName=CTRAH_DATA_LEITURA
     * @Description=Data da leitura
     * @Type=date
     * @Size=10
     */
    public $CTRAH_DATA_LEITURA;    
    
    /**
     * @ColumnName=CTRAH_MES_REF
     * @Description=Mês de Referência
     * @Type=varchar
     * @Size=7
     */
    public $CTRAH_MES_REF;
    
    /**
     * @ColumnName=CTRAH_LEITURA_ANTERIOR
     * @Description=Leitura anterior
     * @Type=int
     * @Size=11
     */
    public $CTRAH_LEITURA_ANTERIOR;
    
    /**
     * @ColumnName=CTRAH_LEITURA_ATUAL
     * @Description=Leitura atual
     * @Type=int
     * @Size=11
     */
    public $CTRAH_LEITURA_ATUAL;  
    
    /**
     * @ColumnName=CTRAH_COPIAS_UTILIZADAS
     * @Description=Número de copias
     * @Type=int
     * @Size=11
     */
    public $CTRAH_COPIAS_UTILIZADAS;      

    public function jsonSerialize() { return get_object_vars($this);}
}
