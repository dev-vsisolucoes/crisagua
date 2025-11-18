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
 * @service CenariosImpostosSoapClient
 * @author omie
 */
class CenariosImpostosSoapClient {
	/**
	 * The WSDL URI
	 *
	 * @var string
	 */
	public static $_WsdlUri='http://app.omie.com.br/api/v1/geral/cenarios/?WSDL';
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
	 * Lista os cenários de impostos.
	 *
	 * @param cenariosListarRequest $cenariosListarRequest Solicitação de listagem de Cenários de Impostos.
	 * @return cenariosListarResponse Resposta da solicitação de listagem de Cenários de Impostos.
	 */
	public function ListarCenarios($cenariosListarRequest){
		return self::_Call('ListarCenarios',Array(
			$cenariosListarRequest
		));
	}
}

/**
 * Lista de Cenários de Impostos encontrados.
 *
 * @pw_element integer $nCodigo Código do Cenário de Impostos.
 * @pw_element string $cNome Nome do Cenário de Impostos.
 * @pw_element boolean $padrao Indica se o Cenário de Impostos é padrão.
 * @pw_element boolean $industria Indica se o cenário se aplica a Indústria.
 * @pw_element boolean $comercioVarejista Indica se o Cenário de Impostos se aplica ao Comércio (Varejista).
 * @pw_element boolean $comercioAtacadista Indica se o Cenário de Impostos se aplica ao Comércio (Atacadista).
 * @pw_element boolean $prestadorServico Indica se o Cenário de Impostos se aplica a Prestação de Serviço.
 * @pw_element boolean $construcaoCivil Indica se o Cenário de Impostos se aplica a Construção Civil.
 * @pw_element string $dInc Data de Inclusão.
 * @pw_element string $hInc Hora de inclusão.
 * @pw_element string $uInc Código do usuário que realizou a inclusão.
 * @pw_element string $dAlt Data de alteração.
 * @pw_element string $hAlt Hora de alteração.
 * @pw_element string $uAlt Código do usuário que realizou a alteração.
 * @pw_complex cenariosEncontrados
 */
class cenariosEncontrados{
	/**
	 * Código do Cenário de Impostos.
	 *
	 * @var integer
	 */
	public $nCodigo;
	/**
	 * Nome do Cenário de Impostos.
	 *
	 * @var string
	 */
	public $cNome;
	/**
	 * Indica se o Cenário de Impostos é padrão.
	 *
	 * @var boolean
	 */
	public $padrao;
	/**
	 * Indica se o cenário se aplica a Indústria.
	 *
	 * @var boolean
	 */
	public $industria;
	/**
	 * Indica se o Cenário de Impostos se aplica ao Comércio (Varejista).
	 *
	 * @var boolean
	 */
	public $comercioVarejista;
	/**
	 * Indica se o Cenário de Impostos se aplica ao Comércio (Atacadista).
	 *
	 * @var boolean
	 */
	public $comercioAtacadista;
	/**
	 * Indica se o Cenário de Impostos se aplica a Prestação de Serviço.
	 *
	 * @var boolean
	 */
	public $prestadorServico;
	/**
	 * Indica se o Cenário de Impostos se aplica a Construção Civil.
	 *
	 * @var boolean
	 */
	public $construcaoCivil;
	/**
	 * Data de Inclusão.
	 *
	 * @var string
	 */
	public $dInc;
	/**
	 * Hora de inclusão.
	 *
	 * @var string
	 */
	public $hInc;
	/**
	 * Código do usuário que realizou a inclusão.
	 *
	 * @var string
	 */
	public $uInc;
	/**
	 * Data de alteração.
	 *
	 * @var string
	 */
	public $dAlt;
	/**
	 * Hora de alteração.
	 *
	 * @var string
	 */
	public $hAlt;
	/**
	 * Código do usuário que realizou a alteração.
	 *
	 * @var string
	 */
	public $uAlt;
}


/**
 * Solicitação de listagem de Cenários de Impostos.
 *
 * @pw_element integer $nPagina Número da página que será listada.
 * @pw_element integer $nRegPorPagina Número de registros por página.
 * @pw_complex cenariosListarRequest
 */
class cenariosListarRequest{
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
}

/**
 * Resposta da solicitação de listagem de Cenários de Impostos.
 *
 * @pw_element integer $nPagina Número da página que será listada.
 * @pw_element integer $nTotPaginas Total de páginas encontradas.
 * @pw_element integer $nRegistros Número de registros por página.
 * @pw_element integer $nTotRegistros Total de registros encontrados.
 * @pw_element cenariosEncontradosArray $cenariosEncontrados Lista de Cenários de Impostos encontrados.
 * @pw_complex cenariosListarResponse
 */
class cenariosListarResponse{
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
	 * Lista de Cenários de Impostos encontrados.
	 *
	 * @var cenariosEncontradosArray
	 */
	public $cenariosEncontrados;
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