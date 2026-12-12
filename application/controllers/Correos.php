<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Pestaña "Correos" de la reserva.
 * El archivador (/home/eurolatina/archivo-reservas, cron) guarda cada correo como .eml en la
 * carpeta OneDrive de la reserva y publica sus metadatos en eurolatina_correos.correo_reserva.
 * Aquí solo se leen (el usuario MySQL de Eurosystem tiene SELECT sobre esa base).
 */
class Correos extends CI_Controller
{
    const TABLA = 'eurolatina_correos.correo_reserva';

    function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('id')) {
            redirect('login');
        }
    }

    public function index()
    {
        $id = (int) $this->input->get('idReserva');
        $this->load->model('classreserva');
        $r = $this->classreserva->verUnico($id);
        $datos = array('reserva' => $r ? $r[0] : array(), 'idReserva' => $id, 'error' => null, 'correos' => array(), 'carpeta' => null);
        $q = $this->db->query('SELECT id, fecha, tipo, de, para, cc, asunto, adjuntos, web_eml, web_carpeta
                               FROM ' . self::TABLA . ' WHERE id_reserva = ? ORDER BY fecha DESC', array($id));
        if ($q === false) {
            $datos['error'] = 'No se pudo leer el archivo de correos.';
        } else {
            $datos['correos'] = $q->result_array();
            foreach ($datos['correos'] as $c) {
                if (!empty($c['web_carpeta'])) { $datos['carpeta'] = $c['web_carpeta']; break; }
            }
        }
        $this->load->view('header', array('controller' => 'correos'));
        $this->load->view('Correos/vista', $datos);
        $this->load->view('footer');
    }

    /**
     * Abre el correo en Outlook web: lo busca por Message-ID en el buzón de quien está en Eurosystem
     * y redirige a su enlace de OWA. Si no está en su buzón, muestra alternativas (vista previa / OneDrive).
     * Credenciales de Graph en application/config/graph.php (solo en el servidor, ver .gitignore).
     */
    public function outlook()
    {
        $id = (int) $this->input->get('id');
        $q = $this->db->query('SELECT id_reserva, imid, web_eml FROM ' . self::TABLA . ' WHERE id = ?', array($id));
        $m = $q ? $q->row_array() : null;
        $correo = strtolower(trim((string) $this->session->userdata('correo')));
        $cfgFile = APPPATH . 'config/graph.php';
        $web = null;
        if ($m && !empty($m['imid']) && $correo !== '' && is_file($cfgFile)) {
            $c = include $cfgFile;
            $tok = $this->tokenGraph($c);
            if ($tok) {
                $filtro = "internetMessageId eq '" . str_replace("'", "''", $m['imid']) . "'";
                $url = 'https://graph.microsoft.com/v1.0/users/' . rawurlencode($correo) . '/messages?$top=1&$select=webLink&$filter=' . rawurlencode($filtro);
                $ch = curl_init($url);
                curl_setopt_array($ch, array(CURLOPT_HTTPHEADER => array('Authorization: Bearer ' . $tok),
                    CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 20));
                $r = json_decode((string) curl_exec($ch), true);
                curl_close($ch);
                if (!empty($r['value'][0]['webLink'])) $web = $r['value'][0]['webLink'];
            }
        }
        if ($web) { redirect($web); return; }
        $e = function ($x) { return htmlspecialchars((string) $x, ENT_QUOTES, 'UTF-8'); };
        header('Content-Type: text/html; charset=utf-8');
        echo '<!doctype html><meta charset="utf-8"><title>Correo</title><body style="font-family:sans-serif;margin:40px;max-width:640px">';
        echo '<h3>Este correo no está en tu buzón de Outlook</h3><p>Solo se puede abrir en Outlook web si te llegó a ti o lo enviaste tú'
            . ($correo !== '' ? ' (' . $e($correo) . ')' : '') . '. Puedes verlo de otra forma:</p><ul>';
        if ($m) echo '<li><a href="' . $e(site_url('correos?idReserva=' . (int) $m['id_reserva'] . '&ver=' . $id)) . '">Ver en Eurosystem</a></li>';
        if ($m && $m['web_eml']) echo '<li><a href="' . $e($this->urlOneDrive($m['web_eml'])) . '">Ver en OneDrive</a></li>';
        echo '</ul></body>';
    }

    /**
     * «Abrir en la aplicación» de OneDrive: enlace odopen:// que el cliente de sincronización de OneDrive
     * de Windows recibe y abre con la aplicación del PC (Outlook para .msg/.eml), sin descargar desde el navegador.
     * Requiere OneDrive de escritorio con la cuenta de quien pulsa y acceso a la carpeta de la reserva.
     */
    public function app()
    {
        $id = (int) $this->input->get('id');
        $q = $this->db->query('SELECT id_reserva, item_id, archivo, buzon, msg_id FROM ' . self::TABLA . ' WHERE id = ?', array($id));
        $m = $q ? $q->row_array() : null;
        $correo = strtolower(trim((string) $this->session->userdata('correo')));
        $cfgFile = APPPATH . 'config/graph.php';
        $dest = null;
        $nuevo = false;
        if ($m && $correo !== '' && is_file($cfgFile)) {
            $c = include $cfgFile;
            $tok = $this->tokenGraph($c);
            $u = $this->driveBase($c);
            $item = !empty($m['item_id'])
                ? "items/" . rawurlencode($m['item_id'])
                : 'root:/' . implode('/', array_map('rawurlencode', explode('/', $m['archivo']))) . ':';
            $f = $tok ? $this->graphGet($tok, "https://graph.microsoft.com/v1.0/$u/$item?\$select=name,sharepointIds") : null;
            if (!$f && $tok && empty($m['item_id']) && !empty($m['msg_id']) && !empty($m['buzon'])) {
                // Correo de la carga histórica (solo índice): se copia ahora a la carpeta de la reserva en OneDrive
                $f = $this->subirDesdeBuzon($tok, $u, $m);
                $nuevo = (bool) $f;
            }
            // Id de Entra de quien pulsa: se saca del propietario de su OneDrive (la app no tiene User.Read.All)
            $od = $tok ? $this->graphGet($tok, 'https://graph.microsoft.com/v1.0/users/' . rawurlencode($correo) . '/drive?$select=owner') : null;
            $yo = array('id' => isset($od['owner']['user']['id']) ? $od['owner']['user']['id'] : null);
            if (!empty($f['sharepointIds']['listItemUniqueId']) && !empty($yo['id'])) {
                $sp = $f['sharepointIds'];
                $dest = 'odopen://openFile/?fileId=' . rawurlencode($sp['listItemUniqueId'])
                    . '&siteId=' . rawurlencode('{' . $sp['siteId'] . '}')
                    . '&webId=' . rawurlencode('{' . $sp['webId'] . '}')
                    . '&listId=' . rawurlencode('{' . $sp['listId'] . '}')
                    . '&userEmail=' . rawurlencode($correo)
                    . '&userId=' . rawurlencode($yo['id'])
                    . '&webUrl=' . rawurlencode($sp['siteUrl'])
                    . '&fileName=' . rawurlencode($f['name']);
            }
        }
        header('Content-Type: application/json; charset=utf-8');
        // nuevo = el .eml se acaba de copiar a OneDrive: el OneDrive del PC tarda unos segundos en verlo
        echo json_encode($dest ? array('url' => $dest, 'nuevo' => $nuevo) : array('error' => 'No se pudo preparar la apertura en la aplicación. Usa «Ver» para leerlo aquí.'));
    }

    /** Copia el .eml de un correo del buzón a su ruta de OneDrive (crea la carpeta si falta). Devuelve el item o null. */
    private function subirDesdeBuzon($tok, $u, array $m)
    {
        $ch = curl_init('https://graph.microsoft.com/v1.0/users/' . rawurlencode($m['buzon']) . '/messages/' . rawurlencode($m['msg_id']) . '/$value');
        curl_setopt_array($ch, array(CURLOPT_HTTPHEADER => array('Authorization: Bearer ' . $tok),
            CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_TIMEOUT => 120));
        $mime = (string) curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($code !== 200 || $mime === '') return null;
        $ruta = implode('/', array_map('rawurlencode', explode('/', $m['archivo'])));
        $size = strlen($mime);
        if ($size <= 4 * 1024 * 1024) {
            $r = $this->graphSend($tok, 'PUT', "https://graph.microsoft.com/v1.0/$u/root:/$ruta:/content?@microsoft.graph.conflictBehavior=replace",
                $mime, 'application/octet-stream');
        } else {
            $s = $this->graphSend($tok, 'POST', "https://graph.microsoft.com/v1.0/$u/root:/$ruta:/createUploadSession",
                json_encode(array('item' => array('@microsoft.graph.conflictBehavior' => 'replace'))), 'application/json');
            if (empty($s['uploadUrl'])) return null;
            $r = null;
            for ($off = 0, $chunk = 320 * 1024 * 20; $off < $size; $off += $chunk) {
                $part = substr($mime, $off, $chunk);
                $end = $off + strlen($part) - 1;
                $ch = curl_init($s['uploadUrl']);
                curl_setopt_array($ch, array(CURLOPT_CUSTOMREQUEST => 'PUT', CURLOPT_RETURNTRANSFER => true, CURLOPT_POSTFIELDS => $part,
                    CURLOPT_HTTPHEADER => array("Content-Range: bytes $off-$end/$size", 'Content-Length: ' . strlen($part)), CURLOPT_TIMEOUT => 300));
                $r = json_decode((string) curl_exec($ch), true);
                $c = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
                curl_close($ch);
                if (!in_array($c, array(200, 201, 202), true)) return null;
            }
        }
        if (empty($r['id'])) return null;
        return $this->graphGet($tok, "https://graph.microsoft.com/v1.0/$u/items/" . rawurlencode($r['id']) . '?$select=name,sharepointIds');
    }

    /** Drive de las reservas en Graph: biblioteca de SharePoint (drive_id en graph.php) o, si no, el OneDrive de drive_user. */
    private function driveBase(array $c)
    {
        return !empty($c['drive_id']) ? 'drives/' . rawurlencode($c['drive_id']) : 'users/' . rawurlencode($c['drive_user']) . '/drive';
    }

    private function graphSend($tok, $metodo, $url, $cuerpo, $tipo)
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, array(CURLOPT_CUSTOMREQUEST => $metodo, CURLOPT_POSTFIELDS => $cuerpo, CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => array('Authorization: Bearer ' . $tok, 'Content-Type: ' . $tipo), CURLOPT_TIMEOUT => 120));
        $r = json_decode((string) curl_exec($ch), true);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return ($code >= 200 && $code < 300) ? $r : null;
    }

    private function graphGet($tok, $url)
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, array(CURLOPT_HTTPHEADER => array('Authorization: Bearer ' . $tok),
            CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 20));
        $r = json_decode((string) curl_exec($ch), true);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return $code === 200 ? $r : null;
    }

    /** Visor web de OneDrive (carpeta con el archivo): el enlace directo a un .msg/.eml lo descarga. */
    private function urlOneDrive($web)
    {
        if (!preg_match('~^(https://[^/]+)(/(?:personal|sites)/[^/]+)(/[^?#]*)~', $web, $p)) return $web;
        $ruta = rawurldecode($p[2] . $p[3]);
        return $p[1] . $p[2] . '/_layouts/15/onedrive.aspx?id=' . rawurlencode($ruta) . '&parent=' . rawurlencode(dirname($ruta));
    }

    /** Token de Graph (client credentials), guardado en application/cache hasta que caduque. */
    private function tokenGraph(array $c)
    {
        $cache = APPPATH . 'cache/graph_token.php';
        if (is_file($cache)) {
            $t = include $cache;
            if (is_array($t) && $t['exp'] > time() + 60) return $t['tok'];
        }
        $ch = curl_init('https://login.microsoftonline.com/' . $c['tenant_id'] . '/oauth2/v2.0/token');
        curl_setopt_array($ch, array(CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 30,
            CURLOPT_POSTFIELDS => http_build_query(array('client_id' => $c['client_id'], 'client_secret' => $c['client_secret'],
                'scope' => 'https://graph.microsoft.com/.default', 'grant_type' => 'client_credentials'))));
        $r = json_decode((string) curl_exec($ch), true);
        curl_close($ch);
        if (empty($r['access_token'])) return null;
        $exp = time() + (int) $r['expires_in'];
        @file_put_contents($cache, '<?php return ' . var_export(array('tok' => $r['access_token'], 'exp' => $exp), true) . ';', LOCK_EX);
        @chmod($cache, 0600);
        return $r['access_token'];
    }

    /** Cuerpo del correo, para un iframe con sandbox (sin scripts). */
    public function cuerpo()
    {
        $q = $this->db->query('SELECT cuerpo, cuerpo_tipo, buzon, msg_id FROM ' . self::TABLA . ' WHERE id = ?', array((int) $this->input->get('id')));
        $m = $q ? $q->row_array() : null;
        if ($m && $m['cuerpo'] === null && !empty($m['msg_id']) && is_file(APPPATH . 'config/graph.php')) {
            // Carga histórica (solo índice): el cuerpo se lee del buzón al momento, no se guarda en la base
            $c = include APPPATH . 'config/graph.php';
            $tok = $this->tokenGraph($c);
            $r = $tok ? $this->graphGet($tok, 'https://graph.microsoft.com/v1.0/users/' . rawurlencode($m['buzon']) . '/messages/'
                . rawurlencode($m['msg_id']) . '?$select=body') : null;
            $m['cuerpo'] = isset($r['body']['content']) ? $r['body']['content'] : 'No se pudo leer este correo del buzón.';
            $m['cuerpo_tipo'] = (isset($r['body']['contentType']) && strtolower($r['body']['contentType']) === 'html') ? 'html' : 'text';
        }
        header("Content-Security-Policy: default-src 'none'; img-src https: data:; style-src 'unsafe-inline'; font-src https: data:");
        header('X-Content-Type-Options: nosniff');
        header('Content-Type: text/html; charset=utf-8');
        if (!$m) { echo 'Correo no encontrado.'; return; }
        if ($m['cuerpo_tipo'] === 'html') {
            echo $m['cuerpo'];
        } else {
            echo '<pre style="white-space:pre-wrap;font-family:sans-serif">' . htmlspecialchars($m['cuerpo'], ENT_QUOTES, 'UTF-8') . '</pre>';
        }
    }
}
