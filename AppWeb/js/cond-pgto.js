var action = $.url().param('action');
var code = $.url().param('code');
var row = null;

$(document).ready(function () {

    if (action === 'show_ui') {
        loadData('?endpoint=CondPgto&action=enum', $('#table'));

        $('#table').on('click-row.bs.table', function (e, r, $element) {
            $('.success').removeClass('success');
            $($element).addClass('success');

            row = r;
        });

        $('#add').on('click', function () {
            $(location).attr('href', '?endpoint=CondPgto&action=new');
        });

        $('#edit').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }

            $(location).attr('href', '?endpoint=CondPgto&action=edit&code=' + row.AB_ID);
        });

        $('#remove').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }

            $(location).attr('href', '?endpoint=CondPgto&action=remove&code=' + row.AB_ID);
        });

        $('#view').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }

            $(location).attr('href', '?endpoint=CondPgto&action=view&code=' + row.AB_ID);
        });

        $('#sync').on('click', function () {
            $.ajax({
                type: "post",
                url: '?endpoint=CondPgto&action=sync',
                dataType: 'json',
                success: function (data) {
                    if (data["status_code"] !== undefined) {
                        if (data["status_code"] === "OK") {
                            alert("Sincronização executada com sucesso");

                            $(location).attr('href', '?endpoint=CondPgto&action=show_ui');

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
                    $.blockUI({message: 'Aguarde, processando...'});
                },
                complete: function () {
                    $.unblockUI({message: ''});
                }
            });
        });

    } else if (action === "create" || action === "edit" || action === "remove" || action === "view") {

        if (action === "create") {

            //$("#AB_FILIAL").val(store);

            $("#submit").attr("value", "Incluir");

        } else if (action === 'edit' || action === 'remove' || action === 'view') {

            if (action === 'edit') {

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
                url: '?endpoint=CondPgto&action=find&code=' + code,
                dataType: 'json',
                success: function (data) {
                    if (data["status_code"] !== undefined) {
                        if (data["status_code"] === "OK") {
                            
                            $("#AB_ID").val(data.status_message["AB_ID"]);
                            $("#AB_FILIAL").val(data.status_message["AB_FILIAL"]);
                            $("#AB_COD_CON_PAG").val(data.status_message["AB_COD_CON_PAG"]);
                            $("#AB_DES_CON_PAG").val(data.status_message["AB_DES_CON_PAG"]);
                            $("#AB_FLO_1").prop('checked', data.status_message["AB_FLO_1"] === 1 ? true : false);
                            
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

            $.ajax({
                type: "post",
                enctype: 'multipart/form-data',
                url: '?endpoint=CondPgto&action=' + action + '&code=' + code,
                data: formData,
                processData: false,
                contentType: false,
                success: function (data) {
                    if (data["status_code"] !== undefined) {
                        if (data["status_code"] === "OK") {
                            $(location).attr('href', '?endpoint=CondPgto&action=show_ui');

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
            $(location).attr('href', '?endpoint=CondPgto&action=show_ui');
        });
    }
});

function inactiveFormatter(value) {
    if (value === 0) {
        value = "<span class='label label-default btn-xs'>Ativo</span>";

    } else if (value === 1) {
        value = "<span class='label label-primary btn-xs'>Inativo</span>";
    }

    return value;
}