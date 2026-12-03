<link href="<?php echo base_url(); ?>css/tabla/style.css" type="text/css" media="all" rel="stylesheet">

<div class="divTituloModulo">Administración de Líneas de Servicio</div>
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
    <input type="button" id="btnBase" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Base">
    <input type="button" id="btnProveedor" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu seleccionadoSubMenu" value="Proveedor">
    <input type="button" id="btnFacturacion" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Facturación">
    <input type="button" id="btnRoomingList" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="RommingList">
    <input type="button" id="btnObservacion" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Observaciones">
    <input type="button" id="btnCorreos" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Correos">
    <input type="button" id="btnSubCotizacion" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Cotizaciones">
    <input type="button" id="btnDetalle" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Detalles">






    <div class="divTituloModulo">Pagos</div>
    <div class="divContenidoModulo">
        <div class="left">
            <form action="<?php echo ($unico['id'] == '') ? "ingresarPagoProveedor" : "actualizarPagoProveedor"; ?>" method="post">
                <div class="item">
                    <div class="left">

                        <h1>Proveedor</h1>
                        <select name="proveedor">
                            <option value="0">Escoja un proveedor</option>
                            <?php foreach ($proveedor as $pro) { ?>
                                <option  value="<?php echo $pro['id']; ?>" <?php if ($pro['id'] == $unico['idProveedor']) { ?>selected="selected"<?php } ?>><?php echo $pro['proveedor']; ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="clear"></div>

                </div>
                <div class="item">
                    <div class="left">
                        <h1>Fecha de Abono</h1>
                        <input type="text" name="fecha" class="inputFecha" value="<?php echo $unico['fecha']; ?>"> 
                    </div>

                    <div class="left">
                        <h1>Monto</h1>
                        <input type="text" name="monto" class="inputValor" value="<?php echo $unico['monto']; ?>">  
                    </div>
                    <div class="left">
                        <h1>Estatus</h1>
                        <select name="estatus" size="2">
                            <option value="PTE" <?php if ($unico['estatus'] == 'PTE') { ?>selected="selected" <?php } ?>>Pendiente</option>
                            <option value="RCB" <?php if ($unico['estatus'] == 'RCB') { ?>selected="selected" <?php } ?>>Recibido</option>
                        </select>
                    </div>
                    <div class="left">
                        <h1>Tipo Cambio</h1>
                        <input type="text" name="tipoCambio" class="inputValor" value="<?php echo $unico['tipoCambio']; ?>">
                    </div>
                    <div class="left">
                        <h1>Moneda</h1>
                        <select name="moneda" size="2">
                            <option value="Dolar" selected="selected">Dolar</option>
                            <option value="Euro" <?php if ($unico['moneda'] == 'Euro') { ?>selected="selected" <?php } ?>>Euro</option>

                        </select>
                    </div>



                    <div class="clear"></div>
                </div>
                <div class="item">
                    <div class="left">
                        <h1>Iden Proveedor</h1>
                        <input type="text" name="idenProveedor"  value="<?php echo $unico['idenProveedor']; ?>">
                   
                    </div>
                    <div class="clear"></div>
                </div>
                
                <div class="item">
                    <div class="left">
                        <h1>Modo Pago</h1>
                        <select name="formaPago">
                            (TARJETA VISA INTERNACIONAL, TARJETA VISA PACIFICARD, TARJETA DINERS, TRANSFERENCIA, EFECTIVO, CRUCE


                            <option value="TARJETA VISA INTERNACIONAL" selected="selected">TARJETA VISA INTERNACIONAL</option>
                            <option value="TARJETA VISA PACIFICARD" <?php if ($unico['formaPago'] == 'TARJETA VISA PACIFICARD') { ?>selected="selected" <?php } ?>>TARJETA VISA PACIFICARD</option>
                            <option value="TARJETA DINERS" <?php if ($unico['formaPago'] == 'TARJETA DINERS') { ?>selected="selected" <?php } ?>>TARJETA DINERS</option>
                            <option value="TRANSFERENCIA" <?php if ($unico['formaPago'] == 'TRANSFERENCIA') { ?>selected="selected" <?php } ?>>TRANSFERENCIA</option>
                            <option value="EFECTIVO" <?php if ($unico['formaPago'] == 'EFECTIVO') { ?>selected="selected" <?php } ?>>EFECTIVO</option>
                            <option value="CRUCE" <?php if ($unico['formaPago'] == 'CRUCE') { ?>selected="selected" <?php } ?>>CRUCE</option>

                            <option value="CHEQUE INTERNACIONAL" <?php if ($unico['formaPago'] == 'CHEQUE INTERNACIONAL') { ?>selected="selected" <?php } ?>>CHEQUE INTERNACIONAL</option>
                            <option value="CHEQUE PICHINCHA" <?php if ($unico['formaPago'] == 'CHEQUE PICHINCHA') { ?>selected="selected" <?php } ?>>CHEQUE PICHINCHA</option>
                            <option value="CHEQUE PACIFICO" <?php if ($unico['formaPago'] == 'CHEQUE PACIFICO') { ?>selected="selected" <?php } ?>>CHEQUE PACIFICO</option>
                            <option value="TARJETA DIRECTO" <?php if ($unico['formaPago'] == 'TARJETA DIRECTO') { ?>selected="selected" <?php } ?>>TARJETA DIRECTO</option>



<!-- <option value="Euro" <?php if ($unico['moneda'] == 'Euro') { ?>selected="selected" <?php } ?>>Euro</option> -->

                        </select>
                    </div>



                    <div class="left">
                        <h1>Observación</h1>
                        <textarea name="observacion"><?php echo $unico['observacion']; ?></textarea>
                    </div>
                    <div class="clear"></div>

                </div>
                <input type="hidden" name="idReserva" value="<?php echo $_GET['idReserva']; ?>" id="idReserva">
                <input type="hidden" name="idPago" value="<?php echo $unico['id']; ?>">

                <div class="divBotones">
                    <?php if ($reserva['primera_carga'] == 1) { ?>
                        <input type="submit" value="<?php echo ($unico['id'] == '') ? 'Ingresar' : 'Actualizar'; ?>">
                    <?php } ?>

                </div>
            </form>
        </div>
        <div class="left">
            <table width="100%" border="0" class="tablesorter">
                <thead>
                    <tr>
                        <th width="20px"></th>
                        <th width="20px"></th>
                        <th>Proveedor</th>
                        <th>IdenProveedor</th>
                        <th>Fecha Abono</th>
                        <th>Monto</th>
                        <th>Estatus</th>
                        <th>Tipo Cambio</th>
                        <th>Moneda</th>
                        <th>Forma de pago</th>

                    </tr>                        
                </thead>
                <tbody>
                    <?php
                    $totalRcb = 0;
                    $totalPte = 0;
                    foreach ($pago as $pag) {
                        if ($pag['estatus'] == 'RCB') {
                            $totalRcb+=$pag['monto'];
                        } else {
                            $totalPte+=$pag['monto'];
                        }
                        ?>
                        <tr>
                            <td><a href="./pagoproveedor?idReserva=<?php echo $_GET['idReserva']; ?>&idPago=<?php echo $pag['id']; ?>"><img src="<?php echo base_url(); ?>imagenes/editar.png" border="0" title="Editar"></a></td>
                            <td><img class="eliminarPagoProveedor" style="cursor:pointer;" id="<?php echo $pag['id']; ?>" reserva="<?php echo $pag['idReserva']; ?>" src="<?php echo base_url(); ?>imagenes/eliminar.png" border="0" title="Eliminar"></td>
                            <td><?php echo $pag['proveedor']; ?></td>
                            <td><?php echo $pag['idenProveedor']; ?></td>
                            <td><?php echo $pag['fecha']; ?></td>
                            <td><?php echo $pag['monto']; ?></td>
                            <td><?php echo $pag['estatus']; ?></td>
                            <td><?php echo $pag['tipoCambio']; ?></td>
                            <td><?php echo $pag['moneda']; ?></td>
                            <td><?php echo $pag['formaPago']; ?></td>


                        </tr>
                    <?php } ?>
                </tbody>
            </table>
            <div>Total: <?php echo $totalRcb + $totalPte; ?></div>
            <div>Total RCB: <?php echo $totalRcb; ?></div>
            <div>Total PTE: <?php echo $totalPte; ?></div>

        </div>
        <div class="clear"></div>
    </div>
    <div class="divTituloModulo">Facturas</div>
    <div class="divContenidoModulo">
        <div class="item">
            <div class="item">
                <div class="left">
                    <h1>Proveedor</h1>
                    <select id="proveedor">
                        <option value="0">Escoja un proveedor</option>
                        <?php foreach ($proveedor as $pro) { ?>
                            <option nombre="<?php echo $pro['proveedor']; ?>"  value="<?php echo $pro['id']; ?>" <?php if ($pro['id'] == $unico['idProveedor']) { ?>selected="selected"<?php } ?>><?php echo $pro['proveedor']; ?></option>
                        <?php } ?>
                        <option nombre="<?php echo $reserva['agencia']; ?>" value="<?php echo $reserva['idAgencia']; ?>" <?php if ($pro['id'] == $unico['idProveedor']) { ?>selected="selected"<?php } ?>><?php echo strtoupper($reserva['agencia']); ?></option>
                    </select>
                </div>
                <div class="left">
                    <h1>Fecha de Abono</h1>
                    <input type="text" id="fecha" class="inputFecha" value="<?php echo $unico['fecha']; ?>"> 
                </div>
                <div class="left">
                    <h1>Tipo</h1>
                    <select  id="tipo">
                        <option value="Factura">Factura</option>
                        <option value="Nota de Crédito">Nota de Crédito</option>
                        <option value="Nota de Débito">Nota de Débito</option>
                    </select>
                </div>
                <div class="left">
                    <h1>Nro Factura</h1>
                    <input type="text" id="nFactura" class="labelMediano"/>
                </div>
                <div class="left">
                    <h1>Tarifa 0</h1>
                    <input type="text" id="tarifa0" class="inputValor"/>
                </div>
                <div class="left">
                    <h1>Tarifa 12</h1>
                    <input type="text" id="tarifa12" class="inputValor"/>
                </div>
                <div class="left">
                    <h1>IVA</h1>
                    <input type="text" id="iva" class="inputValor"/>
                </div>
                <div class="left">
                    <h1>Importe</h1>
                    <input type="text" id="importe" class="inputValor"/>
                </div>
                <div class="left">
                    <h1>Estatus</h1>
                    <input type="radio" name="estatus" id="Abierta" value="Abierta" checked="checked">Abierta
                    <input type="radio" name="estatus" id="Cerrada" value="Cerrada">Cerrada

                </div>

                <div class="clear"></div>
            </div>
            <div class="divBotones">
                <input type="button" id="btnFacturaProveedor" idFactura="0" estado="ingresar" value="Ingresar">
            </div>
        </div>
        <div class="item">
            <table border="0" width="100%" class="tablesorter">
                <thead>
                    <tr>
                        <th width="20px"></th>
                        <th width="20px"></th>
                        <th>Proveedor</th>
                        <th>Fecha</th>
                        <th>Tipo</th>
                        <th>Nro Factura</th>
                        <th>Tarifa0</th>
                        <th>Tarifa12</th>
                        <th>IVA</th>
                        <th>Importe</th>
                        <th>Estatus</th>
                    </tr>
                </thead>
                <tbody id="cuerpoTablaFacturaProveedor">
                    <?php foreach ($factura as $fac) { ?>
                        <tr>
                            <td align="center"><img class="editarIcono" id="<?php echo $fac['id']; ?>" src="<?php echo base_url(); ?>imagenes/editar.png"></td>
                            <td align="center"><img class="eliminarIcono" id="<?php echo $fac['id']; ?>" src="<?php echo base_url(); ?>imagenes/eliminar.png"></td>
                            <td id="proveedor<?php echo $fac['id']; ?>" idProveedor="<?php echo $fac['idProveedor']; ?>"><?php echo $fac['proveedor']; ?></td>
                            <td id="fecha<?php echo $fac['id']; ?>"><?php echo $fac['fecha']; ?></td>
                            <td id="tipo<?php echo $fac['id']; ?>"><?php echo $fac['tipo']; ?></td>
                            <td id="nFactura<?php echo $fac['id']; ?>"><?php echo $fac['nFactura']; ?></td>
                            <td id="tarifa0<?php echo $fac['id']; ?>"><?php echo $fac['tarifa0']; ?></td>
                            <td id="tarifa12<?php echo $fac['id']; ?>"><?php echo $fac['tarifa12']; ?></td>
                            <td id="iva<?php echo $fac['id']; ?>"><?php echo $fac['iva']; ?></td>
                            <td id="importe<?php echo $fac['id']; ?>"><?php echo $fac['importe']; ?></td>
                            <td id="estatus<?php echo $fac['id']; ?>"><?php echo $fac['estatus']; ?></td>
                        </tr>
                    <?php } ?>

                </tbody>
            </table>
        </div>

    </div>

    <div class="divTituloModulo">Totales por Proveedor</div>
    <div class="divContenidoModulo">
        <?php
        $keys = array_keys($lineaProveedor);
        for ($i = 0; $i < count($keys); $i++) {
            $linea = $lineaProveedor[$keys[$i]]['linea'];
            $totalLinea = $lineaProveedor[$keys[$i]]['total'];
            ?>
            <div class="item">
                <h1><?php echo $keys[$i]; ?></h1>
                <div class="table-responsive">
                    <table border="0" width="100%" id="tablaTotalProveedor" class="tabla">
                        <thead>
                            <tr>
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
                                <th>Neto CHD</th>
                                <th>CHD</th>
                                <th>Total CHD</th>
                                <th>Neto 3 edad</th>
                                <th>3 edad</th>
                                <th>Total 3 edad</th>
                                <th>Total Proveedor</th>
                                <th>Valor ISD</th>
                                <!--<th>Valor Margen</th>
                                <th>Valor Iva</th>
                                <th>Valor No Comisionable</th>
                                <th>Valor Comisionable</th>
                                <th>Precio EF/CH</th>
                                <th>Valor CT</th>
                                <th>IVA total</th>
                                <th>Precio Total</th>
                                <th>Comisión Agencia</th>
                                <th>Iva Agencia</th>
                                <th>Neto Agencia</th>
                                <th>Gift Card</th>
                                <th>Porcentaje</th>-->

                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($linea as $lin) {
                                ?>
                                <tr>
                                    <?php if ($lin['idTransfer'] == 0) { ?>
                                        <td></td>
                                    <?php } else { ?>
                                        <td><img class="transfer" numeroVuelo="<?php echo $lin['vuelo']; ?>" horaLLegada="<?php echo $lin['horaLlegada']; ?>" horaSalida="<?php echo $lin['horaSalida']; ?>" codigo="<?php echo $lin['codigoTransfer']; ?>" nombre="<?php echo $lin['nombreTransfer']; ?>" id="transfer<?php echo $lin['id']; ?>" style="cursor:pointer;" title="Transfer" src="<?php echo base_url(); ?>imagenes/avion.png"/></td>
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
                                    <td><?php echo $lin['netoChd']; ?></td>
                                    <td><?php echo $lin['numeroChd']; ?></td>
                                    <td><?php echo $lin['totalChd']; ?></td>
                                    <td><?php echo $lin['neto3']; ?></td>
                                    <td><?php echo $lin['numero3']; ?></td>
                                    <td><?php echo $lin['total3']; ?></td>
                                    <td><?php echo $lin['totalProveedor']; ?></td>
                                    <td><?php echo $lin['valorIsd']; ?></td>
                                   <!-- <td><?php echo $lin['valorMargen']; ?></td>
                                    <td><?php echo $lin['valorIva']; ?></td>
                                    <td><?php echo $lin['valorNoComisionable']; ?></td>
                                    <td><?php echo $lin['valorComisionable']; ?></td>
                                    <td><?php echo $lin['precioEFCH']; ?></td>
                                    <td><?php echo $lin['valorCt']; ?></td>
                                    <td><?php echo $lin['ivaTotal']; ?></td>
                                    <td><?php echo $lin['precioTotal']; ?></td>
                                    <td><?php echo $lin['comisionAgencia']; ?></td>
                                    <td><?php echo $lin['ivaAgencia']; ?></td>
                                    <td><?php echo $lin['netoAgencia']; ?></td>
                                    <td><?php echo $lin['giftCard']; ?></td>
                                    <td><?php echo $lin['porcentaje']; ?></td> -->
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
                                <th><?php echo $totalLinea['netoChd']; ?></th>
                                <th></th>
                                <th><?php echo $totalLinea['totalChd']; ?></th>
                                <th><?php echo $totalLinea['neto3']; ?></th>
                                <th></th>
                                <th><?php echo $totalLinea['total3']; ?></th>
                                <th><?php echo $totalLinea['proveedor']; ?></th>
                                <th><?php echo $totalLinea['isd']; ?></th>
                               <!-- <th><?php echo $totalLinea['margen']; ?></th>
                                <th><?php echo $totalLinea['iva']; ?></th>
                                <th><?php echo $totalLinea['noComi']; ?></th>
                                <th><?php echo $totalLinea['comi']; ?></th>
                                <th><?php echo $totalLinea['efec']; ?></th>
                                <th><?php echo $totalLinea['ct']; ?></th>
                                <th><?php echo $totalLinea['ivaTotal']; ?></th>
                                <th><?php echo $totalLinea['precioTotal']; ?></th>
                                <th><?php echo $totalLinea['comisionAgencia']; ?></th>
                                <th><?php echo $totalLinea['ivaAgencia']; ?></th>
                                <th><?php echo $totalLinea['netoAgencia']; ?></th>
                                <th><?php echo $totalLinea['giftcard']; ?></th>
                                <th><?php echo $totalLinea['porcentaje']; ?></th> -->

                            </tr>
                        </tfoot>

                    </table>
                </div>
                <br/>
            </div>
            <?php
        }
        ?>
    </div>
    <div class="oculto" id="divTransfer">
        <div class="item">
            <h1 id="infoTransfer"></h1>
        </div>
    </div>


   <div class="oculto" id="modalEstatus">
    
            <div class="modal-body">
                <form action="../reserva/updateStatus" method="post" id="actEstado">
                    <div class="form-group">
                        <input type="hidden" name="id" value="<?php echo $reserva['id']; ?>" />
                        <input type="hidden" name="idO" value="<?php echo $reserva['idOperador']; ?>" />
                        <input type="hidden" name="formtR" value="<?php echo $reserva['formatoReserva']; ?>" />
                        <input type="hidden" name="redirect" value="proveedor" />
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