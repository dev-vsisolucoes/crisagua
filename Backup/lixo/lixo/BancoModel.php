<?php

/**
 * @TableName=fiai
 */
class BancoModel extends ValueObjectBase implements JsonSerializable {

    /**
     * @ColumnName=FIAI_FILIAL
     * @Description=
     * @Type=int
     * @Size=11
     * @IsRequired
     * @IsKey
     */
    public $FIAI_FILIAL;

    /**
     * @ColumnName=FIAI_CODIGO
     * @Description=
     * @Type=varchar
     * @Size=10
     * @IsRequired
     * @IsKey
     */
    public $FIAI_CODIGO;

    /**
     * @ColumnName=FIAI_BANCO
     * @Description=
     * @Type=varchar
     * @Size=255
     */
    public $FIAI_BANCO;

    /**
     * @ColumnName=FIAI_INATIVO
     * @Description=
     * @Type=tinyint
     * @Size=1
     */
    public $FIAI_INATIVO;

    /**
     * @ColumnName=FIAI_DT_ULT_ALT
     * @Description=
     * @Type=datetime
     * @Size=
     */
    public $FIAI_DT_ULT_ALT;

    /**
     * @ColumnName=FIAI_USU_ULT_ALT
     * @Description=
     * @Type=varchar
     * @Size=20
     */
    public $FIAI_USU_ULT_ALT;


    public function jsonSerialize() { return get_object_vars($this);}
}