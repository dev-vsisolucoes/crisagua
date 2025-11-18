<?php

/**
 * @TableName=tbdc
 */
class CargoModel extends ValueObjectBase implements JsonSerializable {

    /**
     * @ColumnName=DC_FILIAL
     * @Description=
     * @Type=int
     * @Size=11
     * @IsRequired
     * @IsKey
     */
    public $DC_FILIAL;

    /**
     * @ColumnName=DC_CODIGO
     * @Description=
     * @Type=varchar
     * @Size=10
     * @IsRequired
     * @IsKey
     */
    public $DC_CODIGO;

    /**
     * @ColumnName=DC_DESCRICAO
     * @Description=
     * @Type=varchar
     * @Size=255
     * @IsRequired
     */
    public $DC_DESCRICAO;

    /**
     * @ColumnName=DC_INATIVO
     * @Description=
     * @Type=tinyint
     * @Size=1
     * @IsRequired
     */
    public $DC_INATIVO;

    /**
     * @ColumnName=DC_DT_ULT_ALT
     * @Description=
     * @Type=datetime
     * @Size=
     * @IsRequired
     */
    public $DC_DT_ULT_ALT;

    /**
     * @ColumnName=DC_USU_ULT_ALT
     * @Description=
     * @Type=varchar
     * @Size=20
     * @IsRequired
     */
    public $DC_USU_ULT_ALT;


    public function jsonSerialize() { return get_object_vars($this);}
}