 public void Sync1(string name = "")
        {
            Object ret = null;

            if (ThreadIsRunning1)
            {
                return;
            }

            ThreadIsRunning1 = true;

            LogApp($"Sync1 {name} iniciado");

            try
            {

                //
                //Deleto eventos antigos que já foram processados
                //
                if (DateTime.Now.Hour == NumberUtilities.parseInt(Parameters["PARAM_0009"]))
                {
                    DateTime dataAtual = DateTime.Now.AddDays(-15);

                    string dataDelete = dataAtual.ToString("yyyy-MM-dd HH:mm:ss");


                    string sql = "DELETE ";
                    sql += "FROM usuan ";
                    sql += "WHERE USUAN_FILIAL=@USUAN_FILIAL AND USUAN_STATUS=@USUAN_STATUS AND USUAN_DATA <= '" + dataAtual.ToString("yyyy-MM-dd HH:mm:ss") + "'";

                    DataTable dataTable = DataAccessManager.ExecuteDataTable(sql, new MySqlParameter[]{
                            new MySqlParameter("USUAN_FILIAL", Store),
                            new MySqlParameter("USUAN_STATUS", "20")
                        });
                }

                MoskitClient client = new MoskitClient();
                client.Token = Parameters["PARAM_0001"];

                ContactService contactService = new ContactService(client);

                IEnumerable<EventoBO> eventoBOList = BusinessObjectManager.GetListByFilter<EventoBO>("USUAN_FILIAL=0 AND USUAN_TIPO=0 AND USUAN_STATUS='00' limit 0,100");

                foreach (EventoBO eventoBO in eventoBOList)
                {
                    String raw = eventoBO.USUAN_EVENTO;

                    string status = "30";
                    string motivo = "Processo não executado";
                    string eventoRetorno = null;

                    JObject deal = JObject.Parse(raw);
                    int idNegocio = NumberUtilities.parseInt(deal["data"]["id"]);

                    try
                    {
                        deal = (JObject)SendCommand("https://api.moskitcrm.com/v2/deals/" + idNegocio, "GET", null, Parameters["PARAM_0001"]);
                        int idResponsavelLead = NumberUtilities.parseInt(deal["responsible"]["id"]);

                        int idContato = 0;

                        //
                        //Atualizo o responsável do contato
                        //
                        if (deal["contacts"] != null)
                        {
                            List<Object> contactsList = new List<Object>(deal["contacts"]);

                            if (contactsList.Count > 0)
                            {
                                foreach (JObject contactsL in contactsList)
                                {
                                    idContato = NumberUtilities.parseInt(contactsL["id"]);

                                    Contact contact = (Contact)contactService.Get(idContato);

                                    if (contact != null)
                                    {
                                        long idResponsavelContato = contact.Responsible.Id;

                                        if (idResponsavelLead != idResponsavelContato)
                                        {
                                            List<Object> customFields = new List<Object>(contact.EntityCustomFields);

                                            JObject paraDeletar = null;

                                            foreach (JObject customField in customFields)
                                            {
                                                JObject cf = (JObject)customField;

                                                String customFieldDeletar = "CF_VrKMbOSbi9lA3mZY";

                                                String customFieldId = StringUtilities.ToString(cf["id"]);

                                                if (customFieldId.Equals(customFieldDeletar))
                                                {
                                                    paraDeletar = customField;

                                                }
                                            }

                                            if (paraDeletar != null)
                                            {
                                                customFields.Remove(paraDeletar);
                                            }

                                            contact.EntityCustomFields = customFields.ToArray();

                                            Identity identity = new Identity();
                                            identity.Id = idResponsavelLead;

                                            contact.Responsible = identity;

                                            try
                                            {
                                                ServiceReturn serviceReturn = contactService.Put(contact);

                                                status = "20";
                                                motivo = "Integrado com sucesso";
                                                eventoRetorno = serviceReturn.Message;

                                                //if (serviceReturn.Status == 500)
                                                //{
                                                //    LogApp("Contato não atualizado" + idContato);
                                                //    ret = serviceReturn.Message;
                                                //    motivo = ret.ToString();
                                                //}

                                            }
                                            catch (Exception ex)
                                            {
                                                status = "00";
                                                motivo = "Não foi integrado";

                                                eventoRetorno = ex.ToString();
                                                LogApp(ex);
                                            }
                                        }
                                    }
                                }
                            }
                        }

                        //
                        //Atualizo o responsável da projeto em aberto
                        //

                        //if (deal["projects"] != null)
                        //{
                        //    List<Object> projectsList = new List<Object>(deal["projects"]);

                        //    if (projectsList.Count > 0)
                        //    {
                        //        foreach (JObject projectList in projectsList)
                        //        {
                        //            long projectId = NumberUtilities.parseLong(projectList["id"]);

                        //            JObject project = (JObject)SendCommand($"https://api.moskitcrm.com/v2/projects/{projectId}", "GET", null, Parameters["PARAM_0001"]);

                        //            Boolean statusProjetos = BooleanUtilities.parse(project["archived"]);

                        //            long idResponsavelProjeto = NumberUtilities.parseLong(project["responsible"]["id"]);

                        //            if (!statusProjetos)
                        //            {

                        //                if (idResponsavelLead != idResponsavelProjeto)
                        //                {
                        //                    project["responsible"]["id"] = idResponsavelLead;

                        //                    project = (JObject)SendCommand($"https://api.moskitcrm.com/v2/projects/{projectId}", "PUT", project, Parameters["PARAM_0001"]);
                        //                }

                        //            }

                        //        }
                        //    }
                        //}


                        //
                        //Atualizo o responsável do atividade em aberto
                        //

                        if (deal["activities"] != null)
                        {
                            List<Object> activitiesList = new List<Object>(deal["activities"]);

                            if (activitiesList.Count > 0)
                            {
                                foreach (JObject activityList in activitiesList)
                                {
                                    long activityId = NumberUtilities.parseLong(activityList["id"]);

                                    JObject activity = (JObject)SendCommand($"https://api.moskitcrm.com/v2/activities/{activityId}", "GET", null, Parameters["PARAM_0001"]);

                                    //Boolean statusActivity = activity["doneDate"] ==null ? false : true);

                                    long idResponsavelProjeto = NumberUtilities.parseLong(activity["responsible"]["id"]);

                                    if (activity["doneDate"] == null)
                                    {

                                        if (idResponsavelLead != idResponsavelProjeto)
                                        {
                                            activity["responsible"]["id"] = idResponsavelLead;

                                            if (activity["dueDate"] != null)
                                            {
                                                DateTime? dueDate = DateUtilities.parse(activity["dueDate"], "dd/MM/yyyy HH:mm:ss");

                                                activity["dueDate"] = dueDate.Value.ToString("yyyy-MM-ddTHH:mm:ss") + ".000" + DateUtilities.getUTC();

                                            }

                                            activity = (JObject)SendCommand($"https://api.moskitcrm.com/v2/activities/{activityId}", "PUT", activity, Parameters["PARAM_0001"]);
                                        }

                                    }

                                }
                            }
                        }

                    }
                    catch (Exception ex)
                    {
                        //status = "30";
                        //moti
                        eventoRetorno = StringUtilities.ToString(ex);

                        LogApp(ex);
                    }

                    int idDeal = NumberUtilities.parseInt(deal["id"]);

                    ret = BusinessObjectManager.UpdateFields(eventoBO, new string[] { "USUAN_STATUS", "USUAN_STATUS_MOTIVO" }, new object[] { status, motivo });

                    if (ret != null)
                    {
                        throw new Exception(ret.ToString());
                    }

                    Thread.Sleep(1000);
                }
            }
            catch (Exception ex)
            {
                LogApp(ex);
            }

            LogApp($"Sync1 {name} finalizado");

            ThreadIsRunning1 = false;
        }

        public void Sync2(string name = "")
        {
            Object ret = null;

            if (ThreadIsRunning2)
            {
                return;
            }

            ThreadIsRunning2 = true;

            LogApp($"Sync2 {name} iniciado");

            try
            {
                MoskitClient client = new MoskitClient();
                client.Token = Parameters["PARAM_0001"];

                ProjectService projectService = new ProjectService(client);

                //
                // Criar Projeto
                //
                //DataTable dataTable = new EventoBO().GetList(0, "00", 1);
                IEnumerable<EventoBO> eventoBOList = BusinessObjectManager.GetListByFilter<EventoBO>("USUAN_FILIAL=0 AND USUAN_TIPO=1 AND USUAN_STATUS='00'");

                //foreach (DataRow row in dataTable.Rows)
                foreach (EventoBO eventoBO in eventoBOList)
                {
                    string status = "10";
                    string motivo = "Processo não executado";

                    //String id = StringUtilities.ToString(row["USUAN_ID"]);
                    //String raw = StringUtilities.ToString(row["USUAN_RAW"]);
                    String raw = eventoBO.USUAN_EVENTO;

                    var deal = JObject.Parse(raw);

                    long idDeal = NumberUtilities.parseInt(deal["data"]["id"]);

                    try
                    {
                        deal = (JObject)SendCommand("https://api.moskitcrm.com/v2/deals/" + idDeal, "GET", null, Parameters["PARAM_0001"]);

                        int idResponsavelLead = NumberUtilities.parseInt(deal["responsible"]["id"]);

                        //long idResponsavel = NumberUtilities.parseInt(deal["data"]["responsible"]["id"]);                    

                        //String nomeNegocio = StringUtilities.ToString(deal["data"]["name"]);

                        //var projetos = JArray.Parse(deal["data"]["projects"].ToString());

                        long idResponsavel = NumberUtilities.parseInt(deal["responsible"]["id"]);

                        String nomeNegocio = StringUtilities.ToString(deal["name"]);

                        ServiceReturn serviceReturn = new ServiceReturn();

                        //if (projetos.Count == 0) if (deal["data"]["projects"] == null)
                        if (deal["projects"] == null)
                        {
                            //JObject project = new JObject(
                            //    new JProperty("entity", "Project"),
                            //    new JProperty("name", nomeNegocio),
                            //    new JProperty("archived", false),
                            //    //new JProperty("dateCreated", (DateTime.Now.ToUniversalTime() - new DateTime(1970, 1, 1, 0, 0, 0, DateTimeKind.Utc)).TotalMilliseconds.ToString("f0")),
                            //    new JProperty("deals", new JArray(
                            //        new JObject(
                            //            new JProperty("entity", "Deal"),
                            //            new JProperty("id", idDeal)
                            //        ))
                            //    ),
                            //    new JProperty("responsible", new JObject(
                            //        new JProperty("id", idResponsavel)
                            //    )),
                            //    new JProperty("createdBy", new JObject(
                            //        new JProperty("id", idResponsavel)
                            //    )),

                            //    new JProperty("step", new JObject(
                            //        new JProperty("id", 38709)
                            //    ))
                            //);
                            Project project = new Project();
                            project.Name = nomeNegocio;
                            project.Deals = new Identity[] { new Identity(idDeal) };
                            project.DateCreated = DateTime.Now;
                            project.Responsible = new Identity(idResponsavel);
                            project.CreatedBy = new Identity(idResponsavel);
                            project.Step = new Identity(38709);

                            //if (deal["data"]["contacts"] != null)
                            if (deal["contacts"] != null)
                            {
                                //var contatos = JArray.Parse(deal["data"]["contacts"].ToString());
                                var contatos = JArray.Parse(deal["contacts"].ToString());

                                int idContato = NumberUtilities.parseInt(contatos[0]["id"]);

                                //project.Add(
                                //    new JProperty("contacts", new JArray(
                                //        new JObject(
                                //            new JProperty("entity", "Contact"),
                                //            new JProperty("id", idContato)
                                //        ))
                                //    )
                                //);
                                project.Contacts = new Identity[] { new Identity(idContato) };
                            }

                            //project = (JObject)SendCommand("https://api.moskitcrm.com/v2/projects/", "POST", project, moskitApiKey);
                            serviceReturn = projectService.Post(project);

                            //
                            //
                            //
                            status = "10";
                            motivo = "Integrado com sucesso";

                            if (serviceReturn.Status == 500)
                            {
                                status = "00";
                                motivo = serviceReturn.Message.ToString();
                            }
                        }

                    }
                    catch (Exception ex)
                    {
                        motivo = ex.ToString();
                        LogApp(ex);
                    }

                    //ret = DataAccessManager.ExecuteNonQuery($"UPDATE usuan SET USUAN_STATUS='{status}', USUAN_MOTIVO='{motivo}' WHERE USUAN_ID='{id}'", null);
                    ret = BusinessObjectManager.UpdateFields(eventoBO, new string[] { "USUAN_STATUS", "USUAN_STATUS_MOTIVO" }, new object[] { status, motivo });

                    if (ret != null)
                    {
                        //break;
                        throw new Exception(ret.ToString());
                    }

                    Thread.Sleep(1000);
                }
            }
            catch (Exception ex)
            {
                LogApp(ex);
            }

            LogApp($"Sync2 {name} finalizado...");

            ThreadIsRunning2 = false;
        }

        public void Sync3(string name = "")
        {
            Object ret = null;

            if (ThreadIsRunning3)
            {
                return;
            }

            ThreadIsRunning3 = true;

            LogApp($"Sync3 {name} iniciado");

            try
            {
                MoskitClient client = new MoskitClient();
                client.Token = Parameters["PARAM_0001"];

                ContactService contactService = new ContactService(client);

                //
                //Listar negócios
                //

                int quantity = 50;
                int start = 0;
                int registro = 1;

                //if (ThreadIsRunning3)
                //{
                //    return;
                //}

                do
                {
                    //JArray deals = (JArray)SendCommand($"https://api.moskitcrm.com/v2/deals?start={start+registro}&quantity={quantity}", "GET", null, moskitApiKey);

                    var param = JArray.Parse("[{\"field\": \"status\",\"expression\": \"one_of\",\"values\": [\"OPEN\" ]}]");

                    JArray deals = (JArray)SendCommand($"https://api.moskitcrm.com/v2/deals/search?start={start + registro}&quantity={quantity}", "POST", param, Parameters["PARAM_0001"]);


                    if (deals.Count == 0)
                    {
                        registro = 1;
                    }

                    foreach (JObject deal in deals)
                    {
                        String id = StringUtilities.ToString(deal["id"]);

                        int idResponsavelLead = NumberUtilities.parseInt(deal["responsible"]["id"]);

                        //JArray contatos = null;

                        try
                        {
                            int idContato = 0;
                            //JArray contatos = JArray.Parse(deal["contacts"].ToString());

                            List<Object> contactsList = new List<Object>(deal["contacts"]);

                            if (contactsList.Count > 0)
                            {
                                foreach (JObject contactsL in contactsList)
                                {
                                    //JObject cf = (JObject)customField;

                                    idContato = NumberUtilities.parseInt(contactsL["id"]);

                                    //idContato = NumberUtilities.parseInt(contatos[0]["id"]);
                                    //Task.Delay(60000);

                                    Contact contact = (Contact)contactService.Get(idContato);

                                    List<Object> dealsList = new List<Object>(contact.Deals);

                                    if (dealsList.Count > 1)
                                    {
                                        //status = "30";
                                        //motivo = "Contato com mais de um negócio";
                                        break;
                                    }

                                    if (contact != null)
                                    {
                                        long idResponsavelContato = contact.Responsible.Id;

                                        if (idResponsavelLead != idResponsavelContato)
                                        {
                                            List<Object> customFields = new List<Object>(contact.EntityCustomFields);

                                            JObject paraDeletar = null;

                                            foreach (JObject customField in customFields)
                                            {
                                                JObject cf = (JObject)customField;

                                                String customFieldDeletar = "CF_VrKMbOSbi9lA3mZY";

                                                String customFieldId = StringUtilities.ToString(cf["id"]);

                                                if (customFieldId.Equals(customFieldDeletar))
                                                {
                                                    paraDeletar = customField;

                                                }
                                            }

                                            if (paraDeletar != null)
                                            {
                                                customFields.Remove(paraDeletar);
                                            }

                                            contact.EntityCustomFields = customFields.ToArray();

                                            Identity identity = new Identity();
                                            identity.Id = idResponsavelLead;

                                            contact.Responsible = identity;

                                            try
                                            {
                                                ServiceReturn serviceReturn = contactService.Put(contact);

                                                if (serviceReturn.Status == 500)
                                                {
                                                    LogApp("Contato não atualizado" + idContato);
                                                    ret = serviceReturn.Message;
                                                }
                                            }
                                            catch (Exception ex)
                                            {
                                                LogApp(ex);
                                            }

                                            if (ret != null)
                                            {
                                                break;
                                            }
                                        }

                                    }
                                    else
                                    {
                                        String motivo = "Contato nulo";
                                    }

                                }
                            }
                            else
                            {
                                String motivo = "Lista de Contato vazia";
                            }

                        }
                        catch (Exception ex)
                        {
                            LogApp(ex);
                        }

                        int idDeal = NumberUtilities.parseInt(deal["id"]);

                        registro++;
                    }

                } while (true);
            }
            catch (Exception ex)
            {
                LogApp(ex);
            }

            LogApp($"Sync3 {name} finalizado");

            ThreadIsRunning3 = false;
        }

        public void Sync5(string name = "")
        {
            object ret = null;

            if (ThreadIsRunning1)
            {
                return;
            }

            ThreadIsRunning1 = true;

            LogApp($"Sync1 {name} iniciado");

            try
            {
                IEnumerable<EventoBO> eventoBOList = BusinessObjectManager.GetListByFilter<EventoBO>($"USUAN_FILIAL={Store} AND USUAN_TIPO=0 AND USUAN_STATUS='00'");

                foreach (EventoBO eventoBO in eventoBOList)
                {
                    if (!IsRunning)
                    {
                        return;
                    }

                    JObject evento = JObject.Parse(StringUtilities.ToString(eventoBO.USUAN_EVENTO));

                    string status = "10";
                    string motivo = "Processado";

                    string eventReturn = "Sem contato";
                    string stageName = StringUtilities.ToString(evento["data"]["stage"]["name"]);
                    string responsavelId = StringUtilities.ToString(evento["data"]["responsible"]["id"]);

                    JArray contato = evento["data"]["contacts"] == null ? null : (JArray)evento["data"]["contacts"];

                    //foreach (JObject itemContato in contato)
                    //{
                    //    string idContato = StringUtilities.ToString(itemContato["id"]);

                    //}

                    if (contato.Count > 0)
                    {
                        long idContato = NumberUtilities.parseLong(contato[0]["id"]);

                        if (stageName.ToLower().Equals("boas vindas"))
                        {
                            //
                            //Busca contato
                            //
                            MoskitClient client = new MoskitClient();
                            client.Token = Parameters["MoskitApiKey"];

                            ContactService contactService = new ContactService(client);

                            Contact contact = (Contact)contactService.Get(idContato);

                            string telefone = contact.Phones == null ? "" : StringUtilities.ToString(contact.Phones[0].Number);
                            string email = contact.Emails == null ? "" : StringUtilities.ToString(contact.Emails[0].Address);

                            ContatoBO contatoBO = BusinessObjectManager.FindByFilter<ContatoBO>($"USUAO_FILIAL=0 AND USUAO_TELEFONE={telefone}");

                            bool found = contatoBO != null;

                            if (!found)
                            {
                                contatoBO = new ContatoBO();
                            }

                            contatoBO.USUAO_FILIAL = Store;
                            //contatoBO.USUAO_COD_LEAD = idDeal;
                            //contatoBO.USUAO_NOME_LEAD = nomeDeal;
                            //contatoBO.USUAO_ETAPA_LEAD = stageName;
                            //contatoBO.USUAO_FUNIL_LEAD = funilName;
                            contatoBO.USUAO_RESPONSAVEL_ID = responsavelId;
                            contatoBO.USUAO_CONTATO_ID = StringUtilities.ToString(contact.Id);
                            contatoBO.USUAO_CONTATO_NOME = StringUtilities.ToString(contact.Name);
                            contatoBO.USUAO_TELEFONE = telefone;
                            contatoBO.USUAO_EMAIL = email;
                            contatoBO.USUAO_DATA = DateTime.Now;
                            //contatoBO.USUAO_OUTROS = ""; //{ "Idade" : 10, "Sexo" : "M"}

                            if (!found)
                            {
                                ret = BusinessObjectManager.Insert(contatoBO);
                            }
                            else
                            {
                                ret = BusinessObjectManager.Update(contatoBO);
                            }

                            if (ret == null)
                            {
                                //
                                // Criar um evento
                                //
                                EventoBO newEventoBO = new EventoBO();
                                newEventoBO.USUAN_DATA = DateTime.Now;
                                newEventoBO.USUAN_TIPO = 1;
                                newEventoBO.USUAN_EVENTO = "{ \"codContato\" : \"" + contatoBO.USUAO_ID + ", \"dataHoraLigacao\": \"" + DateTime.Now + " 02/12/2021 17:38\", \"agendado\": \"false\"}";
                                newEventoBO.USUAN_STATUS = "00";
                                newEventoBO.USUAN_STATUS_MOTIVO = "Aguardando processamento";

                                ret = BusinessObjectManager.Insert(eventoBO);
                            }

                            if (ret != null)
                            {
                                status = "00";
                                motivo = ret.ToString();
                                eventReturn = "";
                            }
                        }
                    }

                    ret = BusinessObjectManager.UpdateFields(eventoBO, new string[] { "USUAN_STATUS", "USUAN_STATUS_MOTIVO", "USUAN_EVENTO_RETORNO" }, new object[] { status, motivo, eventReturn });

                    if (ret != null)
                    {
                        throw new Exception(ret.ToString());
                    }
                }
            }
            catch (Exception ex)
            {
                LogApp(ex);
            }

            LogApp($"Sync1 {name} finalizado");

            ThreadIsRunning2 = false;
        }


        //
        //09/08/2022
        //
         //int totalItens = 1;
                    //decimal desconto = NumberUtilities.parseDecimal(row1["BP_VL_DESC"]) / totalItens;

                    //pedido_venda_produto.det = null;
        //if(StringUtilities.ToString(row1["BP_TIPO_CAD"]).Equals("P") && (NumberUtilities.parseDecimal(row2["BQ_VL_IPI"]) > 0 || NumberUtilities.parseDecimal(row2["BQ_VL_ST"]) > 0))
                        //{
                        //    imposto imposto = new imposto();

                        //    ipi ipi = new ipi();
                        //    ipi.valor_ipi = NumberUtilities.parseDecimal(row2["BQ_VL_IPI"]);
                        //    ipi.valor_ipiSpecified = true;
                        //    imposto.ipi = ipi;

                        //    icms_st icms_st = new icms_st();
                        //    icms_st.valor_icms_st = NumberUtilities.parseDecimal(row2["BQ_VL_ST"]);
                        //    icms_st.valor_icms_stSpecified = true;
                        //    imposto.icms_st = icms_st;

                        //    det.imposto = imposto;
                        //}

                         //produto.valor_desconto = "9.09"; //desconto;
                        //produto.valor_descontoSpecified = true;
                        //produto.tipo_desconto = "V";
                        //produto.valor_icms_desonerado = NumberUtilities.parseDecimal(row2["BQ_VL_ST"]);
                        //produto.


                        ////
                        //
                        //backup 04/10

                         private void SyncClienteWebhook()
        {
            object ret = null;

            LogApp($"SyncClienteWebhook iniciado...");

            try
            {
                //
                //
                //
                //OmieManager.AppKey = Parameters["PARAM_0001"];
                //OmieManager.SecretKey = Parameters["PARAM_0002"];

                IEnumerable<EventBO> eventoBOList = BusinessObjectManager.GetListByFilter<EventBO>($"SYSAT_STORE={Store} AND SYSAT_STATUS='00' AND SYSAT_TYPE=0");

                foreach (EventBO eventoBO in eventoBOList)
                {
                    if (!IsRunning)
                    {
                        return;
                    }

                    string status = "10";
                    string motivo = "Processado com sucesso";
                    string retornoEvento = "";

                    try
                    {

                        JObject row = JObject.Parse(StringUtilities.ToString(eventoBO.Event));

                        JObject evento = JObject.Parse(StringUtilities.ToString(row["event"]));

                        string tipoEvento = StringUtilities.ToString(row["topic"]);
                        string codCliente = StringUtilities.ToString(evento["codigo_cliente_omie"]);
                        string inativo = StringUtilities.ToString(evento["inativo"]);
                        string endereco = StringUtilities.ToString(evento["endereco"]);
                        string endereco_numero = StringUtilities.ToString(evento["endereco_numero"]);
                        string bairro = StringUtilities.ToString(evento["bairro"]);
                        string cidade = StringUtilities.ToString(evento["cidade"]);
                        string estado = StringUtilities.ToString(evento["estado"]);
                        string logradouro = StringUtilities.ToString(evento["logradouro"]);

                        string cep = StringUtilities.ToString(evento["cep"]);

                        String tag = null;

                        JArray tags = (JArray)evento["tags"];

                        foreach (JObject t in tags)
                        {

                            String nTag = ((Newtonsoft.Json.Linq.JValue)((Newtonsoft.Json.Linq.JContainer)t.First).First).Value.ToString();
                            nTag = nTag.ToUpper().Trim();

                            if (nTag.Equals("CLIENTE"))
                            {
                                tag += "CL;";
                                //break;
                            }
                            else if (nTag.Equals("TRANSPORTADORA"))
                            {
                                tag += "TR;";
                            }
                            else if (nTag.Equals("FORNECEDOR"))
                            {
                                tag += "FO;";
                            }
                        }

                        if (tag != null)
                        {
                            if (!String.IsNullOrEmpty(endereco_numero))
                            {
                                endereco = endereco + ", " + endereco_numero;
                            }
                            if (!String.IsNullOrEmpty(bairro))
                            {
                                endereco = endereco + " - " + bairro;
                            }
                            if (!String.IsNullOrEmpty(cidade))
                            {
                                endereco = endereco + "/" + cidade;
                            }

                            string telefone = "";

                            telefone = StringUtilities.ToString(evento["telefone1_ddd"]) + StringUtilities.ToString(evento["telefone1_numero"]);

                            if (String.IsNullOrEmpty(telefone))
                            {
                                telefone = StringUtilities.ToString(evento["telefone2_ddd"]) + StringUtilities.ToString(evento["telefone2_numero"]);
                            }

                            ParceiroBO parceiroBO = BusinessObjectManager.FindByFilter<ParceiroBO>($"AN_FILIAL={Store} AND AN_CODIGO={StringUtilities.ToString(evento["codigo_cliente_omie"])}");

                            //
                            //Buscar endereço de entrega
                            //
                            string enderecoEntrega = null;

                            //
                            //Buscar tabela de preço
                            //
                            string tabelaPreco = null;

                            //
                            //Buscar transportadora
                            //
                            string cTransp = null;

                            bool found = parceiroBO != null;

                            if (!found)
                            {
                                parceiroBO = new ParceiroBO();
                            }

                            parceiroBO.Filial = NumberUtilities.parseInt(Store);
                            parceiroBO.Codigo = StringUtilities.ToString(evento["codigo_cliente_omie"]);
                            parceiroBO.TipoCad = tag;
                            parceiroBO.Nome = StringUtilities.ToString(evento["razao_social"]);
                            parceiroBO.NomeFantasia = StringUtilities.ToString(evento["nome_fantasia"]);
                            parceiroBO.CnpjCpf = StringUtilities.ToString(evento["cnpj_cpf"]);
                            parceiroBO.IeRg = StringUtilities.ToString(evento["ie_rg"]);
                            parceiroBO.Endereco = endereco;
                            parceiroBO.EnderecoEntrega = enderecoEntrega;
                            parceiroBO.Numero = StringUtilities.ToString(evento["endereco_numero"]);
                            parceiroBO.Complemento = StringUtilities.ToString(evento["complemento"]);
                            parceiroBO.Bairro = StringUtilities.ToString(evento["bairro"]);
                            parceiroBO.CodCidade = StringUtilities.ToString(evento["cidade_ibge"]);
                            parceiroBO.Cidade = StringUtilities.ToString(StringUtilities.SubString(evento["cidade"].ToString(), 0, evento["cidade"].ToString().IndexOf("(")).Trim());
                            parceiroBO.CepNumero = StringUtilities.ToString(evento["cep"]);
                            parceiroBO.CodUf = StringUtilities.ToString(evento["estado"]);
                            parceiroBO.CodPais = null;
                            parceiroBO.Email = StringUtilities.ToString(evento["email"]);
                            parceiroBO.Fone1 = StringUtilities.ToString(evento["telefone1_ddd"]) + StringUtilities.ToString(evento["telefone1_numero"]);
                            parceiroBO.Fone2 = StringUtilities.ToString(evento["telefone2_ddd"]) + StringUtilities.ToString(evento["telefone2_numero"]);
                            parceiroBO.Celular = null;
                            parceiroBO.Fax = StringUtilities.ToString(evento["fax_ddd"]) + StringUtilities.ToString(evento["fax_numero"]);
                            parceiroBO.Contato = StringUtilities.ToString(evento["contato"]);
                            parceiroBO.TabelaPreco = tabelaPreco;
                            parceiroBO.CodVendedor = StringUtilities.ToString(evento["recomendacoes"]["codigo_vendedor"]);
                            parceiroBO.CodTransportadora = cTransp;
                            parceiroBO.DtUltAlt = DateTime.Now;

                            parceiroBO.Inativo = inativo.Equals("N") ? false : true;

                            if (!found)
                            {
                                ret = BusinessObjectManager.Insert(parceiroBO);
                            }
                            else
                            {
                                if (tipoEvento.Equals("ClienteFornecedor.Excluido")) // se for excluido inativo
                                {
                                    parceiroBO.Inativo = true;
                                }

                                ret = BusinessObjectManager.Update(parceiroBO);
                            }

                            if (ret != null)
                            {
                                status = "00";
                                motivo = "Processado com falha";
                                retornoEvento = ret.ToString();
                            }

                        }

                    }
                    catch (Exception ex)
                    {
                        status = "00";
                        motivo = "Processado com falha";
                        retornoEvento = ex.Message.ToString();
                    }

                    eventoBO.Status = status;
                    eventoBO.StatusReason = motivo;
                    eventoBO.StatusDetail = retornoEvento;

                    ret = BusinessObjectManager.Insert(eventoBO);

                    if (ret != null)
                    {
                        throw new Exception(ret.ToString());
                    }

                    //ret = BusinessObjectManager.UpdateFields(eventoBO, new string[] { "USUAN_STATUS", "USUAN_STATUS_MOTIVO", "USUAN_EVENTO_RETORNO" }, new object[] { status, motivo, retornoEvento });

                    //if (ret != null)
                    //{
                    //    throw new Exception(ret.ToString());
                    //}

                }
            }

            catch (Exception ex)
            {
                LogApp(ex);
            }

            LogApp($"SyncClienteWebhook finalizado");
        }


        
                                        #region ATUALIZAÇÃO DOS PEDIDOS ANTIGO

                                        //sql = "SELECT ";
                                        //sql += "BP_CODIGO, BP_NUM_PED, BP_STATUS_MOTIVO, BP_STATUS, BP_STATUS_DATA, BP_TIPO_CAD ";
                                        //sql += "FROM tbbp ";
                                        //sql += "WHERE BP_FILIAL=@BP_FILIAL AND BP_NUM_PED=@BP_NUM_PED";

                                        //DataTable dataTable = DataAccessManager.ExecuteDataTable(sql, new MySqlParameter[]{
                                        //    new MySqlParameter("BP_FILIAL", NumberUtilities.parseInt(Store)),
                                        //    new MySqlParameter("BP_NUM_PED", nPed),
                                        //    });

                                        ////if (NumberUtilities.parseInt(dataTable.Rows[0][0]) > 0)
                                        //if (NumberUtilities.parseInt(dataTable.Rows.Count) > 0)
                                        //{

                                        //    //String cPed = StringUtilities.ToString(dataTable.Rows[0]["BP_CODIGO"]);
                                        //    string tipoCad = StringUtilities.ToString(dataTable.Rows[0]["BP_TIPO_CAD"]);

                                        //    //object 
                                        //    ret = DataAccessManager.ExecuteScalar("" +
                                        //    "UPDATE tbbp " +
                                        //    "SET " +
                                        //    "BP_STATUS=@BP_STATUS, " +
                                        //    "BP_STATUS_MOTIVO=@BP_STATUS_MOTIVO, " +
                                        //    "BP_STATUS_DATA=@BP_STATUS_DATA, " +
                                        //        "BP_COD_CENARIO_IMP=@BP_COD_CENARIO_IMP," +
                                        //        "BP_VL_OUT_DESP=@BP_VL_OUT_DESP," +
                                        //        "BP_VL_IPI=@BP_VL_IPI," +
                                        //        "BP_VL_ST=@BP_VL_ST," +
                                        //        "BP_TP_FRETE=@BP_TP_FRETE," +
                                        //        "BP_VL_DESC=@BP_VL_DESC, " +
                                        //        "BP_VL_PROD=@BP_VL_PROD, " +
                                        //        "BP_DT_ULT_ALT=@BP_DT_ULT_ALT, " +
                                        //        "BP_DT_ENTREGA=@BP_DT_ENTREGA, " +
                                        //        "BP_COD_FORMA_PGTO=@BP_COD_FORMA_PGTO, " +
                                        //        "BP_COD_COND_PGTO=@BP_COD_COND_PGTO," +
                                        //        "BP_PARCELAS=@BP_PARCELAS, " +
                                        //        "BP_OBS=@BP_OBS, " +
                                        //        "BP_PESO_LIQUIDO=@BP_PESO_LIQUIDO, " +
                                        //        "BP_PESO_BRUTO=@BP_PESO_BRUTO, " +
                                        //        "BP_VOLUMES=@BP_VOLUMES, " +
                                        //        "BP_TOTAL_PEDIDO=@BP_TOTAL_PEDIDO " +

                                        //        "WHERE BP_CODIGO=@BP_CODIGO",

                                        //         new MySqlParameter[]{
                                        //         new MySqlParameter("BP_CODIGO", cPed),
                                        //         new MySqlParameter("BP_STATUS", status),
                                        //         new MySqlParameter("BP_STATUS_MOTIVO",statusMotivo),
                                        //         new MySqlParameter("BP_STATUS_DATA", DateTime.Today),
                                        //         //new MySqlParameter("BP_NUM_PED", NumberUtilities.parseInt(pedido_venda_produto_response.numero_pedido)),

                                        //         new MySqlParameter("BP_COD_CENARIO_IMP", pedido_venda_produto.cabecalho.codigo_cenario_impostos),
                                        //         new MySqlParameter("BP_VL_OUT_DESP", pedido_venda_produto.frete.outras_despesas),
                                        //         new MySqlParameter("BP_VL_FRETE", pedido_venda_produto.frete.valor_frete),
                                        //         new MySqlParameter("BP_VL_IPI",pedido_venda_produto.total_pedido.valor_IPI),
                                        //         new MySqlParameter("BP_VL_ST", pedido_venda_produto.total_pedido.valor_st),
                                        //         new MySqlParameter("BP_TP_FRETE", pedido_venda_produto.frete.modalidade),
                                        //         new MySqlParameter("BP_VL_DESC", pedido_venda_produto.total_pedido.valor_descontos),
                                        //         new MySqlParameter("BP_VL_PROD",NumberUtilities.parseFloat(pedido_venda_produto.total_pedido.valor_mercadorias)),
                                        //         new MySqlParameter("BP_DT_ULT_ALT", DateTime.Now),
                                        //         new MySqlParameter("BP_DT_ENTREGA", DateUtilities.parse(pedido_venda_produto.cabecalho.data_previsao).Value.ToString("yyyy-MM-dd")),
                                        //         new MySqlParameter("BP_COD_FORMA_PGTO", pedido_venda_produto.informacoes_adicionais.codigo_conta_corrente),
                                        //         new MySqlParameter("BP_COD_COND_PGTO", pedido_venda_produto.cabecalho.codigo_parcela),
                                        //         new MySqlParameter("BP_PARCELAS", parcela),
                                        //         new MySqlParameter("BP_OBS", obs),
                                        //         new MySqlParameter("BP_PESO_LIQUIDO", pedido_venda_produto.frete.peso_liquido),
                                        //         new MySqlParameter("BP_PESO_BRUTO", pedido_venda_produto.frete.peso_bruto),
                                        //         new MySqlParameter("BP_VOLUMES", pedido_venda_produto.frete.quantidade_volumes),
                                        //         new MySqlParameter("BP_TOTAL_PEDIDO", NumberUtilities.parseFloat(pedido_venda_produto.total_pedido.valor_total_pedido))
                                        //    });

                                        //    int sequencia = 1;

                                        //    sql = "DELETE ";
                                        //    sql += "FROM tbbq ";
                                        //    sql += "WHERE BQ_FILIAL=@BQ_FILIAL AND BQ_COD_PED=@BQ_COD_PED";

                                        //    //DataTable 
                                        //    dataTable = DataAccessManager.ExecuteDataTable(sql, new MySqlParameter[]{
                                        //        new MySqlParameter("BQ_FILIAL", Store),
                                        //        new MySqlParameter("BQ_COD_PED", cPed)
                                        //    });

                                        //    //
                                        //    //Atualiza itens
                                        //    //
                                        //    foreach (var item in pedido_venda_produto.det)
                                        //    {
                                        //        string codigoItem =

                                        //        sql = "SELECT ";
                                        //        sql += "COUNT(*) ";
                                        //        sql += "FROM tbbq ";
                                        //        sql += "WHERE BQ_FILIAL=@BQ_FILIAL AND BQ_COD_PRODUTO=@BQ_COD_PRODUTO AND BQ_COD_PED=@BQ_COD_PED";

                                        //        dataTable = DataAccessManager.ExecuteDataTable(sql, new MySqlParameter[]{
                                        //                new MySqlParameter("BQ_FILIAL", Store),
                                        //                new MySqlParameter("BQ_COD_PRODUTO", item.produto.codigo_produto),
                                        //                new MySqlParameter("BQ_COD_PED", cPed),
                                        //                });

                                        //        if (NumberUtilities.parseInt(dataTable.Rows[0][0]) > 0)
                                        //        {
                                        //            ret = DataAccessManager.ExecuteScalar("" +

                                        //                   "UPDATE tbbq " +
                                        //                   "SET " +
                                        //                   "BQ_ITEM=@BQ_ITEM, " +
                                        //                   "BQ_SEQ=@BQ_SEQ, " +
                                        //                   "BQ_DESCRICAO=@BQ_DESCRICAO, " +
                                        //                   "BQ_QTD_TOTAL=@BQ_QTD_TOTAL, " +
                                        //                   "BQ_PRC_UNIT=@BQ_PRC_UNIT, " +
                                        //                   "BQ_VL_IPI=@BQ_VL_IPI," +
                                        //                   "BQ_PERC_IPI=@BQ_PERC_IPI," +
                                        //                   "BQ_VL_ST=@BQ_VL_ST," +
                                        //                   "BQ_PERC_ST=@BQ_PERC_ST," +
                                        //                   "BQ_PRC_TOTAL=@BQ_PRC_TOTAL," +
                                        //                   "BQ_DESCONTO_VALOR=@BQ_DESCONTO_VALOR," +
                                        //                   "BQ_OBS=@BQ_OBS," +
                                        //                   "BQ_COD_NCM=@BQ_COD_NCM," +
                                        //                   "BQ_COD_UNID_MEDIDA=@BQ_COD_UNID_MEDIDA, " +
                                        //                   "BQ_PESO_LIQUIDO=@BQ_PESO_LIQUIDO, " +
                                        //                   "BQ_PESO_BRUTO=@BQ_PESO_BRUTO " +

                                        //                   "WHERE BQ_COD_PRODUTO=@BQ_COD_PRODUTO AND BQ_COD_PED=@BQ_COD_PED",

                                        //                   new MySqlParameter[]{
                                        //            new MySqlParameter("BQ_COD_PRODUTO", item.produto.codigo_produto),
                                        //            new MySqlParameter("BQ_COD_PED", cPed),
                                        //            new MySqlParameter("BQ_ITEM", sequencia),
                                        //            new MySqlParameter("BQ_SEQ", sequencia),
                                        //            new MySqlParameter("BQ_DESCRICAO", item.produto.descricao),
                                        //            new MySqlParameter("BQ_QTD_TOTAL",item.produto.quantidade),
                                        //            new MySqlParameter("BQ_PRC_UNIT", item.produto.valor_unitario),
                                        //            new MySqlParameter("BQ_VL_IPI", item.imposto.ipi.valor_ipi),
                                        //            new MySqlParameter("BQ_PERC_IPI", item.imposto.ipi.aliq_ipi),
                                        //            new MySqlParameter("BQ_VL_ST", item.imposto.icms_st.valor_icms_st),
                                        //            new MySqlParameter("BQ_PERC_ST", item.imposto.icms_st.aliq_icms_st),
                                        //            new MySqlParameter("BQ_PRC_TOTAL", item.produto.valor_total),
                                        //            new MySqlParameter("BQ_DESCONTO_VALOR",item.produto.valor_desconto),
                                        //            new MySqlParameter("BQ_OBS",item.observacao.obs_item),
                                        //            new MySqlParameter("BQ_COD_NCM", item.produto.ncm),
                                        //            new MySqlParameter("BQ_COD_UNID_MEDIDA", item.produto.unidade),
                                        //            new MySqlParameter("BQ_PESO_LIQUIDO", item.inf_adic.peso_liquido),
                                        //            new MySqlParameter("BQ_PESO_BRUTO", item.inf_adic.peso_bruto)
                                        //                    });
                                        //        }
                                        //        else
                                        //        {
                                        //            sql = "INSERT INTO tbbq( ";
                                        //            sql += "BQ_FILIAL, ";
                                        //            sql += "BQ_COD_PED, ";
                                        //            sql += "BQ_TIPO_CAD, ";
                                        //            sql += "BQ_ITEM, ";
                                        //            sql += "BQ_SEQ, ";
                                        //            sql += "BQ_COD_PRODUTO, ";
                                        //            sql += "BQ_DESCRICAO, ";
                                        //            sql += "BQ_QTD_TOTAL, ";
                                        //            sql += "BQ_PRC_UNIT, ";
                                        //            sql += "BQ_PERC_IPI, ";
                                        //            sql += "BQ_VL_IPI, ";
                                        //            sql += "BQ_PERC_ST, ";
                                        //            sql += "BQ_VL_ST, ";
                                        //            sql += "BQ_PRC_TOTAL, ";
                                        //            sql += "BQ_DESCONTO_VALOR, ";
                                        //            sql += "BQ_OBS, ";
                                        //            sql += "BQ_COD_UNID_MEDIDA, ";
                                        //            sql += "BQ_COD_NCM, ";
                                        //            sql += "BQ_PESO_LIQUIDO, ";
                                        //            sql += "BQ_PESO_BRUTO ";
                                        //            sql += ") values (";
                                        //            sql += "@BQ_FILIAL, ";
                                        //            sql += "@BQ_COD_PED, ";
                                        //            sql += "@BQ_TIPO_CAD, ";
                                        //            sql += "@BQ_ITEM, ";
                                        //            sql += "@BQ_SEQ, ";
                                        //            sql += "@BQ_COD_PRODUTO, ";
                                        //            sql += "@BQ_DESCRICAO, ";
                                        //            sql += "@BQ_QTD_TOTAL, ";
                                        //            sql += "@BQ_PRC_UNIT, ";
                                        //            sql += "@BQ_PERC_IPI, ";
                                        //            sql += "@BQ_VL_IPI, ";
                                        //            sql += "@BQ_PERC_ST, ";
                                        //            sql += "@BQ_VL_ST, ";
                                        //            sql += "@BQ_PRC_TOTAL, ";
                                        //            sql += "@BQ_DESCONTO_VALOR, ";
                                        //            sql += "@BQ_OBS, ";
                                        //            sql += "@BQ_COD_UNID_MEDIDA, ";
                                        //            sql += "@BQ_COD_NCM, ";
                                        //            sql += "@BQ_PESO_LIQUIDO, ";
                                        //            sql += "@BQ_PESO_BRUTO ";
                                        //            sql += ") ";

                                        //            ret = DataAccessManager.ExecuteNonQuery(sql, new MySqlParameter[]{
                                        //            //new MySqlParameter("ESAO_ID", Guid.NewGuid().ToString()),
                                        //            new MySqlParameter("BQ_FILIAL",NumberUtilities.parseInt(Store)),
                                        //            new MySqlParameter("BQ_COD_PED", cPed),
                                        //            new MySqlParameter("BQ_TIPO_CAD", tipoCad),
                                        //            new MySqlParameter("BQ_ITEM", sequencia),
                                        //            new MySqlParameter("BQ_SEQ", sequencia),
                                        //            new MySqlParameter("BQ_COD_PRODUTO", item.produto.codigo_produto),
                                        //            new MySqlParameter("BQ_DESCRICAO", item.produto.descricao),
                                        //            new MySqlParameter("BQ_QTD_TOTAL",item.produto.quantidade),
                                        //            new MySqlParameter("BQ_PRC_UNIT", item.produto.valor_unitario),
                                        //            new MySqlParameter("BQ_VL_IPI", item.imposto.ipi.valor_ipi),
                                        //            new MySqlParameter("BQ_PERC_IPI", item.imposto.ipi.aliq_ipi),
                                        //            new MySqlParameter("BQ_VL_ST", item.imposto.icms_st.valor_icms_st),
                                        //            new MySqlParameter("BQ_PERC_ST", item.imposto.icms_st.aliq_icms_st),
                                        //            new MySqlParameter("BQ_PRC_TOTAL", item.produto.valor_total),
                                        //            new MySqlParameter("BQ_DESCONTO_VALOR",item.produto.valor_desconto),
                                        //            new MySqlParameter("BQ_OBS",item.observacao.obs_item),
                                        //            new MySqlParameter("BQ_COD_NCM", item.produto.ncm),
                                        //            new MySqlParameter("BQ_COD_UNID_MEDIDA", item.produto.unidade),
                                        //            new MySqlParameter("BQ_PESO_LIQUIDO", item.inf_adic.peso_liquido),
                                        //            new MySqlParameter("BQ_PESO_BRUTO", item.inf_adic.peso_bruto)
                                        //        });

                                        //            if (ret != null)
                                        //            {
                                        //                throw new Exception(ret.ToString());
                                        //            }
                                        //        }

                                        //        sequencia++;
                                        //    }
                                        //}
                                        #endregion



                                        
        private void SyncProdutos2()
        {
            Log($"SyncProdutos iniciado...");

            try
            {
                object ret = null;

                OmieProvider omieProvider = new OmieProvider();
                omieProvider.AppKey = "971381028618";
                omieProvider.AppSecret = "6d852cfdeb965618476428ea0d407221";

                DateTime now = DateTime.Now;

                //DateTime dataHoraInicial = now.AddHours(-1);
                DateTime dataHoraInicial = now.AddDays(-1);
                DateTime dataHoraFinal = now;

                OmieProvider.CallParam callParam = new OmieProvider.CallParam();
                callParam.FiltrarPorDataDe = dataHoraInicial.ToString("dd/MM/yyyy");
                callParam.FiltrarPorHoraDe = dataHoraInicial.ToString("HH:mm:ss");
                callParam.FiltrarPorDataAte = dataHoraFinal.ToString("dd/MM/yyyy");
                callParam.FiltrarPorHoraAte = dataHoraFinal.ToString("HH:mm:ss");

                IEnumerable produtos = omieProvider.List(OmieProvider.Types.Produto, callParam);

                foreach (Produto cadastro in produtos)
                {
                    if (!IsRunning)
                    {
                        return;
                    }

                    ////if (cadastro.descricao_familia != "LIMPEZA PESADA" &&
                    ////        cadastro.descricao_familia != "LIQUIDOS" &&
                    ////        cadastro.descricao_familia != "PO QUIMICOS" &&
                    ////        cadastro.descricao_familia != "REAGENTES" &&
                    ////        cadastro.descricao_familia != "CLOROS" &&
                    ////        cadastro.descricao_familia != "ACESSORIOS")
                    ////{
                    ////    registro++;

                    ////    continue;
                    ////}

                    //string sql = "SELECT COUNT(*) ";
                    //sql += "FROM venag WHERE VENAG_FILIAL_ID=@VENAG_FILIAL_ID AND VENAG_PRODUTO_ID=@VENAG_PRODUTO_ID";

                    //DataTable dataTable = DataAccessManager.ExecuteDataTable(sql, new MySqlParameter[]{
                    //                new MySqlParameter("VENAG_FILIAL_ID", 12),
                    //                new MySqlParameter("VENAG_PRODUTO_ID", cadastro.codigo_produto),
                    //            });

                    //if (NumberUtilities.parseInt(dataTable.Rows[0][0]) == 0)
                    //{
                    //    //registro++;

                    //    continue;
                    //}

                    ////
                    ////
                    ////
                    //String image = null;
                    //if (cadastro.imagens != null)
                    //{
                    //    imagens[] imagens = cadastro.imagens;
                    //    if (imagens.Length > 0)
                    //    {
                    //        image = imagens[0].url_imagem;
                    //    }
                    //}

                    ////
                    ////
                    ////
                    //sql = "SELECT ";
                    //sql += "COUNT(*) ";
                    //sql += "FROM esao ";
                    //sql += "WHERE ESAO_FILIAL=@ESAO_FILIAL AND ESAO_COD_PRO=@ESAO_COD_PRO";

                    //dataTable = DataAccessManager.ExecuteDataTable(sql, new MySqlParameter[]{
                    //        new MySqlParameter("ESAO_FILIAL", Store),
                    //        new MySqlParameter("ESAO_COD_PRO", cadastro.Codigo),
                    //    });

                    //if (NumberUtilities.parseInt(dataTable.Rows[0][0]) > 0)
                    //{
                    //    sql = "UPDATE esao SET ";
                    //    sql += "ESAO_TIPO_CAD_PROD=@ESAO_TIPO_CAD_PROD, ";
                    //    sql += "ESAO_REV_PROD=@ESAO_REV_PROD, ";
                    //    sql += "ESAO_TIP_PRO=@ESAO_TIP_PRO, ";
                    //    sql += "ESAO_NUM_PROD=@ESAO_NUM_PROD, ";
                    //    sql += "ESAO_DESCRICAO=@ESAO_DESCRICAO, ";
                    //    sql += "ESAO_DET_PRO=@ESAO_DET_PRO, ";
                    //    sql += "ESAO_CUSTO_LIQ=@ESAO_CUSTO_LIQ, ";
                    //    sql += "ESAO_IMAGEM_URL=@ESAO_IMAGEM_URL, ";
                    //    sql += "ESAO_NCM_PROD=@ESAO_NCM_PROD, ";
                    //    sql += "ESAO_COD_UNI_MED=@ESAO_COD_UNI_MED, ";
                    //    sql += "ESAO_FAMILIA=@ESAO_FAMILIA, ";
                    //    sql += "ESAO_COD_BARRA=@ESAO_COD_BARRA, ";
                    //    sql += "ESAO_PESO_LIQUIDO=@ESAO_PESO_LIQUIDO, ";
                    //    sql += "ESAO_PESO_BRUTO=@ESAO_PESO_BRUTO ";
                    //    sql += "WHERE ESAO_FILIAL=@ESAO_FILIAL AND ESAO_COD_PRO=@ESAO_COD_PRO";

                    //    ret = DataAccessManager.ExecuteNonQuery(sql, new MySqlParameter[]{
                    //            new MySqlParameter("ESAO_TIPO_CAD_PROD", "P"),
                    //            new MySqlParameter("ESAO_REV_PROD", "0"),
                    //            new MySqlParameter("ESAO_TIP_PRO", "AC"),
                    //            new MySqlParameter("ESAO_NUM_PROD", cadastro.Codigo),
                    //            new MySqlParameter("ESAO_DESCRICAO", cadastro.Descricao),
                    //            new MySqlParameter("ESAO_DET_PRO", cadastro.DescricaoComplementar),
                    //            new MySqlParameter("ESAO_CUSTO_LIQ", cadastro.Preco),
                    //            new MySqlParameter("ESAO_IMAGEM_URL", image),
                    //            new MySqlParameter("ESAO_NCM_PROD", cadastro.Ncm),
                    //            new MySqlParameter("ESAO_COD_UNI_MED", cadastro.Unidade),
                    //            new MySqlParameter("ESAO_FAMILIA", cadastro.descricao_familia),
                    //            new MySqlParameter("ESAO_COD_BARRA", cadastro.Ean),
                    //            new MySqlParameter("ESAO_PESO_LIQUIDO", cadastro.PesoLiq),
                    //            new MySqlParameter("ESAO_PESO_BRUTO", cadastro.PesoBruto),

                    //            new MySqlParameter("ESAO_FILIAL", Store),
                    //            new MySqlParameter("ESAO_COD_PRO", cadastro.Codigo)
                    //        });

                    //}
                    //else
                    //{
                    //    sql = "INSERT INTO esao( ";
                    //    sql += "ESAO_ID, ";
                    //    sql += "ESAO_FILIAL, ";
                    //    sql += "ESAO_COD_PRO, ";
                    //    sql += "ESAO_TIPO_CAD_PROD, ";
                    //    sql += "ESAO_REV_PROD, ";
                    //    sql += "ESAO_NUM_PROD, ";
                    //    sql += "ESAO_DESCRICAO, ";
                    //    sql += "ESAO_DET_PRO, ";
                    //    sql += "ESAO_CUSTO_LIQ, ";
                    //    sql += "ESAO_IMAGEM_URL, ";
                    //    sql += "ESAO_NCM_PROD, ";
                    //    sql += "ESAO_COD_UNI_MED, ";
                    //    sql += "ESAO_FAMILIA, ";
                    //    sql += "ESAO_COD_BARRA, ";
                    //    sql += "ESAO_PESO_LIQUIDO, ";
                    //    sql += "ESAO_PESO_BRUTO ";
                    //    sql += ") values (";
                    //    sql += "@ESAO_ID, ";
                    //    sql += "@ESAO_FILIAL, ";
                    //    sql += "@ESAO_COD_PRO, ";
                    //    sql += "@ESAO_TIPO_CAD_PROD, ";
                    //    sql += "@ESAO_REV_PROD, ";
                    //    sql += "@ESAO_NUM_PROD, ";
                    //    sql += "@ESAO_DESCRICAO, ";
                    //    sql += "@ESAO_DET_PRO, ";
                    //    sql += "@ESAO_CUSTO_LIQ, ";
                    //    sql += "@ESAO_IMAGEM_URL, ";
                    //    sql += "@ESAO_NCM_PROD, ";
                    //    sql += "@ESAO_COD_UNI_MED, ";
                    //    sql += "@ESAO_FAMILIA, ";
                    //    sql += "@ESAO_COD_BARRA, ";
                    //    sql += "@ESAO_PESO_LIQUIDO, ";
                    //    sql += "@ESAO_PESO_BRUTO ";
                    //    sql += ") ";

                    //    ret = DataAccessManager.ExecuteNonQuery(sql, new MySqlParameter[]{
                    //            new MySqlParameter("ESAO_ID", Guid.NewGuid().ToString()),
                    //            new MySqlParameter("ESAO_FILIAL", Store),
                    //            new MySqlParameter("ESAO_COD_PRO", cadastro.Codigo),
                    //            new MySqlParameter("ESAO_TIPO_CAD_PROD", "P"),
                    //            new MySqlParameter("ESAO_REV_PROD", "0"),
                    //            new MySqlParameter("ESAO_TIP_PRO", "AC"),
                    //            new MySqlParameter("ESAO_NUM_PROD", cadastro.Codigo),
                    //            new MySqlParameter("ESAO_DESCRICAO", cadastro.Descricao),
                    //            new MySqlParameter("ESAO_DET_PRO", cadastro.DescricaoComplementar),
                    //            new MySqlParameter("ESAO_CUSTO_LIQ", cadastro.Preco),
                    //            new MySqlParameter("ESAO_IMAGEM_URL", image),
                    //            new MySqlParameter("ESAO_NCM_PROD", cadastro.ncm),
                    //            new MySqlParameter("ESAO_COD_UNI_MED", cadastro.Unidade),
                    //            new MySqlParameter("ESAO_FAMILIA", cadastro.descricao_familia),
                    //            new MySqlParameter("ESAO_COD_BARRA", cadastro.Ean),
                    //            new MySqlParameter("ESAO_PESO_LIQUIDO", cadastro.PesoLiq),
                    //            new MySqlParameter("ESAO_PESO_BRUTO", cadastro.PesoBruto)
                    //        });
                    //}


                    //Log(produto);

                    if (ret != null)
                    {
                        break;
                    }
                }
            }
            catch (Exception ex)
            {
                Log(ex.Message);
            }

            Log($"SyncProdutos finalizado");
        }


        
        private void atualizaDatasParcelas()
        {

            if (DateTime.Now.ToString("HH:mm").Equals("07:59"))
            {

                LogApp($"atualizaDatasParcelas iniciado...");

                try
                {
                    OmieManager.AppKey = Parameters["PARAM_0001"];
                    OmieManager.SecretKey = Parameters["PARAM_0002"];

                    string dataAtual = DateTime.Today.ToString("yyyy-MM-dd");

                    PedidoVendaProdutoSoapClient pedidoVendaProdutoSoapClient = OmieManager.GetPedidoVenda().GetSoapClient();

                    IEnumerable<PedidoBO> pedidoListBO = BusinessObjectManager.GetListByFilter<PedidoBO>(
                        //$"BP_FILIAL={Store} AND BP_STATUS IN('02','03','05')  AND " +

                        $"BP_FILIAL={Store} AND BP_STATUS IN('03')  AND " +
                        $"BP_NUM_PED IS NOT NULL " +
                        $"AND BP_DT_EMISSAO < '{dataAtual}'");

                    //"BP_STATUS NOT IN('00', '01', '04')"

                    foreach (PedidoBO pedidoBO in pedidoListBO)
                    {
                        if (!IsRunning)
                        {
                            return;
                        }

                        string statusPedido = pedidoBO.BP_STATUS;

                        string statusMotivoPedido = pedidoBO.BP_STATUS_MOTIVO;

                        object ret = null;
                        pedido_venda_produto pedido_venda_produto = null;

                        try
                        {                           

                            pvpConsultarRequest pvpConsultarRequest = new pvpConsultarRequest();
                            pvpConsultarRequest.numero_pedido = StringUtilities.ToString(pedidoBO.BP_NUM_PED);

                            pvpConsultarResponse pvpConsultarResponse = null;

                            //pvpConsultarResponse pvpConsultarResponse = pedidoVendaProdutoSoapClient.ConsultarPedido(pvpConsultarRequest);

                            string numeroPedido = StringUtilities.ToString(pedidoBO.BP_NUM_PED);
                            string cPed = StringUtilities.ToString(pedidoBO.BP_CODIGO);

                            DateTime dataPrevisao = DateUtilities.Parse(pedidoBO.BP_DT_EMISSAO);

                            if (!string.IsNullOrWhiteSpace(numeroPedido))
                            {

                                while (true)
                                {
                                    try
                                    {
                                        pvpConsultarResponse = pedidoVendaProdutoSoapClient.ConsultarPedido(pvpConsultarRequest);
                                        Thread.Sleep(10000);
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

                                if (pedido_venda_produto.cabecalho.etapa == "10" || pedido_venda_produto.cabecalho.etapa == "80" || pedido_venda_produto.cabecalho.etapa == "70") //1.Pedido de Venda
                                {

                                    pedidoBO.BP_STATUS_MOTIVO = "Atualizando Parcelas";
                                    pedidoBO.BP_STATUS = "05";


                                    ret = BusinessObjectManager.Update<PedidoBO>(pedidoBO);

                                    if (ret != null)
                                    {
                                        throw new Exception(ret.ToString());
                                    }

                                    pvpConsultarRequest.numero_pedido = numeroPedido;

                                    //pvpConsultarResponse = pedidoVendaProdutoSoapClient.ConsultarPedido(pvpConsultarRequest);

                                    pedido_venda_produto = pvpConsultarResponse.pedido_venda_produto;

                                    if (pedido_venda_produto != null)
                                    {
                                        //cabecalho cabecalho = new cabecalho();

                                        //cabecalho = pedido_venda_produto.cabecalho;

                                        string etapaPedido = pedido_venda_produto.cabecalho.etapa;

                                        if (etapaPedido.Equals("60"))
                                        {
                                            throw new DiscardedEventException(etapaPedido);
                                        }
                                        //10, 20, 30, 40, 50, 70 ou 80

                                        pedido_venda_produto.cabecalho.data_previsao = DateUtilities.parse(pedidoBO.BP_DT_EMISSAO).Value.ToString("dd/MM/yyyy");
                                        pedido_venda_produto.cabecalho.numero_pedido = "";
                                        pedido_venda_produto.cabecalho.qtde_parcelas = "0";

                                        pedido_venda_produto.lista_parcelas = null;
                                        pedido_venda_produto.lista_parcelas = null;

                                        //pedido_venda_produto.cabecalho.numero_pedido = "";

                                        pedido_venda_produto.cabecalho.codigo_parcela = "Z52";

                                        //pedido_venda_produto.cabecalho.codigo_parcela = "0";

                                        pedido_venda_produto.cabecalho.data_previsao = dataPrevisao < DateTime.Today ? DateTime.Today.ToString("dd/MM/yyyy") : dataPrevisao.ToString("dd/MM/yyyy");

                                        pedido_venda_produto_response pedido_venda_produto_response = null;

                                        while (true)
                                        {
                                            try
                                            {
                                                //pvpConsultarResponse = pedidoVendaProdutoSoapClient.ConsultarPedido(pvpConsultarRequest);

                                                //pedido_venda_produto_response = pedidoVendaProdutoSoapClient.AlterarPedidoVenda(pedido_venda_produto);
                                                pedido_venda_produto_response = pedidoVendaProdutoSoapClient.AlterarPedidoVenda(pedido_venda_produto);
                                                Thread.Sleep(10000);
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



                                        if (!pedido_venda_produto_response.codigo_status.Equals("0"))
                                        {
                                            throw new Exception(pedido_venda_produto_response.descricao_status);
                                        }

                                        pedido_venda_produto.cabecalho.codigo_parcela = StringUtilities.ToString(pedidoBO.BP_COD_COND_PGTO);
                                        pedido_venda_produto.cabecalho.data_previsao = dataPrevisao < DateTime.Today ? DateTime.Today.ToString("dd/MM/yyyy") : dataPrevisao.ToString("dd/MM/yyyy");

                                        while (true)
                                        {
                                            try
                                            {
                                                //pvpConsultarResponse = pedidoVendaProdutoSoapClient.ConsultarPedido(pvpConsultarRequest);

                                                pedido_venda_produto_response = pedidoVendaProdutoSoapClient.AlterarPedidoVenda(pedido_venda_produto);
                                                Thread.Sleep(10000);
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

                                        if (!pedido_venda_produto_response.codigo_status.Equals("0"))
                                        {
                                            throw new Exception(pedido_venda_produto_response.descricao_status);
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

                                        pvpConsultarRequest.numero_pedido = StringUtilities.ToString(pedido_venda_produto_response.numero_pedido);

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
                                            string valor = StringUtilities.ToString(NumberUtilities.parseDecimal(parcelas.valor).ToString("N2"));

                                            parcela = string.IsNullOrWhiteSpace(parcela) ?
                                               $"Parcela: {parcelas.numero_parcela} - Vencimento: {parcelas.data_vencimento} - Valor: {valor}"
                                               :
                                               $"Parcela: {parcela};{parcelas.numero_parcela} - Vencimento: {parcelas.data_vencimento} - Valor: {valor}";

                                        }

                                        pedidoBO.BP_PARCELAS = parcela;


                                    }
                                }

                            }

                        }
                        catch (Exception ex)
                        {

                            pedidoBO.BP_STATUS_MOTIVO = "Atualizando Parcelas";
                            pedidoBO.BP_STATUS = "01";

                        }

                        pedidoBO.BP_STATUS_MOTIVO = statusMotivoPedido;
                        pedidoBO.BP_STATUS = statusPedido;
                        pedidoBO.BP_DT_EMISSAO = DateUtilities.Parse(pedido_venda_produto.cabecalho.data_previsao + " 00:00:00");

                        pedidoBO.BP_STATUS_DATA = DateTime.Today;

                        ret = BusinessObjectManager.Update<PedidoBO>(pedidoBO);

                        if (ret != null)
                        {
                            throw new Exception(ret.ToString());
                        }



                    }
                }
                catch (Exception ex)
                {
                    Log(ex.Message);
                }

                LogApp($"atualizaDatasParcelas finalizado");
            }
        }


        //foreach (PedidoItemBO pedidoItemBO in pedidoItemBOList)
                                        //{

                                        //    PedidoItemBO pedidoItemBO2 = BusinessObjectManager.FindByFilter<PedidoItemBO>(
                                        //        $"BQ_FILIAL={Store} " +
                                        //        $"AND BQ_COD_PED='{cPed}' " +
                                        //        $"AND BQ_COD_PRODUTO = '{pedidoItemBO.BQ_COD_PRODUTO}'");

                                        //    found = pedidoItemBO2 != null;

                                        //    pedidoItemBO2.BQ_SEQ = contSequencia;
                                        //    pedidoItemBO2.BQ_ITEM = contSequencia;
                                        //    pedidoItemBO2.BQ_FILIAL = NumberUtilities.parseInt(Store);
                                        //    pedidoItemBO2.BQ_TIPO_CAD = pedidoBO.BP_TIPO_CAD;
                                        //    pedidoItemBO2.BQ_COD_PED = cPed;
                                        //    pedidoItemBO2.BQ_COD_PRODUTO = pedidoItemBO.BQ_COD_PRODUTO;

                                        //    pedidoItemBO2.BQ_ITEM_ATUALIZADO = false;

                                        //    ret = BusinessObjectManager.Update(pedidoItemBO2);

                                        //    if (ret != null)
                                        //    {
                                        //        throw new Exception(ret.ToString());
                                        //    }

                                        //    contSequencia++;
                                        //}

        ///
        ///
        ///
        
        //private void atualizaDatasParcelas()
        //{

        //    if (DateTime.Now.ToString("HH:mm").Equals("00:33"))
        //    {

        //        OmieManager.AppKey = Parameters["PARAM_0001"];
        //        OmieManager.SecretKey = Parameters["PARAM_0002"];

        //        string dataAtual = DateTime.Today.ToString("yyyy-MM-dd");

        //        PedidoVendaProdutoSoapClient pedidoVendaProdutoSoapClient = OmieManager.GetPedidoVenda().GetSoapClient();

        //        IEnumerable<PedidoBO> pedidoListBO = BusinessObjectManager.GetListByFilter<PedidoBO>(
        //            $"BP_FILIAL={Store} AND BP_STATUS IN('02','03','05')  AND " +
        //            $"BP_NUM_PED IS NOT NULL " +
        //            $"AND BP_DT_EMISSAO < '{dataAtual}'");

        //        //"BP_STATUS NOT IN('00', '01', '04')"

        //        foreach (PedidoBO pedidoBO in pedidoListBO)
        //        {
        //            if (!IsRunning)
        //            {
        //                return;
        //            }

        //            string statusPedido = pedidoBO.BP_STATUS;

        //            string statusMotivoPedido = pedidoBO.BP_STATUS_MOTIVO;

        //            object ret = null;

        //            try
        //            {
        //                pedidoBO.BP_STATUS_MOTIVO = "Atualizando Parcelas";
        //                pedidoBO.BP_STATUS = "05";


        //                ret = BusinessObjectManager.Update<PedidoBO>(pedidoBO);

        //                if (ret != null)
        //                {
        //                    throw new Exception(ret.ToString());
        //                }

        //                pvpConsultarRequest pvpConsultarRequest = new pvpConsultarRequest();
        //                pvpConsultarRequest.numero_pedido = StringUtilities.ToString(pedidoBO.BP_NUM_PED);

        //                pvpConsultarResponse pvpConsultarResponse = null;

        //                //pvpConsultarResponse pvpConsultarResponse = pedidoVendaProdutoSoapClient.ConsultarPedido(pvpConsultarRequest);

        //                string numeroPedido = StringUtilities.ToString(pedidoBO.BP_NUM_PED);
        //                string cPed = StringUtilities.ToString(pedidoBO.BP_CODIGO);

        //                DateTime dataPrevisao = DateUtilities.Parse(pedidoBO.BP_DT_EMISSAO);

        //                if (!string.IsNullOrWhiteSpace(numeroPedido))
        //                {

        //                    while (true)
        //                    {
        //                        try
        //                        {
        //                            pvpConsultarResponse = pedidoVendaProdutoSoapClient.ConsultarPedido(pvpConsultarRequest);
        //                            break;
        //                        }
        //                        catch (Exception ex)
        //                        {
        //                            if (ex.Message.Contains("Esta requisição já foi processada"))
        //                            {
        //                                Thread.Sleep(new Random().Next(1000, 1000 * 60));
        //                            }
        //                            else
        //                            {
        //                                throw new Exception(ex.Message);
        //                            }
        //                        }
        //                    }

        //                    pedido_venda_produto pedido_venda_produto = pvpConsultarResponse.pedido_venda_produto;

        //                    if (pedido_venda_produto.cabecalho.etapa == "10" || pedido_venda_produto.cabecalho.etapa == "80") //1.Pedido de Venda
        //                    {
        //                        pvpConsultarRequest.numero_pedido = numeroPedido;

        //                        //pvpConsultarResponse = pedidoVendaProdutoSoapClient.ConsultarPedido(pvpConsultarRequest);

        //                        pedido_venda_produto = pvpConsultarResponse.pedido_venda_produto;

        //                        if (pedido_venda_produto != null)
        //                        {
        //                            //cabecalho cabecalho = new cabecalho();

        //                            //cabecalho = pedido_venda_produto.cabecalho;

        //                            string etapaPedido = pedido_venda_produto.cabecalho.etapa;

        //                            if (etapaPedido.Equals("60"))
        //                            {
        //                                throw new DiscardedEventException(etapaPedido);
        //                            }
        //                            //10, 20, 30, 40, 50, 70 ou 80

        //                            pedido_venda_produto.cabecalho.data_previsao = DateUtilities.parse(pedidoBO.BP_DT_EMISSAO).Value.ToString("dd/MM/yyyy");
        //                            pedido_venda_produto.cabecalho.numero_pedido = "";
        //                            pedido_venda_produto.cabecalho.qtde_parcelas = "0";

        //                            pedido_venda_produto.lista_parcelas = null;
        //                            pedido_venda_produto.lista_parcelas = null;

        //                            //pedido_venda_produto.cabecalho.numero_pedido = "";

        //                            pedido_venda_produto.cabecalho.codigo_parcela = "Z52";

        //                            //pedido_venda_produto.cabecalho.codigo_parcela = "0";

        //                            pedido_venda_produto.cabecalho.data_previsao = dataPrevisao < DateTime.Today ? DateTime.Today.ToString("dd/MM/yyyy") : dataPrevisao.ToString("dd/MM/yyyy");

        //                            pedido_venda_produto_response pedido_venda_produto_response = null;

        //                            while (true)
        //                            {
        //                                try
        //                                {
        //                                    //pvpConsultarResponse = pedidoVendaProdutoSoapClient.ConsultarPedido(pvpConsultarRequest);

        //                                    //pedido_venda_produto_response = pedidoVendaProdutoSoapClient.AlterarPedidoVenda(pedido_venda_produto);
        //                                    pedido_venda_produto_response = pedidoVendaProdutoSoapClient.AlterarPedidoVenda(pedido_venda_produto);
        //                                    break;
        //                                }
        //                                catch (Exception ex)
        //                                {
        //                                    if (ex.Message.Contains("Esta requisição já foi processada"))
        //                                    {
        //                                        Thread.Sleep(new Random().Next(1000, 1000 * 60));
        //                                    }
        //                                    else
        //                                    {
        //                                        throw new Exception(ex.Message);
        //                                    }
        //                                }
        //                            }



        //                            if (!pedido_venda_produto_response.codigo_status.Equals("0"))
        //                            {
        //                                throw new Exception(pedido_venda_produto_response.descricao_status);
        //                            }

        //                            Thread.Sleep(10000);
        //                            pedido_venda_produto.cabecalho.codigo_parcela = StringUtilities.ToString(pedidoBO.BP_COD_COND_PGTO);
        //                            pedido_venda_produto.cabecalho.data_previsao = dataPrevisao < DateTime.Today ? DateTime.Today.ToString("dd/MM/yyyy") : dataPrevisao.ToString("dd/MM/yyyy");

        //                            while (true)
        //                            {
        //                                try
        //                                {
        //                                    //pvpConsultarResponse = pedidoVendaProdutoSoapClient.ConsultarPedido(pvpConsultarRequest);

        //                                    pedido_venda_produto_response = pedidoVendaProdutoSoapClient.AlterarPedidoVenda(pedido_venda_produto);
        //                                    break;
        //                                }
        //                                catch (Exception ex)
        //                                {
        //                                    if (ex.Message.Contains("Esta requisição já foi processada"))
        //                                    {
        //                                        Thread.Sleep(new Random().Next(1000, 1000 * 60));
        //                                    }
        //                                    else
        //                                    {
        //                                        throw new Exception(ex.Message);
        //                                    }
        //                                }
        //                            }

        //                            if (!pedido_venda_produto_response.codigo_status.Equals("0"))
        //                            {
        //                                throw new Exception(pedido_venda_produto_response.descricao_status);
        //                            }

        //                            #region etapas no Omie
        //                            if (pedido_venda_produto.cabecalho.etapa == "10") //1.Pedido de Venda
        //                            {
        //                                statusPedido = "02";
        //                                statusMotivoPedido = "Pedido processado com sucesso";
        //                            }
        //                            else if (pedido_venda_produto.cabecalho.etapa == "20")
        //                            {
        //                                statusPedido = "04";
        //                                statusMotivoPedido = "Entregue e Faturado";
        //                            }
        //                            else if (pedido_venda_produto.cabecalho.etapa == "60")
        //                            {
        //                                statusPedido = "04";
        //                                statusMotivoPedido = "Entregue e Faturado";
        //                            }
        //                            else if (pedido_venda_produto.cabecalho.etapa == "70") //2.Pedidos Impressos para NFE
        //                            {
        //                                statusPedido = "03";
        //                                statusMotivoPedido = "Aguardando Faturamento";
        //                            }
        //                            else if (pedido_venda_produto.cabecalho.etapa == "80")  //3.Orçamento Impressos
        //                            {
        //                                statusPedido = "03";
        //                                statusMotivoPedido = "Aguardando Faturamento";
        //                            }
        //                            #endregion

        //                            //pvpConsultarRequest = new pvpConsultarRequest();

        //                            //pvpConsultarRequest.numero_pedido = StringUtilities.ToString(pedido_venda_produto_response.numero_pedido);

        //                            //pvpConsultarResponse = pedidoVendaProdutoSoapClient.ConsultarPedido(pvpConsultarRequest);

        //                            //pedido_venda_produto = pvpConsultarResponse.pedido_venda_produto;

        //                            //string parcela = "";
        //                            //foreach (var parcelas in pedido_venda_produto.lista_parcelas.parcela)
        //                            //{
        //                            //    string valor = StringUtilities.ToString(NumberUtilities.parseDecimal(parcelas.valor).ToString("N2"));

        //                            //    parcela = string.IsNullOrWhiteSpace(parcela) ?
        //                            //       $"Parcela: {parcelas.numero_parcela} - Vencimento: {parcelas.data_vencimento} - Valor: {valor}"
        //                            //       :
        //                            //       $"Parcela: {parcela};{parcelas.numero_parcela} - Vencimento: {parcelas.data_vencimento} - Valor: {valor}";

        //                            //}

        //                            //pedidoBO.BP_PARCELAS = parcela;


        //                        }
        //                    }

        //                }

        //            }
        //            catch (Exception ex)
        //            {

        //                pedidoBO.BP_STATUS_MOTIVO = "Atualizando Parcelas";
        //                pedidoBO.BP_STATUS = "01";

        //            }

        //            pedidoBO.BP_STATUS_MOTIVO = statusMotivoPedido;
        //            pedidoBO.BP_STATUS = statusPedido;

        //            pedidoBO.BP_STATUS_DATA = DateTime.Today;

        //            ret = BusinessObjectManager.Update<PedidoBO>(pedidoBO);

        //            if (ret != null)
        //            {
        //                throw new Exception(ret.ToString());
        //            }



        //        }
        //    }
        //}

        
        private void SyncPedidosWebhookMudancaFase()
        {
            object ret = null;

            LogApp($"SyncPedidosWebhook iniciado...");

            try
            {
                OmieManager.AppKey = Parameters["PARAM_0001"];
                OmieManager.SecretKey = Parameters["PARAM_0002"];

                PedidoVendaProdutoSoapClient pedidoVendaProdutoSoapClient = OmieManager.GetPedidoVenda().GetSoapClient();

                //IEnumerable<EventBO> eventoBOList = BusinessObjectManager.GetListByFilter<EventBO>($"SYSAT_STORE={Store} AND SYSAT_STATUS='00' AND SYSAT_TYPE=0");
                IEnumerable<EventBO> eventoBOList = BusinessObjectManager.GetListByFilter<EventBO>($"SYSAT_COMPANY_ID={Store} AND SYSAT_STATUS='00' AND SYSAT_TYPE=0 AND SYSAT_EVENT LIKE '%VendaProduto.EtapaAlterada%' ORDER BY SYSAT_DATETIME ASC");

                foreach (EventBO eventoBO in eventoBOList)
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
                        JObject row = JObject.Parse(StringUtilities.ToString(eventoBO.Event));

                        JObject evento = JObject.Parse(StringUtilities.ToString(row["event"]));

                        string tipoEvento = StringUtilities.ToString(row["topic"]);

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

                        //String cPed = StringUtilities.ToString(evento["codIntPedido"]);
                        string nPed = StringUtilities.ToString(evento["numeroPedido"]);

                        Log(nPed);
                        PedidoBO pedidoBO = BusinessObjectManager.FindByFilter<PedidoBO>($"BP_FILIAL={Store} AND BP_NUM_PED={nPed}");

                        bool found = pedidoBO != null;

                        if (found)
                        {
                            string statusMotivoPedido = pedidoBO.BP_STATUS_MOTIVO;

                            string statusPedido = pedidoBO.BP_STATUS;
                            string cPed = pedidoBO.BP_CODIGO;

                            if (pedidoBO.BP_STATUS_MOTIVO.Equals("Em processamento"))
                            {
                                continue;
                            }

                            if (!statusEv.Equals("00") && !statusEv.Equals("01") && !statusEv.Equals("05"))
                            {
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

                                        string valor = StringUtilities.ToString(NumberUtilities.parseDecimal(parcelas.valor).ToString("N2"));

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
                                    pedidoBO.BP_VL_OUT_DESP = NumberUtilities.parseFloat(pedido_venda_produto.frete.outras_despesas);
                                    pedidoBO.BP_VL_FRETE = NumberUtilities.parseFloat(pedido_venda_produto.frete.valor_frete);
                                    pedidoBO.BP_VL_IPI = NumberUtilities.parseFloat(pedido_venda_produto.total_pedido.valor_IPI);
                                    pedidoBO.BP_VL_ST = NumberUtilities.parseFloat(pedido_venda_produto.total_pedido.valor_st);
                                    pedidoBO.BP_TP_FRETE = pedido_venda_produto.frete.modalidade;
                                    pedidoBO.BP_VL_DESC = NumberUtilities.parseFloat(pedido_venda_produto.total_pedido.valor_descontos);
                                    pedidoBO.BP_VL_PROD = NumberUtilities.parseFloat(pedido_venda_produto.total_pedido.valor_mercadorias);
                                    pedidoBO.BP_DT_ULT_ALT = DateTime.Now;
                                    pedidoBO.BP_DT_EMISSAO = DateUtilities.Parse(pedido_venda_produto.cabecalho.data_previsao + " 00:00:00");
                                    pedidoBO.BP_DT_ENTREGA = DateUtilities.Parse(pedido_venda_produto.cabecalho.data_previsao + " 00:00:00");
                                    pedidoBO.BP_COD_FORMA_PGTO = pedido_venda_produto.informacoes_adicionais.codigo_conta_corrente;
                                    pedidoBO.BP_COD_COND_PGTO = pedido_venda_produto.cabecalho.codigo_parcela;
                                    pedidoBO.BP_PARCELAS = parcela;
                                    pedidoBO.BP_OBS = obs;
                                    pedidoBO.BP_PESO_LIQUIDO = NumberUtilities.parseFloat(pedido_venda_produto.frete.peso_liquido);
                                    pedidoBO.BP_PESO_BRUTO = NumberUtilities.parseFloat(pedido_venda_produto.frete.peso_bruto);
                                    pedidoBO.BP_VOLUMES = pedido_venda_produto.frete.quantidade_volumes;
                                    pedidoBO.BP_TOTAL_PEDIDO = NumberUtilities.parseFloat(pedido_venda_produto.total_pedido.valor_total_pedido);

                                    if (found)
                                    {
                                        ret = BusinessObjectManager.Update(pedidoBO);

                                        if (ret != null)
                                        {
                                            throw new Exception(ret.ToString());
                                        }
                                    }

                                    IEnumerable<PedidoItemBO> pedidoItemBOList = BusinessObjectManager.GetListByFilter<PedidoItemBO>($"BQ_FILIAL={Store} AND BQ_COD_PED='{cPed}'");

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

                        eventoBO.Status = statusEv;
                        eventoBO.StatusReason = statusMotivoEv;
                        eventoBO.StatusDetail = retornoEvento;

                        ret = BusinessObjectManager.Update(eventoBO);

                        if (ret != null)
                        {
                            throw new Exception(ret.ToString());
                        }

                        Thread.Sleep(2000);
                    }

                    catch (Exception ex)
                    {
                        LogApp(ex);
                    }
                }
            }
            catch (Exception ex)
            {

                Log(ex.Message);
            }

            LogApp($"SyncPedidosWebhook finalizado");
        }


        ///
        //Rotina antiga que inclui o pedido
        ///

        
        private void SyncIncluePedidoVenda()
        {
            Log("SyncIncluePedidoVenda iniciado...");

            try
            {
                OmieManager.AppKey = Parameters["PARAM_0001"];
                OmieManager.SecretKey = Parameters["PARAM_0002"];

                PedidoVendaProdutoSoapClient pedidoVendaProdutoSoapClient = OmieManager.GetPedidoVenda().GetSoapClient();

                String sql = "SELECT * ";
                sql += "FROM tbbp ";
                sql += "LEFT JOIN tban ON AN_FILIAL=BP_FILIAL AND AN_CODIGO=BP_COD_CLI_FOR ";
                sql += "WHERE BP_STATUS=@BP_STATUS ";
                sql += "AND BP_NUM_PED is null";

                DataTable dataTable1 = DataAccessManager.ExecuteDataTable(sql, new MySqlParameter[]{
                    new MySqlParameter("BP_STATUS", "01")
                    //new MySqlParameter("BP_STATUS", "06")
                });

                foreach (DataRow row1 in dataTable1.Rows)
                {
                    DataAccessManager.ExecuteScalar("UPDATE tbbp SET BP_STATUS_MOTIVO='Em processamento...' WHERE BP_CODIGO=@BP_CODIGO", new MySqlParameter[]{
                        new MySqlParameter("BP_CODIGO", row1["BP_CODIGO"])
                    });


                    string numeroPedido = StringUtilities.ToString(row1["BP_NUM_PED"]);

                    DateTime dataPrevisao = DateUtilities.Parse(row1["BP_DT_EMISSAO"]);

                    pvpConsultarResponse pvpConsultarResponse = new pvpConsultarResponse();

                    pedido_venda_produto pedido_venda_produto = new pedido_venda_produto();

                    //numeroPedido = "39290";
                    //
                    //Consultar pedido
                    //

                    bool pedidoEncontrado = false;

                    cabecalho cabecalho = new cabecalho();
                    long now = DateTime.Now.Ticks;
                    now += DateTime.Now.Ticks;

                    int seed = (int)(now & int.MaxValue);
                    Random random = new Random(seed);

                    int cIntegracao = random.Next();

                    cabecalho.codigo_pedido_integracao = StringUtilities.ToString(cIntegracao); //DateTime.Now.Ticks.ToString();  //StringUtilities.toString(row1["BP_CODIGO"]);

                    List<det> detList = new List<det>();

                    pvpConsultarRequest pvpConsultarRequest = new pvpConsultarRequest();

                    if (!string.IsNullOrWhiteSpace(numeroPedido))
                    {
                        continue;
                        pvpConsultarRequest.numero_pedido = numeroPedido;

                        try
                        {
                            //369650019
                            pvpConsultarResponse = pedidoVendaProdutoSoapClient.ConsultarPedido(pvpConsultarRequest);

                            pedido_venda_produto = pvpConsultarResponse.pedido_venda_produto;

                            if (pedido_venda_produto != null)
                            {
                                //cabecalho = pedido_venda_produto.cabecalho;

                                //cabecalho.numero_pedido = "";

                                //cabecalho.valor_desconto_pedido = 0;
                                //cabecalho.perc_desconto_pedidoSpecified = false;

                                //pedido_venda_produto.lista_parcelas = null;

                                //cabecalho = pedido_venda_produto.cabecalho;

                                cabecalho.numero_pedido = "";

                                cabecalho.valor_desconto_pedido = null;
                                cabecalho.valor_desconto_pedidoSpecified = false;
                                //cabecalho.tipo_desconto_pedido = "";

                                pedido_venda_produto.lista_parcelas = null;

                                List<det> dets = new List<det>(pedido_venda_produto.det);

                                foreach (det item in dets)
                                {
                                    produto produto = new produto();
                                    produto.codigo_produto = StringUtilities.ToString(item.produto.codigo_produto);
                                    produto.quantidadeSpecified = true;
                                    produto.quantidade = NumberUtilities.parseDecimal(item.produto.quantidade);
                                    produto.valor_unitarioSpecified = true;
                                    produto.valor_unitario = NumberUtilities.parseDecimal(item.produto.valor_unitario);
                                    produto.valor_desconto = null;
                                    produto.valor_descontoSpecified = false;

                                    det det = new det();

                                    ide ide = new ide();
                                    ide.codigo_item_integracao = item.ide.codigo_item_integracao;
                                    ide.codigo_item = item.ide.codigo_item;

                                    if (String.IsNullOrWhiteSpace(ide.codigo_item_integracao))
                                    {
                                        ide.codigo_item_integracao = produto.codigo_produto;
                                    }

                                    inf_adic inf_adic = new inf_adic();
                                    inf_adic.nao_gerar_financeiro = "N";
                                    inf_adic.nao_movimentar_estoque = "N";

                                    det.ide = ide;
                                    det.produto = produto;
                                    det.inf_adic = inf_adic;

                                    //observacao observacao = new observacao();
                                    //observacao.obs_item = StringUtilities.ToString(row2["BQ_OBS"]);

                                    //det.observacao = observacao;

                                    ide.acao_item = "E";

                                    det.ide = ide;

                                    //item.produto.tipo_desconto = "";
                                    //item.produto.percentual_desconto = 0;
                                    //item.produto.percentual_descontoSpecified = false;
                                    //item.produto.valor_desconto = 0;
                                    //item.produto.valor_descontoSpecified = false;

                                    detList.Add(det);
                                }

                                cabecalho.numero_pedido = pedido_venda_produto.cabecalho.numero_pedido;

                                pedidoEncontrado = true;
                            }

                        }
                        catch (Exception ex)
                        {
                            Log(ex);
                            if (ex.Message.Contains("Esta requisição já foi processada ou está sendo processada"))
                            {
                                continue;
                            }

                        }
                    }

                    cabecalho.codigo_cliente = StringUtilities.ToString(row1["BP_COD_CLI_FOR"]);
                    //cabecalho.data_previsao = DateTime.Today.ToString("dd/MM/yyyy");
                    cabecalho.data_previsao = dataPrevisao < DateTime.Today ? DateTime.Today.ToString("dd/MM/yyyy") : DateUtilities.parse(row1["BP_DT_EMISSAO"]).Value.ToString("dd/MM/yyyy");//"06/10/2022";DateUtilities.parse(row1["BP_DT_EMISSAO"]).Value.ToString("dd/MM/yyyy");
                    //cabecalho.etapa = etapa;
                    cabecalho.codigo_parcela = StringUtilities.ToString(row1["BP_COD_COND_PGTO"]);
                    //cabecalho.qtde_parcelas = "";
                    cabecalho.codigo_cenario_impostos = StringUtilities.ToString(row1["BP_TIPO_CAD"]).Equals("O") ? "1367804403" : "1360538014";

                    if (NumberUtilities.parseDecimal(row1["BP_VL_DESC"]) > 0)
                    {
                        cabecalho.valor_desconto_pedido = null;
                        cabecalho.valor_desconto_pedido = NumberUtilities.parseDecimal(row1["BP_VL_DESC"]);
                        cabecalho.valor_desconto_pedidoSpecified = true;
                        cabecalho.tipo_desconto_pedido = "V";
                    }

                    //
                    // informacoes adicionais
                    //
                    string numeroPedidoCliente = string.IsNullOrWhiteSpace(StringUtilities.ToString(row1["BP_PED_CLI"])) ? null : StringUtilities.ToString(row1["BP_PED_CLI"]);
                    informacoes_adicionais informacoes_adicionais = new informacoes_adicionais();
                    informacoes_adicionais.codigo_categoria = "1.01.01";
                    informacoes_adicionais.codigo_conta_corrente = StringUtilities.ToString(row1["BP_COD_FORMA_PGTO"]);
                    informacoes_adicionais.contato = StringUtilities.ToString(row1["AN_CONTATO"]);
                    informacoes_adicionais.utilizar_emails = StringUtilities.ToString(row1["AN_EMAIL"]);
                    informacoes_adicionais.dados_adicionais_nf = StringUtilities.ToString(row1["BP_OBS_NF"]);
                    informacoes_adicionais.codVend = StringUtilities.ToString(row1["BP_COD_COMP_VEND"]);
                    informacoes_adicionais.numero_pedido_cliente = numeroPedido; //string.IsNullOrWhiteSpace(StringUtilities.ToString(row1["BP_PED_CLI"])) ? null : StringUtilities.ToString(row1["BP_PED_CLI"]);
                    informacoes_adicionais.dados_adicionais_nf = numeroPedidoCliente != null ? $"Número do pedido do cliente: {numeroPedidoCliente}" : null;
                    //informacoes_adicionais.numero_pedido_cliente = "";

                    //
                    //
                    //
                    frete frete = new frete();
                    frete.codigo_transportadora = StringUtilities.ToString(row1["BP_COD_TRANSP"]);
                    frete.quantidade_volumes = StringUtilities.ToString(row1["BP_VOLUMES"]);

                    if (NumberUtilities.parseDecimal(row1["BP_VL_FRETE"]) > 0)
                    {
                        frete.valor_freteSpecified = true;
                        frete.valor_frete = NumberUtilities.parseDecimal(row1["BP_VL_FRETE"]);

                    }

                    if (!String.IsNullOrWhiteSpace(StringUtilities.ToString(row1["BP_TP_FRETE"])))
                    {
                        frete.modalidade = StringUtilities.ToString(row1["BP_TP_FRETE"]);
                    }

                    frete.modalidade = StringUtilities.ToString(row1["BP_TP_FRETE"]).Equals("9") ? "0" : String.IsNullOrWhiteSpace(StringUtilities.ToString(row1["BP_TP_FRETE"])) ? "0" : StringUtilities.ToString(row1["BP_TP_FRETE"]);


                    if (NumberUtilities.parseDecimal(row1["BP_VL_OUT_DESP"]) > 0)
                    {
                        frete.outras_despesas = NumberUtilities.parseDecimal(row1["BP_VL_OUT_DESP"]);
                        frete.outras_despesasSpecified = true;
                    }

                    frete.peso_liquidoSpecified = true;
                    frete.peso_liquido = NumberUtilities.parseDecimal(row1["BP_PESO_LIQUIDO"]);

                    frete.peso_brutoSpecified = true;
                    frete.peso_bruto = NumberUtilities.parseDecimal(row1["BP_PESO_BRUTO"]);


                    //
                    //
                    //
                    observacoes observacoes = new observacoes();
                    observacoes.obs_venda = numeroPedidoCliente != null ? $"{StringUtilities.ToString(row1["BP_OBS"])} - Pedido do Cliente:{numeroPedidoCliente}" : StringUtilities.ToString(row1["BP_OBS"]);

                    pedido_venda_produto_response pedido_venda_produto_response = new pedido_venda_produto_response();

                    try
                    {

                        List<det> detList2 = new List<det>();

                        DataTable dataTable2 = DataAccessManager.ExecuteDataTable("SELECT * FROM tbbq INNER JOIN esao ON ESAO_FILIAL=BQ_FILIAL AND ESAO_COD_PRO=BQ_COD_PRODUTO WHERE BQ_COD_PED=@BQ_COD_PED", new MySqlParameter[]{
                        new MySqlParameter("BQ_COD_PED", row1["BP_CODIGO"])
                        });

                        foreach (DataRow row2 in dataTable2.Rows)
                        {
                            produto produto = new produto();
                            produto.codigo_produto = StringUtilities.ToString(row2["ESAO_COD_PRO"]);
                            produto.quantidadeSpecified = true;
                            produto.quantidade = NumberUtilities.parseDecimal(row2["BQ_QTD_TOTAL"]);
                            produto.valor_unitarioSpecified = true;
                            produto.valor_unitario = NumberUtilities.parseDecimal(row2["BQ_PRC_UNIT"]);

                            if (produto.codigo_produto_integracao == null)
                            {
                                //produto.codigo_produto_integracao == StringUtilities.ToString(row2["ESAO_COD_PRO"]);
                            }

                            det det = new det();

                            ide ide = new ide();
                            ide.codigo_item_integracao = StringUtilities.ToString(row2["ESAO_COD_PRO"]) + StringUtilities.ToString(row2["BQ_ITEM"]); //BQ_ITEM

                            inf_adic inf_adic = new inf_adic();
                            inf_adic.nao_gerar_financeiro = "N";
                            inf_adic.nao_movimentar_estoque = "N";

                            det.ide = ide;
                            det.produto = produto;
                            det.inf_adic = inf_adic;

                            observacao observacao = new observacao();
                            observacao.obs_item = StringUtilities.ToString(row2["BQ_OBS"]);

                            det.observacao = observacao;

                            //if (pedidoEncontrado)
                            //{
                            //    det.ide.acao_item = "E";
                            //}

                            detList.Add(det);

                            //totalItens++;
                        }


                        //
                        //
                        //
                        //pedido_venda_produto pedido_venda_produto = new pedido_venda_produto();

                        //pedido_venda_produto.cabecalho.numero_pedido = null;

                        pedido_venda_produto.cabecalho = cabecalho;

                        //pedido_venda_produto.det = null;

                        pedido_venda_produto.det = detList.ToArray();


                        pedido_venda_produto.informacoes_adicionais = informacoes_adicionais;
                        //pedido_venda_produto.lista_parcelas = null;
                        pedido_venda_produto.frete = frete;

                        pedido_venda_produto.observacoes = observacoes;

                        //try
                        //{
                        //pedido_venda_produto_response pedido_venda_produto_response = new pedido_venda_produto_response();

                        if (!pedidoEncontrado)
                        {
                            pedido_venda_produto_response = pedidoVendaProdutoSoapClient.IncluirPedido(pedido_venda_produto);
                        }
                        else
                        {
                            pedido_venda_produto.cabecalho.numero_pedido = null;

                            pedido_venda_produto_response = pedidoVendaProdutoSoapClient.AlterarPedidoVenda(pedido_venda_produto);
                        }

                        //pedido_venda_produto_response pedido_venda_produto_response = pedidoVendaProdutoSoapClient.AlterarPedidoVenda(pedido_venda_produto);

                        if (!pedido_venda_produto_response.codigo_status.Equals("0"))
                        {
                            DataAccessManager.ExecuteScalar("" +
                                "UPDATE tbbp " +
                                "SET " +
                                "BP_STATUS='00', " +
                                "BP_STATUS_DATA=@BP_STATUS_DATA, " +
                                "BP_STATUS_MOTIVO='Falha no processamento " + pedido_venda_produto_response.descricao_status + "' " +
                                "WHERE BP_CODIGO=@BP_CODIGO",
                                new MySqlParameter[]{
                                    new MySqlParameter("BP_CODIGO", row1["BP_CODIGO"]),
                                    new MySqlParameter("BP_STATUS_DATA", DateTime.Today)
                                });

                            throw new Exception(pedido_venda_produto_response.descricao_status);
                        }

                        //pvpConsultarRequest 
                        pvpConsultarRequest = new pvpConsultarRequest();
                        pvpConsultarRequest.numero_pedido = StringUtilities.ToString(pedido_venda_produto_response.numero_pedido);

                        //pvpConsultarResponse 
                        pvpConsultarResponse = pedidoVendaProdutoSoapClient.ConsultarPedido(pvpConsultarRequest);

                        //pedido_venda_produto 
                        pedido_venda_produto = pvpConsultarResponse.pedido_venda_produto;

                        string parcela = "";
                        foreach (var parcelas in pedido_venda_produto.lista_parcelas.parcela)
                        {
                            string valor = StringUtilities.ToString(NumberUtilities.parseDecimal(parcelas.valor).ToString("N2"));

                            parcela = string.IsNullOrWhiteSpace(parcela) ?
                               $"Parcela: {parcelas.numero_parcela} - Vencimento: {parcelas.data_vencimento} - Valor: {valor}"
                               :
                               $"Parcela: {parcela};{parcelas.numero_parcela} - Vencimento: {parcelas.data_vencimento} - Valor: {valor}";

                            //parcela = string.IsNullOrWhiteSpace(parcela) ?
                            //    $"{parcelas.numero_parcela},{parcelas.data_vencimento},{parcelas.valor}"
                            //    :
                            //    $"{parcela};{parcelas.numero_parcela},{parcelas.data_vencimento},{parcelas.valor}";


                        }
                        #region update
                        DataAccessManager.ExecuteScalar("" +
                            "UPDATE tbbp " +
                            "SET " +
                                "BP_NUM_PED=@BP_NUM_PED, " +
                                "BP_STATUS='02', " +
                                "BP_COD_CENARIO_IMP=@BP_COD_CENARIO_IMP," +
                                "BP_VL_OUT_DESP=@BP_VL_OUT_DESP," +
                                "BP_VL_IPI=@BP_VL_IPI," +
                                "BP_VL_ST=@BP_VL_ST," +
                                "BP_TP_FRETE=@BP_TP_FRETE," +
                                "BP_VL_DESC=@BP_VL_DESC, " +
                                "BP_VL_PROD=@BP_VL_PROD, " +
                                "BP_DT_ULT_ALT=@BP_DT_ULT_ALT, " +
                                "BP_DT_ENTREGA=@BP_DT_ENTREGA, " +
                                "BP_PARCELAS=@BP_PARCELAS, " +
                                "BP_TOTAL_PEDIDO=@BP_TOTAL_PEDIDO, " +
                                "BP_STATUS_DATA=@BP_STATUS_DATA, " +
                                "BP_STATUS_MOTIVO='Pedido processado com sucesso' " +

                            "WHERE BP_CODIGO=@BP_CODIGO",

                                new MySqlParameter[]{
                                new MySqlParameter("BP_CODIGO", row1["BP_CODIGO"]),
                                new MySqlParameter("BP_NUM_PED", NumberUtilities.parseInt(pedido_venda_produto_response.numero_pedido)),

                                new MySqlParameter("BP_COD_CENARIO_IMP", pedido_venda_produto.cabecalho.codigo_cenario_impostos),
                                new MySqlParameter("BP_VL_OUT_DESP", pedido_venda_produto.frete.outras_despesas),
                                new MySqlParameter("BP_VL_IPI",pedido_venda_produto.total_pedido.valor_IPI),
                                new MySqlParameter("BP_VL_ST", pedido_venda_produto.total_pedido.valor_st),
                                new MySqlParameter("BP_TP_FRETE", pedido_venda_produto.frete.modalidade),
                                new MySqlParameter("BP_VL_DESC", pedido_venda_produto.total_pedido.valor_descontos),
                                new MySqlParameter("BP_VL_PROD",NumberUtilities.parseFloat(pedido_venda_produto.total_pedido.valor_mercadorias)),
                                new MySqlParameter("BP_DT_ULT_ALT", DateTime.Now),
                                 new MySqlParameter("BP_DT_ENTREGA", DateUtilities.parse(pedido_venda_produto.cabecalho.data_previsao).Value.ToString("yyyy-MM-dd")),
                                 new MySqlParameter("BP_PARCELAS", parcela),
                                 new MySqlParameter("BP_TOTAL_PEDIDO", NumberUtilities.parseFloat(pedido_venda_produto.total_pedido.valor_total_pedido)),

                                new MySqlParameter("BP_STATUS_DATA", DateTime.Today)
                            });

                        #endregion
                    }
                    catch (Exception ex1)
                    {
                        if (ex1.Message.Contains("ERROR: Pedido já cadastrado"))
                        {
                            DataAccessManager.ExecuteScalar("" +
                                "UPDATE tbbp " +
                                "SET " +
                                "BP_STATUS='02', " +
                                "BP_STATUS_DATA=@BP_STATUS_DATA, " +
                                "BP_STATUS_MOTIVO='Pedido processado com sucesso' " +
                                "WHERE BP_CODIGO=@BP_CODIGO",
                                new MySqlParameter[]{
                                    new MySqlParameter("BP_CODIGO", row1["BP_CODIGO"]),
                                    new MySqlParameter("BP_STATUS_DATA", DateTime.Today)
                                });
                        }
                        else
                        {
                            DataAccessManager.ExecuteScalar("" +
                            "UPDATE tbbp " +
                            "SET " +
                            //DataAccessManager.ExecuteScalar("UPDATE " +
                            //    "tbbp SET " +
                                "BP_STATUS='00', " +
                                "BP_STATUS_DATA=@BP_STATUS_DATA, " +
                                "BP_STATUS_MOTIVO='Falha no processamento " + ex1.Message.ToString() + // JsonSerializer.Serialize(ex1.Message) + 
                                "' WHERE BP_CODIGO=@BP_CODIGO",
                                new MySqlParameter[]{
                                new MySqlParameter("BP_CODIGO", row1["BP_CODIGO"]),
                                new MySqlParameter("BP_STATUS_DATA", DateTime.Today)
                            });
                        }
                    }
                }
            }
            catch (Exception ex)
            {
                Log(ex.Message.ToString());
            }

            Log("SyncIncluePedidoVenda finalizado");
        }



        //
        //
        //

        
        private void SyncMonitoraPedidoVenda()
        {
            Log("SyncMonitoraPedidoVenda iniciado...");

            try
            {
                OmieManager.AppKey = Parameters["PARAM_0001"];
                OmieManager.SecretKey = Parameters["PARAM_0002"];

                PedidoVendaProdutoSoapClient pedidoVendaProdutoSoapClient = OmieManager.GetPedidoVenda().GetSoapClient();

                //
                // 00 - Em aberto, 01 - Finalizado, 02 - Processado, 03 - Aguardando Faturamento, 04 - Entregue e Faturado
                //
                String sql = "SELECT BP_CODIGO, BP_NUM_PED, BP_STATUS_MOTIVO, BP_STATUS, BP_STATUS_DATA, BP_TIPO_CAD ";
                sql += "FROM tbbp ";
                sql += "LEFT JOIN tban ON AN_FILIAL=BP_FILIAL AND AN_CODIGO=BP_COD_CLI_FOR ";
                //sql += "WHERE BP_STATUS NOT IN('00', '01', '04')";
                sql += "WHERE BP_STATUS IN('03')";
                //sql += "WHERE BP_STATUS NOT IN('00') OR BP_STATUS NOT IN('01')";
                //sql += "WHERE BP_STATUS NOT IN('04')";
                //sql += "AND BP_STATUS NOT IN('99')";
                //sql += "WHERE BP_NUM_PED = '38559'";

                DataTable dataTable1 = DataAccessManager.ExecuteDataTable(sql, null);

                foreach (DataRow row1 in dataTable1.Rows)
                {
                    String cPed = StringUtilities.ToString(row1["BP_CODIGO"]);
                    String status = StringUtilities.ToString(row1["BP_STATUS"]);
                    String statusMotivo = StringUtilities.ToString(row1["BP_STATUS_MOTIVO"]);
                    String tipoCad = StringUtilities.ToString(row1["BP_TIPO_CAD"]);
                    Object statusData = row1["BP_STATUS_DATA"];

                    if (cPed.Equals("40373"))
                    {
                        string aqui2 = "";
                        //continue;
                    }

                    //
                    //
                    //
                    try
                    {
                        pvpConsultarRequest pvpConsultarRequest = new pvpConsultarRequest();
                        pvpConsultarRequest.numero_pedido = StringUtilities.ToString(row1["BP_NUM_PED"]);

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
                        else
                        {
                            string AQUI = "";
                        }

                        //DataAccessManager.ExecuteScalar("" +
                        //    "UPDATE " +
                        //    "tbbp SET BP_STATUS=@BP_STATUS, BP_STATUS_MOTIVO=@BP_STATUS_MOTIVO, BP_STATUS_DATA=@BP_STATUS_DATA,BP_OBS_NF=@BP_OBS_NF WHERE BP_CODIGO=@BP_CODIGO",
                        //    new MySqlParameter[]{
                        //    new MySqlParameter("BP_STATUS", status),
                        //    new MySqlParameter("BP_STATUS_MOTIVO", statusMotivo + "teste"),
                        //    new MySqlParameter("BP_STATUS_DATA", statusData),
                        //    new MySqlParameter("BP_OBS_NF", "teste"),
                        //    new MySqlParameter("BP_CODIGO", cPed)
                        //});

                        //
                        //Parcelas
                        //

                        //ParcelasSoapClient parcelasSoapClient = new ParcelasSoapClient();

                        //List<Khronus.Framework.Integration.Omie.PedidoVendaProduto.parcela[]> parcelas1 = new List<Khronus.Framework.Integration.Omie.PedidoVendaProduto.parcela[]>();

                        //parcelas1 = pedido_venda_produto.lista_parcelas;

                        //Khronus.Framework.Integration.Omie.PedidoVendaProduto.parcela[] parcelas = new Khronus.Framework.Integration.Omie.PedidoVendaProduto.parcela[] { pedido_venda_produto.lista_parcelas};

                        //string listaParcelas = StringUtilities.ToString(pedido_venda_produto.lista_parcelas);

                        string parcela = "";
                        foreach (var parcelas in pedido_venda_produto.lista_parcelas.parcela)
                        {

                            //string valor = StringUtilities.ToString(parcelas.valor).Replace(",", ".");

                            //parcela = string.IsNullOrWhiteSpace(parcela) ?
                            //    $"{parcelas.numero_parcela},{parcelas.data_vencimento},{valor}"
                            //    :
                            //    $"{parcela};{parcelas.numero_parcela},{parcelas.data_vencimento},{valor}";

                            //string valor = StringUtilities.ToString(Math.Round(NumberUtilities.parseDecimal(parcelas.valor),2)).Replace(",", ".");

                            string valor = StringUtilities.ToString(NumberUtilities.parseDecimal(parcelas.valor).ToString("N2"));

                            parcela = string.IsNullOrWhiteSpace(parcela) ?
                                $"Parcela: {parcelas.numero_parcela} - Vencimento: {parcelas.data_vencimento} - Valor: {valor}"
                                :
                                $"{parcela}; Parcela: {parcelas.numero_parcela} - Vencimento: {parcelas.data_vencimento} - Valor: {valor}";

                        }

                        //if (cPed.Equals("38559"))
                        //{
                        //    string aqui2 = "";
                        //}

                        string obs = pedido_venda_produto.observacoes == null ? null : pedido_venda_produto.observacoes.obs_venda;

                        object ret = DataAccessManager.ExecuteScalar("" +
                            "UPDATE tbbp " +
                            "SET " +
                            "BP_STATUS=@BP_STATUS, " +
                            "BP_STATUS_MOTIVO=@BP_STATUS_MOTIVO, " +
                            "BP_STATUS_DATA=@BP_STATUS_DATA, " +

                                //"BP_NUM_PED=@BP_NUM_PED, " +

                                "BP_COD_CENARIO_IMP=@BP_COD_CENARIO_IMP," +
                                "BP_VL_OUT_DESP=@BP_VL_OUT_DESP," +
                                "BP_VL_IPI=@BP_VL_IPI," +
                                "BP_VL_ST=@BP_VL_ST," +
                                "BP_TP_FRETE=@BP_TP_FRETE," +
                                "BP_VL_DESC=@BP_VL_DESC, " +
                                "BP_VL_PROD=@BP_VL_PROD, " +
                                "BP_DT_ULT_ALT=@BP_DT_ULT_ALT, " +
                                "BP_DT_ENTREGA=@BP_DT_ENTREGA, " +
                                "BP_COD_FORMA_PGTO=@BP_COD_FORMA_PGTO, " +
                                "BP_COD_COND_PGTO=@BP_COD_COND_PGTO," +
                                "BP_PARCELAS=@BP_PARCELAS, " +
                                "BP_OBS=@BP_OBS, " +
                                "BP_PESO_LIQUIDO=@BP_PESO_LIQUIDO, " +
                                "BP_PESO_BRUTO=@BP_PESO_BRUTO, " +
                                "BP_VOLUMES=@BP_VOLUMES, " +
                                "BP_TOTAL_PEDIDO=@BP_TOTAL_PEDIDO " +

                                "WHERE BP_CODIGO=@BP_CODIGO",

                                new MySqlParameter[]{
                                 new MySqlParameter("BP_CODIGO", cPed),
                                 new MySqlParameter("BP_STATUS", status),
                                 new MySqlParameter("BP_STATUS_MOTIVO",statusMotivo),
                                 new MySqlParameter("BP_STATUS_DATA", DateTime.Today),
                                 //new MySqlParameter("BP_NUM_PED", NumberUtilities.parseInt(pedido_venda_produto_response.numero_pedido)),

                                 new MySqlParameter("BP_COD_CENARIO_IMP", pedido_venda_produto.cabecalho.codigo_cenario_impostos),
                                 new MySqlParameter("BP_VL_OUT_DESP", pedido_venda_produto.frete.outras_despesas),
                                 new MySqlParameter("BP_VL_FRETE", pedido_venda_produto.frete.valor_frete),
                                 new MySqlParameter("BP_VL_IPI",pedido_venda_produto.total_pedido.valor_IPI),
                                 new MySqlParameter("BP_VL_ST", pedido_venda_produto.total_pedido.valor_st),
                                  new MySqlParameter("BP_TP_FRETE", pedido_venda_produto.frete.modalidade),
                                 new MySqlParameter("BP_VL_DESC", pedido_venda_produto.total_pedido.valor_descontos),
                                 new MySqlParameter("BP_VL_PROD",NumberUtilities.parseFloat(pedido_venda_produto.total_pedido.valor_mercadorias)),
                                 new MySqlParameter("BP_DT_ULT_ALT", DateTime.Now),
                                 new MySqlParameter("BP_DT_ENTREGA", DateUtilities.parse(pedido_venda_produto.cabecalho.data_previsao).Value.ToString("yyyy-MM-dd")),
                                 new MySqlParameter("BP_COD_FORMA_PGTO", pedido_venda_produto.informacoes_adicionais.codigo_conta_corrente),
                                 new MySqlParameter("BP_COD_COND_PGTO", pedido_venda_produto.cabecalho.codigo_parcela),
                                 new MySqlParameter("BP_PARCELAS", parcela),
                                 new MySqlParameter("BP_OBS", obs),
                                 new MySqlParameter("BP_PESO_LIQUIDO", pedido_venda_produto.frete.peso_liquido),
                                 new MySqlParameter("BP_PESO_BRUTO", pedido_venda_produto.frete.peso_bruto),
                                 new MySqlParameter("BP_VOLUMES", pedido_venda_produto.frete.quantidade_volumes),
                                 new MySqlParameter("BP_TOTAL_PEDIDO", NumberUtilities.parseFloat(pedido_venda_produto.total_pedido.valor_total_pedido))
                            });

                        int sequencia = 1;

                        //
                        //Devo consultar o item a ser editado
                        //
                        sql = "DELETE ";
                        sql += "FROM tbbq ";
                        sql += "WHERE BQ_FILIAL=@BQ_FILIAL AND BQ_COD_PED=@BQ_COD_PED";

                        DataTable dataTable = DataAccessManager.ExecuteDataTable(sql, new MySqlParameter[]{
                                new MySqlParameter("BQ_FILIAL", Store),
                                new MySqlParameter("BQ_COD_PED", cPed)
                            });

                        //if (NumberUtilities.parseInt(dataTable.Rows[0][0]) > 0)
                        //{
                        //    string AQUI = "";
                        //}

                        //
                        //Atualiza itens
                        //
                        foreach (var item in pedido_venda_produto.det)
                        {

                            sql = "SELECT ";
                            sql += "COUNT(*) ";
                            sql += "FROM tbbq ";
                            sql += "WHERE BQ_FILIAL=@BQ_FILIAL AND BQ_COD_PRODUTO=@BQ_COD_PRODUTO AND BQ_COD_PED=@BQ_COD_PED";

                            dataTable = DataAccessManager.ExecuteDataTable(sql, new MySqlParameter[]{
                            new MySqlParameter("BQ_FILIAL", 12),
                            new MySqlParameter("BQ_COD_PRODUTO", item.produto.codigo_produto),
                            new MySqlParameter("BQ_COD_PED", cPed),
                            });

                            if (NumberUtilities.parseInt(dataTable.Rows[0][0]) > 0)
                            {
                                ret = DataAccessManager.ExecuteScalar("" +

                                       "UPDATE tbbq " +
                                       "SET " +
                                       "BQ_ITEM=@BQ_ITEM, " +
                                       "BQ_SEQ=@BQ_SEQ, " +
                                       "BQ_DESCRICAO=@BQ_DESCRICAO, " +
                                       "BQ_QTD_TOTAL=@BQ_QTD_TOTAL, " +
                                       "BQ_PRC_UNIT=@BQ_PRC_UNIT, " +
                                       "BQ_VL_IPI=@BQ_VL_IPI," +
                                       "BQ_PERC_IPI=@BQ_PERC_IPI," +
                                       "BQ_VL_ST=@BQ_VL_ST," +
                                       "BQ_PERC_ST=@BQ_PERC_ST," +
                                       "BQ_PRC_TOTAL=@BQ_PRC_TOTAL," +
                                       "BQ_DESCONTO_VALOR=@BQ_DESCONTO_VALOR," +
                                       "BQ_OBS=@BQ_OBS," +
                                       "BQ_COD_NCM=@BQ_COD_NCM," +
                                       "BQ_COD_UNID_MEDIDA=@BQ_COD_UNID_MEDIDA, " +
                                       "BQ_PESO_LIQUIDO=@BQ_PESO_LIQUIDO, " +
                                       "BQ_PESO_BRUTO=@BQ_PESO_BRUTO " +

                                       "WHERE BQ_COD_PRODUTO=@BQ_COD_PRODUTO AND BQ_COD_PED=@BQ_COD_PED",

                                       new MySqlParameter[]{
                                            new MySqlParameter("BQ_COD_PRODUTO", item.produto.codigo_produto),
                                            new MySqlParameter("BQ_COD_PED", cPed),
                                            new MySqlParameter("BQ_ITEM", sequencia),
                                            new MySqlParameter("BQ_SEQ", sequencia),
                                            new MySqlParameter("BQ_DESCRICAO", item.produto.descricao),
                                            new MySqlParameter("BQ_QTD_TOTAL",item.produto.quantidade),
                                            new MySqlParameter("BQ_PRC_UNIT", item.produto.valor_unitario),
                                            new MySqlParameter("BQ_VL_IPI", item.imposto.ipi.valor_ipi),
                                            new MySqlParameter("BQ_PERC_IPI", item.imposto.ipi.aliq_ipi),
                                            new MySqlParameter("BQ_VL_ST", item.imposto.icms_st.valor_icms_st),
                                            new MySqlParameter("BQ_PERC_ST", item.imposto.icms_st.aliq_icms_st),
                                            new MySqlParameter("BQ_PRC_TOTAL", item.produto.valor_total),
                                            new MySqlParameter("BQ_DESCONTO_VALOR",item.produto.valor_desconto),
                                            new MySqlParameter("BQ_OBS",item.observacao.obs_item),
                                            new MySqlParameter("BQ_COD_NCM", item.produto.ncm),
                                            new MySqlParameter("BQ_COD_UNID_MEDIDA", item.produto.unidade),
                                            new MySqlParameter("BQ_PESO_LIQUIDO", item.inf_adic.peso_liquido),
                                            new MySqlParameter("BQ_PESO_BRUTO", item.inf_adic.peso_bruto)
                                        });
                            }
                            else
                            {
                                sql = "INSERT INTO tbbq( ";
                                sql += "BQ_FILIAL, ";
                                sql += "BQ_COD_PED, ";
                                sql += "BQ_TIPO_CAD, ";
                                sql += "BQ_ITEM, ";
                                sql += "BQ_SEQ, ";
                                sql += "BQ_COD_PRODUTO, ";
                                sql += "BQ_DESCRICAO, ";
                                sql += "BQ_QTD_TOTAL, ";
                                sql += "BQ_PRC_UNIT, ";
                                sql += "BQ_PERC_IPI, ";
                                sql += "BQ_VL_IPI, ";
                                sql += "BQ_PERC_ST, ";
                                sql += "BQ_VL_ST, ";
                                sql += "BQ_PRC_TOTAL, ";
                                sql += "BQ_DESCONTO_VALOR, ";
                                sql += "BQ_OBS, ";
                                sql += "BQ_COD_UNID_MEDIDA, ";
                                sql += "BQ_COD_NCM, ";
                                sql += "BQ_PESO_LIQUIDO, ";
                                sql += "BQ_PESO_BRUTO ";
                                sql += ") values (";
                                sql += "@BQ_FILIAL, ";
                                sql += "@BQ_COD_PED, ";
                                sql += "@BQ_TIPO_CAD, ";
                                sql += "@BQ_ITEM, ";
                                sql += "@BQ_SEQ, ";
                                sql += "@BQ_COD_PRODUTO, ";
                                sql += "@BQ_DESCRICAO, ";
                                sql += "@BQ_QTD_TOTAL, ";
                                sql += "@BQ_PRC_UNIT, ";
                                sql += "@BQ_PERC_IPI, ";
                                sql += "@BQ_VL_IPI, ";
                                sql += "@BQ_PERC_ST, ";
                                sql += "@BQ_VL_ST, ";
                                sql += "@BQ_PRC_TOTAL, ";
                                sql += "@BQ_DESCONTO_VALOR, ";
                                sql += "@BQ_OBS, ";
                                sql += "@BQ_COD_UNID_MEDIDA, ";
                                sql += "@BQ_COD_NCM, ";
                                sql += "@BQ_PESO_LIQUIDO, ";
                                sql += "@BQ_PESO_BRUTO ";
                                sql += ") ";

                                ret = DataAccessManager.ExecuteNonQuery(sql, new MySqlParameter[]{
                                            //new MySqlParameter("ESAO_ID", Guid.NewGuid().ToString()),
                                            new MySqlParameter("BQ_FILIAL",NumberUtilities.parseInt(Store)),
                                            new MySqlParameter("BQ_COD_PED", cPed),
                                            new MySqlParameter("BQ_TIPO_CAD", tipoCad),
                                             new MySqlParameter("BQ_ITEM", sequencia),
                                             new MySqlParameter("BQ_SEQ", sequencia),
                                            new MySqlParameter("BQ_COD_PRODUTO", item.produto.codigo_produto),
                                            new MySqlParameter("BQ_DESCRICAO", item.produto.descricao),
                                            new MySqlParameter("BQ_QTD_TOTAL",item.produto.quantidade),
                                            new MySqlParameter("BQ_PRC_UNIT", item.produto.valor_unitario),
                                            new MySqlParameter("BQ_VL_IPI", item.imposto.ipi.valor_ipi),
                                            new MySqlParameter("BQ_PERC_IPI", item.imposto.ipi.aliq_ipi),
                                            new MySqlParameter("BQ_VL_ST", item.imposto.icms_st.valor_icms_st),
                                            new MySqlParameter("BQ_PERC_ST", item.imposto.icms_st.aliq_icms_st),
                                            new MySqlParameter("BQ_PRC_TOTAL", item.produto.valor_total),
                                            new MySqlParameter("BQ_DESCONTO_VALOR",item.produto.valor_desconto),
                                            new MySqlParameter("BQ_OBS",item.observacao.obs_item),
                                            new MySqlParameter("BQ_COD_NCM", item.produto.ncm),
                                            new MySqlParameter("BQ_COD_UNID_MEDIDA", item.produto.unidade),
                                            new MySqlParameter("BQ_PESO_LIQUIDO", item.inf_adic.peso_liquido),
                                            new MySqlParameter("BQ_PESO_BRUTO", item.inf_adic.peso_bruto)
                                        });

                                if (ret != null)
                                {
                                    throw new Exception(ret.ToString());
                                }
                            }

                            sequencia++;
                        }

                        ////
                        ////Consultar os itens do pedido
                        ////
                        //pvpConsultarRequest pvpConsultarRequest = new pvpConsultarRequest();
                        //pvpConsultarRequest.numero_pedido = StringUtilities.ToString(row1["BP_NUM_PED"]);

                        //pvpConsultarResponse pvpConsultarResponse = pedidoVendaProdutoSoapClient.ConsultarPedido(pvpConsultarRequest);

                        //pedido_venda_produto pedido_venda_produto = pvpConsultarResponse.pedido_venda_produto;

                    }
                    catch (Exception ex)
                    {
                        if (ex.Message.Contains("ERROR: Pedido não cadastrado para o Número"))
                        {
                            status = "00";
                            statusMotivo = "Aberto";
                            statusData = DateTime.Today;

                            DataAccessManager.ExecuteScalar("UPDATE tbbp SET BP_NUM_PED=@BP_NUM_PED, BP_STATUS=@BP_STATUS, BP_STATUS_MOTIVO=@BP_STATUS_MOTIVO, BP_STATUS_DATA=@BP_STATUS_DATA WHERE BP_CODIGO=@BP_CODIGO", new MySqlParameter[]{
                                new MySqlParameter("BP_STATUS", status),
                                new MySqlParameter("BP_NUM_PED", null),
                                new MySqlParameter("BP_STATUS_MOTIVO", statusMotivo),
                                new MySqlParameter("BP_STATUS_DATA", statusData),
                                new MySqlParameter("BP_CODIGO", cPed)
                            });
                        }
                    }

                    string aqui = "";

                    Thread.Sleep(2000);
                }
            }
            catch (Exception ex)
            {
                Log(ex.Message.ToString());
            }

            Log("SyncMonitoraPedidoVenda finalizado");
        }

        //
        //Backup 09/12/2022
        //

        
        private void SyncAlteraIncluiPedidoVenda()
        {
            Log("SyncAlteraIncluiPedidoVenda iniciado...");

            try
            {
                OmieManager.AppKey = Parameters["PARAM_0001"];
                OmieManager.SecretKey = Parameters["PARAM_0002"];

                PedidoVendaProdutoSoapClient pedidoVendaProdutoSoapClient = OmieManager.GetPedidoVenda().GetSoapClient();

                IEnumerable<PedidoBO> pedidoListBO = BusinessObjectManager.GetListByFilter<PedidoBO>($"BP_FILIAL={Store} AND BP_STATUS='01'");

                foreach (PedidoBO pedidoBO in pedidoListBO)
                {

                    pedido_venda_produto_response pedido_venda_produto_response = new pedido_venda_produto_response();

                    object ret = null;
                    string status = pedidoBO.BP_STATUS;
                    string statusMotivo = pedidoBO.BP_STATUS_MOTIVO;

                    string numeroPedido = StringUtilities.ToString(pedidoBO.BP_NUM_PED);
                    string cPed = StringUtilities.ToString(pedidoBO.BP_CODIGO);

                    DateTime dataPrevisao = DateUtilities.Parse(pedidoBO.BP_DT_EMISSAO);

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

                        cabecalho.codigo_pedido_integracao = StringUtilities.ToString(cIntegracao);

                        List<det> detList = new List<det>();

                        pvpConsultarRequest pvpConsultarRequest = new pvpConsultarRequest();

                        if (!string.IsNullOrWhiteSpace(numeroPedido))
                        {
                            pvpConsultarRequest.numero_pedido = numeroPedido;

                            pvpConsultarResponse = pedidoVendaProdutoSoapClient.ConsultarPedido(pvpConsultarRequest);

                            pedido_venda_produto = pvpConsultarResponse.pedido_venda_produto;

                            if (pedido_venda_produto != null)
                            {
                                cabecalho = pedido_venda_produto.cabecalho;

                                string etapaPedido = cabecalho.etapa;

                                if (etapaPedido.Equals("60"))
                                {
                                    throw new DiscardedEventException(etapaPedido);
                                }
                                //10, 20, 30, 40, 50, 70 ou 80
                                //

                                DateTime dataPrevisaoOmie = DateUtilities.Parse(pedido_venda_produto.cabecalho.data_previsao + " 00:00:00");

                                //atualiza a data das parcelas
                                //
                                if (dataPrevisaoOmie != dataPrevisao)
                                {
                                    if (StringUtilities.ToString(pedidoBO.BP_COD_COND_PGTO).Equals(pedido_venda_produto.cabecalho.codigo_parcela))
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

                                        Thread.Sleep(1000 * 60);

                                        pvpConsultarResponse = pedidoVendaProdutoSoapClient.ConsultarPedido(pvpConsultarRequest);

                                        pedido_venda_produto = pvpConsultarResponse.pedido_venda_produto;

                                        Thread.Sleep(1000 * 60);
                                    }

                                }

                                cabecalho.data_previsao = dataPrevisao.ToString("dd/MM/yyyy");
                                cabecalho.numero_pedido = "";
                                cabecalho.qtde_parcelas = null;

                                cabecalho.valor_desconto_pedido = null;
                                cabecalho.valor_desconto_pedidoSpecified = false;

                                pedido_venda_produto.total_pedido.valor_descontos = null;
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

                                if (pedido_venda_produto.det != null)
                                {
                                    List<det> dets = new List<det>(pedido_venda_produto.det);

                                    foreach (det item in dets)
                                    {
                                        produto produto = new produto();
                                        produto.codigo_produto = StringUtilities.ToString(item.produto.codigo_produto);
                                        produto.quantidadeSpecified = true;
                                        produto.quantidade = NumberUtilities.parseDecimal(item.produto.quantidade);
                                        produto.valor_unitarioSpecified = true;
                                        produto.valor_unitario = NumberUtilities.parseDecimal(item.produto.valor_unitario);
                                        produto.valor_desconto = 0;
                                        produto.valor_descontoSpecified = false;
                                        //produto.tipo_desconto = "";
                                        produto.percentual_desconto = 0;
                                        produto.percentual_descontoSpecified = false;
                                        produto.valor_total = 0;
                                        produto.valor_totalSpecified = false;

                                        det det = new det();

                                        ide ide = new ide();
                                        ide.codigo_item_integracao = item.ide.codigo_item_integracao;
                                        ide.codigo_item = item.ide.codigo_item;

                                        imposto imposto = new imposto();
                                        imposto.icms = null;
                                        imposto.icms_st = null;


                                        if (String.IsNullOrWhiteSpace(ide.codigo_item_integracao))
                                        {
                                            ide.codigo_item_integracao = produto.codigo_produto;
                                        }

                                        inf_adic inf_adic = new inf_adic();
                                        inf_adic.nao_gerar_financeiro = "N";
                                        inf_adic.nao_movimentar_estoque = "N";

                                        det.ide = ide;
                                        det.produto = produto;
                                        det.inf_adic = inf_adic;
                                        det.imposto = imposto;

                                        ide.acao_item = "E";

                                        det.ide = ide;

                                        detList.Add(det);
                                    }
                                }
                                pedidoEncontrado = true;
                            }
                        }

                        cabecalho.codigo_cliente = StringUtilities.ToString(pedidoBO.BP_COD_CLI_FOR);
                        //cabecalho.data_previsao = DateUtilities.parse(pedidoBO.BP_DT_EMISSAO).Value.ToString("dd/MM/yyyy");

                        cabecalho.data_previsao = dataPrevisao.ToString("dd/MM/yyyy");

                        cabecalho.codigo_parcela = StringUtilities.ToString(pedidoBO.BP_COD_COND_PGTO);
                        cabecalho.codigo_cenario_impostos = StringUtilities.ToString(pedidoBO.BP_TIPO_CAD).Equals("O") ? "1367804403" : "1360538014";

                        cabecalho.valor_desconto_pedido = 0;
                        cabecalho.valor_desconto_pedidoSpecified = true;

                        if (NumberUtilities.parseDecimal(pedidoBO.BP_VL_DESC) > 0)
                        {
                            //cabecalho.valor_desconto_pedido = null;
                            cabecalho.valor_desconto_pedido = NumberUtilities.parseDecimal(pedidoBO.BP_VL_DESC);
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
                        string numeroPedidoCliente = string.IsNullOrWhiteSpace(StringUtilities.ToString(pedidoBO.BP_PED_CLI)) ? null : StringUtilities.ToString(pedidoBO.BP_PED_CLI);
                        informacoes_adicionais informacoes_adicionais = new informacoes_adicionais();
                        informacoes_adicionais.codigo_categoria = "1.01.01";
                        informacoes_adicionais.codigo_conta_corrente = StringUtilities.ToString(pedidoBO.BP_COD_FORMA_PGTO);
                        informacoes_adicionais.contato = StringUtilities.ToString(parceiroBO.Contato);
                        informacoes_adicionais.utilizar_emails = StringUtilities.ToString(parceiroBO.Email);
                        //informacoes_adicionais.dados_adicionais_nf = StringUtilities.ToString(pedidoBO.BP_OBS_NF);
                        informacoes_adicionais.codVend = StringUtilities.ToString(pedidoBO.BP_COD_COMP_VEND);
                        informacoes_adicionais.numero_pedido_cliente = pedidoBO.BP_PED_CLI;

                        string observacoesNota = $" Número do pedido do cliente: {numeroPedidoCliente}";

                        informacoes_adicionais.dados_adicionais_nf = numeroPedidoCliente != null ? StringUtilities.ToString(pedidoBO.BP_OBS_NF).Replace(observacoesNota, "") + $" Número do pedido do cliente: {numeroPedidoCliente}" : StringUtilities.ToString(pedidoBO.BP_OBS_NF);

                        frete frete = new frete();
                        frete.codigo_transportadora = StringUtilities.ToString(pedidoBO.BP_COD_TRANSP);
                        frete.quantidade_volumes = StringUtilities.ToString(pedidoBO.BP_VOLUMES);


                        frete.valor_frete = 0;
                        frete.valor_freteSpecified = true;

                        if (NumberUtilities.parseDecimal(pedidoBO.BP_VL_FRETE) > 0)
                        {
                            frete.valor_freteSpecified = true;
                            frete.valor_frete = NumberUtilities.parseDecimal(pedidoBO.BP_VL_FRETE);
                        }

                        if (!String.IsNullOrWhiteSpace(StringUtilities.ToString(pedidoBO.BP_TP_FRETE)))
                        {
                            frete.modalidade = StringUtilities.ToString(pedidoBO.BP_TP_FRETE);
                        }

                        frete.modalidade = StringUtilities.ToString(pedidoBO.BP_TP_FRETE).Equals("9") ? "0"
                                        : String.IsNullOrWhiteSpace(StringUtilities.ToString(pedidoBO.BP_TP_FRETE)) ? "0"
                                        : StringUtilities.ToString(pedidoBO.BP_TP_FRETE);


                        frete.outras_despesas = 0;
                        frete.outras_despesasSpecified = true;

                        if (NumberUtilities.parseDecimal(pedidoBO.BP_VL_OUT_DESP) > 0)
                        {
                            frete.outras_despesas = NumberUtilities.parseDecimal(pedidoBO.BP_VL_OUT_DESP);
                            frete.outras_despesasSpecified = true;
                        }

                        frete.peso_liquidoSpecified = true;
                        frete.peso_liquido = NumberUtilities.parseDecimal(pedidoBO.BP_PESO_LIQUIDO);

                        frete.peso_brutoSpecified = true;
                        frete.peso_bruto = NumberUtilities.parseDecimal(pedidoBO.BP_PESO_BRUTO);

                        List<det> detList2 = new List<det>();

                        DataTable dataTable2 = DataAccessManager.ExecuteDataTable("SELECT * FROM tbbq INNER JOIN esao ON ESAO_FILIAL=BQ_FILIAL AND ESAO_COD_PRO=BQ_COD_PRODUTO WHERE BQ_COD_PED=@BQ_COD_PED", new MySqlParameter[]{
                                new MySqlParameter("BQ_COD_PED", pedidoBO.BP_CODIGO)
                            });

                        foreach (DataRow row2 in dataTable2.Rows)
                        {
                            produto produto = new produto();
                            produto.codigo_produto = StringUtilities.ToString(row2["ESAO_COD_PRO"]);
                            produto.quantidadeSpecified = true;
                            produto.quantidade = NumberUtilities.parseDecimal(row2["BQ_QTD_TOTAL"]);
                            produto.valor_unitarioSpecified = true;
                            produto.valor_unitario = NumberUtilities.parseDecimal(row2["BQ_PRC_UNIT"]);

                            det det = new det();

                            ide ide = new ide();
                            ide.codigo_item_integracao = StringUtilities.ToString(row2["ESAO_COD_PRO"]);

                            //ide.codigo_item_integracao = StringUtilities.ToString(row2["ESAO_COD_PRO"]) + StringUtilities.ToString(row2["BQ_ITEM"]);

                            inf_adic inf_adic = new inf_adic();
                            inf_adic.nao_gerar_financeiro = "N";
                            inf_adic.nao_movimentar_estoque = "N";

                            det.ide = ide;
                            det.produto = produto;
                            det.inf_adic = inf_adic;

                            observacao observacao = new observacao();
                            observacao.obs_item = StringUtilities.ToString(row2["BQ_OBS"]);

                            det.observacao = observacao;

                            detList.Add(det);
                        }

                        pedido_venda_produto.cabecalho = cabecalho;

                        pedido_venda_produto.det = detList.ToArray();

                        //informacoes_adicionais.dados_adicionais_nf = numeroPedidoCliente != null ? $"{StringUtilities.ToString(pedidoBO.BP_OBS_NF)} - Pedido do Cliente:{numeroPedidoCliente}" : StringUtilities.ToString(pedidoBO.BP_OBS_NF);
                        pedido_venda_produto.informacoes_adicionais = informacoes_adicionais;
                        pedido_venda_produto.frete = frete;
                        //pedido_venda_produto.infoCadastro.dFat = DateUtilities.parse(pedidoBO.BP_DT_EMISSAO).Value.ToString("dd/MM/yyyy");

                        observacoes observacoes = new observacoes();
                        //observacoes.obs_venda = numeroPedidoCliente != null ? $"{StringUtilities.ToString(pedidoBO.BP_OBS_NF)} - Pedido do Cliente:{numeroPedidoCliente}" : StringUtilities.ToString(pedidoBO.BP_OBS_NF);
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
                            statusMotivo = $"Falha no processamento{ pedido_venda_produto_response.descricao_status}";

                            throw new Exception(pedido_venda_produto_response.descricao_status);
                        }

                        pvpConsultarRequest = new pvpConsultarRequest();
                        pvpConsultarRequest.numero_pedido = StringUtilities.ToString(pedido_venda_produto_response.numero_pedido);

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
                        string valor = StringUtilities.ToString(NumberUtilities.parseDecimal(parcelas.valor).ToString("N2"));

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
                    pedidoBO.BP_NUM_PED = StringUtilities.ToString(NumberUtilities.parseLong(pedido_venda_produto_response.numero_pedido));
                    //pedidoBO.BP_STATUS = "02";
                    //pedidoBO.BP_STATUS_MOTIVO = "Pedido processado com sucesso";
                    pedidoBO.BP_CODIGO = pedidoBO.BP_CODIGO;
                    pedidoBO.BP_COD_CENARIO_IMP = pedido_venda_produto.cabecalho.codigo_cenario_impostos;
                    pedidoBO.BP_VL_OUT_DESP = NumberUtilities.parseFloat(pedido_venda_produto.frete.outras_despesas);
                    pedidoBO.BP_VL_IPI = NumberUtilities.parseFloat(pedido_venda_produto.total_pedido.valor_IPI);
                    pedidoBO.BP_VL_ST = NumberUtilities.parseFloat(pedido_venda_produto.total_pedido.valor_st);
                    pedidoBO.BP_TP_FRETE = pedido_venda_produto.frete.modalidade;
                    pedidoBO.BP_VL_DESC = NumberUtilities.parseFloat(pedido_venda_produto.total_pedido.valor_descontos);
                    pedidoBO.BP_VL_PROD = NumberUtilities.parseFloat(pedido_venda_produto.total_pedido.valor_mercadorias);
                    pedidoBO.BP_DT_ULT_ALT = DateTime.Now;
                    pedidoBO.BP_DT_ENTREGA = DateUtilities.Parse(pedido_venda_produto.cabecalho.data_previsao + " 00:00:00");
                    pedidoBO.BP_DT_EMISSAO = DateUtilities.Parse(pedido_venda_produto.cabecalho.data_previsao + " 00:00:00");
                    pedidoBO.BP_PARCELAS = parcela;
                    pedidoBO.BP_TOTAL_PEDIDO = NumberUtilities.parseFloat(pedido_venda_produto.total_pedido.valor_total_pedido);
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

                            pedidoItemBO.BQ_FILIAL = NumberUtilities.parseInt(Store);
                            pedidoItemBO.BQ_TIPO_CAD = pedidoBO.BP_TIPO_CAD;
                            pedidoItemBO.BQ_COD_PED = cPed;
                            pedidoItemBO.BQ_ITEM = sequencia;
                            pedidoItemBO.BQ_SEQ = sequencia;
                            pedidoItemBO.BQ_COD_PRODUTO = item.produto.codigo_produto;

                            sequencia++;
                        }

                        pedidoItemBO.BQ_DESCRICAO = StringUtilities.ToString(item.produto.descricao);
                        pedidoItemBO.BQ_NUM_PRODUTO = StringUtilities.ToString(item.produto.codigo);
                        pedidoItemBO.BQ_QTD_TOTAL = NumberUtilities.parseFloat(item.produto.quantidade);
                        pedidoItemBO.BQ_PRC_UNIT = NumberUtilities.parseFloat(item.produto.valor_unitario);
                        pedidoItemBO.BQ_VL_IPI = NumberUtilities.parseFloat(item.imposto.ipi.valor_ipi);
                        pedidoItemBO.BQ_PERC_IPI = NumberUtilities.parseFloat(item.imposto.ipi.aliq_ipi);
                        pedidoItemBO.BQ_VL_ST = NumberUtilities.parseFloat(item.imposto.icms_st.valor_icms_st);
                        pedidoItemBO.BQ_PERC_ST = NumberUtilities.parseFloat(item.imposto.icms_st.aliq_icms_st);
                        pedidoItemBO.BQ_PRC_TOTAL = NumberUtilities.parseFloat(item.produto.valor_total);
                        pedidoItemBO.BQ_DESCONTO_VALOR = NumberUtilities.parseFloat(item.produto.valor_desconto);
                        pedidoItemBO.BQ_OBS = item.observacao.obs_item;
                        pedidoItemBO.BQ_COD_NCM = item.produto.ncm;
                        pedidoItemBO.BQ_COD_UNID_MEDIDA = item.produto.unidade;
                        pedidoItemBO.BQ_PESO_LIQUIDO = NumberUtilities.parseDecimal(item.inf_adic.peso_liquido);
                        pedidoItemBO.BQ_PESO_BRUTO = NumberUtilities.parseDecimal(item.inf_adic.peso_bruto);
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

                    int qtd = NumberUtilities.parseInt(DataAccessManager.ExecuteScalar(sql, null));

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
            catch (Exception ex)
            {
                Log(ex.Message.ToString());
            }

            Log("SyncAlteraIncluiPedidoVenda finalizado");
        }