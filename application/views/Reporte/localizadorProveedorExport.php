<?php
header('Content-type: application/vnd.ms-excel;charset=utf-8');

header("Content-Disposition: attachment; filename=localizadorReservas.xls");

header("Pragma: no-cache");

header("Expires: 0");
?>

<table border="1">
    <thead>
        <tr>
            <th>#Reserva</th>
            <th>Estatus</th>
            <th>Agencia</th>
            <th>Fecha inicio</th>
        </tr>
    </thead>
    <tbody>
        <?php
        foreach ($reservas as $res) {
        ?>
            <tr>
                <td><?= $res['numeroReserva']; ?></td>
                <td><?= $res['estatus']; ?></td>
                <td><?= $res['agencia']; ?></td>
                <td><?= $res['fechaIn']; ?></td>
            </tr>
        <?php
        }
        ?>
    </tbody>
</table>