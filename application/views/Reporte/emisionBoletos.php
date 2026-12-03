<link href="<?php echo base_url(); ?>css/tabla/style.css" type="text/css" media="all" rel="stylesheet">
<div class="divTituloModulo">Reportes Emisión de Boletos</div>
<div class="divContenidoModulo">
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
                <h1>&nbsp;</h1>

                <input type="submit" value="Buscar">
                <a href="<?php echo base_url() . index_page(); ?>reporte/emisionBoletosExport?desde=<?php echo $desde; ?>&hasta=<?php echo $hasta; ?>">Exportar</a>

            </div>
            <div class="clear"></div>
        </div>
    </form>
    <br>
    <div style="overflow-x:scroll;">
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
                foreach ($lista as $row) {

                    $numeroTkt = explode(";", $row['numero_tkt']);
                    $beneficio = $row['neto_agencia'] - $row['total_proveedor'] - $row['giftcard'];
                    $beneficio = $beneficio / count($numeroTkt);
                    foreach ($numeroTkt as $tkt) {
                        ?>
                        <tr>
                            <td><a href="<?php echo base_url() . index_page(); ?>lineareserva?idReserva=<?php echo $row['id_reserva']; ?>"><?php echo $row['id_reserva']; ?></a></td>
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
                            <td><?php echo number_format($row['total_proveedor'] / count($numeroTkt), '2', '.', ','); ?></td>
                            <td><?php echo number_format($beneficio, '2', '.', ','); ?></td>
                        </tr>
                        <?php
                    }
                }
                ?>
            </tbody>
        </table>
    </div>
    <br>

</div>

<script>
    $(document).ready(function () {
        $('.dataTables').dataTable();
    });
</script>
