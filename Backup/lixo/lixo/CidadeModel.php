<?php

/**
 * @TableName=cidade
 */
class CidadeModel extends ValueObjectBase implements JsonSerializable {

    /**
     * @ColumnName=FILIAL
     * @Description=
     * @Type=int
     * @Size=11
     * @IsRequired
     * @IsKey
     */
    public $FILIAL;

    /**
     * @ColumnName=CODIGO
     * @Description=
     * @Type=varchar
     * @Size=10
     * @IsRequired
     * @IsKey
     */
    public $CODIGO;

    /**
     * @ColumnName=CIDADE
     * @Description=
     * @Type=varchar
     * @Size=100
     */
    public $CIDADE;

    /**
     * @ColumnName=COD_UF
     * @Description=
     * @Type=varchar
     * @Size=10
     */
    public $COD_UF;

    /**
     * @ColumnName=COD_REG
     * @Description=
     * @Type=varchar
     * @Size=10
     */
    public $COD_REG;

    /**
     * @ColumnName=DT_ULT_ALT
     * @Description=
     * @Type=datetime
     * @Size=
     */
    public $DT_ULT_ALT;

    /**
     * @ColumnName=USU_ULT_ALT
     * @Description=
     * @Type=varchar
     * @Size=20
     */
    public $USU_ULT_ALT;

    /**
     * @ColumnName=LIXO_COD_IBGE
     * @Description=
     * @Type=varchar
     * @Size=10
     */
    public $LIXO_COD_IBGE;


    public function jsonSerialize() { return get_object_vars($this);}
}