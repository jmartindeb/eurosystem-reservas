<?php
header('Content-type: application/vnd.ms-excel;charset=utf-8');

header("Content-Disposition: attachment; filename=facturas.xls");

header("Pragma: no-cache");

header("Expires: 0");
?>

<table border="1" width="100%" class="dataTables">
    <thead>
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
            <th><?php echo number_format($tarifa0, 2, ',', '.'); ?></th>
            <th><?php echo number_format($tarifa12, 2, ',', '.'); ?></th>
            <th><?php echo number_format($iva, 2, ',', '.'); ?></th>
            <th><?php echo number_format($total, 2, ',', '.'); ?></th>
            <th><?php echo number_format($pendiente, 2, ',', '.'); ?></th>
            <th></th>
        </tr>
        <tr>
            <th>#Reserva</th> 
            <th>Pasajero</th>
            <th>Fecha Inicio</th>  
            <th>Operador</th>
            <th>Agencia</th>       
            <th>Contacto</th>
            <th>Fecha Factura</th>
            <th>Tipo</th>
            <th>Numero Factura</th>
            <th>Tarifa 0</th>
            <th>Tarifa 12</th>
            <th>IVA</th>
            <th>Importe</th>
            <th>Valor Pendiente</th>
            <th>Estatus</th>

        </tr>
    </thead>
    <tbody>
        <?php foreach ($facturas as $fac) { ?>
            <tr>
                <td><a href="<?php echo base_url() . index_page(); ?>reserva/facturacioncliente?idReserva=<?php echo $fac['idReserva']; ?>&pago=0"><?php echo $fac['reserva']; ?></a></td>
                <td><?php echo $fac['pasajero']; ?></td>
                <td><?php echo $fac['fechaInicio']; ?></td>
                <td><?php echo strtoupper($fac['operador']); ?></td>
                <td><?php echo strtoupper($fac['agencia']); ?></td>
                <td><?php echo strtoupper($fac['contacto']); ?></td>
                <td><?php echo $fac['fechaFactura']; ?></td>
                <td><?php echo $fac['tipo']; ?></td>
                <td><?php echo $fac['numeroFactura']; ?></td>
                <td><?php echo number_format($fac['tarifa0'], 2, ',', '.'); ?></td>
                <td><?php echo number_format($fac['tarifa12'], 2, ',', '.'); ?></td>
                <td><?php echo number_format($fac['iva'], 2, ',', ','); ?></td>
                <td><?php echo number_format($fac['importe'], 2, ',', '.'); ?></td>
                <td><?php echo number_format($fac['montoPendiente'], 2, ',', '.'); ?></td>
                <td><?php echo $fac['estatus']; ?></td>
            </tr>
        <?php } ?>

    </tbody>
</table>
