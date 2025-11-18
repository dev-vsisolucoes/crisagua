<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * @TableName=sys_user
 */
class UsuarioModel_Old extends ValueObjectBase implements JsonSerializable {
    
    /**
     * @ColumnName=Id
     * @Description=
     * @Type=int
     * @Size=11
     * @IsRequired
     * @IsKey
     * @IsStoreField
     */     
    public $Id;    
    
    /**
     * @ColumnName=Store
     * @Description=
     * @Type=int
     * @Size=11
     * @IsRequired
     * @IsKey
     */       
    public $Store;   
    
    /**
     * @ColumnName=Level
     * @Description=
     * @Type=int
     * @Size=11
     */       
    public $Level;      
    
    /**
     * @ColumnName=UserName
     * @Description=
     * @Type=varchar
     * @Size=50
     */        
    public $UserName;    
    
    /**
     * @ColumnName=PassWord
     * @Description=
     * @Type=varchar
     * @Size=50
     */        
    public $PassWord;     
    
    /**
     * @ColumnName=Enviroment
     * @Description=
     * @Type=text
     * @Size=5000
     */        
    public $Enviroment;  
    
    /**
     * @ColumnName=PartnerId
     * @Description=
     * @Type=varchar
     * @Size=10
     */        
    public $PartnerId;      

    /**
     * @ColumnName=PartnerType
     * @Description=
     * @Type=varchar
     * @Size=2
     */        
    public $PartnerType;  
    
    /**
     * @ColumnName=ProfileId
     * @Description=
     * @Type=varchar
     * @Size=10
     */        
    public $ProfileId;   
    
    /**
     * @ColumnName=Inactive
     * @Description=
     * @Type=tinyint
     * @Size=1
     */        
    public $Inactive;       
    
    public function jsonSerialize() { return get_object_vars($this);}
}