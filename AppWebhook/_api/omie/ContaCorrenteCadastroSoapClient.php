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
 * @service ContaCorrenteCadastroSoapClient
 * @author omie
 */
class ContaCorrenteCadastroSoapClient {
	/**
	 * The WSDL URI
	 *
	 * @var string
	 */
	public static $_WsdlUri='http://app.omie.com.br/api/v1/geral/contacorrente/?WSDL';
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
	 * Inclui uma conta corrente
	 *
	 * @param ListarContasCorrentes $ListarContasCorrentes Lista de contas correntes.
	 * @return fin_conta_corrente_cadastro_response Response do cadastro do conta corrente.
	 */
	public function IncluirContaCorrente($ListarContasCorrentes){
		return self::_Call('IncluirContaCorrente',Array(
			$ListarContasCorrentes
		));
	}

	/**
	 * Altera a Conta Corrente
	 *
	 * @param ListarContasCorrentes $ListarContasCorrentes Lista de contas correntes.
	 * @return fin_conta_corrente_cadastro_response Response do cadastro do conta corrente.
	 */
	public function AlterarContaCorrente($ListarContasCorrentes){
		return self::_Call('AlterarContaCorrente',Array(
			$ListarContasCorrentes
		));
	}

	/**
	 * Excluir a Conta Corrente
	 *
	 * @param fin_conta_corrente_chave $fin_conta_corrente_chave Chave de pesquisa da Conta Corrente
	 * @return fin_conta_corrente_cadastro_response Response do cadastro do conta corrente.
	 */
	public function ExcluirContaCorrente($fin_conta_corrente_chave){
		return self::_Call('ExcluirContaCorrente',Array(
			$fin_conta_corrente_chave
		));
	}

	/**
	 * Realiza a consulta de uma conta corrente
	 *
	 * @param fin_conta_corrente_chave $fin_conta_corrente_chave Chave de pesquisa da Conta Corrente
	 * @return ListarContasCorrentes Lista de contas correntes.
	 */
	public function ConsultarContaCorrente($fin_conta_corrente_chave){
		return self::_Call('ConsultarContaCorrente',Array(
			$fin_conta_corrente_chave
		));
	}

	/**
	 * DEPRECATED
	 *
	 * @param fin_conta_corrente_pesquisar $fin_conta_corrente_pesquisar DEPRECATED
	 * @return fin_conta_corrente_pesquisar_resposta DEPRECATED
	 */
	public function PesquisarContaCorrente($fin_conta_corrente_pesquisar){
		return self::_Call('PesquisarContaCorrente',Array(
			$fin_conta_corrente_pesquisar
		));
	}

	/**
	 * Upsert da Conta Corrente
	 *
	 * @param ListarContasCorrentes $ListarContasCorrentes Lista de contas correntes.
	 * @return fin_conta_corrente_cadastro_response Response do cadastro do conta corrente.
	 */
	public function UpsertContaCorrente($ListarContasCorrentes){
		return self::_Call('UpsertContaCorrente',Array(
			$ListarContasCorrentes
		));
	}

	/**
	 * Upsert por lote de Conta Corrente
	 *
	 * @param fin_conta_corrente_lote_request $fin_conta_corrente_lote_request Request do Lote da Conta Corrente
	 * @return fin_conta_corrente_lote_response Response do conta corrente
	 */
	public function UpsertContaCorrentePorLote($fin_conta_corrente_lote_request){
		return self::_Call('UpsertContaCorrentePorLote',Array(
			$fin_conta_corrente_lote_request
		));
	}

	/**
	 * Listar Contas Correntes
	 *
	 * @param fin_conta_corrente_listar_request $fin_conta_corrente_listar_request Retorno da solicitação da listagem de contas correntes cadastradas no Omie.
	 * @return fin_conta_corrente_listar_response Solicitação da listagem de Contas Correntes encontradas.
	 */
	public function ListarContasCorrentes($fin_conta_corrente_listar_request){
		return self::_Call('ListarContasCorrentes',Array(
			$fin_conta_corrente_listar_request
		));
	}

	/**
	 * Listar resumida de Contas correntes.
	 *
	 * @param fin_conta_corrente_resumo_request $fin_conta_corrente_resumo_request Solicitação da listagem resumida de contas correntes.
	 * @return fin_conta_corrente_resumo_response Resposta da solicitação de listagem resumida da conta corrente.
	 */
	public function ListarResumoContasCorrentes($fin_conta_corrente_resumo_request){
		return self::_Call('ListarResumoContasCorrentes',Array(
			$fin_conta_corrente_resumo_request
		));
	}
}

/**
 * Lista de contas correntes
 *
 * @pw_element integer $nCodCC Código da conta corrente no Omie.
 * @pw_element string $cCodCCInt Código de Integração do Parceiro.
 * @pw_element string $descricao Descrição da conta corrente.
 * @pw_element string $codigo_banco Código do banco
 * @pw_element string $codigo_agencia Código da Agência
 * @pw_element string $conta_corrente Número da conta corrente.&nbsp;
 * @pw_element string $nome_gerente Nome do Gerente da Conta Corrente.
 * @pw_element string $tipo Tipo da Conta Corrente
 * @pw_element string $tipo_comunicacao Tipo de comunicação&nbsp;
 * @pw_element string $cSincrAnalitica Sincroniza os Movimentos de Forma Análitica para o PDV
 * @pw_element integer $nTpTef Tipo de TEF
 * @pw_element decimal $nTaxaAdm Taxa da Administradora de Cartões
 * @pw_element integer $nDiasVenc Dias para vencimento&nbsp;
 * @pw_element integer $nNumParc Número máximo de parcelas do Cartão de Credito
 * @pw_element integer $nCodAdm Código da Administradora de Cartões
 * @pw_element string $cUtilPDV Utiliza a Conta Corrente no OmiePDV
 * @pw_element string $cCategoria Código da Categoria para o PDV.
 * @pw_element string $cModalidade Modalidade da Cobrança
 * @pw_element decimal $saldo_inicial Saldo Inicial da Conta Corrente
 * @pw_element string $saldo_data Data do Saldo Inicial da Conta Corrente
 * @pw_element decimal $valor_limite Valor do Limite do Crédito
 * @pw_element string $cTipoCartao Tipo de Cartão para Administradoras de Cartão.<BR><BR>Pode ser:<BR><BR>0 - Débito e Crédito.<BR>1 - Débito.<BR>2 - Crédito.<BR>
 * @pw_complex conta_corrente_lista
 */
class conta_corrente_lista{
	/**
	 * Código da conta corrente no Omie.
	 *
	 * @var integer
	 */
	public $nCodCC;
	/**
	 * Código de Integração do Parceiro.
	 *
	 * @var string
	 */
	public $cCodCCInt;
	/**
	 * Descrição da conta corrente.
	 *
	 * @var string
	 */
	public $descricao;
	/**
	 * Código do banco
	 *
	 * @var string
	 */
	public $codigo_banco;
	/**
	 * Código da Agência
	 *
	 * @var string
	 */
	public $codigo_agencia;
	/**
	 * Número da conta corrente.&nbsp;
	 *
	 * @var string
	 */
	public $conta_corrente;
	/**
	 * Nome do Gerente da Conta Corrente.
	 *
	 * @var string
	 */
	public $nome_gerente;
	/**
	 * Tipo da Conta Corrente
	 *
	 * @var string
	 */
	public $tipo;
	/**
	 * Tipo de comunicação&nbsp;
	 *
	 * @var string
	 */
	public $tipo_comunicacao;
	/**
	 * Sincroniza os Movimentos de Forma Análitica para o PDV
	 *
	 * @var string
	 */
	public $cSincrAnalitica;
	/**
	 * Tipo de TEF
	 *
	 * @var integer
	 */
	public $nTpTef;
	/**
	 * Taxa da Administradora de Cartões
	 *
	 * @var decimal
	 */
	public $nTaxaAdm;
	/**
	 * Dias para vencimento&nbsp;
	 *
	 * @var integer
	 */
	public $nDiasVenc;
	/**
	 * Número máximo de parcelas do Cartão de Credito
	 *
	 * @var integer
	 */
	public $nNumParc;
	/**
	 * Código da Administradora de Cartões
	 *
	 * @var integer
	 */
	public $nCodAdm;
	/**
	 * Utiliza a Conta Corrente no OmiePDV
	 *
	 * @var string
	 */
	public $cUtilPDV;
	/**
	 * Código da Categoria para o PDV.
	 *
	 * @var string
	 */
	public $cCategoria;
	/**
	 * Modalidade da Cobrança
	 *
	 * @var string
	 */
	public $cModalidade;
	/**
	 * Saldo Inicial da Conta Corrente
	 *
	 * @var decimal
	 */
	public $saldo_inicial;
	/**
	 * Data do Saldo Inicial da Conta Corrente
	 *
	 * @var string
	 */
	public $saldo_data;
	/**
	 * Valor do Limite do Crédito
	 *
	 * @var decimal
	 */
	public $valor_limite;
	/**
	 * Tipo de Cartão para Administradoras de Cartão.<BR><BR>Pode ser:<BR><BR>0 - Débito e Crédito.<BR>1 - Débito.<BR>2 - Crédito.<BR>
	 *
	 * @var string
	 */
	public $cTipoCartao;
}


/**
 * Response do cadastro do conta corrente.
 *
 * @pw_element integer $nCodCC Código da conta corrente no Omie.
 * @pw_element string $cCodCCInt Código de Integração do Parceiro.
 * @pw_element string $cCodStatus Código do Status
 * @pw_element string $cDesStatus Descrição do Status
 * @pw_complex fin_conta_corrente_cadastro_response
 */
class fin_conta_corrente_cadastro_response{
	/**
	 * Código da conta corrente no Omie.
	 *
	 * @var integer
	 */
	public $nCodCC;
	/**
	 * Código de Integração do Parceiro.
	 *
	 * @var string
	 */
	public $cCodCCInt;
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
	public $cDesStatus;
}

/**
 * Chave de pesquisa da Conta Corrente
 *
 * @pw_element integer $nCodCC Código da conta corrente no Omie.
 * @pw_element string $cCodCCInt Código de Integração do Parceiro.
 * @pw_complex fin_conta_corrente_chave
 */
class fin_conta_corrente_chave{
	/**
	 * Código da conta corrente no Omie.
	 *
	 * @var integer
	 */
	public $nCodCC;
	/**
	 * Código de Integração do Parceiro.
	 *
	 * @var string
	 */
	public $cCodCCInt;
}

/**
 * Retorno da solicitação da listagem de contas correntes cadastradas no Omie.
 *
 * @pw_element integer $codigo Código da conta corrente no Omie.
 * @pw_element string $codigo_integracao Código de Integração do Parceiro.
 * @pw_element integer $pagina Número da página que será listada.
 * @pw_element integer $registros_por_pagina Número de registros por página.
 * @pw_element string $apenas_importado_api Tipo de Cartão para Administradoras de Cartão.<BR><BR>Pode ser:<BR><BR>0 - Débito e Crédito.<BR>1 - Débito.<BR>2 - Crédito.<BR>
 * @pw_element string $ordenar_por Ordem de exibição dos dados. <BR>O padrão é 'CODIGO'
 * @pw_element string $ordem_descrescente Exibir em Ordem Crescente ou Decrescente
 * @pw_element string $filtrar_por_data_de Filtra os registros até a data especificada.
 * @pw_element string $filtrar_por_data_ate Filtra os registros até a data especificada.
 * @pw_element string $filtrar_apenas_inclusao Filtra os registros exibindos apenas os incluídos.
 * @pw_element string $filtrar_apenas_alteracao Filtra os registros exibindos apenas os alterados.
 * @pw_complex fin_conta_corrente_listar_request
 */
class fin_conta_corrente_listar_request{
	/**
	 * Código da conta corrente no Omie.
	 *
	 * @var integer
	 */
	public $codigo;
	/**
	 * Código de Integração do Parceiro.
	 *
	 * @var string
	 */
	public $codigo_integracao;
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
	 * Tipo de Cartão para Administradoras de Cartão.<BR><BR>Pode ser:<BR><BR>0 - Débito e Crédito.<BR>1 - Débito.<BR>2 - Crédito.<BR>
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
 * Solicitação da listagem de Contas Correntes encontradas.
 *
 * @pw_element integer $pagina Número da página que será listada.
 * @pw_element integer $total_de_paginas Total de páginas encontradas.
 * @pw_element integer $registros Número de registros por página.
 * @pw_element integer $total_de_registros Total de registros encontrados.
 * @pw_element ListarContasCorrentesArray $ListarContasCorrentes Lista de contas correntes.
 * @pw_complex fin_conta_corrente_listar_response
 */
class fin_conta_corrente_listar_response{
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
	 * Lista de contas correntes.
	 *
	 * @var ListarContasCorrentesArray
	 */
	public $ListarContasCorrentes;
}

/**
 * Lista de contas correntes.
 *
 * @pw_element integer $nCodCC Código da conta corrente no Omie.
 * @pw_element string $cCodCCInt Código de Integração do Parceiro.
 * @pw_element string $tipo_conta_corrente Tipo da Conta Corrente
 * @pw_element string $codigo_banco Código do banco
 * @pw_element string $descricao Descrição da conta corrente.
 * @pw_element string $codigo_agencia Código da Agência
 * @pw_element string $numero_conta_corrente Número da conta corrente.&nbsp;
 * @pw_element decimal $saldo_inicial Saldo Inicial da Conta Corrente
 * @pw_element string $saldo_data Data do Saldo Inicial da Conta Corrente
 * @pw_element decimal $valor_limite Valor do Limite do Crédito
 * @pw_element string $nao_fluxo Não exibir no Fluxo de Caixa
 * @pw_element string $nao_resumo Não exibir no Resumo de Finanças
 * @pw_element string $observacao Observação
 * @pw_element string $cobr_sn Indica se realiza Cobrança Bancária para a conta corrente [S/N]
 * @pw_element decimal $per_juros Percentual de Juros ao Mês
 * @pw_element decimal $per_multa Percentual de Multa
 * @pw_element string $bol_instr1 Mensagem de Instrução do Boleto - Linha 1
 * @pw_element string $bol_instr2 Mensagem de Instrução do Boleto - Linha 2
 * @pw_element string $bol_instr3 Mensagem de Instrução do Boleto - Linha 3
 * @pw_element string $bol_instr4 Mensagem de Instrução do Boleto - Linha 4
 * @pw_element string $bol_sn Indica se emite Boletos de Cobrança [S/N]
 * @pw_element string $cnab_esp Espécie padrão para a Remessa de Cobrança
 * @pw_element string $cobr_esp Espécie padrão para o Boleto de Cobrança
 * @pw_element integer $dias_rcomp Dias para Compensação dos Recebimentos
 * @pw_element string $modalidade Modalidade da Cobrança
 * @pw_element string $cancinstr Código de Instrução de Cancelamento, Baixa ou Devolução
 * @pw_element string $pdv_enviar Utiliza a Conta Corrente no OmiePDV
 * @pw_element string $pdv_sincr_analitica Sincroniza os Movimentos de Forma Análitica para o PDV
 * @pw_element integer $pdv_dias_venc Dias para vencimento&nbsp;
 * @pw_element integer $pdv_num_parcelas Número máximo de parcelas do Cartão de Credito
 * @pw_element integer $pdv_tipo_tef Tipo de TEF
 * @pw_element integer $pdv_cod_adm Código da Administradora de Cartões
 * @pw_element integer $pdv_limite_pacelas Limite máximo de parcelas
 * @pw_element decimal $pdv_taxa_loja Taxa de Juros da Loja
 * @pw_element decimal $pdv_taxa_adm Taxa da Administradora de Cartões
 * @pw_element string $pdv_categoria Código da Categoria para o PDV.
 * @pw_element string $cTipoCartao Tipo de Cartão para Administradoras de Cartão.<BR><BR>Pode ser:<BR><BR>0 - Débito e Crédito.<BR>1 - Débito.<BR>2 - Crédito.<BR>
 * @pw_element string $nome_gerente Nome do Gerente da Conta Corrente.
 * @pw_element string $ddd DDD do Telefone de Contato do Gerente da Agência
 * @pw_element string $telefone Telefone de Contato do Gerente da Agência
 * @pw_element string $email E-mail do Gerente da Conta Corrente
 * @pw_element string $endereco Endereço da Agência
 * @pw_element string $numero Número do Endereço
 * @pw_element string $bairro Bairro
 * @pw_element string $complemento Complemento do Número do Endereço
 * @pw_element string $estado Estado da Agência
 * @pw_element string $cidade Cidade da Agência
 * @pw_element string $cep CEP da Agência
 * @pw_element string $codigo_pais Código do País
 * @pw_element string $data_inc Data de Inclusão
 * @pw_element string $hora_inc Hora de Inclusão
 * @pw_element string $user_inc Usuário da Inclusão
 * @pw_element string $data_alt Data de alteração
 * @pw_element string $hora_alt Hora de Alteração
 * @pw_element string $user_alt Usuário de Alteração
 * @pw_element string $importado_api Registro importado pela API
 * @pw_element string $bloqueado Registro Bloqueado pela API&nbsp;
 * @pw_complex ListarContasCorrentes
 */
class ListarContasCorrentes{
	/**
	 * Código da conta corrente no Omie.
	 *
	 * @var integer
	 */
	public $nCodCC;
	/**
	 * Código de Integração do Parceiro.
	 *
	 * @var string
	 */
	public $cCodCCInt;
	/**
	 * Tipo da Conta Corrente
	 *
	 * @var string
	 */
	public $tipo_conta_corrente;
	/**
	 * Código do banco
	 *
	 * @var string
	 */
	public $codigo_banco;
	/**
	 * Descrição da conta corrente.
	 *
	 * @var string
	 */
	public $descricao;
	/**
	 * Código da Agência
	 *
	 * @var string
	 */
	public $codigo_agencia;
	/**
	 * Número da conta corrente.&nbsp;
	 *
	 * @var string
	 */
	public $numero_conta_corrente;
	/**
	 * Saldo Inicial da Conta Corrente
	 *
	 * @var decimal
	 */
	public $saldo_inicial;
	/**
	 * Data do Saldo Inicial da Conta Corrente
	 *
	 * @var string
	 */
	public $saldo_data;
	/**
	 * Valor do Limite do Crédito
	 *
	 * @var decimal
	 */
	public $valor_limite;
	/**
	 * Não exibir no Fluxo de Caixa
	 *
	 * @var string
	 */
	public $nao_fluxo;
	/**
	 * Não exibir no Resumo de Finanças
	 *
	 * @var string
	 */
	public $nao_resumo;
	/**
	 * Observação
	 *
	 * @var string
	 */
	public $observacao;
	/**
	 * Indica se realiza Cobrança Bancária para a conta corrente [S/N]
	 *
	 * @var string
	 */
	public $cobr_sn;
	/**
	 * Percentual de Juros ao Mês
	 *
	 * @var decimal
	 */
	public $per_juros;
	/**
	 * Percentual de Multa
	 *
	 * @var decimal
	 */
	public $per_multa;
	/**
	 * Mensagem de Instrução do Boleto - Linha 1
	 *
	 * @var string
	 */
	public $bol_instr1;
	/**
	 * Mensagem de Instrução do Boleto - Linha 2
	 *
	 * @var string
	 */
	public $bol_instr2;
	/**
	 * Mensagem de Instrução do Boleto - Linha 3
	 *
	 * @var string
	 */
	public $bol_instr3;
	/**
	 * Mensagem de Instrução do Boleto - Linha 4
	 *
	 * @var string
	 */
	public $bol_instr4;
	/**
	 * Indica se emite Boletos de Cobrança [S/N]
	 *
	 * @var string
	 */
	public $bol_sn;
	/**
	 * Espécie padrão para a Remessa de Cobrança
	 *
	 * @var string
	 */
	public $cnab_esp;
	/**
	 * Espécie padrão para o Boleto de Cobrança
	 *
	 * @var string
	 */
	public $cobr_esp;
	/**
	 * Dias para Compensação dos Recebimentos
	 *
	 * @var integer
	 */
	public $dias_rcomp;
	/**
	 * Modalidade da Cobrança
	 *
	 * @var string
	 */
	public $modalidade;
	/**
	 * Código de Instrução de Cancelamento, Baixa ou Devolução
	 *
	 * @var string
	 */
	public $cancinstr;
	/**
	 * Utiliza a Conta Corrente no OmiePDV
	 *
	 * @var string
	 */
	public $pdv_enviar;
	/**
	 * Sincroniza os Movimentos de Forma Análitica para o PDV
	 *
	 * @var string
	 */
	public $pdv_sincr_analitica;
	/**
	 * Dias para vencimento&nbsp;
	 *
	 * @var integer
	 */
	public $pdv_dias_venc;
	/**
	 * Número máximo de parcelas do Cartão de Credito
	 *
	 * @var integer
	 */
	public $pdv_num_parcelas;
	/**
	 * Tipo de TEF
	 *
	 * @var integer
	 */
	public $pdv_tipo_tef;
	/**
	 * Código da Administradora de Cartões
	 *
	 * @var integer
	 */
	public $pdv_cod_adm;
	/**
	 * Limite máximo de parcelas
	 *
	 * @var integer
	 */
	public $pdv_limite_pacelas;
	/**
	 * Taxa de Juros da Loja
	 *
	 * @var decimal
	 */
	public $pdv_taxa_loja;
	/**
	 * Taxa da Administradora de Cartões
	 *
	 * @var decimal
	 */
	public $pdv_taxa_adm;
	/**
	 * Código da Categoria para o PDV.
	 *
	 * @var string
	 */
	public $pdv_categoria;
	/**
	 * Tipo de Cartão para Administradoras de Cartão.<BR><BR>Pode ser:<BR><BR>0 - Débito e Crédito.<BR>1 - Débito.<BR>2 - Crédito.<BR>
	 *
	 * @var string
	 */
	public $cTipoCartao;
	/**
	 * Nome do Gerente da Conta Corrente.
	 *
	 * @var string
	 */
	public $nome_gerente;
	/**
	 * DDD do Telefone de Contato do Gerente da Agência
	 *
	 * @var string
	 */
	public $ddd;
	/**
	 * Telefone de Contato do Gerente da Agência
	 *
	 * @var string
	 */
	public $telefone;
	/**
	 * E-mail do Gerente da Conta Corrente
	 *
	 * @var string
	 */
	public $email;
	/**
	 * Endereço da Agência
	 *
	 * @var string
	 */
	public $endereco;
	/**
	 * Número do Endereço
	 *
	 * @var string
	 */
	public $numero;
	/**
	 * Bairro
	 *
	 * @var string
	 */
	public $bairro;
	/**
	 * Complemento do Número do Endereço
	 *
	 * @var string
	 */
	public $complemento;
	/**
	 * Estado da Agência
	 *
	 * @var string
	 */
	public $estado;
	/**
	 * Cidade da Agência
	 *
	 * @var string
	 */
	public $cidade;
	/**
	 * CEP da Agência
	 *
	 * @var string
	 */
	public $cep;
	/**
	 * Código do País
	 *
	 * @var string
	 */
	public $codigo_pais;
	/**
	 * Data de Inclusão
	 *
	 * @var string
	 */
	public $data_inc;
	/**
	 * Hora de Inclusão
	 *
	 * @var string
	 */
	public $hora_inc;
	/**
	 * Usuário da Inclusão
	 *
	 * @var string
	 */
	public $user_inc;
	/**
	 * Data de alteração
	 *
	 * @var string
	 */
	public $data_alt;
	/**
	 * Hora de Alteração
	 *
	 * @var string
	 */
	public $hora_alt;
	/**
	 * Usuário de Alteração
	 *
	 * @var string
	 */
	public $user_alt;
	/**
	 * Registro importado pela API
	 *
	 * @var string
	 */
	public $importado_api;
	/**
	 * Registro Bloqueado pela API&nbsp;
	 *
	 * @var string
	 */
	public $bloqueado;
}


/**
 * Request do Lote da Conta Corrente
 *
 * @pw_element integer $lote Identificação do Lote
 * @pw_element fin_conta_corrente_cadastroArray $fin_conta_corrente_cadastro Lista de contas correntes.
 * @pw_complex fin_conta_corrente_lote_request
 */
class fin_conta_corrente_lote_request{
	/**
	 * Identificação do Lote
	 *
	 * @var integer
	 */
	public $lote;
	/**
	 * Lista de contas correntes.
	 *
	 * @var fin_conta_corrente_cadastroArray
	 */
	public $fin_conta_corrente_cadastro;
}

/**
 * Lista de contas correntes.
 *
 * @pw_element integer $nCodCC Código da conta corrente no Omie.
 * @pw_element string $cCodCCInt Código de Integração do Parceiro.
 * @pw_element string $tipo_conta_corrente Tipo da Conta Corrente
 * @pw_element string $codigo_banco Código do banco
 * @pw_element string $descricao Descrição da conta corrente.
 * @pw_element string $codigo_agencia Código da Agência
 * @pw_element string $numero_conta_corrente Número da conta corrente.&nbsp;
 * @pw_element decimal $saldo_inicial Saldo Inicial da Conta Corrente
 * @pw_element string $saldo_data Data do Saldo Inicial da Conta Corrente
 * @pw_element decimal $valor_limite Valor do Limite do Crédito
 * @pw_element string $nao_fluxo Não exibir no Fluxo de Caixa
 * @pw_element string $nao_resumo Não exibir no Resumo de Finanças
 * @pw_element string $observacao Observação
 * @pw_element string $cobr_sn Indica se realiza Cobrança Bancária para a conta corrente [S/N]
 * @pw_element decimal $per_juros Percentual de Juros ao Mês
 * @pw_element decimal $per_multa Percentual de Multa
 * @pw_element string $bol_instr1 Mensagem de Instrução do Boleto - Linha 1
 * @pw_element string $bol_instr2 Mensagem de Instrução do Boleto - Linha 2
 * @pw_element string $bol_instr3 Mensagem de Instrução do Boleto - Linha 3
 * @pw_element string $bol_instr4 Mensagem de Instrução do Boleto - Linha 4
 * @pw_element string $bol_sn Indica se emite Boletos de Cobrança [S/N]
 * @pw_element string $cnab_esp Espécie padrão para a Remessa de Cobrança
 * @pw_element string $cobr_esp Espécie padrão para o Boleto de Cobrança
 * @pw_element integer $dias_rcomp Dias para Compensação dos Recebimentos
 * @pw_element string $modalidade Modalidade da Cobrança
 * @pw_element string $cancinstr Código de Instrução de Cancelamento, Baixa ou Devolução
 * @pw_element string $pdv_enviar Utiliza a Conta Corrente no OmiePDV
 * @pw_element string $pdv_sincr_analitica Sincroniza os Movimentos de Forma Análitica para o PDV
 * @pw_element integer $pdv_dias_venc Dias para vencimento&nbsp;
 * @pw_element integer $pdv_num_parcelas Número máximo de parcelas do Cartão de Credito
 * @pw_element integer $pdv_tipo_tef Tipo de TEF
 * @pw_element integer $pdv_cod_adm Código da Administradora de Cartões
 * @pw_element integer $pdv_limite_pacelas Limite máximo de parcelas
 * @pw_element decimal $pdv_taxa_loja Taxa de Juros da Loja
 * @pw_element decimal $pdv_taxa_adm Taxa da Administradora de Cartões
 * @pw_element string $pdv_categoria Código da Categoria para o PDV.
 * @pw_element string $cTipoCartao Tipo de Cartão para Administradoras de Cartão.<BR><BR>Pode ser:<BR><BR>0 - Débito e Crédito.<BR>1 - Débito.<BR>2 - Crédito.<BR>
 * @pw_element string $nome_gerente Nome do Gerente da Conta Corrente.
 * @pw_element string $ddd DDD do Telefone de Contato do Gerente da Agência
 * @pw_element string $telefone Telefone de Contato do Gerente da Agência
 * @pw_element string $email E-mail do Gerente da Conta Corrente
 * @pw_element string $endereco Endereço da Agência
 * @pw_element string $numero Número do Endereço
 * @pw_element string $bairro Bairro
 * @pw_element string $complemento Complemento do Número do Endereço
 * @pw_element string $estado Estado da Agência
 * @pw_element string $cidade Cidade da Agência
 * @pw_element string $cep CEP da Agência
 * @pw_element string $codigo_pais Código do País
 * @pw_element string $data_inc Data de Inclusão
 * @pw_element string $hora_inc Hora de Inclusão
 * @pw_element string $user_inc Usuário da Inclusão
 * @pw_element string $data_alt Data de alteração
 * @pw_element string $hora_alt Hora de Alteração
 * @pw_element string $user_alt Usuário de Alteração
 * @pw_element string $importado_api Registro importado pela API
 * @pw_element string $bloqueado Registro Bloqueado pela API&nbsp;
 * @pw_complex fin_conta_corrente_cadastro
 */
class fin_conta_corrente_cadastro{
	/**
	 * Código da conta corrente no Omie.
	 *
	 * @var integer
	 */
	public $nCodCC;
	/**
	 * Código de Integração do Parceiro.
	 *
	 * @var string
	 */
	public $cCodCCInt;
	/**
	 * Tipo da Conta Corrente
	 *
	 * @var string
	 */
	public $tipo_conta_corrente;
	/**
	 * Código do banco
	 *
	 * @var string
	 */
	public $codigo_banco;
	/**
	 * Descrição da conta corrente.
	 *
	 * @var string
	 */
	public $descricao;
	/**
	 * Código da Agência
	 *
	 * @var string
	 */
	public $codigo_agencia;
	/**
	 * Número da conta corrente.&nbsp;
	 *
	 * @var string
	 */
	public $numero_conta_corrente;
	/**
	 * Saldo Inicial da Conta Corrente
	 *
	 * @var decimal
	 */
	public $saldo_inicial;
	/**
	 * Data do Saldo Inicial da Conta Corrente
	 *
	 * @var string
	 */
	public $saldo_data;
	/**
	 * Valor do Limite do Crédito
	 *
	 * @var decimal
	 */
	public $valor_limite;
	/**
	 * Não exibir no Fluxo de Caixa
	 *
	 * @var string
	 */
	public $nao_fluxo;
	/**
	 * Não exibir no Resumo de Finanças
	 *
	 * @var string
	 */
	public $nao_resumo;
	/**
	 * Observação
	 *
	 * @var string
	 */
	public $observacao;
	/**
	 * Indica se realiza Cobrança Bancária para a conta corrente [S/N]
	 *
	 * @var string
	 */
	public $cobr_sn;
	/**
	 * Percentual de Juros ao Mês
	 *
	 * @var decimal
	 */
	public $per_juros;
	/**
	 * Percentual de Multa
	 *
	 * @var decimal
	 */
	public $per_multa;
	/**
	 * Mensagem de Instrução do Boleto - Linha 1
	 *
	 * @var string
	 */
	public $bol_instr1;
	/**
	 * Mensagem de Instrução do Boleto - Linha 2
	 *
	 * @var string
	 */
	public $bol_instr2;
	/**
	 * Mensagem de Instrução do Boleto - Linha 3
	 *
	 * @var string
	 */
	public $bol_instr3;
	/**
	 * Mensagem de Instrução do Boleto - Linha 4
	 *
	 * @var string
	 */
	public $bol_instr4;
	/**
	 * Indica se emite Boletos de Cobrança [S/N]
	 *
	 * @var string
	 */
	public $bol_sn;
	/**
	 * Espécie padrão para a Remessa de Cobrança
	 *
	 * @var string
	 */
	public $cnab_esp;
	/**
	 * Espécie padrão para o Boleto de Cobrança
	 *
	 * @var string
	 */
	public $cobr_esp;
	/**
	 * Dias para Compensação dos Recebimentos
	 *
	 * @var integer
	 */
	public $dias_rcomp;
	/**
	 * Modalidade da Cobrança
	 *
	 * @var string
	 */
	public $modalidade;
	/**
	 * Código de Instrução de Cancelamento, Baixa ou Devolução
	 *
	 * @var string
	 */
	public $cancinstr;
	/**
	 * Utiliza a Conta Corrente no OmiePDV
	 *
	 * @var string
	 */
	public $pdv_enviar;
	/**
	 * Sincroniza os Movimentos de Forma Análitica para o PDV
	 *
	 * @var string
	 */
	public $pdv_sincr_analitica;
	/**
	 * Dias para vencimento&nbsp;
	 *
	 * @var integer
	 */
	public $pdv_dias_venc;
	/**
	 * Número máximo de parcelas do Cartão de Credito
	 *
	 * @var integer
	 */
	public $pdv_num_parcelas;
	/**
	 * Tipo de TEF
	 *
	 * @var integer
	 */
	public $pdv_tipo_tef;
	/**
	 * Código da Administradora de Cartões
	 *
	 * @var integer
	 */
	public $pdv_cod_adm;
	/**
	 * Limite máximo de parcelas
	 *
	 * @var integer
	 */
	public $pdv_limite_pacelas;
	/**
	 * Taxa de Juros da Loja
	 *
	 * @var decimal
	 */
	public $pdv_taxa_loja;
	/**
	 * Taxa da Administradora de Cartões
	 *
	 * @var decimal
	 */
	public $pdv_taxa_adm;
	/**
	 * Código da Categoria para o PDV.
	 *
	 * @var string
	 */
	public $pdv_categoria;
	/**
	 * Tipo de Cartão para Administradoras de Cartão.<BR><BR>Pode ser:<BR><BR>0 - Débito e Crédito.<BR>1 - Débito.<BR>2 - Crédito.<BR>
	 *
	 * @var string
	 */
	public $cTipoCartao;
	/**
	 * Nome do Gerente da Conta Corrente.
	 *
	 * @var string
	 */
	public $nome_gerente;
	/**
	 * DDD do Telefone de Contato do Gerente da Agência
	 *
	 * @var string
	 */
	public $ddd;
	/**
	 * Telefone de Contato do Gerente da Agência
	 *
	 * @var string
	 */
	public $telefone;
	/**
	 * E-mail do Gerente da Conta Corrente
	 *
	 * @var string
	 */
	public $email;
	/**
	 * Endereço da Agência
	 *
	 * @var string
	 */
	public $endereco;
	/**
	 * Número do Endereço
	 *
	 * @var string
	 */
	public $numero;
	/**
	 * Bairro
	 *
	 * @var string
	 */
	public $bairro;
	/**
	 * Complemento do Número do Endereço
	 *
	 * @var string
	 */
	public $complemento;
	/**
	 * Estado da Agência
	 *
	 * @var string
	 */
	public $estado;
	/**
	 * Cidade da Agência
	 *
	 * @var string
	 */
	public $cidade;
	/**
	 * CEP da Agência
	 *
	 * @var string
	 */
	public $cep;
	/**
	 * Código do País
	 *
	 * @var string
	 */
	public $codigo_pais;
	/**
	 * Data de Inclusão
	 *
	 * @var string
	 */
	public $data_inc;
	/**
	 * Hora de Inclusão
	 *
	 * @var string
	 */
	public $hora_inc;
	/**
	 * Usuário da Inclusão
	 *
	 * @var string
	 */
	public $user_inc;
	/**
	 * Data de alteração
	 *
	 * @var string
	 */
	public $data_alt;
	/**
	 * Hora de Alteração
	 *
	 * @var string
	 */
	public $hora_alt;
	/**
	 * Usuário de Alteração
	 *
	 * @var string
	 */
	public $user_alt;
	/**
	 * Registro importado pela API
	 *
	 * @var string
	 */
	public $importado_api;
	/**
	 * Registro Bloqueado pela API&nbsp;
	 *
	 * @var string
	 */
	public $bloqueado;
}


/**
 * Response do conta corrente
 *
 * @pw_element integer $lote Identificação do Lote
 * @pw_element string $cCodStatus Código do Status
 * @pw_element string $cDesStatus Descrição do Status
 * @pw_complex fin_conta_corrente_lote_response
 */
class fin_conta_corrente_lote_response{
	/**
	 * Identificação do Lote
	 *
	 * @var integer
	 */
	public $lote;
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
	public $cDesStatus;
}

/**
 * DEPRECATED
 *
 * @pw_element integer $codigo Código da conta corrente no Omie.
 * @pw_element string $codigo_integracao Código de Integração do Parceiro.
 * @pw_element integer $pagina Número da página que será listada.
 * @pw_element integer $registros_por_pagina Número de registros por página.
 * @pw_element string $apenas_importado_api Tipo de Cartão para Administradoras de Cartão.<BR><BR>Pode ser:<BR><BR>0 - Débito e Crédito.<BR>1 - Débito.<BR>2 - Crédito.<BR>
 * @pw_element string $ordenar_por Ordem de exibição dos dados. <BR>O padrão é 'CODIGO'
 * @pw_element string $ordem_descrescente Exibir em Ordem Crescente ou Decrescente
 * @pw_element string $filtrar_por_data_de Filtra os registros até a data especificada.
 * @pw_element string $filtrar_por_data_ate Filtra os registros até a data especificada.
 * @pw_element string $filtrar_apenas_inclusao Filtra os registros exibindos apenas os incluídos.
 * @pw_element string $filtrar_apenas_alteracao Filtra os registros exibindos apenas os alterados.
 * @pw_complex fin_conta_corrente_pesquisar
 */
class fin_conta_corrente_pesquisar{
	/**
	 * Código da conta corrente no Omie.
	 *
	 * @var integer
	 */
	public $codigo;
	/**
	 * Código de Integração do Parceiro.
	 *
	 * @var string
	 */
	public $codigo_integracao;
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
	 * Tipo de Cartão para Administradoras de Cartão.<BR><BR>Pode ser:<BR><BR>0 - Débito e Crédito.<BR>1 - Débito.<BR>2 - Crédito.<BR>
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
 * DEPRECATED
 *
 * @pw_element integer $pagina Número da página que será listada.
 * @pw_element integer $total_de_paginas Total de páginas encontradas.
 * @pw_element integer $registros Número de registros por página.
 * @pw_element integer $total_de_registros Total de registros encontrados.
 * @pw_element conta_corrente_listaArray $conta_corrente_lista Lista de contas correntes&nbsp;
 * @pw_complex fin_conta_corrente_pesquisar_resposta
 */
class fin_conta_corrente_pesquisar_resposta{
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
	 * Lista de contas correntes&nbsp;
	 *
	 * @var conta_corrente_listaArray
	 */
	public $conta_corrente_lista;
}

/**
 * Solicitação da listagem resumida de contas correntes.
 *
 * @pw_element integer $codigo Código da conta corrente no Omie.
 * @pw_element string $codigo_integracao Código de Integração do Parceiro.
 * @pw_element integer $pagina Número da página que será listada.
 * @pw_element integer $registros_por_pagina Número de registros por página.
 * @pw_element string $apenas_importado_api Tipo de Cartão para Administradoras de Cartão.<BR><BR>Pode ser:<BR><BR>0 - Débito e Crédito.<BR>1 - Débito.<BR>2 - Crédito.<BR>
 * @pw_element string $ordenar_por Ordem de exibição dos dados. <BR>O padrão é 'CODIGO'
 * @pw_element string $ordem_descrescente Exibir em Ordem Crescente ou Decrescente
 * @pw_element string $filtrar_por_data_de Filtra os registros até a data especificada.
 * @pw_element string $filtrar_por_data_ate Filtra os registros até a data especificada.
 * @pw_element string $filtrar_apenas_inclusao Filtra os registros exibindos apenas os incluídos.
 * @pw_element string $filtrar_apenas_alteracao Filtra os registros exibindos apenas os alterados.
 * @pw_complex fin_conta_corrente_resumo_request
 */
class fin_conta_corrente_resumo_request{
	/**
	 * Código da conta corrente no Omie.
	 *
	 * @var integer
	 */
	public $codigo;
	/**
	 * Código de Integração do Parceiro.
	 *
	 * @var string
	 */
	public $codigo_integracao;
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
	 * Tipo de Cartão para Administradoras de Cartão.<BR><BR>Pode ser:<BR><BR>0 - Débito e Crédito.<BR>1 - Débito.<BR>2 - Crédito.<BR>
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
 * Resposta da solicitação de listagem resumida da conta corrente.
 *
 * @pw_element integer $pagina Número da página que será listada.
 * @pw_element integer $total_de_paginas Total de páginas encontradas.
 * @pw_element integer $registros Número de registros por página.
 * @pw_element integer $total_de_registros Total de registros encontrados.
 * @pw_element conta_corrente_listaArray $conta_corrente_lista Lista de contas correntes&nbsp;
 * @pw_complex fin_conta_corrente_resumo_response
 */
class fin_conta_corrente_resumo_response{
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
	 * Lista de contas correntes&nbsp;
	 *
	 * @var conta_corrente_listaArray
	 */
	public $conta_corrente_lista;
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