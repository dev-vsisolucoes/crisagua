<?php

/**
 * @TableName=usuag
 */
class ContatoVO extends ValueObjectBase {

    /**
     * @ColumnName=USUAG_ID
     * @Description=Id
     * @Type=varchar
     * @Size=36
     * @IsRequired
     * @IsKey
     * @IsUUID
     */
    public $Id;
    
    /**
     * @ColumnName=USUAG_FILIAL
     * @Description=Filial
     * @Type=int
     * @Size=11
     * @IsStoreField
     */    
    public $Filial;
    
    /**
     * @ColumnName=USUAG_CODIGO
     * @Description=Codigo
     * @Type=int
     * @Size=11
     * @IsRequired
     * @IsAutoIncrement  
     */
    public $Codigo;
    
    /**
     * @ColumnName=USUAG_NOME
     * @Description=Nome
     * @Type=VARCHAR
     * @Size=100
     * @IsRequired  
     */
    public $Nome;
    
    /**
     * @ColumnName=USUAG_EMAIL
     * @Description=Email
     * @Type=VARCHAR
     * @Size=100
     * @IsRequired  
     */
    public $Email;
    
    /**
     * @ColumnName=USUAG_FONE
     * @Description=Telefone
     * @Type=VARCHAR
     * @Size=20
     * @IsRequired  
     */
    
    public $Telefone;
    
    /**
     * @ColumnName=USUAG_INATIVO
     * @Description=INATIVO
     * @Type=tinyint
     * @Size=1
s     */
    public $Inativo;
}

