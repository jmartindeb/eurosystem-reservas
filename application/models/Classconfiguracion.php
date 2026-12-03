<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of classconfiguracion
 *
 * @author sebastiantroya
 */
class Classconfiguracion extends CI_Model {

    //put your code here

    private $numeroReserva;
    private $isd;
    private $margen;
    private $iva;
    private $tarifa;
    private $ct;
    private $comisionAgencia;
    private $porcentaje;
    private $formatoFecha;
    private $numeroCotizacion;

    function __construct() {
        parent::__construct();

        $this->verNumeroreserva();
        $this->isd = 0.05;
        $this->margen = 0.80;
        $this->iva = 0.15;
        $this->tarifa = 15;
        $this->ct = 0.0457;
        $this->comisionAgencia = 0.10;
        $this->porcentaje = 0.01;
        $this->formatoFecha = 'Y-m-d';
    }

    public function getIsd() {
        return $this->isd;
    }

    public function getMargen() {
        return $this->margen;
    }

    public function getIva() {
        return $this->iva;
    }

    public function getTarifa() {
        return $this->tarifa;
    }

    public function getCt() {
        return $this->ct;
    }

    public function getComisionAgencia() {
        return $this->comisionAgencia;
    }

    public function getPorcentaje() {
        return $this->porcentaje;
    }

    public function getFormatoFecha() {
        return $this->formatoFecha;
    }

    public function verNumeroCotizacion() {
        $this->load->model('classdb');
        $sql = "select numero_cotizacion from configuracion where id=1";
        $result = $this->classdb->select($sql);
        $coti = 0;
        foreach ($result as $row) {
            $coti = $row['numero_cotizacion'];
        }
        return $coti;
    }

    public function actualizarNumeroCotizacion() {
        $this->load->model('classdb');
        $coti = $this->verNumeroCotizacion();
        $coti += 1;
        $datos = array(
            'numero_cotizacion' => $coti
        );
        $where = array('id' => 1);
        $this->classdb->update('configuracion', $datos, $where);
    }

    public function verNumeroreserva() {
        $this->load->model('classdb');
        $sql = "select numero_reserva from configuracion where id=1";
        $result = $this->classdb->select($sql);

        foreach ($result as $row) {
            $this->numeroReserva = $row['numero_reserva'];
        }
    }

    public function getNumeroReserva() {
        return $this->numeroReserva;
    }

    public function actualizarReserva($numeroReserva) {
        $datos = array(
            'numero_reserva' => $numeroReserva
        );
        $where = array('id' => 1);
        $this->classdb->update('configuracion', $datos, $where);
    }

}

?>
