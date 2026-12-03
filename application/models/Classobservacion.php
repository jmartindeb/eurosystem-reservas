<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of classobservacion
 *
 * @author sebastiantroya
 */
class Classobservacion extends CI_Model {

    //put your code here

    private $fecha;
    private $tipo;
    private $observacion;
    private $estatus;

    function __construct() {
        $this->fecha = '';
        $this->tipo = '';
        $this->observacion = '';
        $this->estatus = '';
        parent::__construct();
        $this->load->model('classdb');
    }

    public function getFecha() {
        return $this->fecha;
    }

    public function setFecha($fecha) {
       
        $this->fecha = $fecha;
    }

    public function getTipo() {
        return $this->tipo;
    }

    public function setTipo($tipo) {
        $this->tipo = $tipo;
    }

    public function getObservacion() {
        return $this->observacion;
    }

    public function setObservacion($observacion) {
        $this->observacion = $observacion;
    }

    public function getEstatus() {
        return $this->estatus;
    }

    public function setEstatus($estatus) {
        $this->estatus = $estatus;
    }

    public function ingresar($idReserva) {
        $datos = array(
            'id_reserva' => $idReserva,
            'fecha' => $this->fecha,
            'tipo' => $this->tipo,
            'observacion' => $this->observacion,
            'estatus' => $this->estatus
        );


        $this->classdb->insert('observacion_reserva', $datos);
    }

    public function actualizar($id) {
        $datos = array(
            'fecha' => $this->fecha,
            'tipo' => $this->tipo,
            'observacion' => $this->observacion,
            'estatus' => $this->estatus
        );
        $where = array('id' => $id);
        $this->classdb->update('observacion_reserva', $datos, $where);
    }

    public function eliminar($id) {
        $where = array('id' => $id);
        $this->classdb->delete('observacion_reserva', $where);
    }

    public function verTodosPorReserva($idReserva) {
        $sql = "select id,id_reserva,
            fecha,tipo,observacion,estatus from observacion_reserva where id_reserva=" . $idReserva;
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function verUnico($id) {
        $sql = "select id,id_reserva,
            fecha,tipo,observacion,estatus from observacion_reserva where id=" . $id;
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function verPendientes() {
        $sql = "SELECT O.id,
O.id_reserva,
O.fecha,
O.observacion,
(SELECT numero_reserva FROM reserva WHERE id_reserva=O.id_reserva) AS 'numero_reserva',
O.tipo,
(SELECT nombre_usuario FROM usuario WHERE usuario.id_usuario = (SELECT id_usuario_reserva FROM reserva WHERE reserva.id_reserva=O.id_reserva))AS 'usuario' 
FROM observacion_reserva O WHERE O.estatus='PTE' AND O.fecha<" . time() . " AND (SELECT id_usuario_reserva FROM reserva WHERE id_reserva=O.id_reserva)=" . $this->session->userdata('id') . " ORDER BY O.fecha";
        
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function verPendientesAdministrador() {
        $sql = "SELECT O.id,
O.id_reserva,
O.fecha,
O.observacion,
(SELECT numero_reserva FROM reserva WHERE id_reserva=O.id_reserva) AS 'numero_reserva',
O.tipo,
(SELECT nombre_usuario FROM usuario WHERE usuario.id_usuario = (SELECT id_usuario_reserva FROM reserva WHERE reserva.id_reserva=O.id_reserva))AS 'usuario' 
FROM observacion_reserva O WHERE O.estatus='PTE' AND O.fecha<" . time() . " AND (SELECT id_usuario_reserva FROM reserva WHERE id_reserva=O.id_reserva) NOT IN(" . $this->session->userdata('id') . ") ORDER BY O.fecha";
        
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function verTodosPorReservaReporte($idReserva) {
        $sql = "select id,id_reserva,
            fecha,tipo,observacion,estatus from observacion_reserva where tipo not in('Interna') and id_reserva=" . $idReserva;
        $result = $this->classdb->select($sql);
        return $result;
    }

}

?>
