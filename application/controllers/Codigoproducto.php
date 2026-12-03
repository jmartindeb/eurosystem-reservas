<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of codigoproducto
 *
 * @author sebastiantroya
 */
class Codigoproducto extends CI_Controller {

    //put your code here
    public function __construct() {
        parent::__construct();
        $this->load->model('classcodigoproducto');
        if (!$this->session->userdata('id')) {
            redirect('login');
        }
    }

    function index() {
        $datos['codigo'] = $this->verTodos();
        $datos['unico'] = $this->verUnico($_GET['id']);
        $this->load->view('header');
        $this->load->view('codigoProducto/vista', $datos);
        $this->load->view('footer');
    }

    private function verTodos() {
        $result = $this->classcodigoproducto->verTodos();
        $datos = array();
        foreach ($result as $row) {
            $datos[] = array(
                'id' => $row['id'],
                'codigo' => $row['codigo']
            );
        }
        return $datos;
    }

    private function verUnico($id) {
        $result = $this->classcodigoproducto->verUnico((int) ($id));
        $datos = array(
            'id' => "",
            'codigo' => ""
        );
        foreach ($result as $row) {
            $datos = array(
                'id' => $row['id'],
                'codigo' => $row['codigo']
            );
        }
        return $datos;
    }

    public function ingresar() {
        $this->classcodigoproducto->setCodigo($_POST['codigo']);
        $this->classcodigoproducto->ingresar();
        header('location:../codigoproducto?id=0');
    }

    public function actualizar() {
        $this->classcodigoproducto->setCodigo($_POST['codigo']);
        $this->classcodigoproducto->actualizar($_POST['idCodigo']);
        header('location:../codigoproducto?id=0');
    }

}

?>
