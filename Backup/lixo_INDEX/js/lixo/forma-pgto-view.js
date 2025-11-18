var action = $.url().param('action');
var store = $.url().param('store');
var code = $.url().param('code');
var self = 'forma-pgto-view.php';
var endpoint = loadURL() + '?endpoint=forma-pgto';
var row = null;

$(document).ready(function () {
    
    if (action === 'show_ui') {
        
        loadData(endpoint + '&action=enum&filter=FIAF_FILIAL=' + store, $('#table'));
        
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
            
            $(location).attr('href', self + '?action=edit_record&store=' + row.FIAF_FILIAL + '&code=' + row.FIAF_CODIGO);
        });        
        
        $('#remove').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }
            
            $(location).attr('href', self + '?action=remove_record&store=' + row.FIAF_FILIAL + '&code=' + row.FIAF_CODIGO);
        }); 
        
        $('#view').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }
            
            $(location).attr('href', self + '?action=view_record&store=' + row.FIAF_FILIAL + '&code=' + row.FIAF_CODIGO);
        });        
        
    } else if (action === "new_record" || action === "edit_record" || action === "remove_record" || action === "view_record") {
        
        if (action === 'new_record') {

            $("#FIAF_FILIAL").val(store);
            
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
                        
                        $("#FIAF_FILIAL").val(data.status_data["FIAF_FILIAL"]);
                        $("#FIAF_CODIGO").val(data.status_data["FIAF_CODIGO"]);
                        $("#FIAF_TIPO_FORMA_PGTO").val(data.status_data["FIAF_TIPO_FORMA_PGTO"]);
                        $("#FIAF_DESCRICAO").val(data.status_data["FIAF_DESCRICAO"]);
                        $("#FIAF_GERA_MOV_FIN").prop('checked', data.status_data["FIAF_GERA_MOV_FIN"] === 1 ? true : false);
                        $("#FIAF_PER_INTEGRA_BANCO").prop('checked', data.status_data["FIAF_PER_INTEGRA_BANCO"] === 1 ? true : false);
                        $("#FIAF_ACEITA_PARCELA").prop('checked', data.status_data["FIAF_ACEITA_PARCELA"] === 1 ? true : false);
                        $("#FIAF_INATIVO").prop('checked', data.status_data["FIAF_INATIVO"] === 1 ? true : false);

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
            $(location).attr('href', 'forma-pgto-view.php?action=show_ui&store=' + store);
        });        
    }
});