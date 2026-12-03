<div class="divTituloModulo">Administración de Códigos de Producto</div>
<div class="divContenidoModulo">
    <form action="codigoproducto/<?php echo ($unico['id'] == '') ? "ingresar" : "actualizar"; ?>" method="post">
        <div class="item">
            <h1>Codigo</h1>
            <input type="text" name="codigo" id="codigo" value="<?php echo $unico['codigo']; ?>">
        </div>

        <input type="hidden" name="idCodigo" value="<?php echo $unico['id']; ?>">
        <div class="divBotones">
            <input type="submit" value="<?php echo ($unico['id'] == '') ? 'Ingresar' : 'Actualizar'; ?>">
        </div>

    </form>
</div>
<div class="divTituloModulo">Lista de Códigos de Producto</div>
<div class="divContenidoModulo">
    <table width="100%" border="0" class="tabla">
        <thead>
            <tr>
                <th width="20px;"></th>
                <!--<th width="20px;"></th>-->
                <th>Código</th>            
            </tr>
        </thead>
        <tbody>
            <?php foreach ($codigo as $cod) { ?>
                <tr>
                    <td align="center"><a title="Editar" href="?id=<?php echo $cod['id']; ?>"><img src="<?php echo base_url() . 'imagenes/editar.png'; ?>" border="0"></a></td>
<!--                    <td align="center"><a title="Eliminar" href=""><img src="<?php echo base_url() . 'imagenes/eliminar.png'; ?>" border="0"></a></td>
-->
                    <td><?php echo $cod['codigo']; ?></td>
                </tr>
            <?php } ?>
        </tbody>
        
    </table>
    <br/>
</div>
