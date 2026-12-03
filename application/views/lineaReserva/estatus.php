<link href="<?php echo base_url(); ?>css/tabla/style.css" type="text/css" media="all" rel="stylesheet">
<form id="formEstatus" action="../lineareserva/actualizarEstatus" method="post">
    <div class="divTituloModulo">Actualización de Estatus de Servicio</div>
    <div class="divContenidoModulo">
        <select name="estatus" id="estatus">
            <option value="0">Escoja una Opción</option>
            <?php foreach ($estatus as $est) { ?>
                <option value="<?php echo $est['id']; ?>"><?php echo $est['estatus']; ?></option>
            <?php } ?>
        </select>
        <div class="divBotones">
            <input type="button" id="btnEstatus" value="ingresar">
        </div>
        <table border="0" width="100%" class="tablesorter"  id="tablaTotales1">
            <thead>
                <tr>
                    <th width="20px"><input type="checkbox" id="checkTotal"></th>
                    <th>Estatus</th>
                    <th>Tipo SVC</th>
                    <th>Servicio</th>
                    <th>Ciudad In</th>
                    <th>Fecha In</th>
                    <th>Ciudad Out</th>
                    <th>Fecha Out</th>
                    <th>Proveedor</th>


                </tr>
            </thead>
            <tbody>
                <?php foreach ($linea as $lin) { ?>
                    <tr>
                        <td align="center"><input type="checkbox" name="check[]" class="check" value="<?php echo $lin['id']; ?>"></td>
                        <td><?php echo $lin['estatus']; ?></td>
                        <td><?php echo $lin['tipoServicio']; ?></td>
                        <td><?php echo $lin['servicio']; ?></td>
                        <td><?php echo $lin['ciudadIn']; ?></td>
                        <td><?php echo $lin['fechaIn']; ?></td>
                        <td><?php echo $lin['ciudadOut']; ?></td>
                        <td><?php echo $lin['fechaOut']; ?></td>
                        <td><?php echo $lin['proveedor']; ?></td>
                    </tr>
                <?php } ?>
            </tbody>
            <tfoot>
                <tr>
                    <th></th>
                    <th>Estatus</th>
                    <th>Tipo SVC</th>
                    <th>Servicio</th>
                    <th>Ciudad In</th>
                    <th>Fecha In</th>
                    <th>Ciudad Out</th>
                    <th>Fecha Out</th>
                    <th>Proveedor</th>
                </tr>
            </tfoot>

        </table>
    </div>
    <input type="hidden" name="idReserva" value="<?php echo $_GET['idReserva'];?>">
</form>