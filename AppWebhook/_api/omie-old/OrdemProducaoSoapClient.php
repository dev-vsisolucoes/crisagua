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
 * @service OrdemProducaoSoapClient
 * @author omie
 */
class OrdemProducaoSoapClient {
	/**
	 * The WSDL URI
	 *
	 * @var string
	 */
	public static $_WsdlUri='http://app.omie.com.br/api/v1/produtos/op/?WSDL';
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
	 * Inclusão de Ordem de Produção.
	 *
	 * @param copIncluirRequest $copIncluirRequest Solicitação de Inclusão da ordem de produção.
	 * @return copIncluirResponse Resposta da solicitação da inclusão de ordem de produção.
	 */
	public function IncluirOrdemProducao($copIncluirRequest){
		return self::_Call('IncluirOrdemProducao',Array(
			$copIncluirRequest
		));
	}

	/**
	 * Alteração de Ordem de Produção.
	 *
	 * @param copAlterarRequest $copAlterarRequest Solicitação de alteração da ordem de produção.
	 * @return copAlterarResponse Resposta da solicitalção da alteração da ordem de produção.
	 */
	public function AlterarOrdemProducao($copAlterarRequest){
		return self::_Call('AlterarOrdemProducao',Array(
			$copAlterarRequest
		));
	}

	/**
	 * Upsert Ordem de Produção.
	 *
	 * @param copUpsertRequest $copUpsertRequest Solicitação de upsert de ordem de produção.
	 * @return copUpsertResponse Resposta da solicitação de upsert de ordem de produção.
	 */
	public function UpsertOrdemProducao($copUpsertRequest){
		return self::_Call('UpsertOrdemProducao',Array(
			$copUpsertRequest
		));
	}

	/**
	 * Exclusão da Ordem de Produção.
	 *
	 * @param copExcluirRequest $copExcluirRequest Solicitação de exclusão da ordem de produção.
	 * @return copExcluirResponse Resposta da solicitação de exclusão da ordem de produção.
	 */
	public function ExcluirOrdemProducao($copExcluirRequest){
		return self::_Call('ExcluirOrdemProducao',Array(
			$copExcluirRequest
		));
	}

	/**
	 * Consulta da ordem de produção.
	 *
	 * @param copConsultarRequest $copConsultarRequest Solicitação da consulta da ordem de produção.
	 * @return copConsultarResponse Resposta da solicitação de consulta de ordem de produção.
	 */
	public function ConsultarOrdemProducao($copConsultarRequest){
		return self::_Call('ConsultarOrdemProducao',Array(
			$copConsultarRequest
		));
	}

	/**
	 * Listagem de Ordem de Produção.
	 *
	 * @param copListarRequest $copListarRequest Solicitação da listagem de ordens de produção.
	 * @return copListarResponse Resposta da solicitação da listagem de ordens de produção.
	 */
	public function ListarOrdemProducao($copListarRequest){
		return self::_Call('ListarOrdemProducao',Array(
			$copListarRequest
		));
	}

	/**
	 * Conclui a Ordem de Produção.
	 *
	 * @param copConcluirRequest $copConcluirRequest Solicitação de conclusão da ordem de produção.
	 * @return copConcluirResponse Resposta da solicitação de conclusão da ordem de produção.
	 */
	public function ConcluirOrdemProducao($copConcluirRequest){
		return self::_Call('ConcluirOrdemProducao',Array(
			$copConcluirRequest
		));
	}

	/**
	 * Reversão da conclusão da ordem de produção.
	 *
	 * @param copReverterRequest $copReverterRequest Solicitação de reversão da conclusão da ordem de produção.
	 * @return copReverterResponse Resposta da solicitação de reversão da conclusão da ordem de produção.
	 */
	public function ReverterOrdemProducao($copReverterRequest){
		return self::_Call('ReverterOrdemProducao',Array(
			$copReverterRequest
		));
	}
}

/**
 * Lista os cadastros encontrados.
 *
 * @pw_element identificacao $identificacao Cabeçalho da ordem de produção.
 * @pw_element infAdicionais $infAdicionais Informações adicionais.
 * @pw_element observacoes $observacoes Observações da ordem de produção.&nbsp;
 * @pw_element outrasInf $outrasInf Outras informações da ordem de produção.
 * @pw_complex cadastros
 */
class cadastros{
	/**
	 * Cabeçalho da ordem de produção.
	 *
	 * @var identificacao
	 */
	public $identificacao;
	/**
	 * Informações adicionais.
	 *
	 * @var infAdicionais
	 */
	public $infAdicionais;
	/**
	 * Observações da ordem de produção.&nbsp;
	 *
	 * @var observacoes
	 */
	public $observacoes;
	/**
	 * Outras informações da ordem de produção.
	 *
	 * @var outrasInf
	 */
	public $outrasInf;
}


/**
 * Cabeçalho da ordem de produção.
 *
 * @pw_element integer $nCodOP Código da ordem de produção.
 * @pw_element string $cCodIntOP Código de integração da ordem de produção.
 * @pw_element string $cNumOP Número da ordem de produção.
 * @pw_element integer $nCodProduto Código do produto.<BR>(Gerado internamente, não é visualizado na tela)
 * @pw_element string $cCodIntProd Código do Integração do Produto<BR>(Utilizado para para integração via API, não aparece na tela)
 * @pw_element string $dDtPrevisao Data de previsão da conclusão da produção.
 * @pw_element decimal $nQtde Quantidade a produzir.
 * @pw_complex identificacao
 */
class identificacao{
	/**
	 * Código da ordem de produção.
	 *
	 * @var integer
	 */
	public $nCodOP;
	/**
	 * Código de integração da ordem de produção.
	 *
	 * @var string
	 */
	public $cCodIntOP;
	/**
	 * Número da ordem de produção.
	 *
	 * @var string
	 */
	public $cNumOP;
	/**
	 * Código do produto.<BR>(Gerado internamente, não é visualizado na tela)
	 *
	 * @var integer
	 */
	public $nCodProduto;
	/**
	 * Código do Integração do Produto<BR>(Utilizado para para integração via API, não aparece na tela)
	 *
	 * @var string
	 */
	public $cCodIntProd;
	/**
	 * Data de previsão da conclusão da produção.
	 *
	 * @var string
	 */
	public $dDtPrevisao;
	/**
	 * Quantidade a produzir.
	 *
	 * @var decimal
	 */
	public $nQtde;
}

/**
 * Informações adicionais.
 *
 * @pw_element string $dDtInicio Data de início da produção
 * @pw_element string $dDtConclusao Data da conclusão da ordem de produção.
 * @pw_element integer $nCodProjeto Código do projeto.<BR>(Gerado internamente, não é visualizado na tela)
 * @pw_complex infAdicionais
 */
class infAdicionais{
	/**
	 * Data de início da produção
	 *
	 * @var string
	 */
	public $dDtInicio;
	/**
	 * Data da conclusão da ordem de produção.
	 *
	 * @var string
	 */
	public $dDtConclusao;
	/**
	 * Código do projeto.<BR>(Gerado internamente, não é visualizado na tela)
	 *
	 * @var integer
	 */
	public $nCodProjeto;
}

/**
 * Observações da ordem de produção.
 *
 * @pw_element string $cObs Observações da ordem de produção.
 * @pw_complex observacoes
 */
class observacoesOrdemProducao{
	/**
	 * Observações da ordem de produção.
	 *
	 * @var string
	 */
	public $cObs;
}

/**
 * Outras informações da ordem de produção.
 *
 * @pw_element string $cConcluida Indica se a ordem de produção está concluída.
 * @pw_element string $dConclusao Data da conclusão.
 * @pw_element string $hConclusao Hora da conclusão.
 * @pw_element string $dInclusao Data de inclusão da oportunidade.
 * @pw_element string $hInclusao Hora de inclusão da oportunidade.
 * @pw_element string $dAlteracao Data de alteração da oportunidade.
 * @pw_element string $hAlteracao Hora de alteração da oportunidade.
 * @pw_complex outrasInf
 */
class outrasInf{
	/**
	 * Indica se a ordem de produção está concluída.
	 *
	 * @var string
	 */
	public $cConcluida;
	/**
	 * Data da conclusão.
	 *
	 * @var string
	 */
	public $dConclusao;
	/**
	 * Hora da conclusão.
	 *
	 * @var string
	 */
	public $hConclusao;
	/**
	 * Data de inclusão da oportunidade.
	 *
	 * @var string
	 */
	public $dInclusao;
	/**
	 * Hora de inclusão da oportunidade.
	 *
	 * @var string
	 */
	public $hInclusao;
	/**
	 * Data de alteração da oportunidade.
	 *
	 * @var string
	 */
	public $dAlteracao;
	/**
	 * Hora de alteração da oportunidade.
	 *
	 * @var string
	 */
	public $hAlteracao;
}

/**
 * Solicitação de alteração da ordem de produção.
 *
 * @pw_element identificacao $identificacao Cabeçalho da ordem de produção.
 * @pw_element infAdicionais $infAdicionais Informações adicionais.
 * @pw_element observacoes $observacoes Observações da ordem de produção.&nbsp;
 * @pw_element outrasInf $outrasInf Outras informações da ordem de produção.
 * @pw_complex copAlterarRequest
 */
class copAlterarRequest{
	/**
	 * Cabeçalho da ordem de produção.
	 *
	 * @var identificacao
	 */
	public $identificacao;
	/**
	 * Informações adicionais.
	 *
	 * @var infAdicionais
	 */
	public $infAdicionais;
	/**
	 * Observações da ordem de produção.&nbsp;
	 *
	 * @var observacoes
	 */
	public $observacoes;
	/**
	 * Outras informações da ordem de produção.
	 *
	 * @var outrasInf
	 */
	public $outrasInf;
}

/**
 * Resposta da solicitalção da alteração da ordem de produção.
 *
 * @pw_element integer $nCodOP Código da ordem de produção.
 * @pw_element string $cCodIntOP Código de integração da ordem de produção.
 * @pw_element string $cCodStatus Código do Status&nbsp;
 * @pw_element string $cDesStatus Descrição do Status
 * @pw_complex copAlterarResponse
 */
class copAlterarResponse{
	/**
	 * Código da ordem de produção.
	 *
	 * @var integer
	 */
	public $nCodOP;
	/**
	 * Código de integração da ordem de produção.
	 *
	 * @var string
	 */
	public $cCodIntOP;
	/**
	 * Código do Status&nbsp;
	 *
	 * @var string
	 */
	public $cCodStatus;
	/**
	 * Descrição do Status
	 *
	 * @var string
	 */
	public $cDesStatus;
}

/**
 * Solicitação de conclusão da ordem de produção.
 *
 * @pw_element integer $nCodOP Código da ordem de produção.
 * @pw_element string $cCodIntOP Código de integração da ordem de produção.
 * @pw_element string $dDtConclusao Data da conclusão da ordem de produção.
 * @pw_element decimal $nQtdeProduzida Quantidade produzida.
 * @pw_element string $cObsConclusao Observação da ordem de produção.
 * @pw_complex copConcluirRequest
 */
class copConcluirRequest{
	/**
	 * Código da ordem de produção.
	 *
	 * @var integer
	 */
	public $nCodOP;
	/**
	 * Código de integração da ordem de produção.
	 *
	 * @var string
	 */
	public $cCodIntOP;
	/**
	 * Data da conclusão da ordem de produção.
	 *
	 * @var string
	 */
	public $dDtConclusao;
	/**
	 * Quantidade produzida.
	 *
	 * @var decimal
	 */
	public $nQtdeProduzida;
	/**
	 * Observação da ordem de produção.
	 *
	 * @var string
	 */
	public $cObsConclusao;
}

/**
 * Resposta da solicitação de conclusão da ordem de produção.
 *
 * @pw_element integer $nCodOP Código da ordem de produção.
 * @pw_element string $cCodIntOP Código de integração da ordem de produção.
 * @pw_element string $cCodStatus Código do Status&nbsp;
 * @pw_element string $cDesStatus Descrição do Status
 * @pw_complex copConcluirResponse
 */
class copConcluirResponse{
	/**
	 * Código da ordem de produção.
	 *
	 * @var integer
	 */
	public $nCodOP;
	/**
	 * Código de integração da ordem de produção.
	 *
	 * @var string
	 */
	public $cCodIntOP;
	/**
	 * Código do Status&nbsp;
	 *
	 * @var string
	 */
	public $cCodStatus;
	/**
	 * Descrição do Status
	 *
	 * @var string
	 */
	public $cDesStatus;
}

/**
 * Solicitação da consulta da ordem de produção.
 *
 * @pw_element integer $nCodOP Código da ordem de produção.
 * @pw_element string $cCodIntOP Código de integração da ordem de produção.
 * @pw_complex copConsultarRequest
 */
class copConsultarRequest{
	/**
	 * Código da ordem de produção.
	 *
	 * @var integer
	 */
	public $nCodOP;
	/**
	 * Código de integração da ordem de produção.
	 *
	 * @var string
	 */
	public $cCodIntOP;
}

/**
 * Resposta da solicitação de consulta de ordem de produção.
 *
 * @pw_element identificacao $identificacao Cabeçalho da ordem de produção.
 * @pw_element infAdicionais $infAdicionais Informações adicionais.
 * @pw_element observacoes $observacoes Observações da ordem de produção.&nbsp;
 * @pw_element outrasInf $outrasInf Outras informações da ordem de produção.
 * @pw_complex copConsultarResponse
 */
class copConsultarResponse{
	/**
	 * Cabeçalho da ordem de produção.
	 *
	 * @var identificacao
	 */
	public $identificacao;
	/**
	 * Informações adicionais.
	 *
	 * @var infAdicionais
	 */
	public $infAdicionais;
	/**
	 * Observações da ordem de produção.&nbsp;
	 *
	 * @var observacoes
	 */
	public $observacoes;
	/**
	 * Outras informações da ordem de produção.
	 *
	 * @var outrasInf
	 */
	public $outrasInf;
}

/**
 * Solicitação de exclusão da ordem de produção.
 *
 * @pw_element integer $nCodOP Código da ordem de produção.
 * @pw_element string $cCodIntOP Código de integração da ordem de produção.
 * @pw_complex copExcluirRequest
 */
class copExcluirRequest{
	/**
	 * Código da ordem de produção.
	 *
	 * @var integer
	 */
	public $nCodOP;
	/**
	 * Código de integração da ordem de produção.
	 *
	 * @var string
	 */
	public $cCodIntOP;
}

/**
 * Resposta da solicitação de exclusão da ordem de produção.
 *
 * @pw_element integer $nCodOP Código da ordem de produção.
 * @pw_element string $cCodIntOP Código de integração da ordem de produção.
 * @pw_element string $cCodStatus Código do Status&nbsp;
 * @pw_element string $cDesStatus Descrição do Status
 * @pw_complex copExcluirResponse
 */
class copExcluirResponse{
	/**
	 * Código da ordem de produção.
	 *
	 * @var integer
	 */
	public $nCodOP;
	/**
	 * Código de integração da ordem de produção.
	 *
	 * @var string
	 */
	public $cCodIntOP;
	/**
	 * Código do Status&nbsp;
	 *
	 * @var string
	 */
	public $cCodStatus;
	/**
	 * Descrição do Status
	 *
	 * @var string
	 */
	public $cDesStatus;
}

/**
 * Solicitação de Inclusão da ordem de produção.
 *
 * @pw_element identificacao $identificacao Cabeçalho da ordem de produção.
 * @pw_element infAdicionais $infAdicionais Informações adicionais.
 * @pw_element observacoes $observacoes Observações da ordem de produção.&nbsp;
 * @pw_element outrasInf $outrasInf Outras informações da ordem de produção.
 * @pw_complex copIncluirRequest
 */
class copIncluirRequest{
	/**
	 * Cabeçalho da ordem de produção.
	 *
	 * @var identificacao
	 */
	public $identificacao;
	/**
	 * Informações adicionais.
	 *
	 * @var infAdicionais
	 */
	public $infAdicionais;
	/**
	 * Observações da ordem de produção.&nbsp;
	 *
	 * @var observacoes
	 */
	public $observacoes;
	/**
	 * Outras informações da ordem de produção.
	 *
	 * @var outrasInf
	 */
	public $outrasInf;
}

/**
 * Resposta da solicitação da inclusão de ordem de produção.
 *
 * @pw_element integer $nCodOP Código da ordem de produção.
 * @pw_element string $cCodIntOP Código de integração da ordem de produção.
 * @pw_element string $cCodStatus Código do Status&nbsp;
 * @pw_element string $cDesStatus Descrição do Status
 * @pw_complex copIncluirResponse
 */
class copIncluirResponse{
	/**
	 * Código da ordem de produção.
	 *
	 * @var integer
	 */
	public $nCodOP;
	/**
	 * Código de integração da ordem de produção.
	 *
	 * @var string
	 */
	public $cCodIntOP;
	/**
	 * Código do Status&nbsp;
	 *
	 * @var string
	 */
	public $cCodStatus;
	/**
	 * Descrição do Status
	 *
	 * @var string
	 */
	public $cDesStatus;
}

/**
 * Solicitação da listagem de ordens de produção.
 *
 * @pw_element integer $pagina Número da página retornada
 * @pw_element integer $registros_por_pagina Número de registros retornados na página.
 * @pw_element string $apenas_importado_api Exibir apenas os registros gerados pela API
 * @pw_element string $ordenar_por Ordem de exibição dos dados. Padrão: Código.
 * @pw_element string $ordem_decrescente Se a lista será apresentada em ordem decrescente.
 * @pw_element integer $nCodProjeto Código do projeto.<BR>(Gerado internamente, não é visualizado na tela)
 * @pw_complex copListarRequest
 */
class copListarRequest{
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
	 * Código do projeto.<BR>(Gerado internamente, não é visualizado na tela)
	 *
	 * @var integer
	 */
	public $nCodProjeto;
}

/**
 * Resposta da solicitação da listagem de ordens de produção.
 *
 * @pw_element integer $pagina Número da página retornada
 * @pw_element integer $total_de_paginas Número total de páginas
 * @pw_element integer $registros Número de registros retornados na página.
 * @pw_element integer $total_de_registros total de registros encontrados
 * @pw_element cadastrosArray $cadastros Lista os cadastros encontrados.
 * @pw_complex copListarResponse
 */
class copListarResponse{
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
	 * Lista os cadastros encontrados.
	 *
	 * @var cadastrosArray
	 */
	public $cadastros;
}

/**
 * Solicitação de reversão da conclusão da ordem de produção.
 *
 * @pw_element integer $nCodOP Código da ordem de produção.
 * @pw_element string $cCodIntOP Código de integração da ordem de produção.
 * @pw_complex copReverterRequest
 */
class copReverterRequest{
	/**
	 * Código da ordem de produção.
	 *
	 * @var integer
	 */
	public $nCodOP;
	/**
	 * Código de integração da ordem de produção.
	 *
	 * @var string
	 */
	public $cCodIntOP;
}

/**
 * Resposta da solicitação de reversão da conclusão da ordem de produção.
 *
 * @pw_element integer $nCodOP Código da ordem de produção.
 * @pw_element string $cCodIntOP Código de integração da ordem de produção.
 * @pw_element string $cCodStatus Código do Status&nbsp;
 * @pw_element string $cDesStatus Descrição do Status
 * @pw_complex copReverterResponse
 */
class copReverterResponse{
	/**
	 * Código da ordem de produção.
	 *
	 * @var integer
	 */
	public $nCodOP;
	/**
	 * Código de integração da ordem de produção.
	 *
	 * @var string
	 */
	public $cCodIntOP;
	/**
	 * Código do Status&nbsp;
	 *
	 * @var string
	 */
	public $cCodStatus;
	/**
	 * Descrição do Status
	 *
	 * @var string
	 */
	public $cDesStatus;
}

/**
 * Solicitação de upsert de ordem de produção.
 *
 * @pw_element identificacao $identificacao Cabeçalho da ordem de produção.
 * @pw_element infAdicionais $infAdicionais Informações adicionais.
 * @pw_element observacoes $observacoes Observações da ordem de produção.&nbsp;
 * @pw_element outrasInf $outrasInf Outras informações da ordem de produção.
 * @pw_complex copUpsertRequest
 */
class copUpsertRequest{
	/**
	 * Cabeçalho da ordem de produção.
	 *
	 * @var identificacao
	 */
	public $identificacao;
	/**
	 * Informações adicionais.
	 *
	 * @var infAdicionais
	 */
	public $infAdicionais;
	/**
	 * Observações da ordem de produção.&nbsp;
	 *
	 * @var observacoes
	 */
	public $observacoes;
	/**
	 * Outras informações da ordem de produção.
	 *
	 * @var outrasInf
	 */
	public $outrasInf;
}

/**
 * Resposta da solicitação de upsert de ordem de produção.
 *
 * @pw_element integer $nCodOP Código da ordem de produção.
 * @pw_element string $cCodIntOP Código de integração da ordem de produção.
 * @pw_element string $cCodStatus Código do Status&nbsp;
 * @pw_element string $cDesStatus Descrição do Status
 * @pw_complex copUpsertResponse
 */
class copUpsertResponse{
	/**
	 * Código da ordem de produção.
	 *
	 * @var integer
	 */
	public $nCodOP;
	/**
	 * Código de integração da ordem de produção.
	 *
	 * @var string
	 */
	public $cCodIntOP;
	/**
	 * Código do Status&nbsp;
	 *
	 * @var string
	 */
	public $cCodStatus;
	/**
	 * Descrição do Status
	 *
	 * @var string
	 */
	public $cDesStatus;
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