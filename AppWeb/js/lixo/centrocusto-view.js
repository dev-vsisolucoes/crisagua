//var url = "../controllers/app-controller.php?controller=parceiro-controller";
var url = 'centrocusto-view.php';
var endpoint = "http://sotisolutions.web1208.kinghost.net/programas/facility-erp/core/rest/v1.0/?endpoint=centrocusto";
var action = $.url().param('action');
var store = $.url().param('store');
var code = $.url().param('code');

$(document).ready(function () {
    
    if (action === undefined) {
        
        loadData(endpoint + "&action=enum", $('#table'));
        
        window.actionEvents = {
            'click .edit': function (e, value, row, index) {
                $(location).attr('href', url + '?action=edit_record&store=' + row.FIAD_FILIAL + '&code=' + row.FIAD_CODIGO);
            },
            'click .delete': function (e, value, row, index) {
                $(location).attr('href', url + '?action=remove_record&store=' + row.FIAD_FILIAL + '&code=' + row.FIAD_CODIGO);
            },
            'click .view': function (e, value, row, index) {
                $(location).attr('href', url + '?action=view_record&store=' + row.FIAD_FILIAL + '&code=' + row.FIAD_CODIGO);
            }
        };      

        $('#add').on('click', function () {
            $(location).attr('href', url + '?action=new_record');
        });   
        
    } else if (action === "new_record" || action === "edit_record" || action === "remove_record" || action === "view_record") {
        
        if (action === 'new_record') {

            $("#submit").attr("value", "Incluir");

        } else if (action === 'edit_record' || action === 'remove_record' || action === 'view_record') {

            if (action === 'edit_record'){

                $("#submit").attr("value", "Alterar");

            }else if (action === 'remove_record' || action === 'view_record') {

                $("#panel1 *").attr("readonly", "readonly");
                $("#panel2 *").attr("readonly", "readonly");

                if (action === 'remove_record') {
                    $("#submit").attr("value", "Excluir");

                } else if (action === 'view_record') {
                    $("#submit").hide();
                }
            }

            $.ajax({
                type: "post",
                url: endpoint + '&action=find_record&store=' + store + '&code=' + code,
                dataType: 'json',
                success: function (data) {
                    if (data["status_message"] === "Success") {
                        
                        $("#FIAD_FILIAL").val(data.status_data["FIAD_FILIAL"]);
                        $("#FIAD_CODIGO").val(data.status_data["FIAD_CODIGO"]);
                        $("#FIAD_DESCRICAO").val(data.status_data["FIAD_DESCRICAO"]);
                        $("#FIAD_COD_PLANO_CONTA").val(data.status_data["FIAD_COD_PLANO_CONTA"]);
                        $("#FIAD_INATIVO").val(data.status_data["FIAD_INATIVO"]);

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

            if (action === "new_record") {
                action = "add_record";

            } else if (action === "edit_record") {
                action = "update_record";

            } else if (action === "remove_record") {
                var ret = confirm("Confirma a exclusão do registro selecionado?");
                if (!ret) {
                    return false;
                }

                action = "delete_record";
            }

            e.preventDefault();

            var formData = new FormData($(this)[0]);

            $.ajax({
                type: "post",
                enctype: 'multipart/form-data',
                url: endpoint + '&action=' + action + '&store=' + store + '&code='+ code,
                data: formData,
                processData: false,
                contentType: false,
                success: function (data) {
                    if (data["status_message"] === "Success") {
                        $(location).attr('href', url);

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
            $(location).attr('href', url);
        });        
    }
});

function actionFormatter(value, row, index) {
    return [
        '<table border="0" cellpadding="10"><tr>',
        '<td align="center"><a href="#" class="btn btn-info btn-xs edit"><i class="fa fa-pencil"></i></a></td>',
        '<td align="center"><a href="#" class="btn btn-danger btn-xs delete"><i class="fa fa-trash-o"></i></a></td>',
        '<td align="center"><a href="#" class="btn btn-warning btn-xs view"><i class="fa fa-id-card-o"></i></a></td>',
        '</tr></table>'
    ].join('');
}

