<link href="<?php echo base_url(); ?>css/tabla/style.css" type="text/css" media="all" rel="stylesheet">
<div class="divTituloModulo">Reportes Iden Proveedor</div>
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
                <h1>Proveedor</h1>
                <select name="proveedor">
                    <option value="-1">Todos</option>
                    <?php foreach($proveedores as $row) { ?>
                        <option value="<?= $row['id_proveedor']; ?>"><?= $row['nombre_proveedor']; ?></option>
                    <?php } ?>
                </select>


            </div>
            <div class="left">
                <h1>Iden Proveedor</h1>

                <input type="text" name="iden" value="<?php echo $iden; ?>">

            </div>

            <div class="left">
                <h1>&nbsp;</h1>

                <input type="submit" value="Buscar">
                <!--
                <a href="<?php echo base_url() . index_page(); ?>reporte/emisionBoletosExport?desde=<?php echo $desde; ?>&hasta=<?php echo $hasta; ?>">Exportar</a>
                -->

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
                    <th>#Reserva Online</th>
                    <th>Proveedor</th>                    
                    <th>Iden Proveedor</th>                                        
                    <th>Fecha Inicio</th>
                    <th>Estatus</th>
                    <th>Tipo</th>                    
                    <th>Neto Proveedor</th>                   

                </tr>
            </thead>
            <tbody>
                <?php foreach($lista as $row) { ?>
                    <tr>
                        <td><?php echo $row['id_reserva']; ?></td>
                        <td><?php echo $row['reservaOnline']; ?></td>
                        <td><?php echo $row['proveedor']; ?></td>
                        <td><?php echo $row['iden_proveedor']; ?></td>
                        <td><?php echo $row['fecha_in']; ?></td>
                        <td><?php echo $row['estatus']; ?></td>
                        <td><?php echo $row['tipoServicio']; ?></td>
                        <td><?php echo $row['total_proveedor']; ?></td>
                    </tr>
                <?php }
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
