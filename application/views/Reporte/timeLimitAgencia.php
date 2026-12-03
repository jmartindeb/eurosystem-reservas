<link href="<?php echo base_url(); ?>css/tabla/style.css" type="text/css" media="all" rel="stylesheet">
<div class="divTituloModulo">Reportes Administración</div>
<div class="divContenidoModulo">
    <h3>Reservas con Time Limit de Agencia</h3>
    <a href="<?php echo base_url() . index_page(); ?>reporte/timeLimitAgenciaExport?desde=<?php echo $desde; ?>&hasta=<?php echo $hasta; ?>&estatus=<?php echo $estatus; ?>">Exportar a Excel</a>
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

    <table border="0" width="100%" class="dataTables">
        <thead>

            <tr>
                <th>#Reserva</th> 
                <th>Pasajero Principal</th>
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
                    <td><a href="<?php echo base_url() . index_page(); ?>reserva/facturacioncliente?idReserva=<?php echo $agencia['reserva']; ?>&pago=0"><?php echo $agencia['numero']; ?></a></td>
                    <td><?php echo $agencia['pasajero']; ?></td>
                    <td><?php echo $agencia['monto']; ?></td>
                    <td><?php echo $agencia['facturas']; ?></td>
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

</div>

<script>
    $(document).ready(function () {
        $('.dataTables').dataTable();
    });
</script>