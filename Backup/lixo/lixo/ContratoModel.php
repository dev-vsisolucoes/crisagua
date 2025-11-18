<?php

/**
 * @TableName=ctraf
 */
class ContratoModel extends ValueObjectBase implements JsonSerializable {

    /**
     * @ColumnName=CTRAF_ID
     * @Description=Id
     * @Type=varchar
     * @Size=36
     * @IsRequired
     * @IsKey
     * @IsUUID
     */
    public $CTRAF_ID;

    /**
     * @ColumnName=CTRAF_FILIAL_COD
     * @Description=Filial
     * @Type=int
     * @Size=11
     * @IsStoreField
     */
    public $CTRAF_FILIAL_COD;

    /**
     * @ColumnName=CTRAF_NUMERO
     * @Description=Número
     * @Type=varchar
     * @Size=10
     * @IsRequired
     */
    public $CTRAF_NUMERO;

    /**
     * @ColumnName=CTRAF_CLIENTE
     * @Description=Cliente
     * @Type=varchar
     * @Size=255
     * @IsRequired
     */
    public $CTRAF_CLIENTE;

    /**
     * @ColumnName=CTRAF_VIGENCIA_DT_INICIO
     * @Description=Data inicio da vigência
     * @Type=date
     * @Size=10
     * @IsRequired
     */
    public $CTRAF_VIGENCIA_DT_INICIO;

    /**
     * @ColumnName=CTRAF_VIGENCIA_DT_FIM
     * @Description=Data Final da vigência
     * @Type=date
     * @Size=10
     * @IsRequired
     */
    public $CTRAF_VIGENCIA_DT_FIM;

    /**
     * @ColumnName=CTRAF_PERIODICIDADE
     * @Description=Periodicidade
     * @Type=varchar
     * @Size=2
     * @IsRequired
     */
    public $CTRAF_PERIODICIDADE;

    /**
     * @ColumnName=CTRAF_STATUS
     * @Description=Status
     * @Type=varchar
     * @Size=2
     * @IsRequired
     */
    public $CTRAF_STATUS;
    
    public $ContratoItemBOList;

    public function jsonSerialize() { return get_object_vars($this);}
}
