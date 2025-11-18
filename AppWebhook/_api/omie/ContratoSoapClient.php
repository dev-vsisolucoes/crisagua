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
 * @service ContratoSoapClient
 * @author omie
 */
class ContratoSoapClient {
	/**
	 * The WSDL URI
	 *
	 * @var string
	 */
	public static $_WsdlUri='https://app.omie.com.br/api/v1/servicos/contrato/?WSDL';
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
	 * Inclusão de Contrato
	 *
	 * @param contratoCadastro $contratoCadastro Cadastro de Contrato de Serviço
	 * @return csStatus Retorno do cadastro de Contrato de Serviços
	 */
	public function IncluirContrato($contratoCadastro){
		return self::_Call('IncluirContrato',Array(
			$contratoCadastro
		));
	}

	/**
	 * Alterar um Contrato
	 *
	 * @param contratoCadastro $contratoCadastro Cadastro de Contrato de Serviço
	 * @return csStatus Retorno do cadastro de Contrato de Serviços
	 */
	public function AlterarContrato($contratoCadastro){
		return self::_Call('AlterarContrato',Array(
			$contratoCadastro
		));
	}

	/**
	 * Inclui / Altera um contrato
	 *
	 * @param contratoCadastro $contratoCadastro Cadastro de Contrato de Serviço
	 * @return csStatus Retorno do cadastro de Contrato de Serviços
	 */
	public function UpsertContrato($contratoCadastro){
		return self::_Call('UpsertContrato',Array(
			$contratoCadastro
		));
	}

	/**
	 * Consulta o Contrato de Serviço
	 *
	 * @param csConsultarRequest $csConsultarRequest Solicitação da Consulta de Contrato de Serviço
	 * @return csConsultarResponse Resposta da Consulta de Contrato de Serviço
	 */
	public function ConsultarContrato($csConsultarRequest){
		return self::_Call('ConsultarContrato',Array(
			$csConsultarRequest
		));
	}

	/**
	 * Lista os contratos cadastrados.
	 *
	 * @param csListarRequest $csListarRequest Solicitação de Listagem de Contratos de Serviço
	 * @return csListarResponse Resposta da listagem de Contratos de Serviços
	 */
	public function ListarContratos($csListarRequest){
		return self::_Call('ListarContratos',Array(
			$csListarRequest
		));
	}

	/**
	 * Exclui itens do contrato de serviços.
	 *
	 * @param csExcluirItemRequest $csExcluirItemRequest Solicitação da Exclusão de itens do Contrato de Serviço
	 * @return csExcluirItemResponse Resposta da solicitação de cancelamento de itens do contrato de serviços.
	 */
	public function ExcluirItem($csExcluirItemRequest){
		return self::_Call('ExcluirItem',Array(
			$csExcluirItemRequest
		));
	}
}

/**
 * Cabeçalho do Contrato de Serviços
 *
 * @pw_element integer $nCodCtr Código do contrato de serviços.<BR>(Gerado internamente, não é visualizado na tela)
 * @pw_element string $cCodIntCtr Código de integração do contrato de serviços.<BR>(Utilizado em contratos criados via API, não é visualizado na tela)
 * @pw_element integer $nCodCli Código do cliente a que se refere o contrato de serviços.<BR>(Gerado internamente, não é visualizado na tela)
 * @pw_element string $cNumCtr Número do contrato de serviços.<BR>(Informado pelo usuário / visualizado na tela)
 * @pw_element string $cCodSit Código da situação do contrato de serviços.<BR>Pode ser:<BR>00 - Em Elaboração<BR>10 - Ativo <BR>90 - Suspenso <BR>99 - Cancelado
 * @pw_element string $dVigInicial Data da vigência inicial do contrato de serviços.
 * @pw_element string $dVigFinal Data de vigência final do contrato de serviços.
 * @pw_element integer $nDiaFat Dia de faturamento.
 * @pw_element decimal $nValTotMes Valor total mensal do contrato de serviços.<BR>(Calculado automaticamente)
 * @pw_element string $cTipoFat Tipo de Faturamento do Contrato.<BR>Pode ser:<BR>01 - Todo Mês (mensal)<BR>02 - A cada 2 meses (bimestral)<BR>03 - A cada 3 meses (trimestral)<BR>06 - A cada 6 meses (semestral)<BR>12 - A cada 12 meses (anual)
 * @pw_complex cabecalho
 */
class cabecalho{
	/**
	 * Código do contrato de serviços.<BR>(Gerado internamente, não é visualizado na tela)
	 *
	 * @var integer
	 */
	public $nCodCtr;
	/**
	 * Código de integração do contrato de serviços.<BR>(Utilizado em contratos criados via API, não é visualizado na tela)
	 *
	 * @var string
	 */
	public $cCodIntCtr;
	/**
	 * Código do cliente a que se refere o contrato de serviços.<BR>(Gerado internamente, não é visualizado na tela)
	 *
	 * @var integer
	 */
	public $nCodCli;
	/**
	 * Número do contrato de serviços.<BR>(Informado pelo usuário / visualizado na tela)
	 *
	 * @var string
	 */
	public $cNumCtr;
	/**
	 * Código da situação do contrato de serviços.<BR>Pode ser:<BR>00 - Em Elaboração<BR>10 - Ativo <BR>90 - Suspenso <BR>99 - Cancelado
	 *
	 * @var string
	 */
	public $cCodSit;
	/**
	 * Data da vigência inicial do contrato de serviços.
	 *
	 * @var string
	 */
	public $dVigInicial;
	/**
	 * Data de vigência final do contrato de serviços.
	 *
	 * @var string
	 */
	public $dVigFinal;
	/**
	 * Dia de faturamento.
	 *
	 * @var integer
	 */
	public $nDiaFat;
	/**
	 * Valor total mensal do contrato de serviços.<BR>(Calculado automaticamente)
	 *
	 * @var decimal
	 */
	public $nValTotMes;
	/**
	 * Tipo de Faturamento do Contrato.<BR>Pode ser:<BR>01 - Todo Mês (mensal)<BR>02 - A cada 2 meses (bimestral)<BR>03 - A cada 3 meses (trimestral)<BR>06 - A cada 6 meses (semestral)<BR>12 - A cada 12 meses (anual)
	 *
	 * @var string
	 */
	public $cTipoFat;
}

/**
 * Cadastro de Contrato de Serviço
 *
 * @pw_element cabecalho $cabecalho Cabeçalho do Contrato de Serviços
 * @pw_element departamentosArray $departamentos Distribuição por departamento
 * @pw_element infAdic $infAdic Informações Adicionais
 * @pw_element vencTextos $vencTextos Vencimento e Textos NFS-e
 * @pw_element itensContratoArray $itensContrato Itens do Contrato de Serviço
 * @pw_element emailCliente $emailCliente Dados do envio de e-mail do cliente
 * @pw_element observacoes $observacoes Observações do contrato
 * @pw_complex contratoCadastro
 */
class contratoCadastro{
	/**
	 * Cabeçalho do Contrato de Serviços
	 *
	 * @var cabecalho
	 */
	public $cabecalho;
	/**
	 * Distribuição por departamento
	 *
	 * @var departamentosArray
	 */
	public $departamentos;
	/**
	 * Informações Adicionais
	 *
	 * @var infAdic
	 */
	public $infAdic;
	/**
	 * Vencimento e Textos NFS-e
	 *
	 * @var vencTextos
	 */
	public $vencTextos;
	/**
	 * Itens do Contrato de Serviço
	 *
	 * @var itensContratoArray
	 */
	public $itensContrato;
	/**
	 * Dados do envio de e-mail do cliente
	 *
	 * @var emailCliente
	 */
	public $emailCliente;
	/**
	 * Observações do contrato
	 *
	 * @var observacoes
	 */
	public $observacoes;
}


/**
 * Distribuição por departamento
 *
 * @pw_element string $cCodDep Código do Departamento
 * @pw_element string $cDesDep Descrição do Departamento
 * @pw_element decimal $nValDep Valor do rateio
 * @pw_element decimal $nPerDep Percentual do rateio
 * @pw_complex departamentos
 */
class departamentos{
	/**
	 * Código do Departamento
	 *
	 * @var string
	 */
	public $cCodDep;
	/**
	 * Descrição do Departamento
	 *
	 * @var string
	 */
	public $cDesDep;
	/**
	 * Valor do rateio
	 *
	 * @var decimal
	 */
	public $nValDep;
	/**
	 * Percentual do rateio
	 *
	 * @var decimal
	 */
	public $nPerDep;
}


/**
 * Informações Adicionais
 *
 * @pw_element string $cCodCateg Código da Categoria
 * @pw_element integer $nCodVend Código do Vendedor
 * @pw_element integer $nCodProj Código do Projeto
 * @pw_element integer $nCodCC Código da Conta Corrente
 * @pw_element string $cContato Nome do Contato
 * @pw_element string $cCidPrestServ Cidade da Prestação do Serviço e Estado
 * @pw_element string $cCodObra Código da Obra
 * @pw_element string $cCodART Código ART
 * @pw_element string $cDadosAdicNF Observações do Contrato. Essas informação não serão exibidas na Nota Fiscal).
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
	 * Código do Vendedor
	 *
	 * @var integer
	 */
	public $nCodVend;
	/**
	 * Código do Projeto
	 *
	 * @var integer
	 */
	public $nCodProj;
	/**
	 * Código da Conta Corrente
	 *
	 * @var integer
	 */
	public $nCodCC;
	/**
	 * Nome do Contato
	 *
	 * @var string
	 */
	public $cContato;
	/**
	 * Cidade da Prestação do Serviço e Estado
	 *
	 * @var string
	 */
	public $cCidPrestServ;
	/**
	 * Código da Obra
	 *
	 * @var string
	 */
	public $cCodObra;
	/**
	 * Código ART
	 *
	 * @var string
	 */
	public $cCodART;
	/**
	 * Observações do Contrato. Essas informação não serão exibidas na Nota Fiscal).
	 *
	 * @var string
	 */
	public $cDadosAdicNF;
}

/**
 * Vencimento e Textos NFS-e
 *
 * @pw_element string $cTpVenc Tipo de Vencimento.<BR><BR>Pode ser:<BR>001-Número de dias após faturar.<BR>002-Fixar dia do mês (1 a 31).<BR>
 * @pw_element integer $nDias Número de Dias para a gerar o contas a receber
 * @pw_element integer $nDiaFixo Dia de vencimento fixo para a gerar o contas a receber
 * @pw_element string $cProxMes Define se o vencimento ocorrerá somente no mês seguinte.
 * @pw_element string $cAntecipar Define se deve antecipar o vencimento ao considerar apenas dias úteis
 * @pw_element string $cPostergar Postergar Sábados, Domingos e Feriados Nacionais
 * @pw_element string $cAdPeriodo Adicionar o período de referência associado ao faturamento
 * @pw_element string $cAdContrato Adicionar o "Nº do Contrato" à descrição dos serviços na NFS-e
 * @pw_element string $cAdVenc Adicionar o vencimento da parcela à descrição dos serviços na NFS-e
 * @pw_element string $cCodPerRef Período de Referência - Código do período de referência para o faturamento.<BR><BR>Pode ser:<BR>001 Mês do faturamento<BR>002 Mês Anterior ao faturamento<BR>003 Mês Posterior ao faturamento<BR>004 Período Anterior ao faturamento<BR>005 Período Posterior ao faturamento<BR>006 Período Anterior específico<BR>007 Número da Parcela<BR>008 Período Posterior específico<BR>009 Período Atual específico
 * @pw_element integer $cDiaIni Dia Inicial - Dia para a data inicial do período de referência associado ao faturamentDia Inicial
 * @pw_element integer $cDiaFim Dia Final - Dia para a data final do período de referência associado ao faturamento
 * @pw_complex vencTextos
 */
class vencTextos{
	/**
	 * Tipo de Vencimento.<BR><BR>Pode ser:<BR>001-Número de dias após faturar.<BR>002-Fixar dia do mês (1 a 31).<BR>
	 *
	 * @var string
	 */
	public $cTpVenc;
	/**
	 * Número de Dias para a gerar o contas a receber
	 *
	 * @var integer
	 */
	public $nDias;
	/**
	 * Dia de vencimento fixo para a gerar o contas a receber
	 *
	 * @var integer
	 */
	public $nDiaFixo;
	/**
	 * Define se o vencimento ocorrerá somente no mês seguinte.
	 *
	 * @var string
	 */
	public $cProxMes;
	/**
	 * Define se deve antecipar o vencimento ao considerar apenas dias úteis
	 *
	 * @var string
	 */
	public $cAntecipar;
	/**
	 * Postergar Sábados, Domingos e Feriados Nacionais
	 *
	 * @var string
	 */
	public $cPostergar;
	/**
	 * Adicionar o período de referência associado ao faturamento
	 *
	 * @var string
	 */
	public $cAdPeriodo;
	/**
	 * Adicionar o "Nº do Contrato" à descrição dos serviços na NFS-e
	 *
	 * @var string
	 */
	public $cAdContrato;
	/**
	 * Adicionar o vencimento da parcela à descrição dos serviços na NFS-e
	 *
	 * @var string
	 */
	public $cAdVenc;
	/**
	 * Período de Referência - Código do período de referência para o faturamento.<BR><BR>Pode ser:<BR>001 Mês do faturamento<BR>002 Mês Anterior ao faturamento<BR>003 Mês Posterior ao faturamento<BR>004 Período Anterior ao faturamento<BR>005 Período Posterior ao faturamento<BR>006 Período Anterior específico<BR>007 Número da Parcela<BR>008 Período Posterior específico<BR>009 Período Atual específico
	 *
	 * @var string
	 */
	public $cCodPerRef;
	/**
	 * Dia Inicial - Dia para a data inicial do período de referência associado ao faturamentDia Inicial
	 *
	 * @var integer
	 */
	public $cDiaIni;
	/**
	 * Dia Final - Dia para a data final do período de referência associado ao faturamento
	 *
	 * @var integer
	 */
	public $cDiaFim;
}

/**
 * Itens do Contrato de Serviço
 *
 * @pw_element itemCabecalho $itemCabecalho Cabeçalho do Item
 * @pw_element itemDescrServ $itemDescrServ Descrição dos Serviços
 * @pw_element itemImpostos $itemImpostos Vencimento e Textos NFS-e
 * @pw_element itemLeiTranspImp $itemLeiTranspImp Lei de Transparência dos Impostos
 * @pw_complex itensContrato
 */
class itensContrato{
	/**
	 * Cabeçalho do Item
	 *
	 * @var itemCabecalho
	 */
	public $itemCabecalho;
	/**
	 * Descrição dos Serviços
	 *
	 * @var itemDescrServ
	 */
	public $itemDescrServ;
	/**
	 * Vencimento e Textos NFS-e
	 *
	 * @var itemImpostos
	 */
	public $itemImpostos;
	/**
	 * Lei de Transparência dos Impostos
	 *
	 * @var itemLeiTranspImp
	 */
	public $itemLeiTranspImp;
}


/**
 * Dados do envio de e-mail do cliente
 *
 * @pw_element string $cEnviarRecibo Enviar um recibo de prestação de serviço (ao invés de NFS-e)
 * @pw_element string $cEnviarLinkNfse Enviar o link da NFS-e gerada na Prefeitura
 * @pw_element string $cEnviarBoleto Envar também o(s) boleto(s) de cobrança
 * @pw_element string $cUtilizarEmails Utilizar os seguintes endereços de e-mail
 * @pw_complex emailCliente
 */
class emailCliente{
	/**
	 * Enviar um recibo de prestação de serviço (ao invés de NFS-e)
	 *
	 * @var string
	 */
	public $cEnviarRecibo;
	/**
	 * Enviar o link da NFS-e gerada na Prefeitura
	 *
	 * @var string
	 */
	public $cEnviarLinkNfse;
	/**
	 * Envar também o(s) boleto(s) de cobrança
	 *
	 * @var string
	 */
	public $cEnviarBoleto;
	/**
	 * Utilizar os seguintes endereços de e-mail
	 *
	 * @var string
	 */
	public $cUtilizarEmails;
}

/**
 * Observações do contrato
 *
 * @pw_element string $cObsContrato Observações do Contrato. Essas informação não serão exibidas na Nota Fiscal).
 * @pw_complex observacoes
 */
class observacoes{
	/**
	 * Observações do Contrato. Essas informação não serão exibidas na Nota Fiscal).
	 *
	 * @var string
	 */
	public $cObsContrato;
}

/**
 * Chave de Pesquisa do Contrato de Serviço.
 *
 * @pw_element integer $nCodCtr Código do contrato de serviços.<BR>(Gerado internamente, não é visualizado na tela)
 * @pw_element string $cCodIntCtr Código de integração do contrato de serviços.<BR>(Utilizado em contratos criados via API, não é visualizado na tela)
 * @pw_complex contratoChave
 */
class contratoChave{
	/**
	 * Código do contrato de serviços.<BR>(Gerado internamente, não é visualizado na tela)
	 *
	 * @var integer
	 */
	public $nCodCtr;
	/**
	 * Código de integração do contrato de serviços.<BR>(Utilizado em contratos criados via API, não é visualizado na tela)
	 *
	 * @var string
	 */
	public $cCodIntCtr;
}

/**
 * Solicitação da Consulta de Contrato de Serviço
 *
 * @pw_element contratoChave $contratoChave Chave de Pesquisa do Contrato de Serviço.
 * @pw_complex csConsultarRequest
 */
class csConsultarRequest{
	/**
	 * Chave de Pesquisa do Contrato de Serviço.
	 *
	 * @var contratoChave
	 */
	public $contratoChave;
}

/**
 * Resposta da Consulta de Contrato de Serviço
 *
 * @pw_element contratoCadastro $contratoCadastro Cadastro de Contrato de Serviço
 * @pw_complex csConsultarResponse
 */
class csConsultarResponse{
	/**
	 * Cadastro de Contrato de Serviço
	 *
	 * @var contratoCadastro
	 */
	public $contratoCadastro;
}

/**
 * Solicitação da Exclusão de itens do Contrato de Serviço
 *
 * @pw_element contratoChave $contratoChave Chave de Pesquisa do Contrato de Serviço.
 * @pw_element ItensExclusaoArray $ItensExclusao Itens a serem excluídos do contrato.
 * @pw_complex csExcluirItemRequest
 */
class csExcluirItemRequest{
	/**
	 * Chave de Pesquisa do Contrato de Serviço.
	 *
	 * @var contratoChave
	 */
	public $contratoChave;
	/**
	 * Itens a serem excluídos do contrato.
	 *
	 * @var ItensExclusaoArray
	 */
	public $ItensExclusao;
}

/**
 * Itens a serem excluídos do contrato.
 *
 * @pw_element integer $codItem Identificação do Item do Contrato.<BR><BR>(Gerado automaticamente na Inclusão do item do contrato)
 * @pw_element string $codIntItem Código de integração do item do contrato.<BR><BR>Preenchimento opcional.
 * @pw_complex ItensExclusao
 */
class ItensExclusao{
	/**
	 * Identificação do Item do Contrato.<BR><BR>(Gerado automaticamente na Inclusão do item do contrato)
	 *
	 * @var integer
	 */
	public $codItem;
	/**
	 * Código de integração do item do contrato.<BR><BR>Preenchimento opcional.
	 *
	 * @var string
	 */
	public $codIntItem;
}


/**
 * Resposta da solicitação de cancelamento de itens do contrato de serviços.
 *
 * @pw_element string $cCodIntCtr Código de integração do contrato de serviços.<BR>(Utilizado em contratos criados via API, não é visualizado na tela)
 * @pw_element integer $nCodCtr Código do contrato de serviços.<BR>(Gerado internamente, não é visualizado na tela)
 * @pw_element string $cCodStatus Código do Status
 * @pw_element string $cDescStatus Descrição do Status
 * @pw_complex csExcluirItemResponse
 */
class csExcluirItemResponse{
	/**
	 * Código de integração do contrato de serviços.<BR>(Utilizado em contratos criados via API, não é visualizado na tela)
	 *
	 * @var string
	 */
	public $cCodIntCtr;
	/**
	 * Código do contrato de serviços.<BR>(Gerado internamente, não é visualizado na tela)
	 *
	 * @var integer
	 */
	public $nCodCtr;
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
 * Solicitação de Listagem de Contratos de Serviço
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
 * @pw_element string $filtrar_cnpj_cpf Filtrar os contratos por CNPJ/CPF.
 * @pw_element integer $filtrar_cliente Filtra os registros exibindos por cliente
 * @pw_complex csListarRequest
 */
class csListarRequest{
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
	/**
	 * Filtrar os contratos por CNPJ/CPF.
	 *
	 * @var string
	 */
	public $filtrar_cnpj_cpf;
	/**
	 * Filtra os registros exibindos por cliente
	 *
	 * @var integer
	 */
	public $filtrar_cliente;
}

/**
 * Resposta da listagem de Contratos de Serviços
 *
 * @pw_element integer $pagina Número da página que será listada.
 * @pw_element integer $total_de_paginas Total de páginas encontradas.
 * @pw_element integer $registros Número de registros por página.
 * @pw_element integer $total_de_registros Total de registros encontrados.
 * @pw_element contratoCadastroArray $contratoCadastro Cadastro de Contrato de Serviço
 * @pw_complex csListarResponse
 */
class csListarResponse{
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
	 * Cadastro de Contrato de Serviço
	 *
	 * @var contratoCadastroArray
	 */
	public $contratoCadastro;
}

/**
 * Retorno do cadastro de Contrato de Serviços
 *
 * @pw_element string $cCodIntCtr Código de integração do contrato de serviços.<BR>(Utilizado em contratos criados via API, não é visualizado na tela)
 * @pw_element integer $nCodCtr Código do contrato de serviços.<BR>(Gerado internamente, não é visualizado na tela)
 * @pw_element string $cCodStatus Código do Status
 * @pw_element string $cDescStatus Descrição do Status
 * @pw_complex csStatus
 */
class csStatus{
	/**
	 * Código de integração do contrato de serviços.<BR>(Utilizado em contratos criados via API, não é visualizado na tela)
	 *
	 * @var string
	 */
	public $cCodIntCtr;
	/**
	 * Código do contrato de serviços.<BR>(Gerado internamente, não é visualizado na tela)
	 *
	 * @var integer
	 */
	public $nCodCtr;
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
 * Cabeçalho do Item
 *
 * @pw_element integer $codItem Identificação do Item do Contrato.<BR><BR>(Gerado automaticamente na Inclusão do item do contrato)
 * @pw_element string $codIntItem Código de integração do item do contrato.<BR><BR>Preenchimento opcional.
 * @pw_element integer $seq Sequência do Item do Contrato.<BR><BR>Preenchimento opcional.
 * @pw_element integer $codServico Código Interno do Serviço conforme cadastrado na tabela de serviços.<BR><BR>Preenchimento opcional.<BR><BR>Caso preenchido, irá assumir as informações do cadastro de serviço.<BR><BR>Se não for preenchido, assumirá os valores informados na API.<BR><BR>
 * @pw_element string $natOperacao Natureza da Operação ou Tipo de Tributação dos Serviços.<BR><BR>Preenchimento obrigatório.<BR><BR>Caso tenha informado a tag "codServico" o preenchimento passa a ser opcional e irá assumir o valor informado no cadastro do respectivo serviço.<BR><BR>Valores pode variar de acordo com o município. Verifique a legislação da sua cidade para obter os tipos de tributação disponíveis.
 * @pw_element string $codServMunic Código do Serviço Municipal ou CNAE.<BR><BR>Preenchimento obrigatório.<BR><BR>Caso tenha informado a tag "codServico" o preenchimento passa a ser opcional e irá assumir o valor informado no cadastro do respectivo serviço.<BR><BR>Valores pode variar de acordo com o município. Verifique a legislação da sua cidade para obter os códigos de serviço disponíveis.
 * @pw_element string $codLC116 Código do Serviço conforme Lei Complementar (LC 116).<BR><BR>Preenchimento obrigatório.<BR><BR>Caso tenha informado a tag "codServico" o preenchimento passa a ser opcional e irá assumir o valor informado no cadastro do respectivo serviço.<BR><BR>Tabela única para todos os municípios.
 * @pw_element decimal $quant Quantidade de serviços.<BR><BR>Preenchimento obrigatório.<BR><BR>Caso tenha informado a tag "codServico" o preenchimento passa a ser opcional e irá assumir o valor padrão 1.
 * @pw_element decimal $valorUnit Valor Unitário do serviço.<BR><BR>Preenchimento obrigatório.<BR><BR>Caso tenha informado a tag "codServico" o preenchimento passa a ser opcional e irá assumir o valor informado no cadastro do respectivo serviço.
 * @pw_element string $cTpDesconto Tipo de Desconto.<BR><BR>Preenchimento opcional.<BR><BR>Pode ser:<BR>P - Percentual<BR>V - Valor
 * @pw_element decimal $valorDesconto Valor do Desconto.<BR><BR>Preenchimento opcional.
 * @pw_element decimal $aliqDesconto Aliquota do Desconto.<BR><BR>Preenchimento opcional.
 * @pw_element decimal $valorOutrasRetencoes Valor de Outras Retenções.<BR><BR>Preenchimento opcional.<BR><BR>(Disponível apenas para cidades que oferecem esse recurso.)
 * @pw_element decimal $valorAcrescimo Valor de Acréscimos e taxas.<BR><BR>Preenchimento opcional.<BR><BR>(Disponível apenas para cidades que oferecem esse recurso.)
 * @pw_element string $codNBS Código da Nomenclatura Brasileira de Serviços (NBS).<BR><BR>Preenchimento opcional.<BR><BR>Caso tenha informado a tag "codServico" irá assumir o valor informado no cadastro do respectivo serviço.
 * @pw_element string $cNaoGerarFinanceiro Não gerar conta a receber para este item.<BR><BR>Preenchimento opcional.<BR><BR>Informar "S" para não gerar movimento financeiro.<BR>Informar "N" para gerar movimento financeiro.<BR><BR>
 * @pw_element string $cCodCategItem Código da Categoria.<BR><BR>Preenchimento Opcional.
 * @pw_element decimal $valorDed Valor de Deduções.<BR><BR>Esse campo é calculado automaticamente pelo Omie e não deve ser informado na inclusão/alteração.
 * @pw_element decimal $valorTotal Valor total do item.<BR><BR>Esse campo é calculado automaticamente pelo Omie e não deve ser informado na inclusão/alteração.
 * @pw_complex itemCabecalho
 */
class itemCabecalho{
	/**
	 * Identificação do Item do Contrato.<BR><BR>(Gerado automaticamente na Inclusão do item do contrato)
	 *
	 * @var integer
	 */
	public $codItem;
	/**
	 * Código de integração do item do contrato.<BR><BR>Preenchimento opcional.
	 *
	 * @var string
	 */
	public $codIntItem;
	/**
	 * Sequência do Item do Contrato.<BR><BR>Preenchimento opcional.
	 *
	 * @var integer
	 */
	public $seq;
	/**
	 * Código Interno do Serviço conforme cadastrado na tabela de serviços.<BR><BR>Preenchimento opcional.<BR><BR>Caso preenchido, irá assumir as informações do cadastro de serviço.<BR><BR>Se não for preenchido, assumirá os valores informados na API.<BR><BR>
	 *
	 * @var integer
	 */
	public $codServico;
	/**
	 * Natureza da Operação ou Tipo de Tributação dos Serviços.<BR><BR>Preenchimento obrigatório.<BR><BR>Caso tenha informado a tag "codServico" o preenchimento passa a ser opcional e irá assumir o valor informado no cadastro do respectivo serviço.<BR><BR>Valores pode variar de acordo com o município. Verifique a legislação da sua cidade para obter os tipos de tributação disponíveis.
	 *
	 * @var string
	 */
	public $natOperacao;
	/**
	 * Código do Serviço Municipal ou CNAE.<BR><BR>Preenchimento obrigatório.<BR><BR>Caso tenha informado a tag "codServico" o preenchimento passa a ser opcional e irá assumir o valor informado no cadastro do respectivo serviço.<BR><BR>Valores pode variar de acordo com o município. Verifique a legislação da sua cidade para obter os códigos de serviço disponíveis.
	 *
	 * @var string
	 */
	public $codServMunic;
	/**
	 * Código do Serviço conforme Lei Complementar (LC 116).<BR><BR>Preenchimento obrigatório.<BR><BR>Caso tenha informado a tag "codServico" o preenchimento passa a ser opcional e irá assumir o valor informado no cadastro do respectivo serviço.<BR><BR>Tabela única para todos os municípios.
	 *
	 * @var string
	 */
	public $codLC116;
	/**
	 * Quantidade de serviços.<BR><BR>Preenchimento obrigatório.<BR><BR>Caso tenha informado a tag "codServico" o preenchimento passa a ser opcional e irá assumir o valor padrão 1.
	 *
	 * @var decimal
	 */
	public $quant;
	/**
	 * Valor Unitário do serviço.<BR><BR>Preenchimento obrigatório.<BR><BR>Caso tenha informado a tag "codServico" o preenchimento passa a ser opcional e irá assumir o valor informado no cadastro do respectivo serviço.
	 *
	 * @var decimal
	 */
	public $valorUnit;
	/**
	 * Tipo de Desconto.<BR><BR>Preenchimento opcional.<BR><BR>Pode ser:<BR>P - Percentual<BR>V - Valor
	 *
	 * @var string
	 */
	public $cTpDesconto;
	/**
	 * Valor do Desconto.<BR><BR>Preenchimento opcional.
	 *
	 * @var decimal
	 */
	public $valorDesconto;
	/**
	 * Aliquota do Desconto.<BR><BR>Preenchimento opcional.
	 *
	 * @var decimal
	 */
	public $aliqDesconto;
	/**
	 * Valor de Outras Retenções.<BR><BR>Preenchimento opcional.<BR><BR>(Disponível apenas para cidades que oferecem esse recurso.)
	 *
	 * @var decimal
	 */
	public $valorOutrasRetencoes;
	/**
	 * Valor de Acréscimos e taxas.<BR><BR>Preenchimento opcional.<BR><BR>(Disponível apenas para cidades que oferecem esse recurso.)
	 *
	 * @var decimal
	 */
	public $valorAcrescimo;
	/**
	 * Código da Nomenclatura Brasileira de Serviços (NBS).<BR><BR>Preenchimento opcional.<BR><BR>Caso tenha informado a tag "codServico" irá assumir o valor informado no cadastro do respectivo serviço.
	 *
	 * @var string
	 */
	public $codNBS;
	/**
	 * Não gerar conta a receber para este item.<BR><BR>Preenchimento opcional.<BR><BR>Informar "S" para não gerar movimento financeiro.<BR>Informar "N" para gerar movimento financeiro.<BR><BR>
	 *
	 * @var string
	 */
	public $cNaoGerarFinanceiro;
	/**
	 * Código da Categoria.<BR><BR>Preenchimento Opcional.
	 *
	 * @var string
	 */
	public $cCodCategItem;
	/**
	 * Valor de Deduções.<BR><BR>Esse campo é calculado automaticamente pelo Omie e não deve ser informado na inclusão/alteração.
	 *
	 * @var decimal
	 */
	public $valorDed;
	/**
	 * Valor total do item.<BR><BR>Esse campo é calculado automaticamente pelo Omie e não deve ser informado na inclusão/alteração.
	 *
	 * @var decimal
	 */
	public $valorTotal;
}

/**
 * Descrição dos Serviços
 *
 * @pw_element string $descrCompleta Informe a descrição completa do serviço prestado
 * @pw_complex itemDescrServ
 */
class itemDescrServ{
	/**
	 * Informe a descrição completa do serviço prestado
	 *
	 * @var string
	 */
	public $descrCompleta;
}

/**
 * Vencimento e Textos NFS-e
 *
 * @pw_element decimal $aliqISS Alíquota de ISS.<BR><BR>Preenchimento opcional.
 * @pw_element decimal $valorISS Valor do ISS.<BR><BR>Preenchimento opcional.<BR><BR>Esse campo é calculado automaticamente pelo Omie e não deve ser informado na inclusão/alteração.
 * @pw_element string $retISS Retém ISS  (S/N).<BR><BR>Preenchimento opcional. Padrão é "N".<BR><BR>Indica se o imposto deve ser retido ou não.
 * @pw_element string $cUtilizaValorImposto Indica se o valor informado para os Impostos Federais deverá ser mantido ao invés de ser recalculado a partir da alíquota.<BR><BR>Preenchimento opcional. O padrão é "N".<BR><BR>Assim:<BR><BR>Caso seja informado "N", indica que valor do imposto deve ser calculado a partir da alíquota e base de cálculo.<BR><BR>Caso seja informado "S", indica que o valor do imposto será mantido e a alíquota será recalculada a partir do valor do imposto e base de cálculo.
 * @pw_element decimal $aliqIR Alíquota de IR.<BR><BR>Preenchimento opcional.<BR><BR>Para o cálculo do imposto o preenchimento é obrigatório caso a tag [cUtilizaValorImposto] seja diferente de "S". <BR><BR>Lembre-se também de indicar se o imposto deve ser retido ou não na tag correspondente.
 * @pw_element decimal $valorIR Valor do IR.<BR><BR>Preenchimento opcional.<BR><BR>Esse campo é calculado automaticamente pelo Omie e não deve ser informado na inclusão/alteração caso a tag [cUtilizarValorImposto] seja diferente de "S".<BR><BR>Caso a tag [cUtilizarValorImposto] seja preenchida com "S", indicará que o valor informado deve ser preservado e que a respectiva alíquota deve ser calculada ao invés do valor do imposto. Nesse caso, o alíquota informada na tag correspondente será desprezada.
 * @pw_element string $retIR Retém IR  (S/N).<BR><BR>Preenchimento opcional. Padrão é "N".<BR><BR>Indica se o imposto deve ser retido ou não.
 * @pw_element decimal $aliqPIS Alíquota de PIS.<BR><BR>Preenchimento opcional.<BR><BR>Para o cálculo do imposto o preenchimento é obrigatório caso a tag [cUtilizaValorImposto] seja diferente de "S". <BR><BR>Lembre-se também de indicar se o imposto deve ser retido ou não na tag correspondente.
 * @pw_element decimal $valorPIS Valor do PIS.<BR><BR>Preenchimento opcional.<BR><BR>Esse campo é calculado automaticamente pelo Omie e não deve ser informado na inclusão/alteração caso a tag [cUtilizarValorImposto] seja diferente de "S".<BR><BR>Caso a tag [cUtilizarValorImposto] seja preenchida com "S", indicará que o valor informado deve ser preservado e que a respectiva alíquota deve ser calculada ao invés do valor do imposto. Nesse caso, o alíquota informada na tag correspondente será desprezada.
 * @pw_element string $retPIS Retém PIS  (S/N).<BR><BR>Preenchimento opcional. Padrão é "N".<BR><BR>Indica se o imposto deve ser retido ou não.
 * @pw_element decimal $aliqCOFINS Indica se o imposto foi alterado pelo usuário ou informado via importação de planilha ou API.<BR><BR>Esse campo é preenchido automaticamente pelo Omie e não deve ser informado na inclusão/alteração.
 * @pw_element decimal $valorCOFINS Alíquota de COFINS.<BR><BR>Preenchimento opcional.<BR><BR>Para o cálculo do imposto o preenchimento é obrigatório caso a tag [cUtilizaValorImposto] seja diferente de "S". <BR><BR>Lembre-se também de indicar se o imposto deve ser retido ou não na tag correspondente.
 * @pw_element string $retCOFINS Retém COFINS  (S/N).<BR><BR>Preenchimento opcional. Padrão é "N".<BR><BR>Indica se o imposto deve ser retido ou não.
 * @pw_element decimal $aliqCSLL Alíquota de CSLL.<BR>Preenchimento opcional.<BR><BR>Para o cálculo do imposto o preenchimento é obrigatório caso a tag [cUtilizaValorImposto] seja diferente de "S". <BR><BR>Lembre-se também de indicar se o imposto deve ser retido ou não na tag correspondente.
 * @pw_element decimal $valorCSLL Valor de CSLL.<BR><BR>Preenchimento opcional.<BR><BR>Esse campo é calculado automaticamente pelo Omie e não deve ser informado na inclusão/alteração caso a tag [cUtilizarValorImposto] seja diferente de "S".<BR><BR>Caso a tag [cUtilizarValorImposto] seja preenchida com "S", indicará que o valor informado deve ser preservado e que a respectiva alíquota deve ser calculada ao invés do valor do imposto. Nesse caso, o alíquota informada na tag correspondente será desprezada.
 * @pw_element string $retCSLL Retém CSLL  (S/N).<BR><BR>Preenchimento opcional. Padrão é "N".<BR><BR>Indica se o imposto deve ser retido ou não.
 * @pw_element decimal $aliqINSS Alíquota de INSS.<BR><BR>Preenchimento opcional.<BR><BR>Para o cálculo do imposto o preenchimento é obrigatório caso a tag [cUtilizaValorImposto] seja diferente de "S". <BR><BR>Lembre-se também de indicar se o imposto deve ser retido ou não na tag correspondente.
 * @pw_element decimal $valorINSS Valor de INSS.<BR><BR>Preenchimento opcional.<BR><BR>Esse campo é calculado automaticamente pelo Omie e não deve ser informado na inclusão/alteração caso a tag [cUtilizarValorImposto] seja diferente de "S".<BR><BR>Caso a tag [cUtilizarValorImposto] seja preenchida com "S", indicará que o valor informado deve ser preservado e que a respectiva alíquota deve ser calculada ao invés do valor do imposto. Nesse caso, o alíquota informada na tag correspondente será desprezada.
 * @pw_element string $retINSS Retém INSS  (S/N).<BR><BR>Preenchimento opcional. Padrão é "N".<BR><BR>Indica se o imposto deve ser retido ou não.
 * @pw_element decimal $redBaseINSS Percentual de Redução da Base de Cálculo do INSS.<BR><BR>Preenchimento opcional.<BR><BR>Para a redução na Base de Cálculo do INSS o preenchimento é obrigatório caso a tag [cUtilizaValorImposto] seja diferente de "S". <BR><BR>Caso a tag [cUtilizaValorImposto] seja preenchida de "S", a alíquota informada nesse campo será desconsidera.<BR>
 * @pw_complex itemImpostos
 */
class itemImpostos{
	/**
	 * Alíquota de ISS.<BR><BR>Preenchimento opcional.
	 *
	 * @var decimal
	 */
	public $aliqISS;
	/**
	 * Valor do ISS.<BR><BR>Preenchimento opcional.<BR><BR>Esse campo é calculado automaticamente pelo Omie e não deve ser informado na inclusão/alteração.
	 *
	 * @var decimal
	 */
	public $valorISS;
	/**
	 * Retém ISS  (S/N).<BR><BR>Preenchimento opcional. Padrão é "N".<BR><BR>Indica se o imposto deve ser retido ou não.
	 *
	 * @var string
	 */
	public $retISS;
	/**
	 * Indica se o valor informado para os Impostos Federais deverá ser mantido ao invés de ser recalculado a partir da alíquota.<BR><BR>Preenchimento opcional. O padrão é "N".<BR><BR>Assim:<BR><BR>Caso seja informado "N", indica que valor do imposto deve ser calculado a partir da alíquota e base de cálculo.<BR><BR>Caso seja informado "S", indica que o valor do imposto será mantido e a alíquota será recalculada a partir do valor do imposto e base de cálculo.
	 *
	 * @var string
	 */
	public $cUtilizaValorImposto;
	/**
	 * Alíquota de IR.<BR><BR>Preenchimento opcional.<BR><BR>Para o cálculo do imposto o preenchimento é obrigatório caso a tag [cUtilizaValorImposto] seja diferente de "S". <BR><BR>Lembre-se também de indicar se o imposto deve ser retido ou não na tag correspondente.
	 *
	 * @var decimal
	 */
	public $aliqIR;
	/**
	 * Valor do IR.<BR><BR>Preenchimento opcional.<BR><BR>Esse campo é calculado automaticamente pelo Omie e não deve ser informado na inclusão/alteração caso a tag [cUtilizarValorImposto] seja diferente de "S".<BR><BR>Caso a tag [cUtilizarValorImposto] seja preenchida com "S", indicará que o valor informado deve ser preservado e que a respectiva alíquota deve ser calculada ao invés do valor do imposto. Nesse caso, o alíquota informada na tag correspondente será desprezada.
	 *
	 * @var decimal
	 */
	public $valorIR;
	/**
	 * Retém IR  (S/N).<BR><BR>Preenchimento opcional. Padrão é "N".<BR><BR>Indica se o imposto deve ser retido ou não.
	 *
	 * @var string
	 */
	public $retIR;
	/**
	 * Alíquota de PIS.<BR><BR>Preenchimento opcional.<BR><BR>Para o cálculo do imposto o preenchimento é obrigatório caso a tag [cUtilizaValorImposto] seja diferente de "S". <BR><BR>Lembre-se também de indicar se o imposto deve ser retido ou não na tag correspondente.
	 *
	 * @var decimal
	 */
	public $aliqPIS;
	/**
	 * Valor do PIS.<BR><BR>Preenchimento opcional.<BR><BR>Esse campo é calculado automaticamente pelo Omie e não deve ser informado na inclusão/alteração caso a tag [cUtilizarValorImposto] seja diferente de "S".<BR><BR>Caso a tag [cUtilizarValorImposto] seja preenchida com "S", indicará que o valor informado deve ser preservado e que a respectiva alíquota deve ser calculada ao invés do valor do imposto. Nesse caso, o alíquota informada na tag correspondente será desprezada.
	 *
	 * @var decimal
	 */
	public $valorPIS;
	/**
	 * Retém PIS  (S/N).<BR><BR>Preenchimento opcional. Padrão é "N".<BR><BR>Indica se o imposto deve ser retido ou não.
	 *
	 * @var string
	 */
	public $retPIS;
	/**
	 * Indica se o imposto foi alterado pelo usuário ou informado via importação de planilha ou API.<BR><BR>Esse campo é preenchido automaticamente pelo Omie e não deve ser informado na inclusão/alteração.
	 *
	 * @var decimal
	 */
	public $aliqCOFINS;
	/**
	 * Alíquota de COFINS.<BR><BR>Preenchimento opcional.<BR><BR>Para o cálculo do imposto o preenchimento é obrigatório caso a tag [cUtilizaValorImposto] seja diferente de "S". <BR><BR>Lembre-se também de indicar se o imposto deve ser retido ou não na tag correspondente.
	 *
	 * @var decimal
	 */
	public $valorCOFINS;
	/**
	 * Retém COFINS  (S/N).<BR><BR>Preenchimento opcional. Padrão é "N".<BR><BR>Indica se o imposto deve ser retido ou não.
	 *
	 * @var string
	 */
	public $retCOFINS;
	/**
	 * Alíquota de CSLL.<BR>Preenchimento opcional.<BR><BR>Para o cálculo do imposto o preenchimento é obrigatório caso a tag [cUtilizaValorImposto] seja diferente de "S". <BR><BR>Lembre-se também de indicar se o imposto deve ser retido ou não na tag correspondente.
	 *
	 * @var decimal
	 */
	public $aliqCSLL;
	/**
	 * Valor de CSLL.<BR><BR>Preenchimento opcional.<BR><BR>Esse campo é calculado automaticamente pelo Omie e não deve ser informado na inclusão/alteração caso a tag [cUtilizarValorImposto] seja diferente de "S".<BR><BR>Caso a tag [cUtilizarValorImposto] seja preenchida com "S", indicará que o valor informado deve ser preservado e que a respectiva alíquota deve ser calculada ao invés do valor do imposto. Nesse caso, o alíquota informada na tag correspondente será desprezada.
	 *
	 * @var decimal
	 */
	public $valorCSLL;
	/**
	 * Retém CSLL  (S/N).<BR><BR>Preenchimento opcional. Padrão é "N".<BR><BR>Indica se o imposto deve ser retido ou não.
	 *
	 * @var string
	 */
	public $retCSLL;
	/**
	 * Alíquota de INSS.<BR><BR>Preenchimento opcional.<BR><BR>Para o cálculo do imposto o preenchimento é obrigatório caso a tag [cUtilizaValorImposto] seja diferente de "S". <BR><BR>Lembre-se também de indicar se o imposto deve ser retido ou não na tag correspondente.
	 *
	 * @var decimal
	 */
	public $aliqINSS;
	/**
	 * Valor de INSS.<BR><BR>Preenchimento opcional.<BR><BR>Esse campo é calculado automaticamente pelo Omie e não deve ser informado na inclusão/alteração caso a tag [cUtilizarValorImposto] seja diferente de "S".<BR><BR>Caso a tag [cUtilizarValorImposto] seja preenchida com "S", indicará que o valor informado deve ser preservado e que a respectiva alíquota deve ser calculada ao invés do valor do imposto. Nesse caso, o alíquota informada na tag correspondente será desprezada.
	 *
	 * @var decimal
	 */
	public $valorINSS;
	/**
	 * Retém INSS  (S/N).<BR><BR>Preenchimento opcional. Padrão é "N".<BR><BR>Indica se o imposto deve ser retido ou não.
	 *
	 * @var string
	 */
	public $retINSS;
	/**
	 * Percentual de Redução da Base de Cálculo do INSS.<BR><BR>Preenchimento opcional.<BR><BR>Para a redução na Base de Cálculo do INSS o preenchimento é obrigatório caso a tag [cUtilizaValorImposto] seja diferente de "S". <BR><BR>Caso a tag [cUtilizaValorImposto] seja preenchida de "S", a alíquota informada nesse campo será desconsidera.<BR>
	 *
	 * @var decimal
	 */
	public $redBaseINSS;
}

/**
 * Lei de Transparência dos Impostos
 *
 * @pw_element decimal $aliqFederal Alíquota da Carga Tributária Aprox. Federal
 * @pw_element decimal $aliqEstadual Alíquota Carga Trib. Aprox. Estadual
 * @pw_element decimal $aliMunicipal Alíquota Carga Trib. Aprox. Municipal
 * @pw_element string $chave Chave do IBPT
 * @pw_element string $fonte Fonte do IBPT
 * @pw_complex itemLeiTranspImp
 */
class itemLeiTranspImp{
	/**
	 * Alíquota da Carga Tributária Aprox. Federal
	 *
	 * @var decimal
	 */
	public $aliqFederal;
	/**
	 * Alíquota Carga Trib. Aprox. Estadual
	 *
	 * @var decimal
	 */
	public $aliqEstadual;
	/**
	 * Alíquota Carga Trib. Aprox. Municipal
	 *
	 * @var decimal
	 */
	public $aliMunicipal;
	/**
	 * Chave do IBPT
	 *
	 * @var string
	 */
	public $chave;
	/**
	 * Fonte do IBPT
	 *
	 * @var string
	 */
	public $fonte;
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