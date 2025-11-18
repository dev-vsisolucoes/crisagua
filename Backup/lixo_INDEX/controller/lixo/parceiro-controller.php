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
        
        $ret = ManagerBO::update($this->model, "AN_CODIGO='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
        
    }

    public function delete() {
        
        $ret = ManagerBO::delete(ParceiroBO::class, "AN_CODIGO='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);
        
    }

    public function find() {
        
        $ret = ManagerBO::findByExpression(ParceiroBO::class, "AN_CODIGO='" . $_REQUEST['code'] . "'");

        JSonUtilities::encode($ret != null ? "OK" : $ret, $ret);
        
    }

    public function enum() {
        
        $filter=$_REQUEST['filter']; 

        $ret = ManagerBO::getList(ParceiroBO::class, $filter);

        JSonUtilities::encode(is_array($ret) ? "OK" : $ret, $ret);
        
    }
    
    public function autocomplete() {

        $term = $_REQUEST["term"];

        $expression = "SELECT AN_CODIGO AS VALUE, AN_NOME AS LABEL FROM tban ";
        $expression .= "WHERE AN_NOME LIKE '%$term%'";

        $ret = ManagerDAL::getListBySelect($expression);

        JSonUtilities::encode(is_array($ret) ? "OK" : $ret, $ret);
        
    }    
  
    public function sync() {
        
//        //define("OMIE_APP_KEY", ManagerDAL::find(new ParametroBO(), "SYAD_COD_FILIAL=0 AND SYAD_CODIGO='OMIE_APP_KEY'")->getSYAD_VALOR());
//        define("OMIE_APP_KEY", "613179386820");
//        //define("OMIE_APP_SECRET", ManagerDAL::find(new ParametroBO(), "SYAD_COD_FILIAL=0 AND SYAD_CODIGO='OMIE_APP_SECRET'")->getSYAD_VALOR());
//        define("OMIE_APP_SECRET", "2192d73d5205af806c57b8bd81f3a622");
        
        $_SESSION["OMIE_APP_KEY"] = CustomUtilities::getParameterValue("PARAM_0001");
        $_SESSION["OMIE_APP_SECRET"] = CustomUtilities::getParameterValue("PARAM_0002");
        
//        $this->model = ManagerBO::findByExpression(ParceiroBO::class, "AN_CODIGO='" . $_REQUEST['code'] . "'");
//
//        JSonUtilities::encode("200", $this->model);
        
//        $ret = ManagerDAL::execute("DELETE FROM tban");
        
//        if ($ret == null) {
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

                    $isCliente = false;

                    $tags = $cliente->tags;

                    foreach ($tags as $tag) {
                        if ($tag->tag === 'Cliente') {
                            $isCliente = true;
                        }
                    }

                    if ($isCliente) {
                        $model = ManagerDAL::find(new ParceiroBO(), "AN_CODIGO='$cliente->codigo_cliente_omie'");
                        //$cliente = new clientes_cadastro();
                        if ($model == null) {
                            $model = new ParceiroBO();
                            
                            $model->AN_FILIAL = $_SESSION["store"];
                            $model->AN_CODIGO = $cliente->codigo_cliente_omie;
                            $model->AN_TIPO_CAD = "CL";
                            $model->AN_NOME = $cliente->razao_social;
                            
                            $model->AN_NOME_FANTASIA = $cliente->nome_fantasia;
                            $model->AN_CNPJ_CPF =  $cliente->cnpj_cpf;
                            $model->AN_IE_RG =  $cliente->inscricao_estadual;
                            $model->AN_CEP_NUMERO =  $cliente->cep;
                            $model->AN_ENDERECO =  $cliente->endereco;
                            $model->AN_NUMERO =  $cliente->endereco_numero;
                            $model->AN_COMPLEMENTO =  $cliente->complemento;
                            $model->AN_BAIRRO =  $cliente->bairro;
                            $model->AN_COD_CIDADE =  $cliente->cidade_ibge;
                            $model->AN_COD_UF =  $cliente->estado;
                            $model->AN_COD_PAIS = null;
                            $model->AN_EMAIL =  $cliente->email;
                            $model->AN_FONE1 =  $cliente->telefone1_ddd .  $cliente->telefone1_numero;
                            $model->AN_FONE2 =  $cliente->telefone2_ddd .  $cliente->telefone2_numero;
                            $model->AN_CEL = null;
                            $model->AN_FAX =  $cliente->fax_ddd .  $cliente->fax_numero;
                            
                            $ret = ManagerDAL::add($model);
                            
                        }else{
                            
                            $model->AN_FILIAL = $_SESSION["store"];
                            $model->AN_CODIGO = $cliente->codigo_cliente_omie;
                            $model->AN_TIPO_CAD = "CL";
                            $model->AN_NOME = $cliente->razao_social;
                            
                            $model->AN_NOME_FANTASIA = $cliente->nome_fantasia;
                            $model->AN_CNPJ_CPF =  $cliente->cnpj_cpf;
                            $model->AN_IE_RG =  $cliente->inscricao_estadual;
                            $model->AN_CEP_NUMERO =  $cliente->cep;
                            $model->AN_ENDERECO =  $cliente->endereco;
                            $model->AN_NUMERO =  $cliente->endereco_numero;
                            $model->AN_COMPLEMENTO =  $cliente->complemento;
                            $model->AN_BAIRRO =  $cliente->bairro;
                            $model->AN_COD_CIDADE =  $cliente->cidade_ibge;
                            $model->AN_COD_UF =  $cliente->estado;
                            $model->AN_COD_PAIS = null;
                            $model->AN_EMAIL =  $cliente->email;
                            $model->AN_FONE1 =  $cliente->telefone1_ddd .  $cliente->telefone1_numero;
                            $model->AN_FONE2 =  $cliente->telefone2_ddd .  $cliente->telefone2_numero;
                            $model->AN_CEL = null;
                            $model->AN_FAX =  $cliente->fax_ddd .  $cliente->fax_numero;
                            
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
//        }
            
        JSonUtilities::encode($ret == null ? "OK" : $ret, $ret);      
    }  
}
