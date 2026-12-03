<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of tiposervicio
 *
 * @author sebastiantroya
 */
class Tiposervicio extends CI_Controller {

    //put your code here
    function __construct() {
        parent::__construct();
        $this->load->model('classtiposervicio');
        if (!$this->session->userdata('id')) {
            redirect('login');
        }
    }

    public function index() {
        $id = 0;
        if ($_GET['id']) {
            $id = $_GET['id'];
        }
        $datos['tipoServicio'] = $this->verTodos();
        $datos['unico'] = $this->verunico($id);

        $this->load->view('header');
        $this->load->view('tipoServicio/vista', $datos);
        $this->load->view('footer');
    }

    public function ingresar() {
        if ($_POST) {
            $this->classtiposervicio->setTipoServicio($_POST['tipoServicio']);
            $this->classtiposervicio->setCodigo($_POST['codigo']);
            $this->classtiposervicio->ingresar();
            header("location:../tiposervicio?id=0");
        } else {
            redirect('error');
        }
    }

    public function actualizar() {
        if ($_POST) {
            $this->classtiposervicio->setTipoServicio($_POST['tipoServicio']);
            $this->classtiposervicio->setCodigo($_POST['codigo']);
            $this->classtiposervicio->actualizar($_POST['idTipoServicio']);
            header("location:../tiposervicio?id=0");
        } else {
            redirect('error');
        }
    }

    private function verTodos() {
        $result = $this->classtiposervicio->verTodos();
        $datos = array();
        foreach ($result as $row) {
            $datos[] = array(
                'id' => $row['id'],
                'tipoServicio' => $row['tipo_servicio'],
                'codigo' => $row['codigo']
            );
        }
        return $datos;
    }

    private function verunico($id) {
        $result = $this->classtiposervicio->verUnico((int) ($id));
        $datos = array(
            'id' => "",
            'tipoServicio' => "",
            'codigo' => ""
        );
        foreach ($result as $row) {
            $datos = array(
                'id' => $row['id'],
                'tipoServicio' => $row['tipo_servicio'],
                'codigo' => $row['codigo']
            );
        }
        return $datos;
    }

}

?>
