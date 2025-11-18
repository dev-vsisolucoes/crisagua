var action = $.url().param('action');
var code = $.url().param('code');
var self = 'ordem-servico-view.php';
var url = loadURL();
var row = null;

$(document).ready(function () {
    
    if (action === 'show_ui') {
        
        loadData(url + '?endpoint=ordem-servico&action=enum', $('#table'));
        
        $('#table').on('click-row.bs.table', function (e, r, $element) {
            $('.success').removeClass('success');
            $($element).addClass('success');
            
            row = r;
        });

        $('#add').on('click', function () {
            $(location).attr('href', self + '?action=new');
        });
        
        $('#edit').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }
            
            $(location).attr('href', self + '?action=edit&code=' + row.SERAL_ID);
        });        
        
        $('#remove').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }
            
            $(location).attr('href', self + '?action=remove&code=' + row.SERAL_ID);
        }); 
        
        $('#view').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }
            
            $(location).attr('href', self + '?action=view&code=' + row.SERAL_ID);
        }); 
        
        $('#process').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }
            
//            //$(location).attr('href', self + '?action=view&code=' + row.SERAL_ID);
//            $.ajax({
//                url: url + "?endpoint=ordem-servico&action=enum",
//                success: function (data) {
////                    for (var i = 0; i < data.status_data.length; i++) {
////                        var value = data.status_data[i];
////
////                        $("#DOCAM_MODELO_COD").append("<option value='" + value.DOCAH_CODIGO + "'>" + value.DOCAH_NOME + "</option>");
////                    }
//                },
//                error: function (e) {
//                    $("#modalErrorMessage").contents().find('body').html(e.responseText);
//                    $("#modalError").modal("show");
//                },
//                beforeSend: function () { },
//                complete: function () { }
//            });

            //$("#faturar-popup-cliente").setAutoComleteUI(url + "?endpoint=parceiro&action=autocomplete");
            $("#faturar-popup-cliente").val(row.AN_NOME);
            $("#faturar-popup-cliente").data("value", row.AN_CODIGO);
            
            //loadData(url + '?endpoint=ordem-servico&action=enum', $('#faturar-table'));
            loadData(url + '?endpoint=ordem-servico&action=enum&filter=SERAL_CLIENTE_ID=' + row.SERAL_CLIENTE_ID + " AND SERAL_STATUS='AB'", $('#faturar-popup-table'));
            
            $("#faturar-popup").modal("show");            
        });   
        
//        
        
        
        $("#faturar-popup-form").submit(function (e) {
            
            e.preventDefault();

            var formData = new FormData($(this)[0]);
            formData.append("CLIENTE", $("#faturar-popup-cliente").data("value"));
            //formData.append("CLIENTE", $("#faturar-popup-cliente").val());
            
            var data = $('#faturar-popup-table').bootstrapTable('getSelections');
            if(data.length===0){
                alert("Para essa operação é necessário selecionar um registro.");
                
                return false;
            }
            
            var regs = new Array();
            
            data.forEach(function(value, key){
                regs.push(value.SERAL_ID);
            });
            
            formData.append('REGS', regs);
            
            $.ajax({
                type: "post",
                enctype: 'multipart/form-data',
                url: url + '?endpoint=ordem-servico&action=faturar',
                data: formData,
                processData: false,
                contentType: false,
                success: function (data) {
                    if (data["status_code"] !== undefined) {
                        if (data["status_code"] === "OK") {
                            $(location).attr('href', self + '?action=show_ui');

                        } else {
                            if (data["status_message"] !== null) {
                                data = data["status_message"];
                            }

                            $("#modalAlertMessage").contents().find('body').html(data);
                            $("#modalAlert").modal("show");
                        } 
                        
                    }else{
                        $("#modalErrorMessage").contents().find('body').html(data);
                        $("#modalError").modal("show");                        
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
        
    } else if (action === "new" || action === "edit" || action === "remove" || action === "view") {
        
        $('#SERAL_CLIENTE_ID').setAutoComleteUI(url + "?endpoint=parceiro&action=autocomplete");
        $("#SERAL_HR_CHEGA_PORTARIA").inputmask("99:99");
        $("#SERAL_HR_SAIDA_PORTARIA").inputmask("99:99");
        $("#SERAL_HR_INICIO_SERVICO").inputmask("99:99");
        $("#SERAL_HR_TERMINO_SERVICO").inputmask("99:99");
        $('#SERAL_SERVICO_ID').setAutoComleteUI(url + "?endpoint=produto&action=autocomplete");
        
        if (action === 'new') {

//            $("#SERAL_ID").val(0);
//            $("#SERAL_FILIAL_COD").val("0");
            $("#SERAL_NUMERO").val("0");
            $("#SERAL_DATA_EMISSAO").val(moment(new Date()).format('YYYY-MM-DD'));
            
            $("#SERAL_CLIENTE_ID").val("");
            $("#SERAL_CLIENTE_ID").data("value", null);
            
            $("#SERAL_SOLIC_POR_ID").val("");
            $("#SERAL_ACOMP_POR_ID").val("");
            $("#SERAL_EQUIPAMENTO_ID").val("");
            $("#SERAL_FUNCIONARIO_ID").val("");
            $("#SERAL_HR_CHEGA_PORTARIA").val("");
            $("#SERAL_HR_SAIDA_PORTARIA").val("");
            $("#SERAL_HR_INICIO_SERVICO").val("");
            $("#SERAL_HR_TERMINO_SERVICO").val("");
            
            $("#SERAL_SERVICO_ID").val("");
            $("#SERAL_SERVICO_ID").data("value", null);
            
            $("#SERAL_VALOR").val("0.00");
            
            $("#SERAL_OBSERVACOES").val("");
            $("#SERAL_RESPONSAVEL_ID").val("");
            $("#SERAL_RESPONSAVEL_CARGO").val("");
            $("#SERAL_RESPONSAVEL_SETOR").val("");
            $("#SERAL_STATUS").val("AB");
            
            $("#submit").attr("value", "Incluir");

        } else if (action === 'edit' || action === 'remove' || action === 'view') {

            if (action === 'edit'){

                $("#submit").attr("value", "Alterar");

            }else if (action === 'remove' || action === 'view') {

                //$("#panel1 *").attr("readonly", "readonly");
                //$("#panel2 *").attr("readonly", "readonly");
                $("#panel1").attr("disabled", "disabled");
                
                if (action === 'remove') {
                    $("#submit").attr("value", "Excluir");

                } else if (action === 'view') {
                    $("#submit").hide();
                }
            }

            $.ajax({
                type: "post",
                url: url + '?endpoint=ordem-servico&action=find&code=' + code,
                dataType: 'json',
                success: function (data) {
                    if (data["status_code"] === "OK") {
                        
//                        $("#SERAL_ID").val(data.status_message["SERAL_ID"]);
//                        $("#SERAL_FILIAL_COD").val(data.status_message["SERAL_FILIAL_COD"]);
                        $("#SERAL_NUMERO").val(data.status_message["SERAL_NUMERO"]);
                        $("#SERAL_DATA_EMISSAO").val(data.status_message["SERAL_DATA_EMISSAO"]);
                        
                        $("#SERAL_CLIENTE_ID").data("value", data.status_message["SERAL_CLIENTE_ID"]);
                        
                        var bo = data.status_message["clienteBO"];
                        if(bo !== null){
                            $("#SERAL_CLIENTE_ID").val(bo["AN_NOME"]);
                        } 
                        
                        $("#SERAL_SOLIC_POR_ID").val(data.status_message["SERAL_SOLIC_POR_ID"]);
                        $("#SERAL_ACOMP_POR_ID").val(data.status_message["SERAL_ACOMP_POR_ID"]);
                        $("#SERAL_EQUIPAMENTO_ID").val(data.status_message["SERAL_EQUIPAMENTO_ID"]);
                        $("#SERAL_FUNCIONARIO_ID").val(data.status_message["SERAL_FUNCIONARIO_ID"]);
                        $("#SERAL_HR_CHEGA_PORTARIA").val(data.status_message["SERAL_HR_CHEGA_PORTARIA"]);
                        $("#SERAL_HR_SAIDA_PORTARIA").val(data.status_message["SERAL_HR_SAIDA_PORTARIA"]);
                        $("#SERAL_HR_INICIO_SERVICO").val(data.status_message["SERAL_HR_INICIO_SERVICO"]);
                        $("#SERAL_HR_TERMINO_SERVICO").val(data.status_message["SERAL_HR_TERMINO_SERVICO"]);
                        
                        $("#SERAL_SERVICO_ID").data("value", data.status_message["SERAL_SERVICO_ID"]);
                        
                        bo = data.status_message["servicoBO"];
                        if(bo !== null){
                            $("#SERAL_SERVICO_ID").val(bo["ESAO_DESCRICAO"]);
                        } 
                        
                        $("#SERAL_VALOR").val(data.status_message["SERAL_VALOR"]);
                        
                        $("#SERAL_OBSERVACOES").val(data.status_message["SERAL_OBSERVACOES"]);
                        $("#SERAL_RESPONSAVEL_ID").val(data.status_message["SERAL_RESPONSAVEL_ID"]);
                        $("#SERAL_RESPONSAVEL_CARGO").val(data.status_message["SERAL_RESPONSAVEL_CARGO"]);
                        $("#SERAL_RESPONSAVEL_SETOR").val(data.status_message["SERAL_RESPONSAVEL_SETOR"]);
                        $("#SERAL_STATUS").val(data.status_message["SERAL_STATUS"]);
            
                    } else {
                        
                        if (data["status_message"] !== null) {
                            data = data["status_message"];
                        }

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
            formData.append("SERAL_CLIENTE_ID", $('#SERAL_CLIENTE_ID').data("value"));
            formData.append("SERAL_SERVICO_ID", $('#SERAL_SERVICO_ID').data("value"));
            formData.append("SERAL_VALOR", formatMoney($('#SERAL_VALOR').val(), 2, "", ".", ","));
            
            $.ajax({
                type: "post",
                enctype: 'multipart/form-data',
                url: url + '?endpoint=ordem-servico&action=' + action + '&code=' + code,
                data: formData,
                processData: false,
                contentType: false,
                success: function (data) {
                    if (data["status_code"] === "OK") {
                        $(location).attr('href', self + '?action=show_ui');

                    } else {
                        if (data["status_message"] !== null) {
                            data = data["status_message"];
                        }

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
            $(location).attr('href', self + '?action=show_ui');
        });        
    }
});

function statusFormatter(value) {

    if (value === "AB") {
        value = "<span class='label label-default btn-xs'>Em aberto</span>";

    } else if (value === "EN") {
        value = "<span class='label label-success btn-xs'>Encerrada</span>";
    
    } else if (value === "CA") {
        value = "<span class='label label-danger btn-xs'>Cancelado</span>";

    }

    return value;
}