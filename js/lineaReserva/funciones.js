$(document).ready(function () {

    $("#btn-guardar-programa").click(function () {
        const idReserva = $("#idReserva").val();
        const idPrograma = $("#idPrograma").val();

        if (!idReserva) {
            swal("Aviso", "No se encontró la reserva", "warning");
            return;
        }

        $.ajax({
            type: 'POST',
            dataType: 'text',
            url: 'reserva/updatePrograma',
            data: {
                'idReserva': idReserva,
                'idPrograma': idPrograma
            },
            beforeSend: function () {
                showLoading();
            },
            success: function (data) {
                window.location.reload();
            },
            error: function () {
                swal.close();
                swal("Error", "Ocurrió un error en el servidor", "error");
            }
        });
    });
    $("#btnLineaReserva").click(function () {
        $("#cotizacion").val('0');
        if ($("#idemProveedor").val() != '') {
            $("#formLineaReserva").submit();
        } else {
            alert("Debe ingresar un Iden Proveedor");
        }
    });

    $("#btnCotizacion").click(function () {
        $("#cotizacion").val('1');
        if ($("#idemProveedor").val() != '') {
            $("#formLineaReserva").submit();
        } else {
            alert("Debe ingresar un Iden Proveedor");
        }
    });


    $(".habitacion").blur(function () {
        calcularTotal('Twn');
        calcularTotal('Sgl');
        calcularTotal('Tpl');
        calcularTotal('Cuad');
        calcularTotal('Quin');
        calcularTotal('Dis');
        calcularTotal('Agen');
        calcularTotal('Chd');
        calcularTotal('3');
        calcularTotal('Dbl');
        calcularTotal('Jr');
        calcularISD();
        calcularMargen();
        calcularIva();
        calcularCT();
        calcularNetoAgencia();
        calcularGiftCard();
        calcularTotalComisionAgencia();
    });

    /*
     //inicio habitaciones
     $("#numeroTwn").blur(function() {
     calcularTotal('Twn');
     });
     $("#numeroSgl").blur(function() {
     calcularTotal('Sgl');
     });
     $("#numeroTpl").blur(function() {
     calcularTotal('Tpl');
     });
     $("#numeroCuad").blur(function() {
     calcularTotal('Cuad');
     });
     $("#numeroChd").blur(function() {
     calcularTotal('Chd');
     });
     $("#numero3").blur(function() {
     calcularTotal('3');
     });
     $("#netoTwn").blur(function() {
     calcularTotal('Twn');
     });
     $("#netoSgl").blur(function() {
     calcularTotal('Sgl');
     });
     $("#netoTpl").blur(function() {
     calcularTotal('Tpl');
     });
     $("#netoCuad").blur(function() {
     calcularTotal('Cuad');
     });
     $("#netoChd").blur(function() {
     calcularTotal('Chd');
     });
     $("#neto3").blur(function() {
     calcularTotal('3');
     });
     //fin Habitaciones
     
     */

    $("#isd").blur(function () {
        calcularISD();

    });
    $("#margen").blur(function () {
        calcularMargen();
    });
    $("#iva").blur(function () {
        calcularIva();
    });
    $("#ct").blur(function () {
        calcularCT();
    });
    $("#comisionAgencia").blur(function () {
        calcularNetoAgencia();
        calcularTotalComisionAgencia();
    });
    $("#porcentaje").blur(function () {
        calcularGiftCard();
    });

    $(".eliminarLinea").click(function () {
        var id = this.id;
        var idReserva = $("#" + id).attr("idReserva");
        if (confirm("¿Está seguro que desea eliminar?")) {
            document.location = "./lineareserva/eliminar?idReserva=" + idReserva + "&id=" + id;

        }
    });

    $("#mostrarOcultarLineas").click(function () {
        var estado = $(this).attr("estado");
        if (estado == "Activo") {
            $("#linea").hide("200");
            $(this).attr("estado", "Inactivo");
            document.getElementById(this.id).src = path + "imagenes/flecha_abajo.png";
        } else {
            $("#linea").show("200");
            $(this).attr("estado", "Activo");
            document.getElementById(this.id).src = path + "imagenes/flecha_arriba.png";
        }
    });
    $("#mostrarOcultarValores").click(function () {
        var estado = $(this).attr("estado");
        if (estado == "Activo") {
            $("#valores").hide("200");
            $(this).attr("estado", "Inactivo");
            document.getElementById(this.id).src = path + "imagenes/flecha_abajo.png";
        } else {
            $("#valores").show("200");
            $(this).attr("estado", "Activo");
            document.getElementById(this.id).src = path + "imagenes/flecha_arriba.png";
        }
    });
    $("#mostrarOcultarCalculos").click(function () {
        var estado = $(this).attr("estado");
        if (estado == "Activo") {
            $("#calculos").hide("200");
            $(this).attr("estado", "Inactivo");
            document.getElementById(this.id).src = path + "imagenes/flecha_abajo.png";
        } else {
            $("#calculos").show("200");
            $(this).attr("estado", "Activo");
            document.getElementById(this.id).src = path + "imagenes/flecha_arriba.png";
        }
    });

    $("#mostrarOcultarTotales").click(function () {
        var estado = $(this).attr("estado");
        if (estado == "Activo") {
            $("#totales").hide("200");
            $(this).attr("estado", "Inactivo");
            document.getElementById(this.id).src = path + "imagenes/flecha_abajo.png";
        } else {
            $("#totales").show("200");
            $(this).attr("estado", "Activo");
            document.getElementById(this.id).src = path + "imagenes/flecha_arriba.png";
        }
    });



    var table = $('#tablaLineaReserva').dataTable({
        "sScrollX": "100px",

        "scrollCollapse": true,
        "bScrollCollapse": false
    });



    $("#tablaTotales").tablesorter();
    $("#tablaTotales1").tablesorter({
        headers: {
            // disable sorting of the first column (we start counting at zero)
            0: {
                // disable it by setting the property sorter to false
                sorter: false
            }
        }
    });

    $("#checkTotal").click(function () {
        if (this.checked == true) {
            $(".check").each(function () {
                this.checked = true;
            });
        } else {
            $(".check").each(function () {
                this.checked = false;
            });
        }
    });

    $("#btnEstatus").click(function () {
        if ($("#estatus").val() != 0) {
            if ($(".check:checked").length > 0) {
                $("#formEstatus").submit();
            } else {
                alert("Debe escoger Líneas de Servicio");
            }
        } else {
            alert("Debe escoger un Estatus");
        }

    });

    $(".transfer").click(function () {
        var nombre = "Compañia: " + $("#" + this.id).attr('nombre') + " " + $("#" + this.id).attr('codigo');
        var horaSalida = "Hora Salida: " + $("#" + this.id).attr('horaSalida');
        var horaLlegada = "Hora Llegada: " + $("#" + this.id).attr('horaLlegada');
        var numeroVuelo = "Número Vuelo: " + $("#" + this.id).attr('numeroVuelo');
        var html = nombre + "<br/>" + horaSalida + "<br/>" + horaLlegada + "<br/>" + numeroVuelo;
        $("#infoTransfer").html(html);
        $("#divTransfer").dialog({
            title: 'Datos de Transfer',
            modal: true,
            resizable: false
        });

    });
});


function calcularTotal(tipo) {
    $("#total" + tipo).val($("#neto" + tipo).val() * $("#numero" + tipo).val());
    calcularTotalProveedor();

}
function calcularTotalProveedor() {
    var total = parseFloat($("#totalTwn").val());
    total = parseFloat(total) + parseFloat($("#totalSgl").val());
    total = parseFloat(total) + parseFloat($("#totalTpl").val());
    total = parseFloat(total) + parseFloat($("#totalCuad").val());
    total = parseFloat(total) + parseFloat($("#totalChd").val());
    total = parseFloat(total) + parseFloat($("#total3").val());
    total = parseFloat(total) + parseFloat($("#totalDbl").val());
    total = parseFloat(total) + parseFloat($("#svcExtra").val());
    total = parseFloat(total) + parseFloat($("#ncPRV").val());
    total = parseFloat(total) + parseFloat($("#ajPRV").val());
    total = parseFloat(total) + parseFloat($("#totalJr").val());
    total = parseFloat(total) + parseFloat($("#totalQuin").val());
    total = parseFloat(total) + parseFloat($("#totalDis").val());
    total = parseFloat(total) + parseFloat($("#totalAgen").val());
    total = total.toFixed(2);
    $("#totalProveedor").val(total);
}
function calcularISD() {
    if ($("#tipoCalculo").val() == "internacional") {
        var isd = parseFloat($("#totalProveedor").val() * $("#isd").val());
        isd = isd.toFixed(2);
        $("#valorIsd").val(isd);
    } else {
        $("#valorIsd").val(0);
        $("#isd").val(0);
    }
    calcularValorNoComisionable();
}

function calcularMargen() {
    var margen = parseFloat($("#totalProveedor").val() / $("#margen").val()) - parseFloat($("#totalProveedor").val());
    margen = parseFloat(margen) + parseFloat($("#ncAG12").val());
    margen = parseFloat(margen) + parseFloat($("#ajAG12").val());
    margen = margen.toFixed(2);
    $("#valorMargen").val(margen);
    calcularValorComisionable();
}
function calcularIva() {
    var iva = parseFloat($("#valorMargen").val() * $("#iva").val());
    iva = iva.toFixed(2);
    $("#valorIva").val(iva);
    calcularEfectivo();
}
function calcularValorNoComisionable() {
    $("#valorNoComisionable").val($("#valorIsd").val());
}
function calcularValorComisionable() {
    var valor = parseFloat($("#totalProveedor").val()) + parseFloat($("#valorMargen").val());
    valor = valor.toFixed(2);
    $("#valorComisionable").val(valor);
}
function calcularEfectivo() {
    if ($("#tipoCalculo").val() == "internacional") {
        var efectivo = parseFloat($("#totalProveedor").val());
        efectivo = efectivo + parseFloat($("#valorIsd").val());
        efectivo = efectivo + parseFloat($("#valorMargen").val());
        efectivo = efectivo + parseFloat($("#valorIva").val());
    } else {
        var efectivo = parseFloat($("#valorComisionable").val());
        efectivo = efectivo + parseFloat($("#valorComisionable").val() * $("#iva").val());
    }
    efectivo = efectivo.toFixed(2);
    $("#precioEFCH").val(efectivo);
}
function calcularCT() {
    var ct = parseFloat($("#precioEFCH").val() * $("#ct").val());
    ct = ct.toFixed(2);
    $("#valorCT").val(ct);
    calcularIvaTotal();
}
function calcularIvaTotal() {
    var iva = parseFloat($("#valorMargen").val());
    iva = iva + parseFloat($("#valorCT").val());
    iva = iva * $("#iva").val();
    iva = iva.toFixed(2);
    $("#ivaTotal").val(iva);
    calcularPrecioTotal();
}
function calcularPrecioTotal() {
    var precio = parseFloat($("#precioEFCH").val());
    precio = precio + parseFloat($("#valorCT").val());
    precio = precio + parseFloat($("#ivaTotal").val());
    precio = precio - parseFloat($("#valorIva").val());
    precio = precio.toFixed(2);
    $("#precioTotal").val(precio);
}
function calcularNetoAgencia() {
    var netoAgencia = parseFloat($("#valorComisionable").val() * $("#comisionAgencia").val());
    netoAgencia = parseFloat($("#valorComisionable").val()) - netoAgencia;
    netoAgencia = parseFloat(netoAgencia) + parseFloat($("#ncAG0").val());
    netoAgencia = parseFloat(netoAgencia) + parseFloat($("#ajAG0").val());
    netoAgencia = netoAgencia.toFixed(2);
    $("#netoAgencia").val(netoAgencia);
    calcularIvaAgencia();
}
function calcularIvaAgencia() {
    var ivaAgencia = parseFloat($("#valorComisionable").val());
    ivaAgencia = ivaAgencia - parseFloat($("#netoAgencia").val());
    ivaAgencia = ivaAgencia * $("#iva").val();
    ivaAgencia = ivaAgencia.toFixed(2);
    $("#ivaAgencia").val(ivaAgencia);
}
function calcularGiftCard() {
    var gift = parseFloat($("#valorComisionable").val() * $("#porcentaje").val());
    gift = gift.toFixed(2);
    $("#giftCard").val(gift);
}


function redondear(numero) {
    var num = Math.round(numero * 1000) / 1000;
    return num;
}

function calcularTotalComisionAgencia() {
    var totalComision = parseFloat($('#valorComisionable').val() * $("#comisionAgencia").val());
    totalComision = totalComision.toFixed(2);
    $("#totalComisionAgencia").val(totalComision);

}

function duplicar(idLinea) {
    document.location = "./lineareserva/duplicarLinea?idLinea=" + idLinea;
}