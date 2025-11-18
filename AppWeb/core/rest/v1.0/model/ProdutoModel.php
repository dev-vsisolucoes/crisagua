<?php

/**
 * @TableName=esao
 */
class ProdutoModel extends ValueObjectBase implements JsonSerializable {

    /**
     * @ColumnName=ESAO_ID
     * @Description=Id
     * @Type=char
     * @Size=36
     * @IsRequired
     * @IsKey
     * @IsUUID
     */    
    public $ESAO_ID;
    
    /**
     * @ColumnName=ESAO_FILIAL
     * @Description=Filial
     * @Type=int
     * @Size=11
     * @IsStoreField
     */
    public $ESAO_FILIAL;

    /**
     * @ColumnName=ESAO_COD_PRO
     * @Description=Código do produto
     * @Type=varchar
     * @Size=25
     * @IsRequired
     * @IsKey
     */
    public $ESAO_COD_PRO;
    
    /**
     * @ColumnName=ESAO_TIPO_CAD_PROD
     * @Description=Tipo
     * @Type=varchar
     * @Size=2
     */
    public $ESAO_TIPO_CAD_PROD;  
    
     /**
     * @ColumnName=ESAO_COD_UNI_MED
     * @Description=Unidade de medida
     * @Type=varchar
     * @Size=10
     */
    public $ESAO_COD_UNI_MED;  
    

    /**
     * @ColumnName=ESAO_REV_PROD
     * @Description=Revisão
     * @Type=int
     * @Size=11
     */
    public $ESAO_REV_PROD;      

    /**
     * @ColumnName=ESAO_NUM_PROD
     * @Description=Número
     * @Type=varchar
     * @Size=10
     */
    public $ESAO_NUM_PROD;    
    
    /**
     * @ColumnName=ESAO_TIP_PRO
     * @Description=Tipo
     * @Type=varchar
     * @Size=2
     */
    public $ESAO_TIP_PRO;    
    
    /**
     * @ColumnName=ESAO_DESCRICAO
     * @Description=Descrição
     * @Type=varchar
     * @Size=255
     * @IsRequired
     */
    public $ESAO_DESCRICAO;
    
    /**
     * @ColumnName=ESAO_DET_PRO
     * @Description=Detalhes
     * @Type=varchar
     * @Size=8000
     */
    public $ESAO_DET_PRO;    
    
    /**
     * @ColumnName=ESAO_CUSTO_LIQ
     * @Description=Preço
     * @Type=float
     * @Size=20
     */    
    public $ESAO_CUSTO_LIQ;
    
    /**
     * @ColumnName=ESAO_IMAGEM_URL
     * @Description=URL da Imagem
     * @Type=varchar
     * @Size=255
     */
    public $ESAO_IMAGEM_URL;    
    
    /**
     * @ColumnName=ESAO_NCM_PROD
     * @Description=NCM
     * @Type=varchar
     * @Size=10
     */
    public $ESAO_NCM_PROD;           
    
    /**
     * @ColumnName=ESAO_FAMILIA
     * @Description=Familia
     * @Type=varchar
     * @Size=50
     */
    public $ESAO_FAMILIA;         
    
    /**
     * @ColumnName=ESAO_COD_BARRA
     * @Description=EAN
     * @Type=varchar
     * @Size=50
     */
    public $ESAO_COD_BARRA;         
    
//    /**
//     * @ColumnName=ESAO_SERIAL
//     * @Description=Número de série
//     * @Type=varchar
//     * @Size=255
//     */
//    public $ESAO_SERIAL;    
//    
//    /**
//     * @ColumnName=ESAO_CTRIB_SERV
//     * @Description=Tributação dos Serviços
//     * @Type=varchar
//     * @Size=2
//     */
//    public $ESAO_CTRIB_SERV;
//    
//    /**
//     * @ColumnName=ESAO_CCOD_SERV_MUN
//     * @Description=Código do Serviço Municipal
//     * @Type=varchar
//     * @Size=25
//     */
//    public $ESAO_CCOD_SERV_MUN;    
//    
//    /**
//     * @ColumnName=ESAO_CCOD_SERV_LC116
//     * @Description=Código do Serviço LC116
//     * @Type=varchar
//     * @Size=25
//     */
//    public $ESAO_CCOD_SERV_LC116;    
//    
//    /**
//     * @ColumnName=ESAO_NALIQ_ISS
//     * @Description=Aliq. ISS
//     * @Type=float
//     * @Size=20
//     */
//    public $ESAO_NALIQ_ISS;    
//    
//    /**
//     * @ColumnName=ESAO_CRET_ISS
//     * @Description=Retem ISS
//     * @Type=varchar
//     * @Size=1
//     */
//    public $ESAO_CRET_ISS; 
//
//    /**
//     * @ColumnName=ESAO_NALIQ_PIS
//     * @Description=Aliq. PIS
//     * @Type=float
//     * @Size=20
//     */
//    public $ESAO_NALIQ_PIS;    
//    
//    /**
//     * @ColumnName=ESAO_CRET_PIS
//     * @Description=Retem PIS
//     * @Type=varchar
//     * @Size=1
//     */
//    public $ESAO_CRET_PIS;  
//
//    /**
//     * @ColumnName=ESAO_NALIQ_COFINS
//     * @Description=Aliq. COFINS
//     * @Type=float
//     * @Size=20
//     */
//    public $ESAO_NALIQ_COFINS;    
//    
//    /**
//     * @ColumnName=ESAO_CRET_COFINS
//     * @Description=Retem COFINS
//     * @Type=varchar
//     * @Size=1
//     */
//    public $ESAO_CRET_COFINS;     
//    
//    /**
//     * @ColumnName=ESAO_NALIQ_CSLL
//     * @Description=Aliq. CSLL
//     * @Type=float
//     * @Size=20
//     */
//    public $ESAO_NALIQ_CSLL;    
//    
//    /**
//     * @ColumnName=ESAO_CRET_CSLL
//     * @Description=Retem CSLL
//     * @Type=varchar
//     * @Size=1
//     */
//    public $ESAO_CRET_CSLL; 
//
//    /**
//     * @ColumnName=ESAO_NALIQ_IR
//     * @Description=Aliq. CSLL
//     * @Type=float
//     * @Size=20
//     */
//    public $ESAO_NALIQ_IR;    
//    
//    /**
//     * @ColumnName=ESAO_CRET_IR
//     * @Description=Retem IR
//     * @Type=varchar
//     * @Size=1
//     */
//    public $ESAO_CRET_IR; 
//    
//    /**
//     * @ColumnName=ESAO_NALIQ_INSS
//     * @Description=Aliq. INSS
//     * @Type=float
//     * @Size=20
//     */
//    public $ESAO_NALIQ_INSS;    
//    
//    /**
//     * @ColumnName=ESAO_CRET_INSS
//     * @Description=Retem INSS
//     * @Type=varchar
//     * @Size=1
//     */
//    public $ESAO_CRET_INSS;  
//    
//    /**
//     * @ColumnName=ESAO_NRED_BASE_INSS
//     * @Description=Redução de base de calculo do INSS
//     * @Type=float
//     * @Size=20
//     */
//    public $ESAO_NRED_BASE_INSS;    
    
    /**
     * @ColumnName=ESAO_PESO_LIQUIDO
     * @Description=Peso Líquido
     * @Type=float
     * @Size=20
     */
    public $ESAO_PESO_LIQUIDO;       
    
    /**
     * @ColumnName=ESAO_PESO_BRUTO
     * @Description=Peso Bruto
     * @Type=float
     * @Size=20
     */
    public $ESAO_PESO_BRUTO;  
    
    /**
     * @ColumnName=ESAO_ALI_IPI
     * @Description=Aliquota IPI
     * @Type=float
     * @Size=20
     */
    public $ESAO_ALI_IPI;  
    
    /**
     * @ColumnName=ESAO_ALI_ST
     * @Description=Aliquota ST
     * @Type=float
     * @Size=20
     */
    public $ESAO_ALI_ST;         
    
    public function jsonSerialize() { return get_object_vars($this);}
}
