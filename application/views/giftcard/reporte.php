<?php
header("Content-type: application/vnd.ms-excel; name='excel'");
header("Content-Disposition: filename=ReporteGiftcard.xls");
header("Pragma: no-cache");
header("Expires: 0");
?>
<table>
    <thead>
        <tr>
            <th>Reserva</th>
            <th>Operador</th>
            <th>Fecha Inicio</th>
            <th>Agencia</th>
            <th>Contacto</th>
            <th>RUC</th>
            <th>Importe</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($lista as $list) { ?>
            <tr>
                <td><a target="_blank" href="<?php echo base_url() . index_page(); ?>reserva/facturacioncliente?idReserva=<?php echo $list['idReserva']; ?>&pago=0"><?php echo $list['numeroReserva']; ?></a></td>
                <td><?php echo $list['operador']; ?></td>
                <td><?php echo $list['fechaInicio']; ?></td>
                <td><?php echo $list['agencia']; ?></td>
                <td><?php echo $list['contacto']; ?></td>
                <td><?php echo $list['ruc']; ?></td>
                <td><?php echo number_format($list['total'],2,'.',''); ?></td>
            </tr>
        <?php } ?>
    </tbody>

</table>