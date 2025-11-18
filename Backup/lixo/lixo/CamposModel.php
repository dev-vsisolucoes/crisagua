<?php

/**
 * @TableName=ltad
 */
class CamposModel extends ValueObjectBase implements JsonSerializable {
    /**
     * @ColumnName=LTAD_COD_FILIAL
     * @Description=Filial
     * @Type=int
     * @Size=11
     * @Required=true
     * @Key=true
     */
    private $LTAD_COD_FILIAL;
    public function setLTAD_COD_FILIAL($LTAD_COD_FILIAL){$this->LTAD_COD_FILIAL=$LTAD_COD_FILIAL;}
    public function getLTAD_COD_FILIAL(){return $this->LTAD_COD_FILIAL;}

    /**
     * @ColumnName=LTAD_CODIGO
     * @Description=Código
     * @Type=varchar
     * @Size=10
     * @Required=true
     * @Key=true
     */
    private $LTAD_CODIGO;
    public function setLTAD_CODIGO($LTAD_CODIGO){$this->LTAD_CODIGO=$LTAD_CODIGO;}
    public function getLTAD_CODIGO(){return $this->LTAD_CODIGO;}
    
    /**
     * @ColumnName=LTAD_ROTULO
     * @Description=Rótulo
     * @Type=varchar
     * @Size=50
     * @Required=true
     */
    private $LTAD_ROTULO;
    public function setLTAD_ROTULO($LTAD_ROTULO){$this->LTAD_ROTULO=$LTAD_ROTULO;}
    public function getLTAD_ROTULO(){return $this->LTAD_ROTULO;}    

    /**
     * @ColumnName=LTAD_TIPO
     * @Description=Tipo
     * @Type=int
     * @Size=11
     * @Required=true
     */
    private $LTAD_TIPO;
    public function setLTAD_TIPO($LTAD_TIPO){$this->LTAD_TIPO=$LTAD_TIPO;}
    public function getLTAD_TIPO(){return $this->LTAD_TIPO;}    
    
    /**
     * @ColumnName=LTAD_TAMANHO
     * @Description=Tamanho
     * @Type=int
     * @Size=11
     * @Required=true
     */
    private $LTAD_TAMANHO;
    public function setLTAD_TAMANHO($LTAD_TAMANHO){$this->LTAD_TAMANHO=$LTAD_TAMANHO;}
    public function getLTAD_TAMANHO(){return $this->LTAD_TAMANHO;}  

    /**
     * @ColumnName=LTAD_POSICAO_TELA
     * @Description=Posição
     * @Type=int
     * @Size=11
     * @Required=true
     */
    private $LTAD_POSICAO_TELA;
    public function setLTAD_POSICAO_TELA($LTAD_POSICAO_TELA){$this->LTAD_POSICAO_TELA=$LTAD_POSICAO_TELA;}
    public function getLTAD_POSICAO_TELA(){return $this->LTAD_POSICAO_TELA;}      
    
    /**
     * @ColumnName=LTAD_INATIVO
     * @Description=Inativo
     * @Type=tinyint
     * @Size=1
     * @Required=false
     */
    private $LTAD_INATIVO;
    public function setLTAD_INATIVO($LTAD_INATIVO){$this->LTAD_INATIVO=$LTAD_INATIVO;}
    public function getLTAD_INATIVO(){return $this->LTAD_INATIVO;}      
    
    public function jsonSerialize() { return get_object_vars($this);}       
}