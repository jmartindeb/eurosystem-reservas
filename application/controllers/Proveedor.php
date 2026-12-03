<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of proveedor
 *
 * @author sebastiantroya
 */
class Proveedor extends CI_Controller {

    //put your code here

    function __construct() {
        parent::__construct();
        $this->load->model('classproveedor');
        if (!$this->session->userdata('id')) {
            redirect('login');
        }
    }

    public function pagoProveedor() {
        $datos['estatus'] = $this->verEstatus();
        $datos['reserva'] = $this->verReserva($_GET['idReserva']);
        $datos['pago'] = $this->verTodosPagosPorReserva($_GET['idReserva']);
        $datos['proveedor'] = $this->verProveedorPorReserva($_GET['idReserva']);
        $datos['unico'] = $this->verUnicoPago($_GET['idPago']);
        $datos['factura'] = $this->verFacturaProveedorPorReserva($_GET['idReserva']);
        $datos['lineaProveedor'] = $this->verLineasPorProveedor($_GET['idReserva']);

        $controller['controller'] = 'proveedor';
        $this->load->view('header', $controller);
        $this->load->view('Proveedor/pago', $datos);
        $this->load->view('footer');
    }

    private function verLineasPorProveedor($idReserva) {

        $proveedor = $this->verProveedorPorReserva($idReserva);
        $datos = array();
        foreach ($proveedor as $pro) {
            $lineaProveedor = $this->verTodoPorReservaYProveedor($idReserva, $pro['id']);
            $total = $this->verTotalesLineaPorProveedor($idReserva, $pro['id']);

            $datos[$pro['proveedor']] = array('linea' => $lineaProveedor, 'total' => $total);
        }
        return $datos;
    }

    private function verTotalesLineaPorProveedor($idReserva, $idProveedor) {
        $this->load->model('classlineaReserva');
        $result = $this->classlineareserva->verTotalesLineaPorProveedor($idReserva, $idProveedor);
        $datos = array();
        foreach ($result as $row) {
            $datos = array(
                'netoTwn' => $row['neto_twn'],
                'numeroTwn' => $row['numero_twn'],
                'totalTwn' => $row['total_twn'],
                'netoSgl' => $row['neto_sgl'],
                'numeroSgl' => $row['numero_sgl'],
                'totalSgl' => $row['total_sgl'],
                'netoTpl' => $row['neto_tpl'],
                'numeroTpl' => $row['numero_tpl'],
                'totalTpl' => $row['total_tpl'],
                'netoCuad' => $row['neto_cuad'],
                'numeroCuad' => $row['numero_cuad'],
                'totalCuad' => $row['total_cuad'],
                'netoChd' => $row['neto_chd'],
                'numeroChd' => $row['numero_chd'],
                'totalChd' => $row['total_chd'],
                'neto3' => $row['neto_3_edad'],
                'numero3' => $row['numero_3_edad'],
                'total3' => $row['total_3_edad'],
                'proveedor' => $row['total_proveedor'],
                'isd' => $row['valor_isd'],
                'margen' => $row['valor_margen'],
                'iva' => $row['valor_iva'],
                'noComi' => $row['valores_no_comisionables'],
                'comi' => $row['valores_comisionables'],
                'efec' => $row['precio_ef_ch'],
                'ct' => $row['valor_ct'],
                'ivaTotal' => $row['iva_total'],
                'precioTotal' => $row['precio_total'],
                'comisionAgencia' => $row['comision_agencia'],
                'netoAgencia' => $row['neto_agencia'],
                'giftcard' => $row['giftcard'],
                'porcentaje' => $row['porcentaje'],
                'ivaAgencia' => $row['iva_agencia'],
                'netoDbl' => $row['neto_dbl'],
                'numeroDbl' => $row['numero_dbl'],
                'totalDbl' => $row['total_dbl']
            );
        }
        return $datos;
    }

    private function verTodoPorReservaYProveedor($idReserva, $idProveedor) {
        $this->load->model('classlineaReserva');
        $result = $this->classlineareserva->verTodoPorReservaYProveedor((int) ($idReserva), $idProveedor);
        $datos = array();
        foreach ($result as $row) {
            $datos[] = array(
                'id' => $row['id'],
                'tipoServicio' => $row['codigo_tipo_servicio'],
                'servicio' => strtoupper($row['servicio']),
                'ciudadIn' => strtoupper($row['ciudadIn']),
                'fechaIn' => $row['fecha_in'],
                'ciudadOut' => strtoupper($row['ciudadOut']),
                'fechaOut' => $row['fecha_out'],
                'proveedor' => strtoupper($row['proveedor']),
                'idReserva' => $row['id_reserva'],
                'netoTwn' => $row['neto_twn'],
                'numeroTwn' => $row['numero_twn'],
                'totalTwn' => ($row['neto_twn'] * $row['numero_twn']),
                'netoSgl' => $row['neto_sgl'],
                'numeroSgl' => $row['numero_sgl'],
                'totalSgl' => ($row['neto_sgl'] * $row['numero_sgl']),
                'netoTpl' => $row['neto_tpl'],
                'numeroTpl' => $row['numero_tpl'],
                'totalTpl' => ($row['neto_tpl'] * $row['numero_tpl']),
                'netoCuad' => $row['neto_cuad'],
                'numeroCuad' => $row['numero_cuad'],
                'totalCuad' => ($row['neto_cuad'] * $row['numero_cuad']),
                'netoChd' => $row['neto_chd'],
                'numeroChd' => $row['numero_chd'],
                'totalChd' => ($row['neto_chd'] * $row['numero_chd']),
                'neto3' => $row['neto_3_edad'],
                'numero3' => $row['numero_3_edad'],
                'total3' => ($row['neto_3_edad'] * $row['numero_3_edad']),
                'totalProveedor' => $row['total_proveedor'],
                'valorIsd' => $row['valor_isd'],
                'valorMargen' => $row['valor_margen'],
                'valorIva' => $row['valor_iva'],
                'valorNoComisionable' => $row['valores_no_comisionables'],
                'valorComisionable' => $row['valores_comisionables'],
                'precioEFCH' => $row['precio_ef_ch'],
                'valorCt' => $row['valor_ct'],
                'ivaTotal' => $row['iva_total'],
                'precioTotal' => $row['precio_total'],
                'comisionAgencia' => $row['comision_agencia'],
                'ivaAgencia' => $row['iva_agencia'],
                'netoAgencia' => $row['neto_agencia'],
                'giftCard' => $row['giftcard'],
                'porcentaje' => $row['porcentaje'],
                'estatus' => $row['codigo_estatus'],
                'idEstatus' => $row['id_estatus_servicio'],
                'idTransfer' => $row['id_transfer'],
                'horaSalida' => $row['hora_salida'],
                'horaLlegada' => $row['hora_llegada'],
                'vuelo' => $row['vuelo'],
                'visible' => $row['VISIBLE'],
                'nombreTransfer' => $row['nombre_transfer'],
                'codigoTransfer' => $row['codigo_transfer'],
                'facturacion' => $row['facturacion'],
                'netoDbl' => $row['neto_dbl'],
                'numeroDbl' => $row['numero_dbl'],
                'totalDbl' => $row['neto_dbl'] * $row['numero_dbl'],
                'idemProveedor' => $row['iden_proveedor']
            );
        }
        return $datos;
    }

    private function verTodosPagosPorReserva($id = '0') {
        $result = $this->classproveedor->verTodosPagosPorReserva($id);
        $datos = array();
        foreach ($result as $row) {
            $datos[] = array(
                'id' => $row['id'],
                'idReserva' => $row['id_reserva'],
                'idProveedor' => $row['id_proveedor'],
                'fecha' => $row['fecha_pago'],
                'monto' => $row['monto'],
                'estatus' => $row['estatus'],
                'proveedor' => strtoupper($row['proveedor']),
                'tipoCambio' => $row['tipo_cambio'],
                'moneda' => $row['moneda'],
                'formaPago' => $row['forma_pago'],
                'observacion' => $row['observacion'],
                'idenProveedor' => $row['iden_proveedor']
            );
        }

        return $datos;
    }

    private function verReserva($id = '0') {
        $this->load->model('classreserva');
        $result = $this->classreserva->verunico((int) ($id));
        $datos = array();

        foreach ($result as $row) {
            $tl = $row['tl_agencia_reserva'];
            $datos = array(
                'id' => $row['id_reserva'],
                'numeroReserva' => $row['numero_reserva'],
                'idAgencia' => $row['id_cliente_reserva'],
                'agencia' => $row['nombre_cliente'],
                'idContactoAgencia' => $row['id_contacto_reserva'],
                'contactoAgencia' => $row['nombre_contacto'] . " " . $row['apellido_contacto'],
                'emailContacto' => $row['email_contacto'],
                'idCodigo' => $row['id_codigo_producto_reserva'],
                'codigo' => $row['codigo_producto'],
                'idProducto' => $row['id_producto_reserva'],
                'producto' => $row['producto'],
                'fechaReserva' => $row['fecha_reserva'],
                'idOperador' => $row['id_usuario_reserva'],
                'operador' => $row['usuario'],
                'fechaConfirmacion' => $row['fecha_confirmacion_reserva'],
                'timeLimit' => $tl,
                'pax' => $row['pax'],
                'expediente' => $row['expediente'],
                'fecha_inicio' => $row['fecha_inicio'],
                'primera_carga' => $row['primera_carga'],
                'idEstatus' => $row['id_estatus'],
                'formatoReserva' => $row['formato_reserva'],
                'nombre_estatus' => $row['nombre_estatus'],
            );
        }

        return $datos;
    }

    private function verProveedorPorReserva($idReserva = '0') {
        $this->load->model('classlineareserva');
        $result = $this->classlineareserva->verProveedorPorReserva($idReserva);
        $datos = array();
        foreach ($result as $row) {
            $datos[] = array(
                'id' => $row['id_proveedor'],
                'proveedor' => strtoupper($row['proveedor'])
            );
        }
        return $datos;
    }

    public function ingresarPagoProveedor() {
        $this->load->model('classreserva');
        $this->classproveedor->ingresarPagoProveedor($_POST['idReserva'], $_POST['proveedor'], $_POST['fecha'], $_POST['monto'], $_POST['estatus'], $_POST['tipoCambio'], $_POST['moneda'], $_POST['observacion'], $_POST['formaPago'], $_POST['idenProveedor']);
        $fecha = $this->verTLProveedor($_POST['idReserva']);
        $this->classreserva->actualizarTlProveedor($_POST['idReserva'], $fecha);
        redirect('proveedor/pagoProveedor?idReserva=' . $_POST['idReserva'] . '&idPago=0');
    }

    public function actualizarPagoProveedor() {
        $this->load->model('classreserva');
        $this->classproveedor->actualizarPagoProveedor($_POST['idPago'], $_POST['idReserva'], $_POST['proveedor'], $_POST['fecha'], $_POST['monto'], $_POST['estatus'], $_POST['tipoCambio'], $_POST['moneda'], $_POST['observacion'], $_POST['formaPago'], $_POST['idenProveedor']);
        $fecha = $this->verTLProveedor($_POST['idReserva']);
        $this->classreserva->actualizarTlProveedor($_POST['idReserva'], $fecha);
        redirect('proveedor/pagoProveedor?idReserva=' . $_POST['idReserva'] . '&idPago=0');
    }

    private function verTLProveedor($idReserva) {
        $result = $this->classproveedor->verTLProveedor($idReserva);
        foreach ($result as $row) {
            $fecha = $row['fecha'];
        }

        return $fecha;
    }

    private function verUnicoPago($id) {
        $result = $this->classproveedor->verUnicoPago($id);
        
        $datos = array(
            'id' => '',
            'idReserva' => 0,
            'idProveedor' => 0,
            'fecha' => '',
            'monto' => '',
            'estatus' => '',
            'proveedor' => '',
            'tipoCambio' => '',
            'moneda' => '',
            'observacion' => '',
            'formaPago' => '',
            'idenProveedor'=>''
        );
        foreach ($result as $row) {
            $datos = array(
                'id' => $row['id'],
                'idReserva' => $row['id_reserva'],
                'idProveedor' => $row['id_proveedor'],
                'fecha' => $row['fecha_pago'],
                'monto' => $row['monto'],
                'estatus' => $row['estatus'],
                'proveedor' => $row['proveedor'],
                'tipoCambio' => $row['tipo_cambio'],
                'moneda' => $row['moneda'],
                'observacion' => $row['observacion'],
                'formaPago' => $row['forma_pago'],
                'idenProveedor'=>$row['iden_proveedor']
            );
        }

        return $datos;
    }

    public function eliminarPagoProveedor() {
        $this->load->model('classreserva');
        $this->classproveedor->eliminarPagoProveedor($_GET['id']);
        $fecha = $this->verTLProveedor($_GET['idReserva']);
        $this->classreserva->actualizarTlProveedor($_GET['idReserva'], $fecha);
        redirect('proveedor/pagoProveedor?idReserva=' . $_GET['idReserva'] . '&idPago=0');
    }

    public function ingresarFacturaProveedor() {
        $fecha = str_replace("/", "-", $_POST['fecha']);
        $fecha = ($fecha);
        $this->classproveedor->ingresarFactura($_POST['idReserva'], $_POST['proveedor'], $fecha, $_POST['tipo'], $_POST['nFactura'], $_POST['tarifa0'], $_POST['tarifa12'], $_POST['importe'], $_POST['estatus'], $_POST['iva'], $_POST['nombreProveedor']);
        //$this->verFacturaProveedorPorReservaJSON($_POST['idReserva']);
    }

    public function actualizarFacturaProveedor() {
        $fecha = str_replace("/", "-", $_POST['fecha']);
        $fecha = ($fecha);
        $this->classproveedor->actualizarFactura($_POST['id'], $_POST['idReserva'], $_POST['proveedor'], $fecha, $_POST['tipo'], $_POST['nFactura'], $_POST['tarifa0'], $_POST['tarifa12'], $_POST['importe'], $_POST['estatus'], $_POST['iva'], $_POST['nombreProveedor']);
        $this->verFacturaProveedorPorReservaJSON($_POST['idReserva']);
    }

    private function verFacturaProveedorPorReserva($idReserva) {
        $result = $this->classproveedor->verFacturaProveedorPorReserva($idReserva);
        $datos = array();
        foreach ($result as $row) {
            $datos[] = array(
                'id' => $row['id'],
                'idReserva' => $row['id_reserva'],
                'idProveedor' => $row['id_proveedor'],
                'proveedor' => strtoupper($row['proveedor']),
                'fecha' => $row['fecha'],
                'tipo' => $row['tipo'],
                'tarifa0' => $row['tarifa0'],
                'tarifa12' => $row['tarifa12'],
                'importe' => $row['importe'],
                'estatus' => $row['estatus'],
                'iva' => $row['iva'],
                'nFactura' => $row['n_factura']
            );
        }

        return $datos;
    }

    public function verFacturaProveedorPorReservaJSON($idReserva) {
        $result = $this->classproveedor->verFacturaProveedorPorReserva($idReserva);
        $datos = array();
        foreach ($result as $row) {
            $datos[] = array(
                'id' => $row['id'],
                'idReserva' => $row['id_reserva'],
                'idProveedor' => $row['id_proveedor'],
                'proveedor' => strtoupper($row['proveedor']),
                'fecha' => $row['fecha'],
                'tipo' => $row['tipo'],
                'tarifa0' => $row['tarifa0'],
                'tarifa12' => $row['tarifa12'],
                'importe' => $row['importe'],
                'estatus' => $row['estatus'],
                'iva' => $row['iva'],
                'nFactura' => $row['n_factura']
            );
        }
        echo json_encode($datos);
    }

    public function verObservacionProveedorJSON() {
        $result = $this->classproveedor->verObservacionProveedor($_POST['idPro']);
        $datos = array();
        foreach ($result as $row) {
            $datos[] = array(
                'id' => $row['id_observacion'],
                'observacion' => ($row['observacion']),
                'proveedor' => $row['nombre'],
                'concepto' => strip_tags($row['concepto'])
            );
        }


        //var_dump($datos);

        echo json_encode($datos);
    }

    public function verObservacionProveedorJSON1() {
        $result = $this->classproveedor->verObservacionProveedor($_GET['idPro']);
        $datos = array();
        foreach ($result as $row) {
            $datos[] = array(
                'id' => $row['id_observacion'],
                'observacion' => utf8_decode($row['observacion']),
                'proveedor' => $row['nombre'],
                'concepto' => strip_tags($row['concepto'])
            );
        }

        //var_dump($datos);

        echo json_encode($datos);
    }

    private function verEstatus() {
        $this->load->model('classestatusservicio');
        $datos = array();
        $result = $this->classestatusservicio->verTodos();
        foreach ($result as $row) {
            $datos[] = array(
                'id' => $row['id'],
                'estatus' => $row['estatus'],
                'codigo' => $row['codigo']
            );
        }

        return $datos;
    }

}

?>
