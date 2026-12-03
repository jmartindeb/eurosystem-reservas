<div class="divTituloModulo"><?= $titulo; ?></div>
<div class="divContenidoModulo">
    <form>
        <div class="row">
            <div class="col-2">
                <label>Fecha Inicio</label>
                <input type="text" name="fechaInicio" class="inputFecha form-control form-control-sm" value="<?= $fechaInicio; ?>">
            </div>
            <div class="col-2">
                <label>Fecha Fin</label>
                <input type="text" name="fechaFin" class="inputFecha form-control form-control-sm" value="<?= $fechaFin; ?>">
            </div>
            <div class="col-4 pt-4">
                <button type="submit" class="btn btn-primary btn-sm">Buscar</button>
                <?php if (count($reservas)) { ?>
                    <a href="<?= base_url() . 'index.php/reporte/localizadorAgenciaExcel?fechaInicio=' . $fechaInicio . '&fechaFin=' . $fechaFin ?>" class="btn btn-success btn-sm">
                        Exportar
                    </a>
                <?php } ?>
            </div>
        </div>
    </form>
    <div class="row">
        <div class="col-12 pt-2">
            <table border="0" id="tablaMisReserva" class="tabla">
                <thead>
                    <tr>
                        <th>#Reserva</th>
                        <th>Estatus</th>
                        <th>Agencia</th>
                        <th>Fecha inicio</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reservas as $res) { ?>
                        <tr>
                            <td><?= $res['numeroReserva']; ?></td>
                            <td><?= $res['estatus']; ?></td>
                            <td><?= $res['agencia']; ?></td>
                            <td><?= $res['fechaIn']; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>