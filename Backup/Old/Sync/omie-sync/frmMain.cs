using System;
using System.Collections.Generic;
using System.ComponentModel;
using System.Data;
using System.Drawing;
using System.Linq;
using System.Text;
using System.Windows.Forms;
using MySql.Data.MySqlClient;
using System.IO;
using System.Diagnostics;
using System.Runtime.InteropServices;
using System.Net;
using System.Web.Script.Serialization;
using Newtonsoft.Json.Linq;
using com.sotisolutions.khronus.util;
using com.sotisolutions.khronus.dal;
using System.ServiceModel;
using System.ServiceModel.Channels;
using br.com.vsisolucoes.Omie.PedidoVendaProduto;
using br.com.vsisolucoes;
using br.com.vsisolucoes.Omie.Parcelas;
using br.com.vsisolucoes.Omie.ContaCorrente;
using br.com.vsisolucoes.Omie.Vendedores;
using br.com.vsisolucoes.Omie.Clientes;
using br.com.vsisolucoes.Omie.TabelaPrecos;
using System.Threading;
using br.com.vsisolucoes.Omie.ProdutosCadastro;

namespace com.sotisolutions
{
    public partial class frmMain : Form
    {
        private String ID = "crisa34";
        private String LOG_FILENAME = Application.ProductName + ".log";
        //private bool running = false;
        public static DataAccessLayerManager dataAccessLayerManager;
        public static String key;
        public static String secret;
        public static String horaAutoSync;

        public static ParcelasSoapClient parcelasSoapClient;
        public static ContaCorrenteCadastroSoapClient contaCorrenteCadastroSoapClient;
        public static VendedoresCadastroSoapClient vendedoresCadastroSoapClient;
        public static ClientesCadastroSoapClient clientesCadastroSoapClient;
        public static ProdutosCadastroSoapClient produtosCadastroSoapClient;
        public static TabelaPrecosSoapClient tabelaPrecosSoapClient;
        public static PedidoVendaProdutoSoapClient pedidoVendaProdutoSoapClient;

        private bool thread1IsRunning;
        private bool thread2IsRunning;
        private bool thread3IsRunning;

        public frmMain()
        {
            InitializeComponent();
        }

        private void Form1_Load(object sender, EventArgs e)
        {
            //
            //
            //
            this.Visible = false;
            this.ShowInTaskbar = false;
            this.WindowState = FormWindowState.Minimized;

            notifyIcon1.Visible = true;


            //
            // Carrega o log
            //
            try
            {
                LOG_FILENAME = Environment.GetFolderPath(Environment.SpecialFolder.LocalApplicationData) + "\\VSI Soluções\\Omie Sync\\" + Application.ProductName + ".log";

                if (!File.Exists(LOG_FILENAME))
                {
                    FileInfo fileInfo = new FileInfo(LOG_FILENAME);

                    Directory.CreateDirectory(fileInfo.DirectoryName);

                    File.CreateText(LOG_FILENAME).Close();
                }

                ////
                ////
                ////
                ////HttpWebRequest request = (HttpWebRequest)WebRequest.Create("http://www.vsisolucoes.com.br/app/cmanager/core/rest/v1.0/index.php?endpoint=aplicacao&filter=GERAN_CODIGO='" + ID + "'");
                //HttpWebRequest request = (HttpWebRequest)WebRequest.Create("https://vsisolucoes.000webhostapp.com/app/cmanager/core/rest/v1.0/index.php?endpoint=aplicacao&filter=GERAN_CODIGO='" + ID + "'");

                //using (var twitpicResponse = (HttpWebResponse)request.GetResponse())
                //using (var reader = new StreamReader(twitpicResponse.GetResponseStream()))
                //{
                //    JavaScriptSerializer js = new JavaScriptSerializer();
                //    var objText = reader.ReadToEnd();

                //    JObject joResponse = JObject.Parse(objText);

                //    JArray array = (JArray)joResponse["status_message"];

                //    String server = StringUtilities.toString(array[0]["GERAN_BD_SERVIDOR"]);
                //    String port = StringUtilities.toString(array[0]["GERAN_BD_PORTA"]);
                //    String database = StringUtilities.toString(array[0]["GERAN_BD_NOME"]);
                //    String user = StringUtilities.toString(array[0]["GERAN_BD_USUARIO"]);
                //    String password = StringUtilities.toString(array[0]["GERAN_BD_SENHA"]);
                //    String options = StringUtilities.toString(array[0]["GERAN_BD_OPCOES"]);

                //    String connection = "server=" + server + ";port=" + port + ";database=" + database + ";Uid=" + user + ";Pwd=" + password;

                //    dataAccessLayerManager = DataAccessLayerManager.getInstance();
                //    dataAccessLayerManager.ConnectionProvider = DataAccessLayerManager.ConnectionProviders.MYSQL;
                //    dataAccessLayerManager.ConnectionString = connection;
                //}

                String server = "srv94.prodns.com.br";
                String port = "3306";
                String database = "crisagua_02";
                String user = "crisagua_02";
                String password = "SysCrisAgua2021OK10";
                String options = "charset=utf8";

                String connection = "server=" + server + ";port=" + port + ";database=" + database + ";Uid=" + user + ";Pwd=" + password + ";" + options;

                dataAccessLayerManager = DataAccessLayerManager.getInstance();
                dataAccessLayerManager.ConnectionProvider = DataAccessLayerManager.ConnectionProviders.MYSQL;
                dataAccessLayerManager.ConnectionString = connection;

                //
                //
                //
                //String key = String.Empty;

                DataTable dataTable = dataAccessLayerManager.executeReader("SELECT * FROM sysah WHERE SYSAH_NOME=@SYSAH_NOME", new MySqlParameter[]{
                    new MySqlParameter("SYSAH_NOME", "PARAM_0001"),
                });

                if (dataTable.Rows.Count > 0)
                {
                    key = StringUtilities.toString(dataTable.Rows[0]["SYSAH_VALOR"]);
                }

                //
                //
                //
                // String secret = String.Empty;

                dataTable = dataAccessLayerManager.executeReader("SELECT * FROM sysah WHERE SYSAH_NOME=@SYSAH_NOME", new MySqlParameter[]{
                    new MySqlParameter("SYSAH_NOME", "PARAM_0002"),
                });

                if (dataTable.Rows.Count > 0)
                {
                    secret = StringUtilities.toString(dataTable.Rows[0]["SYSAH_VALOR"]);
                }

                dataTable = dataAccessLayerManager.executeReader("SELECT * FROM sysah WHERE SYSAH_NOME=@SYSAH_NOME", new MySqlParameter[]{
                    new MySqlParameter("SYSAH_NOME", "PARAM_0011"),
                });

                if (dataTable.Rows.Count > 0)
                {
                    horaAutoSync = StringUtilities.toString(dataTable.Rows[0]["SYSAH_VALOR"]);
                }

                //
                //
                //
                pedidoVendaProdutoSoapClient = new PedidoVendaProdutoSoapClient();

                EndpointAddressBuilder builder = new EndpointAddressBuilder(pedidoVendaProdutoSoapClient.Endpoint.Address);
                builder.Headers.Add(AddressHeader.CreateAddressHeader("app_key", "", key));
                builder.Headers.Add(AddressHeader.CreateAddressHeader("app_secret", "", secret));

                pedidoVendaProdutoSoapClient.Endpoint.Address = builder.ToEndpointAddress();

                ((BasicHttpBinding)pedidoVendaProdutoSoapClient.Endpoint.Binding).MaxBufferSize = Int32.MaxValue;
                ((BasicHttpBinding)pedidoVendaProdutoSoapClient.Endpoint.Binding).MaxReceivedMessageSize = Int32.MaxValue;
                ((BasicHttpBinding)pedidoVendaProdutoSoapClient.Endpoint.Binding).OpenTimeout = new TimeSpan(0, 1, 0);
                ((BasicHttpBinding)pedidoVendaProdutoSoapClient.Endpoint.Binding).CloseTimeout = new TimeSpan(0, 1, 0);
                ((BasicHttpBinding)pedidoVendaProdutoSoapClient.Endpoint.Binding).SendTimeout = new TimeSpan(0, 10, 0);
                ((BasicHttpBinding)pedidoVendaProdutoSoapClient.Endpoint.Binding).ReceiveTimeout = new TimeSpan(0, 10, 0);
                ((BasicHttpBinding)pedidoVendaProdutoSoapClient.Endpoint.Binding).ReceiveTimeout = new TimeSpan(0, 10, 0);

                //
                //
                //
                parcelasSoapClient = new ParcelasSoapClient();

                builder = new EndpointAddressBuilder(parcelasSoapClient.Endpoint.Address);
                builder.Headers.Add(AddressHeader.CreateAddressHeader("app_key", "", key));
                builder.Headers.Add(AddressHeader.CreateAddressHeader("app_secret", "", secret));

                parcelasSoapClient.Endpoint.Address = builder.ToEndpointAddress();

                ((BasicHttpBinding)parcelasSoapClient.Endpoint.Binding).MaxReceivedMessageSize = Int32.MaxValue;
                ((BasicHttpBinding)parcelasSoapClient.Endpoint.Binding).OpenTimeout = new TimeSpan(0, 1, 0);
                ((BasicHttpBinding)parcelasSoapClient.Endpoint.Binding).CloseTimeout = new TimeSpan(0, 1, 0);
                ((BasicHttpBinding)parcelasSoapClient.Endpoint.Binding).SendTimeout = new TimeSpan(0, 10, 0);
                ((BasicHttpBinding)parcelasSoapClient.Endpoint.Binding).ReceiveTimeout = new TimeSpan(0, 10, 0);
                ((BasicHttpBinding)parcelasSoapClient.Endpoint.Binding).ReceiveTimeout = new TimeSpan(0, 10, 0);

                //
                //
                //
                contaCorrenteCadastroSoapClient = new ContaCorrenteCadastroSoapClient();

                builder = new EndpointAddressBuilder(contaCorrenteCadastroSoapClient.Endpoint.Address);
                builder.Headers.Add(AddressHeader.CreateAddressHeader("app_key", "", key));
                builder.Headers.Add(AddressHeader.CreateAddressHeader("app_secret", "", secret));

                contaCorrenteCadastroSoapClient.Endpoint.Address = builder.ToEndpointAddress();

                ((BasicHttpBinding)contaCorrenteCadastroSoapClient.Endpoint.Binding).MaxReceivedMessageSize = Int32.MaxValue;
                ((BasicHttpBinding)contaCorrenteCadastroSoapClient.Endpoint.Binding).OpenTimeout = new TimeSpan(0, 1, 0);
                ((BasicHttpBinding)contaCorrenteCadastroSoapClient.Endpoint.Binding).CloseTimeout = new TimeSpan(0, 1, 0);
                ((BasicHttpBinding)contaCorrenteCadastroSoapClient.Endpoint.Binding).SendTimeout = new TimeSpan(0, 10, 0);
                ((BasicHttpBinding)contaCorrenteCadastroSoapClient.Endpoint.Binding).ReceiveTimeout = new TimeSpan(0, 10, 0);
                ((BasicHttpBinding)contaCorrenteCadastroSoapClient.Endpoint.Binding).ReceiveTimeout = new TimeSpan(0, 10, 0);

                //
                //
                //
                vendedoresCadastroSoapClient = new VendedoresCadastroSoapClient();

                builder = new EndpointAddressBuilder(vendedoresCadastroSoapClient.Endpoint.Address);
                builder.Headers.Add(AddressHeader.CreateAddressHeader("app_key", "", key));
                builder.Headers.Add(AddressHeader.CreateAddressHeader("app_secret", "", secret));

                vendedoresCadastroSoapClient.Endpoint.Address = builder.ToEndpointAddress();

                ((BasicHttpBinding)vendedoresCadastroSoapClient.Endpoint.Binding).MaxReceivedMessageSize = Int32.MaxValue;
                ((BasicHttpBinding)vendedoresCadastroSoapClient.Endpoint.Binding).OpenTimeout = new TimeSpan(0, 1, 0);
                ((BasicHttpBinding)vendedoresCadastroSoapClient.Endpoint.Binding).CloseTimeout = new TimeSpan(0, 1, 0);
                ((BasicHttpBinding)vendedoresCadastroSoapClient.Endpoint.Binding).SendTimeout = new TimeSpan(0, 10, 0);
                ((BasicHttpBinding)vendedoresCadastroSoapClient.Endpoint.Binding).ReceiveTimeout = new TimeSpan(0, 10, 0);
                ((BasicHttpBinding)vendedoresCadastroSoapClient.Endpoint.Binding).ReceiveTimeout = new TimeSpan(0, 10, 0);

                //
                //
                //
                clientesCadastroSoapClient = new ClientesCadastroSoapClient();

                builder = new EndpointAddressBuilder(clientesCadastroSoapClient.Endpoint.Address);
                builder.Headers.Add(AddressHeader.CreateAddressHeader("app_key", "", key));
                builder.Headers.Add(AddressHeader.CreateAddressHeader("app_secret", "", secret));

                clientesCadastroSoapClient.Endpoint.Address = builder.ToEndpointAddress();

                ((BasicHttpBinding)clientesCadastroSoapClient.Endpoint.Binding).MaxReceivedMessageSize = Int32.MaxValue;
                ((BasicHttpBinding)clientesCadastroSoapClient.Endpoint.Binding).OpenTimeout = new TimeSpan(0, 1, 0);
                ((BasicHttpBinding)clientesCadastroSoapClient.Endpoint.Binding).CloseTimeout = new TimeSpan(0, 1, 0);
                ((BasicHttpBinding)clientesCadastroSoapClient.Endpoint.Binding).SendTimeout = new TimeSpan(0, 10, 0);
                ((BasicHttpBinding)clientesCadastroSoapClient.Endpoint.Binding).ReceiveTimeout = new TimeSpan(0, 10, 0);
                ((BasicHttpBinding)clientesCadastroSoapClient.Endpoint.Binding).ReceiveTimeout = new TimeSpan(0, 10, 0);
     
                //
                //
                //
                produtosCadastroSoapClient = new ProdutosCadastroSoapClient();

                builder = new EndpointAddressBuilder(produtosCadastroSoapClient.Endpoint.Address);
                builder.Headers.Add(AddressHeader.CreateAddressHeader("app_key", "", key));
                builder.Headers.Add(AddressHeader.CreateAddressHeader("app_secret", "", secret));

                produtosCadastroSoapClient.Endpoint.Address = builder.ToEndpointAddress();

                ((BasicHttpBinding)produtosCadastroSoapClient.Endpoint.Binding).MaxBufferSize = Int32.MaxValue;
                ((BasicHttpBinding)produtosCadastroSoapClient.Endpoint.Binding).MaxReceivedMessageSize = Int32.MaxValue;
                ((BasicHttpBinding)produtosCadastroSoapClient.Endpoint.Binding).OpenTimeout = new TimeSpan(0, 1, 0);
                ((BasicHttpBinding)produtosCadastroSoapClient.Endpoint.Binding).CloseTimeout = new TimeSpan(0, 1, 0);
                ((BasicHttpBinding)produtosCadastroSoapClient.Endpoint.Binding).SendTimeout = new TimeSpan(0, 10, 0);
                ((BasicHttpBinding)produtosCadastroSoapClient.Endpoint.Binding).ReceiveTimeout = new TimeSpan(0, 10, 0);
                ((BasicHttpBinding)produtosCadastroSoapClient.Endpoint.Binding).ReceiveTimeout = new TimeSpan(0, 10, 0);

                //
                //
                //
                tabelaPrecosSoapClient = new TabelaPrecosSoapClient();

                builder = new EndpointAddressBuilder(tabelaPrecosSoapClient.Endpoint.Address);
                builder.Headers.Add(AddressHeader.CreateAddressHeader("app_key", "", key));
                builder.Headers.Add(AddressHeader.CreateAddressHeader("app_secret", "", secret));

                tabelaPrecosSoapClient.Endpoint.Address = builder.ToEndpointAddress();

                ((BasicHttpBinding)tabelaPrecosSoapClient.Endpoint.Binding).MaxReceivedMessageSize = Int32.MaxValue;
                ((BasicHttpBinding)tabelaPrecosSoapClient.Endpoint.Binding).OpenTimeout = new TimeSpan(0, 1, 0);
                ((BasicHttpBinding)tabelaPrecosSoapClient.Endpoint.Binding).CloseTimeout = new TimeSpan(0, 1, 0);
                ((BasicHttpBinding)tabelaPrecosSoapClient.Endpoint.Binding).SendTimeout = new TimeSpan(0, 10, 0);
                ((BasicHttpBinding)tabelaPrecosSoapClient.Endpoint.Binding).ReceiveTimeout = new TimeSpan(0, 10, 0);
                ((BasicHttpBinding)tabelaPrecosSoapClient.Endpoint.Binding).ReceiveTimeout = new TimeSpan(0, 10, 0);

            }
            catch (Exception ex)
            {
                logApp(ex);

                Environment.Exit(0);
            }

            //running = true;

            timer1.Enabled = true;

            timer1.Start();

            //frmSplash.getInstance().Hide();
        }

        private void quitToolStripMenuItem_Click(object sender, EventArgs e)
        {
            this.Close();
        }

        private void aboutToolStripMenuItem_Click(object sender, EventArgs e)
        {
            MessageBox.Show(String.Format("{0}\n\n{1}\n{2}\n{3}", "Desenvolvido por VSI Soluções, 2019", "Suporte", "Fone: 15 3019-1285", "Email: suporte@vsisolucoes.com.br"));
        }

        private void viewLogToolStripMenuItem_Click(object sender, EventArgs e)
        {
            Process.Start(LOG_FILENAME);
        }

        private void opçõesToolStripMenuItem_Click(object sender, EventArgs e)
        {
            frmOptions.getInstance().ShowDialog();
        }

        private void timer1_Tick(object sender, EventArgs e)
        {
            //backgroundWorker1.RunWorkerAsync();

            if (!thread1IsRunning)
            {
                thread1IsRunning = true;

                Thread thread1 = new Thread(new ThreadStart(Thread1));

                thread1.Start();
            }

            if (!thread2IsRunning)
            {
                thread2IsRunning = true;

                Thread thread2 = new Thread(new ThreadStart(Thread2));

                thread2.Start();
            }

            if (!thread3IsRunning)
            {
                String now = DateTime.Now.ToString("hh:mm");

                if (now.Equals(horaAutoSync))
                {
                    thread3IsRunning = true;

                    Thread thread3 = new Thread(new ThreadStart(Thread3));

                    thread3.Start();
                }
            }            
        }

        private void backgroundWorker1_DoWork(object sender, DoWorkEventArgs e)
        {
            //timer1.Stop();

            //run();
        }

        private void backgroundWorker1_RunWorkerCompleted(object sender, RunWorkerCompletedEventArgs e)
        {
            //timer1.Enabled = true;

            //timer1.Start();
        }

        private bool isRunning()
        {
            if (!timer1.Enabled)
            {
                enableMenuItem(quitToolStripMenuItem, true);
            }

            return timer1.Enabled;
        }

        private void enableMenuItem(ToolStripMenuItem item, bool enabled)
        {
            this.BeginInvoke(new MethodInvoker(delegate()
            {
                item.Enabled = enabled;
            }));
        }

        private void changeMenuItem(ToolStripMenuItem item, String text)
        {
            this.BeginInvoke(new MethodInvoker(delegate()
            {
                item.Text = text;
            }));
        }

        private void Thread1()
        {
            try
            {
                String sql = "SELECT * ";
                sql += "FROM tbbp ";
                sql += "LEFT JOIN tban ON AN_FILIAL=BP_FILIAL AND AN_CODIGO=BP_COD_CLI_FOR ";
                sql += "WHERE BP_STATUS=@BP_STATUS";

                DataTable dataTable1 = dataAccessLayerManager.executeReader(sql, new MySqlParameter[]{
                    new MySqlParameter("BP_STATUS", "01")
                });

                foreach (DataRow row1 in dataTable1.Rows)
                {
                     dataAccessLayerManager.executeScalar("UPDATE tbbp SET BP_STATUS_MOTIVO='Em processamento...' WHERE BP_CODIGO=@BP_CODIGO", new MySqlParameter[]{
                        new MySqlParameter("BP_CODIGO", row1["BP_CODIGO"])
                    });

                    //
                    //
                    //
                    cabecalho cabecalho = new cabecalho();
                    
                    long now = DateTime.Now.Ticks;
                    now += DateTime.Now.Ticks;

                    int seed = (int)(now & int.MaxValue);
                    Random random = new Random(seed);

                    int cIntegracao = random.Next();

                    cabecalho.codigo_pedido_integracao = StringUtilities.toString(cIntegracao); //DateTime.Now.Ticks.ToString();  //StringUtilities.toString(row1["BP_CODIGO"]);
                    cabecalho.codigo_cliente = StringUtilities.toString(row1["BP_COD_CLI_FOR"]);
                    //cabecalho.data_previsao = DateTime.Today.ToString("dd/MM/yyyy");
                    cabecalho.data_previsao = DateUtilities.parse(row1["BP_DT_EMISSAO"]).Value.ToString("dd/MM/yyyy");
                    //cabecalho.etapa = etapa;
                    cabecalho.codigo_parcela = StringUtilities.toString(row1["BP_COD_COND_PGTO"]);
                    //cabecalho.qtde_parcelas = "";
                    cabecalho.codigo_cenario_impostos = StringUtilities.toString(row1["BP_TIPO_CAD"]).Equals("O") ? "1367804403" : "1360538014";

                    //
                    // informacoes adicionais
                    //
                    informacoes_adicionais informacoes_adicionais = new informacoes_adicionais();
                    informacoes_adicionais.codigo_categoria = "1.01.01";
                    informacoes_adicionais.codigo_conta_corrente = StringUtilities.toString(row1["BP_COD_FORMA_PGTO"]);
                    informacoes_adicionais.contato = StringUtilities.toString(row1["AN_CONTATO"]);
                    informacoes_adicionais.utilizar_emails = StringUtilities.toString(row1["AN_EMAIL"]);
                    informacoes_adicionais.dados_adicionais_nf = StringUtilities.toString(row1["BP_OBS_NF"]);
                    informacoes_adicionais.codVend = StringUtilities.toString(row1["BP_COD_COMP_VEND"]);

                    //
                    //
                    //
                    frete frete = new frete();
                    frete.codigo_transportadora = StringUtilities.toString(row1["BP_COD_TRANSP"]);
                    frete.quantidade_volumes = StringUtilities.toString(row1["BP_VOLUMES"]);
                    
                    frete.peso_liquidoSpecified = true;
                    frete.peso_liquido = NumberUtilities.parseDecimal(row1["BP_PESO_LIQUIDO"]);

                    frete.peso_brutoSpecified = true;
                    frete.peso_bruto = NumberUtilities.parseDecimal(row1["BP_PESO_BRUTO"]);


                    //
                    //
                    //
                    observacoes observacoes = new observacoes();
                    observacoes.obs_venda = StringUtilities.toString(row1["BP_OBS"]);

                    //
                    //
                    //
                    List<det> detList = new List<det>();

                    DataTable dataTable2 = dataAccessLayerManager.executeReader("SELECT * FROM tbbq INNER JOIN esao ON ESAO_FILIAL=BQ_FILIAL AND ESAO_COD_PRO=BQ_COD_PRODUTO WHERE BQ_COD_PED=@BQ_COD_PED", new MySqlParameter[]{
                        new MySqlParameter("BQ_COD_PED", row1["BP_CODIGO"])
                    });

                    foreach (DataRow row2 in dataTable2.Rows)
                    {
                        produto produto = new produto();
                        produto.codigo_produto = StringUtilities.toString(row2["ESAO_COD_PRO"]);
                        produto.quantidadeSpecified = true;
                        produto.quantidade = NumberUtilities.parseDecimal(row2["BQ_QTD_TOTAL"]);
                        produto.valor_unitarioSpecified = true;
                        produto.valor_unitario = NumberUtilities.parseDecimal(row2["BQ_PRC_UNIT"]);

                        //
                        //
                        //
                        det det = new det();
                        
                        ide ide = new ide();
                        ide.codigo_item_integracao = StringUtilities.toString(row2["ESAO_COD_PRO"]); //BQ_ITEM
                        
                        inf_adic inf_adic = new inf_adic();
                        inf_adic.nao_gerar_financeiro = "N";
                        inf_adic.nao_movimentar_estoque = "N";

                        det.ide = ide;
                        det.produto = produto;
                        det.inf_adic = inf_adic;

                        observacao observacao = new observacao();
                        observacao.obs_item = StringUtilities.toString(row2["BQ_OBS"]);

                        det.observacao = observacao;

                        detList.Add(det);
                    }

                    //
                    //
                    //
                    pedido_venda_produto pedido_venda_produto = new pedido_venda_produto();
                    pedido_venda_produto.cabecalho = cabecalho;
                    pedido_venda_produto.det = detList.ToArray();
                    pedido_venda_produto.informacoes_adicionais = informacoes_adicionais;
                    //pedido_venda_produto.lista_parcelas = null;
                    pedido_venda_produto.frete = frete;
                    pedido_venda_produto.observacoes = observacoes;

                    try
                    {
                        pedido_venda_produto_response pedido_venda_produto_response = pedidoVendaProdutoSoapClient.IncluirPedido(pedido_venda_produto);

                        if (!pedido_venda_produto_response.codigo_status.Equals("0"))
                        {
                            dataAccessLayerManager.executeScalar("UPDATE tbbp SET BP_STATUS='00', BP_STATUS_DATA=@BP_STATUS_DATA, BP_STATUS_MOTIVO='Falha no processamento " + pedido_venda_produto_response.descricao_status + "' WHERE BP_CODIGO=@BP_CODIGO", new MySqlParameter[]{
                                new MySqlParameter("BP_CODIGO", row1["BP_CODIGO"]),
                                new MySqlParameter("BP_STATUS_DATA", DateTime.Today)
                            });

                            throw new Exception(pedido_venda_produto_response.descricao_status);
                        }

                        dataAccessLayerManager.executeScalar("UPDATE tbbp SET BP_NUM_PED=@BP_NUM_PED, BP_STATUS='02', BP_STATUS_DATA=@BP_STATUS_DATA, BP_STATUS_MOTIVO='Pedido processado com sucesso' WHERE BP_CODIGO=@BP_CODIGO", new MySqlParameter[]{
                            new MySqlParameter("BP_CODIGO", row1["BP_CODIGO"]),
                            new MySqlParameter("BP_NUM_PED", NumberUtilities.parseInt(pedido_venda_produto_response.numero_pedido)),
                            new MySqlParameter("BP_STATUS_DATA", DateTime.Today)
                        });

                    }
                    catch (Exception ex1)
                    {
                        if (ex1.Message.Contains("ERROR: Pedido já cadastrado"))
                        {
                            dataAccessLayerManager.executeScalar("UPDATE tbbp SET BP_STATUS='02', BP_STATUS_DATA=@BP_STATUS_DATA, BP_STATUS_MOTIVO='Pedido processado com sucesso' WHERE BP_CODIGO=@BP_CODIGO", new MySqlParameter[]{
                                new MySqlParameter("BP_CODIGO", row1["BP_CODIGO"]),
                                new MySqlParameter("BP_STATUS_DATA", DateTime.Today)
                            });
                        }
                        else
                        {
                            dataAccessLayerManager.executeScalar("UPDATE tbbp SET BP_STATUS='00', BP_STATUS_DATA=@BP_STATUS_DATA, BP_STATUS_MOTIVO='Falha no processamento " + new JavaScriptSerializer().Serialize(ex1.Message) + "' WHERE BP_CODIGO=@BP_CODIGO", new MySqlParameter[]{
                                new MySqlParameter("BP_CODIGO", row1["BP_CODIGO"]),
                                new MySqlParameter("BP_STATUS_DATA", DateTime.Today)
                            });
                        }
                    }
                }

                thread1IsRunning = false;
            }
            catch (Exception ex)
            {
                logApp(ex);
            }
            finally
            {
                thread1IsRunning = false;
            }
        }

        private void Thread2()
        {
            try
            {
                //
                // 00 - Em aberto, 01 - Finalizado, 02 - Processado, 03 - Aguardando Faturamento, 04 - Entregue e Faturado
                //
                String sql = "SELECT BP_CODIGO, BP_NUM_PED, BP_STATUS_MOTIVO, BP_STATUS, BP_STATUS_DATA ";
                sql += "FROM tbbp ";
                sql += "LEFT JOIN tban ON AN_FILIAL=BP_FILIAL AND AN_CODIGO=BP_COD_CLI_FOR ";
                //sql += "WHERE BP_STATUS NOT IN('00', '01', '04')";
                //sql += "WHERE BP_STATUS IN('02', '03')";
                sql += "WHERE BP_STATUS NOT IN('04')";
                //sql += "WHERE BP_NUM_PED = '259'";

                DataTable dataTable1 = dataAccessLayerManager.executeReader(sql, null);

                foreach (DataRow row1 in dataTable1.Rows)
                {
                    String cPed = StringUtilities.toString(row1["BP_CODIGO"]);
                    String status = StringUtilities.toString(row1["BP_STATUS"]);
                    String statusMotivo = StringUtilities.toString(row1["BP_STATUS_MOTIVO"]);
                    Object statusData = row1["BP_STATUS_DATA"];

                    //
                    //
                    //
                    try
                    {
                        pvpConsultarRequest pvpConsultarRequest = new pvpConsultarRequest();
                        pvpConsultarRequest.numero_pedido = StringUtilities.toString(row1["BP_NUM_PED"]);

                        pvpConsultarResponse pvpConsultarResponse = pedidoVendaProdutoSoapClient.ConsultarPedido(pvpConsultarRequest);

                        pedido_venda_produto pedido_venda_produto = pvpConsultarResponse.pedido_venda_produto;

                        if (pedido_venda_produto.cabecalho.etapa == "10") //1.Pedido de Venda
                        {
                            //if (!status.Equals("02"))
                            //{
                                status = "02";
                                statusMotivo = "Pedido processado com sucesso";
                                statusData = DateTime.Today;
                            //}
                        }
                        else if (pedido_venda_produto.cabecalho.etapa == "20")
                        {
                            //if (!status.Equals("04"))
                            //{
                                status = "04";
                                statusMotivo = "Entregue e Faturado";
                                statusData = DateTime.Today;
                            //}
                        }
                        else if (pedido_venda_produto.cabecalho.etapa == "60")
                        {
                            status = "04";
                            statusMotivo = "Entregue e Faturado";
                            statusData = DateTime.Today;
                        }
                        else if (pedido_venda_produto.cabecalho.etapa == "70") //2.Pedidos Impressos para NFE
                        {
                            //if (!status.Equals("03"))
                            //{
                            status = "03";
                            statusMotivo = "Aguardando Faturamento";
                            statusData = DateTime.Today;
                            //}
                        }
                        else if (pedido_venda_produto.cabecalho.etapa == "80")  //3.Orçamento Impressos
                        {
                            status = "03";
                            statusMotivo = "Aguardando Faturamento";
                            statusData = DateTime.Today;
                        }

                        dataAccessLayerManager.executeScalar("UPDATE tbbp SET BP_STATUS=@BP_STATUS, BP_STATUS_MOTIVO=@BP_STATUS_MOTIVO, BP_STATUS_DATA=@BP_STATUS_DATA WHERE BP_CODIGO=@BP_CODIGO", new MySqlParameter[]{
                            new MySqlParameter("BP_STATUS", status),
                            new MySqlParameter("BP_STATUS_MOTIVO", statusMotivo),
                            new MySqlParameter("BP_STATUS_DATA", statusData),
                            new MySqlParameter("BP_CODIGO", cPed)
                        });
                    }
                    catch (Exception ex)
                    {
                        if (ex.Message.Contains("ERROR: Pedido não cadastrado para o Número"))
                        {
                            status = "00";
                            statusMotivo = "Aberto";
                            statusData = DateTime.Today;

                            dataAccessLayerManager.executeScalar("UPDATE tbbp SET BP_NUM_PED=@BP_NUM_PED, BP_STATUS=@BP_STATUS, BP_STATUS_MOTIVO=@BP_STATUS_MOTIVO, BP_STATUS_DATA=@BP_STATUS_DATA WHERE BP_CODIGO=@BP_CODIGO", new MySqlParameter[]{
                                new MySqlParameter("BP_STATUS", status),
                                new MySqlParameter("BP_NUM_PED", null),
                                new MySqlParameter("BP_STATUS_MOTIVO", statusMotivo),
                                new MySqlParameter("BP_STATUS_DATA", statusData),
                                new MySqlParameter("BP_CODIGO", cPed)
                            });
                        }
                    }
                }                

                //thread2IsRunning = false;
            }
            catch (Exception ex)
            {
                logApp(ex);
            }
            finally
            {
                thread2IsRunning = false;
            }
        }

        private void Thread3()
        {
            try
            {
                frmOptions frmOptions = frmOptions.getInstance();

                frmOptions.syncCondPgto();
                frmOptions.syncFormaPgto();
                frmOptions.syncVendedor();
                frmOptions.syncTransportadora();
                frmOptions.syncCliente();
                frmOptions.syncTabelaPreco();
                frmOptions.syncProduto();
            }
            catch (Exception ex)
            {
                logApp(ex);
            }
            finally
            {
                thread3IsRunning = false;
            }
        }

        public void logApp(Exception ex)
        {
            logApp(ex.Message + " - " + ex.StackTrace);
        }

        private void logApp(String ex)
        {
            using (StreamWriter log = File.AppendText(LOG_FILENAME))
            {
                log.WriteLine(DateTime.Now + " - " + ex + "\n");
                log.Close();
            }
        }
    }
}