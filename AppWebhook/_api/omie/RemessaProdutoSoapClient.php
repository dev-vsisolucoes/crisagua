<?php
if (!class_exists("CBSoapClient")) {
	class CBSoapClient extends SoapClient {
	    public function __doRequest($request, $location, $action, $version, $one_way = 0) {
	        $xmlRequest = new DOMDocument("1.0");
	        $xmlRequest->loadXML($request);
	        $header = $xmlRequest->createElement("SOAP-ENV:Header");
                
	        //if (defined("OMIE_APP_KEY")) { $header->appendChild( $xmlRequest->createElement("app_key", OMIE_APP_KEY) ); }
                if ($_SESSION["OMIE_APP_KEY"]) { $header->appendChild( $xmlRequest->createElement("app_key", $_SESSION["OMIE_APP_KEY"]) ); }
	        
                //if (defined("OMIE_APP_SECRET")) { $header->appendChild( $xmlRequest->createElement("app_secret", OMIE_APP_SECRET) ); }
                if ($_SESSION["OMIE_APP_SECRET"]) { $header->appendChild( $xmlRequest->createElement("app_secret", $_SESSION["OMIE_APP_SECRET"]) ); }

                //if (defined("OMIE_USER_LOGIN")) { $header->appendChild( $xmlRequest->createElement("user_login", OMIE_USER_LOGIN) ); }
                if ($_SESSION["OMIE_USER_LOGIN"]) { $header->appendChild( $xmlRequest->createElement("user_login", $_SESSION["OMIE_USER_LOGIN"]) ); }

                //if (defined("OMIE_USER_PASSWORD")) { $header->appendChild( $xmlRequest->createElement("user_password", OMIE_USER_PASSWORD) ); }
                if ($_SESSION["OMIE_USER_PASSWORD"]) { $header->appendChild( $xmlRequest->createElement("user_password", $_SESSION["OMIE_USER_PASSWORD"]) ); }
                
	        $envelope = $xmlRequest->firstChild;
	        $envelope->insertBefore($header, $envelope->firstChild);
	        $request = $xmlRequest->saveXML();
	        return parent::__doRequest($request, $location, $action, $version, $one_way);
	    }
	}
}
/**
 * @service RemessaProdutoSoapClient
 * @author omie
 */
class RemessaProdutoSoapClient {
	/**
	 * The WSDL URI
	 *
	 * @var string
	 */
	public static $_WsdlUri='http://app.omie.com.br/api/v1/produtos/remessa/?WSDL';
	/**
	 * The PHP SoapClient object
	 *
	 * @var object
	 */
	public static $_Server=null;

	/**
	 * Send a SOAP request to the server
	 *
	 * @param string $method The method name
	 * @param array $param The parameters
	 * @return mixed The server response
	 */
	public static function _Call($method,$param){
		if(is_null(self::$_Server))
			self::$_Server=new CBSoapClient(self::$_WsdlUri);
		return self::$_Server->__soapCall($method,$param);
	}

	/**
	 * Inclui uma nova remessa
	 *
	 * @param remessas $remessas Cadastro de Remessa&nbsp;
	 * @return remessaStatus Status da Remessa no Omie
	 */
	public function IncluirRemessa($remessas){
		return self::_Call('IncluirRemessa',Array(
			$remessas
		));
	}

	/**
	 * Altera uma remessa
	 *
	 * @param remessas $remessas Cadastro de Remessa&nbsp;
	 * @return remessaStatus Status da Remessa no Omie
	 */
	public function AlterarRemessa($remessas){
		return self::_Call('AlterarRemessa',Array(
			$remessas
		));
	}

	/**
	 * Consulta uma remessa.
	 *
	 * @param remessaChave $remessaChave Chave para Consulta / Exclusão
	 * @return remessas Cadastro de Remessa&nbsp;
	 */
	public function ConsultarRemessa($remessaChave){
		return self::_Call('ConsultarRemessa',Array(
			$remessaChave
		));
	}

	/**
	 * Lista as remessas cadastradas.
	 *
	 * @param remessaListarRequest $remessaListarRequest Solicitação de listagem de remessa.
	 * @return remessaListarResponse Resposta da solicitação de listagem de remessa.
	 */
	public function ListarRemessas($remessaListarRequest){
		return self::_Call('ListarRemessas',Array(
			$remessaListarRequest
		));
	}

	/**
	 * Retorna o status da remessa
	 *
	 * @param remessaStatusRequest $remessaStatusRequest Solicitação de consulta do Status da Remessa.
	 * @return remessaStatusResponse Resposta da solicitação de consulta do Status da Remessa.
	 */
	public function StatusRemessa($remessaStatusRequest){
		return self::_Call('StatusRemessa',Array(
			$remessaStatusRequest
		));
	}
}

/**
 * Cabeçalho da Remessa de Produtos
 *
 * @pw_element integer $nCodRem Código da Remessa
 * @pw_element string $cCodIntRem Código de Integração da Remessa
 * @pw_element integer $nCodCli Código do Cliente
 * @pw_element string $cCodIntCli Código de Integração do Cliente&nbsp;
 * @pw_element string $dPrevisao Data da Previsão&nbsp;
 * @pw_element integer $nCodVend Código do Vendedor
 * @pw_element string $cNumeroRemessa Número da Remessa exibido na tela.
 * @pw_complex cabec
 */
class cabec{
	/**
	 * Código da Remessa
	 *
	 * @var integer
	 */
	public $nCodRem;
	/**
	 * Código de Integração da Remessa
	 *
	 * @var string
	 */
	public $cCodIntRem;
	/**
	 * Código do Cliente
	 *
	 * @var integer
	 */
	public $nCodCli;
	/**
	 * Código de Integração do Cliente&nbsp;
	 *
	 * @var string
	 */
	public $cCodIntCli;
	/**
	 * Data da Previsão&nbsp;
	 *
	 * @var string
	 */
	public $dPrevisao;
	/**
	 * Código do Vendedor
	 *
	 * @var integer
	 */
	public $nCodVend;
	/**
	 * Número da Remessa exibido na tela.
	 *
	 * @var string
	 */
	public $cNumeroRemessa;
}

/**
 * COFINS
 *
 * @pw_element string $cSitTribCOFINS Situação Tributária do COFINS
 * @pw_element string $cTpCalcCOFINS Tipo de Cálculo para obter o COFINS
 * @pw_element decimal $nBCCOFINS Base de Cálculo do COFINS
 * @pw_element decimal $nAliqCOFINS Alíquota do COFINS (%)
 * @pw_element decimal $nQtdUTCOFINS Qtd Unidades Tributáveis
 * @pw_element decimal $nVaCOFINSSUT Valor do COFINS Unid. Tributável
 * @pw_element decimal $nValCOFINS Valor do COFINS
 * @pw_complex COFINS
 */
class COFINS{
	/**
	 * Situação Tributária do COFINS
	 *
	 * @var string
	 */
	public $cSitTribCOFINS;
	/**
	 * Tipo de Cálculo para obter o COFINS
	 *
	 * @var string
	 */
	public $cTpCalcCOFINS;
	/**
	 * Base de Cálculo do COFINS
	 *
	 * @var decimal
	 */
	public $nBCCOFINS;
	/**
	 * Alíquota do COFINS (%)
	 *
	 * @var decimal
	 */
	public $nAliqCOFINS;
	/**
	 * Qtd Unidades Tributáveis
	 *
	 * @var decimal
	 */
	public $nQtdUTCOFINS;
	/**
	 * Valor do COFINS Unid. Tributável
	 *
	 * @var decimal
	 */
	public $nVaCOFINSSUT;
	/**
	 * Valor do COFINS
	 *
	 * @var decimal
	 */
	public $nValCOFINS;
}

/**
 * Email para o Cliente (ou Destinatário)
 *
 * @pw_element string $cEmail E-Mail do cliente
 * @pw_complex email
 */
class email{
	/**
	 * E-Mail do cliente
	 *
	 * @var string
	 */
	public $cEmail;
}

/**
 * Dados do Frete para Remessa
 *
 * @pw_element integer $nCodTransp Código da Transportadora
 * @pw_element string $cTpFrete Tipo de Frete
 * @pw_element string $cPlaca Placa do Veículo&nbsp;
 * @pw_element string $cUF UF da Placa&nbsp;
 * @pw_element integer $nQtdVol Quantidade de Volumes
 * @pw_element string $cEspVol Espécie de Volume
 * @pw_element string $cMarVol Marca dos Volumes
 * @pw_element string $cNumVol Numeração dos Volumes
 * @pw_element decimal $nPesoLiq Peso Liquído (Kg)
 * @pw_element decimal $nPesoBruto Peso Bruto (Kg)
 * @pw_element decimal $nValFrete Valor do Frete
 * @pw_element decimal $nValSeguro Valor do Seguro
 * @pw_element decimal $nValOutras Valor de Outras Despesas Acessórias
 * @pw_complex frete
 */
class freteRemessa{
	/**
	 * Código da Transportadora
	 *
	 * @var integer
	 */
	public $nCodTransp;
	/**
	 * Tipo de Frete
	 *
	 * @var string
	 */
	public $cTpFrete;
	/**
	 * Placa do Veículo&nbsp;
	 *
	 * @var string
	 */
	public $cPlaca;
	/**
	 * UF da Placa&nbsp;
	 *
	 * @var string
	 */
	public $cUF;
	/**
	 * Quantidade de Volumes
	 *
	 * @var integer
	 */
	public $nQtdVol;
	/**
	 * Espécie de Volume
	 *
	 * @var string
	 */
	public $cEspVol;
	/**
	 * Marca dos Volumes
	 *
	 * @var string
	 */
	public $cMarVol;
	/**
	 * Numeração dos Volumes
	 *
	 * @var string
	 */
	public $cNumVol;
	/**
	 * Peso Liquído (Kg)
	 *
	 * @var decimal
	 */
	public $nPesoLiq;
	/**
	 * Peso Bruto (Kg)
	 *
	 * @var decimal
	 */
	public $nPesoBruto;
	/**
	 * Valor do Frete
	 *
	 * @var decimal
	 */
	public $nValFrete;
	/**
	 * Valor do Seguro
	 *
	 * @var decimal
	 */
	public $nValSeguro;
	/**
	 * Valor de Outras Despesas Acessórias
	 *
	 * @var decimal
	 */
	public $nValOutras;
}

/**
 * Informações do ICMS.
 *
 * @pw_element string $cSitTrib Situação Tributária do ICMS
 * @pw_element string $cOrigem Origem
 * @pw_element string $cModBC Modalidade da Base de Cálculo do ICMS Substituição Tributária
 * @pw_element decimal $nRedBC Redução da BC do ICMS (%)
 * @pw_element decimal $nBC Base de Calculo do ICMS
 * @pw_element decimal $nAliq Alíquota de ICMS
 * @pw_element decimal $nValor Valor do ICMS
 * @pw_complex ICMS
 */
class ICMSRemessa{
	/**
	 * Situação Tributária do ICMS
	 *
	 * @var string
	 */
	public $cSitTrib;
	/**
	 * Origem
	 *
	 * @var string
	 */
	public $cOrigem;
	/**
	 * Modalidade da Base de Cálculo do ICMS Substituição Tributária
	 *
	 * @var string
	 */
	public $cModBC;
	/**
	 * Redução da BC do ICMS (%)
	 *
	 * @var decimal
	 */
	public $nRedBC;
	/**
	 * Base de Calculo do ICMS
	 *
	 * @var decimal
	 */
	public $nBC;
	/**
	 * Alíquota de ICMS
	 *
	 * @var decimal
	 */
	public $nAliq;
	/**
	 * Valor do ICMS
	 *
	 * @var decimal
	 */
	public $nValor;
}

/**
 * Informações do ICMS-Simples Nacional.
 *
 * @pw_element string $cSitTribSN Situação Tributária do ICMS
 * @pw_element string $cOrigem Origem
 * @pw_element decimal $nAliqSN Alíq. de Cálculo de Crédito (%)
 * @pw_element decimal $nCredSN Crédito do ICMS Aproveitado
 * @pw_element decimal $nBCSN Base de Calculo do ICMS
 * @pw_element decimal $nValorSN Valor do ICMS
 * @pw_complex ICMS_SN
 */
class ICMS_SNRemessa{
	/**
	 * Situação Tributária do ICMS
	 *
	 * @var string
	 */
	public $cSitTribSN;
	/**
	 * Origem
	 *
	 * @var string
	 */
	public $cOrigem;
	/**
	 * Alíq. de Cálculo de Crédito (%)
	 *
	 * @var decimal
	 */
	public $nAliqSN;
	/**
	 * Crédito do ICMS Aproveitado
	 *
	 * @var decimal
	 */
	public $nCredSN;
	/**
	 * Base de Calculo do ICMS
	 *
	 * @var decimal
	 */
	public $nBCSN;
	/**
	 * Valor do ICMS
	 *
	 * @var decimal
	 */
	public $nValorSN;
}

/**
 * Informações do ICMS-ST.
 *
 * @pw_element string $cModBCST Modalidade da Base de Cálculo do ICMS Substituição Tributária
 * @pw_element decimal $nMargVrAd Margem de Valor Adicionado (%)
 * @pw_element decimal $nRedBCST Redução da BC do ICMS ST (%)
 * @pw_element decimal $nBCST Base de Cálculo do ICMS ST
 * @pw_element decimal $nAliqST Alíquota do ICMS ST (%)
 * @pw_element decimal $nAliqOP Alíq. do ICMS Oper. Própria (%)
 * @pw_element decimal $nValorST Valor do ICMS ST
 * @pw_complex ICMS_ST
 */
class ICMS_STRemessa{
	/**
	 * Modalidade da Base de Cálculo do ICMS Substituição Tributária
	 *
	 * @var string
	 */
	public $cModBCST;
	/**
	 * Margem de Valor Adicionado (%)
	 *
	 * @var decimal
	 */
	public $nMargVrAd;
	/**
	 * Redução da BC do ICMS ST (%)
	 *
	 * @var decimal
	 */
	public $nRedBCST;
	/**
	 * Base de Cálculo do ICMS ST
	 *
	 * @var decimal
	 */
	public $nBCST;
	/**
	 * Alíquota do ICMS ST (%)
	 *
	 * @var decimal
	 */
	public $nAliqST;
	/**
	 * Alíq. do ICMS Oper. Própria (%)
	 *
	 * @var decimal
	 */
	public $nAliqOP;
	/**
	 * Valor do ICMS ST
	 *
	 * @var decimal
	 */
	public $nValorST;
}

/**
 * Informações Adicionais da Remessa
 *
 * @pw_element string $cCodCateg Código da Categoria
 * @pw_element string $cContato Contato
 * @pw_element integer $nCodProj Código do Projeto
 * @pw_element string $cPedido Número do Pedido do cliente
 * @pw_element string $cNumCtr Número do Contrato de Venda
 * @pw_element string $cDadosAdic Dados Adicionais para a Nota Fiscal
 * @pw_element string $cConsFinal Nota Fiscal para Consumidor Final (S/N)
 * @pw_element nfRelacionada $nfRelacionada Detalhes da NF referenciada.
 * @pw_complex infAdic
 */
class infAdic{
	/**
	 * Código da Categoria
	 *
	 * @var string
	 */
	public $cCodCateg;
	/**
	 * Contato
	 *
	 * @var string
	 */
	public $cContato;
	/**
	 * Código do Projeto
	 *
	 * @var integer
	 */
	public $nCodProj;
	/**
	 * Número do Pedido do cliente
	 *
	 * @var string
	 */
	public $cPedido;
	/**
	 * Número do Contrato de Venda
	 *
	 * @var string
	 */
	public $cNumCtr;
	/**
	 * Dados Adicionais para a Nota Fiscal
	 *
	 * @var string
	 */
	public $cDadosAdic;
	/**
	 * Nota Fiscal para Consumidor Final (S/N)
	 *
	 * @var string
	 */
	public $cConsFinal;
	/**
	 * Detalhes da NF referenciada.
	 *
	 * @var nfRelacionada
	 */
	public $nfRelacionada;
}

/**
 * Detalhes da NF referenciada.
 *
 * @pw_element string $cChaveRef Chave da NF-e (ou NFC-e ou SAT) Relacionada.
 * @pw_element string $nNFRef Número da Nota Fiscal<BR><BR>Nota Fiscal Relacionada Modelo 1/1A
 * @pw_element string $cSerieRef Série da NF Referenciada.<BR><BR>Nota Fiscal Relacionada Modelo 1/1A
 * @pw_element string $dtEmissaoRef Data de emissão da NF Referenciada.<BR><BR>Nota Fiscal Relacionada Modelo 1/1A
 * @pw_element string $cnpjEmitRef CNPJ da Emitente da NF Referenciada.<BR><BR>Nota Fiscal Relacionada Modelo 1/1A
 * @pw_element string $cUfRef Estado do Emitente da NF Referenciada.<BR><BR>Nota Fiscal Relacionada Modelo 1/1A
 * @pw_element string $nNfPR Número da Nota Fiscal relacionada do Produtor Rural.<BR><BR>Nota Fiscal Relacionada do Produtor Rural
 * @pw_element string $cSeriePR Série da NF do Produtor Rural.<BR><BR>Nota Fiscal Relacionada do Produtor Rural
 * @pw_element string $dtEmissaoPR Data de emissão da NF do Produtor Rural.<BR><BR>Nota Fiscal Relacionada do Produtor Rural
 * @pw_element string $cnpjPR CNPJ/CPF do Produtor Rural.<BR><BR>Nota Fiscal Relacionada do Produtor Rural
 * @pw_element string $InscrEstPR Inscrição Estadual do Produtor Rural.<BR><BR>Nota Fiscal Relacionada do Produtor Rural
 * @pw_element string $cUfPR Estado do Produtor Rural.<BR><BR>Nota Fiscal Relacionada do Produtor Rural
 * @pw_element string $nCOORef Número do COO - Contador de Ordem de Operação.<BR><BR>Cupom Fiscal Relacionado
 * @pw_element string $nECFRef Número de Ordem Sequencial do ECF.
 * @pw_element string $indPresenca Indicador de Presença da Operação.
 * @pw_complex nfRelacionada
 */
class nfRelacionada{
	/**
	 * Chave da NF-e (ou NFC-e ou SAT) Relacionada.
	 *
	 * @var string
	 */
	public $cChaveRef;
	/**
	 * Número da Nota Fiscal<BR><BR>Nota Fiscal Relacionada Modelo 1/1A
	 *
	 * @var string
	 */
	public $nNFRef;
	/**
	 * Série da NF Referenciada.<BR><BR>Nota Fiscal Relacionada Modelo 1/1A
	 *
	 * @var string
	 */
	public $cSerieRef;
	/**
	 * Data de emissão da NF Referenciada.<BR><BR>Nota Fiscal Relacionada Modelo 1/1A
	 *
	 * @var string
	 */
	public $dtEmissaoRef;
	/**
	 * CNPJ da Emitente da NF Referenciada.<BR><BR>Nota Fiscal Relacionada Modelo 1/1A
	 *
	 * @var string
	 */
	public $cnpjEmitRef;
	/**
	 * Estado do Emitente da NF Referenciada.<BR><BR>Nota Fiscal Relacionada Modelo 1/1A
	 *
	 * @var string
	 */
	public $cUfRef;
	/**
	 * Número da Nota Fiscal relacionada do Produtor Rural.<BR><BR>Nota Fiscal Relacionada do Produtor Rural
	 *
	 * @var string
	 */
	public $nNfPR;
	/**
	 * Série da NF do Produtor Rural.<BR><BR>Nota Fiscal Relacionada do Produtor Rural
	 *
	 * @var string
	 */
	public $cSeriePR;
	/**
	 * Data de emissão da NF do Produtor Rural.<BR><BR>Nota Fiscal Relacionada do Produtor Rural
	 *
	 * @var string
	 */
	public $dtEmissaoPR;
	/**
	 * CNPJ/CPF do Produtor Rural.<BR><BR>Nota Fiscal Relacionada do Produtor Rural
	 *
	 * @var string
	 */
	public $cnpjPR;
	/**
	 * Inscrição Estadual do Produtor Rural.<BR><BR>Nota Fiscal Relacionada do Produtor Rural
	 *
	 * @var string
	 */
	public $InscrEstPR;
	/**
	 * Estado do Produtor Rural.<BR><BR>Nota Fiscal Relacionada do Produtor Rural
	 *
	 * @var string
	 */
	public $cUfPR;
	/**
	 * Número do COO - Contador de Ordem de Operação.<BR><BR>Cupom Fiscal Relacionado
	 *
	 * @var string
	 */
	public $nCOORef;
	/**
	 * Número de Ordem Sequencial do ECF.
	 *
	 * @var string
	 */
	public $nECFRef;
	/**
	 * Indicador de Presença da Operação.
	 *
	 * @var string
	 */
	public $indPresenca;
}

/**
 * Informações Adicionais do Item
 *
 * @pw_element decimal $nPesoLiq Peso Líquido (Kg)
 * @pw_element decimal $nPesoBruto Peso Bruto (Kg)
 * @pw_element decimal $nAliqIBPT Alíquota IBPT
 * @pw_element string $cPedCompra Número do Pedido de Compra
 * @pw_element integer $nItemPedCompra Item do Pedido de Compra
 * @pw_element string $cInfItemNF Informações para a Nota Fiscal
 * @pw_element string $cNaoMovEstoque Não gerar a saída de estoque deste item ao emitir a NF-e (S/N)
 * @pw_complex infAdicItem
 */
class infAdicItem{
	/**
	 * Peso Líquido (Kg)
	 *
	 * @var decimal
	 */
	public $nPesoLiq;
	/**
	 * Peso Bruto (Kg)
	 *
	 * @var decimal
	 */
	public $nPesoBruto;
	/**
	 * Alíquota IBPT
	 *
	 * @var decimal
	 */
	public $nAliqIBPT;
	/**
	 * Número do Pedido de Compra
	 *
	 * @var string
	 */
	public $cPedCompra;
	/**
	 * Item do Pedido de Compra
	 *
	 * @var integer
	 */
	public $nItemPedCompra;
	/**
	 * Informações para a Nota Fiscal
	 *
	 * @var string
	 */
	public $cInfItemNF;
	/**
	 * Não gerar a saída de estoque deste item ao emitir a NF-e (S/N)
	 *
	 * @var string
	 */
	public $cNaoMovEstoque;
}

/**
 * IPI
 *
 * @pw_element string $cSitTribIPI Situação Tributária do IPI
 * @pw_element string $cTpCalcIPI Tipo de Cálculo para obter o IPI
 * @pw_element decimal $nBCIPI Base de Cálculo do IPI
 * @pw_element string $cEnqIPI Enquadramento do IPI
 * @pw_element decimal $nAliqIPI Alíquota do IPI (%)
 * @pw_element decimal $nQtdUTIPI Qtd Unidades Tributáveis
 * @pw_element decimal $nValIPIUT Valor do IPI por Unid. Tributável
 * @pw_element decimal $nValIPI Valor do IPI
 * @pw_complex IPI
 */
class IPIRemessa{
	/**
	 * Situação Tributária do IPI
	 *
	 * @var string
	 */
	public $cSitTribIPI;
	/**
	 * Tipo de Cálculo para obter o IPI
	 *
	 * @var string
	 */
	public $cTpCalcIPI;
	/**
	 * Base de Cálculo do IPI
	 *
	 * @var decimal
	 */
	public $nBCIPI;
	/**
	 * Enquadramento do IPI
	 *
	 * @var string
	 */
	public $cEnqIPI;
	/**
	 * Alíquota do IPI (%)
	 *
	 * @var decimal
	 */
	public $nAliqIPI;
	/**
	 * Qtd Unidades Tributáveis
	 *
	 * @var decimal
	 */
	public $nQtdUTIPI;
	/**
	 * Valor do IPI por Unid. Tributável
	 *
	 * @var decimal
	 */
	public $nValIPIUT;
	/**
	 * Valor do IPI
	 *
	 * @var decimal
	 */
	public $nValIPI;
}

/**
 * Lista de NF-es geradas
 *
 * @pw_element integer $nNumLote Número do lote da NF-e
 * @pw_element string $cStatusLote Status do Lote da NF-e.
 * @pw_element integer $nRecibo Recibo
 * @pw_element string $contingencia NF-e emitida em contingência
 * @pw_element string $cNumNFe Número da NF-e gerada
 * @pw_element string $cSerieNFe Série da NF-e
 * @pw_element string $cStatusNFe Chave de Acesso da NF-e
 * @pw_element string $cChaveNFe Chave de Acesso da NF-e
 * @pw_element integer $nProtocolo Número do Protocolo
 * @pw_element string $cTipo Tipo de Emissão.<BR>Pode ser:<BR>E - Entrada<BR>S - Saída
 * @pw_element string $dtEmissao Data da Emissão da NF-e
 * @pw_element string $hrEmissao Hora da Emissão da NF-e
 * @pw_element string $dtFatura Data do faturamento
 * @pw_element string $hrFatura Hora de Faturamento
 * @pw_element string $dtSaida Data de Saída
 * @pw_element string $hrSaida Hora de Saída da NF-e
 * @pw_element mensagensArray $mensagens Mensagens de Erros
 * @pw_element string $cXmlDistribuicao XML de distribuição da NF-e
 * @pw_element string $cDanfe Link para o DANFE da NF-e gerada.
 * @pw_complex ListaNfe
 */
class ListaNfeRemessa{
	/**
	 * Número do lote da NF-e
	 *
	 * @var integer
	 */
	public $nNumLote;
	/**
	 * Status do Lote da NF-e.
	 *
	 * @var string
	 */
	public $cStatusLote;
	/**
	 * Recibo
	 *
	 * @var integer
	 */
	public $nRecibo;
	/**
	 * NF-e emitida em contingência
	 *
	 * @var string
	 */
	public $contingencia;
	/**
	 * Número da NF-e gerada
	 *
	 * @var string
	 */
	public $cNumNFe;
	/**
	 * Série da NF-e
	 *
	 * @var string
	 */
	public $cSerieNFe;
	/**
	 * Chave de Acesso da NF-e
	 *
	 * @var string
	 */
	public $cStatusNFe;
	/**
	 * Chave de Acesso da NF-e
	 *
	 * @var string
	 */
	public $cChaveNFe;
	/**
	 * Número do Protocolo
	 *
	 * @var integer
	 */
	public $nProtocolo;
	/**
	 * Tipo de Emissão.<BR>Pode ser:<BR>E - Entrada<BR>S - Saída
	 *
	 * @var string
	 */
	public $cTipo;
	/**
	 * Data da Emissão da NF-e
	 *
	 * @var string
	 */
	public $dtEmissao;
	/**
	 * Hora da Emissão da NF-e
	 *
	 * @var string
	 */
	public $hrEmissao;
	/**
	 * Data do faturamento
	 *
	 * @var string
	 */
	public $dtFatura;
	/**
	 * Hora de Faturamento
	 *
	 * @var string
	 */
	public $hrFatura;
	/**
	 * Data de Saída
	 *
	 * @var string
	 */
	public $dtSaida;
	/**
	 * Hora de Saída da NF-e
	 *
	 * @var string
	 */
	public $hrSaida;
	/**
	 * Mensagens de Erros
	 *
	 * @var mensagensArray
	 */
	public $mensagens;
	/**
	 * XML de distribuição da NF-e
	 *
	 * @var string
	 */
	public $cXmlDistribuicao;
	/**
	 * Link para o DANFE da NF-e gerada.
	 *
	 * @var string
	 */
	public $cDanfe;
}


/**
 * Mensagens de Erros
 *
 * @pw_element string $cCodigo Código da mensagem de erro/aviso
 * @pw_element string $cDescricao Descrição da mensagem de erro/aviso.
 * @pw_element string $cCorrecao Correção da descrição de mensagem de erro/aviso.
 * @pw_complex mensagens
 */
class mensagensRemessa{
	/**
	 * Código da mensagem de erro/aviso
	 *
	 * @var string
	 */
	public $cCodigo;
	/**
	 * Descrição da mensagem de erro/aviso.
	 *
	 * @var string
	 */
	public $cDescricao;
	/**
	 * Correção da descrição de mensagem de erro/aviso.
	 *
	 * @var string
	 */
	public $cCorrecao;
}


/**
 * Observações da Remessa
 *
 * @pw_element string $cObs Observações da Remessa
 * @pw_complex obs
 */
class obs{
	/**
	 * Observações da Remessa
	 *
	 * @var string
	 */
	public $cObs;
}

/**
 * PIS
 *
 * @pw_element string $cSitTribPIS Situação Tributária doPIS
 * @pw_element string $cTpCalcPIS Tipo de Cálculo para obter o PIS
 * @pw_element decimal $nBCPIS Base de Cálculo do PIS
 * @pw_element decimal $nAliqPIS Alíquota do PIS (%)
 * @pw_element decimal $nQtdUTPIS Qtd Unidades Tributáveis
 * @pw_element decimal $nValPISUT Valor do PIS por Unid. Tributável
 * @pw_element decimal $nValPIS Valor do PIS
 * @pw_complex PIS
 */
class PIS{
	/**
	 * Situação Tributária doPIS
	 *
	 * @var string
	 */
	public $cSitTribPIS;
	/**
	 * Tipo de Cálculo para obter o PIS
	 *
	 * @var string
	 */
	public $cTpCalcPIS;
	/**
	 * Base de Cálculo do PIS
	 *
	 * @var decimal
	 */
	public $nBCPIS;
	/**
	 * Alíquota do PIS (%)
	 *
	 * @var decimal
	 */
	public $nAliqPIS;
	/**
	 * Qtd Unidades Tributáveis
	 *
	 * @var decimal
	 */
	public $nQtdUTPIS;
	/**
	 * Valor do PIS por Unid. Tributável
	 *
	 * @var decimal
	 */
	public $nValPISUT;
	/**
	 * Valor do PIS
	 *
	 * @var decimal
	 */
	public $nValPIS;
}

/**
 * Itens da Remessa
 *
 * @pw_element integer $nCodIt Código do item da remessa
 * @pw_element string $cCodItInt Código de Integração do Item
 * @pw_element integer $nCodProd Código do Produto
 * @pw_element string $cCodProdInt Código de Integração do Produto
 * @pw_element string $cCFOP Código da CFOP
 * @pw_element decimal $nQtde Quantidade
 * @pw_element decimal $nValUnit Valor do Item
 * @pw_element string $cNCM Código NCM
 * @pw_element string $cEAN Código EAN (GTIN)
 * @pw_element decimal $nDesconto Valor do Desconto
 * @pw_element ICMS $ICMS Informações do ICMS.
 * @pw_element ICMS_ST $ICMS_ST Informações do ICMS-ST.
 * @pw_element ICMS_SN $ICMS_SN Informações do ICMS-Simples Nacional.
 * @pw_element IPI $IPI IPI
 * @pw_element PIS $PIS PIS
 * @pw_element COFINS $COFINS COFINS
 * @pw_element infAdicItem $infAdicItem Informações Adicionais do Item
 * @pw_element string $cCest CEST
 * @pw_element rastreabilidade $rastreabilidade Rastreabilidade do produto
 * @pw_complex produtos
 */
class produtos{
	/**
	 * Código do item da remessa
	 *
	 * @var integer
	 */
	public $nCodIt;
	/**
	 * Código de Integração do Item
	 *
	 * @var string
	 */
	public $cCodItInt;
	/**
	 * Código do Produto
	 *
	 * @var integer
	 */
	public $nCodProd;
	/**
	 * Código de Integração do Produto
	 *
	 * @var string
	 */
	public $cCodProdInt;
	/**
	 * Código da CFOP
	 *
	 * @var string
	 */
	public $cCFOP;
	/**
	 * Quantidade
	 *
	 * @var decimal
	 */
	public $nQtde;
	/**
	 * Valor do Item
	 *
	 * @var decimal
	 */
	public $nValUnit;
	/**
	 * Código NCM
	 *
	 * @var string
	 */
	public $cNCM;
	/**
	 * Código EAN (GTIN)
	 *
	 * @var string
	 */
	public $cEAN;
	/**
	 * Valor do Desconto
	 *
	 * @var decimal
	 */
	public $nDesconto;
	/**
	 * Informações do ICMS.
	 *
	 * @var ICMS
	 */
	public $ICMS;
	/**
	 * Informações do ICMS-ST.
	 *
	 * @var ICMS_ST
	 */
	public $ICMS_ST;
	/**
	 * Informações do ICMS-Simples Nacional.
	 *
	 * @var ICMS_SN
	 */
	public $ICMS_SN;
	/**
	 * IPI
	 *
	 * @var IPI
	 */
	public $IPI;
	/**
	 * PIS
	 *
	 * @var PIS
	 */
	public $PIS;
	/**
	 * COFINS
	 *
	 * @var COFINS
	 */
	public $COFINS;
	/**
	 * Informações Adicionais do Item
	 *
	 * @var infAdicItem
	 */
	public $infAdicItem;
	/**
	 * CEST
	 *
	 * @var string
	 */
	public $cCest;
	/**
	 * Rastreabilidade do produto
	 *
	 * @var rastreabilidade
	 */
	public $rastreabilidade;
}


/**
 * Rastreabilidade do produto
 *
 * @pw_element string $numeroLote Número do Lote
 * @pw_element decimal $qtdeProdutoLote Quantidade de Produto
 * @pw_element string $dataFabricacaoLote Data de Fabricação/Produção
 * @pw_element string $dataValidadeLote Data de Validade
 * @pw_element string $codigoAgregacaoLote Código de Agregação
 * @pw_complex rastreabilidade
 */
class rastreabilidadeRemessa{
	/**
	 * Número do Lote
	 *
	 * @var string
	 */
	public $numeroLote;
	/**
	 * Quantidade de Produto
	 *
	 * @var decimal
	 */
	public $qtdeProdutoLote;
	/**
	 * Data de Fabricação/Produção
	 *
	 * @var string
	 */
	public $dataFabricacaoLote;
	/**
	 * Data de Validade
	 *
	 * @var string
	 */
	public $dataValidadeLote;
	/**
	 * Código de Agregação
	 *
	 * @var string
	 */
	public $codigoAgregacaoLote;
}

/**
 * Chave para Consulta / Exclusão
 *
 * @pw_element integer $nCodRem Código da Remessa
 * @pw_element string $cCodIntRem Código de Integração da Remessa
 * @pw_complex remessaChave
 */
class remessaChave{
	/**
	 * Código da Remessa
	 *
	 * @var integer
	 */
	public $nCodRem;
	/**
	 * Código de Integração da Remessa
	 *
	 * @var string
	 */
	public $cCodIntRem;
}

/**
 * Solicitação de listagem de remessa.
 *
 * @pw_element integer $nPagina Número da página que será listada.
 * @pw_element integer $nRegistrosPorPagina Número de registros por página.
 * @pw_element string $cOrdenarPor Ordem de exibição dos dados. <BR>O padrão é 'CODIGO'
 * @pw_element string $dtAltDe Filtra os registros a partir da data.
 * @pw_element string $dtAltAte Filtra os registros até a data especificada.
 * @pw_element string $hrAltDe Filtra os registros a partir da hora específicada.
 * @pw_element string $hrAltAte Filtra os registros até a hora específicada.
 * @pw_element integer $nIdCliente Filtra os registros do cliente específicado.
 * @pw_element string $cExibirDetalhes Exibir os detalhes da remessa.<BR><BR>Preencher com "S" ou "N".
 * @pw_complex remessaListarRequest
 */
class remessaListarRequest{
	/**
	 * Número da página que será listada.
	 *
	 * @var integer
	 */
	public $nPagina;
	/**
	 * Número de registros por página.
	 *
	 * @var integer
	 */
	public $nRegistrosPorPagina;
	/**
	 * Ordem de exibição dos dados. <BR>O padrão é 'CODIGO'
	 *
	 * @var string
	 */
	public $cOrdenarPor;
	/**
	 * Filtra os registros a partir da data.
	 *
	 * @var string
	 */
	public $dtAltDe;
	/**
	 * Filtra os registros até a data especificada.
	 *
	 * @var string
	 */
	public $dtAltAte;
	/**
	 * Filtra os registros a partir da hora específicada.
	 *
	 * @var string
	 */
	public $hrAltDe;
	/**
	 * Filtra os registros até a hora específicada.
	 *
	 * @var string
	 */
	public $hrAltAte;
	/**
	 * Filtra os registros do cliente específicado.
	 *
	 * @var integer
	 */
	public $nIdCliente;
	/**
	 * Exibir os detalhes da remessa.<BR><BR>Preencher com "S" ou "N".
	 *
	 * @var string
	 */
	public $cExibirDetalhes;
}

/**
 * Resposta da solicitação de listagem de remessa.
 *
 * @pw_element integer $nPagina Número da página que será listada.
 * @pw_element integer $nTotalPaginas Total de páginas encontradas.
 * @pw_element integer $nRegistros Número de registros por página.
 * @pw_element integer $nTotalRegistros Total de registros encontrados.
 * @pw_element remessasArray $remessas Cadastro de Remessa&nbsp;
 * @pw_complex remessaListarResponse
 */
class remessaListarResponse{
	/**
	 * Número da página que será listada.
	 *
	 * @var integer
	 */
	public $nPagina;
	/**
	 * Total de páginas encontradas.
	 *
	 * @var integer
	 */
	public $nTotalPaginas;
	/**
	 * Número de registros por página.
	 *
	 * @var integer
	 */
	public $nRegistros;
	/**
	 * Total de registros encontrados.
	 *
	 * @var integer
	 */
	public $nTotalRegistros;
	/**
	 * Cadastro de Remessa&nbsp;
	 *
	 * @var remessasArray
	 */
	public $remessas;
}

/**
 * Cadastro de Remessa
 *
 * @pw_element cabec $cabec Cabeçalho da Remessa de Produtos
 * @pw_element frete $frete Dados do Frete para Remessa&nbsp;
 * @pw_element infAdic $infAdic Informações Adicionais da Remessa
 * @pw_element email $email Email para o Cliente (ou Destinatário)
 * @pw_element obs $obs Observações da Remessa
 * @pw_element produtosArray $produtos Itens da Remessa
 * @pw_complex remessas
 */
class remessas{
	/**
	 * Cabeçalho da Remessa de Produtos
	 *
	 * @var cabec
	 */
	public $cabec;
	/**
	 * Dados do Frete para Remessa&nbsp;
	 *
	 * @var frete
	 */
	public $frete;
	/**
	 * Informações Adicionais da Remessa
	 *
	 * @var infAdic
	 */
	public $infAdic;
	/**
	 * Email para o Cliente (ou Destinatário)
	 *
	 * @var email
	 */
	public $email;
	/**
	 * Observações da Remessa
	 *
	 * @var obs
	 */
	public $obs;
	/**
	 * Itens da Remessa
	 *
	 * @var produtosArray
	 */
	public $produtos;
}


/**
 * Status da Remessa no Omie
 *
 * @pw_element integer $nCodRem Código da Remessa
 * @pw_element string $cCodIntRem Código de Integração da Remessa
 * @pw_element string $cCodStatus Código do Status
 * @pw_element string $cDesStatus Descrição do Status da Remessa
 * @pw_element string $cNumeroRemessa Número da Remessa exibido na tela.
 * @pw_complex remessaStatus
 */
class remessaStatus{
	/**
	 * Código da Remessa
	 *
	 * @var integer
	 */
	public $nCodRem;
	/**
	 * Código de Integração da Remessa
	 *
	 * @var string
	 */
	public $cCodIntRem;
	/**
	 * Código do Status
	 *
	 * @var string
	 */
	public $cCodStatus;
	/**
	 * Descrição do Status da Remessa
	 *
	 * @var string
	 */
	public $cDesStatus;
	/**
	 * Número da Remessa exibido na tela.
	 *
	 * @var string
	 */
	public $cNumeroRemessa;
}

/**
 * Solicitação de consulta do Status da Remessa.
 *
 * @pw_element integer $nCodRem Código da Remessa
 * @pw_element string $cCodIntRem Código de Integração da Remessa
 * @pw_complex remessaStatusRequest
 */
class remessaStatusRequest{
	/**
	 * Código da Remessa
	 *
	 * @var integer
	 */
	public $nCodRem;
	/**
	 * Código de Integração da Remessa
	 *
	 * @var string
	 */
	public $cCodIntRem;
}

/**
 * Resposta da solicitação de consulta do Status da Remessa.
 *
 * @pw_element integer $nCodRem Código da Remessa
 * @pw_element string $cCodIntRem Código de Integração da Remessa
 * @pw_element string $cNumeroRemessa Número da Remessa exibido na tela.
 * @pw_element string $cancelada NF-e Cancelada?
 * @pw_element string $faturada Nota Fiscal foi faturada
 * @pw_element string $cAmbiente Ambiente da NF-e (Danfe)
 * @pw_element decimal $nValorTotal Valor total da remessa
 * @pw_element ListaNfeArray $ListaNfe Lista de NF-es geradas
 * @pw_complex remessaStatusResponse
 */
class remessaStatusResponse{
	/**
	 * Código da Remessa
	 *
	 * @var integer
	 */
	public $nCodRem;
	/**
	 * Código de Integração da Remessa
	 *
	 * @var string
	 */
	public $cCodIntRem;
	/**
	 * Número da Remessa exibido na tela.
	 *
	 * @var string
	 */
	public $cNumeroRemessa;
	/**
	 * NF-e Cancelada?
	 *
	 * @var string
	 */
	public $cancelada;
	/**
	 * Nota Fiscal foi faturada
	 *
	 * @var string
	 */
	public $faturada;
	/**
	 * Ambiente da NF-e (Danfe)
	 *
	 * @var string
	 */
	public $cAmbiente;
	/**
	 * Valor total da remessa
	 *
	 * @var decimal
	 */
	public $nValorTotal;
	/**
	 * Lista de NF-es geradas
	 *
	 * @var ListaNfeArray
	 */
	public $ListaNfe;
}

/**
 * Erro gerado pela aplicação.
 *
 * @pw_element integer $code Codigo do erro
 * @pw_element string $description Descricao do erro
 * @pw_element string $referer Origem do erro
 * @pw_element boolean $fatal Indica se eh um erro fatal
 * @pw_complex omie_fail
 */
if (!class_exists('omie_fail')) {
class omie_fail{
	/**
	 * Codigo do erro
	 *
	 * @var integer
	 */
	public $code;
	/**
	 * Descricao do erro
	 *
	 * @var string
	 */
	public $description;
	/**
	 * Origem do erro
	 *
	 * @var string
	 */
	public $referer;
	/**
	 * Indica se eh um erro fatal
	 *
	 * @var boolean
	 */
	public $fatal;
}
}