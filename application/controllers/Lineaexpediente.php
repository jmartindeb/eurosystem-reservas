<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

class Lineaexpediente extends CI_Controller {

    function __construct() {
        parent::__construct();
        $this->load->model('classciudad');
        $this->load->model('classexpediente');
        $this->load->model('classlineaexpediente');
        if (!$this->session->userdata('id')) {
            redirect('login');
        }
    }

    public function index() {
        $idLinea = 0;
        if (isset($_GET['idLinea'])) {
            $idLinea = $_GET['idLinea'];
        }

        $idExp = 0;

        if (isset($_GET['idExpediente'])) {
            $idExp = $_GET['idExpediente'];
        }

        $datos['expediente'] = $this->classexpediente->verUnico($idExp);

        $datos['ciudad'] = $this->verCiudad();
        $datos['tipoServicio'] = $this->verTipoServicio();
        $datos['proveedor'] = $this->verProveedor();
        $datos['estatus'] = $this->verEstatus();
        $datos['transfer'] = $this->verTransfer();
        $datos['unico'] = $this->verUnico($idLinea);
        $datos['linea'] = $this->verTodoPorExpediente($_GET['idExpediente']);
        $controller['controller'] = "lineaReserva";
        $this->load->view('header', $controller);
        $this->load->view('expediente/lineasExpediente', $datos);
        $this->load->view('footer');
    }

    private function verCiudad() {
        $this->load->model('classciudad');
        $result = $this->classciudad->verTodos();
        $datos = array();
        while ($row = mysqli_fetch_array($result)) {
            $datos[] = array(
                'id' => $row[0],
                'ciudad' => strtoupper($row[1])
            );
        }
        return $datos;
    }

    private function verProveedor() {
        $this->load->model('classproveedor');
        $result = $this->classproveedor->verTodos();
        $datos = array();
        while ($row = mysqli_fetch_array($result)) {
            $datos[] = array(
                'id' => $row[0],
                'proveedor' => strtoupper($row[1])
            );
        }
        return $datos;
    }

    private function verTipoServicio() {
        $this->load->model('classtiposervicio');
        $result = $this->classtiposervicio->verTodos();
        $datos = array();
        while ($row = mysqli_fetch_array($result)) {
            $datos[] = array(
                'id' => $row[0],
                'tipoServicio' => strtoupper($row[1])
            );
        }
        return $datos;
    }

    private function verTransfer() {
        $this->load->model('classtransfer');
        $result = $this->classtransfer->verTodos();
        $datos = array();
        while ($row = mysqli_fetch_array($result)) {
            $datos[] = array(
                'id' => $row[0],
                'nombre' => $row[1],
                'codigo' => $row[2]
            );
        }
        return $datos;
    }

    private function verEstatus() {
        $this->load->model('classestatusservicio');
        $datos = array();
        $result = $this->classestatusservicio->verTodos();
        while ($row = mysqli_fetch_array($result)) {
            $datos[] = array(
                'id' => $row[0],
                'estatus' => $row[1],
                'codigo' => $row[2]
            );
        }
        return $datos;
    }

    private function verUnico($id) {
        $result = $this->classlineaexpediente->verUnico((int) ($id));
        $datos = array();
        while ($row = mysqli_fetch_array($result)) {
            if ($row[20] != 0) {
                $isd = ($row[21] / $row[20]);
            } else {
                $isd = 0;
            }
            if ($row[22] + $row[20] != 0) {
                $margen = ($row[20]) / ($row[22] + $row[20]);
            } else {
                $margen = 0;
            }
            if ($row[22] != 0) {
                $iva = ( $row[23] / $row[22]);
            } else {
                $iva = 0;
            }
            if ($row[26] != 0) {
                $ct = ($row[27] / $row[26]);
            } else {
                $ct = 0;
            }


            $datos = array(
                'id' => $row[0],
                'proveedor' => $row[1],
                'tipoServicio' => $row[2],
                'servicio' => $row[3],
                'ciudadIn' => $row[4],
                'fechaIn' => date($this->classconfiguracion->getFormatoFecha(), $row[5]),
                'ciudadOut' => $row[6],
                'fechaOut' => date($this->classconfiguracion->getFormatoFecha(), $row[7]),
                'netoTwn' => $row[8],
                'numeroTwn' => $row[9],
                'totalTwn' => $row[8] * $row[9],
                'netoSgl' => $row[10],
                'numeroSgl' => $row[11],
                'totalSgl' => $row[10] * $row[11],
                'netoTpl' => $row[12],
                'numeroTpl' => $row[13],
                'totalTpl' => $row[12] * $row[13],
                'netoCuad' => $row[14],
                'numeroCuad' => $row[15],
                'totalCuad' => $row[14] * $row[15],
                'netoChd' => $row[16],
                'numeroChd' => $row[17],
                'totalChd' => $row[16] * $row[17],
                'neto3' => $row[18],
                'numero3' => $row[19],
                'total3' => $row[18] * $row[19],
                'totalProveedor' => $row[20],
                'valorIsd' => $row[21],
                'isd' => round($isd, 3),
                'valorMargen' => $row[22],
                'margen' => round($margen, 3),
                'valorIva' => $row[23],
                'iva' => round($iva, 2),
                'valoresNoComisionables' => $row[24],
                'valoresComisionables' => $row[25],
                'precioEFCH' => $row[26],
                'valorCt' => $row[27],
                'ct' => round($ct, 3),
                'ivaTotal' => $row[28],
                'precioTotal' => $row[29],
                'comisionAgencia' => $row[30],
                'netoAgencia' => $row[31],
                'ivaAgencia' => $row[32],
                'porcentaje' => $row[33],
                'giftCard' => $row[34],
                'idTransfer' => $row[35],
                'horaSalida' => $row[36],
                'horaLlegada' => $row[37],
                'vuelo' => $row[38],
                'idEstatusServicio' => $row[39],
                'idemProveedor' => $row[40],
                'visible' => $row[41],
                'svcExtra' => $row[42],
                'ncprv' => $row[43],
                'ncag0' => $row[44],
                'ncag12' => $row[45],
                'facturacion' => $row[46],
                'prestatario' => $row[47],
                'netoDbl' => $row[48],
                'numeroDbl' => $row[49],
                'totalDbl' => $row[48] * $row[49],
                'ajprv' => $row[50],
                'ajag0' => $row[51],
                'ajag12' => $row[52],
                'totalComisionAgencia' => $row[53],
                'netoJr' => $row[54],
                'numeroJr' => $row[55],
                'totalJr' => $row[54] * $row[55]
            );
        }
        if (count($datos) == 0) {
            $datos = array(
                'fechaIn' => date($this->classconfiguracion->getFormatoFecha(), time()),
                'fechaOut' => date($this->classconfiguracion->getFormatoFecha(), time()),
                'netoTwn' => '0.0',
                'numeroTwn' => 1,
                'totalTwn' => '0.0',
                'netoSgl' => '0.0',
                'numeroSgl' => 1,
                'totalSgl' => '0.0',
                'netoTpl' => '0.0',
                'numeroTpl' => 1,
                'totalTpl' => '0.0',
                'netoCuad' => '0.0',
                'numeroCuad' => 1,
                'totalCuad' => '0.0',
                'netoChd' => '0.0',
                'numeroChd' => 1,
                'totalChd' => '0.0',
                'neto3' => '0.0',
                'numero3' => 1,
                'total3' => '0.0',
                'totalProveedor' => '0.0',
                'valorIsd' => '0.0',
                'isd' => 0.05,
                'valorMargen' => '0.0',
                'margen' => 0.80,
                'valorIva' => '0.0',
                'iva' => $this->classconfiguracion->getIva(),
                'valoresNoComisionables' => '0.0',
                'valoresComisionables' => '0.0',
                'precioEFCH' => '0.0',
                'valorCt' => '0.0',
                'ct' => 0.047,
                'ivaTotal' => '0.0',
                'precioTotal' => '0.0',
                'comisionAgencia' => 0.10,
                'netoAgencia' => '0.0',
                'ivaAgencia' => '0.0',
                'porcentaje' => 0.01,
                'giftCard' => 0,
                'idTransfer' => "0",
                'horaSalida' => "",
                'horaLlegada' => "",
                'vuelo' => "",
                'idEstatusServicio' => '0',
                'idemProveedor' => '',
                'visible' => 'SI',
                'svcExtra' => '0.0',
                'ncprv' => '0.0',
                'ncag0' => '0.0',
                'ncag12' => '0.0',
                'facturacion' => 'SI',
                'prestatario' => '0',
                'netoDbl' => '0.0',
                'numeroDbl' => 1,
                'totalDbl' => '0.0',
                'ajprv' => '0.0',
                'ajag0' => '0.0',
                'ajag12' => '0.0',
                'totalComisionAgencia' => '0.0',
                'netoJr' => '0.0',
                'numeroJr' => 1,
                'totalJr' => '0.0'
            );
        }
        return $datos;
    }

    public function ingresar() {
        $this->classlineaexpediente->setServicio($_POST['servicio']);
        $this->classlineaexpediente->setCiudadIn($_POST['ciudadIn']);
        $this->classlineaexpediente->setCiudadOut($_POST['ciudadOut']);
        $this->classlineaexpediente->setFechaIn($_POST['fechaIn']);
        $this->classlineaexpediente->setFechaOut($_POST['fechaOut']);
        $this->classlineaexpediente->setTwn($_POST['netoTwn']);
        $this->classlineaexpediente->setNumeroTwn($_POST['numeroTwn']);
        $this->classlineaexpediente->setSgl($_POST['netoSgl']);
        $this->classlineaexpediente->setNumeroSgl($_POST['numeroSgl']);
        $this->classlineaexpediente->setTpl($_POST['netoTpl']);
        $this->classlineaexpediente->setNumeroTpl($_POST['numeroTpl']);
        $this->classlineaexpediente->setCuad($_POST['netoCuad']);
        $this->classlineaexpediente->setNumeroCuad($_POST['numeroCuad']);
        $this->classlineaexpediente->setChd($_POST['netoChd']);
        $this->classlineaexpediente->setNumeroChd($_POST['numeroChd']);
        $this->classlineaexpediente->setEdad3($_POST['neto3edad']);
        $this->classlineaexpediente->setNumeroEdad3($_POST['numero3edad']);
        $this->classlineaexpediente->setValorProveedor($_POST['totalProveedor']);
        $this->classlineaexpediente->setValorISD($_POST['valorIsd']);
        $this->classlineaexpediente->setValorMargen($_POST['valorMargen']);
        $this->classlineaexpediente->setValorIva($_POST['valorIva']);
        $this->classlineaexpediente->setValorNoComisionable($_POST['valorNoComisionable']);
        $this->classlineaexpediente->setValorComisionable($_POST['valorComisionable']);
        $this->classlineaexpediente->setPrecioEFCH($_POST['precioEFCH']);
        $this->classlineaexpediente->setValorCt($_POST['valorCT']);
        $this->classlineaexpediente->setIvaTotal($_POST['ivaTotal']);
        $this->classlineaexpediente->setPrecioTotal($_POST['precioTotal']);
        $this->classlineaexpediente->setComisionAgencia($_POST['comisionAgencia']);
        $this->classlineaexpediente->setIvaAgencia($_POST['ivaAgencia']);
        $this->classlineaexpediente->setNetoAgencia($_POST['netoAgencia']);
        $this->classlineaexpediente->setGifCard($_POST['giftcard']);
        $this->classlineaexpediente->setPorcentaje($_POST['porcentaje']);
        $this->classlineaexpediente->setCompania($_POST['compania']);
        $this->classlineaexpediente->setHoraSalida($_POST['horaSalida']);
        $this->classlineaexpediente->setHoraLlegada($_POST['horaLlegada']);
        $this->classlineaexpediente->setVuelo($_POST['vuelo']);
        $this->classlineaexpediente->setVisible($_POST['visible']);
        $this->classlineaexpediente->setSVCExtra($_POST['svcExtra']);
        $this->classlineaexpediente->setNcr($_POST['ncPRV']);
        $this->classlineaexpediente->setNcag0($_POST['ncAG0']);
        $this->classlineaexpediente->setNcag12($_POST['ncAG12']);
        $this->classlineaexpediente->setFacturacion($_POST['facturacion']);
        $this->classlineaexpediente->setNumeroDbl($_POST['numeroDbl']);
        $this->classlineaexpediente->setNetoDbl($_POST['netoDbl']);
        $this->classlineaexpediente->setAjPrv($_POST['ajPRV']);
        $this->classlineaexpediente->setAjAg0($_POST['ajAG0']);
        $this->classlineaexpediente->setAjAg12($_POST['ajAG12']);
        $this->classlineaexpediente->setTotalComisionAgencia($_POST['totalComisionAgencia']);

        $this->classlineaexpediente->setJr($_POST['netoJr']);
        $this->classlineaexpediente->setNumeroJr($_POST['numeroJr']);




        $this->classlineaexpediente->ingresar($_POST['idExpediente'], $_POST['estatusServicio'], $_POST['tipoServicio'], $_POST['proveedor'], $_POST['idemProveedor'], $_POST['prestatario']);

        // $this->ingresarTotalesReserva($_POST['idReserva'], 0);
        // $this->actualizarTotalesProveedor($_POST['idReserva']);
        header('location:../lineaexpediente?idExpediente=' . $_POST['idExpediente']);
    }

    public function actualizar() {

        $this->classlineaexpediente->setServicio($_POST['servicio']);
        $this->classlineaexpediente->setCiudadIn($_POST['ciudadIn']);
        $this->classlineaexpediente->setCiudadOut($_POST['ciudadOut']);
        $this->classlineaexpediente->setFechaIn($_POST['fechaIn']);
        $this->classlineaexpediente->setFechaOut($_POST['fechaOut']);
        $this->classlineaexpediente->setTwn($_POST['netoTwn']);
        $this->classlineaexpediente->setNumeroTwn($_POST['numeroTwn']);
        $this->classlineaexpediente->setSgl($_POST['netoSgl']);
        $this->classlineaexpediente->setNumeroSgl($_POST['numeroSgl']);
        $this->classlineaexpediente->setTpl($_POST['netoTpl']);
        $this->classlineaexpediente->setNumeroTpl($_POST['numeroTpl']);
        $this->classlineaexpediente->setCuad($_POST['netoCuad']);
        $this->classlineaexpediente->setNumeroCuad($_POST['numeroCuad']);
        $this->classlineaexpediente->setChd($_POST['netoChd']);
        $this->classlineaexpediente->setNumeroChd($_POST['numeroChd']);
        $this->classlineaexpediente->setEdad3($_POST['neto3edad']);
        $this->classlineaexpediente->setNumeroEdad3($_POST['numero3edad']);
        $this->classlineaexpediente->setValorProveedor($_POST['totalProveedor']);
        $this->classlineaexpediente->setValorISD($_POST['valorIsd']);
        $this->classlineaexpediente->setValorMargen($_POST['valorMargen']);
        $this->classlineaexpediente->setValorIva($_POST['valorIva']);
        $this->classlineaexpediente->setValorNoComisionable($_POST['valorNoComisionable']);
        $this->classlineaexpediente->setValorComisionable($_POST['valorComisionable']);
        $this->classlineaexpediente->setPrecioEFCH($_POST['precioEFCH']);
        $this->classlineaexpediente->setValorCt($_POST['valorCT']);
        $this->classlineaexpediente->setIvaTotal($_POST['ivaTotal']);
        $this->classlineaexpediente->setPrecioTotal($_POST['precioTotal']);
        $this->classlineaexpediente->setComisionAgencia($_POST['comisionAgencia']);
        $this->classlineaexpediente->setIvaAgencia($_POST['ivaAgencia']);
        $this->classlineaexpediente->setNetoAgencia($_POST['netoAgencia']);
        $this->classlineaexpediente->setGifCard($_POST['giftcard']);
        $this->classlineaexpediente->setPorcentaje($_POST['porcentaje']);
        $this->classlineaexpediente->setCompania($_POST['compania']);
        $this->classlineaexpediente->setHoraSalida($_POST['horaSalida']);
        $this->classlineaexpediente->setHoraLlegada($_POST['horaLlegada']);
        $this->classlineaexpediente->setVuelo($_POST['vuelo']);
        $this->classlineaexpediente->setVisible($_POST['visible']);
        $this->classlineaexpediente->setSVCExtra($_POST['svcExtra']);
        $this->classlineaexpediente->setNcr($_POST['ncPRV']);
        $this->classlineaexpediente->setNcag0($_POST['ncAG0']);
        $this->classlineaexpediente->setNcag12($_POST['ncAG12']);
        $this->classlineaexpediente->setFacturacion($_POST['facturacion']);
        $this->classlineaexpediente->setNumeroDbl($_POST['numeroDbl']);
        $this->classlineaexpediente->setNetoDbl($_POST['netoDbl']);
        $this->classlineaexpediente->setAjPrv($_POST['ajPRV']);
        $this->classlineaexpediente->setAjAg0($_POST['ajAG0']);
        $this->classlineaexpediente->setAjAg12($_POST['ajAG12']);
        $this->classlineaexpediente->setTotalComisionAgencia($_POST['totalComisionAgencia']);
        $this->classlineaexpediente->setJr($_POST['netoJr']);
        $this->classlineaexpediente->setNumeroJr($_POST['numeroJr']);





        $this->classlineaexpediente->actualizar($_POST['idLinea'], $_POST['idExpediente'], $_POST['estatusServicio'], $_POST['tipoServicio'], $_POST['proveedor'], $_POST['idemProveedor'], $_POST['prestatario']);

        // $this->ingresarTotalesReserva($_POST['idReserva'], 0);
        // $this->actualizarTotalesProveedor($_POST['idReserva']);
        header('location:../lineaexpediente?idExpediente=' . $_POST['idExpediente']);

        //$this->ingresarTotalesReservaNEW($_POST['idReserva'], 0);
    }

    private function verTodoPorExpediente($idExpediente) {
        $result = $this->classlineaexpediente->verTodoPorExpediente((int) ($idExpediente));
        $datos = array();
        while ($row = mysqli_fetch_array($result)) {
            $datos[] = array(
                'id' => $row[0],
                'tipoServicio' => $row[1],
                'servicio' => strtoupper($row[2]),
                'ciudadIn' => strtoupper($row[3]),
                'fechaIn' => date($this->classconfiguracion->getFormatoFecha(), $row[4]),
                'ciudadOut' => strtoupper($row[5]),
                'fechaOut' => date($this->classconfiguracion->getFormatoFecha(), $row[6]),
                'proveedor' => strtoupper($row[7]),
                'idReserva' => $row[8],
                'netoTwn' => $row[9],
                'numeroTwn' => $row[10],
                'totalTwn' => ($row[9] * $row[10]),
                'netoSgl' => $row[11],
                'numeroSgl' => $row[12],
                'totalSgl' => ($row[11] * $row[12]),
                'netoTpl' => $row[13],
                'numeroTpl' => $row[14],
                'totalTpl' => ($row[13] * $row[14]),
                'netoCuad' => $row[15],
                'numeroCuad' => $row[16],
                'totalCuad' => ($row[15] * $row[16]),
                'netoChd' => $row[17],
                'numeroChd' => $row[18],
                'totalChd' => ($row[17] * $row[18]),
                'neto3' => $row[19],
                'numero3' => $row[20],
                'total3' => ($row[19] * $row[20]),
                'totalProveedor' => $row[21],
                'valorIsd' => $row[22],
                'valorMargen' => $row[23],
                'valorIva' => $row[24],
                'valorNoComisionable' => $row[25],
                'valorComisionable' => $row[26],
                'precioEFCH' => $row[27],
                'valorCt' => $row[28],
                'ivaTotal' => $row[29],
                'precioTotal' => $row[30],
                'comisionAgencia' => $row[31],
                'ivaAgencia' => $row[32],
                'netoAgencia' => $row[33],
                'giftCard' => $row[34],
                'porcentaje' => $row[35],
                'estatus' => $row[36],
                'idEstatus' => $row[37],
                'idTransfer' => $row[38],
                'horaSalida' => $row[39],
                'horaLlegada' => $row[40],
                'vuelo' => $row[41],
                'visible' => $row[42],
                'nombreTransfer' => $row[43],
                'codigoTransfer' => $row[44],
                'facturacion' => $row[45],
                'prestatario' => strtoupper($row[46]),
                'netoDbl' => $row[47],
                'numeroDbl' => $row[48],
                'totalDbl' => $row[48] * $row[47],
                'ajprv' => $row[49],
                'ajag0' => $row[50],
                'ajag12' => $row[51],
                'totalComisionAgencia' => $row[52],
                'netoJr' => $row[53],
                'numeroJr' => $row[54],
                'totalJr' => $row[53] * $row[54],
                'idemProveedor' => $row[55]
            );
        }
        return $datos;
    }

}

?>