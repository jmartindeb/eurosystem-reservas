<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

class Disponibilidadexpediente extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('classexpediente');
        $this->load->model('classdisponibilidadexpediente');
        $this->load->model('classlineareserva');

        if (!$this->session->userdata('id')) {
            redirect('login');
        }
    }

    public function index() {
        $idExp = 0;

        if (isset($_GET['idExpediente'])) {
            $idExp = $_GET['idExpediente'];
        }
        $datos['expediente'] = $this->classexpediente->verUnico($idExp);
        $datos['disAereo'] = $this->classdisponibilidadexpediente->verPorExpedienteYTipo($idExp, 'aereo');
        $datos['disAereoTerrestre'] = $this->classdisponibilidadexpediente->verPorExpedienteYTipo($idExp, 'aereoTerrestre');
        $header['controller'] = "expediente";
        $this->load->view('header', $header);
        $this->load->view('expediente/disponibilidad', $datos);
        $this->load->view('footer');
    }

    public function actualizar() {

        $this->classdisponibilidadexpediente->setTwn($_POST['twnAereo']);
        $this->classdisponibilidadexpediente->setSgl($_POST['sglAereo']);
        $this->classdisponibilidadexpediente->setDbl($_POST['dblAereo']);
        $this->classdisponibilidadexpediente->setCuad($_POST['cuadAereo']);
        $this->classdisponibilidadexpediente->setChd($_POST['chdAereo']);
        $this->classdisponibilidadexpediente->setEdad_3($_POST['edad3Aereo']);
        $this->classdisponibilidadexpediente->setJr($_POST['jrAereo']);
        $this->classdisponibilidadexpediente->setTpl($_POST['tplAereo']);
        $this->classdisponibilidadexpediente->setTipo('aereo');
        $this->classdisponibilidadexpediente->actualizar($_POST['idExpediente']);


        $this->classdisponibilidadexpediente->setTwn($_POST['twnAereoTerrestre']);
        $this->classdisponibilidadexpediente->setSgl($_POST['sglAereoTerrestre']);
        $this->classdisponibilidadexpediente->setDbl($_POST['dblAereoTerrestre']);
        $this->classdisponibilidadexpediente->setCuad($_POST['cuadAereoTerrestre']);
        $this->classdisponibilidadexpediente->setChd($_POST['chdAereoTerrestre']);
        $this->classdisponibilidadexpediente->setEdad_3($_POST['edad3AereoTerrestre']);
        $this->classdisponibilidadexpediente->setJr($_POST['jrAereoTerrestre']);
        $this->classdisponibilidadexpediente->setTpl($_POST['tplAereoTerrestre']);
        $this->classdisponibilidadexpediente->setTipo('AereoTerrestre');
        $this->classdisponibilidadexpediente->actualizar($idExpediente);
        $this->classdisponibilidadexpediente->setTipo('aereoterrestre');
        $this->classdisponibilidadexpediente->actualizar($_POST['idExpediente']);

        header('location:' . base_url() . index_page() . 'disponibilidadExpediente?idExpediente=' . $_POST['idExpediente']);
    }

    public function asignacioncupos() {
        $this->classdisponibilidadexpediente->setTwn($_POST['twnCupoAereo']);
        $this->classdisponibilidadexpediente->setSgl($_POST['sglCupoAereo']);
        $this->classdisponibilidadexpediente->setDbl($_POST['dblCupoAereo']);
        $this->classdisponibilidadexpediente->setCuad($_POST['cuadCupoAereo']);
        $this->classdisponibilidadexpediente->setChd($_POST['chdCupoAereo']);
        $this->classdisponibilidadexpediente->setEdad_3($_POST['edad3CupoAereo']);
        $this->classdisponibilidadexpediente->setJr($_POST['jrCupoAereo']);
        $this->classdisponibilidadexpediente->setTpl($_POST['tplCupoAereo']);
        $this->classdisponibilidadexpediente->setTipo('aereo');
        $this->classdisponibilidadexpediente->asignacionCupo($_POST['idExpediente']);

        $this->classdisponibilidadexpediente->setTwn($_POST['twnCupoAereoTerrestre']);
        $this->classdisponibilidadexpediente->setSgl($_POST['sglCupoAereoTerrestre']);
        $this->classdisponibilidadexpediente->setDbl($_POST['dblCupoAereoTerrestre']);
        $this->classdisponibilidadexpediente->setCuad($_POST['cuadCupoAereoTerrestre']);
        $this->classdisponibilidadexpediente->setChd($_POST['chdCupoAereoTerrestre']);
        $this->classdisponibilidadexpediente->setEdad_3($_POST['edad3CupoAereoTerrestre']);
        $this->classdisponibilidadexpediente->setJr($_POST['jrCupoAereoTerrestre']);
        $this->classdisponibilidadexpediente->setTpl($_POST['tplCupoAereoTerrestre']);
        $this->classdisponibilidadexpediente->setTipo('aereoterrestre');
        $this->classdisponibilidadexpediente->asignacionCupo($_POST['idExpediente']);



        $datos = $this->verLineaReserva($_POST['idLineaReservaCupo']);

        $totalProveedor = $datos['netoTwn'] * ($_POST['twnCupoAereo'] + $_POST['twnCupoAereoTerrestre']);
        $totalProveedor+=$datos['netoSgl'] * ($_POST['sglCupoAereo'] + $_POST['sglCupoAereoTerrestre']);
        $totalProveedor+=$datos['netoDbl'] * ($_POST['dblCupoAereo'] + $_POST['dblCupoAereoTerrestre']);
        $totalProveedor+=$datos['netoTpl'] * ($_POST['tplCupoAereo'] + $_POST['tplCupoAereoTerrestre']);
        $totalProveedor+=$datos['netoCuad'] * ($_POST['cuadCupoAereo'] + $_POST['cuadCupoAereoTerrestre']);
        $totalProveedor+=$datos['netoChd'] * ($_POST['chdCupoAereo'] + $_POST['chdCupoAereoTerrestre']);
        $totalProveedor+=$datos['neto3'] * ($_POST['edad3CupoAereo'] + $_POST['edad3CupoAereoTerrestre']);
        $totalProveedor+=$datos['netoJr'] * ($_POST['jrCupoAereo'] + $_POST['jrCupoAereoTerrestre']);

        $valorIsd = $totalProveedor * $datos['isd'];
        $valorNoComisionable = $valorIsd;
        $valorMargen = ($totalProveedor / $datos['margen']) - $totalProveedor;
        $valorMargen+=$datos['ncag12'];
        $valorMargen+=$datos['ajag12'];
        $valorComisionable = $totalProveedor + $valorMargen;
        $valorIva = $valorMargen * $datos['iva'];
        $efectivo = $totalProveedor + $valorIsd + $valorMargen + $valorIva;
        $valorCt = $efectivo * $datos['ct'];
        $valorIvaTotal = ($valorMargen + $valorCt) * $datos['iva'];
        $precioTotal = $efectivo + $valorCt + $valorIvaTotal - $valorIva;

        $netoAgencia = $valorComisionable * $datos['comisionAgencia'];
        $netoAgencia = $valorComisionable - $netoAgencia;
        $netoAgencia+=$datos['ncag0'] + $datos['ajag0'];

        $ivaAgencia = ($valorComisionable - $netoAgencia) * $datos['iva'];

        $giftcard = $valorComisionable * $datos['porcentaje'];

        $totalComision = $valorComisionable * $datos['comisionAgencia'];




        $this->classlineareserva->setNumeroTwn($_POST['twnCupoAereo'] + $_POST['twnCupoAereoTerrestre']);
        $this->classlineareserva->setNumeroSgl($_POST['sglCupoAereo'] + $_POST['sglCupoAereoTerrestre']);
        $this->classlineareserva->setNumeroTpl($_POST['tplCupoAereo'] + $_POST['tplCupoAereoTerrestre']);
        $this->classlineareserva->setNumeroCuad($_POST['cuadCupoAereo'] + $_POST['cuadCupoAereoTerrestre']);
        $this->classlineareserva->setNumeroChd($_POST['chdCupoAereo'] + $_POST['chdCupoAereoTerrestre']);
        $this->classlineareserva->setNumeroEdad3($_POST['edad3CupoAereo'] + $_POST['edad3CupoAereoTerrestre']);
        $this->classlineareserva->setNumeroDbl($_POST['dblCupoAereo'] + $_POST['dblCupoAereoTerrestre']);
        $this->classlineareserva->setJr($_POST['jrCupoAereo'] + $_POST['jrCupoAereoTerrestre']);
        $this->classlineareserva->setValorProveedor($totalProveedor);
        $this->classlineareserva->setValorISD($valorIsd);
        $this->classlineareserva->setValorMargen($valorMargen);
        $this->classlineareserva->setValorIva($valorIva);
        $this->classlineareserva->setValorNoComisionable($valorNoComisionable);
        $this->classlineareserva->setValorComisionable($valorComisionable);
        $this->classlineareserva->setPrecioEFCH($efectivo);
        $this->classlineareserva->setValorCt($valorCt);
        $this->classlineareserva->setIvaTotal($valorIvaTotal);
        $this->classlineareserva->setPrecioTotal($precioTotal);
        $this->classlineareserva->setIvaAgencia($ivaAgencia);
        $this->classlineareserva->setNetoAgencia($netoAgencia);
        $this->classlineareserva->setGifCard($giftcard);
        $this->classlineareserva->setTotalComisionAgencia($totalComision);



        $this->classlineareserva->actualizacionPorCupos($_POST['idLineaReservaCupo']);
        $this->ingresarTotalesReserva($_POST['idReservaCupo'], 0);
        $this->actualizarTotalesProveedor($_POST['idReservaCupo']);





        header('location:' . base_url() . index_page() . 'lineareserva?idReserva=' . $_POST['idReservaCupo']);
    }

    private function verLineaReserva($id) {
        $result = $this->classlineareserva->verUnico((int) ($id));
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
                'isd' => $isd,
                'valorMargen' => $row[22],
                'margen' => $margen,
                'valorIva' => $row[23],
                'iva' => round($iva, 2),
                'valoresNoComisionables' => $row[24],
                'valoresComisionables' => $row[25],
                'precioEFCH' => $row[26],
                'valorCt' => $row[27],
                'ct' => $ct,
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
                'numeroTwn' => 0,
                'totalTwn' => '0.0',
                'netoSgl' => '0.0',
                'numeroSgl' => 0,
                'totalSgl' => '0.0',
                'netoTpl' => '0.0',
                'numeroTpl' => 0,
                'totalTpl' => '0.0',
                'netoCuad' => '0.0',
                'numeroCuad' => 0,
                'totalCuad' => '0.0',
                'netoChd' => '0.0',
                'numeroChd' => 0,
                'totalChd' => '0.0',
                'neto3' => '0.0',
                'numero3' => 0,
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
                'numeroDbl' => '0',
                'totalDbl' => '0.0',
                'ajprv' => '0.0',
                'ajag0' => '0.0',
                'ajag12' => '0.0',
                'totalComisionAgencia' => '0.0',
                'netoJr' => '0.0',
                'numeroJr' => '0',
                'totalJr' => '0.0'
            );
        }
        return $datos;
    }

    private function ingresarTotalesReserva($idReserva, $numeroCotizacion) {
        $this->load->model('classtotalesreserva');
        $this->eliminarTotalesReserva($idReserva);
        $linea = $this->classlineareserva->verTotalesNEW($idReserva, $numeroCotizacion);

        $keys = array('Twn', 'Dbl', 'Sgl', 'Tpl', 'Cuad', 'Chd', 'Edad3', 'Jr');

        //$keys = array('Sgl');


        $datos = array();

        for ($i = 0; $i < count($keys); $i++) {
            $isd = 0;
            $margen = 0;
            $valorIsd = 0;
            $valorMargen = 0;
            $iva = 0;
            $valorIva = 0;
            $precioPersona = 0;
            $efectivo = 0;
            $ct = 0;
            $valorCT = 0;
            $ivaTotal = 0;
            $valorIvaTotal = 0;
            $totalPax = 0;

            foreach ($linea as $lin) {
                $isd = 0;
                $margen = 0;
                $iva = 0;
                $ct = 0;
                $ivaTotal = 0;
                $vMargen = 0;

                if ($lin['numero' . $keys[$i]] > 0) {
                    $precioPersona+=$lin[$keys[$i]];
                }


                if ($lin['isd'] > 0) {
                    if ($lin[$keys[$i]] * $lin['numero' . $keys[$i]] > 0) {
                        $isd = $lin['isd'] / ($lin['totalProveedor']);
                    }
                }

                $vIsd = $lin[$keys[$i]] * $isd;
                $valorIsd+= $vIsd;

                if ($lin['margen'] > 0) {
                    $margen = ($lin['totalProveedor']) / ($lin['margen'] + ($lin['totalProveedor']));
                }



                if ($margen > 0 && $lin['numero' . $keys[$i]] > 0) {
                    $vMargen = ((($lin[$keys[$i]] * $lin['numero' . $keys[$i]]) / $margen) - ($lin[$keys[$i]] * $lin['numero' . $keys[$i]])) / $lin['numero' . $keys[$i]];
                    $valorMargen+=$vMargen;
                }


                if ($lin['iva'] > 0) {
                    if ($lin['margen'] > 0) {
                        $iva = $lin['iva'] / $lin['margen'];
                    }
                }
                $vIva = $vMargen * $iva;
                $valorIva+=$vIva;

                $vEfectivo = $lin[$keys[$i]] + $vIsd + $vMargen + $vIva;
                $efectivo+= $vEfectivo;


                if ($lin['ct'] > 0) {
                    if ($efectivo > 0) {
                        $ct = $lin['ct'] / $lin['precioEFCH'];
                    }
                }

                $vCT = $vEfectivo * $ct;
                $valorCT+=$vCT;

                if ($lin['ivaTotal'] > 0) {
                    if ($lin['margen'] + $lin['ct'] > 0) {
                        $iva = $lin['ivaTotal'] / ($lin['margen'] + $lin['ct']);
                    }
                }

                $vIvaTotal = ($vMargen + $vCT) * $iva;
                $valorIvaTotal+= $vIvaTotal;

                $totalPax+= $lin[$keys[$i]] + $vIsd + $vMargen + $vCT + $vIvaTotal;
            }
            $datos[] = array(
                'habitacion' => strtolower($keys[$i]),
                'precioPersona' => $precioPersona,
                'isd' => $valorIsd,
                'margen' => $valorMargen,
                'iva' => $valorIva,
                'efectivo' => $efectivo,
                'ct' => $valorCT,
                'ivaTotal' => $valorIvaTotal,
                'totalPax' => $totalPax
            );
        }



        foreach ($datos as $key => $value) {
            $this->classtotalesreserva->setHabitacion($value['habitacion']);
            $this->classtotalesreserva->setPrecioPersona($value['precioPersona']);
            $this->classtotalesreserva->setIsd($value['isd']);
            $this->classtotalesreserva->setMargen($value['margen']);
            $this->classtotalesreserva->setIva($value['iva']);
            $this->classtotalesreserva->setEfectivo($value['efectivo']);
            $this->classtotalesreserva->setCt($value['ct']);
            $this->classtotalesreserva->setIvaTotal($value['ivaTotal']);
            $this->classtotalesreserva->setTotalPax($value['totalPax']);
            $this->classtotalesreserva->ingresar($idReserva);
        }
    }

    private function actualizarTotalesProveedor($idReserva) {

        $result = $this->classlineareserva->verTotalesProveedor($idReserva);
        while ($row = mysqli_fetch_array($result)) {
            $proveedor = $row[0];
            $isd = $row[1];
            $margen = $row[2];
            $iva = $row[3];
            $ct = $row[4];
            $valoresComisionables = $row[5];
            $valoresNoComisionables = $row[6];
            $netoAgencia = $row[7];
        }
        $this->classreserva->actualizarTotalesProveedor($idReserva, $proveedor, $isd, $margen, $iva, $ct, $valoresComisionables, $valoresNoComisionables, $netoAgencia);
    }

    private function eliminarTotalesReserva($idReserva) {
        $this->load->model('classreserva');
        $this->classreserva->eliminarTotalesReserva($idReserva);
    }

}
