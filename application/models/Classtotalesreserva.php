<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of classtotalesreserva
 *
 * @author sebastiantroya
 */
class Classtotalesreserva extends CI_Model {

    //put your code here

    private $precioPersona;
    private $isd;
    private $margen;
    private $iva;
    private $efectivo;
    private $ct;
    private $ivaTotal;
    private $totalPax;
    private $habitacion;

    function __construct() {
        $this->precioPersona = "";
        $this->isd = "";
        $this->margen = "";
        $this->iva = "";
        $this->efectivo = "";
        $this->ct = "";
        $this->ivaTotal = "";
        $this->totalPax = "";
        $this->habitacion = "";
        parent::__construct();
        $this->load->model('classdb');
    }

    public function getPrecioPersona() {
        return $this->precioPersona;
    }

    public function setPrecioPersona($precioPersona) {
        $this->precioPersona = $precioPersona;
    }

    public function getIsd() {
        return $this->isd;
    }

    public function setIsd($isd) {
        $this->isd = $isd;
    }

    public function getMargen() {
        return $this->margen;
    }

    public function setMargen($margen) {
        $this->margen = $margen;
    }

    public function getIva() {
        return $this->iva;
    }

    public function setIva($iva) {
        $this->iva = $iva;
    }

    public function getEfectivo() {
        return $this->efectivo;
    }

    public function setEfectivo($efectivo) {
        $this->efectivo = $efectivo;
    }

    public function getCt() {
        return $this->ct;
    }

    public function setCt($ct) {
        $this->ct = $ct;
    }

    public function getIvaTotal() {
        return $this->ivaTotal;
    }

    public function setIvaTotal($ivaTotal) {
        $this->ivaTotal = $ivaTotal;
    }

    public function getTotalPax() {
        return $this->totalPax;
    }

    public function setTotalPax($totalPax) {
        $this->totalPax = $totalPax;
    }

    public function getHabitacion() {
        return $this->habitacion;
    }

    public function setHabitacion($habitacion) {
        $this->habitacion = $habitacion;
    }

    public function ingresar($idReserva) {
        $datos = array(
            'id_reserva' => $idReserva,
            'habitacion' => $this->habitacion,
            'precio_persona' => $this->precioPersona,
            'isd' => $this->isd,
            'margen' => $this->margen,
            'iva' => $this->iva,
            'efectivo' => $this->efectivo,
            'ct' => $this->ct,
            'iva_total' => $this->ivaTotal,
            'total_x_pax' => $this->totalPax,
            
        );
        $this->classdb->insert('totales_reserva', $datos);
    }
    
    public function ingresarCotizacion($idReserva,$numeroCotizacion) {
        $datos = array(
            'id_reserva' => $idReserva,
            'habitacion' => $this->habitacion,
            'precio_persona' => $this->precioPersona,
            'isd' => $this->isd,
            'margen' => $this->margen,
            'iva' => $this->iva,
            'efectivo' => $this->efectivo,
            'ct' => $this->ct,
            'iva_total' => $this->ivaTotal,
            'total_x_pax' => $this->totalPax,
            'numero_cotizacion'=>$numeroCotizacion
            
        );
        $this->classdb->insert('totales_cotizacion', $datos);
    }

    public function verDatosLineaReserva($idReserva) {
        $sql = "select sum(neto_twn),sum(neto_sgl),sum(neto_tpl),sum(neto_cuad),sum(neto_chd),sum(neto_3_edad) from linea_reserva where id_reserva=" . $idReserva;
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function actualizar($idReserva) {
        $datos = array(
            'habitacion' => $this->habitacion,
            'precio_persona' => $this->precioPersona,
            'isd' => $this->isd,
            'margen' => $this->margen,
            'iva' => $this->iva,
            'efectivo' => $this->efectivo,
            'ct' => $this->ct,
            'iva_total' => $this->ivaTotal,
            'total_x_pax' => $this->totalPax
        );
        $where = array('id_reserva' => $idReserva);
        $this->classdb->update('totales_reserva', $datos, $wheres);
    }

    public function eliminar($idReserva) {
        $where = array('id_reserva' => $idReserva);
        $this->classdb->delete('totales_reserva', $where);
    }

}

?>
