<?php
header('Content-type: application/vnd.ms-excel;charset=utf-8');

header("Content-Disposition: attachment; filename=misReservas.xls");

header("Pragma: no-cache");

header("Expires: 0");
?>

<table border="1" width="100%">
    <thead>
        <tr>
            <th>#Reserva</th>
            <th>Tipo Calculo</th>
            <th>#Reserva Online</th>
            <th>Fecha Inicio</th>
            <th>Estatus</th>
            <th>Formato</th>
            <th>Tipo</th>
            <th>Operador</th>
            <th>Agencia</th>
            <th>Contacto</th>
            <th>Pasajero</th>
            <th>Fecha Reserva</th>
            <th>CFM Agencia</th>
            <th>TL Agencia</th>
            <th>TL Proveedor</th>
            <th>CLX</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($misReservas as $res) { ?>
            <tr>
                <td><?php echo $res['numeroReserva']; ?></td>
                <td><?php echo strtoupper($res['tipoCalculo']); ?></td>
                <td><?php echo $res['reservaOnline']; ?></td>
                <td><?php echo $res['fechaIn']; ?></td>
                <td><?php echo $res['estatus']; ?></td>
                <td><?php echo $res['formato']; ?></td>
                <td><?php echo $res['tipo']; ?></td>
                <td><?php echo $res['operador']; ?></td>
                <td><?php echo $res['agencia']; ?></td>
                <td><?php echo $res['contactoAgencia']; ?></td>
                <td><?php echo $res['pasajero']; ?></td>
                <td><?php echo $res['fechaReserva']; ?></td>
                <td><?php echo $res['fechaConfirmacion']; ?></td>
                <td><?php echo $res['timeLimit']; ?></td>
                <td><?php echo $res['tlProveedor']; ?></td>
                <td><?php echo $res['fechaClx']; ?></td>
            </tr>
        <?php } ?>
    </tbody>
</table>