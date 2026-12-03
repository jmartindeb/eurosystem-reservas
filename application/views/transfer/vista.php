<div class="divTituloModulo">Administración de Transfer</div>
<div class="divContenidoModulo">
    <form action="./transfer/<?php echo ($unico['id'] == '') ? "ingresar" : "actualizar"; ?>" method="post">
        <div class="item">
            <div class="left">
                <h1>Nombre</h1>
                <input type="text" name="nombre" value="<?php echo $unico['nombre']; ?>">
            </div>
            <div class="left">
                <h1>Código</h1>
                <input type="text" name="codigo" value="<?php echo $unico['codigo']; ?>">
            </div>
            <div class="clear"></div>
        </div>
        
        <input type="hidden" name="idTransfer" value="<?php echo $unico['id'];?>">

        <div class="divBotones">
            <input type="submit" value="<?php echo ($unico['id'] == '') ? 'Ingresar' : 'Actualizar'; ?>">
        </div>
    </form>
</div>

<div class="divTituloModulo">Lista de Transfers</div>
<div class="divContenidoModulo">
    <table border="0" width="100%" class="tabla">
        <thead>
            <tr>
                <td width="20px"></td>
                <td>Nombre</td>
                <td>Código</td>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($transfer as $trans){?>
            <tr>
                  <td align="center"><a title="Editar" href="?id=<?php echo $trans['id']; ?>"><img src="<?php echo base_url() . 'imagenes/editar.png'; ?>" border="0"></a></td>
                  
                <td><?php echo $trans['nombre'];?></td>
                <td><?php echo $trans['codigo'];?></td>
            </tr>
            <?php }?>
        </tbody>
        <tfoot>
            <tr>
                <td width="20px"></td>
                <td>Nombre</td>
                <td>Código</td>
            </tr>
        </tfoot>
    </table>
    <br/>
</div>