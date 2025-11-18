var action = $.url().param('action');
var code = $.url().param('code');
var row = null;

$(document).ready(function () {
    
    if (action === 'show_ui') {
        
        loadData('?endpoint=Parceiro&action=enum&order=AN_NOME', $('#table'));
        
        $('#table').on('click-row.bs.table', function (e, r, $element) {
            $('.success').removeClass('success');
            $($element).addClass('success');
            
            row = r;
        });

        $('#add').on('click', function () {
            $(location).attr('href', '?endpoint=Parceiro&action=new');
        });
        
        $('#edit').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }
            
            $(location).attr('href', '?endpoint=Parceiro&action=edit&code=' + row.AN_CODIGO);
        });        
        
        $('#remove').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }
            
            $(location).attr('href', '?endpoint=Parceiro&action=remove&code=' + row.AN_CODIGO);
        }); 
        
        $('#view').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }
            
            $(location).attr('href', '?endpoint=Parceiro&action=view&code=' + row.AN_CODIGO);
        }); 
        
        $('#sync').on('click', function () {
            $.ajax({
                type: "post",
                url: '?endpoint=Parceiro&action=sync',
                dataType: 'json',
                success: function (data) {
                    if (data["status_code"] !== undefined) {
                        if (data["status_code"] === "OK") {

                            alert("Sincronização executada com sucesso");

                            $(location).attr('href', '?endpoint=Parceiro&action=show_ui');
                        
                        } else {
                            if (data["status_message"] !== null) {
                                data = data["status_message"];
                            }

                            $("#modalAlertMessage").contents().find('body').html(data);
                            $("#modalAlert").modal("show");
                        }
                    } else {
                        $("#modalErrorMessage").contents().find('body').html(data);
                        $("#modalError").modal("show");
                    }
                },
                error: function (e) {
                    $("#modalErrorMessage").contents().find('body').html(e.responseText);
                    $("#modalError").modal("show");
                },
                beforeSend: function () {
                    $.blockUI({ message: 'Aguarde, processando...' });
                },
                complete: function () {
                    $.unblockUI({ message: '' }); 
                }
            });
        });         
        
    } else if (action === "create" || action === "edit" || action === "remove" || action === "view") {
        
        $('#AN_TABELA_PRECO').buildDropDown("?endpoint=TabelaPreco&action=enum&order=VENAF_DESCRICAO", "VENAF_DESCRICAO", "VENAF_DESCRICAO");
        $('#AN_TABELA_PRECO').append(new Option("", ""));
        $("#AN_TABELA_PRECO").val("");

        $('#AN_COD_VENDEDOR').buildDropDown("?endpoint=Parceiro&action=enum&filter=AN_TIPO_CAD='VE'&order=AN_NOME", "AN_NOME", "AN_CODIGO");
        $('#AN_COD_VENDEDOR').append(new Option("", ""));
        $("#AN_COD_VENDEDOR").val("");

        $('#AN_COD_TRANSPORTADORA').buildDropDown("?endpoint=Parceiro&action=enum&filter=AN_TIPO_CAD LIKE '%TR%'&order=AN_NOME_FANTASIA", "AN_NOME_FANTASIA", "AN_CODIGO");
        $('#AN_COD_TRANSPORTADORA').append(new Option("", ""));
        $("#AN_COD_TRANSPORTADORA").val("");
        
        if (action === "create") {

//            $("#AN_FILIAL").val(0);
            $("#AN_CODIGO").val("0");
            $("#AN_TIPO_CAD").val("CL");
            $("#AN_NOME").val("");

            //            $("#AN_TIPO_PESSOA").val("");                        
            $("#AN_NOME_FANTASIA").val("");                        
            $("#AN_CNPJ_CPF").val("");
            $("#AN_IE_RG").val("");
            
            $("#AN_CEP_NUMERO").val("");
            $("#AN_ENDERECO").val("");
            $("#AN_NUMERO").val("");
            $("#AN_COMPLEMENTO").val("");
            $("#AN_BAIRRO").val("");
            $("#AN_COD_CIDADE").val("");
            $("#AN_COD_UF").val("");
            $("#AN_COD_PAIS").val("");                        
            
            $("#AN_FONE1").val("");
            $("#AN_FONE2").val("");
            $("#AN_CEL").val("");
            $("#AN_EMAIL").val("");    
            $("#AN_CONTATO").val("");

            //$("#AN_INATIVO").prop('checked', false);      
            
            $("#AN_ASSINATURA").html("");
            
            $("#submit").attr("value", "Incluir");

        } else if (action === 'edit' || action === 'remove' || action === 'view') {

            if (action === 'edit'){

                $("#submit").attr("value", "Alterar");

            }else if (action === 'remove' || action === 'view') {

                $("#file-upload").hide();

                $("#panel1").attr("disabled", "disabled");
                
                if (action === 'remove') {
                    $("#submit").attr("value", "Excluir");

                } else if (action === 'view') {
                    $("#submit").hide();
                }
            }

            $.ajax({
                type: "post",
                url: '?endpoint=Parceiro&action=find&code=' + code,
                dataType: 'json',
                success: function (data) {
                    if (data["status_code"] !== undefined) {
                        if (data["status_code"] === "OK") {
    //                        $("#AN_FILIAL").val(data.status_message["AN_FILIAL"]);
                            $("#AN_CODIGO").val(data.status_message["AN_CODIGO"]);
                            $("#AN_TIPO_CAD").val(data.status_message["AN_TIPO_CAD"]);
                            $("#AN_NOME").val(data.status_message["AN_NOME"]);
                            //                            
//                            $("#AN_TIPO_PESSOA").val(data.status_message["AN_TIPO_PESSOA"]);                        
                            $("#AN_NOME_FANTASIA").val(data.status_message["AN_NOME_FANTASIA"]);                        
                            $("#AN_CNPJ_CPF").val(data.status_message["AN_CNPJ_CPF"]);
                            $("#AN_IE_RG").val(data.status_message["AN_IE_RG"]);

                            $("#AN_CEP_NUMERO").val(data.status_message["AN_CEP_NUMERO"]);
                            $("#AN_ENDERECO").val(data.status_message["AN_ENDERECO"]);
                            $("#AN_NUMERO").val(data.status_message["AN_NUMERO"]);
                            $("#AN_COMPLEMENTO").val(data.status_message["AN_COMPLEMENTO"]);
                            $("#AN_BAIRRO").val(data.status_message["AN_BAIRRO"]);
                            $("#AN_CIDADE").val(data.status_message["AN_CIDADE"]);
                            $("#AN_COD_UF").val(data.status_message["AN_COD_UF"]);
                            
                            $("#AN_FONE1").val(data.status_message["AN_FONE1"]);
                            $("#AN_FONE2").val(data.status_message["AN_FONE2"]);
                            $("#AN_CEL").val(data.status_message["AN_CEL"]);
                            $("#AN_EMAIL").val(data.status_message["AN_EMAIL"]);  
                            $("#AN_CONTATO").val(data.status_message["AN_CONTATO"]);  
                            
                            $("#AN_TABELA_PRECO").val(data.status_message["AN_TABELA_PRECO"]);
                            $("#AN_COD_VENDEDOR").val(data.status_message["AN_COD_VENDEDOR"]);  
                            $("#AN_COD_TRANSPORTADORA").val(data.status_message["AN_COD_TRANSPORTADORA"]);                              
                            
//                            $("#AN_COD_PAIS").val(data.status_message["AN_COD_PAIS"]);                        
//                            $("#AN_INATIVO").prop('checked', data.status_message["AN_INATIVO"] === 1 ? true : false);

//                            if(data.status_message["AN_ASSINATURA"] !== null){
//                                $("#AN_ASSINATURA").html(data.status_message["AN_ASSINATURA"]);
//                                $("#AN_ASSINATURA").attr("href", data.status_message["AN_ASSINATURA"]);
//                            }
                            
                        } else {
                            if (data["status_message"] !== null) {
                                data = data["status_message"];
                            }

                            $("#modalAlertMessage").contents().find('body').html(data);
                            $("#modalAlert").modal("show");
                            
                        }
                    } else {
                        $("#modalAlertMessage").contents().find('body').html(data);
                        $("#modalAlert").modal("show");
                    }
                },
                error: function (e) {
                    $("#modalErrorMessage").contents().find('body').html(e.responseText);
                    $("#modalError").modal("show");
                }
            });
        }

        $("#form1").submit(function (e) {

            if (action === "new") {
                action = "add";

            } else if (action === "edit") {
                action = "update";

            } else if (action === "remove") {
                var ret = confirm("Confirma a exclusão do registro selecionado?");
                if (!ret) {
                    return false;
                }

                action = "delete";
            }

            e.preventDefault();

            var formData = new FormData($(this)[0]);
            formData.append("AN_ASSINATURA", $("#AN_ASSINATURA").html());
            
            $.ajax({
                type: "post",
                enctype: 'multipart/form-data',
                url: '?endpoint=Parceiro&action=' + action + '&code=' + code,
                data: formData,
                processData: false,
                contentType: false,
                success: function (data) {
                    if (data["status_code"] !== undefined) {
                        if (data["status_code"] === "OK") {
                            $(location).attr('href', '?endpoint=Parceiro&action=show_ui');
                            
                        } else {
                            if (data["status_message"] !== null) {
                                data = data["status_message"];
                            }

                            $("#modalAlertMessage").contents().find('body').html(data);
                            $("#modalAlert").modal("show");
                        }
                    } else {
                        $("#modalAlertMessage").contents().find('body').html(data);
                        $("#modalAlert").modal("show");
                    }                    
                },
                error: function (e) {
                    $("#modalErrorMessage").contents().find('body').html(e.responseText);
                    $("#modalError").modal("show");
                },
                beforeSend: function () {
                    $('#submit').attr("disabled", true);
                },
                complete: function () {
                    $('#submit').attr("disabled", false);
                }
            });
        });

        $('#cancel').on('click', function () {
            $(location).attr('href', '?endpoint=Parceiro&action=show_ui');
        });
    }
});

function tipoFormatter(value) {

    if (value === "VE") {
        value = "<span class='label label-success btn-xs'>Vendedor</span>";
        
    } else if (value === "CL") {
        value = "<span class='label label-warning btn-xs'>Cliente</span>";
        
    } else if (value === "TR") {
        value = "<span class='label label-info btn-xs'>Transportadora</span>";        
    }

    return value;
}