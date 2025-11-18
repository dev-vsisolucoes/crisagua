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
 * @service PedidoVendaFaturamentoSoapClient
 * @author omie
 */
class PedidoVendaFaturamentoSoapClient {
	/**
	 * The WSDL URI
	 *
	 * @var string
	 */
	public static $_WsdlUri='http://app.omie.com.br/api/v1/produtos/pedidovendafat/?WSDL';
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
	 * Fatura um pedido de venda de produto.
	 *
	 * @param pvpFaturarRequest $pvpFaturarRequest Solicitação de faturamento da Pedido de Venda de Produto.
	 * @return pvpFaturarResponse Resposta da solicitação de faturamento do Pedido de Venda de Produto.
	 */
	public function FaturarPedidoVenda($pvpFaturarRequest){
		return self::_Call('FaturarPedidoVenda',Array(
			$pvpFaturarRequest
		));
	}

	/**
	 * Valida um pedido de venda de produto para faturamento.
	 *
	 * @param pvpValidarRequest $pvpValidarRequest Solicitação de validação da Pedido de Venda de Produto.
	 * @return pvpValidarResponse Resposta da solicitação de validação do Pedido de Venda de Produto.
	 */
	public function ValidarPedidoVenda($pvpValidarRequest){
		return self::_Call('ValidarPedidoVenda',Array(
			$pvpValidarRequest
		));
	}

	/**
	 * Cancela um pedido de venda de produto.
	 *
	 * @param pvpCancelarRequest $pvpCancelarRequest Solicitação de cancelamento da Pedido de Venda de Produto.
	 * @return pvpCancelarResponse Resposta da solicitação de cancelamento do Pedido de Venda de Produto.
	 */
	public function CancelarPedidoVenda($pvpCancelarRequest){
		return self::_Call('CancelarPedidoVenda',Array(
			$pvpCancelarRequest
		));
	}

	/**
	 * Duplica um pedido de venda de produto.
	 *
	 * @param pvpDuplicarRequest $pvpDuplicarRequest Solicitação de cópia do Pedido de Venda de Produto.
	 * @return pvpDuplicarResponse Resposta da solicitação de cópia do Pedido de Venda de Produto.
	 */
	public function DuplicarPedidoVenda($pvpDuplicarRequest){
		return self::_Call('DuplicarPedidoVenda',Array(
			$pvpDuplicarRequest
		));
	}

	/**
	 * Associar código de integração do Pedido de Venda
	 *
	 * @param pvpAssociarCodIntRequest $pvpAssociarCodIntRequest Solicitação de alteração do código de integração do Pedido de Venda de Produto.
	 * @return pvpAssociarCodIntResponse Resposta da solicitação de alteração do código de integração do Pedido de Venda de Produto.
	 */
	public function AssociarCodIntPedidoVenda($pvpAssociarCodIntRequest){
		return self::_Call('AssociarCodIntPedidoVenda',Array(
			$pvpAssociarCodIntRequest
		));
	}
}

/**
 * Solicitação de alteração do código de integração do Pedido de Venda de Produto.
 *
 * @pw_element string $cCodIntPed Código de Integração do Pedido de Venda de Produto.
 * @pw_element integer $nCodPed Código do Pedido de Venda de Produto.
 * @pw_complex pvpAssociarCodIntRequest
 */
class pvpAssociarCodIntRequest{
	/**
	 * Código de Integração do Pedido de Venda de Produto.
	 *
	 * @var string
	 */
	public $cCodIntPed;
	/**
	 * Código do Pedido de Venda de Produto.
	 *
	 * @var integer
	 */
	public $nCodPed;
}

/**
 * Resposta da solicitação de alteração do código de integração do Pedido de Venda de Produto.
 *
 * @pw_element string $cCodIntPed Código de Integração do Pedido de Venda de Produto.
 * @pw_element integer $nCodPed Código do Pedido de Venda de Produto.
 * @pw_element string $cCodStatus Código do Status
 * @pw_element string $cDescStatus Descrição do Status
 * @pw_complex pvpAssociarCodIntResponse
 */
class pvpAssociarCodIntResponse{
	/**
	 * Código de Integração do Pedido de Venda de Produto.
	 *
	 * @var string
	 */
	public $cCodIntPed;
	/**
	 * Código do Pedido de Venda de Produto.
	 *
	 * @var integer
	 */
	public $nCodPed;
	/**
	 * Código do Status
	 *
	 * @var string
	 */
	public $cCodStatus;
	/**
	 * Descrição do Status
	 *
	 * @var string
	 */
	public $cDescStatus;
}

/**
 * Solicitação de cancelamento da Pedido de Venda de Produto.
 *
 * @pw_element string $cCodIntPed Código de Integração do Pedido de Venda de Produto.
 * @pw_element integer $nCodPed Código do Pedido de Venda de Produto.
 * @pw_complex pvpCancelarRequest
 */
class pvpCancelarRequest{
	/**
	 * Código de Integração do Pedido de Venda de Produto.
	 *
	 * @var string
	 */
	public $cCodIntPed;
	/**
	 * Código do Pedido de Venda de Produto.
	 *
	 * @var integer
	 */
	public $nCodPed;
}

/**
 * Resposta da solicitação de cancelamento do Pedido de Venda de Produto.
 *
 * @pw_element string $cCodIntPed Código de Integração do Pedido de Venda de Produto.
 * @pw_element integer $nCodPed Código do Pedido de Venda de Produto.
 * @pw_element string $cCodStatus Código do Status
 * @pw_element string $cDescStatus Descrição do Status
 * @pw_complex pvpCancelarResponse
 */
class pvpCancelarResponse{
	/**
	 * Código de Integração do Pedido de Venda de Produto.
	 *
	 * @var string
	 */
	public $cCodIntPed;
	/**
	 * Código do Pedido de Venda de Produto.
	 *
	 * @var integer
	 */
	public $nCodPed;
	/**
	 * Código do Status
	 *
	 * @var string
	 */
	public $cCodStatus;
	/**
	 * Descrição do Status
	 *
	 * @var string
	 */
	public $cDescStatus;
}

/**
 * Solicitação de cópia do Pedido de Venda de Produto.
 *
 * @pw_element string $cCodIntPed Código de Integração do Pedido de Venda de Produto.
 * @pw_element integer $nCodPed Código do Pedido de Venda de Produto.
 * @pw_complex pvpDuplicarRequest
 */
class pvpDuplicarRequest{
	/**
	 * Código de Integração do Pedido de Venda de Produto.
	 *
	 * @var string
	 */
	public $cCodIntPed;
	/**
	 * Código do Pedido de Venda de Produto.
	 *
	 * @var integer
	 */
	public $nCodPed;
}

/**
 * Resposta da solicitação de cópia do Pedido de Venda de Produto.
 *
 * @pw_element string $cCodIntPed Código de Integração do Pedido de Venda de Produto.
 * @pw_element integer $nCodPed Código do Pedido de Venda de Produto.
 * @pw_element string $cCodStatus Código do Status
 * @pw_element string $cDescStatus Descrição do Status
 * @pw_complex pvpDuplicarResponse
 */
class pvpDuplicarResponse{
	/**
	 * Código de Integração do Pedido de Venda de Produto.
	 *
	 * @var string
	 */
	public $cCodIntPed;
	/**
	 * Código do Pedido de Venda de Produto.
	 *
	 * @var integer
	 */
	public $nCodPed;
	/**
	 * Código do Status
	 *
	 * @var string
	 */
	public $cCodStatus;
	/**
	 * Descrição do Status
	 *
	 * @var string
	 */
	public $cDescStatus;
}

/**
 * Solicitação de faturamento da Pedido de Venda de Produto.
 *
 * @pw_element string $cCodIntPed Código de Integração do Pedido de Venda de Produto.
 * @pw_element integer $nCodPed Código do Pedido de Venda de Produto.
 * @pw_complex pvpFaturarRequest
 */
class pvpFaturarRequest{
	/**
	 * Código de Integração do Pedido de Venda de Produto.
	 *
	 * @var string
	 */
	public $cCodIntPed;
	/**
	 * Código do Pedido de Venda de Produto.
	 *
	 * @var integer
	 */
	public $nCodPed;
}

/**
 * Resposta da solicitação de faturamento do Pedido de Venda de Produto.
 *
 * @pw_element string $cCodIntPed Código de Integração do Pedido de Venda de Produto.
 * @pw_element integer $nCodPed Código do Pedido de Venda de Produto.
 * @pw_element string $cCodStatus Código do Status
 * @pw_element string $cDescStatus Descrição do Status
 * @pw_complex pvpFaturarResponse
 */
class pvpFaturarResponse{
	/**
	 * Código de Integração do Pedido de Venda de Produto.
	 *
	 * @var string
	 */
	public $cCodIntPed;
	/**
	 * Código do Pedido de Venda de Produto.
	 *
	 * @var integer
	 */
	public $nCodPed;
	/**
	 * Código do Status
	 *
	 * @var string
	 */
	public $cCodStatus;
	/**
	 * Descrição do Status
	 *
	 * @var string
	 */
	public $cDescStatus;
}

/**
 * Solicitação de validação da Pedido de Venda de Produto.
 *
 * @pw_element string $cCodIntPed Código de Integração do Pedido de Venda de Produto.
 * @pw_element integer $nCodPed Código do Pedido de Venda de Produto.
 * @pw_complex pvpValidarRequest
 */
class pvpValidarRequest{
	/**
	 * Código de Integração do Pedido de Venda de Produto.
	 *
	 * @var string
	 */
	public $cCodIntPed;
	/**
	 * Código do Pedido de Venda de Produto.
	 *
	 * @var integer
	 */
	public $nCodPed;
}

/**
 * Resposta da solicitação de validação do Pedido de Venda de Produto.
 *
 * @pw_element string $cCodIntPed Código de Integração do Pedido de Venda de Produto.
 * @pw_element integer $nCodPed Código do Pedido de Venda de Produto.
 * @pw_element string $cCodStatus Código do Status
 * @pw_element string $cDescStatus Descrição do Status
 * @pw_complex pvpValidarResponse
 */
class pvpValidarResponse{
	/**
	 * Código de Integração do Pedido de Venda de Produto.
	 *
	 * @var string
	 */
	public $cCodIntPed;
	/**
	 * Código do Pedido de Venda de Produto.
	 *
	 * @var integer
	 */
	public $nCodPed;
	/**
	 * Código do Status
	 *
	 * @var string
	 */
	public $cCodStatus;
	/**
	 * Descrição do Status
	 *
	 * @var string
	 */
	public $cDescStatus;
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