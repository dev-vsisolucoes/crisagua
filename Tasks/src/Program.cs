using System.Data;
using VSIntegra.Framework.v6008.Core;
using VSIntegra.Framework.v6008.Core.Exceptions;
using VSIntegra.Framework.v6008.Model.Custom;
using VSIntegra.Framework.v6008.Provider;
using VSIntegra.Framework.v6008.Provider.Omie;
using VSIntegra.Framework.v6008.Provider.Omie.Model;

namespace CrisAgua.Tasks
{
    class Program : TaskBase
    {
        //
        // Para debug
        // 
        private static void Main()
        {
            const string API_KEY = "066b1186-a539-45a7-84a3-b0df0064006b";

            TaskBase task = new Program();
            task.ApiKey = API_KEY;
            task.IsRunning = true;
            task.DebugMode = true;

            TaskService taskService = new TaskService(task);
            taskService.Execute();

            Console.WriteLine($"{GetCurrentAssemblyName()} inicializado");
            Console.WriteLine($"{GetCurrentAssemblyName()} pressione qualquer tecla para fechar");

            Console.ReadLine();
        }

        /// <summary>
        /// PUBLICADO
        /// </summary>
        public void TaskMonitorarPedidosVSIntegra()
        {
            Log("TaskMonitorarPedidosVSIntegra iniciado...");

            try
            {
                // Isso é importante, pois esta usando um banco diferente para essa automacao
                Store = "12";

                OmieProvider omieProvider = GetProvider<OmieProvider>("72f13ff2-a861-4bdc-915d-b0df00643ccf");

                IEnumerable<PedidoBO> pedidoListBO = BusinessObjectManager.ListByFilter<PedidoBO>(
                    $"BP_FILIAL={Store} " +
                    $"AND BP_STATUS IN('01') " +
                    // $"AND BP_STATUS IN('01','02','03') " +
                    $"ORDER BY BP_CODIGO DESC"
                );

                foreach (PedidoBO pedidoBO in pedidoListBO)
                {
                    // Caso o servico de automação não esteja rodando
                    if (!IsRunning)
                    {
                        throw new ValidationException("Automação foi parada");
                    }

                    //    pedido_venda_produto_response pedido_venda_produto_response = new pedido_venda_produto_response();

                    object ret = null;
                    string status = pedidoBO.BP_STATUS;
                    string statusMotivo = pedidoBO.BP_STATUS_MOTIVO;
                    string numeroPedido = ToString(pedidoBO.BP_NUM_PED);
                    string cPed = ToString(pedidoBO.BP_CODIGO);
                    DateTime dataPrevisao = ToDate(pedidoBO.BP_DT_EMISSAO);

                    if (status.Equals("01"))
                    {
                        //if (
                        //!cPed.Equals("61089") 
                        //)
                        //{
                        //    continue;
                        //}

                        //    pvpConsultarResponse pvpConsultarResponse = new pvpConsultarResponse();

                        //    pedido_venda_produto pedido_venda_produto = new pedido_venda_produto();
                        OmiePedidoVenda pedido_venda_produto = new OmiePedidoVenda();

                        //    cabecalho cabecalho = new cabecalho();
                        OmiePedidoVendaCabecalho cabecalho = new OmiePedidoVendaCabecalho();

                        string parcela = "";

                        bool pedidoEncontrado = false;

                        ProviderResult providerResult;

                        try
                        {
                            pedidoBO.BP_STATUS_MOTIVO = "Em processamento";

                            ret = BusinessObjectManager.Update<PedidoBO>(pedidoBO);

                            if (ret != null)
                            {
                                continue;
                                //throw new Exception(ret.ToString());
                            }

                            long now = DateTime.Now.Ticks;
                            now += DateTime.Now.Ticks;

                            int seed = (int)(now & int.MaxValue);
                            Random random = new Random(seed);

                            int cIntegracao = random.Next();

                            //cabecalho.codigo_pedido_integracao = ToString(cIntegracao);
                            cabecalho.CodigoPedidoIntegracao = ToString(cIntegracao);

                            //List<det> detList = new List<det>();
                            List<OmiePedidoVendaDet> detList = new List<OmiePedidoVendaDet>();

                            //        pvpConsultarRequest pvpConsultarRequest = new pvpConsultarRequest();
                            OmieProviderParam omieProviderParam = new OmieProviderParam();

                            if (!string.IsNullOrWhiteSpace(numeroPedido))
                            {
                                //            pvpConsultarRequest.numero_pedido = numeroPedido;
                                omieProviderParam.NumeroPedido = numeroPedido;

                                //            pvpConsultarResponse = pedidoVendaProdutoSoapClient.ConsultarPedido(pvpConsultarRequest);
                                providerResult = omieProvider.Get<OmiePedidoVenda>(omieProviderParam);

                                if (providerResult.Status == ProviderResultEnum.INTERNAL_SERVER_ERROR)
                                {
                                    throw new GeneralException(providerResult.Message);
                                }

                                //            pedido_venda_produto = pvpConsultarResponse.pedido_venda_produto;
                                pedido_venda_produto = (OmiePedidoVenda)providerResult.Detail;

                                if (pedido_venda_produto != null)
                                {
                                    //
                                    // Excluir os itens
                                    //
                                    //if (pedido_venda_produto.det != null)
                                    if (pedido_venda_produto.Det != null)
                                    {
                                        //List<det> dets = new List<det>(pedido_venda_produto.det);
                                        List<OmiePedidoVendaDet> dets = new List<OmiePedidoVendaDet>(pedido_venda_produto.Det);

                                        //foreach (det item in dets)
                                        foreach (OmiePedidoVendaDet item in dets)
                                        {
                                            item.Produto.TipoDesconto = null;
                                            item.Produto.ValorDesconto = null;
                                            item.Produto.PercentualDesconto = null;
                                            item.Produto.ValorTotal = 0;

                                            //if (string.IsNullOrEmpty(item.ide.codigo_item_integracao))
                                            if (string.IsNullOrEmpty(item.Ide.CodigoItemIntegracao))
                                            {
                                                //item.ide.codigo_item_integracao = item.ide.codigo_item;
                                                item.Ide.CodigoItemIntegracao = ToString(item.Ide.CodigoItem);
                                            }

                                            item.Ide.AcaoItem = "E";

                                            detList.Add(item);
                                        }
                                    }

                                    //cabecalho = pedido_venda_produto.cabecalho;
                                    cabecalho = pedido_venda_produto.Cabecalho;

                                    //string etapaPedido = cabecalho.etapa;
                                    string etapaPedido = ToString(cabecalho.Etapa);

                                    if (etapaPedido.Equals("60"))
                                    {
                                        throw new DiscardedException(etapaPedido);
                                    }

                                    //10, 20, 30, 40, 50, 70 ou 80

                                    //DateTime dataPrevisaoOmie = ToDate(pedido_venda_produto.cabecalho.data_previsao + " 00:00:00");
                                    DateTime dataPrevisaoOmie = ToDate(pedido_venda_produto.Cabecalho.DataPrevisao + " 00:00:00");

                                    //
                                    // atualiza a data das parcelas
                                    //
                                    if (dataPrevisaoOmie != dataPrevisao)
                                    {
                                        if (ToString(pedidoBO.BP_COD_COND_PGTO).Equals(pedido_venda_produto.Cabecalho.CodigoParcela))
                                        {
                                            pedido_venda_produto.ListaParcelas = null;

                                            pedido_venda_produto.Cabecalho.NumeroPedido = null;
                                            pedido_venda_produto.InformacoesAdicionais = null;

                                            pedido_venda_produto.Cabecalho.CodigoParcela = "Z52";

                                            pedido_venda_produto.Cabecalho.DataPrevisao = dataPrevisao.ToString("dd/MM/yyyy");
                                            pedido_venda_produto.Det = null;

                                            //pedido_venda_produto_response = pedidoVendaProdutoSoapClient.AlterarPedidoVenda(pedido_venda_produto);

                                            //if (!pedido_venda_produto_response.codigo_status.Equals("0"))
                                            //{
                                            //    throw new Exception(pedido_venda_produto_response.descricao_status);
                                            //}

                                            ////Thread.Sleep(1000 * 60);

                                            ////pvpConsultarResponse = pedidoVendaProdutoSoapClient.ConsultarPedido(pvpConsultarRequest);

                                            ////pedido_venda_produto = pvpConsultarResponse.pedido_venda_produto;

                                            ////Thread.Sleep(1000 * 60);

                                            providerResult = omieProvider.Put(pedido_venda_produto);

                                            if (providerResult.Status == ProviderResultEnum.INTERNAL_SERVER_ERROR)
                                            {
                                                throw new GeneralException(providerResult.Message);
                                            }

                                            pedido_venda_produto = (OmiePedidoVenda)providerResult.Detail;
                                        }
                                    }

                                    cabecalho.DataPrevisao = dataPrevisao.ToString("dd/MM/yyyy");

                                    cabecalho.NumeroPedido = null;
                                    cabecalho.QtdeParcelas = null;
                                    cabecalho.ValorDescontoPedido = null;

                                    pedido_venda_produto.TotalPedido.ValorDescontos = null;
                                    pedido_venda_produto.TotalPedido.BaseCalculoIcms = null;
                                    pedido_venda_produto.TotalPedido.ValorMercadorias = null;
                                    pedido_venda_produto.TotalPedido.BaseCalculoSt = null;
                                    pedido_venda_produto.TotalPedido.ValorTotalPedido = null;

                                    pedido_venda_produto.Frete.OutrasDespesas = null;
                                    pedido_venda_produto.Frete.ValorFrete = null;

                                    pedido_venda_produto.ListaParcelas = null;

                                    //if (pedido_venda_produto.det != null)
                                    //{
                                    //    List<det> dets = new List<det>(pedido_venda_produto.det);

                                    //    foreach (det item in dets)
                                    //    {                                       

                                    //        item.ide.acao_item = "E";

                                    //        detList.Add(item);
                                    //    }
                                    //}

                                    pedidoEncontrado = true;
                                }
                            }
                            else
                            {
                                cabecalho.Etapa = 10;
                            }

                            cabecalho.CodigoCliente = ToLong(pedidoBO.BP_COD_CLI_FOR);
                            cabecalho.DataPrevisao = dataPrevisao.ToString("dd/MM/yyyy");
                            cabecalho.CodigoParcela = ToString(pedidoBO.BP_COD_COND_PGTO);
                            cabecalho.CodigoCenarioImpostos = ToString(pedidoBO.BP_TIPO_CAD).Equals("O") ? 1367804403 : 1360538014;

                            cabecalho.ValorDescontoPedido = 0;
                            //cabecalho.valor_desconto_pedidoSpecified = true;

                            if (ToDecimal(pedidoBO.BP_VL_DESC) > 0)
                            {
                                cabecalho.ValorDescontoPedido = ToDecimal(pedidoBO.BP_VL_DESC);
                                //cabecalho.valor_desconto_pedidoSpecified = true;
                                cabecalho.TipoDescontoPedido = "V";
                            }

                            //
                            // Busca Cliente
                            //
                            ParceiroBO parceiroBO = BusinessObjectManager.FindByFilter<ParceiroBO>(
                                $"AN_FILIAL='{pedidoBO.BP_FILIAL}' AND AN_CODIGO={pedidoBO.BP_COD_CLI_FOR}"
                            );

                            bool found = parceiroBO != null;

                            if (!found)
                            {
                                throw new Exception("Cliente não encontrado");
                            }

                            //
                            // informacoes adicionais
                            //
                            string numeroPedidoCliente = string.IsNullOrWhiteSpace(ToString(pedidoBO.BP_PED_CLI)) ? null : ToString(pedidoBO.BP_PED_CLI);
                            string observacoesNota = $" Número do pedido do cliente: {numeroPedidoCliente}";

                            //informacoes_adicionais informacoes_adicionais = new informacoes_adicionais();
                            OmiePedidoVendaInformacoesAdicionais informacoes_adicionais = new OmiePedidoVendaInformacoesAdicionais();
                            informacoes_adicionais.CodigoCategoria = "1.01.01";
                            informacoes_adicionais.CodigoContaCorrente = ToLong(pedidoBO.BP_COD_FORMA_PGTO);
                            informacoes_adicionais.Contato = ToString(parceiroBO.Contato);
                            informacoes_adicionais.UtilizarEmails = ToString(parceiroBO.Email);
                            //informacoes_adicionais.DadosAdicionaisNf = ToString(pedidoBO.BP_OBS_NF);
                            informacoes_adicionais.DadosAdicionaisNf = numeroPedidoCliente != null ? ToString(pedidoBO.BP_OBS_NF).Replace(observacoesNota, "") + $" Número do pedido do cliente: {numeroPedidoCliente}" : ToString(pedidoBO.BP_OBS_NF);
                            informacoes_adicionais.CodVendedor = ToLong(pedidoBO.BP_COD_COMP_VEND);
                            informacoes_adicionais.NumeroPedidoCliente = pedidoBO.BP_PED_CLI;

                            OmiePedidoVendaFrete frete = new OmiePedidoVendaFrete();
                            frete.CodigoTransportadora = ToLong(pedidoBO.BP_COD_TRANSP);
                            frete.QuantidadeVolumes = ToLong(pedidoBO.BP_VOLUMES);

                            frete.ValorFrete = 0;
                            //frete.valor_freteSpecified = true;

                            if (ToDecimal(pedidoBO.BP_VL_FRETE) > 0)
                            {
                                //frete.valor_freteSpecified = true;
                                frete.ValorFrete = ToDecimal(pedidoBO.BP_VL_FRETE);
                            }

                            if (!String.IsNullOrWhiteSpace(ToString(pedidoBO.BP_TP_FRETE)))
                            {
                                frete.Modalidade = ToString(pedidoBO.BP_TP_FRETE);
                            }

                            frete.Modalidade = ToString(pedidoBO.BP_TP_FRETE).Equals("9") ? "0"
                                            : String.IsNullOrWhiteSpace(ToString(pedidoBO.BP_TP_FRETE)) ? "0"
                                            : ToString(pedidoBO.BP_TP_FRETE);


                            frete.OutrasDespesas = 0;
                            //frete.outras_despesasSpecified = true;

                            if (ToDecimal(pedidoBO.BP_VL_OUT_DESP) > 0)
                            {
                                frete.OutrasDespesas = ToDecimal(pedidoBO.BP_VL_OUT_DESP);
                                //frete.outras_despesasSpecified = true;
                            }

                            //frete.peso_liquidoSpecified = true;
                            frete.PesoLiquido = ToFloat(pedidoBO.BP_PESO_LIQUIDO);

                            //frete.peso_brutoSpecified = true;
                            frete.PesoBruto = ToFloat(pedidoBO.BP_PESO_BRUTO);

                            List<OmiePedidoVendaDet> detList2 = new List<OmiePedidoVendaDet>();

                            DataTable dataTable2 = BusinessObjectManager.DataAccessManager.ExecuteDataTable(
                                "SELECT * " +
                                "FROM tbbq " +
                                "INNER JOIN esao ON ESAO_FILIAL=BQ_FILIAL AND ESAO_COD_PRO=BQ_COD_PRODUTO " +
                                //"WHERE BQ_COD_PED=@BQ_COD_PED",
                                $"WHERE BQ_COD_PED='{pedidoBO.BP_CODIGO}'",
                                //new MySqlParameter[]{
                                //    new MySqlParameter("BQ_COD_PED", pedidoBO.BP_CODIGO)
                                //}
                                null
                            );

                            foreach (DataRow row2 in dataTable2.Rows)
                            {
                                OmiePedidoVendaDetProduto produto = new OmiePedidoVendaDetProduto();
                                produto.CodigoProduto = ToLong(row2["ESAO_COD_PRO"]);
                                //produto.quantidadeSpecified = true;
                                produto.Quantidade = ToFloat(row2["BQ_QTD_TOTAL"]);
                                //produto.valor_unitarioSpecified = true;
                                produto.ValorUnitario = ToDecimal(row2["BQ_PRC_UNIT"]);
                                //produto.TipoDesconto = "V";
                                //produto.ValorDesconto = 0;

                                OmiePedidoVendaDet det = new OmiePedidoVendaDet();

                                OmiePedidoVendaDetIde ide = new OmiePedidoVendaDetIde();
                                ide.CodigoItem = ToLong(row2["ESAO_COD_PRO"]);
                                //ide.codigo_item_integracao = ToString(row2["ESAO_COD_PRO"]) + ToString(row2["BQ_ITEM"]);
                                ide.CodigoItemIntegracao = ToString(row2["ESAO_COD_PRO"]);

                                OmiePedidoVendaDetInfAdic inf_adic = new OmiePedidoVendaDetInfAdic();
                                inf_adic.NaoGerarFinanceiro = "N";
                                inf_adic.NaoMovimentarEstoque = "N";

                                det.Ide = ide;
                                det.Produto = produto;
                                det.InfAdic = inf_adic;

                                if (!IsNullOrEmpty(row2["BQ_OBS"]))
                                {
                                    OmiePedidoVendaDetObservacao observacao = new OmiePedidoVendaDetObservacao();
                                    observacao.ObsItem = ToString(row2["BQ_OBS"]);

                                    det.Observacao = observacao;
                                }

                                detList.Add(det);
                            }

                            pedido_venda_produto.Cabecalho = cabecalho;
                            pedido_venda_produto.Det = detList.ToArray();

                            //informacoes_adicionais.dados_adicionais_nf = numeroPedidoCliente != null ? $"{ToString(pedidoBO.BP_OBS_NF)} - Pedido do Cliente:{numeroPedidoCliente}" : ToString(pedidoBO.BP_OBS_NF);
                            pedido_venda_produto.InformacoesAdicionais = informacoes_adicionais;
                            pedido_venda_produto.Frete = frete;
                            //pedido_venda_produto.infoCadastro.dFat = ToDate(pedidoBO.BP_DT_EMISSAO).Value.ToString("dd/MM/yyyy");

                            OmiePedidoVendaObservacoes observacoes = new OmiePedidoVendaObservacoes();
                            //observacoes.ObsVenda = numeroPedidoCliente != null ? $"{ToString(pedidoBO.BP_OBS_NF)} - Pedido do Cliente:{numeroPedidoCliente}" : ToString(pedidoBO.BP_OBS_NF);
                            observacoes.ObsVenda = pedidoBO.BP_OBS;

                            pedido_venda_produto.Observacoes = observacoes;

                            //while (true)
                            //{
                            //    try
                            //    {
                            //        if (!pedidoEncontrado)
                            //        {
                            //            pedido_venda_produto_response = pedidoVendaProdutoSoapClient.IncluirPedido(pedido_venda_produto);
                            //        }
                            //        else
                            //        {
                            //            pedido_venda_produto_response = pedidoVendaProdutoSoapClient.AlterarPedidoVenda(pedido_venda_produto);
                            //        }
                            //        break;
                            //    }
                            //    catch (Exception ex)
                            //    {
                            //        if (ex.Message.Contains("Esta requisição já foi processada"))
                            //        {
                            //            Thread.Sleep(new Random().Next(1000, 1000 * 60));
                            //        }
                            //        else if (ex.Message.Contains("SOAP-ERROR: Broken response from Application Server (4)"))
                            //        {
                            //            Thread.Sleep(new Random().Next(1000, 1000 * 120));
                            //        }
                            //        else
                            //        {

                            //            throw new Exception(ex.Message);
                            //        }
                            //    }
                            //}

                            //if (!pedido_venda_produto_response.codigo_status.Equals("0"))
                            //{
                            //    status = "00";
                            //    statusMotivo = $"Falha no processamento{pedido_venda_produto_response.descricao_status}";

                            //    throw new Exception(pedido_venda_produto_response.descricao_status);
                            //}

                            //pvpConsultarRequest = new pvpConsultarRequest();
                            //pvpConsultarRequest.numero_pedido = ToString(pedido_venda_produto_response.numero_pedido);

                            //while (true)
                            //{
                            //    try
                            //    {
                            //        pvpConsultarResponse = pedidoVendaProdutoSoapClient.ConsultarPedido(pvpConsultarRequest);
                            //        break;
                            //    }
                            //    catch (Exception ex)
                            //    {
                            //        if (ex.Message.Contains("Esta requisição já foi processada"))
                            //        {
                            //            Thread.Sleep(new Random().Next(1000, 1000 * 60));
                            //        }
                            //        else if (ex.Message.Contains("SOAP-ERROR: Broken response from Application Server (4)"))
                            //        {
                            //            Thread.Sleep(new Random().Next(1000, 1000 * 120));
                            //        }
                            //        else
                            //        {

                            //            throw new Exception(ex.Message);
                            //        }
                            //    }
                            //}

                            //pedido_venda_produto = pvpConsultarResponse.pedido_venda_produto;

                            //parcela = "";

                            providerResult = !pedidoEncontrado ? omieProvider.Post(pedido_venda_produto) : omieProvider.Put(pedido_venda_produto);

                            if (providerResult.Status == ProviderResultEnum.INTERNAL_SERVER_ERROR)
                            {
                                throw new GeneralException(providerResult.Message);
                            }

                            pedido_venda_produto = (OmiePedidoVenda)providerResult.Detail;
                        }
                        catch (Exception ex)
                        {
                            if (ex.Message.Contains("ERROR: Pedido já cadastrado"))
                            {
                                status = "02";
                                statusMotivo = "Pedido processado com sucesso";

                                pedidoBO.BP_STATUS_DATA = DateTime.Today;
                            }

                            if (ex.Message.Contains("60"))
                            {
                                status = "04";
                                statusMotivo = "Pedido faturado";

                                pedidoBO.BP_STATUS_DATA = DateTime.Today;
                            }

                            if (ex.Message.Contains("Esta requisição já foi processada"))
                            {
                                status = pedidoBO.BP_STATUS;
                                statusMotivo = "Falha no processamento " + ex.Message.ToString();

                                pedidoBO.BP_STATUS_DATA = DateTime.Today;

                                // Thread.Sleep(50000);

                                throw new Exception(ex.Message);
                            }
                            else
                            {
                                status = "00";
                                statusMotivo = "Falha no processamento " + ex.Message.ToString();

                                if (statusMotivo.Contains(""))
                                {
                                    pedidoBO.BP_STATUS_DATA = DateTime.Today;
                                    pedidoBO.BP_STATUS = status;
                                    pedidoBO.BP_STATUS_MOTIVO = statusMotivo;

                                    ret = BusinessObjectManager.Update<PedidoBO>(pedidoBO);

                                    if (ret != null)
                                    {
                                        throw new Exception(ret.ToString());
                                    }

                                    continue;
                                }

                            }
                        }

                        #region etapas no Omie

                        foreach (var parcelas in pedido_venda_produto.ListaParcelas.Parcelas)
                        {
                            string valor = ToString(ToDecimal(parcelas.Valor).ToString("N2"));

                            parcela = string.IsNullOrWhiteSpace(parcela) ?
                               $"Parcela: {parcelas.NumeroParcela} - Vencimento: {parcelas.DataVencimento} - Valor: {valor}"
                               :
                               $"Parcela: {parcela};{parcelas.NumeroParcela} - Vencimento: {parcelas.DataVencimento} - Valor: {valor}";

                        }

                        if (pedido_venda_produto.Cabecalho.Etapa == 10) //1.Pedido de Venda
                        {
                            //if (!status.Equals("02"))
                            //{
                            status = "02";
                            statusMotivo = "Pedido processado com sucesso";
                        }
                        else if (pedido_venda_produto.Cabecalho.Etapa == 20)
                        {
                            //if (!status.Equals("04"))
                            //{
                            status = "04";
                            statusMotivo = "Entregue e Faturado";
                        }
                        else if (pedido_venda_produto.Cabecalho.Etapa == 60)
                        {
                            status = "04";
                            statusMotivo = "Entregue e Faturado";
                        }
                        else if (pedido_venda_produto.Cabecalho.Etapa == 70) //2.Pedidos Impressos para NFE
                        {
                            status = "03";
                            statusMotivo = "Aguardando Faturamento";
                        }
                        else if (pedido_venda_produto.Cabecalho.Etapa == 80)  //3.Orçamento Impressos
                        {
                            status = "03";
                            statusMotivo = "Aguardando Faturamento";
                        }

                        pedidoBO.BP_NUM_PED = ToString(ToLong(pedido_venda_produto.Cabecalho.NumeroPedido));
                        pedidoBO.BP_COD_CENARIO_IMP = ToString(pedido_venda_produto.Cabecalho.CodigoCenarioImpostos);
                        pedidoBO.BP_DT_ENTREGA = ToDate(pedido_venda_produto.Cabecalho.DataPrevisao + " 00:00:00");
                        pedidoBO.BP_DT_EMISSAO = ToDate(pedido_venda_produto.Cabecalho.DataPrevisao + " 00:00:00");

                        pedidoBO.BP_TP_FRETE = pedido_venda_produto.Frete.Modalidade;
                        pedidoBO.BP_VL_FRETE = ToFloat(pedido_venda_produto.Frete.ValorFrete);
                        pedidoBO.BP_VL_OUT_DESP = ToFloat(pedido_venda_produto.Frete.OutrasDespesas);

                        pedidoBO.BP_VL_IPI = ToFloat(pedido_venda_produto.TotalPedido.ValorIpi);
                        pedidoBO.BP_VL_ST = ToFloat(pedido_venda_produto.TotalPedido.ValorSt);
                        pedidoBO.BP_VL_DESC = ToFloat(pedido_venda_produto.TotalPedido.ValorDescontos);
                        pedidoBO.BP_VL_PROD = ToFloat(pedido_venda_produto.TotalPedido.ValorMercadorias);
                        pedidoBO.BP_TOTAL_PEDIDO = ToFloat(pedido_venda_produto.TotalPedido.ValorTotalPedido);

                        pedidoBO.BP_PARCELAS = parcela;

                        pedidoBO.BP_OBS = pedido_venda_produto.Observacoes?.ObsVenda;
                        pedidoBO.BP_OBS_NF = pedido_venda_produto.InformacoesAdicionais?.DadosAdicionaisNf;

                        //pedidoBO.BP_STATUS = "02";
                        //pedidoBO.BP_STATUS_MOTIVO = "Pedido processado com sucesso";
                        pedidoBO.BP_STATUS = status;
                        pedidoBO.BP_STATUS_MOTIVO = statusMotivo;
                        pedidoBO.BP_STATUS_DATA = DateTime.Today;

                        pedidoBO.BP_DT_ULT_ALT = DateTime.Now;

                        ret = BusinessObjectManager.Update(pedidoBO);

                        if (ret != null)
                        {
                            throw new Exception(ret.ToString());
                        }

                        //
                        // Faço um update em todos os itens como não atualizado para saber quais itens foram excluidos no Omie
                        //
                        ret = BusinessObjectManager.DataAccessManager.ExecuteScalar(
                                $"UPDATE tbbq " +
                                //$"SET BQ_ITEM_ATUALIZADO=@BQ_ITEM_ATUALIZADO " +
                                $"SET BQ_ITEM_ATUALIZADO='{false}' " +
                                $"WHERE BQ_FILIAL={Store} AND BQ_COD_PED='{cPed}'",
                                //new MySqlParameter[]{
                                //    new MySqlParameter("BQ_ITEM_ATUALIZADO", false),
                                //    new MySqlParameter("BQ_FILIAL", Store),
                                //    new MySqlParameter("BQ_COD_PED", cPed)
                                //}
                                null
                            );

                        if (ret != null)
                        {
                            throw new Exception(ret.ToString());
                        }

                        //PedidoItemBO pedidoItemBO = new PedidoItemBO();

                        List<OmiePedidoVendaDet> detsPedido = new List<OmiePedidoVendaDet>(pedido_venda_produto.Det);

                        int sequencia = detsPedido.Count + 1;

                        foreach (OmiePedidoVendaDet item in detsPedido)
                        {
                            //item.ide.acao_item = "E";

                            //detList.Add(item);                                        

                            PedidoItemBO pedidoItemBO = BusinessObjectManager.FindByFilter<PedidoItemBO>(
                                $"BQ_FILIAL={Store} " +
                                $"AND BQ_COD_PED='{cPed}' " +
                                $"AND BQ_COD_PRODUTO = '{item.Produto.CodigoProduto}' " +
                                $"AND BQ_ITEM_ATUALIZADO=0");

                            bool found = pedidoItemBO != null;

                            if (!found)
                            {
                                pedidoItemBO = new PedidoItemBO();

                                pedidoItemBO.BQ_FILIAL = ToInt(Store);
                                pedidoItemBO.BQ_TIPO_CAD = pedidoBO.BP_TIPO_CAD;
                                pedidoItemBO.BQ_COD_PED = cPed;
                                pedidoItemBO.BQ_ITEM = sequencia;
                                pedidoItemBO.BQ_SEQ = sequencia;
                                pedidoItemBO.BQ_COD_PRODUTO = ToString(item.Produto.CodigoProduto);

                                sequencia++;
                            }

                            pedidoItemBO.BQ_DESCRICAO = ToString(item.Produto.Descricao);
                            pedidoItemBO.BQ_NUM_PRODUTO = ToString(item.Produto.Codigo);
                            pedidoItemBO.BQ_QTD_TOTAL = ToFloat(item.Produto.Quantidade);
                            pedidoItemBO.BQ_PRC_UNIT = ToFloat(item.Produto.ValorUnitario);
                            pedidoItemBO.BQ_VL_IPI = ToFloat(item.Imposto.Ipi.ValorIpi);
                            pedidoItemBO.BQ_PERC_IPI = ToFloat(item.Imposto.Ipi.AliqIpi);
                            pedidoItemBO.BQ_VL_ST = ToFloat(item.Imposto.IcmsSt.ValorIcmsSt);
                            pedidoItemBO.BQ_PERC_ST = ToFloat(item.Imposto.IcmsSt.AliqIcmsSt);
                            pedidoItemBO.BQ_PRC_TOTAL = ToFloat(item.Produto.ValorTotal);
                            pedidoItemBO.BQ_DESCONTO_VALOR = ToFloat(item.Produto.ValorDesconto);
                            pedidoItemBO.BQ_OBS = item.Observacao.ObsItem;
                            pedidoItemBO.BQ_COD_NCM = item.Produto.Ncm;
                            pedidoItemBO.BQ_COD_UNID_MEDIDA = item.Produto.Unidade;
                            pedidoItemBO.BQ_PESO_LIQUIDO = ToDecimal(item.InfAdic.PesoLiquido);
                            pedidoItemBO.BQ_PESO_BRUTO = ToDecimal(item.InfAdic.PesoBruto);
                            pedidoItemBO.BQ_ITEM_ATUALIZADO = true;

                            //if (found)
                            //{
                            //    ret = BusinessObjectManager.Update(pedidoItemBO);
                            //}
                            //else
                            //{
                            //    ret = BusinessObjectManager.Insert(pedidoItemBO);
                            //}

                            ret = !found ? BusinessObjectManager.Insert(pedidoItemBO) : BusinessObjectManager.Update(pedidoItemBO);

                            if (ret != null)
                            {
                                throw new Exception(ret.ToString());
                            }
                        }

                        //
                        //
                        //
                        string sql = "SELECT ";
                        sql += "COUNT(*) AS QTD ";
                        sql += "FROM tbbq ";
                        sql += $"WHERE BQ_FILIAL={Store} AND BQ_COD_PED='{cPed}' AND BQ_ITEM_ATUALIZADO=0";

                        int qtd = ToInt(BusinessObjectManager.DataAccessManager.ExecuteScalar(sql, null));

                        if (qtd > 0)
                        {
                            //string aqui = "";

                            //Log($"Verificar esse pedido {pedidoBO.BP_NUM_PED}");

                            ////continue;

                            // Deletar os itens que não foram atualizados.
                            object ret2 = BusinessObjectManager.DataAccessManager.ExecuteNonQuery(
                                $"DELETE FROM tbbq WHERE BQ_FILIAL={Store} AND BQ_COD_PED='{cPed}' AND BQ_ITEM_ATUALIZADO=0",
                                null
                                );

                            if (ret != null)
                            {
                                throw new Exception(ret.ToString());
                            }
                        }

                        #endregion
                    }
                    else
                    {
                        ////
                        //// Vou buscar o pedido
                        ////
                        //OmieProviderParam omieProviderParam = new OmieProviderParam();
                        //omieProviderParam.NumeroPedido = numeroPedido;

                        //ProviderResult providerResult = omieProvider.Get<OmiePedidoVenda>(omieProviderParam);

                        //if (providerResult.Status == ProviderResultEnum.INTERNAL_SERVER_ERROR)
                        //{
                        //    throw new GeneralException(providerResult.Message);
                        //}

                        //OmiePedidoVenda omiePedidoVenda = (OmiePedidoVenda)providerResult.Detail;

                        //if (omiePedidoVenda == null)
                        //{
                        //    // Devo excluir o pedido, pois foi removido do OMIE

                        //    ret = BusinessObjectManager.Delete(pedidoBO);

                        //    if (ret != null)
                        //    {
                        //        throw new Exception(ToString(ret));
                        //    }
                        //}
                        //else
                        //{
                        //    // Vou atualizar o pedido conforme a regra abaixo

                        //    if (omiePedidoVenda.Cabecalho.Etapa == 10) //1.Pedido de Venda
                        //    {
                        //        status = "02";
                        //        statusMotivo = "Pedido processado com sucesso";
                        //    }
                        //    else if (omiePedidoVenda.Cabecalho.Etapa == 20)
                        //    {
                        //        status = "04";
                        //        statusMotivo = "Entregue e Faturado";
                        //    }
                        //    else if (omiePedidoVenda.Cabecalho.Etapa == 60)
                        //    {
                        //        status = "04";
                        //        statusMotivo = "Entregue e Faturado";
                        //    }
                        //    else if (omiePedidoVenda.Cabecalho.Etapa == 70) //2.Pedidos Impressos para NFE
                        //    {
                        //        status = "03";
                        //        statusMotivo = "Aguardando Faturamento";
                        //    }
                        //    else if (omiePedidoVenda.Cabecalho.Etapa == 80)  //3.Orçamento Impressos
                        //    {
                        //        status = "03";
                        //        statusMotivo = "Aguardando Faturamento";
                        //    }

                        //    pedidoBO.BP_STATUS = status;
                        //    pedidoBO.BP_STATUS_MOTIVO = statusMotivo;

                        //    ret = BusinessObjectManager.Update(pedidoBO);

                        //    if (ret != null)
                        //    {
                        //        throw new Exception(ret.ToString());
                        //    }
                        //}
                    }

                    Log($"" +
                        $"Ped. VSI: {pedidoBO.BP_CODIGO}, " +
                        $"Ped. Omie: {pedidoBO.BP_NUM_PED}, " +
                        $"Status: {pedidoBO.BP_STATUS}-{pedidoBO.BP_STATUS_MOTIVO}");
                }
            }
            catch (Exception e)
            {
                Log(e);
            }

            Log("TaskMonitorarPedidosVSIntegra finalizado");

            Delay(60);
        }

        /// <summary>
        /// Rotina para monitorar os pedidos e atualizar os status 
        /// PUBLICADO
        /// </summary>
        public void TaskMonitoraEtapaPedidos()
        {
            Log($"TaskMonitoraEtapaPedidos iniciado...");

            try
            {
                // Isso é importante, pois esta usando um banco diferente para essa automacao
                Store = "12";

                OmieProvider omieProvider = GetProvider<OmieProvider>("72f13ff2-a861-4bdc-915d-b0df00643ccf");

                IEnumerable<PedidoBO> pedidoListBO = BusinessObjectManager.ListByFilter<PedidoBO>(
                    $"BP_FILIAL={Store} " +
                    $"AND BP_STATUS IN('02','03') " +
                    $"ORDER BY BP_CODIGO ASC"
                );

                foreach (PedidoBO pedidoBO in pedidoListBO)
                {
                    if (!IsRunning)
                    {
                        break;
                    }

                    object ret = null;
                    string numeroPedido = pedidoBO.BP_NUM_PED;
                    string status = pedidoBO.BP_STATUS;
                    string statusMotivo = pedidoBO.BP_STATUS_MOTIVO;

                    //if (!numeroPedido.Equals("61866"))
                    //{
                    //    continue;
                    //}

                    //
                    // Vou buscar o pedido
                    //
                    OmieProviderParam omieProviderParam = new OmieProviderParam();
                    omieProviderParam.NumeroPedido = numeroPedido;

                    ProviderResult providerResult = omieProvider.Get<OmiePedidoVenda>(omieProviderParam);

                    if (providerResult.Status == ProviderResultEnum.INTERNAL_SERVER_ERROR)
                    {
                        throw new GeneralException(providerResult.Message);
                    }

                    OmiePedidoVenda omiePedidoVenda = (OmiePedidoVenda)providerResult.Detail;

                    if (omiePedidoVenda == null)
                    {
                        // Devo excluir o pedido, pois foi removido do OMIE

                        //ret = BusinessObjectManager.Delete(pedidoBO);

                        //if (ret != null)
                        //{
                        //    throw new Exception(ToString(ret));
                        //}

                        //
                        // Em vez de excluir, vou limpar o numero do pedido
                        // e deixar em aberto
                        //

                        pedidoBO.BP_NUM_PED = "";

                        status = "00";
                        statusMotivo = "Em aberto";
                    }
                    else
                    {
                        // Vou atualizar o pedido conforme a regra abaixo

                        if (omiePedidoVenda.Cabecalho.Etapa == 10) //1.Pedido de Venda
                        {
                            status = "02";
                            statusMotivo = "Pedido processado com sucesso";
                        }
                        else if (omiePedidoVenda.Cabecalho.Etapa == 20)
                        {
                            status = "04";
                            statusMotivo = "Entregue e Faturado";
                        }
                        else if (omiePedidoVenda.Cabecalho.Etapa == 60)
                        {
                            status = "04";
                            statusMotivo = "Entregue e Faturado";
                        }
                        else if (omiePedidoVenda.Cabecalho.Etapa == 70) //2.Pedidos Impressos para NFE
                        {
                            status = "03";
                            statusMotivo = "Aguardando Faturamento";
                        }
                        else if (omiePedidoVenda.Cabecalho.Etapa == 80)  //3.Orçamento Impressos
                        {
                            status = "03";
                            statusMotivo = "Aguardando Faturamento";
                        }
                    }
                    
                    pedidoBO.BP_STATUS = status;
                    pedidoBO.BP_STATUS_MOTIVO = statusMotivo;
                    pedidoBO.BP_STATUS_DATA = DateTime.Today;

                    ret = BusinessObjectManager.Update(pedidoBO);

                    if (ret != null)
                    {
                        throw new Exception(ret.ToString());
                    }

                    Log($"" +
                        $"Ped. VSI: {pedidoBO.BP_CODIGO}, " +
                        $"Ped. Omie: {pedidoBO.BP_NUM_PED}, " +
                        $"Status: {pedidoBO.BP_STATUS}-{pedidoBO.BP_STATUS_MOTIVO}");
                }
            }
            catch (Exception e)
            {
                Log(e);
            }

            Log($"TaskMonitoraEtapaPedidos finalizado");

            Delay(60);
        }
    }
}