<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of transfer
 *
 * @author sebastiantroya
 */
class Transfer extends CI_Controller {

    //put your code here
    public function __construct() {
        parent::__construct();
        $this->load->model('classtransfer');
        if (!$this->session->userdata('id')) {
            redirect('login');
        }
    }

    public function index() {
        $id = 0;
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
        }
        $datos['transfer'] = $this->verTodos();
        $datos['unico'] = $this->verUnico($id);

        $this->load->view('header');
        $this->load->view('transfer/vista', $datos);
        $this->load->view('footer');
    }

    private function verTodos() {
        $result = $this->classtransfer->verTodos();
        $datos = array();
        foreach ($result as $row) {
            $datos[] = array(
                'id' => $row['id'],
                'nombre' => $row['nombre'],
                'codigo' => $row['codigo']
            );
        }
        return $datos;
    }

    private function verUnico($id) {
        $result = $this->classtransfer->verUnico($id);
        $datos = array(
            'id' => '',
            'nombre' => '',
            'codigo' => ''
        );
        foreach ($result as $row) {
            $datos = array(
                'id' => $row['id'],
                'nombre' => $row['nombre'],
                'codigo' => $row['codigo']
            );
        }
        return $datos;
    }

    public function ingresar() {
        $this->classtransfer->setNombre($_POST['nombre']);
        $this->classtransfer->setCodigo($_POST['codigo']);
        $this->classtransfer->ingresar();
        redirect('./transfer?id=0');
    }

    public function actualizar() {
        $this->classtransfer->setNombre($_POST['nombre']);
        $this->classtransfer->setCodigo($_POST['codigo']);
        $this->classtransfer->actualizar($_POST['idTransfer']);
        redirect('./transfer?id=0');
    }

}

?>
