<link href="<?php echo base_url(); ?>css/tabla/style.css" type="text/css" media="all" rel="stylesheet">
<div class="divTituloModulo">Disponibilidad de Líneas de Expediente</div>
<div class="divContenidoModulo">
    <div class="divTituloModulo">Datos del Expediente</div>
    <div class="divContenidoModulo">
        <table class="tablesorter">
            <thead>
                <tr>
                    <th>Expediente</th>
                    <th>Programa</th>
                    <th>Cod. Producto</th>
                    <th>Producto</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?php echo $expediente['nombre']; ?></td>
                    <td><?php echo $expediente['programa']; ?></td>
                    <td><?php echo $expediente['codigo']; ?></td>
                    <td><?php echo $expediente['producto']; ?></td>
                </tr>
            </tbody>

        </table>
    </div>

    <div class="divTituloModulo">Ingreso de Disponibilidad </div>
    <div class="divContenidoModulo">
        <div class="item">
            <form method="POST" action="<?php echo base_url() . index_page(); ?>disponibilidadexpediente/actualizar">
                <table width="100%">
                    <thead>
                        <tr>
                            <th>Tipo</th>
                            <th>Twn</th>
                            <th>Dbl</th>
                            <th>Sgl</th>
                            <th>Tpl</th>
                            <th>Cuad</th>
                            <th>Chd</th>
                            <th>3ª Edad</th>
                            <th>Jr</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>CUPOS TOTALES POR PERSONA/AEREO</td>
                            <td><input type="text" name="twnAereo" class="inputValor" value="<?php echo $disAereo['twn']; ?>"></td>
                            <td><input type="text" name="dblAereo" class="inputValor" value="<?php echo $disAereo['dbl']; ?>"></td>
                            <td><input type="text" name="sglAereo" class="inputValor" value="<?php echo $disAereo['sgl']; ?>"></td>
                            <td><input type="text" name="tplAereo" class="inputValor" value="<?php echo $disAereo['tpl']; ?>"></td>
                            <td><input type="text" name="cuadAereo" class="inputValor" value="<?php echo $disAereo['cuad']; ?>"></td>
                            <td><input type="text" name="chdAereo" class="inputValor" value="<?php echo $disAereo['chd']; ?>"></td>
                            <td><input type="text" name="edad3Aereo" class="inputValor" value="<?php echo $disAereo['edad3']; ?>"></td>
                            <td><input type="text" name="jrAereo" class="inputValor" value="<?php echo $disAereo['jr']; ?>"></td>
                        </tr>

                        <tr>
                            <td>CUPOS TOTALES PAQUETE AEREO TERRESTRE</td>
                            <td><input type="text" name="twnAereoTerrestre" class="inputValor" value="<?php echo $disAereoTerrestre['twn']; ?>"></td>
                            <td><input type="text" name="dblAereoTerrestre" class="inputValor" value="<?php echo $disAereoTerrestre['dbl']; ?>"></td>
                            <td><input type="text" name="sglAereoTerrestre" class="inputValor" value="<?php echo $disAereoTerrestre['sgl']; ?>"></td>
                            <td><input type="text" name="tplAereoTerrestre" class="inputValor" value="<?php echo $disAereoTerrestre['tpl']; ?>"></td>
                            <td><input type="text" name="cuadAereoTerrestre" class="inputValor" value="<?php echo $disAereoTerrestre['cuad']; ?>"></td>
                            <td><input type="text" name="chdAereoTerrestre" class="inputValor" value="<?php echo $disAereoTerrestre['chd']; ?>"></td>
                            <td><input type="text" name="edad3AereoTerrestre" class="inputValor" value="<?php echo $disAereoTerrestre['edad3']; ?>"></td>
                            <td><input type="text" name="jrAereoTerrestre" class="inputValor" value="<?php echo $disAereoTerrestre['jr']; ?>"></td>
                        </tr>

                    </tbody>
                </table>
                <input type="hidden" name="idExpediente" value="<?php echo $_GET['idExpediente']; ?>">
                </div>
                <input type="submit" value="Ingresar"/>

            </form>
        </div>



    </div>