<link href="<?php echo base_url(); ?>css/tabla/style.css" type="text/css" media="all" rel="stylesheet">
<div class="divTituloModulo">Reportes Administración</div>
<div class="divContenidoModulo">
    <h3>Reservas con Time Limit de Proveedor</h3>
    <a href="<?php echo base_url() . index_page(); ?>reporte/timeLimitProveedorExport">Exportar a Excel</a>

    <h4>Total Monto: <?php
        echo number_format($total, 2, ',', '.');
        ?></h4>

    <table border="0" width="100%" class="dataTables">
        <thead>

            <tr>
                <th>#Reserva</th>
                <th></th>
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
                    <td><a href="<?php echo base_url() . index_page(); ?>proveedor/pagoProveedor?idReserva=<?php echo $agencia['reserva']; ?>&idPago=0"><?php echo $agencia['numero']; ?></a></td>
                    <td><?php echo $agencia['pasajero']; ?></td>
                    <td><?php echo $agencia['monto']; ?></td>
                    <td><?php echo $agencia['operador']; ?></td>
                    <td><?php echo $agencia['proveedor']; ?></td>                
                    <td><?php echo $agencia['fecha']; ?></td>
                    <td><?php echo $agencia['fechaInicio']; ?></td>
                    <td><?php echo $agencia['estatus']; ?></td>
                </tr>
            <?php } ?>

        </tbody>
    </table>
</div>

<script>
    $(document).ready(function () {
        $('.dataTables').dataTable();
    });
</script>