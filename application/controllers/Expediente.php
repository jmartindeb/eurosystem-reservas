<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

class Expediente extends CI_Controller
{

    public function __construct()
    {

        parent::__construct();
        $this->load->model('classdisponibilidadexpediente');
        $this->load->model('classexpediente');
        $this->load->model('classcodigoproducto');

        $this->load->model('classtiposervicio');
        $this->load->model('classproveedor');

        if (!$this->session->userdata('id')) {
            redirect('login');
        }
    }

    public function index()
    {
        redirect($this->config->item('urlFile') . '/login-external?token=' .
            $this->config->item('tokenFile') . '&user=' . $this->session->userdata('correo'));
    }

    private function verCodigoProducto()
    {
        $result = $this->classcodigoproducto->verTodos();
        $datos = array();
        while ($row = mysqli_fetch_array($result)) {
            $datos[] = array(
                'id' => $row[0],
                'codigo' => $row[1]
            );
        }
        return $datos;
    }

    public function ingresar()
    {


        $this->classexpediente->setNombre($_POST['nombre']);
        $this->classexpediente->setPrograma($_POST['programa']);
        $this->classexpediente->setCodProducto($_POST['codigoProductoReserva']);
        $this->classexpediente->setProducto($_POST['productoReserva']);
        $this->classexpediente->setEstado($_POST['estado']);
        $this->classexpediente->ingresar();

        $idExpediente = $this->classexpediente->verUltimo();

        $this->classdisponibilidadexpediente->setTwn(0);
        $this->classdisponibilidadexpediente->setSgl(0);
        $this->classdisponibilidadexpediente->setDbl(0);
        $this->classdisponibilidadexpediente->setCuad(0);
        $this->classdisponibilidadexpediente->setChd(0);
        $this->classdisponibilidadexpediente->setEdad_3(0);
        $this->classdisponibilidadexpediente->setJr(0);
        $this->classdisponibilidadexpediente->setTpl(0);


        $this->classdisponibilidadexpediente->setTipo('aereo');
        $this->classdisponibilidadexpediente->ingresar($idExpediente);

        $this->classdisponibilidadexpediente->setTipo('aereoterrestre');
        $this->classdisponibilidadexpediente->ingresar($idExpediente);



        header('location:' . base_url() . index_page() . 'expediente');
    }
}
