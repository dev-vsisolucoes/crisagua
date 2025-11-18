<?php

/**
 * @TableName=sysaa
 */
class EmpresaModel extends ValueObjectBase implements JsonSerializable {
    
    /**
     * @ColumnName=SYSAA_ID
     * @Description=Id
     * @Type=varchar
     * @Size=36
     * @IsRequired
     * @IsUUID
     * @IsKey
     */       
    public $SYSAA_ID;    
    
    /**
     * @ColumnName=SYSAA_APELIDO
     * @Description=Apelido
     * @Type=varchar
     * @Size=50
     * @IsRequired
     */     
    public $SYSAA_APELIDO;
    
    /**
     * @ColumnName=SYSAA_TIPO_PESSOA
     * @Description=Tipo de Pessoa
     * @Type=varchar
     * @Size=1
     * @IsRequired
     */     
    public $SYSAA_TIPO_PESSOA;
    
    /**
     * @ColumnName=SYSAA_NOME_FANTASIA
     * @Description=Nome Fantasia
     * @Type=varchar
     * @Size=255
     * @IsRequired
     */     
    public $SYSAA_NOME_FANTASIA;
    
    /**
     * @ColumnName=SYSAA_RAZAO_SOCIAL
     * @Description=Razão Social
     * @Type=varchar
     * @Size=255
     * @IsRequired
     */     
    public $SYSAA_RAZAO_SOCIAL;
    
    /**
     * @ColumnName=SYSAA_CNPJ_CPF
     * @Description=CNPJ./CPF.
     * @Type=varchar
     * @Size=50
     * @IsRequired
     */     
    public $SYSAA_CNPJ_CPF;
    
    /**
     * @ColumnName=SYSAA_IE_RG
     * @Description=IE./RG.
     * @Type=varchar
     * @Size=50
     */     
    public $SYSAA_IE_RG;
    
    /**
     * @ColumnName=SYSAA_CNAE
     * @Description=CNAE.
     * @Type=varchar
     * @Size=10
     */     
    public $SYSAA_CNAE;

    /**
     * @ColumnName=SYSAA_CRT
     * @Description=Código de Regime Tributável
     * @Type=int
     * @Size=1
     */     
    public $SYSAA_CRT;

    /**
     * @ColumnName=SYSAA_IM
     * @Description=Inscrição Municipal
     * @Type=varchar
     * @Size=10
     */     
    public $SYSAA_IM;

    /**
     * @ColumnName=SYSAA_PERC_CRED_ICMSSN
     * @Description=Percentual de Credito de ICMS no Simples Nacional
     * @Type=float
     * @Size=20
     */     
    public $SYSAA_PERC_CRED_ICMSSN;    

    /**
     * @ColumnName=SYSAA_CEP
     * @Description=CEP.
     * @Type=varchar
     * @Size=10
     */     
    public $SYSAA_CEP;

    /**
     * @ColumnName=SYSAA_ENDERECO
     * @Description=Endereço
     * @Type=varchar
     * @Size=255
     */     
    public $SYSAA_ENDERECO;

    /**
     * @ColumnName=SYSAA_NUMERO
     * @Description=Número
     * @Type=varchar
     * @Size=10
     */     
    public $SYSAA_NUMERO;

    /**
     * @ColumnName=SYSAA_COMPLEMENTO
     * @Description=Complemento
     * @Type=varchar
     * @Size=50
     */     
    public $SYSAA_COMPLEMENTO;

    /**
     * @ColumnName=SYSAA_BAIRRO
     * @Description=Bairro
     * @Type=varchar
     * @Size=50
     */     
    public $SYSAA_BAIRRO;

    /**
     * @ColumnName=SYSAA_CIDADE_COD
     * @Description=Código da Cidade
     * @Type=varchar
     * @Size=10
     */     
    public $SYSAA_CIDADE_COD;

    /**
     * @ColumnName=SYSAA_CIDADE
     * @Description=Cidade
     * @Type=varchar
     * @Size=50
     */     
    public $SYSAA_CIDADE;

    /**
     * @ColumnName=SYSAA_UF_COD
     * @Description=Código da UF.
     * @Type=varchar
     * @Size=2
     */     
    public $SYSAA_UF_COD;

    /**
     * @ColumnName=SYSAA_UF
     * @Description=UF.
     * @Type=varchar
     * @Size=2
     */     
    public $SYSAA_UF;

    /**
     * @ColumnName=SYSAA_PAIS_COD
     * @Description=Código do País
     * @Type=varchar
     * @Size=10
     */     
    public $SYSAA_PAIS_COD;

    /**
     * @ColumnName=SYSAA_PAIS
     * @Description=País
     * @Type=varchar
     * @Size=50
     */     
    public $SYSAA_PAIS;

    /**
     * @ColumnName=SYSAA_EMAIL
     * @Description=Email
     * @Type=varchar
     * @Size=100
     */     
    public $SYSAA_EMAIL;

    /**
     * @ColumnName=SYSAA_FONE1
     * @Description=Fone1
     * @Type=varchar
     * @Size=50
     */     
    public $SYSAA_FONE1;

    /**
     * @ColumnName=SYSAA_FONE2
     * @Description=Fone2
     * @Type=varchar
     * @Size=50
     */     
    public $SYSAA_FONE2;

    /**
     * @ColumnName=SYSAA_CELULAR
     * @Description=Celular
     * @Type=varchar
     * @Size=50
     */     
    public $SYSAA_CELULAR;

    /**
     * @ColumnName=SYSAA_SITE
     * @Description=Site
     * @Type=varchar
     * @Size=50
     */     
    public $SYSAA_SITE;

    /**
     * @ColumnName=SYSAA_LOGOTIPO
     * @Description=Logotipo
     * @Type=longblob
     */     
    public $SYSAA_LOGOTIPO;

    public function jsonSerialize() { return get_object_vars($this);}
}