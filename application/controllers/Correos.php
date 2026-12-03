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
     * Descarga el archivo original (.msg/.eml) desde OneDrive a través del servidor, para que
     * Outlook de escritorio lo abra sin pasar por SharePoint (el usuario no tiene que iniciar sesión).
     * Credenciales de Graph en application/config/graph.php (NO se sube a GitHub, ver .gitignore).
     */
    public function original()
    {
        $q = $this->db->query('SELECT archivo, item_id, asunto FROM ' . self::TABLA . ' WHERE id = ?', array((int) $this->input->get('id')));
        $m = $q ? $q->row_array() : null;
        $cfgFile = APPPATH . 'config/graph.php';
        if (!$m || !$m['archivo'] || !is_file($cfgFile)) { show_error('No se pudo localizar el correo.', 404); return; }
        $c = include $cfgFile;
        $tok = $this->tokenGraph($c);
        if (!$tok) { show_error('No se pudo conectar con OneDrive.', 502); return; }
        $u = rawurlencode($c['drive_user']);
        if (!empty($m['item_id'])) {
            $url = "https://graph.microsoft.com/v1.0/users/$u/drive/items/" . rawurlencode($m['item_id']) . '/content';
        } else {
            $ruta = implode('/', array_map('rawurlencode', explode('/', $m['archivo'])));
            $url = "https://graph.microsoft.com/v1.0/users/$u/drive/root:/$ruta:/content";
        }
        $nombre = basename($m['archivo']);
        $ext = strtolower(pathinfo($nombre, PATHINFO_EXTENSION));
        $tipo = $ext === 'msg' ? 'application/vnd.ms-outlook' : 'message/rfc822';
        // Primero se pide la URL de descarga (302) y luego se transmite el archivo al navegador
        $ch = curl_init($url);
        curl_setopt_array($ch, array(CURLOPT_HTTPHEADER => array('Authorization: Bearer ' . $tok),
            CURLOPT_RETURNTRANSFER => true, CURLOPT_HEADER => false, CURLOPT_FOLLOWLOCATION => false, CURLOPT_TIMEOUT => 30));
        curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $dest = (string) curl_getinfo($ch, CURLINFO_REDIRECT_URL);
        curl_close($ch);
        if ($code !== 302 || $dest === '') { show_error('El archivo ya no está en OneDrive (código ' . $code . ').', 404); return; }
        $ascii = preg_replace('/[^A-Za-z0-9 ._-]+/', '_', $nombre);
        header('Content-Type: ' . $tipo);
        header('Content-Disposition: attachment; filename="' . $ascii . '"; filename*=UTF-8\'\'' . rawurlencode($nombre));
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, no-store');
        while (ob_get_level()) ob_end_clean();
        $ch = curl_init($dest);
        curl_setopt_array($ch, array(CURLOPT_FOLLOWLOCATION => true, CURLOPT_TIMEOUT => 300,
            CURLOPT_WRITEFUNCTION => function ($ch, $datos) { echo $datos; flush(); return strlen($datos); }));
        curl_exec($ch);
        curl_close($ch);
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
        $q = $this->db->query('SELECT cuerpo, cuerpo_tipo FROM ' . self::TABLA . ' WHERE id = ?', array((int) $this->input->get('id')));
        $m = $q ? $q->row_array() : null;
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
