/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

$(document).ready(function () {
    $("#proveedor").change(function () {
        var idPro = $("#" + this.id + " option:selected").val();
        $.ajax({
            type: 'POST',
            dataType: 'json',
            url: path + 'index.php/proveedor/verObservacionProveedorJSON',
            data: {
                'idPro': idPro
            },
            success: function (datos) {
                //console.log("entro");
                var tabla = '';
                for (var i = 0; i < datos.length; i++) {
                    tabla += '<tr>';
                    tabla += '<td><input type="checkbox" name="observaciones[]" value="' + datos[i].id +'" proveedor="' + datos[i].proveedor + '" class="checkObPro" id="' + datos[i].id + '"/></td>';
                    tabla += '<td>' + datos[i].concepto + '</td>';
                    tabla += '<td>' + datos[i].observacion + '</td>';
                    tabla += '<input type="hidden"  id="texto' + datos[i].id + '" value="' + datos[i].observacion + '">';
                    tabla += '</tr>';
                }

                //console.log(tabla);

                $("#cuerpoTablaObservacionPro").html(tabla);
                var boton = '';
                if (datos.length > 0) {
                    boton = '<input type="button" id="btnIngresarObPro" value="Ingresar"/>'



                }
                $("#ingresarBotonPro").html(boton);
                $("#btnIngresarObPro").click(function () {
                    var tamano = 0;
                    $(".checkObPro").each(function () {
                        if (this.checked == true) {
                            tamano++;

                            $("#tipo").val("Proveedor (" + $("#" + this.id).attr('proveedor').toUpperCase() + ")");
                            $("#observacionPro").val($("#texto" + this.id).val());


                        }
                    });
                    $("#formObservacionProve").submit();
                });

            }
        });
    });

});




