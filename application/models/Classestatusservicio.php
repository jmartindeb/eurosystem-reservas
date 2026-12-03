<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of classservicio
 *
 * @author sebastiantroya
 */
class Classestatusservicio extends CI_Model {

    //put your code here

    private $servicio;
    private $codigo;

    function __construct() {
        $this->servicio = "";
        $this->codigo = "";
        parent::__construct();
        $this->load->model('classdb');
    }

    public function getServicio() {
        return $this->servicio;
    }

    public function setServicio($servicio) {
        $this->servicio = $servicio;
    }

    public function getCodigo() {
        return $this->codigo;
    }

    public function setCodigo($codigo) {
        $this->codigo = $codigo;
    }

    public function ingresar() {
        $datos = array(
            'estatus' => $this->servicio,
            'codigo' => $this->codigo
        );
        $this->classdb->insert('estatus_servicio', $datos);
    }

    public function actualizar($idServicio) {
        $datos = array(
            'estatus' => $this->servicio,
            'codigo' => $this->codigo
        );
        $where = array(
            'id' => $idServicio
        );
        $this->classdb->update('estatus_servicio', $datos, $where);
    }

    public function verTodos() {
        $sql = "select id,estatus,codigo from estatus_servicio order by estatus";
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function verUnico($id) {
        $sql = "select id,estatus,codigo from estatus_servicio where id=" . $id;
        $result = $this->classdb->select($sql);
        return $result;
    }

}

?>
