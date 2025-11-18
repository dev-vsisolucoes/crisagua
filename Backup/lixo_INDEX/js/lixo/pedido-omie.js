var action = $.url().param('action');
var code = $.url().param('code');
var self = 'pedido.php';
var row = null;

//var step = 1;
//var steps = 4;

$(document).ready(function () {

    //$('#BP_COD_CLI_FOR').setAutoComleteUI('../?endpoint=Parceiro&action=enum', 'AN_NOME', 'AN_CODIGO');
    //$('#BQ_COD_PRODUTO').setAutoComleteUI('../?endpoint=Produto&action=enum', 'ESAO_DESCRICAO', 'ESAO_COD_PRO');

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
        
        if(row.BP_STATUS !== 'AB') {
            alert('O registro esta em estado que impede essa ação');
            return;
        }

        $(location).attr('href', self + '?action=edit&code=' + row.BP_CODIGO);
    });

    $('#remove').on('click', function () {
        if (row === null) {
            alert('Para essa ação selecione um registro');
            return;
        }
        
        if(row.BP_STATUS !== 'AB') {
            alert('O registro esta em estado que impede essa ação');
            return;
        }

        $(location).attr('href', self + '?action=remove&code=' + row.BP_CODIGO);
    });

    $('#view').on('click', function () {
        if (row === null) {
            alert('Para essa ação selecione um registro');
            return;
        }

        $(location).attr('href', self + '?action=view&code=' + row.BP_CODIGO);
    });

    $('#print').on('click', function () {
//        if (row === null) {
//            alert('Para essa ação selecione um registro');
//            return;
//        }
//
//        $("#imprimir-pedido-popup-numero").val(row.BP_CODIGO);
        
        $("#imprimir-pedido-popup-enviar-email").prop('checked', false);
        
        $("#imprimir-pedido-popup").modal("show");
    });

    $("#imprimir-pedido-popup-form").submit(function (e) {
        e.preventDefault();

        var formData = new FormData($(this)[0]);
//            formData.append("CLIENTE", $("#faturar-popup-cliente").data("value"));
//            //formData.append("CLIENTE", $("#faturar-popup-cliente").val());
//            
//            var data = $('#faturar-popup-table').bootstrapTable('getSelections');
//            if(data.length===0){
//                alert("Para essa operação é necessário selecionar um registro.");
//                
//                return false;
//            }
//            
//            var regs = new Array();
//            
//            data.forEach(function(value, key){
//                regs.push(value.SERAL_ID);
//            });
//            
//            formData.append('REGS', regs);

        $.ajax({
            type: "post",
            enctype: 'multipart/form-data',
            url: '?endpoint=Pedido&action=report',
            data: formData,
            processData: false,
            contentType: false,
            success: function (data) {
                if (data["status_code"] !== undefined) {
                    if (data["status_code"] === "OK") {

                        //$("#imprimir-pedido-popup").modal("hide");

                        if (!$("#imprimir-pedido-popup-enviar-email").prop("checked")) {
                            //$(location).attr('href', self + '?action=show_ui');
                            //$(location).attr('href', data["status_message"]);
                            window.open(data.status_message.attachment1, "_blank", "toolbar=yes,scrollbars=yes,resizable=yes,top=250,left=250,width=700,height=500");

                        } else {
                            $("#mail-pedido-popup-para").val(data["status_message"]["to"]);
                            $("#mail-pedido-popup-cc").val(data["status_message"]["cc"]);
                            $("#mail-pedido-popup-assunto").val(data["status_message"]["subject"]);
                            $("#mail-pedido-popup-corpo").val(data["status_message"]["body"]);
                            $("#mail-pedido-popup-anexo1").attr("href", data["status_message"]["attachment1"]);
                            $("#mail-pedido-popup-anexo2").val(data["status_message"]["attachment2"]);

                            $("#mail-pedido-popup").modal("show");
                        }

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
                //$('#imprimir-pedido-popup-submit').attr("disabled", true);
                $("#imprimir-pedido-popup").modal("hide");
                window.parent.$.blockUI({message: '<h5>Carregando</h5>'});
            },
            complete: function () {
                //$('#imprimir-pedido-popup-submit').attr("disabled", false);
                window.parent.$.unblockUI();
            }
        });
    });

    $("#mail-pedido-popup-form").submit(function (e) {
        e.preventDefault();

        var formData = new FormData($(this)[0]);

        $.ajax({
            type: "post",
            enctype: 'multipart/form-data',
            url: '?endpoint=Pedido&action=sendmail',
            data: formData,
            processData: false,
            contentType: false,
            success: function (data) {
                if (data["status_code"] !== undefined) {
                    if (data["status_code"] === "OK") {

                        //$("#mail-pedido-popup").modal("hide");

                        //alert("Operação efetuada com sucesso.");

                        window.open($("#mail-pedido-popup-anexo1").attr("href"), "_blank", "toolbar=yes,scrollbars=yes,resizable=yes,top=250,left=250,width=700,height=500");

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
                //$('#imprimir-pedido-popup-submit').attr("disabled", true);
                $("#mail-pedido-popup").modal("hide");
                //$.blockUI({message: '<h5>Carregando</h5>'});
                window.parent.$.blockUI({message: '<h5>Carregando</h5>'});
            },
            complete: function () {
                //$('#imprimir-pedido-popup-submit').attr("disabled", false);
                window.parent.$.unblockUI();
            }
        });
    });

    $("#form1").submit(function (e) {

        if (action === "create") {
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
        formData.append('BP_COD_CLI_FOR', $('#BP_COD_CLI_FOR').data("value"));
        //formData.append('BP_TIPO_CAD_CLI_FOR', 'CL');

        $.ajax({
            type: "post",
            enctype: 'multipart/form-data',
            url: '?endpoint=Pedido&action=' + action + '&code=' + code,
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

    $('#add-item').on('click', function () {
        $('#action').val("addItem");

        $('#popup-item').modal('show');
    });

    $("#form2").submit(function (e) {
        //if (action === "new") {
        //    action = "add";
        //
        //} else if (action === "edit") {
        //    action = "update";
        //
        //} else if (action === "remove") {
        //    var ret = confirm("Confirma a exclusão do registro selecionado?");
        //    if (!ret) {
        //        return false;
        //    }
        //
        //    action = "delete";
        //}

        e.preventDefault();

        var formData = new FormData($(this)[0]);
        formData.append('BQ_COD_PRODUTO', $('#BQ_COD_PRODUTO').data("value"));
        formData.append('BQ_COD_PRODUTO_DESC', $('#BQ_COD_PRODUTO').val());
        //formData.append('BP_TIPO_CAD_CLI_FOR', 'CL');

        $.ajax({
            type: "post",
            enctype: 'multipart/form-data',
            url: '?endpoint=Pedido&action=' + $('#action').val() + '&index=' + $('#index').val(),
            data: formData,
            processData: false,
            contentType: false,
            success: function (data) {
                if (data["status_code"] !== undefined) {
                    if (data["status_code"] === "OK") {

                        $('#popup-item').modal('hide');

                        loadTable($('#table-item'), data["status_message"]);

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
                $('#popup-item-submit').attr("disabled", true);
            },
            complete: function () {
                $('#popup-item-submit').attr("disabled", false);
            }
        });
    });

    $('#cancel').on('click', function () {
        $('#popup-item').modal('hide');
    });
    
    $('#search').on('click', function() {
        alert('em desenvolvimento');
    });

    window.actionEvents = {
        'click .delete': function (e, value, row, index) {
            $.ajax({
                type: "post",
                url: '?endpoint=Pedido&action=deleteItem&index=' + index,
                dataType: 'json',
                success: function (data) {
                    if (data["status_code"] !== undefined) {
                        if (data["status_code"] === "OK") {

                            loadTable($('#table-item'), data.status_message);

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
        },
    };

//        $('#next').on('click', function () {
//            step++;
//
//            $('#fieldset' + (step - 1)).css('display', 'none');
//            $('#fieldset' + step).css('display', 'block');
//
//            if (step > 1) {
//                $('#previous').attr('disabled', false);
//
//                if (step === steps) {
//                    $('#finish').attr('disabled', false);
//                    $('#next').attr('disabled', true);
//                }
//            }
//        });
//
//        $('#previous').on('click', function () {
//            step--;
//
//            $('#fieldset' + (step + 1)).css('display', 'none');
//            $('#fieldset' + step).css('display', 'block');
//
//            if (step < steps) {
//                $('#finish').attr('disabled', true);
//                $('#next').attr('disabled', false);
//                
//                if (step === 1) {
//                    $('#previous').attr('disabled', true);
//                }
//            }
//        });

    if (action === 'show_ui') {

        loadData('?endpoint=Pedido&action=enum', $('#table'));

    } else if (action === "new" || action === "edit" || action === "remove" || action === "view") {

        if (action === 'new') {

            $("#BP_CODIGO").val("0");
            $("#BP_TIPO_CAD").val("O");
            $("#BP_COD_CLI_FOR").val("");
            
            $("#BP_STATUS").empty();
            $("#BP_STATUS").append(new Option("Em aberto", "AB"));
            $("#BP_STATUS").append(new Option("Finalizado", "FI"));

            //loadTable($('#table-item'), new Array(0));
            //$('#table-item').bootstrapTable('refresh')
            
            $("#submit").attr("value", "Incluir");

        } else if (action === 'edit' || action === 'remove' || action === 'view') {

            if (action === 'edit') {

                $("#BP_STATUS").empty();
                $("#BP_STATUS").append(new Option("Em aberto", "AB"));
                $("#BP_STATUS").append(new Option("Finalizado", "FI"));
                
                $("#submit").attr("value", "Alterar");

            } else if (action === 'remove' || action === 'view') {

                $("#panel1").attr("disabled", "disabled");

                if (action === 'remove') {
                    $("#submit").attr("value", "Excluir");

                } else if (action === 'view') {
                    $("#submit").hide();
                }
            }

            $.ajax({
                type: "post",
                url: '?endpoint=Pedido&action=find&code=' + code,
                dataType: 'json',
                success: function (data) {
                    if (data["status_code"] === "OK") {

                        $("#BP_FILIAL").val(data.status_message["BP_FILIAL"]);
                        $("#BP_CODIGO").val(data.status_message["BP_CODIGO"]);
                        $("#BP_TIPO_CAD").val(data.status_message["BP_TIPO_CAD"]);
                        $("#BP_COD_CLI_FOR").data("value", data.status_message["BP_COD_CLI_FOR"]);

                        var bo = data.status_message["clienteBO"];
                        if (bo !== null) {
                            $("#BP_COD_CLI_FOR").val(bo["AN_NOME"]);
                        }
                        
                        $("#BP_OBS").val(data.status_message["BP_OBS"]);
                        $("#BP_STATUS").val(data.status_message["BP_STATUS"]);
                        
                        loadTable($('#table-item'), data.status_message.pedidoItemBOList);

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
    }
});

function statusFormatter(value) {
    if (value === "AB") {
        value = "<span class='label label-default btn-xs'>Aberta</span>";

    } else if (value === "FI") {
        value = "<span class='label label-primary btn-xs'>Finalizado</span>";
        
    } else if (value === "PR") {
        value = "<span class='label label-success btn-xs'>Processado</span>";
    }

    return value;
}

function actionFormatter(value, row, index) {
    return [
        '<table border="0" cellpadding="10"><tr>',
//        '<td align="center"><a href="#" class="btn btn-info btn-xs edit"><i class="fa fa-pencil"></i></a></td>',
        '<td align="center"><a href="#" class="btn btn-danger btn-xs delete"><i class="fa fa-trash-o"></i></a></td>',
//        '<td align="center"><a href="#" class="btn btn-warning btn-xs view"><i class="fa fa-id-card-o"></i></a></td>',
        '</tr></table>'
    ].join('');
}

