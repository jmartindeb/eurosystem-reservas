<?php
header('Content-type: application/vnd.ms-excel;charset=utf-8');

header("Content-Disposition: attachment; filename=timeLimitAgencia.xls");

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
			<td></td>
        </tr>

        <tr>
            <th>#Reserva</th> 
            <td>Pasajero</td>
            <th>Monto</th>  
			<th>Facturas</th>
            <th>Operador</th>
            <th>Agencia</th>
			<th>Contacto</th>			
            <th>Fecha Time Limit</th>
            <th>Fecha de Inicio</th>
            <th>Estatus</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($tlAgencia as $agencia) { ?>
            <tr>
                <td><a href="reserva/facturacioncliente?idReserva=<?php echo $agencia['reserva']; ?>&pago=0"><?php echo $agencia['numero']; ?></a></td>
                <td><?php echo $agencia['pasajero']; ?></td>
                <td><?php echo number_format($agencia['monto'], 2, ',', '.'); ?></td>
                <td><?php echo $agencia['facturas'];?></td>
				<td><?php echo $agencia['operador']; ?></td>
                <td><?php echo $agencia['agencia']; ?></td>
				<td><?php echo strtoupper($agencia['contacto']); ?></td>
                <td><?php echo $agencia['fecha']; ?></td>
                <td><?php echo $agencia['fechaIn']; ?></td>
                <td><?php echo $agencia['estatus']; ?></td>
            </tr>
        <?php } ?>

    </tbody>
</table>
