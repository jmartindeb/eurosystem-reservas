<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of lineareserva
 *
 * @author sebastiantroya
 */
class Lineareserva extends CI_Controller
{

	//put your code here
	function __construct()
	{
		parent::__construct();
		$this->load->model('classlineareserva');
		$this->load->model('classreserva');
		$this->load->model('classproveedor');
		$this->load->model('classfactura');
		$this->load->model('integraciones');
		if (!$this->session->userdata('id')) {
			redirect('login');
		}
	}

	public function index()
	{
		$idLinea = 0;
		if (isset($_GET['idLinea'])) {
			$idLinea = $_GET['idLinea'];
		}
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
		$datos['idLinea'] = $idLinea;
		$datos['reserva'] = $this->verReserva($_GET['idReserva']);
		$datos['ciudad'] = $this->verCiudad();
		$datos['tipoServicio'] = $this->verTipoServicio();
		$datos['proveedor'] = $this->verProveedor();
		$datos['linea'] = $this->verTodoPorReserva($_GET['idReserva'], 0);
		$datos['unico'] = $this->verUnico($idLinea);
		$datos['total'] = $this->verTotalesReserva($_GET['idReserva']);
		$datos['estatus'] = $this->verEstatus();
		$datos['transfer'] = $this->verTransfer();
		$datos['totalHabitacion'] = $this->totalesPorHabitacionPorReserva($_GET['idReserva'], 0);
		$datos['totalLinea'] = $this->verTotalesLinea($_GET['idReserva']);
		$datos['beneficio'] = $this->beneficioReserva($_GET['idReserva'], 0);
		$controller['controller'] = "lineaReserva";
		$this->load->view('header', $controller);
		$this->load->view('lineaReserva/vista', $datos);
		$this->load->view('footer');
	}

	public function cotizacion()
	{
		$idLinea = 0;
		$numeroCotizacion = -1;
		if (isset($_GET['idLinea'])) {
			$idLinea = $_GET['idLinea'];
		}
		if (!isset($_GET['numeroCotizacion']) || (int) ($_GET['numeroCotizacion']) > 0) {
			$numeroCotizacion = $_GET['numeroCotizacion'];
		}
		$datos['reserva'] = $this->verReserva($_GET['idReserva']);
		$datos['ciudad'] = $this->verCiudad();
		$datos['tipoServicio'] = $this->verTipoServicio();
		$datos['proveedor'] = $this->verProveedor();
		$datos['linea'] = $this->verTodoPorReserva($_GET['idReserva'], $numeroCotizacion);
		$datos['unico'] = $this->verUnico($idLinea);
		$datos['total'] = $this->verTotalesCotizacion($_GET['idReserva'], $numeroCotizacion);
		$datos['estatus'] = $this->verEstatus();
		$datos['transfer'] = $this->verTransfer();
		$datos['totalHabitacion'] = $this->totalesPorHabitacionPorReserva($_GET['idReserva'], $numeroCotizacion);
		$datos['totalLinea'] = $this->verTotalesLinea($_GET['idReserva'], $numeroCotizacion);
		$datos['beneficio'] = $this->beneficioReserva($_GET['idReserva'], $numeroCotizacion);
		$datos['cotizacion'] = $this->verCotizacionesPorReserva($_GET['idReserva']);
		$controller['controller'] = "lineaReserva";
		$this->load->view('header', $controller);
		$this->load->view('lineaReserva/vistaCotizacion', $datos);
		$this->load->view('footer');
	}

	public function estatus()
	{
		$datos['linea'] = $this->verTodoPorReserva($_GET['idReserva']);
		$datos['estatus'] = $this->verEstatus();
		$controller['controller'] = "lineaReserva";
		$this->load->view('header', $controller);
		$this->load->view('lineaReserva/estatus', $datos);
		$this->load->view('footer');
	}

	private function verEstatus()
	{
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
				'primera_carga' => $row['primera_carga'],
				'numeroReservaOnline' => $row['numeroReservaOnline'],
				'idEstatus' => $row['id_estatus'],
				'formatoReserva' => $row['formato_reserva'],
				'nombre_estatus' => $row['nombre_estatus'],
				'tipo_calculo' => $row['tipo_calculo'],
				'programa_id' => $row['programa_id'],
			);
		}


		/* while ($row = mysqli_fetch_array($result)) {
          $tl = $row[15];
          $datos = array(
          'id' => $row[0],
          'numeroReserva' => $row[1],
          'idAgencia' => $row[2],
          'agencia' => $row[3],
          'idContactoAgencia' => $row[4],
          'contactoAgencia' => $row[5] . " " . $row[16],
          'emailContacto' => $row[6],
          'idCodigo' => $row[7],
          'codigo' => $row[8],
          'idProducto' => $row[9],
          'producto' => $row[10],
          'fechaReserva' => $row[11],
          'idOperador' => $row[12],
          'operador' => $row[13],
          'fechaConfirmacion' => $row[14],
          'timeLimit' => $tl,
          'pax' => $row[22],
          'expediente' => $row['expediente'],
          'fecha_inicio' => $row['fecha_inicio'],
          'primera_carga' => $row['primera_carga'],
          'numeroReservaOnline' => $row['numeroReservaOnline'],
          'idEstatus' => $row['id_estatus'],
          'formatoReserva' => $row['formato_reserva'],
          'nombre_estatus' => $row['nombre_estatus'],
          'tipo_calculo' => $row['tipo_calculo']
          );
          } */
		return $datos;
	}

	private function verCiudad()
	{
		$this->load->model('classciudad');
		$result = $this->classciudad->verTodos();
		$datos = array();
		foreach ($result as $row) {
			$datos[] = array(
				'id' => $row['id_ciudad'],
				'ciudad' => strtoupper($row['nombre_ciudad'])
			);
		}
		return $datos;
	}

	private function verTipoServicio()
	{
		$this->load->model('classtiposervicio');
		$result = $this->classtiposervicio->verTodos();
		$datos = array();
		foreach ($result as $row) {
			$datos[] = array(
				'id' => $row['id'],
				'tipoServicio' => strtoupper($row['tipo_servicio'])
			);
		}

		return $datos;
	}

	private function verProveedor()
	{
		$this->load->model('classproveedor');
		$result = $this->classproveedor->verTodos();
		$datos = array();
		foreach ($result as $row) {
			$datos[] = array(
				'id' => $row['id_proveedor'],
				'proveedor' => strtoupper($row['nombre_proveedor'])
			);
		}
		return $datos;
	}

	public function ingresar()
	{
		$this->classlineareserva->setServicio($_POST['servicio']);
		$this->classlineareserva->setCiudadIn($_POST['ciudadIn']);
		$this->classlineareserva->setCiudadOut($_POST['ciudadOut']);
		$this->classlineareserva->setFechaIn($_POST['fechaIn']);
		$this->classlineareserva->setFechaOut($_POST['fechaOut']);
		$this->classlineareserva->setTwn($_POST['netoTwn']);
		$this->classlineareserva->setNumeroTwn($_POST['numeroTwn']);
		$this->classlineareserva->setSgl($_POST['netoSgl']);
		$this->classlineareserva->setNumeroSgl($_POST['numeroSgl']);
		$this->classlineareserva->setTpl($_POST['netoTpl']);
		$this->classlineareserva->setNumeroTpl($_POST['numeroTpl']);
		$this->classlineareserva->setCuad($_POST['netoCuad']);
		$this->classlineareserva->setNumeroCuad($_POST['numeroCuad']);
		$this->classlineareserva->setQuin($_POST['netoQuin']);
		$this->classlineareserva->setNumeroQuin($_POST['numeroQuin']);
		$this->classlineareserva->setDis($_POST['netoDis']);
		$this->classlineareserva->setNumeroDis($_POST['numeroDis']);
		$this->classlineareserva->setAgen($_POST['netoAgen']);
		$this->classlineareserva->setNumeroAgen($_POST['numeroAgen']);
		$this->classlineareserva->setChd($_POST['netoChd']);
		$this->classlineareserva->setNumeroChd($_POST['numeroChd']);
		$this->classlineareserva->setEdad3($_POST['neto3edad']);
		$this->classlineareserva->setNumeroEdad3($_POST['numero3edad']);
		$this->classlineareserva->setValorProveedor($_POST['totalProveedor']);
		$this->classlineareserva->setValorISD($_POST['valorIsd']);
		$this->classlineareserva->setValorMargen($_POST['valorMargen']);
		$this->classlineareserva->setValorIva($_POST['valorIva']);
		$this->classlineareserva->setValorNoComisionable($_POST['valorNoComisionable']);
		$this->classlineareserva->setValorComisionable($_POST['valorComisionable']);
		$this->classlineareserva->setPrecioEFCH($_POST['precioEFCH']);
		$this->classlineareserva->setValorCt($_POST['valorCT']);
		$this->classlineareserva->setIvaTotal($_POST['ivaTotal']);
		$this->classlineareserva->setPrecioTotal($_POST['precioTotal']);
		$this->classlineareserva->setComisionAgencia($_POST['comisionAgencia']);
		$this->classlineareserva->setIvaAgencia($_POST['ivaAgencia']);
		$this->classlineareserva->setNetoAgencia($_POST['netoAgencia']);

		//$this->classlineareserva->setGifCard($_POST['giftcard']);
		//$this->classlineareserva->setPorcentaje($_POST['porcentaje']);
		$this->classlineareserva->setGifCard(0);
		$this->classlineareserva->setPorcentaje(0);

		$this->classlineareserva->setCompania($_POST['compania']);
		$this->classlineareserva->setHoraSalida($_POST['horaSalida']);
		$this->classlineareserva->setHoraLlegada($_POST['horaLlegada']);
		$this->classlineareserva->setVuelo($_POST['vuelo']);
		$this->classlineareserva->setVisible($_POST['visible']);
		$this->classlineareserva->setSVCExtra($_POST['svcExtra']);
		$this->classlineareserva->setNcr($_POST['ncPRV']);
		$this->classlineareserva->setNcag0($_POST['ncAG0']);
		$this->classlineareserva->setNcag12($_POST['ncAG12']);
		$this->classlineareserva->setFacturacion($_POST['facturacion']);
		$this->classlineareserva->setNumeroDbl($_POST['numeroDbl']);
		$this->classlineareserva->setNetoDbl($_POST['netoDbl']);
		$this->classlineareserva->setAjPrv($_POST['ajPRV']);
		$this->classlineareserva->setAjAg0($_POST['ajAG0']);
		$this->classlineareserva->setAjAg12($_POST['ajAG12']);
		$this->classlineareserva->setTotalComisionAgencia($_POST['totalComisionAgencia']);

		$this->classlineareserva->setJr($_POST['netoJr']);
		$this->classlineareserva->setNumeroJr($_POST['numeroJr']);
		$this->classlineareserva->setNumeroTkt($_POST['numeroTkt']);
		$this->classlineareserva->setFechaEmisionTkt($_POST['fechaEmisionTkt']);
		$this->classlineareserva->setOrigenTkt($_POST['origenTkt']);
		$this->classlineareserva->setTarifaNoObjetoIva($_POST['tarifaSinIva']);

		$prestatario = $_POST['prestatario'];
		if ($_POST['prestatario'] == 0) {
			$prestatario = $_POST['proveedor'];
		}


		$this->classlineareserva->ingresar($_POST['idReserva'], $_POST['estatusServicio'], $_POST['tipoServicio'], $_POST['proveedor'], $_POST['idemProveedor'], $prestatario);
		$this->ingresarTotalesReserva($_POST['idReserva'], 0);
		$this->actualizarTotalesProveedor($_POST['idReserva']);

		$this->classreserva->cambiarFechaInicio($_POST['idReserva'], $_POST['fechaIn']);
		$re = $this->classreserva->getPrimeraCarga($_POST['idReserva']);
		foreach ($re as $row) {
			$total = $row['total_proveedor'];
		}

		$this->cambioReserva($_POST['idReserva'], $total);

		//$this->ingresarTimeLimits($_POST['idReserva'], $_POST['proveedor'], $_POST['fechaIn']);

		header('location:../lineareserva?idReserva=' . $_POST['idReserva']);
	}

	public function actualizar()
	{

		$this->classlineareserva->setServicio($_POST['servicio']);
		$this->classlineareserva->setCiudadIn($_POST['ciudadIn']);
		$this->classlineareserva->setCiudadOut($_POST['ciudadOut']);
		$this->classlineareserva->setFechaIn($_POST['fechaIn']);
		$this->classlineareserva->setFechaOut($_POST['fechaOut']);
		$this->classlineareserva->setTwn($_POST['netoTwn']);
		$this->classlineareserva->setNumeroTwn($_POST['numeroTwn']);
		$this->classlineareserva->setSgl($_POST['netoSgl']);
		$this->classlineareserva->setNumeroSgl($_POST['numeroSgl']);
		$this->classlineareserva->setTpl($_POST['netoTpl']);
		$this->classlineareserva->setNumeroTpl($_POST['numeroTpl']);
		$this->classlineareserva->setCuad($_POST['netoCuad']);
		$this->classlineareserva->setNumeroCuad($_POST['numeroCuad']);
		$this->classlineareserva->setQuin($_POST['netoQuin']);
		$this->classlineareserva->setNumeroQuin($_POST['numeroQuin']);
		$this->classlineareserva->setDis($_POST['netoDis']);
		$this->classlineareserva->setNumeroDis($_POST['numeroDis']);
		$this->classlineareserva->setAgen($_POST['netoAgen']);
		$this->classlineareserva->setNumeroAgen($_POST['numeroAgen']);
		$this->classlineareserva->setChd($_POST['netoChd']);
		$this->classlineareserva->setNumeroChd($_POST['numeroChd']);
		$this->classlineareserva->setEdad3($_POST['neto3edad']);
		$this->classlineareserva->setNumeroEdad3($_POST['numero3edad']);
		$this->classlineareserva->setValorProveedor($_POST['totalProveedor']);
		$this->classlineareserva->setValorISD($_POST['valorIsd']);
		$this->classlineareserva->setValorMargen($_POST['valorMargen']);
		$this->classlineareserva->setValorIva($_POST['valorIva']);
		$this->classlineareserva->setValorNoComisionable($_POST['valorNoComisionable']);
		$this->classlineareserva->setValorComisionable($_POST['valorComisionable']);
		$this->classlineareserva->setPrecioEFCH($_POST['precioEFCH']);
		$this->classlineareserva->setValorCt($_POST['valorCT']);
		$this->classlineareserva->setIvaTotal($_POST['ivaTotal']);
		$this->classlineareserva->setPrecioTotal($_POST['precioTotal']);
		$this->classlineareserva->setComisionAgencia($_POST['comisionAgencia']);
		$this->classlineareserva->setIvaAgencia($_POST['ivaAgencia']);
		$this->classlineareserva->setNetoAgencia($_POST['netoAgencia']);

		//$this->classlineareserva->setGifCard($_POST['giftcard']);
		//$this->classlineareserva->setPorcentaje($_POST['porcentaje']);
		$this->classlineareserva->setGifCard(0);
		$this->classlineareserva->setPorcentaje(0);

		$this->classlineareserva->setCompania($_POST['compania']);
		$this->classlineareserva->setHoraSalida($_POST['horaSalida']);
		$this->classlineareserva->setHoraLlegada($_POST['horaLlegada']);
		$this->classlineareserva->setVuelo($_POST['vuelo']);
		$this->classlineareserva->setVisible($_POST['visible']);
		$this->classlineareserva->setSVCExtra($_POST['svcExtra']);
		$this->classlineareserva->setNcr($_POST['ncPRV']);
		$this->classlineareserva->setNcag0($_POST['ncAG0']);
		$this->classlineareserva->setNcag12($_POST['ncAG12']);
		$this->classlineareserva->setFacturacion($_POST['facturacion']);
		$this->classlineareserva->setNumeroDbl($_POST['numeroDbl']);
		$this->classlineareserva->setNetoDbl($_POST['netoDbl']);
		$this->classlineareserva->setAjPrv($_POST['ajPRV']);
		$this->classlineareserva->setAjAg0($_POST['ajAG0']);
		$this->classlineareserva->setAjAg12($_POST['ajAG12']);
		$this->classlineareserva->setTotalComisionAgencia($_POST['totalComisionAgencia']);
		$this->classlineareserva->setJr($_POST['netoJr']);
		$this->classlineareserva->setNumeroJr($_POST['numeroJr']);
		$this->classlineareserva->setNumeroTkt($_POST['numeroTkt']);
		$this->classlineareserva->setFechaEmisionTkt($_POST['fechaEmisionTkt']);
		$this->classlineareserva->setOrigenTkt($_POST['origenTkt']);
		$this->classlineareserva->setTarifaNoObjetoIva($_POST['tarifaSinIva']);

		$this->classlineareserva->actualizar($_POST['idLinea'], $_POST['idReserva'], $_POST['estatusServicio'], $_POST['tipoServicio'], $_POST['proveedor'], $_POST['idemProveedor'], $_POST['prestatario']);
		$this->ingresarTotalesReserva($_POST['idReserva'], 0);
		$this->actualizarTotalesProveedor($_POST['idReserva']);
		$this->classreserva->cambiarFechaInicio($_POST['idReserva'], $_POST['fechaIn']);
		$re = $this->classreserva->getPrimeraCarga($_POST['idReserva']);

		foreach ($re as $row) {
			$total = $row['total_proveedor'];
		}

		$this->cambioReserva($_POST['idReserva'], $total);
		$this->integraciones->createUpdateFile($_POST['idReserva']);
		header('location:../lineareserva?idReserva=' . $_POST['idReserva']);

		//$this->ingresarTotalesReservaNEW($_POST['idReserva'], 0);
	}

	private function verTodoPorReserva($idReserva, $cotizacion)
	{
		$result = $this->classlineareserva->verTodoPorReserva((int) ($idReserva), $cotizacion);
		$datos = array();

		foreach ($result as $row) {
			$datos[] = array(
				'id' => $row['id'],
				'tipoServicio' => $row['tipo_servicio'],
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
				'netoQuin' => $row['neto_quin'],
				'numeroQuin' => $row['numero_quin'],
				'totalQuin' => ($row['neto_quin'] * $row['numero_quin']),
				'netoDis' => $row['neto_dis'],
				'numeroDis' => $row['numero_dis'],
				'totalDis' => ($row['neto_dis'] * $row['numero_dis']),
				'netoAgen' => $row['neto_age'],
				'numeroAgen' => $row['numero_age'],
				'totalAgen' => ($row['neto_age'] * $row['numero_age']),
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
				'estatus' => $row['estatus'],
				'idEstatus' => $row['id_estatus_servicio'],
				'idTransfer' => $row['id_transfer'],
				'horaSalida' => $row['hora_salida'],
				'horaLlegada' => $row['hora_llegada'],
				'vuelo' => $row['vuelo'],
				'visible' => $row['visible'],
				'nombreTransfer' => $row['transfer'],
				'codigoTransfer' => $row['codigo_transfer'],
				'facturacion' => $row['facturacion'],
				'prestatario' => strtoupper($row['prestatario']),
				'netoDbl' => $row['neto_dbl'],
				'numeroDbl' => $row['numero_dbl'],
				'totalDbl' => $row['neto_dbl'] * $row['numero_dbl'],
				'ajprv' => $row['ajprv'],
				'ajag0' => $row['ajag0'],
				'ajag12' => $row['ajag12'],
				'totalComisionAgencia' => $row['total_comision_agencia'],
				'netoJr' => $row['neto_jr'],
				'numeroJr' => $row['numero_jr'],
				'totalJr' => $row['neto_jr'] * $row['numero_jr'],
				'idemProveedor' => $row['iden_proveedor'],
				'numeroTkt' => $row['numero_tkt'],
				'fechaEmisionTkt' => $row['fecha_emision_tkt'],
				'origenTkt' => $row['origen_tkt']
			);
		}

		/* while ($row = mysqli_fetch_array($result)) {
          $datos[] = array(
          'id' => $row[0],
          'tipoServicio' => $row[1],
          'servicio' => strtoupper($row[2]),
          'ciudadIn' => strtoupper($row[3]),
          'fechaIn' => $row[4],
          'ciudadOut' => strtoupper($row[5]),
          'fechaOut' => $row[6],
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
          'idemProveedor' => $row[55],
          'numeroTkt' => $row['numero_tkt'],
          'fechaEmisionTkt' => $row['fecha_emision_tkt'],
          'origenTkt' => $row['origen_tkt']
          );
          } */
		return $datos;
	}

	private function verUnico($id)
	{
		$result = $this->classlineareserva->verUnico((int) ($id));
		$datos = array();

		foreach ($result as $row) {
			if ($row['total_proveedor'] != 0) {
				$isd = ($row['valor_isd'] / $row['total_proveedor']);
			} else {
				$isd = 0;
			}
			if ($row['valor_margen'] + $row['total_proveedor'] != 0) {
				$margen = ($row['total_proveedor']) / ($row['valor_margen'] + $row['total_proveedor']);
			} else {
				$margen = 0;
			}
			if ($row['valor_margen'] != 0) {
				$iva = ($row['valor_iva'] / $row['valor_margen']);
			} else {
				$iva = 0;
			}
			if ($row['precio_ef_ch'] != 0) {
				$ct = ($row['valor_ct'] / $row['precio_ef_ch']);
			} else {
				$ct = 0;
			}
			if ($row['total_comision_agencia'] != 0 && $row['valores_comisionables'] != 0) {
				$comisionAgencia = $row['total_comision_agencia'] / $row['valores_comisionables'];
			} else {
				$comisionAgencia = 0;
			}

			$datos = array(
				'id' => $row['id'],
				'proveedor' => $row['id_proveedor'],
				'tipoServicio' => $row['id_tipo_servicio'],
				'servicio' => $row['servicio'],
				'ciudadIn' => $row['ciudad_in'],
				'fechaIn' => $row['fecha_in'],
				'ciudadOut' => $row['ciudad_out'],
				'fechaOut' => $row['fecha_out'],
				'netoTwn' => $row['neto_twn'],
				'numeroTwn' => $row['numero_twn'],
				'totalTwn' => $row['neto_twn'] * $row['numero_twn'],
				'netoSgl' => $row['neto_sgl'],
				'numeroSgl' => $row['numero_sgl'],
				'totalSgl' => $row['neto_sgl'] * $row['numero_sgl'],
				'netoTpl' => $row['neto_tpl'],
				'numeroTpl' => $row['numero_tpl'],
				'totalTpl' => $row['neto_tpl'] * $row['numero_tpl'],
				'netoCuad' => $row['neto_cuad'],
				'numeroCuad' => $row['numero_cuad'],
				'totalCuad' => $row['neto_cuad'] * $row['numero_cuad'],
				'netoQuin' => $row['neto_quin'],
				'numeroQuin' => $row['numero_quin'],
				'totalQuin' => $row['neto_quin'] * $row['numero_quin'],
				'netoDis' => $row['neto_dis'],
				'numeroDis' => $row['numero_dis'],
				'totalDis' => $row['neto_dis'] * $row['numero_dis'],
				'netoAgen' => $row['neto_age'],
				'numeroAgen' => $row['numero_age'],
				'totalAgen' => $row['neto_age'] * $row['numero_age'],
				'netoChd' => $row['neto_chd'],
				'numeroChd' => $row['numero_chd'],
				'totalChd' => $row['neto_chd'] * $row['numero_chd'],
				'neto3' => $row['neto_3_edad'],
				'numero3' => $row['numero_3_edad'],
				'total3' => $row['neto_3_edad'] * $row['numero_3_edad'],
				'totalProveedor' => $row['total_proveedor'],
				'valorIsd' => $row['valor_isd'],
				'isd' => round($isd, 3),
				'valorMargen' => $row['valor_margen'],
				'margen' => round($margen, 3),
				'valorIva' => $row['valor_iva'],
				'iva' => round($iva, 2),
				'valoresNoComisionables' => $row['valores_no_comisionables'],
				'valoresComisionables' => $row['valores_comisionables'],
				'precioEFCH' => $row['precio_ef_ch'],
				'valorCt' => $row['valor_ct'],
				'ct' => round($ct, 3),
				'ivaTotal' => $row['iva_total'],
				'precioTotal' => $row['precio_total'],
				//'comisionAgencia' => $row[30],
				'comisionAgencia' => $comisionAgencia,
				'netoAgencia' => $row['neto_agencia'],
				'ivaAgencia' => $row['iva_agencia'],
				'porcentaje' => $row['porcentaje'],
				'giftCard' => $row['giftcard'],
				'idTransfer' => $row['id_transfer'],
				'horaSalida' => $row['hora_salida'],
				'horaLlegada' => $row['hora_llegada'],
				'vuelo' => $row['vuelo'],
				'idEstatusServicio' => $row['id_estatus_servicio'],
				'idemProveedor' => $row['iden_proveedor'],
				'visible' => $row['visible'],
				'svcExtra' => $row['svc_extra'],
				'ncprv' => $row['ncprv'],
				'ncag0' => $row['ncag0'],
				'ncag12' => $row['ncag12'],
				'facturacion' => $row['facturacion'],
				'prestatario' => $row['prestatario'],
				'netoDbl' => $row['neto_dbl'],
				'numeroDbl' => $row['numero_dbl'],
				'totalDbl' => $row['neto_dbl'] * $row['numero_dbl'],
				'ajprv' => $row['ajprv'],
				'ajag0' => $row['ajag0'],
				'ajag12' => $row['ajag12'],
				'totalComisionAgencia' => $row['total_comision_agencia'],
				'netoJr' => $row['neto_jr'],
				'numeroJr' => $row['numero_jr'],
				'totalJr' => $row['neto_jr'] * $row['numero_jr'],
				'numeroTkt' => $row['numero_tkt'],
				'fechaEmisionTkt' => $row['fecha_emision_tkt'],
				'origenTkt' => $row['origen_tkt'],
				'tarifa_no_objeto_iva' => $row['tarifa_no_objeto_iva']
			);
		}


		if (count($datos) == 0) {
			$datos = array(
				'id' => '',
				'proveedor' => 0,
				'tipoServicio' => 0,
				'servicio' => '',
				'ciudadIn' => 0,
				'ciudadOut' => 0,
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
				'netoQuin' => '0.0',
				'numeroQuin' => 0,
				'totalQuin' => '0.0',
				'netoDis' => '0.0',
				'numeroDis' => 0,
				'totalDis' => '0.0',
				'netoAgen' => '0.0',
				'numeroAgen' => 0,
				'totalAgen' => '0.0',
				'netoChd' => '0.0',
				'numeroChd' => 0,
				'totalChd' => '0.0',
				'neto3' => '0.0',
				'numero3' => 0,
				'total3' => '0.0',
				'totalProveedor' => '0.0',
				'valorIsd' => '0.0',
				'isd' => $this->classconfiguracion->getISD(),
				'valorMargen' => '0.0',
				'margen' => $this->classconfiguracion->getMargen(),
				'valorIva' => '0.0',
				'iva' => $this->classconfiguracion->getIva(),
				'valoresNoComisionables' => '0.0',
				'valoresComisionables' => '0.0',
				'precioEFCH' => '0.0',
				'valorCt' => '0.0',
				'ct' => $this->classconfiguracion->getCt(),
				'ivaTotal' => '0.0',
				'precioTotal' => '0.0',
				'comisionAgencia' => $this->classconfiguracion->getComisionAgencia(),
				'netoAgencia' => '0.0',
				'ivaAgencia' => '0.0',
				'porcentaje' => $this->classconfiguracion->getPorcentaje(),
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
				'totalJr' => '0.0',
				'numeroTkt' => "",
				'fechaEmisionTkt' => date("Y-m-d"),
				'origenTkt' => 0,
				'tarifa_no_objeto_iva' => 1
			);
		}
		return $datos;
	}

	private function verUnicoOld($id)
	{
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
				$iva = ($row[23] / $row[22]);
			} else {
				$iva = 0;
			}
			if ($row[26] != 0) {
				$ct = ($row[27] / $row[26]);
			} else {
				$ct = 0;
			}
			if ($row['total_comision_agencia'] != 0) {
				$comisionAgencia = $row['total_comision_agencia'] / $row['valores_comisionables'];
			} else {
				$comisionAgencia = 0;
			}


			$datos = array(
				'id' => $row[0],
				'proveedor' => $row[1],
				'tipoServicio' => $row[2],
				'servicio' => $row[3],
				'ciudadIn' => $row[4],
				'fechaIn' => $row[5],
				'ciudadOut' => $row[6],
				'fechaOut' => $row[7],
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
				//'comisionAgencia' => $row[30],
				'comisionAgencia' => $comisionAgencia,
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
				'totalJr' => $row[54] * $row[55],
				'numeroTkt' => $row['numero_tkt'],
				'fechaEmisionTkt' => $row['fecha_emision_tkt'],
				'origenTkt' => $row['origen_tkt'],
				'tarifa_no_objeto_iva' => $row['tarifa_no_objeto_iva']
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
				'isd' => $this->classconfiguracion->getISD(),
				'valorMargen' => '0.0',
				'margen' => $this->classconfiguracion->getMargen(),
				'valorIva' => '0.0',
				'iva' => $this->classconfiguracion->getIva(),
				'valoresNoComisionables' => '0.0',
				'valoresComisionables' => '0.0',
				'precioEFCH' => '0.0',
				'valorCt' => '0.0',
				'ct' => $this->classconfiguracion->getCt(),
				'ivaTotal' => '0.0',
				'precioTotal' => '0.0',
				'comisionAgencia' => $this->classconfiguracion->getComisionAgencia(),
				'netoAgencia' => '0.0',
				'ivaAgencia' => '0.0',
				'porcentaje' => $this->classconfiguracion->getPorcentaje(),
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
				'totalJr' => '0.0',
				'numeroTkt' => "",
				'fechaEmisionTkt' => date("Y-m-d"),
				'origenTkt' => 0,
				'tarifa_no_objeto_iva' => 1
			);
		}
		return $datos;
	}

	private function ingresarTotalesReserva($idReserva, $numeroCotizacion)
	{
		$this->load->model('classtotalesreserva');
		$this->eliminarTotalesReserva($idReserva);
		$resultReserva = $this->classreserva->verUnico($idReserva);
		$tipoCalculo = "internacional";
		foreach ($resultReserva as $row1) {
			$tipoCalculo = $row1['tipo_calculo'];
		}

		$linea = $this->classlineareserva->verTotalesNEW($idReserva, $numeroCotizacion);

		$keys = array('Twn', 'Dbl', 'Sgl', 'Tpl', 'Cuad', 'Chd', 'Edad3', 'Jr', 'Quin', 'Agen', 'Dis');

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
				//$totalPax=0;

				if ($lin['margen'] > 0) {
					$porcentajeIva = $lin['iva'] / $lin['margen'];
					$porcentajeIva = round($porcentajeIva, 2);
				} else {
					$porcentajeIva = 0;
				}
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

				if ($tipoCalculo == 'internacional') {
					$vEfectivo = $lin[$keys[$i]] + $vIsd + $vMargen + $vIva;
				} else {
					$vEfectivo = $lin[$keys[$i]] + $vMargen;
					$vEfectivo = $vEfectivo + ($vEfectivo * $porcentajeIva);
				}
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
				if ($tipoCalculo == 'internacional') {
					$totalPax += $lin[$keys[$i]] + $vIsd + $vMargen + $vCT + $vIvaTotal;
				} else {
					$ivaCT = $valorCT * $porcentajeIva;
					$totalPax += $efectivo + $valorCT + $ivaCT;
					//$totalPax += $efectivo + $vCT;
				}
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

	private function ingresarTotalesReservaOLD($idReserva, $numeroCotizacion)
	{

		$this->load->model('classtotalesreserva');
		$this->eliminarTotalesReserva($idReserva);
		$keys = array('twn', 'sgl', 'cuad', 'tpl', 'chd', 'edad3', 'dbl');

		$totales = $this->classlineareserva->verTotales($idReserva, $numeroCotizacion);
		$isdArray = $totales['isd'];
		$margenArray = $totales['margen'];
		$precioArray = $totales['precio'];
		$ivaArray = $totales['iva'];
		$ctArray = $totales['ct'];

		for ($i = 0; $i < count($keys); $i++) {
			$precioPersona = 0.0;
			if ($precioArray[$keys[$i]] != NULL) {
				$precioPersona = $precioArray[$keys[$i]];
			}

			$isd = $isdArray[$keys[$i]] * $this->classconfiguracion->getIsd();

			$margen = ($margenArray[$keys[$i]] / $this->classconfiguracion->getMargen()) - $margenArray[$keys[$i]];
			//$iva = $margen * $this->classconfiguracion->getIva();
			$iva = 0.0;
			if ($ivaArray[$keys[$i]] > 0) {
				$iva = $margen * $this->classconfiguracion->getIva();
			}

			$efectivo = $precioPersona + $isd + $margen + $iva;
			//$ct = $efectivo * $this->classconfiguracion->getCt();
			$ct = 0.0;
			if ($ctArray[$keys[$i]] > 0) {
				$ct = $efectivo * $this->classconfiguracion->getCt();
			}

			$ivaTotal = 0.0;
			if ($iva > 0 || $margen > 0) {
				$ivaTotal = ($margen + $ct) * $this->classconfiguracion->getIva();
			}
			//$ivaTotal = ($margen + $ct) * $iva;
			$totalPax = $precioPersona + $isd + $margen + $ct + $ivaTotal;

			$this->classtotalesreserva->setHabitacion($keys[$i]);
			$this->classtotalesreserva->setPrecioPersona($precioPersona);
			$this->classtotalesreserva->setIsd($isd);
			$this->classtotalesreserva->setMargen($margen);
			$this->classtotalesreserva->setIva($iva);
			$this->classtotalesreserva->setEfectivo($efectivo);
			$this->classtotalesreserva->setCt($ct);
			$this->classtotalesreserva->setIvaTotal($ivaTotal);
			$this->classtotalesreserva->setTotalPax($totalPax);
			$this->classtotalesreserva->ingresar($idReserva);
		}
	}

	private function ingresarTotalesCotizacion($idReserva, $numeroCotizacion)
	{

		$this->load->model('classtotalesreserva');
		$this->eliminarTotalesCotizacion($idReserva, $numeroCotizacion);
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
			$this->classtotalesreserva->ingresarCotizacion($idReserva, $numeroCotizacion);
		}
	}

	private function eliminarTotalesReserva($idReserva)
	{
		$this->load->model('classreserva');
		$this->classreserva->eliminarTotalesReserva($idReserva);
	}

	private function eliminarTotalesCotizacion($idReserva, $numeroCotizacion)
	{
		$this->load->model('classreserva');
		$this->classreserva->eliminarTotalesCotizacion($idReserva, $numeroCotizacion);
	}

	public function eliminar()
	{
		if (isset($_GET['id'])) {
			$this->classlineareserva->eliminar((int) ($_GET['id']));
		}
		$this->ingresarTotalesReserva($_GET['idReserva']);
		$this->actualizarTotalesProveedor($_GET['idReserva']);

		header("location:../lineareserva?idReserva=" . $_GET['idReserva']);
	}

	private function verTotalesReserva($idReserva)
	{
		$this->load->model('classreserva');
		$result = $this->classreserva->verTotalesReserva($idReserva);
		$datos = array();

		foreach ($result as $row) {
			$habitacion = "";
			switch ($row['habitacion']) {
				case 'twn':
					$habitacion = "DBL/TWN";
					break;
				case 'sgl':
					$habitacion = "SGL";
					break;
				case 'cuad':
					$habitacion = "CUAD";
					break;
				case 'chd':
					$habitacion = "CHD";
					break;
				case 'edad3':
					$habitacion = "3ra Edad";
					break;
				case 'tpl':
					$habitacion = "TPL";
					break;
				case 'dbl':
					$habitacion = "DBL";
					break;
				case 'jr':
					$habitacion = 'JR';
					break;
				case 'quin':
					$habitacion = 'QUIN';
					break;
				case 'dis':
					$habitacion = 'DIS';
					break;
				case 'agen':
					$habitacion = 'AGEN';
					break;
			}
			$datos[] = array(
				'habitacion' => $habitacion,
				'precio' => $row['precio_persona'],
				'isd' => $row['isd'],
				'margen' => $row['margen'],
				'iva' => $row['iva'],
				'efectivo' => $row['efectivo'],
				'ct' => $row['ct'],
				'ivaTotal' => $row['iva_total'],
				'totalPax' => $row['total_x_pax']
			);
		}

		return $datos;
	}

	private function verTotalesCotizacion($idReserva, $numeroCotizacion = '0')
	{
		$this->load->model('classreserva');
		$result = $this->classreserva->verTotalesCotizacion($idReserva, $numeroCotizacion);
		$datos = array();

		foreach ($result as $res) {
			$habitacion = "";
			switch ($row['habitacion']) {
				case 'twn':
					$habitacion = "DBL/TWN";
					break;
				case 'sgl':
					$habitacion = "SGL";
					break;
				case 'cuad':
					$habitacion = "CUAD";
					break;
				case 'chd':
					$habitacion = "CHD";
					break;
				case 'edad3':
					$habitacion = "3ra Edad";
					break;
				case 'tpl':
					$habitacion = "TPL";
					break;
				case 'dbl':
					$habitacion = "DBL";
					break;
				case 'jr':
					$habitacion = 'JR';
					break;
			}



			$datos[] = array(
				'habitacion' => $habitacion,
				'precio' => $row['precio_persona'],
				'isd' => $row['isd'],
				'margen' => $row['margen'],
				'iva' => $row['iva'],
				'efectivo' => $row['efectivo'],
				'ct' => $row['ct'],
				'ivaTotal' => $row['iva_total'],
				'totalPax' => $row['total_x_pax']
			);
		}

		return $datos;
	}

	public function actualizarEstatus()
	{
		$arreglo = $_POST['check'];
		$estatus = $_POST['estatus'];
		for ($i = 0; $i < count($arreglo); $i++) {
			$this->classlineareserva->actualizarEstatus($arreglo[$i], $estatus);
		}
		header('location:../lineareserva/estatus?idReserva=' . $_POST['idReserva']);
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

		$result0 = $this->classlineareserva->verTotalesProveedorIva0($idReserva);
		foreach ($result0 as $row0) {
			$proveedor0 = $row0['total_proveedor'];
			$isd0 = $row0['isd'];
		}

		$resultExcento = $this->classlineareserva->verTotalesProveedorExcentoIva($idReserva);
		foreach ($resultExcento as $rowExcento) {
			$proveedorExcento = $rowExcento['total_proveedor'];
			$isdExcento = $rowExcento['isd'];
		}

		$this->classreserva->actualizarTotalesProveedor($idReserva, $proveedor0, $isd0, $margen, $iva, $ct, $valoresComisionables, $valoresNoComisionables, $netoAgencia, $proveedorExcento, $isdExcento);
	}

	private function verTransfer()
	{
		$this->load->model('classtransfer');
		$result = $this->classtransfer->verTodos();
		$datos = array();
		foreach ($result as $row) {
			$datos[] = array(
				'id' => $row['id'],
				'nombre' => $row['nombre'],
				'codigo' => $row['codigo']
			);
		}

		return $datos;
	}

	private function totalesPorHabitacionPorReserva($idReserva, $cotizacion)
	{
		$result = $this->classlineareserva->totalesPorHabitacionPorReserva($idReserva, $cotizacion);
		$datos = array();
		foreach ($result as $row) {
			$datos = array(
				'twn' => $row['twn'],
				'sgl' => $row['sgl'],
				'tpl' => $row['tpl'],
				'cuad' => $row['cuad'],
				'chd' => $row['chd'],
				'edad3' => $row['3Edad'],
				'dbl' => $row['dbl'],
				'jr' => $row['jr'],
				'quin' => $row['quin'],
				'dis' => $row['dis'],
				'agen' => $row['agen'],
			);
		}

		return $datos;
	}

	private function verTotalesLinea($idReserva, $cotizacion = '0')
	{
		$result = $this->classlineareserva->verTotalesLinea($idReserva, $cotizacion);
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
				'netoQuin' => $row['neto_quin'],
				'numeroQuin' => $row['numero_quin'],
				'totalQuin' => $row['total_quin'],
				'netoDis' => $row['neto_dis'],
				'numeroDis' => $row['numero_dis'],
				'totalDis' => $row['total_dis'],
				'netoAgen' => $row['neto_agen'],
				'numeroAgen' => $row['numero_agen'],
				'totalAgen' => $row['total_agen'],
				'netoChd' => $row['neto_chd'],
				'numeroChd' => $row['numero_chd'],
				'totalChd' => $row['total_chd'],
				'neto3' => $row['neto_3_edad'],
				'numero3' => $row['numero_3_edad'],
				'total3' => $row['total_3_edad'],
				'proveedor' => $row['total_proveedor'],
				'isd' => $row['isd'],
				'margen' => $row['margen'],
				'iva' => $row['iva'],
				'noComi' => $row['valores_no_comisionables'],
				'comi' => $row['valores_comisionables'],
				'efec' => $row['precio_ef_ch'],
				'ct' => $row['ct'],
				'ivaTotal' => $row['iva_total'],
				'precioTotal' => $row['precio_total'],
				'comisionAgencia' => $row['comision_agencia'],
				'netoAgencia' => $row['neto_agencia'],
				'giftcard' => $row['giftcard'],
				'porcentaje' => $row['porcentaje'],
				'ivaAgencia' => $row['iva_agencia'],
				'netoDbl' => $row['neto_dbl'],
				'numeroDbl' => $row['numero_dbl'],
				'totalDbl' => $row['total_dbl'],
				'totalComisionAgencia' => $row['total_comision_agencia'],
				'netoJr' => $row['neto_jr'],
				'numeroJr' => $row['numero_jr'],
				'totalJr' => $row['total_jr']
			);
		}

		return $datos;
	}

	private function beneficioReserva($idReserva, $cotizacion)
	{
		$result = $this->classlineareserva->beneficioReserva($idReserva, $cotizacion);
		$beneficio = array();
		foreach ($result as $row) {
			$beneficio = array(
				'agencia' => $row['neto_agencia'],
				'proveedor' => $row['total_proveedor'],
				'giftcard' => $row['giftcard'],
				'total' => $row['neto_agencia'] - $row['total_proveedor'] - $row['giftcard']
			);
		}

		return $beneficio;
	}

	public function cotizar()
	{
		$lineas = $_POST['linea'];
		$cotizacion = $this->classconfiguracion->verNumeroCotizacion();
		for ($i = 0; $i < count($lineas); $i++) {
			$this->classlineareserva->convertirEnCotizacion($lineas[$i], $cotizacion);
		}
		$this->classconfiguracion->actualizarNumeroCotizacion();
		$this->ingresarTotalesCotizacion($_POST['idReserva'], $cotizacion);
		$this->eliminarTotalesReserva($_POST['idReserva']);
		$this->actualizarTotalesProveedor($_POST['idReserva']);
		header('location:../lineareserva?idReserva=' . $_POST['idReserva']);
	}

	private function verCotizacionesPorReserva($idReserva)
	{
		$result = $this->classlineareserva->verCotizacionesPorReserva($idReserva);
		$datos = array();
		foreach ($result as $row) {
			$datos[] = $row['numero_cotizacion'];
		}
		return $datos;
	}

	public function ingresarCotizacion()
	{
		$this->classlineareserva->setServicio($_POST['servicio']);
		$this->classlineareserva->setCiudadIn($_POST['ciudadIn']);
		$this->classlineareserva->setCiudadOut($_POST['ciudadOut']);
		$this->classlineareserva->setFechaIn($_POST['fechaIn']);
		$this->classlineareserva->setFechaOut($_POST['fechaOut']);
		$this->classlineareserva->setTwn($_POST['netoTwn']);
		$this->classlineareserva->setNumeroTwn($_POST['numeroTwn']);
		$this->classlineareserva->setSgl($_POST['netoSgl']);
		$this->classlineareserva->setNumeroSgl($_POST['numeroSgl']);
		$this->classlineareserva->setTpl($_POST['netoTpl']);
		$this->classlineareserva->setNumeroTpl($_POST['numeroTpl']);
		$this->classlineareserva->setCuad($_POST['netoCuad']);
		$this->classlineareserva->setNumeroCuad($_POST['numeroCuad']);
		$this->classlineareserva->setChd($_POST['netoChd']);
		$this->classlineareserva->setNumeroChd($_POST['numeroChd']);
		$this->classlineareserva->setEdad3($_POST['neto3edad']);
		$this->classlineareserva->setNumeroEdad3($_POST['numero3edad']);
		$this->classlineareserva->setValorProveedor($_POST['totalProveedor']);
		$this->classlineareserva->setValorISD($_POST['valorIsd']);
		$this->classlineareserva->setValorMargen($_POST['valorMargen']);
		$this->classlineareserva->setValorIva($_POST['valorIva']);
		$this->classlineareserva->setValorNoComisionable($_POST['valorNoComisionable']);
		$this->classlineareserva->setValorComisionable($_POST['valorComisionable']);
		$this->classlineareserva->setPrecioEFCH($_POST['precioEFCH']);
		$this->classlineareserva->setValorCt($_POST['valorCT']);
		$this->classlineareserva->setIvaTotal($_POST['ivaTotal']);
		$this->classlineareserva->setPrecioTotal($_POST['precioTotal']);
		$this->classlineareserva->setComisionAgencia($_POST['comisionAgencia']);
		$this->classlineareserva->setIvaAgencia($_POST['ivaAgencia']);
		$this->classlineareserva->setNetoAgencia($_POST['netoAgencia']);
		$this->classlineareserva->setGifCard($_POST['giftcard']);
		$this->classlineareserva->setPorcentaje($_POST['porcentaje']);
		$this->classlineareserva->setCompania($_POST['compania']);
		$this->classlineareserva->setHoraSalida($_POST['horaSalida']);
		$this->classlineareserva->setHoraLlegada($_POST['horaLlegada']);
		$this->classlineareserva->setVuelo($_POST['vuelo']);
		$this->classlineareserva->setVisible($_POST['visible']);
		$this->classlineareserva->setSVCExtra($_POST['svcExtra']);
		$this->classlineareserva->setNcr($_POST['ncPRV']);
		$this->classlineareserva->setNcag0($_POST['ncAG0']);
		$this->classlineareserva->setNcag12($_POST['ncAG12']);
		$this->classlineareserva->setFacturacion($_POST['facturacion']);
		$this->classlineareserva->setNumeroDbl($_POST['numeroDbl']);
		$this->classlineareserva->setNetoDbl($_POST['netoDbl']);
		$this->classlineareserva->setAjPrv($_POST['ajPRV']);
		$this->classlineareserva->setAjAg0($_POST['ajAG0']);
		$this->classlineareserva->setAjAg12($_POST['ajAG12']);
		$this->classlineareserva->setTotalComisionAgencia($_POST['totalComisionAgencia']);
		$this->classlineareserva->setJr($_POST['netoJr']);
		$this->classlineareserva->setNumeroJr($_POST['numeroJr']);

		$this->classlineareserva->ingresarCotizacion($_POST['idReserva'], $_POST['estatusServicio'], $_POST['tipoServicio'], $_POST['proveedor'], $_POST['idemProveedor'], $_POST['prestatario'], $_POST['cotizacion']);
		// $this->classlineareserva->actualizar($_POST['idLinea'], $_POST['idReserva'], 0, $_POST['tipoServicio'], $_POST['proveedor'], '');
		$this->ingresarTotalesReserva($_POST['idReserva'], $_POST['cotizacion']);
		//$this->actualizarTotalesProveedor($_POST['idReserva']);
		header('location:../lineareserva/cotizacion?idReserva=' . $_POST['idReserva'] . "&idLinea=0&numeroCotizacion=" . $_POST['cotizacion']);
	}

	public function actualizarCotizacion()
	{

		$this->classlineareserva->setServicio($_POST['servicio']);
		$this->classlineareserva->setCiudadIn($_POST['ciudadIn']);
		$this->classlineareserva->setCiudadOut($_POST['ciudadOut']);
		$this->classlineareserva->setFechaIn($_POST['fechaIn']);
		$this->classlineareserva->setFechaOut($_POST['fechaOut']);
		$this->classlineareserva->setTwn($_POST['netoTwn']);
		$this->classlineareserva->setNumeroTwn($_POST['numeroTwn']);
		$this->classlineareserva->setSgl($_POST['netoSgl']);
		$this->classlineareserva->setNumeroSgl($_POST['numeroSgl']);
		$this->classlineareserva->setTpl($_POST['netoTpl']);
		$this->classlineareserva->setNumeroTpl($_POST['numeroTpl']);
		$this->classlineareserva->setCuad($_POST['netoCuad']);
		$this->classlineareserva->setNumeroCuad($_POST['numeroCuad']);
		$this->classlineareserva->setChd($_POST['netoChd']);
		$this->classlineareserva->setNumeroChd($_POST['numeroChd']);
		$this->classlineareserva->setEdad3($_POST['neto3edad']);
		$this->classlineareserva->setNumeroEdad3($_POST['numero3edad']);
		$this->classlineareserva->setValorProveedor($_POST['totalProveedor']);
		$this->classlineareserva->setValorISD($_POST['valorIsd']);
		$this->classlineareserva->setValorMargen($_POST['valorMargen']);
		$this->classlineareserva->setValorIva($_POST['valorIva']);
		$this->classlineareserva->setValorNoComisionable($_POST['valorNoComisionable']);
		$this->classlineareserva->setValorComisionable($_POST['valorComisionable']);
		$this->classlineareserva->setPrecioEFCH($_POST['precioEFCH']);
		$this->classlineareserva->setValorCt($_POST['valorCT']);
		$this->classlineareserva->setIvaTotal($_POST['ivaTotal']);
		$this->classlineareserva->setPrecioTotal($_POST['precioTotal']);
		$this->classlineareserva->setComisionAgencia($_POST['comisionAgencia']);
		$this->classlineareserva->setIvaAgencia($_POST['ivaAgencia']);
		$this->classlineareserva->setNetoAgencia($_POST['netoAgencia']);
		$this->classlineareserva->setGifCard($_POST['giftcard']);
		$this->classlineareserva->setPorcentaje($_POST['porcentaje']);
		$this->classlineareserva->setCompania($_POST['compania']);
		$this->classlineareserva->setHoraSalida($_POST['horaSalida']);
		$this->classlineareserva->setHoraLlegada($_POST['horaLlegada']);
		$this->classlineareserva->setVuelo($_POST['vuelo']);
		$this->classlineareserva->setVisible($_POST['visible']);
		$this->classlineareserva->setSVCExtra($_POST['svcExtra']);
		$this->classlineareserva->setNcr($_POST['ncPRV']);
		$this->classlineareserva->setNcag0($_POST['ncAG0']);
		$this->classlineareserva->setNcag12($_POST['ncAG12']);
		$this->classlineareserva->setFacturacion($_POST['facturacion']);
		$this->classlineareserva->setNumeroDbl($_POST['numeroDbl']);
		$this->classlineareserva->setNetoDbl($_POST['netoDbl']);
		$this->classlineareserva->setAjPrv($_POST['ajPRV']);
		$this->classlineareserva->setAjAg0($_POST['ajAG0']);
		$this->classlineareserva->setAjAg12($_POST['ajAG12']);
		$this->classlineareserva->setTotalComisionAgencia($_POST['totalComisionAgencia']);

		$this->classlineareserva->setJr($_POST['netoJr']);
		$this->classlineareserva->setNumeroJr($_POST['numeroJr']);

		$this->classlineareserva->actualizarCotizacion($_POST['idLinea'], $_POST['idReserva'], $_POST['estatusServicio'], $_POST['tipoServicio'], $_POST['proveedor'], $_POST['idemProveedor'], $_POST['prestatario']);
		$this->ingresarTotalesCotizacion($_POST['idReserva'], $_POST['cotizacion']);
		//$this->actualizarTotalesProveedor($_POST['idReserva']);
		header('location:../lineareserva/cotizacion?idReserva=' . $_POST['idReserva'] . "&idLinea=0&numeroCotizacion=" . $_POST['cotizacion']);
	}

	public function convertirEnReserva()
	{
		$lineas = $_POST['linea'];

		for ($i = 0; $i < count($lineas); $i++) {
			$this->classlineareserva->convertirEnReserva($lineas[$i]);
		}
		$this->ingresarTotalesReserva($_POST['idReserva'], 0);
		$this->eliminarTotalesCotizacion($_POST['idReserva'], $_POST['numeroCotizacion']);
		$this->actualizarTotalesProveedor($_POST['idReserva']);
		header('location:../lineareserva?idReserva=' . $_POST['idReserva']);
	}

	public function ingresarTimeLimits($idReserva)
	{

		$resultReserva = $this->classreserva->verUnico($idReserva);
		$tipoCalculo = 'internacional';
		foreach ($resultReserva as $row1) {
			$tipoCalculo = $row1['tipo_calculo'];
		}

		$resultReserva = $this->classreserva->getPrimeraCarga($idReserva);

		$primeraCarga = 0;
		$totalProveedor = 0.00;
		$isd = 0.00;
		$margen = 0.00;
		$ct = 0.00;
		$tarifa0 = 0.00;
		$proveedorExcentoIva = 0.00;
		$tarifa1 = 0.00;
		$ivaServicio = 0.00;
		$iva = 0.00;
		$totalCliente = 0.00;
		$formato = 'CTZ';
		$fechaCliente = date("Y-m-d", strtotime("-32 days"));
		foreach ($resultReserva as $row) {
			$primeraCarga = $row['primera_carga'];
			$totalProveedor = $row['total_proveedor'];
			$isd = $row['total_isd'];
			$ct = $row['total_ct'];
			$margen = $row['total_margen'];
			$iva = $row['total_iva'];
			$fechaCliente = date("Y-m-d", strtotime('-32 days', strtotime($row['fecha_inicio'])));
			$formato = $row['formato_reserva'];
			$proveedorExcentoIva = $row['total_proveedor_no_objeto_iva'];
			$isdExcentoIva = $row['total_isd_no_objeto_iva'];

			$tarifa1 = $ct + $margen;

			$ivaServicio = $tarifa1 * $this->classconfiguracion->getIva();
		}


		if ($primeraCarga == 0 && ($formato == 'RSV' || $formato == 'CTZ/RSV')) {

			$totalCliente = $tarifa0 + $tarifa1 + $ivaServicio;

			$resultProveedor = $this->classlineareserva->verTotalesPorProveedor($idReserva);

			$totales = $this->verDatosFacturacionCliente($idReserva);

			$total = $totales['total'];

			$sql = "select * from linea_reserva where id_reserva=" . $idReserva . " and id_tipo_servicio=11";
			$result = $this->db->query($sql)->result();
			$totalesTkt = 0;
			if (count($result) > 0) {
				$totalesTkt = $this->verDatosFacturacionClienteTkt($idReserva)['total'];
			}




			$total = $totales['total'] - $totalesTkt;

			$this->classfactura->setFecha($fechaCliente);
			$this->classfactura->setMonto($total);
			$this->classfactura->setFormaPago('20');
			$this->classfactura->setEstatus('PTE');
			$this->classfactura->setTkt(0);
			$this->classfactura->ingresar($idReserva);

			if ($totalesTkt > 0) {
				$this->classfactura->setFecha($fechaCliente);
				$this->classfactura->setMonto($totalesTkt);
				$this->classfactura->setFormaPago('20');
				$this->classfactura->setEstatus('PTE');
				$this->classfactura->setTkt(1);
				$this->classfactura->ingresar($idReserva);
			}



			$sql = "update reserva set primera_carga=1 where id_reserva=" . $idReserva;
			$this->classdb->select($sql);
		}
		redirect(base_url() . index_page() . 'lineareserva?idReserva=' . $idReserva);
	}

	private function verDatosFacturacionClienteTkt($id)
	{
		$result = $this->classreserva->verDatosFacturacionClienteTkt($id);
		$datos = array();

		$proveedor = 0;
		$isd = 0;
		$margen = 0;
		$iva = 0;
		$ct = 0;
		$comisionable = 0;
		$noComisionable = 0;
		$netoAgencia = 0;
		$ivaAgencia = 0;
		$totalComisionAgencia = 0;

		$proveedorNoObjetoIva = 0;
		$isdNoObjetoIva = 0;
		$margenNoObjetoIva = 0;
		$ivaNoObjetoIva = 0;
		$ctNoObjetoIva = 0;
		$comisionableNoObjetoIva = 0;
		$noComisionableNoObjetoIva = 0;
		$netoAgenciaNoObjetoIva = 0;
		$ivaAgenciaNoObjetoIva = 0;
		$totalComisionAgenciaNoObjetoIva = 0;

		foreach ($result as $row) {
			$proveedor = $row['totalProveedor'];
			$isd = $row['isd'];
			$margen = $row['margen'];
			$iva = $row['iva'];
			$ct = $row['ct'];
			$comisionable = $row['comisionables'];
			$noComisionable = $row['noComisionables'];
			$netoAgencia = $row['netoAgencia'];
			$ivaAgencia = $row['ivaAgencia'];
			$totalComisionAgencia = $row['totalComisionAgencia'];
		}


		$resultNoObjetoIva = $this->classreserva->verDatosFacturacionClienteTktNoObjetoIva($id);

		foreach ($resultNoObjetoIva as $row2) {
			$proveedorNoObjetoIva = $row2['totalProveedor'];
			$isdNoObjetoIva = $row2['isd'];
			$margenNoObjetoIva = $row2['margen'];
			$ivaNoObjetoIva = $row2['iva'];
			$ctNoObjetoIva = $row2['ct'];
			$comisionableNoObjetoIva = $row2['comisionables'];
			$noComisionableNoObjetoIva = $row2['noComisionables'];
			$netoAgenciaNoObjetoIva = $row2['netoAgencia'];
			$ivaAgenciaNoObjetoIva = $row2['ivaAgencia'];
			$totalComisionAgenciaNoObjetoIva = $row2['totalComisionAgencia'];
		}




		$total = $proveedor + $isd + $margen + $iva + $proveedorNoObjetoIva + $isdNoObjetoIva;
		$datos['totalEfectivo'] = $total;
		$datos['proveedor'] = $proveedor + $proveedorNoObjetoIva;
		$datos['isd'] = $isd + $isdNoObjetoIva;
		$datos['margen'] = $margen + $margenNoObjetoIva;
		$datos['iva'] = $iva + $ivaAgenciaNoObjetoIva;

		$datos['tarifa0'] = $proveedor + $isd;
		$datos['tarifaExcento'] = $proveedorNoObjetoIva + $isdNoObjetoIva;

		$datos['tarifa1'] = $ct + $margen;
		$datos['ivaServicio'] = $datos['tarifa1'] * $this->classconfiguracion->getIva();
		$datos['totalServicio'] = $datos['tarifa0'] + $datos['tarifa1'] + $datos['ivaServicio'] + $datos['tarifaExcento'];
		$datos['comisionable'] = $comisionable + $comisionableNoObjetoIva;

		//$datos['totalComision'] = $comisionable - $netoAgencia;
		//$datos['totalComision'] = $comisionable - $totalComisionAgencia;

		$datos['totalComision'] = $totalComisionAgencia + $totalComisionAgenciaNoObjetoIva;

		$datos['noComisionable'] = $noComisionable + $noComisionableNoObjetoIva;
		$datos['subtotal'] = ($datos['comisionable'] - $datos['totalComision']) + $datos['noComisionable'];
		//$datos['ivaTotal'] = ($datos['iva']) - ($this->classconfiguracion->getIva() * $datos['totalComision']);
		$datos['ivaTotal'] = ($datos['iva']) - ($ivaAgencia + $ivaAgenciaNoObjetoIva);
		// $datos['ivaTotal'] = $ivaAgencia;
		$datos['total'] = $datos['subtotal'] + $datos['ivaTotal'];

		return $datos;
	}

	private function verDatosFacturacionCliente($id)
	{
		$resultReserva = $this->classreserva->verUnico($id);
		$tipoCalculo = 'internacional';
		foreach ($resultReserva as $row1) {
			$tipoCalculo = $row1['tipo_calculo'];
		}

		$result = $this->classreserva->verDatosFacturacionCliente($id);
		$datos = array();
		foreach ($result as $row) {
			$proveedor = $row['total_proveedor'];
			$isd = $row['total_isd'];
			$margen = $row['total_margen'];
			$iva = $row['total_iva'];
			$ct = $row['total_ct'];
			$comisionable = $row['total_comisionable'];
			$noComisionable = $row['total_no_comisionable'];
			$netoAgencia = $row['total_neto_agencia'];
			$ivaAgencia = $row['ivaAgencia'];
			$totalComisionAgencia = $row['comisionAgencia'];
			$totalProveedorNoObjetoIva = $row['total_proveedor_no_objeto_iva'];
			$totalIsdNoObjetoIva = $row['total_isd_no_objeto_iva'];
		}



		if ($margen > 0) {
			$porcentajeIva = $iva / $margen;
			$porcentajeIva = round($porcentajeIva, 2);
		} else {
			$porcentajeIva = 0;
		}
		if ($tipoCalculo == 'internacional') {
			$total = $proveedor + $isd + $margen + $iva + $totalProveedorNoObjetoIva + $totalIsdNoObjetoIva;
			$datos['tarifa0'] = $proveedor + $isd;
			$datos['tarifaExcento'] = $totalProveedorNoObjetoIva + $totalIsdNoObjetoIva;
			$datos['tarifa1'] = $ct + $margen;
		} else {
			$total = $proveedor + $totalProveedorNoObjetoIva;
			$total = $total + $margen;
			$total = $total + ($total * $porcentajeIva);
			$datos['tarifa0'] = 0;
			$datos['tarifaExcento'] = 0;
			$datos['tarifa1'] = $ct + $margen + $proveedor + $isd;
		}
		$datos['totalEfectivo'] = $total;
		$datos['proveedor'] = $proveedor;
		$datos['isd'] = $isd;
		$datos['margen'] = $margen;
		$datos['iva'] = $iva;

		$datos['ivaServicio'] = $datos['tarifa1'] * $this->classconfiguracion->getIva();
		$datos['totalServicio'] = $datos['tarifa0'] + $datos['tarifa1'] + $datos['ivaServicio'] + $datos['tarifaExcento'];
		$datos['comisionable'] = $comisionable;

		$datos['totalComision'] = $totalComisionAgencia;

		$datos['noComisionable'] = $noComisionable;
		$datos['subtotal'] = ($datos['comisionable'] - $datos['totalComision']) + $datos['noComisionable'];
		if ($tipoCalculo == 'internacional') {
			$datos['ivaTotal'] = ($datos['iva']) - $ivaAgencia;
			$datos['total'] = $datos['subtotal'] + $datos['ivaTotal'];
		} else {
			$datos['ivaTotal'] = $datos['subtotal'] * $porcentajeIva;
			$datos['total'] = $datos['subtotal'] + $datos['ivaTotal'];
		}




		return $datos;
	}

	public function cambioReserva($id, $total)
	{
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $this->config->item('url_contable') . "cambio-reserva/" . $id . '/' . $total);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
		//curl_setopt($ch, CURLOPT_RETURNTRANSFER, false);
		$res = curl_exec($ch);
		curl_close($ch);

		//echo $res;
	}

	public function duplicarLinea()
	{

		$result = $this->classlineareserva->verUnico($_GET['idLinea']);
		if (is_array($result) && count($result) > 0) {
			$Linea = (object) $result[0];
		} elseif ($result instanceof mysqli_result) {
			$Linea = mysqli_fetch_object($result);
		} else {
			$Linea = $result;
		}

		$this->classlineareserva->setServicio($Linea->servicio);
		$this->classlineareserva->setCiudadIn($Linea->ciudad_in);
		$this->classlineareserva->setCiudadOut($Linea->ciudad_out);
		$this->classlineareserva->setFechaIn($Linea->fecha_in);
		$this->classlineareserva->setFechaOut($Linea->fecha_out);
		$this->classlineareserva->setTwn($Linea->neto_twn);
		$this->classlineareserva->setNumeroTwn($Linea->numero_twn);
		$this->classlineareserva->setSgl($Linea->neto_sgl);
		$this->classlineareserva->setNumeroSgl($Linea->numero_sgl);
		$this->classlineareserva->setTpl($Linea->neto_tpl);
		$this->classlineareserva->setNumeroTpl($Linea->numero_tpl);
		$this->classlineareserva->setCuad($Linea->neto_cuad);
		$this->classlineareserva->setNumeroCuad($Linea->numero_cuad);
		$this->classlineareserva->setQuin($Linea->neto_quin);
		$this->classlineareserva->setNumeroQuin($Linea->numero_quin);
		$this->classlineareserva->setDis($Linea->neto_dis);
		$this->classlineareserva->setNumeroDis($Linea->numero_dis);
		$this->classlineareserva->setAgen($Linea->neto_age);
		$this->classlineareserva->setNumeroAgen($Linea->numero_age);
		$this->classlineareserva->setChd($Linea->neto_chd);
		$this->classlineareserva->setNumeroChd($Linea->numero_chd);
		$this->classlineareserva->setEdad3($Linea->neto_3_edad);
		$this->classlineareserva->setNumeroEdad3($Linea->numero_3_edad);
		$this->classlineareserva->setValorProveedor($Linea->total_proveedor);
		$this->classlineareserva->setValorISD($Linea->valor_isd);
		$this->classlineareserva->setValorMargen($Linea->valor_margen);
		$this->classlineareserva->setValorIva($Linea->valor_iva);
		$this->classlineareserva->setValorNoComisionable($Linea->valores_no_comisionables);
		$this->classlineareserva->setValorComisionable($Linea->valores_comisionables);
		$this->classlineareserva->setPrecioEFCH($Linea->precio_ef_ch);
		$this->classlineareserva->setValorCt($Linea->valor_ct);
		$this->classlineareserva->setIvaTotal($Linea->iva_total);
		$this->classlineareserva->setPrecioTotal($Linea->precio_total);
		$this->classlineareserva->setComisionAgencia($Linea->comision_agencia);
		$this->classlineareserva->setIvaAgencia($Linea->iva_agencia);
		$this->classlineareserva->setNetoAgencia($Linea->neto_agencia);

		$this->classlineareserva->setGifCard($Linea->giftcard);
		$this->classlineareserva->setPorcentaje($Linea->porcentaje);

		$this->classlineareserva->setCompania($Linea->id_transfer);
		$this->classlineareserva->setHoraSalida($Linea->hora_salida);
		$this->classlineareserva->setHoraLlegada($Linea->hora_llegada);
		$this->classlineareserva->setVuelo($Linea->vuelo);
		$this->classlineareserva->setVisible($Linea->visible);
		$this->classlineareserva->setSVCExtra($Linea->svc_extra);
		$this->classlineareserva->setNcr($Linea->ncprv);
		$this->classlineareserva->setNcag0($Linea->ncag0);
		$this->classlineareserva->setNcag12($Linea->ncag12);
		$this->classlineareserva->setFacturacion($Linea->facturacion);
		$this->classlineareserva->setNumeroDbl($Linea->numero_dbl);
		$this->classlineareserva->setNetoDbl($Linea->neto_dbl);
		$this->classlineareserva->setAjPrv($Linea->ajprv);
		$this->classlineareserva->setAjAg0($Linea->ajag0);
		$this->classlineareserva->setAjAg12($Linea->ajag12);
		$this->classlineareserva->setTotalComisionAgencia($Linea->total_comision_agencia);

		$this->classlineareserva->setJr($Linea->neto_jr);
		$this->classlineareserva->setNumeroJr($Linea->numero_jr);
		$this->classlineareserva->setNumeroTkt($Linea->numero_tkt);
		$this->classlineareserva->setFechaEmisionTkt($Linea->fecha_emision_tkt);
		$this->classlineareserva->setOrigenTkt($Linea->origen_tkt);
		$this->classlineareserva->setTarifaNoObjetoIva($Linea->tarifa_no_objeto_iva);

		$prestatario = $Linea->prestatario;

		$this->classlineareserva->ingresar($Linea->id_reserva, $Linea->id_estatus_servicio, $Linea->id_tipo_servicio, $Linea->id_proveedor, $Linea->iden_proveedor, $prestatario);

		$this->ingresarTotalesReserva($Linea->id_reserva, 0);
		$this->actualizarTotalesProveedor($Linea->id_reserva);

		$this->classreserva->cambiarFechaInicio($Linea->id_reserva, $Linea->fecha_in);
		$re = $this->classreserva->getPrimeraCarga($Linea->id_reserva);
		foreach ($re as $row) {
			$total = $row['total_proveedor'];
		}

		$this->cambioReserva($Linea->id_reserva, $total);

		//$this->ingresarTimeLimits($_POST['idReserva'], $_POST['proveedor'], $_POST['fechaIn']);

		header('location:../lineareserva?idReserva=' . $Linea->id_reserva);
	}
}
