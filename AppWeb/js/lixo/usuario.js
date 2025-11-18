var action = $.url().param('action');
var store = $.url().param('store');
var code = $.url().param('code');
var url = loadURL();

$(document).ready(function () {
    doPost(
        url + '?endpoint=empresa&action=enum&store=' + store + '&code=' + code,
        null,
        {
            success: function (data) {
                if (data["status_code"] !== undefined) {
                    if (data["status_code"] === "OK") {

                        for (var i = 0; i < data.status_message.length; i++) {
                            var value = data.status_message[i];

                            $("#Store").append("<option value='" + value.Id + "'>" + value.apelido + "</option>");
                        }
                    } else {
                        
                        if (data["status_message"] !== null) {
                            data = data["status_message"];
                        }
                            
                        $("#modalErrorMessage").contents().find('body').html(data);
                        $("#modalError").modal("show");                             
                    }
                } else {
                    $("#modalErrorMessage").contents().find('body').html(data);
                    $("#modalError").modal("show");                         
                }
            },
            error: function (e) {
                $("#modalErrorMessage").contents().find('body').html(e.responseText);
                $("#modalError").modal("show");
            }            
        }
    );

    $("#form1").submit(function (e) {
        e.preventDefault();

        var formData = new FormData($(this)[0]);

        $.ajax({
            type: "post",
            enctype: 'multipart/form-data',
            url: url + '?endpoint=usuario&action=validate',
            data: formData,
            processData: false,
            contentType: false,
    //        cache: false,
    //        timeout: 600000,        
            success: function (data) {
                if (data["status_message"] === "Success") {
                    
                    if (data["status_data"] !== "Endpoint not found") {
                        $(location).attr('href', data["status_data"]);
                    
                    }else{
                        alert(data["status_data"]);
                    }

                } else {
                    if (data["status_message"] !== undefined) {
                        data = data["status_message"];
                    }

//                    $("#modalAlertMessage").contents().find('body').html(data);
//                    $("#modalAlert").modal("show");
                    alert(data);
                }
            },
            error: function (e) {
                //$("#message").text(e.responseText);
                //$("#modalErrorMessage").contents().find('body').html(e.responseText);
                //$("#modalError").modal("show");
                alert(e.responseText);
            },
            beforeSend: function () {
                //$('#submit').attr("disabled", true);
                //$.blockUI({ message: 'Aguarde, processando...' }); 
            },
            complete: function () {
                //$('#submit').attr("disabled", false);
                //$.unblockUI({ message: '' }); 
            }
        });
    }); 
    
});

