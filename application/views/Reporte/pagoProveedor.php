<link href="<?php echo base_url(); ?>css/tabla/style.css" type="text/css" media="all" rel="stylesheet">
<div class="divTituloModulo">Reportes Administración</div>
<div class="divContenidoModulo">
    <h3>Pagos Realizados a Proveedor</h3>
    <a href="<?php echo base_url() . index_page(); ?>reporte/pagoProveedorExport?desde=<?php echo $desde; ?>&hasta=<?php echo $hasta; ?>&estatus=<?php echo $estatus; ?>">Exportar a Excel</a>
    <h4>Total Monto: <?php
        echo number_format($total, 2, ',', '.');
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
                    <option value="PTE" <?php if ($estatus == 'PTE') { ?>selected="selected" <?php } ?>>Pendiente</option>
                    <option value="RCB" <?php if ($estatus == 'RCB') { ?>selected="selected" <?php } ?>>Recibida</option>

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

    <table border="0" width="100%" class="dataTables">
        <thead>
            <tr>
                <th>#Reserva</th>  
                <th>Pasajero</th>
                <th>Monto</th>  
                <th>Operador</th>
                <th>Proveedor</th>                
                <th>Fecha Pago</th>
                <th>Forma Pago</th>
                <th>Moneda</th>
                <th>Cambio</th>
                <th>Estatus</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pagos as $pag) { ?>
                <tr>
                    <td><a href="<?php echo base_url() . index_page(); ?>reserva/facturacioncliente?idReserva=<?php echo $pag['idReserva']; ?>&pago=0"><?php echo $pag['reserva']; ?></a></td>
                    <td><?php echo $pag['pasajero'];?></td>
                    <td><?php echo number_format($pag['monto'], 2, ',', '.'); ?></td>
                    <td><?php echo strtoupper($pag['operador']); ?></td>
                    <td><?php echo strtoupper($pag['proveedor']); ?></td>
                    <td><?php echo $pag['fechaPago']; ?></td>
                    <td><?php echo $pag['formaPago']; ?></td>
                    <td><?php echo $pag['moneda']; ?></td>
                    <td><?php echo $pag['cambio']; ?></td>
                    <td><?php echo $pag['estatus'];?></td>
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