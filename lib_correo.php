<?php
// Lectura de correos guardados como archivo: .eml (MIME) y .msg (Outlook, formato OLE/CFB).
// Sin dependencias externas. Devuelven:
// ['imid','asunto','de','para','cc','fecha'(ISO UTC|null),'cuerpo','cuerpo_tipo'(html|text),'adjuntos'=>[['nombre','tam']]]
declare(strict_types=1);

/* ======================= .eml ======================= */

function eml_dec_header(string $v): string {
    $v = preg_replace('/\r?\n[ \t]+/', ' ', $v);
    $r = @iconv_mime_decode($v, ICONV_MIME_DECODE_CONTINUE_ON_ERROR, 'UTF-8');
    return trim($r !== false ? $r : $v);
}

function eml_split(string $raw): array {
    $p = preg_split('/\r?\n\r?\n/', $raw, 2);
    $hdrTxt = $p[0]; $body = $p[1] ?? '';
    $h = [];
    foreach (preg_split('/\r?\n(?![ \t])/', $hdrTxt) as $line) {
        if (!preg_match('/^([^:\s]+):\s*(.*)$/s', $line, $m)) continue;
        $k = strtolower($m[1]);
        if (!isset($h[$k])) $h[$k] = $m[2];
    }
    return [$h, $body];
}

function eml_param(string $hv, string $name): ?string {
    if (preg_match('/' . $name . '\*?=\s*(?:"([^"]*)"|([^;\s]+))/i', $hv, $m)) {
        $v = $m[1] !== '' ? $m[1] : $m[2];
        if (preg_match("/^([\w-]+)''(.*)$/", $v, $mm)) $v = @iconv($mm[1], 'UTF-8//IGNORE', rawurldecode($mm[2])) ?: rawurldecode($mm[2]);
        return eml_dec_header($v);
    }
    return null;
}

function eml_decode_body(string $b, string $enc, ?string $charset): string {
    $enc = strtolower(trim($enc));
    if ($enc === 'base64') $b = (string)base64_decode(preg_replace('/\s+/', '', $b));
    elseif ($enc === 'quoted-printable') $b = quoted_printable_decode($b);
    if ($charset && strcasecmp($charset, 'utf-8') !== 0) {
        $c = @iconv($charset, 'UTF-8//IGNORE', $b); if ($c !== false) $b = $c;
    }
    return $b;
}

function eml_walk(array $h, string $body, array &$out): void {
    $ct = $h['content-type'] ?? 'text/plain';
    $type = strtolower(trim(explode(';', $ct)[0]));
    $disp = strtolower($h['content-disposition'] ?? '');
    $fname = eml_param($h['content-disposition'] ?? '', 'filename') ?? eml_param($ct, 'name');
    if (strpos($type, 'multipart/') === 0) {
        $bd = eml_param($ct, 'boundary');
        if (!$bd) return;
        $parts = explode('--' . $bd, $body);
        array_shift($parts);
        foreach ($parts as $part) {
            if (strpos($part, '--') === 0) break;
            [$ph, $pb] = eml_split(ltrim($part, "\r\n"));
            eml_walk($ph, $pb, $out);
        }
        return;
    }
    $isAtt = $fname !== null && (strpos($disp, 'attachment') === 0 || ($type !== 'text/plain' && $type !== 'text/html'));
    if ($isAtt) {
        if (strpos($disp, 'inline') === 0 && strpos($type, 'image/') === 0 && isset($h['content-id'])) return; // imagen de firma
        $enc = strtolower(trim($h['content-transfer-encoding'] ?? ''));
        $tam = $enc === 'base64' ? (int)(strlen(preg_replace('/\s+/', '', $body)) * 3 / 4) : strlen($body);
        $out['adjuntos'][] = ['nombre' => $fname, 'tam' => $tam];
        return;
    }
    if ($type === 'text/html' && $out['html'] === null) {
        $out['html'] = eml_decode_body($body, $h['content-transfer-encoding'] ?? '', eml_param($ct, 'charset'));
    } elseif ($type === 'text/plain' && $out['text'] === null) {
        $out['text'] = eml_decode_body($body, $h['content-transfer-encoding'] ?? '', eml_param($ct, 'charset'));
    } elseif ($type === 'message/rfc822') {
        $out['adjuntos'][] = ['nombre' => $fname ?? 'mensaje adjunto.eml', 'tam' => strlen($body)];
    }
}

function parse_eml(string $raw): array {
    [$h, $body] = eml_split($raw);
    $o = ['html' => null, 'text' => null, 'adjuntos' => []];
    eml_walk($h, $body, $o);
    $fecha = null;
    if (!empty($h['date']) && ($t = strtotime(preg_replace('/^\s*[A-Za-z]{3},\s*/', '', eml_dec_header($h['date'])))) !== false) $fecha = gmdate('Y-m-d\TH:i:s\Z', $t);
    return [
        'imid' => trim($h['message-id'] ?? '') ?: null,
        'asunto' => eml_dec_header($h['subject'] ?? ''),
        'de' => eml_dec_header($h['from'] ?? ''),
        'para' => eml_dec_header($h['to'] ?? ''),
        'cc' => eml_dec_header($h['cc'] ?? ''),
        'fecha' => $fecha,
        'cuerpo' => $o['html'] ?? (string)$o['text'],
        'cuerpo_tipo' => $o['html'] !== null ? 'html' : 'text',
        'adjuntos' => $o['adjuntos'],
    ];
}

/* ======================= .msg (CFB) ======================= */

final class Cfb {
    private string $d; private int $ss; private int $mss = 64; private array $fat = []; private array $mfat = [];
    public array $dir = []; private string $ministream = '';
    public function __construct(string $data) {
        if (substr($data, 0, 8) !== "\xD0\xCF\x11\xE0\xA1\xB1\x1A\xE1") throw new RuntimeException('no es .msg (CFB)');
        $this->d = $data;
        $this->ss = 1 << unpack('v', substr($data, 30, 2))[1];
        $h = unpack('VnFat/VdirStart/Vx/Vcutoff/VminiFatStart/VnMini/VdifatStart/VnDifat', substr($data, 44, 32));
        $difat = array_values(unpack('V109', substr($data, 76, 436)));
        $next = $h['difatStart'];
        for ($i = 0; $i < $h['nDifat'] && $next < 0xFFFFFFFA; $i++) {
            $s = $this->sector($next);
            $vals = array_values(unpack('V' . ($this->ss / 4), $s));
            $next = array_pop($vals);
            $difat = array_merge($difat, $vals);
        }
        foreach ($difat as $k => $sec) {
            if ($k >= $h['nFat'] || $sec >= 0xFFFFFFFA) continue;
            $this->fat = array_merge($this->fat, array_values(unpack('V' . ($this->ss / 4), $this->sector($sec))));
        }
        $dirData = $this->chain($h['dirStart']);
        for ($o = 0; $o + 128 <= strlen($dirData); $o += 128) {
            $e = substr($dirData, $o, 128);
            $nl = unpack('v', substr($e, 64, 2))[1];
            $name = $nl > 2 ? (string)@iconv('UTF-16LE', 'UTF-8', substr($e, 0, $nl - 2)) : '';
            $u = unpack('Ctype/Ccolor/Vleft/Vright/Vchild', substr($e, 66, 14));
            $start = unpack('V', substr($e, 116, 4))[1];
            $size = unpack('V', substr($e, 120, 4))[1];
            $this->dir[] = ['name' => $name, 'type' => $u['type'], 'left' => $u['left'], 'right' => $u['right'],
                            'child' => $u['child'], 'start' => $start, 'size' => $size];
        }
        if ($h['nMini'] > 0) $this->mfat = array_values(unpack('V*', $this->chain($h['miniFatStart'])));
        $root = $this->dir[0];
        $this->ministream = $this->chain($root['start']);
    }
    private function sector(int $n): string { return substr($this->d, ($n + 1) * $this->ss, $this->ss); }
    private function chain(int $start, ?int $size = null): string {
        $out = ''; $n = $start; $guard = 0;
        while ($n < 0xFFFFFFFA && $guard++ < 1000000) { $out .= $this->sector($n); $n = $this->fat[$n] ?? 0xFFFFFFFE; }
        return $size === null ? $out : substr($out, 0, $size);
    }
    private function minichain(int $start, int $size): string {
        $out = ''; $n = $start; $guard = 0;
        while ($n < 0xFFFFFFFA && $guard++ < 1000000) { $out .= substr($this->ministream, $n * $this->mss, $this->mss); $n = $this->mfat[$n] ?? 0xFFFFFFFE; }
        return substr($out, 0, $size);
    }
    public function stream(int $i): string {
        $e = $this->dir[$i];
        return $e['size'] < 4096 ? $this->minichain($e['start'], $e['size']) : $this->chain($e['start'], $e['size']);
    }
    /** Hijos directos de una entrada (recorre el árbol rojo-negro). */
    public function children(int $i): array {
        $out = []; $stack = [$this->dir[$i]['child']];
        while ($stack) {
            $n = array_pop($stack);
            if ($n === 0xFFFFFFFF || !isset($this->dir[$n])) continue;
            $out[$this->dir[$n]['name']] = $n;
            $stack[] = $this->dir[$n]['left']; $stack[] = $this->dir[$n]['right'];
        }
        return $out;
    }
}

function msg_props(Cfb $c, int $node, bool $top): array {
    $p = [];
    foreach ($c->children($node) as $name => $i) {
        if (preg_match('/^__substg1\.0_([0-9A-F]{4})([0-9A-F]{4})$/i', $name, $m)) {
            $tag = strtoupper($m[1]); $t = strtoupper($m[2]); $raw = $c->stream($i);
            if ($t === '001F') $p[$tag] = rtrim((string)@iconv('UTF-16LE', 'UTF-8//IGNORE', $raw), "\0");
            elseif ($t === '001E') $p[$tag] = rtrim((string)@iconv('Windows-1252', 'UTF-8//IGNORE', $raw), "\0");
            elseif ($t === '0102') $p[$tag] = $raw;
        } elseif ($name === '__properties_version1.0') {
            $raw = $c->stream($i);
            for ($o = $top ? 32 : 8; $o + 16 <= strlen($raw); $o += 16) {
                $tagType = unpack('V', substr($raw, $o, 4))[1];
                $tag = sprintf('%04X', $tagType >> 16); $type = $tagType & 0xFFFF;
                if ($type === 0x0040) { // FILETIME
                    $lo = unpack('V', substr($raw, $o + 8, 4))[1]; $hi = unpack('V', substr($raw, $o + 12, 4))[1];
                    $p["T$tag"] = (int)((($hi * 4294967296) + $lo) / 10000000 - 11644473600);
                } elseif ($type === 0x0003) {
                    $p["I$tag"] = unpack('V', substr($raw, $o + 8, 4))[1];
                }
            }
        }
    }
    return $p;
}

function parse_msg(string $bin): array {
    $c = new Cfb($bin);
    $p = msg_props($c, 0, true);
    $adj = [];
    foreach ($c->children(0) as $name => $i) {
        if (strpos($name, '__attach_version1.0_') !== 0) continue;
        $a = msg_props($c, $i, false);
        $n = $a['3707'] ?? $a['3704'] ?? $a['3001'] ?? 'adjunto';
        // imágenes de firma / incrustadas en el texto (tienen Content-ID)
        if (!empty($a['3712']) && (stripos($a['370E'] ?? '', 'image/') === 0 || preg_match('/\.(png|jpe?g|gif|bmp)$/i', $n))) continue;
        if (preg_match('/^image\d{3}\.(png|jpe?g|gif)$/i', $n)) continue;
        $adj[] = ['nombre' => $n, 'tam' => (int)($a['I0E20'] ?? strlen($a['3701'] ?? ''))];
    }
    $html = null;
    if (isset($p['1013'])) {
        $html = $p['1013'];
        if (preg_match('/charset=["\']?([\w-]+)/i', substr($html, 0, 2000), $m) && strcasecmp($m[1], 'utf-8') !== 0) {
            $x = @iconv($m[1], 'UTF-8//IGNORE', $html); if ($x !== false) $html = $x;
        }
    }
    $fromAddr = $p['5D01'] ?? $p['0C1F'] ?? $p['0065'] ?? '';
    if (stripos($fromAddr, '/o=') === 0) $fromAddr = $p['5D02'] ?? $p['5D01'] ?? ''; // dirección interna de Exchange
    $fromName = $p['0C1A'] ?? $p['0042'] ?? '';
    $de = $fromName && $fromAddr && strcasecmp($fromName, $fromAddr) ? "$fromName <$fromAddr>" : ($fromAddr ?: $fromName);
    $t = $p['T0E06'] ?? $p['T0039'] ?? null;
    return [
        'imid' => trim($p['1035'] ?? '') ?: null,
        'asunto' => $p['0037'] ?? '',
        'de' => $de,
        'para' => $p['0E04'] ?? '',
        'cc' => $p['0E03'] ?? '',
        'fecha' => $t ? gmdate('Y-m-d\TH:i:s\Z', $t) : null,
        'cuerpo' => $html ?? ($p['1000'] ?? ''),
        'cuerpo_tipo' => $html !== null ? 'html' : 'text',
        'adjuntos' => $adj,
    ];
}

function parse_correo(string $nombre, string $bin): array {
    return strtolower(pathinfo($nombre, PATHINFO_EXTENSION)) === 'msg' ? parse_msg($bin) : parse_eml($bin);
}
