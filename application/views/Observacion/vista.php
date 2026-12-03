<link href="<?php echo base_url(); ?>css/tabla/style.css" type="text/css" rel="stylesheet" />

<div class="divTituloModulo">Observación</div>
<div class="divContenidoModulo">

    <div class="divTituloModulo">Datos Reserva</div>
    <div class="divContenidoModulo">
        <div class="row">
            <div class="col-12 table-responsive">
                <table class="table table-borderless">
                    <tr>
                        <td width="100px">Identificador</td>
                        <td><?php echo $reserva['numeroReserva']; ?></td>
                        <td width="110px">Fecha RSV/CTZ</td>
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
        </div>
    </div>


    <br />
    <input type="button" id="btnReserva" class="subMenu" value="Reservas">
    <input type="button" id="btnBase" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Base">
    <input type="button" id="btnProveedor" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Proveedor">
    <input type="button" id="btnFacturacion" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Facturación">
    <input type="button" id="btnRoomingList" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="RommingList">
    <input type="button" id="btnObservacion" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu seleccionadoSubMenu" value="Observaciones">
    <input type="button" id="btnCorreos" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Correos">
    <input type="button" id="btnSubCotizacion" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Cotizaciones">
    <input type="button" id="btnDetalle" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Detalles">


    <div class='divTituloModulo'>Datos de la Observación</div>
    <div class='divContenidoModulo'>
        <form action="./observacion/<?php echo ($unico['id'] == '') ? "ingresar" : "actualizar"; ?>" method="post" class="row">
            <div class="col-md-2 mb-2">
                <label>Fecha:</label>
                <input type="text" name="fecha" class="form-control form-control-sm inputFecha" value="<?= $unico['fecha']; ?>" autocomplete="off">
            </div>
            <div class="col-md-2 mb-2">
                <label>Tipo Observación:</label>
                <select name="tipo" class="form-control form-control-sm">
                    <option value="Interna" <?php if ($unico['tipo'] == 'Interna') { ?>selected="selected" <?php } ?>>Interna</option>
                    <option value="Reserva" <?php if ($unico['tipo'] == 'Reserva') { ?>selected="selected" <?php } ?>>Reserva</option>
                </select>
            </div>
            <div class="col-md-2 mb-2">
                <label>Estatus:</label>
                <div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="estatus" value="PTE" <?php if ($unico['estatus'] == 'PTE') { ?> checked="checked" <?php } ?>>
                        <label>PTE</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="estatus" value="OK" <?php if ($unico['estatus'] == 'OK') { ?> checked="checked" <?php } ?>>
                        <label>OK</label>
                    </div>
                </div>
            </div>
            <div class="col-md-5 mb-2">
                <label>Observación:</label>
                <textarea name="observacion" class="form-control form-control-sm" rows="4"><?= $unico['observacion'] ?></textarea>
            </div>
            <div class="col-md-1 mb-2">
                <input type="hidden" name="idReserva" value="<?php echo $_GET['idReserva']; ?>">
                <input type="hidden" name="idObservacion" value="<?php echo $unico['id']; ?>">
                <button class="btn btn-sm mt-5" type="submit">
                    <?= ($unico['id'] == '') ? 'Ingresar' : 'Actualizar'; ?>
                </button>
            </div>
        </form>
    </div>
    <div class="divTituloModulo">Observaciones del Proveedor</div>
    <div class="divContenidoModulo">
        <div class="row">
            <div class="col-4">
                <label>Escoja un Proveedor:</label>
                <select name="proveedor" id="proveedor" class="form-control form-control-sm">
                    <option value="0">Escoja un Proveedor</option>
                    <?php foreach ($proveedor as $pro) { ?>
                        <option value="<?= $pro['id']; ?>"><?= $pro['proveedor'] ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-md-12">
                <h6>Lista de Observaciones</h6>
            </div>
            <div class="col-md-12">
                <form id="formObservacionProve" method="POST" action="./observacion/ingresarMultiple">
                    <table width="100%" class="tablesorter">
                        <thead>
                            <tr>
                                <th width="20px"></th>
                                <th>Concepto</th>
                                <th>Observación</th>
                            </tr>
                        </thead>
                        <tbody id="cuerpoTablaObservacionPro">

                        </tbody>
                    </table>
                    <input type="hidden" name="tipo" id="tipo" value="Proveedor" />
                    <input type="hidden" name="fecha" value="<?= date('Y-m-d'); ?>" />
                    <input type="hidden" name="estatus" value="OK" />
                    <input type="hidden" name="idReserva" value="<?php echo $_GET['idReserva']; ?>">
                    <div id="ingresarBotonPro"></div>
                </form>
            </div>
        </div>
    </div>

    <div class="divTituloModulo">Lista de Observaciones</div>
    <div class="divContenidoModulo">
        <table width="100%" border="0" class="tabla">
            <thead>
                <tr>
                    <th width="20px"></th>
                    <th width="20px"></th>
                    <th>Fecha</th>
                    <th>Tipo Observación</th>
                    <th>Estatus</th>
                    <th>Observación</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($observacion as $ob) { ?>
                    <tr>
                        <td align="center">
                            <?php if ($ob['tipo'] == 'Interna' || $ob['tipo'] == 'Reserva') { ?>
                                <a title="Editar" href="?idReserva=<?php echo $_GET['idReserva']; ?>&idObservacion=<?php echo $ob['id']; ?>"><img src="<?php echo base_url() . 'imagenes/editar.png'; ?>" border="0"></a>
                            <?php } ?>
                        </td>
                        <td align="center"><img title="Eliminar" class="eliminarObservacion" style="cursor: pointer" id="<?php echo $ob['id']; ?>" reserva="<?php echo $_GET['idReserva']; ?>" src="<?php echo base_url() . 'imagenes/eliminar.png'; ?>" border="0"></td>
                        <td><?php echo $ob['fecha']; ?></td>
                        <td><?php echo $ob['tipo']; ?></td>
                        <td><?php echo $ob['estatus']; ?></td>
                        <td><?php echo ($ob['observacion']); ?></td>
                    </tr>
                <?php } ?>
            </tbody>
            <tfoot>
                <tr>
                    <th width="20px"></th>
                    <th width="20px"></th>
                    <th>Fecha</th>
                    <th>Tipo Observación</th>
                    <th>Estatus</th>
                    <th>Observación</th>
                </tr>
            </tfoot>
        </table>

        <br />
    </div>


    <!-- Modal -->
    <div class="oculto" id="modalEstatus">

        <div class="modal-body">
            <form action="./reserva/updateStatus" method="post" id="actEstado">
                <div class="form-group">
                    <input type="hidden" name="id" value="<?php echo $reserva['id']; ?>" />
                    <input type="hidden" name="idO" value="<?php echo $reserva['idOperador']; ?>" />
                    <input type="hidden" name="formtR" value="<?php echo $reserva['formatoReserva']; ?>" />
                    <input type="hidden" name="redirect" value="observacion" />
                    <select class="custom-select" name="estado" id="estado">

                        <?php foreach ($estatus as $est) { ?>
                            <option value="<?php echo $est['id']; ?>" <?php if ($est['id'] == $reserva['idEstatus']) { ?> selected="selected" <?php } ?>><?php echo $est['codigo']; ?></option>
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
        $(document).ready(function() {
            $(".eliminarObservacion").click(function() {
                if (confirm("¿Está seguro que desea Eliminar?")) {
                    document.location = 'observacion/eliminar?id=' + this.id + "&idReserva=" + $("#" + this.id).attr('reserva');
                }
            });
        });
    </script>