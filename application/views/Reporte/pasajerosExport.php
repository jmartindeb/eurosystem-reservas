<?php
header('Content-type: application/vnd.ms-excel;charset=utf-8');

header("Content-Disposition: attachment; filename=pasajeros.xls");

header("Pragma: no-cache");

header("Expires: 0");
?>

<table border="1" width="100%">
    <thead>
        <tr>
            <th>Principal</th>
            <th>Cedula/Pasaporte</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Tipo PAX</th>
            <th>Habitacion</th>
            <th>Visa</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($pasajeros as $res) { ?>
            <tr>
                <td><?= $res['principal'] ?></td>
                <td><?= $res['cedula'] ?></td>
                <td><?= $res['nombre'] ?></td>
                <td><?= $res['apellido'] ?></td>
                <td><?= $res['tipoPax'] ?></td>
                <td><?= $res['tipoHabitacion'] ?></td>
                <td><?= $res['visa'] ?></td>
            </tr>
        <?php } ?>
    </tbody>
</table>