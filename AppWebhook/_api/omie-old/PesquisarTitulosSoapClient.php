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
 * @service PesquisarTitulosSoapClient
 * @author omie
 */
class PesquisarTitulosSoapClient {
	/**
	 * The WSDL URI
	 *
	 * @var string
	 */
	public static $_WsdlUri='http://app.omie.com.br/api/v1/financas/pesquisartitulos/?WSDL';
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
	 * Pesquisa os lancamentos de títulos de Contas a Pagar e Receber
	 *
	 * @param ltPesquisarRequest $ltPesquisarRequest Solicitação de Listagem de Contas a Receber
	 * @return ltPesquisarResponse Resultado da pesquisa de títulos
	 */
	public function PesquisarLancamentos($ltPesquisarRequest){
		return self::_Call('PesquisarLancamentos',Array(
			$ltPesquisarRequest
		));
	}

	/**
	 * Pesquisa os títulos excluídos.
	 *
	 * @param ltListarExcluidosRequest $ltListarExcluidosRequest Solicitação da listagem de contas a pagar e receber excluídas.&nbsp;
	 * @return ltListarExcluidosResponse Resposta da solicitação da listagem de contas a pagar/receber excluídos.
	 */
	public function PesquisarExcluidos($ltListarExcluidosRequest){
		return self::_Call('PesquisarExcluidos',Array(
			$ltListarExcluidosRequest
		));
	}

	/**
	 * Retorna a URL do boleto gerado.
	 *
	 * @param ltLinkBoletoRequest $ltLinkBoletoRequest Solicitação do link do boleto de um título.
	 * @return ltLinkBoletoResponse Resposta da solicitação do link do boleto de um título.
	 */
	public function ObterURLBoleto($ltLinkBoletoRequest){
		return self::_Call('ObterURLBoleto',Array(
			$ltLinkBoletoRequest
		));
	}
}

/**
 * Solicitação de Listagem de Contas a Receber
 *
 * @pw_element integer $nPagina Número da página retornada
 * @pw_element integer $nRegPorPagina Número de registros retornados na página.
 * @pw_element string $cOrdenarPor Ordem de exibição do dados.<BR>Pode ser:<BR>CODIGO<BR>CODIGO_INTEGRACAO
 * @pw_element string $cOrdemDecrescente Se a lista será apresentada em ordem decrescente.
 * @pw_element integer $nCodTitulo Código do título.<BR>(Gerado internamente, não é visualizado na tela)
 * @pw_element string $cCodIntTitulo Código de integração do título.<BR>(Utilizado em títulos criados via API, não é visualizado na tela)
 * @pw_element string $cNumTitulo Número do título.<BR>(Informado pelo usuário / visualizado na tela)
 * @pw_element string $dDtEmisDe Filtrar os títulos pela data de emissão - até.
 * @pw_element string $dDtEmisAte Filtrar os títulos pela data de emissão - até.
 * @pw_element string $dDtVencDe Data de emissão do título.
 * @pw_element string $dDtVencAte Data de emissão do título.
 * @pw_element string $dDtPagtoDe Data do Lançamento
 * @pw_element string $dDtPagtoAte Data do Lançamento
 * @pw_element string $dDtPrevDe Data de previsão de Pagamento/Recebimento.
 * @pw_element string $dDtPrevAte Data de previsão de Pagamento/Recebimento.
 * @pw_element string $dDtRegDe Data de registro da NF.
 * @pw_element string $dDtRegAte Data de registro da NF.
 * @pw_element integer $nCodCliente Código de Cliente / Fornecedor.<BR>(Gerado internamente, não é visualizado na tela)
 * @pw_element string $cCPFCNPJCliente Filtrar os títulos por CPF/CNPJ do cliente.
 * @pw_element integer $nCodCtr Código do contrato associado ao título.<BR>(Gerado internamente, não é visualizado na tela)
 * @pw_element string $cNumCtr Número do contrato associado ao título.<BR>(Informado pelo usuário / visualizado na tela)
 * @pw_element integer $nCodOS Código do Pedido de Venda / Ordem de Serviço.<BR>(Gerado internamente, não é visualizado na tela)
 * @pw_element string $cNumOS Número do pedido de venda / Ordem de Serviço.<BR>(visualizado na tela)
 * @pw_element integer $nCodCC Código da conta corrente.<BR>(Gerado internamente, não é visualizado na tela)
 * @pw_element string $cStatus Status do título.<BR>Pode ser:<BR>CANCELADO<BR>RECEBIDO<BR>LIQUIDADO<BR>EMABERTO<BR>PAGTO_PARCIAL<BR>VENCEHOJE<BR>AVENCER<BR>ATRASADO
 * @pw_element string $cNatureza Natureza do título.<BR>Pode ser:<BR>P - Contas a Pagar<BR>R - Contas a Receber<BR>
 * @pw_element string $cTipo Tipo de documento.<BR>Pode ser:<BR>ADI - Adiantamento                                      <BR>BOL - Boleto                                            <BR>CRT - Cartão                                            <BR>CHQ - Cheque                                            <BR>CON - Convênios                                         <BR>CRE - Crediário                                         <BR>DRF - DARF                                              <BR>DAS - DAS                                               <BR>DEB - Débito em conta                                   <BR>DIN - Dinheiro                                          <BR>DOC - DOC                                               <BR>GUIA - Guia de Recolhimento                              <BR>PROT - Protesto                                          <BR>REC - Recibo                                            <BR>RPA - RPA                                               <BR>TED - TED                                               <BR>TRA - Transferência                                    <BR>99999 - Outros                                            <BR>
 * @pw_element string $cOperacao Operação do título.<BR>Pode ser:<BR>01 - Venda de Serviço<BR>11 - Venda de Produto<BR>12 - Venda de Produto pelo PDV<BR>13 - Devolução de Venda <BR>14 - Remessa de Produto            <BR>16 - Transferência
 * @pw_element string $cNumDocFiscal Número do documento fiscal (NF-e, NFC-e, NFS-e, etc)<BR>(Informado pelo usuário / visualizado na tela)
 * @pw_element string $cCodigoBarras Código de Barras do título.
 * @pw_element integer $nCodProjeto Código do projeto.<BR>(Gerado internamente, não é visualizado na tela)
 * @pw_element integer $nCodVendedor Código do vendedor.<BR>(Gerado internamente, não é visualizado na tela)
 * @pw_element integer $nCodComprador Código do comprador.<BR>(Gerado internamente, não é visualizado na tela)
 * @pw_element string $cCodCateg Código da categoria.
 * @pw_element string $dDtIncDe Data de inclusão
 * @pw_element string $dDtIncAte Data de inclusão
 * @pw_element string $dDtAltDe Data de alteração
 * @pw_element string $dDtAltAte Data de alteração
 * @pw_complex ltPesquisarRequest
 */
class ltPesquisarRequest{
	/**
	 * Número da página retornada
	 *
	 * @var integer
	 */
	public $nPagina;
	/**
	 * Número de registros retornados na página.
	 *
	 * @var integer
	 */
	public $nRegPorPagina;
	/**
	 * Ordem de exibição do dados.<BR>Pode ser:<BR>CODIGO<BR>CODIGO_INTEGRACAO
	 *
	 * @var string
	 */
	public $cOrdenarPor;
	/**
	 * Se a lista será apresentada em ordem decrescente.
	 *
	 * @var string
	 */
	public $cOrdemDecrescente;
	/**
	 * Código do título.<BR>(Gerado internamente, não é visualizado na tela)
	 *
	 * @var integer
	 */
	public $nCodTitulo;
	/**
	 * Código de integração do título.<BR>(Utilizado em títulos criados via API, não é visualizado na tela)
	 *
	 * @var string
	 */
	public $cCodIntTitulo;
	/**
	 * Número do título.<BR>(Informado pelo usuário / visualizado na tela)
	 *
	 * @var string
	 */
	public $cNumTitulo;
	/**
	 * Filtrar os títulos pela data de emissão - até.
	 *
	 * @var string
	 */
	public $dDtEmisDe;
	/**
	 * Filtrar os títulos pela data de emissão - até.
	 *
	 * @var string
	 */
	public $dDtEmisAte;
	/**
	 * Data de emissão do título.
	 *
	 * @var string
	 */
	public $dDtVencDe;
	/**
	 * Data de emissão do título.
	 *
	 * @var string
	 */
	public $dDtVencAte;
	/**
	 * Data do Lançamento
	 *
	 * @var string
	 */
	public $dDtPagtoDe;
	/**
	 * Data do Lançamento
	 *
	 * @var string
	 */
	public $dDtPagtoAte;
	/**
	 * Data de previsão de Pagamento/Recebimento.
	 *
	 * @var string
	 */
	public $dDtPrevDe;
	/**
	 * Data de previsão de Pagamento/Recebimento.
	 *
	 * @var string
	 */
	public $dDtPrevAte;
	/**
	 * Data de registro da NF.
	 *
	 * @var string
	 */
	public $dDtRegDe;
	/**
	 * Data de registro da NF.
	 *
	 * @var string
	 */
	public $dDtRegAte;
	/**
	 * Código de Cliente / Fornecedor.<BR>(Gerado internamente, não é visualizado na tela)
	 *
	 * @var integer
	 */
	public $nCodCliente;
	/**
	 * Filtrar os títulos por CPF/CNPJ do cliente.
	 *
	 * @var string
	 */
	public $cCPFCNPJCliente;
	/**
	 * Código do contrato associado ao título.<BR>(Gerado internamente, não é visualizado na tela)
	 *
	 * @var integer
	 */
	public $nCodCtr;
	/**
	 * Número do contrato associado ao título.<BR>(Informado pelo usuário / visualizado na tela)
	 *
	 * @var string
	 */
	public $cNumCtr;
	/**
	 * Código do Pedido de Venda / Ordem de Serviço.<BR>(Gerado internamente, não é visualizado na tela)
	 *
	 * @var integer
	 */
	public $nCodOS;
	/**
	 * Número do pedido de venda / Ordem de Serviço.<BR>(visualizado na tela)
	 *
	 * @var string
	 */
	public $cNumOS;
	/**
	 * Código da conta corrente.<BR>(Gerado internamente, não é visualizado na tela)
	 *
	 * @var integer
	 */
	public $nCodCC;
	/**
	 * Status do título.<BR>Pode ser:<BR>CANCELADO<BR>RECEBIDO<BR>LIQUIDADO<BR>EMABERTO<BR>PAGTO_PARCIAL<BR>VENCEHOJE<BR>AVENCER<BR>ATRASADO
	 *
	 * @var string
	 */
	public $cStatus;
	/**
	 * Natureza do título.<BR>Pode ser:<BR>P - Contas a Pagar<BR>R - Contas a Receber<BR>
	 *
	 * @var string
	 */
	public $cNatureza;
	/**
	 * Tipo de documento.<BR>Pode ser:<BR>ADI - Adiantamento                                      <BR>BOL - Boleto                                            <BR>CRT - Cartão                                            <BR>CHQ - Cheque                                            <BR>CON - Convênios                                         <BR>CRE - Crediário                                         <BR>DRF - DARF                                              <BR>DAS - DAS                                               <BR>DEB - Débito em conta                                   <BR>DIN - Dinheiro                                          <BR>DOC - DOC                                               <BR>GUIA - Guia de Recolhimento                              <BR>PROT - Protesto                                          <BR>REC - Recibo                                            <BR>RPA - RPA                                               <BR>TED - TED                                               <BR>TRA - Transferência                                    <BR>99999 - Outros                                            <BR>
	 *
	 * @var string
	 */
	public $cTipo;
	/**
	 * Operação do título.<BR>Pode ser:<BR>01 - Venda de Serviço<BR>11 - Venda de Produto<BR>12 - Venda de Produto pelo PDV<BR>13 - Devolução de Venda <BR>14 - Remessa de Produto            <BR>16 - Transferência
	 *
	 * @var string
	 */
	public $cOperacao;
	/**
	 * Número do documento fiscal (NF-e, NFC-e, NFS-e, etc)<BR>(Informado pelo usuário / visualizado na tela)
	 *
	 * @var string
	 */
	public $cNumDocFiscal;
	/**
	 * Código de Barras do título.
	 *
	 * @var string
	 */
	public $cCodigoBarras;
	/**
	 * Código do projeto.<BR>(Gerado internamente, não é visualizado na tela)
	 *
	 * @var integer
	 */
	public $nCodProjeto;
	/**
	 * Código do vendedor.<BR>(Gerado internamente, não é visualizado na tela)
	 *
	 * @var integer
	 */
	public $nCodVendedor;
	/**
	 * Código do comprador.<BR>(Gerado internamente, não é visualizado na tela)
	 *
	 * @var integer
	 */
	public $nCodComprador;
	/**
	 * Código da categoria.
	 *
	 * @var string
	 */
	public $cCodCateg;
	/**
	 * Data de inclusão
	 *
	 * @var string
	 */
	public $dDtIncDe;
	/**
	 * Data de inclusão
	 *
	 * @var string
	 */
	public $dDtIncAte;
	/**
	 * Data de alteração
	 *
	 * @var string
	 */
	public $dDtAltDe;
	/**
	 * Data de alteração
	 *
	 * @var string
	 */
	public $dDtAltAte;
}

/**
 * Resultado da pesquisa de títulos
 *
 * @pw_element integer $nPagina Número da página retornada
 * @pw_element integer $nTotPaginas Número total de páginas
 * @pw_element integer $nRegistros Número de registros retornados na página.
 * @pw_element integer $nTotRegistros total de registros encontrados
 * @pw_element titulosEncontradosArray $titulosEncontrados Resultado da pesquisa de títulos
 * @pw_complex ltPesquisarResponse
 */
class ltPesquisarResponse{
	/**
	 * Número da página retornada
	 *
	 * @var integer
	 */
	public $nPagina;
	/**
	 * Número total de páginas
	 *
	 * @var integer
	 */
	public $nTotPaginas;
	/**
	 * Número de registros retornados na página.
	 *
	 * @var integer
	 */
	public $nRegistros;
	/**
	 * total de registros encontrados
	 *
	 * @var integer
	 */
	public $nTotRegistros;
	/**
	 * Resultado da pesquisa de títulos
	 *
	 * @var titulosEncontradosArray
	 */
	public $titulosEncontrados;
}

/**
 * Resultado da pesquisa de títulos
 *
 * @pw_element cabecTitulo $cabecTitulo Informações sobre o título encontrado
 * @pw_element lancamentosArray $lancamentos Lançamentos realizados para o título
 * @pw_element resumo $resumo Resumo dos pagamentos realizados para o título
 * @pw_complex titulosEncontrados
 */
class titulosEncontrados{
	/**
	 * Informações sobre o título encontrado
	 *
	 * @var cabecTitulo
	 */
	public $cabecTitulo;
	/**
	 * Lançamentos realizados para o título
	 *
	 * @var lancamentosArray
	 */
	public $lancamentos;
	/**
	 * Resumo dos pagamentos realizados para o título
	 *
	 * @var resumo
	 */
	public $resumo;
}


/**
 * Informações sobre o título encontrado
 *
 * @pw_element integer $nCodTitulo Código do título.<BR>(Gerado internamente, não é visualizado na tela)
 * @pw_element string $cCodIntTitulo Código de integração do título.<BR>(Utilizado em títulos criados via API, não é visualizado na tela)
 * @pw_element string $cNumTitulo Número do título.<BR>(Informado pelo usuário / visualizado na tela)
 * @pw_element string $dDtEmissao Data de emissão do título.
 * @pw_element string $dDtVenc Data de emissão do título.
 * @pw_element string $dDtPrevisao Data de previsão de Pagamento/Recebimento.
 * @pw_element string $dDtPagamento Data de pagamento do título.
 * @pw_element integer $nCodCliente Código de Cliente / Fornecedor.<BR>(Gerado internamente, não é visualizado na tela)
 * @pw_element string $cCPFCNPJCliente Filtrar os títulos por CPF/CNPJ do cliente.
 * @pw_element integer $nCodCtr Código do contrato associado ao título.<BR>(Gerado internamente, não é visualizado na tela)
 * @pw_element string $cNumCtr Número do contrato associado ao título.<BR>(Informado pelo usuário / visualizado na tela)
 * @pw_element integer $nCodOS Código do Pedido de Venda / Ordem de Serviço.<BR>(Gerado internamente, não é visualizado na tela)
 * @pw_element string $cNumOS Número do pedido de venda / Ordem de Serviço.<BR>(visualizado na tela)
 * @pw_element integer $nCodCC Código da conta corrente.<BR>(Gerado internamente, não é visualizado na tela)
 * @pw_element string $cStatus Status do título.<BR>Pode ser:<BR>CANCELADO<BR>RECEBIDO<BR>LIQUIDADO<BR>EMABERTO<BR>PAGTO_PARCIAL<BR>VENCEHOJE<BR>AVENCER<BR>ATRASADO
 * @pw_element string $cNatureza Natureza do título.<BR>Pode ser:<BR>P - Contas a Pagar<BR>R - Contas a Receber<BR>
 * @pw_element string $cTipo Tipo de documento.<BR>Pode ser:<BR>ADI - Adiantamento                                      <BR>BOL - Boleto                                            <BR>CRT - Cartão                                            <BR>CHQ - Cheque                                            <BR>CON - Convênios                                         <BR>CRE - Crediário                                         <BR>DRF - DARF                                              <BR>DAS - DAS                                               <BR>DEB - Débito em conta                                   <BR>DIN - Dinheiro                                          <BR>DOC - DOC                                               <BR>GUIA - Guia de Recolhimento                              <BR>PROT - Protesto                                          <BR>REC - Recibo                                            <BR>RPA - RPA                                               <BR>TED - TED                                               <BR>TRA - Transferência                                    <BR>99999 - Outros                                            <BR>
 * @pw_element string $cOperacao Operação do título.<BR>Pode ser:<BR>01 - Venda de Serviço<BR>11 - Venda de Produto<BR>12 - Venda de Produto pelo PDV<BR>13 - Devolução de Venda <BR>14 - Remessa de Produto            <BR>16 - Transferência
 * @pw_element string $cNumDocFiscal Número do documento fiscal (NF-e, NFC-e, NFS-e, etc)<BR>(Informado pelo usuário / visualizado na tela)
 * @pw_element string $cCodCateg Código da categoria.
 * @pw_element string $cNumParcela Número da parcela "Formatada" como 999/999
 * @pw_element decimal $nValorTitulo Valor do título.
 * @pw_element decimal $nValorPIS Valor do PIS.
 * @pw_element string $cRetPIS Indica que o Valor do PIS informado deve ser retido.
 * @pw_element decimal $nValorCOFINS Valor do COFINS.
 * @pw_element string $cRetCOFINS Indica que o Valor do COFINS informado deve ser retido.
 * @pw_element decimal $nValorCSLL Valor do CSLL.
 * @pw_element string $cRetCSLL Indica que o Valor do CSLL informado deve ser retido.
 * @pw_element decimal $nValorIR Valor do Imposto de Renda.
 * @pw_element string $cRetIR Indica que o Valor do Imposto de Renda  informado deve ser retido.
 * @pw_element decimal $nValorISS Valor do ISS.
 * @pw_element string $cRetISS Indica que o Valor do ISS informado deve ser retido.
 * @pw_element decimal $nValorINSS Valor do INSS.
 * @pw_element string $cRetINSS Indica que o Valor do INSS informado deve ser retido.
 * @pw_element string $observacao Observações do título.
 * @pw_element integer $cCodProjeto Código do projeto.<BR>(Gerado internamente, não é visualizado na tela)
 * @pw_element integer $cCodVendedor Código do vendedor.<BR>(Gerado internamente, não é visualizado na tela)
 * @pw_element integer $nCodComprador Código do comprador.<BR>(Gerado internamente, não é visualizado na tela)
 * @pw_element string $cCodigoBarras Código de Barras do título.
 * @pw_element string $cNSU Número Sequencial Único - Comprovante de pagamento.
 * @pw_element integer $nCodNF Código da Nota Fiscal.
 * @pw_element string $dDtRegistro Data de registro da NF.
 * @pw_element string $cNumBoleto Número do Boleto.
 * @pw_element string $cChaveNFe Chave da NF-e de origem.
 * @pw_element string $cOrigem Origem do lançamento.<BR>Pode ser:<BR><BR>APBP&nbsp;Integração de Pagamento de Conta                  <BR>APBR&nbsp;Integração de Recebimento de Conta                <BR>APEP&nbsp;Integração de Lançamento de Despesa               <BR>APER&nbsp;Integração de Lançamento de Receita               <BR>APIP&nbsp;Integração de Conta a Pagar                       <BR>APIR&nbsp;Integração de Conta a Receber                     <BR>BARP&nbsp;Conta a Pagar Importada por Código de Barras      <BR>BARR&nbsp;Conta a Receber Importada por Código de Barras    <BR>BAXP&nbsp;Pagamento de Conta a Pagar                        <BR>BAXR&nbsp;Recebimento de Conta a Receber                    <BR>COMP&nbsp;Parcela a Pagar de Compras                        <BR>DEVP&nbsp;Conta a Pagar da Devolução de Venda               <BR>DEVR&nbsp;Conta a Receber da Devolução ao Fornecedor        <BR>EXTP&nbsp;Lançamento Manual de Despesa                      <BR>EXTR&nbsp;Lançamento Manual de Receita                      <BR>IMPP&nbsp;Parcela a Pagar de uma Nota de Importação         <BR>MANP&nbsp;Lançamento Manual de Conta a Pagar                <BR>MANR&nbsp;Lançamento Manual de Conta a Receber              <BR>NFEP&nbsp;Conta a Pagar Importada de uma NF-e               <BR>NFER&nbsp;Conta a Receber Importada de uma NF-e             <BR>OFXP&nbsp;Pagamento Importado de um arquivo OFX             <BR>OFXR&nbsp;Recebimento Importado de um arquivo OFX           <BR>RPTP&nbsp;Repetição de Contas a Pagar                       <BR>RPTR&nbsp;Repetição de Contas a Receber                     <BR>TRAP&nbsp;Débito de Transf. entre Contas Correntes          <BR>TRAR&nbsp;Crédito de Transf. entre Contas Correntes         <BR>VENR&nbsp;Parcela a Receber de Vendas                       <BR>XMLP&nbsp;Conta a Pagar Importada de um arquivo XML         <BR>XMLR&nbsp;Conta a Receber Importada de um arquivo XML
 * @pw_element integer $nCodTitRepet Código do título original que gerou a repetição dos lançamentos.
 * @pw_complex cabecTitulo
 */
class cabecTitulo{
	/**
	 * Código do título.<BR>(Gerado internamente, não é visualizado na tela)
	 *
	 * @var integer
	 */
	public $nCodTitulo;
	/**
	 * Código de integração do título.<BR>(Utilizado em títulos criados via API, não é visualizado na tela)
	 *
	 * @var string
	 */
	public $cCodIntTitulo;
	/**
	 * Número do título.<BR>(Informado pelo usuário / visualizado na tela)
	 *
	 * @var string
	 */
	public $cNumTitulo;
	/**
	 * Data de emissão do título.
	 *
	 * @var string
	 */
	public $dDtEmissao;
	/**
	 * Data de emissão do título.
	 *
	 * @var string
	 */
	public $dDtVenc;
	/**
	 * Data de previsão de Pagamento/Recebimento.
	 *
	 * @var string
	 */
	public $dDtPrevisao;
	/**
	 * Data de pagamento do título.
	 *
	 * @var string
	 */
	public $dDtPagamento;
	/**
	 * Código de Cliente / Fornecedor.<BR>(Gerado internamente, não é visualizado na tela)
	 *
	 * @var integer
	 */
	public $nCodCliente;
	/**
	 * Filtrar os títulos por CPF/CNPJ do cliente.
	 *
	 * @var string
	 */
	public $cCPFCNPJCliente;
	/**
	 * Código do contrato associado ao título.<BR>(Gerado internamente, não é visualizado na tela)
	 *
	 * @var integer
	 */
	public $nCodCtr;
	/**
	 * Número do contrato associado ao título.<BR>(Informado pelo usuário / visualizado na tela)
	 *
	 * @var string
	 */
	public $cNumCtr;
	/**
	 * Código do Pedido de Venda / Ordem de Serviço.<BR>(Gerado internamente, não é visualizado na tela)
	 *
	 * @var integer
	 */
	public $nCodOS;
	/**
	 * Número do pedido de venda / Ordem de Serviço.<BR>(visualizado na tela)
	 *
	 * @var string
	 */
	public $cNumOS;
	/**
	 * Código da conta corrente.<BR>(Gerado internamente, não é visualizado na tela)
	 *
	 * @var integer
	 */
	public $nCodCC;
	/**
	 * Status do título.<BR>Pode ser:<BR>CANCELADO<BR>RECEBIDO<BR>LIQUIDADO<BR>EMABERTO<BR>PAGTO_PARCIAL<BR>VENCEHOJE<BR>AVENCER<BR>ATRASADO
	 *
	 * @var string
	 */
	public $cStatus;
	/**
	 * Natureza do título.<BR>Pode ser:<BR>P - Contas a Pagar<BR>R - Contas a Receber<BR>
	 *
	 * @var string
	 */
	public $cNatureza;
	/**
	 * Tipo de documento.<BR>Pode ser:<BR>ADI - Adiantamento                                      <BR>BOL - Boleto                                            <BR>CRT - Cartão                                            <BR>CHQ - Cheque                                            <BR>CON - Convênios                                         <BR>CRE - Crediário                                         <BR>DRF - DARF                                              <BR>DAS - DAS                                               <BR>DEB - Débito em conta                                   <BR>DIN - Dinheiro                                          <BR>DOC - DOC                                               <BR>GUIA - Guia de Recolhimento                              <BR>PROT - Protesto                                          <BR>REC - Recibo                                            <BR>RPA - RPA                                               <BR>TED - TED                                               <BR>TRA - Transferência                                    <BR>99999 - Outros                                            <BR>
	 *
	 * @var string
	 */
	public $cTipo;
	/**
	 * Operação do título.<BR>Pode ser:<BR>01 - Venda de Serviço<BR>11 - Venda de Produto<BR>12 - Venda de Produto pelo PDV<BR>13 - Devolução de Venda <BR>14 - Remessa de Produto            <BR>16 - Transferência
	 *
	 * @var string
	 */
	public $cOperacao;
	/**
	 * Número do documento fiscal (NF-e, NFC-e, NFS-e, etc)<BR>(Informado pelo usuário / visualizado na tela)
	 *
	 * @var string
	 */
	public $cNumDocFiscal;
	/**
	 * Código da categoria.
	 *
	 * @var string
	 */
	public $cCodCateg;
	/**
	 * Número da parcela "Formatada" como 999/999
	 *
	 * @var string
	 */
	public $cNumParcela;
	/**
	 * Valor do título.
	 *
	 * @var decimal
	 */
	public $nValorTitulo;
	/**
	 * Valor do PIS.
	 *
	 * @var decimal
	 */
	public $nValorPIS;
	/**
	 * Indica que o Valor do PIS informado deve ser retido.
	 *
	 * @var string
	 */
	public $cRetPIS;
	/**
	 * Valor do COFINS.
	 *
	 * @var decimal
	 */
	public $nValorCOFINS;
	/**
	 * Indica que o Valor do COFINS informado deve ser retido.
	 *
	 * @var string
	 */
	public $cRetCOFINS;
	/**
	 * Valor do CSLL.
	 *
	 * @var decimal
	 */
	public $nValorCSLL;
	/**
	 * Indica que o Valor do CSLL informado deve ser retido.
	 *
	 * @var string
	 */
	public $cRetCSLL;
	/**
	 * Valor do Imposto de Renda.
	 *
	 * @var decimal
	 */
	public $nValorIR;
	/**
	 * Indica que o Valor do Imposto de Renda  informado deve ser retido.
	 *
	 * @var string
	 */
	public $cRetIR;
	/**
	 * Valor do ISS.
	 *
	 * @var decimal
	 */
	public $nValorISS;
	/**
	 * Indica que o Valor do ISS informado deve ser retido.
	 *
	 * @var string
	 */
	public $cRetISS;
	/**
	 * Valor do INSS.
	 *
	 * @var decimal
	 */
	public $nValorINSS;
	/**
	 * Indica que o Valor do INSS informado deve ser retido.
	 *
	 * @var string
	 */
	public $cRetINSS;
	/**
	 * Observações do título.
	 *
	 * @var string
	 */
	public $observacao;
	/**
	 * Código do projeto.<BR>(Gerado internamente, não é visualizado na tela)
	 *
	 * @var integer
	 */
	public $cCodProjeto;
	/**
	 * Código do vendedor.<BR>(Gerado internamente, não é visualizado na tela)
	 *
	 * @var integer
	 */
	public $cCodVendedor;
	/**
	 * Código do comprador.<BR>(Gerado internamente, não é visualizado na tela)
	 *
	 * @var integer
	 */
	public $nCodComprador;
	/**
	 * Código de Barras do título.
	 *
	 * @var string
	 */
	public $cCodigoBarras;
	/**
	 * Número Sequencial Único - Comprovante de pagamento.
	 *
	 * @var string
	 */
	public $cNSU;
	/**
	 * Código da Nota Fiscal.
	 *
	 * @var integer
	 */
	public $nCodNF;
	/**
	 * Data de registro da NF.
	 *
	 * @var string
	 */
	public $dDtRegistro;
	/**
	 * Número do Boleto.
	 *
	 * @var string
	 */
	public $cNumBoleto;
	/**
	 * Chave da NF-e de origem.
	 *
	 * @var string
	 */
	public $cChaveNFe;
	/**
	 * Origem do lançamento.<BR>Pode ser:<BR><BR>APBP&nbsp;Integração de Pagamento de Conta                  <BR>APBR&nbsp;Integração de Recebimento de Conta                <BR>APEP&nbsp;Integração de Lançamento de Despesa               <BR>APER&nbsp;Integração de Lançamento de Receita               <BR>APIP&nbsp;Integração de Conta a Pagar                       <BR>APIR&nbsp;Integração de Conta a Receber                     <BR>BARP&nbsp;Conta a Pagar Importada por Código de Barras      <BR>BARR&nbsp;Conta a Receber Importada por Código de Barras    <BR>BAXP&nbsp;Pagamento de Conta a Pagar                        <BR>BAXR&nbsp;Recebimento de Conta a Receber                    <BR>COMP&nbsp;Parcela a Pagar de Compras                        <BR>DEVP&nbsp;Conta a Pagar da Devolução de Venda               <BR>DEVR&nbsp;Conta a Receber da Devolução ao Fornecedor        <BR>EXTP&nbsp;Lançamento Manual de Despesa                      <BR>EXTR&nbsp;Lançamento Manual de Receita                      <BR>IMPP&nbsp;Parcela a Pagar de uma Nota de Importação         <BR>MANP&nbsp;Lançamento Manual de Conta a Pagar                <BR>MANR&nbsp;Lançamento Manual de Conta a Receber              <BR>NFEP&nbsp;Conta a Pagar Importada de uma NF-e               <BR>NFER&nbsp;Conta a Receber Importada de uma NF-e             <BR>OFXP&nbsp;Pagamento Importado de um arquivo OFX             <BR>OFXR&nbsp;Recebimento Importado de um arquivo OFX           <BR>RPTP&nbsp;Repetição de Contas a Pagar                       <BR>RPTR&nbsp;Repetição de Contas a Receber                     <BR>TRAP&nbsp;Débito de Transf. entre Contas Correntes          <BR>TRAR&nbsp;Crédito de Transf. entre Contas Correntes         <BR>VENR&nbsp;Parcela a Receber de Vendas                       <BR>XMLP&nbsp;Conta a Pagar Importada de um arquivo XML         <BR>XMLR&nbsp;Conta a Receber Importada de um arquivo XML
	 *
	 * @var string
	 */
	public $cOrigem;
	/**
	 * Código do título original que gerou a repetição dos lançamentos.
	 *
	 * @var integer
	 */
	public $nCodTitRepet;
}

/**
 * Lançamentos realizados para o título
 *
 * @pw_element integer $nCodLanc Código do lançamento
 * @pw_element string $cCodIntLanc Código de Integração do Lançamento
 * @pw_element string $dDtLanc Data do Lançamento
 * @pw_element decimal $nValLanc Valor do Lançamento
 * @pw_element decimal $nMulta Multa para o título
 * @pw_element decimal $nDesconto Descontos do título
 * @pw_element decimal $nJuros Juros para o título
 * @pw_element integer $nCodCC Código da Conta Corrente
 * @pw_element string $cNatureza Natureza do Lançamento.<BR>Pode ser:<BR>P - Contas a Pagar<BR>R - Contas a Receber
 * @pw_element string $cObsLanc Observação para o lançamento
 * @pw_complex lancamentos
 */
class lancamentos{
	/**
	 * Código do lançamento
	 *
	 * @var integer
	 */
	public $nCodLanc;
	/**
	 * Código de Integração do Lançamento
	 *
	 * @var string
	 */
	public $cCodIntLanc;
	/**
	 * Data do Lançamento
	 *
	 * @var string
	 */
	public $dDtLanc;
	/**
	 * Valor do Lançamento
	 *
	 * @var decimal
	 */
	public $nValLanc;
	/**
	 * Multa para o título
	 *
	 * @var decimal
	 */
	public $nMulta;
	/**
	 * Descontos do título
	 *
	 * @var decimal
	 */
	public $nDesconto;
	/**
	 * Juros para o título
	 *
	 * @var decimal
	 */
	public $nJuros;
	/**
	 * Código da Conta Corrente
	 *
	 * @var integer
	 */
	public $nCodCC;
	/**
	 * Natureza do Lançamento.<BR>Pode ser:<BR>P - Contas a Pagar<BR>R - Contas a Receber
	 *
	 * @var string
	 */
	public $cNatureza;
	/**
	 * Observação para o lançamento
	 *
	 * @var string
	 */
	public $cObsLanc;
}


/**
 * Resumo dos pagamentos realizados para o título
 *
 * @pw_element string $cLiquidado Indica se o título está liquidado.<BR>Pode ser:<BR>S - Sim, indicado que o título está quitado.<BR>N - Não, indicando que o título ainda está em aberto.
 * @pw_element decimal $nValPago Valor total pago para o título.
 * @pw_element decimal $nValAberto Valor total em aberto para o título.
 * @pw_complex resumo
 */
class resumo{
	/**
	 * Indica se o título está liquidado.<BR>Pode ser:<BR>S - Sim, indicado que o título está quitado.<BR>N - Não, indicando que o título ainda está em aberto.
	 *
	 * @var string
	 */
	public $cLiquidado;
	/**
	 * Valor total pago para o título.
	 *
	 * @var decimal
	 */
	public $nValPago;
	/**
	 * Valor total em aberto para o título.
	 *
	 * @var decimal
	 */
	public $nValAberto;
}

/**
 * Lista os lançamentos excluídos em um determinado período.
 *
 * @pw_element integer $nCodTitulo Código do titulo.<BR>(Gerado internamente, não é visualizado na tela)
 * @pw_element string $dDataExc Data de exclusão.
 * @pw_element string $cHoraExc Hora de exclusão.
 * @pw_element string $cUsuarioExc Usuário da exclusão,
 * @pw_element string $cAcao Tipo de ação executada. <BR>Pode ser:<BR><BR>E - Conta a pagar/receber excluída.<BR>
 * @pw_complex titulosExcluidos
 */
class titulosExcluidos{
	/**
	 * Código do titulo.<BR>(Gerado internamente, não é visualizado na tela)
	 *
	 * @var integer
	 */
	public $nCodTitulo;
	/**
	 * Data de exclusão.
	 *
	 * @var string
	 */
	public $dDataExc;
	/**
	 * Hora de exclusão.
	 *
	 * @var string
	 */
	public $cHoraExc;
	/**
	 * Usuário da exclusão,
	 *
	 * @var string
	 */
	public $cUsuarioExc;
	/**
	 * Tipo de ação executada. <BR>Pode ser:<BR><BR>E - Conta a pagar/receber excluída.<BR>
	 *
	 * @var string
	 */
	public $cAcao;
}


/**
 * Solicitação da listagem de contas a pagar e receber excluídas.
 *
 * @pw_element integer $nPagina Número da página retornada
 * @pw_element integer $nRegPorPagina Número de registros retornados na página.
 * @pw_element string $dDtInicial Data inicial do período.
 * @pw_element string $dDtFinal Data final do período.
 * @pw_complex ltListarExcluidosRequest
 */
class ltListarExcluidosRequest{
	/**
	 * Número da página retornada
	 *
	 * @var integer
	 */
	public $nPagina;
	/**
	 * Número de registros retornados na página.
	 *
	 * @var integer
	 */
	public $nRegPorPagina;
	/**
	 * Data inicial do período.
	 *
	 * @var string
	 */
	public $dDtInicial;
	/**
	 * Data final do período.
	 *
	 * @var string
	 */
	public $dDtFinal;
}

/**
 * Resposta da solicitação da listagem de contas a pagar/receber excluídos.
 *
 * @pw_element integer $nPagina Número da página retornada
 * @pw_element integer $nTotPaginas Número total de páginas
 * @pw_element integer $nRegistros Número de registros retornados na página.
 * @pw_element integer $nTotRegistros total de registros encontrados
 * @pw_element titulosExcluidosArray $titulosExcluidos Lista os lançamentos excluídos em um determinado período.
 * @pw_complex ltListarExcluidosResponse
 */
class ltListarExcluidosResponse{
	/**
	 * Número da página retornada
	 *
	 * @var integer
	 */
	public $nPagina;
	/**
	 * Número total de páginas
	 *
	 * @var integer
	 */
	public $nTotPaginas;
	/**
	 * Número de registros retornados na página.
	 *
	 * @var integer
	 */
	public $nRegistros;
	/**
	 * total de registros encontrados
	 *
	 * @var integer
	 */
	public $nTotRegistros;
	/**
	 * Lista os lançamentos excluídos em um determinado período.
	 *
	 * @var titulosExcluidosArray
	 */
	public $titulosExcluidos;
}

/**
 * Solicitação do link do boleto de um título.
 *
 * @pw_element integer $nCodTitulo Código do título.<BR>(Gerado internamente, não é visualizado na tela)
 * @pw_element string $cCodIntTitulo Código de integração do título.<BR>(Utilizado em títulos criados via API, não é visualizado na tela)
 * @pw_element string $dDtEmissao Data de emissão do título.
 * @pw_element string $cAtualizarData Atualizar a data de vencimento do título, caso esteja vencido.
 * @pw_complex ltLinkBoletoRequest
 */
class ltLinkBoletoRequest{
	/**
	 * Código do título.<BR>(Gerado internamente, não é visualizado na tela)
	 *
	 * @var integer
	 */
	public $nCodTitulo;
	/**
	 * Código de integração do título.<BR>(Utilizado em títulos criados via API, não é visualizado na tela)
	 *
	 * @var string
	 */
	public $cCodIntTitulo;
	/**
	 * Data de emissão do título.
	 *
	 * @var string
	 */
	public $dDtEmissao;
	/**
	 * Atualizar a data de vencimento do título, caso esteja vencido.
	 *
	 * @var string
	 */
	public $cAtualizarData;
}

/**
 * Resposta da solicitação do link do boleto de um título.
 *
 * @pw_element integer $nCodTitulo Código do título.<BR>(Gerado internamente, não é visualizado na tela)
 * @pw_element string $cCodIntTitulo Código de integração do título.<BR>(Utilizado em títulos criados via API, não é visualizado na tela)
 * @pw_element string $cLinkBoleto Link do boleto
 * @pw_complex ltLinkBoletoResponse
 */
class ltLinkBoletoResponse{
	/**
	 * Código do título.<BR>(Gerado internamente, não é visualizado na tela)
	 *
	 * @var integer
	 */
	public $nCodTitulo;
	/**
	 * Código de integração do título.<BR>(Utilizado em títulos criados via API, não é visualizado na tela)
	 *
	 * @var string
	 */
	public $cCodIntTitulo;
	/**
	 * Link do boleto
	 *
	 * @var string
	 */
	public $cLinkBoleto;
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