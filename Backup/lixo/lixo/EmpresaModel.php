<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * @TableName=sys_company
 */
class EmpresaModel extends ValueObjectBase implements JsonSerializable {
    
    /**
     * @ColumnName=Id
     * @Description=
     * @Type=int
     * @Size=11
     * @IsRequired
     * @IsKey
     * @IsAutoIncrement  
     */       
    public $Id;    
    
    /**
     * @ColumnName=Apelido
     * @Description=
     * @Type=varchar
     * @Size=50
     * @IsRequired
     */     
    public $Apelido;
    
    /**
     * @ColumnName=TipoPessoa
     * @Description=
     * @Type=varchar
     * @Size=1
     * @IsRequired
     */     
    public $TipoPessoa;
    
    /**
     * @ColumnName=NomeFantasia
     * @Description=
     * @Type=varchar
     * @Size=255
     * @IsRequired
     */     
    public $NomeFantasia;
    
    /**
     * @ColumnName=RazaoSocial
     * @Description=
     * @Type=varchar
     * @Size=255
     * @IsRequired
     */     
    public $RazaoSocial;
    
    /**
     * @ColumnName=CnpjCpf
     * @Description=
     * @Type=varchar
     * @Size=50
     * @IsRequired
     */     
    public $CnpjCpf;
    
    /**
     * @ColumnName=IeRg
     * @Description=
     * @Type=varchar
     * @Size=50
     */     
    public $IeRg;

    /**
     * @ColumnName=Cep
     * @Description=
     * @Type=varchar
     * @Size=10
     */     
    public $Cep;

    /**
     * @ColumnName=Endereco
     * @Description=
     * @Type=varchar
     * @Size=255
     */     
    public $Endereco;

    /**
     * @ColumnName=Numero
     * @Description=
     * @Type=varchar
     * @Size=10
     */     
    public $Numero;

    /**
     * @ColumnName=Complemento
     * @Description=
     * @Type=varchar
     * @Size=50
     */     
    public $Complemento;

    /**
     * @ColumnName=Bairro
     * @Description=
     * @Type=varchar
     * @Size=50
     */     
    public $Bairro;

    /**
     * @ColumnName=CodCidade
     * @Description=
     * @Type=varchar
     * @Size=10
     */     
    public $CodCidade;

    /**
     * @ColumnName=Cidade
     * @Description=
     * @Type=varchar
     * @Size=50
     */     
    public $Cidade;

    /**
     * @ColumnName=CodUf
     * @Description=
     * @Type=varchar
     * @Size=2
     */     
    public $CodUf;

    /**
     * @ColumnName=Uf
     * @Description=
     * @Type=varchar
     * @Size=2
     */     
    public $Uf;

    /**
     * @ColumnName=CodPais
     * @Description=
     * @Type=varchar
     * @Size=10
     */     
    public $CodPais;

    /**
     * @ColumnName=Pais
     * @Description=
     * @Type=varchar
     * @Size=50
     */     
    public $Pais;

    /**
     * @ColumnName=Email
     * @Description=
     * @Type=varchar
     * @Size=100
     */     
    public $Email;

    /**
     * @ColumnName=Fone1
     * @Description=
     * @Type=varchar
     * @Size=50
     */     
    public $Fone1;

    /**
     * @ColumnName=Fone2
     * @Description=
     * @Type=varchar
     * @Size=50
     */     
    public $Fone2;

    /**
     * @ColumnName=Fax
     * @Description=
     * @Type=varchar
     * @Size=50
     */     
    public $Fax;

    /**
     * @ColumnName=Cel
     * @Description=
     * @Type=varchar
     * @Size=50
     */     
    public $Cel;

//    /**
//     * @ColumnName=LogoTipo
//     * @Description=
//     * @Type=varchar
//     * @Size=50
//     */     
//    public $LogoTipo;

    /**
     * @ColumnName=Site
     * @Description=
     * @Type=varchar
     * @Size=50
     */     
    public $Site;

    /**
     * @ColumnName=DataInclusao
     * @Description=
     * @Type=date
     * @Size=10
     */     
    public $DataInclusao;

    /**
     * @ColumnName=DataValidade
     * @Description=
     * @Type=date
     * @Size=10
     */     
    public $DataValidade;

    /**
     * @ColumnName=NumeroUsuarios
     * @Description=
     * @Type=int
     * @Size=11
     */     
    public $NumeroUsuarios;

    /**
     * @ColumnName=Cnae
     * @Description=
     * @Type=varchar
     * @Size=10
     */     
    public $Cnae;

    /**
     * @ColumnName=Crt
     * @Description=
     * @Type=int
     * @Size=1
     */     
    public $Crt;

    /**
     * @ColumnName=Im
     * @Description=
     * @Type=varchar
     * @Size=10
     */     
    public $Im;

    /**
     * @ColumnName=IndIEDest
     * @Description=
     * @Type=varchar
     * @Size=1
     */     
    public $IndIEDest;

    /**
     * @ColumnName=EmailNFe
     * @Description=
     * @Type=varchar
     * @Size=50
     */     
    public $EmailNFe;

    /**
     * @ColumnName=CUSTOM_REPORT_PROPOSTA
     * @Description=
     * @Type=varchar
     * @Size=255
     */     
    public $CUSTOM_REPORT_PROPOSTA;

    /**
     * @ColumnName=CUSTOM_REPORT_ORDEM_PRODUCAO
     * @Description=
     * @Type=varchar
     * @Size=255
     */     
    public $CUSTOM_REPORT_ORDEM_PRODUCAO;

    /**
     * @ColumnName=CUSTOM_REPORT_ORDEM_SERVICO
     * @Description=
     * @Type=varchar
     * @Size=255
     */     
    public $CUSTOM_REPORT_ORDEM_SERVICO;

    /**
     * @ColumnName=CUSTOM_REPORT_ETIQUETA_EXPEDICAO
     * @Description=
     * @Type=varchar
     * @Size=255
     */     
    public $CUSTOM_REPORT_ETIQUETA_EXPEDICAO;

    /**
     * @ColumnName=CUSTOM_NUMBER_PROPOSTA
     * @Description=
     * @Type=varchar
     * @Size=255
     */     
    public $CUSTOM_NUMBER_PROPOSTA;

    /**
     * @ColumnName=CUSTOM_NUMBER_ORCA
     * @Description=
     * @Type=varchar
     * @Size=255
     */     
    public $CUSTOM_NUMBER_ORCA;

    /**
     * @ColumnName=CUSTOM_NUMBER_PEDIDO
     * @Description=
     * @Type=varchar
     * @Size=255
     */     
    public $CUSTOM_NUMBER_PEDIDO;

    /**
     * @ColumnName=CUSTOM_REPORT_PED_COMPRA
     * @Description=
     * @Type=varchar
     * @Size=255
     */     
    public $CUSTOM_REPORT_PED_COMPRA;

    /**
     * @ColumnName=CUSTOM_REPORT_PED_VENDA
     * @Description=
     * @Type=varchar
     * @Size=255
     */     
    public $CUSTOM_REPORT_PED_VENDA;

    /**
     * @ColumnName=LAST_SCRIPT_RUNNED
     * @Description=
     * @Type=varchar
     * @Size=50
     */     
    public $LAST_SCRIPT_RUNNED;

    /**
     * @ColumnName=PERC_CRED_ICMSSN
     * @Description=
     * @Type=float
     * @Size=20
     */     
    public $PERC_CRED_ICMSSN;
    
    public function jsonSerialize() { return get_object_vars($this);}
}