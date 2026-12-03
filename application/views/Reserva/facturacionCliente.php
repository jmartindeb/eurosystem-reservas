<link href="<?php echo base_url(); ?>css/tabla/style.css" type="text/css" media="all" rel="stylesheet">
<div class="divTituloModulo">Facturación Clientes</div>
<div class="divContenidoModulo">
    <div class="divTituloModulo">Datos Reserva</div>
    <div class="divContenidoModulo">
        <table border="0" width="100%">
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
                <td> <button type="button" class="btn btn-outline-info btn-sm" id="btn-estatus">
                        Estatus
                    </button>
                </td>
            </tr>
        </table>
    </div>


    <br />
    <input type="button" id="btnReserva" class="subMenu" value="Reservas">
    <input type="button" id="btnBase" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Base">
    <input type="button" id="btnProveedor" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Proveedor">
    <input type="button" id="btnFacturacion" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu seleccionadoSubMenu" value="Facturación">
    <input type="button" id="btnRoomingList" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="RommingList">
    <input type="button" id="btnObservacion" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Observaciones">
    <input type="button" id="btnCorreos" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Correos">
    <input type="button" id="btnSubCotizacion" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Cotizaciones">
    <input type="button" id="btnDetalle" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Detalles">



    <div class="divTituloModulo">Datos de Factura</div>
    <div class="divContenidoModulo">
        <div class="row">
            <div class="col-12">
                <table class="table table-bordered table-sm">
                    <thead class="thead-light">
                        <tr>
                            <th class="text-center" colspan="2">CONFIRMACION Y LIQUIDACION DE RESERVA</th>
                            <th class="text-center" colspan="2">CONFIRMACION Y LIQUIDACION DE RESERVA-DESGLOSE</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td align="center"><a target="_blank" href="reservaPaquete?idReserva=<?php echo $_GET['idReserva']; ?>"><img src="<?php echo base_url(); ?>imagenes/iconpdf.png"></a></td>
                            <td align="center"><a target="_blank" href="reservaPaqueteDOC?idReserva=<?php echo $_GET['idReserva']; ?>"><img src="<?php echo base_url(); ?>imagenes/iconword.png"></a></td>
                            <td align="center"><a target="_blank" href="reservaPaqueteDesglose?idReserva=<?php echo $_GET['idReserva']; ?>"><img src="<?php echo base_url(); ?>imagenes/iconpdf.png"></a></td>
                            <td align="center"><a target="_blank" href="reservaPaqueteDesgloseDOC?idReserva=<?php echo $_GET['idReserva']; ?>"><img src="<?php echo base_url(); ?>imagenes/iconword.png"></a></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="col-md-6">
                <div class="row">
                    <div class="col-md-12">
                        <table width="100%" class="table table-bordered table-sm">
                            <thead class="thead-light">
                                <tr>
                                    <th colspan="4" class="text-center">Promoción Especial Pago en Efectivo/Cheque</th>
                                </tr>
                                <tr>
                                    <th colspan="4" class="text-center">Descuento del 5%</th>
                                </tr>

                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="4" align="center"><?php echo $totales['totalEfectivo']; ?></td>
                                </tr>
                                <tr class="thead-light">
                                    <th>Tarifa "0"</th>
                                    <th>Tarifa "No Objeto Iva"</th>
                                    <th>Tarifa "<?= $this->classconfiguracion->getTarifa() ?>"</th>
                                    <th>IVA</th>
                                </tr>
                                <tr>
                                    <td><?php echo $totalesPromocion['tarifa0']; ?></td>
                                    <td><?php echo $totalesPromocionNoObjetoIva['tarifa0']; ?></td>
                                    <!--
                        <td><?php echo $totalesPromocion['margen'] + $totalesPromocionNoObjetoIva['margen']; ?></td>
                        -->
                                    <td><?php echo $totalesPromocion['tarifa12'] + $totalesPromocionNoObjetoIva['tarifa12']; ?></td>

                                    <td><?php echo $totalesPromocion['iva'] + $totalesPromocionNoObjetoIva['iva']; ?></td>
                                </tr>
                            </tbody>

                        </table>
                    </div>
                    <div class="col-12">
                        <table class="table table-bordered table-sm">
                            <thead class="thead-light">
                                <tr>
                                    <th colspan="5" class="text-center">Precio Total de los Servicios</td>
                                </tr>
                                <tr>
                                    <th>Tarifa 0</th>
                                    <th>Tarifa No Objeto Iva</th>
                                    <th>Base Tarifa <?= $this->classconfiguracion->getTarifa() ?></th>
                                    <th>Iva</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><?php echo $totales['tarifa0']; ?></td>
                                    <td><?php echo $totales['tarifaNoObjetoIva']; ?></td>
                                    <td><?php echo $totales['tarifa1']; ?></td>
                                    <td><?php echo $totales['ivaServicio']; ?></td>
                                    <td><?php echo $totales['totalServicio']; ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <table class="table table-bordered table-sm">
                    <thead class="thead-light">
                        <tr>
                            <th colspan="2" class="text-center">Facturación</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Valores Comisionables</td>
                            <td><?php echo $totales['comisionable']; ?></td>
                        </tr>
                        <tr>
                            <td>Total Comisión</td>
                            <td>-<?php echo $totales['totalComision']; ?></td>
                        </tr>
                        <tr>
                            <td>Valores No Comisionables</td>
                            <td><?php echo $totales['noComisionable']; ?></td>
                        </tr>
                        <tr>
                            <td>Subtotal</td>
                            <td><?php echo $totales['subtotal']; ?></td>
                        </tr>
                        <tr>
                            <td>IVA</td>
                            <td><?php echo $totales['ivaTotal']; ?></td>
                        </tr>
                        <tr>
                            <td>Total Factura</td>
                            <td><?php echo $totales['total']; ?></td>
                        </tr>
                        <tr>
                            <td>Total GiftCard</td>
                            <td><?php echo $giftCard; ?></td>
                        </tr>
                    </tbody>

                </table>
            </div>
            <div class="col-12">
                <p>Url pago con tarjeta</p>
                <p><?= $urlPagoTarjeta ?></p>
            </div>
        </div>
    </div>


    <div class="divTituloModulo">Pagos</div>
    <div class="divContenidoModulo">
        <div class="row">
            <?php if ($unico['id'] == '') { ?>
                <div class="col-12 mb-3">
                    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#enterCollections">
                        Administrar pagos
                    </button>
                </div>
            <?php } ?>
            <div class="col-12">
                <table class="table table-bordered table-sm">
                    <thead class="thead-light">
                        <tr>
                            <th width="20px"></th>
                            <th width="20px"></th>
                            <th>Fecha</th>
                            <th>Abono</th>
                            <th>Forma de Pago</th>
                            <th>TKT</th>
                            <th>Estatus</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $totalRcb = 0;
                        $totalPte = 0;
                        foreach ($pago as $pag) {
                            if ($pag['estatus'] == 'RCB') {
                                $totalRcb += $pag['monto'];
                            } else {
                                $totalPte += $pag['monto'];
                            }
                        ?>
                            <tr>


                                <td align="center">
                                    <?php if ($pag['estatus'] == 'PTE') { ?>
                                        <a title="Editar" href="?idReserva=<?php echo $pag['idReserva']; ?>&pago=<?php echo $pag['id']; ?>"><img src="<?php echo base_url() . 'imagenes/editar.png'; ?>" border="0"></a>
                                    <?php } ?>
                                </td>

                                <td align="center"><img title="Eliminar" style="cursor:pointer;" class="eliminarPagoFactura" id="<?php echo $pag['id']; ?>" reserva="<?php echo $pag['idReserva']; ?>" src="<?php echo base_url() . 'imagenes/eliminar.png'; ?>" border="0"></td>
                                <td><?php echo $pag['fecha']; ?></td>
                                <td><?php echo $pag['monto']; ?></td>
                                <td><?php echo $pag['formaPago']; ?></td>
                                <td><?php echo $pag['tkt']; ?></td>
                                <td><?php echo $pag['estatus']; ?></td>
                            </tr>

                        <?php } ?>
                    </tbody>
                </table>
                <div>Total: <?= $totalRcb + $totalPte ?></div>
                <div>Total RCB: <?= $totalRcb ?></div>
                <div>Total PTE: <?= $totalPte ?></div>
            </div>
        </div>
        <form action="<?php echo ($unico['id'] == '') ? "ingresarPago" : "actualizarPago"; ?>" method="post" class="row mt-3">
            <div class="col-2 mb-2">
                <label>Fecha:</label>
                <input type="text" name="fecha" class="form-control form-control-sm inputFecha" value="<?= $unico['fecha'] ?>">
            </div>
            <div class="col-2 mb-2">
                <label>Abono:</label>
                <input type="text" name="monto" class="form-control form-control-sm inputValor" value="<?= $unico['monto'] ?>" autocomplete="off">
            </div>
            <div class="col-3 mb-2">
                <label>Forma de Pago:</label>
                <select name="formaPago" class="form-control form-control-sm">
                    <option value="0">Seleccione una forma de Pago</option>
                    <?php foreach ($formaPago as $form) { ?>
                        <option value="<?= $form->id ?>" <?php if ($unico['formaPago'] == $form->id) { ?> selected="selected" <?php } ?>><?= $form->descripcion ?></option>

                    <?php } ?>
                </select>
            </div>
            <div class="col-3 mb-2">
                <label>Estatus:</label>
                <select class="form-control form-control-sm" name="estatus">
                    <option value="0">Seleccione un Estatus</option>
                    <option value="PTE" <?php if ($unico['estatus'] == 'PTE') { ?>selected="selected" <?php } ?>>Pendiente</option>
                    <option value="RCB" <?php if ($unico['estatus'] == 'RCB') { ?>selected="selected" <?php } ?>>Recibida</option>
                </select>
            </div>
            <div class="col-2 mb-2">
                <label>TKT:</label>
                <div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="tkt" id="tkt" value="0" <?php if ($unico['tkt'] == 0) { ?> checked="checked" <?php } ?>>
                        <label>NO</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="tkt" id="tkt" value="1" <?php if ($unico['tkt'] == 1) { ?> checked="checked" <?php } ?>>
                        <label>SI</label>
                    </div>
                </div>
            </div>
            <input type="hidden" id="idReserva" name="idReserva" value="<?php echo $_GET['idReserva']; ?>">
            <input type="hidden" name="idPago" value="<?php echo $unico['id']; ?>">
            <div class="col-2 mb-2">
                <?php if ($reserva['primera_carga'] == 1) { ?>
                    <button type="submit" class="btn btn-primary btn-sm mt-3">
                        <?= ($unico['id'] == '') ? 'Ingresar' : 'Actualizar' ?>
                    </button>
                <?php } ?>
            </div>
        </form>
    </div>
</div>
<div class="divTituloModulo">Registro de Facturas</div>
<div class="divContenidoModulo">
    <div class="row">
        <div class="col-12 table-responsive">
            <table class="table table-bordered table-sm">
                <thead class="thead-light">
                    <tr>
                        <th width="20px"></th>
                        <th width="20px"></th>
                        <th>Fecha</th>
                        <th>Tipo</th>
                        <th>Nro Factura</th>
                        <th>Tarifa0</th>
                        <th>Tarifa No Objeto Iva</th>
                        <th>Tarifa12</th>
                        <th>IVA</th>
                        <th>Importe</th>
                        <th>Estatus</th>
                        <th>XML</th>
                        <th>PDF</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($factura as $fac) { ?>
                        <tr>
                            <td>
                                <?php if ($fac['estatus'] == 'Abierta') { ?>
                                    <img src="<?php echo base_url(); ?>imagenes/editar.png" title="Editar" class="editar" id="<?php echo $fac['id']; ?>" />
                            </td>
                        <?php } ?>
                        <td><img src="<?php echo base_url(); ?>imagenes/eliminar.png" title="Eliminar" class="eliminar" id="<?php echo $fac['id']; ?>" /></td>
                        <td id="fecha<?php echo $fac['id']; ?>"><?php echo $fac['fecha']; ?></td>
                        <td id="tipo<?php echo $fac['id']; ?>"><?php echo $fac['tipo']; ?></td>
                        <td id="nFactura<?php echo $fac['id']; ?>"><?php echo $fac['nFactura']; ?></td>
                        <td id="tarifa0<?php echo $fac['id']; ?>"><?php echo $fac['tarifa0']; ?></td>
                        <td id="tarifaNoObjetoIva<?php echo $fac['id']; ?>"><?php echo $fac['tarifaNoObjetoIva']; ?></td>
                        <td id="tarifa12<?php echo $fac['id']; ?>"><?php echo $fac['tarifa12']; ?></td>
                        <td id="iva<?php echo $fac['id']; ?>"><?php echo $fac['iva']; ?></td>
                        <td id="importe<?php echo $fac['id']; ?>"><?php echo $fac['importe']; ?></td>
                        <td id="estatus<?php echo $fac['id']; ?>"><?php echo $fac['estatus']; ?></td>
                        <td><a href="<?php echo $fac['pathXml']; ?>" target="_blanck">XML</a></td>
                        <td><a href="<?php echo $fac['pathPdf']; ?>" target="_blanck">PDF</a></td>
                        </tr>
                    <?php } ?>

                </tbody>
            </table>
        </div>
    </div>
    <div class="row">
        <div class="col-2 mb-2">
            <label>Fecha:</label>
            <input type="text" id="fechaFac" class="form-control form-control-sm inputFecha" value="<?= date($this->classconfiguracion->getFormatoFecha(), time()) ?>">
        </div>
        <div class="col-2 mb-2">
            <label>Tipo:</label>
            <select id="tipo" class="form-control form-control-sm">
                <option value="Factura">Factura</option>
                <option value="Nota de Crédito">Nota de Crédito</option>
                <option value="Nota de Débito">Nota de Débito</option>
            </select>
        </div>
        <div class="col-2 mb-2">
            <label>Nro Factura:</label>
            <input type="text" id="nFactura" class="form-control form-control-sm">
        </div>
        <div class="col-2 mb-2">
            <label>Tarifa 0</label>
            <input type="text" id="tarifa0" class="form-control form-control-sm inputValor">
        </div>
        <div class="col-2 mb-2">
            <label>Tarifa No Obj.Iva</label>
            <input type="text" id="tarifaNoObjetoIva" class="form-control form-control-sm inputValor">
        </div>
        <div class="col-2 mb-2">
            <label>Tarifa 12</label>
            <input type="text" id="tarifa12" class="form-control form-control-sm inputValor">
        </div>
        <div class="col-2 mb-2">
            <label>IVA</label>
            <input type="text" id="iva" class="form-control form-control-sm inputValor">
        </div>
        <div class="col-2 mb-2">
            <label>Importe</label>
            <input type="text" id="importe" class="form-control form-control-sm inputValor">
        </div>
        <div class="col-2 mb-2">
            <label>Estatus:</label>
            <div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="estatus" id="Abierta" value="Abierta" checked>
                    <label>Abierta</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="estatus" id="Cerrada" value="Cerrada">
                    <label>Cerrada</label>
                </div>
            </div>
        </div>
        <div class="col-2 mb-2">
            <button type="button" class="btn btn-primary btn-sm mt-4" id="btnFacturaCliente" idFactura="0" estado="ingresar">
                Ingresar
            </button>
        </div>
    </div>
</div>

<div class="divTituloModulo">Líneas de Reserva</div>
<div class="divContenidoModulo">
    <div class="row">
        <div class="col-12 table-responsive">
            <table class="table table-bordered table-sm">
                <thead class="thead-light">
                    <tr>
                        <th>Tipo Servicio</th>
                        <th>Servicio</th>
                        <th>Ciudad In</th>
                        <th>Fecha In</th>
                        <th>Ciudad Out</th>
                        <th>Fecha Out</th>
                        <th>No Comisionables</th>
                        <th>Comisionables</th>
                        <th>Comisión Agencia</th>
                        <th>Neto Agencia</th>
                        <th>Gift Card</th>
                        <th>Estado GiftCard</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($linea as $lin) { ?>
                        <tr>
                            <td><?php echo $lin['tipoServicio']; ?></td>
                            <td><?php echo $lin['servicio']; ?></td>
                            <td><?php echo $lin['ciudadIn']; ?></td>
                            <td><?php echo $lin['fechaIn']; ?></td>
                            <td><?php echo $lin['ciudadOut']; ?></td>
                            <td><?php echo $lin['fechaOut']; ?></td>
                            <td><?php echo $lin['noComisionable']; ?></td>
                            <td><?php echo $lin['comisionable']; ?></td>
                            <td><?php echo $lin['comisionAgencia']; ?>%</td>
                            <td><?php echo $lin['netoAgencia']; ?></td>
                            <td><?php echo $lin['giftCard']; ?></td>
                            <td>
                                <?php if ($lin['estadoGiftCard'] == 'Abierto') { ?>
                                    <input type="radio" class="estadoGift" reserva="<?php echo $_GET['idReserva']; ?>" value="Abierto" id="A<?php echo $lin['id']; ?>" idLinea="<?php echo $lin['id']; ?>" name="<?php echo $lin['id']; ?>" <?php if ($lin['estadoGiftCard'] == 'Abierto') { ?>checked="checked" <?php } ?>>Abierto<br /><input type="radio" class="estadoGift" reserva="<?php echo $_GET['idReserva']; ?>" value="Cerrado" id="C<?php echo $lin['id']; ?>" idLinea="<?php echo $lin['id']; ?>" name="<?php echo $lin['id']; ?>" <?php if ($lin['estadoGiftCard'] == 'Cerrado') { ?>checked="checked" <?php } ?>>Cerrado
                            </td>
                        <?php } else { ?>
                            Cerrado
                        <?php } ?>
                        </tr>
                    <?php } ?>
                </tbody>
                <tfoot class="thead-light">
                    <tr>
                        <th colspan="6" align="right">Total:</th>
                        <th><?php echo $total['noComi']; ?></th>
                        <th><?php echo $total['comi']; ?></th>
                        <th></th>
                        <th><?php echo $total['neto']; ?></th>
                        <th><?php echo $total['gift']; ?></th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>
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
                <input type="hidden" name="redirect" value="facturacion" />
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
<div class="modal fade" id="enterCollections" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Pagos</h5>
            </div>
            <div class="modal-body">
                <form id="collectionForm" class="row">
                    <div class="col-md-2 mb-1">
                        <label>Fecha:</label>
                        <input type="text" id="fecha" class="form-control form-control-sm inputFecha" value="<?= date('Y-m-d') ?>" autocomplete="off">
                    </div>
                    <div class="col-md-2 mb-1">
                        <label>Abono:</label>
                        <input type="text" id="monto" class="form-control form-control-sm" value="" autocomplete="off">
                    </div>
                    <div class="col-md-4 mb-1">
                        <label>Forma de Pago:</label>
                        <select id="formaPago" class="form-control form-control-sm">
                            <?php foreach ($formaPago as $form) { ?>
                                <option value="<?= $form->id ?>"><?= $form->descripcion ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-md-2 mb-1">
                        <label>Estatus:</label>
                        <select id="estatus" class="form-control form-control-sm">
                            <option value="PTE">Pendiente</option>
                            <option value="RCB">Recibida</option>
                        </select>
                    </div>
                    <div class="col-md-2 mb-1">
                        <label>TKT:</label>
                        <div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="tktForm" value="0" checked>
                                <label> NO</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="tktForm" value="1">
                                <input type="text" id="idCollection" value="0" style="display: none;">
                                <label>SI</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button class="btn mt-1 btn-sm btn-primary" type="button" id="saveCollection">
                            Guardar
                        </button>
                    </div>
                </form>
                <div class="row mt-3">
                    <div class="col-md-2">
                        <p>
                            Total: <span class="total"></span>
                        </p>
                    </div>
                    <div class="col-md-2">
                        <p>
                            Total RCB: <span class="total-rcb"></span>
                        </p>
                    </div>
                    <div class="col-md-2">
                        <p>
                            Total PTE: <span class="total-pte"></span>
                        </p>
                    </div>
                    <div class="col-md-3">
                        <p style="font-weight: 900;">
                            Total Factura: <span> <?= round($totales['total'], 2); ?> </span>
                        </p>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-12">
                        <table class="table" id="tableCollections">
                            <thead class="thead-light">
                                <tr>
                                    <th scope="col"></th>
                                    <th scope="col">Fecha</th>
                                    <th scope="col">Abono</th>
                                    <th scope="col">Forma de pago</th>
                                    <th scope="col">TKT</th>
                                    <th scope="col">Estatus</th>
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
    $(document).ready(function() {

        $(".estadoGift").click(function() {
            var idLinea = $("#" + this.id).attr('idLinea');
            var estado = $("#" + this.id).attr('value');
            $.ajax({
                type: 'POST',
                dataType: 'text',
                url: 'cambiarEstadoGift',
                data: {
                    id: idLinea,
                    estado: estado

                },
                success: function(datos) {

                }
            });
        });


        $('#tablaLineaReserva').dataTable({
            "sScrollX": "100px",
            "bScrollCollapse": false
        });

        $(".eliminarPagoFactura").click(function() {
            if (confirm("¿Está seguro que desea Eliminar?")) {
                document.location = 'eliminarPago?idReserva=' + $("#" + this.id).attr('reserva') + "&pago=" + this.id;
            }
        });


        $(".editar").click(function() {
            var id = this.id;
            $("#fechaFac").val($("#fecha" + id).html());
            $("#nFactura").val($("#nFactura" + id).html());
            $("#tarifa0").val($("#tarifa0" + id).html());
            $("#tarifaNoObjetoIva").val($("#tarifaNoObjetoIva" + id).html());
            $("#tarifa12").val($("#tarifa12" + id).html());
            $("#iva").val($("#iva" + id).html());
            $("#importe").val($("#importe" + id).html());
            $("#tipo").val($("#tipo" + id).html());
            if ($("#estatus" + id).html() == 'Abierta') {
                $("#Abierta").attr('checked', 'checked');
            } else {
                $("#Cerrada").attr('checked', 'checked');
            }
            $("#btnFacturaCliente").attr('estado', 'actualizar');
            $("#btnFacturaCliente").attr('idFactura', id);
            $("#btnFacturaCliente").text('Actualizar');
        });

        $(".eliminar").click(function() {
            var id = this.id;
            if (confirm('¿Está seguro que desea Eliminra?')) {
                $.ajax({
                    type: 'POST',
                    dataType: 'text',
                    url: 'eliminarFactura',
                    data: {
                        id: id

                    },
                    success: function(datos) {
                        document.location = '';

                    }
                });
            }
        });


        $("#btnFacturaCliente").click(function() {
            var estatus = 'Abierta';
            if ($("#Cerrada").is(':checked')) {
                estatus = 'Cerrada';
            }

            if ($("#btnFacturaCliente").attr('estado') == 'ingresar') {
                $.ajax({
                    type: 'POST',
                    dataType: 'text',
                    url: 'ingresarFactura',
                    data: {
                        idReserva: $("#idReserva").val(),
                        fecha: $("#fechaFac").val(),
                        tipo: $("#tipo :selected").val(),
                        nFactura: $("#nFactura").val(),
                        tarifa0: $("#tarifa0").val(),
                        tarifaNoObjetoIva: $("#tarifaNoObjetoIva").val(),
                        tarifa12: $("#tarifa12").val(),
                        iva: $("#iva").val(),
                        importe: $("#importe").val(),
                        estatus: estatus

                    },
                    success: function(datos) {
                        document.location = '';

                    }
                });
            } else {
                $.ajax({
                    type: 'POST',
                    dataType: 'text',
                    url: 'actualizarFactura',
                    data: {
                        id: $("#btnFacturaCliente").attr('idFactura'),
                        fecha: $("#fechaFac").val(),
                        tipo: $("#tipo :selected").val(),
                        nFactura: $("#nFactura").val(),
                        tarifa0: $("#tarifa0").val(),
                        tarifaNoObjetoIva: $("#tarifaNoObjetoIva").val(),
                        tarifa12: $("#tarifa12").val(),
                        iva: $("#iva").val(),
                        importe: $("#importe").val(),
                        estatus: estatus

                    },
                    success: function(datos) {
                        document.location = '';

                    }
                });
            }
        });
    });
</script>
<script>
    $("#saveCollection").click(function() {
        $('#saveCollection').prop('disabled', true);
        var fecha = $('#fecha').val();
        var monto = $('#monto').val();
        var formaPago = $('#formaPago').val();
        var estatus = $('#estatus').val();
        var tktForm = $('input[name="tktForm"]:checked').val();
        var idReserva = $('#idReserva').val();
        var idCollection = $('#idCollection').val();

        var url = path + 'index.php/reserva/addCollection';
        if (idCollection > 0) {
            url = path + 'index.php/reserva/updateCollection';
        }
        $.ajax({
            type: 'POST',
            dataType: 'json',
            url,
            data: {
                fecha,
                monto,
                formaPago,
                estatus,
                tktForm,
                idReserva,
                idCollection
            },
            success: function(data) {
                $('#saveCollection').prop('disabled', false);
                swal("Pago guardado!", {
                    icon: "success",
                });
                $('#collectionForm')[0].reset();
                getCollections(idReserva);
            },
            error: function(data) {
                $('#saveCollection').prop('disabled', false);
                console.log(data);
            }
        });
    })

    function getCollections(idReserva) {
        var totalRcb = 0;
        var totalPte = 0;
        $.ajax({
            type: 'GET',
            dataType: 'json',
            url: path + `index.php/reserva/getCollections?idReserva=${idReserva}`,
            success: function(data) {
                $("#tableCollections tbody").empty();
                $.each(data, function(index, item) {
                    var newRow = $("<tr>");

                    if (item.estatus == 'PTE') {
                        totalPte += Number(item.monto);
                        newRow.append($("<td>").html('<div>' +
                            '<button class="editar btn btn-sm btn-info" data-id="' + item.id + '">Editar</button> | ' +
                            '<button class="eliminar btn btn-sm btn-danger" data-id="' + item.id + '">Eliminar</button>' +
                            '</div>'
                        ));
                    }

                    if (item.estatus == 'RCB') {
                        totalRcb += Number(item.monto);
                        newRow.append($("<td>").html('<div>' +
                            '<button class="eliminar btn btn-sm btn-danger" data-id="' + item.id + '">Eliminar</button>' +
                            '</div>'
                        ));
                    }
                    newRow.find('.editar').click(function() {
                        handleEditClick(item);
                    });

                    newRow.find('.eliminar').click(function() {
                        handleDeleteClick(item.id);
                    });
                    newRow.append($("<td>").text(item.fecha));
                    newRow.append($("<td>").text(item.monto));
                    newRow.append($("<td>").text(item.formaPago));
                    newRow.append($("<td>").text(item.tkt));
                    newRow.append($("<td>").text(item.estatus));

                    $("#tableCollections tbody").append(newRow);
                });
                $('.total').text((totalPte + totalRcb).toFixed(2));
                $('.total-pte').text(totalPte.toFixed(2));
                $('.total-rcb').text(totalRcb.toFixed(2));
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
                text: "Está seguro de eliminar el pago?",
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
                        url: path + `index.php/reserva/deleteCollection?id=${id}`,
                        success: function(data) {
                            $('#collectionForm')[0].reset();
                            getCollections(idReserva);
                            swal("Pago eliminado!", {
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
        $('#idCollection').val(data.id);
        $('#fecha').val(data.fecha);
        $('#monto').val(data.monto);
        $('#formaPago').val(data.codFormaPago);
        $('input[name=tktForm][value="' + data.codTkt + '"]').prop('checked', true);
    }

    $('#enterCollections').on('shown.bs.modal', function(e) {
        var idReserva = <?= $_GET['idReserva'] ?>;
        getCollections(idReserva);
    })

    $('#modal-close').on('click', function(e) {
        location.reload(true);
    })
</script>