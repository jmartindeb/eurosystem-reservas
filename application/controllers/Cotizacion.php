<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of cotizacion
 *
 * @author sebastiantroya
 */
class Cotizacion extends CI_Controller {

    //put your code here

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('id')) {
            redirect('login');
        }
    }

    function index() {
        $controller['controller'] = "lineaReserva";
        $this->load->view('header', $controller);
        $this->load->view('lineaReserva/vista', $datos);
        $this->load->view('footer');
    }

}
