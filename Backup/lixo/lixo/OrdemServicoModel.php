<?php

/**
 * @TableName=seral
 */
class OrdemServicoModel extends ValueObjectBase implements JsonSerializable {
    
    /**
     * @ColumnName=SERAL_ID
     * @Description=Id
     * @Type=char
     * @Size=36
     * @IsRequired
     * @IsKey
     * @IsUUID
     */    
    public $SERAL_ID;
    
    /**
     * @ColumnName=SERAL_FILIAL_COD
     * @Description=Filial
     * @Type=int
     * @Size=11
     */
    public $SERAL_FILIAL_COD;    
    
    /**
     * @ColumnName=SERAL_NUMERO
     * @Description=Número
     * @Type=varchar
     * @Size=10
     * @IsRequired
     * @IsAutoIncrement 
     */
    public $SERAL_NUMERO;

    /**
     * @ColumnName=SERAL_DATA_EMISSAO
     * @Description=Data de emissão
     * @Type=date
     * @Size=10
     */
    public $SERAL_DATA_EMISSAO;
    
    /**
     * @ColumnName=SERAL_CLIENTE_ID
     * @Description=Cliente
     * @Type=varchar
     * @Size=36
     * @IsRequired
     */
    public $SERAL_CLIENTE_ID;    
    
    /**
     * @ColumnName=SERAL_SOLIC_POR_ID
     * @Description=Solicitado por
     * @Type=varchar
     * @Size=36
     * @IsRequired
     */
    public $SERAL_SOLIC_POR_ID;    

    /**
     * @ColumnName=SERAL_ACOMP_POR_ID
     * @Description=Acompanhado por
     * @Type=varchar
     * @Size=36
     * @IsRequired
     */
    public $SERAL_ACOMP_POR_ID;    

    /**
     * @ColumnName=SERAL_EQUIPAMENTO_ID
     * @Description=Equipamento
     * @Type=varchar
     * @Size=36
     */
    public $SERAL_EQUIPAMENTO_ID;    

    /**
     * @ColumnName=SERAL_FUNCIONARIO_ID
     * @Description=Funcionário
     * @Type=varchar
     * @Size=36
     */
    public $SERAL_FUNCIONARIO_ID;    

    /**
     * @ColumnName=SERAL_HR_CHEGA_PORTARIA
     * @Description=Hora de chegada na portaria
     * @Type=varchar
     * @Size=5
     * @IsRequired
     */
    public $SERAL_HR_CHEGA_PORTARIA;    
    
    /**
     * @ColumnName=SERAL_HR_SAIDA_PORTARIA
     * @Description=Hora de saida da portaria
     * @Type=varchar
     * @Size=5
     * @IsRequired
     */
    public $SERAL_HR_SAIDA_PORTARIA;      
    
    /**
     * @ColumnName=SERAL_HR_INICIO_SERVICO
     * @Description=Hora de inicio do serviço
     * @Type=varchar
     * @Size=5
     * @IsRequired
     */
    public $SERAL_HR_INICIO_SERVICO;  
    
    /**
     * @ColumnName=SERAL_HR_TERMINO_SERVICO
     * @Description=Hora de término do serviço
     * @Type=varchar
     * @Size=5
     * @IsRequired
     */
    public $SERAL_HR_TERMINO_SERVICO;     
    
    /**
     * @ColumnName=SERAL_SERVICO_ID
     * @Description=Serviço
     * @Type=varchar
     * @Size=255
     * @IsRequired
     */
    public $SERAL_SERVICO_ID;
    
    /**
     * @ColumnName=SERAL_VALOR
     * @Description=Valor
     * @Type=float
     * @Size=20
     * @IsRequired
     */
    public $SERAL_VALOR;    
    
    /**
     * @ColumnName=SERAL_OBSERVACOES
     * @Description=Observações
     * @Type=varchar
     * @Size=255
     */
    public $SERAL_OBSERVACOES;     

    /**
     * @ColumnName=SERAL_RESPONSAVEL_ID
     * @Description=Responsável
     * @Type=varchar
     * @Size=36
     */
    public $SERAL_RESPONSAVEL_ID;    

    /**
     * @ColumnName=SERAL_RESPONSAVEL_CARGO
     * @Description=Cargo do responsável
     * @Type=varchar
     * @Size=50
     */
    public $SERAL_RESPONSAVEL_CARGO;    
    
    /**
     * @ColumnName=SERAL_RESPONSAVEL_SETOR
     * @Description=Setor do responsável
     * @Type=varchar
     * @Size=50
     */
    public $SERAL_RESPONSAVEL_SETOR;      
    
    /**
     * @ColumnName=SERAL_STATUS
     * @Description=Status
     * @Type=varchar
     * @Size=2
     */
    public $SERAL_STATUS;     
    
    public $clienteBO;
    
    public $servicoBO;
    
    public function jsonSerialize() { return get_object_vars($this);}
}
