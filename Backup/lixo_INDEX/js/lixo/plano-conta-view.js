var action = $.url().param('action');
var store = $.url().param('store');
var code = $.url().param('code');
var self = 'plano-conta-view.php';
var endpoint = loadURL() + '?endpoint=plano-conta';
var row = null;

$(document).ready(function () {
    
    if (action === 'show_ui') {
        
        loadData(endpoint + '&action=enum&filter=FIAC_FILIAL=' + store, $('#table'));
        
        $('#table').on('click-row.bs.table', function (e, r, $element) {
            $('.success').removeClass('success');
            $($element).addClass('success');
            
            row = r;
        });

        $('#add').on('click', function () {
            $(location).attr('href', self + '?action=new_record&store=' + store);
        });
        
        $('#edit').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }
            
            $(location).attr('href', self + '?action=edit_record&store=' + row.FIAC_FILIAL + '&code=' + row.FIAC_CODIGO);
        });        
        
        $('#remove').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }
            
            $(location).attr('href', self + '?action=remove_record&store=' + row.FIAC_FILIAL + '&code=' + row.FIAC_CODIGO);
        }); 
        
        $('#view').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }
            
            $(location).attr('href', self + '?action=view_record&store=' + row.FIAC_FILIAL + '&code=' + row.FIAC_CODIGO);
        });        
        
    } else if (action === "new_record" || action === "edit_record" || action === "remove_record" || action === "view_record") {
        
        if (action === 'new_record') {

            $("#FIAC_FILIAL").val(store);
            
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
                        
                        $("#FIAC_FILIAL").val(data.status_data["FIAC_FILIAL"]);
                        $("#FIAC_CODIGO").val(data.status_data["FIAC_CODIGO"]);
                        $("#FIAC_TIPO").val(data.status_data["FIAC_TIPO"]);
                        $("#FIAC_NUMERO").val(data.status_data["FIAC_NUMERO"]);
                        $("#FIAC_DESCRICAO").val(data.status_data["FIAC_DESCRICAO"]);
                        $("#FIAC_CONTA_SUPERIOR").val(data.status_data["FIAC_CONTA_SUPERIOR"]);
                        $("#FIAC_CONTA_TITULO").prop('checked', data.status_data["FIAC_CONTA_TITULO"] === 1 ? true : false);
                        $("#FIAC_CLASS_DRE").val(data.status_data["FIAC_CLASS_DRE"]);
                        $("#FIAC_NAO_EXIBIR_NO_FLUXO_CAIXA").prop('checked', data.status_data["FIAC_NAO_EXIBIR_NO_FLUXO_CAIXA"] === 1 ? true : false);
                        $("#FIAC_INATIVO").prop('checked', data.status_data["FIAC_INATIVO"] === 1 ? true : false);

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
                url: endpoint + '&action=' + action + '&store=' + store + '&code=' + code,
                data: formData,
                processData: false,
                contentType: false,
                success: function (data) {
                    if (data["status_message"] === "Success") {
                        $(location).attr('href', self + '?action=show_ui&store=' + store);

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
            $(location).attr('href', 'plano-conta-view.php?action=show_ui&store=' + store);
        });        
    }
});