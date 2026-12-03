<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of classcliente
 *
 * @author sebastiantroya
 */
class Classcliente extends CI_Model{
    //put your code here
    
    function __construct() {
        parent::__construct();
        $this->load->model('classdb');
    }
    public function verTodosParaReserva(){
        $sql="select id_cliente,nombre_cliente from cliente where estado=1 order by nombre_cliente";
        $result=  $this->classdb->select($sql);
        return $result;
        
    }
}

?>
