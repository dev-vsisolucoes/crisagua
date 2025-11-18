var action = $.url().param('action');
var code = $.url().param('code');
var row = null;

$(document).ready(function () {
    
    if (action === 'show_ui') {
        
        loadData('?endpoint=Usuario&action=enum', $('#table'));
        
        $('#table').on('click-row.bs.table', function (e, r, $element) {
            $('.success').removeClass('success');
            $($element).addClass('success');
            
            row = r;
        });

        $('#add').on('click', function () {
            $(location).attr('href', '?endpoint=Usuario&action=create');
        });
        
        $('#edit').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }
            
            $(location).attr('href', '?endpoint=Usuario&action=edit&code=' + row.SYSAQ_ID);
        });        
        
        $('#remove').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }
            
            $(location).attr('href', '?endpoint=Usuario&action=remove&code=' + row.SYSAQ_ID);
        }); 
        
        $('#view').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }
            
            $(location).attr('href', '?endpoint=Usuario&action=view&code=' + row.SYSAQ_ID);
        });        
        
    } else if (action === "create" || action === "edit" || action === "remove" || action === "view") {
        
//        $('#SYSAQ_PARCEIRO_ID').setAutoComleteUI("?endpoint=parceiro&action=autocomplete");
        $('#SYSAQ_PARCEIRO_ID').buildDropDown("?endpoint=Parceiro&action=enum&filter=AN_TIPO_CAD='VE'&order=AN_NOME", "AN_NOME", "AN_CODIGO");
        $('#SYSAQ_PARCEIRO_ID').append(new Option("", ""));
        $("#SYSAQ_PARCEIRO_ID").val("");
//        
//        $('#SYSAQ_CR').multiselect({
//            includeSelectAllOption: true,
//            enableFiltering: true,
//            enableCaseInsensitiveFiltering: true,
//            maxHeight: 250,
//            numberDisplayed: -1,
//            buttonWidth: '100%'
//        });
        
//        $.ajax({
//            type: "post",
//            url: '?endpoint=centro-resultado&action=enum',
//            dataType: 'json',
//            success: function (data) {
//                if (data["status_code"] === "OK") {
//                    
//                    data["status_message"].forEach(function(item){
//                        $("#SYSAQ_CR").append(new Option(item.GEDAL_DESCRICAO, item.GEDAL_ID));
//                    });
//                    
//                    $('#SYSAQ_CR').multiselect('rebuild');
//
//                } else {
//
//                    if (data["status_message"] !== null) {
//                        data = data["status_message"];
//                    }
//
//                    $("#modalAlertMessage").contents().find('body').html(data);
//                    $("#modalAlert").modal("show");
//                }
//            },
//            error: function (e) {
//                $("#modalErrorMessage").contents().find('body').html(e.responseText);
//                $("#modalError").modal("show");
//            }
//        });          
        
//        $('#SYSAQ_DEPART').multiselect({
//            includeSelectAllOption: true,
//            enableFiltering: true,
//            enableCaseInsensitiveFiltering: true,
//            maxHeight: 250,
//            numberDisplayed: -1,
//            buttonWidth: '100%'
//        });
//        
//        $.ajax({
//            type: "post",
//            url: '?endpoint=departamento&action=enum',
//            dataType: 'json',
//            success: function (data) {
//                if (data["status_code"] === "OK") {
//                    
//                    data["status_message"].forEach(function(item){
//                        $("#SYSAQ_DEPART").append(new Option(item.GERAF_DESCRICAO, item.GERAF_ID));
//                    });
//                    
//                    $('#SYSAQ_DEPART').multiselect('rebuild');
//
//                } else {
//
//                    if (data["status_message"] !== null) {
//                        data = data["status_message"];
//                    }
//
//                    $("#modalAlertMessage").contents().find('body').html(data);
//                    $("#modalAlert").modal("show");
//                }
//            },
//            error: function (e) {
//                $("#modalErrorMessage").contents().find('body').html(e.responseText);
//                $("#modalError").modal("show");
//            }
//        });         
//        
//        $('#SYSAQ_TP_DOC').multiselect({
//            includeSelectAllOption: true,
//            enableFiltering: true,
//            enableCaseInsensitiveFiltering: true,
//            maxHeight: 250,
//            numberDisplayed: -1,
//            buttonWidth: '100%'
//        });        
//        
//        $.ajax({
//            type: "post",
//            url: '?endpoint=documento-tipo&action=enum',
//            dataType: 'json',
//            success: function (data) {
//                if (data["status_code"] === "OK") {
//                    
//                    data["status_message"].forEach(function(item){
//                        $("#SYSAQ_TP_DOC").append(new Option(item.QUAAN_DESCRICAO, item.QUAAN_ID));
//                    });
//                    
//                    $('#SYSAQ_TP_DOC').multiselect('rebuild');
//
//                } else {
//
//                    if (data["status_message"] !== null) {
//                        data = data["status_message"];
//                    }
//
//                    $("#modalAlertMessage").contents().find('body').html(data);
//                    $("#modalAlert").modal("show");
//                }
//            },
//            error: function (e) {
//                $("#modalErrorMessage").contents().find('body').html(e.responseText);
//                $("#modalError").modal("show");
//            }
//        });         
//      
        
//        $('#SYSAQ_CR').multiselect('rebuild');
//        
//        $('#SYSAQ_DEPART').multipleSelect({
//            filter: true
//        });
//        
//        $('#SYSAQ_TP_DOC').multipleSelect({
//            filter: true
//        });        
    
        if (action === 'create') {

            $("#SYSAQ_ID").val(0);
            $("#SYSAQ_NUMERO").val("0");
            $("#SYSAQ_NOME").val("");
            $("#SYSAQ_SENHA").val("");
            $("#SYSAQ_TIPO").val("US");
            
            $("#SYSAQ_PARCEIRO_ID").val("");
            //$("#SYSAQ_PARCEIRO_ID").data("value", null);
//            
//            $("#SYSAQ_MOSTRA_CENTRO_RESULTADO").prop('checked', false);
//            $("#SYSAQ_MOSTRA_DEPARTAMENTO").prop('checked', false);
//            $("#SYSAQ_MOSTRA_PARCEIRO").prop('checked', false);
//            $("#SYSAQ_MOSTRA_DOCUMENTO_TIPO").prop('checked', false);
//            $("#SYSAQ_MOSTRA_DOCUMENTO_CATEG").prop('checked', false);
//            $("#SYSAQ_MOSTRA_DOCUMENTO_SUBCATEG").prop('checked', false);
//            $("#SYSAQ_MOSTRA_LOCAL_ARMAZENAMENTO").prop('checked', false);
//            $("#SYSAQ_MOSTRA_DOCUMENTOS").prop('checked', false);
//            $("#SYSAQ_MOSTRA_CONTROLE_DIST").prop('checked', false);
//            $("#SYSAQ_MOSTRA_PARAMETRO").prop('checked', false);
//            $("#SYSAQ_MOSTRA_USUARIO").prop('checked', false);
////            $("#SYSAQ_INATIVO").prop('checked', false);
            
            $("#submit").attr("value", "Incluir");

        } else if (action === 'edit' || action === 'remove' || action === 'view') {

            if (action === 'edit'){

                $("#submit").attr("value", "Alterar");

            }else if (action === 'remove' || action === 'view') {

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
                url: '?endpoint=Usuario&action=find&code=' + code,
                dataType: 'json',
                success: function (data) {
                    if (data["status_code"] === "OK") {
                        
                        $("#SYSAQ_ID").val(data.status_message["SYSAQ_ID"]);
                        $("#SYSAQ_NUMERO").val(data.status_message["SYSAQ_NUMERO"]);
                        $("#SYSAQ_NOME").val(data.status_message["SYSAQ_NOME"]);
                        $("#SYSAQ_SENHA").val(data.status_message["SYSAQ_SENHA"]);
                        $("#SYSAQ_TIPO").val(data.status_message["SYSAQ_TIPO"]);
                        
                        $("#SYSAQ_PARCEIRO_ID").val(data.status_message["SYSAQ_PARCEIRO_ID"]);
                        
//                        bo = data.status_message["parceiroBO"];
//                        if(bo !== null){
//                            $("#SYSAQ_PARCEIRO_ID").val(bo["AN_NOME"]);
//                        }  
//                        
//                        $("#SYSAQ_MOSTRA_CENTRO_RESULTADO").prop('checked', data.status_message["SYSAQ_MOSTRA_CENTRO_RESULTADO"] === 1 ? true : false);
//                        $("#SYSAQ_MOSTRA_DEPARTAMENTO").prop('checked', data.status_message["SYSAQ_MOSTRA_DEPARTAMENTO"] === 1 ? true : false);
//                        $("#SYSAQ_MOSTRA_PARCEIRO").prop('checked', data.status_message["SYSAQ_MOSTRA_PARCEIRO"] === 1 ? true : false);
//                        $("#SYSAQ_MOSTRA_DOCUMENTO_TIPO").prop('checked', data.status_message["SYSAQ_MOSTRA_DOCUMENTO_TIPO"] === 1 ? true : false);
//                        $("#SYSAQ_MOSTRA_DOCUMENTO_CATEG").prop('checked', data.status_message["SYSAQ_MOSTRA_DOCUMENTO_CATEG"] === 1 ? true : false);
//                        $("#SYSAQ_MOSTRA_DOCUMENTO_SUBCATEG").prop('checked', data.status_message["SYSAQ_MOSTRA_DOCUMENTO_SUBCATEG"] === 1 ? true : false);
//                        $("#SYSAQ_MOSTRA_LOCAL_ARMAZENAMENTO").prop('checked', data.status_message["SYSAQ_MOSTRA_LOCAL_ARMAZENAMENTO"] === 1 ? true : false);
//                        $("#SYSAQ_MOSTRA_DOCUMENTOS").prop('checked', data.status_message["SYSAQ_MOSTRA_DOCUMENTOS"] === 1 ? true : false);
//                        $("#SYSAQ_MOSTRA_CONTROLE_DIST").prop('checked', data.status_message["SYSAQ_MOSTRA_CONTROLE_DIST"] === 1 ? true : false);
//                        $("#SYSAQ_MOSTRA_PARAMETRO").prop('checked', data.status_message["SYSAQ_MOSTRA_PARAMETRO"] === 1 ? true : false);
//                        $("#SYSAQ_MOSTRA_USUARIO").prop('checked', data.status_message["SYSAQ_MOSTRA_USUARIO"] === 1 ? true : false);
//                        
//                        
//                        
////                        $("#SYSAQ_INATIVO").prop('checked', data.status_message["SYSAQ_INATIVO"] === 1 ? true : false);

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
            //formData.append("SYSAQ_PARCEIRO_ID", $("#SYSAQ_PARCEIRO_ID").data("value"));
            
            $.ajax({
                type: "post",
                enctype: 'multipart/form-data',
                url: '?endpoint=Usuario&action=' + action + '&code=' + code,
                data: formData,
                processData: false,
                contentType: false,
                success: function (data) {
                    if (data["status_code"] === "OK") {
                        $(location).attr('href', '?endpoint=Usuario&action=show_ui');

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
            $(location).attr('href', '?endpoint=Usuario&action=show_ui');
        });        
    }
});