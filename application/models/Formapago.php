<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

class Formapago extends CI_Model {

    private $id;
    private $descripcion;

    public function __construct() {
        parent::__construct();
    }

    function getId() {
        return $this->id;
    }

    function getDescripcion() {
        return $this->descripcion;
    }

    function setId($id) {
        $this->id = $id;
    }

    function setDescripcion($descripcion) {
        $this->descripcion = $descripcion;
    }

    public function verTodos() {
        $sql = "select * from forma_pago";
        $result = $this->db->query($sql)->result();
        return $result;
    }

    public function verUnico($id) {
        $sql = "select * from forma_pago where id=" . $id;
        $result = $this->db->query($sql)->result();
        return $result[0];
    }

}
