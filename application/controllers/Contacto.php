<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of contacto
 *
 * @author sebastiantroya
 */
class Contacto extends CI_Controller {

    //put your code here

    function __construct() {
        parent::__construct();
        $this->load->model('classcontacto');
        if (!$this->session->userdata('id')) {
            redirect('login');
        }
    }

    public function verPorClienteParaReservaJSON() {
        $result = $this->classcontacto->verPorClienteParaReserva($_POST['idCliente']);
        $datos = array();
        foreach ($result as $row) {
            $datos[] = array(
                'id' => $row['id_contacto'],
                'nombre' => strtoupper($row['nombre_contacto'] . " " . $row['apellido_contacto']),
                'email' => strtoupper($row['email_contacto'])
            );
        }
        echo json_encode($datos);
    }

}

?>
