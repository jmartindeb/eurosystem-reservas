<?php
// Una sola vez: completa la tabla `mensajes` con los correos que se archivaron antes de que existiera.
// Uso: php rellenar_mensajes.php
declare(strict_types=1);
require __DIR__ . '/lib.php';
$lock = lock_or_exit('correos'); // no coincidir con el cron de correos
$c = cfg();
$pend = state()->query('SELECT c.imid, c.id_reserva, c.archivo FROM correos c
                        LEFT JOIN mensajes m ON m.imid = c.imid WHERE m.imid IS NULL')->fetchAll(PDO::FETCH_ASSOC);
$ok = 0; $no = 0;
foreach ($pend as $p) {
    $hecho = false;
    foreach ($c['mailboxes'] as $mb) {
        $u = rawurlencode($mb);
        $f = "internetMessageId eq '" . str_replace("'", "''", $p['imid']) . "'";
        [$code, $b] = graph('GET', "/users/$u/messages?\$filter=" . rawurlencode($f) . '&$select=' . MSG_SELECT . '&$top=1');
        $v = $code === 200 ? (json_decode($b, true)['value'] ?? []) : [];
        if ($v) { guardar_mensaje($v[0], (int)$p['id_reserva'], $p['archivo'], $mb); $hecho = true; break; }
    }
    $hecho ? $ok++ : $no++;
}
logm("rellenar_mensajes: $ok completados, $no no encontrados, de " . count($pend));
logm("rellenar_mensajes: publicados " . publicar_pendientes(5000) . " en MySQL");
