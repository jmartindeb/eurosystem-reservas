<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

class Classdisponibilidadexpediente extends CI_Model {

    private $twn;
    private $sgl;
    private $dbl;
    private $tpl;
    private $cuad;
    private $chd;
    private $edad_3;
    private $jr;
    private $tipo;

    function getTipo() {
        return $this->tipo;
    }

    function setTipo($tipo) {
        $this->tipo = $tipo;
    }

    function getTwn() {
        return $this->twn;
    }

    function getSgl() {
        return $this->sgl;
    }

    function getDbl() {
        return $this->dbl;
    }

    function getTpl() {
        return $this->tpl;
    }

    function getCuad() {
        return $this->cuad;
    }

    function getChd() {
        return $this->chd;
    }

    function getEdad_3() {
        return $this->edad_3;
    }

    function getJr() {
        return $this->jr;
    }

    function setTwn($twn) {
        $this->twn = $twn;
    }

    function setSgl($sgl) {
        $this->sgl = $sgl;
    }

    function setDbl($dbl) {
        $this->dbl = $dbl;
    }

    function setTpl($tpl) {
        $this->tpl = $tpl;
    }

    function setCuad($cuad) {
        $this->cuad = $cuad;
    }

    function setChd($chd) {
        $this->chd = $chd;
    }

    function setEdad_3($edad_3) {
        $this->edad_3 = $edad_3;
    }

    function setJr($jr) {
        $this->jr = $jr;
    }

    public function __construct() {

        parent::__construct();
        $this->load->model('classdb');
    }

    public function verPorExpedienteYTipo($idExpediente, $tipo) {
        $sql = "select id,twn,dbl,sgl,tpl,cuad,chd,edad_3,jr from disponibilidad_expediente where id_expediente=" . $idExpediente . " and tipo='" . $tipo . "'";

        $result = $this->classdb->select($sql);
        $datos = array(
            'id' => 0,
            'twn' => 0,
            'sgl' => 0,
            'dbl' => 0,
            'tpl' => 0,
            'cuad' => 0,
            'chd' => 0,
            'edad3' => 0,
            'jr' => 0
        );
        foreach ($result as $row) {
            $datos = array(
                'id' => $row['id'],
                'twn' => $row['twn'],
                'sgl' => $row['sgl'],
                'dbl' => $row['dbl'],
                'tpl' => $row['tpl'],
                'cuad' => $row['cuad'],
                'chd' => $row['chd'],
                'edad3' => $row['edad_3'],
                'jr' => $row['jr'],
            );
        }



        return $datos;
    }

    public function ingresar($idExpediente) {
        $datos = array(
            'twn' => $this->twn,
            'sgl' => $this->sgl,
            'tpl' => $this->tpl,
            'dbl' => $this->dbl,
            'cuad' => $this->cuad,
            'chd' => $this->chd,
            'edad_3' => $this->edad_3,
            'tipo' => $this->tipo,
            'id_expediente' => $idExpediente
        );
        $this->classdb->insert('disponibilidad_expediente', $datos);
    }

    public function actualizar($idExpediente) {

        $datos = array(
            'twn' => $this->twn,
            'sgl' => $this->sgl,
            'tpl' => $this->tpl,
            'dbl' => $this->dbl,
            'cuad' => $this->cuad,
            'chd' => $this->chd,
            'edad_3' => $this->edad_3,
            'jr' => $this->jr
        );
        $where = array(
            'id_expediente' => $idExpediente,
            'tipo' => $this->tipo
        );
        $this->classdb->update('disponibilidad_expediente', $datos, $where);
    }

    public function asignacionCupo($idExpediente) {
        $datos = $this->verPorExpedienteYTipo($idExpediente, $this->tipo);

        $datos = array(
            'twn' => (int) ($datos['twn']) - (int) ($this->twn),
            'sgl' => (int) ($datos['sgl']) - (int) ($this->sgl),
            'tpl' => (int) ($datos['tpl']) - (int) ($this->tpl),
            'dbl' => (int) ($datos['dbl']) - (int) ($this->dbl),
            'cuad' => (int) ($datos['cuad']) - (int) ($this->cuad),
            'chd' => (int) ($datos['chd']) - (int) ($this->chd),
            'edad_3' => (int) ($datos['edad3']) - (int) ($this->edad_3),
        );
        $where = array(
            'id_expediente' => $idExpediente,
            'tipo' => $this->tipo
        );
        $this->classdb->update('disponibilidad_expediente', $datos, $where);
    }

}
