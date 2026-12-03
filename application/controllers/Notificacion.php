<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of notificacion
 *
 * @author sebastiantroya
 */
class Notificacion extends CI_Controller {

    //put your code here

    function __construct() {
        parent::__construct();
    }

    function index() {
        $datos['tlAgencia'] = $this->verTlAgencia();
       
        $datos['tlProveedor'] = $this->verTlProveedor();
        $datos['observacion'] = $this->verObservacion();
       
        $datos['otrosUsuarios'] = '';
        
       

        if (($this->session->userdata('rol') == 'administrador') || ($this->session->userdata('rol') == 'superAdministrador')) {
            $datos['otrosUsuarios'] = $this->verNotificacionAdministrador();
            
        }
        $this->load->view('header');
        $this->load->view('Notificacion/vista', $datos);
        $this->load->view('footer');
    }

    private function verNotificacionAdministrador() {
        $datos['tlAgencia'] = $this->verTlAgenciaAdministrador();
       
        $datos['tlProveedor'] = $this->verTlProveedorAdministrador();
        
        $datos['observacion'] = $this->verObservacionAdministrador();
        $vista = $this->load->view('Notificacion/vistaAdministrador', $datos, true);
        return $vista;
    }

    private function verTlAgenciaAdministrador() {
        $this->load->model('classreserva');
        $result = $this->classreserva->verNotificacionTlAgenciaAdministrador();
        $datos = array();
        foreach ($result as $row) {
            $datos[] = array(
                'numero' => $row['numero_reserva'],
                'reserva' => $row['id_reserva'],
                'monto' => $row['monto'],
                'operador' => strtoupper($row['usuario']),
                'agencia' => strtoupper($row['cliente']),
                'fecha' => $row['fecha'],
                'fechaIn' => $row['fechaIn']
            );
        }

        return $datos;
    }

    private function verTlAgencia() {
        $this->load->model('classreserva');
        $result = $this->classreserva->verNotificacionTlAgencia();
        $datos = array();
        foreach ($result as $row) {
            $datos[] = array(
                'numero' => $row['numero_reserva'],
                'reserva' => $row['id_reserva'],
                'monto' => $row['monto'],
                'operador' => strtoupper($row['usuario']),
                'agencia' => strtoupper($row['cliente']),
                'fecha' => $row['fecha'],
                'fechaIn' => $row['fechaIn']
            );
        }
        return $datos;
    }

    private function verTlProveedor() {
        $this->load->model('classreserva');
        $result = $this->classreserva->verNotificacionTlProveedor();

        $datos = array();
        foreach ($result as $row) {
            $datos[] = array(
                'numero' => $row['numero_reserva'],
                'reserva' => $row['id_reserva'],
                'monto' => $row['monto'],
                'operador' => strtoupper($row['usuario']),
                'fecha' => $row['fecha_pago'],
                'fechaInicio' => $row['fechaIn'],
                'proveedor'=>$row['proveedor']
                
            );
        }

        return $datos;
    }

    private function verTlProveedorAdministrador() {
        $this->load->model('classreserva');
        $result = $this->classreserva->verNotificacionTlProveedorAdministrador();

        $datos = array();
        foreach ($result as $row) {
            $datos[] = array(
                'numero' => $row['numero_reserva'],
                'reserva' => $row['id_reserva'],
                'monto' => $row['monto'],
                'operador' => strtoupper($row['usuario']),
                'fecha' => $row['fecha_pago'],
                'fechaIn' => $row['fechaIn'],
                'fechaInicio' => $row['fechaIn'],
                'proveedor'=>$row['proveedor']
            );
        }

        return $datos;
    }

    private function verObservacion() {
        $this->load->model('classobservacion');
        $result = $this->classobservacion->verPendientes();
        $datos = array();
        foreach ($result as $row) {
            $datos[] = array(
                'idReserva' => $row['id_reserva'],
                'fecha' => $row['fecha'],
                'observacion' => $row['observacion'],
                'numeroReserva' => $row['numero_reserva'],
                'tipo' => $row['tipo'],
                'operador' => $row['usuario']
            );
        }

        return $datos;
    }

    private function verObservacionAdministrador() {
        $this->load->model('classobservacion');
        $result = $this->classobservacion->verPendientesAdministrador();
        $datos = array();
        foreach ($result as $row) {
            $datos[] = array(
                'idReserva' => $row['id_reserva'],
                'fecha' => $row['fecha'],
                'observacion' => $row['observacion'],
                'numeroReserva' => $row['numero_reserva'],
                'tipo' => $row['tipo'],
                'operador' => $row['usuario']
            );
        }
        return $datos;
    }

}

?>
