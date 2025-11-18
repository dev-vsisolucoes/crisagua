<?php

class ParceiroController implements DBAction {

    private $model;

    public function __construct($data) {

        $this->model = new ParceiroBO();

        $reflectionClass = new ReflectionClass($this->model);

        $properties = $reflectionClass->getParentClass()->getProperties();

        foreach ($properties as $property) {
            $property->setAccessible(true);
            $property->setValue($this->model, $data[$property->getName()]);
        }
    }
    
    public function show_ui() {
        require $_SESSION["ROOT_PATH_ABS"] . '/view/parceiro.php';
    } 
    
    public function create() {
        $action = "create";
        $this->show_ui();
    }

    public function edit() {
        $action = "edit";
        $this->show_ui();
    }

    public function remove() {
        $action = "remove";
        $this->show_ui();
    }

    public function view() {
        $action = "view";
        $this->show_ui();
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
        
        ManagerBO::beginTransaction();
        
        $dir = $this->getUploadDir();

        if ($_FILES["file-upload"]["name"] != '') {
            $this->model->AN_ASSINATURA = $_SESSION["ROOT_PATH"] . "/$dir/" . $_FILES["file-upload"]["name"];
        }

        $ret = ManagerBO::update($this->model, "AN_CODIGO='" . $_REQUEST['code'] . "'");

        if ($ret == null) {
            $ret = $this->uploadFile($dir);

            if ($ret == null) {
                
            }
        }        

        if ($ret != null) {
            ManagerBO::rollBackTransaction();
        } else {
            ManagerBO::commitTransaction();
        }

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
    }

    public function delete() {

        $ret = ManagerBO::delete(ParceiroBO::class, "AN_CODIGO='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
    }

    public function find() {

        $ret = ManagerBO::findByExpression(ParceiroBO::class, "AN_CODIGO='" . $_REQUEST['code'] . "'");
        
        if($ret != null) {
            $ret->vendedorBO = ManagerBO::findByExpression(ParceiroBO::class, "AN_CODIGO='" . $ret->AN_COD_VENDEDOR . "'");
            $ret->transportadoraBO = ManagerBO::findByExpression(ParceiroBO::class, "AN_CODIGO='" . $ret->AN_COD_TRANSPORTADORA . "'");
        }

        JSonUtilities::encode($ret != null ? "OK" : $ret, $ret);
    }

    public function enum() {
        $filter = $_REQUEST['filter'];
        
        $filter = str_replace("*", '%', $filter);
        
        $order = $_REQUEST['order'];
        
        $expression = "";
        $expression .= "SELECT * ";
        $expression .= "FROM tban ";
        $expression .= "WHERE 1=1 ";

        if (!StringUtilities::isEmptyOrNull($filter)) {
            $expression .= " AND " . $filter;
        }

        if (!StringUtilities::isEmptyOrNull($order)) {
            $expression .= " ORDER BY " . $order;
        }
        
        $ret = ManagerBO::getListBySelect($expression);

        JSonUtilities::encode(is_array($ret) ? "OK" : $ret, $ret);
    }

    public function autocomplete() {

        $term = $_REQUEST["term"];
        $order = $_REQUEST['order'];
        $usuarioBO = unserialize($_SESSION["USER"]);
        
        $expression = "SELECT ";
        $expression .= "AN_CODIGO AS VALUE, ";
        //$expression .= "CONCAT(AN_NOME, ' - ', AN_NOME_FANTASIA, ' - ', AN_CNPJ_CPF) AS LABEL ";
        $expression .= "CONCAT(AN_NOME_FANTASIA, ' - ', AN_CIDADE, '-', AN_COD_UF, ' - ', AN_NOME, ' - ', AN_CNPJ_CPF, ' - ', AN_EMAIL, ' - ', AN_FONE1, ' - ', AN_CODIGO) AS LABEL ";
        $expression .= "FROM tban ";
        //$expression .= "WHERE CONCAT(AN_NOME, ' - ', AN_NOME_FANTASIA, ' - ', AN_CNPJ_CPF) LIKE '%$term%'";
        $expression .= "WHERE CONCAT(AN_NOME_FANTASIA, ' - ', AN_CIDADE, '-', AN_COD_UF, ' - ', AN_NOME, ' - ', AN_CNPJ_CPF, ' - ', AN_EMAIL, ' - ', AN_FONE1, ' - ', AN_CODIGO) LIKE '%$term%'";
        
        if($usuarioBO->SYSAQ_PARCEIRO_ID != null) {
            $expression .= " AND AN_COD_VENDEDOR = '" . $usuarioBO->SYSAQ_PARCEIRO_ID . "'";
        }        
        
        $expression .= " AND AN_INATIVO = '0' ";
        
        if (!StringUtilities::isEmptyOrNull($order)) {
            $expression .= " ORDER BY " . $order;
        }
        
        $ret = ManagerDAL::getListBySelect($expression);

        JSonUtilities::encode(is_array($ret) ? "OK" : $ret, $ret);
    }

    public function sync() {
        //
        //
        //
        //ManagerDAL::execute("DELETE FROM tban");


//        define("OMIE_APP_KEY", CustomUtilities::getParameterValue("PARAM_0001"));
//        define("OMIE_APP_SECRET", CustomUtilities::getParameterValue("PARAM_0002"));
        
        $_SESSION["OMIE_APP_KEY"] = CustomUtilities::getParameterValue("PARAM_0001");
        $_SESSION["OMIE_APP_SECRET"] = CustomUtilities::getParameterValue("PARAM_0002");

        //
        //
        //
        $pagina = 1;

        $vendedoresCadastroSoapClient = new VendedoresCadastroSoapClient();

        $vendListarRequest = new vendListarRequest();
        $vendListarRequest->pagina = $pagina;
        $vendListarRequest->registros_por_pagina = 50;
        $vendListarRequest->apenas_importado_api = "N";

        $vendListarResponse = $vendedoresCadastroSoapClient->ListarVendedores($vendListarRequest);

        $paginas = $vendListarResponse->total_de_paginas;

        do {

            $cadastro = $vendListarResponse->cadastro;

            foreach ($cadastro as $vendedor) {

                $model = ManagerDAL::find(new ParceiroBO(), "AN_CODIGO='$vendedor->codigo'");

                if ($model == null) {
                    $model = new ParceiroBO();

                    $model->AN_FILIAL = $_SESSION["STORE"];
                    $model->AN_CODIGO = $vendedor->codigo;
                    $model->AN_TIPO_CAD = "VE";
                    $model->AN_NOME = $vendedor->nome;

                    //$model->AN_NOME_FANTASIA = $cliente->nome_fantasia;
                    //$model->AN_CNPJ_CPF = $cliente->cnpj_cpf;
                    //$model->AN_IE_RG = $cliente->inscricao_estadual;
                    //$model->AN_CEP_NUMERO = $cliente->cep;
                    //$model->AN_ENDERECO = $cliente->endereco;
                    //$model->AN_NUMERO = $cliente->endereco_numero;
                    //$model->AN_COMPLEMENTO = $cliente->complemento;
                    //$model->AN_BAIRRO = $cliente->bairro;
                    //$model->AN_COD_CIDADE = $cliente->cidade_ibge;
                    //$model->AN_COD_UF = $cliente->estado;
                    //$model->AN_COD_PAIS = null;
                    $model->AN_EMAIL = $vendedor->email;
//                    $model->AN_FONE1 = $vendedor->telefone1_ddd . $cliente->telefone1_numero;
//                    $model->AN_FONE2 = $vendedor->telefone2_ddd . $cliente->telefone2_numero;
                    //$model->AN_CEL = null;
                    //$model->AN_FAX = $cliente->fax_ddd . $cliente->fax_numero;

                    $ret = ManagerDAL::add($model);
                    
                } else {

                    $model->AN_FILIAL = $_SESSION["STORE"];
                    $model->AN_CODIGO = $vendedor->codigo;
                    $model->AN_TIPO_CAD = "VE";
                    $model->AN_NOME = $vendedor->nome;

//                    $model->AN_NOME_FANTASIA = $cliente->nome_fantasia;
//                    $model->AN_CNPJ_CPF = $cliente->cnpj_cpf;
//                    $model->AN_IE_RG = $cliente->inscricao_estadual;
//                    $model->AN_CEP_NUMERO = $cliente->cep;
//                    $model->AN_ENDERECO = $cliente->endereco;
//                    $model->AN_NUMERO = $cliente->endereco_numero;
//                    $model->AN_COMPLEMENTO = $cliente->complemento;
//                    $model->AN_BAIRRO = $cliente->bairro;
//                    $model->AN_COD_CIDADE = $cliente->cidade_ibge;
//                    $model->AN_COD_UF = $cliente->estado;
//                    $model->AN_COD_PAIS = null;
                    $model->AN_EMAIL = $vendedor->email;
//                    $model->AN_FONE1 = $vendedor->telefone1_ddd . $cliente->telefone1_numero;
//                    $model->AN_FONE2 = $vendedor->telefone2_ddd . $cliente->telefone2_numero;
//                    $model->AN_CEL = null;
//                    $model->AN_FAX = $cliente->fax_ddd . $cliente->fax_numero;

                    $ret = ManagerDAL::update($model, "AN_CODIGO = '" . $vendedor->codigo_cliente_omie . "'");
                }

                if ($ret != null) {
                    break;
                }
            }

            if ($ret != null) {
                break;
            }

            $pagina++;

            if ($pagina > $paginas) {
                break;
            }

            $vendListarRequest->pagina = $pagina;
            $vendListarRequest->registros_por_pagina = 50;
            $vendListarRequest->apenas_importado_api = "N";

            $vendListarResponse = $vendedoresCadastroSoapClient->ListarVendedores($vendListarRequest);
        
        } while (true);
        
        //
        //
        //
        $pagina = 1;

        $clientesCadastroSoapClient = new ClientesCadastroSoapClient();

        $clientes_list_request = new clientes_list_request();
        $clientes_list_request->pagina = $pagina;
        $clientes_list_request->registros_por_pagina = 50;
        $clientes_list_request->apenas_importado_api = "N";

        $clientes_listfull_response = $clientesCadastroSoapClient->ListarClientes($clientes_list_request);

        $paginas = $clientes_listfull_response->total_de_paginas;

        do {

            $clientes_cadastro = $clientes_listfull_response->clientes_cadastro;

            foreach ($clientes_cadastro as $cliente) {
                
                if($cliente->inativo == "S") {
                    continue;
                }

                $clienteTag = null;

                $tags = $cliente->tags;

                //
                //
                //
                foreach ($tags as $tag) {
                    if ($tag->tag === "Transportadora") {
                        $clienteTag = "TR";
                        break;
                    }
                }
                
                if ($clienteTag != null) {
                    $model = ManagerDAL::find(new ParceiroBO(), "AN_CODIGO='$cliente->codigo_cliente_omie'");
                    
                    if ($model == null) {
                        $model = new ParceiroBO();

                        $model->AN_FILIAL = $_SESSION["STORE"];
                        $model->AN_CODIGO = $cliente->codigo_cliente_omie;
                        $model->AN_TIPO_CAD = $clienteTag;
                        $model->AN_NOME = $cliente->razao_social;

                        $model->AN_NOME_FANTASIA = $cliente->nome_fantasia;
                        $model->AN_CNPJ_CPF = $cliente->cnpj_cpf;
                        $model->AN_IE_RG = $cliente->inscricao_estadual;
                        
                        $model->AN_CEP_NUMERO = $cliente->cep;
                        $model->AN_ENDERECO = $cliente->endereco;
                        $model->AN_NUMERO = $cliente->endereco_numero;
                        $model->AN_COMPLEMENTO = $cliente->complemento;
                        $model->AN_BAIRRO = $cliente->bairro;
                        $model->AN_COD_CIDADE = $cliente->cidade_ibge;
                        $model->AN_CIDADE = trim(substr($cliente->cidade, 0, strpos($cliente->cidade, "(")));
                        $model->AN_COD_UF = $cliente->estado;
                        $model->AN_COD_PAIS = null;
                        $model->AN_EMAIL = $cliente->email;
                        $model->AN_FONE1 = $cliente->telefone1_ddd . $cliente->telefone1_numero;
                        $model->AN_FONE2 = $cliente->telefone2_ddd . $cliente->telefone2_numero;
                        $model->AN_CEL = null;
                        $model->AN_FAX = $cliente->fax_ddd . $cliente->fax_numero;
                        $model->AN_TABELA_PRECO = null;
                        $model->AN_CONTATO = $cliente->contato;
                        $model->AN_COD_VENDEDOR = null;
                        $model->AN_COD_TRANSPORTADORA = null;
                                
                        $ret = ManagerDAL::add($model);
                        
                    } else {

                        $model->AN_FILIAL = $_SESSION["store"];
                        $model->AN_CODIGO = $cliente->codigo_cliente_omie;
                        $model->AN_TIPO_CAD = $clienteTag;
                        $model->AN_NOME = $cliente->razao_social;

                        $model->AN_NOME_FANTASIA = $cliente->nome_fantasia;
                        $model->AN_CNPJ_CPF = $cliente->cnpj_cpf;
                        $model->AN_IE_RG = $cliente->inscricao_estadual;
                        
                        $model->AN_CEP_NUMERO = $cliente->cep;
                        $model->AN_ENDERECO = $cliente->endereco;
                        $model->AN_NUMERO = $cliente->endereco_numero;
                        $model->AN_COMPLEMENTO = $cliente->complemento;
                        $model->AN_BAIRRO = $cliente->bairro;
                        $model->AN_COD_CIDADE = $cliente->cidade_ibge;
                        $model->AN_CIDADE = trim(substr($cliente->cidade, 0, strpos($cliente->cidade, "(")));
                        $model->AN_COD_UF = $cliente->estado;
                        $model->AN_COD_PAIS = null;
                        $model->AN_EMAIL = $cliente->email;
                        $model->AN_FONE1 = $cliente->telefone1_ddd . $cliente->telefone1_numero;
                        $model->AN_FONE2 = $cliente->telefone2_ddd . $cliente->telefone2_numero;
                        $model->AN_CEL = null;
                        $model->AN_FAX = $cliente->fax_ddd . $cliente->fax_numero;
                        $model->AN_TABELA_PRECO = null;
                        $model->AN_CONTATO = $cliente->contato;
                        $model->AN_COD_VENDEDOR = null;
                        $model->AN_COD_TRANSPORTADORA = null;
                        
                        $ret = ManagerDAL::update($model, "AN_CODIGO = '" . $cliente->codigo_cliente_omie . "'");
                    }

                    if ($ret != null) {
                        break;
                    }
                }
            }

            if ($ret != null) {
                break;
            }

            $pagina++;

            if ($pagina > $paginas) {
                break;
            }

            $clientes_list_request->pagina = $pagina;
            $clientes_list_request->registros_por_pagina = 50;
            $clientes_list_request->apenas_importado_api = "N";

            $clientes_listfull_response = $clientesCadastroSoapClient->ListarClientes($clientes_list_request);
            
        } while (true);             
        
        //
        //
        //
        $pagina = 1;

        $clientesCadastroSoapClient = new ClientesCadastroSoapClient();

        $clientes_list_request = new clientes_list_request();
        $clientes_list_request->pagina = $pagina;
        $clientes_list_request->registros_por_pagina = 50;
        $clientes_list_request->apenas_importado_api = "N";

        $clientes_listfull_response = $clientesCadastroSoapClient->ListarClientes($clientes_list_request);

        $paginas = $clientes_listfull_response->total_de_paginas;

        do {

            $clientes_cadastro = $clientes_listfull_response->clientes_cadastro;

            foreach ($clientes_cadastro as $cliente) {
                
                if($cliente->inativo == "S") {
                    continue;
                }

                //
                //
                //
                $tags = $cliente->tags;

                $clienteTag = null;
                
                foreach ($tags as $tag) {
                    if ($tag->tag === 'Cliente') {
                        $clienteTag = "CL";
                        break;
                    }
                }
                
                $tabelaPreco = null;

                foreach ($tags as $tag) {
                    if(stripos($tag->tag, 'tabela')) {
                        $tabelaPreco = $tag->tag;
                        break;
                    }     
                }

                $cTransp = null;

                foreach ($tags as $tag) {
                    if(stripos($tag->tag, 'TP.')) {
                        
                        $transp = explode("/", $tag->tag);
                        
                        if(count($transp) > 0) {
                            $transp = trim(str_replace("TP.", "", $transp[0]));
                            
                            $transportadoraBO = ManagerBO::findByExpression(ParceiroBO::class, "AN_NOME_FANTASIA = '" . $transp . "'");
                            
                            if($transportadoraBO != null) {
                                $cTransp = $transportadoraBO->AN_CODIGO;
                            }
                        }
                        
                        break;
                    }                     
                }                
                
                if ($clienteTag != null) {
                    $model = ManagerDAL::find(new ParceiroBO(), "AN_CODIGO='$cliente->codigo_cliente_omie'");
                    
                    if ($model == null) {
                        $model = new ParceiroBO();

                        $model->AN_FILIAL = $_SESSION["STORE"];
                        $model->AN_CODIGO = $cliente->codigo_cliente_omie;
                        $model->AN_TIPO_CAD = $clienteTag;
                        $model->AN_NOME = $cliente->razao_social;

                        $model->AN_NOME_FANTASIA = $cliente->nome_fantasia;
                        $model->AN_CNPJ_CPF = $cliente->cnpj_cpf;
                        $model->AN_IE_RG = $cliente->inscricao_estadual;
                        
                        $model->AN_CEP_NUMERO = $cliente->cep;
                        $model->AN_ENDERECO = $cliente->endereco;
                        $model->AN_NUMERO = $cliente->endereco_numero;
                        $model->AN_COMPLEMENTO = $cliente->complemento;
                        $model->AN_BAIRRO = $cliente->bairro;
                        $model->AN_COD_CIDADE = $cliente->cidade_ibge;
                        $model->AN_CIDADE = trim(substr($cliente->cidade, 0, strpos($cliente->cidade, "(")));
                        $model->AN_COD_UF = $cliente->estado;
                        $model->AN_COD_PAIS = null;
                        $model->AN_EMAIL = $cliente->email;
                        $model->AN_FONE1 = $cliente->telefone1_ddd . $cliente->telefone1_numero;
                        $model->AN_FONE2 = $cliente->telefone2_ddd . $cliente->telefone2_numero;
                        $model->AN_CEL = null;
                        $model->AN_FAX = $cliente->fax_ddd . $cliente->fax_numero;
                        $model->AN_TABELA_PRECO = trim($tabelaPreco);
                        $model->AN_CONTATO = $cliente->contato;
                        $model->AN_COD_VENDEDOR = $cliente->recomendacoes->codigo_vendedor;
                        
                        $model->AN_COD_TRANSPORTADORA = $cTransp;
                                
                        $ret = ManagerDAL::add($model);
                        
                    } else {

                        $model->AN_FILIAL = $_SESSION["store"];
                        $model->AN_CODIGO = $cliente->codigo_cliente_omie;
                        $model->AN_TIPO_CAD = $clienteTag;
                        $model->AN_NOME = $cliente->razao_social;

                        $model->AN_NOME_FANTASIA = $cliente->nome_fantasia;
                        $model->AN_CNPJ_CPF = $cliente->cnpj_cpf;
                        $model->AN_IE_RG = $cliente->inscricao_estadual;
                        $model->AN_CEP_NUMERO = $cliente->cep;
                        $model->AN_ENDERECO = $cliente->endereco;
                        $model->AN_NUMERO = $cliente->endereco_numero;
                        $model->AN_COMPLEMENTO = $cliente->complemento;
                        $model->AN_BAIRRO = $cliente->bairro;
                        $model->AN_COD_CIDADE = $cliente->cidade_ibge;
                        $model->AN_CIDADE = trim(substr($cliente->cidade, 0, strpos($cliente->cidade, "(")));
                        $model->AN_COD_UF = $cliente->estado;
                        $model->AN_COD_PAIS = null;
                        $model->AN_EMAIL = $cliente->email;
                        $model->AN_FONE1 = $cliente->telefone1_ddd . $cliente->telefone1_numero;
                        $model->AN_FONE2 = $cliente->telefone2_ddd . $cliente->telefone2_numero;
                        $model->AN_CEL = null;
                        $model->AN_FAX = $cliente->fax_ddd . $cliente->fax_numero;
                        $model->AN_TABELA_PRECO = trim($tabelaPreco);
                        $model->AN_CONTATO = $cliente->contato;
                        $model->AN_COD_VENDEDOR = $cliente->recomendacoes->codigo_vendedor;
                        
                        $model->AN_COD_TRANSPORTADORA = $cTransp;
                        
                        $ret = ManagerDAL::update($model, "AN_CODIGO = '" . $cliente->codigo_cliente_omie . "'");
                    }

                    if ($ret != null) {
                        break;
                    }
                }
            }

            if ($ret != null) {
                break;
            }

            $pagina++;

            if ($pagina > $paginas) {
                break;
            }

            $clientes_list_request->pagina = $pagina;
            $clientes_list_request->registros_por_pagina = 50;
            $clientes_list_request->apenas_importado_api = "N";

            $clientes_listfull_response = $clientesCadastroSoapClient->ListarClientes($clientes_list_request);
            
        } while (true);        

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
    }

    private function uploadFile($dir) {

        $ret = null;

        //
        //
        //
        $uploadDir = '../../../tmp/';

        //$uploadDir = $_SESSION["ROOT_PATH_ABS"] . "/tmp/$dir/";

        if (!file_exists($uploadDir)) {
//            if (!mkdir($uploadDir, 0777, true)) {
//                $ret = "falha ao criar o diretorio $uploadDir";
//            }
        }

        if ($ret == null) {

            if ($_FILES["file-upload"]["name"] != '') {
                move_uploaded_file($_FILES["file-upload"]["tmp_name"], $uploadDir . $_FILES["file-upload"]["name"]);
            }
        }

        return $ret;
    }

    private function getUploadDir() {

//        $centroResultadoBO = ManagerBO::findByExpression(CentroResultadoBO::class, "GEDAL_ID='" . $this->model->QUAAQ_CENTRO_RESULT_ID . "'");
//        $cr = StringUtilities::clear($centroResultadoBO->GEDAL_DESCRICAO);
//
//        $departamentoBO = ManagerBO::findByExpression(DepartamentoBO::class, "GERAF_ID='" . $this->model->QUAAQ_DEPART_ID . "'");
//        $dep = StringUtilities::clear($departamentoBO->GERAF_DESCRICAO);
//
//        $documentoTipoBO = ManagerBO::findByExpression(DocumentoTipoBO::class, "QUAAN_ID='" . $this->model->QUAAQ_TIPO_ID . "'");
//        $tp = StringUtilities::clear($documentoTipoBO->QUAAN_DESCRICAO);
//
//        //return strtolower(str_replace(" ", "_", $cr . "/" . $dep . "/" . $tp));
//        //return strtolower(str_replace(" ", "_", $cr));
//        return strtolower(str_replace(" ", "_", ""));

        return "tmp";
    }  
    
    /**
     * @POST=/parceiro/webhook1
     * @Description=Webhook chamado toda vez que uma OS for faturada
     */
    public function webhook1() {

        ManagerBO::beginTransaction();

        $raw = $this->Request["raw"];

        $json = json_decode($raw);

        $event = $json->event;

        ManagerBO::beginTransaction();

        $event = $this->Request["raw"];

        $eventBO = new EventBO();
        $eventBO->Type = 2; //Atividades
        $eventBO->DateTime = DateUtilities::getDateTime();
        $eventBO->Event = $event;
        $eventBO->Status = "00";
        $eventBO->StatusReason = "Aguardando processamento";
        $eventBO->StatusDetail = null;

        $ret = ManagerBO::add($eventBO);

        if ($ret != null) {
            $this->Response->Code = 500;
            $this->Response->Message = $ret;

            ManagerBO::rollBackTransaction();
        } else {
            ManagerBO::commitTransaction();
        }
    }
}
