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
 * @service DocumentosFiscaisSoapClient
 * @author omie
 */
class DocumentosFiscaisSoapClient {
	/**
	 * The WSDL URI
	 *
	 * @var string
	 */
	public static $_WsdlUri='http://app.omie.com.br/api/v1/contador/xml/?WSDL';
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
	 * Lista de XMLs de Documentos Fiscais.
	 *
	 * @param xmlListarDocumentosRequest $xmlListarDocumentosRequest Solicitação de listagem de XMLs de Documentos Fiscais.
	 * @return xmlListarDocumentosResponse Resposta da solicitação de listagem de XMLs de Documentos Fiscais.
	 */
	public function ListarDocumentos($xmlListarDocumentosRequest){
		return self::_Call('ListarDocumentos',Array(
			$xmlListarDocumentosRequest
		));
	}
}

/**
 * Lista de XMLs dos documentos encontrados.
 *
 * @pw_element string $nNumero Número do Documento Fiscal.
 * @pw_element string $cSerie Série do Documento Fiscal.
 * @pw_element string $nChave Chave da Documento Fiscal.
 * @pw_element string $dEmissao Data de emissão do Documento Fiscal.
 * @pw_element string $hEmissao Hora de emissão do Documento Fiscal.
 * @pw_element decimal $nValor Valor do Documento Fiscal.
 * @pw_element string $cXml XML do Documento Fiscal.
 * @pw_element integer $nIdCupom ID do Cupom Fiscal (Para NFC-e / CF-e SAT e ECF).
 * @pw_element integer $nIdNF ID da Nota Fiscal (para NF-e / NFS-e).
 * @pw_element integer $nIdCT ID do Conhecimento de Transporte (Para  CT-e / CT-e OS).
 * @pw_element string $cStatus Status do Documento Fiscal.<BR><BR>Pode ser:<BR><BR>00 - Autorizado<BR>10 - Cancelado<BR>20 - Denegado<BR>30 - Devolvido<BR>40 - Pendente (Documento em processo de faturamento)<BR><BR>
 * @pw_complex documentosEncontrados
 */
class documentosEncontrados{
	/**
	 * Número do Documento Fiscal.
	 *
	 * @var string
	 */
	public $nNumero;
	/**
	 * Série do Documento Fiscal.
	 *
	 * @var string
	 */
	public $cSerie;
	/**
	 * Chave da Documento Fiscal.
	 *
	 * @var string
	 */
	public $nChave;
	/**
	 * Data de emissão do Documento Fiscal.
	 *
	 * @var string
	 */
	public $dEmissao;
	/**
	 * Hora de emissão do Documento Fiscal.
	 *
	 * @var string
	 */
	public $hEmissao;
	/**
	 * Valor do Documento Fiscal.
	 *
	 * @var decimal
	 */
	public $nValor;
	/**
	 * XML do Documento Fiscal.
	 *
	 * @var string
	 */
	public $cXml;
	/**
	 * ID do Cupom Fiscal (Para NFC-e / CF-e SAT e ECF).
	 *
	 * @var integer
	 */
	public $nIdCupom;
	/**
	 * ID da Nota Fiscal (para NF-e / NFS-e).
	 *
	 * @var integer
	 */
	public $nIdNF;
	/**
	 * ID do Conhecimento de Transporte (Para  CT-e / CT-e OS).
	 *
	 * @var integer
	 */
	public $nIdCT;
	/**
	 * Status do Documento Fiscal.<BR><BR>Pode ser:<BR><BR>00 - Autorizado<BR>10 - Cancelado<BR>20 - Denegado<BR>30 - Devolvido<BR>40 - Pendente (Documento em processo de faturamento)<BR><BR>
	 *
	 * @var string
	 */
	public $cStatus;
}


/**
 * Solicitação de listagem de XMLs de Documentos Fiscais.
 *
 * @pw_element integer $nPagina Número da página que será listada.
 * @pw_element integer $nRegPorPagina Número de registros por página.
 * @pw_element string $cModelo Modelo do Documento Fiscal:<BR><BR>Pode ser:<BR><BR>00 - ECF<BR>65 - NFC-e<BR>59 - CF-e SAT<BR>55 - NF-e<BR>57 - CT-e<BR>67 - CT-e OS<BR>99 - NFS-e<BR>
 * @pw_element string $cOperacao Tipo de Operação do Documento Fiscal.<BR><BR>Pode ser:<BR><BR>0 - Entrada.<BR>1 - Saída (Default).
 * @pw_element string $cAmbiente Ambiente do Documento Fiscal.<BR><BR>Pode ser:<BR><BR>H - Homologação.<BR>P - Produção (Default).
 * @pw_element string $dEmiInicial Data de emissão inicial do Documento Fiscal.
 * @pw_element string $dEmiFinal Data de emissão final do Documento Fiscal.
 * @pw_element string $hEmiInicial Hora de emissão inicial  do Documento Fiscal.
 * @pw_element string $hEmiFinal Hora de emissão final do Documento Fiscal.
 * @pw_element string $dDtIncInicial Data de Inclusão inicial do Documento Fiscal.
 * @pw_element string $dDtIncFinal Data de Inclusão final do Documento Fiscal.
 * @pw_element string $cHrIncInicial Hora de Inclusão inicial do Documento Fiscal.
 * @pw_element string $cHrIncFinal Hora de Inclusão final do Documento Fiscal.
 * @pw_element integer $nDocInicial Número do Documento Inicial do Documento Fiscal.
 * @pw_element integer $nDocFinal Número do Documento Final do Documento Fiscal.
 * @pw_element string $cSerie Série do Documento Fiscal.
 * @pw_complex xmlListarDocumentosRequest
 */
class xmlListarDocumentosRequest{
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
	public $nRegPorPagina;
	/**
	 * Modelo do Documento Fiscal:<BR><BR>Pode ser:<BR><BR>00 - ECF<BR>65 - NFC-e<BR>59 - CF-e SAT<BR>55 - NF-e<BR>57 - CT-e<BR>67 - CT-e OS<BR>99 - NFS-e<BR>
	 *
	 * @var string
	 */
	public $cModelo;
	/**
	 * Tipo de Operação do Documento Fiscal.<BR><BR>Pode ser:<BR><BR>0 - Entrada.<BR>1 - Saída (Default).
	 *
	 * @var string
	 */
	public $cOperacao;
	/**
	 * Ambiente do Documento Fiscal.<BR><BR>Pode ser:<BR><BR>H - Homologação.<BR>P - Produção (Default).
	 *
	 * @var string
	 */
	public $cAmbiente;
	/**
	 * Data de emissão inicial do Documento Fiscal.
	 *
	 * @var string
	 */
	public $dEmiInicial;
	/**
	 * Data de emissão final do Documento Fiscal.
	 *
	 * @var string
	 */
	public $dEmiFinal;
	/**
	 * Hora de emissão inicial  do Documento Fiscal.
	 *
	 * @var string
	 */
	public $hEmiInicial;
	/**
	 * Hora de emissão final do Documento Fiscal.
	 *
	 * @var string
	 */
	public $hEmiFinal;
	/**
	 * Data de Inclusão inicial do Documento Fiscal.
	 *
	 * @var string
	 */
	public $dDtIncInicial;
	/**
	 * Data de Inclusão final do Documento Fiscal.
	 *
	 * @var string
	 */
	public $dDtIncFinal;
	/**
	 * Hora de Inclusão inicial do Documento Fiscal.
	 *
	 * @var string
	 */
	public $cHrIncInicial;
	/**
	 * Hora de Inclusão final do Documento Fiscal.
	 *
	 * @var string
	 */
	public $cHrIncFinal;
	/**
	 * Número do Documento Inicial do Documento Fiscal.
	 *
	 * @var integer
	 */
	public $nDocInicial;
	/**
	 * Número do Documento Final do Documento Fiscal.
	 *
	 * @var integer
	 */
	public $nDocFinal;
	/**
	 * Série do Documento Fiscal.
	 *
	 * @var string
	 */
	public $cSerie;
}

/**
 * Resposta da solicitação de listagem de XMLs de Documentos Fiscais.
 *
 * @pw_element integer $nPagina Número da página que será listada.
 * @pw_element integer $nTotPaginas Total de páginas encontradas.
 * @pw_element integer $nRegistros Número de registros por página.
 * @pw_element integer $nTotRegistros Total de registros encontrados.
 * @pw_element documentosEncontradosArray $documentosEncontrados Lista de XMLs dos documentos encontrados.
 * @pw_complex xmlListarDocumentosResponse
 */
class xmlListarDocumentosResponse{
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
	public $nTotPaginas;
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
	public $nTotRegistros;
	/**
	 * Lista de XMLs dos documentos encontrados.
	 *
	 * @var documentosEncontradosArray
	 */
	public $documentosEncontrados;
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