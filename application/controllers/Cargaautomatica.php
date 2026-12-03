<?php

/*

 * To change this license header, choose License Headers in Project Properties.

 * To change this template file, choose Tools | Templates

 * and open the template in the editor.

 */

class Cargaautomatica extends CI_Controller
{

	//put your code here



	public function __construct()
	{

		parent::__construct();

		$this->load->model('classreserva');

		$this->load->model('classlineareserva');

		$this->load->model('integraciones');

		if (!$this->session->userdata('id')) {

			redirect('login');
		}
	}

	public function index()
	{

		$datos['reserva'] = $this->verReserva($_GET['idReserva']);

		$programas = [];

		$url = $this->config->item('pathCms') . '/programs?record=1';
		$curl = curl_init();
		curl_setopt_array($curl, [
			CURLOPT_URL => $url,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_SSL_VERIFYPEER => false,
			CURLOPT_SSL_VERIFYHOST => false,
			CURLOPT_HTTPHEADER => [
				'Content-Type: application/json',
				'Authorization: Bearer ' . $this->config->item('tokenCms')
			],
		]);

		$result = curl_exec($curl);

		curl_close($curl);

		$result = json_decode($result, true);

		if ($result && $result["success"] && count($result["data"]) > 0) {
			$programas = $result["data"];
		}

		$datos['programas'] = $programas;

		$controller['controller'] = "cargaAutomatica";

		$this->load->view('header', $controller);

		$this->load->view('cargaAutomatica/vista', $datos);

		$this->load->view('footer');
	}

	public function ingresar()
	{
		$codProducto = $_POST['codProducto'];
		$servicio = $_POST['servicio'];

		$fechaIn = $_POST['fechaIn'];

		$dbl = $_POST['dbl'];

		$tpl = $_POST['tpl'];

		$sgl = $_POST['sgl'];

		$chd = $_POST['chd'];

		$cuad = $_POST['cuad'];

		$junior = $_POST['junior'];

		$terceraEdad = $_POST['terceraEdad'];

		$datos = array();

		$url = $this->config->item('pathCms') . '/programs/commissionable';
		for ($i = 0; $i < count($servicio); $i++) {


			$data = [
				"serviceId" => $servicio[$i],
				"dbl" => $dbl,
				"tpl" => $tpl,
				"sgl" => $sgl,
				"chd" => $chd,
				"quad" => $cuad,
				"junior" => $junior,
				"thirdAge" => $terceraEdad,
			];

			$curl = curl_init();

			curl_setopt_array($curl, [
				CURLOPT_URL => $url,
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_SSL_VERIFYPEER => false,
				CURLOPT_SSL_VERIFYHOST => false,
				CURLOPT_CUSTOMREQUEST => 'POST',
				CURLOPT_POSTFIELDS => json_encode($data),
				CURLOPT_HTTPHEADER => [
					'Content-Type: application/json',
					'Authorization: Bearer ' . $this->config->item('tokenCms')
				],
			]);

			$result = curl_exec($curl);

			curl_close($curl);

			$result = json_decode($result, true);

			if (!$result || !$result["success"] || count($result["data"]) == 0) {
				continue;
			}

			$datos[] = $result["data"];
		}

		for ($i = 0; $i < count($datos); $i++) {

			foreach ($datos[$i] as $dat) {



				$netoDbl = 0;

				$netoTpl = 0;

				$netoSgl = 0;

				$netoCuad = 0;

				$netoChd = 0;

				$netoTercera = 0;

				$netoJunior = 0;

				if ($dbl > 0) {

					$netoDbl = $dat['dbl'];
				}

				if ($tpl > 0) {

					$netoTpl = $dat['tpl'];
				}

				if ($sgl > 0) {

					$netoSgl = $dat['sgl'];
				}

				if ($cuad > 0) {

					$netoCuad = $dat['cuad'];
				}

				if ($chd > 0) {

					$netoChd = $dat['chd'];
				}

				if ($terceraEdad > 0) {

					$netoTercera = $dat['terceraEdad'];
				}

				if ($junior > 0) {

					$netoJunior = $dat['junior'];
				}

				$this->classlineareserva->setServicio($dat['servicio']);

				$this->classlineareserva->setCiudadIn($dat['ciudadIn']);

				$this->classlineareserva->setCiudadOut($dat['ciudadOut']);

				$this->classlineareserva->setFechaIn($dat['fechaIn']);

				$this->classlineareserva->setFechaOut($dat['fechaOut']);

				$this->classlineareserva->setTwn(0);

				$this->classlineareserva->setNumeroTwn(0);

				$this->classlineareserva->setNumeroDbl($dbl);

				$this->classlineareserva->setNetoDbl($netoDbl);

				$this->classlineareserva->setSgl($netoSgl);

				$this->classlineareserva->setNumeroSgl($sgl);

				$this->classlineareserva->setTpl($netoTpl);

				$this->classlineareserva->setNumeroTpl($tpl);

				$this->classlineareserva->setCuad($netoCuad);

				$this->classlineareserva->setNumeroCuad($cuad);

				$this->classlineareserva->setChd($netoChd);

				$this->classlineareserva->setNumeroChd($chd);

				$this->classlineareserva->setJr($netoJunior);

				$this->classlineareserva->setNumeroJr($junior);

				$this->classlineareserva->setEdad3($netoTercera);

				$this->classlineareserva->setNumeroEdad3($terceraEdad);

				$this->classlineareserva->setValorProveedor($dat['totalProveedor']);

				$this->classlineareserva->setValorISD($dat['isd']);

				$this->classlineareserva->setValorMargen($dat['margen']);

				$this->classlineareserva->setValorIva($dat['iva']);

				$this->classlineareserva->setValorNoComisionable($dat['noComisionables']);

				$this->classlineareserva->setValorComisionable($dat['comisionables']);

				$this->classlineareserva->setPrecioEFCH($dat['efectivo']);

				$this->classlineareserva->setValorCt($dat['ct']);

				$this->classlineareserva->setIvaTotal($dat['ivaTotal']);

				$this->classlineareserva->setPrecioTotal($dat['precioTotal']);

				$this->classlineareserva->setComisionAgencia($dat['porcentajeComisionAgencia']);

				$this->classlineareserva->setIvaAgencia($dat['ivaAgencia']);

				$this->classlineareserva->setNetoAgencia($dat['netoAgencia']);

				$this->classlineareserva->setGifCard($dat['giftcard']);

				$this->classlineareserva->setPorcentaje($dat['porcentajeGiftCard']);

				$this->classlineareserva->setVisible('SI');

				$this->classlineareserva->setTotalComisionAgencia($dat['comisionAgencia']);

				$sql = "select * from proveedor where nombre_proveedor='" . $dat['prestatario'] . "'";

				$result = $this->classdb->select($sql);

				$idPrestatario = 0;

				foreach ($result as $row) {

					$idPrestatario = $row['id_proveedor'];
				}

				$fechaIn = $dat['fechaIn'];
				$this->classlineareserva->ingresar($_POST['idReserva'], 3, $dat['tipoServicio'], $dat['proveedor'], $dat['idem_proveedor'], $idPrestatario);
				//$this->classlineareserva->ingresar($_POST['idReserva'], 3, $dat['tipoServicio'], $dat['proveedor'], '', $idPrestatario);
			}
		}


		$this->ingresarTotalesReserva($_POST['idReserva'], 0);

		$this->actualizarTotalesProveedor($_POST['idReserva']);

		$this->classreserva->cambiarFechaInicio($_POST['idReserva'], $fechaIn);

		$url = $this->config->item('pathCms') . '/programs/' . $codProducto;
		$curl = curl_init();
		curl_setopt_array($curl, [
			CURLOPT_URL => $url,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_SSL_VERIFYPEER => false,
			CURLOPT_SSL_VERIFYHOST => false,
			CURLOPT_HTTPHEADER => [
				'Content-Type: application/json',
				'Authorization: Bearer ' . $this->config->item('tokenCms')
			],
		]);

		$result = curl_exec($curl);

		curl_close($curl);

		$result = json_decode($result, true);

		if ($result && $result["success"] && count($result["data"]) > 0) {
			$dia = '';

			$datos = $result["data"]["itinerary"];
			$fechIn = strtotime($_POST['fechaIn']);

			for ($i = 0; $i < count($datos); $i++) {

				$dia .= 'Día ' . $datos[$i]['dia'] . '(' . date("Y-m-d", $fechIn) . ')<br/>';

				$dia .= '<strong>' . $datos[$i]['titulo'] . '</strong><br/>';

				$dia .= $datos[$i]['descripcion'] . '<br/><br/>';

				$fechIn = $fechIn + 86400;
			}

			$dia .= $result["data"]["note"]["descripcion"];

			$this->classreserva->ingresarDetalle($_POST['idReserva'], $dia);
		}

		$this->classreserva->updatePrograma($_POST['idReserva'], $codProducto);
		$this->integraciones->createUpdateFile($_POST['idReserva']);
		header('location:../lineareserva?idReserva=' . $_POST['idReserva']);
	}

	private function verReserva($id)
	{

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
				'primera_carga' => $row['primera_carga']
			);
		}

		return $datos;
	}

	public function verificarVigenciaAjax()
	{
		try {
			$codigo = $_POST['codigo'];

			$fechaIn = $_POST['fechaIn'];

			$dbl = $_POST['dbl'];

			$tpl = $_POST['tpl'];

			$sgl = $_POST['sgl'];

			$chd = $_POST['chd'];

			$cuad = $_POST['cuad'];

			$junior = $_POST['junior'];

			$terceraEdad = $_POST['terceraEdad'];

			$url = $this->config->item('pathCms') . '/programs/validity';

			$data = [
				"code" => $codigo,
				"date" => $fechaIn,
				"serviceId" => 0,
				"dbl" => $dbl,
				"tpl" => $tpl,
				"sgl" => $sgl,
				"chd" => $chd,
				"quad" => $cuad,
				"junior" => $junior,
				"thirdAge" => $terceraEdad,
			];

			$curl = curl_init();

			curl_setopt_array($curl, [
				CURLOPT_URL => $url,
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_SSL_VERIFYPEER => false,
				CURLOPT_SSL_VERIFYHOST => false,
				CURLOPT_CUSTOMREQUEST => 'POST',
				CURLOPT_POSTFIELDS => json_encode($data),
				CURLOPT_HTTPHEADER => [
					'Content-Type: application/json',
					'Authorization: Bearer ' . $this->config->item('tokenCms')
				],
			]);

			$result = curl_exec($curl);

			curl_close($curl);

			$result = json_decode($result);

			if (!$result || !$result->success || count($result->data) == 0) {
				return null;
			}

			$datos['vigencias'] = $result->data;

			$datos['fechaIn'] = $fechaIn;

			$datos['codigo'] = $_POST['codigo'];

			$this->load->view('cargaAutomatica/hoteleria', $datos);
		} catch (Exception $e) {
			var_dump($e->getMessage());
			return null;
		}
	}

	private function ingresarTotalesReserva($idReserva, $numeroCotizacion)
	{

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

					$precioPersona += $lin[$keys[$i]];
				}





				if ($lin['isd'] > 0) {

					if ($lin[$keys[$i]] * $lin['numero' . $keys[$i]] > 0) {

						$isd = $lin['isd'] / ($lin['totalProveedor']);
					}
				}



				$vIsd = $lin[$keys[$i]] * $isd;

				$valorIsd += $vIsd;

				if ($lin['margen'] > 0) {

					$margen = ($lin['totalProveedor']) / ($lin['margen'] + ($lin['totalProveedor']));
				}







				if ($margen > 0 && $lin['numero' . $keys[$i]] > 0) {

					$vMargen = ((($lin[$keys[$i]] * $lin['numero' . $keys[$i]]) / $margen) - ($lin[$keys[$i]] * $lin['numero' . $keys[$i]])) / $lin['numero' . $keys[$i]];

					$valorMargen += $vMargen;
				}





				if ($lin['iva'] > 0) {

					if ($lin['margen'] > 0) {

						$iva = $lin['iva'] / $lin['margen'];
					}
				}

				$vIva = $vMargen * $iva;

				$valorIva += $vIva;

				$vEfectivo = $lin[$keys[$i]] + $vIsd + $vMargen + $vIva;

				$efectivo += $vEfectivo;

				if ($lin['ct'] > 0) {

					if ($efectivo > 0) {

						$ct = $lin['ct'] / $lin['precioEFCH'];
					}
				}



				$vCT = $vEfectivo * $ct;

				$valorCT += $vCT;

				if ($lin['ivaTotal'] > 0) {

					if ($lin['margen'] + $lin['ct'] > 0) {

						$iva = $lin['ivaTotal'] / ($lin['margen'] + $lin['ct']);
					}
				}



				$vIvaTotal = ($vMargen + $vCT) * $iva;

				$valorIvaTotal += $vIvaTotal;

				$totalPax += $lin[$keys[$i]] + $vIsd + $vMargen + $vCT + $vIvaTotal;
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

	private function actualizarTotalesProveedor($idReserva)
	{

		$this->load->model('classreserva');

		$result = $this->classlineareserva->verTotalesProveedor($idReserva);

		foreach ($result as $row) {

			$proveedor = $row['total_proveedor'];

			$isd = $row['isd'];

			$margen = $row['margen'];

			$iva = $row['iva'];

			$ct = $row['ct'];

			$valoresComisionables = $row['valores_comisionables'];

			$valoresNoComisionables = $row['valores_no_comisionables'];

			$netoAgencia = $row['agencia'];
		}

		$this->classreserva->actualizarTotalesProveedor($idReserva, 0, 0, $margen, $iva, $ct, $valoresComisionables, $valoresNoComisionables, $netoAgencia, $proveedor, $isd);
	}

	private function eliminarTotalesReserva($idReserva)
	{

		$this->load->model('classreserva');

		$this->classreserva->eliminarTotalesReserva($idReserva);
	}
}
