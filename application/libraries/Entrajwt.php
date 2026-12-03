<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Valida tokens de acceso de Microsoft Entra ID (RS256) sin dependencias externas.
 * Compatible con PHP 7.2.
 *
 * Comprueba: firma con las claves públicas del tenant (JWKS, en caché 24 h), algoritmo RS256,
 * emisor (v1 o v2) del tenant, audiencia (la app del complemento), caducidad y el scope pedido.
 */
class Entrajwt
{
    const JWKS_TTL = 86400;
    const MARGEN = 120; // segundos de tolerancia de reloj

    private $tenant;
    private $audiences;
    private $scope;
    private $cacheFile;
    public $error = '';

    public function __construct($params = array())
    {
        $this->tenant = isset($params['tenant_id']) ? $params['tenant_id'] : '';
        $this->audiences = isset($params['audiences']) ? (array) $params['audiences'] : array();
        $this->scope = isset($params['scope']) ? $params['scope'] : '';
        $this->cacheFile = (defined('APPPATH') ? APPPATH . 'cache/' : sys_get_temp_dir() . '/')
            . 'entra_jwks_' . preg_replace('/[^a-z0-9-]/i', '', $this->tenant) . '.json';
    }

    /** Devuelve los claims si el token es válido; si no, null y $this->error explica el motivo. */
    public function validar($jwt)
    {
        $partes = explode('.', (string) $jwt);
        if (count($partes) !== 3) { return $this->falla('token mal formado'); }
        $header = json_decode(self::b64($partes[0]), true);
        $claims = json_decode(self::b64($partes[1]), true);
        $firma = self::b64($partes[2]);
        if (!is_array($header) || !is_array($claims) || $firma === '') { return $this->falla('token ilegible'); }
        if (!isset($header['alg']) || $header['alg'] !== 'RS256' || empty($header['kid'])) {
            return $this->falla('algoritmo no admitido');
        }

        $pem = $this->clave($header['kid']);
        if (!$pem) { return $this->falla('clave de firma desconocida'); }
        $ok = openssl_verify($partes[0] . '.' . $partes[1], $firma, $pem, OPENSSL_ALGO_SHA256);
        if ($ok !== 1) { return $this->falla('firma no válida'); }

        $ahora = time();
        if (empty($claims['exp']) || $claims['exp'] + self::MARGEN < $ahora) { return $this->falla('token caducado'); }
        if (!empty($claims['nbf']) && $claims['nbf'] - self::MARGEN > $ahora) { return $this->falla('token aún no válido'); }
        if (empty($claims['tid']) || strcasecmp($claims['tid'], $this->tenant) !== 0) { return $this->falla('tenant no autorizado'); }

        $emisores = array(
            'https://login.microsoftonline.com/' . $this->tenant . '/v2.0',
            'https://sts.windows.net/' . $this->tenant . '/',
        );
        if (empty($claims['iss']) || !in_array($claims['iss'], $emisores, true)) { return $this->falla('emisor no válido'); }
        if (empty($claims['aud']) || !in_array($claims['aud'], $this->audiences, true)) { return $this->falla('audiencia no válida'); }

        if ($this->scope !== '') {
            $scopes = isset($claims['scp']) ? explode(' ', $claims['scp']) : array();
            if (!in_array($this->scope, $scopes, true)) { return $this->falla('falta el permiso ' . $this->scope); }
        }
        return $claims;
    }

    private function falla($msg)
    {
        $this->error = $msg;
        return null;
    }

    private static function b64($s)
    {
        $s = strtr($s, '-_', '+/');
        $pad = strlen($s) % 4;
        if ($pad) { $s .= str_repeat('=', 4 - $pad); }
        $r = base64_decode($s, true);
        return $r === false ? '' : $r;
    }

    /** PEM de la clave pública con ese kid. Si no está en caché, vuelve a descargar las claves (rotación). */
    private function clave($kid)
    {
        $jwks = $this->jwks(false);
        if (!isset($jwks[$kid])) { $jwks = $this->jwks(true); }
        return isset($jwks[$kid]) ? $jwks[$kid] : null;
    }

    private function jwks($forzar)
    {
        if (!$forzar && is_file($this->cacheFile) && filemtime($this->cacheFile) > time() - self::JWKS_TTL) {
            $c = json_decode((string) @file_get_contents($this->cacheFile), true);
            if (is_array($c)) { return $c; }
        }
        // Evita descargar más de una vez por minuto si llega un kid desconocido (token falso).
        if ($forzar && is_file($this->cacheFile) && filemtime($this->cacheFile) > time() - 60) {
            $c = json_decode((string) @file_get_contents($this->cacheFile), true);
            return is_array($c) ? $c : array();
        }
        $url = 'https://login.microsoftonline.com/' . rawurlencode($this->tenant) . '/discovery/v2.0/keys';
        $ch = curl_init($url);
        curl_setopt_array($ch, array(CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 10, CURLOPT_CONNECTTIMEOUT => 5));
        $body = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        $data = $code === 200 ? json_decode($body, true) : null;
        if (!is_array($data) || empty($data['keys'])) {
            // Si Microsoft no responde, seguimos con la caché que hubiera.
            $c = is_file($this->cacheFile) ? json_decode((string) @file_get_contents($this->cacheFile), true) : null;
            return is_array($c) ? $c : array();
        }
        $out = array();
        foreach ($data['keys'] as $k) {
            if (empty($k['kid']) || empty($k['x5c'][0])) { continue; }
            $out[$k['kid']] = "-----BEGIN CERTIFICATE-----\n" . chunk_split($k['x5c'][0], 64, "\n") . "-----END CERTIFICATE-----\n";
        }
        @file_put_contents($this->cacheFile, json_encode($out), LOCK_EX);
        return $out;
    }
}
