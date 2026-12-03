<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of classnotificaciones
 *
 * @author sebastiantroya
 */
class Classnotificaciones extends CI_Model {

    //put your code here
    private $notificacion;

    public function __construct() {
        parent::__construct();
        $this->load->model('classdb');
        $this->notificacion = null;
        $this->verificarTlAgencia();
        $this->verificarTlProveedor();
    }

    public function getNotificacion() {
        return $this->notificacion;
    }

    private function verificarTlAgencia() {

        if (($this->session->userdata('id'))) {
            //$sql = "select * from pagos_reserva where estatus='PTE' and CAST(fecha AS UNSIGNED)<=" . time() . " and id_reserva in (select id_reserva from reserva where id_usuario_reserva=" . $this->session->userdata('id') . ")";
            $sql = "select * from pagos_reserva where estatus='PTE' and CAST(fecha AS UNSIGNED)<=" . time();
            $result = $this->classdb->select($sql);
            $this->notificacion = 0;
            if (count($result) > 0) {
                $this->notificacion = 1;
            }
        }
    }

    private function verificarTlProveedor() {
        if (($this->session->userdata('id'))) {
            // $sql = "select * from pago_proveedor where estatus='PTE' and CAST(fecha_pago AS UNSIGNED)<=" . time() . " and id_reserva in (select id_reserva from reserva where id_usuario_reserva=" . $this->session->userdata('id') . ")";
            $sql = " select * from pago_proveedor where estatus='PTE' and CAST(fecha_pago AS UNSIGNED)<=" . time();

            $result = $this->classdb->select($sql);
            $this->notificacion = 0;
            if (count($result) > 0) {
                $this->notificacion = 1;
            }
        }
    }

}

?>
