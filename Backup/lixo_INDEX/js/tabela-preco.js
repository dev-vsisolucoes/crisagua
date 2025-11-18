var action = $.url().param('action');
var code = $.url().param('code');
var row = null;

$(document).ready(function () {
    
    if (action === 'show_ui') {
        loadData('?endpoint=TabelaPreco&action=enum', $('#table'));

        $('#table').on('click-row.bs.table', function (e, r, $element) {
            $('.success').removeClass('success');
            $($element).addClass('success');
            
            row = r;
        });

        $('#add').on('click', function () {
            $(location).attr('href', '?endpoint=TabelaPreco&action=new');
        });
        
        $('#edit').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }
            
            $(location).attr('href', '?endpoint=TabelaPreco&action=edit&code=' + row.VENAF_ID);
        });        
        
        $('#remove').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }
            
            $(location).attr('href', '?endpoint=TabelaPreco&action=remove&code=' + row.VENAF_ID);
        }); 
        
        $('#view').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }
            
            $(location).attr('href', '?endpoint=TabelaPreco&action=view&code=' + row.VENAF_ID);
        });  
        
        $('#sync').on('click', function () {
            $.ajax({
                type: "post",
                url: '?endpoint=TabelaPreco&action=sync',
                dataType: 'json',
                success: function (data) {
                    if (data["status_code"] === "OK") {
                        
                        alert("Sincronização executada com sucesso");
                        
                        $(location).attr('href', '?endpoint=TabelaPreco&action=show_ui');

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
                    $.blockUI({ message: 'Aguarde, processando...' });
                },
                complete: function () {
                    $.unblockUI({ message: '' }); 
                }
            });
        });        
        
    } else if (action === "create" || action === "edit" || action === "remove" || action === "view") {
        
        if (action === "create") {

            //$("#ESAO_FILIAL").val(store);
            
            $("#submit").attr("value", "Incluir");

        } else if (action === 'edit' || action === 'remove' || action === 'view') {

            if (action === 'edit'){

                $("#submit").attr("value", "Alterar");

            }else if (action === 'remove' || action === 'view') {

                //$("#panel1 *").attr("readonly", "readonly");
                //$("#panel2 *").attr("readonly", "readonly");
                $("#panel1").attr("disabled", "disabled");
                //$('#table-item').attr("disabled", "false");
                
                if (action === 'remove') {
                    $("#submit").attr("value", "Excluir");

                } else if (action === 'view') {
                    $("#submit").hide();
                }
            }

            $.ajax({
                type: "post",
                url: '?endpoint=TabelaPreco&action=find&code=' + code,
                dataType: 'json',
                success: function (data) {
                    if (data["status_code"] === "OK") {
                        
                        //$("#ESAO_FILIAL").val(data.status_message["ESAO_FILIAL"]);
                        $("#VENAF_ID").val(data.status_message["VENAF_ID"]);
                        $("#VENAF_CODIGO").val(data.status_message["VENAF_CODIGO"]);
                        $("#VENAF_DESCRICAO").val(data.status_message["VENAF_DESCRICAO"]);
                        //$("#ESAO_SERIAL").val(data.status_message["ESAO_SERIAL"]);
                        
                        loadTable($('#table-item'), data.status_message.tabelaPrecoItemBO);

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
                url: '?endpoint=TabelaPreco&action=' + action + '&code=' + code,
                data: formData,
                processData: false,
                contentType: false,
                success: function (data) {
                    if (data["status_message"] === "OK") {
                        $(location).attr('href', '?endpoint=TabelaPreco&action=show_ui');

                    } else {
                        //if (data["status_message"] !== null) {
                        //    data = data["status_message"];
                        //}

                        $("#modalAlertMessage").contents().find('body').html(data["status_message"]);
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
            $(location).attr('href', '?endpoint=TabelaPreco&action=show_ui');
        });        
    }
});
