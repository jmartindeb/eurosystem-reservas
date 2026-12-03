<?php
header('Content-type: application/vnd.ms-excel;charset=utf-8');

header("Content-Disposition: attachment; filename=emisionBoletos.xls");

header("Pragma: no-cache");

header("Expires: 0");
?>

<table border="0" width="100%" class="dataTables">
    <thead>
        <tr>
            <th>#Reserva</th>
            <th>Operador</th>
            <th>Proveedor</th>
            <th>#Ticket</th>
            <th>Iden Proveedor</th>
            <th>Fecha Reserva</th>
            <th>Fecha Emisión</th>  
            <th>Origen Emisión</th>
            <th>Fecha Inicio</th>
            <th>Estatus</th>
            <th>Tipo</th>
            <th>Código</th>
            <th>Producto</th>
            <th>Neto Proveedor</th>
            <th>Beneficio</th>

        </tr>
    </thead>
    <tbody>
        <?php
        while ($row = mysql_fetch_array($lista)) {


            $numeroTkt = explode(";", $row['numero_tkt']);
            $beneficio = $row['neto_agencia'] - $row['total_proveedor'] - $row['giftcard'];
            $beneficio = $beneficio / count($numeroTkt);
            foreach ($numeroTkt as $tkt) {
                ?>
                <tr>
                    <td><?php echo $row['id_reserva']; ?></td>
                    <td><?php echo $row['operador']; ?></td>
                    <td><?php echo $row['proveedor']; ?></td>
                    <td><?php echo $tkt; ?></td>
                    <td><?php echo $row['iden_proveedor']; ?></td>
                    <td><?php echo $row['fechaReserva']; ?></td>
                    <td><?php echo $row['fecha_emision_tkt']; ?></td>
                    <td><?php echo $row['origen_tkt']; ?></td>
                    <td><?php echo $row['fecha_in']; ?></td>

                    <td><?php echo $row['estatus']; ?></td>
                    <td><?php echo $row['tipoReserva']; ?></td>
                    <td><?php echo $row['codigo']; ?></td>
                    <td><?php echo $row['producto']; ?></td>
                    <td><?php echo number_format($row['total_proveedor'] / count($numeroTkt), '2', ',', ''); ?></td>
                    <td><?php echo number_format($beneficio, '2', ',', ''); ?></td>
                </tr>
                <?php
            }
        }
        ?>
    </tbody>
</table>