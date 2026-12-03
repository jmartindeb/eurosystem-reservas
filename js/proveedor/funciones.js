/* 
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

$(document).ready(function() {
    $('.tablaTotalProveedor').dataTable({
        "sScrollX": "100px",
        "bScrollCollapse": false
    });

    $(".transfer").click(function() {
        var nombre = "Compañia: " + $("#" + this.id).attr('nombre') + " " + $("#" + this.id).attr('codigo');
        var horaSalida = "Hora Salida: " + $("#" + this.id).attr('horaSalida');
        var horaLlegada = "Hora Llegada: " + $("#" + this.id).attr('horaLlegada');
        var numeroVuelo = "Número de Vuelo: " + $("#" + this.id).attr('numeroVuelo');
        var html = nombre + "<br/>" + horaSalida + "<br/>" + horaLlegada + "<br/>" + numeroVuelo;
        $("#infoTransfer").html(html);
        $("#divTransfer").dialog({
            title: 'Datos de Transfer',
            modal: true,
            resizable: false
        });

    });


    $(".eliminarPagoProveedor").click(function() {
        if (confirm("¿Está seguro de Eliminar?")) {
            document.location = 'eliminarPagoProveedor?id=' + this.id + '&idReserva=' + $("#" + this.id).attr('reserva');
        }
    });
    $("#btnFacturaProveedor").click(function() {
        var estatus = 'Abierta';
        var idFactura = $("#" + this.id).attr('idFactura');
        if ($("#Cerrada").is(':checked')) {
            estatus = "Cerrada";
        }
        var path = 'ingresarFacturaProveedor';
        if ($("#" + this.id).attr('estado') == 'actualizar') {
            path = 'actualizarFacturaProveedor';
        }

        $.ajax({
            type: 'POST',
            dataType: 'text',
            url: path,
            data: {
                id: idFactura,
                idReserva: $("#idReserva").val(),
                proveedor: $("#proveedor :selected").val(),
                fecha: $("#fecha").val(),
                tipo: $("#tipo :selected").val(),
                nFactura: $("#nFactura").val(),
                tarifa0: $("#tarifa0").val(),
                tarifa12: $("#tarifa12").val(),
                importe: $("#importe").val(),
                estatus: estatus,
                iva: $("#iva").val(),
                nombreProveedor: $("#proveedor :selected").attr('nombre')
            },
            success: function(datos) {
                document.location = '';

            }
        });


    });


    function edicion(identificador) {
        var id = identificador;
        var idProveedor = $("#proveedor" + id).attr('idProveedor');
        $("#fecha").val($("#fecha" + id).html());
        $("#nFactura").val($("#nFactura" + id).html());
        $("#tarifa0").val($("#tarifa0" + id).html());
        $("#tarifa12").val($("#tarifa12" + id).html());
        $("#iva").val($("#iva" + id).html());
        $("#importe").val($("#importe" + id).html());
        $("#tipo").val($("#tipo" + id).html());
        $("#proveedor").val(idProveedor);
        console.log($("#estatus" + id).html());

        $("#" + $("#estatus" + id).html()).attr('checked', true);

        /*if ($("#estatus" + id).html() == 'Abierta') {
         //$("#Cerrada").removeAttr('checked');
         $("#Abierta").attr('checked', 'checked');
         
         } else {
         // $("#Abierta").removeAttr('checked');
         $("#Cerrada").attr('checked', 'checked');
         }*/
        $("#btnFacturaProveedor").attr('estado', 'actualizar');
        $("#btnFacturaProveedor").attr('idFactura', id);
        $("#btnFacturaProveedor").val('Actualizar');
    }

    $(".editarIcono").click(function() {
        edicion(this.id);
    });


});

