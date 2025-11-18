<?php

/**
 * @TableName=sysaq
 */
class UserVO extends ValueObjectBase {

    /**
     * @ColumnName=SYSAQ_ID
     * @Description=Id
     * @Type=varchar
     * @Size=36
     * @IsRequired
     * @IsKey
     * @IsUUID     
     */
    public $Id;

    /**
     * @ColumnName=SYSAQ_STORE
     * @Description=Filial
     * @Type=int
     * @Size=11
     * @IsStoreField
     */
    public $Store;

    /**
     * @ColumnName=SYSAQ_CODE
     * @Description=Código
     * @Type=int
     * @Size=11
     * @IsRequired
     * @IsAutoIncrement
     */
    public $Code;
    
    /**
     * @ColumnName=SYSAQ_NUMBER
     * @Description=Número
     * @Type=varchar
     * @Size=10
     * @IsRequired 
     * @IsAutoIncrement
     */
    public $Number;
    
     /**
     * @ColumnName=SYSAQ_TYPE
     * @Description=Tipo
     * @Type=varchar
     * @Size=2     
     */
    public $Type;
        
    /**
     * @ColumnName=SYSAQ_NAME
     * @Description=Nome
     * @Type=varchar
     * @Size=50
     * @IsRequired
     */
    public $Name;

     /**
     * @ColumnName=SYSAQ_EMAIL
     * @Description=Email
     * @Type=varchar
     * @Size=100
     */
    public $Email;      

    /**
     * @ColumnName=SYSAQ_USERNAME
     * @Description=Usuário
     * @Type=varchar
     * @Size=50
     * @IsRequired
     */
    public $Username;

    /**
     * @ColumnName=SYSAQ_PASSWORD
     * @Description=Senha
     * @Type=varchar
     * @Size=50
     */
    public $Password;      
    
    /**
     * @ColumnName=SYSAQ_INACTIVE
     * @Description=Inativo
     * @Type=tinyint
     * @Size=1
     */
    public $Inactive;  
}
