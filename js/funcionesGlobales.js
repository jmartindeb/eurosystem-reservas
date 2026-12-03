/* 
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */
var path = "https://eurosystem.eurolatina.travel/Reservas/";

//var path = "http:///";
$(document).ready(function () {



    $(".inputFecha").datepicker({ dateFormat: "yy-mm-dd" });

    $(".tabla").dataTable({
        "oLanguage": {
            "sLengthMenu": "Mostrando _MENU_ resultados por página",
            "sZeroRecords": "Sin Resultados",
            "sInfo": "Mostrando _START_ al _END_ de _TOTAL_ resultados",
            "sInfoEmpty": "Mostrando 0 al 0 de 0 resultados",
            "sInfoFiltered": "(filtrado de _MAX_ total de registros)",
            "sSearch": "Buscar",
            "snext": "Siguiente",

        }
    });


    $("#btnReserva").click(function () {
        document.location = path + 'index.php/reserva?id=0';
    });

    $("#btnBase").click(function () {
        document.location = path + 'index.php/lineareserva?idReserva=' + $("#" + this.id).attr('reserva');

    });
    $("#btnProveedor").click(function () {
        document.location = path + 'index.php/proveedor/pagoProveedor?idReserva=' + $("#" + this.id).attr('reserva') + "&idPago=0";
    });
    $("#btnFacturacion").click(function () {
        document.location = path + 'index.php/reserva/facturacioncliente?idReserva=' + $("#" + this.id).attr('reserva') + "&pago=0";
    });
    $("#btnRoomingList").click(function () {
        document.location = path + 'index.php/pasajero?idReserva=' + $("#" + this.id).attr('reserva') + "&idPasajero=0";
    });
    $("#btnObservacion").click(function () {
        document.location = path + 'index.php/observacion?idReserva=' + $("#" + this.id).attr('reserva') + "&idObservacion=0";
    });
    $("#btnCorreos").click(function () {
        document.location = path + 'index.php/correos?idReserva=' + $("#" + this.id).attr('reserva');
    });
    $("#btnSubCotizacion").click(function () {
        document.location = path + 'index.php/lineareserva/cotizacion?idReserva=' + $("#" + this.id).attr('reserva') + "&idLinea=0&numeroCotizacion=0";
    });
    $("#btnDetalle").click(function () {
        document.location = path + 'index.php/reserva/detalle?idReserva=' + $("#" + this.id).attr('reserva');
    });
    $("#btnCargaAutomatica").click(function () {
        document.location = path + 'index.php/cargaautomatica?idReserva=' + $("#" + this.id).attr('reserva');
    });


    $(".menu").menu({ position: { my: "botton", at: "top-60" } });

    $("#btn-estatus").click(function () {
        $("#modalEstatus").dialog({
            title: 'Cambio de Estatus',
            modal: true,
            resizable: false
        });

    });

    $("#btncancelar").click(function () {
        $("#modalEstatus").dialog("close");
        $('#actEstado').trigger("reset");
    });


    $("#gEstatus").click(function () {
        var estado = $('#estado').val();
        if (estado === '0') {
            swal("Aviso", "Elija un estado", "error");
        } else if (estado === '5') {
            $("#actEstado").submit();
            $.preloader.start({
                modal: true,
                src: path + "imagenes/sprites2.png"

            });
            setTimeout(function () {
                $.preloader.stop();
                swal("Aviso", "Estado actualizado !!", "success");
            }, 21000);
        } else {
            $.preloader.start({
                modal: true,
                src: path + "imagenes/sprites2.png"

            });
            setTimeout(function () {
                $.preloader.stop();
                $("#actEstado").submit();
                swal("Aviso", "Estado actualizado !!", "success");
            }, 1000);

        }


    });

});




function encerarCombo(combo) {
    while (document.getElementById(combo).length > 1) {
        document.getElementById(combo).remove(document.getElementById(combo).length - 1);
    }
}

function recargarCombo(combo, datos) {

    document.getElementById(combo).disabled = true;
    encerarCombo(combo);
    for (var i = 0; i < datos.length; i++) {
        document.getElementById(combo).options[i + 1] = new Option(datos[i].data, datos[i].id);
    }
    document.getElementById(combo).disabled = false;
}

function showLoading() {
    swal({
        title: "Cargando...",
        text: "Por favor espere",
        buttons: false,
        closeOnClickOutside: false,
        closeOnEsc: false,
    });
}  
