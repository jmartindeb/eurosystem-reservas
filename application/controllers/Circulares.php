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
class Circulares extends CI_Controller {

    //put your code here

    private $pathFisico;
    private $path;

    function __construct() {
        parent::__construct();
        $this->load->model('classcircular');
        if (!$this->session->userdata('id')) {
            redirect('login');
        }
        $this->pathFisico='/home/f83srht7/public_html/circulares/';
        $this->path='http://circulares.eurolatina.travel/';
    }

    public function index(){


    	 $header['controller'] = "circulares";

    	 $datos=array();
    	 $datos['lista']=$this->classcircular->verTodos();
    	 $datos['path']=$this->path;
    	 

        $this->load->view('header', $header);
        $this->load->view('Circulares/vista', $datos);
        $this->load->view('footer');
    }

    public function ingresar(){

    	$codigo=$_POST['codigo'];
    	$nombre=$codigo.date("Ymd").".jpg";
    	$pathImagen=$this->path.$nombre;
    	$principal=$_POST['principal'];

    	copy($_FILES['imagen']['tmp_name'], $this->pathFisico.$nombre);

    	$this->classcircular->setCodigo($codigo);
    	$this->classcircular->setPath($nombre);
    	$this->classcircular->setPrincipal($principal);
    	$this->classcircular->ingresar();
    	redirect('./circulares?id=0');
    	



    }

    public function principal(){
    	$this->classcircular->principal($_GET['id']);
    	redirect('./circulares?id=0');
    }
    public function encerar(){
    	$this->classcircular->encerar();
    	redirect('./circulares?id=0');
    }

    public function eliminar(){

    	$unico=$this->classcircular->verUnico($_GET['id']);
    	while($row=mysqli_fetch_array($unico)){
    		@unlink($this->pathFisico.$row['path']);
    	}
    	$this->classcircular->eliminar($_GET['id']);
    	redirect('./circulares?id=0');

    }

}