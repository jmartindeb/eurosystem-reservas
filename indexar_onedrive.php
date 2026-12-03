<?php
// Cron: 17 * * * * php /home/eurolatina/archivo-reservas/indexar_onedrive.php >/dev/null 2>&1
// Recorre las carpetas de reservas en OneDrive (RESERVAS/<ID>-...), busca correos guardados
// como .msg / .eml (incluidos los que el equipo arrastra a mano) y publica asunto, remitente,
// fecha, texto y nombres de adjuntos en eurolatina_correos.correo_reserva para la pestaña Correos.
// Los archivos no se mueven ni se copian: la pestaña enlaza al archivo en OneDrive.
// Solo vuelve a leer un archivo si cambió (eTag). Si un archivo desaparece, se quita de la pestaña.
declare(strict_types=1);
require __DIR__ . '/lib.php';
require __DIR__ . '/lib_correo.php';
$lock = lock_or_exit('onedrive');
$solo = isset($argv[1]) ? (int)$argv[1] : null; // prueba: php indexar_onedrive.php 57736

const MAX_BYTES = 40 * 1024 * 1024;

state()->exec('CREATE TABLE IF NOT EXISTS od_archivos (item_id TEXT PRIMARY KEY, etag TEXT, id_reserva INTEGER, imid_sha1 TEXT, visto TEXT)');
foreach (["ADD COLUMN origen VARCHAR(10) NULL", "ADD COLUMN item_id VARCHAR(80) NULL", "ADD KEY ix_item (item_id)"] as $alt) {
    try { dbw()->exec("ALTER TABLE correo_reserva $alt"); } catch (PDOException $e) { /* ya existe */ }
}

$user = rawurlencode(cfg()['drive_user']);
$base = cfg()['base_path'];
$ciclo = gmdate('c');
$nuevos = 0; $errores = 0; $vistos = 0; $listadoIncompleto = false;

$ins = dbw()->prepare('INSERT INTO correo_reserva
    (imid_sha1,id_reserva,buzon,fecha,tipo,de,para,cc,asunto,adjuntos,cuerpo,cuerpo_tipo,archivo,web_eml,web_carpeta,origen,item_id)
    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
    ON DUPLICATE KEY UPDATE fecha=IF(origen="onedrive",VALUES(fecha),fecha), tipo=IF(origen="onedrive",VALUES(tipo),tipo), de=IF(origen="onedrive",VALUES(de),de), para=IF(origen="onedrive",VALUES(para),para), cc=IF(origen="onedrive",VALUES(cc),cc), asunto=IF(origen="onedrive",VALUES(asunto),asunto), adjuntos=IF(origen="onedrive",VALUES(adjuntos),adjuntos), cuerpo=IF(origen="onedrive",VALUES(cuerpo),cuerpo), cuerpo_tipo=IF(origen="onedrive",VALUES(cuerpo_tipo),cuerpo_tipo), archivo=IF(origen="onedrive",VALUES(archivo),archivo),
        item_id=COALESCE(item_id, VALUES(item_id)),
        web_eml=COALESCE(web_eml, VALUES(web_eml)), web_carpeta=COALESCE(web_carpeta, VALUES(web_carpeta))');

function bajar(string $itemId): ?string {
    global $user;
    $ch = curl_init("https://graph.microsoft.com/v1.0/users/$user/drive/items/" . rawurlencode($itemId) . '/content');
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_TIMEOUT => 300,
        CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . graph_token()]]);
    $b = curl_exec($ch); $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE); curl_close($ch);
    return ($b !== false && $code === 200) ? (string)$b : null;
}

/** Lista recursivamente (hasta 3 niveles) los .msg/.eml de una carpeta. */
function correos_en(string $ruta, int $nivel = 0): array {
    global $user, $listadoIncompleto;
    $out = [];
    $url = "/users/$user/drive/root:/" . enc_path($ruta) . ':/children?$top=200&$select=id,name,eTag,size,folder,file,webUrl';
    while ($url) {
        [$code, $b] = graph('GET', $url);
        if ($code !== 200) { if ($code !== 404) { logm("WARN listar $ruta: HTTP $code"); $listadoIncompleto = true; } break; }
        $j = json_decode($b, true);
        foreach ($j['value'] ?? [] as $x) {
            if (isset($x['folder'])) { if ($nivel < 3) $out = array_merge($out, correos_en("$ruta/{$x['name']}", $nivel + 1)); continue; }
            $ext = strtolower(pathinfo($x['name'], PATHINFO_EXTENSION));
            if ($ext === 'msg' || $ext === 'eml') { $x['ruta'] = "$ruta/{$x['name']}"; $out[] = $x; }
        }
        $url = $j['@odata.nextLink'] ?? null;
    }
    return $out;
}

$sel = state()->prepare('SELECT etag FROM od_archivos WHERE item_id=?');
$upd = state()->prepare('INSERT INTO od_archivos(item_id,etag,id_reserva,imid_sha1,visto) VALUES(?,?,?,?,?)
                         ON CONFLICT(item_id) DO UPDATE SET etag=excluded.etag, id_reserva=excluded.id_reserva, imid_sha1=excluded.imid_sha1, visto=excluded.visto');
$touch = state()->prepare('UPDATE od_archivos SET visto=? WHERE item_id=?');

foreach (carpetas_existentes(true) as $carpeta) {
    if (!preg_match('/^(\d{4,6})(?!\d)/', $carpeta, $m)) continue;
    $id = (int)$m[1];
    if ($solo !== null && $id !== $solo) continue;
    $webCarpeta = null;
    foreach (correos_en("$base/$carpeta") as $x) {
        $vistos++;
        $sel->execute([$x['id']]);
        if ($sel->fetchColumn() === ($x['eTag'] ?? '')) { $touch->execute([$ciclo, $x['id']]); continue; }
        try {
            $webCarpeta = $webCarpeta ?? (item_drive("$base/$carpeta")['webUrl'] ?? null);
            if (($x['size'] ?? 0) > MAX_BYTES) {
                $c = ['imid' => null, 'asunto' => pathinfo($x['name'], PATHINFO_FILENAME), 'de' => '', 'para' => '', 'cc' => '',
                      'fecha' => null, 'cuerpo' => 'Archivo demasiado grande para mostrarlo aquí: ábrelo en OneDrive.', 'cuerpo_tipo' => 'text', 'adjuntos' => []];
            } else {
                $bin = bajar($x['id']);
                if ($bin === null) throw new RuntimeException('no se pudo descargar');
                $c = parse_correo($x['name'], $bin);
            }
            if ($c['asunto'] === '') $c['asunto'] = pathinfo($x['name'], PATHINFO_FILENAME);
            $key = sha1($c['imid'] ?: 'od:' . $x['id']);
            if (preg_match('/-\s*([ER])\s*-\s*\d{4,7}\s*-/i', $c['asunto'], $t)) $tipo = strtoupper($t[1]);
            else $tipo = stripos($c['de'], '@eurolatina.com.ec') !== false ? 'E' : 'R';
            $ins->execute([$key, $id, 'onedrive', $c['fecha'] ? gmdate('Y-m-d H:i:s', strtotime($c['fecha'])) : null, $tipo,
                           $c['de'], $c['para'], $c['cc'], $c['asunto'], json_encode($c['adjuntos'], JSON_UNESCAPED_UNICODE),
                           $c['cuerpo'], $c['cuerpo_tipo'], $x['ruta'], $x['webUrl'] ?? null, $webCarpeta, 'onedrive', $x['id']]);
            $upd->execute([$x['id'], $x['eTag'] ?? '', $id, $key, $ciclo]);
            $nuevos++;
        } catch (Throwable $e) {
            $errores++;
            logm("WARN indexar {$x['ruta']}: " . $e->getMessage());
        }
    }
}

// Archivos que ya no están en OneDrive (borrados o movidos): quitarlos de la pestaña
$idos = state()->prepare('SELECT item_id FROM od_archivos WHERE visto < ?');
$idos->execute([($listadoIncompleto || $solo !== null) ? '0' : $ciclo]); // si algún listado falló, no se quita nada en esta pasada
$del = dbw()->prepare("DELETE FROM correo_reserva WHERE item_id=? AND origen='onedrive'");
$quitados = 0;
foreach ($idos->fetchAll(PDO::FETCH_COLUMN) as $iid) {
    $del->execute([$iid]);
    state()->prepare('DELETE FROM od_archivos WHERE item_id=?')->execute([$iid]);
    $quitados++;
}
logm("indexar_onedrive: $vistos archivos de correo, $nuevos leídos, $quitados quitados, $errores errores");
