<?php

/**
 * @TableName=tban
 */
class ParceiroModel extends ValueObjectBase implements JsonSerializable {

    /**
     * @ColumnName=AN_CODIGO
     * @Description=Id
     * @Type=varchar
     * @Size=10
     * @IsRequired
     * @IsKey
     */
    public $AN_CODIGO;

    /**
     * @ColumnName=AN_FILIAL
     * @Description=Filial
     * @Type=int
     * @Size=11
     * @IsKey
     * @IsStoreField
     */
    public $AN_FILIAL;

    /**
     * @ColumnName=AN_TIPO_CAD
     * @Description=Tipo
     * @Type=varchar
     * @Size=255
     * @IsRequired
     */
    public $AN_TIPO_CAD;

    /**
     * @ColumnName=AN_NOME
     * @Description=Nome
     * @Type=varchar
     * @Size=255
     * @IsRequired
     */
    public $AN_NOME;

    /**
     * @ColumnName=AN_TIPO_PESSOA
     * @Description=Tipo de pessoa
     * @Type=char
     * @Size=1
     */
    public $AN_TIPO_PESSOA;

    /**
     * @ColumnName=AN_NOME_FANTASIA
     * @Description=Nome fantasia
     * @Type=varchar
     * @Size=255
     */
    public $AN_NOME_FANTASIA;

    /**
     * @ColumnName=AN_CNPJ_CPF
     * @Description=Documento
     * @Type=varchar
     * @Size=50
     */
    public $AN_CNPJ_CPF;

    /**
     * @ColumnName=AN_IE_RG
     * @Description=
     * @Type=varchar
     * @Size=20
     */
    public $AN_IE_RG;

    /**
     * @ColumnName=AN_CEP_NUMERO
     * @Description=
     * @Type=varchar
     * @Size=10
     */
    public $AN_CEP_NUMERO;
    
    /**
     * @ColumnName=AN_ENDERECO_ENTREGA
     * @Description=
     * @Type=varchar
     * @Size=255
     */
    public $AN_ENDERECO_ENTREGA;

    /**
     * @ColumnName=AN_ENDERECO
     * @Description=
     * @Type=varchar
     * @Size=255
     */
    public $AN_ENDERECO;
    
    /**
     * @ColumnName=AN_NUMERO
     * @Description=
     * @Type=varchar
     * @Size=50
     */
    public $AN_NUMERO;

    /**
     * @ColumnName=AN_COMPLEMENTO
     * @Description=
     * @Type=varchar
     * @Size=50
     */
    public $AN_COMPLEMENTO;

    /**
     * @ColumnName=AN_BAIRRO
     * @Description=
     * @Type=varchar
     * @Size=255
     */
    public $AN_BAIRRO;

    /**
     * @ColumnName=AN_COD_CIDADE
     * @Description=
     * @Type=varchar
     * @Size=10
     */
    public $AN_COD_CIDADE;
    
    /**
     * @ColumnName=AN_CIDADE
     * @Description=
     * @Type=varchar
     * @Size=50
     */
    public $AN_CIDADE;    

    /**
     * @ColumnName=AN_COD_UF
     * @Description=
     * @Type=varchar
     * @Size=10
     */
    public $AN_COD_UF;

    /**
     * @ColumnName=AN_COD_PAIS
     * @Description=
     * @Type=varchar
     * @Size=4
     */
    public $AN_COD_PAIS;

    /**
     * @ColumnName=AN_EMAIL
     * @Description=
     * @Type=varchar
     * @Size=100
     */
    public $AN_EMAIL;

    /**
     * @ColumnName=AN_FONE1
     * @Description=
     * @Type=varchar
     * @Size=20
     */
    public $AN_FONE1;

    /**
     * @ColumnName=AN_FONE2
     * @Description=
     * @Type=varchar
     * @Size=20
     */
    public $AN_FONE2;

    /**
     * @ColumnName=AN_CEL
     * @Description=
     * @Type=varchar
     * @Size=20
     */
    public $AN_CEL;

    /**
     * @ColumnName=AN_FAX
     * @Description=
     * @Type=varchar
     * @Size=20
     */
    public $AN_FAX;

    /**
     * @ColumnName=AN_COD_CEP
     * @Description=
     * @Type=varchar
     * @Size=10
     */
    public $AN_COD_CEP;

    /**
     * @ColumnName=AN_EMAIL_NF
     * @Description=
     * @Type=varchar
     * @Size=100
     */
    public $AN_EMAIL_NF;

    /**
     * @ColumnName=AN_COD_CLIENTE
     * @Description=
     * @Type=varchar
     * @Size=10
     */
    public $AN_COD_CLIENTE;

    /**
     * @ColumnName=AN_TIPO_CAD_CLIENTE
     * @Description=
     * @Type=char
     * @Size=2
     */
    public $AN_TIPO_CAD_CLIENTE;

    /**
     * @ColumnName=AN_COD_CLIENTE_ENTREGA
     * @Description=
     * @Type=varchar
     * @Size=10
     */
    public $AN_COD_CLIENTE_ENTREGA;

    /**
     * @ColumnName=AN_TIPO_CAD_CLIENTE_ENTR
     * @Description=
     * @Type=char
     * @Size=2
     */
    public $AN_TIPO_CAD_CLIENTE_ENTR;

    /**
     * @ColumnName=AN_COD_CLIENTE_COBRANCA
     * @Description=
     * @Type=varchar
     * @Size=10
     */
    public $AN_COD_CLIENTE_COBRANCA;

    /**
     * @ColumnName=AN_TIPO_CAD_CLIENTE_COBR
     * @Description=
     * @Type=char
     * @Size=2
     */
    public $AN_TIPO_CAD_CLIENTE_COBR;

    /**
     * @ColumnName=AN_COD_CLIENTE_FATURA
     * @Description=
     * @Type=varchar
     * @Size=10
     */
    public $AN_COD_CLIENTE_FATURA;

    /**
     * @ColumnName=AN_TIPO_CAD_CLIENTE_FAT
     * @Description=
     * @Type=char
     * @Size=2
     */
    public $AN_TIPO_CAD_CLIENTE_FAT;

    /**
     * @ColumnName=AN_TIPO_CAD_TRANSP
     * @Description=
     * @Type=char
     * @Size=2
     */
    public $AN_TIPO_CAD_TRANSP;

    /**
     * @ColumnName=AN_COD_ATIVIDADE
     * @Description=
     * @Type=varchar
     * @Size=10
     */
    public $AN_COD_ATIVIDADE;

    /**
     * @ColumnName=AN_COD_VENDEDOR
     * @Description=
     * @Type=varchar
     * @Size=10
     */
    public $AN_COD_VENDEDOR;
    
    /**
     * @ColumnName=AN_COD_TRANSPORTADORA
     * @Description=Transportadora
     * @Type=varchar
     * @Size=255
     */
    public $AN_COD_TRANSPORTADORA;

    /**
     * @ColumnName=AN_TIPO_CAD_VENDEDOR
     * @Description=
     * @Type=char
     * @Size=2
     */
    public $AN_TIPO_CAD_VENDEDOR;

    /**
     * @ColumnName=AN_CONTATO
     * @Description=
     * @Type=varchar
     * @Size=255
     */
    public $AN_CONTATO;

    /**
     * @ColumnName=AN_SETOR_CONTATO
     * @Description=
     * @Type=varchar
     * @Size=30
     */
    public $AN_SETOR_CONTATO;

    /**
     * @ColumnName=AN_BLOQUEIO
     * @Description=
     * @Type=tinyint
     * @Size=1
     */
    public $AN_BLOQUEIO;

    /**
     * @ColumnName=AN_MOTIVO_BLOQ
     * @Description=
     * @Type=varchar
     * @Size=50
     */
    public $AN_MOTIVO_BLOQ;

    /**
     * @ColumnName=AN_OBS
     * @Description=
     * @Type=text
     * @Size=
     */
    public $AN_OBS;

    /**
     * @ColumnName=AN_RECEBE_COMISSAO
     * @Description=
     * @Type=tinyint
     * @Size=1
     */
    public $AN_RECEBE_COMISSAO;

    /**
     * @ColumnName=AN_COMISSAO
     * @Description=
     * @Type=float
     * @Size=19
     */
    public $AN_COMISSAO;

    /**
     * @ColumnName=AN_COD_COND_PGTO
     * @Description=
     * @Type=varchar
     * @Size=10
     */
    public $AN_COD_COND_PGTO;

    /**
     * @ColumnName=AN_COD_CLASS
     * @Description=
     * @Type=varchar
     * @Size=10
     */
    public $AN_COD_CLASS;

    /**
     * @ColumnName=AN_COD_CARGO
     * @Description=
     * @Type=varchar
     * @Size=10
     */
    public $AN_COD_CARGO;

    /**
     * @ColumnName=AN_TP_REMUN
     * @Description=
     * @Type=char
     * @Size=1
     */
    public $AN_TP_REMUN;

    /**
     * @ColumnName=AN_SITUACAO
     * @Description=
     * @Type=char
     * @Size=1
     */
    public $AN_SITUACAO;

    /**
     * @ColumnName=AN_DT_ADMISSAO
     * @Description=
     * @Type=date
     * @Size=
     */
    public $AN_DT_ADMISSAO;

    /**
     * @ColumnName=AN_DT_DEMISSAO
     * @Description=
     * @Type=date
     * @Size=
     */
    public $AN_DT_DEMISSAO;

    /**
     * @ColumnName=AN_HORA_DIA
     * @Description=
     * @Type=varchar
     * @Size=10
     */
    public $AN_HORA_DIA;

    /**
     * @ColumnName=AN_HORAS_ALM
     * @Description=
     * @Type=varchar
     * @Size=10
     */
    public $AN_HORAS_ALM;

    /**
     * @ColumnName=AN_ENTRADA1
     * @Description=
     * @Type=varchar
     * @Size=5
     */
    public $AN_ENTRADA1;

    /**
     * @ColumnName=AN_SAIDA1
     * @Description=
     * @Type=varchar
     * @Size=5
     */
    public $AN_SAIDA1;

    /**
     * @ColumnName=AN_ENTRADA2
     * @Description=
     * @Type=varchar
     * @Size=5
     */
    public $AN_ENTRADA2;

    /**
     * @ColumnName=AN_SAIDA2
     * @Description=
     * @Type=varchar
     * @Size=5
     */
    public $AN_SAIDA2;

    /**
     * @ColumnName=AN_FOTO
     * @Description=
     * @Type=varchar
     * @Size=255
     */
    public $AN_FOTO;

    /**
     * @ColumnName=AN_EST_CIVIL
     * @Description=
     * @Type=varchar
     * @Size=2
     */
    public $AN_EST_CIVIL;

    /**
     * @ColumnName=AN_SEXO
     * @Description=
     * @Type=char
     * @Size=1
     */
    public $AN_SEXO;

    /**
     * @ColumnName=AN_DT_NASC
     * @Description=
     * @Type=date
     * @Size=
     */
    public $AN_DT_NASC;

    /**
     * @ColumnName=AN_SALARIO
     * @Description=
     * @Type=float
     * @Size=
     */
    public $AN_SALARIO;

    /**
     * @ColumnName=AN_VENCTO_ASO
     * @Description=
     * @Type=date
     * @Size=
     */
    public $AN_VENCTO_ASO;

    /**
     * @ColumnName=AN_AVISO_ASO
     * @Description=
     * @Type=int
     * @Size=11
     */
    public $AN_AVISO_ASO;

    /**
     * @ColumnName=AN_CRT
     * @Description=
     * @Type=int
     * @Size=11
     */
    public $AN_CRT;

    /**
     * @ColumnName=AN_INSC_MUNICIPAL
     * @Description=
     * @Type=varchar
     * @Size=15
     */
    public $AN_INSC_MUNICIPAL;

    /**
     * @ColumnName=AN_CNAE
     * @Description=
     * @Type=varchar
     * @Size=7
     */
    public $AN_CNAE;

    /**
     * @ColumnName=AN_HOME_PAGE
     * @Description=
     * @Type=varchar
     * @Size=100
     */
    public $AN_HOME_PAGE;

    /**
     * @ColumnName=AN_LOGOTIPO
     * @Description=
     * @Type=varchar
     * @Size=255
     */
    public $AN_LOGOTIPO;

    /**
     * @ColumnName=AN_PROPAGANDA
     * @Description=
     * @Type=varchar
     * @Size=255
     */
    public $AN_PROPAGANDA;

    /**
     * @ColumnName=AN_LIMITE_CREDITO_UTILIZA
     * @Description=
     * @Type=tinyint
     * @Size=1
     */
    public $AN_LIMITE_CREDITO_UTILIZA;

    /**
     * @ColumnName=AN_LIMITE_CREDITO_VALOR
     * @Description=
     * @Type=float
     * @Size=19
     */
    public $AN_LIMITE_CREDITO_VALOR;

    /**
     * @ColumnName=AN_LIMITE_CREDITO_DATA_VENCTO
     * @Description=
     * @Type=date
     * @Size=
     */
    public $AN_LIMITE_CREDITO_DATA_VENCTO;

    /**
     * @ColumnName=AN_IND_IE_DEST
     * @Description=
     * @Type=char
     * @Size=1
     */
    public $AN_IND_IE_DEST;

    /**
     * @ColumnName=AN_INATIVO
     * @Description=
     * @Type=tinyint
     * @Size=1
     */
    public $AN_INATIVO;

    /**
     * @ColumnName=AN_DT_ULT_ALT
     * @Description=
     * @Type=datetime
     * @Size=
     */
    public $AN_DT_ULT_ALT;

    /**
     * @ColumnName=AN_USU_ULT_ALT
     * @Description=
     * @Type=varchar
     * @Size=50
     */
    public $AN_USU_ULT_ALT;

    /**
     * @ColumnName=LIXO_AN_COD_TIPO_PROPOSTA
     * @Description=
     * @Type=varchar
     * @Size=10
     */
    public $LIXO_AN_COD_TIPO_PROPOSTA;

    /**
     * @ColumnName=AN_DT_CADASTRO
     * @Description=
     * @Type=date
     * @Size=
     */
    public $AN_DT_CADASTRO;

    /**
     * @ColumnName=AN_PERC_LUCRO
     * @Description=
     * @Type=float
     * @Size=19
     */
    public $AN_PERC_LUCRO;

    /**
     * @ColumnName=AN_DT_INCLUSAO
     * @Description=
     * @Type=datetime
     * @Size=
     */
    public $AN_DT_INCLUSAO;

    /**
     * @ColumnName=AN_USU_INCLUSAO
     * @Description=
     * @Type=int
     * @Size=11
     */
    public $AN_USU_INCLUSAO;
    
    /**
     * @ColumnName=AN_TABELA_PRECO
     * @Description=Tabela de Preço
     * @Type=varchar
     * @Size=50
     */    
    public $AN_TABELA_PRECO;
    
    public $vendedorBO;
    public $transportadoraBO;

    public function jsonSerialize() { return get_object_vars($this);}
}