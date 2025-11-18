var action = $.url().param('action');
var code = $.url().param('code');
var self = 'documento-view.php';
var url = loadURL();
var row = null;

$(document).ready(function () {
    
    if (action === 'show_ui') {
        
        loadData(url + '?endpoint=documento&action=enum', $('#table'));
        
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
            
            $(location).attr('href', self + '?action=edit&code=' + row.QUAAQ_ID);
        });        
        
        $('#remove').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }
            
            $(location).attr('href', self + '?action=remove&code=' + row.QUAAQ_ID);
        }); 
        
        $('#view').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }
            
            $(location).attr('href', self + '?action=view&code=' + row.QUAAQ_ID);
        });  
        
        $('#revision').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }
            
            $(location).attr('href', self + '?action=revision&code=' + row.QUAAQ_ID);
        });         
        
    } else if (action === "new" || action === "edit" || action === "remove" || action === "view") {
        
        $('#QUAAQ_TIPO_ID').setAutoComleteUI(url + "?endpoint=documento-tipo&action=autocomplete");
        $('#QUAAQ_PROP_ID').setAutoComleteUI(url + "?endpoint=parceiro&action=autocomplete");
        $('#QUAAQ_DEPART_ID').setAutoComleteUI(url + "?endpoint=departamento&action=autocomplete");
        $('#QUAAQ_LOCAL_ID').setAutoComleteUI(url + "?endpoint=documento-local&action=autocomplete");
        
        if (action === 'new') {

            $("#QUAAQ_ID").val(0);
            $("#QUAAQ_FILIAL_COD").val(0);
            $("#QUAAQ_NUMERO").val("");
            $("#QUAAQ_DESCRICAO").val("");
            $("#QUAAQ_TIPO_ID").val("");
            $("#QUAAQ_CATEG_ID").val("");
            $("#QUAAQ_CATEG_SUB_ID").val("");
            $("#QUAAQ_PROP_ID").val("");
            $("#QUAAQ_DEPART_ID").val("");
            $("#QUAAQ_LOCAL_ID").val("");
            $("#QUAAQ_ARQUIVO_NOME").val("");
            $("#QUAAQ_NUM_REV").val("");
            //$("#QUAAQ_DATA_REV").val("");
            //$("#QUAAQ_DESC_REV").val("");
            $("#QUAAQ_STATUS").val("AT");
            $("#QUAAQ_INATIVO").prop('checked', false);
            
            $("#QUAAQ_ARQUIVO").hide();
            
            $("#submit").attr("value", "Incluir");

        } else if (action === 'edit' || action === 'remove' || action === 'view') {

            if (action === 'edit'){

                $("#submit").attr("value", "Alterar");

            }else if (action === 'remove' || action === 'view') {

                $("#panel1 *").attr("readonly", "readonly");
                $("#panel2 *").attr("readonly", "readonly");

                $("#file-upload").hide();

                if (action === 'remove') {
                    $("#submit").attr("value", "Excluir");

                } else if (action === 'view') {
                    $("#submit").hide();
                }
            }

            $.ajax({
                type: "post",
                url: url + '?endpoint=documento&action=find&code=' + code,
                dataType: 'json',
                success: function (data) {
                    if (data["status_code"] === "OK") {
                        
                        $("#QUAAQ_ID").val(data.status_message["QUAAQ_ID"]);
                        $("#QUAAQ_FILIAL_COD").val(data.status_message["QUAAQ_FILIAL_COD"]);
                        $("#QUAAQ_NUMERO").val(data.status_message["QUAAQ_NUMERO"]);
                        $("#QUAAQ_DESCRICAO").val(data.status_message["QUAAQ_DESCRICAO"]);

                        var documentoTipoBO = data.status_message["documentoTipoBO"];
                        if(documentoTipoBO !== null){
                            $("#QUAAQ_TIPO_ID").val(documentoTipoBO["QUAAN_DESCRICAO"]);
                            $("#QUAAQ_TIPO_ID").data("value", data.status_message["QUAAQ_TIPO_ID"]);
                        }

                        $("#QUAAQ_CATEG_ID").val(data.status_message["QUAAQ_CATEG_ID"]);
                        $("#QUAAQ_CATEG_SUB_ID").val(data.status_message["QUAAQ_CATEG_SUB_ID"]);
                        
                        var parceiroBO = data.status_message["parceiroBO"];
                        if(parceiroBO !== null){
                            $("#QUAAQ_PROP_ID").val(parceiroBO["AN_NOME"]);
                            $("#QUAAQ_PROP_ID").data("value", data.status_message["QUAAQ_PROP_ID"]);
                        }

                        var departamentoBO = data.status_message["departamentoBO"];
                        if(departamentoBO !== null){
                            $("#QUAAQ_DEPART_ID").val(departamentoBO["GERAF_DESCRICAO"]);
                            $("#QUAAQ_DEPART_ID").data("value", data.status_message["QUAAQ_DEPART_ID"]);
                        }
                        
                        var localBO = data.status_message["localBO"];
                        if(localBO !== null){
                            $("#QUAAQ_LOCAL_ID").val(data.status_message["localBO"]["QUAAM_DESCRICAO"]);
                            $("#QUAAQ_LOCAL_ID").data("value", data.status_message["QUAAQ_LOCAL_ID"]);
                        }
                        
                        //$("#QUAAQ_ARQUIVO_NOME").val(data.status_message["QUAAQ_ARQUIVO_NOME"]);
                        $("#QUAAQ_ARQUIVO_NOME").attr("href", data.status_message["QUAAQ_ARQUIVO_NOME"]);
                        $("#QUAAQ_ARQUIVO_NOME").html(data.status_message["QUAAQ_ARQUIVO_NOME"]);
                        
                        $("#QUAAQ_NUM_REV").val(data.status_message["QUAAQ_NUM_REV"]);
                        //$("#QUAAQ_DATA_REV").val(data.status_message["QUAAQ_DATA_REV"]);
                        //$("#QUAAQ_DESC_REV").val(data.status_message["QUAAQ_DESC_REV"]);
                        $("#QUAAQ_STATUS").val(data.status_message["QUAAQ_STATUS"]);
                        $("#QUAAQ_INATIVO").prop('checked', data.status_message["QUAAQ_INATIVO"] === 1 ? true : false);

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
            formData.append("QUAAQ_TIPO_ID", $("#QUAAQ_TIPO_ID").data("value"));
            formData.append("QUAAQ_PROP_ID", $("#QUAAQ_PROP_ID").data("value"));
            formData.append("QUAAQ_DEPART_ID", $("#QUAAQ_DEPART_ID").data("value"));
            formData.append("QUAAQ_LOCAL_ID", $("#QUAAQ_LOCAL_ID").data("value"));
            formData.append("QUAAQ_ARQUIVO_NOME", $("#QUAAQ_ARQUIVO_NOME").html());
            
            $.ajax({
                type: "post",
                enctype: 'multipart/form-data',
                url: url + '?endpoint=documento&action=' + action + '&code=' + code,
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
        
    } else if (action === "revision") {
        
        $("#form2").submit(function (e) {
            
            e.preventDefault();

            var formData = new FormData($(this)[0]);
            
            $.ajax({
                type: "post",
                enctype: 'multipart/form-data',
                url: url + '?endpoint=documento&action=' + action + '&code=' + code,
                data: formData,
                processData: false,
                contentType: false,
                success: function (data) {
                    if (data["status_code"] !== undefined) {
                        if (data["status_code"] === "OK") {
                            $(location).attr('href', self + '?action=show_ui');

                        } else {
                            if (data["status_message"] !== null) {
                                data = data["status_message"];
                            }

                            $("#modalAlertMessage").contents().find('body').html(data);
                            $("#modalAlert").modal("show");
                        }
                        
                    }else{
                        $("#modalAlertMessage").contents().find('body').html(data);
                        $("#modalAlert").modal("show");                        
                    }
                },
                error: function (e) {
                    $("#modalErrorMessage").contents().find('body').html(e.responseText);
                    $("#modalError").modal("show");
                },
                beforeSend: function () {
                    $('#revision-submit').attr("disabled", true);
                },
                complete: function () {
                    $('#revision-submit').attr("disabled", false);
                }
            });

        });
        
        $("#revision-cancel").on('click', function (e) {
            $(location).attr('href', self + '?action=show_ui');
        });
        
    }
});

function fileFormatter(value) {
    //var values = value.split('|');
    //value = values[0];
    //value = "<span class='label label-default btn-xs'>Iniciada</span>";
    if(value !== null){
        value = "<a href=\"" + value + "\" class=\"label label-info\" id=\"QUAAQ_ARQUIVO\" name=\"QUAAQ_ARQUIVO\" target=\"_blank\">&nbsp;<i class=\"fa fa-cloud\"></i>&nbsp;Download</a>";
    }
    
    return value;
}