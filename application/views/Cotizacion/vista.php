<link href="<?php echo base_url(); ?>css/tabla/style.css" type="text/css" media="all" rel="stylesheet">

<div class="divTituloModulo">Administración de Líneas de Servicio</div>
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
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td>Fecha de Inicio</td>
                <td><?php echo ($reserva['fecha_inicio']); ?></td>
            </tr>
        </table>

    </div>
    <br/>
    <input type="button" id="btnReserva"  class="subMenu" value="Reservas">
    <input type="button" id="btnBase" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu seleccionadoSubMenu" value="Base">
    <input type="button" id="btnProveedor" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Proveedor">
    <input type="button" id="btnFacturacion" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Facturación">
    <input type="button" id="btnRoomingList" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="RommingList">
    <input type="button" id="btnObservacion" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Observaciones">
    <input type="button" id="btnCorreos" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Correos">
    <input type="button" id="btnSubCotizacion" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Cotizaciones">
    <input type="button" id="btnDetalle" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Detalle">




    <div class="divTituloModulo">Cotizaciones
        <div class="mostrarOcultarContenido">
            <img  style="cursor: pointer;" id="mostrarOcultarValores" estado="activo" src="<?php echo base_url(); ?>imagenes/flecha_arriba.png" border="0">
        </div>
        <div class="clear"></div>
    </div>
    <div class="divContenidoModulo" id="valores">   
    </div>


    <form action="lineareserva/<?php echo ($unico['id'] == '') ? "ingresar" : "actualizar"; ?>" method="post" id="formLineaReserva">
        <div class="divTituloModulo">Administración de Líneas de Proveedor
            <div class="mostrarOcultarContenido">
                <img  style="cursor: pointer;" id="mostrarOcultarLineas" estado="activo" src="<?php echo base_url(); ?>imagenes/flecha_arriba.png" border="0">
            </div>
            <div class="clear"></div>
        </div>
        <div class="divContenidoModulo" id="linea">
            <div class="item">
                <div class="left">
                    <h1>Proveedor</h1>
                    <select name="proveedor">
                        <option value="0">Seleccione un Proveedor</option>
                        <?php foreach ($proveedor as $ciud) { ?>
                            <option <?php if ($unico['proveedor'] == $ciud['id']) { ?> selected="selected"<?php } ?>value="<?php echo $ciud['id']; ?>"><?php echo $ciud['proveedor']; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="left">
                    <h1>Tipo de Servicio:</h1>
                    <select name="tipoServicio">
                        <option value="0">Seleccione un Tipo de Servicio</option>
                        <?php foreach ($tipoServicio as $ciud) { ?>
                            <option <?php if ($unico['tipoServicio'] == $ciud['id']) { ?> selected="selected"<?php } ?>value="<?php echo $ciud['id']; ?>"><?php echo $ciud['tipoServicio']; ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="left">
                    <h1>Servicio:</h1>
                    <input type="text" name="servicio" value="<?php echo $unico['servicio']; ?>">
                </div>

                <div class="left">
                    <h1>Seleccione un Estatus</h1>
                    <select name="estatusServicio">
                        <option value="0">Seleccione un Estatus</option>
                        <?php foreach ($estatus as $est) { ?>
                            <option value="<?php echo $est['id']; ?>" <?php if ($est['id'] == $unico['idEstatusServicio']) { ?>selected="selected"<?php } ?>><?php echo $est['codigo']; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="left">
                    <h1>Iden Proveedor:</h1>
                    <input type="text" name="idemProveedor" value="<?php echo $unico['idemProveedor']; ?>">
                </div>

                <div class="clear"></div>
            </div>



            <div class="item">
                <div class="left">
                    <h1>Ciudad In:</h1>
                    <select name="ciudadIn">
                        <option value="0">Seleccione una Ciudad</option>
                        <?php foreach ($ciudad as $ciud) { ?>
                            <option <?php if ($unico['ciudadIn'] == $ciud['id']) { ?> selected="selected"<?php } ?> value="<?php echo $ciud['id']; ?>"><?php echo $ciud['ciudad']; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="left">
                    <h1>Fecha IN:</h1>
                    <input type="text" name="fechaIn" class="inputFecha" value="<?php echo $unico['fechaIn']; ?>">
                </div>

                <div class="left">
                    <h1>Compañia</h1>
                    <select name="compania">
                        <option value="0">Seleccione un Transfer</option>
                        <?php foreach ($transfer as $trans) { ?>
                            <option value="<?php echo $trans['id']; ?>" <?php if ($unico['idTransfer'] == $trans['id']) { ?>selected="selected"<?php } ?>><?php echo $trans['codigo']; ?></option>
                        <?php } ?>
                    </select>
                </div>                
                <div class="left">
                    <h1>Vuelo</h1>
                    <input type="text" name="vuelo"  value="<?php echo $unico['vuelo']; ?>">
                </div>
                <div class="left">
                    <h1>Hora Salida</h1>
                    <input type="text" name="horaSalida"  value="<?php echo $unico['horaSalida']; ?>">
                </div>
                <div class="left">
                    <h1>Hora Llegada</h1>
                    <input type="text" name="horaLlegada"  value="<?php echo $unico['horaLlegada']; ?>">
                </div>
                <div class="clear"></div>
            </div>
            <div class="item">

                <div class="left">
                    <h1>Ciudad Out:</h1>
                    <select name="ciudadOut">
                        <option value="0">Seleccione una Ciudad</option>
                        <?php foreach ($ciudad as $ciud) { ?>
                            <option <?php if ($unico['ciudadOut'] == $ciud['id']) { ?> selected="selected"<?php } ?> value="<?php echo $ciud['id']; ?>"><?php echo $ciud['ciudad']; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="left">
                    <h1>Fecha OUT:</h1>
                    <input type="text" name="fechaOut" class="inputFecha" value="<?php echo $unico['fechaOut']; ?>">
                </div>
                <div class="left">
                    <h1>Visible</h1>
                    <input type="radio" name="visible" value="SI" <?php if ($unico['visible'] == 'SI') { ?>checked="checked"<?php } ?>>SI
                    <input type="radio" name="visible" value="NO" <?php if ($unico['visible'] == 'NO') { ?>checked="checked"<?php } ?>>NO
                </div>

                <div class="left">
                    <h1>Facturación</h1>
                    <input type="radio" name="facturacion" value="SI" <?php if ($unico['facturacion'] == 'SI') { ?>checked="checked"<?php } ?>>SI
                    <input type="radio" name="facturacion" value="NO" <?php if ($unico['facturacion'] == 'NO') { ?>checked="checked"<?php } ?>>NO
                </div>

                <div class="left">
                    <h1>Prestatario</h1>
                    <select name="prestatario">
                        <option value="0">Seleccione un Prestatario</option>
                        <?php foreach ($proveedor as $ciud) { ?>
                            <option <?php if ($unico['prestatario'] == $ciud['id']) { ?> selected="selected"<?php } ?>value="<?php echo $ciud['id']; ?>"><?php echo $ciud['proveedor']; ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="clear"></div>
            </div>
        </div>


        <div class="divTituloModulo">Valores de Línea (NETOS)
            <div class="mostrarOcultarContenido">
                <img  style="cursor: pointer;" id="mostrarOcultarValores" estado="activo" src="<?php echo base_url(); ?>imagenes/flecha_arriba.png" border="0">
            </div>
            <div class="clear"></div>
        </div>
        <div class="divContenidoModulo" id="valores">        
            <div class="item">
                <div class="left">
                    <h2>TWN:</h2>
                    <input class="inputValor habitacion" type="text" name="netoTwn" id="netoTwn" value="<?php echo $unico['netoTwn']; ?>">
                </div> 
                <div class="left">
                    <h2>Nro. TWN</h2>
                    <input  class="inputValor habitacion" id="numeroTwn" type="text" value="<?php echo $unico['numeroTwn']; ?>" name="numeroTwn">
                </div>
                <div class="left">
                    <h2>Total TWN:</h2>
                    <input type="text" class="inputValor habitacion" readonly="readonly" name="totalTwn" maxlength="5" id="totalTwn" value="<?php echo $unico['totalTwn']; ?>">
                </div>
                <div class="left">
                    <h2>SGL:</h2>
                    <input class="inputValor habitacion" type="text" name="netoSgl" id="netoSgl" value="<?php echo $unico['netoSgl']; ?>">
                </div>
                <div class="left">
                    <h2>Nro SGL:</h2>
                    <input class="inputValor habitacion" type="text" name="numeroSgl" id="numeroSgl" value="<?php echo $unico['numeroSgl']; ?>">
                </div>
                <div class="left">
                    <h2>Total SGL:</h2>
                    <input class="inputValor habitacion" type="text" readonly="readonly" name="totalSgl" id="totalSgl" value="<?php echo $unico['totalSgl']; ?>">
                </div>
                <div class="left">
                    <h2>TPL:</h2>
                    <input class="inputValor habitacion" type="text" name="netoTpl" id="netoTpl" value="<?php echo $unico['netoTpl']; ?>">
                </div>
                <div class="left">
                    <h2>Nro TPL:</h2>
                    <input class="inputValor habitacion" type="text" name="numeroTpl" id="numeroTpl" value="<?php echo $unico['numeroTpl']; ?>">
                </div>
                <div class="left">
                    <h2>Total TPL:</h2>
                    <input class="inputValor habitacion" type="text" readonly="readonly" name="totalTpl" id="totalTpl" value="<?php echo $unico['totalTpl']; ?>">
                </div>
                <div class="left">
                    <h2>CUAD:</h2>
                    <input type="text"  class="inputValor habitacion" name="netoCuad" id="netoCuad" value="<?php echo $unico['netoCuad']; ?>">
                </div>
                <div class="left">
                    <h2>Nro CUAD:</h2>
                    <input type="text"  class="inputValor habitacion" name="numeroCuad" id="numeroCuad" value="<?php echo $unico['numeroCuad']; ?>">
                </div>
                <div class="left">
                    <h2>Total CUAD:</h2>
                    <input type="text" class="inputValor habitacion" readonly="readonly" name="totalCuad" id="totalCuad" value="<?php echo $unico['totalCuad']; ?>">
                </div>
                <div class="left">
                    <h2>CHD:</h2>
                    <input type="text" class="inputValor habitacion" name="netoChd" id="netoChd" value="<?php echo $unico['netoChd']; ?>"> </div>
                <div class="left">
                    <h2>Nro CHD:</h2>
                    <input type="text" class="inputValor habitacion" name="numeroChd" id="numeroChd" value="<?php echo $unico['numeroChd']; ?>"> </div>
                <div class="left">
                    <h2>Total CHD:</h2>
                    <input type="text" class="inputValor habitacion" readonly="readonly" name="totalChd" id="totalChd" value="<?php echo $unico['totalChd']; ?>">
                </div>

                <div class="clear"></div>
            </div>
            <div class="item">
                <div class="left">
                    <h2>3ra Edad:</h2>
                    <input class="inputValor habitacion"type="text" name="neto3edad" id="neto3" value="<?php echo $unico['neto3']; ?>">
                </div>
                <div class="left">
                    <h2>Nro 3ra Edad:</h2>
                    <input type="text" class="inputValor habitacion" name="numero3edad" id="numero3" value="<?php echo $unico['numero3']; ?>"> 
                </div>
                <div class="left">
                    <h2>Total 3ra Edad:</h2>
                    <input type="text" class="inputValor habitacion" readonly="readonly" name="total3edad" id="total3" value="<?php echo $unico['total3']; ?>">
                </div>
                <div class="left">
                    <h2>SVC EXTRA</h2>
                    <input type="text" class="inputValor habitacion"  name="svcExtra" id="svcExtra" value="<?php echo $unico['svcExtra']; ?>">
                </div>
                <div class="clear"></div>
                <fieldset>
                    <legend>Nota de Crédito</legend>
                    <div class="item">
                        <div class="left">
                            <h2>NC-PRV</h2>
                            <input type="text" class="inputValor habitacion"  name="ncPRV" id="ncPRV" value="<?php echo $unico['ncprv']; ?>">
                        </div>
                        <div class="left">
                            <h2>NC-AG-0</h2>
                            <input type="text" class="inputValor habitacion"  name="ncAG0" id="ncAG0" value="<?php echo $unico['ncag0']; ?>">
                        </div>
                        <div class="left">
                            <h2>NC-AG-12</h2>
                            <input type="text" class="inputValor habitacion"  name="ncAG12" id="ncAG12" value="<?php echo $unico['ncag0']; ?>">
                        </div>
                        <div class="clear"></div>
                    </div>
                </fieldset>
            </div>
        </div>


        <div class="divTituloModulo">Cálculos
            <div class="mostrarOcultarContenido">
                <img  style="cursor: pointer;" id="mostrarOcultarCalculos" estado="activo" src="<?php echo base_url(); ?>imagenes/flecha_arriba.png" border="0">
            </div>
            <div class="clear"></div>
        </div>
        <div class="divContenidoModulo" id="calculos">
            <div class="item">
                <div class="left">
                    <h2>Total Proveedor</h2>
                    <input type="text" class="inputValor" name="totalProveedor" value="<?php echo $unico['totalProveedor']; ?>" id="totalProveedor">
                </div>
                <div class="left">
                    <h2>ISD</h2>
                    <input class="inputValor" type="text" name="isd" id="isd" value="<?php echo $unico['isd']; ?>">
                </div>
                <div class="left">
                    <h2>Valor ISD</h2>
                    <input class="inputValor"type="text" name="valorIsd" id="valorIsd" value="<?php echo $unico['valorIsd']; ?>">
                </div>
                <div class="left">
                    <h2>Margen</h2>
                    <input  class="inputValor"type="text" name="margen" id="margen" value="<?php echo $unico['margen']; ?>">
                </div>
                <div class="left">
                    <h2>Valor Margen</h2>
                    <input type="text" class="inputValor" name="valorMargen" id="valorMargen" value="<?php echo $unico['valorMargen']; ?>">
                </div>
                <div class="left">
                    <h2>IVA</h2>
                    <input class="inputValor" type="text" name="iva" value="<?php echo $unico['iva']; ?>" id="iva">
                </div>
                <div class="left">
                    <h2>Valor IVA</h2>
                    <input class="inputValor" type="text" name="valorIva" value="<?php echo $unico['valorIva']; ?>" id="valorIva" >
                </div>
                <div class="left">
                    <h2>Valores No Comisionables</h2>
                    <input class="inputValor" type="text" name="valorNoComisionable" id="valorNoComisionable" value="<?php echo $unico['valoresNoComisionables']; ?>">
                </div>
                <div class="left">
                    <h2>Valores Comisionables</h2>
                    <input class="inputValor" type="text" name="valorComisionable" value="<?php echo $unico['valoresComisionables']; ?>" id="valorComisionable">
                </div>
                <div class="clear"></div>
            </div>

            <div class="item">
                <div class="left">
                    <h2>Precio EF/CH</h2>
                    <input type="text" class="inputValor" name="precioEFCH" id="precioEFCH" value="<?php echo $unico['precioEFCH']; ?>">
                </div>
                <div class="left">
                    <h2>CT</h2>
                    <input class="inputValor" type="text" name="CT" id="ct" value="<?php echo $unico['ct']; ?>">
                </div>
                <div class="left">
                    <h2>Valor CT</h2>
                    <input class="inputValor" type="text" name="valorCT" id="valorCT" value="<?php echo $unico['valorCt']; ?>">
                </div>
                <div class="left">
                    <h2>IVA Total</h2>
                    <input class="inputValor" type="text" name="ivaTotal" id="ivaTotal" value="<?php echo $unico['ivaTotal']; ?>">
                </div>
                <div class="left">
                    <h2>Precio total</h2>
                    <input class="inputValor" type="text" name="precioTotal" id="precioTotal" value="<?php echo $unico['precioTotal']; ?>">
                </div>
                <div class="left">
                    <h2>Comisión Agencia</h2>
                    <input class="inputValor" type="text" name="comisionAgencia" id="comisionAgencia" value="<?php echo $unico['comisionAgencia']; ?>">
                </div>
                <div class="left">          
                    <h2>Neto Agencia</h2>
                    <input class="inputValor" type="text" name="netoAgencia" id="netoAgencia" value="<?php echo $unico['netoAgencia']; ?>">
                </div>
                <div class="left">
                    <h2>Iva Agencia</h2>
                    <input class="inputValor" type="text" name="ivaAgencia" id="ivaAgencia" value="<?php echo $unico['ivaAgencia']; ?>">
                </div>
                <div class="left">
                    <h2>Porcentaje</h2>
                    <input class="inputValor" type="text" name="porcentaje" id="porcentaje" value="<?php echo $unico['porcentaje']; ?>">
                </div>
                <div class="left">
                    <h2>Gift Card</h2>
                    <input class="inputValor" type="text" name="giftcard" id="giftCard" value="<?php echo $unico['giftCard']; ?>">
                </div>
                <div class="clear"></div>
            </div>
        </div>




        <input type="hidden" name="idReserva" value="<?php echo $_GET['idReserva']; ?>">
        <input type="hidden" name="idLinea" value="<?php echo $_GET['idLinea']; ?>">
        <input type="hidden" name="cotizacion" id="cotizacion" value="0">

        <div class="divBotones">
            <input type="button" id="btnLineaReserva" value="<?php echo ($unico['id'] == '') ? 'Ingresar' : 'Actualizar'; ?>">




        </div>
    </form>
</div>



<div class="divTituloModulo">Líneas de Reserva</div>
<div class="divContenidoModulo" style="max-width: 1200px;">
    <form action="lineareserva/cotizar" method="POST">
        <input type="hidden" name="idReserva" value="<?php echo $_GET['idReserva']; ?>">
        <input type="submit"  value="Convertir en Cotización">
        <table border="0" width="100%"  id="tablaLineaReserva">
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
                    <th>Prestatario</th>
                    <th>Neto TWN</th>
                    <th>TWN</th>
                    <th>Total TWN</th>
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
                    <th>Valor Margen</th>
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
                    <th>Porcentaje</th>

                </tr>
            </thead>
            <tbody>
                <?php foreach ($linea as $lin) {
                    ?>

                    <tr>
                        <td>
                            <input type="hidden" name="linea[]" value="<?php echo $lin['id']; ?>">
                            <a href="<?php echo '?idReserva=' . $_GET['idReserva'] . '&idLinea=' . $lin['id']; ?>" title="Editar"><img src="<?php echo base_url(); ?>imagenes/editar.png" border="0"></a></td>
                        <td><a href="#" class="eliminarLinea" idReserva="<?php echo $_GET['idReserva']; ?>" id="<?php echo $lin['id']; ?>" title="Eliminar"><img src="<?php echo base_url(); ?>imagenes/eliminar.png" border="0"></a></td>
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
                        <td><?php echo $lin['prestatario']; ?></td>
                        <td><?php echo $lin['netoTwn']; ?></td>
                        <td><?php echo $lin['numeroTwn']; ?></td>
                        <td><?php echo $lin['totalTwn']; ?></td>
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
                        <td><?php echo $lin['valorMargen']; ?></td>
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
                    <th><?php echo $totalLinea['netoTwn']; ?></th>
                    <th></th>
                    <th><?php echo $totalLinea['totalTwn']; ?></th>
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
                    <th><?php echo $totalLinea['margen']; ?></th>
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
                    <th><?php echo $totalLinea['porcentaje']; ?></th>

                </tr>
            </tfoot>

        </table>
    </form>


    <br/>


    <div class="divTituloModulo">Totales Por PAX
        <div class="mostrarOcultarContenido">
            <img  style="cursor: pointer;" id="mostrarOcultarTotales" estado="activo" src="<?php echo base_url(); ?>imagenes/flecha_arriba.png" border="0">
        </div>
        <div class="clear"></div>
    </div>
    <div class="divContenidoModulo" id="totales">
        <table border="0" width="100%" class="tablesorter" id="tablaTotales">
            <thead>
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

    <div class="divTituloModulo">Totales Por Habitación</div>
    <div class="divContenidoModulo">
        <table border="0" width="100%" class="tablesorter">
            <thead>
                <tr>
                    <th>TWN</th>
                    <th>SGL</th>
                    <th>TPL</th>
                    <th>CUAD</th>
                    <th>CHD</th>
                    <th>3ra Edad</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?php echo $totalHabitacion['twn']; ?></td>
                    <td><?php echo $totalHabitacion['sgl']; ?></td>
                    <td><?php echo $totalHabitacion['tpl']; ?></td>
                    <td><?php echo $totalHabitacion['cuad']; ?></td>
                    <td><?php echo $totalHabitacion['chd']; ?></td>
                    <td><?php echo $totalHabitacion['edad3']; ?></td>
                </tr>

            </tbody>

        </table>

    </div>

    <div class="divTituloModulo">Beneficio de la Reserva</div>
    <div class="divContenidoModulo">
        <div class="item">
            <h1>Beneficio de la Reserva es de <?php echo $beneficio['total']; ?></h1>
            <table width="30%" class="tablesorter">
                <thead>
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

<div class="oculto" id="divTransfer">
    <div class="item">
        <h1 id="infoTransfer"></h1>
    </div>
</div>