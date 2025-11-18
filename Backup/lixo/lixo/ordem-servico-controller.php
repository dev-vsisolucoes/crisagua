<?php

class OrdemServicoController implements DBAction {

    private $model;

    public function __construct($data) {

        $this->model = new OrdemServicoBO();

        $reflectionClass = new ReflectionClass($this->model);

        $properties = $reflectionClass->getParentClass()->getProperties();

        foreach ($properties as $property) {
            $property->setAccessible(true);
            $property->setValue($this->model, $data[$property->getName()]);
        }
        
    }

    public function add() {
        
        ManagerBO::beginTransaction();
        
        $ret = ManagerBO::add($this->model);
        
        if ($ret == null) {
            
        }

        if ($ret != null) {
            ManagerBO::rollBackTransaction();
        } else {
            ManagerBO::commitTransaction();
        }
        
        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
        
    }

    public function update() {
        
        $ret = ManagerBO::update($this->model, "SERAL_ID='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
        
    }

    public function delete() {
        
        $ret = ManagerBO::delete(OrdemServicoBO::class, "SERAL_ID='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($ret == null ? "OK" : $ret);
        
    }

    public function find() {
        
        $ret = ManagerBO::findByExpression(OrdemServicoBO::class, "SERAL_ID='" . $_REQUEST['code'] . "'");
        
        if ($ret != null) {
            
            $ret->clienteBO = ManagerBO::findByExpression(ParceiroBO::class, "AN_CODIGO='" . $ret->SERAL_CLIENTE_ID . "'");
            
             $ret->servicoBO = ManagerBO::findByExpression(ProdutoBO::class, "ESAO_COD_PRO='" . $ret->SERAL_SERVICO_ID . "'");
            
        }
        
        JSonUtilities::encode($ret != null ? "OK" : $ret, $ret);
        
    }

    public function enum() {
        
        $filter=$_REQUEST['filter']; 
        
        $expression = "";
        $expression .= "SELECT * ";
        $expression .= "FROM seral ";
        $expression .= "LEFT JOIN tban ON AN_CODIGO=SERAL_CLIENTE_ID ";
        $expression .= "LEFT JOIN esao ON ESAO_COD_PRO=SERAL_SERVICO_ID ";
        $expression .= "WHERE 1=1 " . (StringUtilities::isEmptyOrNull($filter) ? "" : " AND " . $filter);

        $ret = ManagerBO::getListBySelect($expression);
        
        JSonUtilities::encode(is_array($ret) ? "OK" : $ret, $ret);
        
    }
    
    public function faturar(){
        
        $cCliente = $_REQUEST['CLIENTE'];
        $regs = explode(",", $_REQUEST["REGS"]);
        
//        define("OMIE_APP_KEY", ManagerDAL::find(new ParametroBO(), "SYSAH_NOME='PARAM_0001'")->SYSAH_VALOR);
//        //define("OMIE_APP_KEY", "613179386820");
//        define("OMIE_APP_SECRET", ManagerDAL::find(new ParametroBO(), "SYSAH_NOME='PARAM_0002'")->SYSAH_VALOR);
//        //define("OMIE_APP_SECRET", "2192d73d5205af806c57b8bd81f3a622");     
        
        $_SESSION["OMIE_APP_KEY"] = CustomUtilities::getParameterValue("PARAM_0001");
        $_SESSION["OMIE_APP_SECRET"] = CustomUtilities::getParameterValue("PARAM_0002");

        //
        //OS
        //
        $ordemServicoClient = new OrdemServicoSoapClient();
        
//        $clientesCadastroSoapClient = new ClientesCadastroSoapClient();
//        
//        $clientes_cadastro_chave = new clientes_cadastro_chave();
//        $clientes_cadastro_chave->codigo_cliente_omie = $cCliente;
//        
//        $cliente = $clientesCadastroSoapClient->ConsultarCliente($clientes_cadastro_chave);        
        
        $osCadastro = new osCadastro();

        //
        // Cabecalho
        //
        $cabecalho = new Cabecalho();
        $cabecalho->cCodIntOS = NumberUtilities::parseInt($cCliente) + (int)(rand() * 1000);
        //$cabecalho->nCodOS = "";
        //$cabecalho->cNumOS = "";
//        $cabecalho->cCodIntCli = $cliente->codigo_cliente_integracao;
        //$cabecalho->nCodCli = $cliente->codigo_cliente_omie;
        $cabecalho->nCodCli = $cCliente;
        //$cabecalho->dDtPrevisao = "";
        $cabecalho->cEtapa = "10";
        //$cabecalho->nCodVend = "";
        $cabecalho->nQtdeParc = "1";
        //$cabecalho->cCodParc = "";

        $osCadastro->Cabecalho = $cabecalho;
        
        //
        // Informacoes adicionais
        //
        $informacoesAdicionais = new InformacoesAdicionais();
        //$informacoesAdicionais->cCodCateg = "1.01.02";
        $informacoesAdicionais->cCodCateg = ManagerDAL::find(new ParametroBO(), "SYSAH_NOME='PARAM_0003'")->SYSAH_VALOR;
        //$informacoesAdicionais->nCodCC = "361344011";
        $informacoesAdicionais->nCodCC = ManagerDAL::find(new ParametroBO(), "SYSAH_NOME='PARAM_0004'")->SYSAH_VALOR;
        //$informacoesAdicionais->cCidPrestServ = "SAO PAULO (SP)";
        //$informacoesAdicionais->cCidPrestServ = "SAO PAULO (SP)";

        $osCadastro->InformacoesAdicionais = $informacoesAdicionais;        
        
        //Lista de itens
        //List<ServicosPrestados> servicosPrestados = new List<ServicosPrestados>();
        $servicosPrestados = array();
        
        foreach ($regs as $reg){
            
            $ordemServicoBO = ManagerDAL::find(new OrdemServicoBO(), "SERAL_ID='" . $reg . "'");
            
            $produtoBO = ManagerDAL::find(new ProdutoBO(), "ESAO_COD_PRO='" . $ordemServicoBO->SERAL_SERVICO_ID . "'");
            
            //
            // Servicos
            //
            $servicosPrestado = new ServicosPrestados();
            
            //$servicosPrestado->nCodServico = "";
            $servicosPrestado->cTribServ = $produtoBO->ESAO_CTRIB_SERV;
            $servicosPrestado->cCodServMun = $produtoBO->ESAO_CCOD_SERV_MUN;
            $servicosPrestado->cCodServLC116 = $produtoBO->ESAO_CCOD_SERV_LC116;
            //$servicosPrestado->nQtdeSpecified = true;
            $servicosPrestado->nQtde = 1;
            //$servicosPrestado->nValUnitSpecified = true;
            $servicosPrestado->nValUnit = $ordemServicoBO->SERAL_VALOR;
            $servicosPrestado->cDescServ = "Serviços prestados ref. a OS.: " . $ordemServicoBO->SERAL_NUMERO;
            $servicosPrestado->cRetemISS = $produtoBO->ESAO_CRET_ISS;
            //$servicosPrestado->cDadosAdicItem = "Serviços prestados";
            //$servicosPrestado->cNbs = "";    
            
            //
            // impostos
            // 
            $impostos = new impostos();
            
            //
            // ISS
            // 
            //$servicosPrestado.cRetemISS = cRetemISS;
            //impostos.cFixarISS = cFixarISS;
            //impostos.nAliqISSSpecified = true;
            $impostos->nAliqISS = $produtoBO->ESAO_NALIQ_ISS;
            $impostos->cRetISS = $produtoBO->ESAO_CRET_ISS;
            //impostos.nBaseISSSpecified = true;
            //impostos.nBaseISS = nBaseISS;
            //impostos.nTotDeducaoSpecified = true;
            //impostos.nTotDeducao = 0;
            //impostos.nValorISSSpecified = true;
            //impostos.nValorISS = nValorISS;
            
            //
            // PIS
            // 
            //impostos.cFixarPIS = cFixarPIS;
            $impostos->nAliqPIS = $produtoBO->ESAO_NALIQ_PIS;
            $impostos->cRetemPIS = $produtoBO->ESAO_CRET_PIS;
            //impostos.nAliqPISSpecified = true;
            //impostos.nValorPISSpecified = true;
            //impostos.nValorPIS = nValorPIS;

            //
            // COFINS
            //
            $impostos->nAliqCOFINS = $produtoBO->ESAO_NALIQ_COFINS;
            $impostos->cRetemCOFINS = $produtoBO->ESAO_CRET_COFINS;
            //impostos.cFixarCOFINS = cFixarCOFINS;
            //impostos.cRetemCOFINS = cRetemCOFINS;
            //impostos.nAliqCOFINSSpecified = true;
            //impostos.nAliqCOFINS = nAliqCOFINS;
            //impostos.nValorCOFINSSpecified = true;
            //impostos.nValorCOFINS = nValorCOFINS;

            //
            // CSLL
            //
            $impostos->nAliqCSLL = $produtoBO->ESAO_NALIQ_CSLL;
            $impostos->cRetemCSLL = $produtoBO->ESAO_CRET_CSLL;
            //impostos.cFixarCSLL = cFixarCSLL;
            //impostos.cRetemCSLL = cRetemCSLL;
            //impostos.nAliqCSLLSpecified = true;
            //impostos.nAliqCSLL = nAliqCSLL;
            //impostos.nValorCSLLSpecified = true;
            //impostos.nValorCSLL = nValorCSLL;

            //
            // IR
            // 
            $impostos->nAliqIR = $produtoBO->ESAO_NALIQ_IR;
            $impostos->cRetemIR = $produtoBO->ESAO_CRET_IR;
            //impostos.cFixarIRRF = cFixarIRRF;
            //impostos.cRetemIRRF = cRetemIRRF;
            //impostos.nAliqIRRFSpecified = true;
            //impostos.nAliqIRRF = nAliqIRRF;
            //impostos.nValorIRRFSpecified = true;
            //impostos.nValorIRRF = nValorIRRF;
            
            //
            // INSS
            // 
            $impostos->nAliqINSS = $produtoBO->ESAO_NALIQ_INSS;
            $impostos->cRetemINSS = $produtoBO->ESAO_CRET_INSS;            
            $impostos->nRedBaseINSS = $produtoBO->ESAO_NRED_BASE_INSS; 

            $servicosPrestado->impostos = $impostos;              
            
            $servicosPrestados[] = $servicosPrestado;
        }
        
        $osCadastro->ServicosPrestados = $servicosPrestados;            
        
        //
        //
        //
        try{
            
            $osStatus = $ordemServicoClient->IncluirOS($osCadastro);
            
            if($osStatus->cCodStatus != 0){
                $ret = $osStatus->cDescStatus;
            }
            
            if($ret == null){
                
                ManagerBO::beginTransaction();
                
                foreach ($regs as $reg){
                    
                    $ordemServicoBO = ManagerDAL::find(new OrdemServicoBO(), "SERAL_ID='" . $reg . "'");
                    $ordemServicoBO->SERAL_STATUS = "EN";
                    
                    $ret = ManagerDAL::update($ordemServicoBO, "SERAL_ID='" . $reg . "'");
                    
                    if($ret != null){
                        break;
                    }
                }
                
                if ($ret != null) {
                    ManagerBO::rollBackTransaction();
                } else {
                    ManagerBO::commitTransaction();
                }                
            }
            
        } catch (SoapFault $ex) {
            $ret = $ex->getMessage();
        }

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
        
        ////Parcelas
        //Parcelas parcela = new Parcelas();
        //parcela.dDtVenc = DateTime.Parse(dueDate).ToString("dd/MM/yyyy");
        //parcela.nParcela = "1";
        //parcela.nValorSpecified = true;
        //parcela.nValor = total;
        //parcela.nPercentualSpecified = true;
        //parcela.nPercentual = 100;

        //osCadastro.Parcelas = new Parcelas[] { parcela };

        //Impostos
        //

        //String tipo = covenant.CompanyList[0].Tipo;
        //decimal valorBase = total;


    }

    public function autocomplete() {
        
    }

}



            
            
            
            
        //String cRetemISS = "N";
        //String cFixarISS = "N";
        //decimal nAliqISS = 0;
        //decimal nBaseISS = 0;
        //decimal nValorISS = 0;

        //String cFixarPIS = "N";
        //String cRetemPIS = "N";
        //decimal nAliqPIS = 0;
        //decimal nValorPIS = 0;

        //String cFixarCOFINS = "N";
        //String cRetemCOFINS = "N";
        //decimal nAliqCOFINS = 0;
        //decimal nValorCOFINS = 0;

        //String cFixarCSLL = "N";
        //String cRetemCSLL = "N";
        //decimal nAliqCSLL = 0;
        //decimal nValorCSLL = 0;

        //String cFixarIRRF = "N";
        //String cRetemIRRF = "N";
        //decimal nAliqIRRF = 0;
        //decimal nValorIRRF = 0;

        //if (tipo.Equals("1")) //Tomador
        //{
        //    //1)	ATÉ R$ 217,24 – RETER ISS(5 %)
        //    //2)	DE R$ 217,25 A R$ 688,00 – RETER ISS(5 %), PIS(0, 65 %), COFINS(3, 0 %), CSLL(1 %) -> (9, 65 %) 
        //    //3)	A PARTIR DE R$ 668,01 – RETER ISS(5 %), PIS(0, 65 %), COFINS(3, 0 %), CSLL(1 %), IR(1, 5 %) -> (11, 15 %) 

        //    if (valorBase <= 217.24m)
        //    {
        //        cRetemISS = "S";
        //        cFixarISS = "S";
        //        nAliqISS = 5m;
        //        nBaseISS = valorBase;
        //        nValorISS = valorBase * (nAliqISS / 100);
        //    }
        //    else if (valorBase > 217.24m && valorBase <= 688.00m)
        //    {
        //        cRetemISS = "S";
        //        cFixarISS = "S";
        //        nAliqISS = 5m;
        //        nBaseISS = valorBase;
        //        nValorISS = valorBase * (nAliqISS / 100);

        //        cFixarPIS = "S";
        //        cRetemPIS = "S";
        //        nAliqPIS = 0.65m;
        //        nValorPIS = valorBase * (nAliqPIS / 100);

        //        cFixarCOFINS = "S";
        //        cRetemCOFINS = "S";
        //        nAliqCOFINS = 3m;
        //        nValorCOFINS = valorBase * (nAliqCOFINS / 100);

        //        cFixarCSLL = "S";
        //        cRetemCSLL = "S";
        //        nAliqCSLL = 1m;
        //        nValorCSLL = valorBase * (nAliqCSLL / 100);
        //    }
        //    else
        //    {
        //        cRetemISS = "S";
        //        cFixarISS = "S";
        //        nAliqISS = 5m;
        //        nBaseISS = valorBase;
        //        nValorISS = valorBase * (nAliqISS / 100);

        //        cFixarPIS = "S";
        //        cRetemPIS = "S";
        //        nAliqPIS = 0.65m;
        //        nValorPIS = valorBase * (nAliqPIS / 100);

        //        cFixarCOFINS = "S";
        //        cRetemCOFINS = "S";
        //        nAliqCOFINS = 3m;
        //        nValorCOFINS = valorBase * (nAliqCOFINS / 100);

        //        cFixarCSLL = "S";
        //        cRetemCSLL = "S";
        //        nAliqCSLL = 1m;
        //        nValorCSLL = valorBase * (nAliqCSLL / 100);

        //        cFixarIRRF = "S";
        //        cRetemIRRF = "S";
        //        nAliqIRRF = 1.5m;
        //        nValorIRRF = valorBase * (nAliqIRRF / 100);
        //    }
        //}
        //else if (tipo.Equals("2")) //Prestador
        //{
        //    //1)	ATÉ R$ 217,24 – NÃO RETER NADA
        //    //2)	DE R$ 217,25 A R$ 688,00 – RETER PIS(0, 65 %), COFINS(3, 0 %), CSLL (1 %) - (4, 65 %)
        //    //3)	A PARTIR DE R$ 668,01 – RETER PIS, COFINS, CSLL, IR (1, 5 %) -(6,15 %)

        //    if (valorBase <= 217.24m)
        //    {
        //        //NÃO DESTACAR, NEM RETER NADA
        //    }
        //    else if (valorBase > 217.24m && valorBase <= 688.00m)
        //    {
        //        cFixarPIS = "S";
        //        cRetemPIS = "S";
        //        nAliqPIS = 0.65m;
        //        nValorPIS = valorBase * (nAliqPIS / 100);

        //        cFixarCOFINS = "S";
        //        cRetemCOFINS = "S";
        //        nAliqCOFINS = 3m;
        //        nValorCOFINS = valorBase * (nAliqCOFINS / 100);

        //        cFixarCSLL = "S";
        //        cRetemCSLL = "S";
        //        nAliqCSLL = 1m;
        //        nValorCSLL = valorBase * (nAliqCSLL / 100);
        //    }
        //    else
        //    {
        //        cFixarPIS = "S";
        //        cRetemPIS = "S";
        //        nAliqPIS = 0.65m;
        //        nValorPIS = valorBase * (nAliqPIS / 100);

        //        cFixarCOFINS = "S";
        //        cRetemCOFINS = "S";
        //        nAliqCOFINS = 3m;
        //        nValorCOFINS = valorBase * (nAliqCOFINS / 100);

        //        cFixarCSLL = "S";
        //        cRetemCSLL = "S";
        //        nAliqCSLL = 1m;
        //        nValorCSLL = valorBase * (nAliqCSLL / 100);

        //        cFixarIRRF = "S";
        //        cRetemIRRF = "S";
        //        nAliqIRRF = 1.5m;
        //        nValorIRRF = valorBase * (nAliqIRRF / 100);
        //    }
        //}
        //else //nao definido, associacao
        //{
        //    //NÃO DESTACAR, NEM RETER NADA
        //}