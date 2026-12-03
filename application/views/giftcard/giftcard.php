<link href="<?php echo base_url(); ?>css/tabla/style.css" type="text/css" media="all" rel="stylesheet">

<div class="divTituloModulo">Reporte de Gift Card</div>
<div class="divContenidoModulo">
    <div class="item">
        <form>
            <div class="left">
                <h1>Fecha Desde</h1>
                <input type="text" name="desde" class="inputFecha" value="<?php echo $datos['desde']; ?>"/>
            </div>
            <div class="left">
                <h1>Fecha Hasta</h1>
                <input type="text" name="hasta" class="inputFecha" value="<?php echo $datos['hasta']; ?>"/>
            </div>
            <div class="left">
                <h1>Estado</h1>
                <select name="estado">
                    <option value="Todos" <?php if ($datos['estado'] == 'Todos') { ?>selected="selected"<?php } ?>>Todos</option>
                    <option value="Abierto" <?php if ($datos['estado'] == 'Abierto') { ?>selected="selected"<?php } ?>>Abierto</option>
                    <option value="Cerrado" <?php if ($datos['estado'] == 'Cerrado') { ?>selected="selected"<?php } ?>>Cerrado</option>
                </select>
            </div>

            <div class="left">
                <h1>Exportación</h1>
                <a href="<?php echo base_url() . index_page(); ?>giftcard/exportar?desde=<?php echo $datos['desde']; ?>&hasta=<?php echo $datos['hasta']; ?>&estado=<?php echo $datos['estado']; ?>"><img src="<?php echo base_url(); ?>imagenes/iconexcel.png" border="0"></a>
            </div>

            <div class="clear">
                <br/>
                <input type="submit" value="BUSCAR">

            </div>
        </form>

    </div>
    <div class="item">

        <div class="table-responsive">
            <table border="0" width="100%" class="tabla">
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
                    <?php
                    $total = 0;
                    foreach ($lista as $list) {
                        $total+=$list['total'];
                        ?>
                        <tr>
                            <td><a target="_blank" href="<?php echo base_url() . index_page(); ?>reserva/facturacioncliente?idReserva=<?php echo $list['idReserva']; ?>&pago=0"><?php echo $list['numeroReserva']; ?></a></td>
                            <td><?php echo $list['operador']; ?></td>
                            <td><?php echo $list['fechaInicio']; ?></td>
                            <td><?php echo $list['agencia']; ?></td>
                            <td><?php echo $list['contacto']; ?></td>
                            <td><?php echo $list['ruc']; ?></td>
                            <td><?php echo $list['total']; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="6">Total</th>
                        <th><?php echo $total; ?></th>                
                    </tr>
                </tfoot>

            </table>
        </div>
    </div>



</div>


