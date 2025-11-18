<?php

/**
 * @TableName=tbbp
 */
class PedidoModel extends ValueObjectBase implements JsonSerializable {

    /**
     * @ColumnName=BP_FILIAL
     * @Description=Filial
     * @Type=int
     * @Size=10
     * @IsRequired
     * @IsKey
     * @IsStoreField
     */
    public $BP_FILIAL;

    /**
     * @ColumnName=BP_CODIGO
     * @Description=Código
     * @Type=varchar
     * @Size=10
     * @IsRequired
     * @IsKey
     * @IsAutoIncrement 
     */
    public $BP_CODIGO;    

    /**
     * @ColumnName=BP_TIPO_CAD
     * @Description=Tipo
     * @Type=varchar
     * @Size=1
     * @IsRequired
     */
    public $BP_TIPO_CAD;    
    
    /**
     * @ColumnName=BP_COD_CLI_FOR
     * @Description=Cliente
     * @Type=varchar
     * @Size=10
     * @IsRequired
     */
    public $BP_COD_CLI_FOR;
    
    /**
     * @ColumnName=BP_COD_COND_PGTO
     * @Description=Condições de Pagamento
     * @Type=varchar
     * @Size=10
     */
    public $BP_COD_COND_PGTO;
    
    /**
     * @ColumnName=BP_OBS
     * @Description=Observações
     * @Type=varchar
     * @Size=8000
     */
    public $BP_OBS;      
    
    /**
     * @ColumnName=BP_STATUS
     * @Description=Status
     * @Type=varchar
     * @Size=2
     */
    public $BP_STATUS;     
    
    /**
     * @ColumnName=BP_STATUS_MOTIVO
     * @Description=Situação do Status
     * @Type=text
     */
    public $BP_STATUS_MOTIVO;    
    
    public $clienteBO;

    public function jsonSerialize() { return get_object_vars($this);}
}