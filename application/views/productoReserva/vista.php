<div class="divTituloModulo">Administración de Productos de Reserva</div>
<div class="divContenidoModulo">
    <form action="productoreserva/<?php echo ($unico['id'] == '') ? "ingresar" : "actualizar"; ?>" method="post">
        <div class="item">
            <h1>Código Producto</h1>
            <select name="codigoProducto">
                <option value="0">Escoja un Código</option>
                <?php foreach ($codigo as $cod) { ?>
                    <option <?php if ($unico['idCodigoProducto'] == $cod['id']) { ?> selected="selected" <?php } ?>value="<?php echo $cod['id']; ?>"><?php echo $cod['codigo']; ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="item">
            <h1>Producto</h1>
            <input type="text" name="producto" value="<?php echo $unico['producto']; ?>">
        </div>
        <input type="hidden" name="idProducto" value="<?php echo $unico['id']; ?>">
        <div class="divBotones">
            <input type="submit" value="<?php echo ($unico['id'] == '') ? 'Ingresar' : 'Actualizar'; ?>">
        </div>
    </form>
</div>
<div class="divTituloModulo">Lista de Productos</div>
<div class="divContenidoModulo">
    <table width="100%" boredr="0" class="tabla">
        <thead>
            <tr>
                <th width='20px;'></th>
                <th width='20px;'></th>
                <th>Código Producto</th>
                <th>Producto</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($producto as $pro) { ?>
                <tr>
                    <td align="center"><a title="Editar" href="?id=<?php echo $pro['id']; ?>"><img src="<?php echo base_url() . 'imagenes/editar.png'; ?>" border="0"></a></td>
                    <td align="center"><a title="Eliminar" href=""><img src="<?php echo base_url() . 'imagenes/eliminar.png'; ?>" border="0"></a></td>
                    <td><?php echo $pro['codigoProducto']; ?></td>
                    <td><?php echo $pro['producto']; ?></td>
                </tr>
            <?php } ?>             
        </tbody>
        <tfoot>
            <tr>
                <th></th>
                <th></th>
                <th>Código Producto</th>
                <th>Producto</th>
            </tr>
        </tfoot>
    </table>
    <br/>
</div>
