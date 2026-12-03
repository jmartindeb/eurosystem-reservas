<?php
// Una sola vez (2026-12-03): saca los .eml de RESERVAS/<ID>-.../Correos a la carpeta de la reserva,
// actualiza las rutas y enlaces de la pestaña Correos y manda a la papelera de OneDrive
// las subcarpetas Correos que queden vacías (recuperables desde la papelera).
// Uso: php quitar_subcarpeta_correos.php        (simulación)
//      php quitar_subcarpeta_correos.php --aplicar
declare(strict_types=1);
require __DIR__ . '/lib.php';
$aplicar = in_array('--aplicar', $argv, true);
$lockA = lock_or_exit('correos');   // que no archive a la vez
$lockB = lock_or_exit('carpetas');
$u = rawurlencode(cfg()['drive_user']);
$base = cfg()['base_path'];
$movidos = 0; $borradas = 0; $noVacias = 0; $err = 0;

foreach (carpetas_existentes(true) as $carpeta) {
    $sub = item_drive("$base/$carpeta/Correos");
    if (!$sub || !isset($sub['folder'])) continue;
    [$code, $b] = graph('GET', "/users/$u/drive/items/{$sub['id']}/children?\$top=999&\$select=id,name,folder");
    $hijos = json_decode($b, true)['value'] ?? [];
    $destino = item_drive("$base/$carpeta");
    foreach ($hijos as $h) {
        if (isset($h['folder'])) continue;
        $viejo = "$base/$carpeta/Correos/{$h['name']}";
        echo ($aplicar ? 'mover ' : '[sim] mover ') . "$viejo\n";
        if (!$aplicar) { $movidos++; continue; }
        [$code, $r] = graph('PATCH', "/users/$u/drive/items/{$h['id']}?@microsoft.graph.conflictBehavior=rename",
                            ['parentReference' => ['id' => $destino['id']]]);
        if ($code !== 200) { $err++; logm("WARN mover $viejo: HTTP $code"); continue; }
        $it = json_decode($r, true);
        $nuevo = "$base/$carpeta/" . $it['name'];
        state()->prepare('UPDATE correos SET archivo=? WHERE archivo=?')->execute([$nuevo, $viejo]);
        state()->prepare('UPDATE mensajes SET archivo=?, web_eml=? WHERE archivo=?')->execute([$nuevo, $it['webUrl'] ?? null, $viejo]);
        dbw()->prepare('UPDATE correo_reserva SET archivo=?, web_eml=? WHERE archivo=? OR item_id=?')
             ->execute([$nuevo, $it['webUrl'] ?? null, $viejo, $h['id']]);
        $movidos++;
    }
    if (!$aplicar) continue;
    [$code, $b] = graph('GET', "/users/$u/drive/items/{$sub['id']}/children?\$top=1&\$select=id");
    if ($code === 200 && empty(json_decode($b, true)['value'])) {
        [$code] = graph('DELETE', "/users/$u/drive/items/{$sub['id']}"); // va a la papelera
        $code === 204 ? $borradas++ : $err++;
    } else { $noVacias++; logm("Correos no vacía, se deja: $base/$carpeta/Correos"); }
}
logm(($aplicar ? '' : '[simulación] ') . "quitar_subcarpeta_correos: $movidos movidos, $borradas carpetas Correos a la papelera, $noVacias no vacías, $err errores");
