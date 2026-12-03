<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of classciudad
 *
 * @author sebastiantroya
 */
class Classciudad extends CI_Model{
    //put your code here
    private $nombre;
    
    function __construct() {
        $this->nombre = "";
        parent::__construct();
        $this->load->model('classdb');
    }
    
    public function verTodos(){
        $sql="select id_ciudad, nombre_ciudad from ciudad order by nombre_ciudad";
        $result=  $this->classdb->select($sql);
        return $result;
    }

}

?>
