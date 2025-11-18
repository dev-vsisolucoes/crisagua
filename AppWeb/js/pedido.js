var action = $.url().param('action');
var code = $.url().param('code');
var row = null;

$(document).on('click', '.number-spinner button', function () {

    var btn = $(this);
    var oldValue = btn.closest('.number-spinner').find('input').val().trim();
    var newVal = 0;

    if (btn.attr('data-dir') === 'up') {
        newVal = parseInt(oldValue) + 1;

    } else {
        if (oldValue > 1) {
            newVal = parseInt(oldValue) - 1;
        } else {
            newVal = 1;
        }
    }

    btn.closest('.number-spinner').find('input').val(newVal);

    $('#BQ_QTD_TOTAL').val(newVal);

    calcValorTotalItem();

//    let qtdTotal = numberParse($('#BQ_QTD_TOTAL').val());
//    let prcUnit = numberParse($('#BQ_PRC_UNIT').val());
//    let aliqIPI = numberParse($('#BQ_PERC_IPI').val());
//    let aliqST = numberParse($('#BQ_PERC_ST').val());
//    let vIpi = qtdTotal * (aliqIPI /100) * vUnit;
//    let vSt = qtdTotal * (aliqST / 100) * vUnit;
//    let vTotalItemSemImpostos = vQtdTotal * vUnit;
//    let vTotalItem = vTotalItemSemImpostos + vIpi + vSt;
//    
//                                // Coleta
//                                let vQtdTotal = numberParse($('#BQ_QTD_TOTAL').val());
//                                let vUnit = data.status_message.tabelaPrecoItemBO.VENAG_PRECO;
//                                let pesoLiq = data.status_message.produtoBO.ESAO_PESO_LIQUIDO;
//                                let pesoBruto = data.status_message.produtoBO.ESAO_PESO_BRUTO;
//    
//
//    if ($("#BP_TIPO_CAD").val() == "P") {
//
////        var valorIpi = numberFormatter(numberParse($('#BQ_QTD_TOTAL').val()) * numberParse($('#BQ_PERC_IPI').val()) / 100 * numberParse($('#BQ_PRC_UNIT').val()));
////        var valorSt = numberFormatter(numberParse($('#BQ_QTD_TOTAL').val()) * numberParse($('#BQ_PERC_ST').val()) / 100 * numberParse($('#BQ_PRC_UNIT').val()));
//
////        $('#BQ_VL_IPI').val(valorIpi);
////        $('#BQ_VL_ST').val(valorSt);
//
////        var aliqProduto = numberParse($('#ESAO_ALI_IPI').val());
//
////        $('#BQ_VL_IPI').val(numberFormatter(numberParse($('#BQ_QTD_TOTAL').val()) * data.status_message.produtoBO.ESAO_ALI_IPI / 100 * numberParse($('#BQ_PRC_UNIT').val())));
//        $('#BQ_VL_IPI').val(numberFormatter(numberParse($('#BQ_QTD_TOTAL').val()) * numberParse($('#BQ_PERC_IPI').val()) / 100 * numberParse($('#BQ_PRC_UNIT').val())));
//        $('#BQ_VL_ST').val(numberFormatter(numberParse($('#BQ_QTD_TOTAL').val()) * numberParse($('#BQ_PERC_ST').val()) / 100 * numberParse($('#BQ_PRC_UNIT').val())));
////        
////        $('#BQ_VL_IPI').val(valorIpi);
////        $('#BQ_VL_ST').val(valorSt);
//    }
//
////    var valorIpi = numberParse($('#BQ_VL_IPI').val());
////    var valorSt = numberParse($('#BQ_VL_ST').val());
////    
////    $('#BQ_VL_IPI').val(numberFormatter(numberParse($('#BQ_QTD_TOTAL').val()) * numberParse($('#BQ_PRC_UNIT').val()) * numberParse($('#BQ_PERC_IPI').val())));
////    $('#BQ_VL_ST').val(numberFormatter(numberParse($('#BQ_QTD_TOTAL').val()) * numberParse($('#BQ_PRC_UNIT').val()) * numberParse($('#BQ_PERC_ST').val())));
////     var qtdTotal = numberParse($('#BQ_QTD_TOTAL').val());
////     var prcUnit = numberParse($('#BQ_PRC_UNIT').val());
//    var prcTotal = qtdTotal * prcUnit + numberParse($('#BQ_VL_IPI').val()) + numberParse($('#BQ_VL_ST').val());
////    $('#BQ_PRC_TOTAL').val(numberFormatter(newVal * prc_unit));
//    $('#BQ_PRC_TOTAL').val(numberFormatter(numberParse($('#BQ_QTD_TOTAL').val()) * numberParse($('#BQ_PRC_UNIT').val()) + numberParse($('#BQ_VL_IPI').val()) + numberParse($('#BQ_VL_ST').val())));
//
//
//                                //Exibir as informacoes
//                                $('#BQ_PRC_UNIT').val(numberFormatter(vUnit));
//                                $('#BQ_PESO_LIQUIDO').val(pesoLiq);
//                                $('#BQ_PESO_BRUTO').val(pesoBruto);
//                                $('#BQ_VL_IPI').val(numberFormatter(vIpi));
//                                $('#BQ_VL_ST').val(numberFormatter(vSt));
//                                //$('#BQ_PERC_IPI').val(numberFormatter(data.status_message.produtoBO.ESAO_ALI_IPI));
//                                //$('#BQ_PERC_ST').val(numberFormatter(data.status_message.produtoBO.ESAO_ALI_ST));
//                                $('#BQ_PRC_TOTAL_SEM_IMPOSTO').val(numberFormatter(vTotalItemSemImpostos));
//                                $('#BQ_PRC_TOTAL').val(vTotalItem);
});

$(document).ready(function () {

    if (action === 'show_ui') {

//        loadData("?endpoint=Pedido&action=enum&order=BP_STATUS,BP_CODIGO DESC&filter=(BP_STATUS NOT IN('04') OR (BP_STATUS IN('04')) AND DATEDIFF(CURDATE(), BP_STATUS_DATA) <= 30)", $("#table"));
        loadData("?endpoint=Pedido&action=enum&order=BP_STATUS,BP_CODIGO DESC&filter=BP_STATUS NOT IN('04') ", $("#table"));

        $('#table').on('click-row.bs.table', function (e, r, $element) {
            $('.success').removeClass('success');
            $($element).addClass('success');

            row = r;
        });

        $('#add').on('click', function () {
            $(location).attr('href', '?endpoint=Pedido&action=create');
        });

        $('#edit').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }

            if (row.BP_STATUS === '04') {
                alert('O registro esta em estado que impede essa ação');
                return;
            }

            if (row.BP_STATUS === '04') {
                alert('O registro esta em estado que impede essa ação');
                return;
            }

//            var sessao = $_SESSION["ROOT_PATH_ABS"];

//            if (row.BP_STATUS !== '00') {
//                $('#BP_STATUS').val('00');
//            }

            $(location).attr('href', '?endpoint=Pedido&action=edit&code=' + row.BP_CODIGO);
        });

        $('#remove').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }

            if (row.BP_STATUS !== '00') {
                alert('O registro esta em estado que impede essa ação');
                return;
            }

            $(location).attr('href', '?endpoint=Pedido&action=remove&code=' + row.BP_CODIGO);
        });

        $('#view').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }

            $(location).attr('href', '?endpoint=Pedido&action=view&code=' + row.BP_CODIGO);
        });

        $('#print').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro ddd');
                return;
            }

//            if (row.BP_NUM_PED === null) {
//                alert('O pedido precisa estar processado para ser impresso.');
//                return;
//            }

//             if (row.BP_NUM_PED === null) {
////                alert('O pedido precisa estar processado para ser impresso.');
////                return;
//                $("#imprimir-pedido-popup-numero").val(row.BP_CODIGO);
//            }
//            else{
//                $("#imprimir-pedido-popup-numero").val(row.BP_NUM_PED);
//            }

            $("#imprimir-pedido-popup-codigo").val(row.BP_CODIGO);

            $("#imprimir-pedido-popup-numero").val(row.BP_NUM_PED);

            $("#imprimir-pedido-popup-enviar-email").prop('checked', false);

            $("#imprimir-pedido-popup").modal("show");
        });

        $("#imprimir-pedido-popup-form").submit(function (e) {
            e.preventDefault();

            var formData = new FormData($(this)[0]);
            //            formData.append("CLIENTE", $("#faturar-popup-cliente").data("value"));
            //            //formData.append("CLIENTE", $("#faturar-popup-cliente").val());
            //            
            //            var data = $('#faturar-popup-table').bootstrapTable('getSelections');
            //            if(data.length===0){
            //                alert("Para essa operação é necessário selecionar um registro.");
            //                
            //                return false;
            //            }
            //            
            //            var regs = new Array();
            //            
            //            data.forEach(function(value, key){
            //                regs.push(value.SERAL_ID);
            //            });
            //            
            //            formData.append('REGS', regs);

            $.ajax({
                type: "post",
                enctype: 'multipart/form-data',
                url: '?endpoint=Pedido&action=report',
                data: formData,
                processData: false,
                contentType: false,
                success: function (data) {
                    if (data["status_code"] !== undefined) {
                        if (data["status_code"] === "OK") {

                            //$("#imprimir-pedido-popup").modal("hide");

                            if (!$("#imprimir-pedido-popup-enviar-email").prop("checked")) {
                                //$(location).attr('href', self + '?action=show_ui');
                                //$(location).attr('href', data["status_message"]);
                                window.open(data.status_message.attachment1, "_blank", "toolbar=yes,scrollbars=yes,resizable=yes,top=250,left=250,width=700,height=500");

                            } else {
                                $("#mail-pedido-popup-para").val(data["status_message"]["to"]);
                                $("#mail-pedido-popup-cc").val(data["status_message"]["cc"]);
                                $("#mail-pedido-popup-assunto").val(data["status_message"]["subject"]);
                                $("#mail-pedido-popup-corpo").val(data["status_message"]["body"]);
                                $("#mail-pedido-popup-anexo1").attr("href", data["status_message"]["attachment1"]);
                                $("#mail-pedido-popup-anexo2").val(data["status_message"]["attachment2"]);

                                $("#mail-pedido-popup").modal("show");
                            }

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
                    //$('#imprimir-pedido-popup-submit').attr("disabled", true);
                    $("#imprimir-pedido-popup").modal("hide");
                    window.parent.$.blockUI({message: '<h5>Carregando</h5>'});
                },
                complete: function () {
                    //$('#imprimir-pedido-popup-submit').attr("disabled", false);
                    window.parent.$.unblockUI();
                }
            });
        });

        $("#mail-pedido-popup-form").submit(function (e) {
            e.preventDefault();

            var formData = new FormData($(this)[0]);

            $.ajax({
                type: "post",
                enctype: 'multipart/form-data',
                url: '?endpoint=Pedido&action=sendmail',
                data: formData,
                processData: false,
                contentType: false,
                success: function (data) {
                    if (data["status_code"] !== undefined) {
                        if (data["status_code"] === "OK") {

                            //$("#mail-pedido-popup").modal("hide");

                            //alert("Operação efetuada com sucesso.");

                            window.open($("#mail-pedido-popup-anexo1").attr("href"), "_blank", "toolbar=yes,scrollbars=yes,resizable=yes,top=250,left=250,width=700,height=500");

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
                    //$('#imprimir-pedido-popup-submit').attr("disabled", true);
                    $("#mail-pedido-popup").modal("hide");
                    //$.blockUI({message: '<h5>Carregando</h5>'});
                    window.parent.$.blockUI({message: '<h5>Carregando</h5>'});
                },
                complete: function () {
                    //$('#imprimir-pedido-popup-submit').attr("disabled", false);
                    window.parent.$.unblockUI();
                }
            });
        });

    } else if (action === "create" || action === "edit" || action === "remove" || action === "view") {

        if (action === 'remove' || action === 'view') {

            $("#panel1").attr("disabled", "disabled");

            if (action === 'remove') {
                $("#submit").attr("value", "Excluir");

            } else if (action === 'view') {
                $("#submit").hide();
            }
        }
        window.actionEvents = {
            "click .edit": function (e, value, row, index) {
//                number_format($value["BQ_PESO_LIQUIDO"], 3, ",", ".")
                var unit = numberFormatter(row.BQ_PRC_UNIT);
                $('#action').val("updateItem");
                $("#index").val(index);
                $('#cliente').val($('#BP_COD_CLI_FOR').data("value"));

                $('#BQ_COD_PRODUTO').val(row.BQ_COD_PRODUTO_DESC);
                $("#BQ_COD_PRODUTO").data("value", row.BQ_COD_PRODUTO);
                $('#BQ_QTD_TOTAL').val(row.BQ_QTD_TOTAL);
//                $('#BQ_PRC_UNIT').val(row.BQ_PRC_UNIT);
                $('#BQ_PRC_UNIT').val(numberFormatter(row.BQ_PRC_UNIT));
//                $('#BP_VL_FRETE').val(numberFormatter(row.BP_VL_FRETE));
                $('#BQ_VL_IPI').val(numberFormatter(row.BQ_VL_IPI));
                $('#BQ_PERC_IPI').val(numberFormatter(row.BQ_PERC_IPI));
                $('#BQ_VL_ST').val(numberFormatter(row.BQ_VL_ST));
                $('#BQ_PERC_ST').val(numberFormatter(row.BQ_PERC_ST));
//                $('#BQ_PRC_TOTAL').val(row.BQ_PRC_TOTAL);

//                $('#BQ_PRC_TOTAL').val(numberFormatter(row.BQ_PRC_TOTAL));

//                parseFloat(value.BQ_PRC_UNIT) * parseFloat(value.BQ_QTD_TOTAL)
                $('#BQ_PRC_TOTAL_SEM_IMPOSTO').val(numberFormatter(row.BQ_QTD_TOTAL * row.BQ_PRC_UNIT));
                $('#BQ_PRC_TOTAL').val(numberFormatter(row.BQ_PRC_TOTAL));
                $('#BQ_PESO_LIQUIDO').val(row.BQ_PESO_LIQUIDO);
                $('#BQ_PESO_BRUTO').val(row.BQ_PESO_BRUTO);
                $('#BQ_OBS').val(row.BQ_OBS);

                $('#popup-item').modal('show');

//                calcValorTotal();
//                calcValorTotalItem();
            },
            "click .delete": function (e, value, row, index) {
                $.ajax({
                    type: "post",
                    url: '?endpoint=Pedido&action=deleteItem&index=' + index,
                    dataType: 'json',
                    success: function (data) {
                        if (data["status_code"] !== undefined) {
                            if (data["status_code"] === "OK") {

                                loadTable($('#table-item'), data.status_message);

                                var pLiquido = 0;
                                var pBruto = 0;
                                var volumes = 0;

                                var vTotalProdutos = 0;
                                var vTotalIpi = 0;
                                var vTotalSt = 0;

                                $.each(data.status_message, function (index, value) {

                                    pLiquido += parseFloat(value.BQ_PESO_LIQUIDO) * parseFloat(value.BQ_QTD_TOTAL);
                                    pBruto += parseFloat(value.BQ_PESO_BRUTO) * parseFloat(value.BQ_QTD_TOTAL);
                                    volumes += parseInt(value.BQ_QTD_TOTAL);

//                                    vTotalProdutos += parseFloat(value.BQ_PRC_TOTAL) * parseFloat(value.BQ_QTD_TOTAL);
                                    vTotalProdutos += parseFloat(value.BQ_PRC_UNIT) * parseFloat(value.BQ_QTD_TOTAL);
                                    vTotalIpi += (parseFloat(value.BQ_VL_IPI));
                                    vTotalSt += (parseFloat(value.BQ_VL_ST));
                                });

                                $("#BP_PESO_LIQUIDO").val(formatMoney(pLiquido, 3, "", ".", ","));
                                $("#BP_PESO_BRUTO").val(formatMoney(pBruto, 3, "", ".", ","));
                                $("#BP_VOLUMES").val(volumes);

                                $("#BP_VL_PROD").val(formatMoney(vTotalProdutos, 2, "", ".", ","));
                                $("#BP_VL_IPI").val(formatMoney(vTotalIpi, 2, "", ".", ","));
                                $("#BP_VL_ST").val(formatMoney(vTotalSt, 2, "", ".", ","));

                                calcValorTotal();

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

//                calcValorTotal();
            }
        };

        $('#BP_TABELA_PRECO').buildDropDown("?endpoint=TabelaPreco&action=enum&order=VENAF_DESCRICAO", "VENAF_DESCRICAO", "VENAF_DESCRICAO");
        $('#BP_TABELA_PRECO').append(new Option("", ""));
        $("#BP_TABELA_PRECO").val("");

        $('#BP_COD_COMP_VEND').buildDropDown("?endpoint=Parceiro&action=enum&filter=AN_TIPO_CAD='VE'&order=AN_NOME", "AN_NOME", "AN_CODIGO");
        $('#BP_COD_COMP_VEND').append(new Option("", ""));
        $("#BP_COD_COMP_VEND").val("");

        $('#BP_COD_TRANSP').buildDropDown("?endpoint=Parceiro&action=enum&filter=AN_TIPO_CAD LIKE '*TR*'&order=AN_NOME_FANTASIA", "AN_NOME_FANTASIA", "AN_CODIGO");
        $('#BP_COD_TRANSP').append(new Option("", ""));
        $("#BP_COD_TRANSP").val("");

        $.ajax({
            type: "post",
            enctype: 'multipart/form-data',
            url: '?endpoint=Usuario&action=busca_parceiro',
            data: null,
            processData: false,
            contentType: false,
            success: function (data) {
                if (data["status_code"] !== undefined) {
                    if (data["status_code"] === "OK") {

                        var parceiroBO = data.status_message.parceiroBO;

                        if (parceiroBO !== null) {

                            $('#BP_TABELA_PRECO').empty();
                            $('#BP_TABELA_PRECO').attr("readonly", "readonly");

                            $('#BP_COD_COMP_VEND').empty();
//                            $('#BP_COD_COMP_VEND').append(new Option(parceiroBO.AN_NOME, parceiroBO.AN_CODIGO));
//                            $('#BP_COD_COMP_VEND').val(parceiroBO.AN_CODIGO);
                            $('#BP_COD_COMP_VEND').attr("readonly", "readonly");

                            $('#BP_COD_TRANSP').empty();
                            $('#BP_COD_TRANSP').attr("readonly", "readonly");

                        } else {

                            $('#BP_TABELA_PRECO').removeAttr("readonly");

//                            $('#BP_COD_COMP_VEND').buildDropDown("?endpoint=Parceiro&action=enum&filter=AN_TIPO_CAD='VE'&order=AN_NOME", "AN_NOME", "AN_CODIGO");
//                            $('#BP_COD_COMP_VEND').append(new Option("", ""));
//                            $("#BP_COD_COMP_VEND").val("");
                            $('#BP_COD_COMP_VEND').removeAttr("readonly");

                            $('#BP_COD_TRANSP').removeAttr("readonly");
                        }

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
                //$('#imprimir-pedido-popup-submit').attr("disabled", true);
                //$("#imprimir-pedido-popup").modal("hide");
                //window.parent.$.blockUI({message: '<h5>Carregando</h5>'});
            },
            complete: function () {
                //$('#imprimir-pedido-popup-submit').attr("disabled", false);
                //window.parent.$.unblockUI();
            }
        });

        $('#BQ_QTD_TOTAL').blur(function () {
            calcValorTotalItem();
        });
        
        $('#BQ_PRC_UNIT').blur(function () {
            calcValorTotalItem();
        });

        $('#BP_COD_CLI_FOR').setAutoComleteUI('?endpoint=Parceiro&action=autocomplete&order=AN_NOME', 'LABEL', 'VALUE');
        //$('#BP_COD_CLI_FOR').setAutoComleteUI("?endpoint=Parceiro&action=autocomplete&filter=AN_COD_VENDEDOR='" + $('#BP_COD_COMP_VEND').val() + "'&order=AN_NOME", "AN_NOME", "AN_CODIGO");

        $("#BP_COD_CLI_FOR").on("blur", function () {
            var formData = new FormData();
            formData.append("code", $("#BP_COD_CLI_FOR").data("value"));

            $.ajax({
                type: "post",
                enctype: 'multipart/form-data',
                url: '?endpoint=Parceiro&action=find',
                data: formData,
                processData: false,
                contentType: false,
                success: function (data) {
                    if (data["status_code"] !== undefined) {
                        if (data["status_code"] === "OK") {

                            if ($('#BP_TABELA_PRECO').attr('readonly') !== undefined) {
                                $('#BP_TABELA_PRECO').append(new Option(data.status_message.AN_TABELA_PRECO, data.status_message.AN_TABELA_PRECO));
                                $('#BP_COD_COMP_VEND').append(new Option(data.status_message.vendedorBO.AN_NOME, data.status_message.vendedorBO.AN_CODIGO));
                                $('#BP_COD_TRANSP').append(new Option(data.status_message.transportadoraBO.AN_NOME_FANTASIA, data.status_message.transportadoraBO.AN_CODIGO));
                            }

                            $("#BP_TABELA_PRECO").val(data.status_message.AN_TABELA_PRECO);
                            //$('#BP_TABELA_PRECO').empty();
                            //$('#BP_TABELA_PRECO').val(parceiroBO.AN_TABELA_PRECO);
                            //$('#BP_TABELA_PRECO').attr("readonly", "readonly");

                            $('#BP_COD_COMP_VEND').val(data.status_message.AN_COD_VENDEDOR);

                            $('#BP_COD_TRANSP').val(data.status_message.AN_COD_TRANSPORTADORA);

                        } else {
                            //if (data["status_message"] !== null) {
                            //    data = data["status_message"];
                            //}

                            //$("#modalAlertMessage").contents().find('body').html(data);
                            //$("#modalAlert").modal("show");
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
                    //$('#imprimir-pedido-popup-submit').attr("disabled", true);
                    //$("#imprimir-pedido-popup").modal("hide");
                    //window.parent.$.blockUI({message: '<h5>Carregando</h5>'});
                },
                complete: function () {
                    //$('#imprimir-pedido-popup-submit').attr("disabled", false);
                    //window.parent.$.unblockUI();
                }
            });
        });

        //$('#BP_COD_COND_PGTO').setAutoComleteUI('?endpoint=CondPgto&action=autocomplete', 'LABEL', 'VALUE');
        $('#BP_COD_COND_PGTO').buildDropDown("?endpoint=CondPgto&action=enum&filter=AB_FLO_1=0&order=AB_DES_CON_PAG", "AB_DES_CON_PAG", "AB_COD_CON_PAG");

        //$('#BP_COD_FORMA_PGTO').setAutoComleteUI('?endpoint=FormaPgto&action=autocomplete', 'LABEL', 'VALUE');
        $('#BP_COD_FORMA_PGTO').buildDropDown("?endpoint=FormaPgto&action=enum&filter=FIAF_INATIVO=0&order=FIAF_DESCRICAO", "FIAF_DESCRICAO", "FIAF_CODIGO");

        $('#BQ_COD_PRODUTO').setAutoComleteUI('?endpoint=Produto&action=autocomplete', 'LABEL', 'VALUE');

        $('#BQ_COD_PRODUTO').blur(function () {
            //alert('epa2');
            //$('#BQ_QTD_TOTAL').val('1');
            var formData = new FormData();
            formData.append("BQ_COD_PRODUTO", $("#BQ_COD_PRODUTO").data("value"));
            formData.append("BP_COD_CLI_FOR", $("#BP_COD_CLI_FOR").data("value"));

//            var qtdTotal = $('#BQ_QTD_TOTAL'). val(data.status_message.produtoBO.BQ_QTD_TOTAL)
//            var prc_unit = $('#BQ_PRC_UNIT'). val(data.status_message.produtoBO.BQ_PRC_UNIT)

            $.ajax({
                type: "post",
                enctype: 'multipart/form-data',
                url: '?endpoint=TabelaPreco&action=busca_preco',
                data: formData,
                processData: false,
                contentType: false,
                success: function (data) {
                    if (data["status_code"] !== undefined) {
                        if (data["status_code"] === "OK") {

                            if (data.status_message.tabelaPrecoItemBO === null) {

                                if (data.status_message.tabelaPrecoBO === null) {
                                    alert("A tabela '" + data.status_message.parceiroBO.AN_TABELA_PRECO + "' não foi encontrada.");

                                } else {
                                    alert("A tabela '" + data.status_message.tabelaPrecoBO.VENAF_DESCRICAO + "' não possue o produto '" + data.status_message.produtoBO.ESAO_DESCRICAO + "'");
                                }

                            } else {

                                // Coleta
                                //let vQtdTotal = numberParse($('#BQ_QTD_TOTAL').val());
                                let vUnit = data.status_message.tabelaPrecoItemBO.VENAG_PRECO;
                                let pesoLiq = data.status_message.produtoBO.ESAO_PESO_LIQUIDO;
                                let pesoBruto = data.status_message.produtoBO.ESAO_PESO_BRUTO;
                                let aliqIPI = data.status_message.produtoBO.ESAO_ALI_IPI;
                                let aliqST = data.status_message.produtoBO.ESAO_ALI_ST;
                                //let vIpi = vQtdTotal * (aliqIPI /100) * vUnit;
                                //let vSt = vQtdTotal * (aliqST / 100) * vUnit;
                                //let vTotalItemSemImpostos = vQtdTotal * vUnit;
                                //let vTotalItem = vTotalItemSemImpostos + vIpi + vSt;

                                //Exibir as informacoes
                                $('#BQ_PRC_UNIT').val(numberFormatter(vUnit));
                                $('#BQ_PESO_LIQUIDO').val(pesoLiq);
                                $('#BQ_PESO_BRUTO').val(pesoBruto);
                                $('#BQ_PERC_IPI').val(numberFormatter(aliqIPI));
                                $('#BQ_PERC_ST').val(numberFormatter(aliqST));
                                //$('#BQ_VL_IPI').val(numberFormatter(vIpi));
                                //$('#BQ_VL_ST').val(numberFormatter(vSt));
                                //$('#BQ_PRC_TOTAL_SEM_IMPOSTO').val(numberFormatter(vTotalItemSemImpostos));
                                //$('#BQ_PRC_TOTAL').val(vTotalItem);

                                calcValorTotalItem();
                            }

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
                    //$('#imprimir-pedido-popup-submit').attr("disabled", true);
                    //$("#imprimir-pedido-popup").modal("hide");
                    //window.parent.$.blockUI({message: '<h5>Carregando</h5>'});
                },
                complete: function () {
                    //$('#imprimir-pedido-popup-submit').attr("disabled", false);
                    //window.parent.$.unblockUI();
                }
            });
        });

        $('#BP_VL_FRETE').blur(function () {
            calcValorTotal();
        });

        $('#BP_VL_OUT_DESP').blur(function () {
            calcValorTotal();
        });

        $('#BP_VL_DESC').blur(function () {
            calcValorTotal();
        });

        $('#BP_ALI_DESC').blur(function () {

//            let valorDesconto =  $('#BP_ALI_DESC').val()/100
//            $("#BP_VL_DESC").val()

            $("#BP_VL_DESC").val((Number($("#BP_ALI_DESC").val()) / 100 * numberParse($("#BP_VL_PROD").val())).toFixed(2));

//            $("#BP_VL_DESC").val(aliqDesconto.toFixed(2));

            calcValorTotal();
        });

        $("#BP_COD_COND_PGTO").on("blur", function () {
            var formData = new FormData();
            formData.append("code", $("#BP_COD_COND_PGTO").val());

            $.ajax({
                type: "post",
                enctype: 'multipart/form-data',
                url: '?endpoint=CondPgto&action=buscaParcelas',
                data: formData,
                processData: false,
                contentType: false,
                success: function (data) {
                    if (data["status_code"] !== undefined) {
                        if (data["status_code"] === "OK") {

                            var totalPedidos = numberParse($("#BP_TOTAL_PEDIDO").val()) / Number(data.status_message.AB_QTD_PARCELAS);//$("#BP_TOTAL_PEDIDO").val(formatMoney(vTotal, 2, "", ".", ","))
                            var parcelas = data.status_message.AB_QTD_PARCELAS + " de " + formatMoney(numberParse($("#BP_TOTAL_PEDIDO").val()) / Number(data.status_message.AB_QTD_PARCELAS, 2, "", ".", ","));

                            $('#BP_PARCELAS').val(parcelas);

                        } else {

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
                },
                complete: function () {
                }
            });
        });

        $('#add-item').on('click', function () {
            $('#action').val("addItem");
            $('#cliente').val($('#BP_COD_CLI_FOR').data("value"));

            $('#BQ_COD_PRODUTO').val("");
            $("#BQ_COD_PRODUTO").data("value", "");
            $('#BQ_QTD_TOTAL').val("1");
            $('#BQ_VL_IPI').val("0,00");
            $('#BQ_VL_ST').val("0,00");
            $('#BQ_PRC_UNIT').val("0,00");
            $('#BQ_PRC_TOTAL').val("0,00");
            $('#BQ_PRC_TOTAL_SEM_IMPOSTO').val("0,00");
            $('#BQ_OBS').val("");

            $('#popup-item').modal('show');
        });

        $("#form2").submit(function (e) {
//            alert ('form2');
            e.preventDefault();

            if (numberParse($("#BQ_QTD_TOTAL").val()) === 0 || numberParse($("#BQ_PRC_TOTAL").val()) === 0) {
                alert("Os campos de produto, quantidade e preço unitário são obrigatórios.");

                return;
            }

            var formData = new FormData($(this)[0]);
            formData.append('BQ_COD_PRODUTO', $('#BQ_COD_PRODUTO').data("value"));
            formData.append('BQ_COD_PRODUTO_DESC', $('#BQ_COD_PRODUTO').val());

            $.ajax({
                type: "post",
                enctype: 'multipart/form-data',
                url: '?endpoint=Pedido&action=' + $('#action').val() + '&index=' + $('#index').val(),
                data: formData,
                processData: false,
                contentType: false,
                success: function (data) {
//                    alert ('ajax form2');
                    if (data["status_code"] !== undefined) {
                        if (data["status_code"] === "OK") {

                            $('#popup-item').modal('hide');

                            loadTable($('#table-item'), data.status_message);

                            var pLiquido = 0;
                            var pBruto = 0;
                            var volumes = 0;

                            var vTotalProdutos = 0;
                            var vTotalIpi = 0;
                            var vTotalSt = 0;

                            $.each(data.status_message, function (index, value) {

                                pLiquido += parseFloat(value.BQ_PESO_LIQUIDO) * parseFloat(value.BQ_QTD_TOTAL);
                                pBruto += parseFloat(value.BQ_PESO_BRUTO) * parseFloat(value.BQ_QTD_TOTAL);
                                volumes += parseInt(value.BQ_QTD_TOTAL);

                                vTotalProdutos += parseFloat(value.BQ_PRC_UNIT) * parseFloat(value.BQ_QTD_TOTAL);
//                                vTotalIpi += (parseFloat(value.BQ_VL_IPI));
//                                vTotalSt += (parseFloat(value.BQ_VL_ST));

                                let aliqIPI = numberParse($('#BQ_PERC_IPI').val());
                                let aliqST = numberParse($('#BQ_PERC_ST').val());

                                vTotalIpi += parseFloat(value.BQ_QTD_TOTAL) * (value.BQ_PERC_IPI / 100) * parseFloat(value.BQ_PRC_UNIT);
                                vTotalSt += parseFloat(value.BQ_QTD_TOTAL) * (value.BQ_PERC_ST / 100) * parseFloat(value.BQ_PRC_UNIT);

                            });

                            $("#BP_PESO_LIQUIDO").val(formatMoney(pLiquido, 3, "", ".", ","));
                            $("#BP_PESO_BRUTO").val(formatMoney(pBruto, 3, "", ".", ","));
                            $("#BP_VOLUMES").val(volumes);

                            $("#BP_VL_PROD").val(formatMoney(vTotalProdutos, 2, "", ".", ","));
                            $("#BP_VL_IPI").val(formatMoney(vTotalIpi, 2, "", ".", ","));
                            $("#BP_VL_ST").val(formatMoney(vTotalSt, 2, "", ".", ","));
//                            //$("#BP_TOTAL_PEDIDO").val(formatMoney(vTotal + vFrete, 2, "", ".", ","));
//
//                            if ($("#BP_TIPO_CAD").val() == "O") {
//                                $('#BQ_VL_IPI').val("0,00");
//                                $('#BQ_VL_ST').val("0,00");
//                                $("#BP_VL_IPI").val("0,00");
//                                $("#BP_VL_ST").val("0,00");
//                            }

                            calcValorTotal();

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
                    $('#popup-item-submit').attr("disabled", true);
                },
                complete: function () {
                    $('#popup-item-submit').attr("disabled", false);
                }
            });
        });

        $('#popup-item-cancel').on('click', function () {
            $('#popup-item').modal('hide');
        });

        $('#search').on('click', function () {
            alert('em desenvolvimento');
        });

        if (action === "create")
        {

            $("#BP_CODIGO").val("0");
            $("#BP_TIPO_CAD").val("O");

            $("#BP_DT_EMISSAO").val(moment(new Date()).format('YYYY-MM-DD'));

            $("#BP_COD_CLI_FOR").val("");
            $("#BP_COD_CLI_FOR").data("value", "");

            $("#BP_COD_COMP_VEND").val("");

            $("#BP_COD_TRANSP").val("");
            $("#BP_COD_COND_PGTO").val("");
            $("#BP_COD_FORMA_PGTO").val("");

            $("#BP_VL_PROD").val("0,00");
            $("#BP_VL_FRETE").val("0.00");
            $("#BP_VL_DESC").val("0.00");
            $("#BP_ALI_DESC").val("0.00");
            $("#BP_VL_OUT_DESP").val("0.00");
            $("#BP_ALI_OUT_DESP").val("0.00");
            $("#BP_VL_IPI").val("0,00");
            $("#BP_VL_ST").val("0,00");
            $("#BP_TOTAL_PEDIDO").val("0,00");

            $("#BP_VOLUMES").val("0");
            $("#BP_PESO_LIQUIDO").val("0,000");
            $("#BP_PESO_BRUTO").val("0,000");

            $("#BP_OBS").val("");
            $("#BP_PARCELAS").val("");
            $("#BP_OBS_NF").val("");
            $("#BP_PED_CLI").val("");

            $("#BP_USU_ULT_ALT").val("");

            $("#BP_STATUS").empty();
            $("#BP_STATUS").append(new Option("Em aberto", "00"));
            $("#BP_STATUS").append(new Option("Finalizado", "01"));

//            $("#BP_TP_FRETE").append(new Option("9 - Sem Ocorrência de Transporte", "9"));
//            $("#BP_TP_FRETE").append(new Option("0 - Contratação do Frete por conta do Remetente (CIF)", "0"));
//            $("#BP_TP_FRETE").append(new Option("1 - Contratação do Frete por conta do Destinatário (FOB)", "1"));
//            $("#BP_TP_FRETE").append(new Option("2 - Contratação do Frete por conta de Terceiros", "2"));
//            $("#BP_TP_FRETE").append(new Option("3 - Transporte Próprio por conta do Remetente", "3"));
//            $("#BP_TP_FRETE").append(new Option("4 - Transporte Próprio por conta do Destinatário", "4"));


            loadTable($('#table-item'), new Array(0));
            //$('#table-item').bootstrapTable('refresh')

            $("#submit").attr("value", "Incluir");

        } else if (action === 'edit' || action === 'remove' || action === 'view')
        {

            if (action === 'edit')
            {

                $("#BP_STATUS").empty();
                $("#BP_STATUS").append(new Option("Em aberto", "00"));
                $("#BP_STATUS").append(new Option("Finalizado", "01"));

//                $("#BP_TP_FRETE").append(new Option("9 - Sem Ocorrência de Transporte", "9"));
//                $("#BP_TP_FRETE").append(new Option("0 - Contratação do Frete por conta do Remetente (CIF)", "0"));
//                $("#BP_TP_FRETE").append(new Option("1 - Contratação do Frete por conta do Destinatário (FOB)", "1"));
//                $("#BP_TP_FRETE").append(new Option("2 - Contratação do Frete por conta de Terceiros", "2"));
//                $("#BP_TP_FRETE").append(new Option("3 - Transporte Próprio por conta do Remetente", "3"));
//                $("#BP_TP_FRETE").append(new Option("4 - Transporte Próprio por conta do Destinatário", "4"));

                $("#BP_COD_CLI_FOR").attr("readonly", "readonly");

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
                url: '?endpoint=Pedido&action=find&code=' + code,
                dataType: 'json',
                success: function (data) {
                    if (data["status_code"] !== undefined) {
                        if (data["status_code"] === "OK") {

                            $("#BP_FILIAL").val(data.status_message["BP_FILIAL"]);
                            $("#BP_CODIGO").val(data.status_message["BP_CODIGO"]);
                            $("#BP_NUM_PED").val(data.status_message["BP_NUM_PED"]);
                            $("#BP_TIPO_CAD").val(data.status_message["BP_TIPO_CAD"]);
                            $("#BP_DT_EMISSAO").val(data.status_message["BP_DT_EMISSAO"]);
                            $("#BP_COD_CLI_FOR").data("value", data.status_message["BP_COD_CLI_FOR"]);

                            var bo = data.status_message["clienteBO"];
                            if (bo !== null) {
                                //$("#BP_COD_CLI_FOR").val(bo["AN_NOME"] + " - " + bo["AN_NOME_FANTASIA"] + " - " + bo["AN_CNPJ_CPF"]);
                                $("#BP_COD_CLI_FOR").val(bo["AN_NOME_FANTASIA"] + " - " + bo["AN_CIDADE"] + " - " + bo["AN_COD_UF"] + " - " + bo["AN_NOME"] + " - " + bo["AN_CNPJ_CPF"] + " - " + bo["AN_EMAIL"] + " - " + bo["AN_FONE1"] + " - " + bo["AN_CODIGO"]);
                            }

                            $('#BP_TABELA_PRECO').append(new Option(data.status_message.BP_TABELA_PRECO, data.status_message.BP_TABELA_PRECO));
                            $("#BP_TABELA_PRECO").val(data.status_message.BP_TABELA_PRECO);

                            $('#BP_COD_COMP_VEND').append(new Option(data.status_message.vendedorBO.AN_NOME, data.status_message.vendedorBO.AN_CODIGO));
                            $('#BP_COD_COMP_VEND').val(data.status_message.BP_COD_COMP_VEND);

                            $('#BP_COD_TRANSP').append(new Option(data.status_message.transportadoraBO.AN_NOME_FANTASIA, data.status_message.transportadoraBO.AN_CODIGO));
                            $('#BP_COD_TRANSP').val(data.status_message.BP_COD_TRANSP);

                            //$("#BP_COD_COND_PGTO").data("value", data.status_message["BP_COD_COND_PGTO"]);
                            $("#BP_COD_COND_PGTO").val(data.status_message["BP_COD_COND_PGTO"]);

                            //var bo = data.status_message["condicaoPagamentoBO"];
                            //if (bo !== null) {
                            //    $("#BP_COD_COND_PGTO").val(bo["AB_DES_CON_PAG"]);
                            //}

                            //$("#BP_COD_FORMA_PGTO").data("value", data.status_message["BP_COD_FORMA_PGTO"]);
                            $("#BP_COD_FORMA_PGTO").val(data.status_message["BP_COD_FORMA_PGTO"]);

                            //var bo = data.status_message["formaPgtoBO"];
                            //if (bo !== null) {
                            //    $("#BP_COD_FORMA_PGTO").val(bo["FIAF_DESCRICAO"]);
                            //} 


//                            var pLiquido = 0;
//                            var pBruto = 0;
//                            
//                            $.each(data.status_message, function (index, value) {
//                                pLiquido += parseFloat(value.BQ_PESO_LIQUIDO) * parseFloat(value.BQ_QTD_TOTAL);
//                                pBruto += parseFloat(value.BQ_PESO_BRUTO) * parseFloat(value.BQ_QTD_TOTAL);
//                                
//                            });
//                            
//                            $("#BP_PESO_LIQUIDO").val(formatMoney(pLiquido, 3, "", ".", ","));
//                            $("#BP_PESO_BRUTO").val(formatMoney(pBruto, 3, "", ".", ","));                            


                            $("#BP_PARCELAS").val(data.status_message["BP_PARCELAS"]);
                            $("#BP_OBS").val(data.status_message["BP_OBS"]);
                            $("#BP_OBS_NF").val(data.status_message["BP_OBS_NF"]);
                            $("#BP_PED_CLI").val(data.status_message["BP_PED_CLI"]);

                            $("#BP_PESO_LIQUIDO").val(formatMoney(data.status_message["BP_PESO_LIQUIDO"], 3, "", ".", ","));
                            $("#BP_PESO_BRUTO").val(formatMoney(data.status_message["BP_PESO_BRUTO"], 3, "", ".", ","));
                            $("#BP_VOLUMES").val(data.status_message["BP_VOLUMES"]);

                            $("#BP_VL_PROD").val(formatMoney(data.status_message["BP_VL_PROD"], 2, "", ".", ","));
                            $("#BP_VL_FRETE").val(formatMoney(data.status_message["BP_VL_FRETE"], 2, "", ",", "."));
//                             $("#BP_VL_DESC").val(data.status_message["BP_VL_DESC"]);
                            $("#BP_VL_DESC").val(formatMoney(data.status_message["BP_VL_DESC"], 2, "", ",", "."));
                            $("#BP_ALI_DESC").val(formatMoney(data.status_message["BP_ALI_DESC"], 2, "", ",", "."));
                            $("#BP_VL_OUT_DESP").val(formatMoney(data.status_message["BP_VL_OUT_DESP"], 2, "", ",", "."));
                            $("#BP_ALI_OUT_DESP").val(formatMoney(data.status_message["BP_ALI_OUT_DESP"], 2, "", ",", "."));
                            $("#BP_VL_IPI").val(formatMoney(data.status_message["BP_VL_IPI"], 2, "", ".", ","));
                            $("#BP_VL_ST").val(formatMoney(data.status_message["BP_VL_ST"], 2, "", ".", ","));
                            //$("#BP_TOTAL_PEDIDO").val(formatMoney(data.status_message["BP_TOTAL_PEDIDO"], 2, "", ".", ","));

                            $("#BP_USU_ULT_ALT").val(data.status_message.BP_USU_ULT_ALT);

                            $("#BP_TP_FRETE").val(data.status_message["BP_TP_FRETE"]);

                            $("#BP_STATUS").val(data.status_message["BP_STATUS"]);

                            if ($("#BP_STATUS").val() == null) {
                                $("#BP_STATUS").val("00");
                            }

                            loadTable($('#table-item'), data.status_message.pedidoItemBOList);

//                            var pLiquido = 0;
//                            var pBruto = 0;
//
//                            $.each(data.status_message.pedidoItemBOList, function (index, value) {
//                                pLiquido += value.BQ_PESO_LIQUIDO * parseFloat(value.BQ_QTD_TOTAL);
//                                pBruto += value.BQ_PESO_BRUTO * parseFloat(value.BQ_QTD_TOTAL);
//                            });

                            calcValorTotal();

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
            formData.append('BP_COD_CLI_FOR', $('#BP_COD_CLI_FOR').data("value"));
            //formData.append('BP_COD_COND_PGTO', $('#BP_COD_COND_PGTO').data("value"));
            //formData.append('BP_COD_FORMA_PGTO', $('#BP_COD_FORMA_PGTO').data("value"));

            $.ajax({
                type: "post",
                enctype: 'multipart/form-data',
                url: '?endpoint=Pedido&action=' + action + '&code=' + code,
                data: formData,
                processData: false,
                contentType: false,
                success: function (data) {
                    if (data["status_code"] !== undefined) {
                        if (data["status_code"] === "OK") {
                            $(location).attr('href', "?endpoint=Pedido&action=show_ui");

                        } else {
                            if (data["status_message"] !== null) {
                                data = data["status_message"];
                            }

                            if (data["status_code"] === "Usuário não autorizado") {
                                alert('Usuário não autorizado');
                            } else {
                                $("#modalAlertMessage").contents().find('body').html(data);
                                $("#modalAlert").modal("show");
                            }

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
            $(location).attr('href', '?endpoint=Pedido&action=show_ui');
        });

    } else if (action === "show_ui_fi") {

        loadData("?endpoint=Pedido&action=enum&order=BP_NUM_PED DESC&filter=BP_STATUS='04'", $("#table"));

        $('#table').on('click-row.bs.table', function (e, r, $element) {
            $('.success').removeClass('success');
            $($element).addClass('success');

            row = r;
        });

        $('#view').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }

            $(location).attr('href', '?endpoint=Pedido&action=view_fi&code=' + row.BP_CODIGO);
        });

        $('#print').on('click', function () {
            if (row === null) {
                alert('Para essa ação selecione um registro');
                return;
            }

//            if (row.BP_NUM_PED === null) {
////                alert('O pedido precisa estar processado para ser impresso.');
////                return;
//                $("#imprimir-pedido-popup-numero").val(row.BP_CODIGO);
//            }
//            else{
//                $("#imprimir-pedido-popup-numero").val(row.BP_NUM_PED);
//            }

            $("#imprimir-pedido-popup-codigo").val(row.BP_CODIGO);

            $("#imprimir-pedido-popup-numero").val(row.BP_NUM_PED);

            $("#imprimir-pedido-popup-enviar-email").prop('checked', false);

            $("#imprimir-pedido-popup").modal("show");
        });

        $("#imprimir-pedido-popup-form").submit(function (e) {
            e.preventDefault();

            var formData = new FormData($(this)[0]);
            //            formData.append("CLIENTE", $("#faturar-popup-cliente").data("value"));
            //            //formData.append("CLIENTE", $("#faturar-popup-cliente").val());
            //            
            //            var data = $('#faturar-popup-table').bootstrapTable('getSelections');
            //            if(data.length===0){
            //                alert("Para essa operação é necessário selecionar um registro.");
            //                
            //                return false;
            //            }
            //            
            //            var regs = new Array();
            //            
            //            data.forEach(function(value, key){
            //                regs.push(value.SERAL_ID);
            //            });
            //            
            //            formData.append('REGS', regs);

            $.ajax({
                type: "post",
                enctype: 'multipart/form-data',
                url: '?endpoint=Pedido&action=report',
                data: formData,
                processData: false,
                contentType: false,
                success: function (data) {
                    if (data["status_code"] !== undefined) {
                        if (data["status_code"] === "OK") {

                            //$("#imprimir-pedido-popup").modal("hide");

                            if (!$("#imprimir-pedido-popup-enviar-email").prop("checked")) {
                                //$(location).attr('href', self + '?action=show_ui');
                                //$(location).attr('href', data["status_message"]);
                                window.open(data.status_message.attachment1, "_blank", "toolbar=yes,scrollbars=yes,resizable=yes,top=250,left=250,width=700,height=500");

                            } else {
                                $("#mail-pedido-popup-para").val(data["status_message"]["to"]);
                                $("#mail-pedido-popup-cc").val(data["status_message"]["cc"]);
                                $("#mail-pedido-popup-assunto").val(data["status_message"]["subject"]);
                                $("#mail-pedido-popup-corpo").val(data["status_message"]["body"]);
                                $("#mail-pedido-popup-anexo1").attr("href", data["status_message"]["attachment1"]);
                                $("#mail-pedido-popup-anexo2").val(data["status_message"]["attachment2"]);

                                $("#mail-pedido-popup").modal("show");
                            }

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
                    //$('#imprimir-pedido-popup-submit').attr("disabled", true);
                    $("#imprimir-pedido-popup").modal("hide");
                    window.parent.$.blockUI({message: '<h5>Carregando</h5>'});
                },
                complete: function () {
                    //$('#imprimir-pedido-popup-submit').attr("disabled", false);
                    window.parent.$.unblockUI();
                }
            });
        });

        $("#mail-pedido-popup-form").submit(function (e) {
            e.preventDefault();

            var formData = new FormData($(this)[0]);

            $.ajax({
                type: "post",
                enctype: 'multipart/form-data',
                url: '?endpoint=Pedido&action=sendmail',
                data: formData,
                processData: false,
                contentType: false,
                success: function (data) {
                    if (data["status_code"] !== undefined) {
                        if (data["status_code"] === "OK") {

                            //$("#mail-pedido-popup").modal("hide");

                            //alert("Operação efetuada com sucesso.");

                            window.open($("#mail-pedido-popup-anexo1").attr("href"), "_blank", "toolbar=yes,scrollbars=yes,resizable=yes,top=250,left=250,width=700,height=500");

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
                    //$('#imprimir-pedido-popup-submit').attr("disabled", true);
                    $("#mail-pedido-popup").modal("hide");
                    //$.blockUI({message: '<h5>Carregando</h5>'});
                    window.parent.$.blockUI({message: '<h5>Carregando</h5>'});
                },
                complete: function () {
                    //$('#imprimir-pedido-popup-submit').attr("disabled", false);
                    window.parent.$.unblockUI();
                }
            });
        });

    } else if (action === "view_fi") {

        $('#BP_TABELA_PRECO').buildDropDown("?endpoint=TabelaPreco&action=enum&order=VENAF_DESCRICAO", "VENAF_DESCRICAO", "VENAF_DESCRICAO");
        $('#BP_TABELA_PRECO').append(new Option("", ""));
        $("#BP_TABELA_PRECO").val("");

        $('#BP_COD_COMP_VEND').buildDropDown("?endpoint=Parceiro&action=enum&filter=AN_TIPO_CAD='VE'&order=AN_NOME", "AN_NOME", "AN_CODIGO");
        $('#BP_COD_COMP_VEND').append(new Option("", ""));
        $("#BP_COD_COMP_VEND").val("");

        $('#BP_COD_TRANSP').buildDropDown("?endpoint=Parceiro&action=enum&filter=AN_TIPO_CAD LIKE '%TR%'&order=AN_NOME_FANTASIA", "AN_NOME_FANTASIA", "AN_CODIGO");
        $('#BP_COD_TRANSP').append(new Option("", ""));
        $("#BP_COD_TRANSP").val("");

        $('#BP_COD_COND_PGTO').buildDropDown("?endpoint=CondPgto&action=enum&filter=AB_FLO_1=0&order=AB_DES_CON_PAG", "AB_DES_CON_PAG", "AB_COD_CON_PAG");

        $('#BP_COD_FORMA_PGTO').buildDropDown("?endpoint=FormaPgto&action=enum&filter=FIAF_INATIVO=0&order=FIAF_DESCRICAO", "FIAF_DESCRICAO", "FIAF_CODIGO");

        $("#panel1").attr("disabled", "disabled");

        $("#submit").hide();

        $.ajax({
            type: "post",
            url: '?endpoint=Pedido&action=find&code=' + code,
            dataType: 'json',
            success: function (data) {
                if (data["status_code"] !== undefined) {
                    if (data["status_code"] === "OK") {

                        $("#BP_FILIAL").val(data.status_message["BP_FILIAL"]);
                        $("#BP_CODIGO").val(data.status_message["BP_CODIGO"]);
                        $("#BP_NUM_PED").val(data.status_message["BP_NUM_PED"]);
                        $("#BP_TIPO_CAD").val(data.status_message["BP_TIPO_CAD"]);
                        $("#BP_DT_EMISSAO").val(data.status_message["BP_DT_EMISSAO"]);
                        $("#BP_COD_CLI_FOR").data("value", data.status_message["BP_COD_CLI_FOR"]);

                        var bo = data.status_message["clienteBO"];
                        if (bo !== null) {
                            //$("#BP_COD_CLI_FOR").val(bo["AN_NOME"] + " - " + bo["AN_NOME_FANTASIA"] + " - " + bo["AN_CNPJ_CPF"]);
                            $("#BP_COD_CLI_FOR").val(bo["AN_NOME_FANTASIA"] + " - " + bo["AN_CIDADE"] + " - " + bo["AN_COD_UF"] + " - " + bo["AN_NOME"] + " - " + bo["AN_CNPJ_CPF"] + " - " + bo["AN_EMAIL"] + " - " + bo["AN_FONE1"] + " - " + bo["AN_CODIGO"]);
                        }

                        $('#BP_TABELA_PRECO').append(new Option(data.status_message.BP_TABELA_PRECO, data.status_message.BP_TABELA_PRECO));
                        $("#BP_TABELA_PRECO").val(data.status_message.BP_TABELA_PRECO);

                        $('#BP_COD_COMP_VEND').append(new Option(data.status_message.vendedorBO.AN_NOME, data.status_message.vendedorBO.AN_CODIGO));
                        $('#BP_COD_COMP_VEND').val(data.status_message.BP_COD_COMP_VEND);

                        $('#BP_COD_TRANSP').append(new Option(data.status_message.transportadoraBO.AN_NOME_FANTASIA, data.status_message.transportadoraBO.AN_CODIGO));
                        $('#BP_COD_TRANSP').val(data.status_message.BP_COD_TRANSP);

                        //$("#BP_COD_COND_PGTO").data("value", data.status_message["BP_COD_COND_PGTO"]);
                        $("#BP_COD_COND_PGTO").val(data.status_message["BP_COD_COND_PGTO"]);

                        //var bo = data.status_message["condicaoPagamentoBO"];
                        //if (bo !== null) {
                        //    $("#BP_COD_COND_PGTO").val(bo["AB_DES_CON_PAG"]);
                        //}

                        //$("#BP_COD_FORMA_PGTO").data("value", data.status_message["BP_COD_FORMA_PGTO"]);
                        $("#BP_COD_FORMA_PGTO").val(data.status_message["BP_COD_FORMA_PGTO"]);

                        //var bo = data.status_message["formaPgtoBO"];
                        //if (bo !== null) {
                        //    $("#BP_COD_FORMA_PGTO").val(bo["FIAF_DESCRICAO"]);
                        //}  

//                        var pLiquido = 0;
//                            var pBruto = 0;
//                            
//                            $.each(data.status_message, function (index, value) {
//                                pLiquido += parseFloat(value.BQ_PESO_LIQUIDO) * parseFloat(value.BQ_QTD_TOTAL);
//                                pBruto += parseFloat(value.BQ_PESO_BRUTO) * parseFloat(value.BQ_QTD_TOTAL);
//                                
//                            });
//                            
//                            $("#BP_PESO_LIQUIDO").val(formatMoney(pLiquido, 3, "", ".", ","));
//                            $("#BP_PESO_BRUTO").val(formatMoney(pBruto, 3, "", ".", ","));

                        $("#BP_PARCELAS").val(data.status_message["BP_PARCELAS"]);
                        $("#BP_OBS").val(data.status_message["BP_OBS"]);
                        $("#BP_OBS_NF").val(data.status_message["BP_OBS_NF"]);
                        $("#BP_PED_CLI").val(data.status_message["BP_PED_CLI"]);

                        $("#BP_PESO_LIQUIDO").val(formatMoney(data.status_message["BP_PESO_LIQUIDO"], 3, "", ".", ","));
                        $("#BP_PESO_BRUTO").val(formatMoney(data.status_message["BP_PESO_BRUTO"], 3, "", ".", ","));
                        $("#BP_VOLUMES").val(data.status_message["BP_VOLUMES"]);

                        $("#BP_VL_PROD").val(formatMoney(data.status_message["BP_VL_PROD"], 2, "", ".", ","));
                        $("#BP_VL_FRETE").val(formatMoney(data.status_message["BP_VL_FRETE"], 2, "", ",", "."));
                        $("#BP_VL_DESC").val(formatMoney(data.status_message["BP_VL_DESC"], 2, "", ",", "."));
                        $("#BP_ALI_DESC").val(formatMoney(data.status_message["BP_ALI_DESC"], 2, "", ",", "."));
                        $("#BP_VL_OUT_DESP").val(formatMoney(data.status_message["BP_VL_OUT_DESP"], 2, "", ",", "."));

//                        $("#BP_VL_OUT_DESP").Nval(data.status_message["BP_VL_OUT_DESP"]);

                        $("#BP_ALI_OUT_DESP").val(formatMoney(data.status_message["BP_ALI_OUT_DESP"], 2, "", ",", "."));
                        $("#BP_VL_IPI").val(formatMoney(data.status_message["BP_VL_IPI"], 2, "", ".", ","));
                        $("#BP_VL_ST").val(formatMoney(data.status_message["BP_VL_ST"], 2, "", ".", ","));
                        $("#BP_TOTAL_PEDIDO").val(formatMoney(data.status_message["BP_TOTAL_PEDIDO"], 2, "", ".", ","));

                        $("#BP_USU_ULT_ALT").val(data.status_message.BP_USU_ULT_ALT);

                        $("#BP_TP_FRETE").val(data.status_message["BP_TP_FRETE"]);

                        $("#BP_STATUS").val(data.status_message["BP_STATUS"]);

                        loadTable($('#table-item'), data.status_message.pedidoItemBOList);

//                            var pLiquido = 0;
//                            var pBruto = 0;
//
//                            $.each(data.status_message.pedidoItemBOList, function (index, value) {
//                                pLiquido += value.BQ_PESO_LIQUIDO * parseFloat(value.BQ_QTD_TOTAL);
//                                pBruto += value.BQ_PESO_BRUTO * parseFloat(value.BQ_QTD_TOTAL);
//                            });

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

        $('#cancel').on('click', function () {
            $(location).attr('href', '?endpoint=Pedido&action=show_ui_fi');
        });
    }
});

function statusFormatter(value) {
    if (value === "00") {
        value = "<span class='label label-default btn-xs'>Aberto</span>";

    } else if (value === "01") {
        value = "<span class='label label-primary btn-xs'>Finalizado</span>";

    } else if (value === "02") {
        value = "<span class='label label-success btn-xs'>Processado</span>";

    } else if (value === "03") {
        value = "<span class='label label-danger btn-xs'>Aguardando Faturamento</span>";

    } else if (value === "04") {
        value = "<span class='label label-info btn-xs'>Entregue e Faturado</span>";

    }
    else if (value === "05") {
        value = "<span class='label label-info btn-xs'>Atualizando Parcelas</span>";

    }

    return value;
}

function actionFormatter(value, row, index) {
    return [
        '<table border="0" cellpadding="10"><tr>',
        '<td align="center"><a href="#" class="btn btn-info btn-xs edit"><i class="fa fa-pencil"></i></a></td>',
        '<td align="center"><a href="#" class="btn btn-danger btn-xs delete"><i class="fa fa-trash-o"></i></a></td>',
//        '<td align="center"><a href="#" class="btn btn-warning btn-xs view"><i class="fa fa-id-card-o"></i></a></td>',
        '</tr></table>'
    ].join('');
}

function tipoFormatter(value) {
    if (value === "O") {
        value = "<span class='label label-default btn-xs'>Orçamento</span>";

    } else if (value === "P") {
        value = "<span class='label label-primary btn-xs'>Pedido</span>";

    }

    return value;
}

function calcValorTotalItem() {

    let qtdTotal = numberParse($('#BQ_QTD_TOTAL').val());
    let prcUnit = numberParse($('#BQ_PRC_UNIT').val());
    let aliqIPI = numberParse($('#BQ_PERC_IPI').val());
    let aliqST = numberParse($('#BQ_PERC_ST').val());
    let vIpi = qtdTotal * (aliqIPI / 100) * prcUnit;
    let vSt = qtdTotal * (aliqST / 100) * prcUnit;
    let vTotalItemSemImpostos = qtdTotal * prcUnit;
    let vTotalItem = vTotalItemSemImpostos + vIpi + vSt;

    //Exibir as informacoes
    $('#BQ_PRC_UNIT').val(numberFormatter(prcUnit));
    //$('#BQ_PESO_LIQUIDO').val(pesoLiq);
    //$('#BQ_PESO_BRUTO').val(pesoBruto);
    $('#BQ_VL_IPI').val(numberFormatter(vIpi));
    $('#BQ_VL_ST').val(numberFormatter(vSt));
    //$('#BQ_PERC_IPI').val(numberFormatter(data.status_message.produtoBO.ESAO_ALI_IPI));
    //$('#BQ_PERC_ST').val(numberFormatter(data.status_message.produtoBO.ESAO_ALI_ST));
    $('#BQ_PRC_TOTAL_SEM_IMPOSTO').val(numberFormatter(vTotalItemSemImpostos));
    $('#BQ_PRC_TOTAL').val(numberFormatter(vTotalItem));
}

function calcValorTotal() {

    let vTotalProdutos = numberParse($("#BP_VL_PROD").val());
    let vTotalFrete = Number($("#BP_VL_FRETE").val());

    let vTotalIpi = numberParse($("#BP_VL_IPI").val());
    let vTotalSt = numberParse($("#BP_VL_ST").val());

    var vTotalDesconto = Number($("#BP_VL_DESC").val());
    let vTotalOutrasDespesas = Number($("#BP_VL_OUT_DESP").val());

    let vAliqTotalDesconto = numberParse($("#BP_ALI_DESC").val());

    let vTotalSemImpostos = vTotalProdutos - vTotalDesconto + vTotalOutrasDespesas + vTotalFrete;

    let vTotal = vTotalSemImpostos + vTotalIpi + vTotalSt;

    if (vTotalSemImpostos < 0) {
        vTotalSemImpostos = 0;
    }

    if (vTotal < 0) {
        vTotal = 0;
    }

    $("#BP_TOTAL_PEDIDO_SEM_IMPOSTO").val(formatMoney(vTotalSemImpostos, 2, "", ".", ","));
    $("#BP_TOTAL_PEDIDO").val(formatMoney(vTotal, 2, "", ".", ","));

//    if(vAliqTotalDesconto > 0){
//        $("#BP_VL_DESC").val(Number($("#BP_ALI_DESC").val()) / 100 * numberParse($("#BP_VL_PROD").val()));
//    }

    let aliqDesconto = Number($("#BP_VL_DESC").val()) * 100 / vTotalProdutos;

    $("#BP_ALI_DESC").val(aliqDesconto.toFixed(4));

    let aliqOutraDesp = $("#BP_VL_OUT_DESP").val() * 100 / vTotalProdutos;

    $("#BP_ALI_OUT_DESP").val(aliqOutraDesp.toFixed(4));

    $("#pedidoItemBOList").val();
}
