<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of productoreserva
 *
 * @author sebastiantroya
 */
class Productoreserva extends CI_Controller {

    //put your code here

    public function __construct() {
        parent::__construct();
        $this->load->model('classproductoreserva');
        if (!$this->session->userdata('id')) {
            redirect('login');
        }
    }

    public function index() {
        $datos['producto'] = $this->verTodos();
        $datos['unico'] = $this->verUnico($_GET['id']);
        $datos['codigo'] = $this->verCodigoProducto();
        $this->load->view('header');
        $this->load->view('productoReserva/vista', $datos);
        $this->load->view('footer');
    }

    private function verTodos() {
        $result = $this->classproductoreserva->verTodos();
        $datos = array();
        foreach ($result as $row) {
            $datos[] = array(
                'id' => $row['id'],
                'producto' => $row['producto'],
                'codigoProducto' => $row['codigo']
            );
        }

        return $datos;
    }

    private function verUnico($id) {
        $result = $this->classproductoreserva->verUnico((int) ($id));
        $datos = array(
            'id' => "",
            'producto' => "",
            'idCodigoProducto' => ""
        );
        foreach ($result as $row) {
            $datos = array(
                'id' => $row['id'],
                'producto' => $row['producto'],
                'idCodigoProducto' => $row['id_codigo_producto_reserva']
            );
        }

        return $datos;
    }

    private function verCodigoProducto() {
        $this->load->model('classcodigoproducto');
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

    public function ingresar() {
        $this->classproductoreserva->setNombre($_POST['producto']);
        $this->classproductoreserva->ingresar($_POST['codigoProducto']);
        header('location:../productoreserva?id=0');
    }

    public function actualizar() {
        $this->classproductoreserva->setNombre($_POST['producto']);
        $this->classproductoreserva->actualizar($_POST['idProducto'], $_POST['codigoProducto']);
        header('location:../productoreserva?id=0');
    }

    public function verPorCodigoJSON() {
        $result = $this->classproductoreserva->verPorCodigo($_POST['idCodigo']);
        $datos = array();
        foreach ($result as $row) {
            $datos[] = array(
                'id' => $row['id'],
                'data' => $row['producto']
            );
        }
        echo json_encode($datos);
    }

}

?>
