var action = $.url().param('action');
var code = $.url().param('code');
var row = null;

$(document).ready(function () {

    if (action === 'show_ui') {

        loadData('?endpoint=Produto&action=enum', $('#table'));

//        $.ajax({
//            type: "post",
//            url: '?endpoint=Produto&action=enum',
//            dataType: 'json',
//            success: function (data) {
//                if (data["status_code"] !== undefined) {
//                    if (data["status_code"] === "OK") {
//
//                        $('#table').bootstrapTable({
//                            dataClickToSelect: true,                  
//                            columns: [
//                        
//                                {field: 'ESAO_ID', title: 'Id.', width: 10, align: 'left', sortable: true, visible: false},
//                                {field: 'ESAO_NUM_PROD', title: 'Codigo', width: 10, align: 'left', sortable: true},
//                                {field: 'ESAO_DESCRICAO', title: 'Descrição', align: 'left', sortable: true},
//                                {field: 'ESAO_PESO_LIQUIDO', title: 'Peso Líquido', align: 'left', width: 100, sortable: true}, //, filterControl: 'input', filterControlPlaceholder: "holder", filterStrictSearch: false
//                                {field: 'ESAO_PESO_BRUTO', title: 'Peso Bruto', width: 100, align: 'left', sortable: true},                                
//                                {field: 'ESAO_ALI_ST', title: '%ST', width: 150, align: 'right', sortable: true, formatter: "numberFormatter5c",
//                                    editable: {
//                                        type: 'text',
//                                        placement: "right",
//                                        toggle: 'click',
//                                        showbuttons: false,
//                                        mode: 'inline',
//                                        tpl: "<input type='text' style='width: 100px; '>",
//                                        select: 'always',
//                                        validate: function (value) {
//                                            var index = $(this).parents('tr').data('index');
//                                            var data = $("#table").bootstrapTable('getData');
////
//                                            if (value === "") {
//                                                value = "0";
//                                            }
//                                            if (value.indexOf(".") > 0) {
//                                                return "Valor informado é invalido";
//                                            }
//
//                                            if (isNaN(numberParse(value))) {
//                                                return "Valor informado é invalido";
//                                            }
//
//                                            //
//                                            //
//                                            //
//                                            var formData = new FormData();
//                                            formData.append("ESAO_ID", data[index].ESAO_ID);
//                                            formData.append("ESAO_ALI_ST", value);
//
//                                            $.ajax({
//                                                type: "post",
//                                                url: '?endpoint=Produto&action=atualizaSt',
//                                                //dataType: 'json',
//                                                data: formData,
//                                                processData: false,
//                                                contentType: false,
//                                                success: function (data) {
//                                                    if (data["status_code"] !== undefined) {
//                                                        if (data["status_code"] === "OK") {
//
//                                                        } else {
//                                                            if (data["status_message"] !== null) {
//                                                                data = data["status_message"];
//                                                            }
//
//                                                            alert(data);
//                                                        }
//                                                    } else {
//                                                        alert(data);
//                                                    }
//                                                },
//                                                error: function (e) {
//                                                    alert(e.responseText);
//                                                },
//                                                beforeSend: function () {
//                                                    $.blockUI({message: 'Aguarde, processando...'});
//                                                },
//                                                complete: function () {
//                                                    $.unblockUI({message: ''});
//                                                }
//                                            });
//                                        },
//
//                                    }
//                                },
//                                {field: 'ESAO_ALI_IPI', title: '%IPI', width: 150, align: 'right', sortable: true, formatter: "numberFormatter5c",//cellStyle: cellFormatter,
//                                    editable: {
//                                        type: 'text',
//                                        placement: "right",
//                                        toggle: 'click',
//                                        showbuttons: false,
//                                        mode: 'inline',
//                                        tpl: "<input type='text' style='width: 50px; '>",
//                                        select: 'always',
////                                        },
//                                        validate: function (value) {
//                                            var index = $(this).parents('tr').data('index');
//                                            var data = $('#table').bootstrapTable('getData');
////
//                                            if (value === "") {
//                                                value = "0";
//                                            }
//
//                                            if (value.indexOf(".") > 0) {
//                                                return "Valor informado é invalido";
//                                            }
//
//                                            if (isNaN(numberParse(value))) {
//                                                return 'Valor informado é invalido';
//                                            }
////
//                                            //
//                                            //
//                                            //
//                                            var formData = new FormData();
//                                            formData.append("ESAO_ID", data[index].ESAO_ID);
//                                            formData.append("ESAO_ALI_IPI", value);
//
//                                            $.ajax({
//                                                type: "post",
//                                                url: '?endpoint=Produto&action=atualizaIpi',
//                                                data: formData,
//                                                processData: false,
//                                                contentType: false,
//                                                success: function (data) {
//                                                    if (data["status_code"] !== undefined) {
//                                                        if (data["status_code"] === "OK") {
//
//                                                        } else {
//                                                            if (data["status_message"] !== null) {
//                                                                data = data["status_message"];
//                                                            }
//                                                            alert(data);
//                                                        }
//                                                    } else {
//                                                        alert(data);
//                                                    }
//                                                },
//                                                error: function (e) {
//                                                    alert(e.responseText);
//                                                },
//                                                beforeSend: function () {
//                                                    $.blockUI({message: 'Aguarde, processando...'});
//                                                },
//                                                complete: function () {
//                                                    $.unblockUI({message: ''});
//                                                }
//                                            });
//
//                                        },
//                                    },
//                                }
//                            ],
//                            data: data["status_message"]
//                        });
//
//                    } else {
//                        if (data["status_message"] !== null) {
//                            data = data["status_message"];
//                        }
//
//                        $("#modalAlertMessage").contents().find('body').html(data);
//                        $("#modalAlert").modal("show");
//                    }
//                } else {
//                    $("#modalErrorMessage").contents().find('body').html(data);
//                    $("#modalError").modal("show");
//                }
//            },
//            error: function (e) {
//                $("#modalErrorMessage").contents().find('body').html(e.responseText);
//                $("#modalError").modal("show");
//            },
//            beforeSend: function () {
//                $.blockUI({message: 'Aguarde, processando...'});
//            },
//            complete: function () {
//                $.unblockUI({message: ''});
//            }
//        });

        $('#table').on('click-row.bs.table', function (e, r, $element) {
            $('.success').removeClass('success');
            $($element).addClass('success');

            row = r;
        });

        $('#add').on('click', function () {
            $(location).attr('href', '?endpoint=Produto&action=new');
        });

        $('#edit').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }

            $(location).attr('href', '?endpoint=Produto&action=edit&code=' + row.ESAO_ID);
        });

        $('#remove').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }

            $(location).attr('href', '?endpoint=Produto&action=remove&code=' + row.ESAO_ID);
        });

        $('#view').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }

            $(location).attr('href', '?endpoint=Produto&action=view&code=' + row.ESAO_ID);
        });

        $('#sync').on('click', function () {
            $.ajax({
                type: "post",
                url: '?endpoint=Produto&action=sync',
                dataType: 'json',
                success: function (data) {
                    if (data["status_code"] !== undefined) {
                        if (data["status_code"] === "OK") {

                            alert("Sincronização executada com sucesso");

                            $(location).attr('href', '?endpoint=Produto&action=show_ui');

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
                    $.blockUI({message: 'Aguarde, processando...'});
                },
                complete: function () {
                    $.unblockUI({message: ''});
                }
            });
        });

    } else if (action === "create" || action === "edit" || action === "remove" || action === "view") {

        if (action === 'new') {

            //$("#ESAO_FILIAL").val(store);

            $("#submit").attr("value", "Incluir");

        } else if (action === 'edit' || action === 'remove' || action === 'view') {

            if (action === 'edit') {

                $("#submit").attr("value", "Alterar");

            } else if (action === 'remove' || action === 'view') {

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
                url: '?endpoint=Produto&action=find&code=' + code,
                dataType: 'json',
                success: function (data) {
                    if (data["status_code"] === "OK") {

                        $("#ESAO_ID").val(data.status_message["ESAO_ID"]);
                        $("#ESAO_FILIAL").val(data.status_message["ESAO_FILIAL"]);
                        $("#ESAO_COD_PRO").val(data.status_message["ESAO_COD_PRO"]);
                        $("#ESAO_NUM_PROD").val(data.status_message["ESAO_NUM_PROD"]);
                        $("#ESAO_DESCRICAO").val(data.status_message["ESAO_DESCRICAO"]);
                        $("#ESAO_PESO_LIQUIDO").val(data.status_message["ESAO_PESO_LIQUIDO"]);
                        $("#ESAO_PESO_BRUTO").val(data.status_message["ESAO_PESO_BRUTO"]);
                        $("#ESAO_ALI_IPI").val(data.status_message["ESAO_ALI_IPI"]);
                        $("#ESAO_ALI_ST").val(data.status_message["ESAO_ALI_ST"]);


                        //$("#ESAO_SERIAL").val(data.status_message["ESAO_SERIAL"]);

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

            $.ajax({
                type: "post",
                enctype: 'multipart/form-data',
                url: '?endpoint=Produto&action=' + action + '&code=' + code,
                data: formData,
                processData: false,
                contentType: false,
                success: function (data) {
                    if (data["status_code"] !== undefined) {
                        if (data["status_code"] === "OK") {
                            $(location).attr('href', '?endpoint=Produto&action=show_ui');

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
            $(location).attr('href', '?endpoint=Produto&action=show_ui');
        });
    }
});

function numberFormatter5c(value) {
    value = formatMoney(value, 5, "", ".", ",");

    return "" + value + "";
}
