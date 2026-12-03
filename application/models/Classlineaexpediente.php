<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of classlineareserva
 *
 * @author sebastiantroya
 */
class Classlineaexpediente extends CI_Model {

    //put your code here

    private $servicio;
    private $ciudadIn;
    private $fechaIn;
    private $ciudadOut;
    private $fechaOut;
    private $twn;
    private $numeroTwn;
    private $sgl;
    private $numeroSgl;
    private $tpl;
    private $numeroTpl;
    private $cuad;
    private $numeroCuad;
    private $chd;
    private $numeroChd;
    private $edad3;
    private $numeroEdad3;
    private $valorProveedor;
    private $valorISD;
    private $valorMargen;
    private $valorIva;
    private $valorNoComisionable;
    private $valorComisionable;
    private $precioEFCH;
    private $valorCt;
    private $ivaTotal;
    private $precioTotal;
    private $comisionAgencia;
    private $ivaAgencia;
    private $netoAgencia;
    private $gifCard;
    private $porcentaje;
    private $vuelo;
    private $compania;
    private $horaSalida;
    private $horaLlegada;
    private $visible;
    private $svcExtra;
    private $ncr;
    private $ncag0;
    private $ncag12;
    private $facturacion;
    private $cotizacion;
    private $numeroDbl;
    private $netoDbl;
    private $ajPrv;
    private $ajAg0;
    private $ajAg12;
    private $totalComisionAgencia;
    private $jr;
    private $numeroJr;

    function __construct() {
        $this->servicio = "";
        $this->ciudadIn = "";
        $this->fechaIn = "";
        $this->ciudadOut = "";
        $this->fechaOut = "";
        $this->twn = 0.0;
        $this->numeroTwn = 0;
        $this->sgl = 0.0;
        $this->numeroSgl = 0;
        $this->tpl = 0.0;
        $this->numeroTpl = 0.0;
        $this->cuad = 0.0;
        $this->numeroCuad = 0;
        $this->chd = 0.0;
        $this->numeroChd = 0;
        $this->edad3 = 0.0;
        $this->numeroEdad3 = 0;
        $this->valorProveedor = 0.0;
        $this->valorISD = 0.0;
        $this->valorMargen = 0.0;
        $this->valorIva = 0.0;
        $this->valorNoComisionable = 0.0;
        $this->valorComisionable = 0.0;
        $this->precioEFCH = 0.0;
        $this->valorCt = 0.0;
        $this->ivaTotal = 0.0;
        $this->precioTotal = 0.0;
        $this->comisionAgencia = 0.0;
        $this->ivaAgencia = 0.0;
        $this->netoAgencia = 0.0;
        $this->gifCard = 0.0;
        $this->porcentaje = 0.0;
        $this->vuelo = "";
        $this->compania = "";
        $this->horaSalida = "";
        $this->horaLlegada = "";
        $this->visible = 1;
        $this->svcExtra = 0.0;
        $this->ncr = 0.0;
        $this->ncag0 = 0.0;
        $this->ncag12 = 0.0;
        $this->facturacion = 'SI';
        $this->cotizacion = 0;

        $this->numeroDbl = 0.0;
        $this->netoDbl = 0.0;
        $this->ajPrv = 0.0;
        $this->ajAg0 = 0.0;
        $this->ajAg12 = 0.0;

        $this->totalComisionAgencia = 0.0;

        $this->jr = 0.0;
        $this->numeroJr = 0;


        parent::__construct();
        $this->load->model('classdb');
    }

    public function getJr() {
        return $this->jr;
    }

    public function getNumeroJr() {
        return $this->numeroJr;
    }

    public function setJr($jr) {
        $this->jr = $jr;
    }

    public function setNumeroJr($numeroJr) {
        $this->numeroJr = $numeroJr;
    }

    public function getTotalComisionAgencia() {
        return $this->totalComisionAgencia;
    }

    public function setTotalComisionAgencia($totalComisionAgencia) {
        $this->totalComisionAgencia = $totalComisionAgencia;
    }

    public function getCotizacion() {
        return $this->cotizacion;
    }

    public function setCotizacion($cotizacion) {
        $this->cotizacion = $cotizacion;
    }

    public function getServicio() {
        return $this->servicio;
    }

    public function setServicio($servicio) {
        $this->servicio = $servicio;
    }

    public function getCiudadIn() {
        return $this->ciudadIn;
    }

    public function setCiudadIn($ciudadIn) {
        $this->ciudadIn = $ciudadIn;
    }

    public function getFechaIn() {
        return $this->fechaIn;
    }

    public function setFechaIn($fechaIn) {

        $this->fechaIn = strtotime($fechaIn);
    }

    public function getCiudadOut() {
        return $this->ciudadOut;
    }

    public function setCiudadOut($ciudadOut) {
        $this->ciudadOut = $ciudadOut;
    }

    public function getFechaOut() {
        return $this->fechaOut;
    }

    public function setFechaOut($fechaOut) {
        $this->fechaOut = strtotime(str_replace('/', '-', $fechaOut));
    }

    public function getTwn() {
        return $this->twn;
    }

    public function setTwn($twn) {
        $this->twn = $twn;
    }

    public function getNumeroTwn() {
        return $this->numeroTwn;
    }

    public function setNumeroTwn($numeroTwn) {
        $this->numeroTwn = $numeroTwn;
    }

    public function getSgl() {
        return $this->sgl;
    }

    public function setSgl($sgl) {
        $this->sgl = $sgl;
    }

    public function getNumeroSgl() {
        return $this->numeroSgl;
    }

    public function setNumeroSgl($numeroSgl) {
        $this->numeroSgl = $numeroSgl;
    }

    public function getPtl() {
        return $this->ptl;
    }

    public function getTpl() {
        return $this->tpl;
    }

    public function setTpl($tpl) {
        $this->tpl = $tpl;
    }

    public function getNumeroTpl() {
        return $this->numeroTpl;
    }

    public function setNumeroTpl($numeroTpl) {
        $this->numeroTpl = $numeroTpl;
    }

    public function setNumeroPtl($numeroPtl) {
        $this->numeroPtl = $numeroPtl;
    }

    public function getCuad() {
        return $this->cuad;
    }

    public function setCuad($cuad) {
        $this->cuad = $cuad;
    }

    public function getNumeroCuad() {
        return $this->numeroCuad;
    }

    public function setNumeroCuad($numeroCuad) {
        $this->numeroCuad = $numeroCuad;
    }

    public function getChd() {
        return $this->chd;
    }

    public function setChd($chd) {
        $this->chd = $chd;
    }

    public function getNumeroChd() {
        return $this->numeroChd;
    }

    public function setNumeroChd($numeroChd) {
        $this->numeroChd = $numeroChd;
    }

    public function getEdad3() {
        return $this->edad3;
    }

    public function setEdad3($edad3) {
        $this->edad3 = $edad3;
    }

    public function getNumeroEdad3() {
        return $this->numeroEdad3;
    }

    public function setNumeroEdad3($numeroEdad3) {
        $this->numeroEdad3 = $numeroEdad3;
    }

    public function getValorProveedor() {
        return $this->valorProveedor;
    }

    public function setValorProveedor($valorProveedor) {
        $this->valorProveedor = $valorProveedor;
    }

    public function getValorISD() {
        return $this->valorISD;
    }

    public function setValorISD($valorISD) {
        $this->valorISD = $valorISD;
    }

    public function getValorMargen() {
        return $this->valorMargen;
    }

    public function setValorMargen($valorMargen) {
        $this->valorMargen = $valorMargen;
    }

    public function getValorIva() {
        return $this->valorIva;
    }

    public function setValorIva($valorIva) {
        $this->valorIva = $valorIva;
    }

    public function getValorNoComisionable() {
        return $this->valorNoComisionable;
    }

    public function setValorNoComisionable($valorNoComisionable) {
        $this->valorNoComisionable = $valorNoComisionable;
    }

    public function getValorComisionable() {
        return $this->valorComisionable;
    }

    public function setValorComisionable($valorComisionable) {
        $this->valorComisionable = $valorComisionable;
    }

    public function getPrecioEFCH() {
        return $this->precioEFCH;
    }

    public function setPrecioEFCH($precioEFCH) {
        $this->precioEFCH = $precioEFCH;
    }

    public function getValorCt() {
        return $this->valorCt;
    }

    public function setValorCt($valorCt) {
        $this->valorCt = $valorCt;
    }

    public function getIvaTotal() {
        return $this->ivaTotal;
    }

    public function setIvaTotal($ivaTotal) {
        $this->ivaTotal = $ivaTotal;
    }

    public function getPrecioTotal() {
        return $this->precioTotal;
    }

    public function setPrecioTotal($precioTotal) {
        $this->precioTotal = $precioTotal;
    }

    public function getComisionAgencia() {
        return $this->comisionAgencia;
    }

    public function setComisionAgencia($comisionAgencia) {
        $this->comisionAgencia = $comisionAgencia;
    }

    public function getIvaAgencia() {
        return $this->ivaAgencia;
    }

    public function setIvaAgencia($ivaAgencia) {
        $this->ivaAgencia = $ivaAgencia;
    }

    public function getNetoAgencia() {
        return $this->netoAgencia;
    }

    public function setNetoAgencia($netoAgencia) {
        $this->netoAgencia = $netoAgencia;
    }

    public function getGifCard() {
        return $this->gifCard;
    }

    public function setGifCard($gifCard) {
        $this->gifCard = $gifCard;
    }

    public function getPorcentaje() {
        return $this->porcentaje;
    }

    public function setPorcentaje($porcentaje) {
        $this->porcentaje = $porcentaje;
    }

    public function getVuelo() {
        return $this->vuelo;
    }

    public function setVuelo($vuelo) {
        $this->vuelo = $vuelo;
    }

    public function getCompania() {
        return $this->compania;
    }

    public function setCompania($compania) {
        $this->compania = $compania;
    }

    public function getHoraSalida() {
        return $this->horaSalida;
    }

    public function setHoraSalida($horaSalida) {
        $this->horaSalida = $horaSalida;
    }

    public function getHoraLlegada() {
        return $this->horaLlegada;
    }

    public function setHoraLlegada($horaLlegada) {
        $this->horaLlegada = $horaLlegada;
    }

    public function getVisible() {
        return $this->visible;
    }

    public function setVisible($visible) {
        $this->visible = $visible;
    }

    public function getSvcExtra() {
        return $this->svcExtra;
    }

    public function setSvcExtra($svcExtra) {
        $this->svcExtra = $svcExtra;
    }

    public function getNcr() {
        return $this->ncr;
    }

    public function setNcr($ncr) {
        $this->ncr = $ncr;
    }

    public function getNcag0() {
        return $this->ncag0;
    }

    public function setNcag0($ncag0) {
        $this->ncag0 = $ncag0;
    }

    public function getNcag12() {
        return $this->ncag12;
    }

    public function setNcag12($ncag12) {
        $this->ncag12 = $ncag12;
    }

    public function getFacturacion() {
        return $this->facturacion;
    }

    public function setFacturacion($facturacion) {
        $this->facturacion = $facturacion;
    }

    public function getNumeroDbl() {
        return $this->numeroDbl;
    }

    public function getNetoDbl() {
        return $this->netoDbl;
    }

    public function getAjPrv() {
        return $this->ajPrv;
    }

    public function getAjAg0() {
        return $this->ajAg0;
    }

    public function getAjAg12() {
        return $this->ajAg12;
    }

    public function setNumeroDbl($numeroDbl) {
        $this->numeroDbl = $numeroDbl;
    }

    public function setNetoDbl($netoDbl) {
        $this->netoDbl = $netoDbl;
    }

    public function setAjPrv($ajPrv) {
        $this->ajPrv = $ajPrv;
    }

    public function setAjAg0($ajAg0) {
        $this->ajAg0 = $ajAg0;
    }

    public function setAjAg12($ajAg12) {
        $this->ajAg12 = $ajAg12;
    }

    public function ingresar($idExpediente, $idStatusServicio, $idTipoServicio, $idProveedor, $idenProveedor, $idPrestatario) {
        $estadoGiftCard = 'Abierto';
        if ($this->gifCard == '0.00') {
            $estadoGiftCard = 'Cerrado';
        }
        $datos = array(
            'id_expediente' => $idExpediente,
            'id_estatus_servicio' => $idStatusServicio,
            'id_tipo_servicio' => $idTipoServicio,
            'servicio' => $this->servicio,
            'ciudad_in' => $this->ciudadIn,
            'fecha_in' => $this->fechaIn,
            'ciudad_out' => $this->ciudadOut,
            'fecha_out' => $this->fechaOut,
            'id_proveedor' => $idProveedor,
            'iden_proveedor' => $idenProveedor,
            'neto_twn' => $this->twn,
            'numero_twn' => $this->numeroTwn,
            'neto_sgl' => $this->sgl,
            'numero_sgl' => $this->numeroSgl,
            'neto_tpl' => $this->tpl,
            'numero_tpl' => $this->numeroTpl,
            'neto_cuad' => $this->cuad,
            'numero_cuad' => $this->numeroCuad,
            'neto_chd' => $this->chd,
            'numero_chd' => $this->numeroChd,
            'neto_3_edad' => $this->edad3,
            'numero_3_edad' => $this->numeroEdad3,
            'total_proveedor' => $this->valorProveedor,
            'valor_isd' => $this->valorISD,
            'valor_margen' => $this->valorMargen,
            'valor_iva' => $this->valorIva,
            'valores_no_comisionables' => $this->valorNoComisionable,
            'valores_comisionables' => $this->valorComisionable,
            'precio_ef_ch' => $this->precioEFCH,
            'valor_ct' => $this->valorCt,
            'iva_total' => $this->ivaTotal,
            'precio_total' => $this->precioTotal,
            'comision_agencia' => $this->comisionAgencia,
            'iva_agencia' => $this->ivaAgencia,
            'neto_agencia' => $this->netoAgencia,
            'giftcard' => $this->gifCard,
            'porcentaje' => $this->porcentaje,
            'id_transfer' => $this->compania,
            'hora_salida' => $this->horaSalida,
            'hora_llegada' => $this->horaLlegada,
            'vuelo' => $this->vuelo,
            'visible' => $this->visible,
            'svc_extra' => $this->svcExtra,
            'ncprv' => $this->ncr,
            'ncag0' => $this->ncag0,
            'ncag12' => $this->ncag12,
            'estado_giftcard' => $estadoGiftCard,
            'facturacion' => $this->facturacion,
            'prestatario' => $idPrestatario,
            'numero_dbl' => $this->numeroDbl,
            'neto_dbl' => $this->netoDbl,
            'ajprv' => $this->ajPrv,
            'ajag0' => $this->ajAg0,
            'ajag12' => $this->ajAg12,
            'total_comision_agencia' => $this->totalComisionAgencia,
            'neto_jr' => $this->jr,
            'numero_jr' => $this->numeroJr,
        );
        $this->classdb->insert('linea_expediente', $datos);
    }

    public function actualizar($idLinea, $idExpediente, $idStatusServicio, $idTipoServicio, $idProveedor, $idenProveedor, $idPrestatario) {
        $estadoGiftCard = 'Abierto';
        if ($this->gifCard == '0.00') {
            $estadoGiftCard = 'Cerrado';
        }
        $datos = array(
            'id_expediente' => $idExpediente,
            'id_estatus_servicio' => $idStatusServicio,
            'id_tipo_servicio' => $idTipoServicio,
            'servicio' => $this->servicio,
            'ciudad_in' => $this->ciudadIn,
            'fecha_in' => $this->fechaIn,
            'ciudad_out' => $this->ciudadOut,
            'fecha_out' => $this->fechaOut,
            'id_proveedor' => $idProveedor,
            'iden_proveedor' => $idenProveedor,
            'neto_twn' => $this->twn,
            'numero_twn' => $this->numeroTwn,
            'neto_sgl' => $this->sgl,
            'numero_sgl' => $this->numeroSgl,
            'neto_tpl' => $this->tpl,
            'numero_tpl' => $this->numeroTpl,
            'neto_cuad' => $this->cuad,
            'numero_cuad' => $this->numeroCuad,
            'neto_chd' => $this->chd,
            'numero_chd' => $this->numeroChd,
            'neto_3_edad' => $this->edad3,
            'numero_3_edad' => $this->numeroEdad3,
            'total_proveedor' => $this->valorProveedor,
            'valor_isd' => $this->valorISD,
            'valor_margen' => $this->valorMargen,
            'valor_iva' => $this->valorIva,
            'valores_no_comisionables' => $this->valorNoComisionable,
            'valores_comisionables' => $this->valorComisionable,
            'precio_ef_ch' => $this->precioEFCH,
            'valor_ct' => $this->valorCt,
            'iva_total' => $this->ivaTotal,
            'precio_total' => $this->precioTotal,
            'comision_agencia' => $this->comisionAgencia,
            'iva_agencia' => $this->ivaAgencia,
            'neto_agencia' => $this->netoAgencia,
            'giftcard' => $this->gifCard,
            'estado_giftcard' => $estadoGiftCard,
            'porcentaje' => $this->porcentaje,
            'id_transfer' => $this->compania,
            'hora_salida' => $this->horaSalida,
            'hora_llegada' => $this->horaLlegada,
            'vuelo' => $this->vuelo,
            'visible' => $this->visible,
            'svc_extra' => $this->svcExtra,
            'ncprv' => $this->ncr,
            'ncag0' => $this->ncag0,
            'ncag12' => $this->ncag12,
            'facturacion' => $this->facturacion,
            'prestatario' => $idPrestatario,
            'numero_dbl' => $this->numeroDbl,
            'neto_dbl' => $this->netoDbl,
            'ajprv' => $this->ajPrv,
            'ajag0' => $this->ajAg0,
            'ajag12' => $this->ajAg12,
            'total_comision_agencia' => $this->totalComisionAgencia,
            'neto_jr' => $this->jr,
            'numero_jr' => $this->numeroJr,
        );
        $where = array(
            'id' => $idLinea
        );
        $this->classdb->update('linea_expediente', $datos, $where);
    }

    public function verTodoPorExpediente($idExpediente) {
        
        $sql = "select LR.id, (select codigo from tipo_servicio where id=LR.id_tipo_servicio),
            LR.servicio,(select C.nombre_ciudad from ciudad C where C.id_ciudad=LR.ciudad_in),
            LR.fecha_in,(select C.nombre_ciudad from ciudad C where C.id_ciudad=LR.ciudad_out),
            LR.fecha_out,
(select P.nombre_proveedor from proveedor P where P.id_proveedor=LR.id_proveedor),
            LR.id_expediente,neto_twn,numero_twn,neto_sgl,numero_sgl,neto_tpl,numero_tpl,neto_cuad,numero_cuad,
            neto_chd,numero_chd,neto_3_edad,numero_3_edad,total_proveedor,valor_isd,valor_margen,
            valor_iva,valores_no_comisionables,valores_comisionables,precio_ef_ch,
            valor_ct,iva_total,precio_total,comision_agencia,iva_agencia,neto_agencia,giftcard,porcentaje,
            (select codigo from estatus_servicio where id=id_estatus_servicio), id_estatus_servicio, id_transfer,hora_salida,hora_llegada,vuelo,
            visible,(select nombre from transfer where id=id_transfer),(select codigo from transfer where id=id_transfer),
            facturacion,
            
(select P.nombre_proveedor from proveedor P where P.id_proveedor=LR.prestatario),neto_dbl,numero_dbl,ajprv,ajag0,ajag12,total_comision_agencia
,neto_jr,numero_jr,iden_proveedor
            from linea_expediente LR where LR.id_expediente=" . $idExpediente . "   order by id desc";

//echo $sql;
        $result = $this->classdb->select($sql);
        return $result;
    }
    
     public function verTodoPorExpedienteReserva($idExpediente) {
        
        $sql = "select * from linea_expediente LR where LR.id_expediente=" . $idExpediente . "   order by id desc";

//echo $sql;
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function verTodoPorReservaYProveedor($idReserva, $idProveedor) {
        $sql = "select LR.id, (select codigo from tipo_servicio where id=LR.id_tipo_servicio),
            LR.servicio,(select C.nombre_ciudad from ciudad C where C.id_ciudad=LR.ciudad_in),
            LR.fecha_in,(select C.nombre_ciudad from ciudad C where C.id_ciudad=LR.ciudad_out),
            LR.fecha_out,
(select P.nombre_proveedor from proveedor P where P.id_proveedor=LR.id_proveedor),
            LR.id_reserva,neto_twn,numero_twn,neto_sgl,numero_sgl,neto_tpl,numero_tpl,neto_cuad,numero_cuad,
            neto_chd,numero_chd,neto_3_edad,numero_3_edad,total_proveedor,valor_isd,valor_margen,
            valor_iva,valores_no_comisionables,valores_comisionables,precio_ef_ch,
            valor_ct,iva_total,precio_total,comision_agencia,iva_agencia,neto_agencia,giftcard,porcentaje,
            (select codigo from estatus_servicio where id=id_estatus_servicio), id_estatus_servicio, id_transfer,hora_salida,hora_llegada,vuelo,
            visible,(select nombre from transfer where id=id_transfer),(select codigo from transfer where id=id_transfer),
            facturacion,  neto_dbl,numero_dbl,iden_proveedor
            from linea_reserva LR where LR.id_reserva=" . $idReserva . " and id_proveedor=" . $idProveedor . " order by id desc";

        $result = $this->classdb->select($sql);
        return $result;
    }

    public function verUnico($idLinea) {
        $sql = "select id,id_proveedor,id_tipo_servicio,servicio,ciudad_in,fecha_in,ciudad_out,fecha_out,
            neto_twn,numero_twn,neto_sgl,numero_sgl,neto_tpl,numero_tpl,neto_cuad,numero_cuad,neto_chd,numero_chd,
            neto_3_edad,numero_3_edad,total_proveedor,valor_isd,
            valor_margen,valor_iva,valores_no_comisionables,valores_comisionables,
            precio_ef_ch,valor_ct,iva_total,precio_total,comision_agencia,neto_agencia,
            iva_agencia,porcentaje,giftcard,id_transfer,hora_salida,hora_llegada,vuelo,id_estatus_servicio,iden_proveedor,
            visible,svc_extra,ncprv,ncag0,ncag12,facturacion,prestatario,neto_dbl,numero_dbl,ajprv,ajag0,ajag12,total_comision_agencia
            ,neto_jr,numero_jr 
from linea_expediente where id=" . $idLinea;


        $result = $this->classdb->select($sql);
        return $result;
    }

    public function verTotalesNEW($idReserva, $numeroCotizacion) {
        $datos = array();
        $sql = "select neto_twn, numero_twn,neto_dbl,numero_dbl,neto_sgl,numero_sgl,neto_tpl,numero_tpl,neto_cuad,numero_cuad,neto_chd,numero_chd,neto_3_edad,numero_3_edad,valor_isd,valor_margen,valor_iva,valor_ct,iva_total,precio_ef_ch,total_proveedor,neto_jr,numero_jr from linea_reserva where facturacion='SI' and id_reserva=" . $idReserva . " and numero_cotizacion=" . $numeroCotizacion;
        $result = $this->classdb->select($sql);
        while ($row = mysqli_fetch_array($result)) {

            $datos[] = array(
                'Twn' => $row[0],
                'numeroTwn' => $row[1],
                'Dbl' => $row[2],
                'numeroDbl' => $row[3],
                'Sgl' => $row[4],
                'numeroSgl' => $row[5],
                'Tpl' => $row[6],
                'numeroTpl' => $row[7],
                'Cuad' => $row[8],
                'numeroCuad' => $row[9],
                'Chd' => $row[10],
                'numeroChd' => $row[11],
                'Edad3' => $row[12],
                'numeroEdad3' => $row[13],
                'isd' => $row[14],
                'margen' => $row[15],
                'iva' => $row[16],
                'ct' => $row[17],
                'ivaTotal' => $row[18],
                'precioEFCH' => $row[19],
                'totalProveedor' => $row[20],
                'Jr' => $row[21],
                'numeroJr' => $row[22]
            );
        }
        return $datos;
    }

    public function verTotales($idReserva, $numeroCotizacion) {
        $datos = array();
        /* $sql="select neto_twn,neto_sgl,neto_tpl,neto_cuad,neto_chd,neto_3_edad,valor_isd,valor_margen,valor_iva,valor_ct from linea_reserva where id_reserva=".$idReserva;
          $result = $this->classdb->select($sql);
          while ($row = mysqli_fetch_array($result)) {
          $datos[] = array(
          'twn' => $row[0],
          'sgl' => $row[1],
          'tpl' => $row[2],
          'cuad' => $row[3],
          'chd' => $row[4],
          'edad3' => $row[5],
          'isd'=>$row[6],
          'margen'=>$row[7],
          'iva'=>$row[8],
          'ct'=>$row[9]
          );
          }
          return $datos; */

        $resultados = array();
        $datos = array('twn' => 0, 'sgl' => 0, 'tpl' => 0, 'cuad' => 0, 'chd' => 0, 'edad3' => 0, 'dbl' => 0);
        $sql = "select sum(neto_twn),sum(neto_sgl),sum(neto_tpl),sum(neto_cuad),sum(neto_chd),sum(neto_3_edad),sum(neto_dbl) from linea_reserva where facturacion='SI' and id_reserva=" . $idReserva . " and numero_cotizacion=" . $numeroCotizacion;
        $result = $this->classdb->select($sql);
        while ($row = mysqli_fetch_array($result)) {
            $datos = array(
                'twn' => $row[0],
                'sgl' => $row[1],
                'tpl' => $row[2],
                'cuad' => $row[3],
                'chd' => $row[4],
                'edad3' => $row[5],
                'dbl' => $row[6]
            );
        }
        $resultados['precio'] = $datos;

        $datos = array('twn' => 0, 'sgl' => 0, 'tpl' => 0, 'cuad' => 0, 'chd' => 0, 'edad3' => 0, 'dbl' => 0);

        $sql = "select sum(neto_twn),sum(neto_sgl)as sgl,sum(neto_tpl),sum(neto_cuad),sum(neto_chd),sum(neto_3_edad),sum(neto_dbl) from linea_reserva where facturacion='SI' and valor_isd>0 and id_reserva=" . $idReserva . " and numero_cotizacion=" . $numeroCotizacion;
        $result = $this->classdb->select($sql);
        $datos = array();
        while ($row = mysqli_fetch_array($result)) {
            $datos = array(
                'twn' => $row[0],
                'sgl' => $row[1],
                'tpl' => $row[2],
                'cuad' => $row[3],
                'chd' => $row[4],
                'edad3' => $row[5],
                'dbl' => $row[6]
            );
        }
        $resultados['isd'] = $datos;
        $datos = array('twn' => 0, 'sgl' => 0, 'tpl' => 0, 'cuad' => 0, 'chd' => 0, 'edad3' => 0, 'dbl' => 0);

        $sql = "select sum(neto_twn),sum(neto_sgl),sum(neto_tpl),sum(neto_cuad),sum(neto_chd),sum(neto_3_edad),sum(neto_dbl) from linea_reserva where facturacion='SI' and valor_margen<>0 and id_reserva=" . $idReserva . " and numero_cotizacion=" . $numeroCotizacion;
        $result = $this->classdb->select($sql);
        $datos = array();
        while ($row = mysqli_fetch_array($result)) {
            $datos = array(
                'twn' => $row[0],
                'sgl' => $row[1],
                'tpl' => $row[2],
                'cuad' => $row[3],
                'chd' => $row[4],
                'edad3' => $row[5],
                'dbl' => $row[6]
            );
        }
        $resultados['margen'] = $datos;
        $datos = array('twn' => 0, 'sgl' => 0, 'tpl' => 0, 'cuad' => 0, 'chd' => 0, 'edad3' => 0, 'dbl' => 0);
        $sql = "select sum(neto_twn),sum(neto_sgl),sum(neto_tpl),sum(neto_cuad),sum(neto_chd),sum(neto_3_edad),sum(neto_dbl) from linea_reserva where facturacion='SI' and valor_iva>0  and id_reserva=" . $idReserva . " and numero_cotizacion=" . $numeroCotizacion;
        $result = $this->classdb->select($sql);
        $datos = array();
        while ($row = mysqli_fetch_array($result)) {
            $datos = array(
                'twn' => $row[0],
                'sgl' => $row[1],
                'tpl' => $row[2],
                'cuad' => $row[3],
                'chd' => $row[4],
                'edad3' => $row[5],
                'dbl' => $row[6]
            );
        }
        $resultados['iva'] = $datos;


        $datos = array('twn' => 0, 'sgl' => 0, 'tpl' => 0, 'cuad' => 0, 'chd' => 0, 'edad3' => 0, 'dbl' => 0);
        $sql = "select sum(neto_twn),sum(neto_sgl),sum(neto_tpl),sum(neto_cuad),sum(neto_chd),sum(neto_3_edad), sum(neto_dbl) from linea_reserva where facturacion='SI' and valor_ct>0 and id_reserva=" . $idReserva . " and numero_cotizacion=" . $numeroCotizacion;
        $result = $this->classdb->select($sql);
        $datos = array();
        while ($row = mysqli_fetch_array($result)) {
            $datos = array(
                'twn' => $row[0],
                'sgl' => $row[1],
                'tpl' => $row[2],
                'cuad' => $row[3],
                'chd' => $row[4],
                'edad3' => $row[5],
                'dbl' => $row[6]
            );
        }
        $resultados['ct'] = $datos;



        return $resultados;
    }

    public function eliminar($id) {
        $where = array('id' => $id);
        $this->classdb->delete('linea_reserva', $where);
    }

    public function actualizarEstatus($idLinea, $idStatus) {
        $datos = array(
            'id_estatus_servicio' => $idStatus
        );
        $where = array(
            'id' => $idLinea
        );
        $this->classdb->update('linea_reserva', $datos, $where);
    }

    public function verProveedorPorReserva($idReserva) {
        $sql = "select L.id_proveedor,
(select nombre_proveedor from proveedor where id_proveedor=L.id_proveedor)
 from linea_reserva L where L.id_reserva=" . $idReserva . " and visible='SI' group by L.id_proveedor";
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function verTotalesProveedor($idReserva) {
        $sql = "select sum(total_proveedor),sum(valor_isd),sum(valor_margen),sum(valor_iva),sum(valor_ct),
            sum(valores_comisionables),sum(valores_no_comisionables),sum(neto_agencia)
            from linea_reserva where id_reserva=" . $idReserva . " and facturacion='SI' and cotizacion=0 and numero_cotizacion=0";
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function verTodoActivoPorReserva($idReserva) {
        $sql = "select LR.id, (select codigo from tipo_servicio where id=LR.id_tipo_servicio),
            LR.servicio,(select C.nombre_ciudad from ciudad C where C.id_ciudad=LR.ciudad_in),
            LR.fecha_in,(select C.nombre_ciudad from ciudad C where C.id_ciudad=LR.ciudad_out),
            LR.fecha_out,
(select P.nombre_proveedor from proveedor P where P.id_proveedor=LR.id_proveedor),
            LR.id_reserva,neto_twn,numero_twn,neto_sgl,numero_sgl,neto_tpl,numero_tpl,neto_cuad,numero_cuad,
            neto_chd,numero_chd,neto_3_edad,numero_3_edad,total_proveedor,valor_isd,valor_margen,
            valor_iva,valores_no_comisionables,valores_comisionables,precio_ef_ch,
            valor_ct,iva_total,precio_total,comision_agencia,iva_agencia,neto_agencia,giftcard,porcentaje,
            (select codigo from estatus_servicio where id=id_estatus_servicio), id_estatus_servicio, id_transfer,hora_salida,hora_llegada,vuelo,
            visible
            from linea_reserva LR where LR.id_reserva=" . $idReserva . " and visible='SI' order by id desc";

        $result = $this->classdb->select($sql);
        return $result;
    }

    public function totalesPorHabitacionPorReserva($idReserva, $cotizacion) {
        $sql = "select SUM(neto_twn*numero_twn), SUM(neto_sgl*numero_sgl),SUM(neto_tpl*numero_tpl),
            SUM(neto_cuad*numero_cuad),SUM(neto_chd*numero_chd),
            SUM(neto_3_edad*numero_3_edad),sum(neto_dbl*numero_dbl),SUM(neto_jr*numero_jr) from linea_reserva where id_reserva=" . $idReserva . " and visible='SI' and numero_cotizacion=" . $cotizacion;

        $result = $this->classdb->select($sql);
        return $result;
    }

    public function verTotalesFacturaPorReserva($idReserva, $cotizacion = '0') {
        $sql = "select LR.id, (select codigo from tipo_servicio where id=LR.id_tipo_servicio),
            LR.servicio,(select C.nombre_ciudad from ciudad C where C.id_ciudad=LR.ciudad_in),
            LR.fecha_in,(select C.nombre_ciudad from ciudad C where C.id_ciudad=LR.ciudad_out),
            LR.fecha_out,LR.valores_no_comisionables,LR.valores_comisionables,LR.comision_agencia,
            LR.neto_agencia,LR.giftcard,
            (select codigo from estatus_servicio where id=LR.id_estatus_servicio),
            estado_giftcard,precio_total,precio_ef_ch,(select codigo from estatus_servicio where id=id_estatus_servicio) as estatus
            
            from linea_reserva LR where LR.id_reserva=" . $idReserva . " and LR.visible='SI' and LR.numero_cotizacion=" . $cotizacion;


        $result = $this->classdb->select($sql);


        return $result;
    }

    public function verTotalesTotalesFacturaPorReserva($idReserva, $cotizacion = '0') {
        $sql = "select sum(valores_no_comisionables),sum(valores_comisionables),sum(comision_agencia),
            sum(neto_agencia),sum(giftcard) from  linea_reserva  where id_reserva=" . $idReserva . " and visible='SI' and numero_cotizacion=" . $cotizacion;
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function verTotalesLinea($idReserva, $cotizacion = '0') {
        $sql = "select sum(neto_twn) ,sum(numero_twn),
            sum(neto_sgl),sum(numero_sgl),
            sum(neto_tpl),sum(numero_tpl),
            sum(neto_cuad),sum(numero_cuad),
            sum(neto_chd),sum(numero_chd),
            sum(neto_3_edad),sum(numero_3_edad),
            sum(total_proveedor),sum(valor_isd),sum(valor_margen),sum(valor_iva),
            sum(valores_no_comisionables),sum(valores_comisionables),
            sum(precio_ef_ch),sum(valor_ct),sum(iva_total),sum(precio_total),
            sum(comision_agencia),sum(neto_agencia),sum(giftcard),sum(porcentaje),
            sum((select neto_twn*numero_twn)),sum((select neto_sgl*numero_sgl)),
            sum((select neto_tpl*numero_tpl)),sum((select neto_cuad*numero_cuad)),
            sum((select neto_chd*numero_chd)),sum((select neto_3_edad*numero_3_edad)),
            sum(iva_agencia),
            sum(neto_dbl),sum(numero_dbl),sum((select neto_dbl*numero_dbl)),sum(total_comision_agencia),
            sum(neto_jr),sum(numero_jr),sum((select neto_jr*numero_jr))



            from linea_reserva where facturacion='SI' and  id_reserva=" . $idReserva . " and numero_cotizacion=" . $cotizacion;
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function verTotalesLineaPorProveedor($idReserva, $idProveedor) {
        $sql = "select sum(neto_twn) ,sum(numero_twn),
            sum(neto_sgl),sum(numero_sgl),
            sum(neto_tpl),sum(numero_tpl),
            sum(neto_cuad),sum(numero_cuad),
            sum(neto_chd),sum(numero_chd),
            sum(neto_3_edad),sum(numero_3_edad),
            sum(total_proveedor),sum(valor_isd),sum(valor_margen),sum(valor_iva),
            sum(valores_no_comisionables),sum(valores_comisionables),
            sum(precio_ef_ch),sum(valor_ct),sum(iva_total),sum(precio_total),
            sum(comision_agencia),sum(neto_agencia),sum(giftcard),sum(porcentaje),
            sum((select neto_twn*numero_twn)),sum((select neto_sgl*numero_sgl)),
            sum((select neto_tpl*numero_tpl)),sum((select neto_cuad*numero_cuad)),
            sum((select neto_chd*numero_chd)),sum((select neto_3_edad*numero_3_edad)),
            sum(iva_agencia),sum(neto_dbl),sum(numero_dbl),sum((select neto_dbl*numero_dbl))



            from linea_reserva where facturacion='SI' and  id_reserva=" . $idReserva . " and id_proveedor=" . $idProveedor;
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function beneficioReserva($idReserva, $cotizacion) {
        //$sql = "select sum(valores_comisionables),sum(valores_comisionables*comision_agencia), sum(giftcard),sum(total_proveedor) from linea_reserva where id_reserva=" . $idReserva . " and visible='SI'";
        $sql = "select sum(neto_agencia),sum(total_proveedor),sum(giftcard) from linea_reserva where id_reserva=" . $idReserva . " and facturacion='SI' and numero_cotizacion=" . $cotizacion;

        $result = $this->classdb->select($sql);
        return $result;
    }

    public function cambiarEstadoGift($idLinea, $estado) {
        $datos = array(
            'estado_giftcard' => $estado
        );
        $where = array(
            'id' => $idLinea
        );
        $this->classdb->update('linea_reserva', $datos, $where);
    }

    public function convertirEnCotizacion($idLinea, $numero) {
        $datos = array(
            'cotizacion' => 1,
            'numero_cotizacion' => $numero
        );
        $where = array(
            'id' => $idLinea
        );
        $this->classdb->update('linea_reserva', $datos, $where);
    }

    public function convertirEnReserva($idLinea) {
        $datos = array(
            'cotizacion' => 0,
            'numero_cotizacion' => 0
        );
        $where = array(
            'id' => $idLinea
        );
        $this->classdb->update('linea_reserva', $datos, $where);
    }

    public function verCotizacionesPorReserva($idReserva) {
        $sql = "SELECT numero_cotizacion FROM `linea_reserva` WHERE id_reserva=" . $idReserva . " and numero_cotizacion!=0 group by numero_cotizacion";
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function ingresarCotizacion($idReserva, $idStatusServicio, $idTipoServicio, $idProveedor, $idenProveedor, $idPrestatario, $cotizacion) {
        $estadoGiftCard = 'Abierto';
        if ($this->gifCard == '0.00') {
            $estadoGiftCard = 'Cerrado';
        }
        $datos = array(
            'id_reserva' => $idReserva,
            'id_estatus_servicio' => $idStatusServicio,
            'id_tipo_servicio' => $idTipoServicio,
            'servicio' => $this->servicio,
            'ciudad_in' => $this->ciudadIn,
            'fecha_in' => $this->fechaIn,
            'ciudad_out' => $this->ciudadOut,
            'fecha_out' => $this->fechaOut,
            'id_proveedor' => $idProveedor,
            'iden_proveedor' => $idenProveedor,
            'neto_twn' => $this->twn,
            'numero_twn' => $this->numeroTwn,
            'neto_sgl' => $this->sgl,
            'numero_sgl' => $this->numeroSgl,
            'neto_tpl' => $this->tpl,
            'numero_tpl' => $this->numeroTpl,
            'neto_cuad' => $this->cuad,
            'numero_cuad' => $this->numeroCuad,
            'neto_chd' => $this->chd,
            'numero_chd' => $this->numeroChd,
            'neto_3_edad' => $this->edad3,
            'numero_3_edad' => $this->numeroEdad3,
            'total_proveedor' => $this->valorProveedor,
            'valor_isd' => $this->valorISD,
            'valor_margen' => $this->valorMargen,
            'valor_iva' => $this->valorIva,
            'valores_no_comisionables' => $this->valorNoComisionable,
            'valores_comisionables' => $this->valorComisionable,
            'precio_ef_ch' => $this->precioEFCH,
            'valor_ct' => $this->valorCt,
            'iva_total' => $this->ivaTotal,
            'precio_total' => $this->precioTotal,
            'comision_agencia' => $this->comisionAgencia,
            'iva_agencia' => $this->ivaAgencia,
            'neto_agencia' => $this->netoAgencia,
            'giftcard' => $this->gifCard,
            'porcentaje' => $this->porcentaje,
            'id_transfer' => $this->compania,
            'hora_salida' => $this->horaSalida,
            'hora_llegada' => $this->horaLlegada,
            'vuelo' => $this->vuelo,
            'visible' => $this->visible,
            'svc_extra' => $this->svcExtra,
            'ncprv' => $this->ncr,
            'ncag0' => $this->ncag0,
            'ncag12' => $this->ncag12,
            'estado_giftcard' => $estadoGiftCard,
            'facturacion' => $this->facturacion,
            'prestatario' => $idPrestatario,
            'numero_dbl' => $this->numeroDbl,
            'neto_dbl' => $this->netoDbl,
            'ajprv' => $this->ajPrv,
            'ajag0' => $this->ajAg0,
            'ajag12' => $this->ajAg12,
            'cotizacion' => '1',
            'numero_cotizacion' => $cotizacion,
            'total_comision_agencia' => $this->totalComisionAgencia,
            'neto_jr' => $this->jr,
            'numero_jr' => $this->numeroJr,
        );
        $this->classdb->insert('linea_reserva', $datos);
    }

    public function actualizarCotizacion($idLinea, $idReserva, $idStatusServicio, $idTipoServicio, $idProveedor, $idenProveedor, $idPrestatario) {
        $estadoGiftCard = 'Abierto';
        if ($this->gifCard == '0.00') {
            $estadoGiftCard = 'Cerrado';
        }
        $datos = array(
            'id_reserva' => $idReserva,
            'id_estatus_servicio' => $idStatusServicio,
            'id_tipo_servicio' => $idTipoServicio,
            'servicio' => $this->servicio,
            'ciudad_in' => $this->ciudadIn,
            'fecha_in' => $this->fechaIn,
            'ciudad_out' => $this->ciudadOut,
            'fecha_out' => $this->fechaOut,
            'id_proveedor' => $idProveedor,
            'iden_proveedor' => $idenProveedor,
            'neto_twn' => $this->twn,
            'numero_twn' => $this->numeroTwn,
            'neto_sgl' => $this->sgl,
            'numero_sgl' => $this->numeroSgl,
            'neto_tpl' => $this->tpl,
            'numero_tpl' => $this->numeroTpl,
            'neto_cuad' => $this->cuad,
            'numero_cuad' => $this->numeroCuad,
            'neto_chd' => $this->chd,
            'numero_chd' => $this->numeroChd,
            'neto_3_edad' => $this->edad3,
            'numero_3_edad' => $this->numeroEdad3,
            'total_proveedor' => $this->valorProveedor,
            'valor_isd' => $this->valorISD,
            'valor_margen' => $this->valorMargen,
            'valor_iva' => $this->valorIva,
            'valores_no_comisionables' => $this->valorNoComisionable,
            'valores_comisionables' => $this->valorComisionable,
            'precio_ef_ch' => $this->precioEFCH,
            'valor_ct' => $this->valorCt,
            'iva_total' => $this->ivaTotal,
            'precio_total' => $this->precioTotal,
            'comision_agencia' => $this->comisionAgencia,
            'iva_agencia' => $this->ivaAgencia,
            'neto_agencia' => $this->netoAgencia,
            'giftcard' => $this->gifCard,
            'estado_giftcard' => $estadoGiftCard,
            'porcentaje' => $this->porcentaje,
            'id_transfer' => $this->compania,
            'hora_salida' => $this->horaSalida,
            'hora_llegada' => $this->horaLlegada,
            'vuelo' => $this->vuelo,
            'visible' => $this->visible,
            'svc_extra' => $this->svcExtra,
            'ncprv' => $this->ncr,
            'ncag0' => $this->ncag0,
            'ncag12' => $this->ncag12,
            'facturacion' => $this->facturacion,
            'prestatario' => $idPrestatario,
            'numero_dbl' => $this->numeroDbl,
            'neto_dbl' => $this->netoDbl,
            'ajprv' => $this->ajPrv,
            'ajag0' => $this->ajAg0,
            'ajag12' => $this->ajAg12,
            'total_comision_agencia' => $this->totalComisionAgencia,
            'neto_jr' => $this->jr,
            'numero_jr' => $this->numeroJr,
        );
        $where = array(
            'id' => $idLinea
        );
        $this->classdb->update('linea_reserva', $datos, $where);
    }

    public function verGitCard($desde, $hasta, $estado) {
        $condicionEstado = '';
        switch ($estado) {
            case 'Abierto':
                $condicionEstado = "and estado_giftcard='Abierto' ";
                break;
            case 'Cerrado':
                $condicionEstado = "and estado_giftcard='Cerrado' ";
                break;
        }
        $sql = "select id, min(fecha_in) as 'fechaInicio', id_reserva, sum(giftcard) as 'total', (select numero_reserva from reserva R where R.id_reserva=L.id_reserva  ) as 'numeroReserva',(select nombre_cliente from cliente C where C.id_cliente in(select id_cliente_reserva from reserva R where R.id_reserva=L.id_reserva )) as 'agencia', (select concat_ws(' ',nombre_contacto,apellido_contacto) from contacto C where C.id_contacto in(select id_contacto_reserva from reserva R where R.id_reserva=L.id_reserva )) as 'contacto', (select nombre_usuario from usuario where id_usuario in(select id_usuario_reserva from reserva where id_reserva=L.id_reserva)) as 'usuario' from linea_reserva L where giftcard > 0 and (fecha_in >= '" . $desde . "' and fecha_in<='" . $hasta . "') and numero_cotizacion=0 " . $condicionEstado . " and id_reserva =(select id_reserva from reserva where id_reserva=L.id_reserva and id_estatus not in('5'))   group by id_reserva";



        $result = $this->classdb->select($sql);
        $datos = array();
        while ($row = mysqli_fetch_array($result)) {
            $datos[] = array(
                'idReserva' => $row['id_reserva'],
                'numeroReserva' => $row['numeroReserva'],
                'agencia' => $row['agencia'],
                'contacto' => $row['contacto'],
                'total' => $row['total'],
                'operador' => $row['usuario'],
                'fechaInicio' => $row['fechaInicio']
            );
        }
        return $datos;
    }

    public function cancelarLineasPorReserva($idReserva) {
        $datos = array(
            'id_estatus_servicio' => '5',
            'facturacion' => 'NO'
        );
        $where = array(
            'id_reserva' => $idReserva
        );

        $this->classdb->update('linea_reserva', $datos, $where);
    }

}
?>

