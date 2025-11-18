<?php

/**
 * @TableName=estado
 */
class EstadoModel extends ValueObjectBase implements JsonSerializable {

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
     * @ColumnName=SIGLA_UF
     * @Description=
     * @Type=char
     * @Size=3
     */
    public $SIGLA_UF;

    /**
     * @ColumnName=ESTADO
     * @Description=
     * @Type=varchar
     * @Size=100
     */
    public $ESTADO;

    /**
     * @ColumnName=COD_PAIS
     * @Description=
     * @Type=varchar
     * @Size=10
     */
    public $COD_PAIS;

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