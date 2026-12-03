<?php
header('Content-type: application/vnd.ms-excel;charset=utf-8');

header("Content-Disposition: attachment; filename=timeLimitProveedor.xls");

header("Pragma: no-cache");

header("Expires: 0");
?>

<table border="1" width="100%" class="dataTables">
    <thead>
        <tr>
            <th></th>
            <th><?php echo number_format($total, 2, ',', '.'); ?></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
        </tr>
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
                <td><?php echo number_format($agencia['monto'], 2, ',', '.'); ?></td>
                <td><?php echo $agencia['operador']; ?></td>
                <td><?php echo $agencia['proveedor']; ?></td>                
                <td><?php echo $agencia['fecha']; ?></td>
                <td><?php echo $agencia['fechaInicio']; ?></td>
            </tr>
        <?php } ?>

    </tbody>
</table>