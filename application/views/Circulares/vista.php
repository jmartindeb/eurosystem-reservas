<form action="./circulares/<?php echo ($unico['id'] == '') ? "ingresar" : "actualizar"; ?>" method="post" enctype="multipart/form-data">
    <div class="divTituloModulo">Administración de Circulares</div>
    <div class="divContenidoModulo">


        <div class="item">
            <div class="left">
                <h1>Código</h1>

                <input type="text" name="codigo"  value="" >

            </div>
            <div class="left">
                <h1>Principal</h1>

                <input type="radio" name="principal" value="1"> SI
                <input type="radio" name="principal" value="0" checked="checked"> NO


            </div>
            <div class="left">
                <h1>Imagen</h1>

                <input type="file" name="imagen"  value="" >

            </div>
            <div class="clear"></div>
        </div>
        <div class="item">
            <button type="submit">Ingresar</button>
        </div>

    </div>
</form>


<div class="divTituloModulo">Lista de Circulares</div>
<div class="divContenidoModulo">
    <a href="./circulares/encerar">Dejar Sin Principal</a>
    <table border="0" width="100%"  class="tabla">
        <thead>
            <tr>
                <th></th>
                <th></th>
                <th>Código</th>
                <th>Path</th>
                <th>Principal</th>
                <th>Imagen</th>

            </tr>
        </thead>
        <tbody>
            <?php
            while ($row = mysql_fetch_array($lista)) {
                $principal = 'NO';
                if($row['principal']==1){
                    $principal='SI';
                }
                ?>
                <tr>
                    <td><a href="./circulares/principal?id=<?php echo $row['id']; ?>">Marcar Como Principal</a></td>
                    <td><a href="./circulares/eliminar/?id=<?php echo $row['id']; ?>">Eliminar</a></td>
                    <td><?php echo $row['codigo']; ?></td>
                    <td><?php echo $path.$row['path']; ?></td>
                    <td><?php echo $principal; ?></td>
                    <td><img src="<?php echo $path.$row['path']; ?>" width="100"/></td>

                </tr>
            <?php } ?>
        </tbody>

    </table>
</div>
