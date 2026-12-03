<div class="divTituloModulo"><?= $titulo; ?></div>
<div class="divContenidoModulo">
    <form class="mb-5">
        <div class="row">
            <div class="col-2">
                <label>Rango de fecha</label>
                <div class="form-check">
                    <input type="radio" id="inicio" name="tipoFecha" value="inicio" <?= $tipoFecha == 'inicio' ? 'checked' : '' ?> />
                    <label for="inicio">Inicio</label>
                </div>
                <div class="form-check">
                    <input type="radio" id="reserva" name="tipoFecha" value="reserva" <?= $tipoFecha == 'reserva' ? 'checked' : '' ?> />
                    <label for="reserva">Reserva</label>
                </div>
            </div>
            <div class="col-2">
                <label>Fecha Inicio</label>
                <input type="text" name="fechaInicio" class="inputFecha form-control form-control-sm" value="<?= $fechaInicio; ?>">
            </div>
            <div class="col-2">
                <label>Fecha Fin</label>
                <input type="text" name="fechaFin" class="inputFecha form-control form-control-sm" value="<?= $fechaFin; ?>">
            </div>
            <div class="col-2">
                <label># Reserva</label>
                <input type="text" name="numeroReserva" class="form-control form-control-sm" value="<?= $numeroReserva; ?>" autocomplete="off">
            </div>
            <div class="col-2">
                <label># Reserva online</label>
                <input type="text" name="reservaOnline" class="form-control form-control-sm" value="<?= $reservaOnline; ?>" autocomplete="off">
            </div>
            <div class="col-2">
                <label>Pasajero</label>
                <input type="text" name="pasajero" class="form-control form-control-sm" value="<?= $pasajero; ?>" autocomplete="off">
            </div>
            <div class="col-4">
                <label>Operador</label>
                <select name="operador" class="select-2 form-control form-control-sm">
                    <option value="0">Todos</option>
                    <?php foreach ($operadores as $op) { ?>
                        <option <?php if ($op['id'] == $operador) { ?> selected="selected" <?php } ?> value="<?= $op['id'] ?>">
                            <?= strtoupper($op['nombre']) ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-4">
                <label>Agencia</label>
                <select name="agencia" class="select-2 form-control form-control-sm">
                    <option value="0">Todos</option>
                    <?php foreach ($agencias as $ag) { ?>
                        <option <?php if ($ag['id'] == $agencia) { ?> selected="selected" <?php } ?> value="<?= $ag['id'] ?>">
                            <?= strtoupper($ag['cliente']) ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-4 pt-4">
                <button type="submit" class="btn btn-primary btn-sm">Buscar</button>
                <a href="<?= base_url() . 'index.php/reserva/consulta?fechaInicio=' . date("Y-m-d") . '&fechaFin=' . date("Y-m-d") ?>" type="submit" class="btn btn-danger btn-sm">Limpiar</a>
            </div>
        </div>
    </form>
    <div class="row">
        <?php
        if (count($reserva)) {
        ?>
            <div class="col-md-12">
                <a href="<?php echo base_url() . index_page(); ?>reserva/exportConsultaReservas">
                    Exportar
                </a>
            </div>
        <?php
        }
        ?>
        <div class="col-12">
            <table border="0" id="tablaMisReserva" class="tabla table-responsive">
                <thead>
                    <tr>
                        <th width='20px;'></th>
                        <th width='20px;'></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th>#Reserva</th>
                        <th>#Reserva Online</th>
                        <th>Fecha Inicio</th>
                        <th>Estatus</th>
                        <th>Formato</th>
                        <th>Tipo</th>
                        <th>Operador</th>
                        <th>Agencia</th>
                        <th>Contacto</th>
                        <th>Pasajero</th>
                        <th>Fecha Reserva</th>
                        <th>CFM Agencia</th>
                        <th>TL Agencia</th>
                        <th>TL Proveedor</th>
                        <th>CLX</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reserva as $res) { ?>
                        <tr>
                            <td align="center"><a title="Editar" href="<?php echo base_url() . index_page(); ?>reserva?id=<?php echo $res['id']; ?>"><img src="<?php echo base_url() . 'imagenes/editar.png'; ?>" border="0"></a></td>
                            <td align="center"><a title="Eliminar" href=""><img src="<?php echo base_url() . 'imagenes/eliminar.png'; ?>" border="0"></a></td>

                            <td><a href="<?php echo base_url() . index_page(); ?>lineareserva?idReserva=<?php echo $res['id']; ?>">Base</a></td>
                            <!-- <td><a href="<?php echo base_url() . index_page(); ?>lineareserva/estatus?idReserva=<?php echo $res['id']; ?>">Estatus</a></td>
                        -->
                            <td><a href="<?php echo base_url() . index_page(); ?>proveedor/pagoProveedor?idReserva=<?php echo $res['id']; ?>&idPago=0">Proveedor</a></td>
                            <td><a href="<?php echo base_url() . index_page(); ?>reserva/facturacioncliente?idReserva=<?php echo $res['id']; ?>&pago=0">Facturación</a></td>
                            <td><a href="<?php echo base_url() . index_page(); ?>pasajero?idReserva=<?php echo $res['id']; ?>&idPasajero=0">Rooming List</a></td>
                            <td><a href="<?php echo base_url() . index_page(); ?>observacion?idReserva=<?php echo $res['id']; ?>&idObservacion=0">Observación</a></td>

                            <td><?php echo $res['numeroReserva']; ?></td>
                            <td><?php echo $res['reservaOnline']; ?></td>
                            <td><?php echo $res['fechaIn']; ?></td>
                            <td><?php echo $res['estatus']; ?></td>
                            <td><?php echo $res['formato']; ?></td>
                            <td><?php echo $res['tipo']; ?></td>
                            <td><?php echo $res['operador']; ?></td>
                            <td><?php echo $res['agencia']; ?></td>
                            <td><?php echo $res['contactoAgencia']; ?></td>
                            <td><?php echo $res['pasajero']; ?></td>
                            <td><?php echo $res['fechaReserva']; ?></td>
                            <td><?php echo $res['fechaConfirmacion']; ?></td>
                            <td><?php echo $res['timeLimit']; ?></td>
                            <td><?php echo $res['tlProveedor']; ?></td>
                            <td><?php echo $res['fechaClx']; ?></td>



                        </tr>
                    <?php } ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th width='20px;'></th>
                        <th width='20px;'></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th>#Reserva</th>
                        <th>Fecha Inicio</th>
                        <th>Estatus</th>
                        <th>Formato</th>
                        <th>Tipo</th>
                        <th>Operador</th>
                        <th>Agencia</th>
                        <th>Contacto</th>
                        <th>Pasajero</th>
                        <th>Fecha Reserva</th>
                        <th>CFM Agencia</th>
                        <th>TL Agencia</th>
                        <th>TL Proveedor</th>
                        <th>CLX</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>