<link href="<?php echo base_url(); ?>css/tabla/style.css" type="text/css" media="all" rel="stylesheet">
<div class="divTituloModulo">Administración de Líneas de Servicio</div>
<div class="divContenidoModulo">
    <div class="divTituloModulo">Datos Reserva</div>
    <div class="divContenidoModulo">
        <div class="row">
            <div class="col-12 table-responsive">
                <table class="table table-borderless">
                    <tr>
                        <td width="100px">Identificador</td>
                        <td><?php echo $reserva['numeroReserva']; ?> / <strong>Número Reserva Online:</strong><?php echo $reserva['numeroReservaOnline']; ?></td>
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
                        <!--<td>Expediente</td>
                        <td><?php echo strtoupper($reserva['expediente']); ?></td>-->
                        <td>Estatus</td>
                        <td><?php echo strtoupper($reserva['nombre_estatus']); ?></td>
                    </tr>
                    <tr>
                        <td>Expediente</td>
                        <td>
                            <div style="display: flex;">
                                <input type="hidden" name="idReserva" id="idReserva" value="<?= $reserva['id']; ?>">
                                <select class="form-control form-control-sm" style="width: 60%;" name="idPrograma"
                                    id="idPrograma">
                                    <option value="">Seleccione</option>
                                    <?php foreach ($programas as $programa) { ?>
                                        <option value="<?= $programa['id']; ?>"
                                            <?= ($programa['id'] == $reserva['programa_id']) ? 'selected' : ''; ?>>
                                            <?= $programa['codigo']; ?></option>
                                    <?php } ?>
                                </select>
                                <button type="button" class="btn btn-outline-info btn-sm mx-1"
                                    id="btn-guardar-programa">Guardar</button>
                            </div>
                        </td>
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
    <input type="button" id="btnBase" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu seleccionadoSubMenu" value="Base">
    <input type="button" id="btnProveedor" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Proveedor">
    <input type="button" id="btnFacturacion" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Facturación">
    <input type="button" id="btnRoomingList" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="RommingList">
    <input type="button" id="btnObservacion" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Observaciones">
    <input type="button" id="btnCorreos" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Correos">
    <input type="button" id="btnSubCotizacion" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Cotizaciones">
    <input type="button" id="btnDetalle" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Detalles">
    <input type="button" id="btnCargaAutomatica" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Carga Automática">





    <form action="lineareserva/<?php echo ($unico['id'] == '') ? "ingresar" : "actualizar"; ?>" method="post" id="formLineaReserva">
        <input type="hidden" id="tipoCalculo" name="tipoCalculo" value="<?php echo $reserva['tipo_calculo']; ?>">
        <div class="divTituloModulo">Administración de Líneas de Proveedor
            <div class="mostrarOcultarContenido">
                <img style="cursor: pointer;" id="mostrarOcultarLineas" estado="activo" src="<?php echo base_url(); ?>imagenes/flecha_arriba.png" border="0">
            </div>
            <div class="clear"></div>
        </div>
        <div class="divContenidoModulo" id="linea">
            <div class="row">
                <div class="col-md-12 mb-1">
                    <label>Proveedor:</label>
                    <select name="proveedor" class="form-control form-control-sm select-2">
                        <option value="0">Seleccione un Proveedor</option>
                        <?php foreach ($proveedor as $ciud) { ?>
                            <option <?php if ($unico['proveedor'] == $ciud['id']) { ?> selected="selected" <?php } ?>value="<?php echo $ciud['id']; ?>"><?php echo $ciud['proveedor']; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-4 mb-1">
                    <label>Tipo de Servicio:</label>
                    <select name="tipoServicio" class="form-control form-control-sm select-2">
                        <option value="0">Seleccione un Tipo de Servicio</option>
                        <?php foreach ($tipoServicio as $ciud) { ?>
                            <option <?php if ($unico['tipoServicio'] == $ciud['id']) { ?> selected="selected" <?php } ?>value="<?php echo $ciud['id']; ?>"><?php echo $ciud['tipoServicio']; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-2 mb-1">
                    <label>Servicio:</label>
                    <input type="text" name="servicio" class="form-control form-control-sm" value="<?= $unico['servicio']; ?>" autocomplete="off">
                </div>
                <div class="col-md-3 mb-1">
                    <label>Seleccione un Estatus:</label>
                    <select name="estatusServicio" class="form-control form-control-sm">
                        <option value="0">Seleccione un Estatus</option>
                        <?php foreach ($estatus as $est) { ?>
                            <option value="<?php echo $est['id']; ?>" <?php if ($est['id'] == $unico['idEstatusServicio']) { ?>selected="selected" <?php } ?>><?php echo $est['codigo']; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-3 mb-1">
                    <label>Iden Proveedor:</label>
                    <input type="text" name="idemProveedor" id="idemProveedor" class="form-control form-control-sm" value="<?= $unico['idemProveedor']; ?>" autocomplete="off">
                </div>
                <div class="col-md-3 mb-1">
                    <label>Ciudad In:</label>
                    <select name="ciudadIn" class="form-control form-control-sm select-2">
                        <option value="0">Seleccione Ciudad</option>
                        <?php foreach ($ciudad as $ciud) { ?>
                            <option <?php if ($unico['ciudadIn'] == $ciud['id']) { ?> selected="selected" <?php } ?> value="<?php echo $ciud['id']; ?>"><?php echo $ciud['ciudad']; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-2 mb-1">
                    <label>Fecha IN:</label>
                    <input type="text" name="fechaIn" class="form-control form-control-sm inputFecha" value="<?= $unico['fechaIn']; ?>" autocomplete="off">
                </div>
                <div class="col-md-2 mb-1">
                    <label>Compañia:</label>
                    <select name="compania" class="form-control form-control-sm">
                        <option value="0">Seleccione Transfer</option>
                        <?php foreach ($transfer as $trans) { ?>
                            <option value="<?php echo $trans['id']; ?>" <?php if ($unico['idTransfer'] == $trans['id']) { ?>selected="selected" <?php } ?>><?php echo $trans['codigo']; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-1 mb-1">
                    <label>Vuelo:</label>
                    <input type="text" name="vuelo" class="form-control form-control-sm" value="<?= $unico['vuelo']; ?>" autocomplete="off">
                </div>
                <div class="col-md-2 mb-1">
                    <label>Hora Salida:</label>
                    <input type="text" name="horaSalida" class="form-control form-control-sm" value="<?= $unico['horaSalida']; ?>" autocomplete="off">
                </div>
                <div class="col-md-2 mb-1">
                    <label>Hora Llegada:</label>
                    <input type="text" name="horaLlegada" class="form-control form-control-sm" value="<?= $unico['horaLlegada']; ?>" autocomplete="off">
                </div>
                <div class="col-10">
                </div>
                <div class="col-md-3 mb-1">
                    <label>Ciudad Out:</label>
                    <select name="ciudadOut" class="form-control form-control-sm">
                        <option value="0">Seleccione una Ciudad</option>
                        <?php foreach ($ciudad as $ciud) { ?>
                            <option <?php if ($unico['ciudadOut'] == $ciud['id']) { ?> selected="selected" <?php } ?> value="<?php echo $ciud['id']; ?>"><?php echo $ciud['ciudad']; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-2 mb-1">
                    <label>Fecha OUT:</label>
                    <input type="text" name="fechaOut" class="form-control form-control-sm inputFecha" value="<?= $unico['fechaOut']; ?>" autocomplete="off">
                </div>
                <div class="col-2 mb-1">
                    <label>Visible:</label>
                    <div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="visible" value="SI" <?php if ($unico['visible'] == 'SI') { ?> checked="checked" <?php } ?>>
                            <label>SI</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="visible" value="NO" <?php if ($unico['visible'] == 'NO') { ?> checked="checked" <?php } ?>>
                            <label>NO</label>
                        </div>
                    </div>
                </div>
                <div class="col-2 mb-1">
                    <label>Facturación:</label>
                    <div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="facturacion" value="SI" <?php if ($unico['facturacion'] == 'SI') { ?> checked="checked" <?php } ?>>
                            <label>SI</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="facturacion" value="NO" <?php if ($unico['facturacion'] == 'NO') { ?> checked="checked" <?php } ?>>
                            <label>NO</label>
                        </div>
                    </div>
                    <input type="hidden" name="tarifaSinIva" value="<?php if ($reserva['tipo_calculo'] == 'internacional') { ?>1<?php } else { ?>0<?php } ?>">
                </div>
                <div class="col-md-12 mb-1">
                    <label>Prestatario:</label>
                    <select name="prestatario" class="form-control form-control-sm select-2">
                        <option value="0">Seleccione un Prestatario</option>
                        <?php foreach ($proveedor as $ciud) { ?>
                            <option <?php if ($unico['prestatario'] == $ciud['id']) { ?> selected="selected" <?php } ?>value="<?= $ciud['id'] ?>"><?= $ciud['proveedor']; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-6 mb-1">
                    <label>Número TKT:</label>
                    <textarea name="numeroTkt" rows="5" class="form-control form-control-sm"><?= $unico['numeroTkt'] ?></textarea>
                </div>
                <div class="col-md-2 mb-1">
                    <label>Fecha Emisión TKT:</label>
                    <input type="text" name="fechaEmisionTkt" class="form-control form-control-sm inputFecha" value="<?= $unico['fechaEmisionTkt']; ?>" autocomplete="off">
                </div>
                <div class="col-md-2 mb-1">
                    <label>Origen TKT:</label>
                    <select name="origenTkt" class="form-control form-control-sm">
                        <option value="0">Escoja una Opción</option>
                        <option value="sistema" <?php if ($unico['origenTkt'] == 'sistema') { ?>selected="selected" <?php } ?>>Sistema</option>
                        <option value="panasystem" <?php if ($unico['origenTkt'] == 'panasystem') { ?>selected="selected" <?php } ?>>Panasystem</option>
                    </select>
                </div>
            </div>
        </div>


        <div class="divTituloModulo">Valores de Línea (NETOS)
            <div class="mostrarOcultarContenido">
                <img style="cursor: pointer;" id="mostrarOcultarValores" estado="activo" src="<?php echo base_url(); ?>imagenes/flecha_arriba.png" border="0">
            </div>
            <div class="clear"></div>
        </div>
        <div class="divContenidoModulo" id="valores">
            <div class="row">
                <div class="col-md-1 mb-1">
                    <label>TWN:</label>
                    <input type="text" name="netoTwn" id="netoTwn" class="form-control form-control-sm inputValor habitacion" value="<?= $unico['netoTwn']; ?>" autocomplete="off">
                </div>
                <div class="col-md-1 mb-1">
                    <label>Nro. TWN:</label>
                    <input type="text" name="numeroTwn" id="numeroTwn" class="form-control form-control-sm inputValor habitacion" value="<?= $unico['numeroTwn']; ?>" autocomplete="off">
                </div>
                <div class="col-md-1 mb-1">
                    <label>Total TWN:</label>
                    <input type="text" name="totalTwn" id="totalTwn" class="form-control form-control-sm inputValor habitacion" value="<?= $unico['totalTwn']; ?>" autocomplete="off" readonly>
                </div>
                <div class="col-md-1 mb-1">
                    <label>DBL:</label>
                    <input type="text" name="netoDbl" id="netoDbl" class="form-control form-control-sm inputValor habitacion" value="<?= $unico['netoDbl']; ?>" autocomplete="off">
                </div>
                <div class="col-md-1 mb-1">
                    <label>Nro. DBL:</label>
                    <input type="text" name="numeroDbl" id="numeroDbl" class="form-control form-control-sm inputValor habitacion" value="<?= $unico['numeroDbl']; ?>" autocomplete="off">
                </div>
                <div class="col-md-1 mb-1">
                    <label>Total DBL:</label>
                    <input type="text" name="totalDbl" id="totalDbl" class="form-control form-control-sm inputValor habitacion" value="<?= $unico['totalDbl']; ?>" autocomplete="off" readonly>
                </div>
                <div class="col-md-1 mb-1">
                    <label>SGL:</label>
                    <input type="text" name="netoSgl" id="netoSgl" class="form-control form-control-sm inputValor habitacion" value="<?= $unico['netoSgl']; ?>" autocomplete="off">
                </div>
                <div class="col-md-1 mb-1">
                    <label>Nro SGL:</label>
                    <input type="text" name="numeroSgl" id="numeroSgl" class="form-control form-control-sm inputValor habitacion" value="<?= $unico['numeroSgl']; ?>" autocomplete="off">
                </div>
                <div class="col-md-1 mb-1">
                    <label>Total SGL:</label>
                    <input type="text" name="totalSgl" id="totalSgl" class="form-control form-control-sm inputValor habitacion" value="<?= $unico['totalSgl']; ?>" autocomplete="off" readonly>
                </div>
                <div class="col-md-1 mb-1">
                    <label>TPL:</label>
                    <input type="text" name="netoTpl" id="netoTpl" class="form-control form-control-sm inputValor habitacion" value="<?= $unico['netoTpl']; ?>" autocomplete="off">
                </div>
                <div class="col-md-1 mb-1">
                    <label>Nro TPL:</label>
                    <input type="text" name="numeroTpl" id="numeroTpl" class="form-control form-control-sm inputValor habitacion" value="<?= $unico['numeroTpl']; ?>" autocomplete="off">
                </div>
                <div class="col-md-1 mb-1">
                    <label>Total TPL:</label>
                    <input type="text" name="totalTpl" id="totalTpl" class="form-control form-control-sm inputValor habitacion" value="<?= $unico['totalTpl']; ?>" autocomplete="off" readonly>
                </div>
                <div class="col-md-1 mb-1">
                    <label>CUAD:</label>
                    <input type="text" name="netoCuad" id="netoCuad" class="form-control form-control-sm inputValor habitacion" value="<?= $unico['netoCuad']; ?>" autocomplete="off">
                </div>
                <div class="col-md-1 mb-1">
                    <label>Nro CUAD:</label>
                    <input type="text" name="numeroCuad" id="numeroCuad" class="form-control form-control-sm inputValor habitacion" value="<?= $unico['numeroCuad']; ?>" autocomplete="off">
                </div>
                <div class="col-md-1 mb-1">
                    <label>Total CUAD:</label>
                    <input type="text" name="totalCuad" id="totalCuad" class="form-control form-control-sm inputValor habitacion" value="<?= $unico['totalCuad']; ?>" autocomplete="off" readonly>
                </div>
                <div class="col-md-1 mb-1">
                    <label>QUIN:</label>
                    <input type="text" name="netoQuin" id="netoQuin" class="form-control form-control-sm inputValor habitacion" value="<?= $unico['netoQuin']; ?>" autocomplete="off">
                </div>
                <div class="col-md-1 mb-1">
                    <label>Nro QUIN:</label>
                    <input type="text" name="numeroQuin" id="numeroQuin" class="form-control form-control-sm inputValor habitacion" value="<?= $unico['numeroQuin']; ?>" autocomplete="off">
                </div>
                <div class="col-md-1 mb-1">
                    <label>Total QUIN:</label>
                    <input type="text" name="totalQuin" id="totalQuin" class="form-control form-control-sm inputValor habitacion" value="<?= $unico['totalQuin']; ?>" autocomplete="off" readonly>
                </div>
                <div class="col-md-1 mb-1">
                    <label>CHD:</label>
                    <input type="text" name="netoChd" id="netoChd" class="form-control form-control-sm inputValor habitacion" value="<?= $unico['netoChd']; ?>" autocomplete="off">
                </div>
                <div class="col-md-1 mb-1">
                    <label>Nro CHD:</label>
                    <input type="text" name="numeroChd" id="numeroChd" class="form-control form-control-sm inputValor habitacion" value="<?= $unico['numeroChd']; ?>" autocomplete="off">
                </div>
                <div class="col-md-1 mb-1">
                    <label>Total CHD:</label>
                    <input type="text" name="totalChd" id="totalChd" class="form-control form-control-sm inputValor habitacion" value="<?= $unico['totalChd']; ?>" autocomplete="off" readonly>
                </div>
                <div class="col-md-1 mb-1">
                    <label>JUNIOR:</label>
                    <input type="text" name="netoJr" id="netoJr" class="form-control form-control-sm inputValor habitacion" value="<?= $unico['netoJr']; ?>" autocomplete="off">
                </div>
                <div class="col-md-1 mb-1">
                    <label>Nro. JUNI:</label>
                    <input type="text" name="numeroJr" id="numeroJr" class="form-control form-control-sm inputValor habitacion" value="<?= $unico['numeroJr']; ?>" autocomplete="off">
                </div>
                <div class="col-md-1 mb-1">
                    <label>Total JUNI.:</label>
                    <input type="text" name="totalJr" id="totalJr" class="form-control form-control-sm inputValor habitacion" value="<?= $unico['totalJr']; ?>" autocomplete="off" readonly>
                </div>
            </div>
            <div class="row">
                <div class="col-md-1 mb-1">
                    <label>3ra Edad:</label>
                    <input type="text" name="neto3edad" id="neto3" class="form-control form-control-sm inputValor habitacion" value="<?= $unico['neto3']; ?>" autocomplete="off">
                </div>
                <div class="col-md-2 mb-1">
                    <label>Nro 3ra Edad:</label>
                    <input type="text" name="numero3edad" id="numero3" class="form-control form-control-sm inputValor habitacion" value="<?= $unico['numero3']; ?>" autocomplete="off">
                </div>
                <div class="col-md-2 mb-1">
                    <label>Total 3ra Edad:</label>
                    <input type="text" name="total3edad" id="total3" class="form-control form-control-sm inputValor habitacion" value="<?= $unico['total3']; ?>" autocomplete="off" readonly>
                </div>
                <div class="col-md-1 mb-1">
                    <label>Dis:</label>
                    <input type="text" name="netoDis" id="netoDis" class="form-control form-control-sm inputValor habitacion" value="<?= $unico['netoDis']; ?>" autocomplete="off">
                </div>
                <div class="col-md-2 mb-1">
                    <label>Nro Dis:</label>
                    <input type="text" name="numeroDis" id="numeroDis" class="form-control form-control-sm inputValor habitacion" value="<?= $unico['numeroDis']; ?>" autocomplete="off">
                </div>
                <div class="col-md-1 mb-1">
                    <label>Total Dis:</label>
                    <input type="text" name="totalDis" id="totalDis" class="form-control form-control-sm inputValor habitacion" value="<?= $unico['totalDis']; ?>" autocomplete="off" readonly>
                </div>
                <div class="col-md-1 mb-1">
                    <label>Agen:</label>
                    <input type="text" name="netoAgen" id="netoAgen" class="form-control form-control-sm inputValor habitacion" value="<?= $unico['netoAgen']; ?>" autocomplete="off">
                </div>
                <div class="col-md-1 mb-1">
                    <label>Nro Agen:</label>
                    <input type="text" name="numeroAgen" id="numeroAgen" class="form-control form-control-sm inputValor habitacion" value="<?= $unico['numeroAgen']; ?>" autocomplete="off">
                </div>
                <div class="col-md-1 mb-1">
                    <label>Total Agen:</label>
                    <input type="text" name="totalAgen" id="totalAgen" class="form-control form-control-sm inputValor habitacion" value="<?= $unico['totalAgen']; ?>" autocomplete="off" readonly>
                </div>
                <div class="col-md-1 mb-1">
                    <label>SVC EXTRA:</label>
                    <input type="text" name="svcExtra" id="svcExtra" class="form-control form-control-sm inputValor habitacion" value="<?= $unico['svcExtra']; ?>" autocomplete="off">
                </div>
            </div>
            <div class="row mt-1">
                <div class="col-md-12 mb-1">
                    <h5>
                        Nota de Crédito
                    </h5>
                </div>
                <div class="col-md-1 mb-1">
                    <label>NC-PRV:</label>
                    <input type="text" name="ncPRV" id="ncPRV" class="form-control form-control-sm inputValor habitacion" value="<?= $unico['ncprv']; ?>" autocomplete="off">
                </div>
                <div class="col-md-1 mb-1">
                    <label>NC-AG-0:</label>
                    <input type="text" name="ncAG0" id="ncAG0" class="form-control form-control-sm inputValor habitacion" value="<?= $unico['ncag0']; ?>" autocomplete="off">
                </div>
                <div class="col-md-1 mb-1">
                    <label>NC-AG-12:</label>
                    <input type="text" name="ncAG12" id="ncAG12" class="form-control form-control-sm inputValor habitacion" value="<?= $unico['ncag12']; ?>" autocomplete="off">
                </div>
                <div class="col-md-1 mb-1">
                    <label>AJ-PRV:</label>
                    <input type="text" name="ajPRV" id="ajPRV" class="form-control form-control-sm inputValor habitacion" value="<?= $unico['ajprv']; ?>" autocomplete="off">
                </div>
                <div class="col-md-1 mb-1">
                    <label>AJ-AG-0:</label>
                    <input type="text" name="ajAG0" id="ajAG0" class="form-control form-control-sm inputValor habitacion" value="<?= $unico['ajag0']; ?>" autocomplete="off">
                </div>
                <div class="col-md-1 mb-1">
                    <label>AJ-AG-12:</label>
                    <input type="text" name="ajAG12" id="ajAG12" class="form-control form-control-sm inputValor habitacion" value="<?= $unico['ajag12']; ?>" autocomplete="off">
                </div>
            </div>
        </div>


        <div class="divTituloModulo">Cálculos
            <div class="mostrarOcultarContenido">
                <img style="cursor: pointer;" id="mostrarOcultarCalculos" estado="activo" src="<?php echo base_url(); ?>imagenes/flecha_arriba.png" border="0">
            </div>
            <div class="clear"></div>
        </div>
        <div class="divContenidoModulo" id="calculos">
            <div class="row">
                <div class="col-md-2 mb-1">
                    <label>Total Proveedor:</label>
                    <input type="text" name="totalProveedor" id="totalProveedor" class="form-control form-control-sm inputValor" value="<?= $unico['totalProveedor']; ?>" autocomplete="off">
                </div>
                <div class="col-md-1 mb-1">
                    <label>ISD:</label>
                    <input type="text" name="isd" id="isd" class="form-control form-control-sm inputValor" value="<?= $unico['isd']; ?>" autocomplete="off">
                </div>
                <div class="col-md-1 mb-1">
                    <label>Valor ISD:</label>
                    <input type="text" name="valorIsd" id="valorIsd" class="form-control form-control-sm inputValor" value="<?= $unico['valorIsd']; ?>" autocomplete="off">
                </div>
                <div class="col-md-1 mb-1">
                    <label>Margen:</label>
                    <input type="text" name="margen" id="margen" class="form-control form-control-sm inputValor" value="<?= $unico['margen']; ?>" autocomplete="off">
                </div>
                <div class="col-md-1 mb-1">
                    <label>Val Margen:</label>
                    <input type="text" name="valorMargen" id="valorMargen" class="form-control form-control-sm inputValor" value="<?= $unico['valorMargen']; ?>" autocomplete="off">
                </div>
                <div class="col-md-1 mb-1">
                    <label>IVA:</label>
                    <input type="text" name="iva" id="iva" class="form-control form-control-sm inputValor" value="<?= $unico['iva']; ?>" autocomplete="off">
                </div>
                <div class="col-md-1 mb-1">
                    <label>Valor IVA:</label>
                    <input type="text" name="valorIva" id="valorIva" class="form-control form-control-sm inputValor" value="<?= $unico['valorIva']; ?>" autocomplete="off">
                </div>
                <div class="col-md-2 mb-1">
                    <label>Valores No Comisionables:</label>
                    <input type="text" name="valorNoComisionable" id="valorNoComisionable" class="form-control form-control-sm inputValor" value="<?= $unico['valoresNoComisionables']; ?>" autocomplete="off">
                </div>
                <div class="col-md-2 mb-1">
                    <label>Valores Comisionables:</label>
                    <input type="text" name="valorComisionable" id="valorComisionable" class="form-control form-control-sm inputValor" value="<?= $unico['valoresComisionables']; ?>" autocomplete="off">
                </div>
            </div>
            <div class="row">
                <div class="col-md-1 mb-1">
                    <label>Prec.EF/CH:</label>
                    <input type="text" name="precioEFCH" id="precioEFCH" class="form-control form-control-sm inputValor" value="<?= $unico['precioEFCH']; ?>" autocomplete="off">
                </div>
                <div class="col-md-1 mb-1">
                    <label>CT:</label>
                    <input type="text" name="CT" id="ct" class="form-control form-control-sm inputValor" value="<?= $unico['ct']; ?>" autocomplete="off">
                </div>
                <div class="col-md-1 mb-1">
                    <label>Valor CT:</label>
                    <input type="text" name="valorCT" id="valorCT" class="form-control form-control-sm inputValor" value="<?= $unico['valorCt']; ?>" autocomplete="off">
                </div>
                <div class="col-md-1 mb-1">
                    <label>IVA Total:</label>
                    <input type="text" name="ivaTotal" id="ivaTotal" class="form-control form-control-sm inputValor" value="<?= $unico['ivaTotal']; ?>" autocomplete="off">
                </div>
                <div class="col-md-1 mb-1">
                    <label>Precio Total:</label>
                    <input type="text" name="precioTotal" id="precioTotal" class="form-control form-control-sm inputValor" value="<?= $unico['precioTotal']; ?>" autocomplete="off">
                </div>
                <div class="col-md-2 mb-1">
                    <label>Comisión Agencia:</label>
                    <input type="text" name="comisionAgencia" id="comisionAgencia" class="form-control form-control-sm inputValor" value="<?= $unico['comisionAgencia']; ?>" autocomplete="off">
                </div>
                <div class="col-md-2 mb-1">
                    <label>Total Comisión Agencia:</label>
                    <input type="text" name="totalComisionAgencia" id="totalComisionAgencia" class="form-control form-control-sm inputValor" value="<?= $unico['totalComisionAgencia']; ?>" autocomplete="off">
                </div>
                <div class="col-md-1 mb-1">
                    <label>Net Agenc:</label>
                    <input type="text" name="netoAgencia" id="netoAgencia" class="form-control form-control-sm inputValor" value="<?= $unico['netoAgencia']; ?>" autocomplete="off">
                </div>
                <div class="col-md-2 mb-1">
                    <label>Iva Agencia:</label>
                    <input type="text" name="ivaAgencia" id="ivaAgencia" class="form-control form-control-sm inputValor" value="<?= $unico['ivaAgencia']; ?>" autocomplete="off">
                </div>
                <div class="col-md-1 mb-1" style="display: none;">
                    <label>Porcentaje:</label>
                    <input type="text" name="porcentaje" id="porcentaje" class="form-control form-control-sm inputValor" value="<?= $unico['porcentaje']; ?>" autocomplete="off">
                </div>
                <div class="col-md-1 mb-1" style="display: none;">
                    <label>Gift Card:</label>
                    <input type="text" name="giftcard" id="giftCard" class="form-control form-control-sm inputValor" value="<?= $unico['giftCard']; ?>" autocomplete="off">
                </div>
            </div>
        </div>

        <input type="hidden" name="idReserva" value="<?php echo $_GET['idReserva']; ?>">
        <input type="hidden" name="idLinea" value="<?php echo $idLinea; ?>">
        <input type="hidden" name="cotizacion" id="cotizacion" value="0">

        <div class="divBotones">
            <button class="btn" type="button" id="btnLineaReserva">
                <?= ($unico['id'] == '') ? 'Ingresar' : 'Actualizar' ?>
            </button>
        </div>
    </form>
</div>



<div class="divTituloModulo">Líneas de Reserva</div>
<div class="divContenidoModulo">
    <form action="lineareserva/cotizar" method="POST" class="row">
        <div class="col-12">

            <input type="hidden" name="idReserva" value="<?php echo $_GET['idReserva']; ?>">
            <!--<input type="submit" value="Convertir en Cotización">-->

            <?php if ($reserva['primera_carga'] == 0) { ?>
                <a href="<?php echo base_url() . index_page(); ?>lineareserva/ingresarTimeLimits/<?php echo $_GET['idReserva']; ?>">Ingresar Time Limits</a>
            <?php } ?>
        </div>
        <div class="col-12 table-responsive">
            <table border="0" width="100%" id="tablaLineaReservas" class="tabla">
                <thead>
                    <tr>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th>Visible</th>
                        <th>Factura</th>
                        <th>Estatus</th>
                        <th>Tipo SVC</th>
                        <th>Servicio</th>
                        <th>Ciudad In</th>
                        <th>Fecha In</th>
                        <th>Ciudad Out</th>
                        <th>Fecha Out</th>
                        <th>Proveedor</th>
                        <th>Idem.Proveedor</th>
                        <th>Prestatario</th>
                        <th>Número TKT</th>
                        <th>Fecha Emisión TKT</th>
                        <th>Origen TKT</th>
                        <th>Neto TWN</th>
                        <th>TWN</th>
                        <th>Total TWN</th>
                        <th>Neto DBL</th>
                        <th>DBL</th>
                        <th>Total DBL</th>
                        <th>Neto SGL</th>
                        <th>SGL</th>
                        <th>Total SGL</th>
                        <th>Neto TPL</th>
                        <th>TPL</th>
                        <th>Total TPL</th>
                        <th>Neto CUAD</th>
                        <th>CUAD</th>
                        <th>Total CUAD</th>
                        <th>Neto QUIN</th>
                        <th>QUIN</th>
                        <th>Total QUIN</th>
                        <th>Neto CHD</th>
                        <th>CHD</th>
                        <th>Total CHD</th>
                        <th>Neto 3 edad</th>
                        <th>3 edad</th>
                        <th>Total 3 edad</th>
                        <th>Neto Junior</th>
                        <th>Junior</th>
                        <th>Total Junior</th>
                        <th>Neto Dis</th>
                        <th>Dis</th>
                        <th>Total Dis</th>
                        <th>Neto Agen</th>
                        <th>Agen</th>
                        <th>Total Agen</th>
                        <th>Total Proveedor</th>
                        <th>Valor ISD</th>
                        <th>Valor Margen</th>
                        <th>Valor Iva</th>
                        <th>Valor No Comisionable</th>
                        <th>Valor Comisionable</th>
                        <th>Precio EF/CH</th>
                        <th>Valor CT</th>
                        <th>IVA total</th>
                        <th>Precio Total</th>
                        <th>Comisión Agencia</th>
                        <th>Total Comisión Agencia</th>
                        <th>Iva Agencia</th>
                        <th>Neto Agencia</th>
                        <th>Gift Card</th>
                        <th>Porcentaje</th>

                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($linea as $lin) {
                    ?>

                        <tr>
                            <td><button type="button" onclick="duplicar(<?php echo $lin['id']; ?>)">Duplicar</button> </td>
                            <td>
                                <input type="hidden" name="linea[]" value="<?php echo $lin['id']; ?>">
                                <a href="<?php echo '?idReserva=' . $_GET['idReserva'] . '&idLinea=' . $lin['id']; ?>" title="Editar"><img src="<?php echo base_url(); ?>imagenes/editar.png" border="0"></a>
                            </td>
                            <!--<td><a href="#" class="eliminarLinea" idReserva="<?php echo $_GET['idReserva']; ?>" id="<?php echo $lin['id']; ?>" title="Eliminar"><img src="<?php echo base_url(); ?>imagenes/eliminar.png" border="0"></a></td>
                            -->
                            <?php if ($lin['idTransfer'] == 0) { ?>
                                <td></td>
                            <?php } else { ?>
                                <td><img class="transfer" numeroVuelo="<?php echo $lin['vuelo']; ?>" horaLLegada="<?php echo $lin['horaLlegada']; ?>" horaSalida="<?php echo $lin['horaSalida']; ?>" codigo="<?php echo $lin['codigoTransfer']; ?>" nombre="<?php echo $lin['nombreTransfer']; ?>" id="transfer<?php echo $lin['id']; ?>" style="cursor:pointer;" title="Transfer" src="<?php echo base_url(); ?>imagenes/avion.png" /></td>
                            <?php } ?>
                            <td><?php echo $lin['visible']; ?></td>
                            <td><?php echo $lin['facturacion']; ?></td>
                            <td><?php echo $lin['estatus']; ?></td>
                            <td><?php echo $lin['tipoServicio']; ?></td>
                            <td><?php echo $lin['servicio']; ?></td>
                            <td><?php echo $lin['ciudadIn']; ?></td>
                            <td><?php echo $lin['fechaIn']; ?></td>
                            <td><?php echo $lin['ciudadOut']; ?></td>
                            <td><?php echo $lin['fechaOut']; ?></td>
                            <td><?php echo $lin['proveedor']; ?></td>
                            <td><?php echo $lin['idemProveedor']; ?></td>
                            <td><?php echo $lin['prestatario']; ?></td>
                            <td><?php echo $lin['numeroTkt']; ?></td>
                            <td><?php echo $lin['fechaEmisionTkt']; ?></td>
                            <td><?php echo $lin['origenTkt']; ?></td>
                            <td><?php echo $lin['netoTwn']; ?></td>
                            <td><?php echo $lin['numeroTwn']; ?></td>
                            <td><?php echo $lin['totalTwn']; ?></td>
                            <td><?php echo $lin['netoDbl']; ?></td>
                            <td><?php echo $lin['numeroDbl']; ?></td>
                            <td><?php echo $lin['totalDbl']; ?></td>
                            <td><?php echo $lin['netoSgl']; ?></td>
                            <td><?php echo $lin['numeroSgl']; ?></td>
                            <td><?php echo $lin['totalSgl']; ?></td>
                            <td><?php echo $lin['netoTpl']; ?></td>
                            <td><?php echo $lin['numeroTpl']; ?></td>
                            <td><?php echo $lin['totalTpl']; ?></td>
                            <td><?php echo $lin['netoCuad']; ?></td>
                            <td><?php echo $lin['numeroCuad']; ?></td>
                            <td><?php echo $lin['totalCuad']; ?></td>
                            <td><?php echo $lin['netoQuin']; ?></td>
                            <td><?php echo $lin['numeroQuin']; ?></td>
                            <td><?php echo $lin['totalQuin']; ?></td>
                            <td><?php echo $lin['netoChd']; ?></td>
                            <td><?php echo $lin['numeroChd']; ?></td>
                            <td><?php echo $lin['totalChd']; ?></td>
                            <td><?php echo $lin['neto3']; ?></td>
                            <td><?php echo $lin['numero3']; ?></td>
                            <td><?php echo $lin['total3']; ?></td>
                            <td><?php echo $lin['netoJr']; ?></td>
                            <td><?php echo $lin['numeroJr']; ?></td>
                            <td><?php echo $lin['totalJr']; ?></td>
                            <td><?php echo $lin['netoDis']; ?></td>
                            <td><?php echo $lin['numeroDis']; ?></td>
                            <td><?php echo $lin['totalDis']; ?></td>
                            <td><?php echo $lin['netoAgen']; ?></td>
                            <td><?php echo $lin['numeroAgen']; ?></td>
                            <td><?php echo $lin['totalAgen']; ?></td>
                            <td><?php echo $lin['totalProveedor']; ?></td>
                            <td><?php echo $lin['valorIsd']; ?></td>
                            <td><?php echo $lin['valorMargen']; ?></td>
                            <td><?php echo $lin['valorIva']; ?></td>
                            <td><?php echo $lin['valorNoComisionable']; ?></td>
                            <td><?php echo $lin['valorComisionable']; ?></td>
                            <td><?php echo $lin['precioEFCH']; ?></td>
                            <td><?php echo $lin['valorCt']; ?></td>
                            <td><?php echo $lin['ivaTotal']; ?></td>
                            <td><?php echo $lin['precioTotal']; ?></td>
                            <td><?php echo $lin['comisionAgencia']; ?></td>
                            <td><?php echo $lin['totalComisionAgencia']; ?></td>
                            <td><?php echo $lin['ivaAgencia']; ?></td>
                            <td><?php echo $lin['netoAgencia']; ?></td>
                            <td><?php echo $lin['giftCard']; ?></td>
                            <td><?php echo $lin['porcentaje']; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th></th>

                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th><?php echo $totalLinea['netoTwn']; ?></th>
                        <th></th>
                        <th><?php echo $totalLinea['totalTwn']; ?></th>
                        <th><?php echo $totalLinea['netoDbl']; ?></th>
                        <th></th>
                        <th><?php echo $totalLinea['totalDbl']; ?></th>
                        <th><?php echo $totalLinea['netoSgl']; ?></th>
                        <th></th>
                        <th><?php echo $totalLinea['totalSgl']; ?></th>
                        <th><?php echo $totalLinea['netoTpl']; ?></th>
                        <th></th>
                        <th><?php echo $totalLinea['totalTpl']; ?></th>
                        <th><?php echo $totalLinea['netoCuad']; ?></th>
                        <th></th>
                        <th><?php echo $totalLinea['totalCuad']; ?></th>
                        <th><?php echo $totalLinea['netoQuin']; ?></th>
                        <th></th>
                        <th><?php echo $totalLinea['totalQuin']; ?></th>
                        <th><?php echo $totalLinea['netoChd']; ?></th>
                        <th></th>
                        <th><?php echo $totalLinea['totalChd']; ?></th>
                        <th><?php echo $totalLinea['neto3']; ?></th>
                        <th></th>
                        <th><?php echo $totalLinea['total3']; ?></th>
                        <th><?php echo $totalLinea['netoJr']; ?></th>
                        <th></th>
                        <th><?php echo $totalLinea['totalJr']; ?></th>
                        <th><?php echo $totalLinea['netoDis']; ?></th>
                        <th></th>
                        <th><?php echo $totalLinea['totalDis']; ?></th>
                        <th><?php echo $totalLinea['netoAgen']; ?></th>
                        <th></th>
                        <th><?php echo $totalLinea['totalAgen']; ?></th>
                        <th><?php echo $totalLinea['proveedor']; ?></th>
                        <th><?php echo $totalLinea['isd']; ?></th>
                        <th><?php echo $totalLinea['margen']; ?></th>
                        <th><?php echo $totalLinea['iva']; ?></th>
                        <th><?php echo $totalLinea['noComi']; ?></th>
                        <th><?php echo $totalLinea['comi']; ?></th>
                        <th><?php echo $totalLinea['efec']; ?></th>
                        <th><?php echo $totalLinea['ct']; ?></th>
                        <th><?php echo $totalLinea['ivaTotal']; ?></th>
                        <th><?php echo $totalLinea['precioTotal']; ?></th>
                        <!--
                        <th><?php echo $totalLinea['comisionAgencia']; ?></th>
                        -->
                        <th></th>
                        <th><?php echo $totalLinea['totalComisionAgencia']; ?></th>
                        <th><?php echo $totalLinea['ivaAgencia']; ?></th>
                        <th><?php echo $totalLinea['netoAgencia']; ?></th>
                        <th><?php echo $totalLinea['giftcard']; ?></th>
                        <!--
                        <th><?php echo $totalLinea['porcentaje']; ?></th>
                        -->
                        <th></th>

                    </tr>
                </tfoot>

            </table>
        </div>
    </form>


    <br />


    <div class="divTituloModulo">Totales Por PAX
        <div class="mostrarOcultarContenido">
            <img style="cursor: pointer;" id="mostrarOcultarTotales" estado="activo" src="<?php echo base_url(); ?>imagenes/flecha_arriba.png" border="0">
        </div>
        <div class="clear"></div>
    </div>
    <div class="divContenidoModulo" id="totales">
        <div class="row">
            <div class="col-12 table-responsive">
                <table class="table table-bordered table-sm">
                    <thead class="thead-light">
                        <tr>
                            <th>Habitación</th>
                            <th>Precio por Persona</th>
                            <th>ISD</th>
                            <th>Margen</th>
                            <th>IVA</th>
                            <th>Efectivo/Cheque</th>
                            <th>CT</th>
                            <th>IVA Total</th>
                            <th>Total x Pax</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($total as $tot) { ?>
                            <tr>
                                <td><?php echo $tot['habitacion']; ?></td>
                                <td><?php echo $tot['precio']; ?></td>
                                <td><?php echo $tot['isd']; ?></td>
                                <td><?php echo $tot['margen']; ?></td>
                                <td><?php echo $tot['iva']; ?></td>
                                <td><?php echo $tot['efectivo']; ?></td>
                                <td><?php echo $tot['ct']; ?></td>
                                <td><?php echo $tot['ivaTotal']; ?></td>
                                <td><?php echo $tot['totalPax']; ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="divTituloModulo">Totales Por Habitación</div>
    <div class="divContenidoModulo">
        <div class="row">
            <div class="col-12 table-responsive">
                <table class="table table-bordered table-sm">
                    <thead class="thead-light">
                        <tr>
                            <th>TWN</th>
                            <th>DBL</th>
                            <th>SGL</th>
                            <th>TPL</th>
                            <th>CUAD</th>
                            <th>QUIN</th>
                            <th>CHD</th>
                            <th>3ra Edad</th>
                            <th>JR</th>
                            <th>DIS</th>
                            <th>AGEN</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?php echo $totalHabitacion['twn']; ?></td>
                            <td><?php echo $totalHabitacion['dbl']; ?></td>
                            <td><?php echo $totalHabitacion['sgl']; ?></td>
                            <td><?php echo $totalHabitacion['tpl']; ?></td>
                            <td><?php echo $totalHabitacion['cuad']; ?></td>
                            <td><?php echo $totalHabitacion['quin']; ?></td>
                            <td><?php echo $totalHabitacion['chd']; ?></td>
                            <td><?php echo $totalHabitacion['edad3']; ?></td>
                            <td><?php echo $totalHabitacion['jr']; ?></td>
                            <td><?php echo $totalHabitacion['dis']; ?></td>
                            <td><?php echo $totalHabitacion['agen']; ?></td>
                        </tr>

                    </tbody>

                </table>
            </div>
        </div>
    </div>

    <div class="divTituloModulo">Beneficio de la Reserva</div>
    <div class="divContenidoModulo">
        <div class="row">
            <div class="col-12">
                <h5>Beneficio de la Reserva es de <?php echo $beneficio['total']; ?></h5>
            </div>
            <div class="col-12 table-responsive">
                <table class="table table-bordered table-sm">
                    <thead class="thead-light">
                        <tr>
                            <th>Item</th>
                            <th>Valor</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Neto Agencia</td>
                            <td><?php echo $beneficio['agencia']; ?></td>
                        </tr>
                        <tr>
                            <td>Total Proveedor</td>
                            <td>-<?php echo $beneficio['proveedor']; ?></td>
                        </tr>
                        <tr>
                            <td>Total GiftCard</td>
                            <td>-<?php echo $beneficio['giftcard']; ?></td>
                        </tr>
                        <tr>
                            <td>Total</td>
                            <td><?php echo $beneficio['total']; ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<div class="oculto" id="divTransfer">
    <div class="item">
        <h1 id="infoTransfer"></h1>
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
                <input type="hidden" name="redirect" value="base" />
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