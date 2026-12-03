<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of classfactura
 *
 * @author sebastiantroya
 */
class Classfactura extends CI_Model
{

	//put your code here
	private $fecha;
	private $monto;
	private $formaPago;
	private $estatus;
	private $tkt;

	function __construct()
	{
		$this->fecha = "";
		$this->monto = "";
		$this->formaPago = "";
		$this->estatus = "";
		$this->tkt = 0;
		parent::__construct();
		$this->load->model('classdb');
	}

	public function getFecha()
	{
		return $this->fecha;
	}

	public function setFecha($fecha)
	{
		$this->fecha = $fecha;
	}

	public function getMonto()
	{
		return $this->monto;
	}

	public function setMonto($monto)
	{
		$this->monto = $monto;
	}

	public function getFormaPago()
	{
		return $this->formaPago;
	}

	public function setFormaPago($formaPago)
	{
		$this->formaPago = $formaPago;
	}

	public function getEstatus()
	{
		return $this->estatus;
	}

	public function setEstatus($estatus)
	{
		$this->estatus = $estatus;
	}

	public function getTkt()
	{
		return $this->tkt;
	}

	public function setTkt($tkt)
	{
		$this->tkt = $tkt;
	}

	public function ingresar($idReserva)
	{
		$datos = array(
			'id_reserva' => $idReserva,
			'fecha' => $this->fecha,
			'monto' => $this->monto,
			'forma_pago' => $this->formaPago,
			'estatus' => $this->estatus,
			'tkt' => $this->tkt
		);
		$this->classdb->insert('pagos_reserva', $datos);
	}

	public function actualizar($id)
	{
		$datos = array(
			'fecha' => $this->fecha,
			'monto' => $this->monto,
			'forma_pago' => $this->formaPago,
			'estatus' => $this->estatus,
			'tkt' => $this->tkt
		);
		$where = array('id' => $id);
		$this->classdb->update('pagos_reserva', $datos, $where);
	}

	public function eliminar($id)
	{
		$where = array('id' => $id);
		$this->classdb->delete('pagos_reserva', $where);
	}

	public function verPorReserva($idReserva)
	{
		$sql = "select id, id_reserva,fecha,monto,forma_pago,estatus,tkt from pagos_reserva where id_reserva=" . $idReserva . " order by fecha";
		$result = $this->classdb->select($sql);
		return $result;
	}

	public function verUnico($id)
	{
		$sql = "select id, id_reserva,fecha,monto,forma_pago,estatus,tkt from pagos_reserva where id=" . $id;
		$result = $this->classdb->select($sql);
		return $result;
	}

	public function addCollection($datos)
	{
		$this->classdb->insert('pagos_reserva', $datos);
	}

	public function deleteCollection($id)
	{
		if (!$id) {
			return;
		}

		$where = array(
			'cobro_id' => $id
		);
		$this->classdb->delete('pagos_reserva', $where);
	}

	public function updateCollectionPTEOld($idReserva)
	{
		$sql = "select sum(monto) as 'total' from pagos_reserva where id_reserva=" . $idReserva . " and estatus='RCB'";
		$result = $this->classdb->select($sql);
		$totalRcb = 10;
		foreach ($result as $row) {
			$totalRcb = $row['total'];
		}
		/*
          while ($row = mysqli_fetch_array($result)) {

          $totalRcb = $row['total'];
          } */

		$sql = "select sum(importe)as 'total' from factura_reserva where id_reserva=" . $idReserva . " and estatus in('Abierta','Cerrada')";
		$resultFactura = $this->classdb->select($sql);
		$totalFactura = 20;

		foreach ($resultFactura as $rowF) {
			$totalFactura = $rowF['total'];
		}

		/* while ($rowF = mysqli_fetch_array($resultFactura)) {
          $totalFactura = $rowF['total'];
          } */

		$sql = "select * from pagos_reserva where id_reserva=" . $idReserva . " and estatus='PTE' and tkt=0";
		//$result = $this->classdb->query($sql)->result();
		$resultPte = $this->classdb->select($sql);
		$totalPte = 0;
		foreach ($resultPte as $rowPte) {
			$totalPte = ($totalFactura * 1) - ($totalRcb * 1);
			$datos = array(
				'monto' => $totalPte
			);
			$where = array('id' => $rowPte['id']);

			$this->classdb->update('pagos_reserva', $datos, $where);

			if ($totalPte < 1) {
				$sql = "update factura_reserva set estatus='Cerrada' where id_reserva=" . $idReserva . " and estatus not in('Anulada')";
				$this->classdb->select($sql);
			}
		}

		/* while ($rowPte = mysqli_fetch_array($resultPte)) {
          $totalPte = ($totalFactura * 1) - ($totalRcb * 1);
          $datos = array(
          'monto' => $totalPte
          );
          $where = array('id' => $rowPte['id']);

          $this->classdb->update('pagos_reserva', $datos, $where);

          if ($totalPte < 1) {
          $sql = "update factura_reserva set estatus='Cerrada' where id_reserva=" . $idReserva . " and estatus not in('Anulada')";
          $this->classdb->select($sql);
          }
          } */
	}
	public function updateCollectionPTE($idReserva)
	{
		$sql = "select sum(monto) as 'total' from pagos_reserva where id_reserva=" . $idReserva . " and estatus='RCB'";
		$result = $this->classdb->select($sql);
		$totalRcb = 0;
		foreach ($result as $row) {
			$totalRcb += (float)$row['total'];
		}

		$sql = "select sum(importe)as 'total' from factura_reserva where id_reserva=" . $idReserva . " and estatus in('Abierta','Cerrada')";
		$resultFactura = $this->classdb->select($sql);
		$totalFactura = 0;

		foreach ($resultFactura as $rowF) {
			$totalFactura += (float)$rowF['total'];
		}

		$saldo = $totalFactura - $totalRcb;
		$saldo = round($saldo);

		if ($saldo <= 0) {
			$sql = "update factura_reserva set estatus='Cerrada' where id_reserva=" . $idReserva . " and estatus not in('Anulada')";
			$this->classdb->select($sql);
		}
	}

	public function addCollectionByRetention($datos, $retencion_id)
	{
		$sql = "select id from pagos_reserva where retencion_id=" . $retencion_id;
		$result = $this->classdb->select($sql);
		//$result = mysqli_fetch_array($this->classdb->select($sql));

		if (count($result) > 0) {
			$where = array('retencion_id' => $retencion_id);
			$this->classdb->update('pagos_reserva', $datos, $where);
		} else {
			$this->classdb->insert('pagos_reserva', $datos);
		}
	}

	public function addCollectionByComission($datos, $comision_id)
	{
		$sql = "select id from pagos_reserva where comision_id=" . $comision_id;
		//$result = mysqli_fetch_array($this->classdb->select($sql));

		$result = $this->classdb->select($sql);

		if (count($result) > 0) {
			$where = array('comision_id' => $comision_id);
			$this->classdb->update('pagos_reserva', $datos, $where);
		} else {
			$this->classdb->insert('pagos_reserva', $datos);
		}
	}

	//Servicio para queja
	public function addComplaint($data)
	{
		$this->classdb->insert('queja_sugerencias', $data);
	}
}
