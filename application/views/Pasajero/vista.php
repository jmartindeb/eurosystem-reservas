<link href="<?php echo base_url(); ?>css/tabla/style.css" type="text/css" media="all" rel="stylesheet">
<div class="divTituloModulo">RoomingList</div>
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
    <input type="button" id="btnRoomingList" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu seleccionadoSubMenu" value="RommingList">
    <input type="button" id="btnObservacion" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Observaciones">
    <input type="button" id="btnCorreos" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Correos">
    <input type="button" id="btnSubCotizacion" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Cotizaciones">
    <input type="button" id="btnDetalle" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Detalles">





    <div class="divTituloModulo">Datos de Pasajero</div>
    <div class="divContenidoModulo">
        <form class="row" action="./pasajero/<?php echo ($unico['id'] == '') ? "ingresar" : "actualizar"; ?>" method="post">
            <?php if ($unico['id'] == '') { ?>
                <div class="col-12 mb-3">
                    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#ingresoPasajeros">
                        Administrar pasajeros
                    </button>
                </div>
            <?php } ?>
            <!--<div class="col-md-2 mb-1">
                <label>Cédula/Pasaporte:</label>
                <input type="text" name="cedula" class="form-control form-control-sm" value="<?= $unico['cedula']; ?>" autocomplete="off">
            </div>
            <div class="col-md-2 mb-1">
                <label>Nombre:</label>
                <input type="text" name="nombre" class="form-control form-control-sm" value="<?= $unico['nombre']; ?>" autocomplete="off">
            </div>
            <div class="col-md-2 mb-1">
                <label>Apellido:</label>
                <input type="text" name="apellido" class="form-control form-control-sm" value="<?= $unico['apellido']; ?>" autocomplete="off">
            </div>
            <div class="col-4 mb-1">
                <label>Tipo PAX:</label>
                <div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="tipoPax" value="ADL" <?php if ($unico['tipoPax'] == 'ADL') { ?> checked="checked" <?php } ?> checked>
                        <label>ADL</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="tipoPax" value="INF" <?php if ($unico['tipoPax'] == 'INF') { ?> checked="checked" <?php } ?>>
                        <label>INF</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="tipoPax" value="CHD" <?php if ($unico['tipoPax'] == 'CHD') { ?> checked="checked" <?php } ?>>
                        <label>CHD</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="tipoPax" value="+65" <?php if ($unico['tipoPax'] == '+65') { ?> checked="checked" <?php } ?>>
                        <label>+65</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="tipoPax" value="Junior" <?php if ($unico['tipoPax'] == 'Junior') { ?> checked="checked" <?php } ?>>
                        <label>Junior</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="tipoPax" value="QUIN" <?php if ($unico['tipoPax'] == 'QUIN') { ?> checked="checked" <?php } ?>>
                        <label>QUIN</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="tipoPax" value="AGEN" <?php if ($unico['tipoPax'] == 'AGEN') { ?> checked="checked" <?php } ?>>
                        <label>AGEN</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="tipoPax" value="DIS" <?php if ($unico['tipoPax'] == 'DIS') { ?> checked="checked" <?php } ?>>
                        <label>DIS</label>
                    </div>
                </div>
            </div>
            <div class="col-md-2 mb-1">
                <label>Habitación:</label>
                <select name="habitacion" class="form-control form-control-sm">
                    <option value="TWN" <?php if ($unico['tipoHabitacion'] == 'TWN') { ?>selected="selected" <?php } ?>>TWN</option>
                    <option value="DBL" <?php if ($unico['tipoHabitacion'] == 'DBL') { ?>selected="selected" <?php } ?>>DBL</option>
                    <option value="SGL" <?php if ($unico['tipoHabitacion'] == 'SGL') { ?>selected="selected" <?php } ?>>SGL</option>
                    <option value="TPL" <?php if ($unico['tipoHabitacion'] == 'TPL') { ?>selected="selected" <?php } ?>>TPL</option>
                    <option value="CUAD" <?php if ($unico['tipoHabitacion'] == 'CUAD') { ?>selected="selected" <?php } ?>>CUAD</option>
                    <option value="QUIN" <?php if ($unico['tipoHabitacion'] == 'QUIN') { ?>selected="selected" <?php } ?>>QUIN</option>
                    <option value="CHD" <?php if ($unico['tipoHabitacion'] == 'CHD') { ?>selected="selected" <?php } ?>>CHD</option>
                    <option value="AGEN" <?php if ($unico['tipoHabitacion'] == 'AGEN') { ?>selected="selected" <?php } ?>>AGEN</option>
                    <option value="DIS" <?php if ($unico['tipoHabitacion'] == 'DIS') { ?>selected="selected" <?php } ?>>DIS</option>
                </select>
            </div>
            <div class="col-md-1 mb-1">
                <label>Número:</label>
                <select name="numero" class="form-control form-control-sm">
                    <?php
                    for ($i = 1; $i < 1000; $i++) {
                        $valor = $i;
                        if ($i < 10) {
                            $valor = '0' . $i;
                        }
                    ?>
                        <option value="<?php echo $valor; ?>" <?php if ($unico['numero'] == $valor) { ?>selected="selected" <?php } ?>><?php echo $valor; ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-2 mb-1">
                <label>Pasajero Principal:</label>
                <div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="principal" value="NO" <?php if ($unico['principal'] == 'NO') { ?> checked="checked" <?php } ?> checked>
                        <label>NO</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="principal" value="SI" <?php if ($unico['principal'] == 'SI') { ?> checked="checked" <?php } ?>>
                        <label>SI</label>
                    </div>
                </div>
            </div>
            <div class="col-md-1 mb-1">
                <label>Visa:</label>
                <select name="visa" class="form-control form-control-sm">
                    <option value="NN" selected="selected">NN</option>
                    <option value="OK" <?php if ($unico['visa'] == 'OK') { ?>selected="selected" <?php } ?>>OK</option>
                    <option value="PTE" <?php if ($unico['visa'] == 'PTE') { ?>selected="selected" <?php } ?>>PTE</option>
                </select>
            </div>
            <div class="col-md-3 mb-1">
                <label>Observaciones:</label>
                <textarea name="observaciones" rows="3" class="form-control form-control-sm"><?= $unico['observacion'] ?></textarea>
                <input type="hidden" name="idReserva" value="<?= $_GET['idReserva'] ?>">
                <input type="hidden" name="idPasajero" value="<?= $unico['id'] ?>">
            </div>
            <div class="col-md-4">
                <button class="btn mt-5 btn-sm" type="submit">
                    <?= ($unico['id'] == '') ? 'Ingresar' : 'Actualizar' ?>
                </button>
            </div>-->
        </form>
    </div>
</div>
<div class="divTituloModulo">Total Habitaciones</div>
<div class="divContenidoModulo">
    <table class="tablesorter">
        <thead>
            <tr>
                <th>TWN</th>
                <th>SGL</th>
                <th>TPL</th>
                <th>CUAD</th>
                <th>QUIN</th>
                <th>3ra Edad</th>
                <th>CHD</th>
                <th>AGEN</th>
                <th>DIS</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?= $numeroHabitacion['TWN']; ?></td>
                <td><?= $numeroHabitacion['SGL']; ?></td>
                <td><?= $numeroHabitacion['TPL']; ?></td>
                <td><?= $numeroHabitacion['CUAD']; ?></td>
                <td><?= $numeroHabitacion['QUIN']; ?></td>
                <td><?= $numeroHabitacion['3ra Edad']; ?></td>
                <td><?= $numeroHabitacion['CHD']; ?></td>
                <td><?= $numeroHabitacion['AGEN']; ?></td>
                <td><?= $numeroHabitacion['DIS']; ?></td>
            </tr>

        </tbody>
    </table>
</div>
<div class="divTituloModulo">Roomig List</div>
<div class="divContenidoModulo">
    <div class="row">
        <div class="col-md-12 mb-3">
            <a class="btn btn-sm btn-outline-secondary" href="./pasajero/export?idReserva=<?= $_GET['idReserva'] ?>">Exportar</a>
        </div>
        <div class="col-md-12 table-responsive">
            <table class="tabla table">
                <thead>
                    <tr>
                        <th></th>
                        <th></th>
                        <th>Principal</th>
                        <th>Cédula/Pasaporte</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Tipo PAX</th>
                        <th>Habitación</th>
                        <th>Visa</th>

                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pasajero as $pas) { ?>
                        <tr>

                            <td align="center"><a title="Editar" href="?idReserva=<?php echo $_GET['idReserva']; ?>&idPasajero=<?php echo $pas['id']; ?>"><img src="<?php echo base_url() . 'imagenes/editar.png'; ?>" border="0"></a></td>
                            <td align="center"><img title="Eliminar" class="eliminarPasajero" onclick="eliminar(<?php echo $pas['id']; ?>,<?php echo $_GET['idReserva']; ?>)" style="cursor: pointer" id="<?php echo $pas['id']; ?>" reserva="<?php echo $_GET['idReserva']; ?>" src="<?php echo base_url() . 'imagenes/eliminar.png'; ?>" border="0"></td>
                            <td><?php echo $pas['principal']; ?></td>
                            <td><?php echo $pas['cedula']; ?></td>
                            <td><?php echo $pas['nombre']; ?></td>
                            <td><?php echo $pas['apellido']; ?></td>
                            <td><?php echo $pas['tipoPax']; ?></td>
                            <td><?php echo $pas['habitacion']; ?></td>
                            <td><?php echo $pas['visa']; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th></th>
                        <th></th>
                        <th>Principal</th>
                        <th>Cédula/Pasaporte</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Tipo PAX</th>
                        <th>Habitación</th>
                        <th>Visa</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>


<!-- Modal -->
<div class="oculto" id="modalEstatus">
    <div class="modal-body">
        <form action="./reserva/updateStatus" method="post" id="actEstado">
            <div class="form-group">
                <input type="hidden" name="id" value="<?php echo $reserva['id']; ?>" />
                <input type="hidden" name="idO" value="<?php echo $reserva['idOperador']; ?>" />
                <input type="hidden" name="formtR" value="<?php echo $reserva['formatoReserva']; ?>" />
                <input type="hidden" name="redirect" value="pasajero" />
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

<!-- Modal -->
<div class="modal fade" id="ingresoPasajeros" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Pasajeros</h5>
            </div>
            <div class="modal-body">
                <form id="pasajeroForm" class="row">
                    <div class="col-md-4 mb-2">
                        <label>Cédula/Pasaporte:</label>
                        <input type="text" id="cedula" class="form-control form-control-sm" value="" autocomplete="off">
                    </div>
                    <div class="col-md-4 mb-2">
                        <label>Nombre:</label>
                        <input type="text" id="nombre" class="form-control form-control-sm" value="" autocomplete="off">
                    </div>
                    <div class="col-md-4 mb-2">
                        <label>Apellido:</label>
                        <input type="text" id="apellido" class="form-control form-control-sm" value="" autocomplete="off">
                    </div>
                    <div class="col-md-4 mb-2">
                        <label>Tipo PAX:</label>
                        <div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="tipoPaxForm" value="ADL" checked>
                                <label>ADL</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="tipoPaxForm" value="INF">
                                <label>INF</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="tipoPaxForm" value="CHD">
                                <label>CHD</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="tipoPaxForm" value="+65">
                                <label>+65</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="tipoPaxForm" value="Junior">
                                <label>Junior</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="tipoPaxForm" value="QUIN">
                                <label>QUIN</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="tipoPaxForm" value="AGEN">
                                <label>AGEN</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="tipoPaxForm" value="DIS">
                                <label>DIS</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 mb-2">
                        <label>Habitación:</label>
                        <select id="habitacion" class="form-control form-control-sm">
                            <option value="TWN">TWN</option>
                            <option value="DBL">DBL</option>
                            <option value="SGL">SGL</option>
                            <option value="TPL">TPL</option>
                            <option value="CUAD">CUAD</option>
                            <option value="QUIN">QUIN</option>
                            <option value="CHD">CHD</option>
                            <option value="AGEN">AGEN</option>
                            <option value="DIS">DIS</option>
                        </select>
                    </div>
                    <div class="col-md-2 mb-2">
                        <label>Número:</label>
                        <select id="numero" class="form-control form-control-sm">
                            <?php
                            for ($i = 1; $i < 1000; $i++) {
                                $valor = $i;
                                if ($i < 10) {
                                    $valor = '0' . $i;
                                }
                            ?>
                                <option value="<?= $valor ?>"><?= $valor ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-md-2 mb-2">
                        <label>Principal:</label>
                        <div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" id="principal" name="principalForm" value="NO" checked>
                                <label>NO</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" id="principal" name="principalForm" value="SI">
                                <label>SI</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 mb-1">
                        <label>Visa:</label>
                        <select id="visa" class="form-control form-control-sm">
                            <option value="NN" selected="selected">NN</option>
                            <option value="OK">OK</option>
                            <option value="PTE">PTE</option>
                            <option value="NEG">NEG</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-2">
                        <label>Fecha Nacimiento:</label>
                        <input type="date" id="fechaNacimiento" class="form-control form-control-sm" autocomplete="off">
                    </div>
                    <div class="col-md-4 mb-2">
                        <label>Fecha Envio Carta:</label>
                        <input type="date" id="fechaEnvioCarta" class="form-control form-control-sm" autocomplete="off">
                    </div>
                    <div class="col-md-4 mb-2">
                        <label>Fecha Cita:</label>
                        <input type="date" id="fechaCita" class="form-control form-control-sm" autocomplete="off">
                    </div>
                    <div class="col-md-4 mb-2">
                        <label>Observaciones:</label>
                        <textarea id="observaciones" rows="2" class="form-control form-control-sm"></textarea>
                        <input type="hidden" id="idReserva" value="<?= $_GET['idReserva'] ?>">
                        <input type="text" id="idPax" value="0" style="display: none;">
                    </div>
                    <div class="col-md-2">
                        <button class="btn mt-5 btn-sm btn-primary" type="button" id="guardaPasajero">
                            Guardar
                        </button>
                    </div>
                </form>
                <div class="row mt-2">
                    <div class="col-md-12">
                        <table class="table" id="tablePasajeros">
                            <thead class="thead-light">
                                <tr>
                                    <th scope="col"></th>
                                    <th scope="col">Principal</th>
                                    <th scope="col">Cédula/Pasaporte</th>
                                    <th scope="col">Nombre</th>
                                    <th scope="col">Apellido</th>
                                    <th scope="col">Tipo PAX</th>
                                    <th scope="col">Habitación</th>
                                    <th scope="col">Visa</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-danger" id="modal-close">Cerrar</button>
            </div>
        </div>
    </div>
</div>


<script>
    function eliminar(idPasajero, idReserva) {
        if (confirm("¿Está seguro que desea Eliminar?")) {
            document.location = 'pasajero/eliminar?id=' + idPasajero + "&idReserva=" + idReserva;
        }
    }

    $("#guardaPasajero").click(function() {
        $('#guardaPasajero').prop('disabled', true);
        var cedula = $('#cedula').val();
        var nombre = $('#nombre').val();
        var fechaNacimiento = $('#fechaNacimiento').val();
        var fechaEnvioCarta = $('#fechaEnvioCarta').val();
        var fechaCita = $('#fechaCita').val();
        var apellido = $('#apellido').val();
        var tipoPax = $('input[name="tipoPaxForm"]:checked').val();
        var habitacion = $('#habitacion').val();
        var numero = $('#numero').val();
        var principal = $('input[name="principalForm"]:checked').val();
        var visa = $('#visa').val();
        var observaciones = $('#observaciones').val();
        var idReserva = $('#idReserva').val();
        var idPasajero = $('#idPax').val();
        var url = path + 'index.php/pasajero/addAjax';
        if (idPasajero > 0) {
            url = path + 'index.php/pasajero/updateAjax';
        }
        $.ajax({
            type: 'POST',
            dataType: 'json',
            url,
            data: {
                cedula,
                nombre,
                apellido,
                tipoPax,
                habitacion,
                numero,
                principal,
                visa,
                observaciones,
                idReserva,
                idPasajero,
                fechaNacimiento,
                fechaEnvioCarta,
                fechaCita
            },
            success: function(data) {
                $('#guardaPasajero').prop('disabled', false);
                swal("Pasajero guardado!", {
                    icon: "success",
                });
                $('#pasajeroForm')[0].reset();
                getPasajeros(idReserva);
            },
            error: function(data) {
                $('#guardaPasajero').prop('disabled', false);
                console.log(data);
            }
        });
    })

    function getPasajeros(idReserva) {
        $.ajax({
            type: 'GET',
            dataType: 'json',
            url: path + `index.php/pasajero/getAjax?idReserva=${idReserva}`,
            success: function(data) {
                $("#tablePasajeros tbody").empty();
                $.each(data, function(index, item) {
                    var newRow = $("<tr>");
                    newRow.append($("<td>").html('<div>' +
                        '<button class="editar btn btn-sm btn-info" data-id="' + item.id + '">Editar</button> | ' +
                        '<button class="eliminar btn btn-sm btn-danger" data-id="' + item.id + '">Eliminar</button>' +
                        '</div>'
                    ));
                    newRow.find('.editar').click(function() {
                        handleEditClick(item);
                    });

                    newRow.find('.eliminar').click(function() {
                        handleDeleteClick(item.id);
                    });
                    newRow.append($("<td>").text(item.principal));
                    newRow.append($("<td>").text(item.cedula));
                    newRow.append($("<td>").text(item.nombre));
                    newRow.append($("<td>").text(item.apellido));
                    newRow.append($("<td>").text(item.tipoPax));
                    newRow.append($("<td>").text(item.habitacion));
                    newRow.append($("<td>").text(item.visa));

                    $("#tablePasajeros tbody").append(newRow);
                });
            },
            error: function(data) {
                console.log(data);
            }
        });
    }

    function handleDeleteClick(id) {
        var idReserva = <?= $_GET['idReserva'] ?>;
        swal({
                title: "Aviso",
                text: "Está seguro de eliminar el pasajero?",
                icon: "warning",
                buttons: true,
                dangerMode: true,
                buttons: ["Cancelar", "Aceptar"],
            })
            .then((willDelete) => {
                if (willDelete) {
                    $.ajax({
                        type: 'GET',
                        dataType: 'json',
                        url: path + `index.php/pasajero/deleteAjax?id=${id}`,
                        success: function(data) {
                            $('#pasajeroForm')[0].reset();
                            getPasajeros(idReserva);
                            swal("Pasajero eliminado!", {
                                icon: "success",
                            });
                        },
                        error: function(data) {
                            console.log(data);
                        }
                    });
                }
            });
    }

    function handleEditClick(data) {
        $('#idPax').val(data.id);
        $('#cedula').val(data.cedula);
        $('#nombre').val(data.nombre);
        $('#apellido').val(data.apellido);
        $('input[name=tipoPaxForm][value="' + data.tipoPax + '"]').prop('checked', true);
        $('#habitacion').val(data.tipoHabitacion);
        $('#numero').val(data.numero);
        $('input[name=principalForm][value=' + data.principal + ']').prop('checked', true);
        $('#visa').val(data.visa);
        $('#observaciones').val(data.observacion);
        $('#fechaNacimiento').val(data.fechaNacimiento);
        $('#fechaEnvioCarta').val(data.fechaEnvioCarta);
        $('#fechaCita').val(data.fechaCita);
    }

    $('#ingresoPasajeros').on('shown.bs.modal', function(e) {
        var idReserva = <?= $_GET['idReserva'] ?>;
        getPasajeros(idReserva);
    })

    $('#modal-close').on('click', function(e) {
        location.reload(true);
    })
</script>