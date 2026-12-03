<?php
header('Content-type: application/vnd.ms-excel;charset=utf-8');

header("Content-Disposition: attachment; filename=pagosProveedor.xls");

header("Pragma: no-cache");

header("Expires: 0");
?>

<table border="1" width="100%" class="dataTables">
    <thead>
        <tr>
            <td></td>
            <td></td>
            <td><?php echo number_format($total, 2, ',', '.'); ?></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <th>#Reserva</th>  
            <th>Pasajero</th>
            <th>Monto</th>  
            <th>Operador</th>
            <th>Proveedor</th>                
            <th>Fecha Pago</th>
            <th>Forma Pago</th>
            <th>Moneda</th>
            <th>Cambio</th>
            <th>Estatus</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($pagos as $pag) { ?>
            <tr>
                <td><a href="<?php echo base_url() . index_page(); ?>reserva/facturacioncliente?idReserva=<?php echo $pag['idReserva']; ?>&pago=0"><?php echo $pag['reserva']; ?></a></td>
                <td><?php echo $pag['pasajero']; ?></td>
                <td><?php echo number_format($pag['monto'], 2, ',', '.'); ?></td>
                <td><?php echo strtoupper($pag['operador']); ?></td>
                <td><?php echo strtoupper($pag['proveedor']); ?></td>
                <td><?php echo $pag['fechaPago']; ?></td>
                <td><?php echo $pag['formaPago']; ?></td>
                <td><?php echo $pag['moneda']; ?></td>
                <td><?php echo $pag['cambio']; ?></td>
                <td><?php echo $pag['estatus']; ?></td>
            </tr>
        <?php } ?>
    </tbody>
</table>