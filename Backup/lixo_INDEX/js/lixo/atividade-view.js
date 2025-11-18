var action = $.url().param('action');
var store = $.url().param('store');
var code = $.url().param('code');
var url = loadURL();

var row = null;

$(document).ready(function () {
    
    if (action === 'show_ui') {
        
        loadData(url + '?endpoint=atividade&action=enum&filter=FILIAL=' + store, $('#table'));
        
//        window.actionEvents = {
//            'click .edit': function (e, value, row, index) {
//                $(location).attr('href', endpoint + 'action=edit_record&store=' + row.FILIAL + '&code=' + row.COD_ATIV);
//            },
//            'click .delete': function (e, value, row, index) {
//                $(location).attr('href', endpoint + 'action=remove_record&store=' + row.FILIAL + '&code=' + row.COD_ATIV);
//            },
//            'click .view': function (e, value, row, index) {
//                $(location).attr('href', endpoint + 'action=view_record&store=' + row.FILIAL + '&code=' + row.COD_ATIV);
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
            $(location).attr('href', 'index.php?endpoint=atividade&action=new_record&store=' + store);
        });
        
        $('#edit').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }
            
            $(location).attr('href', 'index.php?endpoint=atividade&action=edit_record&store=' + row.FILIAL + '&code=' + row.COD_ATIV);
        });        
        
        $('#remove').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }
            
            $(location).attr('href', 'index.php?endpoint=atividade&action=remove_record&store=' + row.FILIAL + '&code=' + row.COD_ATIV);
        }); 
        
        $('#view').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }
            
            $(location).attr('href', 'index.php?endpoint=atividade&action=view_record&store=' + row.FILIAL + '&code=' + row.COD_ATIV);
        });        
        
    } else if (action === "new_record" || action === "edit_record" || action === "remove_record" || action === "view_record") {
        
        if (action === 'new_record') {

            $("#FILIAL").val(store);
            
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
                url: 'index.php?endpoint=atividade&action=find_record&store=' + store + '&code=' + code,
                dataType: 'json',
                success: function (data) {
                    if (data["status_message"] === "Success") {
                        
                        $("#FILIAL").val(data.status_data["FILIAL"]);
                        $("#COD_ATIV").val(data.status_data["COD_ATIV"]);
                        $("#DESCRICAO").val(data.status_data["DESCRICAO"]);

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
                url: 'index.php?endpoint=atividade&action=' + action + '&store=' + store + '&code=' + code,
                data: formData,
                processData: false,
                contentType: false,
                success: function (data) {
                    if (data["status_message"] === "Success") {
                        $(location).attr('href', 'index.php?endpoint=atividade&action=show_ui&store=' + store);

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
            $(location).attr('href', 'index.php?endpoint=atividade&action=show_ui&store=' + store);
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

