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
class Classlineareserva extends CI_Model
{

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
    private $quin;
    private $numeroQuin;
    private $dis;
    private $numeroDis;
    private $agen;
    private $numeroAgen;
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
    private $numeroTkt;
    private $fechaEmisionTkt;
    private $origenTkt;
    private $tarifaNoObjetoIva;

    function __construct()
    {
        $this->servicio = "";
        $this->ciudadIn = "";
        $this->fechaIn = "0000-00-00";
        $this->ciudadOut = "";
        $this->fechaOut = "0000-00-00";
        $this->twn = 0.0;
        $this->numeroTwn = 0;
        $this->sgl = 0.0;
        $this->numeroSgl = 0;
        $this->tpl = 0.0;
        $this->numeroTpl = 0.0;
        $this->cuad = 0.0;
        $this->numeroCuad = 0;
        $this->quin = 0.0;
        $this->numeroQuin = 0;
        $this->dis = 0.0;
        $this->numeroDis = 0;
        $this->agen = 0.0;
        $this->numeroAgen = 0;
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
        $this->numeroTkt = '';
        $this->fechaEmisionTkt = date("Y-m-d");
        $this->origenTkt = 0;

        $this->tarifaNoObjetoIva = 1;

        parent::__construct();
        $this->load->model('classdb');
    }

    public function getJr()
    {
        return $this->jr;
    }

    public function getNumeroJr()
    {
        return $this->numeroJr;
    }

    public function setJr($jr)
    {
        $this->jr = $jr;
    }

    public function setNumeroJr($numeroJr)
    {
        $this->numeroJr = $numeroJr;
    }

    public function getTotalComisionAgencia()
    {
        return $this->totalComisionAgencia;
    }

    public function setTotalComisionAgencia($totalComisionAgencia)
    {
        $this->totalComisionAgencia = $totalComisionAgencia;
    }

    public function getCotizacion()
    {
        return $this->cotizacion;
    }

    public function setCotizacion($cotizacion)
    {
        $this->cotizacion = $cotizacion;
    }

    public function getServicio()
    {
        return $this->servicio;
    }

    public function setServicio($servicio)
    {
        $this->servicio = $servicio;
    }

    public function getCiudadIn()
    {
        return $this->ciudadIn;
    }

    public function setCiudadIn($ciudadIn)
    {
        $this->ciudadIn = $ciudadIn;
    }

    public function getFechaIn()
    {
        return $this->fechaIn;
    }

    public function setFechaIn($fechaIn)
    {

        $this->fechaIn = $fechaIn;
    }

    public function getCiudadOut()
    {
        return $this->ciudadOut;
    }

    public function setCiudadOut($ciudadOut)
    {
        $this->ciudadOut = $ciudadOut;
    }

    public function getFechaOut()
    {
        return $this->fechaOut;
    }

    public function setFechaOut($fechaOut)
    {
        $this->fechaOut = $fechaOut;
    }

    public function getTwn()
    {
        return $this->twn;
    }

    public function setTwn($twn)
    {
        $this->twn = $twn;
    }

    public function getNumeroTwn()
    {
        return $this->numeroTwn;
    }

    public function setNumeroTwn($numeroTwn)
    {
        $this->numeroTwn = $numeroTwn;
    }

    public function getSgl()
    {
        return $this->sgl;
    }

    public function setSgl($sgl)
    {
        $this->sgl = $sgl;
    }

    public function getNumeroSgl()
    {
        return $this->numeroSgl;
    }

    public function setNumeroSgl($numeroSgl)
    {
        $this->numeroSgl = $numeroSgl;
    }

    public function getPtl()
    {
        return $this->ptl;
    }

    public function getTpl()
    {
        return $this->tpl;
    }

    public function setTpl($tpl)
    {
        $this->tpl = $tpl;
    }

    public function getNumeroTpl()
    {
        return $this->numeroTpl;
    }

    public function setNumeroTpl($numeroTpl)
    {
        $this->numeroTpl = $numeroTpl;
    }

    public function setNumeroPtl($numeroPtl)
    {
        $this->numeroPtl = $numeroPtl;
    }

    public function getCuad()
    {
        return $this->cuad;
    }

    public function setCuad($cuad)
    {
        $this->cuad = $cuad;
    }

    public function getNumeroCuad()
    {
        return $this->numeroCuad;
    }

    public function setNumeroCuad($numeroCuad)
    {
        $this->numeroCuad = $numeroCuad;
    }

    public function getQuin()
    {
        return $this->quin;
    }

    public function setQuin($quin)
    {
        $this->quin = $quin;
    }

    public function getNumeroQuin()
    {
        return $this->numeroQuin;
    }

    public function setNumeroQuin($numeroQuin)
    {
        $this->numeroQuin = $numeroQuin;
    }

    public function getDis()
    {
        return $this->dis;
    }

    public function setDis($dis)
    {
        $this->dis = $dis;
    }

    public function getNumeroDis()
    {
        return $this->numeroDis;
    }

    public function setNumeroDis($numeroDis)
    {
        $this->numeroDis = $numeroDis;
    }

    public function getAgen()
    {
        return $this->agen;
    }

    public function setAgen($agen)
    {
        $this->agen = $agen;
    }

    public function getNumeroAgen()
    {
        return $this->numeroAgen;
    }

    public function setNumeroAgen($numeroAgen)
    {
        $this->numeroAgen = $numeroAgen;
    }

    public function getChd()
    {
        return $this->chd;
    }

    public function setChd($chd)
    {
        $this->chd = $chd;
    }

    public function getNumeroChd()
    {
        return $this->numeroChd;
    }

    public function setNumeroChd($numeroChd)
    {
        $this->numeroChd = $numeroChd;
    }

    public function getEdad3()
    {
        return $this->edad3;
    }

    public function setEdad3($edad3)
    {
        $this->edad3 = $edad3;
    }

    public function getNumeroEdad3()
    {
        return $this->numeroEdad3;
    }

    public function setNumeroEdad3($numeroEdad3)
    {
        $this->numeroEdad3 = $numeroEdad3;
    }

    public function getValorProveedor()
    {
        return $this->valorProveedor;
    }

    public function setValorProveedor($valorProveedor)
    {
        $this->valorProveedor = $valorProveedor;
    }

    public function getValorISD()
    {
        return $this->valorISD;
    }

    public function setValorISD($valorISD)
    {
        $this->valorISD = $valorISD;
    }

    public function getValorMargen()
    {
        return $this->valorMargen;
    }

    public function setValorMargen($valorMargen)
    {
        $this->valorMargen = $valorMargen;
    }

    public function getValorIva()
    {
        return $this->valorIva;
    }

    public function setValorIva($valorIva)
    {
        $this->valorIva = $valorIva;
    }

    public function getValorNoComisionable()
    {
        return $this->valorNoComisionable;
    }

    public function setValorNoComisionable($valorNoComisionable)
    {
        $this->valorNoComisionable = $valorNoComisionable;
    }

    public function getValorComisionable()
    {
        return $this->valorComisionable;
    }

    public function setValorComisionable($valorComisionable)
    {
        $this->valorComisionable = $valorComisionable;
    }

    public function getPrecioEFCH()
    {
        return $this->precioEFCH;
    }

    public function setPrecioEFCH($precioEFCH)
    {
        $this->precioEFCH = $precioEFCH;
    }

    public function getValorCt()
    {
        return $this->valorCt;
    }

    public function setValorCt($valorCt)
    {
        $this->valorCt = $valorCt;
    }

    public function getIvaTotal()
    {
        return $this->ivaTotal;
    }

    public function setIvaTotal($ivaTotal)
    {
        $this->ivaTotal = $ivaTotal;
    }

    public function getPrecioTotal()
    {
        return $this->precioTotal;
    }

    public function setPrecioTotal($precioTotal)
    {
        $this->precioTotal = $precioTotal;
    }

    public function getComisionAgencia()
    {
        return $this->comisionAgencia;
    }

    public function setComisionAgencia($comisionAgencia)
    {
        $this->comisionAgencia = $comisionAgencia;
    }

    public function getIvaAgencia()
    {
        return $this->ivaAgencia;
    }

    public function setIvaAgencia($ivaAgencia)
    {
        $this->ivaAgencia = $ivaAgencia;
    }

    public function getNetoAgencia()
    {
        return $this->netoAgencia;
    }

    public function setNetoAgencia($netoAgencia)
    {
        $this->netoAgencia = $netoAgencia;
    }

    public function getGifCard()
    {
        return $this->gifCard;
    }

    public function setGifCard($gifCard)
    {
        $this->gifCard = $gifCard;
    }

    public function getPorcentaje()
    {
        return $this->porcentaje;
    }

    public function setPorcentaje($porcentaje)
    {
        $this->porcentaje = $porcentaje;
    }

    public function getVuelo()
    {
        return $this->vuelo;
    }

    public function setVuelo($vuelo)
    {
        $this->vuelo = $vuelo;
    }

    public function getCompania()
    {
        return $this->compania;
    }

    public function setCompania($compania)
    {
        $this->compania = $compania;
    }

    public function getHoraSalida()
    {
        return $this->horaSalida;
    }

    public function setHoraSalida($horaSalida)
    {
        $this->horaSalida = $horaSalida;
    }

    public function getHoraLlegada()
    {
        return $this->horaLlegada;
    }

    public function setHoraLlegada($horaLlegada)
    {
        $this->horaLlegada = $horaLlegada;
    }

    public function getVisible()
    {
        return $this->visible;
    }

    public function setVisible($visible)
    {
        $this->visible = $visible;
    }

    public function getSvcExtra()
    {
        return $this->svcExtra;
    }

    public function setSvcExtra($svcExtra)
    {
        $this->svcExtra = $svcExtra;
    }

    public function getNcr()
    {
        return $this->ncr;
    }

    public function setNcr($ncr)
    {
        $this->ncr = $ncr;
    }

    public function getNcag0()
    {
        return $this->ncag0;
    }

    public function setNcag0($ncag0)
    {
        $this->ncag0 = $ncag0;
    }

    public function getNcag12()
    {
        return $this->ncag12;
    }

    public function setNcag12($ncag12)
    {
        $this->ncag12 = $ncag12;
    }

    public function getFacturacion()
    {
        return $this->facturacion;
    }

    public function setFacturacion($facturacion)
    {
        $this->facturacion = $facturacion;
    }

    public function getNumeroDbl()
    {
        return $this->numeroDbl;
    }

    public function getNetoDbl()
    {
        return $this->netoDbl;
    }

    public function getAjPrv()
    {
        return $this->ajPrv;
    }

    public function getAjAg0()
    {
        return $this->ajAg0;
    }

    public function getAjAg12()
    {
        return $this->ajAg12;
    }

    public function setNumeroDbl($numeroDbl)
    {
        $this->numeroDbl = $numeroDbl;
    }

    public function setNetoDbl($netoDbl)
    {
        $this->netoDbl = $netoDbl;
    }

    public function setAjPrv($ajPrv)
    {
        $this->ajPrv = $ajPrv;
    }

    public function setAjAg0($ajAg0)
    {
        $this->ajAg0 = $ajAg0;
    }

    public function setAjAg12($ajAg12)
    {
        $this->ajAg12 = $ajAg12;
    }

    public function fetNumeroTkt()
    {
        return $this->numeroTket;
    }

    public function setNumeroTkt($numeroTkt)
    {
        $this->numeroTkt = $numeroTkt;
    }

    function getFechaEmisionTkt()
    {
        return $this->fechaEmisionTkt;
    }

    function getOrigenTkt()
    {
        return $this->origenTkt;
    }

    function setFechaEmisionTkt($fechaEmisionTkt)
    {
        $this->fechaEmisionTkt = $fechaEmisionTkt;
    }

    function setOrigenTkt($origenTkt)
    {
        $this->origenTkt = $origenTkt;
    }

    public function getTarifaNoObjetoIva()
    {
        return $this->tarifaNoObjetoIva;
    }

    public function setTarifaNoObjetoIva($tarifaNoObjetoIva)
    {
        $this->tarifaNoObjetoIva = $tarifaNoObjetoIva;
    }

    public function ingresar($idReserva, $idStatusServicio, $idTipoServicio, $idProveedor, $idenProveedor, $idPrestatario, $idLineaOnline = 0)
    {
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
            'neto_quin' => $this->quin,
            'numero_quin' => $this->numeroQuin,
            'neto_dis' => $this->dis,
            'numero_dis' => $this->numeroDis,
            'neto_age' => $this->agen,
            'numero_age' => $this->numeroAgen,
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
            'linea_online_id' => $idLineaOnline,
            'numero_tkt' => $this->numeroTkt,
            'fecha_emision_tkt' => $this->fechaEmisionTkt,
            'origen_tkt' => $this->origenTkt,
            'tarifa_no_objeto_iva' => $this->tarifaNoObjetoIva
        );
        $this->classdb->insert('linea_reserva', $datos);
    }

    public function actualizar($idLinea, $idReserva, $idStatusServicio, $idTipoServicio, $idProveedor, $idenProveedor, $idPrestatario)
    {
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
            'neto_quin' => $this->quin,
            'numero_quin' => $this->numeroQuin,
            'neto_dis' => $this->dis,
            'numero_dis' => $this->numeroDis,
            'neto_age' => $this->agen,
            'numero_age' => $this->numeroAgen,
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
            'numero_tkt' => $this->numeroTkt,
            'fecha_emision_tkt' => $this->fechaEmisionTkt,
            'origen_tkt' => $this->origenTkt,
            'tarifa_no_objeto_iva' => $this->tarifaNoObjetoIva
        );
        $where = array(
            'id' => $idLinea
        );
        $this->classdb->update('linea_reserva', $datos, $where);
    }

    public function verTodoPorReserva($idReserva, $cotizacion)
    {
        $sql = "select LR.id, 
(select codigo from tipo_servicio where id=LR.id_tipo_servicio) as 'tipo_servicio',
LR.servicio,
(select C.nombre_ciudad from ciudad C where C.id_ciudad=LR.ciudad_in) as 'ciudadIn',
LR.fecha_in,
(select C.nombre_ciudad from ciudad C where C.id_ciudad=LR.ciudad_out)as 'ciudadOut',
LR.fecha_out,
(select P.nombre_proveedor from proveedor P where P.id_proveedor=LR.id_proveedor)as 'proveedor',
LR.id_reserva, neto_twn, numero_twn, neto_sgl, numero_sgl, neto_tpl, numero_tpl, neto_cuad, numero_cuad,neto_chd, numero_chd, neto_3_edad, numero_3_edad, total_proveedor, valor_isd, valor_margen,valor_iva, valores_no_comisionables, valores_comisionables, precio_ef_ch,valor_ct, iva_total,precio_total, comision_agencia, iva_agencia, neto_agencia, giftcard, porcentaje,
neto_quin, numero_quin, neto_dis,numero_dis,neto_age,numero_age,
(select codigo from estatus_servicio where id=id_estatus_servicio) as 'estatus', id_estatus_servicio, id_transfer, hora_salida, hora_llegada, vuelo, visible,
(select nombre from transfer where id=id_transfer) as 'transfer',
(select codigo from transfer where id=id_transfer) as 'codigo_transfer',
facturacion,
(select P.nombre_proveedor from proveedor P where P.id_proveedor=LR.prestatario) as 'prestatario', neto_dbl, numero_dbl, ajprv, ajag0, ajag12, total_comision_agencia, neto_jr,numero_jr, iden_proveedor, numero_tkt, fecha_emision_tkt, origen_tkt 
from linea_reserva LR where LR.id_reserva=" . $idReserva . " and numero_cotizacion=" . $cotizacion . "  order by id desc";

        $result = $this->classdb->select($sql);
        return $result;
    }

    public function verTodoPorReservaYProveedor($idReserva, $idProveedor)
    {
        $sql = "SELECT LR.id,
(SELECT codigo FROM tipo_servicio WHERE id=LR.id_tipo_servicio) AS 'codigo_tipo_servicio',
LR.servicio,
(SELECT C.nombre_ciudad FROM ciudad C WHERE C.id_ciudad=LR.ciudad_in)AS 'ciudadIn',
LR.fecha_in,
(SELECT C.nombre_ciudad FROM ciudad C WHERE C.id_ciudad=LR.ciudad_out)AS 'ciudadOut',
LR.fecha_out,
(SELECT P.nombre_proveedor FROM proveedor P WHERE P.id_proveedor=LR.id_proveedor) AS 'proveedor',
LR.id_reserva,
neto_twn,
numero_twn,
neto_sgl,
numero_sgl,
neto_tpl,
numero_tpl,
neto_cuad,
numero_cuad,
neto_chd,
numero_chd,
neto_3_edad,
numero_3_edad,
total_proveedor,
valor_isd,
valor_margen,
valor_iva,
valores_no_comisionables,
valores_comisionables,
precio_ef_ch,
valor_ct,
iva_total,
precio_total,
comision_agencia,
iva_agencia,
neto_agencia,
giftcard,
porcentaje,
(SELECT codigo FROM estatus_servicio WHERE id=id_estatus_servicio) AS 'codigo_estatus',
id_estatus_servicio,
id_transfer,
hora_salida,
hora_llegada,
vuelo,
VISIBLE,
(SELECT nombre FROM transfer WHERE id=id_transfer)AS 'nombre_transfer',
(SELECT codigo FROM transfer WHERE id=id_transfer)AS 'codigo_transfer',
facturacion,
neto_dbl,
numero_dbl,
iden_proveedor,
numero_tkt,
fecha_emision_tkt,
origen_tkt
from linea_reserva LR where LR.id_reserva=" . $idReserva . " and id_proveedor=" . $idProveedor . " order by id desc";

        $result = $this->classdb->select($sql);
        return $result;
    }

    public function verUnico($idLinea)
    {
        $sql = "select id,id_proveedor,id_tipo_servicio,servicio,ciudad_in,fecha_in,ciudad_out,fecha_out,
            neto_twn,numero_twn,neto_sgl,numero_sgl,neto_tpl,numero_tpl,neto_cuad,numero_cuad,neto_chd,numero_chd,
            neto_3_edad,numero_3_edad,total_proveedor,valor_isd,
            valor_margen,valor_iva,valores_no_comisionables,valores_comisionables,
            precio_ef_ch,valor_ct,iva_total,precio_total,comision_agencia,neto_agencia,
            iva_agencia,porcentaje,giftcard,id_transfer,hora_salida,hora_llegada,vuelo,id_estatus_servicio,iden_proveedor,
            visible,svc_extra,ncprv,ncag0,ncag12,facturacion,prestatario,neto_dbl,numero_dbl,ajprv,ajag0,ajag12,total_comision_agencia
            ,neto_jr,numero_jr,numero_tkt,fecha_emision_tkt,origen_tkt, tarifa_no_objeto_iva, id_reserva, neto_quin, numero_quin, neto_dis,
            numero_dis,neto_age,numero_age
from linea_reserva where id=" . $idLinea;

        $result = $this->classdb->select($sql);
        return $result;
    }

    public function verTotalesNEW($idReserva, $numeroCotizacion)
    {
        $datos = array();
        $sql = "select neto_twn, numero_twn,neto_dbl,numero_dbl,neto_sgl,numero_sgl,neto_tpl,numero_tpl,neto_cuad,numero_cuad,neto_quin,numero_quin,
        neto_dis,numero_dis,numero_age,neto_age,neto_chd,numero_chd,neto_3_edad,numero_3_edad,valor_isd,valor_margen,valor_iva,valor_ct,iva_total,precio_ef_ch,total_proveedor,neto_jr,numero_jr,precio_total from linea_reserva where facturacion='SI' and id_reserva=" . $idReserva . " and numero_cotizacion=" . $numeroCotizacion;
        $result = $this->classdb->select($sql);

        foreach ($result as $row) {
            $datos[] = array(
                'Twn' => $row['neto_twn'],
                'numeroTwn' => $row['numero_twn'],
                'Dbl' => $row['neto_dbl'],
                'numeroDbl' => $row['numero_dbl'],
                'Sgl' => $row['neto_sgl'],
                'numeroSgl' => $row['numero_sgl'],
                'Tpl' => $row['neto_tpl'],
                'numeroTpl' => $row['numero_tpl'],
                'Cuad' => $row['neto_cuad'],
                'numeroCuad' => $row['numero_cuad'],
                'Quin' => $row['neto_quin'],
                'numeroQuin' => $row['numero_quin'],
                'Chd' => $row['neto_chd'],
                'numeroChd' => $row['numero_chd'],
                'Edad3' => $row['neto_3_edad'],
                'numeroEdad3' => $row['numero_3_edad'],
                'Dis' => $row['neto_dis'],
                'numeroDis' => $row['numero_dis'],
                'Agen' => $row['neto_age'],
                'numeroAgen' => $row['numero_age'],
                'isd' => $row['valor_isd'],
                'margen' => $row['valor_margen'],
                'iva' => $row['valor_iva'],
                'ct' => $row['valor_ct'],
                'ivaTotal' => $row['iva_total'],
                'precioEFCH' => $row['precio_ef_ch'],
                'totalProveedor' => $row['total_proveedor'],
                'Jr' => $row['neto_jr'],
                'numeroJr' => $row['numero_jr'],
                'precioTotal' => $row['precio_total']
            );
        }

        /* while ($row = mysqli_fetch_array($result)) {

          $datos[] = array(
          'Twn' => $row['neto_twn'],
          'numeroTwn' => $row['numero_twn'],
          'Dbl' => $row['neto_dbl'],
          'numeroDbl' => $row['numero_dbl'],
          'Sgl' => $row['neto_sgl'],
          'numeroSgl' => $row['numero_sgl'],
          'Tpl' => $row['neto_tpl'],
          'numeroTpl' => $row['numero_tpl'],
          'Cuad' => $row['neto_cuad'],
          'numeroCuad' => $row['numero_cuad'],
          'Chd' => $row['neto_chd'],
          'numeroChd' => $row['numero_chd'],
          'Edad3' => $row['neto_3_edad'],
          'numeroEdad3' => $row['numero_3_edad'],
          'isd' => $row['valor_isd'],
          'margen' => $row['valor_margen'],
          'iva' => $row['valor_iva'],
          'ct' => $row['valor_ct'],
          'ivaTotal' => $row['iva_total'],
          'precioEFCH' => $row['precio_ef_ch'],
          'totalProveedor' => $row['total_proveedor'],
          'Jr' => $row['neto_jr'],
          'numeroJr' => $row['numero_jr'],
          'precioTotal' => $row['precio_total']
          );
          } */
        return $datos;
    }

    public function verTotales($idReserva, $numeroCotizacion)
    {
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
        $sql = "select sum(neto_twn) as 'neto_twn'
,sum(neto_sgl) as 'neto_sgl'
,sum(neto_tpl) as 'neto_tpl'
,sum(neto_cuad) as 'neto_cuad'
,sum(neto_chd) as 'neto_chd'
,sum(neto_3_edad) as 'neto_3_edad'
,sum(neto_dbl) as 'neto_dbl' 
from linea_reserva where facturacion='SI' and id_reserva=" . $idReserva . " and numero_cotizacion=" . $numeroCotizacion;
        $result = $this->classdb->select($sql);
        foreach ($result as $row) {
            $datos = array(
                'twn' => $row['neto_sgl'],
                'sgl' => $row['neto_sgl'],
                'tpl' => $row['neto_tpl'],
                'cuad' => $row['neto_cuad'],
                'chd' => $row['neto_chd'],
                'edad3' => $row['neto_3_edad'],
                'dbl' => $row['neto_dbl']
            );
        }

        $resultados['precio'] = $datos;

        $datos = array('twn' => 0, 'sgl' => 0, 'tpl' => 0, 'cuad' => 0, 'chd' => 0, 'edad3' => 0, 'dbl' => 0);

        $sql = "select sum(neto_twn) as 'neto_twn'
,sum(neto_sgl) as 'neto_sgl'
,sum(neto_tpl) as 'neto_tpl'
,sum(neto_cuad) as 'neto_cuad'
,sum(neto_chd) as 'neto_chd'
,sum(neto_3_edad) as 'neto_3_edad'
,sum(neto_dbl) as 'neto_dbl' 
from linea_reserva where facturacion='SI' and valor_isd>0 and id_reserva=" . $idReserva . " and numero_cotizacion=" . $numeroCotizacion;
        $result = $this->classdb->select($sql);
        $datos = array();
        foreach ($result as $row) {
            $datos = array(
                'twn' => $row['neto_sgl'],
                'sgl' => $row['neto_sgl'],
                'tpl' => $row['neto_tpl'],
                'cuad' => $row['neto_cuad'],
                'chd' => $row['neto_chd'],
                'edad3' => $row['neto_3_edad'],
                'dbl' => $row['neto_dbl']
            );
        }

        $resultados['isd'] = $datos;
        $datos = array('twn' => 0, 'sgl' => 0, 'tpl' => 0, 'cuad' => 0, 'chd' => 0, 'edad3' => 0, 'dbl' => 0);

        $sql = "select sum(neto_twn) as 'neto_twn'
,sum(neto_sgl) as 'neto_sgl'
,sum(neto_tpl) as 'neto_tpl'
,sum(neto_cuad) as 'neto_cuad'
,sum(neto_chd) as 'neto_chd'
,sum(neto_3_edad) as 'neto_3_edad'
,sum(neto_dbl) as 'neto_dbl'
from linea_reserva where facturacion='SI' and valor_margen<>0 and id_reserva=" . $idReserva . " and numero_cotizacion=" . $numeroCotizacion;
        $result = $this->classdb->select($sql);
        $datos = array();
        foreach ($result as $row) {
            $datos = array(
                'twn' => $row['neto_sgl'],
                'sgl' => $row['neto_sgl'],
                'tpl' => $row['neto_tpl'],
                'cuad' => $row['neto_cuad'],
                'chd' => $row['neto_chd'],
                'edad3' => $row['neto_3_edad'],
                'dbl' => $row['neto_dbl']
            );
        }

        $resultados['margen'] = $datos;
        $datos = array('twn' => 0, 'sgl' => 0, 'tpl' => 0, 'cuad' => 0, 'chd' => 0, 'edad3' => 0, 'dbl' => 0);

        $sql = "select sum(neto_twn) as 'neto_twn'
,sum(neto_sgl) as 'neto_sgl'
,sum(neto_tpl) as 'neto_tpl'
,sum(neto_cuad) as 'neto_cuad'
,sum(neto_chd) as 'neto_chd'
,sum(neto_3_edad) as 'neto_3_edad'
,sum(neto_dbl) as 'neto_dbl'
from linea_reserva where facturacion='SI' and valor_iva>0  and id_reserva=" . $idReserva . " and numero_cotizacion=" . $numeroCotizacion;
        $result = $this->classdb->select($sql);
        $datos = array();

        foreach ($result as $row) {
            $datos = array(
                'twn' => $row['neto_sgl'],
                'sgl' => $row['neto_sgl'],
                'tpl' => $row['neto_tpl'],
                'cuad' => $row['neto_cuad'],
                'chd' => $row['neto_chd'],
                'edad3' => $row['neto_3_edad'],
                'dbl' => $row['neto_dbl']
            );
        }

        $resultados['iva'] = $datos;

        $datos = array('twn' => 0, 'sgl' => 0, 'tpl' => 0, 'cuad' => 0, 'chd' => 0, 'edad3' => 0, 'dbl' => 0);
        $sql = "select sum(neto_twn) as 'neto_twn'
,sum(neto_sgl) as 'neto_sgl'
,sum(neto_tpl) as 'neto_tpl'
,sum(neto_cuad) as 'neto_cuad'
,sum(neto_chd) as 'neto_chd'
,sum(neto_3_edad) as 'neto_3_edad'
,sum(neto_dbl) as 'neto_dbl'
from linea_reserva where facturacion='SI' and valor_ct>0 and id_reserva=" . $idReserva . " and numero_cotizacion=" . $numeroCotizacion;
        $result = $this->classdb->select($sql);
        $datos = array();

        foreach ($result as $row) {
            $datos = array(
                'twn' => $row['neto_sgl'],
                'sgl' => $row['neto_sgl'],
                'tpl' => $row['neto_tpl'],
                'cuad' => $row['neto_cuad'],
                'chd' => $row['neto_chd'],
                'edad3' => $row['neto_3_edad'],
                'dbl' => $row['neto_dbl']
            );
        }


        $resultados['ct'] = $datos;

        return $resultados;
    }

    public function eliminar($id)
    {
        $where = array('id' => $id);
        $this->classdb->delete('linea_reserva', $where);
    }

    public function actualizarEstatus($idLinea, $idStatus)
    {
        $datos = array(
            'id_estatus_servicio' => $idStatus
        );
        $where = array(
            'id' => $idLinea
        );
        $this->classdb->update('linea_reserva', $datos, $where);
    }

    public function verProveedorPorReserva($idReserva)
    {
        $sql = "select L.id_proveedor,
(select nombre_proveedor from proveedor where id_proveedor=L.id_proveedor)as 'proveedor'
 from linea_reserva L where L.id_reserva=" . $idReserva . " and visible='SI' group by L.id_proveedor";
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function verTotalesProveedor($idReserva)
    {
        $sql = "SELECT SUM(total_proveedor) AS 'total_proveedor',
SUM(valor_isd) AS 'isd',
SUM(valor_margen) AS 'margen',
SUM(valor_iva) AS 'iva',
SUM(valor_ct) AS 'ct',
SUM(valores_comisionables) AS 'valores_comisionables',
SUM(valores_no_comisionables) AS 'valores_no_comisionables',
SUM(neto_agencia)AS 'agencia',
SUM(neto_agencia)AS 'neto_agencia'
from linea_reserva where id_reserva=" . $idReserva . " and facturacion='SI' and cotizacion=0 and numero_cotizacion=0";
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function verTotalesProveedorIva0($idReserva)
    {
        $sql = "SELECT SUM(total_proveedor) AS 'total_proveedor',
SUM(valor_isd) AS 'isd',
SUM(valor_margen) AS 'margen',
SUM(valor_iva) AS 'iva',
SUM(valor_ct) AS 'ct',
SUM(valores_comisionables) AS 'valores_comisionables',
SUM(valores_no_comisionables) AS 'valores_no_comisionables',
SUM(neto_agencia)AS 'agencia'
from linea_reserva where id_reserva=" . $idReserva . " and tarifa_no_objeto_iva=0  and facturacion='SI' and cotizacion=0 and numero_cotizacion=0";
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function verTotalesProveedorExcentoIva($idReserva)
    {
        $sql = "SELECT SUM(total_proveedor) AS 'total_proveedor',
SUM(valor_isd) AS 'isd',
SUM(valor_margen) AS 'margen',
SUM(valor_iva) AS 'iva',
SUM(valor_ct) AS 'ct',
SUM(valores_comisionables) AS 'valores_comisionables',
SUM(valores_no_comisionables) AS 'valores_no_comisionables',
SUM(neto_agencia)AS 'agencia'
from linea_reserva where id_reserva=" . $idReserva . " and tarifa_no_objeto_iva=1  and facturacion='SI' and cotizacion=0 and numero_cotizacion=0";
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function verTodoActivoPorReserva($idReserva)
    {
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

    public function totalesPorHabitacionPorReserva($idReserva, $cotizacion)
    {
        $sql = "SELECT SUM(neto_twn*numero_twn) AS 'twn',
SUM(neto_sgl*numero_sgl) AS 'sgl',
SUM(neto_tpl*numero_tpl) AS 'tpl',
SUM(neto_cuad*numero_cuad) AS 'cuad',
SUM(neto_quin*numero_quin) AS 'quin',
SUM(neto_dis*numero_dis) AS 'dis',
SUM(neto_age*numero_age) AS 'agen',
SUM(neto_chd*numero_chd) AS 'chd',
SUM(neto_3_edad*numero_3_edad) AS '3Edad',
SUM(neto_dbl*numero_dbl) AS 'dbl',
SUM(neto_jr*numero_jr) AS 'jr'
from linea_reserva where id_reserva=" . $idReserva . " and visible='SI' and numero_cotizacion=" . $cotizacion;

        $result = $this->classdb->select($sql);
        return $result;
    }

    public function verTotalesFacturaPorReserva($idReserva, $cotizacion = '0')
    {
        $sql = "SELECT LR.id,
(SELECT codigo FROM tipo_servicio WHERE id=LR.id_tipo_servicio) AS 'tipo_servicio',
LR.servicio,
(SELECT C.nombre_ciudad FROM ciudad C WHERE C.id_ciudad=LR.ciudad_in) AS 'ciudad_in',
LR.fecha_in,
(SELECT C.nombre_ciudad FROM ciudad C WHERE C.id_ciudad=LR.ciudad_out)AS 'ciudad_out',
LR.fecha_out,
LR.valores_no_comisionables,
LR.valores_comisionables,
LR.comision_agencia,
LR.neto_agencia,
LR.giftcard,
(SELECT codigo FROM estatus_servicio WHERE id=LR.id_estatus_servicio)AS 'estatus_servicio',
estado_giftcard,
precio_total,
precio_ef_ch
from linea_reserva LR where LR.id_reserva=" . $idReserva . " and LR.visible='SI' and LR.numero_cotizacion=" . $cotizacion;

        $result = $this->classdb->select($sql);

        return $result;
    }

    public function verTotalesTotalesFacturaPorReserva($idReserva, $cotizacion = '0')
    {
        $sql = "SELECT SUM(valores_no_comisionables)AS 'valores_no_comisionables',
SUM(valores_comisionables)AS 'valores_comisionables',
SUM(comision_agencia)AS 'comision_agencia',
SUM(neto_agencia)AS 'neto_agencia',
SUM(giftcard)AS 'giftcard'
from  linea_reserva  where id_reserva=" . $idReserva . " and visible='SI' and numero_cotizacion=" . $cotizacion;
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function verTotalesLinea($idReserva, $cotizacion = '0')
    {
        $sql = "SELECT SUM(neto_twn) AS 'neto_twn',
SUM(numero_twn) AS 'numero_twn',
SUM(neto_sgl) AS 'neto_sgl',
SUM(numero_sgl) AS 'numero_sgl',
SUM(neto_tpl) AS 'neto_tpl',
SUM(numero_tpl) AS 'numero_tpl',
SUM(neto_cuad) AS 'neto_cuad',
SUM(numero_cuad) AS 'numero_cuad',
SUM(neto_quin) AS 'neto_quin',
SUM(numero_quin) AS 'numero_quin',
SUM(neto_dis) AS 'neto_dis',
SUM(numero_dis) AS 'numero_dis',
SUM(neto_age) AS 'neto_agen',
SUM(numero_age) AS 'numero_agen',
SUM(neto_chd) AS 'neto_chd',
SUM(numero_chd) AS 'numero_chd',
SUM(neto_3_edad) AS 'neto_3_edad',
SUM(numero_3_edad) AS 'numero_3_edad',
SUM(total_proveedor) AS 'total_proveedor',
SUM(valor_isd) AS 'isd',
SUM(valor_margen) AS 'margen',
SUM(valor_iva) AS 'iva',
SUM(valores_no_comisionables) AS 'valores_no_comisionables',
SUM(valores_comisionables) AS 'valores_comisionables',
SUM(precio_ef_ch) AS 'precio_ef_ch',
SUM(valor_ct) AS 'ct',
SUM(iva_total) AS 'iva_total',
SUM(precio_total) AS 'precio_total',
SUM(comision_agencia) AS 'comision_agencia',
SUM(neto_agencia)AS 'neto_agencia',
SUM(giftcard) AS 'giftcard',
SUM(porcentaje) AS 'porcentaje',
SUM((SELECT neto_twn*numero_twn)) AS 'total_twn',
SUM((SELECT neto_sgl*numero_sgl)) AS 'total_sgl',
SUM((SELECT neto_tpl*numero_tpl)) AS 'total_tpl',
SUM((SELECT neto_cuad*numero_cuad)) AS 'total_cuad',
SUM((SELECT neto_quin*numero_quin)) AS 'total_quin',
SUM((SELECT neto_dis*numero_dis)) AS 'total_dis',
SUM((SELECT neto_age*numero_age)) AS 'total_agen',
SUM((SELECT neto_chd*numero_chd)) AS 'total_chd',
SUM((SELECT neto_3_edad*numero_3_edad)) AS 'total_3_edad',
SUM(iva_agencia) AS 'iva_agencia',
SUM(neto_dbl) AS 'neto_dbl',
SUM(numero_dbl) AS 'numero_dbl',
SUM((SELECT neto_dbl*numero_dbl)) AS 'total_dbl',
SUM(total_comision_agencia)AS 'total_comision_agencia',
SUM(neto_jr) AS 'neto_jr',
SUM(numero_jr) AS 'numero_jr',
SUM((SELECT neto_jr*numero_jr)) AS 'total_jr'
from linea_reserva where facturacion='SI' and  id_reserva=" . $idReserva . " and numero_cotizacion=0" . $cotizacion;

        $result = $this->classdb->select($sql);
        return $result;
    }

    public function verTotalesLineaIva0($idReserva, $cotizacion = '0')
    {
        $sql = "SELECT SUM(neto_twn) AS 'neto_twn',
SUM(numero_twn) AS 'numero_twn',
SUM(neto_sgl) AS 'neto_sgl',
SUM(numero_sgl) AS 'numero_sgl',
SUM(neto_tpl) AS 'neto_tpl',
SUM(numero_tpl) AS 'numero_tpl',
SUM(neto_cuad) AS 'neto_cuad',
SUM(numero_cuad) AS 'numero_cuad',
SUM(neto_chd) AS 'neto_chd',
SUM(numero_chd) AS 'numero_chd',
SUM(neto_3_edad) AS 'neto_3_edad',
SUM(numero_3_edad) AS 'numero_3_edad',
SUM(total_proveedor) AS 'total_proveedor',
SUM(valor_isd) AS 'isd',
SUM(valor_margen) AS 'margen',
SUM(valor_iva) AS 'iva',
SUM(valores_no_comisionables) AS 'valores_no_comisionables',
SUM(valores_comisionables) AS 'valores_comisionables',
SUM(precio_ef_ch) AS 'precio_ef_ch',
SUM(valor_ct) AS 'ct',
SUM(iva_total) AS 'iva_total',
SUM(precio_total) AS 'precio_total',
SUM(comision_agencia) AS 'comision_agencia',
SUM(neto_agencia)AS 'neto_agencia',
SUM(giftcard) AS 'giftcard',
SUM(porcentaje) AS 'porcentaje',
SUM((SELECT neto_twn*numero_twn)) AS 'total_twn',
SUM((SELECT neto_sgl*numero_sgl)) AS 'total_sgl',
SUM((SELECT neto_tpl*numero_tpl)) AS 'total_tpl',
SUM((SELECT neto_cuad*numero_cuad)) AS 'total_cuad',
SUM((SELECT neto_chd*numero_chd)) AS 'total_chd',
SUM((SELECT neto_3_edad*numero_3_edad)) AS 'total_3_edad',
SUM(iva_agencia) AS 'iva_agencia',
SUM(neto_dbl) AS 'neto_dbl',
SUM(numero_dbl) AS 'numero_dbl',
SUM((SELECT neto_dbl*numero_dbl)) AS 'total_dbl',
SUM(total_comision_agencia)AS 'total_comision_agencia',
SUM(neto_jr) AS 'neto_jr',
SUM(numero_jr) AS 'numero_jr',
SUM((SELECT neto_jr*numero_jr)) AS 'total_jr'";

        //Tarifa 0
        $sql .= " from linea_reserva where tarifa_no_objeto_iva=0 and facturacion='SI' and  id_reserva=" . $idReserva . " and numero_cotizacion=0" . $cotizacion;

        $result = $this->classdb->select($sql);
        return $result;
    }

    public function verTotalesLineaNoObjetoIva($idReserva, $cotizacion = '0')
    {
        $sql = "SELECT SUM(neto_twn) AS 'neto_twn',
SUM(numero_twn) AS 'numero_twn',
SUM(neto_sgl) AS 'neto_sgl',
SUM(numero_sgl) AS 'numero_sgl',
SUM(neto_tpl) AS 'neto_tpl',
SUM(numero_tpl) AS 'numero_tpl',
SUM(neto_cuad) AS 'neto_cuad',
SUM(numero_cuad) AS 'numero_cuad',
SUM(neto_chd) AS 'neto_chd',
SUM(numero_chd) AS 'numero_chd',
SUM(neto_3_edad) AS 'neto_3_edad',
SUM(numero_3_edad) AS 'numero_3_edad',
SUM(total_proveedor) AS 'total_proveedor',
SUM(valor_isd) AS 'isd',
SUM(valor_margen) AS 'margen',
SUM(valor_iva) AS 'iva',
SUM(valores_no_comisionables) AS 'valores_no_comisionables',
SUM(valores_comisionables) AS 'valores_comisionables',
SUM(precio_ef_ch) AS 'precio_ef_ch',
SUM(valor_ct) AS 'ct',
SUM(iva_total) AS 'iva_total',
SUM(precio_total) AS 'precio_total',
SUM(comision_agencia) AS 'comision_agencia',
SUM(neto_agencia)AS 'neto_agencia',
SUM(giftcard) AS 'giftcard',
SUM(porcentaje) AS 'porcentaje',
SUM((SELECT neto_twn*numero_twn)) AS 'total_twn',
SUM((SELECT neto_sgl*numero_sgl)) AS 'total_sgl',
SUM((SELECT neto_tpl*numero_tpl)) AS 'total_tpl',
SUM((SELECT neto_cuad*numero_cuad)) AS 'total_cuad',
SUM((SELECT neto_chd*numero_chd)) AS 'total_chd',
SUM((SELECT neto_3_edad*numero_3_edad)) AS 'total_3_edad',
SUM(iva_agencia) AS 'iva_agencia',
SUM(neto_dbl) AS 'neto_dbl',
SUM(numero_dbl) AS 'numero_dbl',
SUM((SELECT neto_dbl*numero_dbl)) AS 'total_dbl',
SUM(total_comision_agencia)AS 'total_comision_agencia',
SUM(neto_jr) AS 'neto_jr',
SUM(numero_jr) AS 'numero_jr',
SUM((SELECT neto_jr*numero_jr)) AS 'total_jr'";

        //Tarifa No Objeto Iva
        $sql .= " from linea_reserva where tarifa_no_objeto_iva=1 and facturacion='SI' and  id_reserva=" . $idReserva . " and numero_cotizacion=0" . $cotizacion;

        $result = $this->classdb->select($sql);
        return $result;
    }

    public function verTotalesLineaPorProveedor($idReserva, $idProveedor)
    {
        $sql = "SELECT SUM(neto_twn) AS 'neto_twn',
SUM(numero_twn)AS 'numero_twn',
SUM(neto_sgl)AS 'neto_sgl',
SUM(numero_sgl)AS 'numero_sgl',
SUM(neto_tpl)AS 'neto_tpl',
SUM(numero_tpl)AS 'numero_tpl',
SUM(neto_cuad)AS 'neto_cuad',
SUM(numero_cuad)AS 'numero_cuad',
SUM(neto_chd)AS 'neto_chd',
SUM(numero_chd)AS 'numero_chd',
SUM(neto_3_edad)AS 'neto_3_edad',
SUM(numero_3_edad)AS 'numero_3_edad',
SUM(total_proveedor)AS 'total_proveedor',
SUM(valor_isd)AS 'valor_isd',
SUM(valor_margen)AS 'valor_margen',
SUM(valor_iva)AS 'valor_iva',
SUM(valores_no_comisionables)AS 'valores_no_comisionables',
SUM(valores_comisionables)AS 'valores_comisionables',
SUM(precio_ef_ch)AS 'precio_ef_ch',
SUM(valor_ct)AS 'valor_ct',
SUM(iva_total)AS 'iva_total',
SUM(precio_total)AS 'precio_total',
SUM(comision_agencia)AS 'comision_agencia',
SUM(neto_agencia)AS 'neto_agencia',
SUM(giftcard)AS 'giftcard',
SUM(porcentaje)AS 'porcentaje',
SUM((SELECT neto_twn*numero_twn))AS 'total_twn',
SUM((SELECT neto_sgl*numero_sgl))AS 'total_sgl',
SUM((SELECT neto_tpl*numero_tpl))AS 'total_tpl',
SUM((SELECT neto_cuad*numero_cuad))AS 'total_cuad',
SUM((SELECT neto_chd*numero_chd))AS 'total_chd',
SUM((SELECT neto_3_edad*numero_3_edad))AS 'total_3_edad',
SUM(iva_agencia)AS 'iva_agencia',
SUM(neto_dbl)AS 'neto_dbl',
SUM(numero_dbl)AS 'numero_dbl',
SUM((SELECT neto_dbl*numero_dbl))AS 'total_dbl'
            from linea_reserva where facturacion='SI' and  id_reserva=" . $idReserva . " and id_proveedor=" . $idProveedor;
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function beneficioReserva($idReserva, $cotizacion)
    {
        //$sql = "select sum(valores_comisionables),sum(valores_comisionables*comision_agencia), sum(giftcard),sum(total_proveedor) from linea_reserva where id_reserva=" . $idReserva . " and visible='SI'";
        $sql = "SELECT SUM(neto_agencia) AS 'neto_agencia',
SUM(total_proveedor)AS 'total_proveedor',
SUM(giftcard)AS 'giftcard' 
from linea_reserva where id_reserva=" . $idReserva . " and facturacion='SI' and numero_cotizacion=" . $cotizacion;

        $result = $this->classdb->select($sql);
        return $result;
    }

    public function cambiarEstadoGift($idLinea, $estado)
    {
        $datos = array(
            'estado_giftcard' => $estado
        );
        $where = array(
            'id' => $idLinea
        );
        $this->classdb->update('linea_reserva', $datos, $where);
    }

    public function convertirEnCotizacion($idLinea, $numero)
    {
        $datos = array(
            'cotizacion' => 1,
            'numero_cotizacion' => $numero
        );
        $where = array(
            'id' => $idLinea
        );
        $this->classdb->update('linea_reserva', $datos, $where);
    }

    public function convertirEnReserva($idLinea)
    {
        $datos = array(
            'cotizacion' => 0,
            'numero_cotizacion' => 0
        );
        $where = array(
            'id' => $idLinea
        );
        $this->classdb->update('linea_reserva', $datos, $where);
    }

    public function verCotizacionesPorReserva($idReserva)
    {
        $sql = "SELECT numero_cotizacion FROM `linea_reserva` WHERE id_reserva=" . $idReserva . " and numero_cotizacion!=0 group by numero_cotizacion";
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function ingresarCotizacion($idReserva, $idStatusServicio, $idTipoServicio, $idProveedor, $idenProveedor, $idPrestatario, $cotizacion, $idLineaOnline = 0)
    {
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
            'linea_online_id' => $idLineaOnline
        );
        $this->classdb->insert('linea_reserva', $datos);
    }

    public function actualizarCotizacion($idLinea, $idReserva, $idStatusServicio, $idTipoServicio, $idProveedor, $idenProveedor, $idPrestatario)
    {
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

    public function verGitCard($desde, $hasta, $estado)
    {
        $condicionEstado = '';
        switch ($estado) {
            case 'Abierto':
                $condicionEstado = "and estado_giftcard='Abierto' ";
                break;
            case 'Cerrado':
                $condicionEstado = "and estado_giftcard='Cerrado' ";
                break;
        }
        /* $sql = "select id, min(fecha_in) as 'fechaInicio', id_reserva, sum(giftcard) as 'total', (select numero_reserva from reserva R where R.id_reserva=L.id_reserva  ) as 'numeroReserva',(select nombre_cliente from cliente C where C.id_cliente in(select id_cliente_reserva from reserva R where R.id_reserva=L.id_reserva )) as 'agencia', (select concat_ws(' ',nombre_contacto,apellido_contacto) from contacto C where C.id_contacto in(select id_contacto_reserva from reserva R where R.id_reserva=L.id_reserva )) as 'contacto', (select nombre_usuario from usuario where id_usuario in(select id_usuario_reserva from reserva where id_reserva=L.id_reserva)) as 'usuario' from linea_reserva L where giftcard > 0 and (fecha_in >= '" . $desde . "' and fecha_in<='" . $hasta . "') and numero_cotizacion=0 " . $condicionEstado . " and id_reserva =(select id_reserva from reserva where id_reserva=L.id_reserva and id_estatus not in('5'))   group by id_reserva"; */

        //$sql = "select id, min(fecha_in) as 'fechaInicio', id_reserva, sum(giftcard) as 'total', (select numero_reserva from reserva R where R.id_reserva=L.id_reserva  ) as 'numeroReserva',(select nombre_cliente from cliente C where C.id_cliente in(select id_cliente_reserva from reserva R where R.id_reserva=L.id_reserva )) as 'agencia', (select concat_ws(' ',nombre_contacto,apellido_contacto) from contacto C where C.id_contacto in(select id_contacto_reserva from reserva R where R.id_reserva=L.id_reserva )) as 'contacto', (select ruc from contacto C where C.id_contacto in(select id_contacto_reserva from reserva R where R.id_reserva=L.id_reserva )) as 'ruc', (select nombre_usuario from usuario where id_usuario in(select id_usuario_reserva from reserva where id_reserva=L.id_reserva)) as 'usuario' from linea_reserva L where giftcard > 0 and numero_cotizacion=0 " . $condicionEstado . " and id_reserva =(select id_reserva from reserva where id_reserva=L.id_reserva and id_estatus not in('5') and fecha_inicio between '" . $desde . "' and '" . $hasta . "' and formato_reserva in('RSV','CTZ/RSV') ) and id_estatus_servicio not in(5,12) and facturacion='SI' and visible='SI'   group by id_reserva";
        //Por pedido de arecely se toma en cuenta los gifCard en negativo 2019-08-26
        $sql = "select id, min(fecha_in) as 'fechaInicio', id_reserva, sum(giftcard) as 'total', (select numero_reserva from reserva R where R.id_reserva=L.id_reserva  ) as 'numeroReserva',(select nombre_cliente from cliente C where C.id_cliente in(select id_cliente_reserva from reserva R where R.id_reserva=L.id_reserva )) as 'agencia', (select concat_ws(' ',nombre_contacto,apellido_contacto) from contacto C where C.id_contacto in(select id_contacto_reserva from reserva R where R.id_reserva=L.id_reserva )) as 'contacto', (select ruc from contacto C where C.id_contacto in(select id_contacto_reserva from reserva R where R.id_reserva=L.id_reserva )) as 'ruc', (select nombre_usuario from usuario where id_usuario in(select id_usuario_reserva from reserva where id_reserva=L.id_reserva)) as 'usuario' from linea_reserva L where numero_cotizacion=0 " . $condicionEstado . " and id_reserva =(select id_reserva from reserva where id_reserva=L.id_reserva and id_estatus not in('5') and fecha_inicio between '" . $desde . "' and '" . $hasta . "' and formato_reserva in('RSV','CTZ/RSV') ) and id_estatus_servicio not in(5,12) and facturacion='SI' and visible='SI'   group by id_reserva";

        $result = $this->classdb->select($sql);
        $datos = array();

        foreach ($result as $row) {
            $datos[] = array(
                'idReserva' => $row['id_reserva'],
                'numeroReserva' => $row['numeroReserva'],
                'agencia' => $row['agencia'],
                'contacto' => $row['contacto'],
                'total' => $row['total'],
                'operador' => $row['usuario'],
                'fechaInicio' => $row['fechaInicio'],
                'ruc' => $row['ruc']
            );
        }

        return $datos;
    }

    public function cancelarLineasPorReserva($idReserva)
    {
        $datos = array(
            'id_estatus_servicio' => '5',
            'facturacion' => 'NO'
        );
        $where = array(
            'id_reserva' => $idReserva
        );

        $this->classdb->update('linea_reserva', $datos, $where);
    }

    public function verTotalesPorProveedor($idReserva)
    {
        $sql = "select id_proveedor, sum(total_proveedor) as 'total', iden_proveedor from linea_reserva where id_reserva=" . $idReserva . " group by id_proveedor";

        $result = $this->classdb->select($sql);
        return $result;
    }

    public function verAereos($desde, $hasta)
    {
        $sql = "select *,(select codigo from estatus_servicio where id=id_estatus_servicio)as 'estatus',";
        $sql .= " (select fecha_reserva from reserva where id_reserva=linea_reserva.id_reserva)as 'fechaReserva'";
        $sql .= ",(select user_usuario from usuario where id_usuario=(select id_usuario_reserva from reserva where id_reserva=linea_reserva.id_reserva)) as 'operador'";
        //$sql .= ",(select nombre from transfer where id=linea_reserva.id_transfer) as 'proveedor'";
        $sql .= ", (select nombre_proveedor from proveedor where id_proveedor=linea_reserva.id_proveedor) as 'proveedor'";
        $sql .= " ,(select tipo_reserva from reserva where id_reserva=linea_reserva.id_reserva)as 'tipoReserva'";
        $sql .= ",(select codigo from codigo_producto_reserva where id=(select id_codigo_producto_reserva from reserva where id_reserva=linea_reserva.id_reserva)) as 'codigo'";
        $sql .= ",(select producto from producto_reserva where id=(select id_producto_reserva from reserva where id_reserva=linea_reserva.id_reserva)) as 'producto'";
        $sql .= " from linea_reserva where fecha_emision_tkt between '" . $desde . "' and '" . $hasta . "' and id_tipo_servicio=11 and origen_tkt<>'0'";

        //echo $sql;


        $result = $this->classdb->select($sql);
        return $result;
    }

    public function proveedorContable($idReserva)
    {
        $sql = "SELECT nombre_proveedor AS nom_prov, linea_reserva.id_proveedor, iden_proveedor, SUM(total_proveedor) AS tot, SUM(valor_isd) AS totISD, SUM(valor_margen), SUM(linea_reserva.valor_iva), SUM(valor_ct),
        SUM(valores_comisionables), SUM(valores_no_comisionables), SUM(neto_agencia),
        ruc_proveedor, cuenta_contable_id, proveedor_condiciones_contables.valor_iva as id_iva,
        proveedor_condiciones_contables.porcentaje_iva, codigo_renta, razon_social
        FROM linea_reserva 
        INNER JOIN proveedor ON proveedor.id_proveedor = linea_reserva.id_proveedor 
        INNER JOIN proveedor_condiciones_contables ON proveedor_condiciones_contables.proveedor_id = linea_reserva.id_proveedor 
        WHERE id_reserva =" . $idReserva . "
        AND facturacion = 'SI' 
        AND cotizacion = 0 
        AND numero_cotizacion = 0
        AND id_estatus_servicio NOT IN (5)
        AND id_estatus_servicio IN (1,2,3,4,6,7)
        GROUP BY proveedor.id_proveedor,iden_proveedor
        ORDER BY nombre_proveedor";
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function getDescripcion($idReserva)
    {
        $sql = 'SELECT
                CONCAT(formato_reserva, "-", codigo_producto_reserva.codigo,"-",producto, "-",apellido,"X",(SELECT COUNT(*)FROM pasajero WHERE id_reserva =' . $idReserva . ')) AS des,
                CONCAT(iniciales_usuario,"-",reserva.id_reserva) AS id_euro, fecha_inicio, iniciales_usuario
                FROM reserva
                INNER JOIN producto_reserva ON producto_reserva.id = reserva.id_producto_reserva
                INNER JOIN pasajero ON pasajero.id_reserva = reserva.id_reserva
                INNER JOIN codigo_producto_reserva ON codigo_producto_reserva.id = reserva.id_codigo_producto_reserva
                INNER JOIN usuario ON usuario.id_usuario = reserva.id_usuario_reserva
                WHERE
                pasajero.principaL = "SI"
                AND reserva.id_reserva = ' . $idReserva;
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function getTotalxProveedor($idReserva)
    {
        $sql = 'SELECT id_proveedor, SUM(total_proveedor) AS valor FROM linea_reserva
                WHERE id_reserva =' . $idReserva . '
                GROUP BY id_proveedor';
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function getUsuario($usuario, $pass)
    {
        $sql = 'SELECT * FROM usuario
                    WHERE user_usuario = "' . $usuario . '"
                    AND password_usuario = "' . $pass . '"';
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function getAllUser()
    {
        $sql = 'SELECT * FROM usuario';
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function getFacturas($reserva)
    {

        $sql = 'select * from factura_reserva
                where (estatus = "cerrada"
                or estatus = "abierta")
                and tipo = "Factura"
                and id_reserva ="' . $reserva . '"';
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function getDocumentoElectronico($numero, $tipo, $reserva)
    {
        $sql = 'select * from documento_electronico
                where  tipo_documento = ' . $tipo . ' 
                and concat(estab,"-",ptoEmi,"-",secuencial) ="' . $numero . '" and id_reserva =' . $reserva;
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function getDocumentoElectronicoNo($numero)
    {
        $sql = 'select * from documento_electronico
                where
                concat(estab,"-",ptoEmi,"-",secuencial) ="' . $numero . '" and tipo_documento != 7
                and estado = "Autorizado"';
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function getPathXml($id)
    {
        $sql = 'select * from documento_electronico
                where id = ' . $id;
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function getClienteRerserva($id)
    {
        $sql = 'SELECT cliente.id_cliente, cliente.razon_social, cliente.ruc_cliente FROM reserva
                LEFT JOIN cliente ON cliente.id_cliente = reserva.id_cliente_reserva
                WHERE reserva.id_reserva =' . $id;
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function getClienteRerservaNo($id)
    {
        $id_converted = iconv("UTF-8", "ISO-8859-1//TRANSLIT", $id);
        $sql = 'SELECT cliente.id_cliente, cliente.razon_social, cliente.ruc_cliente FROM cliente
                WHERE cliente.ruc_cliente  = "' . $id_converted . '" LIMIT 1';
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function getAllClientes()
    {
        $sql = 'SELECT id_cliente, razon_social, ruc_cliente FROM cliente 
                where 
                razon_social != "" and razon_social != "0" and razon_social != "NE" AND estado = 1
                GROUP BY razon_social ORDER BY razon_social ASC';
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function getRetencion($documento)
    {
        $sql = 'SELECT * FROM documento_electronico 
                WHERE tipo_documento=7
                AND CONCAT(estab,"-",ptoEmi,"-",secuencial) = "' . $documento . '"';
        $result = $this->classdb->select($sql);
        return $result;
    }

    //Nuevos servicios para compras 13-NOV-2019

    public function listaProvCompra($id)
    {
        $sql = 'SELECT linea_reserva.id_proveedor, linea_reserva.id_reserva, proveedor.nombre_proveedor, sum(total_proveedor) as total, proveedor.razon_social
        FROM linea_reserva
        INNER JOIN proveedor ON proveedor.id_proveedor = linea_reserva.id_proveedor
        INNER JOIN proveedor_condiciones_contables ON proveedor_condiciones_contables.proveedor_id = linea_reserva.id_proveedor
        WHERE id_reserva =' . $id . '
        AND facturacion = "SI"
        AND cotizacion = 0 
        AND numero_cotizacion = 0
        AND id_estatus_servicio NOT IN (5)
        AND id_estatus_servicio IN (1,2,3,4,6,7)
        GROUP BY linea_reserva.id_proveedor';
        $result = $this->classdb->select($sql);
        return $result;
    }

    //aerolineas
    public function listaAerolineas($id)
    {
        $sql = 'SELECT linea_reserva.id_proveedor, linea_reserva.id_reserva, proveedor.nombre_proveedor, sum(total_proveedor) as total
        FROM linea_reserva
        INNER JOIN proveedor ON proveedor.id_proveedor = linea_reserva.id_proveedor
        INNER JOIN proveedor_condiciones_contables ON proveedor_condiciones_contables.proveedor_id = linea_reserva.id_proveedor
        WHERE id_reserva =' . $id . '
        AND facturacion = "SI"
        AND cotizacion = 0 
        AND numero_cotizacion = 0
        AND id_estatus_servicio NOT IN (5)
        AND id_estatus_servicio IN (1,2,3,4,6,7)
        AND linea_reserva.id_proveedor IN (1015,1026,1039,1117,1125,1130,1217,218,220,221,222,223,224,225,226,227,242,299,319,345,360,362,363,364,365,366,
367,368,369,370,371,372,373,414,420,431,45,499,506,523,524,527,540,540,561,564,573,598,600,65,704,794,9)
        GROUP BY linea_reserva.id_proveedor';
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function valoresProvCompra($reserva, $proveedor)
    {
        $sql = 'SELECT proveedor_condiciones_contables.cuenta_contable_id, linea_reserva.id_proveedor, proveedor.ruc_proveedor,
                linea_reserva.iden_proveedor ,SUM(total_proveedor) AS total_proveedor
                FROM 
                linea_reserva 
                INNER JOIN proveedor ON proveedor.id_proveedor = linea_reserva.id_proveedor 
                INNER JOIN proveedor_condiciones_contables ON proveedor_condiciones_contables.proveedor_id = proveedor.id_proveedor 
                WHERE linea_reserva.id_reserva =' . $reserva . '
                AND linea_reserva.id_proveedor =' . $proveedor . ' 
                AND facturacion = "SI"
                AND cotizacion = 0 
                AND numero_cotizacion = 0
                AND id_estatus_servicio NOT IN (5)
                AND id_estatus_servicio IN (1,2,3,4,6,7)
                AND total_proveedor NOT IN (0)
                GROUP BY linea_reserva.iden_proveedor';
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function cabeceraCompra($reserva, $proveedor)
    {
        $sql = 'select PCC.cuenta_contable_id AS cuenta,PRO.nombre_proveedor AS nombre_proveedor, PRO.id_proveedor AS id_proveedor,
                PRO.ruc_proveedor,R.id_reserva AS reserva,
                R.fecha_inicio AS fecha_vuelo, CONCAT(P.apellido,"X",(SELECT COUNT(*) FROM pasajero WHERE id_reserva =' . $reserva . ')) AS pasajero,
                CONCAT(formato_reserva,"-",CPR.codigo,"-",producto,"-",P.apellido,"X",(SELECT COUNT(*) FROM pasajero WHERE id_reserva =' . $reserva . ')) AS descripcion,
                doble_tributacion,pais_efectua_pago, tipo_identificacion, parte_relacionada,pago_local,regimen_fiscal,
                pais_efectua_pago, pais_pago_regimen,
                CONCAT(iniciales_usuario,"-",R.id_reserva) AS id_euro, CONCAT(CPR.codigo,"-",producto) AS destino
                ,PRO.razon_social AS razon_social, matriz
				from reserva R 
                LEFT JOIN linea_reserva LR ON R.id_reserva = LR.id_reserva
                INNER JOIN producto_reserva PR ON PR.id = R.id_producto_reserva
                INNER JOIN pasajero P ON P.id_reserva = R.id_reserva
                INNER JOIN codigo_producto_reserva CPR ON CPR.id = R.id_codigo_producto_reserva
                INNER JOIN usuario U ON U.id_usuario = R.id_usuario_reserva
                INNER JOIN proveedor PRO ON PRO.id_proveedor = LR.id_proveedor 
                INNER JOIN proveedor_condiciones_contables PCC ON PCC.proveedor_id = PRO.id_proveedor 
			
                WHERE R.id_reserva =' . $reserva . '
                AND LR.id_proveedor =' . $proveedor . '
                
				-- AND P.principaL = "SI"
                AND LR.facturacion = "SI"
                AND LR.cotizacion = 0 
                AND LR.numero_cotizacion = 0
                AND LR.id_estatus_servicio NOT IN (5)
                AND LR.id_estatus_servicio IN (1,2,3,4,6,7) --
                LIMIT 1';

        $result = $this->classdb->select($sql);
        return $result;
    }

    public function nota_credito($numero)
    {
        $sql = 'SELECT * FROM documento_electronico
                WHERE 
                tipo_documento = 04
                AND estado = "Autorizado"
                AND CONCAT(estab,"-",ptoEmi,"-",secuencial) = "' . $numero . '"';
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function factura_credito($numero)
    {
        $sql = 'SELECT * FROM documento_electronico
                WHERE 
                tipo_documento = 01
                AND CONCAT(estab,"-",ptoEmi,"-",secuencial) = "' . $numero . '"';
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function proforma($numero)
    {
        $sql = 'SELECT 
                (
                CASE 
                WHEN c2.id_cliente IS NOT NULL 
                THEN c2.id_cliente
                ELSE c.id_cliente
                END
                ) AS id_cliente,
                (
                CASE 
                WHEN c2.id_cliente IS NOT NULL 
                THEN c2.ruc_cliente
                ELSE c.ruc_cliente
                END
                ) AS ruc_cliente,
                (
                CASE 
                WHEN c2.id_cliente IS NOT NULL 
                THEN c2.razon_social
                ELSE c.razon_social
                END
                ) AS razon_social,reserva.id_reserva,reserva.fecha_inicio
                FROM reserva 
                INNER JOIN cliente c ON reserva.id_cliente_reserva = c.id_cliente
                LEFT JOIN cliente c2 ON c.matriz = c2.id_cliente
                WHERE reserva.id_reserva = "' . $numero . '"';
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function facturas_pendientes($numero)
    {
        $sql = 'SELECT * FROM factura_reserva
                WHERE factura_reserva.numero_factura NOT LIKE "PROF%"
                AND estatus != "Anulada"
                AND id_reserva = "' . $numero . '"';
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function leer_facturas($numero)
    {
        $sql = 'select * from documento_electronico
                where tipo_documento = 01
                AND CONCAT(estab,"-",ptoEmi,"-",secuencial) = "' . $numero . '"';
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function fecha_inicio($reserva)
    {
        $sql = 'select fecha_inicio from reserva
                where numero_reserva = "' . $reserva . '"';
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function getLineaByIden($desde, $hasta, $proveedor, $iden)
    {
        $sql = "select *,(select nombre_proveedor from proveedor where id_proveedor=linea_reserva.id_proveedor)as 'proveedor',(select codigo from estatus_servicio where id=linea_reserva.id_estatus_servicio)as 'estatus',(select codigo from tipo_servicio where id=linea_reserva.id_tipo_servicio)as 'tipoServicio',(select numero_reserva_online from reserva where id_reserva=linea_reserva.id_reserva)as 'reservaOnline' from linea_reserva where fecha_in between '" . $desde . "' and '" . $hasta . "' ";
        if ($proveedor != -1) {
            $sql .= " and id_proveedor=" . $proveedor;
        }
        if ($iden != '') {
            $sql .= " and iden_proveedor='" . $iden . "'";
        }

        $result = $this->classdb->select($sql);

        return $result;
    }

    public function apoyo()
    {
        $sql = "SELECT cliente_apoyo,concepto_apoyo FROM apoyo
            WHERE concepto_apoyo LIKE 'credito%'
            GROUP BY cliente_apoyo";
        $result = $this->classdb->select($sql);

        return $result;
    }

    public function detalles_reserva($reserva)
    {
        $reserva = base64_decode($reserva);
        $sql = "SELECT iniciales_usuario,id_reserva FROM reserva
                INNER JOIN usuario ON usuario.id_usuario = reserva.id_usuario_reserva
                WHERE id_reserva IN (" . $reserva . ")";
        $result = $this->classdb->select($sql);

        return $result;
    }

    public function formas_pago()
    {
        $sql = "SELECT * FROM forma_pago";
        $result = $this->classdb->select($sql);

        return $result;
    }

    public function totalBooking($idReserva)
    {
        $sql = "SELECT
                SUM(neto_agencia) AS net_agency,
                SUM(valores_comisionables) AS commissionable_value,
                SUM(total_comision_agencia) AS total_commission,
                SUM(giftcard) AS total_gifcard,
                (SUM(neto_agencia) - SUM(total_proveedor) - SUM(giftcard)) AS profit,
                ROUND(((SUM(neto_agencia) - SUM(total_proveedor) - SUM(giftcard)) / NULLIF(SUM(neto_agencia),0)) * 100,2) 
                AS percentage_profit
                FROM linea_reserva 
                WHERE id_reserva = " . intval($idReserva) . "
                AND id_estatus_servicio IN (1,2,3,4,6,7,8,9,10,11,12,13,14,15) AND facturacion = 'SI'";

        $result = $this->classdb->select($sql);
        return $result;
    }
}
