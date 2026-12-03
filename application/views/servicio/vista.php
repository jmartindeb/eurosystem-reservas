<div class="divTituloModulo">Administración de Estatus de Servicios</div>
<div class="divContenidoModulo">
    <form action="estatusservicio/<?php echo ($unico['id'] == '') ? "ingresar" : "actualizar"; ?>" method="post">
        <div class="item">
            <h1>Descripción</h1>
            <input type="text" name="servicio" id="servicio" value="<?php echo $unico['servicio']; ?>">
        </div>
        <div class="item">
            <h1>Código</h1>
            <input type="text" name="codigo" id="codigo" value="<?php echo $unico['codigo']; ?>">
        </div>
        <input type="hidden" id="idServicio" name="idServicio" value="<?php echo $unico['id']; ?>">
        <div class="divBotones">
            <input type="submit" value="<?php echo ($unico['id'] == '') ? 'Ingresar' : 'Actualizar'; ?>">
        </div>
    </form>
</div>

<fieldset>
    <legend>Lista de Servicios</legend>
    <table width="100%" class="tabla" >
        <thead>
            <tr>
                <th width="20px;"></th>
                <th width="20px;"></th>
                <th>Estatus Servicio</th>
                <th>Código</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($servicio as $serv) { ?>
                <tr>
                    <td align="center"><a title="Editar" href="?id=<?php echo $serv['id'];?>"><img src="<?php echo base_url().'imagenes/editar.png';?>" border="0"></a></td>
                    <td align="center"><a title="Eliminar" href=""><img src="<?php echo base_url().'imagenes/eliminar.png';?>" border="0"></a></td>
                   
                    <td><?php echo $serv['servicio']; ?></td>
                    <td><?php echo $serv['codigo']; ?></td>
                </tr>
            <?php } ?>
        </tbody>
        <tfoot>
            <tr>
                <th width="20px;"></th>
                <th width="20px;"></th>
                <th>Estatus Servicio</th>
                <th>Código</th>
            </tr>
        </tfoot>

    </table>
</fieldset>
