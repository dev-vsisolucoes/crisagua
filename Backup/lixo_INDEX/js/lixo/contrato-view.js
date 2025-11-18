var action = $.url().param('action');
var store = $.url().param('store');
var code = $.url().param('code');
var url = loadURL();

var row = null;

$(document).ready(function () {
    
    if (action === 'show_ui') {
        
        loadData(url + '?endpoint=contrato&action=enum&filter=CTRAF_FILIAL_COD=' + store, $('#table'));
        
//        window.actionEvents = {
//            'click .edit': function (e, value, row, index) {
//                $(location).attr('href', endpoint + 'action=edit_record&store=' + row.CTRAF_FILIAL_COD + '&code=' + row.COD_ATIV);
//            },
//            'click .delete': function (e, value, row, index) {
//                $(location).attr('href', endpoint + 'action=remove_record&store=' + row.CTRAF_FILIAL_COD + '&code=' + row.COD_ATIV);
//            },
//            'click .view': function (e, value, row, index) {
//                $(location).attr('href', endpoint + 'action=view_record&store=' + row.CTRAF_FILIAL_COD + '&code=' + row.COD_ATIV);
//            }
//        };   
        
////        $('#table').on('change', 'tr' , function (event) {
////            if($('.selected')){ 
////                alert('epa');
////            } 
////        }); 
//
//        $('#table').bootstrapTable({}).on('click-row.bs.table', function (e, row, $element) { 
//            alert('epa');
//        });
//
//        $('#add').on('click', function () {
//            //$(location).attr('href', endpoint + 'action=new_record');
//            //alert('getSelections: ' +  $('#table').bootstrapTable('getSelections'));
//        });   

        $('#table').on('click-row.bs.table', function (e, r, $element) {
            $('.success').removeClass('success');
            $($element).addClass('success');
            
            row = r;
        });

        $('#add').on('click', function () {
            $(location).attr('href', '?endpoint=contrato&action=new_record&store=' + store);
        });
        
        $('#edit').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }
            
            $(location).attr('href', '?endpoint=contrato&action=edit_record&store=' + store + '&code=' + row.CTRAF_ID);
        });        
        
        $('#remove').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }
            
            $(location).attr('href', '?endpoint=contrato&action=remove_record&store=' + store + '&code=' + row.CTRAF_ID);
        }); 
        
        $('#view').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }
            
            $(location).attr('href', '?endpoint=contrato&action=view_record&store=' + store + '&code=' + row.CTRAF_ID);
        });        
        
    } else if (action === "new_record" || action === "edit_record" || action === "remove_record" || action === "view_record") {
        
        $('#CTRAF_CLIENTE').setAutoComleteUI(url + "?endpoint=parceiro&action=autocomplete");
        
        $('#CTRAG_PRODUTO_ID').setAutoComleteUI(url + "?endpoint=produto&action=autocomplete");
        
        $('#CTRAG_NUM_COPIAS').on('keyup', function () {
            calcTotal();
        });
        
        $('#CTRAG_VALOR_UNIT').on('keyup', function () {
            calcTotal();
        });        
        
        $("#add-item").on("click", function () {
            
            $('#action').val('addItem');
            
            //var length = $("#table-item").bootstrapTable("getData").length-1;
            //var index = parseInt($("#table-item").bootstrapTable("getData")[length].DOCAG_ITEM) + 1;
            
            $("#contrato-item-popup").modal("show");
        });        
        
        if (action === 'new_record') {

            $("#CTRAF_FILIAL_COD").val(store);
            $("#CTRAF_VIGENCIA_DT_INICIO").val(moment(new Date()).format('YYYY-MM-DD'));
            $("#CTRAF_VIGENCIA_DT_FIM").val(moment(new Date()).format('YYYY-MM-DD'));
            //$("#CTRAF_VIGENCIA_DT_INICIO").val("2019-01-24");
            
            loadData(url + '?endpoint=contrato&action=enumItem&id=0', $('#table-item'));
            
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
                    $("#add-item").hide();
                    $("#submit").hide();
                }
            }

            $.ajax({
                type: "post",
                url: url + '?endpoint=contrato&action=find&store=' + store + '&code=' + code,
                dataType: 'json',
                success: function (data) {
                    if (data["status_code"] === "OK") {
                        
                        $("#CTRAF_NUMERO").val(data.status_message["CTRAF_NUMERO"]);
                        $("#CTRAF_CLIENTE").val(data.status_message["CTRAF_CLIENTE"]);
                        $("#CTRAF_VIGENCIA_DT_INICIO").val(data.status_message["CTRAF_VIGENCIA_DT_INICIO"]);
                        $("#CTRAF_VIGENCIA_DT_FIM").val(data.status_message["CTRAF_VIGENCIA_DT_FIM"]);
                        $("#CTRAF_PERIODICIDADE").val(data.status_message["CTRAF_PERIODICIDADE"]);
                        $("#CTRAF_STATUS").val(data.status_message["CTRAF_STATUS"]);
                        
                        loadTable($('#table-item'), data.status_message.ContratoItemBOList);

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

            $.ajax({
                type: "post",
                enctype: 'multipart/form-data',
                url: url + '?endpoint=contrato&action=' + action + '&store=' + store + '&code=' + code,
                data: formData,
                processData: false,
                contentType: false,
                success: function (data) {
                    if (data["status_message"] === "OK") {
                        $(location).attr('href', '?endpoint=contrato&action=show_ui&store=' + store);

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
            $(location).attr('href', '?endpoint=contrato&action=show_ui&store=' + store);
        });     
        
        //
        // item do contrato
        //
        $("#form2").submit(function (e) {

//            if (action === "new_record") {
//                action = "add";
//
//            } else if (action === "edit_record") {
//                action = "update";
//
//            } else if (action === "remove_record") {
//                var ret = confirm("Confirma a exclusão do registro selecionado?");
//                if (!ret) {
//                    return false;
//                }
//
//                action = "delete";
//            }

            e.preventDefault();

            var formData = new FormData($(this)[0]);

            $.ajax({
                type: "post",
                enctype: 'multipart/form-data',
                //url: url + '?endpoint=contrato&action=' + action + '&store=' + store + '&code=' + code,
                //url: url + '?endpoint=contrato&action=addItem',
                url: url + "?endpoint=contrato&action=" + $('#action').val() + "&index=" + $('#index').val(),
                data: formData,
                processData: false,
                contentType: false,
                success: function (data) {
                    if (data["status_code"] === "OK") {
                        
                        $('#contrato-item-popup').modal('toggle');
                        
                        loadTable($('#table-item'), data["status_message"]);
                        
                        //$(location).attr('href', '?endpoint=contrato&action=show_ui&store=' + store);

                    //} else {
                        //if (data["status_data"] !== null) {
                        //    data = data["status_message"];
                        //}

                        //$("#modalAlertMessage").contents().find('body').html(data["status_message"]);
                        //$("#modalAlert").modal("show");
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

function statusFormatter(value) {
    
    if (value === "VI") {
        value = "<span class='label label-default btn-xs'>Vigente</span>";

    } else if (value === "EN") {
        value = "<span class='label label-warning btn-xs'>Encerrado</span>";        
        
    } else if (value === "CA") {
        value = "<span class='label label-danger btn-xs'>Cancelado</span>";
    }

    return value;
}

function periodicidadeFormatter(value) {
    
    if (value === "AN") {
        value = "Anual";

    } else if (value === "ME") {
        value = "Mensal";        
        
    } else if (value === "QU") {
        value = "Quinzenal";
        
    } else if (value === "SE") {
        value = "Semanal";    
    }

    return value;
}

function calcTotal(){
    var nCopias = $('#CTRAG_NUM_COPIAS').val();
    var vUnit = $('#CTRAG_VALOR_UNIT').val();
    var vTotal = nCopias*vUnit;

    $('#CTRAG_VALOR_TOTAL').val(formatMoney(vTotal, 2, "", ".", ","));    
    //$('#CTRAG_VALOR_TOTAL').val(vTotal);
}