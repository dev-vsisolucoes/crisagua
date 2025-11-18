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
 * @service ProdutosEstruturaSoapClient
 * @author omie
 */
class ProdutosEstruturaSoapClient {
	/**
	 * The WSDL URI
	 *
	 * @var string
	 */
	public static $_WsdlUri='http://app.omie.com.br/api/v1/geral/malha/?WSDL';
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
	 * Inclusão da Estrutura do produto.
	 *
	 * @param malhaIncluirRequest $malhaIncluirRequest Inclusão de item da estrutura do produto.
	 * @return malhaIncluirResponse Inclusão de item da estrutura do produto.
	 */
	public function IncluirEstrutura($malhaIncluirRequest){
		return self::_Call('IncluirEstrutura',Array(
			$malhaIncluirRequest
		));
	}

	/**
	 * Alterar a estrutura de um produto.
	 *
	 * @param malhaAlterarRequest $malhaAlterarRequest Alteração de item da estrutura do produto.
	 * @return malhaAlterarResponse Alteração de item da estrutura do produto.
	 */
	public function AlterarEstrutura($malhaAlterarRequest){
		return self::_Call('AlterarEstrutura',Array(
			$malhaAlterarRequest
		));
	}

	/**
	 * Excluir item da estrutura de um produto.
	 *
	 * @param malhaExcluirRequest $malhaExcluirRequest Exclusão de um item da estrutura de um produto.
	 * @return malhaExcluirResponse Exclusão de um item da estrutura do produto.
	 */
	public function ExcluirEstrutura($malhaExcluirRequest){
		return self::_Call('ExcluirEstrutura',Array(
			$malhaExcluirRequest
		));
	}

	/**
	 * Consulta a estrutura do produto.
	 *
	 * @param malhaConsultarRequest $malhaConsultarRequest Consulta uma malha/estrutura de um produto.
	 * @return malhaConsultarResponse Resposta da solicitação de consulta da malha/estrutura de um produto.
	 */
	public function ConsultarEstrutura($malhaConsultarRequest){
		return self::_Call('ConsultarEstrutura',Array(
			$malhaConsultarRequest
		));
	}

	/**
	 * Lista as estruturas de produtos.
	 *
	 * @param malhaPesquisarRequest $malhaPesquisarRequest Solicitação de Listagem de estruturas de produtos.
	 * @return malhaPesquisarResponse Resultado da pesquisa de estrutura de produtos.
	 */
	public function ListarEstruturas($malhaPesquisarRequest){
		return self::_Call('ListarEstruturas',Array(
			$malhaPesquisarRequest
		));
	}
}

/**
 * Custo de Produção.
 *
 * @pw_element decimal $vMOD Valor da Mão de Obra Direta (MOD).
 * @pw_element decimal $vGGF Valor dos Gastos Gerais de Fabricação (GGF).
 * @pw_complex custoProducao
 */
class custoProducao{
	/**
	 * Valor da Mão de Obra Direta (MOD).
	 *
	 * @var decimal
	 */
	public $vMOD;
	/**
	 * Valor dos Gastos Gerais de Fabricação (GGF).
	 *
	 * @var decimal
	 */
	public $vGGF;
}

/**
 * Identificação do produto.
 *
 * @pw_element integer $idProduto Código interno de identificação do produto.<BR>(Interno, utilizado apenas na integração via API, não é exibido na tela).<BR>O conteúdo desse campo é o código interno do produto gerado pelo Omie.<BR>
 * @pw_element string $intProduto Código de integração do produto.<BR>(Interno, utilizado apenas na Integração via API, não aparece na tela).<BR>Utilize esse campo para informar o código utilizado no seu aplicativo quando incluir um produto no Omie. <BR>Assim, poderá utilizá-lo para resgatar as informações do produto desejado.<BR>Caso informe esse campo, não informe a tag nCodProd. Caso isso aconteça, o conteúdo dessa tag será desconsiderada.
 * @pw_element string $codProduto Código do produto.<BR><BR>Conforme é exibido na tela do cadastro do produto.<BR>
 * @pw_element string $descrProduto Descrição do produto.
 * @pw_element string $tipoProduto Tipo do Produto.
 * @pw_element integer $idFamilia Id da Familia.
 * @pw_element string $codFamilia Código da Familia.
 * @pw_element string $descrFamilia Descrição da Familia.
 * @pw_element string $unidProduto Unidade do produto.
 * @pw_element decimal $pesoLiqProduto Peso Líquido do produto em Kg.
 * @pw_element decimal $pesoBrutoProduto Peso Bruto do Produto em Kg.
 * @pw_complex ident
 */
class ident{
	/**
	 * Código interno de identificação do produto.<BR>(Interno, utilizado apenas na integração via API, não é exibido na tela).<BR>O conteúdo desse campo é o código interno do produto gerado pelo Omie.<BR>
	 *
	 * @var integer
	 */
	public $idProduto;
	/**
	 * Código de integração do produto.<BR>(Interno, utilizado apenas na Integração via API, não aparece na tela).<BR>Utilize esse campo para informar o código utilizado no seu aplicativo quando incluir um produto no Omie. <BR>Assim, poderá utilizá-lo para resgatar as informações do produto desejado.<BR>Caso informe esse campo, não informe a tag nCodProd. Caso isso aconteça, o conteúdo dessa tag será desconsiderada.
	 *
	 * @var string
	 */
	public $intProduto;
	/**
	 * Código do produto.<BR><BR>Conforme é exibido na tela do cadastro do produto.<BR>
	 *
	 * @var string
	 */
	public $codProduto;
	/**
	 * Descrição do produto.
	 *
	 * @var string
	 */
	public $descrProduto;
	/**
	 * Tipo do Produto.
	 *
	 * @var string
	 */
	public $tipoProduto;
	/**
	 * Id da Familia.
	 *
	 * @var integer
	 */
	public $idFamilia;
	/**
	 * Código da Familia.
	 *
	 * @var string
	 */
	public $codFamilia;
	/**
	 * Descrição da Familia.
	 *
	 * @var string
	 */
	public $descrFamilia;
	/**
	 * Unidade do produto.
	 *
	 * @var string
	 */
	public $unidProduto;
	/**
	 * Peso Líquido do produto em Kg.
	 *
	 * @var decimal
	 */
	public $pesoLiqProduto;
	/**
	 * Peso Bruto do Produto em Kg.
	 *
	 * @var decimal
	 */
	public $pesoBrutoProduto;
}

/**
 * Item da estrutura do produto.
 *
 * @pw_element integer $idMalha Id da Malha.
 * @pw_element string $intMalha Código de Integração da Malha.
 * @pw_element integer $idProdMalha Código interno de identificação do produto filho da estrutura.<BR>
 * @pw_element string $intProdMalha Código de integração do produto filho da estrutura.
 * @pw_element decimal $quantProdMalha Quantidade do item da estrutura do produto.
 * @pw_element decimal $percPerdaProdMalha Percentual de perda
 * @pw_element string $obsProdMalha Observações do item da estrutura do produto.
 * @pw_complex itemMalhaAlterar
 */
class itemMalhaAlterar{
	/**
	 * Id da Malha.
	 *
	 * @var integer
	 */
	public $idMalha;
	/**
	 * Código de Integração da Malha.
	 *
	 * @var string
	 */
	public $intMalha;
	/**
	 * Código interno de identificação do produto filho da estrutura.<BR>
	 *
	 * @var integer
	 */
	public $idProdMalha;
	/**
	 * Código de integração do produto filho da estrutura.
	 *
	 * @var string
	 */
	public $intProdMalha;
	/**
	 * Quantidade do item da estrutura do produto.
	 *
	 * @var decimal
	 */
	public $quantProdMalha;
	/**
	 * Percentual de perda
	 *
	 * @var decimal
	 */
	public $percPerdaProdMalha;
	/**
	 * Observações do item da estrutura do produto.
	 *
	 * @var string
	 */
	public $obsProdMalha;
}


/**
 * Item da estrutura do produto.
 *
 * @pw_element string $intMalha Código de Integração da Malha.
 * @pw_element integer $idProdMalha Código interno de identificação do produto filho da estrutura.<BR>
 * @pw_element string $intProdMalha Código de integração do produto filho da estrutura.
 * @pw_element decimal $quantProdMalha Quantidade do item da estrutura do produto.
 * @pw_element decimal $percPerdaProdMalha Percentual de perda
 * @pw_element string $obsProdMalha Observações do item da estrutura do produto.
 * @pw_complex itemMalhaIncluir
 */
class itemMalhaIncluir{
	/**
	 * Código de Integração da Malha.
	 *
	 * @var string
	 */
	public $intMalha;
	/**
	 * Código interno de identificação do produto filho da estrutura.<BR>
	 *
	 * @var integer
	 */
	public $idProdMalha;
	/**
	 * Código de integração do produto filho da estrutura.
	 *
	 * @var string
	 */
	public $intProdMalha;
	/**
	 * Quantidade do item da estrutura do produto.
	 *
	 * @var decimal
	 */
	public $quantProdMalha;
	/**
	 * Percentual de perda
	 *
	 * @var decimal
	 */
	public $percPerdaProdMalha;
	/**
	 * Observações do item da estrutura do produto.
	 *
	 * @var string
	 */
	public $obsProdMalha;
}


/**
 * Status do item da estrutura do produto.
 *
 * @pw_element integer $idProdMalha Código interno de identificação do produto filho da estrutura.<BR>
 * @pw_element string $intProdMalha Código de integração do produto filho da estrutura.
 * @pw_element integer $idMalha Id da Malha.
 * @pw_element string $intMalha Código de Integração da Malha.
 * @pw_element string $codStatus Código do status
 * @pw_element string $descrStatus Descrição do Status
 * @pw_complex itemMalhaStatus
 */
class itemMalhaStatus{
	/**
	 * Código interno de identificação do produto filho da estrutura.<BR>
	 *
	 * @var integer
	 */
	public $idProdMalha;
	/**
	 * Código de integração do produto filho da estrutura.
	 *
	 * @var string
	 */
	public $intProdMalha;
	/**
	 * Id da Malha.
	 *
	 * @var integer
	 */
	public $idMalha;
	/**
	 * Código de Integração da Malha.
	 *
	 * @var string
	 */
	public $intMalha;
	/**
	 * Código do status
	 *
	 * @var string
	 */
	public $codStatus;
	/**
	 * Descrição do Status
	 *
	 * @var string
	 */
	public $descrStatus;
}


/**
 * Itens da estrutura de produto.
 *
 * @pw_element integer $idMalha Id da Malha.
 * @pw_element string $intMalha Código de Integração da Malha.
 * @pw_element integer $idProdMalha Código interno de identificação do produto filho da estrutura.<BR>
 * @pw_element string $intProdMalha Código de integração do produto filho da estrutura.
 * @pw_element string $codProdMalha Código do produto.<BR><BR>Conforme é exibido na tela do cadastro do produto.<BR>
 * @pw_element string $descrProdMalha Descrição do produto.
 * @pw_element decimal $quantProdMalha Quantidade do item da estrutura do produto.
 * @pw_element string $unidProdMalha Unidade do produto.
 * @pw_element string $tipoProdMalha Tipo do Produto.
 * @pw_element integer $idFamMalha Id da Familia.
 * @pw_element string $codFamMalha Código da Familia.
 * @pw_element string $descrFamMalha Descrição da Familia.
 * @pw_element decimal $pesoLiqProdMalha Peso Líquido do produto em Kg.
 * @pw_element decimal $pesoBrutoProdMalha Peso Bruto do Produto em Kg.
 * @pw_element decimal $percPerdaProdMalha Percentual de perda
 * @pw_element string $obsProdMalha Observações do item da estrutura do produto.
 * @pw_element string $dIncProdMalha Data de Inclusão do item da estrutura do produto.
 * @pw_element string $hIncProdMalha Hora de Inclusão do item da estrutura do produto.
 * @pw_element string $uIncProdMalha Usuário da Inclusão do item da estrutura do produto.
 * @pw_element string $dAltProdMalha Data de Alteração do item da estrutura do produto.
 * @pw_element string $hAltProdMalha Hora de Alteração do item da estrutura do produto.
 * @pw_element string $uAltProdMalha Usuário da Alteração do item da estrutura do produto.
 * @pw_complex itens
 */
class itens{
	/**
	 * Id da Malha.
	 *
	 * @var integer
	 */
	public $idMalha;
	/**
	 * Código de Integração da Malha.
	 *
	 * @var string
	 */
	public $intMalha;
	/**
	 * Código interno de identificação do produto filho da estrutura.<BR>
	 *
	 * @var integer
	 */
	public $idProdMalha;
	/**
	 * Código de integração do produto filho da estrutura.
	 *
	 * @var string
	 */
	public $intProdMalha;
	/**
	 * Código do produto.<BR><BR>Conforme é exibido na tela do cadastro do produto.<BR>
	 *
	 * @var string
	 */
	public $codProdMalha;
	/**
	 * Descrição do produto.
	 *
	 * @var string
	 */
	public $descrProdMalha;
	/**
	 * Quantidade do item da estrutura do produto.
	 *
	 * @var decimal
	 */
	public $quantProdMalha;
	/**
	 * Unidade do produto.
	 *
	 * @var string
	 */
	public $unidProdMalha;
	/**
	 * Tipo do Produto.
	 *
	 * @var string
	 */
	public $tipoProdMalha;
	/**
	 * Id da Familia.
	 *
	 * @var integer
	 */
	public $idFamMalha;
	/**
	 * Código da Familia.
	 *
	 * @var string
	 */
	public $codFamMalha;
	/**
	 * Descrição da Familia.
	 *
	 * @var string
	 */
	public $descrFamMalha;
	/**
	 * Peso Líquido do produto em Kg.
	 *
	 * @var decimal
	 */
	public $pesoLiqProdMalha;
	/**
	 * Peso Bruto do Produto em Kg.
	 *
	 * @var decimal
	 */
	public $pesoBrutoProdMalha;
	/**
	 * Percentual de perda
	 *
	 * @var decimal
	 */
	public $percPerdaProdMalha;
	/**
	 * Observações do item da estrutura do produto.
	 *
	 * @var string
	 */
	public $obsProdMalha;
	/**
	 * Data de Inclusão do item da estrutura do produto.
	 *
	 * @var string
	 */
	public $dIncProdMalha;
	/**
	 * Hora de Inclusão do item da estrutura do produto.
	 *
	 * @var string
	 */
	public $hIncProdMalha;
	/**
	 * Usuário da Inclusão do item da estrutura do produto.
	 *
	 * @var string
	 */
	public $uIncProdMalha;
	/**
	 * Data de Alteração do item da estrutura do produto.
	 *
	 * @var string
	 */
	public $dAltProdMalha;
	/**
	 * Hora de Alteração do item da estrutura do produto.
	 *
	 * @var string
	 */
	public $hAltProdMalha;
	/**
	 * Usuário da Alteração do item da estrutura do produto.
	 *
	 * @var string
	 */
	public $uAltProdMalha;
}


/**
 * Alteração de item da estrutura do produto.
 *
 * @pw_element integer $idProduto Código interno de identificação do produto.<BR>(Interno, utilizado apenas na integração via API, não é exibido na tela).<BR>O conteúdo desse campo é o código interno do produto gerado pelo Omie.<BR>
 * @pw_element string $intProduto Código de integração do produto.<BR>(Interno, utilizado apenas na Integração via API, não aparece na tela).<BR>Utilize esse campo para informar o código utilizado no seu aplicativo quando incluir um produto no Omie. <BR>Assim, poderá utilizá-lo para resgatar as informações do produto desejado.<BR>Caso informe esse campo, não informe a tag nCodProd. Caso isso aconteça, o conteúdo dessa tag será desconsiderada.
 * @pw_element itemMalhaAlterarArray $itemMalhaAlterar Item da estrutura do produto.
 * @pw_complex malhaAlterarRequest
 */
class malhaAlterarRequest{
	/**
	 * Código interno de identificação do produto.<BR>(Interno, utilizado apenas na integração via API, não é exibido na tela).<BR>O conteúdo desse campo é o código interno do produto gerado pelo Omie.<BR>
	 *
	 * @var integer
	 */
	public $idProduto;
	/**
	 * Código de integração do produto.<BR>(Interno, utilizado apenas na Integração via API, não aparece na tela).<BR>Utilize esse campo para informar o código utilizado no seu aplicativo quando incluir um produto no Omie. <BR>Assim, poderá utilizá-lo para resgatar as informações do produto desejado.<BR>Caso informe esse campo, não informe a tag nCodProd. Caso isso aconteça, o conteúdo dessa tag será desconsiderada.
	 *
	 * @var string
	 */
	public $intProduto;
	/**
	 * Item da estrutura do produto.
	 *
	 * @var itemMalhaAlterarArray
	 */
	public $itemMalhaAlterar;
}

/**
 * Alteração de item da estrutura do produto.
 *
 * @pw_element integer $idProduto Código interno de identificação do produto.<BR>(Interno, utilizado apenas na integração via API, não é exibido na tela).<BR>O conteúdo desse campo é o código interno do produto gerado pelo Omie.<BR>
 * @pw_element string $intProduto Código de integração do produto.<BR>(Interno, utilizado apenas na Integração via API, não aparece na tela).<BR>Utilize esse campo para informar o código utilizado no seu aplicativo quando incluir um produto no Omie. <BR>Assim, poderá utilizá-lo para resgatar as informações do produto desejado.<BR>Caso informe esse campo, não informe a tag nCodProd. Caso isso aconteça, o conteúdo dessa tag será desconsiderada.
 * @pw_element string $codStatus Código do status
 * @pw_element string $descrStatus Descrição do Status
 * @pw_element itemMalhaStatusArray $itemMalhaStatus Status do item da estrutura do produto.
 * @pw_complex malhaAlterarResponse
 */
class malhaAlterarResponse{
	/**
	 * Código interno de identificação do produto.<BR>(Interno, utilizado apenas na integração via API, não é exibido na tela).<BR>O conteúdo desse campo é o código interno do produto gerado pelo Omie.<BR>
	 *
	 * @var integer
	 */
	public $idProduto;
	/**
	 * Código de integração do produto.<BR>(Interno, utilizado apenas na Integração via API, não aparece na tela).<BR>Utilize esse campo para informar o código utilizado no seu aplicativo quando incluir um produto no Omie. <BR>Assim, poderá utilizá-lo para resgatar as informações do produto desejado.<BR>Caso informe esse campo, não informe a tag nCodProd. Caso isso aconteça, o conteúdo dessa tag será desconsiderada.
	 *
	 * @var string
	 */
	public $intProduto;
	/**
	 * Código do status
	 *
	 * @var string
	 */
	public $codStatus;
	/**
	 * Descrição do Status
	 *
	 * @var string
	 */
	public $descrStatus;
	/**
	 * Status do item da estrutura do produto.
	 *
	 * @var itemMalhaStatusArray
	 */
	public $itemMalhaStatus;
}

/**
 * Consulta uma malha/estrutura de um produto.
 *
 * @pw_element integer $idProduto Código interno de identificação do produto.<BR>(Interno, utilizado apenas na integração via API, não é exibido na tela).<BR>O conteúdo desse campo é o código interno do produto gerado pelo Omie.<BR>
 * @pw_element string $intProduto Código de integração do produto.<BR>(Interno, utilizado apenas na Integração via API, não aparece na tela).<BR>Utilize esse campo para informar o código utilizado no seu aplicativo quando incluir um produto no Omie. <BR>Assim, poderá utilizá-lo para resgatar as informações do produto desejado.<BR>Caso informe esse campo, não informe a tag nCodProd. Caso isso aconteça, o conteúdo dessa tag será desconsiderada.
 * @pw_element string $codProduto Código do produto.<BR><BR>Conforme é exibido na tela do cadastro do produto.<BR>
 * @pw_complex malhaConsultarRequest
 */
class malhaConsultarRequest{
	/**
	 * Código interno de identificação do produto.<BR>(Interno, utilizado apenas na integração via API, não é exibido na tela).<BR>O conteúdo desse campo é o código interno do produto gerado pelo Omie.<BR>
	 *
	 * @var integer
	 */
	public $idProduto;
	/**
	 * Código de integração do produto.<BR>(Interno, utilizado apenas na Integração via API, não aparece na tela).<BR>Utilize esse campo para informar o código utilizado no seu aplicativo quando incluir um produto no Omie. <BR>Assim, poderá utilizá-lo para resgatar as informações do produto desejado.<BR>Caso informe esse campo, não informe a tag nCodProd. Caso isso aconteça, o conteúdo dessa tag será desconsiderada.
	 *
	 * @var string
	 */
	public $intProduto;
	/**
	 * Código do produto.<BR><BR>Conforme é exibido na tela do cadastro do produto.<BR>
	 *
	 * @var string
	 */
	public $codProduto;
}

/**
 * Resposta da solicitação de consulta da malha/estrutura de um produto.
 *
 * @pw_element ident $ident Identificação do produto.
 * @pw_element observacoes $observacoes Observações.
 * @pw_element custoProducao $custoProducao Custo de Produção.
 * @pw_element itensArray $itens Itens da estrutura de produto.
 * @pw_complex malhaConsultarResponse
 */
class malhaConsultarResponse{
	/**
	 * Identificação do produto.
	 *
	 * @var ident
	 */
	public $ident;
	/**
	 * Observações.
	 *
	 * @var observacoes
	 */
	public $observacoes;
	/**
	 * Custo de Produção.
	 *
	 * @var custoProducao
	 */
	public $custoProducao;
	/**
	 * Itens da estrutura de produto.
	 *
	 * @var itensArray
	 */
	public $itens;
}

/**
 * Observações.
 *
 * @pw_element string $obsRelevantes Observações (recomendações ou instruções) relevantes para a produção desse produto.
 * @pw_complex observacoes
 */
class observacoes{
	/**
	 * Observações (recomendações ou instruções) relevantes para a produção desse produto.
	 *
	 * @var string
	 */
	public $obsRelevantes;
}

/**
 * Exclusão de um item da estrutura de um produto.
 *
 * @pw_element integer $idProduto Código interno de identificação do produto.<BR>(Interno, utilizado apenas na integração via API, não é exibido na tela).<BR>O conteúdo desse campo é o código interno do produto gerado pelo Omie.<BR>
 * @pw_element string $intProduto Código de integração do produto.<BR>(Interno, utilizado apenas na Integração via API, não aparece na tela).<BR>Utilize esse campo para informar o código utilizado no seu aplicativo quando incluir um produto no Omie. <BR>Assim, poderá utilizá-lo para resgatar as informações do produto desejado.<BR>Caso informe esse campo, não informe a tag nCodProd. Caso isso aconteça, o conteúdo dessa tag será desconsiderada.
 * @pw_element integer $idMalha Id da Malha.
 * @pw_element string $intMalha Código de Integração da Malha.
 * @pw_complex malhaExcluirRequest
 */
class malhaExcluirRequest{
	/**
	 * Código interno de identificação do produto.<BR>(Interno, utilizado apenas na integração via API, não é exibido na tela).<BR>O conteúdo desse campo é o código interno do produto gerado pelo Omie.<BR>
	 *
	 * @var integer
	 */
	public $idProduto;
	/**
	 * Código de integração do produto.<BR>(Interno, utilizado apenas na Integração via API, não aparece na tela).<BR>Utilize esse campo para informar o código utilizado no seu aplicativo quando incluir um produto no Omie. <BR>Assim, poderá utilizá-lo para resgatar as informações do produto desejado.<BR>Caso informe esse campo, não informe a tag nCodProd. Caso isso aconteça, o conteúdo dessa tag será desconsiderada.
	 *
	 * @var string
	 */
	public $intProduto;
	/**
	 * Id da Malha.
	 *
	 * @var integer
	 */
	public $idMalha;
	/**
	 * Código de Integração da Malha.
	 *
	 * @var string
	 */
	public $intMalha;
}

/**
 * Exclusão de um item da estrutura do produto.
 *
 * @pw_element integer $idProduto Código interno de identificação do produto.<BR>(Interno, utilizado apenas na integração via API, não é exibido na tela).<BR>O conteúdo desse campo é o código interno do produto gerado pelo Omie.<BR>
 * @pw_element string $intProduto Código de integração do produto.<BR>(Interno, utilizado apenas na Integração via API, não aparece na tela).<BR>Utilize esse campo para informar o código utilizado no seu aplicativo quando incluir um produto no Omie. <BR>Assim, poderá utilizá-lo para resgatar as informações do produto desejado.<BR>Caso informe esse campo, não informe a tag nCodProd. Caso isso aconteça, o conteúdo dessa tag será desconsiderada.
 * @pw_element integer $idMalha Id da Malha.
 * @pw_element string $intMalha Código de Integração da Malha.
 * @pw_element string $codStatus Código do status
 * @pw_element string $descrStatus Descrição do Status
 * @pw_complex malhaExcluirResponse
 */
class malhaExcluirResponse{
	/**
	 * Código interno de identificação do produto.<BR>(Interno, utilizado apenas na integração via API, não é exibido na tela).<BR>O conteúdo desse campo é o código interno do produto gerado pelo Omie.<BR>
	 *
	 * @var integer
	 */
	public $idProduto;
	/**
	 * Código de integração do produto.<BR>(Interno, utilizado apenas na Integração via API, não aparece na tela).<BR>Utilize esse campo para informar o código utilizado no seu aplicativo quando incluir um produto no Omie. <BR>Assim, poderá utilizá-lo para resgatar as informações do produto desejado.<BR>Caso informe esse campo, não informe a tag nCodProd. Caso isso aconteça, o conteúdo dessa tag será desconsiderada.
	 *
	 * @var string
	 */
	public $intProduto;
	/**
	 * Id da Malha.
	 *
	 * @var integer
	 */
	public $idMalha;
	/**
	 * Código de Integração da Malha.
	 *
	 * @var string
	 */
	public $intMalha;
	/**
	 * Código do status
	 *
	 * @var string
	 */
	public $codStatus;
	/**
	 * Descrição do Status
	 *
	 * @var string
	 */
	public $descrStatus;
}

/**
 * Inclusão de item da estrutura do produto.
 *
 * @pw_element integer $idProduto Código interno de identificação do produto.<BR>(Interno, utilizado apenas na integração via API, não é exibido na tela).<BR>O conteúdo desse campo é o código interno do produto gerado pelo Omie.<BR>
 * @pw_element string $intProduto Código de integração do produto.<BR>(Interno, utilizado apenas na Integração via API, não aparece na tela).<BR>Utilize esse campo para informar o código utilizado no seu aplicativo quando incluir um produto no Omie. <BR>Assim, poderá utilizá-lo para resgatar as informações do produto desejado.<BR>Caso informe esse campo, não informe a tag nCodProd. Caso isso aconteça, o conteúdo dessa tag será desconsiderada.
 * @pw_element itemMalhaIncluirArray $itemMalhaIncluir Item da estrutura do produto.
 * @pw_complex malhaIncluirRequest
 */
class malhaIncluirRequest{
	/**
	 * Código interno de identificação do produto.<BR>(Interno, utilizado apenas na integração via API, não é exibido na tela).<BR>O conteúdo desse campo é o código interno do produto gerado pelo Omie.<BR>
	 *
	 * @var integer
	 */
	public $idProduto;
	/**
	 * Código de integração do produto.<BR>(Interno, utilizado apenas na Integração via API, não aparece na tela).<BR>Utilize esse campo para informar o código utilizado no seu aplicativo quando incluir um produto no Omie. <BR>Assim, poderá utilizá-lo para resgatar as informações do produto desejado.<BR>Caso informe esse campo, não informe a tag nCodProd. Caso isso aconteça, o conteúdo dessa tag será desconsiderada.
	 *
	 * @var string
	 */
	public $intProduto;
	/**
	 * Item da estrutura do produto.
	 *
	 * @var itemMalhaIncluirArray
	 */
	public $itemMalhaIncluir;
}

/**
 * Inclusão de item da estrutura do produto.
 *
 * @pw_element integer $idProduto Código interno de identificação do produto.<BR>(Interno, utilizado apenas na integração via API, não é exibido na tela).<BR>O conteúdo desse campo é o código interno do produto gerado pelo Omie.<BR>
 * @pw_element string $intProduto Código de integração do produto.<BR>(Interno, utilizado apenas na Integração via API, não aparece na tela).<BR>Utilize esse campo para informar o código utilizado no seu aplicativo quando incluir um produto no Omie. <BR>Assim, poderá utilizá-lo para resgatar as informações do produto desejado.<BR>Caso informe esse campo, não informe a tag nCodProd. Caso isso aconteça, o conteúdo dessa tag será desconsiderada.
 * @pw_element string $codStatus Código do status
 * @pw_element string $descrStatus Descrição do Status
 * @pw_element itemMalhaStatusArray $itemMalhaStatus Status do item da estrutura do produto.
 * @pw_complex malhaIncluirResponse
 */
class malhaIncluirResponse{
	/**
	 * Código interno de identificação do produto.<BR>(Interno, utilizado apenas na integração via API, não é exibido na tela).<BR>O conteúdo desse campo é o código interno do produto gerado pelo Omie.<BR>
	 *
	 * @var integer
	 */
	public $idProduto;
	/**
	 * Código de integração do produto.<BR>(Interno, utilizado apenas na Integração via API, não aparece na tela).<BR>Utilize esse campo para informar o código utilizado no seu aplicativo quando incluir um produto no Omie. <BR>Assim, poderá utilizá-lo para resgatar as informações do produto desejado.<BR>Caso informe esse campo, não informe a tag nCodProd. Caso isso aconteça, o conteúdo dessa tag será desconsiderada.
	 *
	 * @var string
	 */
	public $intProduto;
	/**
	 * Código do status
	 *
	 * @var string
	 */
	public $codStatus;
	/**
	 * Descrição do Status
	 *
	 * @var string
	 */
	public $descrStatus;
	/**
	 * Status do item da estrutura do produto.
	 *
	 * @var itemMalhaStatusArray
	 */
	public $itemMalhaStatus;
}

/**
 * Solicitação de Listagem de estruturas de produtos.
 *
 * @pw_element integer $nPagina Número da página que será listada.
 * @pw_element integer $nRegPorPagina Número de registros por página.
 * @pw_element string $cOrdenarPor Ordem de exibição do dados.<BR>Pode ser:<BR>CODIGO<BR>CODIGO_INTEGRACAO
 * @pw_element string $dIncProdMalhaIni Data de Inclusão do item da estrutura do produto.
 * @pw_element string $dIncProdMalhaFim Data de Inclusão do item da estrutura do produto.
 * @pw_element string $hIncProdMalhaIni Hora de Inclusão do item da estrutura do produto.
 * @pw_element string $hIncProdMalhaFim Hora de Inclusão do item da estrutura do produto.
 * @pw_element string $dAltProdMalhaIni Data de Alteração do item da estrutura do produto.
 * @pw_element string $dAltProdMalhaFim Data de Alteração do item da estrutura do produto.
 * @pw_element string $hAltProdMalhaIni Hora de Alteração do item da estrutura do produto.
 * @pw_element string $hAltProdMalhaFim Hora de Alteração do item da estrutura do produto.
 * @pw_complex malhaPesquisarRequest
 */
class malhaPesquisarRequest{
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
	 * Ordem de exibição do dados.<BR>Pode ser:<BR>CODIGO<BR>CODIGO_INTEGRACAO
	 *
	 * @var string
	 */
	public $cOrdenarPor;
	/**
	 * Data de Inclusão do item da estrutura do produto.
	 *
	 * @var string
	 */
	public $dIncProdMalhaIni;
	/**
	 * Data de Inclusão do item da estrutura do produto.
	 *
	 * @var string
	 */
	public $dIncProdMalhaFim;
	/**
	 * Hora de Inclusão do item da estrutura do produto.
	 *
	 * @var string
	 */
	public $hIncProdMalhaIni;
	/**
	 * Hora de Inclusão do item da estrutura do produto.
	 *
	 * @var string
	 */
	public $hIncProdMalhaFim;
	/**
	 * Data de Alteração do item da estrutura do produto.
	 *
	 * @var string
	 */
	public $dAltProdMalhaIni;
	/**
	 * Data de Alteração do item da estrutura do produto.
	 *
	 * @var string
	 */
	public $dAltProdMalhaFim;
	/**
	 * Hora de Alteração do item da estrutura do produto.
	 *
	 * @var string
	 */
	public $hAltProdMalhaIni;
	/**
	 * Hora de Alteração do item da estrutura do produto.
	 *
	 * @var string
	 */
	public $hAltProdMalhaFim;
}

/**
 * Resultado da pesquisa de estrutura de produtos.
 *
 * @pw_element integer $nPagina Número da página que será listada.
 * @pw_element integer $nTotPaginas Total de páginas encontradas.
 * @pw_element integer $nRegistros Número de registros por página.
 * @pw_element integer $nTotRegistros Total de registros encontrados.
 * @pw_element produtosEncontradosArray $produtosEncontrados Resultado da pesquisa de estrutura de produtos.
 * @pw_complex malhaPesquisarResponse
 */
class malhaPesquisarResponse{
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
	 * Resultado da pesquisa de estrutura de produtos.
	 *
	 * @var produtosEncontradosArray
	 */
	public $produtosEncontrados;
}

/**
 * Resultado da pesquisa de estrutura de produtos.
 *
 * @pw_element ident $ident Identificação do produto.
 * @pw_element observacoes $observacoes Observações.
 * @pw_element custoProducao $custoProducao Custo de Produção.
 * @pw_element itensArray $itens Itens da estrutura de produto.
 * @pw_complex produtosEncontrados
 */
class produtosEncontrados{
	/**
	 * Identificação do produto.
	 *
	 * @var ident
	 */
	public $ident;
	/**
	 * Observações.
	 *
	 * @var observacoes
	 */
	public $observacoes;
	/**
	 * Custo de Produção.
	 *
	 * @var custoProducao
	 */
	public $custoProducao;
	/**
	 * Itens da estrutura de produto.
	 *
	 * @var itensArray
	 */
	public $itens;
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