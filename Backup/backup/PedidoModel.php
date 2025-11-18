<?php

/**
 * @TableName=tbbp
 */
class PedidoModel extends ValueObjectBase implements JsonSerializable {

    /**
     * @ColumnName=BP_FILIAL
     * @Description=Filial
     * @Type=int
     * @Size=10
     * @IsRequired
     * @IsKey
     * @IsStoreField
     */
    public $BP_FILIAL;
   
    /**
     * @ColumnName=BP_CODIGO
     * @Description=Código
     * @Type=varchar
     * @Size=10
     * @IsRequired
     * @IsKey
     * @IsAutoIncrement 
     */
    public $BP_CODIGO;

    /**
     * @ColumnName=BP_NUM_PED
     * @Description=Número do Pedido
     * @Type=varchar
     * @Size=10
     */
    public $BP_NUM_PED;

    /**
     * @ColumnName=BP_TIPO_CAD
     * @Description=Tipo
     * @Type=varchar
     * @Size=1
     * @IsRequired
     */
    public $BP_TIPO_CAD;

    /**
     * @ColumnName=BP_DT_EMISSAO
     * @Description=Data de Emissão
     * @Type=date
     * @Size=10
     * @IsRequired
     */
    public $BP_DT_EMISSAO;

    /**
     * @ColumnName=BP_COD_CLI_FOR
     * @Description=Cliente
     * @Type=varchar
     * @Size=10
     * @IsRequired
     */
    public $BP_COD_CLI_FOR;

    /**
     * @ColumnName=BP_TABELA_PRECO
     * @Description=Tabela de Preço
     * @Type=varchar
     * @Size=50
     * @IsRequired
     */
    public $BP_TABELA_PRECO;

    /**
     * @ColumnName=BP_COD_COMP_VEND
     * @Description=Vendedor
     * @Type=varchar
     * @Size=36
     * @IsRequired
     */
    public $BP_COD_COMP_VEND;

    /**
     * @ColumnName=BP_COD_TRANSP
     * @Description=Transportadora
     * @Type=varchar
     * @Size=10
     * @IsRequired
     */
    public $BP_COD_TRANSP;

    /**
     * @ColumnName=BP_COD_COND_PGTO
     * @Description=Condições de Pagamento
     * @Type=varchar
     * @Size=10
     * @IsRequired
     */
    public $BP_COD_COND_PGTO;

    /**
     * @ColumnName=BP_COD_FORMA_PGTO
     * @Description=Forma de Pagamento
     * @Type=varchar
     * @Size=10
     * @IsRequired
     */
    public $BP_COD_FORMA_PGTO;

    /**
     * @ColumnName=BP_VOLUMES
     * @Description=Volumes
     * @Type=int
     * @Size=11
     */
    public $BP_VOLUMES;

    /**
     * @ColumnName=BP_PESO_LIQUIDO
     * @Description=Peso Líquido
     * @Type=float
     * @Size=20
     */
    public $BP_PESO_LIQUIDO;

    /**
     * @ColumnName=BP_PESO_BRUTO
     * @Description=Peso Bruto
     * @Type=float
     * @Size=20
     */
    public $BP_PESO_BRUTO;

    /**
     * @ColumnName=BP_TOTAL_PEDIDO
     * @Description=Valor Total
     * @Type=float
     * @Size=20
     */
    public $BP_TOTAL_PEDIDO;

    /**
     * @ColumnName=BP_OBS
     * @Description=Observações
     * @Type=varchar
     * @Size=8000
     */
    public $BP_OBS;

    /**
     * @ColumnName=BP_OBS_NF
     * @Description=Observações da nota fiscal
     * @Type=varchar
     * @Size=8000
     */
    public $BP_OBS_NF;

    /**
     * @ColumnName=BP_TP_FRETE
     * @Description=Tipo de frete
     * @Type=varchar
     * @Size=1
     */
    public $BP_TP_FRETE;
    
     /**
     * @ColumnName=BP_STATUS
     * @Description=Status
     * @Type=varchar
     * @Size=2
     */
    public $BP_STATUS;

    /**
     * @ColumnName=BP_STATUS_DATA
     * @Description=Data do Status
     * @Type=date
     * @Size=10
     * @IsRequired
     */
    public $BP_STATUS_DATA;
    
    /**
     * @ColumnName=BP_DT_ENTREGA
     * @Description=Data de entrega
     * @Type=date
     * @Size=10
     */
    public $BP_DT_ENTREGA;

    /**
     * @ColumnName=BP_USU_ULT_ALT
     * @Description=Usuario de Criação do Pedido
     * @Type=varchar
     * @Size=50
     */
    public $BP_USU_ULT_ALT;
    public $clienteBO;
    public $vendedorBO;
    public $transportadoraBO;
    public $condPgtoBO;
    public $formaPgtoBO;

    /**
     * @Description=Itens do pedido
     * @IsRequired
     */
    public $pedidoItemBOList;

    public function jsonSerialize() {
        return get_object_vars($this);
    }

    /**
     * @ColumnName=BP_COD_CENARIO_IMP
     * @Description=
     * @Type=varchar
     * @Size=10
     */
    public $BP_COD_CENARIO_IMP;

    /**
     * @ColumnName=BP_VL_OUT_DESP
     * @Description=
     * @Type=float
     * @Size=20
     */
    public $BP_VL_OUT_DESP;
    
    /**
     * @ColumnName=BP_ALI_OUT_DESP
     * @Description=
     * @Type=float
     * @Size=20
     */
    public $BP_ALI_OUT_DESP;

    /**
     * @ColumnName=BP_VL_IPI
     * @Description=
     * @Type=float
     * @Size=20
     */
    public $BP_VL_IPI;

    /**
     * @ColumnName=BP_VL_ST
     * @Description=
     * @Type=float
     * @Size=20
     */
    public $BP_VL_ST;

    /**
     * @ColumnName=BP_VL_DESC
     * @Description=
     * @Type=float
     * @Size=20
     */
    public $BP_VL_DESC;
    
     /**
     * @ColumnName=BP_ALI_DESC
     * @Description=
     * @Type=float
     * @Size=20
     */
    public $BP_ALI_DESC;

    /**
     * @ColumnName=BP_VL_PROD
     * @Description=
     * @Type=float
     * @Size=20
     */
    public $BP_VL_PROD;
    
    /**
     * @ColumnName=BP_VL_FRETE
     * @Description=
     * @Type=float
     * @Size=20
     */
    public $BP_VL_FRETE;

    /**
     * @ColumnName=BP_PARCELAS
     * @Description=Lista de Parcelas
     * @Type=text
     */
    public $BP_PARCELAS;

     /**
     * @ColumnName=BP_PED_CLI
     * @Description=Número do pedido do cliente
     * @Type=varchar
     * @Size=25
     */
     public $BP_PED_CLI;
}
