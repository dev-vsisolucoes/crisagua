<?php

/**
 * @TableName=quabc
 */
class CertificadoTipoModel extends ValueObjectBase implements JsonSerializable {
    
    /**
     * @ColumnName=QUABC_CODIGO
     * @Description=
     * @Type=char
     * @Size=36
     * @IsRequired
     * @IsKey
     * @IsUUID
     */    
    public $QUABC_CODIGO;
    
    /**
     * @ColumnName=QUABC_NUMERO
     * @Description=
     * @Type=varchar
     * @Size=10
     * @IsRequired
     */
    public $QUABC_NUMERO;
    
    /**
     * @ColumnName=QUABC_FILIAL_COD
     * @Description=
     * @Type=int
     * @Size=11
     */
    public $QUABC_FILIAL_COD;
    
    /**
     * @ColumnName=QUABC_DESCRICAO
     * @Description=
     * @Type=varchar
     * @Size=50
     * @IsRequired
     */
    public $QUABC_DESCRICAO;
    
    /**
     * @ColumnName=QUABC_INATIVO
     * @Description=
     * @Type=tinyint
     * @Size=1
     */    
    public $QUABC_INATIVO;
    
    public function jsonSerialize() { return get_object_vars($this);}
}
