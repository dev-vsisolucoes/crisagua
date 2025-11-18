<?php

/**
 * @TableName=sysaq
 */
class UsuarioModel extends ValueObjectBase implements JsonSerializable {
    
    /**
     * @ColumnName=SYSAQ_ID
     * @Description=Id
     * @Type=varchar
     * @Size=36
     * @IsRequired
     * @IsKey
     * @IsUUID
     */     
    public $SYSAQ_ID; 
    
    /**
     * @ColumnName=SYSAQ_FILIAL_COD
     * @Description=Filial
     * @Type=int
     * @Size=11
     */
    public $SYSAQ_FILIAL_COD;      
    
    /**
     * @ColumnName=SYSAQ_NUMERO
     * @Description=Número
     * @Type=varchar
     * @Size=10
     * @IsRequired
     * @IsAutoIncrement
     */
    public $SYSAQ_NUMERO;    
    
    /**
     * @ColumnName=SYSAQ_NOME
     * @Description=Nome
     * @Type=varchar
     * @Size=50
     * @IsRequired
     */        
    public $SYSAQ_NOME;    
    
    /**
     * @ColumnName=SYSAQ_SENHA
     * @Description=Senha
     * @Type=varchar
     * @Size=50
     * @IsRequired
     */        
    public $SYSAQ_SENHA;     
    
    /**
     * @ColumnName=SYSAQ_TIPO
     * @Description=Tipo
     * @Type=varchar
     * @Size=2
     * @IsRequired
     */        
    public $SYSAQ_TIPO;
    
    /**
     * @ColumnName=SYSAQ_PARCEIRO_ID
     * @Description=Parceiro
     * @Type=varchar
     * @Size=36
     */        
    public $SYSAQ_PARCEIRO_ID;    

    /**
     * @ColumnName=SYSAQ_PERFIL_ID
     * @Description=Perfil
     * @Type=varchar
     * @Size=36
     */        
    public $SYSAQ_PERFIL_ID;  
    
    /**
     * @ColumnName=SYSAQ_AMBIENTE
     * @Description=Ambiente
     * @Type=text
     * @Size=5000
     */        
    public $SYSAQ_AMBIENTE;  
    
    /**
     * @ColumnName=SYSAQ_INATIVO
     * @Description=Inativo
     * @Type=tinyint
     * @Size=1
     */        
    public $SYSAQ_INATIVO; 
    
    public $parceiroBO;
    
    public function jsonSerialize() { return get_object_vars($this);}
}
