jQuery.browser = {};
jQuery.browser.msie = false;
jQuery.browser.version = 0;
if (navigator.userAgent.match(/MSIE ([0-9]+)\./)) {
    jQuery.browser.msie = true;
    jQuery.browser.version = RegExp.$1;
}      

function dateFormatter(value) {
    value = moment(value).format('DD/MM/YYYY');

    return "" + value + "";
}

function dateTimeFormatter(value) {
    value = moment(value).format('DD/MM/YYYY HH:mm:ss');

    return "" + value + "";
}

function currencyFormatter(value) {
    value = formatMoney(value, 2, "", ".", ",");

    return "" + value + "";
}

function numberFormatter(value) {
    value = formatMoney(value, 2, "", ".", ",");
    
    return "" + value + "";
}

function qtdFormatter(value) {
    //value = numeral(value).format('0');
    value = formatMoney(value, 3, "", ".", ",");

    return "" + value  + "";
}     

//Number.prototype.formatMoney = function(places, symbol, thousand, decimal) {
function formatMoney(number, places, symbol, thousand, decimal) {
    
	places = !isNaN(places = Math.abs(places)) ? places : 2;
	symbol = symbol !== undefined ? symbol : "$";
	thousand = thousand || ",";
	decimal = decimal || ".";
        
//	var number = this, negative = number < 0 ? "-" : "",
//	    i = parseInt(number = Math.abs(+number || 0).toFixed(places), 10) + "",
//	    j = (j = i.length) > 3 ? j % 3 : 0;
    
	//var number = this;
        
        var negative = number < 0 ? "-" : "";
        var i = parseInt(number = Math.abs(+number || 0).toFixed(places), 10) + "";
        var j = (j = i.length) > 3 ? j % 3 : 0;

    return symbol + negative + (j ? i.substr(0, j) + thousand : "") + i.substr(j).replace(/(\d{3})(?=\d)/g, "$1" + thousand) + (places ? decimal + Math.abs(number - i).toFixed(places).slice(2) : "");
};

//function loadTable(obj, data){
//    obj.bootstrapTable("destroy");
//
//    obj.bootstrapTable({
//        data: data,
//        formatLoadingMessage: function () {
//            return 'Carregando, por favor aguarde...';
//        },
//        formatRecordsPerPage: function (pageNumber) {
//            return pageNumber + ' linhas por pagina';
//        },
//        formatShowingRows: function (pageFrom, pageTo, totalRows) {
//            return 'Exibindo de ' + pageFrom + ' a ' + pageTo + ' de ' + totalRows + ' linhas';
//        },
//        formatSearch: function () {
//            return 'Buscar';
//        },
//        formatNoMatches: function () {
//            return 'Nenhum registro encontrado';
//        },  
//        formatRefresh: function () {
//            return 'Atualizar';
//        },                        
//        formatAllRows: function () {
//            return 'Todos';
//        }
//    });
//
//    //$("#table").rwdTables();
//}

function loadTable(url, table, columns) {
    $.ajax({
        url: url,
        dataType: 'json',
        success: function (data) {
            if (data["status_code"] === "OK") {
                table.bootstrapTable('destroy');

                table.bootstrapTable({
                    pagination: true,
                    pageList: [],
                    search: true,
                    data: data["status_message"],
                    columns: columns,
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

            } else {
                if (data["status_message"] !== null) {
                    data = data["status_message"];
                }

                alert(data);
            }
        },
        error: function (e) {
            alert(e.responseText);
        },
        beforeSend: function () {
            //$.blockUI({message: ''});
        },
        complete: function () {
            //$.unblockUI();
            window.parent.$.unblockUI(); 
        }  
    });
}

function loadData(url, table, columns, pagination, pageList, search) {
    $.ajax({
        url: url,
        dataType: 'json',
        success: function (data) {
            if (data["status_code"] === "OK") {
                table.bootstrapTable('destroy');

                table.bootstrapTable({
                    //dataClickToSelect: true,
                    //pagination: pagination,
                    //pageList: pageList,
                    //search: search,
                    data: data["status_message"],
                    columns: columns,
                    //escape: true,
                    //striped: true,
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

            } else {
                if (data["status_message"] !== null) {
                    data = data["status_message"];
                }

                alert(data);
            }
        },
        error: function (e) {
            alert(e.responseText);
        },
        beforeSend: function () {
            //$.blockUI({message: ''});
        },
        complete: function () {
            //$.unblockUI();
            window.parent.$.unblockUI(); 
        }  
    });
}

function loadTable(obj, data) {
    obj.bootstrapTable("destroy");

    obj.bootstrapTable({
        data: data,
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
}

function doPost(url, data, args){
    if(args === undefined){
        args = {};
    }

    var successCallbackFunction = args.success !== undefined ? args.success : null;
    var errorCallbackFunction = args.error !== undefined ? args.error : null;
    var beforeSendCallbackFunction = args.beforeSend !== undefined ? args.beforeSend : null;
    var completeCallbackFunction = args.complete !== undefined ? args.complete : null;

    $.ajax({
        type: "POST",
        url: url,
        data: data,
        processData: false,
        contentType: false,
        success: successCallbackFunction,
        error: errorCallbackFunction,
        beforeSend: beforeSendCallbackFunction,
        complete: completeCallbackFunction
    });    
}

jQuery.fn.setAutoComleteUI = function(source, callback){
    $(this).autocomplete({
        source: function (request, response) {
            $.ajax({
                type: "post",
                url: source,
                dataType: 'json',
                data: {
                    term: request.term
                },                
                success: function (data) {
                    response($.map(data.status_message, function (item) {
                        return {
                            label: item.LABEL,
                            value: item.VALUE
                        };
                    })); 
                },
                error: function (e) {
                    $("#modalError").contents().find('body').html(e.responseText);
                    $("#modalError").modal("show");
                }
            });            
        },
        minLength: 0,
        highlight: true,
//            autoFocus: true,
        focus: function( event, ui ) {
            //$(this).attr("placeholder", ui.item.value);
            //$(this).attr("data-value", ui.item.value);
            $(this).data("value", ui.item.value);
            $(this).val( ui.item.label );

            return false;
        },  
//            blur: function( event, ui ) {
//                //$("#clienteFaturamento").val( ui.item.value);
//                //$("#clienteFaturamento_desc").val( ui.item.label );
//
//                return false;
//            },              
        select: function (event, ui) {
            //$(this).attr("placeholder", ui.item.value);
            //$(this).attr("data-value", ui.item.value);
            $(this).data("value", ui.item.value);
            $(this).val( ui.item.label);

            return false;                        
        },
        change: function (event, ui) {
            var source = "" + $(this).val() + "";
            if(source === ''){
                $(this).data('value', '');
                
            }else{
                var found = $('.ui-autocomplete li').text().trim().match(source);
                if (found === null) {
                    $(this).val('');
                    //$(this).placeholder('');
                    //$(this).attr("placeholder", '');
                    //$(this).attr("data-value", '');
                    $(this).data('value', '');
                    $(this).focus();

                    //$.unblockUI();
                }
            }
        }
//            search: function(event, ui) { 
//                //$(this).addClass('working');
//                //$(this).block({ message: null });
//                //$.blockUI({message: '<h5>Carregando</h5>'});
//            },
//            open    : function(){
//                //$(this).removeClass('working');
//                //$(this).unblock(); 
//                //$.unblockUI();
//            }            
    });     
}

function loadURL(){
    return "../core/rest/v1.0/index.php";
}

