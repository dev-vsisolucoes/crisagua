<?php

/**
 * @TableName=tbab
 */
class CondPgtoModel extends ValueObjectBase implements JsonSerializable {
    
    /**
     * @ColumnName=AB_ID
     * @Description=Id
     * @Type=varchar
     * @Size=36
     * @IsRequired
     * @IsKey
     * @IsUUID
     */     
    public $AB_ID; 
    
    /**
     * @ColumnName=AB_FILIAL
     * @Description=Filial
     * @Type=int
     * @Size=10
     * @IsRequired
     * @IsStoreField
     */    
    public $AB_FILIAL;
    
    /**
     * @ColumnName=AB_COD_CON_PAG
     * @Description=Código
     * @Type=varchar
     * @Size=10
     * @IsRequired
     */    
    public $AB_COD_CON_PAG;
    
    /**
     * @ColumnName=AB_DES_CON_PAG
     * @Description=Descrição
     * @Type=varchar
     * @Size=255
     * @IsRequired
     */      
    public $AB_DES_CON_PAG;
    
    /**
     * @ColumnName=AB_FLO_1
     * @Description=Inativo
     * @Type=tinyint
     * @Size=1
     */        
    public $AB_FLO_1;  

 /**
     * @ColumnName=AB_QTD_PARCELAS
     * @Description=Inativo
     * @Type=int
     * @Size=11
     */        
    public $AB_QTD_PARCELAS;        
    
    
    
    public function jsonSerialize() { return get_object_vars($this);}
}
