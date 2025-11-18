var action = $.url().param('action');
var store = $.url().param('store');
var code = $.url().param('code');
var self = 'documento-tipo-view.php';
var endpoint = loadURL() + '?endpoint=documento-tipo';
var row = null;

$(document).ready(function () {
    
    if (action === 'show_ui') {
        
        loadData(endpoint + '&action=enum&filter=QUAAN_FILIAL=' + store, $('#table'));
        
        $('#table').on('click-row.bs.table', function (e, r, $element) {
            $('.success').removeClass('success');
            $($element).addClass('success');
            
            row = r;
        });

        $('#add').on('click', function () {
            $(location).attr('href', self + '?action=new&store=' + store);
        });
        
        $('#edit').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }
            
            $(location).attr('href', self + '?action=edit&store=' + row.QUAAN_FILIAL + '&code=' + row.QUAAN_ID);
        });        
        
        $('#remove').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }
            
            $(location).attr('href', self + '?action=remove&store=' + row.QUAAN_FILIAL + '&code=' + row.QUAAN_ID);
        }); 
        
        $('#view').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }
            
            $(location).attr('href', self + '?action=view&store=' + row.QUAAN_FILIAL + '&code=' + row.QUAAN_ID);
        });        
        
    } else if (action === "new" || action === "edit" || action === "remove" || action === "view") {
        
        if (action === 'new') {

            $("#QUAAN_ID").val(0);
            $("#QUAAN_FILIAL").val(store);
            $("#QUAAN_NUMERO").val("0");
            $("#QUAAN_DESCRICAO").val("");
            $("#QUAAN_TAMANHO").val(100);
            $("#QUAAN_INATIVO").prop('checked', false);
            
            $("#submit").attr("value", "Incluir");

        } else if (action === 'edit' || action === 'remove' || action === 'view') {

            if (action === 'edit'){

                $("#submit").attr("value", "Alterar");

            }else if (action === 'remove' || action === 'view') {

                $("#panel1 *").attr("readonly", "readonly");
                $("#panel2 *").attr("readonly", "readonly");

                if (action === 'remove') {
                    $("#submit").attr("value", "Excluir");

                } else if (action === 'view') {
                    $("#submit").hide();
                }
            }

            $.ajax({
                type: "post",
                url: endpoint + '&action=find&store=' + store + '&code=' + code,
                dataType: 'json',
                success: function (data) {
                    if (data["status_code"] === "OK") {
                        
                        $("#QUAAN_ID").val(data.status_message["QUAAN_ID"]);
                        $("#QUAAN_FILIAL").val(data.status_message["QUAAN_FILIAL"]);
                        $("#QUAAN_NUMERO").val(data.status_message["QUAAN_NUMERO"]);
                        $("#QUAAN_DESCRICAO").val(data.status_message["QUAAN_DESCRICAO"]);
                        $("#QUAAN_TAMANHO").val(data.status_message["QUAAN_TAMANHO"]);
                        $("#QUAAN_INATIVO").prop('checked', data.status_message["QUAAN_INATIVO"] === 1 ? true : false);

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

            $.ajax({
                type: "post",
                enctype: 'multipart/form-data',
                url: endpoint + '&action=' + action + '&store=' + store + '&code=' + code,
                data: formData,
                processData: false,
                contentType: false,
                success: function (data) {
                    if (data["status_code"] === "OK") {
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
            $(location).attr('href', 'documento-tipo-view.php?action=show_ui&store=' + store);
        });        
    }
});