<?php
// Carga histórica SOLO DE ÍNDICE: correos de los buzones de operaciones con -E-/-R-<ID>- en el asunto,
// desde una fecha (por defecto 2026-01-01). Guarda en correo_reserva únicamente los metadatos
// (fecha, de, para, cc, asunto, si lleva adjuntos, buzón e id del mensaje). NO copia el correo a OneDrive
// ni guarda el cuerpo: Eurosystem lee el cuerpo del buzón al verlo y copia el .eml a OneDrive solo
// cuando alguien pulsa «Abrir en la aplicación».
// Uso: php indexar_buzones.php [AAAA-MM-DD] [--hasta AAAA-MM-DD]
declare(strict_types=1);
require __DIR__ . '/lib.php';
$lock = lock_or_exit('buzones');
$c = cfg();
$desde = preg_match('/^\d{4}-\d{2}-\d{2}$/', $argv[1] ?? '') ? $argv[1] : '2026-01-01';
$hasta = null;
foreach ($argv as $i => $a) if ($a === '--hasta' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $argv[$i + 1] ?? '')) $hasta = $argv[$i + 1];

$d = dbw();
try { $d->exec('ALTER TABLE correo_reserva ADD COLUMN msg_id VARCHAR(255) NULL'); } catch (PDOException $e) { /* ya existe */ }
$ins = $d->prepare('INSERT IGNORE INTO correo_reserva
    (imid_sha1,id_reserva,buzon,fecha,tipo,de,para,cc,asunto,adjuntos,cuerpo,cuerpo_tipo,archivo,origen,imid,msg_id)
    VALUES (?,?,?,?,?,?,?,?,?,?,NULL,NULL,?,"buzon",?,?)');

function nombre_eml(array $m): string { // igual que archivar_correos.php
    $fecha = gmdate('Ymd-His', strtotime($m['receivedDateTime'] ?? $m['sentDateTime'] ?? 'now'));
    $asunto = preg_replace('/[^\p{L}\p{N} ._-]+/u', '', (string)($m['subject'] ?? ''));
    $asunto = trim(mb_substr(preg_replace('/\s+/', ' ', $asunto), 0, 80));
    $hash = substr(sha1($m['internetMessageId'] ?? $m['id']), 0, 8);
    return "$fecha $asunto [$hash].eml";
}
/** Carpeta donde iría el .eml (la existente de la reserva, o la que se crearía), sin crear nada. */
function carpeta_destino(int $id): string {
    static $cache = [];
    if (isset($cache[$id])) return $cache[$id];
    $base = cfg()['base_path'];
    $ex = carpetas_de_reserva($id);
    if ($ex) return $cache[$id] = "$base/{$ex[0]}";
    $ag = agencia_reserva($id);
    return $cache[$id] = $base . '/' . ($ag !== '' ? "$id-$ag" : (string)$id);
}

$total = 0; $nuevos = 0; $reservas = [];
foreach ($c['mailboxes'] as $mb) {
    $u = rawurlencode($mb);
    $f = "receivedDateTime ge {$desde}T00:00:00Z" . ($hasta ? " and receivedDateTime lt {$hasta}T00:00:00Z" : '');
    $url = "/users/$u/messages?\$select=id,subject,internetMessageId,receivedDateTime,sentDateTime,from,toRecipients,ccRecipients,hasAttachments,isDraft"
         . '&$filter=' . rawurlencode($f) . '&$top=500';
    $n = 0; $nn = 0;
    while ($url) {
        [$code, $b] = graph('GET', $url);
        if ($code !== 200) { logm("ERROR indexar_buzones $mb: HTTP $code " . substr($b, 0, 200)); break; }
        $j = json_decode($b, true);
        foreach ($j['value'] ?? [] as $m) {
            if (!empty($m['isDraft'])) continue;
            if (!preg_match($c['subject_regex'], (string)($m['subject'] ?? ''), $mm)) continue;
            $id = (int)$mm[1]; $n++;
            $imid = $m['internetMessageId'] ?? $m['id'];
            $tipo = preg_match('/-\s*([ER])\s*-\s*\d{4,7}\s*-/i', $m['subject'], $t) ? strtoupper($t[1]) : 'R';
            $fecha = $m['receivedDateTime'] ?? $m['sentDateTime'] ?? null;
            try {
                $ins->execute([sha1($imid), $id, $mb, $fecha ? gmdate('Y-m-d H:i:s', strtotime($fecha)) : null, $tipo,
                    fmt_dir(isset($m['from']) ? [$m['from']] : []), fmt_dir($m['toRecipients'] ?? []), fmt_dir($m['ccRecipients'] ?? []), (string)$m['subject'],
                    !empty($m['hasAttachments']) ? '[{"nombre":"(lleva adjuntos)","tam":0}]' : '[]',
                    carpeta_destino($id) . '/' . nombre_eml($m), $imid, $m['id']]);
                if ($ins->rowCount()) { $nn++; $reservas[$id] = true; }
            } catch (Throwable $e) { logm("WARN indexar_buzones $mb: " . $e->getMessage()); }
        }
        $url = $j['@odata.nextLink'] ?? null;
    }
    $total += $n; $nuevos += $nn;
    logm("indexar_buzones $mb desde $desde: $n con ID, $nn nuevos");
}
logm("indexar_buzones total: $total con ID, $nuevos nuevos en " . count($reservas) . ' reservas');
echo "$total con ID, $nuevos nuevos, " . count($reservas) . " reservas\n";
