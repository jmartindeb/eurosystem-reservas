<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of pasajero
 *
 * @author sebastiantroya
 */
class Pasajero extends CI_Controller
{

    //put your code here

    function __construct()
    {
        parent::__construct();
        $this->load->model('classpasajero');
        if (!$this->session->userdata('id')) {
            redirect('login');
        }
    }

    public function index()
    {
        $id = 0;
        if (isset($_GET['idPasajero'])) {
            $id = $_GET['idPasajero'];
        }

        $datos['pasajero'] = $this->verTodosPorReserva($_GET['idReserva']);
        $datos['unico'] = $this->verUnico($id);
        $datos['reserva'] = $this->verReserva($_GET['idReserva']);
        $datos['numeroHabitacion'] = $this->verNumeroHabitacionPorReserva($_GET['idReserva']);
        $datos['estatus'] = $this->verEstatus();

        $this->load->view('header');
        $this->load->view('Pasajero/vista', $datos);
        $this->load->view('footer');
    }

    private function verTodosPorReserva($idResserva = '0')
    {
        $result = $this->classpasajero->verTodosPorReserva($idResserva);
        $datos = array();
        foreach ($result as $row) {
            $numero = str_replace($row['tipo_habitacion'], '', $row['habitacion']);
            $datos[] = array(
                'id' => $row['id'],
                'idReserva' => $row['id_reserva'],
                'cedula' => $row['cedula'],
                'nombre' => strtoupper($row['nombre']),
                'apellido' => strtoupper($row['apellido']),
                'tipoPax' => $row['tipo_pax'],
                'principal' => $row['principal'],
                'habitacion' => $row['habitacion'],
                'observacion' => $row['observaciones'],
                'visa' => $row['visa'],
                'tipoHabitacion' => $row['tipo_habitacion'],
                'numero' => $numero,
                'fechaNacimiento' => $row['fecha_nacimiento'],
                'fechaEnvioCarta' => $row['fecha_envio_carta'],
                'fechaCita' => $row['fecha_cita']
            );
        }

        return $datos;
    }

    private function verUnico($id = '0')
    {
        $result = $this->classpasajero->verUnico($id);
        $datos = array();

        $datos = array(
            'id' => '',
            'idReserva' => '',
            'cedula' => '',
            'nombre' => '',
            'apellido' => '',
            'tipoPax' => 'ADL',
            'principal' => 'NO',
            'habitacion' => '01',
            'tipoHabitacion' => 'TWN',
            'observacion' => '',
            'visa' => 'NN',
            'numero' => ""
        );

        foreach ($result as $row) {
            $numero = str_replace($row['tipo_habitacion'], '', $row['habitacion']);
            $datos = array(
                'id' => $row['id'],
                'idReserva' => $row['id_reserva'],
                'cedula' => $row['cedula'],
                'nombre' => $row['nombre'],
                'apellido' => $row['apellido'],
                'tipoPax' => $row['tipo_pax'],
                'principal' => $row['principal'],
                'numero' => $numero,
                'observacion' => $row['observaciones'],
                'tipoHabitacion' => $row['tipo_habitacion'],
                'visa' => $row['visa']
            );
        }

        return $datos;
    }

    public function ingresar()
    {
        $this->classpasajero->setCedula($_POST['cedula']);
        $this->classpasajero->setNombre($_POST['nombre']);
        $this->classpasajero->setApellido($_POST['apellido']);
        $this->classpasajero->setTipoPax($_POST['tipoPax']);
        $this->classpasajero->setPrincipal($_POST['principal']);
        $this->classpasajero->setHabitacion($_POST['habitacion'] . $_POST['numero']);
        $this->classpasajero->setTipoHabitacion($_POST['habitacion']);
        $this->classpasajero->setObservacion($_POST['observaciones']);
        $this->classpasajero->setVisa($_POST['visa']);
        $this->classpasajero->ingresar($_POST['idReserva']);
        redirect('./pasajero?idReserva=' . $_POST['idReserva'] . '&idPasajero=0');
    }

    public function actualizar()
    {
        $this->classpasajero->setCedula($_POST['cedula']);
        $this->classpasajero->setNombre($_POST['nombre']);
        $this->classpasajero->setApellido($_POST['apellido']);
        $this->classpasajero->setTipoPax($_POST['tipoPax']);
        $this->classpasajero->setPrincipal($_POST['principal']);
        $this->classpasajero->setHabitacion($_POST['habitacion'] . $_POST['numero']);
        $this->classpasajero->setTipoHabitacion($_POST['habitacion']);
        $this->classpasajero->setObservacion($_POST['observaciones']);
        $this->classpasajero->setVisa($_POST['visa']);
        $this->classpasajero->actualizar($_POST['idPasajero'], $_POST['idReserva']);
        redirect('./pasajero?idReserva=' . $_POST['idReserva'] . '&idPasajero=0');
    }

    public function eliminar()
    {
        $this->classpasajero->eliminar($_GET['id']);
        redirect('./pasajero?idReserva=' . $_GET['idReserva'] . '&idPasajero=0');
    }

    private function verReserva($id = '0')
    {
        $this->load->model('classreserva');
        $result = $this->classreserva->verunico((int) ($id));
        $datos = array();
        foreach ($result as $row) {
            $tl = $row['tl_agencia_reserva'];
            $datos = array(
                'id' => $row['id_reserva'],
                'numeroReserva' => $row['numero_reserva'],
                'idAgencia' => $row['id_cliente_reserva'],
                'agencia' => $row['nombre_cliente'],
                'idContactoAgencia' => $row['id_contacto_reserva'],
                'contactoAgencia' => $row['nombre_contacto'] . " " . $row['apellido_contacto'],
                'emailContacto' => $row['email_contacto'],
                'idCodigo' => $row['id_codigo_producto_reserva'],
                'codigo' => $row['codigo_producto'],
                'idProducto' => $row['id_producto_reserva'],
                'producto' => $row['producto'],
                'fechaReserva' => $row['fecha_reserva'],
                'idOperador' => $row['id_usuario_reserva'],
                'operador' => $row['usuario'],
                'fechaConfirmacion' => $row['fecha_confirmacion_reserva'],
                'timeLimit' => $tl,
                'pax' => $row['pax'],
                'expediente' => $row['expediente'],
                'fecha_inicio' => $row['fecha_inicio'],
                'idEstatus' => $row['id_estatus'],
                'formatoReserva' => $row['formato_reserva'],
                'nombre_estatus' => $row['nombre_estatus'],
            );
        }

        return $datos;
    }

    private function verNumeroHabitacionPorReserva($idReserva)
    {
        $result = $this->classpasajero->verNumeroHabitacionPorReserva($idReserva);
        $datos = array();
        foreach ($result as $row) {
            $datos[$row['tipo_habitacion']] = $row['numero'];
        }
        if (!array_key_exists("TWN", $datos)) {
            $datos['TWN'] = '0';
        }
        if (!array_key_exists("SGL", $datos)) {
            $datos['SGL'] = '0';
        }
        if (!array_key_exists("TPL", $datos)) {
            $datos['TPL'] = '0';
        }
        if (!array_key_exists("CUAD", $datos)) {
            $datos['CUAD'] = '0';
        }
        if (!array_key_exists("3ra Edad", $datos)) {
            $datos['3ra Edad'] = '0';
        }
        if (!array_key_exists("CHD", $datos)) {
            $datos['CHD'] = '0';
        }
        if (!array_key_exists("QUIN", $datos)) {
            $datos['QUIN'] = '0';
        }
        if (!array_key_exists("AGEN", $datos)) {
            $datos['AGEN'] = '0';
        }
        if (!array_key_exists("DIS", $datos)) {
            $datos['DIS'] = '0';
        }

        return $datos;
    }

    private function verEstatus()
    {
        $this->load->model('classestatusservicio');
        $datos = array();
        $result = $this->classestatusservicio->verTodos();
        foreach ($result as $row) {
            $datos[] = array(
                'id' => $row['id'],
                'estatus' => $row['estatus'],
                'codigo' => $row['codigo']
            );
        }
        return $datos;
    }

    public function addAjax()
    {
        $this->classpasajero->setCedula($_POST['cedula']);
        $this->classpasajero->setNombre($_POST['nombre']);
        $this->classpasajero->setApellido($_POST['apellido']);
        $this->classpasajero->setTipoPax($_POST['tipoPax']);
        $this->classpasajero->setPrincipal($_POST['principal']);
        $this->classpasajero->setHabitacion($_POST['habitacion'] . $_POST['numero']);
        $this->classpasajero->setTipoHabitacion($_POST['habitacion']);
        $this->classpasajero->setObservacion($_POST['observaciones']);
        $this->classpasajero->setVisa($_POST['visa']);
        $this->classpasajero->setFechaNacimiento($_POST['fechaNacimiento'] ? $_POST['fechaNacimiento'] : null);
        $this->classpasajero->setFechaEnvioCarta($_POST['fechaEnvioCarta'] ? $_POST['fechaEnvioCarta'] : null);
        $this->classpasajero->setFechaCita($_POST['fechaCita'] ? $_POST['fechaCita'] : null);
        $this->classpasajero->ingresar($_POST['idReserva']);

        echo json_encode('ok');
    }

    public function getAjax()
    {
        $pasajeros = $this->verTodosPorReserva($_GET['idReserva']);

        echo json_encode($pasajeros);
    }

    public function deleteAjax()
    {
        $this->classpasajero->eliminar($_GET['id']);

        echo json_encode('ok');
    }

    public function updateAjax()
    {
        $this->classpasajero->setCedula($_POST['cedula']);
        $this->classpasajero->setNombre($_POST['nombre']);
        $this->classpasajero->setApellido($_POST['apellido']);
        $this->classpasajero->setTipoPax($_POST['tipoPax']);
        $this->classpasajero->setPrincipal($_POST['principal']);
        $this->classpasajero->setHabitacion($_POST['habitacion'] . $_POST['numero']);
        $this->classpasajero->setTipoHabitacion($_POST['habitacion']);
        $this->classpasajero->setObservacion($_POST['observaciones']);
        $this->classpasajero->setVisa($_POST['visa']);
        $this->classpasajero->setFechaNacimiento($_POST['fechaNacimiento'] ? $_POST['fechaNacimiento'] : null);
        $this->classpasajero->setFechaEnvioCarta($_POST['fechaEnvioCarta'] ? $_POST['fechaEnvioCarta'] : null);
        $this->classpasajero->setFechaCita($_POST['fechaCita'] ? $_POST['fechaCita'] : null);
        $this->classpasajero->actualizar($_POST['idPasajero'], $_POST['idReserva']);

        echo json_encode('ok');
    }

    public function export()
    {
        $datos['pasajeros'] = $this->verTodosPorReserva($_GET['idReserva']);
        $this->load->view('Reporte/pasajerosExport', $datos);
    }
}
