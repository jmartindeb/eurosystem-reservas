<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of clastransfer
 *
 * @author sebastiantroya
 */
class Classtransfer extends CI_Model {

    //put your code here

    private $nombre;
    private $codigo;

    function __construct() {
        $this->nombre = "";
        $this->codigo = "";
        parent::__construct();
        $this->load->model('classdb');
    }

    public function getNombre() {
        return $this->nombre;
    }

    public function setNombre($nombre) {
        $this->nombre = $nombre;
    }

    public function getCodigo() {
        return $this->codigo;
    }

    public function setCodigo($codigo) {
        $this->codigo = $codigo;
    }

    public function ingresar() {
        $datos = array(
            'nombre' => $this->nombre,
            'codigo' => $this->codigo
        );
        $this->classdb->insert('transfer', $datos);
    }

    public function actualizar($id) {
        $datos = array(
            'nombre' => $this->nombre,
            'codigo' => $this->codigo
        );
        $where = array('id' => $id);

        $this->classdb->update('transfer', $datos, $where);
    }
    
    public function verTodos(){
        $sql="select id, nombre, codigo from transfer order by nombre";
        $result=  $this->classdb->select($sql);
        return $result;
    }
    
    public function verUnico($id){
        $sql="select id, nombre, codigo from transfer where id=".$id;
        $result=  $this->classdb->select($sql);
        return $result;
    }
    
    
    

}

?>
