<?php

/**
 * @TableName=quaaq
 */
class DocumentoModel extends ValueObjectBase implements JsonSerializable {
    
    /**
     * @ColumnName=QUAAQ_ID
     * @Description=Id
     * @Type=char
     * @Size=36
     * @IsRequired
     * @IsKey
     * @IsUUID
     */    
    public $QUAAQ_ID;
    
    /**
     * @ColumnName=QUAAQ_FILIAL_COD
     * @Description=Filial
     * @Type=int
     * @Size=11
     */
    public $QUAAQ_FILIAL_COD;    
    
    /**
     * @ColumnName=QUAAQ_NUMERO
     * @Description=Número
     * @Type=varchar
     * @Size=50
     * @IsRequired
     */
    public $QUAAQ_NUMERO;

    /**
     * @ColumnName=QUAAQ_DESCRICAO
     * @Description=Descrição
     * @Type=varchar
     * @Size=50
     * @IsRequired
     */
    public $QUAAQ_DESCRICAO;
    
    /**
     * @ColumnName=QUAAQ_TIPO_ID
     * @Description=Tipo
     * @Type=varchar
     * @Size=36
     */    
    public $QUAAQ_TIPO_ID;   
    
    /**
     * @ColumnName=QUAAQ_CATEG_ID
     * @Description=Categoria
     * @Type=varchar
     * @Size=36
     */    
    public $QUAAQ_CATEG_ID;      
    
    /**
     * @ColumnName=QUAAQ_CATEG_SUB_ID
     * @Description=Sub. Categoria
     * @Type=varchar
     * @Size=36
     */    
    public $QUAAQ_CATEG_SUB_ID;       
    
    /**
     * @ColumnName=QUAAQ_PROP_ID
     * @Description=Proprietário
     * @Type=varchar
     * @Size=36
     */    
    public $QUAAQ_PROP_ID;  
    
    /**
     * @ColumnName=QUAAQ_DEPART_ID
     * @Description=Departamento
     * @Type=varchar
     * @Size=36
     */    
    public $QUAAQ_DEPART_ID;  

    /**
     * @ColumnName=QUAAQ_LOCAL_ID
     * @Description=Local de armazenamento
     * @Type=varchar
     * @Size=36
     */    
    public $QUAAQ_LOCAL_ID;      
    
    /**
     * @ColumnName=QUAAQ_ARQUIVO_NOME
     * @Description=Nome do Arquivo
     * @Type=varchar
     * @Size=255
     */    
    public $QUAAQ_ARQUIVO_NOME;   
    
    /**
     * @ColumnName=QUAAQ_ARQUIVO
     * @Description=Arquivo
     * @Type=longblob
     */    
    public $QUAAQ_ARQUIVO;      
    
    /**
     * @ColumnName=QUAAQ_NUM_REV
     * @Description=Revisão
     * @Type=int
     * @Size=11
     */
    public $QUAAQ_NUM_REV;     
    
    /**
     * @ColumnName=QUAAQ_DATA_REV
     * @Description=Data da Revisão
     * @Type=date
     */
    public $QUAAQ_DATA_REV;    
    
    /**
     * @ColumnName=QUAAQ_DESC_REV
     * @Description=Descrição da Revisão
     * @Type=varchar
     * @Size=255
     */
    public $QUAAQ_DESC_REV;  
    
    /**
     * @ColumnName=QUAAQ_STATUS
     * @Description=Status
     * @Type=varchar
     * @Size=2
     */
    public $QUAAQ_STATUS;      
    
    /**
     * @ColumnName=QUAAQ_INATIVO
     * @Description=Inativo
     * @Type=tinyint
     * @Size=1
     */    
    public $QUAAQ_INATIVO;
    
    public $documentoTipoBO;
    
    public $parceiroBO;
    
    public $departamentoBO;
    
    public $localBO;
    
    public function jsonSerialize() { return get_object_vars($this);}
}
