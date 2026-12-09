<?php
// Cron: */5 * * * * php /home/eurolatina/archivo-reservas/archivar_correos.php >/dev/null 2>&1
// Recorre los buzones de operaciones (todas las carpetas: Recibidos, Enviados, etc.),
// detecta el ID de reserva en el asunto (-E-12345- / -R-12345-) y guarda el .eml completo
// (con adjuntos) suelto en la carpeta de la reserva (RESERVAS/<ID>-...). Un mismo correo en varios buzones se guarda una vez.
declare(strict_types=1);
require __DIR__ . '/lib.php';
$lock = lock_or_exit('correos');
$c = cfg();

/** Nombre del .eml: "AAAAMMDD-HHMMSS-asunto.eml" (o "HHMMSS-asunto.eml" si el asunto ya trae fecha). Solo si en la carpeta ya hay un archivo con ese
 *  nombre (otro correo con la misma fecha y asunto) se añade el código corto " [xxxxxxxx]". */
function nombre_archivo(array $m, string $carpeta): string {
    // Hora de Ecuador (decisión de Jorge, 2026-12-09)
    $fecha = (new DateTime('@' . strtotime($m['receivedDateTime'] ?? $m['sentDateTime'] ?? 'now')))
        ->setTimezone(new DateTimeZone('America/Guayaquil'))->format('Ymd-His');
    $asunto = preg_replace('/[^\p{L}\p{N} ._-]+/u', '', (string)($m['subject'] ?? ''));
    $asunto = trim(mb_substr(preg_replace('/\s+/', ' ', $asunto), 0, 80));
    // Si el asunto ya lleva una fecha AAAAMMDD (p. ej. FRETUR-20261208-E-58029-...), delante va solo
    // la hora HHMMSS para no repetir la fecha (decisión de Jorge, 2026-12-09).
    if (preg_match('/(?<!\d)20\d{2}(0[1-9]|1[0-2])(0[1-9]|[12]\d|3[01])(?!\d)/', $asunto)) $fecha = substr($fecha, 9);
    $nombre = "$fecha-$asunto.eml";
    if (!existe_en_drive("$carpeta/$nombre")) return $nombre;
    $hash = substr(sha1($m['internetMessageId'] ?? $m['id']), 0, 8);
    return "$fecha-$asunto [$hash].eml";
}

function existe_en_drive(string $relPath): bool {
    $user = rawurlencode(cfg()['drive_user']);
    [$code, $b] = graph('GET', "/users/$user/drive/root:/" . enc_path($relPath) . ':?$select=id');
    if ($code === 200) return true;
    if ($code === 404) return false;
    throw new RuntimeException("Comprobar $relPath: HTTP $code $b");
}

function id_desde_mensaje(array $m): ?int {
    if (preg_match(cfg()['subject_regex'], (string)($m['subject'] ?? ''), $mm)) return (int)$mm[1];
    // Sin ID en el asunto: si la conversación ya se asoció a una reserva, usarla
    if (!empty($m['conversationId'])) {
        $s = state()->prepare('SELECT id_reserva FROM conversaciones WHERE conv_id=?');
        $s->execute([$m['conversationId']]);
        $v = $s->fetchColumn(); $s->closeCursor(); if ($v !== false) return (int)$v;
    }
    return null;
}

foreach ($c['mailboxes'] as $mb) {
    try {
        $desdeDef = gmdate('Y-m-d\TH:i:s\Z', time() - 86400 * (int)$c['mail_dias_iniciales']);
        $desde = kv_get("mail_desde:$mb", $desdeDef);
        $u = rawurlencode($mb);
        // Por fecha de modificación (no de recepción): así entran también los correos recibidos
        // a los que alguien pone después el -R-ID- en el asunto con el complemento de Outlook.
        $url = "/users/$u/messages?\$select=id,subject,internetMessageId,conversationId,receivedDateTime,sentDateTime,lastModifiedDateTime,isDraft"
             . '&$filter=' . rawurlencode("lastModifiedDateTime ge $desde")
             . '&$orderby=lastModifiedDateTime%20asc&$top=50';
        $maxFecha = $desde; $guardados = 0;
        while ($url) {
            [$code, $b] = graph('GET', $url);
            if ($code !== 200) throw new RuntimeException("Listar $mb: HTTP $code $b");
            $j = json_decode($b, true);
            foreach ($j['value'] ?? [] as $m) {
                if (!empty($m['lastModifiedDateTime']) && $m['lastModifiedDateTime'] > $maxFecha) $maxFecha = $m['lastModifiedDateTime'];
                if (!empty($m['isDraft'])) continue;
                $id = id_desde_mensaje($m);
                if (!$id) continue;
                $imid = $m['internetMessageId'] ?? $m['id'];
                $s = state()->prepare('SELECT 1 FROM correos WHERE imid=?'); $s->execute([$imid]);
                $ya = $s->fetchColumn(); $s->closeCursor(); // cerrar la lectura: si no, SQLite no deja escribir luego (database is locked)
                if ($ya) continue; // ya guardado desde otro buzón

                [$code, $mime] = graph('GET', "/users/$u/messages/" . rawurlencode($m['id']) . '/$value');
                if ($code !== 200) { logm("WARN no se pudo bajar MIME ($mb): HTTP $code"); continue; }

                $ruta = crear_carpeta_reserva($id); // usa la existente (ID-...) o la crea
                $sub = trim((string)($c['subfolder_mail'] ?? ''), '/');
                $carpeta = $ruta . ($sub !== '' ? "/$sub" : '');
                $archivo = $carpeta . '/' . nombre_archivo($m, $carpeta);
                subir_archivo($archivo, $mime);
                try {
                    [$code, $b] = graph('GET', "/users/$u/messages/" . rawurlencode($m['id']) . '?$select=' . MSG_SELECT);
                    if ($code === 200) guardar_mensaje(json_decode($b, true), $id, $archivo, $mb);
                } catch (Throwable $e) { logm("WARN metadatos $imid: " . $e->getMessage()); }

                state()->prepare('INSERT OR IGNORE INTO correos(imid,id_reserva,archivo,guardado) VALUES(?,?,?,?)')
                       ->execute([$imid, $id, $archivo, date('c')]);
                if (!empty($m['conversationId'])) {
                    state()->prepare('INSERT OR IGNORE INTO conversaciones(conv_id,id_reserva) VALUES(?,?)')
                           ->execute([$m['conversationId'], $id]);
                }
                $guardados++;
            }
            $url = $j['@odata.nextLink'] ?? null;
        }
        // Margen de 10 min para correos que entran con fecha algo anterior (sincronización)
        $nuevo = gmdate('Y-m-d\TH:i:s\Z', max(strtotime($desde), strtotime($maxFecha) - 600));
        kv_set("mail_desde:$mb", $nuevo);
        if ($guardados) logm("$mb: $guardados correo(s) archivado(s)");
    } catch (Throwable $e) {
        logm("ERROR correos $mb: " . $e->getMessage());
    }
}

// Pasar a MySQL (pestaña Correos de Eurosystem) lo nuevo y lo que haya quedado pendiente
try { $n = publicar_pendientes(); if ($n) logm("publicados $n correo(s) para Eurosystem"); }
catch (Throwable $e) { logm('ERROR publicar: ' . $e->getMessage()); }
