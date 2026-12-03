$(document).ready(function() {
    $(".clx").change(function() {
        if ($("#" + this.id).val() == '0') {
            $("#fechaClx").val("");
            $("#fechaClx").attr('disabled', 'disabled');
        } else {
            $("#fechaClx").removeAttr('disabled')
        }
    });


    $("#agenciaReserva").change(function() {
        $("#email").html("NE");
        $.ajax({
            type: 'POST',
            dataType: 'JSON',
            url: path + 'index.php/contacto/verPorClienteParaReservaJSON',
            data: {
                idCliente: $("#agenciaReserva").val()
            },
            success: function(datos) {
                document.getElementById('contactoReserva').disabled = true;
                while (document.getElementById('contactoReserva').length > 1) {
                    document.getElementById('contactoReserva').remove(document.getElementById('contactoReserva').length - 1);
                }
                for (var i = 0; i < datos.length; i++) {
                    document.getElementById('contactoReserva').options[i + 1] = new Option(datos[i].nombre, datos[i].id);
                    document.getElementById('contactoReserva').options[i + 1].setAttribute('email', datos[i].email);
                }
                document.getElementById('contactoReserva').disabled = false;
                $("#contactoReserva").change(function() {
                    $("#email").html($("#contactoReserva option:selected").attr("email"));
                });
            }
        });
    });
    $("#contactoReserva").change(function() {
        $("#email").html($("#contactoReserva option:selected").attr("email"));
    });
    $("#codigoProductoReserva").change(function() {
        var idCodigo = $("#codigoProductoReserva option:selected").val();
        $.ajax({
            type: 'POST',
            dataType: 'JSON',
            url: path + 'index.php/productoreserva/verPorCodigoJSON',
            data: {
                idCodigo: idCodigo
            },
            success: function(datos) {
                document.getElementById('productoReserva').disabled = true;
                while (document.getElementById('productoReserva').length > 1) {
                    document.getElementById('productoReserva').remove(document.getElementById('productoReserva').length - 1);
                }
                for (var i = 0; i < datos.length; i++) {
                    document.getElementById('productoReserva').options[i + 1] = new Option(datos[i].data, datos[i].id);
                }
                document.getElementById('productoReserva').disabled = false;
            }
        });
    });


    $('#tablaReserva').dataTable({
        "sScrollX": "100px",
        "bScrollCollapse": false,
        "oLanguage": {
            "sLengthMenu": "Mostrando _MENU_ resultados por página",
            "sZeroRecords": "Sin Resultados",
            "sInfo": "Mostrando _START_ al _END_ de _TOTAL_ resultados",
            "sInfoEmpty": "Mostrando 0 al 0 de 0 resultados",
            "sInfoFiltered": "(filtrado de _MAX_ total de registros)",
            "sSearch": "Buscar",
        }
    });
    $('#tablaMisReservas').dataTable({
        "oLanguage": {
            "sLengthMenu": "Mostrando _MENU_ resultados por página",
            "sZeroRecords": "Sin Resultados",
            "sInfo": "Mostrando _START_ al _END_ de _TOTAL_ resultados",
            "sInfoEmpty": "Mostrando 0 al 0 de 0 resultados",
            "sInfoFiltered": "(filtrado de _MAX_ total de registros)",
            "sSearch": "Buscar",
        }
    });
    
    $('#tablaMisCotizaciones').dataTable({
        //"sScrollX": "100px",
        //"bScrollCollapse": false,
        "oLanguage": {
            "sLengthMenu": "Mostrando _MENU_ resultados por página",
            "sZeroRecords": "Sin Resultados",
            "sInfo": "Mostrando _START_ al _END_ de _TOTAL_ resultados",
            "sInfoEmpty": "Mostrando 0 al 0 de 0 resultados",
            "sInfoFiltered": "(filtrado de _MAX_ total de registros)",
            "sSearch": "Buscar",
        }
    });
});
