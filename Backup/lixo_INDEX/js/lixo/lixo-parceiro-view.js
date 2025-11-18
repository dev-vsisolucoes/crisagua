//var url = "../controllers/app-controller.php?controller=parceiro-controller";
var url = "../../core/rest/v1.0/?endpoint=parceiro";
var action = $.url().param('action');
var store = $.url().param('GEAN_COD_FILIAL');
var code = $.url().param('GEAN_CODIGO');

$(document).ready(function () {
    
    if (action === "show_ui") {
        //loadTable(url + "&action=list_data", $('#table'));
        $.ajax({
            url: url + "&action=find",
            dataType: "json",
            success: function (data) {
                if (data["status_message"] === "Success") {
                    //$("#table").bootstrapTable("destroy");

                    $("#table").bootstrapTable({
                        columns: [
                            {field: 'GEAN_CODIGO', title: 'Código', width: 10, align: 'left', sortable: true}, 
                            {field: 'GEAN_TIPO', title: 'Tipo', width: 10, align: 'left', sortable: true}, 
                            {field: 'GEAN_NOME', title: 'Nome', align: 'left', sortable: true}, 
                            {field: 'GEAN_FONE1', title: 'Fone', width: 100, align: 'left', sortable: true}, 
                            {field: 'GEAN_EMAIL', title: 'Email', width: 200, sortable: true}, 
                            {field: 'GEAN_IDEN_FISC_CNPJ_CPF', title: 'CNPJ./CPF.', width: 150, align: 'left', sortable: true}, 
                            {field: 'GEAN_IDEN_FISC_IE_RG', title: 'IE./RG.', width: 150, align: 'left', sortable: true}, 
                            {width: 100, align: 'center', formatter: 'actionFormatter', events: 'actionEvents'}, 
                        ],
                        data: data["status_data"],
                        formatLoadingMessage: function () {
                            return 'Carregando, por favor aguarde...';
                        },
                        formatRecordsPerPage: function (pageNumber) {
                            return pageNumber + ' linhas por pagina';
                        },
                        formatShowingRows: function (pageFrom, pageTo, totalRows) {
                            return 'Exibindo de ' + pageFrom + ' a ' + pageTo + ' de ' + totalRows + ' linhas';
                        },
                        formatSearch: function () {
                            return 'Buscar';
                        },
                        formatNoMatches: function () {
                            return 'Nenhum registro encontrado';
                        },  
                        formatRefresh: function () {
                            return 'Atualizar';
                        },                        
                        formatAllRows: function () {
                            return 'Todos';
                        }
                    });
                    
                    //$("#table").rwdTables();

                } else {
                    if (data["status_message"] !== null) {
                        data = data["status_message"];
                    }

                    alert(data);
                }
            },
            error: function (e) {
                alert(e.responseText);
            }
        });        
        
        window.actionEvents = {
            'click .edit': function (e, value, row, index) {
                $(location).attr('href', url + '&action=edit_record&GEAN_COD_FILIAL=0&GEAN_CODIGO=' + row.GEAN_CODIGO);
            },
            'click .delete': function (e, value, row, index) {
                $(location).attr('href', url + '&action=remove_record&GEAN_COD_FILIAL=0&GEAN_CODIGO=' + row.GEAN_CODIGO);
            },
            'click .view': function (e, value, row, index) {
                $(location).attr('href', url + '&action=view_record&GEAN_COD_FILIAL=0&GEAN_CODIGO=' + row.GEAN_CODIGO);
            }
        };        

        $('#add').on('click', function () {
            $(location).attr('href', url + "&action=new_record");
        });   
        
    } else if (action === "new_record" || action === "edit_record" || action === "remove_record" || action === "view_record") {
        
        if (action === 'new_record') {

            $("#submit").attr("value", "Incluir");

        } else if (action === 'edit_record' || action === 'remove_record' || action === 'view_record') {

            if (action === 'edit_record'){

                $("#submit").attr("value", "Alterar");

            }else if (action === 'remove_record' || action === 'view_record') {

                $("#panel1 *").attr("readonly", "readonly");
                $("#panel2 *").attr("readonly", "readonly");
                $("#panel3 *").attr("readonly", "readonly");
                $("#panel4 *").attr("readonly", "readonly");

                if (action === 'remove_record') {
                    $("#submit").attr("value", "Excluir");

                } else if (action === 'view_record') {
                    $("#submit").hide();
                }
            }

            $.ajax({
                type: "post",
                url: url + '&action=find_record&GEAN_COD_FILIAL=' + store + "&GEAN_CODIGO=" + code,
                dataType: 'json',
                success: function (data) {
                    if (data["status_message"] === "Success") {
                        $("#GEAN_COD_FILIAL").val(data.status_data["GEAN_COD_FILIAL"]);
                        $("#GEAN_CODIGO").val(data.status_data["GEAN_CODIGO"]);
                        $("#GEAN_TIPO").val(data.status_data["GEAN_TIPO"]);
                        $("#GEAN_NOME").val(data.status_data["GEAN_NOME"]);
                        $("#GEAN_FONE1").val(data.status_data["GEAN_FONE1"]);
                        $("#GEAN_FONE2").val(data.status_data["GEAN_FONE2"]);
                        $("#GEAN_EMAIL").val(data.status_data["GEAN_EMAIL"]);

                        $("#GEAN_IDEN_FISC_TP_PESSOA").val(data.status_data["GEAN_IDEN_FISC_TP_PESSOA"]);
                        $("#GEAN_IDEN_FISC_RAZAO").val(data.status_data["GEAN_IDEN_FISC_RAZAO"]);
                        $("#GEAN_IDEN_FISC_CNPJ_CPF").val(data.status_data["GEAN_IDEN_FISC_CNPJ_CPF"]);
                        $("#GEAN_IDEN_FISC_IE_RG").val(data.status_data["GEAN_IDEN_FISC_IE_RG"]);

                        $("#GEAN_ENDER_COD_CEP").val(data.status_data["GEAN_ENDER_COD_CEP"]);
                        $("#GEAN_ENDER_LOGRADOURO").val(data.status_data["GEAN_ENDER_LOGRADOURO"]);
                        $("#GEAN_ENDER_COMPL").val(data.status_data["GEAN_ENDER_COMPL"]);
                        $("#GEAN_ENDER_NUMERO").val(data.status_data["GEAN_ENDER_NUMERO"]);
                        $("#GEAN_ENDER_BAIRRO").val(data.status_data["GEAN_ENDER_BAIRRO"]);
                        $("#GEAN_ENDER_CIDADE").val(data.status_data["GEAN_ENDER_CIDADE"]);
                        $("#GEAN_ENDER_ESTADO").val(data.status_data["GEAN_ENDER_ESTADO"]);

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
                url: url + "&action=" + action,
                data: formData,
                processData: false,
                contentType: false,
                success: function (data) {
                    if (data["status_message"] === "Success") {
                        $(location).attr('href', url + "&action=show_ui");

                    } else {
                        if (data["status_message"] !== null) {
                            data = data["status_message"];
                        }

                        $("#modalAlertMessage").contents().find('body').html(data);
                        $("#modalAlert").modal("show")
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
            $(location).attr('href', url + "&action=show_ui");
        });        
    }
});

function actionFormatter(value, row, index) {
    return [
        '<table border="0" cellpadding="10"><tr>',
        '<td align="center"><a href="#" class="btn btn-info btn-xs edit"><i class="fa fa-pencil"></i></a></td>',
        '<td align="center"><a href="#" class="btn btn-danger btn-xs delete"><i class="fa fa-trash-o"></i></a></td>',
        '<td align="center"><a href="#" class="btn btn-warning btn-xs view"><i class="fa fa-id-card-o"></i></a></td>',
        '</tr></table>'
    ].join('');
}

