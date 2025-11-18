var action = $.url().param('action');
var code = $.url().param('code');
var row = null;

$(document).ready(function () {
    
    if (action === 'show_ui') {
        
        loadData('?endpoint=Parametro&action=enum', $('#table'));
        
        $('#table').on('click-row.bs.table', function (e, r, $element) {
            $('.success').removeClass('success');
            $($element).addClass('success');
            
            row = r;
        });

        $('#add').on('click', function () {
            $(location).attr('href', '?endpoint=Parametro&action=new');
        });
        
        $('#edit').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }
            
            $(location).attr('href', '?endpoint=Parametro&action=edit&code=' + row.SYSAH_ID);
        });        
        
        $('#remove').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }
            
            $(location).attr('href', '?endpoint=Parametro&action=remove&code=' + row.SYSAH_ID);
        }); 
        
        $('#view').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }
            
            $(location).attr('href', '?endpoint=Parametro&action=view&code=' + row.SYSAH_ID);
        }); 
        
    } else if (action === "create" || action === "edit" || action === "remove" || action === "view") {
        
        if (action === "create") {

            $("#SYSAH_NUMERO").val("0");
            $("#SYSAH_NOME").val("");
            $("#SYSAH_DESCRICAO").val("");
            $("#SYSAH_VALOR").val("");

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
                url: '?endpoint=Parametro&action=find&code=' + code,
                dataType: 'json',
                success: function (data) {
                    if (data["status_code"] === "OK") {
                        
                        $("#SYSAH_ID").val(data.status_message["SYSAH_ID"]);
                        $("#SYSAH_NUMERO").val(data.status_message["SYSAH_NUMERO"]);
                        $("#SYSAH_NOME").val(data.status_message["SYSAH_NOME"]);
                        $("#SYSAH_DESCRICAO").val(data.status_message["SYSAH_DESCRICAO"]);
                        $("#SYSAH_VALOR").val(data.status_message["SYSAH_VALOR"]);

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
                url: '?endpoint=Parametro&action=' + action + '&code=' + code,
                data: formData,
                processData: false,
                contentType: false,
                success: function (data) {
                    if (data["status_code"] === "OK") {
                        $(location).attr('href', '?endpoint=Parametro&action=show_ui');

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
            $(location).attr('href', '?endpoint=Parametro&action=show_ui');
        });
    }
});