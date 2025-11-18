using System;
using System.Collections.Generic;
using System.ComponentModel;
using System.Data;
using System.Drawing;
using System.Linq;
using System.Text;
using System.Windows.Forms;
using com.sotisolutions.khronus.dal;
using br.com.vsisolucoes.Omie.PedidoVendaProduto;
using System.IO;
using System.Net;
using System.Web.Script.Serialization;
using Newtonsoft.Json.Linq;
using com.sotisolutions.khronus.util;
using MySql.Data.MySqlClient;
using System.ServiceModel;
using System.ServiceModel.Channels;
using com.sotisolutions;
using br.com.vsisolucoes.Omie.Parcelas;
using br.com.vsisolucoes.Omie.ContaCorrente;
using br.com.vsisolucoes.Omie.Vendedores;
using br.com.vsisolucoes.Omie.Clientes;
using br.com.vsisolucoes.Omie.TabelaPrecos;
using br.com.vsisolucoes.Omie.ProdutosCadastro;

namespace br.com.vsisolucoes
{
    public partial class frmOptions : Form
    {
        //private String ID = "crisa33";
        //private String LOG_FILENAME = Application.ProductName + ".log";
        //private bool running = false;
        //private DataAccessLayerManager dataAccessLayerManager;
        //private PedidoVendaProdutoSoapClient pedidoVendaProdutoSoapClient;
        private static frmOptions form;

        public frmOptions()
        {
            InitializeComponent();
        }

        public static frmOptions getInstance()
        {
            if (form == null)
            {
                form = new frmOptions();
            }

            return form;
        }

        private void frmOptions_Load(object sender, EventArgs e)
        {
            //
            // Carrega o log
            //
            try
            {
                //LOG_FILENAME = Environment.GetFolderPath(Environment.SpecialFolder.LocalApplicationData) + "\\VSI Soluções\\Omie Sync\\" + Application.ProductName + ".log";

                //if (!File.Exists(LOG_FILENAME))
                //{
                //    FileInfo fileInfo = new FileInfo(LOG_FILENAME);

                //    Directory.CreateDirectory(fileInfo.DirectoryName);

                //    File.CreateText(LOG_FILENAME).Close();
                //}

                ////
                ////
                ////
                //HttpWebRequest request = (HttpWebRequest)WebRequest.Create("http://www.vsisolucoes.com.br/app/cmanager/core/rest/v1.0/index.php?endpoint=aplicacao&filter=GERAN_CODIGO='" + ID + "'");

                //using (var twitpicResponse = (HttpWebResponse)request.GetResponse())
                //using (var reader = new StreamReader(twitpicResponse.GetResponseStream()))
                //{
                //    JavaScriptSerializer js = new JavaScriptSerializer();
                //    var objText = reader.ReadToEnd();

                //    JObject joResponse = JObject.Parse(objText);
                //    //JObject result = (JObject)joResponse["status_message"];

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

                ////
                ////
                ////
                //String key = String.Empty;

                //DataTable dataTable = dataAccessLayerManager.executeReader("SELECT * FROM sysah WHERE SYSAH_NOME=@SYSAH_NOME", new MySqlParameter[]{
                //    new MySqlParameter("SYSAH_NOME", "PARAM_0001"),
                //});

                //if (dataTable.Rows.Count > 0)
                //{
                //    key = StringUtilities.toString(dataTable.Rows[0]["SYSAH_VALOR"]);
                //}

                //String secret = String.Empty;

                //dataTable = dataAccessLayerManager.executeReader("SELECT * FROM sysah WHERE SYSAH_NOME=@SYSAH_NOME", new MySqlParameter[]{
                //    new MySqlParameter("SYSAH_NOME", "PARAM_0002"),
                //});

                //if (dataTable.Rows.Count > 0)
                //{
                //    secret = StringUtilities.toString(dataTable.Rows[0]["SYSAH_VALOR"]);
                //}

                //
                //
                //




            }
            catch (Exception ex)
            {
                //logApp(ex);

                //Environment.Exit(0);
            }
        }

        private void btnSyncCondPgto_Click(object sender, EventArgs e)
        {
            //this.Enabled = false;
            groupBox1.Enabled = false;
            lblProgresso.Visible = true;

            try
            {
                Object ret = syncCondPgto();

                if (ret != null)
                {
                    MessageBox.Show(ret.ToString());
                }
                else
                {
                    MessageBox.Show("Sincronização das CONDIÇÕES DE PAGAMENTO executada com sucesso");
                }

            }
            catch (Exception ex)
            {
                MessageBox.Show(ex.Message);
            }
            finally
            {
                //this.Enabled = true;
                groupBox1.Enabled = true;
                lblProgresso.Visible = false;

                lblProgresso.Text = String.Format("Processando registro {0} de {1}", 0, 0);
            }
        }

        private void btnSyncFormaPgto_Click(object sender, EventArgs e)
        {
            groupBox1.Enabled = false;
            lblProgresso.Visible = true;

            try
            {
                Object ret = syncFormaPgto();

                if (ret != null)
                {
                    MessageBox.Show(ret.ToString());
                }
                else
                {
                    MessageBox.Show("Sincronização das FORMAS DE PAGAMENTO executada com sucesso");
                }
            }
            catch (Exception ex)
            {
                MessageBox.Show(ex.Message);
            }
            finally
            {
                groupBox1.Enabled = true;
                lblProgresso.Visible = false;

                lblProgresso.Text = String.Format("Processando registro {0} de {1}", 0, 0);
            }
        }

        private void btnSyncClientes_Click(object sender, EventArgs e)
        {

        }

        private void btnSyncVendedores_Click(object sender, EventArgs e)
        {
            groupBox1.Enabled = false;
            lblProgresso.Visible = true;

            try
            {
                Object ret = syncVendedor();

                if (ret != null)
                {
                    MessageBox.Show(ret.ToString());
                }
                else
                {
                    MessageBox.Show("Sincronização dos VENDEDORES executada com sucesso");
                }
            }
            catch (Exception ex)
            {
                MessageBox.Show(ex.Message);
            }
            finally
            {
                groupBox1.Enabled = true;
                lblProgresso.Visible = false;

                lblProgresso.Text = String.Format("Processando registro {0} de {1}", 0, 0);
            }
        }

        private void frmOptions_FormClosing(object sender, FormClosingEventArgs e)
        {
            //e.Cancel = true;

            //this.Visible = false;
        }

        private void btnSyncTransportadora_Click(object sender, EventArgs e)
        {
            groupBox1.Enabled = false;
            lblProgresso.Visible = true;

            try
            {
                Object ret = syncTransportadora();

                if (ret != null)
                {
                    MessageBox.Show(ret.ToString());
                }
                else
                {
                    MessageBox.Show("Sincronização das TRANSPORTADORAS executada com sucesso");
                }
            }
            catch (Exception ex)
            {
                MessageBox.Show(ex.Message);
            }
            finally
            {
                groupBox1.Enabled = true;
                lblProgresso.Visible = false;

                lblProgresso.Text = String.Format("Processando registro {0} de {1}", 0, 0);
            }
        }

        private void btnSyncCliente_Click(object sender, EventArgs e)
        {
            groupBox1.Enabled = false;
            lblProgresso.Visible = true;

            try
            {
                Object ret = syncCliente();

                if (ret != null)
                {
                    MessageBox.Show(ret.ToString());
                }
                else
                {
                    MessageBox.Show("Sincronização dos CLIENTES executada com sucesso");
                }
            }
            catch (Exception ex)
            {
                MessageBox.Show(ex.Message);
            }
            finally
            {
                groupBox1.Enabled = true;
                lblProgresso.Visible = false;

                lblProgresso.Text = String.Format("Processando registro {0} de {1}", 0, 0);
            }
        }

        private void btnSyncProduto_Click(object sender, EventArgs e)
        {
            groupBox1.Enabled = false;
            lblProgresso.Visible = true;

            try
            {
                Object ret = syncProduto();

                if (ret != null)
                {
                    MessageBox.Show(ret.ToString());
                }
                else
                {
                    MessageBox.Show("Sincronização dos PRODUTOS executada com sucesso");
                }
            }
            catch (Exception ex)
            {
                MessageBox.Show(ex.Message);
            }
            finally
            {
                groupBox1.Enabled = true;
                lblProgresso.Visible = false;

                lblProgresso.Text = String.Format("Processando registro {0} de {1}", 0, 0);
            }
        }

        private void btnSyncTabelaPreco_Click(object sender, EventArgs e)
        {
            groupBox1.Enabled = false;
            lblProgresso.Visible = true;

            try
            {
                Object ret = syncTabelaPreco();

                if (ret != null)
                {
                    MessageBox.Show(ret.ToString());
                }
                else
                {
                    MessageBox.Show("Sincronização das TABELAS DE PREÇO executada com sucesso");
                }
            }
            catch (Exception ex)
            {
                MessageBox.Show(ex.Message);
            }
            finally
            {
                groupBox1.Enabled = true;
                lblProgresso.Visible = false;

                lblProgresso.Text = String.Format("Processando registro {0} de {1}", 0, 0);
            }
        }

        private void btnLock_Click(object sender, EventArgs e)
        {
            try
            {

            }
            catch (Exception ex)
            {
                
            }
        }

        public Object syncCondPgto()
        {
            Object ret = null;

            //
            //
            //
            //ManagerDAL::execute("DELETE FROM tbab");
            //frmMain.dataAccessLayerManager.executeScalar("DELETE FROM tbab", null);

            //define("OMIE_APP_KEY", CustomUtilities::getParameterValue("PARAM_0001"));
            //define("OMIE_APP_SECRET", CustomUtilities::getParameterValue("PARAM_0002"));

            int pagina = 1;
            int registro = 1;

            //$parcelasSoapClient = new ParcelasSoapClient();

            parcelaListarRequest parcelaListarRequest = new parcelaListarRequest();
            parcelaListarRequest.pagina = pagina.ToString();

            parcelaListarResponse parcelaListarResponse = frmMain.parcelasSoapClient.ListarParcelas(parcelaListarRequest);

            int paginas = NumberUtilities.parseInt(parcelaListarResponse.total_de_paginas);
            int registros = NumberUtilities.parseInt(parcelaListarResponse.total_de_registros);

            do
            {
                cadastros[] cadastros = parcelaListarResponse.cadastros;

                foreach (cadastros cadastro in cadastros)
                {
                    lblProgresso.Text = String.Format("Processando registro {0} de {1}", registro, registros);

                    Application.DoEvents();

                    DataTable dataTable = frmMain.dataAccessLayerManager.executeReader("SELECT COUNT(*) FROM tbab WHERE AB_FILIAL=@AB_FILIAL AND AB_COD_CON_PAG=@AB_COD_CON_PAG", new MySqlParameter[]{
                        new MySqlParameter("AB_FILIAL", 12),
                        new MySqlParameter("AB_COD_CON_PAG", cadastro.nCodigo),
                    });

                    if (NumberUtilities.parseInt(dataTable.Rows[0][0]) > 0)
                    {
                        ret = frmMain.dataAccessLayerManager.executeNonQuery("UPDATE tbab SET AB_DES_CON_PAG=@AB_DES_CON_PAG WHERE AB_FILIAL=@AB_FILIAL AND AB_COD_CON_PAG=@AB_COD_CON_PAG", new MySqlParameter[]{
                            new MySqlParameter("AB_FILIAL", 12),
                            new MySqlParameter("AB_COD_CON_PAG", cadastro.nCodigo),
                            new MySqlParameter("AB_DES_CON_PAG", cadastro.cDescricao),
                        });
                    }
                    else
                    {
                        ret = frmMain.dataAccessLayerManager.executeNonQuery("INSERT INTO tbab(AB_ID, AB_FILIAL, AB_COD_CON_PAG, AB_DES_CON_PAG, AB_FLO_1) VALUES(@AB_ID, @AB_FILIAL, @AB_COD_CON_PAG, @AB_DES_CON_PAG, @AB_FLO_1)", new MySqlParameter[]{
                            new MySqlParameter("AB_ID", Guid.NewGuid().ToString()),
                            new MySqlParameter("AB_FILIAL", 12),
                            new MySqlParameter("AB_COD_CON_PAG", cadastro.nCodigo),
                            new MySqlParameter("AB_DES_CON_PAG", cadastro.cDescricao),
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

                parcelaListarResponse = frmMain.parcelasSoapClient.ListarParcelas(parcelaListarRequest);

            } while (true);

            return ret;
        }

        public Object syncFormaPgto()
        {
            Object ret = null;

            //
            //
            //
            //ManagerDAL::execute("DELETE FROM tbab");
            //frmMain.dataAccessLayerManager.executeScalar("DELETE FROM fiaf", null);

            //define("OMIE_APP_KEY", CustomUtilities::getParameterValue("PARAM_0001"));
            //define("OMIE_APP_SECRET", CustomUtilities::getParameterValue("PARAM_0002"));

            int pagina = 1;
            int registro = 1;

            //$parcelasSoapClient = new ParcelasSoapClient();

            fin_conta_corrente_listar_request fin_conta_corrente_listar_request = new fin_conta_corrente_listar_request();
            fin_conta_corrente_listar_request.pagina = pagina.ToString();

            fin_conta_corrente_listar_response fin_conta_corrente_listar_response = frmMain.contaCorrenteCadastroSoapClient.ListarContasCorrentes(fin_conta_corrente_listar_request);

            int paginas = NumberUtilities.parseInt(fin_conta_corrente_listar_response.total_de_paginas);
            int registros = NumberUtilities.parseInt(fin_conta_corrente_listar_response.total_de_registros);

            do
            {
                ListarContasCorrentes[] cadastros = fin_conta_corrente_listar_response.ListarContasCorrentes;

                foreach (ListarContasCorrentes cadastro in cadastros)
                {
                    lblProgresso.Text = String.Format("Processando registro {0} de {1}", registro, registros);

                    Application.DoEvents();

                    DataTable dataTable = frmMain.dataAccessLayerManager.executeReader("SELECT COUNT(*) FROM fiaf WHERE FIAF_FILIAL=@FIAF_FILIAL AND FIAF_CODIGO=@FIAF_CODIGO", new MySqlParameter[]{
                            new MySqlParameter("FIAF_FILIAL", 12),
                            new MySqlParameter("FIAF_CODIGO", cadastro.nCodCC),
                        });

                    if (NumberUtilities.parseInt(dataTable.Rows[0][0]) > 0)
                    {
                        ret = frmMain.dataAccessLayerManager.executeNonQuery("UPDATE fiaf SET FIAF_DESCRICAO=@FIAF_DESCRICAO WHERE FIAF_FILIAL=@FIAF_FILIAL AND FIAF_CODIGO=@FIAF_CODIGO", new MySqlParameter[]{
                                new MySqlParameter("FIAF_FILIAL", 12),
                                new MySqlParameter("FIAF_CODIGO", cadastro.nCodCC),
                                new MySqlParameter("FIAF_DESCRICAO", cadastro.descricao),
                                //new MySqlParameter("FIAF_INATIVO", 1),
                            });
                    }
                    else
                    {
                        ret = frmMain.dataAccessLayerManager.executeNonQuery("INSERT INTO fiaf(FIAF_FILIAL, FIAF_CODIGO, FIAF_DESCRICAO, FIAF_INATIVO) VALUES(@FIAF_FILIAL, @FIAF_CODIGO, @FIAF_DESCRICAO, @FIAF_INATIVO)", new MySqlParameter[]{
                                new MySqlParameter("FIAF_FILIAL", 12),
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

                fin_conta_corrente_listar_response = frmMain.contaCorrenteCadastroSoapClient.ListarContasCorrentes(fin_conta_corrente_listar_request);

            } while (true);

            return ret;
        }

        public Object syncVendedor()
        {
            Object ret = null;

            //
            //
            //
            //ManagerDAL::execute("DELETE FROM tbab");
            //frmMain.dataAccessLayerManager.executeScalar("DELETE FROM fiaf", null);

            //define("OMIE_APP_KEY", CustomUtilities::getParameterValue("PARAM_0001"));
            //define("OMIE_APP_SECRET", CustomUtilities::getParameterValue("PARAM_0002"));

            int pagina = 1;
            int registro = 1;
            //$parcelasSoapClient = new ParcelasSoapClient();

            vendListarRequest vendListarRequest = new vendListarRequest();
            vendListarRequest.pagina = pagina.ToString();

            vendListarResponse vendListarResponse = frmMain.vendedoresCadastroSoapClient.ListarVendedores(vendListarRequest);

            int paginas = NumberUtilities.parseInt(vendListarResponse.total_de_paginas);
            int registros = NumberUtilities.parseInt(vendListarResponse.total_de_registros);

            do
            {
                cadastro[] cadastros = vendListarResponse.cadastro;

                foreach (cadastro cadastro in cadastros)
                {
                    lblProgresso.Text = String.Format("Processando registro {0} de {1}", registro, registros);

                    Application.DoEvents();

                    String sql = "SELECT COUNT(*) ";
                    sql += "FROM tban ";
                    sql += "WHERE AN_FILIAL=@AN_FILIAL AND AN_CODIGO=@AN_CODIGO";

                    DataTable dataTable = frmMain.dataAccessLayerManager.executeReader(sql, new MySqlParameter[]{
                            new MySqlParameter("AN_FILIAL", 12),
                            new MySqlParameter("AN_CODIGO", cadastro.codigo),
                        });

                    if (NumberUtilities.parseInt(dataTable.Rows[0][0]) > 0)
                    {
                        sql = "UPDATE tban SET ";
                        sql += "AN_TIPO_CAD=@AN_TIPO_CAD, ";
                        sql += "AN_NOME=@AN_NOME, ";
                        sql += "AN_EMAIL=@AN_EMAIL";
                        sql += " WHERE AN_FILIAL=@AN_FILIAL AND AN_CODIGO=@AN_CODIGO";

                        ret = frmMain.dataAccessLayerManager.executeNonQuery(sql, new MySqlParameter[]{
                                new MySqlParameter("AN_FILIAL", 12),
                                new MySqlParameter("AN_CODIGO", cadastro.codigo),
                                new MySqlParameter("AN_TIPO_CAD", "VE"),
                                new MySqlParameter("AN_NOME", cadastro.nome),
                                //new MySqlParameter("AN_EMAIL", cadastro.email),
                                new MySqlParameter("AN_EMAIL", cadastro.email.Replace(',',';')),
                            });
                    }
                    else
                    {
                        sql = "INSERT INTO tban(";
                        sql += "AN_FILIAL, ";
                        sql += "AN_CODIGO, ";
                        sql += "AN_TIPO_CAD, ";
                        sql += "AN_NOME, ";
                        sql += "AN_EMAIL";
                        sql += ") VALUES(";
                        sql += "@AN_FILIAL, ";
                        sql += "@AN_CODIGO, ";
                        sql += "@AN_TIPO_CAD, ";
                        sql += "@AN_NOME, ";
                        sql += "@AN_EMAIL";
                        sql += ")";

                        ret = frmMain.dataAccessLayerManager.executeNonQuery(sql, new MySqlParameter[]{
                                new MySqlParameter("AN_FILIAL", 12),
                                new MySqlParameter("AN_CODIGO", cadastro.codigo),
                                new MySqlParameter("AN_TIPO_CAD", "VE"),
                                new MySqlParameter("AN_NOME", cadastro.nome),
                                //new MySqlParameter("AN_EMAIL", cadastro.email),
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

                vendListarResponse = frmMain.vendedoresCadastroSoapClient.ListarVendedores(vendListarRequest);

            } while (true);

            return ret;
        }

        public Object syncTransportadora()
        {
            Object ret = null;

            //
            //
            //
            //ManagerDAL::execute("DELETE FROM tbab");
            //frmMain.dataAccessLayerManager.executeScalar("DELETE FROM fiaf", null);

            //define("OMIE_APP_KEY", CustomUtilities::getParameterValue("PARAM_0001"));
            //define("OMIE_APP_SECRET", CustomUtilities::getParameterValue("PARAM_0002"));

            int pagina = 1;
            int registro = 1;

            //$parcelasSoapClient = new ParcelasSoapClient();

            clientes_list_request clientes_list_request = new clientes_list_request();
            clientes_list_request.pagina = pagina.ToString();

            clientes_listfull_response clientes_listfull_response = frmMain.clientesCadastroSoapClient.ListarClientes(clientes_list_request);

            int paginas = NumberUtilities.parseInt(clientes_listfull_response.total_de_paginas);
            int registros = NumberUtilities.parseInt(clientes_listfull_response.total_de_registros);

            do
            {
                clientes_cadastro[] cadastros = clientes_listfull_response.clientes_cadastro;

                foreach (clientes_cadastro cadastro in cadastros)
                {
                    lblProgresso.Text = String.Format("Processando registro {0} de {1}", registro, registros);

                    Application.DoEvents();

                    //if (!cadastro.inativo.Equals("S"))
                    //{
                        String tag = null;

                        tags[] tags = cadastro.tags;
                        foreach (tags t in tags)
                        {
                            if (t.tag.Trim().Equals("Transportadora"))
                            {
                                tag = "TR";
                                break;
                            }
                        }

                        if (tag != null)
                        {
                            String sql = "SELECT ";
                            sql += "COUNT(*) ";
                            sql += "FROM tban ";
                            sql += "WHERE AN_FILIAL=@AN_FILIAL AND AN_CODIGO=@AN_CODIGO";

                            DataTable dataTable = frmMain.dataAccessLayerManager.executeReader(sql, new MySqlParameter[]{
                                    new MySqlParameter("AN_FILIAL", 12),
                                    new MySqlParameter("AN_CODIGO", cadastro.codigo_cliente_omie),
                                });

                            if (NumberUtilities.parseInt(dataTable.Rows[0][0]) > 0)
                            {
                                sql = "UPDATE tban SET ";
                                sql += "AN_TIPO_CAD=@AN_TIPO_CAD, ";
                                sql += "AN_NOME=@AN_NOME, ";
                                sql += "AN_NOME_FANTASIA=@AN_NOME_FANTASIA, ";
                                sql += "AN_CNPJ_CPF=@AN_CNPJ_CPF, ";
                                sql += "AN_IE_RG=@AN_IE_RG, ";
                                sql += "AN_CEP_NUMERO=@AN_CEP_NUMERO, ";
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
                                sql += "AN_INATIVO=@AN_INATIVO ";
                                sql += "WHERE AN_FILIAL=@AN_FILIAL AND AN_CODIGO=@AN_CODIGO";

                                ret = frmMain.dataAccessLayerManager.executeNonQuery(sql, new MySqlParameter[]{
                                        new MySqlParameter("AN_FILIAL", 12),
                                        new MySqlParameter("AN_CODIGO", cadastro.codigo_cliente_omie),
                                        new MySqlParameter("AN_TIPO_CAD", "TR"),
                                        new MySqlParameter("AN_NOME", cadastro.razao_social),
                                        new MySqlParameter("AN_NOME_FANTASIA", cadastro.nome_fantasia),
                                        new MySqlParameter("AN_CNPJ_CPF", cadastro.cnpj_cpf),
                                        new MySqlParameter("AN_IE_RG", cadastro.inscricao_estadual),
                                        new MySqlParameter("AN_CEP_NUMERO", cadastro.cep),
                                        new MySqlParameter("AN_ENDERECO", cadastro.endereco),
                                        new MySqlParameter("AN_NUMERO", cadastro.endereco_numero),
                                        new MySqlParameter("AN_COMPLEMENTO", cadastro.complemento),
                                        new MySqlParameter("AN_BAIRRO", cadastro.bairro),
                                        new MySqlParameter("AN_COD_CIDADE", cadastro.cidade_ibge),
                                        new MySqlParameter("AN_CIDADE", StringUtilities.subString(cadastro.cidade, 0, cadastro.cidade.IndexOf("(")).Trim()),
                                        new MySqlParameter("AN_COD_UF", cadastro.estado),
                                        new MySqlParameter("AN_COD_PAIS", null),
                                        //new MySqlParameter("AN_EMAIL", cadastro.email),
                                        new MySqlParameter("AN_EMAIL", cadastro.email.Replace(',',';')),
                                        new MySqlParameter("AN_FONE1", cadastro.telefone1_ddd + cadastro.telefone1_numero),
                                        new MySqlParameter("AN_FONE2", cadastro.telefone2_ddd + cadastro.telefone2_numero),
                                        new MySqlParameter("AN_CEL", null),
                                        new MySqlParameter("AN_FAX", cadastro.fax_ddd + cadastro.fax_numero),
                                        new MySqlParameter("AN_TABELA_PRECO", null),
                                        new MySqlParameter("AN_CONTATO", cadastro.contato),
                                        new MySqlParameter("AN_COD_VENDEDOR", null),
                                        new MySqlParameter("AN_COD_TRANSPORTADORA", null),
                                        new MySqlParameter("AN_INATIVO", cadastro.inativo.Equals("S") ? true : false)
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

                                ret = frmMain.dataAccessLayerManager.executeNonQuery(sql, new MySqlParameter[]{
                                        new MySqlParameter("AN_FILIAL", 12),
                                        new MySqlParameter("AN_CODIGO", cadastro.codigo_cliente_omie),
                                        new MySqlParameter("AN_TIPO_CAD", "TR"),
                                        new MySqlParameter("AN_NOME", cadastro.razao_social),
                                        new MySqlParameter("AN_NOME_FANTASIA", cadastro.nome_fantasia),
                                        new MySqlParameter("AN_CNPJ_CPF", cadastro.cnpj_cpf),
                                        new MySqlParameter("AN_IE_RG", cadastro.inscricao_estadual),
                                        new MySqlParameter("AN_CEP_NUMERO", cadastro.cep),
                                        new MySqlParameter("AN_ENDERECO", cadastro.endereco),
                                        new MySqlParameter("AN_NUMERO", cadastro.endereco_numero),
                                        new MySqlParameter("AN_COMPLEMENTO", cadastro.complemento),
                                        new MySqlParameter("AN_BAIRRO", cadastro.bairro),
                                        new MySqlParameter("AN_COD_CIDADE", cadastro.cidade_ibge),
                                        new MySqlParameter("AN_CIDADE", StringUtilities.subString(cadastro.cidade, 0, cadastro.cidade.IndexOf("(")).Trim()),
                                        new MySqlParameter("AN_COD_UF", cadastro.estado),
                                        new MySqlParameter("AN_COD_PAIS", null),
                                        //new MySqlParameter("AN_EMAIL", cadastro.email),
                                         new MySqlParameter("AN_EMAIL", cadastro.email.Replace(',',';')),
                                        new MySqlParameter("AN_FONE1", cadastro.telefone1_ddd + cadastro.telefone1_numero),
                                        new MySqlParameter("AN_FONE2", cadastro.telefone2_ddd + cadastro.telefone2_numero),
                                        new MySqlParameter("AN_CEL", null),
                                        new MySqlParameter("AN_FAX", cadastro.fax_ddd + cadastro.fax_numero),
                                        new MySqlParameter("AN_TABELA_PRECO", null),
                                        new MySqlParameter("AN_CONTATO", cadastro.contato),
                                        new MySqlParameter("AN_COD_VENDEDOR", null),
                                        new MySqlParameter("AN_COD_TRANSPORTADORA", null),
                                        new MySqlParameter("AN_INATIVO", cadastro.inativo.Equals("S") ? true : false)
                                    });
                            }

                            if (ret != null)
                            {
                                break;
                            }
                        }
                    //}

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

                clientes_list_request.pagina = pagina.ToString();

                clientes_listfull_response = frmMain.clientesCadastroSoapClient.ListarClientes(clientes_list_request);

            } while (true);

            return ret;
        }

        public Object syncCliente()
        {
            Object ret = null;

            //
            //
            //
            //ManagerDAL::execute("DELETE FROM tbab");
            //frmMain.dataAccessLayerManager.executeScalar("DELETE FROM fiaf", null);

            //define("OMIE_APP_KEY", CustomUtilities::getParameterValue("PARAM_0001"));
            //define("OMIE_APP_SECRET", CustomUtilities::getParameterValue("PARAM_0002"));

            String sql = null;
            DataTable dataTable = null;

            int pagina = 1;
            int registro = 1;

            //$parcelasSoapClient = new ParcelasSoapClient();

            clientes_list_request clientes_list_request = new clientes_list_request();
            clientes_list_request.pagina = pagina.ToString();

            clientes_listfull_response clientes_listfull_response = frmMain.clientesCadastroSoapClient.ListarClientes(clientes_list_request);

            int paginas = NumberUtilities.parseInt(clientes_listfull_response.total_de_paginas);
            int registros = NumberUtilities.parseInt(clientes_listfull_response.total_de_registros);

            do
            {
                clientes_cadastro[] cadastros = clientes_listfull_response.clientes_cadastro;

                foreach (clientes_cadastro cadastro in cadastros)
                {
                    lblProgresso.Text = String.Format("Processando registro {0} de {1}", registro, registros);

                    Application.DoEvents();

                    //if (!cadastro.inativo.Equals("S"))
                    //{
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

                                        dataTable = frmMain.dataAccessLayerManager.executeReader(sql, new MySqlParameter[]{
                                                new MySqlParameter("AN_FILIAL", 12),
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

                            sql = "SELECT ";
                            sql += "COUNT(*) ";
                            sql += "FROM tban ";
                            sql += "WHERE AN_FILIAL=@AN_FILIAL AND AN_CODIGO=@AN_CODIGO";

                            dataTable = frmMain.dataAccessLayerManager.executeReader(sql, new MySqlParameter[]{
                                    new MySqlParameter("AN_FILIAL", 12),
                                    new MySqlParameter("AN_CODIGO", cadastro.codigo_cliente_omie),
                                });

                            if (NumberUtilities.parseInt(dataTable.Rows[0][0]) > 0)
                            {
                                sql = "UPDATE tban SET ";
                                sql += "AN_TIPO_CAD=@AN_TIPO_CAD, ";
                                sql += "AN_NOME=@AN_NOME, ";
                                sql += "AN_NOME_FANTASIA=@AN_NOME_FANTASIA, ";
                                sql += "AN_CNPJ_CPF=@AN_CNPJ_CPF, ";
                                sql += "AN_IE_RG=@AN_IE_RG, ";
                                sql += "AN_CEP_NUMERO=@AN_CEP_NUMERO, ";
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
                                sql += "AN_INATIVO=@AN_INATIVO ";
                                sql += "WHERE AN_FILIAL=@AN_FILIAL AND AN_CODIGO=@AN_CODIGO";

                                parcelaListarRequest parcelaListarRequest = new parcelaListarRequest();
                                parcelaListarRequest.pagina = pagina.ToString();

                                ret = frmMain.dataAccessLayerManager.executeNonQuery(sql, new MySqlParameter[]{
                                        new MySqlParameter("AN_FILIAL", 12),
                                        new MySqlParameter("AN_CODIGO", cadastro.codigo_cliente_omie),
                                        //new MySqlParameter("AN_TIPO_CAD", "CL"),
                                        new MySqlParameter("AN_TIPO_CAD", tag),
                                        new MySqlParameter("AN_NOME", cadastro.razao_social),
                                        new MySqlParameter("AN_NOME_FANTASIA", cadastro.nome_fantasia),
                                        new MySqlParameter("AN_CNPJ_CPF", cadastro.cnpj_cpf),
                                        new MySqlParameter("AN_IE_RG", cadastro.inscricao_estadual),
                                        new MySqlParameter("AN_CEP_NUMERO", cadastro.cep),
                                        new MySqlParameter("AN_ENDERECO", cadastro.endereco),
                                        new MySqlParameter("AN_NUMERO", cadastro.endereco_numero),
                                        new MySqlParameter("AN_COMPLEMENTO", cadastro.complemento),
                                        new MySqlParameter("AN_BAIRRO", cadastro.bairro),
                                        new MySqlParameter("AN_COD_CIDADE", cadastro.cidade_ibge),
                                        new MySqlParameter("AN_CIDADE", StringUtilities.subString(cadastro.cidade, 0, cadastro.cidade.IndexOf("(")).Trim()),
                                        new MySqlParameter("AN_COD_UF", cadastro.estado),
                                        new MySqlParameter("AN_COD_PAIS", null),
                                        //new MySqlParameter("AN_EMAIL", cadastro.email), 
                                        new MySqlParameter("AN_EMAIL", email), 
                                        
                                        //new MySqlParameter("AN_EMAIL", cadastro.email.ToString().Replace(",",";")),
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

                                ret = frmMain.dataAccessLayerManager.executeNonQuery(sql, new MySqlParameter[]{
                                        new MySqlParameter("AN_FILIAL", 12),
                                        new MySqlParameter("AN_CODIGO", cadastro.codigo_cliente_omie),
                                        //new MySqlParameter("AN_TIPO_CAD", "CL"),
                                        new MySqlParameter("AN_TIPO_CAD", tag),
                                        new MySqlParameter("AN_NOME", cadastro.razao_social),
                                        new MySqlParameter("AN_NOME_FANTASIA", cadastro.nome_fantasia),
                                        new MySqlParameter("AN_CNPJ_CPF", cadastro.cnpj_cpf),
                                        new MySqlParameter("AN_IE_RG", cadastro.inscricao_estadual),
                                        new MySqlParameter("AN_CEP_NUMERO", cadastro.cep),
                                        new MySqlParameter("AN_ENDERECO", cadastro.endereco),
                                        new MySqlParameter("AN_NUMERO", cadastro.endereco_numero),
                                        new MySqlParameter("AN_COMPLEMENTO", cadastro.complemento),
                                        new MySqlParameter("AN_BAIRRO", cadastro.bairro),
                                        new MySqlParameter("AN_COD_CIDADE", cadastro.cidade_ibge),
                                        new MySqlParameter("AN_CIDADE", StringUtilities.subString(cadastro.cidade, 0, cadastro.cidade.IndexOf("(")).Trim()),
                                        new MySqlParameter("AN_COD_UF", cadastro.estado),
                                        new MySqlParameter("AN_COD_PAIS", null),

                                        //new MySqlParameter("AN_EMAIL", cadastro.email),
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

                clientes_listfull_response = frmMain.clientesCadastroSoapClient.ListarClientes(clientes_list_request);

            } while (true);

            return ret;
        }

        public Object syncTabelaPreco()
        {
            Object ret = null;

            String sql = null;
            DataTable dataTable = null;

            int pagina = 1;
            int registro = 1;

            tprListarRequest tprListarRequest = new tprListarRequest();
            tprListarRequest.nPagina = pagina.ToString();

            tprListarResponse tprListarResponse = frmMain.tabelaPrecosSoapClient.ListarTabelasPreco(tprListarRequest);

            int paginas = NumberUtilities.parseInt(tprListarResponse.nTotPaginas);
            int registros = NumberUtilities.parseInt(tprListarResponse.nTotRegistros);

            sql = "DELETE ";
            sql += "FROM venaf";

            ret = frmMain.dataAccessLayerManager.executeNonQuery(sql, null);

            sql = "DELETE ";
            sql += "FROM venag";

            ret = frmMain.dataAccessLayerManager.executeNonQuery(sql, null);

            do
            {
                listaTabelasPreco[] cadastros = tprListarResponse.listaTabelasPreco;

                foreach (listaTabelasPreco cadastro in cadastros)
                {
                    lblProgresso.Text = String.Format("Processando registro {0} de {1}", registro, registros);

                    Application.DoEvents();

                    if (cadastro.nCodTabPreco.Equals("1361571702"))
                    {
                        //Application.DoEvents();
                    }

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

                    ret = frmMain.dataAccessLayerManager.executeNonQuery(sql, new MySqlParameter[]{
                                new MySqlParameter("VENAF_ID", cadastro.nCodTabPreco),
                                new MySqlParameter("VENAF_FILIAL_ID", 12),
                                new MySqlParameter("VENAF_CODIGO", cadastro.cCodigo),
                                new MySqlParameter("VENAF_DESCRICAO", cadastro.cNome),
                                new MySqlParameter("VENAF_INATIVO", false),
                            });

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

                    tprItensListarResponse tprItensListarResponse = frmMain.tabelaPrecosSoapClient.ListarTabelaItens(tprItensListarRequest);

                    int paginasItem = NumberUtilities.parseInt(tprItensListarResponse.nTotPaginas);

                    do
                    {
                        itensTabela[] itensTabelas = tprItensListarResponse.listaTabelaPreco.itensTabela;

                        foreach (itensTabela itemTabela in itensTabelas)
                        {
                            Console.WriteLine(StringUtilities.toString(itemTabela.cDescricaoProduto));

                            //if (StringUtilities.toString(itemTabela.nCodProd).Equals("1360140380"))
                            if (StringUtilities.toString(itemTabela.cDescricaoProduto).StartsWith("SULFATO DE ALUM"))
                            {
                                //Application.DoEvents();
                            }

                            if (itemTabela.nCodProd != null && itemTabela.nValorTabela != 0)
                            {
                                //
                                //
                                //
                                sql = "INSERT INTO venag( ";
                                sql += "VENAG_ID, ";
                                sql += "VENAG_FILIAL_ID, ";
                                sql += "VENAG_TABELA_ID, ";
                                sql += "VENAG_PRODUTO_ID, ";
                                sql += "VENAG_PRECO ";
                                sql += ") values (";
                                sql += "@VENAG_ID, ";
                                sql += "@VENAG_FILIAL_ID, ";
                                sql += "@VENAG_TABELA_ID, ";
                                sql += "@VENAG_PRODUTO_ID, ";
                                sql += "@VENAG_PRECO ";
                                sql += ") ";

                                ret = frmMain.dataAccessLayerManager.executeNonQuery(sql, new MySqlParameter[]{
                                            new MySqlParameter("VENAG_ID", Guid.NewGuid().ToString()),
                                            new MySqlParameter("VENAG_FILIAL_ID", 12),
                                            new MySqlParameter("VENAG_TABELA_ID", cadastro.nCodTabPreco),
                                            new MySqlParameter("VENAG_PRODUTO_ID", itemTabela.nCodProd),
                                            new MySqlParameter("VENAG_PRECO", itemTabela.nValorTabela),
                                        });

                                if (ret != null)
                                {
                                    break;
                                }
                            }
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

                        tprItensListarResponse = frmMain.tabelaPrecosSoapClient.ListarTabelaItens(tprItensListarRequest);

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

                tprListarResponse = frmMain.tabelaPrecosSoapClient.ListarTabelasPreco(tprListarRequest);

            } while (true);

            return ret;
        }

        public Object syncProduto()
        {
            Object ret = null;

            String sql = null;
            DataTable dataTable = null;

            int pagina = 1;
            int registro = 1;

            produto_servico_list_request produto_servico_list_request = new produto_servico_list_request();
            produto_servico_list_request.pagina = pagina.ToString();
            produto_servico_list_request.apenas_importado_api = "N";
            produto_servico_list_request.filtrar_apenas_omiepdv = "N";
            produto_servico_list_request.registros_por_pagina = "50";

            produto_servico_listfull_response produto_servico_listfull_response = frmMain.produtosCadastroSoapClient.ListarProdutos(produto_servico_list_request);

            int paginas = NumberUtilities.parseInt(produto_servico_listfull_response.total_de_paginas);
            int registros = NumberUtilities.parseInt(produto_servico_listfull_response.total_de_registros);

            //sql = "DELETE ";
            //sql += "FROM esao";

            ret = frmMain.dataAccessLayerManager.executeNonQuery(sql, null);

            do
            {
                produto_servico_cadastro[] cadastros = produto_servico_listfull_response.produto_servico_cadastro;

                foreach (produto_servico_cadastro cadastro in cadastros)
                {
                    //if (cadastro.codigo.Equals("MP027"))
                    //{
                    //    Application.DoEvents();
                    //}
                    //else
                    //{
                    //    continue;
                    //}

                    lblProgresso.Text = String.Format("Processando registro {0} de {1}", registro, registros);

                    Application.DoEvents();

                    //
                    //
                    //
                    if (cadastro.descricao_familia != "LIMPEZA PESADA" &&
                            cadastro.descricao_familia != "LIQUIDOS" &&
                            cadastro.descricao_familia != "PO QUIMICOS" &&
                            cadastro.descricao_familia != "REAGENTES" &&
                            cadastro.descricao_familia != "CLOROS" &&
                            cadastro.descricao_familia != "ACESSORIOS")
                    {
                        registro++;

                        continue;
                    }

                    sql = "SELECT COUNT(*) ";
                    sql += "FROM venag WHERE VENAG_FILIAL_ID=@VENAG_FILIAL_ID AND VENAG_PRODUTO_ID=@VENAG_PRODUTO_ID";

                    dataTable = frmMain.dataAccessLayerManager.executeReader(sql, new MySqlParameter[]{
                                    new MySqlParameter("VENAG_FILIAL_ID", 12),
                                    new MySqlParameter("VENAG_PRODUTO_ID", cadastro.codigo_produto),
                                });

                    if (NumberUtilities.parseInt(dataTable.Rows[0][0]) == 0)
                    {
                        registro++;

                        continue;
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

                    dataTable = frmMain.dataAccessLayerManager.executeReader(sql, new MySqlParameter[]{
                            new MySqlParameter("ESAO_FILIAL", 12),
                            new MySqlParameter("ESAO_COD_PRO", cadastro.codigo_produto),
                        });

                    if (NumberUtilities.parseInt(dataTable.Rows[0][0]) > 0)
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
                        sql += "ESAO_FAMILIA=@ESAO_FAMILIA, ";
                        sql += "ESAO_COD_BARRA=@ESAO_COD_BARRA, ";
                        sql += "ESAO_PESO_LIQUIDO=@ESAO_PESO_LIQUIDO, ";
                        sql += "ESAO_PESO_BRUTO=@ESAO_PESO_BRUTO ";
                        sql += "WHERE ESAO_FILIAL=@ESAO_FILIAL AND ESAO_COD_PRO=@ESAO_COD_PRO";

                        ret = frmMain.dataAccessLayerManager.executeNonQuery(sql, new MySqlParameter[]{
                                new MySqlParameter("ESAO_TIPO_CAD_PROD", "P"),
                                new MySqlParameter("ESAO_REV_PROD", "0"),
                                new MySqlParameter("ESAO_TIP_PRO", "AC"),
                                new MySqlParameter("ESAO_NUM_PROD", cadastro.codigo),
                                new MySqlParameter("ESAO_DESCRICAO", cadastro.descricao),
                                new MySqlParameter("ESAO_DET_PRO", cadastro.descr_detalhada),
                                new MySqlParameter("ESAO_CUSTO_LIQ", cadastro.valor_unitario),
                                new MySqlParameter("ESAO_IMAGEM_URL", image),
                                new MySqlParameter("ESAO_NCM_PROD", cadastro.ncm),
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
                        sql += "@ESAO_FAMILIA, ";
                        sql += "@ESAO_COD_BARRA, ";
                        sql += "@ESAO_PESO_LIQUIDO, ";
                        sql += "@ESAO_PESO_BRUTO ";
                        sql += ") ";

                        ret = frmMain.dataAccessLayerManager.executeNonQuery(sql, new MySqlParameter[]{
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

                produto_servico_listfull_response = frmMain.produtosCadastroSoapClient.ListarProdutos(produto_servico_list_request);

            } while (true);

            return ret;
        }
    }
}
