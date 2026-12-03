<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of classcontacto
 *
 * @author sebastiantroya
 */
class Classcontacto extends CI_Model {

    //put your code here

    function __construct() {
        parent::__construct();
        $this->load->model('classdb');
    }

    public function verPorClienteParaReserva($idCliente) {
        $sql = "select id_contacto,nombre_contacto,apellido_contacto,email_contacto from contacto where proveedor_contacto=0 and cliente_contacto=" . $idCliente . " order by nombre_contacto";
        $result = $this->classdb->select($sql);
        return $result;
    }

}

?>
