using Khronus.Framework.DataAccess.Components;
using Khronus.Framework.DataAccess.ORM;
using Khronus.Framework.Integration.Omie;
using Khronus.Framework.Integration.Omie.ClientesCadastro;
using Khronus.Framework.Integration.Omie.ContaCorrenteCadastro;
using Khronus.Framework.Integration.Omie.Parcelas;
using Khronus.Framework.Integration.Omie.PedidoVendaProduto;
using Khronus.Framework.Integration.Omie.ProdutosCadastro;
using Khronus.Framework.Integration.Omie.TabelaPrecos;
using MySql.Data.MySqlClient;
using Newtonsoft.Json.Linq;
using Sync.Custom.Entities;
using System;
using System.Collections;
using System.Collections.Generic;
using System.Data;
using System.Threading;
using VSIntegra.Framework.Core;
using VSIntegra.Framework.Model.System;
using ProviderResult = VSIntegra.Framework.Provider.ProviderResult;

namespace Sync.Custom
{
    class Program : TaskBase
    {
        /// <summary>
        /// 
        /// </summary>
        private static void Main()
        {
            string INTEGRATION_ID = "13e1593529922";

            Program worker = new Program();
            worker.IntegrationId = INTEGRATION_ID;
            worker.IsRunning = true;
            worker.DebugMode = true;

            WorkerService workerService = new WorkerService(worker);
            workerService.Execute();

            Console.WriteLine($"{GetAssemblyName()} inicializado");
            Console.WriteLine($"{GetAssemblyName()} pressione qualquer tecla para fechar");

            Console.ReadLine();
        }

        /// <summary>
        /// 
        /// </summary>
        public void TaskMonitorarCondPgto()
        {
            Log("TaskMonitorarCondPgto iniciado...");

            try
            {
                Object ret = null;

                int pagina = 1;
                int registro = 1;

                OmieManager.GetInstance().AppKey = ToString(GetCustomParameter("PARAM_0001"));
                OmieManager.GetInstance().SecretKey = ToString(GetCustomParameter("PARAM_0002"));

                ParcelasSoapClient parcelasSoapClient = OmieManager.GetInstance().GetParcelas().GetSoapClient();
                //$parcelasSoapClient = new ParcelasSoapClient();

                parcelaListarRequest parcelaListarRequest = new parcelaListarRequest();
                parcelaListarRequest.pagina = pagina.ToString();

                parcelaListarResponse parcelaListarResponse = parcelasSoapClient.ListarParcelas(parcelaListarRequest);

                int paginas = ToInt(parcelaListarResponse.total_de_paginas);
                int registros = ToInt(parcelaListarResponse.total_de_registros);

                do
                {
                    cadastros[] cadastros = parcelaListarResponse.cadastros;

                    foreach (cadastros cadastro in cadastros)
                    {
                        DataTable dataTable = DataAccessManager.ExecuteDataTable("SELECT COUNT(*) FROM tbab WHERE AB_FILIAL=@AB_FILIAL AND AB_COD_CON_PAG=@AB_COD_CON_PAG", new MySqlParameter[]{
                        new MySqlParameter("AB_FILIAL", Store),
                        new MySqlParameter("AB_COD_CON_PAG", cadastro.nCodigo),
                    });

                        if (ToInt(dataTable.Rows[0][0]) > 0)
                        {
                            ret = DataAccessManager.ExecuteNonQuery("UPDATE tbab SET AB_DES_CON_PAG=@AB_DES_CON_PAG, AB_QTD_PARCELAS=@AB_QTD_PARCELAS WHERE AB_FILIAL=@AB_FILIAL AND AB_COD_CON_PAG=@AB_COD_CON_PAG", new MySqlParameter[]{
                            new MySqlParameter("AB_FILIAL", Store),
                            new MySqlParameter("AB_COD_CON_PAG", cadastro.nCodigo),
                            new MySqlParameter("AB_DES_CON_PAG", cadastro.cDescricao),
                            new MySqlParameter("AB_QTD_PARCELAS", cadastro.nParcelas),

                        });
                        }
                        else
                        {
                            ret = DataAccessManager.ExecuteNonQuery("INSERT INTO tbab(AB_ID, AB_FILIAL, AB_COD_CON_PAG, AB_DES_CON_PAG,AB_QTD_PARCELAS, AB_FLO_1) VALUES(@AB_ID, @AB_FILIAL, @AB_COD_CON_PAG, @AB_DES_CON_PAG, @AB_QTD_PARCELAS, @AB_FLO_1)", new MySqlParameter[]{
                            new MySqlParameter("AB_ID", Guid.NewGuid().ToString()),
                            new MySqlParameter("AB_FILIAL", Store),
                            new MySqlParameter("AB_COD_CON_PAG", cadastro.nCodigo),
                            new MySqlParameter("AB_DES_CON_PAG", cadastro.cDescricao),
                             new MySqlParameter("AB_QTD_PARCELAS", cadastro.nParcelas),
                            new MySqlParameter("AB_FLO_1", 1),
                        });
                        }

                        if (ret != null)
                        {
                            break;
                        }

                        registro++;
                    }

                    if (ret != null)
                    {
                        break;
                    }

                    pagina++;

                    if (pagina > paginas)
                    {
                        break;
                    }

                    parcelaListarRequest.pagina = pagina.ToString();

                    parcelaListarResponse = parcelasSoapClient.ListarParcelas(parcelaListarRequest);

                } while (true);

            }
            catch (Exception e)
            {
                Log(e);
            }

            Log("TaskMonitorarCondPgto finalizado");

            Delay(60);
        }

        /// <summary>
        /// 
        /// </summary>
        public void TaskMonitorarFormaPgto()
        {
            Log("TaskMonitorarFormaPgto iniciado...");

            try
            {
                Object ret = null;

                int pagina = 1;
                int registro = 1;

                OmieManager.GetInstance().AppKey = ToString(GetCustomParameter("PARAM_0001"));
                OmieManager.GetInstance().SecretKey = ToString(GetCustomParameter("PARAM_0002"));

                ContaCorrenteCadastroSoapClient contaCorrenteCadastroSoapClient = OmieManager.GetInstance().GetContaCorrente().GetSoapClient();

                clientes_list_request clientes_list_request = new clientes_list_request();
                clientes_list_request.pagina = pagina.ToString();

                fin_conta_corrente_listar_request fin_conta_corrente_listar_request = new fin_conta_corrente_listar_request();
                fin_conta_corrente_listar_request.pagina = pagina.ToString();

                fin_conta_corrente_listar_response fin_conta_corrente_listar_response = contaCorrenteCadastroSoapClient.ListarContasCorrentes(fin_conta_corrente_listar_request);

                int paginas = ToInt(fin_conta_corrente_listar_response.total_de_paginas);
                int registros = ToInt(fin_conta_corrente_listar_response.total_de_registros);

                do
                {
                    ListarContasCorrentes[] cadastros = fin_conta_corrente_listar_response.ListarContasCorrentes;

                    foreach (ListarContasCorrentes cadastro in cadastros)
                    {

                        DataTable dataTable = DataAccessManager.ExecuteDataTable("SELECT COUNT(*) FROM fiaf WHERE FIAF_FILIAL=@FIAF_FILIAL AND FIAF_CODIGO=@FIAF_CODIGO", new MySqlParameter[]{
                            new MySqlParameter("FIAF_FILIAL", 12),
                            new MySqlParameter("FIAF_CODIGO", cadastro.nCodCC),
                        });

                        if (ToInt(dataTable.Rows[0][0]) > 0)
                        {
                            ret = DataAccessManager.ExecuteNonQuery("UPDATE fiaf SET FIAF_DESCRICAO=@FIAF_DESCRICAO WHERE FIAF_FILIAL=@FIAF_FILIAL AND FIAF_CODIGO=@FIAF_CODIGO", new MySqlParameter[]{
                                new MySqlParameter("FIAF_FILIAL", Store),
                                new MySqlParameter("FIAF_CODIGO", cadastro.nCodCC),
                                new MySqlParameter("FIAF_DESCRICAO", cadastro.descricao),
                                //new MySqlParameter("FIAF_INATIVO", 1),
                            });
                        }
                        else
                        {
                            ret = DataAccessManager.ExecuteNonQuery("INSERT INTO fiaf(FIAF_FILIAL, FIAF_CODIGO, FIAF_DESCRICAO, FIAF_INATIVO) VALUES(@FIAF_FILIAL, @FIAF_CODIGO, @FIAF_DESCRICAO, @FIAF_INATIVO)", new MySqlParameter[]{
                                new MySqlParameter("FIAF_FILIAL", Store),
                                new MySqlParameter("FIAF_CODIGO", cadastro.nCodCC),
                                new MySqlParameter("FIAF_DESCRICAO", cadastro.descricao),
                                new MySqlParameter("FIAF_INATIVO", 1),
                            });
                        }

                        if (ret != null)
                        {
                            break;
                        }

                        registro++;
                    }

                    if (ret != null)
                    {
                        break;
                    }

                    pagina++;

                    if (pagina > paginas)
                    {
                        break;
                    }

                    fin_conta_corrente_listar_request.pagina = pagina.ToString();

                    fin_conta_corrente_listar_response = contaCorrenteCadastroSoapClient.ListarContasCorrentes(fin_conta_corrente_listar_request);

                } while (true);
            }
            catch (Exception e)
            {
                Log(e);
            }

            Log("TaskMonitorarFormaPgto finalizado");

            Delay(60);
        }

        /// <summary>
        /// 
        /// </summary>
        public void TaskMonitorarProdutos()
        {
            Log("TaskMonitorarProdutos iniciado...");

            try
            {
                DateTime now = DateTime.Now;

                DateTime runAt = ToDate(GetCustomParameter("TaskMonitorarProdutos_RunAt", $"{now.ToString("dd/MM/yyyy HH:mm:ss")}"));

                OmieManager.GetInstance().AppKey = ToString(GetCustomParameter("PARAM_0001"));
                OmieManager.GetInstance().SecretKey = ToString(GetCustomParameter("PARAM_0002"));

                object ret = null;

                try
                {
                    String sql = null;
                    DataTable dataTable = null;

                    int pagina = 1;
                    int registro = 1;

                    ProdutosCadastroSoapClient produtosCadastroSoapClient = OmieManager.GetInstance().GetProduto().GetSoapClient();

                    produto_servico_list_request produto_servico_list_request = new produto_servico_list_request();
                    produto_servico_list_request.pagina = pagina.ToString();
                    produto_servico_list_request.apenas_importado_api = "N";
                    produto_servico_list_request.filtrar_apenas_omiepdv = "N";
                    produto_servico_list_request.filtrar_por_data_de = runAt.ToString("dd/MM/yyyy");
                    produto_servico_list_request.filtrar_por_data_ate = DateTime.Now.ToString("dd/MM/yyyy");
                    //produto_servico_list_request.filtrar_apenas_alteracao = "S";
                    produto_servico_list_request.registros_por_pagina = "50";

                    produto_servico_listfull_response produto_servico_listfull_response = produtosCadastroSoapClient.ListarProdutos(produto_servico_list_request);

                    int paginas = ToInt(produto_servico_listfull_response.total_de_paginas);
                    int registros = ToInt(produto_servico_listfull_response.total_de_registros);

                    //sql = "DELETE ";
                    //sql += "FROM esao";

                    // ret = DataAccessManager.ExecuteNonQuery(sql, null);

                    do
                    {
                        produto_servico_cadastro[] cadastros = produto_servico_listfull_response.produto_servico_cadastro;

                        foreach (produto_servico_cadastro cadastro in cadastros)
                        {
                            //if (!cadastro.codigo.Equals("CR163"))
                            //{
                            //    continue;
                            //}

                            if (cadastro.descricao_familia != "LIMPEZA PESADA" &&
                                    cadastro.descricao_familia != "LIQUIDOS" &&
                                    cadastro.descricao_familia != "PO QUIMICOS" &&
                                    cadastro.descricao_familia != "REAGENTES" &&
                                    cadastro.descricao_familia != "CLOROS" &&
                                    cadastro.descricao_familia != "ACESSORIOS")
                            {
                                registro++;

                                break;
                            }

                            sql = "SELECT COUNT(*) ";
                            sql += "FROM venag WHERE VENAG_FILIAL_ID=@VENAG_FILIAL_ID AND VENAG_PRODUTO_ID=@VENAG_PRODUTO_ID";

                            dataTable = DataAccessManager.ExecuteDataTable(sql, new MySqlParameter[]{
                                    new MySqlParameter("VENAG_FILIAL_ID", 12),
                                    new MySqlParameter("VENAG_PRODUTO_ID", cadastro.codigo_produto),
                                });

                            if (ToInt(dataTable.Rows[0][0]) == 0)
                            {
                                registro++;

                                break;
                            }

                            //
                            //
                            //
                            String image = null;
                            if (cadastro.imagens != null)
                            {
                                imagens[] imagens = cadastro.imagens;
                                if (imagens.Length > 0)
                                {
                                    image = imagens[0].url_imagem;
                                }
                            }

                            //
                            //
                            //
                            sql = "SELECT ";
                            sql += "COUNT(*) ";
                            sql += "FROM esao ";
                            sql += "WHERE ESAO_FILIAL=@ESAO_FILIAL AND ESAO_COD_PRO=@ESAO_COD_PRO";

                            dataTable = DataAccessManager.ExecuteDataTable(sql, new MySqlParameter[]{
                                new MySqlParameter("ESAO_FILIAL", 12),
                                new MySqlParameter("ESAO_COD_PRO", cadastro.codigo_produto),
                            });

                            if (ToInt(dataTable.Rows[0][0]) > 0)
                            {
                                sql = "UPDATE esao SET ";
                                sql += "ESAO_TIPO_CAD_PROD=@ESAO_TIPO_CAD_PROD, ";
                                sql += "ESAO_REV_PROD=@ESAO_REV_PROD, ";
                                sql += "ESAO_TIP_PRO=@ESAO_TIP_PRO, ";
                                sql += "ESAO_NUM_PROD=@ESAO_NUM_PROD, ";
                                sql += "ESAO_DESCRICAO=@ESAO_DESCRICAO, ";
                                sql += "ESAO_DET_PRO=@ESAO_DET_PRO, ";
                                sql += "ESAO_CUSTO_LIQ=@ESAO_CUSTO_LIQ, ";
                                sql += "ESAO_IMAGEM_URL=@ESAO_IMAGEM_URL, ";
                                sql += "ESAO_NCM_PROD=@ESAO_NCM_PROD, ";
                                sql += "ESAO_COD_UNI_MED=@ESAO_COD_UNI_MED, ";
                                sql += "ESAO_FAMILIA=@ESAO_FAMILIA, ";
                                sql += "ESAO_COD_BARRA=@ESAO_COD_BARRA, ";
                                sql += "ESAO_PESO_LIQUIDO=@ESAO_PESO_LIQUIDO, ";
                                sql += "ESAO_PESO_BRUTO=@ESAO_PESO_BRUTO ";
                                sql += "WHERE ESAO_FILIAL=@ESAO_FILIAL AND ESAO_COD_PRO=@ESAO_COD_PRO";

                                ret = DataAccessManager.ExecuteNonQuery(sql, new MySqlParameter[]{
                                    new MySqlParameter("ESAO_TIPO_CAD_PROD", "P"),
                                    new MySqlParameter("ESAO_REV_PROD", "0"),
                                    new MySqlParameter("ESAO_TIP_PRO", "AC"),
                                    new MySqlParameter("ESAO_NUM_PROD", cadastro.codigo),
                                    new MySqlParameter("ESAO_DESCRICAO", cadastro.descricao),
                                    new MySqlParameter("ESAO_DET_PRO", cadastro.descr_detalhada),
                                    new MySqlParameter("ESAO_CUSTO_LIQ", cadastro.valor_unitario),
                                    new MySqlParameter("ESAO_IMAGEM_URL", image),
                                    new MySqlParameter("ESAO_NCM_PROD", cadastro.ncm),
                                    new MySqlParameter("ESAO_COD_UNI_MED", cadastro.unidade),
                                    new MySqlParameter("ESAO_FAMILIA", cadastro.descricao_familia),
                                    new MySqlParameter("ESAO_COD_BARRA", cadastro.ean),
                                    new MySqlParameter("ESAO_PESO_LIQUIDO", cadastro.peso_liq),
                                    new MySqlParameter("ESAO_PESO_BRUTO", cadastro.peso_bruto),
                                    new MySqlParameter("ESAO_FILIAL", 12),
                                    new MySqlParameter("ESAO_COD_PRO", cadastro.codigo_produto)
                                });

                            }
                            else
                            {
                                sql = "INSERT INTO esao( ";
                                sql += "ESAO_ID, ";
                                sql += "ESAO_FILIAL, ";
                                sql += "ESAO_COD_PRO, ";
                                sql += "ESAO_TIPO_CAD_PROD, ";
                                sql += "ESAO_REV_PROD, ";
                                sql += "ESAO_NUM_PROD, ";
                                sql += "ESAO_DESCRICAO, ";
                                sql += "ESAO_DET_PRO, ";
                                sql += "ESAO_CUSTO_LIQ, ";
                                sql += "ESAO_IMAGEM_URL, ";
                                sql += "ESAO_NCM_PROD, ";
                                sql += "ESAO_COD_UNI_MED, ";
                                sql += "ESAO_FAMILIA, ";
                                sql += "ESAO_COD_BARRA, ";
                                sql += "ESAO_PESO_LIQUIDO, ";
                                sql += "ESAO_PESO_BRUTO ";
                                sql += ") values (";
                                sql += "@ESAO_ID, ";
                                sql += "@ESAO_FILIAL, ";
                                sql += "@ESAO_COD_PRO, ";
                                sql += "@ESAO_TIPO_CAD_PROD, ";
                                sql += "@ESAO_REV_PROD, ";
                                sql += "@ESAO_NUM_PROD, ";
                                sql += "@ESAO_DESCRICAO, ";
                                sql += "@ESAO_DET_PRO, ";
                                sql += "@ESAO_CUSTO_LIQ, ";
                                sql += "@ESAO_IMAGEM_URL, ";
                                sql += "@ESAO_NCM_PROD, ";
                                sql += "@ESAO_COD_UNI_MED, ";
                                sql += "@ESAO_FAMILIA, ";
                                sql += "@ESAO_COD_BARRA, ";
                                sql += "@ESAO_PESO_LIQUIDO, ";
                                sql += "@ESAO_PESO_BRUTO ";
                                sql += ") ";

                                ret = DataAccessManager.ExecuteNonQuery(sql, new MySqlParameter[]{
                                    new MySqlParameter("ESAO_ID", Guid.NewGuid().ToString()),
                                    new MySqlParameter("ESAO_FILIAL", 12),
                                    new MySqlParameter("ESAO_COD_PRO", cadastro.codigo_produto),
                                    new MySqlParameter("ESAO_TIPO_CAD_PROD", "P"),
                                    new MySqlParameter("ESAO_REV_PROD", "0"),
                                    new MySqlParameter("ESAO_TIP_PRO", "AC"),
                                    new MySqlParameter("ESAO_NUM_PROD", cadastro.codigo),
                                    new MySqlParameter("ESAO_DESCRICAO", cadastro.descricao),
                                    new MySqlParameter("ESAO_DET_PRO", cadastro.descr_detalhada),
                                    new MySqlParameter("ESAO_CUSTO_LIQ", cadastro.valor_unitario),
                                    new MySqlParameter("ESAO_IMAGEM_URL", image),
                                    new MySqlParameter("ESAO_NCM_PROD", cadastro.ncm),
                                    new MySqlParameter("ESAO_COD_UNI_MED", cadastro.unidade),
                                    new MySqlParameter("ESAO_FAMILIA", cadastro.descricao_familia),
                                    new MySqlParameter("ESAO_COD_BARRA", cadastro.ean),
                                    new MySqlParameter("ESAO_PESO_LIQUIDO", cadastro.peso_liq),
                                    new MySqlParameter("ESAO_PESO_BRUTO", cadastro.peso_bruto)
                                });
                            }

                            if (ret != null)
                            {
                                break;
                            }

                            registro++;
                        }

                        if (ret != null)
                        {
                            break;
                        }

                        pagina++;

                        if (pagina > paginas)
                        {
                            break;
                        }

                        produto_servico_list_request.pagina = pagina.ToString();

                        produto_servico_listfull_response = produtosCadastroSoapClient.ListarProdutos(produto_servico_list_request);

                    } while (true);
                }
                catch (Exception e)
                {
                    Log(e);
                }

                //
                //
                //
                runAt = now.AddMinutes(-5);

                ProviderResult providerResult = SetCustomParameter("TaskMonitorarProdutos_RunAt", $"{runAt.ToString("dd/MM/yyyy HH:mm:ss")}");

                if (providerResult.Status == 500)
                {
                    throw new Exception(providerResult.Message);
                }
            }
            catch (Exception e)
            {
                Log(e);
            }

            Log("TaskMonitorarProdutos finalizado");

            Delay(60);
        }

        /// <summary>
        /// 
        /// </summary>
        public void TaskMonitorarTabelaPreco()
        {
            Log("TaskMonitorarTabelaPreco iniciado...");

            try
            {
                string dataAtual = DateTime.Now.ToString("HH:mm");

                //if (!dataAtual.Equals("02:00") &&
                //    !dataAtual.Equals("04:00") &&
                //    !dataAtual.Equals("13:00") &&
                //    !dataAtual.Equals("19:00")
                //)
                //{
                //    throw new Exception("Fora do horário de execução");
                //}

                Object ret = null;

                String sql = null;
                DataTable dataTable = null;

                int pagina = 1;
                int registro = 1;

                OmieManager.GetInstance().AppKey = ToString(GetCustomParameter("PARAM_0001"));
                OmieManager.GetInstance().SecretKey = ToString(GetCustomParameter("PARAM_0002"));

                TabelaPrecosSoapClient tabelaPrecosSoapClient = OmieManager.GetInstance().GetTabelaPreco().GetSoapClient();

                tprListarRequest tprListarRequest = new tprListarRequest();
                tprListarRequest.nPagina = pagina.ToString();
                //tprListarRequest. = "005";
                tprListarRequest.cOrdemDecrescente = "S";

                tprListarResponse tprListarResponse = tabelaPrecosSoapClient.ListarTabelasPreco(tprListarRequest);

                int paginas = ToInt(tprListarResponse.nTotPaginas);
                int registros = ToInt(tprListarResponse.nTotRegistros);

                if (dataAtual.Equals("02:00"))
                {
                    sql = "DELETE ";
                    sql += "FROM venaf";

                    ret = DataAccessManager.ExecuteNonQuery(sql, null);

                    sql = "DELETE ";
                    sql += "FROM venag";

                    ret = DataAccessManager.ExecuteNonQuery(sql, null);
                }

                do
                {
                    listaTabelasPreco[] cadastros = tprListarResponse.listaTabelasPreco;

                    foreach (listaTabelasPreco cadastro in cadastros)
                    {
                        //if (!cadastro.cCodigo.Equals("010"))
                        //{
                        //    continue;
                        //}

                        sql = "SELECT COUNT(*) ";
                        sql += "FROM venaf ";
                        sql += "WHERE VENAF_FILIAL_ID=@VENAF_FILIAL_ID AND VENAF_CODIGO=@VENAF_CODIGO AND VENAF_ID=@VENAF_ID";

                        dataTable = DataAccessManager.ExecuteDataTable(sql, new MySqlParameter[]{
                            new MySqlParameter("VENAF_FILIAL_ID", Store),
                            new MySqlParameter("VENAF_CODIGO", cadastro.cCodigo),
                            new MySqlParameter("VENAF_ID", cadastro.nCodTabPreco),
                            });

                        if (ToInt(dataTable.Rows[0][0]) > 0)
                        {
                            sql = "UPDATE venaf SET ";
                            sql += "VENAF_FILIAL_ID=@VENAF_FILIAL_ID, ";
                            sql += "VENAF_CODIGO=@VENAF_CODIGO, ";
                            sql += "VENAF_DESCRICAO=@VENAF_DESCRICAO, ";
                            sql += "VENAF_INATIVO=@VENAF_INATIVO ";
                            sql += "WHERE VENAF_ID=@VENAF_ID";

                            ret = DataAccessManager.ExecuteNonQuery(sql, new MySqlParameter[]{
                                new MySqlParameter("VENAF_FILIAL_ID", Store),
                                new MySqlParameter("VENAF_CODIGO", cadastro.cCodigo),
                                new MySqlParameter("VENAF_DESCRICAO", cadastro.cNome),
                                new MySqlParameter("VENAF_INATIVO", false),
                                new MySqlParameter("VENAF_ID", cadastro.nCodTabPreco),
                            });
                        }
                        else
                        {
                            //
                            //
                            //
                            sql = "INSERT INTO venaf( ";
                            sql += "VENAF_ID, ";
                            sql += "VENAF_FILIAL_ID, ";
                            sql += "VENAF_CODIGO, ";
                            sql += "VENAF_DESCRICAO, ";
                            sql += "VENAF_INATIVO ";
                            sql += ") values (";
                            sql += "@VENAF_ID, ";
                            sql += "@VENAF_FILIAL_ID, ";
                            sql += "@VENAF_CODIGO, ";
                            sql += "@VENAF_DESCRICAO, ";
                            sql += "@VENAF_INATIVO ";
                            sql += ") ";

                            ret = DataAccessManager.ExecuteNonQuery(sql, new MySqlParameter[]{
                                new MySqlParameter("VENAF_ID", cadastro.nCodTabPreco),
                                new MySqlParameter("VENAF_FILIAL_ID", Store),
                                new MySqlParameter("VENAF_CODIGO", cadastro.cCodigo),
                                new MySqlParameter("VENAF_DESCRICAO", cadastro.cNome),
                                new MySqlParameter("VENAF_INATIVO", false),
                            });
                        }

                        if (ret != null)
                        {
                            break;
                        }

                        //
                        //
                        //
                        int paginaItem = 1;

                        tprItensListarRequest tprItensListarRequest = new tprItensListarRequest();
                        tprItensListarRequest.nPagina = paginaItem.ToString();
                        tprItensListarRequest.nCodTabPreco = cadastro.nCodTabPreco;
                        tprItensListarRequest.nRegPorPagina = "500";

                        tprItensListarResponse tprItensListarResponse = tabelaPrecosSoapClient.ListarTabelaItens(tprItensListarRequest);

                        int paginasItem = ToInt(tprItensListarResponse.nTotPaginas);

                        do
                        {
                            itensTabela[] itensTabelas = tprItensListarResponse.listaTabelaPreco.itensTabela;

                            foreach (itensTabela itemTabela in itensTabelas)
                            {
                                //if (!itemTabela.cCodigoProduto.Equals("CR163"))
                                //{
                                //    continue;
                                //}

                                //if (itemTabela.nCodProd != null && itemTabela.nValorTabela != 0)
                                //{
                                sql = "SELECT COUNT(*) ";
                                sql += "FROM venag ";
                                sql += "WHERE VENAG_FILIAL_ID=@VENAG_FILIAL_ID AND VENAG_TABELA_ID=@VENAG_TABELA_ID AND VENAG_PRODUTO_ID=@VENAG_PRODUTO_ID";

                                dataTable = DataAccessManager.ExecuteDataTable(sql, new MySqlParameter[]{
                                        new MySqlParameter("VENAG_FILIAL_ID", Store),
                                        new MySqlParameter("VENAG_TABELA_ID", cadastro.nCodTabPreco),
                                        new MySqlParameter("VENAG_PRODUTO_ID", itemTabela.nCodProd),
                                        });

                                if (ToInt(dataTable.Rows[0][0]) > 0)
                                {
                                    sql = "UPDATE venag SET ";
                                    sql += "VENAG_TABELA_ID=@VENAG_TABELA_ID, ";
                                    sql += "VENAG_PRODUTO_ID=@VENAG_PRODUTO_ID, ";
                                    sql += "VENAG_DT_ATUALIZACAO=@VENAG_DT_ATUALIZACAO, ";
                                    sql += "VENAG_PRECO=@VENAG_PRECO ";
                                    sql += "WHERE VENAG_FILIAL_ID=@VENAG_FILIAL_ID AND VENAG_TABELA_ID=@VENAG_TABELA_ID AND VENAG_PRODUTO_ID=@VENAG_PRODUTO_ID";

                                    ret = DataAccessManager.ExecuteNonQuery(sql, new MySqlParameter[]{
                                        //new MySqlParameter("VENAG_ID", Guid.NewGuid().ToString()),
                                            new MySqlParameter("VENAG_FILIAL_ID", Store),
                                            new MySqlParameter("VENAG_TABELA_ID", cadastro.nCodTabPreco),
                                            new MySqlParameter("VENAG_PRODUTO_ID", itemTabela.nCodProd),
                                            new MySqlParameter("VENAG_DT_ATUALIZACAO", DateTime.Now),
                                            new MySqlParameter("VENAG_PRECO", itemTabela.nValorTabela),
                                            });
                                }
                                else
                                {
                                    sql = "INSERT INTO venag( ";
                                    sql += "VENAG_ID, ";
                                    sql += "VENAG_FILIAL_ID, ";
                                    sql += "VENAG_TABELA_ID, ";
                                    sql += "VENAG_PRODUTO_ID, ";
                                    sql += "VENAG_PRECO, ";
                                    sql += "VENAG_DT_ATUALIZACAO ";
                                    sql += ") values (";
                                    sql += "@VENAG_ID, ";
                                    sql += "@VENAG_FILIAL_ID, ";
                                    sql += "@VENAG_TABELA_ID, ";
                                    sql += "@VENAG_PRODUTO_ID, ";
                                    sql += "@VENAG_PRECO, ";
                                    sql += "VENAG_DT_ATUALIZACAO ";
                                    sql += ") ";

                                    ret = DataAccessManager.ExecuteNonQuery(sql, new MySqlParameter[]{
                                            new MySqlParameter("VENAG_ID", Guid.NewGuid().ToString()),
                                            new MySqlParameter("VENAG_FILIAL_ID", Store),
                                            new MySqlParameter("VENAG_TABELA_ID", cadastro.nCodTabPreco),
                                            new MySqlParameter("VENAG_PRODUTO_ID", itemTabela.nCodProd),
                                            new MySqlParameter("VENAG_PRECO", itemTabela.nValorTabela),
                                            new MySqlParameter("VENAG_DT_ATUALIZACAO", DateTime.Now),
                                        });
                                }

                                if (ret != null)
                                {
                                    break;
                                }
                                //}

                                Log($"{cadastro.cNome}{itemTabela.nCodProd}");
                            }

                            if (ret != null)
                            {
                                break;
                            }

                            paginaItem++;

                            if (paginaItem > paginasItem)
                            {
                                break;
                            }

                            tprItensListarRequest.nPagina = paginaItem.ToString();
                            tprItensListarRequest.nCodTabPreco = cadastro.nCodTabPreco;

                            tprItensListarResponse = tabelaPrecosSoapClient.ListarTabelaItens(tprItensListarRequest);

                        } while (true);

                        registro++;
                    }

                    if (ret != null)
                    {
                        break;
                    }

                    pagina++;

                    if (pagina > paginas)
                    {
                        break;
                    }

                    tprListarRequest.nPagina = pagina.ToString();

                    tprListarResponse = tabelaPrecosSoapClient.ListarTabelasPreco(tprListarRequest);

                } while (true);
            }
            catch (Exception e)
            {
                Log(e);
            }

            Log("TaskMonitorarTabelaPreco finalizado");

            Delay(60 * 60 * 6);
        }

        /// <summary>
        /// 
        /// </summary>
        public void TaskMonitorarVendedores()
        {
            Log($"TaskMonitorarVendedores iniciado...");

            try
            {
                object ret = null;

                OmieManager.GetInstance().AppKey = ToString(GetCustomParameter("PARAM_0001"));
                OmieManager.GetInstance().SecretKey = ToString(GetCustomParameter("PARAM_0002"));

                int pagina = 1;
                int registro = 1;
                int filial = 12;

                Khronus.Framework.Integration.Omie.VendedoresCadastro.vendListarRequest vendListarRequest = new Khronus.Framework.Integration.Omie.VendedoresCadastro.vendListarRequest();

                vendListarRequest.pagina = pagina.ToString();

                Khronus.Framework.Integration.Omie.VendedoresCadastro.vendListarResponse vendListarResponse = OmieManager.GetInstance().GetVendedores().GetSoapClient().ListarVendedores(vendListarRequest);

                int paginas = ToInt(vendListarResponse.total_de_paginas);
                int registros = ToInt(vendListarResponse.total_de_registros);

                do
                {
                    Khronus.Framework.Integration.Omie.VendedoresCadastro.cadastro[] cadastros = vendListarResponse.cadastro;

                    foreach (Khronus.Framework.Integration.Omie.VendedoresCadastro.cadastro cadastro in cadastros)
                    {

                        String sql = "SELECT COUNT(*) ";
                        sql += "FROM tban ";
                        sql += "WHERE AN_FILIAL=@AN_FILIAL AND AN_CODIGO=@AN_CODIGO";

                        DataTable dataTable = DataAccessManager.ExecuteDataTable(sql, new MySqlParameter[]{
                            new MySqlParameter("AN_FILIAL", filial),
                            new MySqlParameter("AN_CODIGO", cadastro.codigo),
                        });

                        if (ToInt(dataTable.Rows[0][0]) > 0)
                        {
                            //sql = "UPDATE tban SET ";
                            //sql += "AN_TIPO_CAD=@AN_TIPO_CAD, ";
                            //sql += "AN_NOME=@AN_NOME, ";
                            //sql += "AN_NOME_FANTASIA=@AN_NOME_FANTASIA, ";
                            //sql += "AN_EMAIL=@AN_EMAIL";
                            ////sql += "AN_FONE1=@AN_FONE1";
                            //sql += " WHERE AN_FILIAL=@AN_FILIAL AND AN_CODIGO=@AN_CODIGO";

                            //ret = DataAccessManager.ExecuteNonQuery(sql, new MySqlParameter[]{
                            //    new MySqlParameter("AN_FILIAL", filial),
                            //    new MySqlParameter("AN_CODIGO", cadastro.codigo),
                            //    new MySqlParameter("AN_TIPO_CAD", "VE;"),
                            //    new MySqlParameter("AN_NOME", cadastro.nome),
                            //     new MySqlParameter("AN_NOME_FANTASIA", cadastro.nome),
                            //     //new MySqlParameter("AN_FONE1", cadastro.),

                            //    //new MySqlParameter("AN_FONE1", cadastro.nome),
                            //    //new MySqlParameter("AN_EMAIL", cadastro.email),
                            //    new MySqlParameter("AN_EMAIL", cadastro.email.Replace(',',';')),
                            //});
                        }
                        else
                        {
                            sql = "INSERT INTO tban(";
                            sql += "AN_ID, ";
                            sql += "AN_FILIAL, ";
                            sql += "AN_CODIGO, ";
                            sql += "AN_TIPO_CAD, ";
                            sql += "AN_NOME, ";
                            sql += "AN_NOME_FANTASIA, ";
                            sql += "AN_EMAIL";
                            sql += ") VALUES(";
                            sql += "@AN_ID, ";
                            sql += "@AN_FILIAL, ";
                            sql += "@AN_CODIGO, ";
                            sql += "@AN_TIPO_CAD, ";
                            sql += "@AN_NOME, ";
                            sql += "@AN_NOME_FANTASIA, ";
                            sql += "@AN_EMAIL";
                            sql += ")";

                            ret = DataAccessManager.ExecuteNonQuery(sql, new MySqlParameter[]{
                                new MySqlParameter("AN_ID", Guid.NewGuid().ToString()),
                                new MySqlParameter("AN_FILIAL", filial),
                                new MySqlParameter("AN_CODIGO", cadastro.codigo),
                                new MySqlParameter("AN_TIPO_CAD", "VE"),
                                new MySqlParameter("AN_NOME", cadastro.nome),
                                new MySqlParameter("AN_NOME_FANTASIA", cadastro.nome),
                                 new MySqlParameter("AN_EMAIL", cadastro.email.Replace(',',';')),
                            });
                        }

                        if (ret != null)
                        {
                            break;
                        }

                        registro++;
                    }

                    if (ret != null)
                    {
                        break;
                    }

                    pagina++;

                    if (pagina > paginas)
                    {
                        break;
                    }

                    vendListarRequest.pagina = pagina.ToString();

                    vendListarResponse = OmieManager.GetInstance().GetVendedores().GetSoapClient().ListarVendedores(vendListarRequest);

                } while (true);
            }
            catch (Exception e)
            {
                Log(e);
            }

            Log($"TaskMonitorarVendedores finalizado...");

            Delay(60);
        }

        /// <summary>
        /// 
        /// </summary>
        public void TaskMonitorarParceiros()
        {
            Log("TaskMonitorarParceiros iniciado...");

            try
            {
                OmieManager.GetInstance().AppKey = ToString(GetCustomParameter("PARAM_0001"));
                OmieManager.GetInstance().SecretKey = ToString(GetCustomParameter("PARAM_0002"));

                Object ret = null;

                String sql = null;
                DataTable dataTable = null;

                int pagina = 1;
                int registro = 1;

                ClientesCadastroSoapClient clientesCadastroSoapClient = OmieManager.GetInstance().GetCliente().GetSoapClient();

                clientes_list_request clientes_list_request = new clientes_list_request();
                clientes_list_request.pagina = pagina.ToString();
                clientes_list_request.filtrar_apenas_alteracao = "S";
                //clientes_list_request.filtrar_por_data_de = DateTime.Now.AddDays(-2).ToString("dd/MM/yyyy");
                clientes_list_request.filtrar_por_data_de = DateTime.Now.AddMinutes(-5).ToString("dd/MM/yyyy");
                clientes_list_request.filtrar_por_hora_de = "00:00:00";
                clientes_list_request.filtrar_por_data_ate = DateTime.Now.ToString("dd/MM/yyyy");
                clientes_list_request.filtrar_por_hora_ate = "23:59:59";

                clientes_listfull_response clientes_listfull_response = clientesCadastroSoapClient.ListarClientes(clientes_list_request);

                //clientes_list_request clientes_list_request = new clientes_list_request();
                //clientes_list_request.pagina = pagina.ToString();

                //clientes_listfull_response clientes_listfull_response = frmMain.clientesCadastroSoapClient.ListarClientes(clientes_list_request);

                int paginas = ToInt(clientes_listfull_response.total_de_paginas);
                int registros = ToInt(clientes_listfull_response.total_de_registros);

                do
                {
                    clientes_cadastro[] cadastros = clientes_listfull_response.clientes_cadastro;

                    foreach (clientes_cadastro cadastro in cadastros)
                    {

                        //if (cadastro.nome_fantasia.ToString().Contains("NOVA CAMPISCINA"))
                        //{
                        //    string aqui = "";

                        //}
                        String tag = null;

                        tags[] tags = cadastro.tags;

                        foreach (tags t in tags)
                        {
                            if (t.tag.Trim().Equals("Cliente"))
                            {
                                tag += "CL;";
                                //break;
                            }
                            else if (t.tag.Trim().Equals("Transportadora"))
                            {
                                tag += "TR;";
                            }
                            else if (t.tag.Trim().Equals("Fornecedor"))
                            {
                                tag += "FO;";
                            }
                        }

                        //
                        //
                        //
                        if (tag != null)
                        {
                            //
                            //
                            //
                            String tabelaPreco = null;

                            foreach (tags t in tags)
                            {
                                if (t.tag.Trim().Contains("TABELA"))
                                {
                                    tabelaPreco = t.tag.Trim();

                                    break;
                                }
                            }

                            String email = null;
                            if (cadastro.email != null)
                            {
                                email = cadastro.email.Replace(",", "; ");
                            }

                            //
                            //
                            //
                            String cTransp = null;

                            foreach (tags t in tags)
                            {
                                if (t.tag.Trim().Contains("TP."))
                                {
                                    String[] transp = t.tag.Split('/');

                                    if (transp.Length > 0)
                                    {
                                        String transportadora = transp[0].Replace("TP.", "").Trim();

                                        sql = "SELECT ";
                                        sql += "AN_CODIGO ";
                                        sql += "FROM tban ";
                                        sql += "WHERE AN_FILIAL=@AN_FILIAL AND AN_NOME_FANTASIA=@AN_NOME_FANTASIA";

                                        dataTable = DataAccessManager.ExecuteDataTable(sql, new MySqlParameter[]{
                                                new MySqlParameter("AN_FILIAL", Store),
                                                new MySqlParameter("AN_NOME_FANTASIA", transportadora),
                                            });

                                        if (dataTable.Rows.Count > 0)
                                        {
                                            cTransp = dataTable.Rows[0]["AN_CODIGO"].ToString();
                                        }

                                        break;
                                    }
                                }
                            }

                            //string entEndereco = cadastro.enderecoEntrega.entEndereco != null ? cadastro.enderecoEntrega.entEndereco : null;
                            //string entNumero = cadastro.enderecoEntrega.entNumero != null ? cadastro.enderecoEntrega.entNumero : null;
                            //string entBairro = cadastro.enderecoEntrega.entBairro != null ? cadastro.enderecoEntrega.entBairro : null;

                            string enderecoEntrega = "";

                            //enderecoEntrega = cadastro.enderecoEntrega.entEndereco != null ?
                            //                  cadastro.enderecoEntrega.entEndereco + ", " +
                            //                  cadastro.enderecoEntrega.entNumero + " - " +
                            //                  cadastro.enderecoEntrega.entBairro : null;

                            if (cadastro.enderecoEntrega?.entEndereco != null)
                            {
                                enderecoEntrega = 
                                    cadastro.enderecoEntrega.entEndereco + ", " +
                                    cadastro.enderecoEntrega.entNumero + 
                                    (!IsNullOrEmpty(cadastro.enderecoEntrega.entBairro) ? $", {cadastro.enderecoEntrega.entBairro}" : "") +
                                    (!IsNullOrEmpty(cadastro.enderecoEntrega.entCidade) ? $", {cadastro.enderecoEntrega.entCidade}" : "") +
                                    (!IsNullOrEmpty(cadastro.enderecoEntrega.entEstado) ? $", {cadastro.enderecoEntrega.entEstado}" : "") +
                                    (!IsNullOrEmpty(cadastro.enderecoEntrega.entCEP) ? $", {cadastro.enderecoEntrega.entCEP}" : "")
                                ;
                            }

                            //if (string.IsNullOrWhiteSpace(enderecoEntrega))
                            //{
                            //    enderecoEntrega = cadastro.endereco != null ?
                            //                  cadastro.endereco + ", " +
                            //                  cadastro.endereco_numero + " - " +
                            //                  cadastro.bairro : null;

                            //}

                            sql = "SELECT ";
                            sql += "COUNT(*) ";
                            sql += "FROM tban ";
                            sql += "WHERE AN_FILIAL=@AN_FILIAL AND AN_CODIGO=@AN_CODIGO";

                            dataTable = DataAccessManager.ExecuteDataTable(sql, new MySqlParameter[]{
                                    new MySqlParameter("AN_FILIAL", Store),
                                    new MySqlParameter("AN_CODIGO", cadastro.codigo_cliente_omie),
                                });

                            if (ToInt(dataTable.Rows[0][0]) > 0)
                            {
                                sql = "UPDATE tban SET ";
                                sql += "AN_TIPO_CAD=@AN_TIPO_CAD, ";
                                sql += "AN_NOME=@AN_NOME, ";
                                sql += "AN_NOME_FANTASIA=@AN_NOME_FANTASIA, ";
                                sql += "AN_CNPJ_CPF=@AN_CNPJ_CPF, ";
                                sql += "AN_IE_RG=@AN_IE_RG, ";
                                sql += "AN_CEP_NUMERO=@AN_CEP_NUMERO, ";
                                sql += "AN_ENDERECO_ENTREGA=@AN_ENDERECO_ENTREGA, ";
                                sql += "AN_ENDERECO=@AN_ENDERECO, ";
                                sql += "AN_NUMERO=@AN_NUMERO, ";
                                sql += "AN_COMPLEMENTO=@AN_COMPLEMENTO, ";
                                sql += "AN_BAIRRO=@AN_BAIRRO, ";
                                sql += "AN_COD_CIDADE=@AN_COD_CIDADE, ";
                                sql += "AN_CIDADE=@AN_CIDADE, ";
                                sql += "AN_COD_UF=@AN_COD_UF, ";
                                sql += "AN_COD_PAIS=@AN_COD_PAIS, ";
                                sql += "AN_EMAIL=@AN_EMAIL, ";
                                sql += "AN_FONE1=@AN_FONE1, ";
                                sql += "AN_FONE2=@AN_FONE2, ";
                                sql += "AN_CEL=@AN_CEL, ";
                                sql += "AN_FAX=@AN_FAX, ";
                                sql += "AN_TABELA_PRECO=@AN_TABELA_PRECO, ";
                                sql += "AN_CONTATO=@AN_CONTATO, ";
                                sql += "AN_COD_VENDEDOR=@AN_COD_VENDEDOR, ";
                                sql += "AN_COD_TRANSPORTADORA=@AN_COD_TRANSPORTADORA, ";
                                sql += "AN_DT_ULT_ALT=@AN_DT_ULT_ALT, ";
                                sql += "AN_INATIVO=@AN_INATIVO ";
                                sql += "WHERE AN_FILIAL=@AN_FILIAL AND AN_CODIGO=@AN_CODIGO";

                                //parcelaListarRequest parcelaListarRequest = new parcelaListarRequest();
                                //parcelaListarRequest.pagina = pagina.ToString();

                                ret = DataAccessManager.ExecuteNonQuery(sql, new MySqlParameter[]{
                                        new MySqlParameter("AN_FILIAL", 12),
                                        new MySqlParameter("AN_CODIGO", cadastro.codigo_cliente_omie),
                                        new MySqlParameter("AN_TIPO_CAD", tag),
                                        new MySqlParameter("AN_NOME", cadastro.razao_social),
                                        new MySqlParameter("AN_NOME_FANTASIA", cadastro.nome_fantasia),
                                        new MySqlParameter("AN_CNPJ_CPF", cadastro.cnpj_cpf),
                                        new MySqlParameter("AN_IE_RG", cadastro.inscricao_estadual),
                                        new MySqlParameter("AN_CEP_NUMERO", cadastro.cep),
                                        new MySqlParameter("AN_ENDERECO_ENTREGA", enderecoEntrega),
                                        new MySqlParameter("AN_ENDERECO", cadastro.endereco),
                                        new MySqlParameter("AN_NUMERO", cadastro.endereco_numero),
                                        new MySqlParameter("AN_COMPLEMENTO", cadastro.complemento),
                                        new MySqlParameter("AN_BAIRRO", cadastro.bairro),
                                        new MySqlParameter("AN_COD_CIDADE", cadastro.cidade_ibge),
                                        new MySqlParameter("AN_CIDADE", SubString(cadastro.cidade, 0, cadastro.cidade.IndexOf("(")).Trim()),
                                        new MySqlParameter("AN_COD_UF", cadastro.estado),
                                        new MySqlParameter("AN_COD_PAIS", null),
                                        new MySqlParameter("AN_EMAIL", email),

                                        new MySqlParameter("AN_FONE1", cadastro.telefone1_ddd + cadastro.telefone1_numero),
                                        new MySqlParameter("AN_FONE2", cadastro.telefone2_ddd + cadastro.telefone2_numero),
                                        new MySqlParameter("AN_CEL", null),
                                        new MySqlParameter("AN_FAX", cadastro.fax_ddd + cadastro.fax_numero),
                                        new MySqlParameter("AN_CONTATO", cadastro.contato),

                                        new MySqlParameter("AN_TABELA_PRECO", tabelaPreco),
                                        new MySqlParameter("AN_COD_VENDEDOR", cadastro.recomendacoes.codigo_vendedor),
                                        new MySqlParameter("AN_COD_TRANSPORTADORA", cTransp),
                                        new MySqlParameter("AN_DT_ULT_ALT", DateTime.Now),
                                        new MySqlParameter("AN_INATIVO", cadastro.inativo.Equals("S") ? true: false)
                                    });
                            }
                            else
                            {
                                sql = "INSERT INTO tban( ";
                                sql += "AN_FILIAL, ";
                                sql += "AN_CODIGO, ";
                                sql += "AN_TIPO_CAD, ";
                                sql += "AN_NOME, ";
                                sql += "AN_NOME_FANTASIA, ";
                                sql += "AN_CNPJ_CPF, ";
                                sql += "AN_IE_RG, ";
                                sql += "AN_CEP_NUMERO, ";
                                sql += "AN_ENDERECO_ENTREGA, ";
                                sql += "AN_ENDERECO, ";
                                sql += "AN_NUMERO, ";
                                sql += "AN_COMPLEMENTO, ";
                                sql += "AN_BAIRRO, ";
                                sql += "AN_COD_CIDADE, ";
                                sql += "AN_CIDADE, ";
                                sql += "AN_COD_UF, ";
                                sql += "AN_COD_PAIS, ";
                                sql += "AN_EMAIL, ";
                                sql += "AN_FONE1, ";
                                sql += "AN_FONE2, ";
                                sql += "AN_CEL, ";
                                sql += "AN_FAX, ";
                                sql += "AN_TABELA_PRECO, ";
                                sql += "AN_CONTATO, ";
                                sql += "AN_COD_VENDEDOR, ";
                                sql += "AN_COD_TRANSPORTADORA, ";
                                sql += "AN_INATIVO ";
                                sql += ") values (";
                                sql += "@AN_FILIAL, ";
                                sql += "@AN_CODIGO, ";
                                sql += "@AN_TIPO_CAD, ";
                                sql += "@AN_NOME, ";
                                sql += "@AN_NOME_FANTASIA, ";
                                sql += "@AN_CNPJ_CPF, ";
                                sql += "@AN_IE_RG, ";
                                sql += "@AN_CEP_NUMERO, ";
                                sql += "@AN_ENDERECO_ENTREGA, ";
                                sql += "@AN_ENDERECO, ";
                                sql += "@AN_NUMERO, ";
                                sql += "@AN_COMPLEMENTO, ";
                                sql += "@AN_BAIRRO, ";
                                sql += "@AN_COD_CIDADE, ";
                                sql += "@AN_CIDADE, ";
                                sql += "@AN_COD_UF, ";
                                sql += "@AN_COD_PAIS, ";
                                sql += "@AN_EMAIL, ";
                                sql += "@AN_FONE1, ";
                                sql += "@AN_FONE2, ";
                                sql += "@AN_CEL, ";
                                sql += "@AN_FAX, ";
                                sql += "@AN_TABELA_PRECO, ";
                                sql += "@AN_CONTATO, ";
                                sql += "@AN_COD_VENDEDOR, ";
                                sql += "@AN_COD_TRANSPORTADORA, ";
                                sql += "@AN_INATIVO ";
                                sql += ") ";

                                ret = DataAccessManager.ExecuteNonQuery(sql, new MySqlParameter[]{
                                        new MySqlParameter("AN_FILIAL", Store),
                                        new MySqlParameter("AN_CODIGO", cadastro.codigo_cliente_omie),
                                        new MySqlParameter("AN_TIPO_CAD", tag),
                                        new MySqlParameter("AN_NOME", cadastro.razao_social),
                                        new MySqlParameter("AN_NOME_FANTASIA", cadastro.nome_fantasia),
                                        new MySqlParameter("AN_CNPJ_CPF", cadastro.cnpj_cpf),
                                        new MySqlParameter("AN_IE_RG", cadastro.inscricao_estadual),
                                        new MySqlParameter("AN_CEP_NUMERO", cadastro.cep),
                                        new MySqlParameter("AN_ENDERECO_ENTREGA", enderecoEntrega),
                                        new MySqlParameter("AN_ENDERECO", cadastro.endereco),
                                        new MySqlParameter("AN_NUMERO", cadastro.endereco_numero),
                                        new MySqlParameter("AN_COMPLEMENTO", cadastro.complemento),
                                        new MySqlParameter("AN_BAIRRO", cadastro.bairro),
                                        new MySqlParameter("AN_COD_CIDADE", cadastro.cidade_ibge),
                                        new MySqlParameter("AN_CIDADE", SubString(cadastro.cidade, 0, cadastro.cidade.IndexOf("(")).Trim()),
                                        new MySqlParameter("AN_COD_UF", cadastro.estado),
                                        new MySqlParameter("AN_COD_PAIS", null),
                                        new MySqlParameter("AN_EMAIL", email),
                                        new MySqlParameter("AN_FONE1", cadastro.telefone1_ddd + cadastro.telefone1_numero),
                                        new MySqlParameter("AN_FONE2", cadastro.telefone2_ddd + cadastro.telefone2_numero),
                                        new MySqlParameter("AN_CEL", null),
                                        new MySqlParameter("AN_FAX", cadastro.fax_ddd + cadastro.fax_numero),
                                        new MySqlParameter("AN_CONTATO", cadastro.contato),
                                        new MySqlParameter("AN_TABELA_PRECO", tabelaPreco),
                                        new MySqlParameter("AN_COD_VENDEDOR", cadastro.recomendacoes.codigo_vendedor),
                                        new MySqlParameter("AN_COD_TRANSPORTADORA", cTransp),
                                        new MySqlParameter("AN_INATIVO", cadastro.inativo.Equals("S") ? true: false)
                                    });
                            }

                            if (ret != null)
                            {
                                break;
                            }
                        }
                        //}

                        registro++;

                        Log(cadastro.nome_fantasia);
                    }

                    if (ret != null)
                    {
                        break;
                    }

                    pagina++;

                    if (pagina > paginas)
                    {
                        break;
                    }

                    clientes_list_request.pagina = pagina.ToString();

                    clientes_listfull_response = clientesCadastroSoapClient.ListarClientes(clientes_list_request);

                } while (true);
            }
            catch (Exception e)
            {
                Log(e);
            }

            Log("TaskMonitorarParceiros finalizado");

            Delay(60);
        }

        /// <summary>
        /// Inclui e altera pedidos no Omie
        /// MIGRADO PARA O PROJETO TASKS
        /// </summary>
        void TaskMonitorarPedidosVSIntegra()
        {
            Log("TaskMonitorarPedidosVSIntegra iniciado...");

            try
            {
                OmieManager.GetInstance().AppKey = ToString(GetCustomParameter("PARAM_0001"));
                OmieManager.GetInstance().SecretKey = ToString(GetCustomParameter("PARAM_0002"));

                PedidoVendaProdutoSoapClient pedidoVendaProdutoSoapClient = OmieManager.GetInstance().GetPedidoVenda().GetSoapClient();

                IEnumerable<PedidoBO> pedidoListBO = BusinessObjectManager.ListByFilter<PedidoBO>(
                    $"BP_FILIAL={Store} " +
                    $"AND BP_STATUS='01' " +
                    $"ORDER BY BP_CODIGO DESC"
                );

                foreach (PedidoBO pedidoBO in pedidoListBO)
                {
                    if (!IsRunning)
                    {
                        break;
                    }

                    pedido_venda_produto_response pedido_venda_produto_response = new pedido_venda_produto_response();

                    object ret = null;
                    string status = pedidoBO.BP_STATUS;
                    string statusMotivo = pedidoBO.BP_STATUS_MOTIVO;

                    string numeroPedido = ToString(pedidoBO.BP_NUM_PED);
                    string cPed = ToString(pedidoBO.BP_CODIGO);

                    if (numeroPedido.Equals("61520"))
                    {
                        continue;
                    }

                    DateTime dataPrevisao = ToDate(pedidoBO.BP_DT_EMISSAO);

                    pvpConsultarResponse pvpConsultarResponse = new pvpConsultarResponse();

                    pedido_venda_produto pedido_venda_produto = new pedido_venda_produto();

                    cabecalho cabecalho = new cabecalho();

                    string parcela = "";

                    bool pedidoEncontrado = false;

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

                        cabecalho.codigo_pedido_integracao = ToString(cIntegracao);

                        List<det> detList = new List<det>();

                        pvpConsultarRequest pvpConsultarRequest = new pvpConsultarRequest();

                        if (!string.IsNullOrWhiteSpace(numeroPedido))
                        {
                            pvpConsultarRequest.numero_pedido = numeroPedido;

                            pvpConsultarResponse = pedidoVendaProdutoSoapClient.ConsultarPedido(pvpConsultarRequest);

                            pedido_venda_produto = pvpConsultarResponse.pedido_venda_produto;

                            if (pedido_venda_produto != null)
                            {
                                //
                                //Excluir os itens
                                //
                                if (pedido_venda_produto.det != null)
                                {
                                    List<det> dets = new List<det>(pedido_venda_produto.det);

                                    foreach (det item in dets)
                                    {
                                        item.produto.valor_desconto = 0;
                                        item.produto.valor_descontoSpecified = false;
                                        item.produto.percentual_desconto = 0;
                                        item.produto.percentual_descontoSpecified = false;
                                        item.produto.valor_total = 0;
                                        item.produto.valor_totalSpecified = false;
                                        item.produto.tipo_desconto = null;

                                        if (string.IsNullOrEmpty(item.ide.codigo_item_integracao))
                                        {
                                            item.ide.codigo_item_integracao = item.ide.codigo_item;
                                        }

                                        item.ide.acao_item = "E";

                                        detList.Add(item);
                                    }
                                }

                                cabecalho = pedido_venda_produto.cabecalho;

                                string etapaPedido = cabecalho.etapa;

                                if (etapaPedido.Equals("60"))
                                {
                                    throw new DiscardedException(etapaPedido);
                                }
                                //10, 20, 30, 40, 50, 70 ou 80
                                //

                                DateTime dataPrevisaoOmie = ToDate(pedido_venda_produto.cabecalho.data_previsao + " 00:00:00");

                                //atualiza a data das parcelas
                                //
                                if (dataPrevisaoOmie != dataPrevisao)
                                {
                                    if (ToString(pedidoBO.BP_COD_COND_PGTO).Equals(pedido_venda_produto.cabecalho.codigo_parcela))
                                    {
                                        pedido_venda_produto.lista_parcelas = null;

                                        pedido_venda_produto.cabecalho.numero_pedido = "";
                                        pedido_venda_produto.informacoes_adicionais = null;

                                        pedido_venda_produto.cabecalho.codigo_parcela = "Z52";

                                        pedido_venda_produto.cabecalho.data_previsao = dataPrevisao.ToString("dd/MM/yyyy");
                                        pedido_venda_produto.det = null;

                                        pedido_venda_produto_response = pedidoVendaProdutoSoapClient.AlterarPedidoVenda(pedido_venda_produto);

                                        if (!pedido_venda_produto_response.codigo_status.Equals("0"))
                                        {
                                            throw new Exception(pedido_venda_produto_response.descricao_status);
                                        }

                                        //Thread.Sleep(1000 * 60);

                                        //pvpConsultarResponse = pedidoVendaProdutoSoapClient.ConsultarPedido(pvpConsultarRequest);

                                        //pedido_venda_produto = pvpConsultarResponse.pedido_venda_produto;

                                        //Thread.Sleep(1000 * 60);
                                    }

                                }

                                cabecalho.data_previsao = dataPrevisao.ToString("dd/MM/yyyy");
                                cabecalho.numero_pedido = "";
                                cabecalho.qtde_parcelas = null;

                                cabecalho.valor_desconto_pedido = null;
                                cabecalho.valor_desconto_pedidoSpecified = false;

                                pedido_venda_produto.total_pedido.valor_descontos = 0;
                                pedido_venda_produto.total_pedido.valor_descontosSpecified = false;

                                pedido_venda_produto.frete.outras_despesas = 0;
                                pedido_venda_produto.frete.outras_despesasSpecified = true;

                                pedido_venda_produto.frete.valor_frete = null;
                                pedido_venda_produto.frete.valor_freteSpecified = false;

                                pedido_venda_produto.total_pedido.base_calculo_icms = null;
                                pedido_venda_produto.total_pedido.base_calculo_icmsSpecified = false;

                                pedido_venda_produto.total_pedido.valor_mercadorias = null;
                                pedido_venda_produto.total_pedido.valor_mercadoriasSpecified = false;

                                pedido_venda_produto.total_pedido.base_calculo_st = null;
                                pedido_venda_produto.total_pedido.base_calculo_icmsSpecified = false;

                                pedido_venda_produto.total_pedido.valor_total_pedido = null;
                                pedido_venda_produto.total_pedido.valor_total_pedidoSpecified = false;

                                //pedido_venda_produto. = null;
                                //pedido_venda_produto.frete.valor_freteSpecified = false;

                                //cabecalho.tipo_desconto_pedido = "";

                                pedido_venda_produto.lista_parcelas = null;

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

                        cabecalho.codigo_cliente = ToString(pedidoBO.BP_COD_CLI_FOR);
                        //cabecalho.data_previsao = ToDate(pedidoBO.BP_DT_EMISSAO).Value.ToString("dd/MM/yyyy");

                        cabecalho.data_previsao = dataPrevisao.ToString("dd/MM/yyyy");

                        cabecalho.codigo_parcela = ToString(pedidoBO.BP_COD_COND_PGTO);
                        cabecalho.codigo_cenario_impostos = ToString(pedidoBO.BP_TIPO_CAD).Equals("O") ? "1367804403" : "1360538014";

                        cabecalho.valor_desconto_pedido = 0;
                        cabecalho.valor_desconto_pedidoSpecified = true;

                        if (ToDecimal(pedidoBO.BP_VL_DESC) > 0)
                        {
                            //cabecalho.valor_desconto_pedido = null;
                            cabecalho.valor_desconto_pedido = ToDecimal(pedidoBO.BP_VL_DESC);
                            cabecalho.valor_desconto_pedidoSpecified = true;
                            cabecalho.tipo_desconto_pedido = "V";
                        }

                        //
                        //Busca Cliente
                        //
                        ParceiroBO parceiroBO = BusinessObjectManager.FindByFilter<ParceiroBO>($"AN_FILIAL='{pedidoBO.BP_FILIAL}' AND AN_CODIGO={pedidoBO.BP_COD_CLI_FOR}");

                        bool found = parceiroBO != null;

                        if (!found)
                        {
                            throw new Exception("Cliente não encontrado");
                        }

                        //
                        // informacoes adicionais
                        //
                        string numeroPedidoCliente = string.IsNullOrWhiteSpace(ToString(pedidoBO.BP_PED_CLI)) ? null : ToString(pedidoBO.BP_PED_CLI);
                        informacoes_adicionais informacoes_adicionais = new informacoes_adicionais();
                        informacoes_adicionais.codigo_categoria = "1.01.01";
                        informacoes_adicionais.codigo_conta_corrente = ToString(pedidoBO.BP_COD_FORMA_PGTO);
                        informacoes_adicionais.contato = ToString(parceiroBO.Contato);
                        informacoes_adicionais.utilizar_emails = ToString(parceiroBO.Email);
                        //informacoes_adicionais.dados_adicionais_nf = ToString(pedidoBO.BP_OBS_NF);
                        informacoes_adicionais.codVend = ToString(pedidoBO.BP_COD_COMP_VEND);
                        informacoes_adicionais.numero_pedido_cliente = pedidoBO.BP_PED_CLI;

                        string observacoesNota = $" Número do pedido do cliente: {numeroPedidoCliente}";

                        informacoes_adicionais.dados_adicionais_nf = numeroPedidoCliente != null ? ToString(pedidoBO.BP_OBS_NF).Replace(observacoesNota, "") + $" Número do pedido do cliente: {numeroPedidoCliente}" : ToString(pedidoBO.BP_OBS_NF);

                        frete frete = new frete();
                        frete.codigo_transportadora = ToString(pedidoBO.BP_COD_TRANSP);
                        frete.quantidade_volumes = ToString(pedidoBO.BP_VOLUMES);


                        frete.valor_frete = 0;
                        frete.valor_freteSpecified = true;

                        if (ToDecimal(pedidoBO.BP_VL_FRETE) > 0)
                        {
                            frete.valor_freteSpecified = true;
                            frete.valor_frete = ToDecimal(pedidoBO.BP_VL_FRETE);
                        }

                        if (!String.IsNullOrWhiteSpace(ToString(pedidoBO.BP_TP_FRETE)))
                        {
                            frete.modalidade = ToString(pedidoBO.BP_TP_FRETE);
                        }

                        frete.modalidade = ToString(pedidoBO.BP_TP_FRETE).Equals("9") ? "0"
                                        : String.IsNullOrWhiteSpace(ToString(pedidoBO.BP_TP_FRETE)) ? "0"
                                        : ToString(pedidoBO.BP_TP_FRETE);


                        frete.outras_despesas = 0;
                        frete.outras_despesasSpecified = true;

                        if (ToDecimal(pedidoBO.BP_VL_OUT_DESP) > 0)
                        {
                            frete.outras_despesas = ToDecimal(pedidoBO.BP_VL_OUT_DESP);
                            frete.outras_despesasSpecified = true;
                        }

                        frete.peso_liquidoSpecified = true;
                        frete.peso_liquido = ToDecimal(pedidoBO.BP_PESO_LIQUIDO);

                        frete.peso_brutoSpecified = true;
                        frete.peso_bruto = ToDecimal(pedidoBO.BP_PESO_BRUTO);

                        List<det> detList2 = new List<det>();

                        DataTable dataTable2 = DataAccessManager.ExecuteDataTable("SELECT * FROM tbbq INNER JOIN esao ON ESAO_FILIAL=BQ_FILIAL AND ESAO_COD_PRO=BQ_COD_PRODUTO WHERE BQ_COD_PED=@BQ_COD_PED", new MySqlParameter[]{
                                new MySqlParameter("BQ_COD_PED", pedidoBO.BP_CODIGO)
                            });

                        foreach (DataRow row2 in dataTable2.Rows)
                        {
                            produto produto = new produto();
                            produto.codigo_produto = ToString(row2["ESAO_COD_PRO"]);
                            produto.quantidadeSpecified = true;
                            produto.quantidade = ToDecimal(row2["BQ_QTD_TOTAL"]);
                            produto.valor_unitarioSpecified = true;
                            produto.valor_unitario = ToDecimal(row2["BQ_PRC_UNIT"]);

                            det det = new det();

                            ide ide = new ide();
                            ide.codigo_item_integracao = ToString(row2["ESAO_COD_PRO"]);

                            //ide.codigo_item_integracao = ToString(row2["ESAO_COD_PRO"]) + ToString(row2["BQ_ITEM"]);

                            inf_adic inf_adic = new inf_adic();
                            inf_adic.nao_gerar_financeiro = "N";
                            inf_adic.nao_movimentar_estoque = "N";

                            det.ide = ide;
                            det.produto = produto;
                            det.inf_adic = inf_adic;

                            observacao observacao = new observacao();
                            observacao.obs_item = ToString(row2["BQ_OBS"]);

                            det.observacao = observacao;

                            detList.Add(det);
                        }

                        pedido_venda_produto.cabecalho = cabecalho;

                        pedido_venda_produto.det = detList.ToArray();

                        //informacoes_adicionais.dados_adicionais_nf = numeroPedidoCliente != null ? $"{ToString(pedidoBO.BP_OBS_NF)} - Pedido do Cliente:{numeroPedidoCliente}" : ToString(pedidoBO.BP_OBS_NF);
                        pedido_venda_produto.informacoes_adicionais = informacoes_adicionais;
                        pedido_venda_produto.frete = frete;
                        //pedido_venda_produto.infoCadastro.dFat = ToDate(pedidoBO.BP_DT_EMISSAO).Value.ToString("dd/MM/yyyy");

                        observacoes observacoes = new observacoes();
                        //observacoes.obs_venda = numeroPedidoCliente != null ? $"{ToString(pedidoBO.BP_OBS_NF)} - Pedido do Cliente:{numeroPedidoCliente}" : ToString(pedidoBO.BP_OBS_NF);
                        observacoes.obs_venda = pedidoBO.BP_OBS;

                        pedido_venda_produto.observacoes = observacoes;

                        while (true)
                        {
                            try
                            {
                                if (!pedidoEncontrado)
                                {
                                    pedido_venda_produto_response = pedidoVendaProdutoSoapClient.IncluirPedido(pedido_venda_produto);
                                }
                                else
                                {
                                    pedido_venda_produto_response = pedidoVendaProdutoSoapClient.AlterarPedidoVenda(pedido_venda_produto);
                                }
                                break;
                            }
                            catch (Exception ex)
                            {
                                if (ex.Message.Contains("Esta requisição já foi processada"))
                                {
                                    Thread.Sleep(new Random().Next(1000, 1000 * 60));
                                }
                                else if (ex.Message.Contains("SOAP-ERROR: Broken response from Application Server (4)"))
                                {
                                    Thread.Sleep(new Random().Next(1000, 1000 * 120));
                                }
                                else
                                {

                                    throw new Exception(ex.Message);
                                }
                            }
                        }

                        if (!pedido_venda_produto_response.codigo_status.Equals("0"))
                        {
                            status = "00";
                            statusMotivo = $"Falha no processamento{pedido_venda_produto_response.descricao_status}";

                            throw new Exception(pedido_venda_produto_response.descricao_status);
                        }

                        pvpConsultarRequest = new pvpConsultarRequest();
                        pvpConsultarRequest.numero_pedido = ToString(pedido_venda_produto_response.numero_pedido);

                        while (true)
                        {
                            try
                            {
                                pvpConsultarResponse = pedidoVendaProdutoSoapClient.ConsultarPedido(pvpConsultarRequest);
                                break;
                            }
                            catch (Exception ex)
                            {
                                if (ex.Message.Contains("Esta requisição já foi processada"))
                                {
                                    Thread.Sleep(new Random().Next(1000, 1000 * 60));
                                }
                                else if (ex.Message.Contains("SOAP-ERROR: Broken response from Application Server (4)"))
                                {
                                    Thread.Sleep(new Random().Next(1000, 1000 * 120));
                                }
                                else
                                {

                                    throw new Exception(ex.Message);
                                }
                            }
                        }

                        pedido_venda_produto = pvpConsultarResponse.pedido_venda_produto;

                        parcela = "";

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

                            Thread.Sleep(50000);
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
                                //object
                                ret = BusinessObjectManager.Update<PedidoBO>(pedidoBO);

                                if (ret != null)
                                {
                                    throw new Exception(ret.ToString());
                                }
                                continue;
                            }

                        }
                    }

                    foreach (var parcelas in pedido_venda_produto.lista_parcelas.parcela)
                    {
                        string valor = ToString(ToDecimal(parcelas.valor).ToString("N2"));

                        parcela = string.IsNullOrWhiteSpace(parcela) ?
                           $"Parcela: {parcelas.numero_parcela} - Vencimento: {parcelas.data_vencimento} - Valor: {valor}"
                           :
                           $"Parcela: {parcela};{parcelas.numero_parcela} - Vencimento: {parcelas.data_vencimento} - Valor: {valor}";

                    }

                    #region etapas no Omie
                    if (pedido_venda_produto.cabecalho.etapa == "10") //1.Pedido de Venda
                    {
                        //if (!status.Equals("02"))
                        //{
                        status = "02";
                        statusMotivo = "Pedido processado com sucesso";
                    }
                    else if (pedido_venda_produto.cabecalho.etapa == "20")
                    {
                        //if (!status.Equals("04"))
                        //{
                        status = "04";
                        statusMotivo = "Entregue e Faturado";
                    }
                    else if (pedido_venda_produto.cabecalho.etapa == "60")
                    {
                        status = "04";
                        statusMotivo = "Entregue e Faturado";
                    }
                    else if (pedido_venda_produto.cabecalho.etapa == "70") //2.Pedidos Impressos para NFE
                    {
                        status = "03";
                        statusMotivo = "Aguardando Faturamento";
                    }
                    else if (pedido_venda_produto.cabecalho.etapa == "80")  //3.Orçamento Impressos
                    {
                        status = "03";
                        statusMotivo = "Aguardando Faturamento";
                    }
                    #endregion

                    #region update
                    //pedidoBO.BP_CODIGO = pedidoBO.BP_CODIGO;
                    pedidoBO.BP_NUM_PED = ToString(ToLong(pedido_venda_produto_response.numero_pedido));
                    //pedidoBO.BP_STATUS = "02";
                    //pedidoBO.BP_STATUS_MOTIVO = "Pedido processado com sucesso";
                    pedidoBO.BP_CODIGO = pedidoBO.BP_CODIGO;
                    pedidoBO.BP_COD_CENARIO_IMP = pedido_venda_produto.cabecalho.codigo_cenario_impostos;
                    pedidoBO.BP_VL_OUT_DESP = ToFloat(pedido_venda_produto.frete.outras_despesas);
                    pedidoBO.BP_VL_IPI = ToFloat(pedido_venda_produto.total_pedido.valor_IPI);
                    pedidoBO.BP_VL_ST = ToFloat(pedido_venda_produto.total_pedido.valor_st);
                    pedidoBO.BP_TP_FRETE = pedido_venda_produto.frete.modalidade;
                    pedidoBO.BP_VL_DESC = ToFloat(pedido_venda_produto.total_pedido.valor_descontos);
                    pedidoBO.BP_VL_PROD = ToFloat(pedido_venda_produto.total_pedido.valor_mercadorias);
                    pedidoBO.BP_DT_ULT_ALT = DateTime.Now;
                    pedidoBO.BP_DT_ENTREGA = ToDate(pedido_venda_produto.cabecalho.data_previsao + " 00:00:00");
                    pedidoBO.BP_DT_EMISSAO = ToDate(pedido_venda_produto.cabecalho.data_previsao + " 00:00:00");
                    pedidoBO.BP_PARCELAS = parcela;
                    pedidoBO.BP_TOTAL_PEDIDO = ToFloat(pedido_venda_produto.total_pedido.valor_total_pedido);
                    pedidoBO.BP_STATUS_DATA = DateTime.Today;

                    //pedidoBO.BP_OBS = pedido_venda_produto.observacoes.obs_venda;
                    pedidoBO.BP_OBS_NF = pedido_venda_produto.informacoes_adicionais.dados_adicionais_nf;

                    pedidoBO.BP_STATUS = status;
                    pedidoBO.BP_STATUS_MOTIVO = statusMotivo;
                    //object
                    ret = BusinessObjectManager.Update<PedidoBO>(pedidoBO);

                    if (ret != null)
                    {
                        throw new Exception(ret.ToString());
                    }

                    #endregion

                    #region Lista de itens atualiza os itens
                    //
                    //Faço um update em todos os itens como não atualizado para saber quais itens foram excluidos no Omie
                    //
                    ret = DataAccessManager.ExecuteScalar($"UPDATE tbbq SET BQ_ITEM_ATUALIZADO=@BQ_ITEM_ATUALIZADO WHERE BQ_FILIAL={Store} AND BQ_COD_PED='{cPed}'", new MySqlParameter[]{
                                        new MySqlParameter("BQ_ITEM_ATUALIZADO", false),
                                         new MySqlParameter("BQ_FILIAL", Store),
                                        new MySqlParameter("BQ_COD_PED", cPed)
                                        });

                    if (ret != null)
                    {
                        throw new Exception(ret.ToString());
                    }

                    //PedidoItemBO pedidoItemBO = new PedidoItemBO();

                    List<det> detsPedido = new List<det>(pedido_venda_produto.det);

                    int sequencia = detsPedido.Count + 1;

                    foreach (det item in detsPedido)
                    {
                        //item.ide.acao_item = "E";

                        //detList.Add(item);                                        

                        PedidoItemBO pedidoItemBO = BusinessObjectManager.FindByFilter<PedidoItemBO>(
                            $"BQ_FILIAL={Store} " +
                            $"AND BQ_COD_PED='{cPed}' " +
                            $"AND BQ_COD_PRODUTO = '{item.produto.codigo_produto}' " +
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
                            pedidoItemBO.BQ_COD_PRODUTO = item.produto.codigo_produto;

                            sequencia++;
                        }

                        pedidoItemBO.BQ_DESCRICAO = ToString(item.produto.descricao);
                        pedidoItemBO.BQ_NUM_PRODUTO = ToString(item.produto.codigo);
                        pedidoItemBO.BQ_QTD_TOTAL = ToFloat(item.produto.quantidade);
                        pedidoItemBO.BQ_PRC_UNIT = ToFloat(item.produto.valor_unitario);
                        pedidoItemBO.BQ_VL_IPI = ToFloat(item.imposto.ipi.valor_ipi);
                        pedidoItemBO.BQ_PERC_IPI = ToFloat(item.imposto.ipi.aliq_ipi);
                        pedidoItemBO.BQ_VL_ST = ToFloat(item.imposto.icms_st.valor_icms_st);
                        pedidoItemBO.BQ_PERC_ST = ToFloat(item.imposto.icms_st.aliq_icms_st);
                        pedidoItemBO.BQ_PRC_TOTAL = ToFloat(item.produto.valor_total);
                        pedidoItemBO.BQ_DESCONTO_VALOR = ToFloat(item.produto.valor_desconto);
                        pedidoItemBO.BQ_OBS = item.observacao.obs_item;
                        pedidoItemBO.BQ_COD_NCM = item.produto.ncm;
                        pedidoItemBO.BQ_COD_UNID_MEDIDA = item.produto.unidade;
                        pedidoItemBO.BQ_PESO_LIQUIDO = ToDecimal(item.inf_adic.peso_liquido);
                        pedidoItemBO.BQ_PESO_BRUTO = ToDecimal(item.inf_adic.peso_bruto);
                        pedidoItemBO.BQ_ITEM_ATUALIZADO = true;

                        if (found)
                        {
                            ret = BusinessObjectManager.Update(pedidoItemBO);
                        }
                        else
                        {
                            ret = BusinessObjectManager.Insert(pedidoItemBO);
                        }

                        if (ret != null)
                        {
                            throw new Exception(ret.ToString());
                        }
                    }


                    string sql = "SELECT ";
                    sql += "COUNT(*) AS QTD ";
                    sql += "FROM tbbq ";
                    sql += $"WHERE BQ_FILIAL={Store} AND BQ_COD_PED='{cPed}' AND BQ_ITEM_ATUALIZADO=0";

                    int qtd = ToInt(DataAccessManager.ExecuteScalar(sql, null));

                    if (qtd > 0)
                    {
                        string aqui = "";

                        Log($"Verificar esse pedido {pedidoBO.BP_NUM_PED}");

                        //continue;

                        //Deletar os itens que não foram atualizados.
                        object ret2 = DataAccessManager.ExecuteNonQuery(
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
            }
            catch (Exception e)
            {
                Log(e);
            }

            Log("TaskMonitorarPedidosVSIntegra finalizado");

            Delay(60);
        }

        /// <summary>
        /// CANCELADO
        /// </summary>
        void TaskAtualizaDatasParcelas()
        {
            Log($"TaskAtualizaDatasParcelas iniciado...");

            try
            {
                int horas = DateTime.Now.Hour;

                if (horas < 1 || horas > 6)
                {
                    return;
                }

                OmieManager.GetInstance().AppKey = ToString(GetCustomParameter("PARAM_0001"));
                OmieManager.GetInstance().SecretKey = ToString(GetCustomParameter("PARAM_0002"));

                string dataAtual = DateTime.Today.ToString("yyyy-MM-dd");

                PedidoVendaProdutoSoapClient pedidoVendaProdutoSoapClient = OmieManager.GetInstance().GetPedidoVenda().GetSoapClient();

                IEnumerable<PedidoBO> pedidoListBO = BusinessObjectManager.ListByFilter<PedidoBO>(
                    //$"BP_FILIAL={Store} AND
                    $"BP_FILIAL={Store} AND " +
                    //BP_STATUS IN('03') AND " +
                    $"BP_STATUS IN('02','03','05') AND " +
                    //$"BP_NUM_PED = '55547' and " +
                    $"BP_NUM_PED IS NOT NULL AND " +
                    //$"AND BP_DT_EMISSAO < '{dataAtual}'");
                    $"BP_DT_EMISSAO < '{dataAtual}'"
                //"BP_STATUS NOT IN('00', '01', '04')"
                );

                foreach (PedidoBO pedidoBO in pedidoListBO)
                {
                    if (!IsRunning)
                    {
                        return;
                    }

                    string cPed = ToString(pedidoBO.BP_CODIGO);
                    string numeroPedido = ToString(pedidoBO.BP_NUM_PED);

                    DateTime dataPrevisao = ToDate(pedidoBO.BP_DT_EMISSAO);
                    dataPrevisao = DateTime.Now;

                    string statusPedido = pedidoBO.BP_STATUS;
                    string statusMotivoPedido = pedidoBO.BP_STATUS_MOTIVO;

                    object ret = null;

                    try
                    {
                        pvpConsultarRequest pvpConsultarRequest = new pvpConsultarRequest();
                        //pvpConsultarRequest.numero_pedido = ToString(pedidoBO.BP_NUM_PED);
                        pvpConsultarRequest.numero_pedido = numeroPedido;

                        //pvpConsultarResponse pvpConsultarResponse = null;

                        //dataPrevisao = DateTime.Now;

                        //if (!string.IsNullOrWhiteSpace(numeroPedido))
                        //{
                        //while (true)
                        //{
                        //    try
                        //    {
                        //        pvpConsultarResponse = pedidoVendaProdutoSoapClient.ConsultarPedido(pvpConsultarRequest);
                        //        Thread.Sleep(10000);
                        //        break;
                        //    }
                        //    catch (Exception ex)
                        //    {
                        //        if (ex.Message.Contains("Esta requisição já foi processada"))
                        //        {
                        //            Thread.Sleep(new Random().Next(1000, 1000 * 60));
                        //        }
                        //        else
                        //        {
                        //            throw new Exception(ex.Message);
                        //        }
                        //    }
                        //}

                        pvpConsultarResponse pvpConsultarResponse = pedidoVendaProdutoSoapClient.ConsultarPedido(pvpConsultarRequest);

                        pedido_venda_produto pedido_venda_produto = pvpConsultarResponse.pedido_venda_produto;

                        //pedidoBO.BP_STATUS_MOTIVO = "Atualizando Parcelas";
                        //pedidoBO.BP_STATUS = "05";

                        //ret = BusinessObjectManager.Update<PedidoBO>(pedidoBO);

                        //if (ret != null)
                        //{
                        //    throw new Exception(ret.ToString());
                        //}

                        //pvpConsultarRequest.numero_pedido = numeroPedido;

                        //pedido_venda_produto_response pedido_venda_produto_response = null;

                        //pedido_venda_produto = pvpConsultarResponse.pedido_venda_produto;

                        //if (pedido_venda_produto != null)
                        //{
                        string etapaPedido = pedido_venda_produto.cabecalho.etapa;

                        if (!etapaPedido.Equals("60"))
                        {
                            //throw new DiscardedException(etapaPedido);
                            //10, 20, 30, 40, 50, 70 ou 80

                            pedido_venda_produto.cabecalho.data_previsao = ToDate(pedidoBO.BP_DT_EMISSAO).ToString("dd/MM/yyyy");
                            pedido_venda_produto.cabecalho.numero_pedido = "";
                            pedido_venda_produto.cabecalho.qtde_parcelas = "0";

                            pedido_venda_produto.lista_parcelas = null;
                            pedido_venda_produto.lista_parcelas = null;

                            pedido_venda_produto.cabecalho.codigo_parcela = "Z52";

                            pedido_venda_produto.det = null;

                            pedido_venda_produto.cabecalho.data_previsao = dataPrevisao < DateTime.Today ? DateTime.Today.ToString("dd/MM/yyyy") : dataPrevisao.ToString("dd/MM/yyyy");

                            //while (true)
                            //{
                            //    try
                            //    {
                            //        pedido_venda_produto_response = pedidoVendaProdutoSoapClient.AlterarPedidoVenda(pedido_venda_produto);
                            //        Thread.Sleep(10000);
                            //        break;
                            //    }
                            //    catch (Exception ex)
                            //    {
                            //        if (ex.Message.Contains("Esta requisição já foi processada"))
                            //        {
                            //            Thread.Sleep(new Random().Next(1000, 1000 * 60));
                            //        }
                            //        else
                            //        {
                            //            throw new Exception(ex.Message);
                            //        }
                            //    }
                            //}

                            pedido_venda_produto_response pedido_venda_produto_response = pedidoVendaProdutoSoapClient.AlterarPedidoVenda(pedido_venda_produto);

                            if (!pedido_venda_produto_response.codigo_status.Equals("0"))
                            {
                                throw new Exception(pedido_venda_produto_response.descricao_status);
                            }

                            pedido_venda_produto.cabecalho.codigo_parcela = ToString(pedidoBO.BP_COD_COND_PGTO);
                            pedido_venda_produto.cabecalho.data_previsao = dataPrevisao < DateTime.Today ? DateTime.Today.ToString("dd/MM/yyyy") : dataPrevisao.ToString("dd/MM/yyyy");

                            //while (true)
                            //{
                            //    try
                            //    {
                            //        pedido_venda_produto_response = pedidoVendaProdutoSoapClient.AlterarPedidoVenda(pedido_venda_produto);
                            //        Thread.Sleep(10000);
                            //        break;
                            //    }
                            //    catch (Exception ex)
                            //    {
                            //        if (ex.Message.Contains("Esta requisição já foi processada"))
                            //        {
                            //            Thread.Sleep(new Random().Next(1000, 1000 * 60));
                            //        }
                            //        else
                            //        {
                            //            throw new Exception(ex.Message);
                            //        }
                            //    }
                            //}

                            if (!pedido_venda_produto_response.codigo_status.Equals("0"))
                            {
                                throw new Exception(pedido_venda_produto_response.descricao_status);
                            }

                            numeroPedido = ToString(pedido_venda_produto_response.numero_pedido);
                        }

                        #region etapas no Omie

                        if (pedido_venda_produto.cabecalho.etapa == "10") //1.Pedido de Venda
                        {
                            statusPedido = "02";
                            statusMotivoPedido = "Pedido processado com sucesso";
                        }
                        else if (pedido_venda_produto.cabecalho.etapa == "20")
                        {
                            statusPedido = "04";
                            statusMotivoPedido = "Entregue e Faturado";
                        }
                        else if (pedido_venda_produto.cabecalho.etapa == "60")
                        {
                            statusPedido = "04";
                            statusMotivoPedido = "Entregue e Faturado";
                        }
                        else if (pedido_venda_produto.cabecalho.etapa == "70") //2.Pedidos Impressos para NFE
                        {
                            statusPedido = "03";
                            statusMotivoPedido = "Aguardando Faturamento";
                        }
                        else if (pedido_venda_produto.cabecalho.etapa == "80")  //3.Orçamento Impressos
                        {
                            statusPedido = "03";
                            statusMotivoPedido = "Aguardando Faturamento";
                        }

                        #endregion

                        pvpConsultarRequest = new pvpConsultarRequest();

                        //pvpConsultarRequest.numero_pedido = ToString(pedido_venda_produto_response.numero_pedido);

                        pvpConsultarRequest.numero_pedido = numeroPedido;

                        while (true)
                        {
                            try
                            {
                                pvpConsultarResponse = pedidoVendaProdutoSoapClient.ConsultarPedido(pvpConsultarRequest);
                                break;
                            }
                            catch (Exception ex)
                            {
                                if (ex.Message.Contains("Esta requisição já foi processada"))
                                {
                                    Thread.Sleep(new Random().Next(1000, 1000 * 60));
                                }
                                else
                                {
                                    throw new Exception(ex.Message);
                                }
                            }
                        }

                        pedido_venda_produto = pvpConsultarResponse.pedido_venda_produto;

                        string parcela = "";

                        foreach (var parcelas in pedido_venda_produto.lista_parcelas.parcela)
                        {
                            string valor = ToString(ToDecimal(parcelas.valor).ToString("N2"));

                            parcela = string.IsNullOrWhiteSpace(parcela) ?
                               $"Parcela: {parcelas.numero_parcela} - Vencimento: {parcelas.data_vencimento} - Valor: {valor}"
                               :
                               $"Parcela: {parcela};{parcelas.numero_parcela} - Vencimento: {parcelas.data_vencimento} - Valor: {valor}";
                        }

                        pedidoBO.BP_PARCELAS = parcela;

                        dataPrevisao = ToDate(pedido_venda_produto.cabecalho.data_previsao + " 00:00:00");

                        //}
                        //}
                        //}
                        //}
                    }
                    catch (Exception e)
                    {
                        pedidoBO.BP_STATUS = "05";
                        pedidoBO.BP_STATUS_MOTIVO = "Atualizando Parcelas";
                    }

                    pedidoBO.BP_DT_EMISSAO = dataPrevisao;
                    pedidoBO.BP_STATUS = statusPedido;
                    pedidoBO.BP_STATUS_MOTIVO = statusMotivoPedido;
                    pedidoBO.BP_STATUS_DATA = DateTime.Today;

                    ret = BusinessObjectManager.Update<PedidoBO>(pedidoBO);

                    if (ret != null)
                    {
                        throw new Exception(ret.ToString());
                    }

                    Log(pedidoBO.BP_NUM_PED);
                }
            }
            catch (Exception e)
            {
                Log(e);
            }

            Log($"TaskAtualizaDatasParcelas finalizado");

            Delay(60);
        }

        /// <summary>
        /// Atualiza etapas do pedido por Webhook 
        /// CANCELADO
        /// </summary>
        void TaskMonitorarWebhookPedidosOmie()
        {
            Log($"TaskMonitorarWebhookPedidosOmie iniciado...");

            try
            {
                object ret = null;

                OmieManager.GetInstance().AppKey = ToString(GetCustomParameter("PARAM_0001"));
                OmieManager.GetInstance().SecretKey = ToString(GetCustomParameter("PARAM_0002"));

                PedidoVendaProdutoSoapClient pedidoVendaProdutoSoapClient = OmieManager.GetInstance().GetPedidoVenda().GetSoapClient();

                //IEnumerable<EventBO> eventoBOList = BusinessObjectManager.ListByFilter<EventBO>($"SYSAT_STORE={Store} AND SYSAT_STATUS='00' AND SYSAT_TYPE=0");
                //IEnumerable<Event> eventoBOList = BusinessObjectManager.ListByFilter<Event>(
                //    $"Empresa={Store} " +
                //    $"AND Status='00' " +
                //    $"AND Type=0 " +
                //    $"AND (SYSAT_EVENT  LIKE '%VendaProduto.Faturada%' OR SYSAT_EVENT  " +
                //    $"LIKE '%VendaProduto.Excluida%'" +
                //    $"OR  SYSAT_EVENT LIKE '%VendaProduto.EtapaAlterada%') " +
                //    $"ORDER BY SYSAT_DATETIME ASC");

                IEnumerable eventoBOList = List<Event>
                                           ("Store=12 AND " +
                                           "Status='00' AND " +
                                           "Type=0",
                                           "CreateDateTime ASC");

                foreach (Event eventoBO in eventoBOList)
                {
                    if (!IsRunning)
                    {
                        return;
                    }

                    string statusEv = "10";
                    string statusMotivoEv = "Processado com sucesso";
                    string retornoEvento = "";
                    DateTime statusData = DateTime.Now;

                    try
                    {
                        JObject row = JObject.Parse(ToString(eventoBO.EventText));

                        JObject evento = JObject.Parse(ToString(row["event"]));

                        string tipoEvento = ToString(row["topic"]);

                        if (!tipoEvento.Contains("VendaProduto.EtapaAlterada")
                            && !tipoEvento.Contains("VendaProduto.Incluida")
                            && !tipoEvento.Contains("VendaProduto.Alterada")
                            && !tipoEvento.Contains("VendaProduto.Faturada")
                            && !tipoEvento.Contains("VendaProduto.Excluida"))
                        {
                            continue;
                        }

                        statusEv = "10";
                        statusMotivoEv = "Executado";
                        statusData = DateTime.Today;

                        //String cPed = ToString(evento["codIntPedido"]);
                        string nPed = ToString(evento["numeroPedido"]);

                        //Log(nPed);
                        PedidoBO pedidoBO = BusinessObjectManager.FindByFilter<PedidoBO>($"BP_FILIAL={Store} AND BP_NUM_PED={nPed}");

                        bool found = pedidoBO != null;

                        if (found)
                        {
                            if (pedidoBO.BP_STATUS.Equals("04"))
                            {
                                throw new DiscardedException("Status faturado");
                            }

                            string statusMotivoPedido = pedidoBO.BP_STATUS_MOTIVO;

                            string statusPedido = pedidoBO.BP_STATUS;
                            string cPed = pedidoBO.BP_CODIGO;

                            if (pedidoBO.BP_STATUS_MOTIVO.Equals("Em processamento"))
                            {
                                continue;
                            }

                            if (!statusEv.Equals("00") && !statusEv.Equals("01") && !statusEv.Equals("05"))
                            {
                                //
                                // Pedido excluído
                                //
                                if (tipoEvento.Contains("VendaProduto.Excluida"))
                                {
                                    pedidoBO.BP_STATUS = "00";
                                    pedidoBO.BP_NUM_PED = null;
                                    pedidoBO.BP_STATUS_MOTIVO = "Aberto";
                                    pedidoBO.BP_STATUS_DATA = statusData;

                                    if (found)
                                    {
                                        ret = BusinessObjectManager.Update(pedidoBO);
                                    }

                                    if (ret != null)
                                    {
                                        statusEv = "20";
                                        statusMotivoEv = "Falha";
                                    }
                                }
                                else //if (!tipoEvento.Contains("VendaProduto"))
                                {

                                    #region
                                    try
                                    {
                                        pvpConsultarRequest pvpConsultarRequest = new pvpConsultarRequest();
                                        pvpConsultarRequest.numero_pedido = nPed;

                                        pvpConsultarResponse pvpConsultarResponse = null;

                                        while (true)
                                        {
                                            try
                                            {
                                                pvpConsultarResponse = pedidoVendaProdutoSoapClient.ConsultarPedido(pvpConsultarRequest);
                                                break;
                                            }
                                            catch (Exception ex)
                                            {
                                                if (ex.Message.Contains("Esta requisição já foi processada"))
                                                {
                                                    Thread.Sleep(new Random().Next(1000, 1000 * 60));
                                                }
                                                else if (ex.Message.Contains("SOAP-ERROR: Broken response from Application Server (4)"))
                                                {
                                                    Thread.Sleep(new Random().Next(1000, 1000 * 120));
                                                }
                                                else
                                                {

                                                    throw new Exception(ex.Message);
                                                }
                                            }
                                        }

                                        pedido_venda_produto pedido_venda_produto = pvpConsultarResponse.pedido_venda_produto;

                                        #region etapas no Omie
                                        if (pedido_venda_produto.cabecalho.etapa == "10") //1.Pedido de Venda
                                        {
                                            //if (!status.Equals("02"))
                                            //{
                                            statusPedido = "02";
                                            statusMotivoPedido = "Pedido processado com sucesso";
                                            statusData = DateTime.Today;
                                            //}
                                        }
                                        else if (pedido_venda_produto.cabecalho.etapa == "20")
                                        {
                                            //if (!status.Equals("04"))
                                            //{
                                            statusPedido = "04";
                                            statusMotivoPedido = "Entregue e Faturado";
                                            statusData = DateTime.Today;
                                            //}
                                        }
                                        else if (pedido_venda_produto.cabecalho.etapa == "60")
                                        {
                                            statusPedido = "04";
                                            statusMotivoPedido = "Entregue e Faturado";
                                            statusData = DateTime.Today;
                                        }
                                        else if (pedido_venda_produto.cabecalho.etapa == "70") //2.Pedidos Impressos para NFE
                                        {
                                            //if (!status.Equals("03"))
                                            //{
                                            statusPedido = "03";
                                            statusMotivoPedido = "Aguardando Faturamento";
                                            statusData = DateTime.Today;
                                            //}
                                        }
                                        else if (pedido_venda_produto.cabecalho.etapa == "80")  //3.Orçamento Impressos
                                        {
                                            statusPedido = "03";
                                            statusMotivoPedido = "Aguardando Faturamento";
                                            statusData = DateTime.Today;
                                        }
                                        #endregion

                                        #region Parcelas

                                        string parcela = "";
                                        foreach (var parcelas in pedido_venda_produto.lista_parcelas.parcela)
                                        {

                                            string valor = ToString(ToDecimal(parcelas.valor).ToString("N2"));

                                            parcela = string.IsNullOrWhiteSpace(parcela) ?
                                                $"Parcela: {parcelas.numero_parcela} - Vencimento: {parcelas.data_vencimento} - Valor: {valor}"
                                                :
                                                $"{parcela}; Parcela: {parcelas.numero_parcela} - Vencimento: {parcelas.data_vencimento} - Valor: {valor}";

                                        }
                                        #endregion

                                        #region atualiza cabeçalho do pedido
                                        string obs = pedido_venda_produto.observacoes == null ? null : pedido_venda_produto.observacoes.obs_venda;

                                        pedidoBO.BP_STATUS = statusPedido;
                                        pedidoBO.BP_STATUS_MOTIVO = statusMotivoPedido;
                                        pedidoBO.BP_STATUS_DATA = DateTime.Today;
                                        pedidoBO.BP_COD_CENARIO_IMP = pedido_venda_produto.cabecalho.codigo_cenario_impostos;
                                        pedidoBO.BP_VL_OUT_DESP = ToFloat(pedido_venda_produto.frete.outras_despesas);
                                        pedidoBO.BP_VL_FRETE = ToFloat(pedido_venda_produto.frete.valor_frete);
                                        pedidoBO.BP_VL_IPI = ToFloat(pedido_venda_produto.total_pedido.valor_IPI);
                                        pedidoBO.BP_VL_ST = ToFloat(pedido_venda_produto.total_pedido.valor_st);
                                        pedidoBO.BP_TP_FRETE = pedido_venda_produto.frete.modalidade;
                                        pedidoBO.BP_VL_DESC = ToFloat(pedido_venda_produto.total_pedido.valor_descontos);
                                        pedidoBO.BP_VL_PROD = ToFloat(pedido_venda_produto.total_pedido.valor_mercadorias);
                                        pedidoBO.BP_DT_ULT_ALT = DateTime.Now;
                                        pedidoBO.BP_DT_EMISSAO = ToDate(pedido_venda_produto.cabecalho.data_previsao + " 00:00:00");
                                        pedidoBO.BP_DT_ENTREGA = ToDate(pedido_venda_produto.cabecalho.data_previsao + " 00:00:00");
                                        pedidoBO.BP_COD_FORMA_PGTO = pedido_venda_produto.informacoes_adicionais.codigo_conta_corrente;
                                        pedidoBO.BP_COD_COND_PGTO = pedido_venda_produto.cabecalho.codigo_parcela;
                                        pedidoBO.BP_PARCELAS = parcela;
                                        pedidoBO.BP_OBS = obs;
                                        pedidoBO.BP_OBS_NF = pedido_venda_produto.informacoes_adicionais.dados_adicionais_nf;
                                        pedidoBO.BP_PESO_LIQUIDO = ToFloat(pedido_venda_produto.frete.peso_liquido);
                                        pedidoBO.BP_PESO_BRUTO = ToFloat(pedido_venda_produto.frete.peso_bruto);
                                        pedidoBO.BP_VOLUMES = pedido_venda_produto.frete.quantidade_volumes;
                                        pedidoBO.BP_TOTAL_PEDIDO = ToFloat(pedido_venda_produto.total_pedido.valor_total_pedido);

                                        if (found)
                                        {
                                            ret = BusinessObjectManager.Update(pedidoBO);

                                            if (ret != null)
                                            {
                                                throw new Exception(ret.ToString());
                                            }
                                        }

                                        int contSequencia = 1001;
                                        IEnumerable<PedidoItemBO> pedidoItemBOList = BusinessObjectManager.ListByFilter<PedidoItemBO>($"BQ_FILIAL={Store} AND BQ_COD_PED='{cPed}'");


                                        #endregion

                                        #region Lista de itens atualiza os itens

                                        //
                                        //Faço um update em todos os itens como não atualizado para saber quais itens foram excluidos no Omie
                                        //

                                        ret = DataAccessManager.ExecuteScalar($"UPDATE tbbq SET BQ_ITEM_ATUALIZADO=@BQ_ITEM_ATUALIZADO WHERE BQ_FILIAL={Store} AND BQ_COD_PED='{cPed}'", new MySqlParameter[]{
                                        new MySqlParameter("BQ_ITEM_ATUALIZADO", false),
                                         new MySqlParameter("BQ_FILIAL", Store),
                                        new MySqlParameter("BQ_COD_PED", cPed)
                                        });

                                        if (ret != null)
                                        {
                                            throw new Exception(ret.ToString());
                                        }

                                        //PedidoItemBO pedidoItemBO = new PedidoItemBO();

                                        List<det> dets = new List<det>(pedido_venda_produto.det);

                                        int sequencia = dets.Count + 1;

                                        foreach (det item in dets)
                                        {
                                            //item.ide.acao_item = "E";

                                            //detList.Add(item);                                        

                                            PedidoItemBO pedidoItemBO = BusinessObjectManager.FindByFilter<PedidoItemBO>(
                                                $"BQ_FILIAL={Store} " +
                                                $"AND BQ_COD_PED='{cPed}' " +
                                                $"AND BQ_COD_PRODUTO = '{item.produto.codigo_produto}' "
                                                //+ $"AND BQ_ITEM_ATUALIZADO=0"
                                                );

                                            found = pedidoItemBO != null;

                                            if (!found)
                                            {
                                                pedidoItemBO = new PedidoItemBO();

                                                pedidoItemBO.BQ_FILIAL = ToInt(Store);
                                                pedidoItemBO.BQ_TIPO_CAD = pedidoBO.BP_TIPO_CAD;
                                                pedidoItemBO.BQ_COD_PED = cPed;
                                                pedidoItemBO.BQ_ITEM = sequencia;
                                                pedidoItemBO.BQ_SEQ = sequencia;
                                                pedidoItemBO.BQ_COD_PRODUTO = item.produto.codigo_produto;

                                                sequencia++;
                                            }

                                            pedidoItemBO.BQ_NUM_PRODUTO = ToString(item.produto.codigo);
                                            pedidoItemBO.BQ_DESCRICAO = ToString(item.produto.descricao);
                                            pedidoItemBO.BQ_QTD_TOTAL = ToFloat(item.produto.quantidade);
                                            pedidoItemBO.BQ_PRC_UNIT = ToFloat(item.produto.valor_unitario);
                                            pedidoItemBO.BQ_VL_IPI = ToFloat(item.imposto.ipi.valor_ipi);
                                            pedidoItemBO.BQ_PERC_IPI = ToFloat(item.imposto.ipi.aliq_ipi);
                                            pedidoItemBO.BQ_VL_ST = ToFloat(item.imposto.icms_st.valor_icms_st);
                                            pedidoItemBO.BQ_PERC_ST = ToFloat(item.imposto.icms_st.aliq_icms_st);
                                            pedidoItemBO.BQ_PRC_TOTAL = ToFloat(item.produto.valor_total);
                                            pedidoItemBO.BQ_DESCONTO_VALOR = ToFloat(item.produto.valor_desconto);
                                            pedidoItemBO.BQ_OBS = item.observacao.obs_item;
                                            pedidoItemBO.BQ_COD_NCM = item.produto.ncm;
                                            pedidoItemBO.BQ_COD_UNID_MEDIDA = item.produto.unidade;
                                            pedidoItemBO.BQ_PESO_LIQUIDO = ToDecimal(item.inf_adic.peso_liquido);
                                            pedidoItemBO.BQ_PESO_BRUTO = ToDecimal(item.inf_adic.peso_bruto);
                                            pedidoItemBO.BQ_ITEM_ATUALIZADO = true;

                                            if (found)
                                            {
                                                ret = BusinessObjectManager.Update(pedidoItemBO);
                                            }
                                            else
                                            {
                                                ret = BusinessObjectManager.Insert(pedidoItemBO);
                                            }


                                            if (ret != null)
                                            {
                                                throw new Exception(ret.ToString());
                                            }

                                        }

                                        string sql = "SELECT ";
                                        sql += "COUNT(*) AS QTD ";
                                        sql += "FROM tbbq ";
                                        sql += $"WHERE BQ_FILIAL={Store} AND BQ_COD_PED='{cPed}' AND BQ_ITEM_ATUALIZADO=0";

                                        int qtd = ToInt(DataAccessManager.ExecuteScalar(sql, null));

                                        if (qtd > 0)
                                        {
                                            string aqui = "";

                                            //continue;

                                            //Deletar os itens que não foram atualizados.

                                            Log($"Verificar esse pedido {pedidoBO.BP_NUM_PED}");

                                            object ret2 = DataAccessManager.ExecuteNonQuery(
                                                $"DELETE FROM tbbq WHERE BQ_FILIAL={Store} AND BQ_COD_PED='{cPed}' AND BQ_ITEM_ATUALIZADO=0",
                                                null
                                                );

                                            if (ret != null)
                                            {
                                                throw new Exception(ret.ToString());
                                            }
                                        }

                                        #endregion

                                        #endregion

                                    }
                                    catch (Exception ex)
                                    {
                                        retornoEvento = ex.Message;

                                        if (ex.Message.Contains("ERROR: Pedido não cadastrado para o Número"))
                                        {
                                            pedidoBO.BP_STATUS = "00";
                                            pedidoBO.BP_NUM_PED = null;
                                            pedidoBO.BP_STATUS_MOTIVO = "Aberto";
                                            pedidoBO.BP_STATUS_DATA = statusData;

                                            if (found)
                                            {
                                                ret = BusinessObjectManager.Update(pedidoBO);
                                            }

                                            if (ret != null)
                                            {
                                                statusEv = "20";
                                                statusMotivoEv = "Falha";
                                                statusData = DateTime.Today;
                                            }
                                        }

                                        if (ex.Message.Contains("Esta requisição já foi processada ou está sendo processada"))
                                        {
                                            statusEv = "00";
                                            statusMotivoEv = "Aberto";
                                            statusData = DateTime.Today;
                                        }

                                    }
                                }
                            }
                        }

                        Thread.Sleep(2000);
                    }
                    catch (DiscardedException e)
                    {

                        statusEv = "30";
                        statusMotivoEv = e.Message;
                    }

                    catch (Exception ex)
                    {
                        eventoBO.Status = "00";
                    }

                    eventoBO.Status = statusEv;
                    eventoBO.StatusReason = statusMotivoEv;
                    eventoBO.StatusDetail = retornoEvento;

                    ret = BusinessObjectManager.Update(eventoBO);

                    if (ret != null)
                    {
                        throw new Exception(ret.ToString());
                    }
                }
            }
            catch (Exception e)
            {
                Log(e);
            }

            Log($"TaskMonitorarWebhookPedidosOmie finalizado");

            Delay(60);
        }

        /// <summary>
        /// Rotina para monitorar os pedidos e atualizar os status 
        /// MIGRADO PARA O PROJETO TASKS
        /// </summary>
        void TaskMonitoraEtapaPedidos()
        {
            Log($"TaskMonitoraEtapaPedidos iniciado...");

            try
            {
                OmieManager.GetInstance().AppKey = ToString(GetCustomParameter("PARAM_0001"));
                OmieManager.GetInstance().SecretKey = ToString(GetCustomParameter("PARAM_0002"));

                //VSIntegra.Framework.v6008.Provider.ProviderBase omieProvider = new VSIntegra.Framework.v6008.Provider.Omie.OmieProvider();
                //omieProvider.Key = ToString(GetCustomParameter("PARAM_0001"));
                //omieProvider.Secret = ToString(GetCustomParameter("PARAM_0002"));

                PedidoVendaProdutoSoapClient pedidoVendaProdutoSoapClient = OmieManager.GetInstance().GetPedidoVenda().GetSoapClient();

                IEnumerable<PedidoBO> pedidoListBO = BusinessObjectManager.ListByFilter<PedidoBO>(
                    $"BP_FILIAL={Store} " +
                    $"AND BP_STATUS IN('02', '03') " +
                    $"ORDER BY BP_CODIGO ASC"
                );

                foreach (PedidoBO pedidoBO in pedidoListBO)
                {
                    if (!IsRunning)
                    {
                        break;
                    }

                    object ret = null;
                    string numPed = pedidoBO.BP_NUM_PED;
                    string status = pedidoBO.BP_STATUS;
                    string statusMotivo = pedidoBO.BP_STATUS_MOTIVO;

                    //if(!numPed.Equals("60884"))
                    //{
                    //    continue;
                    //}

                    //
                    // Vou buscar o pedido
                    //
                    pvpConsultarRequest pvpConsultarRequest = new pvpConsultarRequest();
                    pvpConsultarRequest.numero_pedido = numPed;

                    pedido_venda_produto pedido_venda_produto = null;

                    try
                    {
                        pvpConsultarResponse pvpConsultarResponse = pedidoVendaProdutoSoapClient.ConsultarPedido(pvpConsultarRequest);

                        pedido_venda_produto = pvpConsultarResponse.pedido_venda_produto;
                    }
                    catch (Exception e)
                    {
                        if (!e.Message.Contains("ERROR: Pedido não cadastrado para o"))
                        {
                            throw new Exception(e.Message);
                        }
                    }

                    if (pedido_venda_produto == null)
                    {
                        // Devo excluir o pedido, pois foi removido do OMIE

                        ret = BusinessObjectManager.Delete(pedidoBO);

                        if (ret != null)
                        {
                            throw new Exception(ToString(ret));
                        }
                    }
                    else
                    {
                        // Vou atualizar o pedido conforme a regra abaixo

                        if (pedido_venda_produto.cabecalho.etapa == "10") //1.Pedido de Venda
                        {
                            status = "02";
                            statusMotivo = "Pedido processado com sucesso";
                        }
                        else if (pedido_venda_produto.cabecalho.etapa == "20")
                        {
                            status = "04";
                            statusMotivo = "Entregue e Faturado";
                        }
                        else if (pedido_venda_produto.cabecalho.etapa == "60")
                        {
                            status = "04";
                            statusMotivo = "Entregue e Faturado";
                        }
                        else if (pedido_venda_produto.cabecalho.etapa == "70") //2.Pedidos Impressos para NFE
                        {
                            status = "03";
                            statusMotivo = "Aguardando Faturamento";
                        }
                        else if (pedido_venda_produto.cabecalho.etapa == "80")  //3.Orçamento Impressos
                        {
                            status = "03";
                            statusMotivo = "Aguardando Faturamento";
                        }

                        pedidoBO.BP_STATUS = status;
                        pedidoBO.BP_STATUS_MOTIVO = statusMotivo;

                        ret = BusinessObjectManager.Update(pedidoBO);

                        if (ret != null)
                        {
                            throw new Exception(ret.ToString());
                        }
                    }

                    Log($"Ped. VSI: {pedidoBO.BP_CODIGO}, Ped. Omie: {pedidoBO.BP_NUM_PED}, Status: {pedidoBO.BP_STATUS}-{pedidoBO.BP_STATUS_MOTIVO}");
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

    namespace Entities
    {
        class EventoBO : EventoVO
        {

        }

        [Table("usuan")]
        class EventoVO : BusinessObjectBase
        {
            [Field]
            [IsKey]
            [IsUUID]
            public String USUAN_ID { get; set; }

            [Field]
            public int USUAN_FILIAL { get; set; }

            [Field]
            public int USUAN_CODIGO { get; set; }

            [Field]
            public int USUAN_TIPO { get; set; }

            [Field]
            public DateTime USUAN_DATA { get; set; }

            [Field]
            public String USUAN_EVENTO { get; set; }

            [Field]
            public String USUAN_STATUS { get; set; }

            [Field]
            public String USUAN_STATUS_MOTIVO { get; set; }

            [Field]
            public String USUAN_EVENTO_RETORNO { get; set; }
        }

        class ParceiroBO : ParceiroVO
        {

        }

        [Table("tban")]
        class ParceiroVO : BusinessObjectBase
        {
            [Field("AN_ID")]
            [IsKey]
            [IsUUID]
            public String Id { get; set; }

            [Field("AN_FILIAL")]
            public int Filial { get; set; }

            [Field("AN_CODIGO")]
            public String Codigo { get; set; }

            [Field("AN_TIPO_CAD")]
            public String TipoCad { get; set; }

            [Field("AN_NOME")]
            public String Nome { get; set; }

            [Field("AN_TIPO_PESSOA")]
            public String TipoPessoa { get; set; }

            [Field("AN_NOME_FANTASIA")]
            public String NomeFantasia { get; set; }

            [Field("AN_CNPJ_CPF")]
            public String CnpjCpf { get; set; }

            [Field("AN_IE_RG")]
            public String IeRg { get; set; }

            [Field("AN_ENDERECO")]
            public String Endereco { get; set; }

            [Field("AN_ENDERECO_ENTREGA")]
            public String EnderecoEntrega { get; set; }

            [Field("AN_CEP_NUMERO")]
            public String CepNumero { get; set; }

            [Field("AN_NUMERO")]
            public String Numero { get; set; }

            [Field("AN_COMPLEMENTO")]
            public String Complemento { get; set; }

            [Field("AN_BAIRRO")]
            public String Bairro { get; set; }

            [Field("AN_COD_CIDADE")]
            public String CodCidade { get; set; }

            [Field("AN_CIDADE")]
            public String Cidade { get; set; }

            [Field("AN_COD_UF")]
            public String CodUf { get; set; }

            [Field("AN_COD_PAIS")]
            public String CodPais { get; set; }

            [Field("AN_EMAIL")]
            public String Email { get; set; }

            [Field("AN_FONE1")]
            public String Fone1 { get; set; }

            [Field("AN_FONE2")]
            public String Fone2 { get; set; }

            [Field("AN_CEL")]
            public String Celular { get; set; }

            [Field("AN_FAX")]
            public String Fax { get; set; }

            [Field("AN_TABELA_PRECO")]
            public String TabelaPreco { get; set; }

            [Field("AN_CONTATO")]
            public String Contato { get; set; }

            [Field("AN_COD_VENDEDOR")]
            public String CodVendedor { get; set; }

            [Field("AN_COD_TRANSPORTADORA")]
            public String CodTransportadora { get; set; }

            [Field("AN_INATIVO")]
            public Boolean Inativo { get; set; }

            [Field("AN_DT_ULT_ALT")]
            public DateTime DtUltAlt { get; set; }

            [Field("AN_USU_ULT_ALT")]
            public DateTime UsuUltAlt { get; set; }

        }

        class PedidoBO : PedidoVO
        {

        }

        [Table("tbbp")]
        class PedidoVO : BusinessObjectBase
        {
            //[IsUUID]
            [Field("BP_FILIAL")]
            public int BP_FILIAL { get; set; }

            [IsKey]
            [IsUUID]
            [Field("BP_CODIGO")]
            public String BP_CODIGO { get; set; }

            [Field("BP_TIPO_CAD")]
            public String BP_TIPO_CAD { get; set; }

            //[Field("BP_REVISAO")]
            //public int BP_REVISAO { get; set; }

            //[Field("BP_TIPO")]
            //public String BP_TIPO { get; set; }

            [Field("BP_NUM_PED")]
            public String BP_NUM_PED { get; set; }
            [Field("BP_COD_CLI_FOR")]
            public String BP_COD_CLI_FOR { get; set; }

            //[Field("BP_COD_COTA")]
            //public String BP_COD_COTA { get; set; }

            //[Field("BP_TIPO_COTA")]
            //public String BP_TIPO_COTA { get; set; }

            //[Field("BP_COD_ORCA")]
            //public String BP_COD_ORCA { get; set; }

            //[Field("BP_TIPO_CAD_CLI_FOR")]
            //public String BP_TIPO_CAD_CLI_FOR { get; set; }

            //[Field("BP_COD_CONTATO")]
            //public String BP_COD_CONTATO { get; set; }

            //[Field("BP_TIPO_CAD_CONTATO")]
            //public String BP_TIPO_CAD_CONTATO { get; set; }

            [Field("BP_COD_COMP_VEND")]
            public String BP_COD_COMP_VEND { get; set; }

            //[Field("BP_TIPO_CAD_COMP_VEND")]
            //public String BP_TIPO_CAD_COMP_VEND { get; set; }

            [Field("BP_COD_TRANSP")]
            public String BP_COD_TRANSP { get; set; }

            //[Field("BP_TIPO_CAD_TRANSP")]
            //public String BP_TIPO_CAD_TRANSP { get; set; }

            [Field("BP_DT_EMISSAO")]
            public DateTime BP_DT_EMISSAO { get; set; }

            [Field("BP_DT_ENTREGA")]
            public DateTime BP_DT_ENTREGA { get; set; }

            [Field("BP_COD_COND_PGTO")]
            public String BP_COD_COND_PGTO { get; set; }

            [Field("BP_COD_FORMA_PGTO")]
            public String BP_COD_FORMA_PGTO { get; set; }

            //[Field("BP_COND_COMERCIAL_TEXTO")]
            //public String BP_COND_COMERCIAL_TEXTO { get; set; }

            //[Field("BP_COND_COMERCIAL_TOPICO")]
            //public String BP_COND_COMERCIAL_TOPICO { get; set; }

            //[Field("BP_DESTINACAO")]
            //public String BP_DESTINACAO { get; set; }

            [Field("BP_PED_CLI")]
            public String BP_PED_CLI { get; set; }

            //[Field("BP_PRAZO")]
            //public int BP_PRAZO { get; set; }

            //[Field("BP_ESPECIE")]
            //public String BP_ESPECIE { get; set; }
            //[Field("BP_COD_PROPOSTA")]
            //public String BP_COD_PROPOSTA { get; set; }

            //[Field("BP_REV_PROPOSTA")]
            //public int BP_REV_PROPOSTA { get; set; }

            //[Field("BP_COD_CLI_FINAL")]
            //public String BP_COD_CLI_FINAL { get; set; }
            //[Field("BP_TIPO_CAD_CLI_FINAL")]
            //public String BP_TIPO_CAD_CLI_FINAL { get; set; }
            //[Field("BP_COD_REG_CLIENTE")]
            //public String BP_COD_REG_CLIENTE { get; set; }
            //[Field("BP_COD_END_FATURA")]
            //public String BP_COD_END_FATURA { get; set; }
            //[Field("BP_TIPO_CAD_FATURA")]
            //public String BP_TIPO_CAD_FATURA { get; set; }
            //[Field("BP_COD_REG_FATURA")]
            //public String BP_COD_REG_FATURA { get; set; }
            //[Field("BP_COD_END_ENTREGA")]
            //public String BP_COD_END_ENTREGA { get; set; }
            //[Field("BP_TIPO_CAD_ENTREGA")]
            //public String BP_TIPO_CAD_ENTREGA { get; set; }
            //[Field("BP_COD_END_COBRANCA")]
            //public String BP_COD_END_COBRANCA { get; set; }
            //[Field("BP_TIPO_CAD_COBRANCA")]
            //public String BP_TIPO_CAD_COBRANCA { get; set; }
            //[Field("BP_REF_CLIENTE")]
            //public String BP_REF_CLIENTE { get; set; }
            //[Field("BP_COD_NAT_OPER")]
            //public String BP_COD_NAT_OPER { get; set; }
            //[Field("BP_NOME_APROV_REPROV")]
            //public String BP_NOME_APROV_REPROV { get; set; }

            //[Field("BP_DATA_APROV_REPROV")]
            //public DateTime BP_DATA_APROV_REPROV { get; set; }

            //[Field("BP_DATA_LIB_FAT")]
            //public DateTime BP_DATA_LIB_FAT { get; set; }

            //[Field("BP_USU_LIB_FAT")]
            //public String BP_USU_LIB_FAT { get; set; }

            //[Field("BP_DATA_OBS_PROD")]
            //public DateTime BP_DATA_OBS_PROD { get; set; }

            //[Field("BP_OBS_PRODUCAO")]
            //public String BP_OBS_PRODUCAO { get; set; }

            [Field("BP_USU_ULT_ALT")]
            public String BP_USU_ULT_ALT { get; set; }

            //[Field("BP_VEICULO_FABRICANTE")]
            //public String BP_VEICULO_FABRICANTE { get; set; }
            //[Field("BP_VEICULO_MARCA")]
            //public String BP_VEICULO_MARCA { get; set; }
            //[Field("BP_VEICULO_MODELO")]
            //public String BP_VEICULO_MODELO { get; set; }
            //[Field("BP_VEICULO_COR")]
            //public String BP_VEICULO_COR { get; set; }
            //[Field("BP_VEICULO_ANO")]
            //public String BP_VEICULO_ANO { get; set; }
            //[Field("BP_VEICULO_PLACA")]
            //public String BP_VEICULO_PLACA { get; set; }
            //[Field("BP_VEICULO_KM")]
            //public String BP_VEICULO_KM { get; set; }

            [Field("BP_TABELA_PRECO")]
            public String BP_TABELA_PRECO { get; set; }

            [Field("BP_COD_CENARIO_IMP")]
            public String BP_COD_CENARIO_IMP { get; set; }

            [Field("BP_VL_PROD")]
            public float BP_VL_PROD { get; set; }

            [Field("BP_VL_IPI")]
            public float BP_VL_IPI { get; set; }

            [Field("BP_VL_ST")]
            public float BP_VL_ST { get; set; }

            [Field("BP_VL_DESC")]
            public float BP_VL_DESC { get; set; }

            [Field("BP_ALI_DESC")]
            public float BP_ALI_DESC { get; set; }

            [Field("BP_VL_ENCARGO")]
            public float BP_VL_ENCARGO { get; set; }

            [Field("BP_VL_OUT_DESP")]
            public float BP_VL_OUT_DESP { get; set; }

            [Field("BP_ALI_OUT_DESP")]
            public float BP_ALI_OUT_DESP { get; set; }

            [Field("BP_TP_FRETE")]
            public String BP_TP_FRETE { get; set; }

            [Field("BP_VL_FRETE")]
            public float BP_VL_FRETE { get; set; }

            [Field("BP_TOTAL_PEDIDO")]
            public float BP_TOTAL_PEDIDO { get; set; }

            [Field("BP_PESO_BRUTO")]
            public float BP_PESO_BRUTO { get; set; }

            [Field("BP_VOLUMES")]
            public String BP_VOLUMES { get; set; }

            [Field("BP_PESO_LIQUIDO")]
            public float BP_PESO_LIQUIDO { get; set; }

            [Field("BP_PARCELAS")]
            public String BP_PARCELAS { get; set; }

            [Field("BP_OBS")]
            public string BP_OBS { get; set; }

            [Field("BP_OBS_NF")]
            public string BP_OBS_NF { get; set; }

            [Field("BP_STATUS")]
            public String BP_STATUS { get; set; }

            [Field("BP_STATUS_MOTIVO")]
            public String BP_STATUS_MOTIVO { get; set; }

            [Field("BP_STATUS_DATA")]
            public DateTime BP_STATUS_DATA { get; set; }

            [Field("BP_DT_ULT_ALT")]
            public DateTime BP_DT_ULT_ALT { get; set; }
        }

        class PedidoItemBO : PedidoItemVO
        {

        }

        [Table("tbbq")]
        class PedidoItemVO : BusinessObjectBase
        {
            [IsKey]
            [Field("BQ_FILIAL")]
            public int BQ_FILIAL { get; set; }

            [IsKey]
            [Field("BQ_COD_PED")]
            public String BQ_COD_PED { get; set; }

            [IsKey]
            [Field("BQ_TIPO_CAD")]
            public String BQ_TIPO_CAD { get; set; }

            [IsKey]
            [Field("BQ_ITEM")]
            public int BQ_ITEM { get; set; }

            [IsKey]
            [Field("BQ_SEQ")]
            public int BQ_SEQ { get; set; }

            [IsKey]
            [Field("BQ_COD_PRODUTO")]
            public String BQ_COD_PRODUTO { get; set; }

            [Field("BQ_DESCRICAO")]
            public string BQ_DESCRICAO { get; set; }

            [Field("BQ_NUM_PRODUTO")]
            public string BQ_NUM_PRODUTO { get; set; }

            [Field("BQ_QTD_TOTAL")]
            public float BQ_QTD_TOTAL { get; set; }

            [Field("BQ_PRC_UNIT")]
            public float BQ_PRC_UNIT { get; set; }

            [Field("BQ_PRC_TOTAL")]
            public float BQ_PRC_TOTAL { get; set; }

            [Field("BQ_PERC_IPI")]
            public float BQ_PERC_IPI { get; set; }

            [Field("BQ_VL_IPI")]
            public float BQ_VL_IPI { get; set; }

            [Field("BQ_PERC_ST")]
            public float BQ_PERC_ST { get; set; }

            [Field("BQ_VL_ST")]
            public float BQ_VL_ST { get; set; }

            [Field("BQ_OBS")]
            public String BQ_OBS { get; set; }

            [Field("BQ_COD_UNID_MEDIDA")]
            public String BQ_COD_UNID_MEDIDA { get; set; }

            [Field("BQ_COD_NCM")]
            public String BQ_COD_NCM { get; set; }

            [Field("BQ_QTD_LIB_PROD")]
            public float BQ_QTD_LIB_PROD { get; set; }

            [Field("BQ_DESCONTO_VALOR")]
            public float BQ_DESCONTO_VALOR { get; set; }

            [Field("BQ_PESO_LIQUIDO")]
            public decimal BQ_PESO_LIQUIDO { get; set; }

            [Field("BQ_PESO_BRUTO")]
            public decimal BQ_PESO_BRUTO { get; set; }

            [Field("BQ_ITEM_ATUALIZADO")]
            public bool BQ_ITEM_ATUALIZADO { get; set; }

        }
    }
}
