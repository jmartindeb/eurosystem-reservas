<div class="divTituloModulo">Administración de Expedientes</div>
<div class="divContenidoModulo">
    <form method="POST" action="<?php echo base_url() . index_page(); ?>expediente/ingresar">
        <div class="item">
            <div class="left">
                <h1>Expediente</h1>
                <input type="text" name="nombre">                
            </div>
            <div class="left">
                <h1>Programa</h1>
                <input type="text" name="programa">                
            </div>
            <div class="left">
                <h1>Cod.Producto</h1>
                <select name="codigoProductoReserva" id="codigoProductoReserva">
                    <option value="0">Seleccione una opción</option>
                    <?php foreach ($codProducto as $cod) { ?>
                        <option value="<?php echo $cod['id']; ?>"><?php echo $cod['codigo']; ?></option>
                    <?php } ?>

                </select>
            </div>
            <div class="left">
                <h1>Producto</h1>
                <select name="productoReserva" id="productoReserva">
                    <option value="0">Escoja una Opción</option>
                </select>
            </div>

            <div class="left">
                <h1>Estado</h1>
                <input type="radio" name="estado" value="1" checked="checked">Activo 
                <input type="radio" name="estado" value="0" >Inactivo 
            </div>
            <div class="clear"></div>
        </div>
        <div class="divBotones">
            <input type="submit" value="Ingresar">
        </div>
    </form>

    <div class="divTituloModulo">Lista de Expedientes</div>
    <div class="divContenidoModulo">
        <table class="tablaExpediente"  border="0" width="100%">
            <thead>
                <tr>
                    <th></th>
                    <th></th>
                    <th>Expediente</th>
                    <th>Programa</th>
                    <th>Código</th>
                    <th>Producto</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lista as $list) { ?>
                    <tr>
                        <td><a href="<?php echo base_url() . index_page(); ?>disponibilidadexpediente?idExpediente=<?php echo $list['id']; ?>">Disponibilidad</a></td>
                        <td><a href="<?php echo base_url() . index_page(); ?>lineaexpediente?idExpediente=<?php echo $list['id']; ?>">Base</a></td>
                        <td><?php echo $list['nombre']; ?></td>
                        <td><?php echo $list['programa']; ?></td>
                        <td><?php echo $list['codigo']; ?></td>
                        <td><?php echo $list['producto']; ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
        <br/>
    </div>
</div>