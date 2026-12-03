<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of classlineareserva
 *
 * @author sebastiantroya
 */
class Classcircular extends CI_Model {

    private $id;
    private $codigo;
    private $path;
    private $principal;

    public function __construct() {

        parent::__construct();
        $this->load->model('classdb');
    }

    function setId($id) {
        $this->id = $id;
    }

    function setCodigo($codigo) {
        $this->codigo = $codigo;
    }

    function setPath($path) {
        $this->path = $path;
    }

    function setPrincipal($principal) {
        $this->principal = $principal;
    }

    public function verTodos() {
        $sql = "select * from circulares order by id desc";

        $result = $this->classdb->select($sql);

        return $result;
    }

    public function ingresar() {

        if($this->principal==1){
            $sql="update circulares set principal=0";
            $this->classdb->select($sql);
        }
        $datos = array(
            'codigo' => $this->codigo,
            'path' => $this->path,
            'principal' => $this->principal,
        );
        $this->classdb->insert('circulares', $datos);
    }

    public function verUnico($id){
        $sql="select * from circulares where id=".$id;
        $result=$this->classdb->select($sql);
        return $result;



    }



    public function principal($id) {
        $sql="update circulares set principal=0";
        $this->classdb->select($sql);
        $sql="update circulares set principal=1 where id=".$id;
        $this->classdb->select($sql);
    }

    public function encerar(){
        $sql="update circulares set principal=0";
        $this->classdb->select($sql);
    }

    public function eliminar($id) {
        $sql = "delete from circulares where id=" . $id;
        $this->classdb->select($sql);
    }

}
