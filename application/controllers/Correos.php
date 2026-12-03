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
