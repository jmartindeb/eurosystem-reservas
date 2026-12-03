<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of classexpediente
 *
 * @author sebastiantroya
 */
class Classexpediente extends CI_Model {

    //put your code here

    private $id;
    private $nombre;
    private $programa;
    private $codProducto;
    private $producto;
    private $estado;

    function getId() {
        return $this->id;
    }

    function getNombre() {
        return $this->nombre;
    }

    function getPrograma() {
        return $this->programa;
    }

    function getCodProducto() {
        return $this->codProducto;
    }

    function getProducto() {
        return $this->producto;
    }

    function getEstado() {
        return $this->estado;
    }

    function setId($id) {
        $this->id = $id;
    }

    function setNombre($nombre) {
        $this->nombre = $nombre;
    }

    function setPrograma($programa) {
        $this->programa = $programa;
    }

    function setCodProducto($codProducto) {
        $this->codProducto = $codProducto;
    }

    function setProducto($producto) {
        $this->producto = $producto;
    }

    function setEstado($estado) {
        $this->estado = $estado;
    }

    public function __construct() {
        parent::__construct();
        $this->load->model('classdb');
    }

    public function ingresar() {
        $datos = array(
            'nombre' => $this->nombre,
            'programa' => $this->programa,
            'codigo_producto' => $this->codProducto,
            'producto' => $this->producto,
            'estado' => $this->estado
        );

        $this->classdb->insert('expediente', $datos);
    }

    public function verUltimo() {
        $sql = "select id from expediente order by id desc limit 0,1";
        $result = $this->classdb->select($sql);
        $id = 0;
        while ($row = mysqli_fetch_array($result)) {
            $id = $row['id'];
        }
        return $id;
    }

    public function verTodos($order = 'asc') {
        $sql = "select E.id, E.nombre, E.programa,E.producto,(select codigo from codigo_producto_reserva where id=E.codigo_producto)as 'codigo',(select P.producto from producto_reserva P where P.id=E.producto)as 'producto' from expediente E where E.estado=1 order by id " . $order;
        $datos = array();
        $result = $this->classdb->select($sql);
        
        while ($row = mysqli_fetch_array($result)) {
            $datos[] = array(
                'id' => $row['id'],
                'nombre' => $row['nombre'],
                'programa' => $row['programa'],
                'codigo' => $row['codigo'],
                'producto' => $row['producto'],
            );
        }
        return $datos;
    }

    public function verDatosPorExpediente($expediente) {
        $sql = "select E.id, E.nombre, E.programa,E.producto,(select codigo from codigo_producto_reserva where id=E.codigo_producto)as 'codigo',(select P.producto from producto_reserva P where P.id=E.producto)as 'producto' from expediente E where E.nombre='" . $expediente . "'";
        $result = $this->classdb->select($sql);


        $datos = array();
        while ($row = mysqli_fetch_array($result)) {
            $datos['id'] = $row['id'];
            $datos['nombre'] = $row['nombre'];
            $datos['programa'] = $row['programa'];
            $datos['codigo'] = $row['codigo'];
            $datos['producto'] = $row['producto'];
        }
        return $datos;
    }

    public function verUnico($id) {
        $sql = "select E.id, E.nombre, E.programa,E.producto,(select codigo from codigo_producto_reserva where id=E.codigo_producto)as 'codigo',(select P.producto from producto_reserva P where P.id=E.producto)as 'producto' from expediente E where E.id=" . $id;

        $result = $this->classdb->select($sql);


        $datos = array();
        while ($row = mysqli_fetch_array($result)) {
            $datos['id'] = $row['id'];
            $datos['nombre'] = $row['nombre'];
            $datos['programa'] = $row['programa'];
            $datos['codigo'] = $row['codigo'];
            $datos['producto'] = $row['producto'];
        }
        return $datos;
    }

}
