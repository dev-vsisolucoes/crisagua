<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * @TableName=idioma
 */
class IdiomaModel extends ValueObjectBase implements JsonSerializable {
    
    /**
     * @ColumnName=FILIAL
     * @Description=Filial
     * @Type=int
     * @Size=11
     * @IsRequired
     * @IsKey
     * @IsStoreField
     */     
    public $FILIAL=1;
    
    /**
     * @ColumnName=COD_IDIOMA
     * @Description=Código
     * @Type=varchar
     * @Size=10
     * @IsRequired
     * @IsAutoIncrement  
     * @IsKey
     */       
    public $CODIGO;
    
    /**
     * @ColumnName=DESCRICAO
     * @Description=Descrição
     * @Type=varchar
     * @Size=100
     * @IsRequired
     */       
    public $DESCRICAO;    
    
    public function jsonSerialize() { return get_object_vars($this);}
}