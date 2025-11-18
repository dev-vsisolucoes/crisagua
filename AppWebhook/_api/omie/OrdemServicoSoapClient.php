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
 * @service OrdemServicoSoapClient
 * @author omie
 */
class OrdemServicoSoapClient {
	/**
	 * The WSDL URI
	 *
	 * @var string
	 */
	public static $_WsdlUri='http://app.omie.com.br/api/v1/servicos/os/?WSDL';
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
	 * Operação para incluir uma Ordem de Serviço
	 *
	 * @param osCadastro $osCadastro Cadastro de Ordem de Serviço
	 * @return osStatus Retorno do cadastro da Ordem de Serviço
	 */
	public function IncluirOS($osCadastro){
		return self::_Call('IncluirOS',Array(
			$osCadastro
		));
	}

	/**
	 * Consulta
	 *
	 * @param osChave $osChave Chave de Pesquisa da Ordem de Serviço
	 * @return osCadastro Cadastro de Ordem de Serviço
	 */
	public function ConsultarOS($osChave){
		return self::_Call('ConsultarOS',Array(
			$osChave
		));
	}

	/**
	 * Lista as Ordens de Serviços.
	 *
	 * @param osListarRequest $osListarRequest Solicitação de Listagem de Ordens de Serviço
	 * @return osListarResponse Resposta da listagem de Ordens de Serviço
	 */
	public function ListarOS($osListarRequest){
		return self::_Call('ListarOS',Array(
			$osListarRequest
		));
	}

	/**
	 * Retorna o Status da Ordem de Serviço
	 *
	 * @param osStatusRequest $osStatusRequest Solicitação de Status da Ordem de Serviço
	 * @return osStatusResponse Resposta da solicitação do Status da Ordem de Serviço
	 */
	public function StatusOS($osStatusRequest){
		return self::_Call('StatusOS',Array(
			$osStatusRequest
		));
	}

	/**
	 * Troca a Etapa da Ordem de Serviço.
	 *
	 * @param osTrocarEtapaRequest $osTrocarEtapaRequest Solicitação de troca de etapa da Ordem de Serviço.
	 * @return osTrocarEtapaResponse Resposta da solicitação de troca de etapa da Ordem de Serviço.
	 */
	public function TrocarEtapaOS($osTrocarEtapaRequest){
		return self::_Call('TrocarEtapaOS',Array(
			$osTrocarEtapaRequest
		));
	}
}

/**
 * Cabeçalho da Ordem de Serviço
 *
 * @pw_element string $cCodIntOS Código de Integração da OS
 * @pw_element integer $nCodOS Código da Ordem de Serviço
 * @pw_element string $cNumOS Número da Ordem de Serviço<BR>(Conforme visualizada em tela pelo cliente)<BR>
 * @pw_element string $cCodIntCli Código de Integração do Cliente
 * @pw_element integer $nCodCli Código do Cliente
 * @pw_element string $dDtPrevisao Data de Previsão
 * @pw_element string $cEtapa Código da etapa do processo, sendo:<BR><BR>10 - Primeira coluna<BR>20 - Segunda coluna<BR>30 - Terceira coluna<BR>40 - Quarta coluna<BR>50 - Faturar
 * @pw_element integer $nCodVend Código do Vendedor
 * @pw_element integer $nQtdeParc Quantidade de Parcelas&nbsp;
 * @pw_element string $cCodParc Código do parcelamento
 * @pw_complex Cabecalho
 */
class Cabecalho{
	/**
	 * Código de Integração da OS
	 *
	 * @var string
	 */
	public $cCodIntOS;
	/**
	 * Código da Ordem de Serviço
	 *
	 * @var integer
	 */
	public $nCodOS;
	/**
	 * Número da Ordem de Serviço<BR>(Conforme visualizada em tela pelo cliente)<BR>
	 *
	 * @var string
	 */
	public $cNumOS;
	/**
	 * Código de Integração do Cliente
	 *
	 * @var string
	 */
	public $cCodIntCli;
	/**
	 * Código do Cliente
	 *
	 * @var integer
	 */
	public $nCodCli;
	/**
	 * Data de Previsão
	 *
	 * @var string
	 */
	public $dDtPrevisao;
	/**
	 * Código da etapa do processo, sendo:<BR><BR>10 - Primeira coluna<BR>20 - Segunda coluna<BR>30 - Terceira coluna<BR>40 - Quarta coluna<BR>50 - Faturar
	 *
	 * @var string
	 */
	public $cEtapa;
	/**
	 * Código do Vendedor
	 *
	 * @var integer
	 */
	public $nCodVend;
	/**
	 * Quantidade de Parcelas&nbsp;
	 *
	 * @var integer
	 */
	public $nQtdeParc;
	/**
	 * Código do parcelamento
	 *
	 * @var string
	 */
	public $cCodParc;
}

/**
 * Lista de distribuição por departamentos
 *
 * @pw_element string $cCodDepto ID do Departamento.<BR>Preenchimento Obrigatório.<BR><BR>Informação localizada na Aba "Departamentos" do Pedido de Venda.<BR><BR>Utilize a tag 'codigo' do método 'ListarDepatartamentos' da API<BR>http://app.omie.com.br/api/v1/geral/departamentos/<BR>para obter essa informação.
 * @pw_element decimal $nPerc Percentual de Rateio.<BR>Preenchimento Obrigatório.<BR><BR>Informação localizada na Aba "Departamentos" do Pedido de Venda.<BR>
 * @pw_element decimal $nValor Valor do Rateio.<BR>Preenchimento Obrigatório.<BR><BR>Informação localizada na Aba "Departamentos" do Pedido de Venda.<BR>
 * @pw_element string $nValorFixo Indica que o valor foi fixado na distribuição do rateio.<BR>Preenchimento Obrigatório.<BR><BR>Informar "S" ou "N".<BR><BR>Informação localizada na Aba "Departamentos" do Pedido de Venda.<BR>
 * @pw_complex Departamentos
 */
class Departamentos{
	/**
	 * ID do Departamento.<BR>Preenchimento Obrigatório.<BR><BR>Informação localizada na Aba "Departamentos" do Pedido de Venda.<BR><BR>Utilize a tag 'codigo' do método 'ListarDepatartamentos' da API<BR>http://app.omie.com.br/api/v1/geral/departamentos/<BR>para obter essa informação.
	 *
	 * @var string
	 */
	public $cCodDepto;
	/**
	 * Percentual de Rateio.<BR>Preenchimento Obrigatório.<BR><BR>Informação localizada na Aba "Departamentos" do Pedido de Venda.<BR>
	 *
	 * @var decimal
	 */
	public $nPerc;
	/**
	 * Valor do Rateio.<BR>Preenchimento Obrigatório.<BR><BR>Informação localizada na Aba "Departamentos" do Pedido de Venda.<BR>
	 *
	 * @var decimal
	 */
	public $nValor;
	/**
	 * Indica que o valor foi fixado na distribuição do rateio.<BR>Preenchimento Obrigatório.<BR><BR>Informar "S" ou "N".<BR><BR>Informação localizada na Aba "Departamentos" do Pedido de Venda.<BR>
	 *
	 * @var string
	 */
	public $nValorFixo;
}


/**
 * Informações do E-Mail
 *
 * @pw_element string $cEnvRecibo Enviar um recibo de prestação de serviços (ao invés da NFS-e)
 * @pw_element string $cEnvLink Enviar ao Cliente e-mail com o link do site da prefeitura para consultar  a NFSe emitida.
 * @pw_element string $cEnvBoleto Enviar ao Cliente e-mail com os Boletos de Cobrança gerados pelo faturamento.
 * @pw_element string $cEnviarPara Utilizar os seguintes endereços de e-mail
 * @pw_complex Email
 */
class Email{
	/**
	 * Enviar um recibo de prestação de serviços (ao invés da NFS-e)
	 *
	 * @var string
	 */
	public $cEnvRecibo;
	/**
	 * Enviar ao Cliente e-mail com o link do site da prefeitura para consultar  a NFSe emitida.
	 *
	 * @var string
	 */
	public $cEnvLink;
	/**
	 * Enviar ao Cliente e-mail com os Boletos de Cobrança gerados pelo faturamento.
	 *
	 * @var string
	 */
	public $cEnvBoleto;
	/**
	 * Utilizar os seguintes endereços de e-mail
	 *
	 * @var string
	 */
	public $cEnviarPara;
}

/**
 * Lista de códigos de Ordem de Serviço.
 *
 * @pw_element integer $nCodOS Código da Ordem de Serviço
 * @pw_complex filtrar_por_codigo
 */
class filtrar_por_codigo{
	/**
	 * Código da Ordem de Serviço
	 *
	 * @var integer
	 */
	public $nCodOS;
}


/**
 * Impostos do Item
 *
 * @pw_element string $cFixarISS Considerar a alíquota de ISS informada (S/N)?
 * @pw_element decimal $nAliqISS Alíquota de ISS
 * @pw_element decimal $nBaseISS Base de ISS
 * @pw_element decimal $nTotDeducao Valor Total de Deduções do Item.
 * @pw_element decimal $nValorISS Valor do ISS<BR><BR>(Calculado automaticamente, não tem efeito se informado na inclusão/alteração).
 * @pw_element string $cFixarIRRF Considerar a alíquota de IRRF informada (S/N)?
 * @pw_element decimal $nAliqIRRF Alíquota de IRRF
 * @pw_element decimal $nValorIRRF Valor do IRRF<BR><BR>(Calculado automaticamente, não tem efeito se informado na inclusão/alteração).
 * @pw_element string $cRetemIRRF Retém IRRF  (S/N)
 * @pw_element string $cFixarPIS Considerar a alíquota de PIS informado (S/N)?
 * @pw_element decimal $nAliqPIS Alíquota de PIS
 * @pw_element decimal $nValorPIS Valor do PIS<BR><BR>(Calculado automaticamente, não tem efeito se informado na inclusão/alteração).
 * @pw_element string $cRetemPIS Retém PIS  (S/N)
 * @pw_element string $cFixarCOFINS Considerar a alíquota de COFINS Confirmada (S/N)?
 * @pw_element decimal $nAliqCOFINS Alíquota de COFINS
 * @pw_element decimal $nValorCOFINS Valor do COFINS<BR><BR>(Calculado automaticamente, não tem efeito se informado na inclusão/alteração).
 * @pw_element string $cRetemCOFINS Retém COFINS  (S/N)
 * @pw_element string $cFixarCSLL Considerar a alíquota de CSLL Confirmada (S/N)?
 * @pw_element decimal $nAliqCSLL Alíquota de CSLL
 * @pw_element decimal $nValorCSLL Valor de CSLL<BR><BR>(Calculado automaticamente, não tem efeito se informado na inclusão/alteração).
 * @pw_element string $cRetemCSLL Retém CSLL  (S/N)
 * @pw_element string $cFixarINSS Considerar a alíquota de INSS Confirmada (S/N)?
 * @pw_element decimal $nAliqINSS Alíquota de INSS
 * @pw_element decimal $nValorINSS Valor de INSS<BR><BR>(Calculado automaticamente, não tem efeito se informado na inclusão/alteração).
 * @pw_element string $cRetemINSS Retém INSS  (S/N)
 * @pw_element decimal $nAliqRedBaseINSS Percentual de Redução da Base de Cálculo do INSS
 * @pw_complex impostos
 */
class impostos{
	/**
	 * Considerar a alíquota de ISS informada (S/N)?
	 *
	 * @var string
	 */
	public $cFixarISS;
	/**
	 * Alíquota de ISS
	 *
	 * @var decimal
	 */
	public $nAliqISS;
	/**
	 * Base de ISS
	 *
	 * @var decimal
	 */
	public $nBaseISS;
	/**
	 * Valor Total de Deduções do Item.
	 *
	 * @var decimal
	 */
	public $nTotDeducao;
	/**
	 * Valor do ISS<BR><BR>(Calculado automaticamente, não tem efeito se informado na inclusão/alteração).
	 *
	 * @var decimal
	 */
	public $nValorISS;
	/**
	 * Considerar a alíquota de IRRF informada (S/N)?
	 *
	 * @var string
	 */
	public $cFixarIRRF;
	/**
	 * Alíquota de IRRF
	 *
	 * @var decimal
	 */
	public $nAliqIRRF;
	/**
	 * Valor do IRRF<BR><BR>(Calculado automaticamente, não tem efeito se informado na inclusão/alteração).
	 *
	 * @var decimal
	 */
	public $nValorIRRF;
	/**
	 * Retém IRRF  (S/N)
	 *
	 * @var string
	 */
	public $cRetemIRRF;
	/**
	 * Considerar a alíquota de PIS informado (S/N)?
	 *
	 * @var string
	 */
	public $cFixarPIS;
	/**
	 * Alíquota de PIS
	 *
	 * @var decimal
	 */
	public $nAliqPIS;
	/**
	 * Valor do PIS<BR><BR>(Calculado automaticamente, não tem efeito se informado na inclusão/alteração).
	 *
	 * @var decimal
	 */
	public $nValorPIS;
	/**
	 * Retém PIS  (S/N)
	 *
	 * @var string
	 */
	public $cRetemPIS;
	/**
	 * Considerar a alíquota de COFINS Confirmada (S/N)?
	 *
	 * @var string
	 */
	public $cFixarCOFINS;
	/**
	 * Alíquota de COFINS
	 *
	 * @var decimal
	 */
	public $nAliqCOFINS;
	/**
	 * Valor do COFINS<BR><BR>(Calculado automaticamente, não tem efeito se informado na inclusão/alteração).
	 *
	 * @var decimal
	 */
	public $nValorCOFINS;
	/**
	 * Retém COFINS  (S/N)
	 *
	 * @var string
	 */
	public $cRetemCOFINS;
	/**
	 * Considerar a alíquota de CSLL Confirmada (S/N)?
	 *
	 * @var string
	 */
	public $cFixarCSLL;
	/**
	 * Alíquota de CSLL
	 *
	 * @var decimal
	 */
	public $nAliqCSLL;
	/**
	 * Valor de CSLL<BR><BR>(Calculado automaticamente, não tem efeito se informado na inclusão/alteração).
	 *
	 * @var decimal
	 */
	public $nValorCSLL;
	/**
	 * Retém CSLL  (S/N)
	 *
	 * @var string
	 */
	public $cRetemCSLL;
	/**
	 * Considerar a alíquota de INSS Confirmada (S/N)?
	 *
	 * @var string
	 */
	public $cFixarINSS;
	/**
	 * Alíquota de INSS
	 *
	 * @var decimal
	 */
	public $nAliqINSS;
	/**
	 * Valor de INSS<BR><BR>(Calculado automaticamente, não tem efeito se informado na inclusão/alteração).
	 *
	 * @var decimal
	 */
	public $nValorINSS;
	/**
	 * Retém INSS  (S/N)
	 *
	 * @var string
	 */
	public $cRetemINSS;
	/**
	 * Percentual de Redução da Base de Cálculo do INSS
	 *
	 * @var decimal
	 */
	public $nAliqRedBaseINSS;
}

/**
 * Informações adicionais da OS
 *
 * @pw_element string $cCodCateg Categoria
 * @pw_element integer $nCodCC Código da Conta Corrente
 * @pw_element string $cNumPedido Número do Pedido do Cliente
 * @pw_element string $cNumContrato Número do Contrato de Venda
 * @pw_element string $cContato Contato
 * @pw_element string $cDadosAdicNF Dados Adicionais da Nota Fiscal
 * @pw_element string $cCodObra Código da Obra&nbsp;
 * @pw_element string $cCodART Código ART
 * @pw_element integer $nCodProj Código do Projeto
 * @pw_element string $cCidPrestServ Cidade da Prestação do Serviço
 * @pw_element string $dDataRps Data da RPS
 * @pw_element string $cNumRecibo Número do Recibo gerado.<BR>(Gerado automaticamente. Se informado na inclusão será ignorado).
 * @pw_complex InformacoesAdicionais
 */
class InformacoesAdicionais{
	/**
	 * Categoria
	 *
	 * @var string
	 */
	public $cCodCateg;
	/**
	 * Código da Conta Corrente
	 *
	 * @var integer
	 */
	public $nCodCC;
	/**
	 * Número do Pedido do Cliente
	 *
	 * @var string
	 */
	public $cNumPedido;
	/**
	 * Número do Contrato de Venda
	 *
	 * @var string
	 */
	public $cNumContrato;
	/**
	 * Contato
	 *
	 * @var string
	 */
	public $cContato;
	/**
	 * Dados Adicionais da Nota Fiscal
	 *
	 * @var string
	 */
	public $cDadosAdicNF;
	/**
	 * Código da Obra&nbsp;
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
	 * Código do Projeto
	 *
	 * @var integer
	 */
	public $nCodProj;
	/**
	 * Cidade da Prestação do Serviço
	 *
	 * @var string
	 */
	public $cCidPrestServ;
	/**
	 * Data da RPS
	 *
	 * @var string
	 */
	public $dDataRps;
	/**
	 * Número do Recibo gerado.<BR>(Gerado automaticamente. Se informado na inclusão será ignorado).
	 *
	 * @var string
	 */
	public $cNumRecibo;
}

/**
 * Lista de RPS geradas para a Ordem de Serviço
 *
 * @pw_element integer $nLote Número do Lote de Envio da RPS
 * @pw_element string $cStatusLote Código do status do lote enviado para a prefeitura.<BR><BR>Pode ser:<BR><BR>001 - Aguardando envio para a prefeitura.<BR>002 - Enviado para a prefeitura, aguardando processamento.<BR>003 - Processado com erro.<BR>004 - Processado com sucesso.<BR>005 - Cancelado com sucesso.
 * @pw_element string $cProtocolo Número do protocolo do envio do lote.
 * @pw_element string $nRps Número do Recibo Provisório de Serviços (RPS).
 * @pw_element string $cStatusRps Código do status da RPS.<BR><BR>Pode ser:<BR><BR>001 - Aguardando envio para a prefeitura.<BR>002 - Enviado para a prefeitura, aguardando processamento.<BR>003 - Processado com erro.<BR>004 - Processado com sucesso.<BR>005 - Cancelado com sucesso.
 * @pw_element string $nNfse Número da NFS-e gerada.
 * @pw_element string $cCodVerif Código de Verificação da NFS-e gerada.
 * @pw_element string $cCNPJ CNPJ do Prestador
 * @pw_element integer $cInscrMunicipal Inscrição Municipal do Prestador
 * @pw_element mensagensArray $mensagens Mensagens de comunicação com a Prefeitura
 * @pw_element string $xml_distr XML de distribuição da NF-e
 * @pw_element string $danfe Link para o DANFE da NF-e gerada.
 * @pw_complex ListaRpsNfse
 */
class ListaRpsNfse{
	/**
	 * Número do Lote de Envio da RPS
	 *
	 * @var integer
	 */
	public $nLote;
	/**
	 * Código do status do lote enviado para a prefeitura.<BR><BR>Pode ser:<BR><BR>001 - Aguardando envio para a prefeitura.<BR>002 - Enviado para a prefeitura, aguardando processamento.<BR>003 - Processado com erro.<BR>004 - Processado com sucesso.<BR>005 - Cancelado com sucesso.
	 *
	 * @var string
	 */
	public $cStatusLote;
	/**
	 * Número do protocolo do envio do lote.
	 *
	 * @var string
	 */
	public $cProtocolo;
	/**
	 * Número do Recibo Provisório de Serviços (RPS).
	 *
	 * @var string
	 */
	public $nRps;
	/**
	 * Código do status da RPS.<BR><BR>Pode ser:<BR><BR>001 - Aguardando envio para a prefeitura.<BR>002 - Enviado para a prefeitura, aguardando processamento.<BR>003 - Processado com erro.<BR>004 - Processado com sucesso.<BR>005 - Cancelado com sucesso.
	 *
	 * @var string
	 */
	public $cStatusRps;
	/**
	 * Número da NFS-e gerada.
	 *
	 * @var string
	 */
	public $nNfse;
	/**
	 * Código de Verificação da NFS-e gerada.
	 *
	 * @var string
	 */
	public $cCodVerif;
	/**
	 * CNPJ do Prestador
	 *
	 * @var string
	 */
	public $cCNPJ;
	/**
	 * Inscrição Municipal do Prestador
	 *
	 * @var integer
	 */
	public $cInscrMunicipal;
	/**
	 * Mensagens de comunicação com a Prefeitura
	 *
	 * @var mensagensArray
	 */
	public $mensagens;
	/**
	 * XML de distribuição da NF-e
	 *
	 * @var string
	 */
	public $xml_distr;
	/**
	 * Link para o DANFE da NF-e gerada.
	 *
	 * @var string
	 */
	public $danfe;
}


/**
 * Mensagens de comunicação com a Prefeitura
 *
 * @pw_element string $cCodigo Código da mensagem de Erro/Aviso
 * @pw_element string $cDescricao Descrição da mensagem de erro/aviso.
 * @pw_element string $cCorrecao Correção da descrição de mensagem de erro/aviso.
 * @pw_complex mensagens
 */
class mensagens{
	/**
	 * Código da mensagem de Erro/Aviso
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
 * Observações da Ordem de Serviço
 *
 * @pw_element string $cObsOS Observações da Ordem de Serviço. (Essas informação não serão exibidas na Nota Fiscal).
 * @pw_complex Observacoes
 */
class Observacoes{
	/**
	 * Observações da Ordem de Serviço. (Essas informação não serão exibidas na Nota Fiscal).
	 *
	 * @var string
	 */
	public $cObsOS;
}

/**
 * Cadastro de Ordem de Serviço
 *
 * @pw_element Cabecalho $Cabecalho Cabeçalho da Ordem de Serviço
 * @pw_element InformacoesAdicionais $InformacoesAdicionais Informações adicionais da OS&nbsp;
 * @pw_element Email $Email Informações do E-Mail
 * @pw_element DepartamentosArray $Departamentos Lista de distribuição por departamentos
 * @pw_element ServicosPrestadosArray $ServicosPrestados Lista de Serviços Prestados
 * @pw_element ParcelasArray $Parcelas Permite que o parcelamento seja realizado de forma manual.
 * @pw_element Observacoes $Observacoes Observações da Ordem de Serviço
 * @pw_complex osCadastro
 */
class osCadastro{
	/**
	 * Cabeçalho da Ordem de Serviço
	 *
	 * @var Cabecalho
	 */
	public $Cabecalho;
	/**
	 * Informações adicionais da OS&nbsp;
	 *
	 * @var InformacoesAdicionais
	 */
	public $InformacoesAdicionais;
	/**
	 * Informações do E-Mail
	 *
	 * @var Email
	 */
	public $Email;
	/**
	 * Lista de distribuição por departamentos
	 *
	 * @var DepartamentosArray
	 */
	public $Departamentos;
	/**
	 * Lista de Serviços Prestados
	 *
	 * @var ServicosPrestadosArray
	 */
	public $ServicosPrestados;
	/**
	 * Permite que o parcelamento seja realizado de forma manual.
	 *
	 * @var ParcelasArray
	 */
	public $Parcelas;
	/**
	 * Observações da Ordem de Serviço
	 *
	 * @var Observacoes
	 */
	public $Observacoes;
}


/**
 * Lista de Serviços Prestados
 *
 * @pw_element integer $nCodServico Código Interno do Serviço conforme cadastrado na tabela de serviços.<BR><BR>O preenchimento desse campo é opcional.<BR><BR>Caso preenchido, irá assumir as informações do cadastro de serviço.<BR><BR>Se não for preenchido, assumirá os valores informados na API.<BR><BR>
 * @pw_element string $cCodIntServico Código de Integração do Serviço conforme cadastrado na tabela de serviços.<BR><BR>O preenchimento desse campo é opcional.<BR><BR>Caso preenchido, irá assumir as informações do cadastro de serviço.<BR><BR>Se não for preenchido, assumirá os valores informados na API.
 * @pw_element string $cTribServ Tipo de Tributação dos Serviços
 * @pw_element string $cCodServMun Código do Serviço Municipal
 * @pw_element string $cCodServLC116 Código do Serviço LC 116
 * @pw_element decimal $nQtde Quantidade
 * @pw_element decimal $nValUnit Valor Unitário
 * @pw_element string $cTpDesconto Tipo de Desconto.<BR><BR>Pode ser:<BR>P - Percentual<BR>V - Valor
 * @pw_element decimal $nValorDesconto Valor do Desconto.
 * @pw_element decimal $nAliqDesconto Aliquota do Desconto.
 * @pw_element decimal $nValorOutrasRetencoes Valor de Outras Retenções.<BR><BR>(Disponível apenas para cidades que oferecem esse recurso.)
 * @pw_element decimal $nValorAcrescimos Valor de Acréscimos e taxas.<BR><BR>(Disponível apenas para cidades que oferecem esse recurso.)
 * @pw_element string $cDescServ Descrição dos Serviços
 * @pw_element string $cRetemISS Retem ISS (S/N)
 * @pw_element string $cDadosAdicItem Dados adicionais do Item
 * @pw_element string $cNbs NBS - Nomenclatura Brasileira de Serviços
 * @pw_element impostos $impostos Impostos do Item&nbsp;
 * @pw_element string $cNaoGerarFinanceiro Não gerar conta a receber para este item.<BR><BR>Informar "S" ou "N".<BR>(Informe 'S' para ativar essa opção).<BR>
 * @pw_complex ServicosPrestados
 */
class ServicosPrestados{
	/**
	 * Código Interno do Serviço conforme cadastrado na tabela de serviços.<BR><BR>O preenchimento desse campo é opcional.<BR><BR>Caso preenchido, irá assumir as informações do cadastro de serviço.<BR><BR>Se não for preenchido, assumirá os valores informados na API.<BR><BR>
	 *
	 * @var integer
	 */
	public $nCodServico;
	/**
	 * Código de Integração do Serviço conforme cadastrado na tabela de serviços.<BR><BR>O preenchimento desse campo é opcional.<BR><BR>Caso preenchido, irá assumir as informações do cadastro de serviço.<BR><BR>Se não for preenchido, assumirá os valores informados na API.
	 *
	 * @var string
	 */
	public $cCodIntServico;
	/**
	 * Tipo de Tributação dos Serviços
	 *
	 * @var string
	 */
	public $cTribServ;
	/**
	 * Código do Serviço Municipal
	 *
	 * @var string
	 */
	public $cCodServMun;
	/**
	 * Código do Serviço LC 116
	 *
	 * @var string
	 */
	public $cCodServLC116;
	/**
	 * Quantidade
	 *
	 * @var decimal
	 */
	public $nQtde;
	/**
	 * Valor Unitário
	 *
	 * @var decimal
	 */
	public $nValUnit;
	/**
	 * Tipo de Desconto.<BR><BR>Pode ser:<BR>P - Percentual<BR>V - Valor
	 *
	 * @var string
	 */
	public $cTpDesconto;
	/**
	 * Valor do Desconto.
	 *
	 * @var decimal
	 */
	public $nValorDesconto;
	/**
	 * Aliquota do Desconto.
	 *
	 * @var decimal
	 */
	public $nAliqDesconto;
	/**
	 * Valor de Outras Retenções.<BR><BR>(Disponível apenas para cidades que oferecem esse recurso.)
	 *
	 * @var decimal
	 */
	public $nValorOutrasRetencoes;
	/**
	 * Valor de Acréscimos e taxas.<BR><BR>(Disponível apenas para cidades que oferecem esse recurso.)
	 *
	 * @var decimal
	 */
	public $nValorAcrescimos;
	/**
	 * Descrição dos Serviços
	 *
	 * @var string
	 */
	public $cDescServ;
	/**
	 * Retem ISS (S/N)
	 *
	 * @var string
	 */
	public $cRetemISS;
	/**
	 * Dados adicionais do Item
	 *
	 * @var string
	 */
	public $cDadosAdicItem;
	/**
	 * NBS - Nomenclatura Brasileira de Serviços
	 *
	 * @var string
	 */
	public $cNbs;
	/**
	 * Impostos do Item&nbsp;
	 *
	 * @var impostos
	 */
	public $impostos;
	/**
	 * Não gerar conta a receber para este item.<BR><BR>Informar "S" ou "N".<BR>(Informe 'S' para ativar essa opção).<BR>
	 *
	 * @var string
	 */
	public $cNaoGerarFinanceiro;
}


/**
 * Permite que o parcelamento seja realizado de forma manual.
 *
 * @pw_element integer $nParcela Número da Parcela. <BR>Ex.: <BR>1 para indicar a parcela 1, <BR>2 para indicar a parcela 2.
 * @pw_element string $dDtVenc Data de Vencimento da parcela.<BR>Ex:<BR>01/02/2016
 * @pw_element decimal $nValor Valor da Parcela.<BR>Ex:<BR>100.23
 * @pw_element decimal $nPercentual Percentual do valor da parcela.<BR>Se não informado, o percentual será distribuido automaticamente.<BR>Ex:<BR>100.00
 * @pw_element integer $nDias Número de dias até o vencimento.<BR>O preenchimento deste campo não é obrigatório.<BR>Ex:<BR>28 para vencimento para 28 dias.
 * @pw_complex Parcelas
 */
class Parcelas{
	/**
	 * Número da Parcela. <BR>Ex.: <BR>1 para indicar a parcela 1, <BR>2 para indicar a parcela 2.
	 *
	 * @var integer
	 */
	public $nParcela;
	/**
	 * Data de Vencimento da parcela.<BR>Ex:<BR>01/02/2016
	 *
	 * @var string
	 */
	public $dDtVenc;
	/**
	 * Valor da Parcela.<BR>Ex:<BR>100.23
	 *
	 * @var decimal
	 */
	public $nValor;
	/**
	 * Percentual do valor da parcela.<BR>Se não informado, o percentual será distribuido automaticamente.<BR>Ex:<BR>100.00
	 *
	 * @var decimal
	 */
	public $nPercentual;
	/**
	 * Número de dias até o vencimento.<BR>O preenchimento deste campo não é obrigatório.<BR>Ex:<BR>28 para vencimento para 28 dias.
	 *
	 * @var integer
	 */
	public $nDias;
}


/**
 * Chave de Pesquisa da Ordem de Serviço
 *
 * @pw_element string $cCodIntOS Código de Integração da OS
 * @pw_element integer $nCodOS Código da Ordem de Serviço
 * @pw_element string $cNumOS Número da Ordem de Serviço<BR>(Conforme visualizada em tela pelo cliente)<BR>
 * @pw_complex osChave
 */
class osChave{
	/**
	 * Código de Integração da OS
	 *
	 * @var string
	 */
	public $cCodIntOS;
	/**
	 * Código da Ordem de Serviço
	 *
	 * @var integer
	 */
	public $nCodOS;
	/**
	 * Número da Ordem de Serviço<BR>(Conforme visualizada em tela pelo cliente)<BR>
	 *
	 * @var string
	 */
	public $cNumOS;
}

/**
 * Solicitação de Listagem de Ordens de Serviço
 *
 * @pw_element integer $pagina Número da página que será listada.
 * @pw_element integer $registros_por_pagina Número de registros por página.
 * @pw_element string $apenas_importado_api Exibir apenas os registros gerados pela API.
 * @pw_element string $ordenar_por Ordem de exibição dos dados. <BR>O padrão é 'CODIGO'
 * @pw_element string $ordem_decrescente Ordem Crescente ou Decrescente.
 * @pw_element string $filtrar_por_data_de Filtra os registros até a data especificada.
 * @pw_element string $filtrar_por_data_ate Filtra os registros até a data especificada.
 * @pw_element string $filtrar_apenas_inclusao Filtra os registros exibindos apenas os incluídos.
 * @pw_element string $filtrar_apenas_alteracao Filtra os registros exibindos apenas os alterados.
 * @pw_element filtrar_por_codigoArray $filtrar_por_codigo Lista de códigos de Ordem de Serviço.
 * @pw_element string $filtrar_por_status Status da OS:<BR><BR>F-Faturada<BR>N-Não faturada<BR>C-Cancelada<BR>
 * @pw_element string $filtrar_por_etapa Etapa da Ordem de Serviço.
 * @pw_element string $ordem_descrescente Ordem Crescente ou Decrescente.
 * @pw_complex osListarRequest
 */
class osListarRequest{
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
	 * Ordem Crescente ou Decrescente.
	 *
	 * @var string
	 */
	public $ordem_decrescente;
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
	 * Lista de códigos de Ordem de Serviço.
	 *
	 * @var filtrar_por_codigoArray
	 */
	public $filtrar_por_codigo;
	/**
	 * Status da OS:<BR><BR>F-Faturada<BR>N-Não faturada<BR>C-Cancelada<BR>
	 *
	 * @var string
	 */
	public $filtrar_por_status;
	/**
	 * Etapa da Ordem de Serviço.
	 *
	 * @var string
	 */
	public $filtrar_por_etapa;
	/**
	 * Ordem Crescente ou Decrescente.
	 *
	 * @var string
	 */
	public $ordem_descrescente;
}

/**
 * Resposta da listagem de Ordens de Serviço
 *
 * @pw_element integer $pagina Número da página que será listada.
 * @pw_element integer $total_de_paginas Total de páginas encontradas.
 * @pw_element integer $registros Número de registros por página.
 * @pw_element integer $total_de_registros Total de registros encontrados.
 * @pw_element osCadastroArray $osCadastro Cadastro de Ordem de Serviço
 * @pw_complex osListarResponse
 */
class osListarResponse{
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
	 * Cadastro de Ordem de Serviço
	 *
	 * @var osCadastroArray
	 */
	public $osCadastro;
}

/**
 * Retorno do cadastro da Ordem de Serviço
 *
 * @pw_element string $cCodIntOS Código de Integração da OS
 * @pw_element integer $nCodOS Código da Ordem de Serviço
 * @pw_element string $cCodStatus Código do Status do Pedido de Venda.
 * @pw_element string $cDescStatus Descrição do status&nbsp;&nbsp;
 * @pw_complex osStatus
 */
class osStatus{
	/**
	 * Código de Integração da OS
	 *
	 * @var string
	 */
	public $cCodIntOS;
	/**
	 * Código da Ordem de Serviço
	 *
	 * @var integer
	 */
	public $nCodOS;
	/**
	 * Código do Status do Pedido de Venda.
	 *
	 * @var string
	 */
	public $cCodStatus;
	/**
	 * Descrição do status&nbsp;&nbsp;
	 *
	 * @var string
	 */
	public $cDescStatus;
}

/**
 * Solicitação de Status da Ordem de Serviço
 *
 * @pw_element string $cCodIntOS Código de Integração da OS
 * @pw_element integer $nCodOS Código da Ordem de Serviço
 * @pw_complex osStatusRequest
 */
class osStatusRequest{
	/**
	 * Código de Integração da OS
	 *
	 * @var string
	 */
	public $cCodIntOS;
	/**
	 * Código da Ordem de Serviço
	 *
	 * @var integer
	 */
	public $nCodOS;
}

/**
 * Resposta da solicitação do Status da Ordem de Serviço
 *
 * @pw_element string $cCodIntOS Código de Integração da OS
 * @pw_element integer $nCodOS Código da Ordem de Serviço
 * @pw_element string $cNumOS Número da Ordem de Serviço<BR>(Conforme visualizada em tela pelo cliente)<BR>
 * @pw_element string $cNumContrato Número do Contrato de Venda
 * @pw_element string $cNumRecibo Número do Recibo gerado.<BR>(Gerado automaticamente. Se informado na inclusão será ignorado).
 * @pw_element string $cNumPedido Número do Pedido do Cliente
 * @pw_element string $cEtapa Código da etapa do processo, sendo:<BR><BR>10 - Primeira coluna<BR>20 - Segunda coluna<BR>30 - Terceira coluna<BR>40 - Quarta coluna<BR>50 - Faturar
 * @pw_element string $cCancelada "S" para Ordem de Serviço cancelada.
 * @pw_element string $cFaturada "S" para Ordem de Serviço faturada com sucesso.
 * @pw_element string $cAmbiente Ambiente de emissão da NFS-e.<BR><BR>Pode ser:<BR><BR>H - Homologação<BR>P - Produção
 * @pw_element string $dDtInc Data de Inclusão da Ordem de Serviço
 * @pw_element string $cHrInc Hora de inclusão da Ordem de Serviço
 * @pw_element string $dDtAlt Data de Alteração da Ordem de Serviço
 * @pw_element string $cHrAlt Hora de Alteração da Ordem de Serviço
 * @pw_element string $dDtFat Data de Faturamento
 * @pw_element string $cHrFat Hora do Faturamento
 * @pw_element decimal $nValorTot Valor da Ordem de Serviço
 * @pw_element ListaRpsNfseArray $ListaRpsNfse Lista de RPS geradas para a Ordem de Serviço
 * @pw_complex osStatusResponse
 */
class osStatusResponse{
	/**
	 * Código de Integração da OS
	 *
	 * @var string
	 */
	public $cCodIntOS;
	/**
	 * Código da Ordem de Serviço
	 *
	 * @var integer
	 */
	public $nCodOS;
	/**
	 * Número da Ordem de Serviço<BR>(Conforme visualizada em tela pelo cliente)<BR>
	 *
	 * @var string
	 */
	public $cNumOS;
	/**
	 * Número do Contrato de Venda
	 *
	 * @var string
	 */
	public $cNumContrato;
	/**
	 * Número do Recibo gerado.<BR>(Gerado automaticamente. Se informado na inclusão será ignorado).
	 *
	 * @var string
	 */
	public $cNumRecibo;
	/**
	 * Número do Pedido do Cliente
	 *
	 * @var string
	 */
	public $cNumPedido;
	/**
	 * Código da etapa do processo, sendo:<BR><BR>10 - Primeira coluna<BR>20 - Segunda coluna<BR>30 - Terceira coluna<BR>40 - Quarta coluna<BR>50 - Faturar
	 *
	 * @var string
	 */
	public $cEtapa;
	/**
	 * "S" para Ordem de Serviço cancelada.
	 *
	 * @var string
	 */
	public $cCancelada;
	/**
	 * "S" para Ordem de Serviço faturada com sucesso.
	 *
	 * @var string
	 */
	public $cFaturada;
	/**
	 * Ambiente de emissão da NFS-e.<BR><BR>Pode ser:<BR><BR>H - Homologação<BR>P - Produção
	 *
	 * @var string
	 */
	public $cAmbiente;
	/**
	 * Data de Inclusão da Ordem de Serviço
	 *
	 * @var string
	 */
	public $dDtInc;
	/**
	 * Hora de inclusão da Ordem de Serviço
	 *
	 * @var string
	 */
	public $cHrInc;
	/**
	 * Data de Alteração da Ordem de Serviço
	 *
	 * @var string
	 */
	public $dDtAlt;
	/**
	 * Hora de Alteração da Ordem de Serviço
	 *
	 * @var string
	 */
	public $cHrAlt;
	/**
	 * Data de Faturamento
	 *
	 * @var string
	 */
	public $dDtFat;
	/**
	 * Hora do Faturamento
	 *
	 * @var string
	 */
	public $cHrFat;
	/**
	 * Valor da Ordem de Serviço
	 *
	 * @var decimal
	 */
	public $nValorTot;
	/**
	 * Lista de RPS geradas para a Ordem de Serviço
	 *
	 * @var ListaRpsNfseArray
	 */
	public $ListaRpsNfse;
}

/**
 * Solicitação de troca de etapa da Ordem de Serviço.
 *
 * @pw_element integer $nCodOS Código da Ordem de Serviço
 * @pw_element string $cCodIntOS Código de Integração da OS
 * @pw_element string $cNumOS Número da Ordem de Serviço<BR>(Conforme visualizada em tela pelo cliente)<BR>
 * @pw_element string $cEtapa Código da etapa do processo, sendo:<BR><BR>10 - Primeira coluna<BR>20 - Segunda coluna<BR>30 - Terceira coluna<BR>40 - Quarta coluna<BR>50 - Faturar
 * @pw_complex osTrocarEtapaRequest
 */
class osTrocarEtapaRequest{
	/**
	 * Código da Ordem de Serviço
	 *
	 * @var integer
	 */
	public $nCodOS;
	/**
	 * Código de Integração da OS
	 *
	 * @var string
	 */
	public $cCodIntOS;
	/**
	 * Número da Ordem de Serviço<BR>(Conforme visualizada em tela pelo cliente)<BR>
	 *
	 * @var string
	 */
	public $cNumOS;
	/**
	 * Código da etapa do processo, sendo:<BR><BR>10 - Primeira coluna<BR>20 - Segunda coluna<BR>30 - Terceira coluna<BR>40 - Quarta coluna<BR>50 - Faturar
	 *
	 * @var string
	 */
	public $cEtapa;
}

/**
 * Resposta da solicitação de troca de etapa da Ordem de Serviço.
 *
 * @pw_element integer $nCodOS Código da Ordem de Serviço
 * @pw_element string $cCodIntOS Código de Integração da OS
 * @pw_element string $cNumOS Número da Ordem de Serviço<BR>(Conforme visualizada em tela pelo cliente)<BR>
 * @pw_element string $codigo_status Código do Status do Pedido de Venda.
 * @pw_element string $descricao_status Descrição do status&nbsp;&nbsp;
 * @pw_complex osTrocarEtapaResponse
 */
class osTrocarEtapaResponse{
	/**
	 * Código da Ordem de Serviço
	 *
	 * @var integer
	 */
	public $nCodOS;
	/**
	 * Código de Integração da OS
	 *
	 * @var string
	 */
	public $cCodIntOS;
	/**
	 * Número da Ordem de Serviço<BR>(Conforme visualizada em tela pelo cliente)<BR>
	 *
	 * @var string
	 */
	public $cNumOS;
	/**
	 * Código do Status do Pedido de Venda.
	 *
	 * @var string
	 */
	public $codigo_status;
	/**
	 * Descrição do status&nbsp;&nbsp;
	 *
	 * @var string
	 */
	public $descricao_status;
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