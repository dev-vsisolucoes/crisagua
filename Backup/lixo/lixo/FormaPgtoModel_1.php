<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * @TableName=fiaf
 */
class FormaPgtoModel extends ValueObjectBase implements JsonSerializable {
    
    /**
     * @ColumnName=FIAF_FILIAL
     * @Description=Filial
     * @Type=int
     * @Size=11
     * @IsRequired
     * @IsKey
     * @IsStoreField
     */     
    public $FIAF_FILIAL=1;
    
    /**
     * @ColumnName=FIAF_CODIGO
     * @Description=Código
     * @Type=varchar
     * @Size=10
     * @IsRequired
     * @IsKey
     * @IsAutoIncrement  
     */       
    public $FIAF_CODIGO;
    
    /**
     * @ColumnName=FIAF_TIPO_FORMA_PGTO
     * @Description=Tipo
     * @Type=varchar
     * @Size=2
     * @IsRequired
     */        
    public $FIAF_TIPO_FORMA_PGTO;
    
    /**
     * @ColumnName=FIAF_DESCRICAO
     * @Description=Descrição
     * @Type=varchar
     * @Size=255
     * @IsRequired
     */        
    public $FIAF_DESCRICAO;    
    
    /**
     * @ColumnName=FIAF_GERA_MOV_FIN
     * @Description=Gera movimento financeiro
     * @Type=tinyint
     * @Size=1
     */        
    public $FIAF_GERA_MOV_FIN;   
    
    /**
     * @ColumnName=FIAF_PER_INTEGRA_BANCO
     * @Description=Gera integração banco
     * @Type=tinyint
     * @Size=1
     */        
    public $FIAF_PER_INTEGRA_BANCO;     
    
    /**
     * @ColumnName=FIAF_ACEITA_PARCELA
     * @Description=Aceita parcelamento
     * @Type=tinyint
     * @Size=1
     */        
    public $FIAF_ACEITA_PARCELA;     
    
    /**
     * @ColumnName=FIAF_INATIVO
     * @Description=Inativo
     * @Type=tinyint
     * @Size=1
     */        
    public $FIAF_INATIVO;        
    
    public function jsonSerialize() { return get_object_vars($this);}
}