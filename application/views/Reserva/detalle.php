<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/5/tinymce.min.js"></script>

<div class="divTituloModulo">Detalles</div>
<div class="divContenidoModulo">
    <div class="divTituloModulo">Datos Reserva</div>
    <div class="divContenidoModulo">
        <table border="0" width="100%">
            <tr>
                <td width="100px">Nro. Reserva</td>
                <td><?php echo $reserva['numeroReserva']; ?></td>
                <td width="110px">Fecha Reserva</td>
                <td><?php echo $reserva['fechaReserva']; ?></td>
                <td width="80px">Cod. Producto</td>
                <td><?php echo $reserva['codigo']; ?></td>

            </tr>
            <tr>
                <td>Operadora</td>
                <td><?php echo strtoupper($reserva['operador']); ?></td>
                <td>Fecha CFM Agencia</td>
                <td><?php echo $reserva['fechaConfirmacion']; ?></td>
                <td>Producto</td>
                <td><?php echo $reserva['producto']; ?></td>
            </tr>
            <tr>
                <td>Agencia</td>
                <td><?php echo strtoupper($reserva['agencia']); ?></td>
                <td>TL Agencia</td>
                <td><?php echo $reserva['timeLimit']; ?></td>
                <td>Total Pax</td>
                <td><?php echo $reserva['pax']; ?></td>
            </tr>
            <tr>
                <td>Contacto Agencia</td>
                <td><?php echo strtoupper($reserva['contactoAgencia']); ?></td>
                <td>Email Contacto</td>
                <td><?php echo strtoupper($reserva['emailContacto']); ?></td>
                <td>Expediente</td>
                <td><?php echo strtoupper($reserva['expediente']); ?></td>
            </tr>
            <tr>
                <td>Estatus</td>
                <td><?php echo strtoupper($reserva['nombre_estatus']); ?></td>
                <td></td>
                <td></td>
                <td>Fecha de Inicio</td>
                <td><?php echo ($reserva['fecha_inicio']); ?></td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td>
                    <button type="button" class="btn btn-outline-info btn-sm" id="btn-estatus">
                        Estatus
                    </button>
                </td>
            </tr>
        </table>       

    </div>
    <br/>
    <input type="button" id="btnReserva"  class="subMenu" value="Reservas">
    <input type="button" id="btnBase" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu " value="Base">
    <input type="button" id="btnProveedor" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Proveedor">
    <input type="button" id="btnFacturacion" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Facturación">
    <input type="button" id="btnRoomingList" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="RommingList">
    <input type="button" id="btnObservacion" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Observaciones">
    <input type="button" id="btnCorreos" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Correos">
    <input type="button" id="btnSubCotizacion" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Cotizaciones">
    <input type="button" id="btnDetalle" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu seleccionadoSubMenu " value="Detalle">


    <div class="divTituloModulo">Detalle</div>

    <div class="divContenidoModulo">
        <table border="0">
            <tr>
                <td align="center"><a target="_blank" href="detallePDF?idReserva=<?php echo $_GET['idReserva']; ?>"><img src="<?php echo base_url(); ?>imagenes/iconpdf.png"></a></td>
                <td align="center"><a target="_blank" href="detalleDOC?idReserva=<?php echo $_GET['idReserva']; ?>"><img src="<?php echo base_url(); ?>imagenes/iconword.png"></a></td>

            </tr>
        </table>
        <form method="POST" action="<?php echo base_url() . index_page(); ?>reserva/ingresardetalle" id="form">
            <textarea name="" id="detalle" rows="30"><?php echo $detalle; ?></textarea>
            <input type="hidden" name="detalle" id="detalleHidden"/>
            <input type="hidden" name="idReserva" value="<?php echo $_GET['idReserva']; ?>">
            <br/>
            <input type="button" id="btnSubmit" value="Ingresar">
        </form>
    </div>
</div>

<!-- Modal -->
<div class="oculto" id="modalEstatus">
    
            <div class="modal-body">
                <form action="updateStatus" method="post" id="actEstado">
                    <div class="form-group">
                        <input type="hidden" name="id" value="<?php echo $reserva['id']; ?>" />
                        <input type="hidden" name="idO" value="<?php echo $reserva['idOperador']; ?>" />
                        <input type="hidden" name="formtR" value="<?php echo $reserva['formatoReserva']; ?>" />
                        <input type="hidden" name="redirect" value="detalle" />
                        <select class="custom-select" name="estado" id="estado">

                            <?php foreach ($estatus as $est) { ?>
                                <option value="<?php echo $est['id']; ?>" 
                                <?php if ($est['id'] == $reserva['idEstatus']) { ?>
                                            selected="selected"<?php } ?>><?php echo $est['codigo']; ?></option>
                                    <?php }
                                    ?>
                        </select>
                    </div>
                    <button type="button" class="btn btn-primary" id="gEstatus">Guardar</button>
                    <button type="button" class="btn btn-danger" id="btncancelar">Cancelar</button>
                </form>
            </div>
            
        
</div>


<script>

    $(document).ready(function () {
        tinymce.init({
            selector: 'textarea',
            plugins: "table",
            table_grid: true

        });
		
		

        $("#btnSubmit").click(function () {


            var encodedString = btoa(tinyMCE.get('detalle').getContent());
            //alert(encodedString);
            $("#detalleHidden").val(encodedString);
            $("#form").submit();
        });

    });


</script>
