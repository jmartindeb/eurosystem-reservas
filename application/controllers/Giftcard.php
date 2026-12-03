<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

class Giftcard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('id')) {
            redirect('login');
        }
        $this->load->model('classlineareserva');
         $this->load->library('ExportDataExcel');
    }

    public function index() {

        $desde = date("Y-m-d");
        $hasta = date("Y-m-d");
        $estado = '';

        if (isset($_GET['desde'])) {
            
            $desde = $_GET['desde'];
        }
        if (isset($_GET['hasta'])) {
            
            $hasta = $_GET['hasta'];
        }
        if (isset($_GET['estado'])) {
            $estado = $_GET['estado'];
        }
        $header['controller'] = "giftcard";
        $datos['lista'] = $this->verGitCard($desde, $hasta, $estado);
        $datos['datos'] = array(
            'desde' => $desde,
            'hasta' => $hasta,
            'estado' => $estado
        );
        $this->load->view('header', $header);
        $this->load->view('giftcard/giftcard', $datos);
        $this->load->view('footer');
    }

    private function verGitCard($desde, $hasta, $estado) {


        $datos = $this->classlineareserva->verGitCard($desde, $hasta, $estado);
        return $datos;
    }
    
    public function exportar(){
        $desde=  $_GET['desde'];
        $hasta=  $_GET['hasta'];
        $estado=  $_GET['estado'];
        $lista = $this->verGitCard($desde, $hasta, $estado);

        $exportData = new ExportDataExcel('browser', 'giftcard.xml');
        $exportData->initialize();

        $exportData->addRow(array(
            "Reserva",
            "Operador",
            "Fecha Inicio",
            "Agencia",
            "Contacto",
            "Ruc",
            "Importe",            
        ));

        foreach ($lista as $list) {
            $exportData->addRow(array(
                $list['numeroReserva'],
                $list['operador'],
                $list['fechaInicio'],
                $list['agencia'],
                $list['contacto'],
                $list['ruc'],
                number_format($list['total'],2,'.','') 
            ));


        } 
        
       
         $exportData->finalize();
        exit();
    }

}
