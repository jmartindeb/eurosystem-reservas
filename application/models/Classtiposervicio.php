<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of classtiposervicio
 *
 * @author sebastiantroya
 */
class Classtiposervicio extends CI_Model{
    //put your code here
     private $tipoServicio;
    private $codigo;

    function __construct() {
        $this->tipoServicio = "";
        $this->codigo = "";
        parent::__construct();
        $this->load->model('classdb');
    }
    public function getTipoServicio() {
        return $this->tipoServicio;
    }

    public function setTipoServicio($tipoServicio) {
        $this->tipoServicio = $tipoServicio;
    }

       

    public function getCodigo() {
        return $this->codigo;
    }

    public function setCodigo($codigo) {
        $this->codigo = $codigo;
    }

    public function ingresar() {
        $datos = array(
            'tipo_servicio' => $this->tipoServicio,
            'codigo' => $this->codigo
        );
        $this->classdb->insert('tipo_servicio', $datos);
    }

    public function actualizar($id) {
        $datos = array(
            'tipo_servicio' => $this->tipoServicio,
            'codigo' => $this->codigo
        );
        $where = array(
            'id' => $id
        );
        $this->classdb->update('tipo_servicio', $datos, $where);
    }

    public function verTodos() {
        $sql = "select id,tipo_servicio,codigo from tipo_servicio order by tipo_servicio";
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function verUnico($id) {
        $sql = "select id,tipo_servicio,codigo from tipo_servicio where id=" . $id;
        $result = $this->classdb->select($sql);
        return $result;
    }
}

?>
