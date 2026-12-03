<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of classproducto
 *
 * @author sebastiantroya
 */
class Classproductoreserva extends CI_Model{
    //put your code here
    private $nombre;
    function __construct() {
        $this->nombre = "";
        parent::__construct();
        $this->load->model('classdb');
    }
    
    public function getNombre() {
        return $this->nombre;
    }

    public function setNombre($nombre) {
        $this->nombre = $nombre;
    }
    
    public function ingresar($idCodigoProducto){
        $datos=array(
            'producto'=>  $this->nombre,
            'id_codigo_producto_reserva'=>$idCodigoProducto
        );
        $this->classdb->insert('producto_reserva',$datos);
    }
    
    public function actualizar($idProducto,$idCodigoProducto){
        $datos=array(
            'producto'=>  $this->nombre,
            'id_codigo_producto_reserva'=>$idCodigoProducto
        );
        $where=array(
            'id'=>$idProducto
        );
        $this->classdb->update('producto_reserva',$datos,$where);
    }
    public function verTodos(){
        $sql="select id,producto,(select codigo from codigo_producto_reserva where id=id_codigo_producto_reserva) as 'codigo' from producto_reserva order by producto";
        $result=  $this->classdb->select($sql);
        return $result;
    }
    public function verUnico($id){
        $sql="select id,producto,id_codigo_producto_reserva from producto_reserva where id=".$id;
        $result=  $this->classdb->select($sql);
        return $result;
    }
    public function verPorCodigo($idCodigo){
        $sql="select id,producto from producto_reserva where id_codigo_producto_reserva=".$idCodigo." order by producto";
        $result=  $this->classdb->select($sql);
        return $result;
    }

}

?>
