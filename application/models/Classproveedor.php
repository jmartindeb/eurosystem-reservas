<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of classproveedor
 *
 * @author sebastiantroya
 */
class Classproveedor extends CI_Model
{

	//put your code here
	private $nombre;

	function __construct()
	{
		$this->nombre = "";
		parent::__construct();
		$this->load->model('classdb');
	}

	public function verTodos()
	{
		$sql = "select id_proveedor, nombre_proveedor from proveedor where estado = 1 order by nombre_proveedor";
		$result = $this->classdb->select($sql);
		return $result;
	}

	public function verTodosPagosPorReserva($idReserva)
	{
		$sql = "SELECT P.id,
P.id_reserva,
P.id_proveedor,
P.fecha_pago,
P.monto,
estatus,
(SELECT nombre_proveedor FROM proveedor WHERE id_proveedor=P.id_proveedor)AS 'proveedor',
tipo_cambio,
moneda,
forma_pago,
observacion,
iden_proveedor  
            from pago_proveedor P where P.id_reserva=" . $idReserva;

		$result = $this->classdb->select($sql);
		return $result;
	}

	public function ingresarPagoProveedor($idReserva, $idProveedor, $fecha, $monto, $estatus, $tipoCambio, $moneda, $observacion, $formaPago, $idenProveedor)
	{
		$datos = array(
			'id_reserva' => $idReserva,
			'id_proveedor' => $idProveedor,
			'fecha_pago' => $fecha,
			'monto' => $monto,
			'estatus' => $estatus,
			'tipo_cambio' => $tipoCambio,
			'moneda' => $moneda,
			'observacion' => $observacion,
			'forma_pago' => $formaPago,
			'iden_proveedor' => $idenProveedor
		);
		$this->classdb->insert('pago_proveedor', $datos);
	}

	public function verTLProveedor($idReserva)
	{
		$sql = "select min(fecha_pago) as 'fecha' from pago_proveedor where id_reserva=" . $idReserva . " and  estatus='PTE'";
		$result = $this->classdb->select($sql);
		return $result;
	}

	public function verUnicoPago($id)
	{
		$sql = "SELECT P.id,
P.id_reserva,
P.id_proveedor,
P.fecha_pago,
P.monto,
estatus,
(SELECT nombre_proveedor FROM proveedor WHERE id_proveedor=P.id_proveedor) AS 'proveedor',
tipo_cambio,
moneda,
observacion,
forma_pago,
iden_proveedor 
            from pago_proveedor P where P.id=" . $id;

		$result = $this->classdb->select($sql);
		return $result;
	}

	public function actualizarPagoProveedor($id, $idReserva, $idProveedor, $fecha, $monto, $estatus, $tipoCambio, $moneda, $observacion, $formaPago, $idenProveedor)
	{
		$datos = array(
			'id_reserva' => $idReserva,
			'id_proveedor' => $idProveedor,
			'fecha_pago' => $fecha,
			'monto' => $monto,
			'estatus' => $estatus,
			'tipo_cambio' => $tipoCambio,
			'moneda' => $moneda,
			'observacion' => $observacion,
			'forma_pago' => $formaPago,
			'iden_proveedor' => $idenProveedor
		);
		$where = array(
			'id' => $id
		);
		$this->classdb->update('pago_proveedor', $datos, $where);
	}

	public function eliminarPagoProveedor($id)
	{
		$where = array(
			'id' => $id
		);
		$this->classdb->delete('pago_proveedor', $where);
	}

	public function ingresarFactura($idReserva, $idProveedor, $fecha, $tipo, $numero, $tarifa0, $tarifa12, $importe, $estatus, $iva, $proveedor)
	{

		$datos = array(
			'id_reserva' => $idReserva,
			'id_proveedor' => $idProveedor,
			'fecha' => $fecha,
			'tipo' => $tipo,
			'tarifa_0' => $tarifa0,
			'tarifa_12' => $tarifa12,
			'importe' => $importe,
			'estatus' => $estatus,
			'iva' => $iva,
			'n_factura' => $numero,
			'proveedor' => $proveedor
		);
		$result = $this->classdb->insert('factura_proveedor', $datos);
	}

	public function verFacturaProveedorPorReserva($idReserva)
	{
		$sql = "SELECT id,
            id_reserva,
            id_proveedor,
            proveedor,
            fecha,
            tipo,
            tarifa_0,
            tarifa_12,
            importe,
            estatus,
            iva,
            n_factura
from factura_proveedor  where id_reserva=" . $idReserva;
		$result = $this->classdb->select($sql);
		return $result;
	}

	public function actualizarFactura($id, $idReserva, $idProveedor, $fecha, $tipo, $numero, $tarifa0, $tarifa12, $importe, $estatus, $iva, $proveedor)
	{
		$datos = array(
			'id_reserva' => $idReserva,
			'id_proveedor' => $idProveedor,
			'fecha' => $fecha,
			'tipo' => $tipo,
			'tarifa_0' => $tarifa0,
			'tarifa_12' => $tarifa12,
			'importe' => $importe,
			'estatus' => $estatus,
			'iva' => $iva,
			'n_factura' => $numero,
			'proveedor' => $proveedor
		);
		$where = array(
			'id' => $id
		);
		$result = $this->classdb->update('factura_proveedor', $datos, $where);
	}

	public function verObservacionProveedor($id = '0')
	{
		$sql = "select O.id_observacion,O.observacion,O.id_proveedor,(select nombre_proveedor from proveedor where id_proveedor=O.id_proveedor) as 'nombre', concepto from observacion_proveedor O where O.id_proveedor=" . $id;
		$result = $this->classdb->select($sql);
		return $result;
	}

	public function paymentProviderFromAccountant($datos)
	{
		if ($datos['id_proveedor'] == 1019) {
			$sql = "SELECT id_proveedor FROM linea_reserva 
			WHERE id_reserva=" . $datos['id_reserva'] . " AND id_proveedor IN (1019, 975) LIMIT 1";
			$result = $this->classdb->select($sql);
			if ($result) {
				$datos['id_proveedor'] = $result[0]['id_proveedor'];
			}
		}
		$this->classdb->insert('pago_proveedor', $datos);
	}

	public function deletePaymentFromAccountant($id)
	{
		if (!$id) {
			return;
		}

		$where = array(
			'pago_id' => $id
		);
		$this->classdb->delete('pago_proveedor', $where);
	}

	public function verObservacionPorId($id)
	{
		$sql = "select observacion from observacion_proveedor where id_observacion=" . $id;
		$result = $this->classdb->select($sql);
		return $result;
	}
}
