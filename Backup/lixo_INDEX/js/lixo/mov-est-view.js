var action = $.url().param('action');
var code = $.url().param('code');
var self = 'mov-est-view.php';
var url = loadURL();
var row = null;

$(document).ready(function () {
    
    if (action === 'show_ui') {
        
        loadData(url + '?endpoint=mov-est&action=enum', $('#table'));
        
        $('#table').on('click-row.bs.table', function (e, r, $element) {
            $('.success').removeClass('success');
            $($element).addClass('success');
            
            row = r;
        });

        $('#add').on('click', function () {
            $(location).attr('href', self + '?action=new');
        });
        
        $('#edit').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }
            
            $(location).attr('href', self + '?action=edit&code=' + row.HA_CODIGO);
        });        
        
        $('#remove').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }
            
            $(location).attr('href', self + '?action=remove&code=' + row.HA_CODIGO);
        }); 
        
        $('#view').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }
            
            $(location).attr('href', self + '?action=view&code=' + row.HA_CODIGO);
        });  
        
        $('#sync').on('click', function () {
            $.ajax({
                type: "post",
                url: url + "?endpoint=mov-est&action=sync",
                dataType: 'json',
                success: function (data) {
                    if (data["status_code"] === "OK") {
                        
                        alert("Sincronização executada com sucesso");
                        
                        $(location).attr('href', self + '?action=show_ui');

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
        });
        
        $('#dist').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }
            
            $(location).attr('href', self + '?action=dist&code=' + row.HA_CODIGO);
        });         
        
    } else if (action === "new" || action === "edit" || action === "remove" || action === "view" ) {
        
        
        $("#add-item").on("click", function () {
            
            $('#action').val('addItem');
            
            //var length = $("#table-item").bootstrapTable("getData").length-1;
            //var index = parseInt($("#table-item").bootstrapTable("getData")[length].DOCAG_ITEM) + 1;
            
            $("#distribuicao-popup").modal("show");
        });
        
        if (action === 'new') {

            //$("#HA_CODIGO").val(0);
            //$("#AZ_FILIAL").val(store);
            $("#HA_COD_PRODUTO").val("0");
            $("#HA_TP_MOV").val("");
            
            $("#submit").attr("value", "Incluir");

        } else if (action === 'edit' || action === 'remove' || action === 'view' ) {

            if (action === 'edit'){

                $("#submit").attr("value", "Distribuir");

            }else if (action === 'remove' || action === 'view') {

                //$("#panel1 *").attr("readonly", "readonly");
                //$("#panel1").attr("readonly", "readonly");        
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
                url: url + '?endpoint=mov-est&action=find&code=' + code,
                dataType: 'json',
                success: function (data) {
                    if (data["status_code"] === "OK") {
                        
                        //$("#HA_CODIGO").val(data.status_message["HA_CODIGO"]);
                        //$("#AZ_FILIAL").val(data.status_message["AZ_FILIAL"]);
                        $("#HA_COD_PRODUTO").val(data.status_message["produtoBO"].ESAO_DESCRICAO);
                        $("#HA_TP_MOV").val(data.status_message["HA_TP_MOV"]);
                        $("#HA_QTD").val(qtdFormatter(data.status_message["HA_QTD"]));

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
                url: url + '?endpoint=mov-est&action=' + action + '&code=' + code,
                data: formData,
                processData: false,
                contentType: false,
                success: function (data) {
                    if (data["status_code"] === "OK") {
                        $(location).attr('href', self + '?action=show_ui');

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
            $(location).attr('href', self + '?action=show_ui');
        });        
    
    } else if (action === "dist") {
        
        $('#ESAU_COD_LOCAL').setAutoComleteUI(url + "?endpoint=local&action=autocomplete");
        
        $.ajax({
            type: "post",
            url: url + "?endpoint=mov-est&action=find&code=" + code,
            dataType: 'json',
            success: function (data) {
                if (data["status_code"] === "OK") {
                    
                    var bo = data["status_message"];
                    
                    $("#HA_COD_PRODUTO").val(bo.produtoBO.ESAO_DESCRICAO);
                    $("#HA_COD_PRODUTO").data("value", data.status_message["HA_COD_PRODUTO"]);
                    $("#HA_TP_MOV").val(bo.HA_TP_MOV==="E"? "Entrada" : "Saida");
                    $("#HA_QTD").val(bo.HA_QTD_REST);
                    
                    loadData(url + "?endpoint=mov-est-local&action=enum&filter=ESAU_COD_PRODUTO='" + bo.HA_COD_PRODUTO + "'", $('#dist-table'));
                    
                    //alert("Sincronização executada com sucesso");

                    //$(location).attr('href', self + '?action=show_ui');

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
        
        $("#dist-ok").on("click", function(){
            //$("#action").val("add");
            $("#ESAU_COD_PRODUTO").val($("#HA_COD_PRODUTO").data("value"));
            
            $("#dist-popup").modal("show");
        });
        
        $("#dist-cancel").on("click", function(){
           $(location).attr('href', self + '?action=show_ui');
        });
        
        $("#form2").submit(function (e) {

            e.preventDefault();

            var formData = new FormData($(this)[0]);
            formData.append("ESAU_COD_LOCAL", $("#ESAU_COD_LOCAL").data("value"));
            formData.append("ESAU_FILIAL", 0);
            formData.append("ESAU_TIPO_PRODUTO", "P");
            
            $.ajax({
                type: "post",
                enctype: 'multipart/form-data',
                url: url + '?endpoint=mov-est-local&action=add&code=' + code,
                data: formData,
                processData: false,
                contentType: false,
                success: function (data) {
                    if (data["status_code"] === "OK") {
                        $(location).attr('href', self + '?action=dist&code=' + code);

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
                    $('#dist-popup-submit').attr("disabled", true);
                },
                complete: function () {
                    $('#dist-popup-submit').attr("disabled", false);
                }
            });
        });        
    }
});

function statusFormatter(value) {
    
    if (value === "AD") {
        value = "<span class='label label-default btn-xs'>Aguardando Distribuição</span>";

    } else if (value === "DP") {
        value = "<span class='label label-warning btn-xs'>Distribuido Parcialmente</span>";        
        
    } else if (value === "DI") {
        value = "<span class='label label-success btn-xs'>Distribuido</span>";
    }

    return value;
}