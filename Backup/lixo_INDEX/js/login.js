var action = $.url().param('action');

$(document).ready(function () {
    $.ajax({
        type: "post",
        enctype: 'multipart/form-data',
        url: '?endpoint=Empresa&action=enum',
        data: null,
        processData: false,
        contentType: false,
//        cache: false,
//        timeout: 600000,        
        success: function (data) {
            if (data["status_code"] !== undefined) {
                if (data["status_code"] === "OK") {
                    for (var i = 0; i < data.status_message.length; i++) {
                        var value = data.status_message[i];

                        $("#Store").append("<option value='" + value.SYSAA_ID + "'>" + value.SYSAA_APELIDO + "</option>");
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
    });

    $("#form1").submit(function (e) {
        e.preventDefault();

        var formData = new FormData($(this)[0]);

        $.ajax({
            type: "post",
            enctype: 'multipart/form-data',
            url: '?endpoint=Usuario&action=validate',
            data: formData,
            processData: false,
            contentType: false,
            //        cache: false,
            //        timeout: 600000,        
            success: function (data) {
                if (data["status_code"] !== undefined) {
                    if (data["status_code"] === "OK") {
                        $(location).attr('href', '?endpoint=Main&action=show_ui');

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
            },
            beforeSend: function () {
                $('#submit').attr("disabled", true);
                $.blockUI({ message: 'Aguarde, processando...' }); 
            },
            complete: function () {
                $('#submit').attr("disabled", false);
                $.unblockUI({ message: '' }); 
            }
        });
    });
});
