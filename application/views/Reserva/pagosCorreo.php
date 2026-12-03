<p>Se ha hecho un cambio en los pagos de la reserva <?php echo $reserva;?></p>

<table border="1" width="100%" class="tablesorter">
    <thead>
        <tr>
           
            <th>Fecha</th>
            <th>Abono</th>
            <th>Forma de Pago</th>
            <th>Estatus</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $totalRcb = 0;
        $totalPte = 0;
        foreach ($pago as $pag) {
            if ($pag['estatus'] == 'RCB') {
                $totalRcb += $pag['monto'];
            } else {
                $totalPte += $pag['monto'];
            }
            ?>
            <tr>


                 <td><?php echo $pag['fecha']; ?></td>
                <td><?php echo $pag['monto']; ?></td>
                <td><?php echo $pag['formaPago']; ?></td>
                <td><?php echo $pag['estatus']; ?></td>
            </tr>

        <?php } ?>   
    </tbody>
</table>
<div>Total: <?php echo $totalRcb + $totalPte; ?></div>
<div>Total RCB: <?php echo $totalRcb; ?></div>
<div>Total PTE: <?php echo $totalPte; ?></div>