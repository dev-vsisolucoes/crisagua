<?php

/**
 * @TableName=sysaa
 */
class CompanyVO extends ValueObjectBase {

    /**
     * @ColumnName=SYSAA_ID
     * @Description=Id
     * @Type=varchar
     * @Size=36
     * @IsRequired
     * @IsKey
     * @IsUUID
     */
    public $Id;
    
    /**
     * @ColumnName=SYSAA_CODE
     * @Description=
     * @Type=int
     * @Size=11
     * @IsRequired
     * @IsAutoIncrement  
     */
    public $Code;

    /**
     * @ColumnName=SYSAA_NICKNAME
     * @Description=
     * @Type=varchar
     * @Size=50
     * @IsRequired
     */
    public $Nickname;

}
