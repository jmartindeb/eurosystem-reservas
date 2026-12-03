<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of observacion
 *
 * @author sebastiantroya
 */
class Observacion extends CI_Controller
{

    //put your code here

    function __construct()
    {
        parent::__construct();
        $this->load->model('classobservacion');
        $this->load->model('classproveedor');
        if (!$this->session->userdata('id')) {
            redirect('login');
        }
    }

    public function index()
    {
        $datos['reserva'] = $this->verReserva($_GET['idReserva']);
        $datos['observacion'] = $this->verTodos($_GET['idReserva']);
        $datos['unico'] = $this->verUnico($_GET['idObservacion']);
        $datos['proveedor'] = $this->verProveedorPorReserva($_GET['idReserva']);
        $datos['estatus'] = $this->verEstatus();

        $this->load->view('header', array('controller' => 'observacion'));
        $this->load->view('Observacion/vista', $datos);
        $this->load->view('footer');
    }

    private function verTodos($idReserva)
    {
        $result = $this->classobservacion->verTodosPorReserva($idReserva);
        $datos = array();
        foreach ($result as $row) {
            $datos[] = array(
                'id' => $row['id'],
                'idReserva' => $row['id_reserva'],
                'fecha' => $row['fecha'],
                'tipo' => $row['tipo'],
                'observacion' => $row['observacion'],
                'estatus' => $row['estatus']
            );
        }

        return $datos;
    }

    private function verUnico($id)
    {
        $datos = array(
            'id' => '',
            'fecha' => date($this->classconfiguracion->getFormatoFecha(), time()),
            'tipo' => 'Interna',
            'observacion' => '',
            'estatus' => 'PTE'
        );
        $result = $this->classobservacion->verUnico($id);
        foreach ($result as $row) {
            $datos = array(
                'id' => $row['id'],
                'fecha' => $row['fecha'],
                'tipo' => $row['tipo'],
                'observacion' => $row['observacion'],
                'estatus' => $row['estatus']
            );
        }

        return $datos;
    }

    public function ingresar()
    {
        $this->classobservacion->setFecha($_POST['fecha']);
        $this->classobservacion->setTipo($_POST['tipo']);
        $this->classobservacion->setEstatus($_POST['estatus']);
        $this->classobservacion->setObservacion($_POST['observacion']);
        $this->classobservacion->ingresar($_POST['idReserva']);

        redirect('./observacion?idReserva=' . $_POST['idReserva'] . '&idObservacion=0');
    }

    public function ingresarMultiple()
    {
        foreach ($_POST['observaciones'] as $val) {
            $result = $this->classproveedor->verObservacionPorId($val);
            if (!count($result)) {
                continue;
            }
            $result = $result[0];

            $this->classobservacion->setFecha($_POST['fecha']);
            $this->classobservacion->setTipo($_POST['tipo']);
            $this->classobservacion->setEstatus($_POST['estatus']);
            $this->classobservacion->setObservacion($result['observacion']);
            $this->classobservacion->ingresar($_POST['idReserva']);
        }

        redirect('./observacion?idReserva=' . $_POST['idReserva'] . '&idObservacion=0');
    }

    public function actualizar()
    {
        $this->classobservacion->setFecha($_POST['fecha']);
        $this->classobservacion->setTipo($_POST['tipo']);
        $this->classobservacion->setEstatus($_POST['estatus']);
        $this->classobservacion->setObservacion($_POST['observacion']);
        $this->classobservacion->actualizar($_POST['idObservacion']);
        redirect('./observacion?idReserva=' . $_POST['idReserva'] . '&idObservacion=0');
    }

    public function eliminar()
    {
        $this->classobservacion->eliminar($_GET['id']);
        redirect('./observacion?idReserva=' . $_GET['idReserva'] . '&idObservacion=0');
    }

    private function verReserva($id = '0')
    {
        $this->load->model('classreserva');
        $result = $this->classreserva->verUnico((int) ($id));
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

    private function verProveedorPorReserva($idReserva = '0')
    {
        $this->load->model('classlineareserva');
        $result = $this->classlineareserva->verProveedorPorReserva($idReserva);
        $datos = array();
        $datos[] = array(
            'id' => 323,
            'proveedor' => 'EUROLATINA'
        );
        foreach ($result as $row) {
            $datos[] = array(
                'id' => $row['id_proveedor'],
                'proveedor' => strtoupper($row['proveedor'])
            );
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
}
