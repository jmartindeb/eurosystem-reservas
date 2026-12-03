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
                <td>5</td>
            </tr>
            <tr>
                <td>Contacto Agencia</td>
                <td><?php echo strtoupper($reserva['contactoAgencia']); ?></td>
                <td>Email Contacto</td>
                <td><?php echo strtoupper($reserva['emailContacto']); ?></td>
                <td></td>
                <td></td>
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
    <div class="divTituloModulo">Pago</div>
    <div class="divContenidoModulo">
        <form method="post" action="pagoproveedor/ingresar">
            <div class="item">
                <div class="left">

                    <h1>Proveedor</h1>
                    <select name="proveedor">
                        <option value="0">Escoja un proveedor</option>
                        <?php foreach ($proveedor as $pro) { ?>
                            <option  value="<?php echo $pro['id']; ?>"><?php echo $pro['proveedor']; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="left">
                    <h1>Fecha de Abono</h1>
                    <input type="text" name="fecha" class="inputFecha"> 
                </div>
                <div class="left">
                    <h1>Monto</h1>
                    <input type="text" name="monto">  
                </div>
                <div class="left">
                    <h1>Estatus</h1>
                    <select name="estatus" size="2">
                        <option value="PTE">Pendiente</option>
                        <option value="CF">Confirmado</option>
                    </select>
                </div>
                <div class="clear"></div>
            </div>
            <input type="hidden" name="idReserva" value="<?php echo $_GET['idReserva']; ?>">
            <div class="divBotones">
                <input type="submit" value="Ingresar">
            </div>
        </form>

    </div>
    <div class="divTituloModulo">Lista de Pagos</div>
    <div class="divContenidoModulo">
        <table width="100%" border="0" class="tablesorter">
            <thead>
                <tr>
                    <th width="20px"></th>
                    <th width="20px"></th>
                    <th>Proveedor</th>
                    <th>Fecha Abono</th>
                    <th>Monto</th>
                </tr>                        
            </thead>
            <tbody>
                <?php foreach ($pago as $pag) { ?>
                    <tr>
                        <td><a href="./pagoproveedor?idReserva=<?php echo $_GET['idReserva']; ?>&idPago=<?php echo $pag['id']; ?>"><img src="<?php echo base_url(); ?>imagenes/editar.png" border="0" title="Editar"></a></td>
                        <td><a href="./pagoproveedor/eliminar?id=<?php echo $pag['id']; ?>&idReserva=<?php echo $_GET['idReserva']; ?>"><img src="<?php echo base_url(); ?>imagenes/eliminar.png" border="0" title="Eliminar"></a></td>
                        <td><?php echo $pag['proveedor']; ?></td>
                        <td><?php echo $pag['fecha']; ?></td>
                        <td><?php echo $pag['monto']; ?></td>

                    </tr>
                <?php } ?>
            </tbody>
        </table>

        </tbody>
        </table>
    </div>   