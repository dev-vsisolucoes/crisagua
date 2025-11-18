<?php

/**
 * @TableName=sysat
 */
class EventModel extends ValueObjectBase implements JsonSerializable {
//class EventVO extends ValueObjectBase {

    /**
     * @ColumnName=SYSAT_ID
     * @Description=Id
     * @Type=varchar
     * @Size=36
     * @IsRequired
     * @IsKey
     * @IsUUID
     */
    public $Id;

    /**
     * @ColumnName=SYSAT_STORE
     * @Description=Filial
     * @Type=int
     * @Size=11
     */
    public $Store;
    
    /**
     * @ColumnName=SYSAT_CODE
     * @Description=Código
     * @Type=int
     * @Size=11
     * @IsRequired
     * @IsAutoIncrement 
     */
    public $Code;
    
    /**
     * @ColumnName=SYSAT_NUMBER
     * @Description=Número
     * @Type=varchar
     * @Size=10
     */
    public $Number;    
    
    /**
     * @ColumnName=SYSAT_TYPE
     * @Description=Tipo
     * @Type=int
     * @Size=11
     */
    public $Type;

    /**
     * @ColumnName=SYSAT_DATETIME
     * @Description=Data
     * @Type=datetime
     * @IsRequired
     */
    public $DateTime;    
    
    /**
     * @ColumnName=SYSAT_EVENT
     * @Description=Evento
     * @Type=text
     * @IsRequired
     */
    public $Event;  
    
    /**
     * @ColumnName=SYSAT_HASH
     * @Description=Hash
     * @Type=varchar
     * @Size=36
     */
    public $Hash;
    
    /**
     * @ColumnName=SYSAT_STATUS
     * @Description=Status
     * @Type=varchar
     * @Size=2
     * @IsRequired
     */
    public $Status;
    
    /**
     * @ColumnName=SYSAT_STATUS_REASON
     * @Description=Status Motivo
     * @Type=text
     */
    public $StatusReason;     
    
    /**
     * @ColumnName=SYSAT_STATUS_DETAIL
     * @Description=Status Detalhes
     * @Type=text
     */
    public $StatusDetail;    
    
    public function jsonSerialize() { return get_object_vars($this);}
}
    
