<?php

/**
 * @TableName=quaaf
 */
class CertificadoModel extends ValueObjectBase implements JsonSerializable {
    /**
     * @ColumnName=QUAAF_COD_FILIAL
     * @Description=
     * @Type=int
     * @Size=11
     * @IsRequired
     * @IsKey
     * @IsStoreField
     */    
    public $QUAAF_COD_FILIAL;
    
    /**
     * @ColumnName=QUAAF_CODIGO
     * @Description=
     * @Type=int
     * @Size=11
     * @IsRequired
     * @IsKey
     * @IsAutoIncrement  
     */    
    public $QUAAF_CODIGO;
    
    /**
     * @ColumnName=QUAAF_NUMERO
     * @Description=
     * @Type=varchar
     * @Size=10
     * @IsRequired
     */    
    public $QUAAF_NUMERO;
    
    /**
     * @ColumnName=QUAAF_DT_EMISSAO
     * @Description=
     * @Type=datetime
     * @Size=20
     * @IsRequired
     */      
    public $QUAAF_DT_EMISSAO;
    
    /**
     * @ColumnName=QUAAF_COD_SOLIC
     * @Description=
     * @Type=int
     * @Size=11
     * @IsRequired
     */       
    public $QUAAF_COD_SOLIC;
    
    /**
     * @ColumnName=QUAAF_COD_CLIENTE
     * @Description=
     * @Type=int
     * @Size=11
     */         
    public $QUAAF_COD_CLIENTE;
    
    /**
     * @ColumnName=QUAAF_COD_CLASS
     * @Description=
     * @Type=int
     * @Size=11
     */        
    public $QUAAF_COD_CLASS;
    
    /**
     * @ColumnName=QUAAF_COD_DIAM
     * @Description=
     * @Type=int
     * @Size=11
     */        
    public $QUAAF_COD_DIAM;
    
    /**
     * @ColumnName=QUAAF_MOD_SENSOR
     * @Description=
     * @Type=varchar
     * @Size=50
     */        
    public $QUAAF_MOD_SENSOR;
    
    /**
     * @ColumnName=QUAAF_MARCA
     * @Description=
     * @Type=varchar
     * @Size=50
     */        
    public $QUAAF_MARCA;
    
    /**
     * @ColumnName=QUAAF_NSERIE
     * @Description=
     * @Type=varchar
     * @Size=50
     */        
    public $QUAAF_NSERIE;
    
    /**
     * @ColumnName=QUAAF_TAG
     * @Description=
     * @Type=varchar
     * @Size=50
     */        
    public $QUAAF_TAG;
    
    /**
     * @ColumnName=QUAAF_CONVERSOR
     * @Description=
     * @Type=varchar
     * @Size=50
     */        
    public $QUAAF_CONVERSOR;
    
    /**
     * @ColumnName=QUAAF_MARCA_CONVER
     * @Description=
     * @Type=varchar
     * @Size=50
     */        
    public $QUAAF_MARCA_CONVER;

    /**
     * @ColumnName=QUAAF_NSERIE_CONVER
     * @Description=
     * @Type=varchar
     * @Size=50
     */        
    public $QUAAF_NSERIE_CONVER;
    
    /**
     * @ColumnName=QUAAF_INI_FAIXA
     * @Description=
     * @Type=int
     * @Size=11
     */        
    public $QUAAF_INI_FAIXA;
    
    /**
     * @ColumnName=QUAAF_FIN_FAIXA
     * @Description=
     * @Type=int
     * @Size=11
     */        
    public $QUAAF_FIN_FAIXA;
    
    /**
     * @ColumnName=QUAAF_COD_UND
     * @Description=
     * @Type=int
     * @Size=11
     */        
    public $QUAAF_COD_UND;
    
    /**
     * @ColumnName=QUAAF_FT_CALIB
     * @Description=
     * @Type=float
     * @Size=20
     */        
    public $QUAAF_FT_CALIB;
    
    /**
     * @ColumnName=QUAAF_FT_CALIB_AP_AJ
     * @Description=
     * @Type=float
     * @Size=20
     */        
    public $QUAAF_FT_CALIB_AP_AJ;
    
    /**
     * @ColumnName=QUAAF_TIPO
     * @Description=
     * @Type=varchar
     * @Size=50
     */        
    public $QUAAF_TIPO;
    
    /**
     * @ColumnName=QUAAF_PER_AMOSTRA
     * @Description=
     * @Type=float
     * @Size=20
     */        
    public $QUAAF_PER_AMOSTRA;

    /**
     * @ColumnName=QUAAF_DIAM_POL
     * @Description=
     * @Type=float
     * @Size=20
     */        
    public $QUAAF_DIAM_POL;
    
    /**
     * @ColumnName=QUAAF_PERC_ERRO
     * @Description=
     * @Type=float
     * @Size=20
     */        
    public $QUAAF_PERC_ERRO;
    
    /**
     * @ColumnName=QUAAF_ADI_EM_MS
     * @Description=
     * @Type=float
     * @Size=20
     */        
    public $QUAAF_ADI_EM_MS;
    
    /**
     * @ColumnName=QUAAF_RESOL_PAD
     * @Description=
     * @Type=float
     * @Size=20
     */        
    public $QUAAF_RESOL_PAD;
    
    /**
     * @ColumnName=QUAAF_TP_RESOL_PAD
     * @Description=
     * @Type=varchar
     * @Size=50
     */        
    public $QUAAF_TP_RESOL_PAD;
    
    /**
     * @ColumnName=QUAAF_RESOL_TESTE
     * @Description=
     * @Type=float
     * @Size=20
     */        
    public $QUAAF_RESOL_TESTE;
    
    /**
     * @ColumnName=QUAAF_TP_RESOL_TESTE
     * @Description=
     * @Type=varchar
     * @Size=50
     */        
    public $QUAAF_TP_RESOL_TESTE;
    
    /**
     * @ColumnName=QUAAF_BANCADA
     * @Description=
     * @Type=int
     * @Size=11
     */        
    public $QUAAF_BANCADA;
    
    /**
     * @ColumnName=QUAAF_PAD_VAZAO1
     * @Description=
     * @Type=varchar
     * @Size=50
     */        
    public $QUAAF_PAD_VAZAO1;
    
    /**
     * @ColumnName=QUAAF_PAD_VAZAO2
     * @Description=
     * @Type=varchar
     * @Size=50
     */        
    public $QUAAF_PAD_VAZAO2;
    
    /**
     * @ColumnName=QUAAF_PAD_VAZAO3
     * @Description=
     * @Type=varchar
     * @Size=50
     */        
    public $QUAAF_PAD_VAZAO3;
    
    /**
     * @ColumnName=QUAAF_PAD_TEMP_AMB
     * @Description=
     * @Type=varchar
     * @Size=50
     */        
    public $QUAAF_PAD_TEMP_AMB;
    
    /**
     * @ColumnName=QUAAF_UND_AMB
     * @Description=
     * @Type=varchar
     * @Size=50
     */        
    public $QUAAF_UND_AMB;
    
    /**
     * @ColumnName=QUAAF_PRESS_ATM
     * @Description=
     * @Type=varchar
     * @Size=50
     */        
    public $QUAAF_PRESS_ATM;
    
    /**
     * @ColumnName=QUAAF_CONT_TEMPO
     * @Description=
     * @Type=varchar
     * @Size=50
     */        
    public $QUAAF_CONT_TEMPO;
    
    /**
     * @ColumnName=QUAAF_CONT_PUL_PAD
     * @Description=
     * @Type=varchar
     * @Size=50
     */        
    public $QUAAF_CONT_PUL_PAD;
    
    /**
     * @ColumnName=QUAAF_CONT_PUL_TEST
     * @Description=
     * @Type=varchar
     * @Size=50
     */        
    public $QUAAF_CONT_PUL_TEST;
    
    /**
     * @ColumnName=QUAAF_TEMP_AGUA
     * @Description=
     * @Type=varchar
     * @Size=50
     */        
    public $QUAAF_TEMP_AGUA;
    
    /**
     * @ColumnName=QUAAF_SERVICO
     * @Description=
     * @Type=varchar
     * @Size=50
     */        
    public $QUAAF_SERVICO;
    
    /**
     * @ColumnName=QUAAF_TEMP_AMB
     * @Description=
     * @Type=float
     * @Size=20
     */        
    public $QUAAF_TEMP_AMB;
    
    /**
     * @ColumnName=QUAAF_TEMP_AGUA_C
     * @Description=
     * @Type=float
     * @Size=20
     */        
    public $QUAAF_TEMP_AGUA_C;
    
    /**
     * @ColumnName=QUAAF_UMID_AR_AMB
     * @Description=
     * @Type=float
     * @Size=20
     */        
    public $QUAAF_UMID_AR_AMB;
    
    /**
     * @ColumnName=QUAAF_FT_CONV_UND
     * @Description=
     * @Type=float
     * @Size=20
     */        
    public $QUAAF_FT_CONV_UND;
    
    /**
     * @ColumnName=QUAAF_CONV_PUL_TEST
     * @Description=
     * @Type=int
     * @Size=11
     */        
    public $QUAAF_CONV_PUL_TEST;
    
    /**
     * @ColumnName=QUAAF_CONV_PUL_MAS
     * @Description=
     * @Type=int
     * @Size=11
     */        
    public $QUAAF_CONV_PUL_MAS;

    public function jsonSerialize() { return get_object_vars($this);}
}