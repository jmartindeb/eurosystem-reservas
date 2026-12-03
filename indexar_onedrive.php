<?php
// Cron:
//   */5 * * * * php .../indexar_onedrive.php --delta   (solo lo que cambió en OneDrive desde la última vez)
//   40 3 * * *  php .../indexar_onedrive.php           (recorrido completo diario, red de seguridad)
// Recorre las carpetas de reservas en OneDrive (RESERVAS/<ID>-...), busca correos guardados
// como .msg / .eml (incluidos los que el equipo arrastra a mano) y publica asunto, remitente,
// fecha, texto y nombres de adjuntos en eurolatina_correos.correo_reserva para la pestaña Correos.
// Los archivos no se mueven ni se copian: la pestaña enlaza al archivo en OneDrive.
// Solo vuelve a leer un archivo si cambió (eTag). Si un archivo desaparece, se quita de la pestaña.
declare(strict_types=1);
require __DIR__ . '/lib.php';
require __DIR__ . '/lib_correo.php';
$delta = in_array('--delta', $argv, true);
$lock = lock_or_exit($delta ? 'onedrive-delta' : 'onedrive');
$solo = (!$delta && isset($argv[1])) ? (int)$argv[1] : null; // prueba: php indexar_onedrive.php 57736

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
    (imid_sha1,id_reserva,buzon,fecha,tipo,de,para,cc,asunto,adjuntos,cuerpo,cuerpo_tipo,archivo,web_eml,web_carpeta,origen,item_id,imid)
    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
    ON DUPLICATE KEY UPDATE fecha=IF(origen="onedrive",VALUES(fecha),fecha), tipo=IF(origen="onedrive",VALUES(tipo),tipo), de=IF(origen="onedrive",VALUES(de),de), para=IF(origen="onedrive",VALUES(para),para), cc=IF(origen="onedrive",VALUES(cc),cc), asunto=IF(origen="onedrive",VALUES(asunto),asunto), adjuntos=IF(origen="onedrive",VALUES(adjuntos),adjuntos), cuerpo=IF(origen="onedrive",VALUES(cuerpo),cuerpo), cuerpo_tipo=IF(origen="onedrive",VALUES(cuerpo_tipo),cuerpo_tipo), archivo=IF(origen="onedrive",VALUES(archivo),archivo),
        item_id=COALESCE(item_id, VALUES(item_id)), imid=COALESCE(imid, VALUES(imid)),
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
$del = dbw()->prepare("DELETE FROM correo_reserva WHERE item_id=? AND origen='onedrive'");
$webCarpetas = [];

function quitar(string $itemId): void {
    global $del;
    $del->execute([$itemId]);
    state()->prepare('DELETE FROM od_archivos WHERE item_id=?')->execute([$itemId]);
}

/** Lee un .msg/.eml ($x con id,name,eTag,size,webUrl) y lo publica para la reserva $id. */
function procesar(array $x, int $id, string $carpetaRuta): void {
    global $sel, $upd, $touch, $ins, $ciclo, $nuevos, $errores, $vistos, $webCarpetas;
    $vistos++;
    $ruta = "$carpetaRuta/{$x['name']}";
    $sel->execute([$x['id']]);
    $etagVisto = $sel->fetchColumn();
    $sel->closeCursor(); // si no, SQLite deja abierta la transacción y bloquea a los demás procesos
    if ($etagVisto === ($x['eTag'] ?? '')) { $touch->execute([$ciclo, $x['id']]); return; }
    try {
        $partes = explode('/', $carpetaRuta);
        $nivel = substr_count(cfg()['base_path'], '/') + 2;           // RESERVAS/<carpeta>
        if (rango_carpeta($partes[$nivel - 1] ?? '')) $nivel++;      // RESERVAS/<rango>/<carpeta>
        $topRuta = implode('/', array_slice($partes, 0, $nivel));
        if (!array_key_exists($topRuta, $webCarpetas)) $webCarpetas[$topRuta] = item_drive($topRuta)['webUrl'] ?? null;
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
                       $c['cuerpo'], $c['cuerpo_tipo'], $ruta, $x['webUrl'] ?? null, $webCarpetas[$topRuta], 'onedrive', $x['id'], $c['imid'] ?: null]);
        $upd->execute([$x['id'], $x['eTag'] ?? '', $id, $key, $ciclo]);
        $nuevos++;
    } catch (Throwable $e) {
        $errores++;
        logm("WARN indexar $ruta: " . $e->getMessage());
    }
}

/* ---------- Modo delta: solo cambios desde la última consulta ---------- */
if ($delta) {
    $link = kv_get('od_delta');
    if (!$link) {
        // Primera vez: pedir el marcador actual sin recorrer todo (el recorrido completo ya cubre lo anterior)
        [$code, $b] = graph('GET', "/users/$user/drive/root/delta?token=latest");
        $j = json_decode($b, true);
        if ($code === 200 && !empty($j['@odata.deltaLink'])) kv_set('od_delta', $j['@odata.deltaLink']);
        else logm("ERROR delta inicial: HTTP $code");
        exit(0);
    }
    $cambios = []; $borrados = []; $url = $link; $nuevoLink = null;
    while ($url) {
        [$code, $b] = graph('GET', $url);
        if ($code === 410) { kv_set('od_delta', ''); logm('delta caducado: se pide uno nuevo; el recorrido diario cubre el hueco'); exit(0); }
        if ($code !== 200) { logm("ERROR delta: HTTP $code"); exit(0); }
        $j = json_decode($b, true);
        foreach ($j['value'] ?? [] as $x) {
            if (isset($x['deleted'])) { $borrados[$x['id']] = 1; unset($cambios[$x['id']]); continue; }
            if (!isset($x['file'])) continue;
            $ext = strtolower(pathinfo($x['name'] ?? '', PATHINFO_EXTENSION));
            if ($ext === 'msg' || $ext === 'eml') { $cambios[$x['id']] = 1; unset($borrados[$x['id']]); }
        }
        $url = $j['@odata.nextLink'] ?? null;
        $nuevoLink = $j['@odata.deltaLink'] ?? $nuevoLink;
    }
    $base = cfg()['base_path'];
    foreach (array_keys($borrados) as $iid) quitar((string)$iid);
    foreach (array_keys($cambios) as $iid) {
        // En delta no viene la ruta: se pide el elemento para saber en qué carpeta está
        [$code, $b] = graph('GET', "/users/$user/drive/items/" . rawurlencode((string)$iid) . '?$select=id,name,eTag,size,webUrl,parentReference');
        if ($code === 404) { quitar((string)$iid); continue; }
        if ($code !== 200) { $errores++; continue; }
        $x = json_decode($b, true);
        $padre = rawurldecode(preg_replace('~^/drive/root:/?~', '', (string)($x['parentReference']['path'] ?? '')));
        $seg = strpos($padre . '/', $base . '/') === 0 ? explode('/', substr($padre, strlen($base) + 1)) : [];
        if ($seg && rango_carpeta($seg[0])) array_shift($seg);
        if (!$seg || rango_carpeta($seg[0]) || !preg_match('/^(\d{4,6})(?!\d)/', $seg[0], $m)) {
            quitar((string)$iid); // fuera de RESERVAS/<ID>-...: no es de ninguna reserva
            continue;
        }
        procesar($x, (int)$m[1], $padre);
    }
    if ($nuevoLink) kv_set('od_delta', $nuevoLink);
    if ($cambios || $borrados) logm('indexar_onedrive delta: ' . count($cambios) . ' cambiados, ' . count($borrados) . " borrados, $nuevos leídos, $errores errores");
    exit(0);
}

/* ---------- Recorrido completo ---------- */
$carpetasReserva = [];
foreach (carpetas_existentes(true) as $n) {
    if (rango_carpeta($n)) { foreach (subcarpetas($n) as $sub) $carpetasReserva[] = "$n/$sub"; }
    else $carpetasReserva[] = $n;
}
foreach ($carpetasReserva as $carpeta) {
    if (!preg_match('/^(\d{4,6})(?!\d)/', basename($carpeta), $m)) continue;
    $id = (int)$m[1];
    if ($solo !== null && $id !== $solo) continue;
    foreach (correos_en("$base/$carpeta") as $x) {
        procesar($x, $id, dirname($x['ruta']));
    }
}

// Archivos que ya no están en OneDrive (borrados o movidos): quitarlos de la pestaña
$idos = state()->prepare('SELECT item_id FROM od_archivos WHERE visto < ?');
$idos->execute([($listadoIncompleto || $solo !== null) ? '0' : $ciclo]); // si algún listado falló, no se quita nada en esta pasada
$quitados = 0;
foreach ($idos->fetchAll(PDO::FETCH_COLUMN) as $iid) { quitar((string)$iid); $quitados++; }
logm("indexar_onedrive: $vistos archivos de correo, $nuevos leídos, $quitados quitados, $errores errores");
