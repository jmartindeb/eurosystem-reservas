<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of classcodigoproducto
 *
 * @author sebastiantroya
 */
class Classcodigoproducto extends CI_Model {

    //put your code here

    private $codigo;

    function __construct() {
        $this->codigo = "";
        parent::__construct();
        $this->load->model('classdb');
    }

    public function getCodigo() {
        return $this->codigo;
    }

    public function setCodigo($codigo) {
        $this->codigo = $codigo;
    }

    public function ingresar() {
        $datos = array(
            'codigo' => $this->codigo
        );
        $this->classdb->insert('codigo_producto_reserva', $datos);
    }

    public function actualizar($id) {
        $datos = array(
            'codigo' => $this->codigo
        );
        $where = array(
            'id' => $id
        );
        $this->classdb->update('codigo_producto_reserva', $datos, $where);
    }

    public function verTodos() {
        $sql = "select id, codigo from codigo_producto_reserva order by codigo";
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function verUnico($id) {
        $sql = "select id, codigo from codigo_producto_reserva where id=" . $id;
        $result = $this->classdb->select($sql);
        return $result;
    }

}

?>
