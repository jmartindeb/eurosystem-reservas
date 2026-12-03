<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of servicio
 *
 * @author sebastiantroya
 */
class Estatusservicio extends CI_Controller {

    //put your code here
    function __construct() {
        parent::__construct();
        $this->load->model('classestatusservicio');
        if (!$this->session->userdata('id')) {
            redirect('login');
        }
    }

    public function index() {
        $id = 0;
        if ($_GET['id']) {
            $id = $_GET['id'];
        }
        $datos['servicio'] = $this->verTodos();
        $datos['unico'] = $this->verunico($id);
        $this->load->view('header');
        $this->load->view('servicio/vista', $datos);
        $this->load->view('footer');
    }

    public function ingresar() {
        if ($_POST) {
            $this->classestatusservicio->setServicio($_POST['servicio']);
            $this->classestatusservicio->setCodigo($_POST['codigo']);
            $this->classestatusservicio->ingresar();
            header("location:../estatusservicio?id=0");
        } else {
            redirect('error');
        }
    }

    public function actualizar() {
        if ($_POST) {
            $this->classestatusservicio->setServicio($_POST['servicio']);
            $this->classestatusservicio->setCodigo($_POST['codigo']);
            $this->classestatusservicio->actualizar($_POST['idServicio']);
            header("location:../estatusservicio?id=0");
        } else {
            redirect('error');
        }
    }

    private function verTodos() {
        $result = $this->classestatusservicio->verTodos();
        $datos = array();
        foreach ($result as $row) {
            $datos[] = array(
                'id' => $row['id'],
                'servicio' => $row['estatus'],
                'codigo' => $row['codigo']
            );
        }

        return $datos;
    }

    private function verunico($id) {
        $result = $this->classestatusservicio->verUnico((int) ($id));
        $datos = array(
            'id' => '',
            'servicio' => '',
            'codigo' => ''
        );
        foreach ($result as $row) {
            $datos = array(
                'id' => $row['id'],
                'servicio' => $row['estatus'],
                'codigo' => $row['codigo']
            );
        }
        return $datos;
    }

}

?>
