<?php

/**
 * @TableName=ati_cli
 */
class AtividadeModel extends ValueObjectBase implements JsonSerializable {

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
     * @ColumnName=COD_ATIV
     * @Description=
     * @Type=varchar
     * @Size=10
     * @IsRequired
     * @IsKey
     */
    public $COD_ATIV;

    /**
     * @ColumnName=DESCRICAO
     * @Description=
     * @Type=varchar
     * @Size=100
     */
    public $DESCRICAO;

    /**
     * @ColumnName=DT_INCLUSAO
     * @Description=
     * @Type=datetime
     * @Size=
     */
    public $DT_INCLUSAO;

    /**
     * @ColumnName=USU_INCLUSAO
     * @Description=
     * @Type=int
     * @Size=11
     */
    public $USU_INCLUSAO;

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


    public function jsonSerialize() { return get_object_vars($this);}
}