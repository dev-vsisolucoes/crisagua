<?php

/**
 * @TableName=traat
 */
class ConhecTransporteModel extends ValueObjectBase implements JsonSerializable {

    /**
     * @ColumnName=TRAAT_ID
     * @Description=
     * @Type=char
     * @Size=36
     * @IsRequired
     * @IsKey
     */
    public $TRAAT_ID;

    /**
     * @ColumnName=TRAAT_FILIAL_COD
     * @Description=
     * @Type=int
     * @Size=11
     */
    public $TRAAT_FILIAL_COD;

    /**
     * @ColumnName=TRAAT_INFCTE_VERSAO
     * @Description=
     * @Type=varchar
     * @Size=4
     */
    public $TRAAT_INFCTE_VERSAO;

    /**
     * @ColumnName=TRAAT_INFCTE_ID
     * @Description=
     * @Type=varchar
     * @Size=47
     */
    public $TRAAT_INFCTE_ID;

    /**
     * @ColumnName=TRAAT_INFCTE_IDE_CUF
     * @Description=
     * @Type=varchar
     * @Size=2
     */
    public $TRAAT_INFCTE_IDE_CUF;

    /**
     * @ColumnName=TRAAT_INFCTE_IDE_CCT
     * @Description=
     * @Type=varchar
     * @Size=8
     */
    public $TRAAT_INFCTE_IDE_CCT;

    /**
     * @ColumnName=TRAAT_INFCTE_IDE_CFOP
     * @Description=
     * @Type=varchar
     * @Size=4
     */
    public $TRAAT_INFCTE_IDE_CFOP;

    /**
     * @ColumnName=TRAAT_INFCTE_IDE_NATOP
     * @Description=
     * @Type=varchar
     * @Size=60
     */
    public $TRAAT_INFCTE_IDE_NATOP;

    /**
     * @ColumnName=TRAAT_INFCTE_IDE_MOD
     * @Description=
     * @Type=varchar
     * @Size=2
     */
    public $TRAAT_INFCTE_IDE_MOD;

    /**
     * @ColumnName=TRAAT_INFCTE_IDE_SERIE
     * @Description=
     * @Type=varchar
     * @Size=3
     */
    public $TRAAT_INFCTE_IDE_SERIE;

    /**
     * @ColumnName=TRAAT_INFCTE_IDE_NCT
     * @Description=
     * @Type=varchar
     * @Size=9
     */
    public $TRAAT_INFCTE_IDE_NCT;

    /**
     * @ColumnName=TRAAT_INFCTE_IDE_DHEMI
     * @Description=
     * @Type=datetime
     * @Size=
     */
    public $TRAAT_INFCTE_IDE_DHEMI;

    /**
     * @ColumnName=TRAAT_INFCTE_IDE_TPIMP
     * @Description=
     * @Type=varchar
     * @Size=1
     */
    public $TRAAT_INFCTE_IDE_TPIMP;

    /**
     * @ColumnName=TRAAT_INFCTE_IDE_TPEMIS
     * @Description=
     * @Type=varchar
     * @Size=1
     */
    public $TRAAT_INFCTE_IDE_TPEMIS;

    /**
     * @ColumnName=TRAAT_INFCTE_IDE_CDV
     * @Description=
     * @Type=varchar
     * @Size=1
     */
    public $TRAAT_INFCTE_IDE_CDV;

    /**
     * @ColumnName=TRAAT_INFCTE_IDE_TPAMB
     * @Description=
     * @Type=varchar
     * @Size=1
     */
    public $TRAAT_INFCTE_IDE_TPAMB;

    /**
     * @ColumnName=TRAAT_INFCTE_IDE_TPCTE
     * @Description=
     * @Type=varchar
     * @Size=1
     */
    public $TRAAT_INFCTE_IDE_TPCTE;

    /**
     * @ColumnName=TRAAT_INFCTE_IDE_PROCEMI
     * @Description=
     * @Type=varchar
     * @Size=1
     */
    public $TRAAT_INFCTE_IDE_PROCEMI;

    /**
     * @ColumnName=TRAAT_INFCTE_IDE_VERPROC
     * @Description=
     * @Type=varchar
     * @Size=20
     */
    public $TRAAT_INFCTE_IDE_VERPROC;

    /**
     * @ColumnName=TRAAT_INFCTE_IDE_INDGLOBALIZADO
     * @Description=
     * @Type=tinyint
     * @Size=1
     */
    public $TRAAT_INFCTE_IDE_INDGLOBALIZADO;

    /**
     * @ColumnName=TRAAT_INFCTE_IDE_CMUNENV
     * @Description=
     * @Type=varchar
     * @Size=7
     */
    public $TRAAT_INFCTE_IDE_CMUNENV;

    /**
     * @ColumnName=TRAAT_INFCTE_IDE_XMUNENV
     * @Description=
     * @Type=varchar
     * @Size=60
     */
    public $TRAAT_INFCTE_IDE_XMUNENV;

    /**
     * @ColumnName=TRAAT_INFCTE_IDE_UFENV
     * @Description=
     * @Type=varchar
     * @Size=2
     */
    public $TRAAT_INFCTE_IDE_UFENV;

    /**
     * @ColumnName=TRAAT_INFCTE_IDE_MODAL
     * @Description=
     * @Type=varchar
     * @Size=2
     */
    public $TRAAT_INFCTE_IDE_MODAL;

    /**
     * @ColumnName=TRAAT_INFCTE_IDE_TPSERV
     * @Description=
     * @Type=varchar
     * @Size=1
     */
    public $TRAAT_INFCTE_IDE_TPSERV;

    /**
     * @ColumnName=TRAAT_INFCTE_IDE_CMUNINI
     * @Description=
     * @Type=varchar
     * @Size=7
     */
    public $TRAAT_INFCTE_IDE_CMUNINI;

    /**
     * @ColumnName=TRAAT_INFCTE_IDE_XMUNINI
     * @Description=
     * @Type=varchar
     * @Size=60
     */
    public $TRAAT_INFCTE_IDE_XMUNINI;

    /**
     * @ColumnName=TRAAT_INFCTE_IDE_UFINI
     * @Description=
     * @Type=varchar
     * @Size=2
     */
    public $TRAAT_INFCTE_IDE_UFINI;

    /**
     * @ColumnName=TRAAT_INFCTE_IDE_CMUNFIM
     * @Description=
     * @Type=varchar
     * @Size=7
     */
    public $TRAAT_INFCTE_IDE_CMUNFIM;

    /**
     * @ColumnName=TRAAT_INFCTE_IDE_XMUNFIM
     * @Description=
     * @Type=varchar
     * @Size=60
     */
    public $TRAAT_INFCTE_IDE_XMUNFIM;

    /**
     * @ColumnName=TRAAT_INFCTE_IDE_UFFIM
     * @Description=
     * @Type=varchar
     * @Size=2
     */
    public $TRAAT_INFCTE_IDE_UFFIM;

    /**
     * @ColumnName=TRAAT_INFCTE_IDE_RETIRA
     * @Description=
     * @Type=varchar
     * @Size=1
     */
    public $TRAAT_INFCTE_IDE_RETIRA;

    /**
     * @ColumnName=TRAAT_INFCTE_IDE_XDETRETIRA
     * @Description=
     * @Type=varchar
     * @Size=160
     */
    public $TRAAT_INFCTE_IDE_XDETRETIRA;

    /**
     * @ColumnName=TRAAT_INFCTE_IDE_INDIETOMA
     * @Description=
     * @Type=varchar
     * @Size=1
     */
    public $TRAAT_INFCTE_IDE_INDIETOMA;

    /**
     * @ColumnName=TRAAT_INFCTE_IDE_DHCONT
     * @Description=
     * @Type=datetime
     * @Size=
     */
    public $TRAAT_INFCTE_IDE_DHCONT;

    /**
     * @ColumnName=TRAAT_INFCTE_IDE_XJUST
     * @Description=
     * @Type=varchar
     * @Size=256
     */
    public $TRAAT_INFCTE_IDE_XJUST;


    public function jsonSerialize() { return get_object_vars($this);}
}