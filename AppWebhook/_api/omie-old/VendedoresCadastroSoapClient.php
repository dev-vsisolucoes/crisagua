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
 * @service VendedoresCadastroSoapClient
 * @author omie
 */
class VendedoresCadastroSoapClient {
	/**
	 * The WSDL URI
	 *
	 * @var string
	 */
	public static $_WsdlUri='http://app.omie.com.br/api/v1/geral/vendedores/?WSDL';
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
	 * Inclui um vendedor
	 *
	 * @param vendincluirRequest $vendincluirRequest Solicitação de Inclusão de um vendedor
	 * @return vendIncluirResponse Resposta da Solicitação de inclusão de um vendedor.
	 */
	public function IncluirVendedor($vendincluirRequest){
		return self::_Call('IncluirVendedor',Array(
			$vendincluirRequest
		));
	}

	/**
	 * Altera os dados de um vendedor
	 *
	 * @param vendAlterarRequest $vendAlterarRequest Solicitação de Alteração de um vendedor
	 * @return vendAlterarResponse Resposta da Solicitação de alteração de um vendedor.
	 */
	public function AlterarVendedor($vendAlterarRequest){
		return self::_Call('AlterarVendedor',Array(
			$vendAlterarRequest
		));
	}

	/**
	 * Inclui / Altera um vendedor
	 *
	 * @param vendUpsertRequest $vendUpsertRequest Solicitação de Inclusão/Alteração de um vendedor
	 * @return vendUpsertResponse Resposta da Solicitação de inclusão/alteração de um vendedor.
	 */
	public function UpsertVendedor($vendUpsertRequest){
		return self::_Call('UpsertVendedor',Array(
			$vendUpsertRequest
		));
	}

	/**
	 * Exclui um vendedor
	 *
	 * @param vendExcluirRequest $vendExcluirRequest Solicitação de Exclusão de um fornecedor.
	 * @return vendExcluirResponse Resposta da Solicitação de exclusão de um vendedor.
	 */
	public function ExcluirVendedor($vendExcluirRequest){
		return self::_Call('ExcluirVendedor',Array(
			$vendExcluirRequest
		));
	}

	/**
	 * Consulta os dados de um vendedor
	 *
	 * @param vendConsultarRequest $vendConsultarRequest Solicitação de Consulta de um Vendedor
	 * @return vendConsultarResponse Reposta da consulta de Vendedores
	 */
	public function ConsultarVendedor($vendConsultarRequest){
		return self::_Call('ConsultarVendedor',Array(
			$vendConsultarRequest
		));
	}

	/**
	 * Listagem de Vendedores
	 *
	 * @param vendListarRequest $vendListarRequest Solicitação de Listagem de Vendedores
	 * @return vendListarResponse Resposta da listagem de Vendedores
	 */
	public function ListarVendedores($vendListarRequest){
		return self::_Call('ListarVendedores',Array(
			$vendListarRequest
		));
	}
}

/**
 * Cadastro de Vendedores
 *
 * @pw_element integer $codigo Código do Vendedor
 * @pw_element string $codInt Código de Integração do Vendedor
 * @pw_element string $nome Nome do Vendedor
 * @pw_element string $inativo Indica se o vendedor está inativo [S/N]
 * @pw_element string $email E-mail do vendedor.
 * @pw_element string $fatura_pedido O vendedor pode faturar um pedido?<BR><BR>Informe "S" ou "N".<BR><BR>
 * @pw_element string $visualiza_pedido Visualiza apenas os pedidos em que é o vendedor.<BR><BR>Informar "S" ou "N".<BR>
 * @pw_element decimal $comissao Percentual de Comissão.
 * @pw_complex cadastro
 */
class cadastro{
	/**
	 * Código do Vendedor
	 *
	 * @var integer
	 */
	public $codigo;
	/**
	 * Código de Integração do Vendedor
	 *
	 * @var string
	 */
	public $codInt;
	/**
	 * Nome do Vendedor
	 *
	 * @var string
	 */
	public $nome;
	/**
	 * Indica se o vendedor está inativo [S/N]
	 *
	 * @var string
	 */
	public $inativo;
	/**
	 * E-mail do vendedor.
	 *
	 * @var string
	 */
	public $email;
	/**
	 * O vendedor pode faturar um pedido?<BR><BR>Informe "S" ou "N".<BR><BR>
	 *
	 * @var string
	 */
	public $fatura_pedido;
	/**
	 * Visualiza apenas os pedidos em que é o vendedor.<BR><BR>Informar "S" ou "N".<BR>
	 *
	 * @var string
	 */
	public $visualiza_pedido;
	/**
	 * Percentual de Comissão.
	 *
	 * @var decimal
	 */
	public $comissao;
}


/**
 * Solicitação de Alteração de um vendedor
 *
 * @pw_element integer $codigo Código do Vendedor
 * @pw_element string $codInt Código de Integração do Vendedor
 * @pw_element string $nome Nome do Vendedor
 * @pw_element string $inativo Indica se o vendedor está inativo [S/N]
 * @pw_element string $email E-mail do vendedor.
 * @pw_element string $fatura_pedido O vendedor pode faturar um pedido?<BR><BR>Informe "S" ou "N".<BR><BR>
 * @pw_element string $visualiza_pedido Visualiza apenas os pedidos em que é o vendedor.<BR><BR>Informar "S" ou "N".<BR>
 * @pw_element decimal $comissao Percentual de Comissão.
 * @pw_complex vendAlterarRequest
 */
class vendAlterarRequest{
	/**
	 * Código do Vendedor
	 *
	 * @var integer
	 */
	public $codigo;
	/**
	 * Código de Integração do Vendedor
	 *
	 * @var string
	 */
	public $codInt;
	/**
	 * Nome do Vendedor
	 *
	 * @var string
	 */
	public $nome;
	/**
	 * Indica se o vendedor está inativo [S/N]
	 *
	 * @var string
	 */
	public $inativo;
	/**
	 * E-mail do vendedor.
	 *
	 * @var string
	 */
	public $email;
	/**
	 * O vendedor pode faturar um pedido?<BR><BR>Informe "S" ou "N".<BR><BR>
	 *
	 * @var string
	 */
	public $fatura_pedido;
	/**
	 * Visualiza apenas os pedidos em que é o vendedor.<BR><BR>Informar "S" ou "N".<BR>
	 *
	 * @var string
	 */
	public $visualiza_pedido;
	/**
	 * Percentual de Comissão.
	 *
	 * @var decimal
	 */
	public $comissao;
}

/**
 * Resposta da Solicitação de alteração de um vendedor.
 *
 * @pw_element integer $codigo Código do Vendedor
 * @pw_element string $codInt Código de Integração do Vendedor
 * @pw_element string $status Status do processamento
 * @pw_element string $descricao Descrição do status
 * @pw_complex vendAlterarResponse
 */
class vendAlterarResponse{
	/**
	 * Código do Vendedor
	 *
	 * @var integer
	 */
	public $codigo;
	/**
	 * Código de Integração do Vendedor
	 *
	 * @var string
	 */
	public $codInt;
	/**
	 * Status do processamento
	 *
	 * @var string
	 */
	public $status;
	/**
	 * Descrição do status
	 *
	 * @var string
	 */
	public $descricao;
}

/**
 * Solicitação de Consulta de um Vendedor
 *
 * @pw_element integer $codigo Código do Vendedor
 * @pw_element string $codInt Código de Integração do Vendedor
 * @pw_complex vendConsultarRequest
 */
class vendConsultarRequest{
	/**
	 * Código do Vendedor
	 *
	 * @var integer
	 */
	public $codigo;
	/**
	 * Código de Integração do Vendedor
	 *
	 * @var string
	 */
	public $codInt;
}

/**
 * Reposta da consulta de Vendedores
 *
 * @pw_element integer $codigo Código do Vendedor
 * @pw_element string $codInt Código de Integração do Vendedor
 * @pw_element string $nome Nome do Vendedor
 * @pw_element string $inativo Indica se o vendedor está inativo [S/N]
 * @pw_element string $email E-mail do vendedor.
 * @pw_element string $fatura_pedido O vendedor pode faturar um pedido?<BR><BR>Informe "S" ou "N".<BR><BR>
 * @pw_element string $visualiza_pedido Visualiza apenas os pedidos em que é o vendedor.<BR><BR>Informar "S" ou "N".<BR>
 * @pw_element decimal $comissao Percentual de Comissão.
 * @pw_complex vendConsultarResponse
 */
class vendConsultarResponse{
	/**
	 * Código do Vendedor
	 *
	 * @var integer
	 */
	public $codigo;
	/**
	 * Código de Integração do Vendedor
	 *
	 * @var string
	 */
	public $codInt;
	/**
	 * Nome do Vendedor
	 *
	 * @var string
	 */
	public $nome;
	/**
	 * Indica se o vendedor está inativo [S/N]
	 *
	 * @var string
	 */
	public $inativo;
	/**
	 * E-mail do vendedor.
	 *
	 * @var string
	 */
	public $email;
	/**
	 * O vendedor pode faturar um pedido?<BR><BR>Informe "S" ou "N".<BR><BR>
	 *
	 * @var string
	 */
	public $fatura_pedido;
	/**
	 * Visualiza apenas os pedidos em que é o vendedor.<BR><BR>Informar "S" ou "N".<BR>
	 *
	 * @var string
	 */
	public $visualiza_pedido;
	/**
	 * Percentual de Comissão.
	 *
	 * @var decimal
	 */
	public $comissao;
}

/**
 * Solicitação de Exclusão de um fornecedor.
 *
 * @pw_element integer $codigo Código do Vendedor
 * @pw_element string $codInt Código de Integração do Vendedor
 * @pw_complex vendExcluirRequest
 */
class vendExcluirRequest{
	/**
	 * Código do Vendedor
	 *
	 * @var integer
	 */
	public $codigo;
	/**
	 * Código de Integração do Vendedor
	 *
	 * @var string
	 */
	public $codInt;
}

/**
 * Resposta da Solicitação de exclusão de um vendedor.
 *
 * @pw_element integer $codigo Código do Vendedor
 * @pw_element string $codInt Código de Integração do Vendedor
 * @pw_element string $status Status do processamento
 * @pw_element string $descricao Descrição do status
 * @pw_complex vendExcluirResponse
 */
class vendExcluirResponse{
	/**
	 * Código do Vendedor
	 *
	 * @var integer
	 */
	public $codigo;
	/**
	 * Código de Integração do Vendedor
	 *
	 * @var string
	 */
	public $codInt;
	/**
	 * Status do processamento
	 *
	 * @var string
	 */
	public $status;
	/**
	 * Descrição do status
	 *
	 * @var string
	 */
	public $descricao;
}

/**
 * Solicitação de Inclusão de um vendedor
 *
 * @pw_element string $codInt Código de Integração do Vendedor
 * @pw_element string $nome Nome do Vendedor
 * @pw_element string $inativo Indica se o vendedor está inativo [S/N]
 * @pw_element string $email E-mail do vendedor.
 * @pw_element string $fatura_pedido O vendedor pode faturar um pedido?<BR><BR>Informe "S" ou "N".<BR><BR>
 * @pw_element string $visualiza_pedido Visualiza apenas os pedidos em que é o vendedor.<BR><BR>Informar "S" ou "N".<BR>
 * @pw_element decimal $comissao Percentual de Comissão.
 * @pw_complex vendincluirRequest
 */
class vendincluirRequest{
	/**
	 * Código de Integração do Vendedor
	 *
	 * @var string
	 */
	public $codInt;
	/**
	 * Nome do Vendedor
	 *
	 * @var string
	 */
	public $nome;
	/**
	 * Indica se o vendedor está inativo [S/N]
	 *
	 * @var string
	 */
	public $inativo;
	/**
	 * E-mail do vendedor.
	 *
	 * @var string
	 */
	public $email;
	/**
	 * O vendedor pode faturar um pedido?<BR><BR>Informe "S" ou "N".<BR><BR>
	 *
	 * @var string
	 */
	public $fatura_pedido;
	/**
	 * Visualiza apenas os pedidos em que é o vendedor.<BR><BR>Informar "S" ou "N".<BR>
	 *
	 * @var string
	 */
	public $visualiza_pedido;
	/**
	 * Percentual de Comissão.
	 *
	 * @var decimal
	 */
	public $comissao;
}

/**
 * Resposta da Solicitação de inclusão de um vendedor.
 *
 * @pw_element integer $codigo Código do Vendedor
 * @pw_element string $codInt Código de Integração do Vendedor
 * @pw_element string $status Status do processamento
 * @pw_element string $descricao Descrição do status
 * @pw_complex vendIncluirResponse
 */
class vendIncluirResponse{
	/**
	 * Código do Vendedor
	 *
	 * @var integer
	 */
	public $codigo;
	/**
	 * Código de Integração do Vendedor
	 *
	 * @var string
	 */
	public $codInt;
	/**
	 * Status do processamento
	 *
	 * @var string
	 */
	public $status;
	/**
	 * Descrição do status
	 *
	 * @var string
	 */
	public $descricao;
}

/**
 * Solicitação de Listagem de Vendedores
 *
 * @pw_element integer $pagina Número da página que será listada.
 * @pw_element integer $registros_por_pagina Número de registros por página.
 * @pw_element string $apenas_importado_api Exibir apenas os registros gerados pela API.
 * @pw_element string $ordenar_por Ordem de exibição dos dados. <BR>O padrão é 'CODIGO'
 * @pw_element string $ordem_descrescente Exibir em Ordem Crescente ou Decrescente
 * @pw_element string $filtrar_por_data_de Filtra os registros até a data especificada.
 * @pw_element string $filtrar_por_data_ate Filtra os registros até a data especificada.
 * @pw_element string $filtrar_apenas_inclusao Filtra os registros exibindos apenas os incluídos.
 * @pw_element string $filtrar_apenas_alteracao Filtra os registros exibindos apenas os alterados.
 * @pw_complex vendListarRequest
 */
class vendListarRequest{
	/**
	 * Número da página que será listada.
	 *
	 * @var integer
	 */
	public $pagina;
	/**
	 * Número de registros por página.
	 *
	 * @var integer
	 */
	public $registros_por_pagina;
	/**
	 * Exibir apenas os registros gerados pela API.
	 *
	 * @var string
	 */
	public $apenas_importado_api;
	/**
	 * Ordem de exibição dos dados. <BR>O padrão é 'CODIGO'
	 *
	 * @var string
	 */
	public $ordenar_por;
	/**
	 * Exibir em Ordem Crescente ou Decrescente
	 *
	 * @var string
	 */
	public $ordem_descrescente;
	/**
	 * Filtra os registros até a data especificada.
	 *
	 * @var string
	 */
	public $filtrar_por_data_de;
	/**
	 * Filtra os registros até a data especificada.
	 *
	 * @var string
	 */
	public $filtrar_por_data_ate;
	/**
	 * Filtra os registros exibindos apenas os incluídos.
	 *
	 * @var string
	 */
	public $filtrar_apenas_inclusao;
	/**
	 * Filtra os registros exibindos apenas os alterados.
	 *
	 * @var string
	 */
	public $filtrar_apenas_alteracao;
}

/**
 * Resposta da listagem de Vendedores
 *
 * @pw_element integer $pagina Número da página que será listada.
 * @pw_element integer $total_de_paginas Total de páginas encontradas.
 * @pw_element integer $registros Número de registros por página.
 * @pw_element integer $total_de_registros Total de registros encontrados.
 * @pw_element cadastroArray $cadastro Cadastro de Vendedores
 * @pw_complex vendListarResponse
 */
class vendListarResponse{
	/**
	 * Número da página que será listada.
	 *
	 * @var integer
	 */
	public $pagina;
	/**
	 * Total de páginas encontradas.
	 *
	 * @var integer
	 */
	public $total_de_paginas;
	/**
	 * Número de registros por página.
	 *
	 * @var integer
	 */
	public $registros;
	/**
	 * Total de registros encontrados.
	 *
	 * @var integer
	 */
	public $total_de_registros;
	/**
	 * Cadastro de Vendedores
	 *
	 * @var cadastroArray
	 */
	public $cadastro;
}

/**
 * Solicitação de Inclusão/Alteração de um vendedor
 *
 * @pw_element integer $codigo Código do Vendedor
 * @pw_element string $codInt Código de Integração do Vendedor
 * @pw_element string $nome Nome do Vendedor
 * @pw_element string $inativo Indica se o vendedor está inativo [S/N]
 * @pw_element string $email E-mail do vendedor.
 * @pw_element string $fatura_pedido O vendedor pode faturar um pedido?<BR><BR>Informe "S" ou "N".<BR><BR>
 * @pw_element string $visualiza_pedido Visualiza apenas os pedidos em que é o vendedor.<BR><BR>Informar "S" ou "N".<BR>
 * @pw_element decimal $comissao Percentual de Comissão.
 * @pw_complex vendUpsertRequest
 */
class vendUpsertRequest{
	/**
	 * Código do Vendedor
	 *
	 * @var integer
	 */
	public $codigo;
	/**
	 * Código de Integração do Vendedor
	 *
	 * @var string
	 */
	public $codInt;
	/**
	 * Nome do Vendedor
	 *
	 * @var string
	 */
	public $nome;
	/**
	 * Indica se o vendedor está inativo [S/N]
	 *
	 * @var string
	 */
	public $inativo;
	/**
	 * E-mail do vendedor.
	 *
	 * @var string
	 */
	public $email;
	/**
	 * O vendedor pode faturar um pedido?<BR><BR>Informe "S" ou "N".<BR><BR>
	 *
	 * @var string
	 */
	public $fatura_pedido;
	/**
	 * Visualiza apenas os pedidos em que é o vendedor.<BR><BR>Informar "S" ou "N".<BR>
	 *
	 * @var string
	 */
	public $visualiza_pedido;
	/**
	 * Percentual de Comissão.
	 *
	 * @var decimal
	 */
	public $comissao;
}

/**
 * Resposta da Solicitação de inclusão/alteração de um vendedor.
 *
 * @pw_element integer $codigo Código do Vendedor
 * @pw_element string $codInt Código de Integração do Vendedor
 * @pw_element string $status Status do processamento
 * @pw_element string $descricao Descrição do status
 * @pw_complex vendUpsertResponse
 */
class vendUpsertResponse{
	/**
	 * Código do Vendedor
	 *
	 * @var integer
	 */
	public $codigo;
	/**
	 * Código de Integração do Vendedor
	 *
	 * @var string
	 */
	public $codInt;
	/**
	 * Status do processamento
	 *
	 * @var string
	 */
	public $status;
	/**
	 * Descrição do status
	 *
	 * @var string
	 */
	public $descricao;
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