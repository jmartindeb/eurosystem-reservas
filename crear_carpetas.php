<?php
// Cron: */2 * * * * php /home/eurolatina/archivo-reservas/crear_carpetas.php >/dev/null 2>&1
// Crea RESERVAS/<ID>-AGENCIA en el OneDrive de Pastora para cada reserva nueva de Eurosystem.
declare(strict_types=1);
require __DIR__ . '/lib.php';
$lock = lock_or_exit('carpetas');
$c = cfg();

try {
    $db = db();
    $ultimo = kv_get('ultimo_id_reserva');
    if ($ultimo === null) {
        // Primera ejecución: arrancar desde id_inicial, o desde la última reserva existente si es null
        $ultimo = $c['id_inicial'] !== null
            ? (int)$c['id_inicial'] - 1
            : (int)$db->query('SELECT COALESCE(MAX(id_reserva),0) FROM reserva')->fetchColumn();
        kv_set('ultimo_id_reserva', (string)$ultimo);
        logm("Inicio: se procesarán reservas con ID > $ultimo");
    }
    $ultimo = (int)$ultimo;

    // Se recorren todos los IDs nuevos; sólo se crea carpeta si el formato está en la lista.
    $st = $db->prepare('SELECT id_reserva, formato_reserva FROM reserva WHERE id_reserva > ? ORDER BY id_reserva LIMIT 200');
    $st->execute([$ultimo]);
    foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r) {
        $id = (int)$r['id_reserva'];
        if (in_array(strtoupper(trim((string)$r['formato_reserva'])), $c['formatos'], true)) {
            $ruta = crear_carpeta_reserva($id);
            logm("Carpeta lista: $ruta ({$r['formato_reserva']})");
        }
        kv_set('ultimo_id_reserva', (string)$id);
    }
} catch (Throwable $e) {
    logm('ERROR carpetas: ' . $e->getMessage());
    exit(1);
}
