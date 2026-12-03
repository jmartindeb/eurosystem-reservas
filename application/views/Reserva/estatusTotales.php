<link href="<?php echo base_url(); ?>css/tabla/style.css" type="text/css" media="all" rel="stylesheet">

<div class="divTituloModulo">Estatus Totales</div>
<div class="divContenidoModulo">
    <div class="item">
        <h1>Estatus Totales de las Reservas de <?php echo strtoupper($this->session->userdata('usuario')); ?></h1>

        <table border="0" width="100%" class="tablesorter">
            <thead>
                <tr>
                    <th>Estatus</th>
                    <th>CTZ</th>
                    <th>RSV - CTZ/RSV </th>

                </tr>                
            </thead>
            <tbody>
                <?php foreach ($datos as $dat) { ?>
                    <tr>
                        <td><?php echo $dat['estatus']; ?></td>
                        <td><?php echo $dat['ctz']; ?></td>
                        <td><?php echo $dat['rsv']; ?></td>

                    </tr>
                <?php } ?>

            </tbody>

        </table>
    </div>


    <div class="item">
        <h1>Escoja un usuario</h1>
        <?php foreach ($usuarios as $usuario) { ?>
            <a href="#<?php echo $usuario['id']; ?>"><?php echo $usuario['usuario']; ?></a> / 
        <?php } ?>



    </div>


    <?php foreach ($usuarios as $usuario) { ?>


        <div class="item">
            <A name="<?php echo $usuario['id']; ?>"></A><h1>Estatus Totales de las Reservas de <?php echo strtoupper($usuario['usuario']); ?></h1>

            <table border="0" width="100%" class="tablesorter">
                <thead>
                    <tr>
                        <th>Estatus</th>
                        <th>CTZ</th>
                        <th>RSV - CTZ/RSV </th>

                    </tr>                
                </thead>
                <tbody>
                    <?php foreach ($usuario['datos'] as $dat) { ?>
                        <tr>
                            <td><?php echo $dat['estatus']; ?></td>
                            <td><?php echo $dat['ctz']; ?></td>
                            <td><?php echo $dat['rsv']; ?></td>

                        </tr>
                    <?php } ?>

                </tbody>

            </table>
        </div>
    <?php } ?>

</div>
