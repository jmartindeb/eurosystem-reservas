<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

class Reporte extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('classreserva');
        $this->load->model('classlineareserva');
        $this->load->model('classproveedor');
    }

    public function timeLimitAgencia()
    {


        $datos = array();
        $total = 0;
        $estatus = "-1";
        $desde = date("Y-m-d");
        $hasta = date("Y-m-d");
        if (isset($_GET['estatus'])) {
            $estatus = $_GET['estatus'];
        }
        if (isset($_GET['desde'])) {
            $desde = $_GET['desde'];
        }
        if (isset($_GET['hasta'])) {
            $hasta = $_GET['hasta'];
        }
        $result = $this->classreserva->verTlAgenciaReporte($desde, $hasta, $estatus);

        $whereEstatus = '';
        if ($estatus != -1) {
            $whereEstatus = " and estatus='" . $estatus . "'";
        }

        foreach ($result as $row) {
            $total = $total + $row['monto'];

            $sql = "select * from factura_reserva where id_reserva=" . $row[0];
            $resultFactura = $this->classdb->select($sql);
            $facturas = '';
            foreach ($resultFactura as $rowFac) {
                $facturas .= $rowFac['numero_factura'] . ",";
            }

            $facturas = substr($facturas, 0, strlen($facturas) - 1);

            $datos[] = array(
                'numero' => $row['numero_reserva'],
                'reserva' => $row['id_reserva'],
                'monto' => $row['monto'],
                'operador' => strtoupper($row['usuario']),
                'agencia' => strtoupper($row['cliente']),
                'fecha' => $row['fecha'],
                'fechaIn' => $row['fecha_inicio'],
                'pasajero' => $row['pasajero'],
                'estatus' => $row['estatus'],
                'facturas' => $facturas,
                'contacto' => $row['contacto']
            );
        }


        $vista['tlAgencia'] = $datos;
        $vista['total'] = $total;
        $vista['estatus'] = $estatus;
        $vista['desde'] = $desde;
        $vista['hasta'] = $hasta;

        $this->load->view('header');
        $this->load->view('Reporte/timeLimitAgencia', $vista);
        $this->load->view('footer');
    }

    public function timeLimitAgenciaExport()
    {
        $result = $this->classreserva->verTlAgenciaReporte($_GET['desde'], $_GET['hasta'], $_GET['estatus']);
        $datos = array();
        $total = 0;
        foreach ($result as $row) {
            $total = $total + $row['monto'];

            $sql = "select * from factura_reserva where id_reserva=" . $row[0];
            $resultFactura = $this->classdb->select($sql);
            $facturas = '';
            foreach ($resultFactura as $rowFac) {
                $facturas .= $rowFac['numero_factura'] . ",";
            }

            $facturas = substr($facturas, 0, strlen($facturas) - 1);

            $datos[] = array(
                'numero' => $row['numero_reserva'],
                'reserva' => $row['id_reserva'],
                'monto' => $row['monto'],
                'operador' => strtoupper($row['usuario']),
                'agencia' => strtoupper($row['cliente']),
                'fecha' => $row['fecha'],
                'fechaIn' => $row['fecha_inicio'],
                'pasajero' => $row['pasajero'],
                'estatus' => $row['estatus'],
                'facturas' => $facturas,
                'contacto' => $row['contacto']
            );
        }
        $vista['tlAgencia'] = $datos;
        $vista['total'] = $total;
        $this->load->view('Reporte/timeLimitAgenciaExport', $vista);
    }

    public function pagoAgencia()
    {
        $desde = date("Y-m-d");
        $hasta = date("Y-m-d");
        $estatus = '-1';
        if (isset($_GET['desde'])) {
            $desde = $_GET['desde'];
        }
        if (isset($hasta)) {
            $hasta = $hasta;
        }
        if (isset($_GET['estatus'])) {
            $estatus = $_GET['estatus'];
        }
        $datos = array();
        $result = $this->classreserva->verPagoAgencia($desde, $hasta, $estatus);
        $total = 0;

        foreach ($result as $row) {
            $total = $total + $row['monto'];
            $datos[] = array(
                'idReserva' => $row['id_reserva'],
                'reserva' => $row['reserva'],
                'monto' => $row['monto'],
                'operador' => $row['operador'],
                'agencia' => $row['agencia'],
                'fechaPago' => $row['fecha'],
                'formaPago' => $row['formaPago'],
                'fechaInicio' => $row['fechaInicio'],
                'estatus' => $row['estatus'],
                'pasajero' => $row['pasajero']
            );
        }


        $vista = array();
        $vista['pagos'] = $datos;
        $vista['total'] = $total;
        $vista['desde'] = $desde;
        $vista['hasta'] = $hasta;
        $vista['estatus'] = $estatus;
        $this->load->view('header');
        $this->load->view('Reporte/pagoAgencia', $vista);
        $this->load->view('footer');
    }

    public function pagoAgenciaExport()
    {
        $desde = date("Y-m-d");
        $hasta = date("Y-m-d");
        $estatus = -1;
        if (isset($_GET['desde'])) {
            $desde = $_GET['desde'];
        }
        if (isset($hasta)) {
            $hasta = $hasta;
        }
        if (isset($_GET['estatus'])) {
            $estatus = $_GET['estatus'];
        }
        $datos = array();
        $result = $this->classreserva->verPagoAgencia($desde, $hasta, $estatus);
        $total = 0;

        foreach ($result as $row) {
            $total = $total + $row['monto'];
            $datos[] = array(
                'idReserva' => $row['id_reserva'],
                'reserva' => $row['reserva'],
                'monto' => $row['monto'],
                'operador' => $row['operador'],
                'agencia' => $row['agencia'],
                'fechaPago' => $row['fecha'],
                'formaPago' => $row['formaPago'],
                'fechaInicio' => $row['fechaInicio'],
                'estatus' => $row['estatus'],
                'pasajero' => $row['pasajero']
            );
        }

        $vista = array();
        $vista['pagos'] = $datos;
        $vista['total'] = $total;

        $this->load->view('Reporte/pagoAgenciaExport', $vista);
    }

    public function timeLimitProveedor()
    {

        $result = $this->classreserva->verTlProveedorReporte();

        $datos = array();
        $total = 0;
        foreach ($result as $row) {
            $total = $total + $row['monto'];
            $datos[] = array(
                'numero' => $row['numero_reserva'],
                'reserva' => $row['id_reserva'],
                'monto' => $row['monto'],
                'operador' => strtoupper($row['usuario']),
                'proveedor' => strtoupper($row['proveedor']),
                'fecha' => $row['fecha_pago'],
                'fechaInicio' => $row['fecha_in'],
                'pasajero' => $row['pasajero'],
                'estatus' => $row['estatus']
            );
        }


        $vista = array();
        $vista['tlProveedor'] = $datos;
        $vista['total'] = $total;

        $this->load->view('header');
        $this->load->view('Reporte/timeLimitProveedor', $vista);
        $this->load->view('footer');
    }

    public function timeLimitProveedorExport()
    {

        $result = $this->classreserva->verTlProveedorReporte();

        $datos = array();
        $total = 0;
        foreach ($result as $row) {
            $total = $total + $row['monto'];
            $datos[] = array(
                'numero' => $row['numero_reserva'],
                'reserva' => $row['id_reserva'],
                'monto' => $row['monto'],
                'operador' => strtoupper($row['usuario']),
                'proveedor' => strtoupper($row['proveedor']),
                'fecha' => $row['fecha_pago'],
                'fechaInicio' => $row['fecha_in'],
                'pasajero' => $row['pasajero'],
                'estatus' => $row['estatus']
            );
        }



        $vista = array();
        $vista['tlProveedor'] = $datos;
        $vista['total'] = $total;

        $this->load->view('Reporte/timeLimitProveedorExport', $vista);
    }

    public function pagoProveedor()
    {
        $desde = date("Y-m-d");
        $hasta = date("Y-m-d");
        $estatus = -1;
        if (isset($_GET['desde'])) {
            $desde = $_GET['desde'];
        }
        if (isset($hasta)) {
            $hasta = $hasta;
        }
        if (isset($_GET['estatus'])) {
            $estatus = $_GET['estatus'];
        }
        $datos = array();
        $result = $this->classreserva->verPagoProveedor($desde, $hasta, $estatus);
        $total = 0;
        foreach ($result as $row) {
            $total = $total + $row['monto'];
            $datos[] = array(
                'idReserva' => $row['id_reserva'],
                'reserva' => $row['reserva'],
                'monto' => $row['monto'],
                'operador' => $row['operador'],
                'proveedor' => $row['proveedor'],
                'fechaPago' => $row['fecha_pago'],
                'formaPago' => $row['forma_pago'],
                'estatus' => $row['estatus'],
                'moneda' => $row['moneda'],
                'cambio' => $row['tipo_cambio'],
                'estatus' => $row['estatus'],
                'pasajero' => $row['pasajero']
            );
        }
        $vista = array();
        $vista['pagos'] = $datos;
        $vista['total'] = $total;
        $vista['desde'] = $desde;
        $vista['hasta'] = $hasta;
        $vista['estatus'] = $estatus;
        $this->load->view('header');
        $this->load->view('Reporte/pagoProveedor', $vista);
        $this->load->view('footer');
    }

    public function pagoProveedorExport()
    {
        $desde = date("Y-m-d");
        $hasta = date("Y-m-d");
        $estatus = -1;
        if (isset($_GET['desde'])) {
            $desde = $_GET['desde'];
        }
        if (isset($hasta)) {
            $hasta = $hasta;
        }
        if (isset($_GET['estatus'])) {
            $estatus = $_GET['estatus'];
        }
        $datos = array();
        $result = $this->classreserva->verPagoProveedor($desde, $hasta, $estatus);
        $total = 0;

        foreach ($result as $row) {
            $total = $total + $row['monto'];
            $datos[] = array(
                'idReserva' => $row['id_reserva'],
                'reserva' => $row['reserva'],
                'monto' => $row['monto'],
                'operador' => $row['operador'],
                'proveedor' => $row['proveedor'],
                'fechaPago' => $row['fecha_pago'],
                'formaPago' => $row['forma_pago'],
                'estatus' => $row['estatus'],
                'moneda' => $row['moneda'],
                'cambio' => $row['tipo_cambio'],
                'estatus' => $row['estatus'],
                'pasajero' => $row['pasajero']
            );
        }


        $vista = array();
        $vista['pagos'] = $datos;
        $vista['total'] = $total;

        $this->load->view('Reporte/pagoProveedorExport', $vista);
    }

    public function factura()
    {
        $totalIva = 0;
        $total0 = 0;
        $total12 = 0;
        $total = 0;
        $desde = date("Y-m-d");
        $hasta = date("Y-m-d");
        $estatus = '-1';
        $pendiente = 0;
        if (isset($_GET['desde'])) {
            $desde = $_GET['desde'];
        }
        if (isset($hasta)) {
            $hasta = $hasta;
        }
        if (isset($_GET['estatus'])) {
            $estatus = $_GET['estatus'];
        }
        $datos = array();

        $result = $this->classreserva->verFacturaReporte($desde, $hasta, $estatus);

        foreach ($result as $row) {

            $sql = "select sum(monto) as 'total' from pagos_reserva where id_reserva=" . $row['id_reserva'] . " and estatus='PTE'";

            $resultTotal = $this->classdb->select($sql);

            $montoPendiente = 0.00;
            foreach ($resultTotal as $rowPendiente) {
                $montoPendiente = $rowPendiente['total'];
            }



            $total = $total + $row['importe'];
            $totalIva = $totalIva + $row['iva'];
            $total0 = $total0 + $row['tarifa0'];
            $total12 = $total12 + $row['tarifa12'];
            $pendiente = $pendiente + $montoPendiente;
            $datos[] = array(
                'idReserva' => $row['id_reserva'],
                'reserva' => $row['reserva'],
                'fechaInicio' => $row['fechaInicio'],
                'operador' => $row['operador'],
                'agencia' => $row['agencia'],
                'fechaFactura' => $row['fecha'],
                'tipo' => $row['tipo'],
                'numeroFactura' => $row['numero_factura'],
                'tarifa0' => $row['tarifa0'],
                'tarifa12' => $row['tarifa12'],
                'iva' => $row['iva'],
                'importe' => $row['importe'],
                'estatus' => $row['estatus'],
                'pasajero' => $row['pasajero'],
                'montoPendiente' => $montoPendiente,
                'contacto' => $row['contacto']
            );
        }

        $vista = array();
        $vista['desde'] = $desde;
        $vista['hasta'] = $hasta;
        $vista['estatus'] = $estatus;
        $vista['facturas'] = $datos;
        $vista['total'] = $total;
        $vista['iva'] = $totalIva;
        $vista['tarifa12'] = $total12;
        $vista['tarifa0'] = $total0;
        $vista['pendiente'] = $pendiente;
        $this->load->view('header');
        $this->load->view('Reporte/factura', $vista);
        $this->load->view('footer');
    }

    public function

    facturaExport()
    {
        $totalIva = 0;
        $total0 = 0;
        $total12 = 0;
        $total = 0;
        $desde = date("Y-m-d");
        $hasta = date("Y-m-d");
        $estatus = '-1';
        $pendiente = 0;
        if (isset($_GET['desde'])) {
            $desde = $_GET['desde'];
        }
        if (isset($hasta)) {
            $hasta = $hasta;
        }
        if (isset($_GET['estatus'])) {
            $estatus = $_GET['estatus'];
        }
        $datos = array();

        $result = $this->classreserva->verFacturaReporte($desde, $hasta, $estatus);

        foreach ($result as $row) {
            $sql = "select sum(monto) as 'total' from pagos_reserva where id_reserva=" . $row['id_reserva'] . " and estatus='PTE'";

            $resultTotal = $this->classdb->select($sql);

            $montoPendiente = 0.00;
            foreach ($resultTotal as $rowPendiente) {

                $montoPendiente = $rowPendiente['total'];
            }



            $total = $total + $row['importe'];
            $totalIva = $totalIva + $row['iva'];
            $total0 = $total0 + $row['tarifa0'];
            $total12 = $total12 + $row['tarifa12'];
            $pendiente = $pendiente + $montoPendiente;
            $datos[] = array(
                'idReserva' => $row['id_reserva'],
                'reserva' => $row['reserva'],
                'fechaInicio' => $row['fechaInicio'],
                'operador' => $row['operador'],
                'agencia' => $row['agencia'],
                'fechaFactura' => $row['fecha'],
                'tipo' => $row['tipo'],
                'numeroFactura' => $row['numero_factura'],
                'tarifa0' => $row['tarifa0'],
                'tarifa12' => $row['tarifa12'],
                'iva' => $row['iva'],
                'importe' => $row['importe'],
                'estatus' => $row['estatus'],
                'pasajero' => $row['pasajero'],
                'montoPendiente' => $montoPendiente,
                'contacto' => $row['contacto']
            );
        }

        $vista = array();
        $vista['desde'] = $desde;
        $vista['hasta'] = $hasta;
        $vista['estatus'] = $estatus;
        $vista['facturas'] = $datos;
        $vista['total'] = $total;
        $vista['iva'] = $totalIva;
        $vista['tarifa12'] = $total12;
        $vista['tarifa0'] = $total0;
        $vista['pendiente'] = $pendiente;

        $this->load->view('Reporte/facturaExport', $vista);
    }

    public function emisionBoletos()
    {

        $desde = date("Y-m-d");
        $hasta = date("Y-m-d");
        if (isset($_GET['desde'])) {
            $desde = $_GET['desde'];
        }
        if (isset($_GET['hasta'])) {
            $hasta = $_GET['hasta'];
        }

        $vista = array();
        $vista['desde'] = $desde;
        $vista['hasta'] = $hasta;

        $vista['lista'] = $this->classlineareserva->verAereos($desde, $hasta);

        $this->load->view('header');

        $this->load->view('Reporte/emisionBoletos', $vista);

        $this->load->view('footer');
    }

    public function

    emisionBoletosExport()
    {
        $desde = date("Y-m-d");
        $hasta = date("Y-m-d");
        if (isset($_GET['desde'])) {
            $desde = $_GET['desde'];
        }
        if (isset($_GET['hasta'])) {
            $hasta = $_GET['hasta'];
        }

        $vista = array();
        $vista['desde'] = $desde;
        $vista['hasta'] = $hasta;

        $vista['lista'] = $this->classlineareserva->verAereos($desde, $hasta);

        $this->load->view('Reporte/emisionBoletosExport', $vista);
    }

    public function idenProveedor()
    {

        $desde = date("Y-m-d");
        $hasta = date("Y-m-d");
        $proveedor = 0;
        $iden = '';

        if (isset($_GET['desde'])) {
            $desde = $_GET['desde'];
        }
        if (isset($_GET['hasta'])) {
            $hasta = $_GET['hasta'];
        }
        if (isset($_GET['proveedor'])) {
            $proveedor = $_GET['proveedor'];
        }
        if (isset($_GET['iden'])) {
            $iden = $_GET['iden'];
        }

        $vista = array();
        $vista['desde'] = $desde;
        $vista['hasta'] = $hasta;
        $vista['proveedor'] = $proveedor;
        $vista['iden'] = $iden;
        $vista['proveedores'] = $this->classproveedor->verTodos();

        $vista['lista'] = $this->classlineareserva->getLineaByIden($desde, $hasta, $proveedor, $iden);
        $this->load->view('header');

        $this->load->view('Reporte/idenProveedor', $vista);
        $this->load->view('footer');
    }

    public function localizadorAgencia()
    {
        $fechaInicio = date("Y-m-d");
        $fechaFin = date("Y-m-d");

        if (isset($_GET['fechaInicio'])) {
            $fechaInicio = $_GET['fechaInicio'];
        }
        if (isset($_GET['fechaFin'])) {
            $fechaFin = $_GET['fechaFin'];
        }
        $result = $this->classreserva->verTodosConsultaReserva($fechaInicio, $fechaFin, '', 'reserva', $this->session->userdata('id'), '', '', '');
        $reservas = [];
        foreach ($result as $row) {

            $reservas[] = array(
                'id' => $row['id_reserva'],
                'numeroReserva' => $row['numero_reserva'],
                'agencia' => strtoupper($row['cliente']),
                'estatus' => $row['estatus'],
                'fechaIn' => $row['fechaIn'],
            );
        }

        $datos['fechaInicio'] = $fechaInicio;
        $datos['fechaFin'] = $fechaFin;
        $datos['reservas'] = $reservas;
        $datos['titulo'] = 'Consulta de localizador reserva';
        $this->load->view('header');
        $this->load->view('Reporte/localizadorProveedor', $datos);
        $this->load->view('footer');
    }

    public function localizadorAgenciaExcel()
    {
        $fechaInicio = date("Y-m-d");
        $fechaFin = date("Y-m-d");

        if (isset($_GET['fechaInicio'])) {
            $fechaInicio = $_GET['fechaInicio'];
        }
        if (isset($_GET['fechaFin'])) {
            $fechaFin = $_GET['fechaFin'];
        }

        $result = $this->classreserva->verTodosConsultaReserva($fechaInicio, $fechaFin, '', 'reserva', $this->session->userdata('id'), '', '', '');
        $reservas = [];
        foreach ($result as $row) {

            $reservas[] = array(
                'id' => $row['id_reserva'],
                'numeroReserva' => $row['numero_reserva'],
                'agencia' => strtoupper($row['cliente']),
                'estatus' => $row['estatus'],
                'fechaIn' => $row['fechaIn'],
            );
        }

        $datos['reservas'] = $reservas;
        $this->load->view('Reporte/localizadorProveedorExport', $datos);
    }
}
