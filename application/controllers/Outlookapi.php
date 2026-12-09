<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * API de solo lectura para el complemento de Outlook "Eurosystem Reservas".
 *
 * No usa la sesión de Eurosystem: cada petición lleva un token de Microsoft Entra ID
 * (Authorization: Bearer ...) que el complemento obtiene con la sesión de Outlook del usuario.
 * Se valida firma, tenant, audiencia, caducidad y scope, y además que la persona tenga
 * usuario en Eurosystem. Sin token válido no se devuelve ningún dato.
 *
 *   GET index.php/outlookapi/yo                      -> usuario de Eurosystem (nombre, iniciales)
 *   GET index.php/outlookapi/buscar?q=57882          -> por ID / número / reserva online
 *   GET index.php/outlookapi/buscar?q=turisa cuenca  -> por agencia, contacto o pasajero
 *   GET index.php/outlookapi/sugerencias?emails=a@x.com,b@y.com -> reservas de esos contactos
 *   GET index.php/outlookapi/reserva?id=57882        -> una reserva
 *
 * Botón "Asignar agencia" (COMERCIAL-MENSAJES). Lo usa toda la empresa, así que estas llamadas
 * solo exigen el token de Microsoft 365 de Eurolatina, no un usuario de Eurosystem:
 *   GET index.php/outlookapi/agencias?q=turisa                  -> agencias activas por nombre comercial
 *   GET index.php/outlookapi/agencias_sugeridas?emails=a@x.com  -> agencias de esos contactos (o de su dominio)
 *   GET index.php/outlookapi/agencia?nombre=TURISA              -> una agencia por su nombre comercial exacto
 */
class Outlookapi extends CI_Controller
{
    const LIMITE = 25;

    private $claims;
    private $usuario;

    public function __construct()
    {
        parent::__construct();
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        header('X-Content-Type-Options: nosniff');

        $this->config->load('outlook');
        $this->load->library('entrajwt', array(
            'tenant_id' => $this->config->item('outlook_tenant_id'),
            'audiences' => array(
                $this->config->item('outlook_client_id'),
                'api://' . $this->config->item('outlook_client_id'),
            ),
            'scope' => $this->config->item('outlook_scope'),
        ));
        $this->load->database();

        $token = $this->bearer();
        $claims = $token ? $this->entrajwt->validar($token) : null;
        if (!$claims) {
            log_message('error', 'Outlookapi: token rechazado (' . ($token ? $this->entrajwt->error : 'sin token') . ')');
            $this->salir(401, array('error' => 'No autorizado. Vuelve a abrir el complemento.'));
        }
        $this->claims = $claims;

        $correo = '';
        foreach (array('preferred_username', 'upn', 'email', 'unique_name') as $k) {
            if (!empty($claims[$k])) { $correo = strtolower(trim($claims[$k])); break; }
        }
        $alias = $this->config->item('outlook_alias_correo');
        if (is_array($alias) && isset($alias[$correo])) { $correo = strtolower($alias[$correo]); }
        // Solo usuarios activos; si hay varios con el mismo correo, el más antiguo.
        $q = $this->db->query('SELECT id_usuario, nombre_usuario, iniciales_usuario FROM usuario
                               WHERE LOWER(correo) = ? AND estado = 1 ORDER BY id_usuario LIMIT 1', array($correo));
        $this->usuario = $q ? $q->row_array() : null;
        $abiertas = array('agencias', 'agencias_sugeridas', 'agencia');
        $metodo = strtolower((string) $this->router->fetch_method());
        if (!$this->usuario && $this->config->item('outlook_require_usuario') && !in_array($metodo, $abiertas, true)) {
            log_message('error', 'Outlookapi: ' . $correo . ' no tiene usuario en Eurosystem');
            $this->salir(403, array('error' => 'Tu cuenta (' . $correo . ') no tiene usuario en Eurosystem.'));
        }
    }

    public function yo()
    {
        $u = $this->usuario;
        $this->salir(200, array(
            'correo' => isset($this->claims['preferred_username']) ? $this->claims['preferred_username'] : '',
            'nombre' => $u ? $u['nombre_usuario'] : (isset($this->claims['name']) ? $this->claims['name'] : ''),
            'iniciales' => $u ? strtoupper(trim((string) $u['iniciales_usuario'])) : '',
        ));
    }

    public function buscar()
    {
        $q = trim((string) $this->input->get('q'));
        $q = mb_substr(preg_replace('/\s+/', ' ', $q), 0, 80);
        if ($q === '') { $this->salir(200, array('reservas' => array())); }

        $where = array();
        $params = array();
        if (preg_match('/^\d+$/', $q)) {
            $where[] = '(R.id_reserva = ? OR R.numero_reserva = ? OR R.numero_reserva_online LIKE ?)';
            array_push($params, (int) $q, $q, '%' . $this->like($q) . '%');
        } else {
            // Cada palabra tiene que aparecer en la agencia, el contacto, el pasajero o la reserva online.
            foreach (array_slice(explode(' ', $q), 0, 5) as $palabra) {
                $l = '%' . $this->like($palabra) . '%';
                $where[] = '(C.nombre_cliente LIKE ? OR CO.nombre_contacto LIKE ? OR CO.apellido_contacto LIKE ?
                    OR CO.email_contacto LIKE ? OR R.numero_reserva_online LIKE ?
                    OR EXISTS (SELECT 1 FROM pasajero P WHERE P.id_reserva = R.id_reserva AND P.apellido LIKE ?))';
                array_push($params, $l, $l, $l, $l, $l, $l);
            }
        }
        $this->salir(200, array('reservas' => $this->consultar(implode(' AND ', $where), $params)));
    }

    public function sugerencias()
    {
        $emails = array();
        foreach (explode(',', (string) $this->input->get('emails')) as $e) {
            $e = strtolower(trim($e));
            if (filter_var($e, FILTER_VALIDATE_EMAIL)) { $emails[$e] = true; }
        }
        $emails = array_slice(array_keys($emails), 0, 20);
        $ignorar = $this->config->item('outlook_dominios_ignorados');
        $externos = array();
        $dominios = array();
        foreach ($emails as $e) {
            $d = substr(strrchr($e, '@'), 1);
            if (in_array($d, $ignorar, true)) {
                // Correo genérico (gmail...) aún sirve si coincide exacto con un contacto; los propios no.
                if (strpos($d, 'eurolatina') === false) { $externos[] = $e; }
                continue;
            }
            $externos[] = $e;
            $dominios[$d] = true;
        }
        if (!$externos) { $this->salir(200, array('reservas' => array(), 'motivo' => '')); }

        $marcas = implode(',', array_fill(0, count($externos), '?'));
        $r = $this->consultar("LOWER(CO.email_contacto) IN ($marcas)", $externos, 15);
        $motivo = 'contacto';
        if (!$r && $dominios) {
            $w = array();
            $p = array();
            foreach (array_keys($dominios) as $d) {
                $w[] = 'CO.email_contacto LIKE ?';
                $p[] = '%@' . $this->like($d);
            }
            $r = $this->consultar('(' . implode(' OR ', $w) . ')', $p, 15);
            $motivo = 'dominio';
        }
        $this->salir(200, array('reservas' => $r, 'motivo' => $r ? $motivo : ''));
    }

    public function reserva()
    {
        $r = $this->consultar('R.id_reserva = ?', array((int) $this->input->get('id')), 1);
        if (!$r) { $this->salir(404, array('error' => 'No existe esa reserva.')); }
        $this->salir(200, array('reserva' => $r[0]));
    }

    /* ---------------- Agencias (COMERCIAL-MENSAJES) ---------------- */

    public function agencias()
    {
        $q = mb_substr(preg_replace('/\s+/', ' ', trim((string) $this->input->get('q'))), 0, 80);
        if ($q === '') { $this->salir(200, array('agencias' => array())); }
        $where = array();
        $params = array();
        // Cada palabra tiene que aparecer en el nombre comercial o en la razón social.
        foreach (array_slice(explode(' ', $q), 0, 5) as $palabra) {
            $l = '%' . $this->like($palabra) . '%';
            $where[] = '(C.nombre_cliente LIKE ? OR C.razon_social LIKE ?)';
            array_push($params, $l, $l);
        }
        $params[] = $q;
        $this->salir(200, array('agencias' => $this->consultarAgencias(implode(' AND ', $where), $params,
            'ORDER BY (C.nombre_cliente = ?) DESC, C.nombre_cliente')));
    }

    public function agencias_sugeridas()
    {
        $emails = array();
        foreach (explode(',', (string) $this->input->get('emails')) as $e) {
            $e = strtolower(trim($e));
            if (filter_var($e, FILTER_VALIDATE_EMAIL) && strpos($e, '@eurolatina') === false) { $emails[$e] = true; }
        }
        $emails = array_slice(array_keys($emails), 0, 20);
        if (!$emails) { $this->salir(200, array('agencias' => array(), 'motivo' => '')); }
        $marcas = implode(',', array_fill(0, count($emails), '?'));
        $sub = "SELECT CO.cliente_contacto FROM contacto CO WHERE CO.proveedor_contacto = 0 AND LOWER(CO.email_contacto) IN ($marcas)";
        $r = $this->consultarAgencias("C.id_cliente IN ($sub)", $emails, 'ORDER BY C.nombre_cliente');
        $motivo = 'contacto';
        if (!$r) {
            $ignorar = $this->config->item('outlook_dominios_ignorados');
            $w = array();
            $p = array();
            foreach ($emails as $e) {
                $d = substr(strrchr($e, '@'), 1);
                if (in_array($d, $ignorar, true)) { continue; }
                $w[] = 'CO.email_contacto LIKE ?';
                $p[] = '%@' . $this->like($d);
            }
            if ($w) {
                $sub = 'SELECT CO.cliente_contacto FROM contacto CO WHERE CO.proveedor_contacto = 0 AND (' . implode(' OR ', $w) . ')';
                $r = $this->consultarAgencias("C.id_cliente IN ($sub)", $p, 'ORDER BY C.nombre_cliente');
                $motivo = 'dominio';
            }
        }
        $this->salir(200, array('agencias' => $r, 'motivo' => $r ? $motivo : ''));
    }

    public function agencia()
    {
        $n = trim(preg_replace('/\s+/', ' ', (string) $this->input->get('nombre')));
        $r = $n === '' ? array() : $this->consultarAgencias('C.nombre_cliente = ?', array($n), 'ORDER BY C.id_cliente', 1, false);
        if (!$r) { $this->salir(404, array('error' => 'No hay ninguna agencia con ese nombre en el CRM.')); }
        $this->salir(200, array('agencia' => $r[0]));
    }

    /** Agencias del CRM (tabla cliente). nombre = nombre comercial, que es lo que va en el asunto. */
    private function consultarAgencias($where, $params, $orden, $limite = self::LIMITE, $soloActivas = true)
    {
        $sql = "SELECT C.id_cliente AS id, TRIM(C.nombre_cliente) AS nombre, C.razon_social AS razon_social,
                       CI.nombre_ciudad AS ciudad
                FROM cliente C
                LEFT JOIN ciudad CI ON CI.id_ciudad = C.ciudad_cliente
                WHERE TRIM(IFNULL(C.nombre_cliente, '')) <> ''" . ($soloActivas ? ' AND C.estado = 1' : '') . " AND $where
                $orden
                LIMIT " . (int) $limite;
        $q = $this->db->query($sql, $params);
        if ($q === false) {
            log_message('error', 'Outlookapi: error de consulta de agencias');
            $this->salir(500, array('error' => 'Error al consultar las agencias.'));
        }
        $out = array();
        foreach ($q->result_array() as $f) {
            $f['id'] = (int) $f['id'];
            $out[] = $f;
        }
        return $out;
    }

    /* ---------------- Proveedores (PROVEEDORES-MENSAJES) ---------------- */

    public function proveedores()
    {
        $q = mb_substr(preg_replace('/\s+/', ' ', trim((string) $this->input->get('q'))), 0, 80);
        if ($q === '') { $this->salir(200, array('proveedores' => array())); }
        $where = array();
        $params = array();
        // Cada palabra tiene que aparecer en el nombre o en la razón social.
        foreach (array_slice(explode(' ', $q), 0, 5) as $palabra) {
            $l = '%' . $this->like($palabra) . '%';
            $where[] = '(P.nombre_proveedor LIKE ? OR P.razon_social LIKE ?)';
            array_push($params, $l, $l);
        }
        $params[] = $q;
        $this->salir(200, array('proveedores' => $this->consultarProveedores(implode(' AND ', $where), $params,
            'ORDER BY (P.nombre_proveedor = ?) DESC, P.nombre_proveedor')));
    }

    /** Proveedores de los contactos del correo (contacto.proveedor_contacto) o, si no hay, del mismo dominio. */
    public function proveedores_sugeridos()
    {
        $emails = array();
        foreach (explode(',', (string) $this->input->get('emails')) as $e) {
            $e = strtolower(trim($e));
            if (filter_var($e, FILTER_VALIDATE_EMAIL) && strpos($e, '@eurolatina') === false) { $emails[$e] = true; }
        }
        $emails = array_slice(array_keys($emails), 0, 20);
        if (!$emails) { $this->salir(200, array('proveedores' => array(), 'motivo' => '')); }
        $marcas = implode(',', array_fill(0, count($emails), '?'));
        $sub = "SELECT CO.proveedor_contacto FROM contacto CO WHERE CO.proveedor_contacto > 0 AND LOWER(CO.email_contacto) IN ($marcas)";
        $r = $this->consultarProveedores("P.id_proveedor IN ($sub)", $emails, 'ORDER BY P.nombre_proveedor');
        $motivo = 'contacto';
        if (!$r) {
            $ignorar = $this->config->item('outlook_dominios_ignorados');
            $w = array();
            $p = array();
            foreach ($emails as $e) {
                $d = substr(strrchr($e, '@'), 1);
                if (in_array($d, $ignorar, true)) { continue; }
                $w[] = 'CO.email_contacto LIKE ?';
                $p[] = '%@' . $this->like($d);
            }
            if ($w) {
                $sub = 'SELECT CO.proveedor_contacto FROM contacto CO WHERE CO.proveedor_contacto > 0 AND (' . implode(' OR ', $w) . ')';
                $r = $this->consultarProveedores("P.id_proveedor IN ($sub)", $p, 'ORDER BY P.nombre_proveedor');
                $motivo = 'dominio';
            }
        }
        $this->salir(200, array('proveedores' => $r, 'motivo' => $r ? $motivo : ''));
    }

    public function proveedor()
    {
        $n = trim(preg_replace('/\s+/', ' ', (string) $this->input->get('nombre')));
        $r = $n === '' ? array() : $this->consultarProveedores('P.nombre_proveedor = ?', array($n), 'ORDER BY P.id_proveedor', 1, false);
        if (!$r) { $this->salir(404, array('error' => 'No hay ningún proveedor con ese nombre en el CRM.')); }
        $this->salir(200, array('proveedor' => $r[0]));
    }

    /** Proveedores del CRM (tabla proveedor). nombre = nombre_proveedor, que es lo que va en el asunto. */
    private function consultarProveedores($where, $params, $orden, $limite = self::LIMITE, $soloActivos = true)
    {
        $sql = "SELECT P.id_proveedor AS id, TRIM(P.nombre_proveedor) AS nombre, P.razon_social AS razon_social,
                       CI.nombre_ciudad AS ciudad
                FROM proveedor P
                LEFT JOIN zona Z ON Z.id_zona = P.zona_proveedor
                LEFT JOIN ciudad CI ON CI.id_ciudad = Z.id_ciudad
                WHERE TRIM(IFNULL(P.nombre_proveedor, '')) <> ''" . ($soloActivos ? ' AND P.estado = 1' : '') . " AND $where
                $orden
                LIMIT " . (int) $limite;
        $q = $this->db->query($sql, $params);
        if ($q === false) {
            log_message('error', 'Outlookapi: error de consulta de proveedores');
            $this->salir(500, array('error' => 'Error al consultar los proveedores.'));
        }
        $out = array();
        foreach ($q->result_array() as $f) {
            $f['id'] = (int) $f['id'];
            $out[] = $f;
        }
        return $out;
    }

    /* ------------------------------------------------------------------ */

    private function consultar($where, $params, $limite = self::LIMITE)
    {
        $sql = "SELECT R.id_reserva AS id, R.numero_reserva AS numero, R.formato_reserva AS formato,
                       R.fecha_reserva AS fecha, R.fecha_inicio AS inicio, R.numero_reserva_online AS online,
                       C.nombre_cliente AS agencia,
                       TRIM(CONCAT(IFNULL(CO.nombre_contacto, ''), ' ', IFNULL(CO.apellido_contacto, ''))) AS contacto,
                       CO.email_contacto AS email_contacto,
                       (SELECT P.apellido FROM pasajero P WHERE P.principal = 'SI' AND P.id_reserva = R.id_reserva LIMIT 1) AS pasajero,
                       (SELECT COUNT(*) FROM pasajero P2 WHERE P2.id_reserva = R.id_reserva) AS pax,
                       U.nombre_usuario AS operador, U.iniciales_usuario AS iniciales_operador,
                       ES.codigo AS estatus, PR.producto AS producto
                FROM reserva R
                LEFT JOIN cliente C ON C.id_cliente = R.id_cliente_reserva
                LEFT JOIN contacto CO ON CO.id_contacto = R.id_contacto_reserva
                LEFT JOIN usuario U ON U.id_usuario = R.id_usuario_reserva
                LEFT JOIN estatus_servicio ES ON ES.id = R.id_estatus
                LEFT JOIN producto_reserva PR ON PR.id = R.id_producto_reserva
                WHERE R.id_reserva <> 0 AND $where
                ORDER BY R.id_reserva DESC
                LIMIT " . (int) $limite;
        $q = $this->db->query($sql, $params);
        if ($q === false) {
            log_message('error', 'Outlookapi: error de consulta');
            $this->salir(500, array('error' => 'Error al consultar Eurosystem.'));
        }
        $out = array();
        foreach ($q->result_array() as $f) {
            $f['id'] = (int) $f['id'];
            $f['pax'] = (int) $f['pax'];
            $out[] = $f;
        }
        return $out;
    }

    private function like($s)
    {
        return addcslashes($s, '%_\\');
    }

    private function bearer()
    {
        $h = '';
        if (!empty($_SERVER['HTTP_AUTHORIZATION'])) {
            $h = $_SERVER['HTTP_AUTHORIZATION'];
        } elseif (!empty($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
            $h = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
        } elseif (function_exists('apache_request_headers')) {
            foreach (apache_request_headers() as $k => $v) {
                if (strcasecmp($k, 'Authorization') === 0) { $h = $v; break; }
            }
        }
        return preg_match('/^Bearer\s+([A-Za-z0-9\-_\.]+)$/', trim($h), $m) ? $m[1] : '';
    }

    private function salir($codigo, $datos)
    {
        http_response_code($codigo);
        echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_PARTIAL_OUTPUT_ON_ERROR);
        exit;
    }
}
