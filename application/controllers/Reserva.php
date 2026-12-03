<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of reserva
 *
 * @author sebastiantroya
 */
class Reserva extends CI_Controller
{

	//put your code here

	private $token;
	private $urlServicios;
	private $portalAgencias;

	function __construct()
	{
		parent::__construct();
		$this->load->model('classreserva');
		$this->load->model('classestatusservicio');
		$this->load->model('classlineareserva');
		$this->load->model('formapago');
		$this->load->model('classusuario');
		$this->load->model('integraciones');

		$this->token = $this->config->item('token');
		$this->urlServicios = $this->config->item('urlServicios');
		$this->portalAgencias = $this->config->item('portalAgencias');
		if (!$this->session->userdata('id')) {
			redirect('login');
		}
	}

	public function index()
	{



		$id = 0;
		if (isset($_GET['id'])) {
			$id = $_GET['id'];
		}
		$idAgencia = 0;
		$idCodigo = 0;
		$datos['unico'] = $this->verUnico($_GET['id']);
		if (key_exists('idAgencia', $datos['unico'])) {
			$idAgencia = $datos['unico']['idAgencia'];
		}
		if (key_exists('idCodigo', $datos['unico'])) {
			$idCodigo = $datos['unico']['idCodigo'];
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



		$datos['contacto'] = $this->verPorClienteParaReserva($idAgencia);
		$datos['producto'] = $this->verPorCodigo($idCodigo);
		//$datos['reserva'] = $this->verTodos();




		$datos['reserva'] = array();

		$datos['usuario'] = $this->verUsuario();
		$datos['cliente'] = $this->verCliente();
		$datos['codigoProducto'] = $this->verCodigoProducto();
		$datos['estatus'] = $this->verEstatusReserva();
		$datos['misReservas'] = $this->verMisReserva();
		$datos['misCotizaciones'] = $this->verMisCotizaciones();

		$header['controller'] = "reserva";

		$this->load->view('header', $header);
		$this->load->view('Reserva/vista', $datos);
		$this->load->view('footer');
	}

	public function exportReservas()
	{
		$datos['misReservas'] = $this->verMisReserva();

		$this->load->view('Reporte/reservaExport', $datos);
	}

	private function verCodigoProducto()
	{
		$this->load->model('classcodigoproducto');
		$result = $this->classcodigoproducto->verTodos();
		$datos = array();
		foreach ($result as $row) {
			$datos[] = array(
				'id' => $row['id'],
				'codigo' => strtoupper($row['codigo'])
			);
		}

		return $datos;
	}

	private function verCliente()
	{
		$this->load->model('classcliente');
		$result = $this->classcliente->verTodosParaReserva();
		$datos = array();
		foreach ($result as $row) {
			$datos[] = array(
				'id' => $row['id_cliente'],
				'cliente' => $row['nombre_cliente']
			);
		}

		return $datos;
	}

	private function verUsuario()
	{
		$this->load->model('classusuario');
		$result = $this->classusuario->verTodosParaReserva();
		$datos = array();
		foreach ($result as $row) {
			$datos[] = array(
				'id' => $row['id_usuario'],
				'nombre' => $row['nombre_usuario'],
				'iniciales' => $row['iniciales_usuario']
			);
		}

		return $datos;
	}

	private function verPorClienteParaReserva($idCliente)
	{
		$this->load->model('classcontacto');
		$result = $this->classcontacto->verPorClienteParaReserva($idCliente);
		$datos = array();
		foreach ($result as $row) {
			$datos[] = array(
				'id' => $row['id_contacto'],
				'nombre' => strtoupper($row['nombre_contacto'] . " " . $row['apellido_contacto']),
				'email' => strtoupper($row['email_contacto'])
			);
		}
		return $datos;
	}

	private function verUnico($id)
	{
		$result = $this->classreserva->verUnico((int) ($id));

		$datos = array();

		$datos = array(
			'id' => '',
			'numeroReserva' => '',
			'idAgencia' => 0,
			'agencia' => '',
			'idContactoAgencia' => '',
			'contactoAgencia' => '',
			'emailContacto' => 'NE',
			'idCodigo' => 0,
			'codigo' => '',
			'idProducto' => '',
			'producto' => '',
			'fechaReserva' => date($this->classconfiguracion->getFormatoFecha(), time()),
			'idOperador' => '',
			'operador' => '',
			'fechaConfirmacion' => date($this->classconfiguracion->getFormatoFecha(), time()),
			'timeLimit' => date($this->classconfiguracion->getFormatoFecha(), time()),
			'idEstatus' => '',
			'estatus' => '',
			'tipo' => '',
			'tlProveedor' => date($this->classconfiguracion->getFormatoFecha(), time()),
			'formato' => '',
			'clx' => '0',
			'fechaClx' => '',
			'expediente' => '',
			'fechaInicio' => date($this->classconfiguracion->getFormatoFecha(), time()),
			'programa_id' => '',
		);
		if (count($result) > 0) {
			foreach ($result as $row) {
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
					'timeLimit' => $row['tl_agencia_reserva'],
					'idEstatus' => $row['id_estatus'],
					'estatus' => $row['estatus_servicio'],
					'tipo' => $row['tipo_reserva'],
					'tlProveedor' => $row['tl_proveedor_reserva'],
					'formato' => $row['formato_reserva'],
					'fechaClx' => $row['fecha_clx'],
					'expediente' => $row['expediente'],
					'fechaInicio' => $row['fecha_inicio'],
					'programa_id' => $row['programa_id']
				);
			}
		}


		return $datos;
	}

	private function verTodos()
	{
		$result = $this->classreserva->verTodos();
		$datos = array();
		foreach ($result as $row) {
			$datos[] = array(
				'id' => $row['id_reserva'],
				'numeroReserva' => $row['numero_reserva'],
				'agencia' => strtoupper($row['cliente']),
				'contactoAgencia' => strtoupper($row['contacto']),
				'emailContacto' => $row['emailContacto'],
				'codigo' => $row['codigoProducto'],
				'producto' => $row['producto'],
				'fechaReserva' => $row['fechaReserva'],
				'operador' => strtoupper($row['usuarioReserva']),
				'fechaConfirmacion' => $row['fechaConfirmacion'],
				'timeLimit' => $row['tlAgencia'],
				//'idEstatus' => $row[17],
				'estatus' => $row['estatus'],
				'tipo' => $row['tipo'],
				'tlProveedor' => $row['tlProveedor'],
				'pasajero' => strtoupper($row['pasajero']),
				'formato' => $row['formato'],
				'fechaIn' => $row['fechaIn'],
				'fechaClx' => $row['fechaClx']
			);
		}

		return $datos;
	}

	private function verMisReserva()
	{
		$result = $this->classreserva->verTodos($this->session->userdata('id'));

		$datos = array();
		foreach ($result as $row) {
			$datos[] = array(
				'id' => $row['id_reserva'],
				'numeroReserva' => $row['numero_reserva'],
				'agencia' => strtoupper($row['cliente']),
				'contactoAgencia' => strtoupper($row['contacto']),
				'emailContacto' => $row['emailContacto'],
				'codigo' => $row['codigoProducto'],
				'producto' => $row['producto'],
				'fechaReserva' => $row['fechaReserva'],
				'operador' => strtoupper($row['usuarioReserva']),
				'fechaConfirmacion' => $row['fechaConfirmacion'],
				'timeLimit' => $row['tlAgencia'],
				//'idEstatus' => $row[17],
				'estatus' => $row['estatus'],
				'tipo' => $row['tipo'],
				'tlProveedor' => $row['tlProveedor'],
				'pasajero' => strtoupper($row['pasajero']),
				'formato' => $row['formato'],
				'fechaIn' => $row['fechaIn'],
				'fechaClx' => $row['fechaClx'],
				'reservaOnline' => $row['numero_reserva_online'],
				'tipoCalculo' => $row['tipo_calculo']
			);
		}


		return $datos;
	}

	public function ingresar()
	{


		$this->classreserva->setFechaReserva($_POST['fecha']);
		$this->classreserva->setFechaConfirmacion($_POST['fechaCR']);
		$this->classreserva->setTimeLimit(date("Y-m-d", time()));
		$this->classreserva->setTipo($_POST['tipo']);
		$this->classreserva->setFormato($_POST['formato']);
		$this->classreserva->setFechaClx($_POST['fechaClx']);
		//$this->classreserva->setExpediente($_POST['expediente']);
		$this->classreserva->setFechaInicio($_POST['fechaInicio']);
		$this->classreserva->setIdReservaOnline(0);
		$this->classreserva->setNumeroReservaOnline('000000');
		$this->classreserva->setTipoCalculo($_POST['tipoCalculo']);
		$arrayEstatus = explode("**", $_POST['estatus']);

		$this->classreserva->ingresar(
			$_POST['agenciaReserva'],
			$_POST['contactoReserva'],
			$_POST['codigoProductoReserva'],
			$_POST['productoReserva'],
			$_POST['operadoraReserva'],
			$arrayEstatus[0],
			$_POST['idPrograma']
		);
		$result = $this->classreserva->verUltimo();
		foreach ($result as $row) {
			$ultimo = $row['id_reserva'];
		}

		$this->classreserva->actualizarNumero($ultimo);
		$this->enviarMailReserva($ultimo, 'Creación de Reserva', $_POST['formato'], $_POST['operadoraReserva']);
		/* if ($_POST['expedienteSelect'] != '0') {
          $this->ingresarLineasExpediente($_POST['expedienteSelect'], $ultimo);
          } */

		$this->enviarMailReservaCircular($ultimo, $_POST['formato']);

		header('location:../lineareserva?idReserva=' . $ultimo);
	}

	public function actualizar()
	{

		$this->classreserva->setFechaReserva($_POST['fecha']);
		$this->classreserva->setFechaConfirmacion($_POST['fechaCR']);
		$this->classreserva->setTimeLimit(date("Y-m-d", time()));
		$this->classreserva->setTipo($_POST['tipo']);
		$this->classreserva->setFormato($_POST['formato']);
		$this->classreserva->setFechaInicio($_POST['fechaInicio']);
		//$this->classreserva->setIdReservaOnline($_POST['idReservaOnline']);
		// $this->classreserva->setNumeroReservaOnline($_POST['numeroReservaOnline']);

		$arrayEstatus = explode("**", $_POST['estatus']);

		$this->classreserva->setFechaClx($_POST['fechaClx']);
		// $this->classreserva->setExpediente($_POST['expediente']);
		$this->classreserva->setTipoCalculo($_POST['tipoCalculo']);

		$this->classreserva->actualizar($_POST['idReserva'], $_POST['agenciaReserva'], $_POST['contactoReserva'], $_POST['codigoProductoReserva'], $_POST['productoReserva'], $_POST['operadoraReserva'], $arrayEstatus[0]);
		$result = $this->classreserva->verUltimo();
		foreach ($result as $row) {
			$utlimo = $row['id_reserva'];
		}

		if ($arrayEstatus[1] == 'CLX') {
			$this->enviarMailReserva($_POST['idReserva'], 'Cancelación de Reserva', $_POST['formato'], $_POST['operadoraReserva']);
			$this->cancelarLineas($_POST['idReserva']);

			$sql = "delete from pagos_reserva where id_reserva=" . $_POST['idReserva'] . " and estatus='PTE'";
			$this->classdb->select($sql);
			$sql = "delete from pago_proveedor where id_reserva=" . $_POST['idReserva'] . " and estatus='PTE'";
			$this->classdb->select($sql);
		}

		/* if ($_POST['expedienteSelect'] != '0') {

          $this->classlineareserva->eliminarPorReserva((int) ($_POST['idReserva']));
          $this->ingresarTotalesReserva($_POST['idReserva'], 0);
          $this->actualizarTotalesProveedor($_POST['idReserva'], 0);


          $this->ingresarLineasExpediente($_POST['expedienteSelect'], $_POST['idReserva']);
          } */

		header('location:../reserva?id=0');
	}

	private function cancelarLineas($idReserva)
	{
		$this->classlineareserva->cancelarLineasPorReserva($idReserva);
	}

	private function enviarMailReserva($idReserva, $titulo, $formato, $operadora)
	{
		$this->load->library('email');

		$config['protocol'] = 'smtp';
		$config['mailpath'] = '/usr/sbin/sendmail';
		$config['smtp_user'] = 'reservas@eurolatina.travel';
		$config['smtp_host'] = 'mail.eurolatina.travel';
		$config['smtp_pass'] = 'Reservas001';
		$config['charset'] = 'UTF-8';
		$config['wordwrap'] = TRUE;
		$config['mailtype'] = 'html';
		$config['smtp_port'] = '25';

		$this->email->initialize($config);

		$result = $this->classreserva->verDatosMail($idReserva);
		$html = $titulo . "<br/>";
		foreach ($result as $row) {
			$html .= "Nro Reserva: " . $row['numero_reserva'] . "<br/>";
			$html .= "Estatus: " . $formato . "<br/>";
			$html .= "Operadora: " . strtoupper($row['usuario']) . "<br/>";
			$html .= 'Agencia: ' . strtoupper($row['cliente']) . "<br/>";
			$html .= 'Contacto: ' . strtoupper($row['contacto']) . "<br/>";
			$html .= 'Expediente: ' . $row['expediente'] . "<br/>";
			$html .= 'Cod Producto: ' . $row['codigo_producto_reserva'] . "<br/>";
			$html .= 'Producto: ' . $row['producto'] . "<br/>";
			$html .= 'Nro Pax: ' . $row['pax'] . "<br/>";
			$html .= 'Fecha Inicio: ' . $row['fecha_inicio'] . "<br/>";
			$html .= 'Estatus: ' . $row['estatus'];
		}


		$this->email->from('reserva@eurolatina.ec', 'Reservas');
		$this->email->to('jmartin@eurolatina.com.ec', 'pvinueza@eurolatina.com.ec', 'cperez@eurolatina.com.ec');
		$this->email->subject($titulo);
		$this->email->message($this->load->view('email_template', array('texto' => $html), true));

		//echo $html;
		$this->email->send();
	}

	private function verPorCodigo($idCodigo)
	{
		$this->load->model('classproductoreserva');
		$result = $this->classproductoreserva->verPorCodigo($idCodigo);
		$datos = array();
		foreach ($result as $row) {
			$datos[] = array(
				'id' => $row['id'],
				'producto' => $row['producto']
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
			$timeLimit = $row['tl_agencia_reserva'];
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
				'timeLimit' => $timeLimit,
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

	public function facturacioncliente()
	{

		$datos['reserva'] = $this->verReserva($_GET['idReserva']);
		$datos['estatus'] = $this->verEstatusReserva();
		$datos['totales'] = $this->verDatosFacturacionCliente($_GET['idReserva']);

		$datos['pago'] = $this->verPagosFacturaPorReserva($_GET['idReserva']);
		$datos['unico'] = $this->verUnicoPagoPosReserva($_GET['pago']);
		$datos['linea'] = $this->verLineaPorReserva($_GET['idReserva']);
		$datos['factura'] = $this->verFacturaPorReserva($_GET['idReserva']);
		$datos['giftCard'] = $this->verTotalGiftCard($_GET['idReserva']);
		$datos['total'] = $this->verTotalesTotalesFacturaPorReserva($_GET['idReserva']);
		$datos['formaPago'] = $this->formapago->verTodos();
		$datos['urlPagoTarjeta'] = $this->urlServicios . '/' . base64_encode(md5($this->token) . "_" . $_GET['idReserva'] . '_1');

		$datos['totalesPromocion'] = $this->verTotalesLineaIva0($_GET['idReserva']);
		$datos['totalesPromocionNoObjetoIva'] = $this->verTotalesLineaNoObjetoIva($_GET['idReserva']);

		$this->load->view('header');
		$this->load->view('Reserva/facturacionCliente', $datos);
		$this->load->view('footer');
	}

	private function verDatosFacturacionCliente($id)
	{
		$resultReserva = $this->classreserva->verUnico($id);
		$tipoCalculo = "internacional";
		foreach ($resultReserva as $row1) {
			$tipoCalculo = $row1['tipo_calculo'];
		}
		$result = $this->classreserva->verDatosFacturacionCliente($id);
		$datos = array();

		$porcentajeIva = $this->classconfiguracion->getIva();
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
			$proveedorExcentoIva = $row['total_proveedor_no_objeto_iva'];
			$isdExcentoIva = $row['total_isd_no_objeto_iva'];
			if ($margen > 0) {
				$porcentajeIva =  $iva / $margen;
				$porcentajeIva = round($porcentajeIva, 2);
			}
		}

		//$porcentajeIva = $this->classconfiguracion->getIva();
		if ($tipoCalculo == "internacional") {
			$total = $proveedor + $isd + $margen + $iva + $proveedorExcentoIva + $isdExcentoIva;
			$datos['tarifa0'] = $proveedor + $isd;
			$datos['tarifa1'] = $ct + $margen;
			$datos['tarifaNoObjetoIva'] = $proveedorExcentoIva + $isdExcentoIva;
		} else {
			if ($margen > 0) {
				$porcentajeIva = $iva / $margen;
			}
			$porcentajeIva = round($porcentajeIva, 2);
			$ivaBaseComisionable = $comisionable * $porcentajeIva;
			$total = $comisionable + $ivaBaseComisionable;

			$datos['tarifa0'] = 0;
			$datos['tarifa1'] = $proveedor + $isd + $ct + $margen;
			$datos['tarifaNoObjetoIva'] = 0;
		}

		$datos['totalEfectivo'] = $total;
		$datos['proveedor'] = $proveedor;
		$datos['isd'] = $isd;
		$datos['margen'] = $margen;
		$datos['iva'] = $iva;

		$datos['ivaServicio'] = round($datos['tarifa1'] * $porcentajeIva, 2);
		$datos['totalServicio'] = $datos['tarifa0'] + $datos['tarifa1'] + $datos['ivaServicio'] + $datos['tarifaNoObjetoIva'];
		$datos['comisionable'] = $comisionable;

		//$datos['totalComision'] = $comisionable - $netoAgencia;
		//$datos['totalComision'] = $comisionable - $totalComisionAgencia;

		$datos['totalComision'] = $totalComisionAgencia;

		$datos['noComisionable'] = $noComisionable;
		$datos['subtotal'] = ($datos['comisionable'] - $datos['totalComision']) + $datos['noComisionable'];

		if ($tipoCalculo == "internacional") {
			$datos['ivaTotal'] = ($datos['iva']) - $ivaAgencia;
			if ($datos['ivaTotal'] > 0) {
				$datos['ivaTotal'] = ($margen - $totalComisionAgencia) * $porcentajeIva;
			}
		} else {
			$datos['ivaTotal'] = $datos['subtotal'] * $porcentajeIva;
		}
		$datos['total'] = $datos['subtotal'] + $datos['ivaTotal'];
		//var_dump($datos);

		return $datos;
	}

	private function verEstatusReserva()
	{
		$datos = array();
		$result = $this->classestatusservicio->verTodos();
		foreach ($result as $row) {
			$datos[] = array(
				'id' => $row['id'],
				'servicio' => $row['estatus'],
				'codigo' => $row['codigo']
			);
		}

		return $datos;
	}

	private function verPagosFacturaPorReserva($idReserva)
	{
		$this->load->model('classfactura');
		$result = $this->classfactura->verPorReserva($idReserva);
		$datos = array();
		foreach ($result as $row) {
			$tkt = 'NO';
			if ($row['tkt'] == 1) {
				$tkt = 'SI';
			}
			$datos[] = array(
				'id' => $row['id'],
				'idReserva' => $row['id_reserva'],
				'fecha' => $row['fecha'],
				'monto' => $row['monto'],
				'formaPago' => $this->formapago->verUnico($row['forma_pago'])->descripcion,
				'codFormaPago' => $row['forma_pago'],
				'estatus' => $row['estatus'],
				'tkt' => $tkt,
				'codTkt' => $row['tkt']
			);
		}

		return $datos;
	}

	private function verUnicoPagoPosReserva($idPago)
	{
		$this->load->model('classfactura');
		$result = $this->classfactura->verUnico($idPago);
		$datos = array();
		$datos = array(
			'id' => '',
			'idReserva' => '',
			'fecha' => date($this->classconfiguracion->getFormatoFecha(), time()),
			'monto' => '',
			'formaPago' => '',
			'estatus' => '',
			'tkt' => 0
		);
		foreach ($result as $row) {
			$datos = array(
				'id' => $row['id'],
				'idReserva' => $row['id_reserva'],
				'fecha' => $row['fecha'],
				'monto' => $row['monto'],
				'formaPago' => $row['forma_pago'],
				'estatus' => $row['estatus'],
				'tkt' => $row['tkt']
			);
		}

		return $datos;
	}

	public function ingresarPago()
	{
		$this->load->model('classfactura');
		$this->classfactura->setFecha($_POST['fecha']);
		$this->classfactura->setMonto($_POST['monto']);
		$this->classfactura->setFormaPago($_POST['formaPago']);
		$this->classfactura->setEstatus($_POST['estatus']);
		$this->classfactura->setTkt($_POST['tkt']);
		$this->classfactura->ingresar($_POST['idReserva']);
		$this->actualizarTlAgencia($_POST['idReserva']);
		header('location:../reserva/facturacioncliente?idReserva=' . $_POST['idReserva'] . '&pago=0');
	}

	public function actualizarPago()
	{
		$this->load->model('classfactura');
		$this->classfactura->setFecha($_POST['fecha']);
		$this->classfactura->setMonto($_POST['monto']);
		$this->classfactura->setFormaPago($_POST['formaPago']);
		$this->classfactura->setEstatus($_POST['estatus']);
		$this->classfactura->setTkt($_POST['tkt']);
		$this->classfactura->actualizar($_POST['idPago']);
		$this->actualizarTlAgencia($_POST['idReserva']);

		$this->enviarCorreoUsuario($_POST['idReserva']);
		header('location:../reserva/facturacioncliente?idReserva=' . $_POST['idReserva'] . '&pago=0');
	}

	public function eliminarPago()
	{
		$this->load->model('classfactura');
		$this->classfactura->eliminar($_GET['pago']);
		header('location:../reserva/facturacioncliente?idReserva=' . $_GET['idReserva'] . '&pago=0');
	}

	private function verLineaPorReserva($idReserva, $cotizacion = '0')
	{
		$this->load->model('classlineareserva');
		$result = $this->classlineareserva->verTotalesFacturaPorReserva((int) ($idReserva), $cotizacion);
		$datos = array();

		foreach ($result as $row) {
			$datos[] = array(
				'id' => $row['id'],
				'tipoServicio' => strtoupper($row['tipo_servicio']),
				'servicio' => strtoupper($row['servicio']),
				'ciudadIn' => strtoupper($row['ciudad_in']),
				'fechaIn' => $row['fecha_in'],
				'ciudadOut' => strtoupper($row['ciudad_out']),
				'fechaOut' => $row['fecha_out'],
				'noComisionable' => $row['valores_no_comisionables'],
				'comisionable' => $row['valores_comisionables'],
				'comisionAgencia' => (float) ($row['comision_agencia']) * 100,
				'netoAgencia' => $row['neto_agencia'],
				'giftCard' => $row['giftcard'],
				'estadoGiftCard' => $row['estado_giftcard'],
				'precioTotal' => $row['precio_total'],
				'efCh' => $row['precio_ef_ch'],
				'estatus' => $row['estatus_servicio']
			);
		}
		return $datos;
	}

	private function verTotalesTotalesFacturaPorReserva($idReserva)
	{
		$this->load->model('classlineareserva');
		$result = $this->classlineareserva->verTotalesTotalesFacturaPorReserva((int) ($idReserva));
		$datos = array();

		foreach ($result as $row) {
			$datos['noComi'] = $row['valores_no_comisionables'];
			$datos['comi'] = $row['valores_comisionables'];
			$datos['comision'] = $row['comision_agencia'];
			$datos['neto'] = $row['neto_agencia'];
			$datos['gift'] = $row['giftcard'];
		}



		return $datos;
	}

	private function actualizarTlAgencia($idReserva)
	{
		$result = $this->classreserva->verTlAgencia($idReserva);

		foreach ($result as $row) {
			$tl = $row['fecha'];
		}
		$this->classreserva->actualizarTlAgencia($idReserva, $tl);
	}

	public function ingresarFactura()
	{
		$fecha = $_POST['fecha'];
		$this->classreserva->ingresarFactura($_POST['idReserva'], $fecha, $_POST['tipo'], $_POST['nFactura'], $_POST['tarifa0'], $_POST['tarifa12'], $_POST['importe'], $_POST['estatus'], $_POST['iva'], $_POST['tarifaNoObjetoIva']);
		echo '';
	}

	public function actualizarFactura()
	{
		$fecha = $_POST['fecha'];
		$this->classreserva->actualizarFactura($_POST['id'], $fecha, $_POST['tipo'], $_POST['nFactura'], $_POST['tarifa0'], $_POST['tarifa12'], $_POST['importe'], $_POST['estatus'], $_POST['iva'], $_POST['tarifaNoObjetoIva']);
		echo '';
	}

	public function eliminarFactura()
	{
		$this->classreserva->eliminarFactura($_POST['id']);
		echo '';
	}

	public function verFacturaPorReserva($idReserva)
	{
		$result = $this->classreserva->verFacturaPorReserva($idReserva);
		$datos = array();
		foreach ($result as $row) {
			$pathXml = $this->config->item('urlFacturacion') . $row['path'];
			$pathPdf = str_replace(".xml", ".pdf", $pathXml);
			$pathPdf = str_replace("Autorizados", "Pdf", $pathPdf);

			$datos[] = array(
				'id' => $row['id'],
				'idReserva' => $row['id_reserva'],
				'fecha' => $row['fecha'],
				'tipo' => $row['tipo'],
				'nFactura' => $row['numero_factura'],
				'tarifa0' => $row['tarifa0'],
				'tarifa12' => $row['tarifa12'],
				'iva' => $row['iva'],
				'importe' => $row['importe'],
				'estatus' => $row['estatus'],
				'tarifaNoObjetoIva' => $row['tarifa_no_objeto_iva'],
				'pathXml' => $pathXml,
				'pathPdf' => $pathPdf,
			);
		}

		return $datos;
	}

	public function estatusTotales()
	{
		$this->load->model('classusuario');
		$result = $this->classusuario->verTodosConReserva();
		foreach ($result as $row) {
			$arrayUsuario[] = array(
				'id' => $row['id_usuario'],
				'usuario' => $row['nombre_usuario']
			);
		}

		$estatusUsuario = array();
		foreach ($arrayUsuario as $arr) {
			if ($arr['id'] != 1) {
				$datos = $this->verEstatusTotalesPorUsuario($arr['id']);
				$estatusUsuario[] = array(
					'usuario' => $arr['usuario'],
					'id' => $arr['id'],
					'datos' => $datos
				);
			}
		}
		$header['controller'] = "reserva";
		$datos['datos'] = $this->verEstatusTotalesPorUsuario($this->session->userdata('id'));
		if ($this->session->userdata('rol') == 'superAdministrador') {
			$datos['usuarios'] = $estatusUsuario;
		} else {
			$datos['usuarios'] = array();
		}
		$this->load->view('header', $header);
		$this->load->view('Reserva/estatusTotales', $datos);
		$this->load->view('footer');
	}

	private function verEstatusTotalesPorUsuario($idUs)
	{

		$result = $this->classreserva->verEstatusTotalesPorUsuario($idUs);
		$datos = array();
		foreach ($result as $row) {
			$datos[] = array(
				'idEstatus' => $row['id'],
				'estatus' => strtoupper($row['codigo']),
				'ctz' => $row['total_cotizacion'],
				'rsv' => $row['total_reserva']
			);
		}

		return $datos;
	}

	private function verTotalGiftCard($idReserva)
	{
		$result = $this->classreserva->verTotalGiftCard($idReserva);
		$suma = 0;
		foreach ($result as $row) {
			$suma = $row['total'];
		}
		return $suma;
	}

	private function roomingList($idResserva = '0')
	{
		$this->load->model('classpasajero');
		$result = $this->classpasajero->verTodosPorReserva($idResserva);
		$datos = array();
		foreach ($result as $row) {
			$datos[] = array(
				'id' => $row['id'],
				'idReserva' => $row['id_reserva'],
				'cedula' => $row['cedula'],
				'nombre' => utf8_decode($row['nombre']),
				'apellido' => utf8_decode($row['apellido']),
				'tipoPax' => $row['tipo_pax'],
				'principal' => $row['principal'],
				'habitacion' => $row['habitacion'],
				'observacion' => $row['observaciones']
			);
		}

		return $datos;
	}

	private function totalesPorPax($idReserva)
	{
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
				case 'agen':
					$habitacion = 'AGEN';
					break;
				case 'dis':
					$habitacion = 'DIS';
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

	private function totalesPorPaxCotizacion($idReserva, $cotizacion)
	{
		$result = $this->classreserva->verTotalesCotizacion($idReserva, $cotizacion);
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

	private function totalesPorHabitacionPorReserva($idReserva, $cotizacion)
	{
		$this->load->model('classlineareserva');
		$result = $this->classlineareserva->totalesPorHabitacionPorReserva($idReserva, $cotizacion);
		$datos = array();
		foreach ($result as $row) {
			$datos = array(
				'twn' => $row['twn'],
				'sgl' => $row['sgl'],
				'tpl' => $row['tpl'],
				'cuad' => $row['cuad'],
				'chd' => $row['chd'],
				'edad3' => $row['3Edad']
			);
		}

		return $datos;
	}

	public function cambiarEstadoGift()
	{
		$this->load->model('classlineareserva');
		$this->classlineareserva->cambiarEstadoGift($_POST['id'], $_POST['estado']);
		echo '';
	}

	public function reservaPaquete()
	{
		$this->load->library('PdfClass');
		$datosReserva = $this->verReserva($_GET['idReserva']);

		$rooming = $this->roomingList($_GET['idReserva']);
		$totalesPax = $this->totalesPorPax($_GET['idReserva']);
		$linea = $this->verLineaPorReserva($_GET['idReserva']);

		$servicios = $this->verDatosFacturacionCliente($_GET['idReserva']);
		$pagos = $this->verPagosFacturaPorReserva($_GET['idReserva']);
		$totalHabitacion = $this->totalesPorHabitacionPorReserva($_GET['idReserva'], 0);

		$factura = $this->verDatosFacturacionCliente($_GET['idReserva']);
		$gift = $this->verTotalGiftCard($_GET['idReserva']);
		$observacion = $this->verObservacionesReserva($_GET['idReserva']);

		$detalle = $this->classreserva->verDetalle($_GET['idReserva']);

		$sql = "select * from contacto where id_contacto=" . $datosReserva['idContactoAgencia'];

		$result = $this->classdb->select($sql);
		$usuario = '--';
		$password = '--';
		foreach ($result as $row) {
			$usuario = $row['usuario'];
			$password = $row['password'];
		}
		if ($usuario == '') {
			$usuario = '--';
		}
		if ($password == '') {
			$password = '--';
		}


		$datos = array(
			'idReserva' => $datosReserva['id'],
			'usuario' => $usuario,
			'password' => $password,
			'idAgencia' => $datosReserva['idAgencia'],
		);

		$datosPdf = array(
			'datosReserva' => $datosReserva,
			'rooming' => $rooming,
			'totalesPax' => $totalesPax,
			'linea' => $linea,
			'servicios' => $servicios,
			'factura' => $factura,
			'pagos' => $pagos,
			'observacion' => $observacion,
			'urlPagoTarjeta' => $this->urlServicios . '/' . base64_encode(md5($this->token) . "_" . $_GET['idReserva'] . "_1"),
		);

		$html = $this->load->view('Reserva/reservaPaquetePdf', $datosPdf, true);
		$nombre = "RSV-" . $_GET['idReserva'] . ".pdf";

		$this->pdfclass->index($html, $nombre);

		/* $dompdf = new DOMPDF();
          $dompdf->load_html($html);
          $dompdf->render();
          $dompdf->stream("Reserva" . $datosReserva['numeroReserva'] . ".pdf"); */
	}

	public function reservaPaqueteDesglose()
	{
		$this->load->library('PdfClass');
		$datosReserva = $this->verReserva($_GET['idReserva']);
		$rooming = $this->roomingList($_GET['idReserva']);
		$totalesPax = $this->totalesPorPax($_GET['idReserva']);
		$linea = $this->verLineaPorReserva($_GET['idReserva'], 0);
		$servicios = $this->verDatosFacturacionCliente($_GET['idReserva']);
		$pagos = $this->verPagosFacturaPorReserva($_GET['idReserva']);
		$factura = $this->verDatosFacturacionCliente($_GET['idReserva']);
		$gift = $this->verTotalGiftCard($_GET['idReserva']);
		$observacion = $this->verObservacionesReserva($_GET['idReserva']);

		$sql = "select * from contacto where id_contacto=" . $datosReserva['idContactoAgencia'];

		$result = $this->classdb->select($sql);
		$usuario = '--';
		$password = '--';
		foreach ($result as $row) {
			$usuario = $row['usuario'];
			$password = $row['password'];
		}
		if ($usuario == '') {
			$usuario = '--';
		}
		if ($password = '') {
			$password = '--';
		}

		$datos = array(
			'usuario' => $usuario,
			'password' => $password,
			'idAgencia' => $datosReserva['idAgencia'],
		);

		$datosPdf = array(
			'datosReserva' => $datosReserva,
			'rooming' => $rooming,
			'totalesPax' => $totalesPax,
			'linea' => $linea,
			'servicios' => $servicios,
			'factura' => $factura,
			'pagos' => $pagos,
			'observacion' => $observacion,
			'urlPagoTarjeta' => $this->urlServicios . '/' . base64_encode(md5($this->token) . "_" . $_GET['idReserva'] . "_1"),
		);

		$html = $this->load->view('Reserva/reservaDesglosePdf', $datosPdf, true);
		$nombre = "RSV-DESGLOSE-" . $_GET['idReserva'] . ".pdf";

		$this->pdfclass->index($html, $nombre);

		/* $dompdf = new DOMPDF();
          $dompdf->load_html($html);
          $dompdf->render();
          $dompdf->stream("ReservaDesglose" . $datosReserva['numeroReserva'] . ".pdf"); */
	}

	private function verObservacionesReserva($id = '0')
	{
		$this->load->model('classobservacion');
		$result = $this->classobservacion->verTodosPorReservaReporte($id);
		$datos = array();
		foreach ($result as $row) {
			$datos[] = array(
				'id' => $row['id'],
				'fecha' => $row['fecha'],
				'tipo' => $row['tipo'],
				'observacion' => utf8_decode($row['observacion'])
			);
		}
		return $datos;
	}

	public function cotizacionPaquete()
	{
		$this->load->library('PDF');
		$datosReserva = $this->verReserva($_GET['idReserva']);
		$rooming = $this->roomingList($_GET['idReserva']);
		$totalesPax = $this->totalesPorPaxCotizacion($_GET['idReserva'], $_GET['numeroCotizacion']);
		$linea = $this->verLineaPorReserva($_GET['idReserva'], $_GET['numeroCotizacion']);
		$detalle = $this->classreserva->verDetalle($_GET['idReserva']);
		/* var_dump($totalesPax);
          die();
         * 
         */


		$servicios = $this->verDatosFacturacionCliente($_GET['idReserva']);
		$pagos = $this->verPagosFacturaPorReserva($_GET['idReserva']);
		$totalHabitacion = $this->totalesPorHabitacionPorReserva($_GET['idReserva'], 0);

		$factura = $this->verDatosFacturacionCliente($_GET['idReserva']);
		$gift = $this->verTotalGiftCard($_GET['idReserva']);
		$observacion = $this->verObservacionesReserva($_GET['idReserva']);

		$detalle = $this->classreserva->verDetalle($_GET['idReserva']);

		$html = '<style>
            td{
                padding-left: 5px;
                padding-right: 5px;     
            }
            table{
                border-collapse: collapse;
            }
            .color1{
                background-color: #cbe6eb;     
            }
            .color2{
                background-color: #e3e5e5;     
            }
        
        </style>';

		$html .= '<div><img src="imagenes/logoweb.gif"><div align="center"><h2>COTIZACION</h2></div>';
		$html .= '<div>
    <table width="100%" style="border-collapse:collapse;" border="1">
        <tr>
            <td>Nro Cotización: ' . $datosReserva['numeroReserva'] . '</td>
            <td>Operadora: ' . strtoupper($datosReserva['operador']) . '</td>
        </tr>
        <tr>
            <td>Fecha Cotización: ' . $datosReserva['fechaReserva'] . '</td>
            <td>Agencia: ' . strtoupper($datosReserva['agencia']) . '</td>
        </tr>
        <tr>
            <td>Total Pax: ' . $datosReserva['pax'] . '</td>
            <td>Contacto Agencia: ' . strtoupper($datosReserva['contactoAgencia']) . '</td>
        </tr>       
    </table>
</div>';
		/*
          $html.='<div><h3>ROOMINGLIST</h3>
          <table width = "100%" border = "1">
          <thead>
          <tr>
          <th>Cédula</th>
          <th>Nombre</th>
          <th>Apellido</th>
          <th>Tipo PAX</th>
          <th>Habitación</th>
          </tr>
          </thead>';
          $html.='<tbody>';
          $i = 0;
          foreach ($rooming as $room) {
          if ($i % 2 == 0) {
          $html.='<tr class="color2">';
          } else {
          $html.='<tr class="color1">';
          }
          $html.='<td>' . $room['cedula'] . '</td>';
          $html.='<td>' . $room['nombre'] . '</td>';
          $html.='<td>' . $room['apellido'] . '</td>';
          $html.='<td>' . $room['tipoPax'] . '</td>';
          $html.='<td>' . $room['habitacion'] . '</td>';
          $html.='</tr>';
          $i++;
          }
          $html.='</tbody></table></div>';
         */
		$html .= '<div><h3>PRECIOS POR PAX</h3>';
		$html .= '<table border="1" width="100%">';
		$html .= '<thead>';
		$html .= '<tr>';
		$html .= '<th>Tipo Habitación</th>';
		$html .= '<th>Precio Total</th>';
		$html .= '<th>Promoción Efectivo Cheque</th>';
		$html .= '<th>Precio Comisionable</th>';
		$html .= '</tr>';
		$html .= '<tbody>';
		$i = 0;
		foreach ($totalesPax as $total) {
			if ($total['totalPax'] != 0 && $total['efectivo'] != 0) {
				if ($i % 2 == 0) {
					$html .= '<tr class="color2">';
				} else {
					$html .= '<tr class="color1">';
				}
				$html .= '<td>' . $total['habitacion'] . '</td>';
				$html .= '<td>' . $total['totalPax'] . '</td>';
				$html .= '<td>' . $total['efectivo'] . '</td>';
				$html .= '<td>' . ($total['precio'] + $total['margen']) . '</td>';

				$html .= '</tr>';
				$i++;
			}
		}
		$html .= '</tbody></table></div>';

		$html .= '<div><h3>Servicios</h3>';
		$html .= '<table width="100%" border="1" style="font-size:10px; border-collapse: collapse;">';
		$html .= '<thead>';
		$html .= '<tr>';
		$html .= '<th>Estatus</th>';
		$html .= '<th>Tipo SVC</th>';
		$html .= '<th>Servicio</th>';
		$html .= '<th>Ciudad IN</th>';
		$html .= '<th>Fecha IN</th>';
		$html .= '<th>Ciudad OUT</th>';
		$html .= '<th>Fecha OUT</th>';
		/* $html.='<th>Total</th>';
          $html.='<th>EF/CH</th>';
          $html.='<th>No Comisionables</th>';
          $html.='<th>Comisionables</th>';
          $html.='<th>Comisión Agencia</th>';
          $html.='<th>Neto Agencia</th>';
          $html.='<th>Gift</th>'; */
		$html .= '</tr></thead>';
		$html .= '<tbody>';

		$totalTotal = 0;
		$totalEfec = 0;
		$totalNoComi = 0;
		$totalComi = 0;
		$totalComiAgen = 0;
		$totalNetoAgen = 0;
		$totalGift = 0;
		$i = 0;
		foreach ($linea as $lin) {
			$totalEfec += $lin['efCh'];
			$totalTotal += $lin['precioTotal'];
			$totalNoComi += $lin['noComisionable'];
			$totalComi += $lin['comisionable'];
			$totalComiAgen += $lin['comisionAgencia'];
			$totalNetoAgen += $lin['netoAgencia'];
			$totalGift += $lin['giftCard'];
			if ($i % 2 == 0) {
				$html .= '<tr class="color2">';
			} else {
				$html .= '<tr class="color1">';
			}
			$html .= '<td>' . $lin['estatus'] . '</td>';
			$html .= '<td>' . $lin['tipoServicio'] . '</td>';
			$html .= '<td>' . $lin['servicio'] . '</td>';
			$html .= '<td>' . $lin['ciudadIn'] . '</td>';
			$html .= '<td>' . $lin['fechaIn'] . '</td>';
			$html .= '<td>' . $lin['ciudadOut'] . '</td>';
			$html .= '<td>' . $lin['fechaOut'] . '</td>';
			/* $html.='<td>' . $lin['precioTotal'] . '</td>';
              $html.='<td>' . $lin['efCh'] . '</td>';
              $html.='<td>' . $lin['noComisionable'] . '</td>';
              $html.='<td>' . $lin['comisionable'] . '</td>';
              $html.='<td>' . $lin['comisionAgencia'] . '</td>';
              $html.='<td>' . $lin['netoAgencia'] . '</td>';
              $html.='<td>' . $lin['giftCard'] . '</td>'; */
			$html .= '</tr>';
			$i++;
		}
		$html .= '</tbody>';
		/* $html.='<tfoot><tr>';
          $html.='<td colspan="5" align="right">Total</td>';
          $html.='<td>' . $totalTotal . '</td>';
          $html.='<td>' . $totalEfec . '</td>';
          $html.='<td>' . $totalNoComi . '</td>';
          $html.='<td>' . $totalComi . '</td>';
          $html.='<td>' . $totalComiAgen . '</td>';
          $html.='<td>' . $totalNetoAgen . '</td>';
          $html.='<td>' . $totalGift . '</td>';
          $html.='</tr>';
          $html.='</tfoot>'; */
		$html .= '</table></div>';

		/*

          $html.='<div style="float:left"><h3>PRECIO TOTAL DE LOS SERVICIOS</h3>';
          $html.='<table width="100%" border="1">';
          $html.='<thead>';
          $html.='<tr>';
          $html.='<th>Tarifa "0"</th>';
          $html.='<th>Tarifa "12"</th>';
          $html.='<th>IVA TOTAL</th>';
          $html.='<th>TOTAL</th>';
          $html.='</thead>';
          $html.='<tbody>';
          $html.='<tr class="color1">';
          $html.='<td>' . $servicios['tarifa0'] . '</td>';
          $html.='<td>' . $servicios['tarifa1'] . '</td>';
          $html.='<td>' . $servicios['ivaServicio'] . '</td>';
          $html.='<td>' . $servicios['totalServicio'] . '</td>';
          $html.='</tr>';
          $html.='<tr class="color2">';
          $html.='<td colspan="3">PROMOCIÓN EN EFECTIVO CHEQUE</td>';
          $html.='<td>' . $servicios['totalEfectivo'] . '</td>';
          $html.='</tr>';
          $html.='</tbody></table></div>';

          $html.='<div style="float:right"><h3>FACTURACIÓN</h3>';
          $html.='<table border="1" width="100%">';
          $html.='<tbody>';
          $html.='<tr class="color1"><td>Valores Comisionables</td><td>' . $factura['comisionable'] . '</td></tr>';
          $html.='<tr class="color2"><td>Total Comisión</td><td>' . $factura['totalComision'] . '</td></tr>';
          $html.='<tr class="color1"><td>Valores No Comisionables</td><td>' . $factura['noComisionable'] . '</td></tr>';
          $html.='<tr class="color2"><td>Sub Total</td><td>' . $factura['subtotal'] . '</td></tr>';
          $html.='<tr class="color1"><td>IVA</td><td>' . $factura['ivaTotal'] . '</td></tr>';
          $html.='<tr class="color2"><td>Total Factura</td><td>' . $factura['total'] . '</td></tr>';
          $html.='<tr class="color1"><td>Total Gift Card</td><td>' . $gift . '</td></tr>';
          $html.='</tbody></table></div>';

          $html.= '<div style="clear:both;"></div>';

          $html.='<div><h3>PAGOS</h3>';
          $html.='<table width="100%" border="1">';
          $html.='<thead>';
          $html.='<tr>';
          $html.='<th>Fecha</th>';
          $html.='<th>Abono</th>';
          $html.='<th>Forma de Pago</th>';
          $html.='<th>Estatus</th>';
          $html.='</tr></thead><tbody>';
          $i = 0;
          foreach ($pagos as $pag) {
          if ($i % 2 == 0) {
          $html.='<tr class="color2">';
          } else {
          $html.='<tr class="color1">';
          }
          $html.='<td>' . $pag['fecha'] . '</td>';
          $html.='<td>' . $pag['monto'] . '</td>';
          $html.='<td>' . $pag['formaPago'] . '</td>';
          $html.='<td>' . $pag['estatus'] . '</td>';
          $html.='</tr>';
          $i++;
          }
          $html.='</tbody></table></div>';
         */
		$html .= '<div><h3>OBSERVACIONES</h3>';
		$html .= '<table width="100%" border="1">';

		foreach ($observacion as $ob) {
			$html .= '<div>' . $ob['fecha'] . '.- ' . utf8_encode($ob['observacion']) . "</div>";
			// $this->fpdf->Ln($salto);
		}
		$html .= '</div>';
		/*
          $html.='<div><h3>DETALLES</h3>';
          $html.='<div>' . $detalle . '</div>';
         */



		$dompdf = new DOMPDF();
		$dompdf->load_html($html);
		$dompdf->render();
		$dompdf->stream("Cotizacion" . $datosReserva['numeroReserva'] . ".pdf");
	}

	public function cotizacionPaqueteDesglose()
	{

		$this->load->library('PDF');
		$datosReserva = $this->verReserva($_GET['idReserva']);
		$rooming = $this->roomingList($_GET['idReserva']);
		$totalesPax = $this->totalesPorPaxCotizacion($_GET['idReserva'], $_GET['numeroCotizacion']);
		$linea = $this->verLineaPorReserva($_GET['idReserva'], $_GET['numeroCotizacion']);
		$servicios = $this->verDatosFacturacionCliente($_GET['idReserva']);
		$pagos = $this->verPagosFacturaPorReserva($_GET['idReserva']);
		$factura = $this->verDatosFacturacionCliente($_GET['idReserva']);
		$gift = $this->verTotalGiftCard($_GET['idReserva']);
		$observacion = $this->verObservacionesReserva($_GET['idReserva']);

		$html = '<style>
            td{
                padding-left: 5px;
                padding-right: 5px;     
            }
            table{
                border-collapse: collapse;
            }
            .color1{
                background-color: #cbe6eb;     
            }
            .color2{
                background-color: #e3e5e5;     
            }
        
        </style>';

		$html .= '<div><img src="imagenes/logoweb.gif"></div><div align="center"><h2>COTIZACION DESGLOSE</h2></div>';
		$html .= '<div>
    <table width="100%" border="1">
        <tr>
            <td>Nro Cotización: ' . $datosReserva['numeroReserva'] . '</td>
            <td>Operadora: ' . strtoupper($datosReserva['operador']) . '</td>
        </tr>
        <tr>
            <td>Fecha Cotización: ' . $datosReserva['fechaReserva'] . '</td>
            <td>Agencia: ' . strtoupper($datosReserva['agencia']) . '</td>
        </tr>
        <tr>
            <td>Total Pax: ' . $datosReserva['pax'] . '</td>
            <td>Contacto Agencia: ' . strtoupper($datosReserva['contactoAgencia']) . '</td>
        </tr>       
    </table>
</div>';
		/*
          $html.='<div><h3>ROOMINGLIST</h3>
          <table width = "100%" border = "1">
          <thead>
          <tr>
          <th>Cédula</th>
          <th>Nombre</th>
          <th>Apellido</th>
          <th>Tipo PAX</th>
          <th>Habitación</th>
          </tr>
          </thead>';
          $html.='<tbody>';
          $i = 0;
          foreach ($rooming as $room) {
          if ($i % 2 == 0) {
          $html.='<tr class="color2">';
          } else {
          $html.='<tr class="color1">';
          }
          $html.='<td>' . $room['cedula'] . '</td>';
          $html.='<td>' . $room['nombre'] . '</td>';
          $html.='<td>' . $room['apellido'] . '</td>';
          $html.='<td>' . $room['tipoPax'] . '</td>';
          $html.='<td>' . $room['habitacion'] . '</td>';
          $html.='</tr>';
          $i++;
          }
          $html.='</tbody></table></div>';

         */
		$html .= '<div><h3>PRECIOS POR PAX</h3>';
		$html .= '<table border="1" width="100%">';
		$html .= '<thead>';
		$html .= '<tr>';
		$html .= '<th>Tipo Habitación</th>';
		$html .= '<th>Precio Total</th>';
		$html .= '<th>Promoción Efectivo Cheque</th>';
		$html .= '<th>Precio Comisionable</th>';
		$html .= '</tr>';
		$html .= '<tbody>';
		$i = 0;
		foreach ($totalesPax as $total) {
			if ($total['totalPax'] != 0 && $total['efectivo'] != 0) {
				if ($i % 2 == 0) {
					$html .= '<tr class="color2">';
				} else {
					$html .= '<tr class="color1">';
				}
				$html .= '<td>' . $total['habitacion'] . '</td>';
				$html .= '<td>' . $total['totalPax'] . '</td>';
				$html .= '<td>' . $total['efectivo'] . '</td>';
				$html .= '<td>' . ($total['precio'] + $total['margen']) . '</td>';

				$html .= '</tr>';
				$i++;
			}
		}
		$html .= '</tbody></table></div>';

		$html .= '<div><h3>SERVICIOS</h3>';
		$html .= '<table width="100%" border="1" style="font-size:10px; border-collapse: collapse;">';
		$html .= '<thead>';
		$html .= '<tr>';
		$html .= '<th>Estatus</th>';
		$html .= '<th>Tipo SVC</th>';
		$html .= '<th>Servicio</th>';
		$html .= '<th>Ciudad IN</th>';
		$html .= '<th>Fecha IN</th>';
		$html .= '<th>Ciudad OUT</th>';
		$html .= '<th>Fecha OUT</th>';
		$html .= '<th>Total</th>';
		$html .= '<th>EF/CH</th>';
		$html .= '<th>No Comisionables</th>';
		$html .= '<th>Comisionables</th>';
		$html .= '<th>Comisión Agencia</th>';
		$html .= '<th>Neto Agencia</th>';
		$html .= '<th>Gift</th>';
		$html .= '</tr></thead>';
		$html .= '<tbody>';

		$totalTotal = 0;
		$totalEfec = 0;
		$totalNoComi = 0;
		$totalComi = 0;
		$totalComiAgen = 0;
		$totalNetoAgen = 0;
		$totalGift = 0;
		$i = 0;
		foreach ($linea as $lin) {
			$totalTotal += $lin['precioTotal'];
			$totalEfec += $lin['efCh'];
			$totalNoComi += $lin['noComisionable'];
			$totalComi += $lin['comisionable'];
			$totalComiAgen += $lin['comisionAgencia'];
			$totalNetoAgen += $lin['netoAgencia'];
			$totalGift += $lin['giftCard'];
			if ($i % 2 == 0) {
				$html .= '<tr class="color2">';
			} else {
				$html .= '<tr class="color1">';
			}
			$html .= '<td>' . $lin['estatus'] . '</td>';
			$html .= '<td>' . $lin['tipoServicio'] . '</td>';
			$html .= '<td>' . $lin['servicio'] . '</td>';
			$html .= '<td>' . $lin['ciudadIn'] . '</td>';
			$html .= '<td>' . $lin['fechaIn'] . '</td>';
			$html .= '<td>' . $lin['ciudadOut'] . '</td>';
			$html .= '<td>' . $lin['fechaOut'] . '</td>';
			$html .= '<td>' . $lin['precioTotal'] . '</td>';
			$html .= '<td>' . $lin['efCh'] . '</td>';
			$html .= '<td>' . $lin['noComisionable'] . '</td>';
			$html .= '<td>' . $lin['comisionable'] . '</td>';
			$html .= '<td>' . $lin['comisionAgencia'] . '</td>';
			$html .= '<td>' . $lin['netoAgencia'] . '</td>';
			//  $html .= '<td>' . $lin['giftCard'] . '</td>';
			$html .= '</tr>';
			$i++;
		}
		$html .= '</tbody><tfoot><tr>';
		$html .= '<td colspan="7" align="right">Total</td>';
		$html .= '<td>' . $totalTotal . '</td>';
		$html .= '<td>' . $totalEfec . '</td>';
		$html .= '<td>' . $totalNoComi . '</td>';
		$html .= '<td>' . $totalComi . '</td>';
		//$html.='<td>' . $totalComiAgen . '</td>';
		$html .= '<td></td>';
		$html .= '<td>' . $totalNetoAgen . '</td>';
		//$html .= '<td>' . $totalGift . '</td>';
		$html .= '</tr>';
		$html .= '</tfoot></table></div>';

		/*
          $html.='<div style="float:left"><h3>PRECIO TOTAL DE LOS SERVICIOS</h3>';
          $html.='<table width="100%" border="1">';
          $html.='<thead>';
          $html.='<tr>';
          $html.='<th>Tarifa "0"</th>';
          $html.='<th>Tarifa "12"</th>';
          $html.='<th>IVA TOTAL</th>';
          $html.='<th>TOTAL</th>';
          $html.='</thead>';
          $html.='<tbody>';
          $html.='<tr class="color1">';
          $html.='<td>' . $servicios['tarifa0'] . '</td>';
          $html.='<td>' . $servicios['tarifa1'] . '</td>';
          $html.='<td>' . $servicios['ivaServicio'] . '</td>';
          $html.='<td>' . $servicios['totalServicio'] . '</td>';
          $html.='</tr>';
          $html.='<tr class="color2">';
          $html.='<td colspan="3">PROMOCIÓN EN EFECTIVO CHEQUE</td>';
          $html.='<td>' . $servicios['totalEfectivo'] . '</td>';
          $html.='</tr>';
          $html.='</tbody></table></div>';

          $html.='<div style="float:right"><h3>FACTURACIÓN</h3>';
          $html.='<table border="1" width="100%">';
          $html.='<tbody>';
          $html.='<tr class="color1"><td>Valores Comisionables</td><td>' . $factura['comisionable'] . '</td></tr>';
          $html.='<tr class="color2"><td>Total Comisión</td><td>' . $factura['totalComision'] . '</td></tr>';
          $html.='<tr class="color1"><td>Valores No Comisionables</td><td>' . $factura['noComisionable'] . '</td></tr>';
          $html.='<tr class="color2"><td>Sub Total</td><td>' . $factura['subtotal'] . '</td></tr>';
          $html.='<tr class="color1"><td>IVA</td><td>' . $factura['ivaTotal'] . '</td></tr>';
          $html.='<tr class="color2"><td>Total Factura</td><td>' . $factura['total'] . '</td></tr>';
          $html.='<tr class="color1"><td>Total Gift Card</td><td>' . $gift . '</td></tr>';
          $html.='</tbody></table></div>';

          $html.= '<div style="clear:both;"></div>';

          $html.='<div><h3>PAGOS</h3>';
          $html.='<table width="100%" border="1">';
          $html.='<thead>';
          $html.='<tr>';
          $html.='<th>Fecha</th>';
          $html.='<th>Abono</th>';
          $html.='<th>Forma de Pago</th>';
          $html.='<th>Estatus</th>';
          $html.='</tr></thead><tbody>';
          $i = 0;
          foreach ($pagos as $pag) {
          if ($i % 2 == 0) {
          $html.='<tr class="color2">';
          } else {
          $html.='<tr class="color1">';
          }
          $html.='<td>' . $pag['fecha'] . '</td>';
          $html.='<td>' . $pag['monto'] . '</td>';
          $html.='<td>' . $pag['formaPago'] . '</td>';
          $html.='<td>' . $pag['estatus'] . '</td>';
          $html.='</tr>';
          $i++;
          }
          $html.='</tbody></table></div>';
         */
		$html .= '<div><h3>OBSERVACIONES</h3>';
		$html .= '<table width="100%" border="1">';

		foreach ($observacion as $ob) {
			$html .= '<div>' . $ob['fecha'] . '.- ' . utf8_encode($ob['observacion']) . "</div>";
			// $this->fpdf->Ln($salto);
		}
		$html .= '</div>';
		/*
          $html.='<div><h3>DETALLES</h3>';
          $html.='<div>' . $detalle . '</div>';
         */
		$dompdf = new DOMPDF();
		$dompdf->load_html($html);
		$dompdf->render();
		$dompdf->stream("CotizacionDesglose" . $datosReserva['numeroReserva'] . ".pdf");
	}

	public function detalle()
	{
		$datos['reserva'] = $this->verReserva($_GET['idReserva']);
		$datos['detalle'] = $this->classreserva->verDetalle($_GET['idReserva']);

		$this->load->view('header');
		$this->load->view('Reserva/detalle', $datos);
		$this->load->view('footer');
	}

	public function ingresarDetalle()
	{
		$this->classreserva->ingresarDetalle($_POST['idReserva'], base64_decode($_POST['detalle']));
		redirect(base_url() . index_page() . 'lineareserva?idReserva=' . $_POST['idReserva']);
	}

	public function cotizacionPaqueteDOC()
	{

		$datosReserva = $this->verReserva($_GET['idReserva']);

		$rooming = $this->roomingList($_GET['idReserva']);
		$totalesPax = $this->totalesPorPaxCotizacion($_GET['idReserva'], $_GET['numeroCotizacion']);
		$linea = $this->verLineaPorReserva($_GET['idReserva'], $_GET['numeroCotizacion']);

		$servicios = $this->verDatosFacturacionCliente($_GET['idReserva']);
		$pagos = $this->verPagosFacturaPorReserva($_GET['idReserva']);
		$totalHabitacion = $this->totalesPorHabitacionPorReserva($_GET['idReserva'], 0);

		$factura = $this->verDatosFacturacionCliente($_GET['idReserva']);
		$gift = $this->verTotalGiftCard($_GET['idReserva']);
		$observacion = $this->verObservacionesReserva($_GET['idReserva']);

		$detalle = $this->classreserva->verDetalle($_GET['idReserva']);

		$html = '<html>
    <head>
        <title></title>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"><style>
            td{
                padding-left: 5px;
                padding-right: 5px;     
            }
            table{
                border-collapse: collapse;
            }
            .color1{
                background-color: #cbe6eb;     
            }
            .color2{
                background-color: #e3e5e5;     
            }
        
        </style>';

		if ($datosReserva['logo'] == '') {
			$html .= '<div><img src="' . base_url() . 'imagenes/logoweb.gif"><div align="center"><h2>COTIZACION</h2></div>';
		} else {
			$html .= '<div><img src="https://circulares.eurolatina.travel/' . $datosReserva['logo'] . '" width="150px"><div align="center"><h2>COTIZACION</h2></div>';
		}
		$html .= '<div>
    <table width="100%" style="border-collapse:collapse;" border="1">
        <tr>
            <td>Nro Cotización: ' . $datosReserva['numeroReserva'] . '</td>
            <td>Operadora: ' . strtoupper($datosReserva['operador']) . '</td>
        </tr>
        <tr>
            <td>Fecha Cotización: ' . $datosReserva['fechaReserva'] . '</td>
            <td>Agencia: ' . strtoupper($datosReserva['agencia']) . '</td>
        </tr>
        <tr>
            <td>Total Pax: ' . $datosReserva['pax'] . '</td>
            <td>Contacto Agencia: ' . strtoupper($datosReserva['contactoAgencia']) . '</td>
        </tr>       
    </table>
</div>';
		/*
          $html.='<div><h3>ROOMINGLIST</h3>
          <table width = "100%" border = "1">
          <thead>
          <tr>
          <th>Cédula</th>
          <th>Nombre</th>
          <th>Apellido</th>
          <th>Tipo PAX</th>
          <th>Habitación</th>
          </tr>
          </thead>';
          $html.='<tbody>';
          $i = 0;
          foreach ($rooming as $room) {
          if ($i % 2 == 0) {
          $html.='<tr class="color2">';
          } else {
          $html.='<tr class="color1">';
          }
          $html.='<td>' . $room['cedula'] . '</td>';
          $html.='<td>' . $room['nombre'] . '</td>';
          $html.='<td>' . $room['apellido'] . '</td>';
          $html.='<td>' . $room['tipoPax'] . '</td>';
          $html.='<td>' . $room['habitacion'] . '</td>';
          $html.='</tr>';
          $i++;
          }
          $html.='</tbody></table></div>';
         */
		$html .= '<div><h3>PRECIOS POR PAX</h3>';
		$html .= '<table border="1" width="100%">';
		$html .= '<thead>';
		$html .= '<tr>';
		$html .= '<th>Tipo Habitación</th>';
		$html .= '<th>Precio Total</th>';
		$html .= '<th>Promoción Efectivo Cheque</th>';
		$html .= '<th>Precio Comisionable</th>';

		$html .= '</tr>';
		$html .= '<tbody>';
		$i = 0;
		foreach ($totalesPax as $total) {
			if ($total['totalPax'] != 0 && $total['efectivo'] != 0) {
				if ($i % 2 == 0) {
					$html .= '<tr class="color2">';
				} else {
					$html .= '<tr class="color1">';
				}
				$html .= '<td>' . $total['habitacion'] . '</td>';
				$html .= '<td>' . $total['totalPax'] . '</td>';
				$html .= '<td>' . $total['efectivo'] . '</td>';
				$html .= '<td>' . ($total['precio'] + $total['margen']) . '</td>';

				$html .= '</tr>';
				$i++;
			}
		}
		$html .= '</tbody></table></div>';

		$html .= '<div><h3>Servicios</h3>';
		$html .= '<table width="100%" border="1" style="font-size:10px; border-collapse: collapse;">';
		$html .= '<thead>';
		$html .= '<tr>';
		$html .= '<th>Estatus</th>';
		$html .= '<th>Tipo SVC</th>';
		$html .= '<th>Servicio</th>';
		$html .= '<th>Ciudad IN</th>';
		$html .= '<th>Fecha IN</th>';
		$html .= '<th>Ciudad OUT</th>';
		$html .= '<th>Fecha OUT</th>';
		/* $html.='<th>Total</th>';
          $html.='<th>EF/CH</th>';
          $html.='<th>No Comisionables</th>';
          $html.='<th>Comisionables</th>';
          $html.='<th>Comisión Agencia</th>';
          $html.='<th>Neto Agencia</th>';
          $html.='<th>Gift</th>'; */
		$html .= '</tr></thead>';
		$html .= '<tbody>';

		$totalTotal = 0;
		$totalEfec = 0;
		$totalNoComi = 0;
		$totalComi = 0;
		$totalComiAgen = 0;
		$totalNetoAgen = 0;
		$totalGift = 0;
		$i = 0;
		foreach ($linea as $lin) {
			$totalEfec += $lin['efCh'];
			$totalTotal += $lin['precioTotal'];
			$totalNoComi += $lin['noComisionable'];
			$totalComi += $lin['comisionable'];
			$totalComiAgen += $lin['comisionAgencia'];
			$totalNetoAgen += $lin['netoAgencia'];
			$totalGift += $lin['giftCard'];
			if ($i % 2 == 0) {
				$html .= '<tr class="color2">';
			} else {
				$html .= '<tr class="color1">';
			}
			$html .= '<td>' . $lin['estatus'] . '</td>';
			$html .= '<td>' . $lin['tipoServicio'] . '</td>';
			$html .= '<td>' . $lin['servicio'] . '</td>';
			$html .= '<td>' . $lin['ciudadIn'] . '</td>';
			$html .= '<td>' . $lin['fechaIn'] . '</td>';
			$html .= '<td>' . $lin['ciudadOut'] . '</td>';
			$html .= '<td>' . $lin['fechaOut'] . '</td>';
			/* $html.='<td>' . $lin['precioTotal'] . '</td>';
              $html.='<td>' . $lin['efCh'] . '</td>';
              $html.='<td>' . $lin['noComisionable'] . '</td>';
              $html.='<td>' . $lin['comisionable'] . '</td>';
              $html.='<td>' . $lin['comisionAgencia'] . '</td>';
              $html.='<td>' . $lin['netoAgencia'] . '</td>';
              $html.='<td>' . $lin['giftCard'] . '</td>'; */
			$html .= '</tr>';
			$i++;
		}
		$html .= '</tbody>';
		/* $html.='<tfoot><tr>';
          $html.='<td colspan="5" align="right">Total</td>';
          $html.='<td>' . $totalTotal . '</td>';
          $html.='<td>' . $totalEfec . '</td>';
          $html.='<td>' . $totalNoComi . '</td>';
          $html.='<td>' . $totalComi . '</td>';
          $html.='<td>' . $totalComiAgen . '</td>';
          $html.='<td>' . $totalNetoAgen . '</td>';
          $html.='<td>' . $totalGift . '</td>';
          $html.='</tr>';
          $html.='</tfoot>'; */
		$html .= '</table></div>';

		$html .= '<div><h3>OBSERVACIONES</h3>';
		$html .= '<table width="100%" border="1">';

		foreach ($observacion as $ob) {
			$html .= '<div>' . $ob['fecha'] . '.- ' . utf8_encode($ob['observacion']) . "</div>";
			// $this->fpdf->Ln($salto);
		}
		$html .= '</div>';

		$html .= '<div><h3>DETALLES</h3>';
		$html .= '<div>' . $detalle . '</div></body></html>';

		$datos['molde'] = $html;
		$datos['titulo'] = "Cotizacion" . $datosReserva['numeroReserva'] . ".doc";

		$this->load->view('Reserva/moldesDoc', $datos);
	}

	public function cotizacionPaqueteDesgloseDOC()
	{


		$datosReserva = $this->verReserva($_GET['idReserva']);
		$rooming = $this->roomingList($_GET['idReserva']);
		$totalesPax = $this->totalesPorPaxCotizacion($_GET['idReserva'], $_GET['numeroCotizacion']);
		$linea = $this->verLineaPorReserva($_GET['idReserva'], $_GET['numeroCotizacion']);
		$servicios = $this->verDatosFacturacionCliente($_GET['idReserva']);
		$pagos = $this->verPagosFacturaPorReserva($_GET['idReserva']);
		$factura = $this->verDatosFacturacionCliente($_GET['idReserva']);
		$gift = $this->verTotalGiftCard($_GET['idReserva']);
		$observacion = $this->verObservacionesReserva($_GET['idReserva']);

		$html = '<style>
            td{
                padding-left: 5px;
                padding-right: 5px;     
            }
            table{
                border-collapse: collapse;
            }
            .color1{
                background-color: #cbe6eb;     
            }
            .color2{
                background-color: #e3e5e5;     
            }
        
        </style>';

		$html .= '<div><img src="imagenes/logoweb.gif"></div><div align="center"><h2>COTIZACION DESGLOSE</h2></div>';
		$html .= '<div>
    <table width="100%" border="1">
        <tr>
            <td>Nro Cotización: ' . $datosReserva['numeroReserva'] . '</td>
            <td>Operadora: ' . strtoupper($datosReserva['operador']) . '</td>
        </tr>
        <tr>
            <td>Fecha Cotización: ' . $datosReserva['fechaReserva'] . '</td>
            <td>Agencia: ' . strtoupper($datosReserva['agencia']) . '</td>
        </tr>
        <tr>
            <td>Total Pax: ' . $datosReserva['pax'] . '</td>
            <td>Contacto Agencia: ' . strtoupper($datosReserva['contactoAgencia']) . '</td>
        </tr>       
    </table>
</div>';
		/*
          $html.='<div><h3>ROOMINGLIST</h3>
          <table width = "100%" border = "1">
          <thead>
          <tr>
          <th>Cédula</th>
          <th>Nombre</th>
          <th>Apellido</th>
          <th>Tipo PAX</th>
          <th>Habitación</th>
          </tr>
          </thead>';
          $html.='<tbody>';
          $i = 0;
          foreach ($rooming as $room) {
          if ($i % 2 == 0) {
          $html.='<tr class="color2">';
          } else {
          $html.='<tr class="color1">';
          }
          $html.='<td>' . $room['cedula'] . '</td>';
          $html.='<td>' . $room['nombre'] . '</td>';
          $html.='<td>' . $room['apellido'] . '</td>';
          $html.='<td>' . $room['tipoPax'] . '</td>';
          $html.='<td>' . $room['habitacion'] . '</td>';
          $html.='</tr>';
          $i++;
          }
          $html.='</tbody></table></div>';
         */

		$html .= '<div><h3>PRECIOS POR PAX</h3>';
		$html .= '<table border="1" width="100%">';
		$html .= '<thead>';
		$html .= '<tr>';
		$html .= '<th>Tipo Habitación</th>';
		$html .= '<th>Precio Total</th>';
		$html .= '<th>Promoción Efectivo Cheque</th>';
		$html .= '<th>Precio Comisionable</th>';
		$html .= '</tr>';
		$html .= '<tbody>';
		$i = 0;
		foreach ($totalesPax as $total) {
			if ($total['totalPax'] != 0 && $total['efectivo'] != 0) {
				if ($i % 2 == 0) {
					$html .= '<tr class="color2">';
				} else {
					$html .= '<tr class="color1">';
				}
				$html .= '<td>' . $total['habitacion'] . '</td>';
				$html .= '<td>' . $total['totalPax'] . '</td>';
				$html .= '<td>' . $total['efectivo'] . '</td>';
				$html .= '<td>' . ($total['precio'] + $total['margen']) . '</td>';

				$html .= '</tr>';
				$i++;
			}
		}
		$html .= '</tbody></table></div>';

		$html .= '<div><h3>SERVICIOS</h3>';
		$html .= '<table width="100%" border="1" style="font-size:10px; border-collapse: collapse;">';
		$html .= '<thead>';
		$html .= '<tr>';
		$html .= '<th>Estatus</th>';
		$html .= '<th>Tipo SVC</th>';
		$html .= '<th>Servicio</th>';
		$html .= '<th>Ciudad IN</th>';
		$html .= '<th>Fecha IN</th>';
		$html .= '<th>Ciudad OUT</th>';
		$html .= '<th>Fecha OUT</th>';
		$html .= '<th>Total</th>';
		$html .= '<th>EF/CH</th>';
		$html .= '<th>No Comisionables</th>';
		$html .= '<th>Comisionables</th>';
		$html .= '<th>Comisión Agencia</th>';
		$html .= '<th>Neto Agencia</th>';
		//$html .= '<th>Gift</th>';
		$html .= '</tr></thead>';
		$html .= '<tbody>';

		$totalTotal = 0;
		$totalEfec = 0;
		$totalNoComi = 0;
		$totalComi = 0;
		$totalComiAgen = 0;
		$totalNetoAgen = 0;
		$totalGift = 0;
		$i = 0;
		foreach ($linea as $lin) {
			$totalTotal += $lin['precioTotal'];
			$totalEfec += $lin['efCh'];
			$totalNoComi += $lin['noComisionable'];
			$totalComi += $lin['comisionable'];
			$totalComiAgen += $lin['comisionAgencia'];
			$totalNetoAgen += $lin['netoAgencia'];
			$totalGift += $lin['giftCard'];
			if ($i % 2 == 0) {
				$html .= '<tr class="color2">';
			} else {
				$html .= '<tr class="color1">';
			}
			$html .= '<td>' . $lin['estatus'] . '</td>';
			$html .= '<td>' . $lin['tipoServicio'] . '</td>';
			$html .= '<td>' . $lin['servicio'] . '</td>';
			$html .= '<td>' . $lin['ciudadIn'] . '</td>';
			$html .= '<td>' . $lin['fechaIn'] . '</td>';
			$html .= '<td>' . $lin['ciudadOut'] . '</td>';
			$html .= '<td>' . $lin['fechaOut'] . '</td>';
			$html .= '<td>' . $lin['precioTotal'] . '</td>';
			$html .= '<td>' . $lin['efCh'] . '</td>';
			$html .= '<td>' . $lin['noComisionable'] . '</td>';
			$html .= '<td>' . $lin['comisionable'] . '</td>';
			$html .= '<td>' . $lin['comisionAgencia'] . '</td>';
			$html .= '<td>' . $lin['netoAgencia'] . '</td>';
			//$html .= '<td>' . $lin['giftCard'] . '</td>';
			$html .= '</tr>';
			$i++;
		}
		$html .= '</tbody><tfoot><tr>';
		$html .= '<td colspan="7" align="right">Total</td>';
		$html .= '<td>' . $totalTotal . '</td>';
		$html .= '<td>' . $totalEfec . '</td>';
		$html .= '<td>' . $totalNoComi . '</td>';
		$html .= '<td>' . $totalComi . '</td>';
		//$html.='<td>' . $totalComiAgen . '</td>';
		$html .= '<td></td>';
		$html .= '<td>' . $totalNetoAgen . '</td>';
		$html .= '<td>' . $totalGift . '</td>';
		$html .= '</tr>';
		$html .= '</tfoot></table></div>';

		/*
          $html.='<div style="float:left"><h3>PRECIO TOTAL DE LOS SERVICIOS</h3>';
          $html.='<table width="100%" border="1">';
          $html.='<thead>';
          $html.='<tr>';
          $html.='<th>Tarifa "0"</th>';
          $html.='<th>Tarifa "12"</th>';
          $html.='<th>IVA TOTAL</th>';
          $html.='<th>TOTAL</th>';
          $html.='</thead>';
          $html.='<tbody>';
          $html.='<tr class="color1">';
          $html.='<td>' . $servicios['tarifa0'] . '</td>';
          $html.='<td>' . $servicios['tarifa1'] . '</td>';
          $html.='<td>' . $servicios['ivaServicio'] . '</td>';
          $html.='<td>' . $servicios['totalServicio'] . '</td>';
          $html.='</tr>';
          $html.='<tr class="color2">';
          $html.='<td colspan="3">PROMOCIÓN EN EFECTIVO CHEQUE</td>';
          $html.='<td>' . $servicios['totalEfectivo'] . '</td>';
          $html.='</tr>';
          $html.='</tbody></table></div>';

          $html.='<div style="float:right"><h3>FACTURACIÓN</h3>';
          $html.='<table border="1" width="100%">';
          $html.='<tbody>';
          $html.='<tr class="color1"><td>Valores Comisionables</td><td>' . $factura['comisionable'] . '</td></tr>';
          $html.='<tr class="color2"><td>Total Comisión</td><td>' . $factura['totalComision'] . '</td></tr>';
          $html.='<tr class="color1"><td>Valores No Comisionables</td><td>' . $factura['noComisionable'] . '</td></tr>';
          $html.='<tr class="color2"><td>Sub Total</td><td>' . $factura['subtotal'] . '</td></tr>';
          $html.='<tr class="color1"><td>IVA</td><td>' . $factura['ivaTotal'] . '</td></tr>';
          $html.='<tr class="color2"><td>Total Factura</td><td>' . $factura['total'] . '</td></tr>';
          $html.='<tr class="color1"><td>Total Gift Card</td><td>' . $gift . '</td></tr>';
          $html.='</tbody></table></div>';

          $html.= '<div style="clear:both;"></div>';

          $html.='<div><h3>PAGOS</h3>';
          $html.='<table width="100%" border="1">';
          $html.='<thead>';
          $html.='<tr>';
          $html.='<th>Fecha</th>';
          $html.='<th>Abono</th>';
          $html.='<th>Forma de Pago</th>';
          $html.='<th>Estatus</th>';
          $html.='</tr></thead><tbody>';
          $i = 0;
          foreach ($pagos as $pag) {
          if ($i % 2 == 0) {
          $html.='<tr class="color2">';
          } else {
          $html.='<tr class="color1">';
          }
          $html.='<td>' . $pag['fecha'] . '</td>';
          $html.='<td>' . $pag['monto'] . '</td>';
          $html.='<td>' . $pag['formaPago'] . '</td>';
          $html.='<td>' . $pag['estatus'] . '</td>';
          $html.='</tr>';
          $i++;
          }
          $html.='</tbody></table></div>';
         */
		$html .= '<div><h3>OBSERVACIONES</h3>';
		$html .= '<table width="100%" border="1">';

		foreach ($observacion as $ob) {
			$html .= '<div>' . $ob['fecha'] . '.- ' . utf8_encode($ob['observacion']) . "</div>";
			// $this->fpdf->Ln($salto);
		}
		$html .= '</div>';
		/*
          $html.='<div><h3>DETALLES</h3>';
          $html.='<div>' . $detalle . '</div>';
         */

		$datos['molde'] = utf8_decode($html);
		$datos['titulo'] = "CotizacionDesglose" . $datosReserva['numeroReserva'] . ".doc";

		$this->load->view('Reserva/moldesDoc', $datos);
	}

	public function reservaPaqueteDOC()
	{
		$datosReserva = $this->verReserva($_GET['idReserva']);
		$rooming = $this->roomingList($_GET['idReserva']);
		$totalesPax = $this->totalesPorPax($_GET['idReserva']);
		$linea = $this->verLineaPorReserva($_GET['idReserva']);

		$servicios = $this->verDatosFacturacionCliente($_GET['idReserva']);
		$pagos = $this->verPagosFacturaPorReserva($_GET['idReserva']);
		$totalHabitacion = $this->totalesPorHabitacionPorReserva($_GET['idReserva'], 0);

		$factura = $this->verDatosFacturacionCliente($_GET['idReserva']);
		$gift = $this->verTotalGiftCard($_GET['idReserva']);
		$observacion = $this->verObservacionesReserva($_GET['idReserva']);

		$detalle = $this->classreserva->verDetalle($_GET['idReserva']);

		$html = '<html>
    <head>
        <title></title>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"><style>
            td{
                padding-left: 5px;
                padding-right: 5px;     
            }
            table{
                border-collapse: collapse;
            }
            .color1{
                background-color: #cbe6eb;     
            }
            .color2{
                background-color: #e3e5e5;     
            }
        
        </style>';

		$html .= '<div><img src="' . base_url() . 'imagenes/logoAzulWord.png"><div align="center"><h2>CONFIRMACIÓN Y LIQUIDACIÓN DE RESERVA</h2></div>';
		$html .= '<div>
    <table width="100%" style="border-collapse:collapse;" border="1">
        <tr>
            <td>Nro Reserva: ' . $datosReserva['numeroReserva'] . '</td>
            <td>Operadora: ' . strtoupper($datosReserva['operador']) . '</td>
        </tr>
        <tr>
            <td>Fecha Reserva: ' . $datosReserva['fechaReserva'] . '</td>
            <td>Agencia: ' . strtoupper($datosReserva['agencia']) . '</td>
        </tr>
        <tr>
            <td>Total Pax: ' . $datosReserva['pax'] . '</td>
            <td>Contacto Agencia: ' . strtoupper($datosReserva['contactoAgencia']) . '</td>
        </tr>       
    </table>
</div>';

		$html .= '<div><h3>ROOMINGLIST</h3>
            <table width = "100%" border = "1">
                <thead>
                    <tr>
                        <th>Cédula</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Tipo PAX</th>
                        <th>Habitación</th>
                    </tr>
                </thead>';
		$html .= '<tbody>';
		$i = 0;
		foreach ($rooming as $room) {
			if ($i % 2 == 0) {
				$html .= '<tr class="color2">';
			} else {
				$html .= '<tr class="color1">';
			}
			$html .= '<td>' . $room['cedula'] . '</td>';
			$html .= '<td>' . $room['nombre'] . '</td>';
			$html .= '<td>' . $room['apellido'] . '</td>';
			$html .= '<td>' . $room['tipoPax'] . '</td>';
			$html .= '<td>' . $room['habitacion'] . '</td>';
			$html .= '</tr>';
			$i++;
		}
		$html .= '</tbody></table></div>';

		$html .= '<div><h3>PRECIOS POR PAX</h3>';
		$html .= '<table border="1" width="100%">';
		$html .= '<thead>';
		$html .= '<tr>';
		$html .= '<th>Tipo Habitación</th>';
		$html .= '<th>Precio Total</th>';
		$html .= '<th>Promoción Efectivo Cheque</th>';
		$html .= '<th>Precio Comisionable</th>';

		$html .= '</tr>';
		$html .= '<tbody>';
		$i = 0;
		foreach ($totalesPax as $total) {
			if ($total['totalPax'] != 0 && $total['efectivo'] != 0) {
				if ($i % 2 == 0) {
					$html .= '<tr class="color2">';
				} else {
					$html .= '<tr class="color1">';
				}
				$html .= '<td>' . $total['habitacion'] . '</td>';
				$html .= '<td>' . $total['totalPax'] . '</td>';
				$html .= '<td>' . $total['efectivo'] . '</td>';
				$html .= '<td>' . ($total['precio'] + $total['margen']) . '</td>';

				$html .= '</tr>';
				$i++;
			}
		}
		$html .= '</tbody></table></div>';

		$html .= '<div><h3>Servicios</h3>';
		$html .= '<table width="100%" border="1" style="font-size:10px; border-collapse: collapse;">';
		$html .= '<thead>';
		$html .= '<tr>';
		$html .= '<th>Estatus</th>';
		$html .= '<th>Tipo SVC</th>';
		$html .= '<th>Servicio</th>';
		$html .= '<th>Ciudad IN</th>';
		$html .= '<th>Fecha IN</th>';
		$html .= '<th>Ciudad OUT</th>';
		$html .= '<th>Fecha OUT</th>';
		/* $html.='<th>Total</th>';
          $html.='<th>EF/CH</th>';
          $html.='<th>No Comisionables</th>';
          $html.='<th>Comisionables</th>';
          $html.='<th>Comisión Agencia</th>';
          $html.='<th>Neto Agencia</th>';
          $html.='<th>Gift</th>'; */
		$html .= '</tr></thead>';
		$html .= '<tbody>';

		$totalTotal = 0;
		$totalEfec = 0;
		$totalNoComi = 0;
		$totalComi = 0;
		$totalComiAgen = 0;
		$totalNetoAgen = 0;
		$totalGift = 0;
		$i = 0;
		foreach ($linea as $lin) {
			$totalEfec += $lin['efCh'];
			$totalTotal += $lin['precioTotal'];
			$totalNoComi += $lin['noComisionable'];
			$totalComi += $lin['comisionable'];
			$totalComiAgen += $lin['comisionAgencia'];
			$totalNetoAgen += $lin['netoAgencia'];
			$totalGift += $lin['giftCard'];
			if ($i % 2 == 0) {
				$html .= '<tr class="color2">';
			} else {
				$html .= '<tr class="color1">';
			}
			$html .= '<td>' . $lin['estatus'] . '</td>';
			$html .= '<td>' . $lin['tipoServicio'] . '</td>';
			$html .= '<td>' . $lin['servicio'] . '</td>';
			$html .= '<td>' . $lin['ciudadIn'] . '</td>';
			$html .= '<td>' . $lin['fechaIn'] . '</td>';
			$html .= '<td>' . $lin['ciudadOut'] . '</td>';
			$html .= '<td>' . $lin['fechaOut'] . '</td>';
			/* $html.='<td>' . $lin['precioTotal'] . '</td>';
              $html.='<td>' . $lin['efCh'] . '</td>';
              $html.='<td>' . $lin['noComisionable'] . '</td>';
              $html.='<td>' . $lin['comisionable'] . '</td>';
              $html.='<td>' . $lin['comisionAgencia'] . '</td>';
              $html.='<td>' . $lin['netoAgencia'] . '</td>';
              $html.='<td>' . $lin['giftCard'] . '</td>'; */
			$html .= '</tr>';
			$i++;
		}
		$html .= '</tbody>';
		/* $html.='<tfoot><tr>';
          $html.='<td colspan="5" align="right">Total</td>';
          $html.='<td>' . $totalTotal . '</td>';
          $html.='<td>' . $totalEfec . '</td>';
          $html.='<td>' . $totalNoComi . '</td>';
          $html.='<td>' . $totalComi . '</td>';
          $html.='<td>' . $totalComiAgen . '</td>';
          $html.='<td>' . $totalNetoAgen . '</td>';
          $html.='<td>' . $totalGift . '</td>';
          $html.='</tr>';
          $html.='</tfoot>'; */
		$html .= '</table></div>';

		$html .= '<div style="float:left"><h3>PRECIO TOTAL DE LOS SERVICIOS</h3>';
		$html .= '<table width="100%" border="1">';
		$html .= '<thead>';
		$html .= '<tr>';
		$html .= '<th>Tarifa "0"</th>';
		$html .= '<th>Tarifa "No Objeto Iva"</th>';
		$html .= '<th>Tarifa "15"</th>';
		$html .= '<th>IVA TOTAL</th>';
		$html .= '<th>TOTAL</th>';
		$html .= '</thead>';
		$html .= '<tbody>';
		$html .= '<tr class="color1">';
		$html .= '<td>' . $servicios['tarifa0'] . '</td>';
		$html .= '<td>' . $servicios['tarifaNoObjetoIva'] . '</td>';
		$html .= '<td>' . $servicios['tarifa1'] . '</td>';
		$html .= '<td>' . $servicios['ivaServicio'] . '</td>';
		$html .= '<td>' . $servicios['totalServicio'] . '</td>';
		$html .= '</tr>';
		$html .= '<tr class="color2">';
		$html .= '<td colspan="4">PROMOCIÓN EN EFECTIVO CHEQUE</td>';
		$html .= '<td>' . $servicios['totalEfectivo'] . '</td>';
		$html .= '</tr>';
		$html .= '</tbody></table></div>';

		$html .= '<div style="float:right"><h3>FACTURACIÓN</h3>';
		$html .= '<table border="1" width="100%">';
		$html .= '<tbody>';
		$html .= '<tr class="color1"><td>Valores Comisionables</td><td>' . $factura['comisionable'] . '</td></tr>';
		$html .= '<tr class="color2"><td>Total Comisión</td><td>' . $factura['totalComision'] . '</td></tr>';
		$html .= '<tr class="color1"><td>Valores No Comisionables</td><td>' . $factura['noComisionable'] . '</td></tr>';
		$html .= '<tr class="color2"><td>Sub Total</td><td>' . $factura['subtotal'] . '</td></tr>';
		$html .= '<tr class="color1"><td>IVA</td><td>' . $factura['ivaTotal'] . '</td></tr>';
		$html .= '<tr class="color2"><td>Total Factura</td><td>' . $factura['total'] . '</td></tr>';
		//$html .= '<tr class="color1"><td>Total Gift Card</td><td>' . $gift . '</td></tr>';
		$html .= '</tbody></table></div>';

		$html .= '<div style="clear:both;"></div>';

		$html .= '<div><h3>PAGOS</h3>';
		$html .= '<table width="100%" border="1">';
		$html .= '<thead>';
		$html .= '<tr>';
		$html .= '<th>Fecha</th>';
		$html .= '<th>Abono</th>';
		$html .= '<th>Forma de Pago</th>';
		$html .= '<th>Estatus</th>';
		$html .= '</tr></thead><tbody>';
		$i = 0;
		foreach ($pagos as $pag) {
			if ($i % 2 == 0) {
				$html .= '<tr class="color2">';
			} else {
				$html .= '<tr class="color1">';
			}
			$html .= '<td>' . $pag['fecha'] . '</td>';
			$html .= '<td>' . $pag['monto'] . '</td>';
			$html .= '<td>' . $pag['formaPago'] . '</td>';
			$html .= '<td>' . $pag['estatus'] . '</td>';
			$html .= '</tr>';
			$i++;
		}
		$html .= '</tbody></table></div>';

		$html .= '<div><h3>OBSERVACIONES</h3>';
		$html .= '<table width="100%" border="1">';

		foreach ($observacion as $ob) {
			$html .= '<div>' . $ob['fecha'] . '.- ' . utf8_encode($ob['observacion']) . "</div>";
			// $this->fpdf->Ln($salto);
		}
		$html .= '</div>';
		/*
          $html.='<div><h3>DETALLES</h3>';
          $html.='<div>' . $detalle . '</div></body></html>';
         */
		$datos['molde'] = $html;
		$datos['titulo'] = "Reserva" . $datosReserva['numeroReserva'] . ".doc";

		$this->load->view('Reserva/moldesDoc', $datos);
	}

	public function reservaPaqueteDesgloseDOC()
	{

		//$this->load->library('PDF');
		$datosReserva = $this->verReserva($_GET['idReserva']);
		$rooming = $this->roomingList($_GET['idReserva']);
		$totalesPax = $this->totalesPorPax($_GET['idReserva']);
		$linea = $this->verLineaPorReserva($_GET['idReserva'], 0);
		$servicios = $this->verDatosFacturacionCliente($_GET['idReserva']);
		$pagos = $this->verPagosFacturaPorReserva($_GET['idReserva']);
		$factura = $this->verDatosFacturacionCliente($_GET['idReserva']);
		$gift = $this->verTotalGiftCard($_GET['idReserva']);
		$observacion = $this->verObservacionesReserva($_GET['idReserva']);

		$html = '<html>
                <head>
                <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <style>
            td{
                padding-left: 5px;
                padding-right: 5px;     
            }
            table{
                border-collapse: collapse;
            }
            .color1{
                background-color: #cbe6eb;     
            }
            .color2{
                background-color: #e3e5e5;     
            }
        
        </style>
        </head>
        <body>';

		$html .= '<div><img src="' . base_url() . 'imagenes/logoAzulWord.png"></div><div align="center"><h2>CONFIRMACIÓN Y LIQUIDACIÓN DE RESERVA DESGLOSE</h2></div>';
		$html .= '<div>
    <table width="100%" border="1">
        <tr>
            <td>Nro Reserva: ' . $datosReserva['numeroReserva'] . '</td>
            <td>Operadora: ' . strtoupper($datosReserva['operador']) . '</td>
        </tr>
        <tr>
            <td>Fecha Reserva: ' . $datosReserva['fechaReserva'] . '</td>
            <td>Agencia: ' . strtoupper($datosReserva['agencia']) . '</td>
        </tr>
        <tr>
            <td>Total Pax: ' . $datosReserva['pax'] . '</td>
            <td>Contacto Agencia: ' . strtoupper($datosReserva['contactoAgencia']) . '</td>
        </tr>       
    </table>
</div>';
		$html .= '<div><h3>ROOMINGLIST</h3>
            <table width = "100%" border = "1">
                <thead>
                    <tr>
                        <th>Cédula</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Tipo PAX</th>
                        <th>Habitación</th>
                    </tr>
                </thead>';
		$html .= '<tbody>';
		$i = 0;
		foreach ($rooming as $room) {
			if ($i % 2 == 0) {
				$html .= '<tr class="color2">';
			} else {
				$html .= '<tr class="color1">';
			}
			$html .= '<td>' . $room['cedula'] . '</td>';
			$html .= '<td>' . $room['nombre'] . '</td>';
			$html .= '<td>' . $room['apellido'] . '</td>';
			$html .= '<td>' . $room['tipoPax'] . '</td>';
			$html .= '<td>' . $room['habitacion'] . '</td>';
			$html .= '</tr>';
			$i++;
		}
		$html .= '</tbody></table></div>';

		$html .= '<div><h3>PRECIOS POR PAX</h3>';
		$html .= '<table border="1" width="100%">';
		$html .= '<thead>';
		$html .= '<tr>';
		$html .= '<th>Tipo Habitación</th>';
		$html .= '<th>Precio Total</th>';
		$html .= '<th>Promoción Efectivo Cheque</th>';
		$html .= '<th>Precio Comisionable</th>';
		$html .= '</tr>';
		$html .= '<tbody>';
		$i = 0;
		foreach ($totalesPax as $total) {
			if ($total['totalPax'] != 0 && $total['efectivo'] != 0) {
				if ($i % 2 == 0) {
					$html .= '<tr class="color2">';
				} else {
					$html .= '<tr class="color1">';
				}
				$html .= '<td>' . $total['habitacion'] . '</td>';
				$html .= '<td>' . $total['totalPax'] . '</td>';
				$html .= '<td>' . $total['efectivo'] . '</td>';
				$html .= '<td>' . ($total['precio'] + $total['margen']) . '</td>';

				$html .= '</tr>';
				$i++;
			}
		}
		$html .= '</tbody></table></div>';

		$html .= '<div><h3>SERVICIOS</h3>';
		$html .= '<table width="100%" border="1" style="font-size:10px; border-collapse: collapse;">';
		$html .= '<thead>';
		$html .= '<tr>';
		$html .= '<th>Estatus</th>';
		$html .= '<th>Tipo SVC</th>';
		$html .= '<th>Servicio</th>';
		$html .= '<th>Ciudad IN</th>';
		$html .= '<th>Fecha IN</th>';
		$html .= '<th>Ciudad OUT</th>';
		$html .= '<th>Fecha OUT</th>';
		$html .= '<th>Total</th>';
		$html .= '<th>EF/CH</th>';
		$html .= '<th>No Comisionables</th>';
		$html .= '<th>Comisionables</th>';
		$html .= '<th>Comisión Agencia</th>';
		$html .= '<th>Neto Agencia</th>';
		//$html .= '<th>Gift</th>';
		$html .= '</tr></thead>';
		$html .= '<tbody>';

		$totalTotal = 0;
		$totalEfec = 0;
		$totalNoComi = 0;
		$totalComi = 0;
		$totalComiAgen = 0;
		$totalNetoAgen = 0;
		$totalGift = 0;
		$i = 0;
		foreach ($linea as $lin) {
			$totalTotal += $lin['precioTotal'];
			$totalEfec += $lin['efCh'];
			$totalNoComi += $lin['noComisionable'];
			$totalComi += $lin['comisionable'];
			$totalComiAgen += $lin['comisionAgencia'];
			$totalNetoAgen += $lin['netoAgencia'];
			$totalGift += $lin['giftCard'];
			if ($i % 2 == 0) {
				$html .= '<tr class="color2">';
			} else {
				$html .= '<tr class="color1">';
			}
			$html .= '<td>' . $lin['estatus'] . '</td>';
			$html .= '<td>' . $lin['tipoServicio'] . '</td>';
			$html .= '<td>' . $lin['servicio'] . '</td>';
			$html .= '<td>' . $lin['ciudadIn'] . '</td>';
			$html .= '<td>' . $lin['fechaIn'] . '</td>';
			$html .= '<td>' . $lin['ciudadOut'] . '</td>';
			$html .= '<td>' . $lin['fechaOut'] . '</td>';
			$html .= '<td>' . $lin['precioTotal'] . '</td>';
			$html .= '<td>' . $lin['efCh'] . '</td>';
			$html .= '<td>' . $lin['noComisionable'] . '</td>';
			$html .= '<td>' . $lin['comisionable'] . '</td>';
			$html .= '<td>' . $lin['comisionAgencia'] . '</td>';
			$html .= '<td>' . $lin['netoAgencia'] . '</td>';
			$html .= '<td>' . $lin['giftCard'] . '</td>';
			$html .= '</tr>';
			$i++;
		}
		$html .= '</tbody><tfoot><tr>';
		$html .= '<td colspan="7" align="right">Total</td>';
		$html .= '<td>' . $totalTotal . '</td>';
		$html .= '<td>' . $totalEfec . '</td>';
		$html .= '<td>' . $totalNoComi . '</td>';
		$html .= '<td>' . $totalComi . '</td>';
		//$html.='<td>' . $totalComiAgen . '</td>';
		$html .= '<td></td>';
		$html .= '<td>' . $totalNetoAgen . '</td>';
		//$html .= '<td>' . $totalGift . '</td>';
		$html .= '</tr>';
		$html .= '</tfoot></table></div>';

		$html .= '<div style="float:left"><h3>PRECIO TOTAL DE LOS SERVICIOS</h3>';
		$html .= '<table width="100%" border="1">';
		$html .= '<thead>';
		$html .= '<tr>';
		$html .= '<th>Tarifa "0"</th>';
		$html .= '<th>Tarifa "Excento Iva"</th>';
		$html .= '<th>Tarifa "12"</th>';
		$html .= '<th>IVA TOTAL</th>';
		$html .= '<th>TOTAL</th>';
		$html .= '</thead>';
		$html .= '<tbody>';
		$html .= '<tr class="color1">';
		$html .= '<td>' . $servicios['tarifa0'] . '</td>';
		$html .= '<td>' . $servicios['tarifaNoObjetoIva'] . '</td>';
		$html .= '<td>' . $servicios['tarifa1'] . '</td>';
		$html .= '<td>' . $servicios['ivaServicio'] . '</td>';
		$html .= '<td>' . $servicios['totalServicio'] . '</td>';
		$html .= '</tr>';
		$html .= '<tr class="color2">';
		$html .= '<td colspan="4">PROMOCIÓN EN EFECTIVO CHEQUE</td>';
		$html .= '<td>' . $servicios['totalEfectivo'] . '</td>';
		$html .= '</tr>';
		$html .= '</tbody></table></div>';

		$html .= '<div style="float:right"><h3>FACTURACIÓN</h3>';
		$html .= '<table border="1" width="100%">';
		$html .= '<tbody>';
		$html .= '<tr class="color1"><td>Valores Comisionables</td><td>' . $factura['comisionable'] . '</td></tr>';
		$html .= '<tr class="color2"><td>Total Comisión</td><td>' . $factura['totalComision'] . '</td></tr>';
		$html .= '<tr class="color1"><td>Valores No Comisionables</td><td>' . $factura['noComisionable'] . '</td></tr>';
		$html .= '<tr class="color2"><td>Sub Total</td><td>' . $factura['subtotal'] . '</td></tr>';
		$html .= '<tr class="color1"><td>IVA</td><td>' . $factura['ivaTotal'] . '</td></tr>';
		$html .= '<tr class="color2"><td>Total Factura</td><td>' . $factura['total'] . '</td></tr>';
		//$html .= '<tr class="color1"><td>Total Gift Card</td><td>' . $gift . '</td></tr>';
		$html .= '</tbody></table></div>';

		$html .= '<div style="clear:both;"></div>';

		$html .= '<div><h3>PAGOS</h3>';
		$html .= '<table width="100%" border="1">';
		$html .= '<thead>';
		$html .= '<tr>';
		$html .= '<th>Fecha</th>';
		$html .= '<th>Abono</th>';
		$html .= '<th>Forma de Pago</th>';
		$html .= '<th>Estatus</th>';
		$html .= '</tr></thead><tbody>';
		$i = 0;
		foreach ($pagos as $pag) {
			if ($i % 2 == 0) {
				$html .= '<tr class="color2">';
			} else {
				$html .= '<tr class="color1">';
			}
			$html .= '<td>' . $pag['fecha'] . '</td>';
			$html .= '<td>' . $pag['monto'] . '</td>';
			$html .= '<td>' . $pag['formaPago'] . '</td>';
			$html .= '<td>' . $pag['estatus'] . '</td>';
			$html .= '</tr>';
			$i++;
		}
		$html .= '</tbody></table></div>';

		$html .= '<div><h3>OBSERVACIONES</h3>';
		$html .= '<table width="100%" border="1">';

		foreach ($observacion as $ob) {
			$html .= '<div>' . $ob['fecha'] . '.- ' . utf8_encode($ob['observacion']) . "</div>";
			// $this->fpdf->Ln($salto);
		}
		$html .= '</div></body></html>';

		$datos['molde'] = $html;
		$datos['titulo'] = 'ReservaDesglose' . $datosReserva['numeroReserva'] . ".doc";

		$this->load->view('Reserva/moldesDoc', $datos);
	}

	public function detallePDF()
	{
		$this->load->library('PDF');
		$datosReserva = $this->verReserva($_GET['idReserva']);
		$detalle = $this->classreserva->verDetalle($_GET['idReserva']);

		$html = '<style>
            td{
                padding-left: 5px;
                padding-right: 5px;     
            }
            table{
                border-collapse: collapse;
            }
            .color1{
                background-color: #cbe6eb;     
            }
            .color2{
                background-color: #e3e5e5;     
            }
        
        </style>';

		$html .= '<div><img src="imagenes/logoweb.gif"><div align="center"><h2>DETALLE DE RESERVA</h2></div>';
		$html .= '<div>
    <table width="100%" style="border-collapse:collapse;" border="1">
        <tr>
            <td>Nro Reserva: ' . $datosReserva['numeroReserva'] . '</td>
            <td>Operadora: ' . strtoupper($datosReserva['operador']) . '</td>
        </tr>
        <tr>
            <td>Fecha Reserva: ' . $datosReserva['fechaReserva'] . '</td>
            <td>Agencia: ' . strtoupper($datosReserva['agencia']) . '</td>
        </tr>
        <tr>
            <td>Total Pax: ' . $datosReserva['pax'] . '</td>
            <td>Contacto Agencia: ' . strtoupper($datosReserva['contactoAgencia']) . '</td>
        </tr>       
    </table>
</div>';

		$html .= '<div><h3>DETALLES</h3>';
		$html .= $detalle;
		$html .= '</div>';

		$dompdf = new DOMPDF();
		$dompdf->load_html($html);
		$dompdf->render();
		$dompdf->stream("detalle" . $datosReserva['numeroReserva'] . ".pdf");
	}

	public function detalleDOC()
	{



		$datosReserva = $this->verReserva($_GET['idReserva']);
		$detalle = $this->classreserva->verDetalle($_GET['idReserva']);

		$html = '<style>
            td{
                padding-left: 5px;
                padding-right: 5px;     
            }
            table{
                border-collapse: collapse;
            }
            .color1{
                background-color: #cbe6eb;     
            }
            .color2{
                background-color: #e3e5e5;     
            }
        
        </style>';

		$html .= '<div><img src="imagenes/logoweb.gif"><div align="center"><h2>DETALLE DE RESERVA</h2></div>';
		$html .= '<div>
    <table width="100%" style="border-collapse:collapse;" border="1">
        <tr>
            <td>Nro Reserva: ' . $datosReserva['numeroReserva'] . '</td>
            <td>Operadora: ' . strtoupper($datosReserva['operador']) . '</td>
        </tr>
        <tr>
            <td>Fecha Reserva: ' . $datosReserva['fechaReserva'] . '</td>
            <td>Agencia: ' . strtoupper($datosReserva['agencia']) . '</td>
        </tr>
        <tr>
            <td>Total Pax: ' . $datosReserva['pax'] . '</td>
            <td>Contacto Agencia: ' . strtoupper($datosReserva['contactoAgencia']) . '</td>
        </tr>       
    </table>
</div>';

		$html .= '<div><h3>DETALLES</h3>';
		$html .= $detalle;
		$html .= '</div>';

		$datos['molde'] = $html;
		$datos['titulo'] = $datosReserva['numeroReserva'];
		$datos['titulo'] = 'Detalle' . $datosReserva['numeroReserva'] . '.doc';

		$this->load->view('Reserva/moldesDoc', $datos);
	}

	private function verTotalesLinea($idReserva, $cotizacion = '0')
	{
		$result = $this->classlineareserva->verTotalesLinea($idReserva, $cotizacion);
		$datos = array();

		foreach ($result as $row) {
			$datos = array(
				'netoTwn' => $row['neto_twn'],
				'numeroTwn' => $row['numeto_twn'],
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
				'isd' => $row['isd'],
				'margen' => $row['margen'],
				//'iva' => $row[15],
				'iva' => $row['iva'] * $this->classconfiguracion->getIva(),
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
				'totalJr' => $row['total_jr'],
			);
		}
		return $datos;
	}

	private function verTotalesLineaIva0($idReserva, $cotizacion = '0')
	{
		$tipoCalculo = "internacional";
		$result1 = $this->classreserva->verUnico($idReserva);
		foreach ($result1 as $row1) {
			$tipoCalculo = $row1['tipo_calculo'];
		}

		$result = $this->classlineareserva->verTotalesLineaIva0($idReserva, $cotizacion);
		$datos = array();

		foreach ($result as $row) {
			if ($tipoCalculo == "internacional") {
				$tarifa0 = $row['total_proveedor'] + $row['isd'];
				$tarifa12 = $row['margen'];
				$iva = $row['margen'] * $this->classconfiguracion->getIva();
			} else {
				$tarifa0 = 0;
				$tarifa12 = $row['total_proveedor'] + $row['isd'] + $row['margen'];
				$iva = $tarifa12 * $this->classconfiguracion->getIva();
			}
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
				'isd' => $row['isd'],
				'margen' => $row['margen'],
				//'iva' => $row[15],
				'iva' => $iva,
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
				'totalJr' => $row['total_jr'],
				'tarifa0' => $tarifa0,
				'tarifa12' => $tarifa12
			);
		}

		return $datos;
	}

	private function verTotalesLineaNoObjetoIva($idReserva, $cotizacion = '0')
	{
		$tipoCalculo = "internacional";
		$result1 = $this->classreserva->verUnico($idReserva);
		foreach ($result1 as $row1) {
			$tipoCalculo = $row1['tipo_calculo'];
		}

		$result = $this->classlineareserva->verTotalesLineaNoObjetoIva($idReserva, $cotizacion);
		$datos = array();

		foreach ($result as $row) {
			if ($tipoCalculo == "internacional") {
				$tarifa0 = $row['total_proveedor'] + $row['isd'];
				$tarifa12 = $row['margen'];
				$iva = $row['margen'] * $this->classconfiguracion->getIva();
			} else {
				$tarifa0 = 0;
				$tarifa12 = $row['total_proveedor'] + $row['isd'] + $row['margen'];
				$iva = $tarifa12 * $this->classconfiguracion->getIva();
			}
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
				'isd' => $row['isd'],
				'margen' => $row['margen'],
				//'iva' => $row[15],
				'iva' => $iva,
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
				'totalJr' => $row['total_jr'],
				'tarifa0' => $tarifa0,
				'tarifa12' => $tarifa12
			);
		}

		return $datos;
	}

	private function ingresarLineasExpediente($idExpediente, $idReserva)
	{
		$result = $this->classlineaexpediente->verTodoPorExpedienteReserva($idExpediente);

		$datos = array();

		foreach ($result as $row) {

			$this->classlineareserva->setServicio($row['servicio']);
			$this->classlineareserva->setCiudadIn($row['ciudad_in']);
			$this->classlineareserva->setCiudadOut($row['ciudad_out']);
			$this->classlineareserva->setFechaIn($row['fecha_in']);
			$this->classlineareserva->setFechaOut($row['fecha_out']);
			$this->classlineareserva->setTwn($row['neto_twn']);
			$this->classlineareserva->setNumeroTwn($row['numero_twn']);
			$this->classlineareserva->setSgl($row['neto_sgl']);
			$this->classlineareserva->setNumeroSgl($row['numero_sgl']);
			$this->classlineareserva->setTpl($row['neto_tpl']);
			$this->classlineareserva->setNumeroTpl($row['numero_tpl']);
			$this->classlineareserva->setCuad($row['neto_cuad']);
			$this->classlineareserva->setNumeroCuad($row['numero_cuad']);
			$this->classlineareserva->setChd($row['neto_chd']);
			$this->classlineareserva->setNumeroChd($row['numero_chd']);
			$this->classlineareserva->setEdad3($row['neto_3_edad']);
			$this->classlineareserva->setNumeroEdad3($row['numero_3_edad']);
			$this->classlineareserva->setValorProveedor($row['total_proveedor']);
			$this->classlineareserva->setValorISD($row['valor_isd']);
			$this->classlineareserva->setValorMargen($row['valor_margen']);
			$this->classlineareserva->setValorIva($row['valor_iva']);
			$this->classlineareserva->setValorNoComisionable($row['valores_no_comisionables']);
			$this->classlineareserva->setValorComisionable($row['valores_comisionables']);
			$this->classlineareserva->setPrecioEFCH($row['precio_ef_ch']);
			$this->classlineareserva->setValorCt($row['valor_ct']);
			$this->classlineareserva->setIvaTotal($row['iva_total']);
			$this->classlineareserva->setPrecioTotal($row['precio_total']);
			$this->classlineareserva->setComisionAgencia($row['comision_agencia']);
			$this->classlineareserva->setIvaAgencia($row['iva_agencia']);
			$this->classlineareserva->setNetoAgencia($row['neto_agencia']);
			$this->classlineareserva->setGifCard($row['giftcard']);
			$this->classlineareserva->setPorcentaje($row['porcentaje']);

			$this->classlineareserva->setCompania($row['id_transfer']);
			$this->classlineareserva->setHoraSalida($row['hora_salida']);
			$this->classlineareserva->setHoraLlegada($row['hora_llegada']);
			$this->classlineareserva->setVuelo($row['vuelo']);

			$this->classlineareserva->setVisible($row['visible']);
			$this->classlineareserva->setSVCExtra($row['svc_extra']);
			$this->classlineareserva->setNcr($row['ncprv']);
			$this->classlineareserva->setNcag0($row['ncag0']);
			$this->classlineareserva->setNcag12($row['ncag12']);
			$this->classlineareserva->setFacturacion($row['facturacion']);
			$this->classlineareserva->setNumeroDbl($row['numero_dbl']);
			$this->classlineareserva->setNetoDbl($row['neto_dbl']);
			$this->classlineareserva->setAjPrv($row['ajprv']);
			$this->classlineareserva->setAjAg0($row['ajag0']);
			$this->classlineareserva->setAjAg12($row['ajag12']);
			$this->classlineareserva->setTotalComisionAgencia($row['total_comision_agencia']);

			$this->classlineareserva->setJr($row['neto_jr']);
			$this->classlineareserva->setNumeroJr($row['numero_jr']);

			$this->classlineareserva->ingresar($idReserva, $row['id_estatus_servicio'], $row['id_tipo_servicio'], $row['id_proveedor'], $row['iden_proveedor'], $row['prestatario']);
			/* $this->ingresarTotalesReserva($idReserva, 0);
              $this->actualizarTotalesProveedor($idReserva);
             * 
             */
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
			$netoAgencia = $row['neto_agencia'];
		}

		$this->classreserva->actualizarTotalesProveedor($idReserva, $proveedor, $isd, $margen, $iva, $ct, $valoresComisionables, $valoresNoComisionables, $netoAgencia);
	}

	private function eliminarTotalesReserva($idReserva)
	{
		$this->load->model('classreserva');
		$this->classreserva->eliminarTotalesReserva($idReserva);
	}

	public function consulta()
	{
		$tipoFecha = 'inicio';
		$fechaInicio = date("Y-m-d");
		$fechaFin = date("Y-m-d");
		$pasajero = '';
		$numeroReserva = '';
		$reservaOnline = '';
		$operador = '0';
		$agencia = '0';

		if (isset($_GET['tipoFecha'])) {
			$tipoFecha = ($_GET['tipoFecha']);
		}
		if (isset($_GET['fechaInicio'])) {
			$fechaInicio = ($_GET['fechaInicio']);
		}
		if (isset($_GET['fechaFin'])) {
			$fechaFin = ($_GET['fechaFin']);
		}
		if (isset($_GET['pasajero'])) {
			$pasajero = $_GET['pasajero'];
		}
		if (isset($_GET['numeroReserva'])) {
			$numeroReserva = $_GET['numeroReserva'];
		}
		if (isset($_GET['reservaOnline'])) {
			$reservaOnline = $_GET['reservaOnline'];
		}
		if (isset($_GET['operador'])) {
			$operador = $_GET['operador'];
		}
		if (isset($_GET['agencia'])) {
			$agencia = $_GET['agencia'];
		}

		$datos['tipoFecha'] = $tipoFecha;
		$datos['fechaInicio'] = $fechaInicio;
		$datos['fechaFin'] = $fechaFin;
		$datos['pasajero'] = $pasajero;
		$datos['numeroReserva'] = $numeroReserva;
		$datos['reservaOnline'] = $reservaOnline;
		$datos['operador'] = $operador;
		$datos['agencia'] = $agencia;
		$datos['operadores'] = $this->verUsuario();
		$datos['agencias'] = $this->verCliente();

		$reserva = $this->verTodosConsulta($fechaInicio, $fechaFin, $pasajero, $tipoFecha, $operador, $numeroReserva, $reservaOnline, $agencia);
		$_SESSION['reserva'] = $reserva;
		$datos['reserva'] = $reserva;
		$datos['titulo'] = 'Consulta de Reservas';

		$header['controller'] = "reserva";

		$this->load->view('header', $header);
		$this->load->view('Reserva/consulta', $datos);
		$this->load->view('footer');
	}

	public function exportConsultaReservas()
	{

		$datos['misReservas'] = $_SESSION['reserva'];

		$this->load->view('Reporte/reservaConsultaExport', $datos);
	}

	public function consultaCotizacion()
	{
		$tipoFecha = 'inicio';
		$fechaInicio = date("Y-m-d");
		$fechaFin = date("Y-m-d");
		$pasajero = '';
		$numeroReserva = '';
		$reservaOnline = '';
		$operador = '0';
		$agencia = '0';

		if (isset($_GET['tipoFecha'])) {
			$tipoFecha = ($_GET['tipoFecha']);
		}
		if (isset($_GET['fechaInicio'])) {
			$fechaInicio = ($_GET['fechaInicio']);
		}
		if (isset($_GET['fechaFin'])) {
			$fechaFin = ($_GET['fechaFin']);
		}
		if (isset($_GET['pasajero'])) {
			$pasajero = $_GET['pasajero'];
		}
		if (isset($_GET['numeroReserva'])) {
			$numeroReserva = $_GET['numeroReserva'];
		}
		if (isset($_GET['reservaOnline'])) {
			$reservaOnline = $_GET['reservaOnline'];
		}
		if (isset($_GET['operador'])) {
			$operador = $_GET['operador'];
		}
		if (isset($_GET['agencia'])) {
			$agencia = $_GET['agencia'];
		}

		$datos['tipoFecha'] = $tipoFecha;
		$datos['fechaInicio'] = $fechaInicio;
		$datos['fechaFin'] = $fechaFin;
		$datos['pasajero'] = $pasajero;
		$datos['numeroReserva'] = $numeroReserva;
		$datos['reservaOnline'] = $reservaOnline;
		$datos['operador'] = $operador;
		$datos['agencia'] = $agencia;
		$datos['operadores'] = $this->verUsuario();
		$datos['agencias'] = $this->verCliente();

		/* $fechaInicio = date("Y-m-d");
        if (isset($_GET['fechaInicio'])) {
            $fechaInicio = ($_GET['fechaInicio']);
        }

        $fechaFin = date("Y-m-d");
        if (isset($_GET['fechaFin'])) {
            $fechaFin = ($_GET['fechaFin']);
        }
        $pasajero = '';
        if (isset($_GET['pasajero'])) {
            $pasajero = $_GET['pasajero'];
        }
        $datos['fechaInicio'] = $fechaInicio;
        $datos['fechaFin'] = $fechaFin;
        $datos['pasajero'] = $pasajero;*/

		$datos['reserva'] = $this->verTodosConsultaCotizacion($fechaInicio, $fechaFin, $pasajero, $tipoFecha, $operador, $numeroReserva, $reservaOnline, $agencia);
		$datos['titulo'] = 'Consulta de Cotizaciones';

		$header['controller'] = "reserva";

		$this->load->view('header', $header);
		$this->load->view('Reserva/consulta', $datos);
		$this->load->view('footer');
	}

	private function verTodosConsulta($fechaInicio, $fechaFin, $pasajero, $tipoFecha, $operador, $numeroReserva, $reservaOnline, $agencia)
	{
		$result = $this->classreserva->verTodosConsultaReserva($fechaInicio, $fechaFin, $pasajero, $tipoFecha, $operador, $numeroReserva, $reservaOnline, $agencia);
		$datos = array();
		foreach ($result as $row) {

			$datos[] = array(
				'id' => $row['id_reserva'],
				'numeroReserva' => $row['numero_reserva'],
				'agencia' => strtoupper($row['cliente']),
				'contactoAgencia' => strtoupper($row['contacto']),
				'emailContacto' => $row['emailContacto'],
				'codigo' => $row['codigoProducto'],
				'producto' => $row['producto'],
				'fechaReserva' => $row['fechaReserva'],
				'operador' => strtoupper($row['usuarioReserva']),
				'fechaConfirmacion' => $row['fechaConfirmacion'],
				'timeLimit' => $row['tlAgencia'],
				//'idEstatus' => $row[17],
				'estatus' => $row['estatus'],
				'tipo' => $row['tipo'],
				'tlProveedor' => $row['tlProveedor'],
				'pasajero' => strtoupper($row['pasajero']),
				'formato' => $row['formato'],
				'fechaIn' => $row['fechaIn'],
				'fechaClx' => $row['fechaClx'],
				'reservaOnline' => $row['numero_reserva_online']
			);
		}
		return $datos;
	}

	private function verTodosConsultaCotizacion($fechaInicio, $fechaFin, $pasajero, $tipoFecha, $operador, $numeroReserva, $reservaOnline, $agencia)
	{
		$result = $this->classreserva->verTodosConsultaCotizacion($fechaInicio, $fechaFin, $pasajero, $tipoFecha, $operador, $numeroReserva, $reservaOnline, $agencia);
		$datos = array();
		foreach ($result as $row) {

			$datos[] = array(
				'id' => $row['id_reserva'],
				'numeroReserva' => $row['numero_reserva'],
				'agencia' => strtoupper($row['cliente']),
				'contactoAgencia' => strtoupper($row['contacto']),
				'emailContacto' => $row['emailContacto'],
				'codigo' => $row['codigoProducto'],
				'producto' => $row['producto'],
				'fechaReserva' => $row['fechaReserva'],
				'operador' => strtoupper($row['usuarioReserva']),
				'fechaConfirmacion' => $row['fechaConfirmacion'],
				'timeLimit' => $row['tlAgencia'],
				//'idEstatus' => $row[17],
				'estatus' => $row['estatus'],
				'tipo' => $row['tipo'],
				'tlProveedor' => $row['tlProveedor'],
				'pasajero' => strtoupper($row['pasajero']),
				'formato' => $row['formato'],
				'fechaIn' => $row['fechaIn'],
				'fechaClx' => $row['fechaClx'],
				'reservaOnline' => "0000"
			);
		}
		return $datos;
	}

	private function verMisCotizaciones()
	{
		$result = $this->classreserva->verTodosCotizaciones($this->session->userdata('id'));

		$datos = array();
		foreach ($result as $row) {
			$datos[] = array(
				'id' => $row['id_reserva'],
				'numeroReserva' => $row['numero_reserva'],
				'agencia' => strtoupper($row['cliente']),
				'contactoAgencia' => strtoupper($row['contacto']),
				'emailContacto' => $row['emailContacto'],
				'codigo' => $row['codigoProducto'],
				'producto' => $row['producto'],
				'fechaReserva' => $row['fechaReserva'],
				'operador' => strtoupper($row['usuarioReserva']),
				'fechaConfirmacion' => $row['fechaConfirmacion'],
				'timeLimit' => $row['tlAgencia'],
				//'idEstatus' => $row[17],
				'estatus' => $row['estatus'],
				'tipo' => $row['tipo'],
				'tlProveedor' => $row['tlProveedor'],
				'pasajero' => strtoupper($row['pasajero']),
				'formato' => $row['formato'],
				'fechaIn' => $row['fechaIn'],
				'fechaClx' => $row['fechaClx']
			);
		}
		return $datos;
	}

	public function enviarMailReservaCircular($idReserva, $formato)
	{

		$sql = "select * from circulares where principal=1";
		$result = $this->classdb->select($sql);
		$circular = '';
		$emailAgencia = '';

		foreach ($result as $row) {
			$circular = $row['path'];
		}

		if ($circular != '') {

			//$idReserva = 5586;
			$titulo = "INGRESO DE RESERVA / COTIZACION";
			//$formato = "RSV";
			//$operadora = "Pastora Vinueza";
			$this->load->library('email');

			$config['protocol'] = 'smtp';
			$config['mailpath'] = '/usr/sbin/sendmail';
			$config['smtp_user'] = 'reservas@eurolatina.travel';
			$config['smtp_host'] = 'mail.eurolatina.travel';
			$config['smtp_pass'] = 'Reservas001';
			$config['charset'] = 'UTF-8';
			$config['wordwrap'] = TRUE;
			$config['mailtype'] = 'html';
			$config['smtp_port'] = '25';

			$this->email->initialize($config);

			$result = $this->classreserva->verDatosMail($idReserva);
			$html = $titulo . "<br/>";
			$datos = array();
			foreach ($result as $row) {

				$datos['contacto'] = strtoupper($row['contacto']);
				$datos['agencia'] = strtoupper($row['cliente']);
				$datos['numeroReserva'] = $row['numero_reserva'];
				$datos['codProducto'] = $row['codigo_producto_reserva'];
				$datos['producto'] = $row['producto'];
				$datos['operador'] = strtoupper($row['usuario']);
				$datos['circular'] = 'http://circulares.eurolatina.travel/' . $circular;
				$datos['formato'] = $formato;
				$emailAgencia = $row['emailContacto'];

				$html .= "Nro Reserva: " . $row[1] . "<br/>";
				$html .= "Estatus: " . $formato . "<br/>";
				$html .= "Operadora: " . strtoupper($row['usuario']) . "<br/>";
				$html .= 'Agencia: ' . strtoupper($row['cliente']) . "<br/>";
				$html .= 'Contacto: ' . strtoupper($row['contacto']) . "<br/>";
				$html .= 'Expediente: ' . $row['expediente'] . "<br/>";
				$html .= 'Cod Producto: ' . $row['codigo_producto_reserva'] . "<br/>";
				$html .= 'Producto: ' . $row['producto'] . "<br/>";
				$html .= 'Nro Pax: ' . $row['pax'] . "<br/>";
				$html .= 'Fecha Inicio: ' . $row['fecha_inicio'] . "<br/>";
				$html .= 'Estatus: ' . $row['estatus'];
			}




			//$this->load->view('templateEmailAgencia.php', $datos);
			//$emailAgencia='sebastian_troya@hotmail.com;';
			$emailArreglo = explode(";", $emailAgencia);
			//array_push($emailArreglo,'sebastian_troya@hotmail.com');





			$this->email->from('reserva@eurolatina.ec', 'Reservas');
			$this->email->to($emailArreglo);
			$this->email->subject($titulo);
			$this->email->message($this->load->view('templateEmailAgencia.php', $datos, true));

			//echo $html;
			$this->email->send();
		}
	}

	public function enviarCorreoUsuario($idReserva)
	{
		$pagos = $this->verPagosFacturaPorReserva($idReserva);
		$usuario = $this->classusuario->verPorReserva($idReserva);
		$datos['pago'] = $pagos;
		$emailUsuario = '';
		$datos['reserva'] = $idReserva;

		foreach ($usuario as $row) {
			$emailUsuario = $row['correo'];
		}

		$html = $this->load->view('Reserva/pagosCorreo', $datos, true);

		$titulo = "CAMBIO DE ESTATUS DE PAGO N°" . $idReserva;
		//$formato = "RSV";
		//$operadora = "Pastora Vinueza";
		$this->load->library('email');

		$config['protocol'] = 'smtp';
		$config['mailpath'] = '/usr/sbin/sendmail';
		$config['smtp_user'] = 'reservas@eurolatina.travel';
		$config['smtp_host'] = 'mail.eurolatina.travel';
		$config['smtp_pass'] = 'Reservas001';
		$config['charset'] = 'UTF-8';
		$config['wordwrap'] = TRUE;
		$config['mailtype'] = 'html';
		$config['smtp_port'] = '25';

		$this->email->initialize($config);

		$this->email->from('reserva@eurolatina.ec', 'Reservas');
		$this->email->to($emailUsuario);
		$this->email->subject($titulo);
		$this->email->message($html);

		//echo $html;
		$this->email->send();
	}

	public function updateStatus()
	{
		$idCoti = 0;
		if (isset($_POST['cotizacionAc'])) {
			$idCoti = $_POST['cotizacionAc'];
		}
		$idReserva = $_POST['id'];
		$idEstado = $_POST['estado'];
		$formato = $_POST['formtR'];
		$opReserva = $_POST['idO'];
		$redic = $_POST['redirect'];
		if ($idEstado == '0') {
			echo 'SELECCIONE UN ESTADO';
		} else {
			if ($idEstado == '5') {
				$this->integraciones->deleteFile($idReserva);
				$this->enviarMailReserva($idReserva, 'Cancelación de Reserva', $formato, $opReserva);
				$this->cancelarLineas($idReserva);

				$sql = "delete from pagos_reserva where id_reserva=" . $idReserva . " and estatus='PTE'";
				$this->classdb->select($sql);
				$sql = "delete from pago_proveedor where id_reserva=" . $idReserva . " and estatus='PTE'";
				$this->classdb->select($sql);
			}
			$this->classreserva->updateStatus($idReserva, $idEstado);
			$this->integraciones->createUpdateFile($idReserva);
			
			switch ($redic) {

				case 'base':
					header('location:../lineareserva?idReserva=' . $idReserva);
					break;
				case 'proveedor':
					redirect('proveedor/pagoProveedor?idReserva=' . $idReserva . '&idPago=0');
					break;
				case 'facturacion':
					header('location:../reserva/facturacioncliente?idReserva=' . $idReserva . '&pago=0');
					break;
				case 'pasajero':
					redirect('./pasajero?idReserva=' . $idReserva . '&idPasajero=0');
					break;
				case 'observacion':
					redirect('./observacion?idReserva=' . $idReserva . '&idObservacion=0');
					break;
				case 'cotizacion':
					header('location:../lineareserva/cotizacion?idReserva=' . $idReserva . "&idLinea=0&numeroCotizacion=" . $idCoti);
					break;
				case 'detalle':
					header('location:../reserva/detalle?idReserva=' . $idReserva);
					break;
			}
			//header('location:../lineareserva?idReserva=' . $idReserva);
		}
	}

	public function updatePrograma()
	{
		$idReserva = $_POST['idReserva'];
		$idPrograma = $_POST['idPrograma'];
		$idPrograma = !$idPrograma ? null : $idPrograma;

		$this->classreserva->updatePrograma($idReserva, $idPrograma);

		$this->integraciones->createUpdateFile($idReserva);
	}

	public function getCollections()
	{
		$collections = $this->verPagosFacturaPorReserva($_GET['idReserva']);
		echo json_encode($collections);
	}

	public function deleteCollection()
	{
		$this->load->model('classfactura');
		$this->classfactura->eliminar($_GET['id']);

		echo json_encode('ok');
	}

	public function addCollection()
	{
		$this->load->model('classfactura');
		$this->classfactura->setFecha($_POST['fecha']);
		$this->classfactura->setMonto($_POST['monto']);
		$this->classfactura->setFormaPago($_POST['formaPago']);
		$this->classfactura->setEstatus($_POST['estatus']);
		$this->classfactura->setTkt($_POST['tktForm']);
		$this->classfactura->ingresar($_POST['idReserva']);
		$this->actualizarTlAgencia($_POST['idReserva']);

		echo json_encode('ok');
	}

	public function updateCollection()
	{
		$this->load->model('classfactura');
		$this->classfactura->setFecha($_POST['fecha']);
		$this->classfactura->setMonto($_POST['monto']);
		$this->classfactura->setFormaPago($_POST['formaPago']);
		$this->classfactura->setEstatus($_POST['estatus']);
		$this->classfactura->setTkt($_POST['tktForm']);
		$this->classfactura->actualizar($_POST['idCollection']);
		$this->actualizarTlAgencia($_POST['idReserva']);
		echo json_encode('ok');
	}
}
