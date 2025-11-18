<?php

/**
 * @TableName=fiap
 */
class MovContaModel extends ValueObjectBase implements JsonSerializable {
    
    /**
     * @ColumnName=FIAP_FILIAL
     * @Description=
     * @Type=int
     * @Size=11
     * @IsRequired
     * @IsKey
     */    
    public $FIAP_FILIAL;
    
    /**
     * @ColumnName=FIAP_CODIGO
     * @Description=
     * @Type=varchar
     * @Size=10
     * @IsRequired
     * @IsKey
     */    
    public $FIAP_CODIGO;
    
    /**
     * @ColumnName=FIAP_DOC
     * @Description=
     * @Type=varchar
     * @Size=50
     */       
    public $FIAP_DOC;
    
    /**
     * @ColumnName=FIAP_COD_CONTA
     * @Description=
     * @Type=varchar
     * @Size=10
     */     
    public $FIAP_COD_CONTA;
    
    /**
     * @ColumnName=FIAP_COD_PLANO_CONTA
     * @Description=
     * @Type=varchar
     * @Size=20
     */        
    public $FIAP_COD_PLANO_CONTA;
    
    /**
     * @ColumnName=FIAP_TIPO_DOC
     * @Description=
     * @Type=varchar
     * @Size=10
     */     
    public $FIAP_TIPO_DOC;
    
    /**
     * @ColumnName=FIAP_PARC
     * @Description=
     * @Type=int
     * @Size=11
     */      
    public $FIAP_PARC;
    
    /**
     * @ColumnName=FIAP_TIPO_LANC
     * @Description=
     * @Type=char
     * @Size=1
     */    
    public $FIAP_TIPO_LANC;
    
    /**
     * @ColumnName=FIAP_TIPO_MOV
     * @Description=
     * @Type=char
     * @Size=1
     */     
    public $FIAP_TIPO_MOV;
    
    /**
     * @ColumnName=FIAP_HISTORICO
     * @Description=
     * @Type=varchar
     * @Size=2000
     */     
    public $FIAP_HISTORICO;
    
    /**
     * @ColumnName=FIAP_DATA_LANC
     * @Description=
     * @Type=datetime
     * @Size=20
     */        
    public $FIAP_DATA_LANC;
    
    /**
     * @ColumnName=FIAP_VALOR
     * @Description=
     * @Type=float
     * @Size=20
     */    
    public $FIAP_VALOR;
    
    /**
     * @ColumnName=FIAP_CONCILIADO
     * @Description=
     * @Type=tinyint
     * @Size=1
     */        
    public $FIAP_CONCILIADO;
    
    /**
     * @ColumnName=FIAP_COD_TITULO
     * @Description=
     * @Type=varchar
     * @Size=10
     */        
    public $FIAP_COD_TITULO;
    
    /**
     * @ColumnName=FIAP_TIPO_TITULO
     * @Description=
     * @Type=varchar
     * @Size=2
     */     
    public $FIAP_TIPO_TITULO;
    
    /**
     * @ColumnName=FIAP_COMPETENCIA
     * @Description=
     * @Type=varchar
     * @Size=6
     */      
    public $FIAP_COMPETENCIA;
    
    /**
     * @ColumnName=FIAP_STATUS
     * @Description=
     * @Type=varchar
     * @Size=2
     */       
    public $FIAP_STATUS;
    
    //public $FIAP_DT_ULT_ALT datetime DEFAULT NULL,
    //public $FIAP_USU_ULT_ALT varchar(20) DEFAULT NULL,
    //public $LIXO_FIAP_TIPO_CONTA char(1) DEFAULT NULL,
    //public $LIXO_FIAP_COD_CHEQUE varchar(10) DEFAULT NULL,
    //public $LIXO_FIAP_INATIVO tinyint(4) DEFAULT NULL,
          
    public function jsonSerialize() { return get_object_vars($this);}
}

