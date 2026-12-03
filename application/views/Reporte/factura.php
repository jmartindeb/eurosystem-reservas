<link href="<?php echo base_url(); ?>css/tabla/style.css" type="text/css" media="all" rel="stylesheet">
<div class="divTituloModulo">Reportes Administración</div>
<div class="divContenidoModulo">
    <h3>Reporte de Facturas</h3>
    <a href="<?php echo base_url() . index_page(); ?>reporte/facturaExport?desde=<?php echo $desde; ?>&hasta=<?php echo $hasta; ?>&estatus=<?php echo $estatus; ?>">Exportar a Excel</a>
    <h4>Total Monto: <?php
        echo number_format($total, 2, ',', '.');
        ?></h4>
    <h4>Total Iva: <?php
        echo number_format($iva, 2, ',', '.');
        ?></h4>
    <h4>Total Tarifa0: <?php
        echo number_format($tarifa0, 2, ',', '.');
        ?></h4>
    <h4>Total Tarifa12: <?php
        echo number_format($tarifa12, 2, ',', '.');
        ?></h4>
    <h4>Total Pendiente: <?php
        echo number_format($pendiente, 2, ',', '.');
        ?></h4>
    <form>
        <div class="item">
            <div class="left">
                <h1>Desde</h1>

                <input type="text" name="desde" value="<?php echo $desde; ?>" class="inputFecha">

            </div>
            <div class="left">
                <h1>Hasta</h1>

                <input type="text" name="hasta" value="<?php echo $hasta; ?>" class="inputFecha">

            </div>
            <div class="left">
                <h1>Estatus</h1>

                <select name="estatus">
                    <option value="-1" <?php if ($estatus == -1) { ?>selected="selected" <?php } ?>>Todos</option>
                    <option value="Abierta" <?php if ($estatus == 'Abierta') { ?>selected="selected" <?php } ?>>Abierta</option>
                    <option value="Cerrada" <?php if ($estatus == 'Cerrada') { ?>selected="selected" <?php } ?>>Cerrada</option>
                    <option value="Anulada" <?php if ($estatus == 'Anulada') { ?>selected="selected" <?php } ?>>Anulada</option>
                </select>



            </div>
            <div class="left">
                <h1>&nbsp;</h1>

                <input type="submit" value="Buscar">

            </div>
            <div class="clear"></div>
        </div>
    </form>

    <br>
    <div style="overflow-x: scroll">
        <table border="0" width="100%" class="dataTables">
            <thead>
                <tr>
                    <th>#Reserva</th>  
                    <th>Pasajero</th>
                    <th>Fecha Inicio</th>  
                    <th>Operador</th>
                    <th>Agencia</th>      
                    <th>Contacto</th>
                    <th>Fecha Factura</th>
                    <th>Tipo</th>
                    <th>Numero Factura</th>
                    <th>Tarifa 0</th>
                    <th>Tarifa 12</th>
                    <th>IVA</th>
                    <th>Importe</th>
                    <th>Valor Pendiente</th>

                    <th>Estatus</th>

                </tr>
            </thead>
            <tbody>
                <?php foreach ($facturas as $fac) { ?>
                    <tr>
                        <td><a href="<?php echo base_url() . index_page(); ?>reserva/facturacioncliente?idReserva=<?php echo $fac['idReserva']; ?>&pago=0"><?php echo $fac['reserva']; ?></a></td>
                        <td><?php echo $fac['pasajero']; ?></td>
                        <td><?php echo $fac['fechaInicio']; ?></td>
                        <td><?php echo strtoupper($fac['operador']); ?></td>
                        <td><?php echo strtoupper($fac['agencia']); ?></td>
                        <td><?php echo strtoupper($fac['contacto']); ?></td>
                        <td><?php echo $fac['fechaFactura']; ?></td>
                        <td><?php echo $fac['tipo']; ?></td>
                        <td><?php echo $fac['numeroFactura']; ?></td>
                        <td><?php echo number_format($fac['tarifa0'], 2, ',', '.'); ?></td>
                        <td><?php echo number_format($fac['tarifa12'], 2, ',', '.'); ?></td>
                        <td><?php echo number_format($fac['iva'], 2, ',', ','); ?></td>
                        <td><?php echo number_format($fac['importe'], 2, ',', '.'); ?></td>
                        <td><?php echo number_format($fac['montoPendiente'], 2, ',', '.'); ?></td>
                        <td><?php echo $fac['estatus']; ?></td>
                    </tr>
                <?php } ?>

            </tbody>
        </table>
    </div>
</div>


<script>
    $(document).ready(function () {
        $('.dataTables').dataTable();
    });
</script>