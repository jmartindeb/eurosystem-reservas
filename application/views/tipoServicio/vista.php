<div class="divTituloModulo">Administración de Tipos de Servicios</div>
<div class="divContenidoModulo">
    <form action="tiposervicio/<?php echo ($unico['id'] == '') ? "ingresar" : "actualizar"; ?>" method="post">
        <div class="item">
            <h1>Tipo de Servicio</h1>
            <input type="text" name="tipoServicio" id="tipoServicio" value="<?php echo $unico['tipoServicio']; ?>">
        </div>
        <div class="item">
            <h1>Código</h1>
            <input type="text" name="codigo" id="codigo" value="<?php echo $unico['codigo']; ?>">
        </div>
        <input type="hidden" id="idTipoServicio" name="idTipoServicio" value="<?php echo $unico['id']; ?>">
        <div class="divBotones">
            <input type="submit" value="<?php echo ($unico['id'] == '') ? 'Ingresar' : 'Actualizar'; ?>">
        </div>
</div>
</form>

<div class="divTituloModulo">Lista de Tipos de Servicios</div>
<div class="divContenidoModulo">
    <table width="100%"  class="tabla" >
        <thead>
            <tr>
                <th width="20px;"></th>
 <!--                <th width="20px;"></th> -->
                <th>Tipo de Servicio</th>
                <th>Código</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tipoServicio as $serv) { ?>
                <tr>
                    <td align="center"><a title="Editar" href="?id=<?php echo $serv['id'];?>"><img src="<?php echo base_url().'imagenes/editar.png';?>" border="0"></a></td>
       <!--             <td align="center"><a title="Eliminar" href=""><img src="<?php echo base_url().'imagenes/eliminar.png';?>" border="0"></a></td> -->
                    <td><?php echo $serv['tipoServicio']; ?></td>
                    <td><?php echo $serv['codigo']; ?></td>
                </tr>
            <?php } ?>
        </tbody>        
    </table>
    <br/>
</div>
