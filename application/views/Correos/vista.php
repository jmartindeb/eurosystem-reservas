<?php
$idR = (int) $idReserva;
$e = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
$fecha = function ($iso) {
    if (!$iso) return '';
    $d = new DateTime($iso, new DateTimeZone('UTC'));
    $d->setTimezone(new DateTimeZone('America/Guayaquil'));
    return $d->format('Y-m-d H:i');
};
$tam = function ($b) { return $b >= 1048576 ? round($b / 1048576, 1) . ' MB' : max(1, round($b / 1024)) . ' KB'; };
?>
<link href="<?php echo base_url(); ?>css/tabla/style.css" type="text/css" rel="stylesheet" />
<style>
    .correo-fila { cursor: pointer; }
    .correo-fila:hover td { background: #eef4fb; }
    .correo-fila.activa td { background: #d9e8f8; }
    .tipo-E { color: #1d6b2f; font-weight: bold; }
    .tipo-R { color: #1f4e8c; font-weight: bold; }
    .correo-cab { font-size: 13px; margin: 6px 0; }
    .correo-cab b { display: inline-block; min-width: 55px; }
    #marcoCorreo { width: 100%; height: 520px; border: 1px solid #ccc; background: #fff; }
    .adj { display: inline-block; margin: 2px 8px 2px 0; padding: 2px 6px; background: #f1f1f1; border-radius: 3px; font-size: 12px; }
</style>

<div class="divTituloModulo">Correos</div>
<div class="divContenidoModulo">

    <div class="divTituloModulo">Datos Reserva</div>
    <div class="divContenidoModulo">
        <table class="table table-borderless">
            <tr>
                <td width="100px">Identificador</td>
                <td><?php echo $e($reserva['numero_reserva'] ?? $idR); ?></td>
                <td width="80px">Agencia</td>
                <td><?php echo $e(strtoupper($reserva['nombre_cliente'] ?? '')); ?></td>
                <td width="80px">Producto</td>
                <td><?php echo $e($reserva['producto'] ?? ''); ?></td>
                <td width="100px">Fecha de Inicio</td>
                <td><?php echo $e($reserva['fecha_inicio'] ?? ''); ?></td>
            </tr>
        </table>
    </div>

    <br />
    <input type="button" id="btnReserva" class="subMenu" value="Reservas">
    <input type="button" id="btnBase" reserva="<?php echo $idR; ?>" class="subMenu" value="Base">
    <input type="button" id="btnProveedor" reserva="<?php echo $idR; ?>" class="subMenu" value="Proveedor">
    <input type="button" id="btnFacturacion" reserva="<?php echo $idR; ?>" class="subMenu" value="Facturación">
    <input type="button" id="btnRoomingList" reserva="<?php echo $idR; ?>" class="subMenu" value="RommingList">
    <input type="button" id="btnObservacion" reserva="<?php echo $idR; ?>" class="subMenu" value="Observaciones">
    <input type="button" id="btnCorreos" reserva="<?php echo $idR; ?>" class="subMenu seleccionadoSubMenu" value="Correos">
    <input type="button" id="btnSubCotizacion" reserva="<?php echo $idR; ?>" class="subMenu" value="Cotizaciones">
    <input type="button" id="btnDetalle" reserva="<?php echo $idR; ?>" class="subMenu" value="Detalles">

    <div class="divTituloModulo">
        Correos archivados (<?php echo count($correos); ?>)
        <span style="font-size:12px;font-weight:normal"> · al pulsar un correo se abre en la aplicación (Outlook) a través de OneDrive; «Ver» lo muestra aquí</span>
        <?php if ($carpeta): ?>
        <a style="float:right;font-size:13px" target="_blank" rel="noopener" href="<?php echo $e($carpeta); ?>">Abrir carpeta en OneDrive</a>
        <?php endif; ?>
    </div>
    <div class="divContenidoModulo">
        <?php if ($error): ?>
            <p style="color:#b00"><?php echo $e($error); ?></p>
        <?php elseif (!$correos): ?>
            <p>Todavía no hay correos archivados para esta reserva. Se archivan los que llevan <b>-E-<?php echo $idR; ?>-</b> o <b>-R-<?php echo $idR; ?>-</b> en el asunto (cada 5 minutos).</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-sm" id="tablaCorreos">
                    <thead>
                        <tr><th>Fecha (Ecuador)</th><th></th><th>De</th><th>Para</th><th>Asunto</th><th>Adj.</th><th></th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($correos as $c):
                        $adj = json_decode($c['adjuntos'] ?: '[]', true) ?: array(); ?>
                        <tr class="correo-fila" data-id="<?php echo (int) $c['id']; ?>"
                            data-fecha="<?php echo $e($fecha($c['fecha'])); ?>" data-de="<?php echo $e($c['de']); ?>"
                            data-para="<?php echo $e($c['para']); ?>" data-cc="<?php echo $e($c['cc']); ?>"
                            data-asunto="<?php echo $e($c['asunto']); ?>" data-eml="<?php echo $e($c['web_eml']); ?>"
                            data-adjuntos="<?php echo $e(json_encode(array_map(function ($a) use ($tam) { return $a['nombre'] . ' (' . $tam($a['tam']) . ')'; }, $adj))); ?>">
                            <td style="white-space:nowrap"><?php echo $e($fecha($c['fecha'])); ?></td>
                            <td class="tipo-<?php echo $e($c['tipo']); ?>" title="<?php echo $c['tipo'] === 'E' ? 'Enviado' : 'Recibido'; ?>"><?php echo $e($c['tipo']); ?></td>
                            <td><?php echo $e($c['de']); ?></td>
                            <td><?php echo $e(mb_strimwidth($c['para'], 0, 60, '…')); ?></td>
                            <td><?php echo $e($c['asunto']); ?></td>
                            <td align="center"><?php echo $adj ? count($adj) . ' 📎' : ''; ?></td>
                            <td class="solo-vista" style="white-space:nowrap"><a href="#" onclick="return false" title="Ver aquí sin abrir Outlook web">👁 Ver</a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div id="dcAviso" style="display:none;margin:6px 0;padding:6px 10px;background:#fff6d6;border:1px solid #e6cf7a;font-size:13px"></div>
            <div id="detalleCorreo" style="display:none">
                <div class="divTituloModulo" id="dcAsunto"></div>
                <div class="correo-cab"><b>Fecha:</b> <span id="dcFecha"></span></div>
                <div class="correo-cab"><b>De:</b> <span id="dcDe"></span></div>
                <div class="correo-cab"><b>Para:</b> <span id="dcPara"></span></div>
                <div class="correo-cab" id="dcCcFila"><b>CC:</b> <span id="dcCc"></span></div>
                <div class="correo-cab" id="dcAdjFila"><b>Adjuntos:</b> <span id="dcAdj"></span></div>
                <div class="correo-cab">
                    <a id="dcApp" class="btn btn-primary btn-sm" href="#">Abrir en la aplicación</a>
                    &nbsp; <a id="dcOutlook" href="#" target="_blank">Abrir en Outlook web</a>
                    &nbsp; <a id="dcDescargar" href="#" target="_blank" rel="noopener">Ver en OneDrive</a>
                </div>
                <iframe id="marcoCorreo" sandbox="allow-popups allow-popups-to-escape-sandbox" referrerpolicy="no-referrer"></iframe>
            </div>
        <?php endif; ?>
    </div>
</div>
