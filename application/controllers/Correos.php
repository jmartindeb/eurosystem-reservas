<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Pestaña "Correos" de la reserva: lista los correos que el archivador
 * (/home/eurolatina/archivo-reservas) guardó en OneDrive para esta reserva.
 * Lee los metadatos de su SQLite (solo lectura) y pide a Graph los enlaces
 * de descarga / carpeta al momento, sin copiar nada a public_html.
 */
class Correos extends CI_Controller
{
    const DIR_ARCHIVO = '/home/eurolatina/archivo-reservas';

    function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('id')) {
            redirect('login');
        }
    }

    private function pdo()
    {
        $p = new PDO('sqlite:' . self::DIR_ARCHIVO . '/estado.sqlite');
        $p->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $p->exec('PRAGMA busy_timeout = 5000');
        return $p;
    }

    private function lib()
    {
        require_once self::DIR_ARCHIVO . '/lib.php';
    }

    public function index()
    {
        $id = (int) $this->input->get('idReserva');
        $this->load->model('classreserva');
        $r = $this->classreserva->verUnico($id);
        $datos['reserva'] = $r ? $r[0] : array();
        $datos['idReserva'] = $id;
        $datos['error'] = null;
        $datos['correos'] = array();
        try {
            $s = $this->pdo()->prepare('SELECT rowid AS id, fecha, tipo, de, para, cc, asunto, adjuntos, buzon
                                        FROM mensajes WHERE id_reserva = ? ORDER BY fecha DESC');
            $s->execute(array($id));
            $datos['correos'] = $s->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            $datos['error'] = 'No se pudo leer el archivo de correos.';
            log_message('error', 'Correos: ' . $e->getMessage());
        }
        $this->load->view('header', array('controller' => 'correos'));
        $this->load->view('Correos/vista', $datos);
        $this->load->view('footer');
    }

    /** Cuerpo del correo, para un iframe con sandbox (sin scripts). */
    public function cuerpo()
    {
        $s = $this->pdo()->prepare('SELECT cuerpo, cuerpo_tipo FROM mensajes WHERE rowid = ?');
        $s->execute(array((int) $this->input->get('id')));
        $m = $s->fetch(PDO::FETCH_ASSOC);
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

    /** Descarga el .eml (con adjuntos) desde OneDrive. */
    public function descargar()
    {
        $s = $this->pdo()->prepare('SELECT archivo FROM mensajes WHERE rowid = ?');
        $s->execute(array((int) $this->input->get('id')));
        $archivo = $s->fetchColumn();
        if (!$archivo) { show_404(); }
        $this->lib();
        $it = item_drive($archivo);
        if (!$it || empty($it['@microsoft.graph.downloadUrl'])) { show_error('El archivo ya no está en OneDrive (¿se movió o renombró?).', 404); }
        redirect($it['@microsoft.graph.downloadUrl']);
    }

    /** Abre la carpeta de la reserva en OneDrive. */
    public function carpeta()
    {
        $id = (int) $this->input->get('idReserva');
        $s = $this->pdo()->prepare('SELECT archivo FROM mensajes WHERE id_reserva = ? ORDER BY fecha DESC LIMIT 1');
        $s->execute(array($id));
        $archivo = $s->fetchColumn();
        $this->lib();
        $ruta = $archivo ? dirname(dirname($archivo)) : null;
        if (!$ruta) {
            $c = carpetas_de_reserva($id);
            $ruta = $c ? cfg()['base_path'] . '/' . $c[0] : null;
        }
        $it = $ruta ? item_drive($ruta) : null;
        if (!$it || empty($it['webUrl'])) { show_error('Esta reserva todavía no tiene carpeta en OneDrive.', 404); }
        redirect($it['webUrl']);
    }
}
