<?php

/**
 * @TableName=regiao
 */
class RegiaoModel extends ValueObjectBase implements JsonSerializable {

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
     * @ColumnName=COD_REG
     * @Description=
     * @Type=varchar
     * @Size=10
     * @IsRequired
     * @IsKey
     */
    public $COD_REG;

    /**
     * @ColumnName=DES_REG
     * @Description=
     * @Type=varchar
     * @Size=100
     */
    public $DES_REG;

    /**
     * @ColumnName=FLO_3
     * @Description=
     * @Type=tinyint
     * @Size=1
     */
    public $FLO_3;

    /**
     * @ColumnName=DAT_INT_REG
     * @Description=
     * @Type=varchar
     * @Size=20
     */
    public $DAT_INT_REG;

    /**
     * @ColumnName=HOR_INT_REG
     * @Description=
     * @Type=int
     * @Size=11
     */
    public $HOR_INT_REG;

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