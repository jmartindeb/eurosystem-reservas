<link href="<?php echo base_url(); ?>css/tabla/style.css" type="text/css" media="all" rel="stylesheet">
<div class="divTituloModulo">Notificaciones</div>
<div class="divContenidoModulo">
    <h3>Reservas con Time Limit de Agencia</h3>
    <table border="0" width="100%" class="dataTables">
        <thead>

            <tr>
                <th>#Reserva</th>  
                <th>Monto</th>  
                <th>Operador</th>
                <th>Agencia</th>                
                <th>Fecha Time Limit</th>
                <th>Fecha de Inicio</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tlAgencia as $agencia) { ?>
                <tr>
                    <td><a href="reserva/facturacioncliente?idReserva=<?php echo $agencia['reserva']; ?>&pago=0"><?php echo $agencia['numero']; ?></a></td>
                    <td><?php echo $agencia['monto']; ?></td>
                    <td><?php echo $agencia['operador']; ?></td>
                    <td><?php echo $agencia['agencia']; ?></td>                
                    <td><?php echo $agencia['fecha']; ?></td>
                    <td><?php echo $agencia['fechaIn']; ?></td>
                </tr>
            <?php } ?>

        </tbody>
    </table>
    <br/>
    <h3>Reservas con Time Limit de Proveedor</h3>
    <table border="0" width="100%" class="dataTables">
        <thead>

            <tr>
                <th>#Reserva</th>
                <th>Monto</th>
                <th>Operador</th>
                <th>Proveedor</th>                
                <th>Fecha Time Limit</th>
                <th>Fecha Inicio</th>

            </tr>
        </thead>
        <tbody>
            <?php foreach ($tlProveedor as $agencia) { ?>
                <tr>
                    <td><a href="proveedor/pagoProveedor?idReserva=<?php echo $agencia['reserva']; ?>&idPago=0"><?php echo $agencia['numero']; ?></a></td>
                    <td><?php echo $agencia['monto']; ?></td>
                    <td><?php echo $agencia['operador']; ?></td>
                    <td><?php echo $agencia['proveedor']; ?></td>                
                    <td><?php echo $agencia['fecha']; ?></td>
                    <td><?php echo $agencia['fechaInicio']; ?></td>
                </tr>
            <?php } ?>

        </tbody>
    </table>
    <br/>
    <h3>Reservas con Observaciones Pendientes</h3>
    <table border="0" width="100%" class="dataTables">
        <thead>
           
            <tr>
                <th>#Reserva</th>
                <th>Tipo</th>
                <th>Operador</th>
                <th>Fecha Time Limit</th>
                <th>Observacion</th>
            </tr>            
        </thead>
        <tbody>
            <?php foreach ($observacion as $ob) { ?>
                <tr>
                    <td><a href="observacion?idReserva=<?php echo $ob['idReserva']; ?>&idObservacion=0"><?php echo $ob['numeroReserva']; ?></a></td>

                    <?php
                    $tipo = $ob['tipo'];
                    if ($ob['tipo'] != 'Interna' && $ob['tipo'] != 'Reserva') {
                        $tipo = 'Proveedor';
                    }
                    ?>
                    <td><?php echo $tipo; ?></td>
                    <td><?php echo strtoupper($ob['operador']); ?></td>
                    <td><?php echo $ob['fecha']; ?></td>
                    <td><?php echo $ob['observacion']; ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
    <br/>

    <?php echo $otrosUsuarios; ?>

</div>


<script>
    $(document).ready(function () {
        $('.dataTables').dataTable();
    });
</script>