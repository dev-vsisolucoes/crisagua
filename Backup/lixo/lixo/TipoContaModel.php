<?php

/**
 * @TableName=fiah
 */
class TipoContaModel extends ValueObjectBase implements JsonSerializable {

    /**
     * @ColumnName=FIAH_FILIAL
     * @Description=
     * @Type=int
     * @Size=11
     * @IsRequired
     * @IsKey
     */
    public $FIAH_FILIAL;

    /**
     * @ColumnName=FIAH_CODIGO
     * @Description=
     * @Type=varchar
     * @Size=10
     * @IsRequired
     * @IsKey
     */
    public $FIAH_CODIGO;

    /**
     * @ColumnName=FIAH_DESCRICAO
     * @Description=
     * @Type=varchar
     * @Size=255
     */
    public $FIAH_DESCRICAO;

    /**
     * @ColumnName=FIAH_ACEITA_CHEQ
     * @Description=
     * @Type=tinyint
     * @Size=4
     */
    public $FIAH_ACEITA_CHEQ;

    /**
     * @ColumnName=FIAH_INATIVO
     * @Description=
     * @Type=tinyint
     * @Size=1
     */
    public $FIAH_INATIVO;

    /**
     * @ColumnName=FIAH_DT_ULT_ALT
     * @Description=
     * @Type=datetime
     * @Size=
     */
    public $FIAH_DT_ULT_ALT;

    /**
     * @ColumnName=FIAH_USU_ULT_ALT
     * @Description=
     * @Type=varchar
     * @Size=20
     */
    public $FIAH_USU_ULT_ALT;


    public function jsonSerialize() { return get_object_vars($this);}
}