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
 * @service MovimentoEstoqueSoapClient
 * @author omie
 */
class MovimentoEstoqueSoapClient {
	/**
	 * The WSDL URI
	 *
	 * @var string
	 */
	public static $_WsdlUri='http://app.omie.com.br/api/v1/estoque/movestoque/?WSDL';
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
	 * Lista os movimentos de entrada/saida de um período.
	 *
	 * @param epListarRequest $epListarRequest Solicitação da listagem movimentos de estoque de entrada/saida de um período.
	 * @return epListarResponse Resposta da solicitação da listagem movimentos de estoque de entrada/saida de um período.
	 */
	public function ListarMovimentos($epListarRequest){
		return self::_Call('ListarMovimentos',Array(
			$epListarRequest
		));
	}

	/**
	 * Consulta a previsão de venda em estoque de um produto.
	 *
	 * @param epPrevisaoRequest $epPrevisaoRequest Previsão de estoque do produto.
	 * @return epPrevisaoResponse Previsão de estoque do produto.
	 */
	public function ConsultarPrevisao($epPrevisaoRequest){
		return self::_Call('ConsultarPrevisao',Array(
			$epPrevisaoRequest
		));
	}
}

/**
 * Lista os cadastros de produtos encontrados.
 *
 * @pw_element integer $nCodProd Código do produto.<BR>(Gerado internamente, não é visualizado na tela)
 * @pw_element string $cCodIntProd Código de Integração do produto.<BR>(Utilizado em produtos criados via API, não é visualizado na tela)
 * @pw_element string $cCodigo Código do produto, conforme o fornecedor utiliza.
 * @pw_element string $cDescricao Descrição do produto.
 * @pw_element movimentosArray $movimentos Movimentos de entrada/saída do produto.
 * @pw_complex cadastros
 */
class cadastros{
	/**
	 * Código do produto.<BR>(Gerado internamente, não é visualizado na tela)
	 *
	 * @var integer
	 */
	public $nCodProd;
	/**
	 * Código de Integração do produto.<BR>(Utilizado em produtos criados via API, não é visualizado na tela)
	 *
	 * @var string
	 */
	public $cCodIntProd;
	/**
	 * Código do produto, conforme o fornecedor utiliza.
	 *
	 * @var string
	 */
	public $cCodigo;
	/**
	 * Descrição do produto.
	 *
	 * @var string
	 */
	public $cDescricao;
	/**
	 * Movimentos de entrada/saída do produto.
	 *
	 * @var movimentosArray
	 */
	public $movimentos;
}


/**
 * Movimentos de entrada/saída do produto.
 *
 * @pw_element string $dDataMovimento Data do movimento.
 * @pw_element decimal $nQtdeEntradas Quantidade total de entradas para o dia.
 * @pw_element decimal $nQtdeSaidas Quantidade total de saídas para o dia.
 * @pw_complex movimentos
 */
class movimentos{
	/**
	 * Data do movimento.
	 *
	 * @var string
	 */
	public $dDataMovimento;
	/**
	 * Quantidade total de entradas para o dia.
	 *
	 * @var decimal
	 */
	public $nQtdeEntradas;
	/**
	 * Quantidade total de saídas para o dia.
	 *
	 * @var decimal
	 */
	public $nQtdeSaidas;
}


/**
 * Solicitação da listagem movimentos de estoque de entrada/saida de um período.
 *
 * @pw_element integer $pagina Número da página retornada
 * @pw_element integer $registros_por_pagina Número de registros retornados na página.
 * @pw_element string $apenas_importado_api Exibir apenas os registros gerados pela API
 * @pw_element string $ordenar_por Ordem de exibição dos dados. Padrão: Código.
 * @pw_element string $ordem_decrescente Se a lista será apresentada em ordem decrescente.
 * @pw_element string $data_inicial Data de inicio do período a ser pesquisado.
 * @pw_element string $data_final Data final do período a ser pesquisado.
 * @pw_complex epListarRequest
 */
class epListarRequest{
	/**
	 * Número da página retornada
	 *
	 * @var integer
	 */
	public $pagina;
	/**
	 * Número de registros retornados na página.
	 *
	 * @var integer
	 */
	public $registros_por_pagina;
	/**
	 * Exibir apenas os registros gerados pela API
	 *
	 * @var string
	 */
	public $apenas_importado_api;
	/**
	 * Ordem de exibição dos dados. Padrão: Código.
	 *
	 * @var string
	 */
	public $ordenar_por;
	/**
	 * Se a lista será apresentada em ordem decrescente.
	 *
	 * @var string
	 */
	public $ordem_decrescente;
	/**
	 * Data de inicio do período a ser pesquisado.
	 *
	 * @var string
	 */
	public $data_inicial;
	/**
	 * Data final do período a ser pesquisado.
	 *
	 * @var string
	 */
	public $data_final;
}

/**
 * Resposta da solicitação da listagem movimentos de estoque de entrada/saida de um período.
 *
 * @pw_element integer $pagina Número da página retornada
 * @pw_element integer $total_de_paginas Número total de páginas
 * @pw_element integer $registros Número de registros retornados na página.
 * @pw_element integer $total_de_registros total de registros encontrados
 * @pw_element cadastrosArray $cadastros Lista os cadastros de produtos encontrados.
 * @pw_complex epListarResponse
 */
class epListarResponse{
	/**
	 * Número da página retornada
	 *
	 * @var integer
	 */
	public $pagina;
	/**
	 * Número total de páginas
	 *
	 * @var integer
	 */
	public $total_de_paginas;
	/**
	 * Número de registros retornados na página.
	 *
	 * @var integer
	 */
	public $registros;
	/**
	 * total de registros encontrados
	 *
	 * @var integer
	 */
	public $total_de_registros;
	/**
	 * Lista os cadastros de produtos encontrados.
	 *
	 * @var cadastrosArray
	 */
	public $cadastros;
}

/**
 * Previsão de estoque do produto.
 *
 * @pw_element integer $nCodProd Código do produto.<BR>(Gerado internamente, não é visualizado na tela)
 * @pw_element string $cCodIntProd Código de Integração do produto.<BR>(Utilizado em produtos criados via API, não é visualizado na tela)
 * @pw_element string $cCodigo Código do produto, conforme o fornecedor utiliza.
 * @pw_element string $dDtInicial Data inicial da pesquisa.
 * @pw_element string $dDtFinal Data final da pesquisa.
 * @pw_complex epPrevisaoRequest
 */
class epPrevisaoRequest{
	/**
	 * Código do produto.<BR>(Gerado internamente, não é visualizado na tela)
	 *
	 * @var integer
	 */
	public $nCodProd;
	/**
	 * Código de Integração do produto.<BR>(Utilizado em produtos criados via API, não é visualizado na tela)
	 *
	 * @var string
	 */
	public $cCodIntProd;
	/**
	 * Código do produto, conforme o fornecedor utiliza.
	 *
	 * @var string
	 */
	public $cCodigo;
	/**
	 * Data inicial da pesquisa.
	 *
	 * @var string
	 */
	public $dDtInicial;
	/**
	 * Data final da pesquisa.
	 *
	 * @var string
	 */
	public $dDtFinal;
}

/**
 * Previsão de estoque do produto.
 *
 * @pw_element integer $nCodProd Código do produto.<BR>(Gerado internamente, não é visualizado na tela)
 * @pw_element string $cCodIntProd Código de Integração do produto.<BR>(Utilizado em produtos criados via API, não é visualizado na tela)
 * @pw_element string $cCodigo Código do produto, conforme o fornecedor utiliza.
 * @pw_element string $cDescricao Descrição do produto.
 * @pw_element decimal $nQtdePrevista Quantidade prevista de estoque.
 * @pw_complex epPrevisaoResponse
 */
class epPrevisaoResponse{
	/**
	 * Código do produto.<BR>(Gerado internamente, não é visualizado na tela)
	 *
	 * @var integer
	 */
	public $nCodProd;
	/**
	 * Código de Integração do produto.<BR>(Utilizado em produtos criados via API, não é visualizado na tela)
	 *
	 * @var string
	 */
	public $cCodIntProd;
	/**
	 * Código do produto, conforme o fornecedor utiliza.
	 *
	 * @var string
	 */
	public $cCodigo;
	/**
	 * Descrição do produto.
	 *
	 * @var string
	 */
	public $cDescricao;
	/**
	 * Quantidade prevista de estoque.
	 *
	 * @var decimal
	 */
	public $nQtdePrevista;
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