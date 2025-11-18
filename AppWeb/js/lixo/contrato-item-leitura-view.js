var action = $.url().param('action');
var store = $.url().param('store');
var code = $.url().param('code');
var url = loadURL();

var row = null;

$(document).ready(function () {
    
    if (action === 'show_ui') {
        
        loadData(url + '?endpoint=contrato-item-leitura&action=enum&filter=CTRAF_FILIAL_COD=' + store, $('#table'));

        $('#table').on('click-row.bs.table', function (e, r, $element) {
            $('.success').removeClass('success');
            $($element).addClass('success');
            
            row = r;
        });

        $('#add').on('click', function () {
            $(location).attr('href', '?endpoint=contrato-item-leitura&action=new_record&store=' + store);
        });
        
        $('#remove').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }
            
            $(location).attr('href', '?endpoint=contrato&action=remove_record&store=' + store + '&code=' + row.CTRAH_ID);
        }); 
     
        
    } else if (action === "new_record" || action === "edit_record" || action === "remove_record" || action === "view_record") {
        
        $('#CTRAH_CONTRATO_ITEM_ID').setAutoComleteUI(url + "?endpoint=contrato&action=autocomplete");
        
        if (action === 'new_record') {

            $("#CTRAH_DATA_LEITURA").val(moment(new Date()).format('YYYY-MM-DD'));
            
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
                url: url + '?endpoint=contrato-item-leitura&action=find&store=' + store + '&code=' + code,
                dataType: 'json',
                success: function (data) {
                    if (data["status_code"] === "OK") {
                        
                        $("#CTRAH_CONTRATO_ITEM_ID").val(data.status_message["CTRAH_CONTRATO_ITEM_ID"]);
                        $("#CTRAH_DATA_LEITURA").val(data.status_message["CTRAH_DATA_LEITURA"]);
                        $("#CTRAH_MES_REF").val(data.status_message["CTRAH_MES_REF"]);
                        $("#CTRAH_LEITURA_ANTERIOR").val(data.status_message["CTRAH_LEITURA_ANTERIOR"]);
                        $("#CTRAH_LEITURA_ATUAL").val(data.status_message["CTRAH_LEITURA_ATUAL"]);
                        $("#CTRAH_COPIAS_UTILIZADAS").val(data.status_message["CTRAH_COPIAS_UTILIZADAS"]);
                        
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
                action = "add";

            } else if (action === "edit_record") {
                action = "update";

            } else if (action === "remove_record") {
                var ret = confirm("Confirma a exclusão do registro selecionado?");
                if (!ret) {
                    return false;
                }

                action = "delete";
            }

            e.preventDefault();

            var formData = new FormData($(this)[0]);
            formData.append("CTRAH_CONTRATO_ITEM_ID", $("#CTRAH_CONTRATO_ITEM_ID").attr("placeholder"));

            $.ajax({
                type: "post",
                enctype: 'multipart/form-data',
                url: url + '?endpoint=contrato-item-leitura&action=' + action + '&store=' + store + '&code=' + code,
                data: formData,
                processData: false,
                contentType: false,
                success: function (data) {
                    if (data["status_message"] === "OK") {
                        $(location).attr('href', '?endpoint=contrato-item-leitura&action=show_ui&store=' + store);

                    } else {
                        //if (data["status_data"] !== null) {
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
            $(location).attr('href', '?endpoint=contrato-item-leitura&action=show_ui&store=' + store);
        });     
    }
});

//function actionFormatter(value, row, index) {
//    return [
//        '<table border="0" cellpadding="10"><tr>',
//        '<td align="center"><a href="#" class="btn btn-info btn-xs edit"><i class="fa fa-pencil"></i></a></td>',
//        '<td align="center"><a href="#" class="btn btn-danger btn-xs delete"><i class="fa fa-trash-o"></i></a></td>',
//        '<td align="center"><a href="#" class="btn btn-warning btn-xs view"><i class="fa fa-id-card-o"></i></a></td>',
//        '</tr></table>'
//    ].join('');
//}
