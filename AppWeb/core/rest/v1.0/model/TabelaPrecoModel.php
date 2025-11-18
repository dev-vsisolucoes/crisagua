<?php

/**
 * @TableName=venaf
 */
class TabelaPrecoModel extends ValueObjectBase implements JsonSerializable {

    /**
     * @ColumnName=VENAF_ID
     * @Description=Id.
     * @Type=varchar
     * @Size=36
     * @IsRequired
     * @IsKey
     */
    public $VENAF_ID;     

    /**
     * @ColumnName=VENAF_FILIAL_ID
     * @Description=Filial
     * @Type=int
     * @Size=10
     * @IsRequired
     * @IsStoreField
     */
    public $VENAF_FILIAL_ID;
    
    /**
     * @ColumnName=VENAF_CODIGO
     * @Description=Código
     * @Type=varchar
     * @Size=10
     * @IsRequired
     */
    public $VENAF_CODIGO;    

    /**
     * @ColumnName=VENAF_DESCRICAO
     * @Description=Descrição
     * @Type=varchar
     * @Size=50
     * @IsRequired
     */
    public $VENAF_DESCRICAO;    

    /**
     * @ColumnName=VENAF_INATIVO
     * @Description=Inativo
     * @Type=tinyint
     * @Size=1
     */
    public $VENAF_INATIVO;     
    
    public $parceiroBO;
    public $tabelaPrecoBO;
    public $tabelaPrecoItemBO;
    public $produtoBO;
    
    public function jsonSerialize() { return get_object_vars($this);}
}