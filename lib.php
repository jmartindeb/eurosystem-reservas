<?php
declare(strict_types=1);

function cfg(): array {
    static $c = null;
    if ($c === null) { $c = require __DIR__ . '/config.php'; }
    return $c;
}

function logm(string $msg): void {
    $line = date('Y-m-d H:i:s') . ' ' . $msg . PHP_EOL;
    file_put_contents(cfg()['log_file'], $line, FILE_APPEND | LOCK_EX);
    if (PHP_SAPI === 'cli') { echo $line; }
}

/** Evita que dos ejecuciones del cron se pisen. */
function lock_or_exit(string $name) {
    $fp = fopen(sys_get_temp_dir() . "/archivo-reservas-$name.lock", 'c');
    if (!$fp || !flock($fp, LOCK_EX | LOCK_NB)) { exit(0); }
    return $fp;
}

function state(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;
    $pdo = new PDO('sqlite:' . cfg()['state_db']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec('PRAGMA busy_timeout = 10000');
    $pdo->exec('PRAGMA journal_mode = WAL'); // lectores (Eurosystem) y el cron a la vez
    $pdo->exec('CREATE TABLE IF NOT EXISTS kv (k TEXT PRIMARY KEY, v TEXT)');
    $pdo->exec('CREATE TABLE IF NOT EXISTS carpetas (id_reserva INTEGER PRIMARY KEY, creada TEXT)');
    $pdo->exec('CREATE TABLE IF NOT EXISTS correos (imid TEXT PRIMARY KEY, id_reserva INTEGER, archivo TEXT, guardado TEXT)');
    $pdo->exec('CREATE TABLE IF NOT EXISTS conversaciones (conv_id TEXT PRIMARY KEY, id_reserva INTEGER)');
    // Metadatos y cuerpo de cada correo archivado, para la pestaña "Correos" de Eurosystem
    $pdo->exec('CREATE TABLE IF NOT EXISTS mensajes (imid TEXT PRIMARY KEY, id_reserva INTEGER, buzon TEXT, fecha TEXT,
        tipo TEXT, de TEXT, para TEXT, cc TEXT, asunto TEXT, adjuntos TEXT, cuerpo TEXT, cuerpo_tipo TEXT, archivo TEXT)');
    $pdo->exec('CREATE INDEX IF NOT EXISTS ix_mensajes_reserva ON mensajes(id_reserva, fecha)');
    foreach (['web_eml TEXT', 'web_carpeta TEXT', 'publicado INTEGER DEFAULT 0'] as $col) {
        try { $pdo->exec("ALTER TABLE mensajes ADD COLUMN $col"); } catch (PDOException $e) { /* ya existe */ }
    }
    return $pdo;
}
function kv_get(string $k, ?string $def = null): ?string {
    $s = state()->prepare('SELECT v FROM kv WHERE k=?'); $s->execute([$k]);
    $v = $s->fetchColumn(); $s->closeCursor(); return $v === false ? $def : $v;
}
function kv_set(string $k, string $v): void {
    state()->prepare('INSERT INTO kv(k,v) VALUES(?,?) ON CONFLICT(k) DO UPDATE SET v=excluded.v')->execute([$k, $v]);
}

/* ---------------- Microsoft Graph ---------------- */

function graph_token(): string {
    static $tok = null, $exp = 0;
    if ($tok && time() < $exp - 60) return $tok;
    $c = cfg();
    $ch = curl_init("https://login.microsoftonline.com/{$c['tenant_id']}/oauth2/v2.0/token");
    curl_setopt_array($ch, [
        CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 30,
        CURLOPT_POSTFIELDS => http_build_query([
            'client_id' => $c['client_id'], 'client_secret' => $c['client_secret'],
            'scope' => 'https://graph.microsoft.com/.default', 'grant_type' => 'client_credentials',
        ]),
    ]);
    $r = json_decode((string)curl_exec($ch), true); curl_close($ch);
    if (empty($r['access_token'])) { throw new RuntimeException('Token Graph: ' . ($r['error_description'] ?? 'sin respuesta')); }
    $tok = $r['access_token']; $exp = time() + (int)$r['expires_in'];
    return $tok;
}

/**
 * Llamada a Graph con reintentos ante 429/5xx.
 * @return array [httpCode, body(string)]
 */
function graph(string $method, string $url, $body = null, array $headers = []): array {
    if (strpos($url, 'https://') !== 0) $url = 'https://graph.microsoft.com/v1.0' . $url;
    if (is_array($body)) { $body = json_encode($body); $headers[] = 'Content-Type: application/json'; }
    for ($i = 0; $i < 5; $i++) {
        $ch = curl_init($url);
        $h = array_merge(['Authorization: Bearer ' . graph_token()], $headers);
        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST => $method, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 120,
            CURLOPT_HTTPHEADER => $h, CURLOPT_HEADER => true,
        ]);
        if ($body !== null) curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
        $resp = (string)curl_exec($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $hs = (int)curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        curl_close($ch);
        $rawH = substr($resp, 0, $hs); $rb = substr($resp, $hs);
        if ($code === 429 || $code >= 500 || $code === 0) {
            $wait = preg_match('/Retry-After:\s*(\d+)/i', $rawH, $m) ? (int)$m[1] : (2 ** $i);
            sleep(min($wait, 30)); continue;
        }
        return [$code, $rb];
    }
    return [$code, $rb];
}

function enc_path(string $p): string {
    return implode('/', array_map('rawurlencode', explode('/', trim($p, '/'))));
}

/** Crea una carpeta (y sus padres) en el OneDrive destino. Idempotente. */
function ensure_folder(string $relPath): void {
    static $ok = [];
    $relPath = trim($relPath, '/');
    if (isset($ok[$relPath])) return;
    $user = rawurlencode(cfg()['drive_user']);
    [$code] = graph('GET', "/users/$user/drive/root:/" . enc_path($relPath) . '?$select=id');
    if ($code === 200) { $ok[$relPath] = true; return; }
    $parent = dirname($relPath); $name = basename($relPath);
    if ($parent !== '.' && $parent !== '') ensure_folder($parent);
    $url = ($parent === '.' || $parent === '')
        ? "/users/$user/drive/root/children"
        : "/users/$user/drive/root:/" . enc_path($parent) . ':/children';
    [$code, $b] = graph('POST', $url, ['name' => $name, 'folder' => new stdClass(), '@microsoft.graph.conflictBehavior' => 'fail']);
    if ($code !== 201 && $code !== 409) throw new RuntimeException("Crear carpeta $relPath: HTTP $code $b");
    $ok[$relPath] = true;
}

function db(): PDO {
    static $db = null;
    if (!$db) {
        $c = cfg();
        $db = new PDO($c['db_dsn'], $c['db_user'], $c['db_pass'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    }
    return $db;
}

/** Nombre de la agencia de la reserva, para nombrar carpetas nuevas como "ID-AGENCIA". */
function agencia_reserva(int $id): string {
    try {
        $s = db()->prepare('SELECT c.nombre_cliente FROM reserva r LEFT JOIN cliente c ON c.id_cliente = r.id_cliente_reserva WHERE r.id_reserva = ?');
        $s->execute([$id]);
        $n = (string)$s->fetchColumn();
    } catch (Throwable $e) { $n = ''; }
    $n = preg_replace('~[\\\\/:*?"<>|#%]+~', ' ', (string)$n);           // caracteres no válidos en OneDrive
    return trim(mb_substr(preg_replace('/\s+/', ' ', $n), 0, 60), ' .');
}

/** Lista (con caché por ejecución) los nombres de las carpetas dentro de RESERVAS. */
function carpetas_existentes(bool $refrescar = false): array {
    static $nombres = null;
    if ($nombres !== null && !$refrescar) return $nombres;
    $u = rawurlencode(cfg()['drive_user']);
    $url = "/users/$u/drive/root:/" . enc_path(cfg()['base_path']) . ':/children?$select=name,folder&$top=999';
    $nombres = [];
    while ($url) {
        [$code, $b] = graph('GET', $url);
        if ($code !== 200) throw new RuntimeException("Listar RESERVAS: HTTP $code $b");
        $j = json_decode($b, true);
        foreach ($j['value'] ?? [] as $it) if (isset($it['folder'])) $nombres[] = $it['name'];
        $url = $j['@odata.nextLink'] ?? null;
    }
    return $nombres;
}

/** Carpeta de agrupación de reservas antiguas, p. ej. "31601-31700". Devuelve [desde, hasta] o null. */
function rango_carpeta(string $n): ?array {
    return preg_match('/^(\d+)\s*-\s*(\d+)$/', trim($n), $m) && (int)$m[1] < (int)$m[2] ? [(int)$m[1], (int)$m[2]] : null;
}

/** Subcarpetas de una carpeta de rango (con caché por ejecución). */
function subcarpetas(string $rel): array {
    static $cache = [];
    if (isset($cache[$rel])) return $cache[$rel];
    $u = rawurlencode(cfg()['drive_user']);
    $url = "/users/$u/drive/root:/" . enc_path(cfg()['base_path'] . "/$rel") . ':/children?$select=name,folder&$top=999';
    $out = [];
    while ($url) {
        [$code, $b] = graph('GET', $url);
        if ($code !== 200) throw new RuntimeException("Listar $rel: HTTP $code");
        $j = json_decode($b, true);
        foreach ($j['value'] ?? [] as $it) if (isset($it['folder'])) $out[] = $it['name'];
        $url = $j['@odata.nextLink'] ?? null;
    }
    return $cache[$rel] = $out;
}

/**
 * Carpetas de la reserva, relativas a RESERVAS: las que empiezan por el ID (57882, 57882-ALGO...),
 * sin confundir 57882 con 578821. Las reservas antiguas pueden estar dentro de una carpeta de
 * rango ("31601-31700/31655-MT BOSQUE"); esas carpetas de rango nunca cuentan como reserva.
 */
function carpetas_de_reserva(int $id): array {
    $ordenar = function (array $r) use ($id): array {
        natcasesort($r);
        // Preferir las que tienen descripción (las creadas por el equipo) antes que la que es sólo el número
        usort($r, function ($a, $b) use ($id) {
            return ((basename($a) === (string)$id) <=> (basename($b) === (string)$id)) ?: strnatcasecmp($a, $b);
        });
        return array_values($r);
    };
    $todas = carpetas_existentes();
    $r = array_filter(preg_grep('/^' . $id . '(?!\d)/', $todas), function ($n) { return rango_carpeta($n) === null; });
    if ($r) return $ordenar($r);
    foreach ($todas as $n) {
        $rg = rango_carpeta($n);
        if (!$rg || $id < $rg[0] || $id > $rg[1]) continue;
        $sub = preg_grep('/^' . $id . '(?!\d)/', subcarpetas($n));
        if ($sub) return $ordenar(array_map(function ($x) use ($n) { return "$n/$x"; }, $sub));
    }
    return [];
}

/**
 * Ruta de la carpeta de la reserva. Si ya existe una que empiece por el ID, se usa esa
 * (aunque el equipo la haya renombrado). Si no, se crea como "ID-AGENCIA".
 */
function carpeta_reserva(int $id): string {
    $base = cfg()['base_path'];
    $ex = carpetas_de_reserva($id);
    if ($ex) return $base . '/' . $ex[0];
    $ag = agencia_reserva($id);
    $nombre = $ag !== '' ? "$id-$ag" : (string)$id;
    ensure_folder("$base/$nombre");
    carpetas_existentes(true);
    return "$base/$nombre";
}

function crear_carpeta_reserva(int $id): string {
    $ruta = carpeta_reserva($id);
    $sub = trim((string)(cfg()['subfolder_mail'] ?? ''), '/');
    if ($sub !== '') ensure_folder($ruta . '/' . $sub);
    state()->prepare('INSERT OR IGNORE INTO carpetas(id_reserva, creada) VALUES(?, ?)')->execute([$id, date('c')]);
    return $ruta;
}

/** Sube un archivo (<= 250 MB) por subida simple; si es mayor, usa sesión de carga. */
function subir_archivo(string $relPath, string $contenido): void {
    $user = rawurlencode(cfg()['drive_user']);
    $p = enc_path($relPath);
    if (strlen($contenido) <= 4 * 1024 * 1024) {
        [$code, $b] = graph('PUT', "/users/$user/drive/root:/$p:/content?@microsoft.graph.conflictBehavior=replace",
            $contenido, ['Content-Type: application/octet-stream']);
        if ($code !== 200 && $code !== 201) throw new RuntimeException("Subir $relPath: HTTP $code $b");
        return;
    }
    [$code, $b] = graph('POST', "/users/$user/drive/root:/$p:/createUploadSession",
        ['item' => ['@microsoft.graph.conflictBehavior' => 'replace']]);
    $up = json_decode($b, true)['uploadUrl'] ?? null;
    if (!$up) throw new RuntimeException("Sesión de carga $relPath: HTTP $code $b");
    $size = strlen($contenido); $chunk = 320 * 1024 * 20; // múltiplo de 320 KiB
    for ($off = 0; $off < $size; $off += $chunk) {
        $part = substr($contenido, $off, $chunk); $end = $off + strlen($part) - 1;
        $ch = curl_init($up);
        curl_setopt_array($ch, [CURLOPT_CUSTOMREQUEST => 'PUT', CURLOPT_RETURNTRANSFER => true, CURLOPT_POSTFIELDS => $part,
            CURLOPT_HTTPHEADER => ["Content-Range: bytes $off-$end/$size", 'Content-Length: ' . strlen($part)], CURLOPT_TIMEOUT => 300]);
        curl_exec($ch); $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE); curl_close($ch);
        if (!in_array($code, [200, 201, 202], true)) throw new RuntimeException("Carga por partes $relPath: HTTP $code");
    }
}

/* ---------------- Metadatos para la pestaña Correos ---------------- */

const MSG_SELECT = 'id,subject,internetMessageId,conversationId,receivedDateTime,sentDateTime,from,toRecipients,ccRecipients,hasAttachments,body';

function fmt_dir($r): string {
    $out = [];
    foreach ((array)$r as $x) {
        $e = $x['emailAddress'] ?? []; $n = trim((string)($e['name'] ?? '')); $a = (string)($e['address'] ?? '');
        $out[] = ($n !== '' && strcasecmp($n, $a) !== 0) ? "$n <$a>" : $a;
    }
    return implode('; ', $out);
}

/** Guarda en SQLite de qué va el correo (para listarlo sin abrir el .eml). $m debe traer MSG_SELECT. */
function guardar_mensaje(array $m, int $id, string $archivo, string $mb): void {
    $u = rawurlencode($mb);
    $de = isset($m['from']) ? fmt_dir([$m['from']]) : '';
    if (preg_match('/-\s*([ER])\s*-\s*\d{4,7}\s*-/i', (string)($m['subject'] ?? ''), $t)) {
        $tipo = strtoupper($t[1]);
    } else {
        $tipo = stripos($de, '@eurolatina.com.ec') !== false ? 'E' : 'R';
    }
    $adj = [];
    if (!empty($m['hasAttachments'])) {
        [$code, $b] = graph('GET', "/users/$u/messages/" . rawurlencode($m['id']) . '/attachments?$select=name,size,contentType,isInline');
        if ($code === 200) {
            foreach (json_decode($b, true)['value'] ?? [] as $a) {
                if (!empty($a['isInline'])) continue;
                $adj[] = ['nombre' => $a['name'] ?? '', 'tam' => (int)($a['size'] ?? 0), 'tipo' => $a['contentType'] ?? ''];
            }
        }
    }
    state()->prepare('INSERT OR REPLACE INTO mensajes(imid,id_reserva,buzon,fecha,tipo,de,para,cc,asunto,adjuntos,cuerpo,cuerpo_tipo,archivo)
                      VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?)')->execute([
        $m['internetMessageId'] ?? $m['id'], $id, $mb,
        $m['receivedDateTime'] ?? $m['sentDateTime'] ?? null, $tipo, $de,
        fmt_dir($m['toRecipients'] ?? []), fmt_dir($m['ccRecipients'] ?? []),
        (string)($m['subject'] ?? ''), json_encode($adj, JSON_UNESCAPED_UNICODE),
        (string)($m['body']['content'] ?? ''), strtolower((string)($m['body']['contentType'] ?? 'text')), $archivo,
    ]);
}

/** Datos de un elemento del OneDrive destino (webUrl y, si es archivo, @microsoft.graph.downloadUrl). */
function item_drive(string $relPath): ?array {
    $user = rawurlencode(cfg()['drive_user']);
    [$code, $b] = graph('GET', "/users/$user/drive/root:/" . enc_path($relPath));
    return $code === 200 ? json_decode($b, true) : null;
}

/* ---------------- Publicación para Eurosystem (MySQL) ----------------
 * La web de Eurosystem corre como otro usuario de Apache y no puede leer esta carpeta,
 * así que los metadatos se copian a la base eurolatina_correos (tabla correo_reserva),
 * que el usuario MySQL de Eurosystem puede leer (solo SELECT).
 * La contraseña del usuario de escritura está en config_correos.php (600), generada en el servidor.
 */
function dbw(): PDO {
    static $db = null;
    if (!$db) {
        $c = array_merge(['dbw_dsn' => 'mysql:host=localhost;dbname=eurolatina_correos;charset=utf8mb4',
                          'dbw_user' => 'eurolatina_correos'], require __DIR__ . '/config_correos.php');
        $db = new PDO($c['dbw_dsn'], $c['dbw_user'], $c['dbw_pass'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $db->exec("CREATE TABLE IF NOT EXISTS correo_reserva (
            id INT AUTO_INCREMENT PRIMARY KEY,
            imid_sha1 CHAR(40) NOT NULL UNIQUE,
            id_reserva INT NOT NULL,
            buzon VARCHAR(120), fecha DATETIME NULL, tipo CHAR(1),
            de TEXT, para TEXT, cc TEXT, asunto TEXT, adjuntos TEXT,
            cuerpo MEDIUMTEXT, cuerpo_tipo VARCHAR(10),
            archivo TEXT, web_eml TEXT, web_carpeta TEXT, imid VARCHAR(512) NULL,
            KEY ix_reserva (id_reserva, fecha)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        // Message-ID sin cifrar: Eurosystem lo usa para abrir el correo en Outlook web
        try { $db->exec('ALTER TABLE correo_reserva ADD COLUMN imid VARCHAR(512) NULL'); } catch (PDOException $e) { /* ya existe */ }
    }
    return $db;
}

/** Copia a MySQL los mensajes aún no publicados (con enlaces de OneDrive). Devuelve cuántos. */
function publicar_pendientes(int $max = 500): int {
    $rows = state()->query("SELECT rowid AS rid, * FROM mensajes WHERE publicado = 0 LIMIT $max")->fetchAll(PDO::FETCH_ASSOC);
    $ins = dbw()->prepare('INSERT INTO correo_reserva (imid_sha1,id_reserva,buzon,fecha,tipo,de,para,cc,asunto,adjuntos,cuerpo,cuerpo_tipo,archivo,web_eml,web_carpeta,imid)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
        ON DUPLICATE KEY UPDATE id_reserva=VALUES(id_reserva), archivo=VALUES(archivo), web_eml=VALUES(web_eml), web_carpeta=VALUES(web_carpeta), imid=VALUES(imid)');
    $n = 0;
    foreach ($rows as $r) {
        try {
            $webEml = $r['web_eml'] ?: (item_drive($r['archivo'])['webUrl'] ?? null);
            $niveles = cfg()['subfolder_mail'] !== '' ? 2 : 1; // carpeta de la reserva (con o sin subcarpeta de correos)
            $webCar = $r['web_carpeta'] ?: (item_drive(dirname($r['archivo'], $niveles))['webUrl'] ?? null);
            $fecha = $r['fecha'] ? gmdate('Y-m-d H:i:s', strtotime($r['fecha'])) : null; // UTC
            $ins->execute([sha1($r['imid']), $r['id_reserva'], $r['buzon'], $fecha, $r['tipo'], $r['de'], $r['para'], $r['cc'],
                           $r['asunto'], $r['adjuntos'], $r['cuerpo'], $r['cuerpo_tipo'], $r['archivo'], $webEml, $webCar, $r['imid']]);
            state()->prepare('UPDATE mensajes SET web_eml=?, web_carpeta=?, publicado=1 WHERE rowid=?')->execute([$webEml, $webCar, $r['rid']]);
            $n++;
        } catch (Throwable $e) {
            logm('WARN publicar ' . $r['imid'] . ': ' . $e->getMessage());
        }
    }
    return $n;
}
