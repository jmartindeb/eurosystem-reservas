<?php
class Servicios extends CI_Controller
{


	public function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->load->model('classreserva');
		$this->load->model('classlineareserva');
		$this->load->model('classpasajero');
		$this->load->model('classobservacion');
		$this->load->model('classproveedor');
		$this->load->model('classfactura');
		$this->load->model('formapago');
		$this->load->model('classusuario');
	}

	public function index()
	{
		$datos = array('usuario' => 'stroya', 'password' => 'abc123');

		echo base64_encode(json_encode($datos));
	}

	public function getUser()
	{
		$datos = $_GET['datos'];
		$dat = json_decode(base64_decode($datos));

		$user = $dat->usuario;
		$pass = $dat->password;

		$sql = "select * from usuario where user_usuario='" . $user . "' and password_usuario='" . md5($pass) . "'";
		$result = $this->classdb->select($sql);
		$return = array();
		foreach ($result as $row) {
			# code...
			$return['nombre'] = $row['nombre_usuario'];
			$return['usuario'] = $row['user_usuario'];
			$return['rol'] = $row['rol_usuario'];
		}

		echo base64_encode(json_encode($return));
	}

	public function ingresarReservaOnline()
	{
		$this->classreserva->setFechaReserva($_POST['fecha']);
		$this->classreserva->setFechaConfirmacion($_POST['fechaCR']);
		$this->classreserva->setTimeLimit(date("Y-m-d", time()));
		$this->classreserva->setTipo('IND');
		$this->classreserva->setFormato('RSV');
		$this->classreserva->setFechaClx($_POST['fecha']);
		$this->classreserva->setExpediente('');
		$this->classreserva->setFechaInicio($_POST['fechaInicio']);
		$this->classreserva->setIdReservaOnline($_POST['idReserva']);
		$this->classreserva->setNumeroReservaOnline($_POST['numeroReserva']);
		$this->classreserva->setTipoCalculo("internacional");

		$this->classreserva->ingresar($_POST['agenciaReserva'], $_POST['contactoReserva'], $_POST['codigoProductoReserva'], $_POST['productoReserva'], $_POST['operadoraReserva'], $_POST['estatus']);
		$result = $this->classreserva->verUltimo();
		foreach ($result as $row) {
			$ultimo = $row['id_reserva'];
		}
		$this->classreserva->actualizarNumero($ultimo);

		echo json_encode(['status' => 1, 'id' => $ultimo]);

		//$this->enviarMailReserva($ultimo, 'Creación de Reserva', $_POST['formato'], $_POST['operadoraReserva']);
	}

	public function ingresarReservaOnlineNacional()
	{

		$this->classreserva->setFechaReserva($_POST['fecha']);
		$this->classreserva->setFechaConfirmacion($_POST['fechaCR']);
		$this->classreserva->setTimeLimit(date("Y-m-d", time()));
		$this->classreserva->setTipo('IND');
		$this->classreserva->setFormato('RSV');
		$this->classreserva->setFechaClx($_POST['fecha']);
		$this->classreserva->setExpediente('');
		$this->classreserva->setFechaInicio($_POST['fechaInicio']);
		$this->classreserva->setIdReservaOnline($_POST['idReserva']);
		$this->classreserva->setNumeroReservaOnline($_POST['numeroReserva']);
		$this->classreserva->setTipoCalculo("Nacional");

		$this->classreserva->ingresar($_POST['agenciaReserva'], $_POST['contactoReserva'], $_POST['codigoProductoReserva'], $_POST['productoReserva'], $_POST['operadoraReserva'], $_POST['estatus']);
		$result = $this->classreserva->verUltimo();
		foreach ($result as $row) {
			$ultimo = $row['id_reserva'];
		}
		$this->classreserva->actualizarNumero($ultimo);

		//$this->enviarMailReserva($ultimo, 'Creación de Reserva', $_POST['formato'], $_POST['operadoraReserva']);
	}

	public function ingresarLineaOnline()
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

		$this->classlineareserva->setOrigenTkt(isset($_POST['origen']) ? $_POST['origen'] : 'panasystem');

		$this->classlineareserva->ingresar($_POST['idReserva'], $_POST['estatusServicio'], $_POST['tipoServicio'], $_POST['proveedor'], $_POST['idemProveedor'], $_POST['prestatario'], $_POST['idLinea']);
		$this->ingresarTotalesReserva($_POST['idReserva'], 0);
		$this->actualizarTotalesProveedor($_POST['idReserva']);

		$this->classreserva->cambiarFechaInicio($_POST['idReserva'], $_POST['fechaIn']);
	}

	public function ingresarLineaOnlineNacional()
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

		$this->classlineareserva->setOrigenTkt('panasystem');
		$this->classlineareserva->setTarifaNoObjetoIva(0);

		$this->classlineareserva->ingresar($_POST['idReserva'], $_POST['estatusServicio'], $_POST['tipoServicio'], $_POST['proveedor'], $_POST['idemProveedor'], $_POST['prestatario'], $_POST['idLinea']);
		$this->ingresarTotalesReserva($_POST['idReserva'], 0);
		$this->actualizarTotalesProveedor($_POST['idReserva']);

		$this->classreserva->cambiarFechaInicio($_POST['idReserva'], $_POST['fechaIn']);
	}

	public function ingresarRoomingList()
	{

		$sql = "select * from pasajero where nombre='" . $_POST['nombre'] . "' and apellido='" . $_POST['apellido'] . "' and id_reserva=" . $_POST['idReserva'];

		$result = $this->db->query($sql)->result();

		if (count($result) == 0) {

			$this->classpasajero->setCedula($_POST['cedula']);
			$this->classpasajero->setNombre($_POST['nombre']);
			$this->classpasajero->setApellido($_POST['apellido']);
			$this->classpasajero->setTipoPax($_POST['tipoPax']);
			$this->classpasajero->setPrincipal($_POST['principal']);
			$this->classpasajero->setHabitacion($_POST['habitacion'] . $_POST['numero']);
			$this->classpasajero->setTipoHabitacion($_POST['habitacion']);
			$this->classpasajero->setObservacion($_POST['observaciones']);
			$this->classpasajero->setVisa($_POST['visa']);
			$this->classpasajero->ingresar($_POST['idReserva']);
		}
	}

	private function eliminarTotalesReserva($idReserva)
	{
		$this->load->model('classreserva');
		$this->classreserva->eliminarTotalesReserva($idReserva);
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

	private function ingresarTotalesReservaOld($idReserva, $numeroCotizacion)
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

	public function ingresarObservaciones()
	{


		$this->classobservacion->setFecha($_POST['fecha']);
		$this->classobservacion->setTipo($_POST['tipo']);
		$this->classobservacion->setEstatus($_POST['estatus']);
		$this->classobservacion->setObservacion($_POST['observacion']);
		$this->classobservacion->ingresar($_POST['idReserva']);
	}

	public function actualizarEstatus()
	{
		if ($_POST['estatus'] == 5) {
			$datos = array(
				'id_estatus_servicio' => $_POST['estatus'],
				'visible' => 'NO',
				'facturacion' => 'NO'
			);
		} else {
			$datos = array(
				'id_estatus_servicio' => $_POST['estatus']
			);
		}
		$where = array(
			'linea_online_id' => $_POST['idLinea']
		);

		$this->classdb->update('linea_reserva', $datos, $where);
	}

	public function actualizarEstatusNacional()
	{
		$lineas = json_decode($_POST['idLinea']);

		foreach ($lineas as $lin) {
			if ($_POST['estatus'] == 5) {
				$datos = array(
					'id_estatus_servicio' => $_POST['estatus'],
					'visible' => 'NO',
					'facturacion' => 'NO'
				);
			} else {
				$datos = array(
					'id_estatus_servicio' => $_POST['estatus']
				);
			}
			$where = array(
				'linea_online_id' => $lin
			);

			$this->classdb->update('linea_reserva', $datos, $where);
		}
	}

	public function actualizarEstatusReserva()
	{
		$datos = array(
			'id_estatus' => $_POST['estatus'],
		);
		$where = array(
			'reserva_online_id' => $_POST['idReserva']
		);

		$this->classdb->update('reserva', $datos, $where);
	}

	public function getClientesSistemaContable()
	{
		$sql = "select id_cliente,razon_social as 'razon_social',ruc_cliente from cliente where nombre_cliente not like '%clx%' and razon_social<>'' order by razon_social";
		$result = $this->classdb->select($sql);
		$datos = array();
		$rucs = array();
		foreach ($result as $row) {
			$rucs[] = $row['ruc_cliente'];
			$datos[] = array(
				'id' => $row['id_cliente'],
				'ruc' => $row['ruc_cliente'],
				'razonSocial' => trim($row['razon_social'])
			);
		}

		$sql = "select id_proveedor,nombre_proveedor,ruc_proveedor from proveedor where nombre_proveedor not like '%clx%' order by nombre_proveedor";
		$result2 = $this->classdb->select($sql);

		foreach ($result2 as $row) {
			$rucs[] = $row['ruc_proveedor'];
			$datos[] = array(
				'id' => $row['id_proveedor'],
				'ruc' => $row['ruc_proveedor'],
				'razonSocial' => trim($row['nombre_proveedor'])
			);
		}

		$rucs = array_unique($rucs);

		$return = array();
		foreach ($rucs as $key => $value) {
			$return[] = $datos[$key];
		}

		echo json_encode($return);
	}

	public function getProveedorContable()
	{
		$this->load->model('classlineareserva');
		$result = $this->classlineareserva->proveedorContable($_GET['idReserva']);
		$return = array();
		foreach ($result as $row) {
			if ($row['tot'] > 0 || $row['tot'] < 0) {
				$return[] = array(
					'id' => $row['id_proveedor'],
					'idem' => $row['iden_proveedor'],
					'tot_prov' => $row['tot'],
					'tot_ISD' => $row['totISD'],
					'nom_prov' => $row['razon_social'],
					'ruc_prov' => $row['ruc_proveedor'],
					'cuenta_prov' => $row['cuenta_contable_id'],
					'id_iva' => $row['id_iva'],
					'porcentaje_iva' => $row['porcentaje_iva'],
					'codigo_renta' => $row['codigo_renta'],
				);
			}
		}
		echo json_encode($return);
	}

	public function getDescripcion()
	{
		$this->load->model('classlineareserva');
		$result = $this->classlineareserva->getDescripcion($_GET['idReserva']);
		$return = array();
		if (count($result) > 0) {
			foreach ($result as $row) {
				$return = array(
					'des' => $row['des'],
					'id_euro' => $row['id_euro'],
					'fecha_inicio' => $row['fecha_inicio'],
					'iniciales_usuario' => strtoupper($row['iniciales_usuario'])
				);
			}
		}
		echo json_encode($return);
	}

	public function getTotalxProveedor()
	{
		$this->load->model('classlineareserva');
		$result = $this->classlineareserva->getTotalxProveedor($_GET['idReserva']);
		foreach ($result as $row) {
			$return[] = array(
				'id' => $row['id_proveedor'],
				'valor' => $row['valor']
			);
		}
		echo json_encode($return);
	}

	public function getUsuario()
	{
		$this->load->model('classlineareserva');
		$result = $this->classlineareserva->getUsuario($_GET['usuario'], $_GET['pass']);
		$return = array();

		foreach ($result as $row) {
			$return[] = array(
				'nombre' => $row['nombre_usuario'],
				'usuario' => $row['user_usuario'],
				'id' => $row['id_usuario'],
			);
		}

		echo json_encode($return);
	}

	public function getAllUsers()
	{
		$this->load->model('classlineareserva');
		$result = $this->classlineareserva->getAllUser();
		$return = array();

		foreach ($result as $row) {
			$return[] = array(
				'id' => $row['id_usuario'],
				'usuario' => $row['nombre_usuario'],
			);
		}

		echo json_encode($return);
	}

	public function getFacturas()
	{
		$this->load->model('classlineareserva');
		$result = $this->classlineareserva->getFacturas($_GET['reserva']);
		$return = array();
		foreach ($result as $row) {
			if ($row['tipo'] == 'Nota de Crédito') {
				$tipo = 04;
			} else {
				$tipo = 01;
			}
			$return[] = array(
				'numero_factura' => $row['numero_factura'],
				'tipo' => $tipo,
				'reserva' => $row['id_reserva'],
			);
		}

		echo json_encode($return);
	}

	public function getDocumentoElectronico()
	{
		$this->load->model('classlineareserva');
		$result = $this->classlineareserva->getDocumentoElectronico($_GET['numero'], $_GET['tipo'], $_GET['reserva']);
		$return = array();
		foreach ($result as $row) {
			$return[] = array(
				'id' => $row['id'],
				'path' => $row['path'],
			);
		}

		echo json_encode($return);
	}

	public function getDocumentoElectronicoNo()
	{
		$this->load->model('classlineareserva');
		$result = $this->classlineareserva->getDocumentoElectronicoNo($_GET['numero']);
		$return = array();
		foreach ($result as $row) {
			$return[] = array(
				'id' => $row['id'],
				'path' => $row['path'],
			);
		}

		echo json_encode($return);
	}

	public function getDocumentoRetencion()
	{
		$this->load->model('classlineareserva');
		$result = $this->classlineareserva->getRetencion($_GET['numero']);
		$return = array();
		foreach ($result as $row) {
			$return[] = array(
				'id' => $row['id'],
				'path' => $row['path'],
			);
		}

		echo json_encode($return);
	}

	public function getPathXml()
	{
		$this->load->model('classlineareserva');
		$result = $this->classlineareserva->getPathXml($_GET['id']);
		$return = array();
		foreach ($result as $row) {
			$return[] = array(
				'path' => $row['path'],
			);
		}

		echo json_encode($return);
	}

	public function getClienteRerserva()
	{
		$this->load->model('classlineareserva');
		$result = $this->classlineareserva->getClienteRerserva($_GET['id']);
		$return = array();
		foreach ($result as $row) {
			$return[] = array(
				'id' => $row['id_cliente'],
				'razon' => $row['razon_social'],
				'ruc' => $row['ruc_cliente'],
			);
		}
		echo json_encode($return);
	}

	public function getClienteRerservaNo()
	{
		$this->load->model('classlineareserva');
		$result = $this->classlineareserva->getClienteRerservaNo(base64_decode($_GET['id']));
		$return = array();
		foreach ($result as $row) {
			$return[] = array(
				'id' => $row['id_cliente'],
				'razon' => $row['razon_social'],
				'ruc' => $row['ruc_cliente'],
			);
		}
		echo json_encode($return);
	}

	public function getAllClientes()
	{
		$this->load->model('classlineareserva');
		$result = $this->classlineareserva->getAllClientes();
		$return = array();
		foreach ($result as $row) {
			$return[] = array(
				'id' => $row['id_cliente'],
				'razon' => trim($row['razon_social']),
				'ruc' => $row['ruc_cliente'],
			);
		}
		echo json_encode($return);
	}

	public function ingresarTimeLimits()
	{
		$idReserva = $_GET['idReserva'];
		$resultReserva = $this->classreserva->verUnico($idReserva);
		$tipoCalculo = 'internacional';
		foreach ($resultReserva as $row1) {
			$tipoCalculo = $row1['tipo_calculo'];
		}


		$resultReserva = $this->classreserva->getPrimeraCarga($idReserva);

		$primeraCarga = 0;
		$totalProveedor = 0.00;
		$fechaInicio = date("Y-m-d", strtotime("-7 days"));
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
		$fechaCliente = date("Y-m-d", strtotime("-10 days"));
		foreach ($resultReserva as $row) {
			$primeraCarga = $row['primera_carga'];
			$totalProveedor = $row['total_proveedor'];
			$fechaInicio = date("Y-m-d", strtotime('-7 days', strtotime($row['fecha_inicio'])));
			$isd = $row['total_isd'];
			$ct = $row['total_ct'];
			$margen = $row['total_margen'];
			$iva = $row['total_iva'];
			$fechaCliente = date("Y-m-d", strtotime('-10 days', strtotime($row['fecha_inicio'])));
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

	private function verDatosFacturacionClienteOld($id)
	{
		$result = $this->classreserva->verDatosFacturacionCliente($id);
		$datos = array();

		while ($row = mysqli_fetch_array($result)) {
			$proveedor = $row[0];
			$isd = $row[1];
			$margen = $row[2];
			$iva = $row[3];
			$ct = $row[4];
			$comisionable = $row[5];
			$noComisionable = $row[6];
			$netoAgencia = $row[7];
			$ivaAgencia = $row[8];
			$totalComisionAgencia = $row[9];
		}



		$total = $proveedor + $isd + $margen + $iva;
		$datos['totalEfectivo'] = $total;
		$datos['proveedor'] = $proveedor;
		$datos['isd'] = $isd;
		$datos['margen'] = $margen;
		$datos['iva'] = $iva;
		$datos['tarifa0'] = $proveedor + $isd;
		$datos['tarifa1'] = $ct + $margen;
		$datos['ivaServicio'] = $datos['tarifa1'] * $this->classconfiguracion->getIva();
		$datos['totalServicio'] = $datos['tarifa0'] + $datos['tarifa1'] + $datos['ivaServicio'];
		$datos['comisionable'] = $comisionable;

		//$datos['totalComision'] = $comisionable - $netoAgencia;
		//$datos['totalComision'] = $comisionable - $totalComisionAgencia;

		$datos['totalComision'] = $totalComisionAgencia;

		$datos['noComisionable'] = $noComisionable;
		$datos['subtotal'] = ($datos['comisionable'] - $datos['totalComision']) + $datos['noComisionable'];
		//$datos['ivaTotal'] = ($datos['iva']) - ($this->classconfiguracion->getIva() * $datos['totalComision']);
		$datos['ivaTotal'] = ($datos['iva']) - $ivaAgencia;
		// $datos['ivaTotal'] = $ivaAgencia;
		$datos['total'] = $datos['subtotal'] + $datos['ivaTotal'];
		//var_dump($datos);

		return $datos;
	}

	public function getFormasPago()
	{
		$this->load->model('formapago');
		$result = $this->formapago->verTodos();
		$return = array();
		foreach ($result as $x => $y) {
			$return[] = array(
				'id' => $y->id,
				'descripcion' => trim($y->descripcion),
			);
		}

		echo json_encode($return);
	}

	//Nuevos servicios para compras 13-NOV-2019
	public function listaProveedoresCompra()
	{
		$this->load->model('classlineareserva');
		$this->load->model('classproveedor');
		$result = $this->classlineareserva->listaProvCompra($_GET['id']);
		$return = array();

		foreach ($result as $row) {
			$id_proveedor = $row['id_proveedor'];
			$nombre_proveedor = strtoupper($row['nombre_proveedor']);
			// MAPA -> WAMOS
			if ($row['id_proveedor'] == 975) {
				$nombre_proveedor = 'MAPA GROUP TRAVEL SL';
			}
			$return[] = array(
				'id_proveedor' => $id_proveedor,
				'reserva' => $row['id_reserva'],
				'nombre_proveedor' => $nombre_proveedor,
				'total' => $row['total']
			);
		}

		echo json_encode($return);
	}

	//aerolineas
	public function listaProveedoresAerolineas()
	{
		$this->load->model('classlineareserva');
		$result = $this->classlineareserva->listaAerolineas($_GET['id']);
		$return = array();
		foreach ($result as $row) {
			$return[] = array(
				'id_proveedor' => $row['id_proveedor'],
				'reserva' => $row['id_reserva'],
				'nombre_proveedor' => strtoupper($row['nombre_proveedor']),
				'total' => $row['total']
			);
		}

		echo json_encode($return);
	}

	public function valoresProveedoresCompra()
	{
		$this->load->model('classlineareserva');
		$result = $this->classlineareserva->valoresProvCompra($_GET['reserva'], $_GET['id']);
		$return = array();
		foreach ($result as $row) {
			$return[] = array(
				'cuenta' => $row['cuenta_contable_id'],
				'id_proveedor' => $row['id_proveedor'],
				'iden_proveedor' => $row['iden_proveedor'],
				'ruc_proveedor' => $row['ruc_proveedor'],
				'total' => $row['total_proveedor'],
			);
		}

		echo json_encode($return);
	}

	public function cabeceraProveedor()
	{
		$this->load->model('classlineareserva');
		$result = $this->classlineareserva->cabeceraCompra($_GET['reserva'], $_GET['proveedor']);

		$return = array();
		foreach ($result as $row) {
			if ($row['doble_tributacion'] == '') {
				$doble_tributacion = 'NO';
			} else {
				$doble_tributacion = $row['doble_tributacion'];
			}
			switch ($row['tipo_identificacion']) {
				case 'P':
					$tipo_identificacion = '03';
					break;
				case 'R':
					$tipo_identificacion = '01';
					break;
				default:
					$tipo_identificacion = '02';
					break;
			}
			if ($row['parte_relacionada'] == '') {
				$parte_relacionada = 'NO';
			} else {
				$parte_relacionada = $row['parte_relacionada'];
			}
			if ($row['pago_local'] == 0) {
				$pago_local = '1';
			} else {
				$pago_local = $row['pago_local'];
			}
			$return[] = array(
				'cuenta' => $row['cuenta'],
				'nombre_proveedor' => strtoupper($row['nombre_proveedor']),
				'id_proveedor' => $row['id_proveedor'] == 975 ? 1019 : ($row['matriz'] > 0 ? $row['matriz'] : $row['id_proveedor']),
				'ruc_proveedor' => $row['ruc_proveedor'],
				'reserva' => $row['reserva'],
				'fecha_vuelo' => $row['fecha_vuelo'],
				'pasajero' => $row['pasajero'],
				'descripcion' => $row['descripcion'],
				'id_euro' => $row['id_euro'],
				'destino' => $row['destino'],
				'doble_tributacion' => $doble_tributacion,
				'tipo_identificacion' => $tipo_identificacion,
				'parte_relacionada' => $parte_relacionada,
				'pago_local' => $pago_local,
				'regimen_fiscal' => $row['regimen_fiscal'],
				'pais_efectua_pago' => $row['pais_efectua_pago'],
				'pais_pago_regimen' => $row['pais_pago_regimen'],
				'razon_social_proveedor' =>  $row['id_proveedor'] == 975 ? 'MAPA GROUP TRAVEL SL' : $row['razon_social'],
			);
		}

		echo json_encode($return);
	}

	public function nota_credito()
	{
		$this->load->model('classlineareserva');
		$result = $this->classlineareserva->nota_credito($_GET['numero']);
		$return = array();
		foreach ($result as $row) {
			$return[] = array(
				'path' => $row['path'],
			);
		}

		echo json_encode($return);
	}

	public function factura_credito()
	{
		$this->load->model('classlineareserva');
		$result = $this->classlineareserva->factura_credito($_GET['numero']);
		$return = array();
		foreach ($result as $row) {
			$return[] = array(
				'autorizacion' => $row['numero_autorizacion'],
			);
		}

		echo json_encode($return);
	}

	public function proforma()
	{
		$return = array();
		$this->load->model('classlineareserva');
		$result = $this->classlineareserva->proforma($_GET['numero']);
		$monto = $this->classreserva->verDatosFacturacionCliente($_GET['numero']);
		if (count($result) > 0) {
			foreach ($monto as $row) {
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
			}
			$subtotal = ($comisionable - $totalComisionAgencia) + $noComisionable;
			$ivaTotal = $iva - $ivaAgencia;
			if ($ivaTotal > 0) {
				$ivaTotal = ($margen - $totalComisionAgencia) * $this->classconfiguracion->getIva();
			}
			$total = $subtotal + $ivaTotal;
			foreach ($result as $row) {
				$return[] = array(
					'id_cliente' => $row['id_cliente'],
					'ruc_cliente' => $row['ruc_cliente'],
					'razon_social' => $row['razon_social'],
					'fecha' => $row['fecha_inicio'],
					'reserva' => $row['id_reserva'],
					'monto' => $total,
				);
			}
		} else {
			$total = 0;
		}


		echo json_encode($return);
	}

	public function facturas_pendientes()
	{
		$this->load->model('classlineareserva');
		$result = $this->classlineareserva->facturas_pendientes($_GET['numero']);
		$return = array();
		foreach ($result as $row) {
			$return[] = array(
				'facturas' => $row['numero_factura'],
			);
		}

		echo json_encode($return);
	}

	public function leer_facturas()
	{
		$this->load->model('classlineareserva');
		$result = $this->classlineareserva->leer_facturas($_GET['numero']);
		$return = array();
		foreach ($result as $row) {
			$return[] = array(
				'path' => $row['path'],
			);
		}

		echo json_encode($return);
	}

	public function ingresarFactura()
	{
		$id_reserva = $_GET['id_reserva'];
		$fecha = $_GET['fecha'];
		$tipo = 'Proforma';
		$numero = $_GET['numero'];
		$base0 = $_GET['base0'];
		$base12 = 0;
		$iva = 0;
		$estatus = 'Abierta';

		$this->classreserva->ingresarFactura($id_reserva, $fecha, $tipo, $numero, $base0, $base12, $base0, $estatus, $iva);
	}

	public function enviarCorreoUsuario($idReserva)
	{
		$pagos = $this->verPagosFacturaPorReserva($idReserva);
		$usuario = $this->classusuario->verPorReserva($idReserva);
		$reserva = $this->classreserva->verUnico($idReserva);
		if (count($reserva)) {
			$reserva = $reserva[0];
		}

		$datos['pago'] = $pagos;
		$emailUsuario = '';
		$datos['reserva'] = $idReserva;

		foreach ($usuario as $row) {
			$emailUsuario = $row['correo'];
		}

		$html = $this->load->view('Reserva/pagosCorreo', $datos, true);

		$titulo = "CAMBIO DE ESTATUS DE PAGO N° $idReserva-" . $reserva['paxPrincipal'] . "X" . $reserva['pax'] . "-"
			. strtoupper($reserva['nombre_cliente']);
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
				'estatus' => $row['estatus'],
				'tkt' => $tkt
			);
		}
		return $datos;
	}

	public function eliminar_proforma()
	{
		$this->load->model('classreserva');
		$result = $this->classreserva->verFacturaPorReserva($_GET['reserva']);
		$return = array();
		$id = 0;
		if (count($result) > 0) {
			foreach ($result as $row) {
				if ($row['tipo'] == 'Proforma') {
					$return[] = array(
						$id = $row['id'],
					);
				}
			}
		}
		$this->classreserva->eliminarFactura($id);
	}

	public function fecha_inicio()
	{
		$this->load->model('classlineareserva');
		$result = $this->classlineareserva->fecha_inicio($_GET['reserva']);
		$return = array();
		foreach ($result as $row) {
			$return[] = array(
				'fecha_inicio' => $row['fecha_inicio'],
			);
		}

		echo json_encode($return);
	}

	public function apoyo()
	{
		$this->load->model('classlineareserva');
		$result = $this->classlineareserva->apoyo();
		$return = array();
		foreach ($result as $row) {
			$return[] = array(
				'id' => $row['cliente_apoyo'],
				'apoyo' => $row['concepto_apoyo'],
			);
		}

		echo json_encode($return);
	}

	public function detalles_reserva()
	{
		$this->load->model('classlineareserva');
		$result = $this->classlineareserva->detalles_reserva($_GET['reserva']);
		$return = array();
		foreach ($result as $row) {
			$return[] = array(
				'inicial' => $row['iniciales_usuario'],
				'reserva' => $row['id_reserva'],
			);
		}

		echo json_encode($return);
	}

	public function forma_pago()
	{
		$this->load->model('classlineareserva');
		$result = $this->classlineareserva->formas_pago();
		$return = array();
		foreach ($result as $row) {
			$return[] = array(
				'id' => $row['id'],
				'nombre' => $row['descripcion'],
			);
		}

		echo json_encode($return);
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

	public function addPayment()
	{
		$pago_id = $_POST['id'];
		$id_reserva = $_POST['id_reserva'];
		$id_proveedor = $_POST['id_proveedor'];
		$fecha_pago = $_POST['fecha_pago'];
		$monto = $_POST['monto'];
		$estatus = $_POST['estatus'];
		$tipo_cambio = 0.00;
		$moneda = 'DOLAR';
		$observacion = '';
		$forma_pago = $_POST['forma_pago'];
		$iden_proveedor = $_POST['iden_proveedor'];

		$datos = array(
			'pago_id' => $pago_id,
			'id_reserva' => $id_reserva,
			'id_proveedor' => $id_proveedor,
			'fecha_pago' => $fecha_pago,
			'monto' => $monto,
			'estatus' => $estatus,
			'tipo_cambio' => $tipo_cambio,
			'moneda' => $moneda,
			'observacion' => $observacion,
			'forma_pago' => $forma_pago,
			'iden_proveedor' => $iden_proveedor
		);

		$this->classproveedor->paymentProviderFromAccountant($datos);
	}

	public function deletePayment()
	{
		$pago_id = $_POST['id'];

		$this->classproveedor->deletePaymentFromAccountant($pago_id);
	}

	// Collection
	public function addCollection()
	{
		$cobro_id = $_POST['id'];
		$id_reserva = $_POST['id_reserva'];
		$fecha = $_POST['fecha'];
		$monto = $_POST['monto'];
		$forma_pago = $_POST['forma_pago'];
		$estatus = $_POST['estatus'];

		$datos = array(
			'cobro_id' => $cobro_id,
			'id_reserva' => $id_reserva,
			'fecha' => $fecha,
			'monto' => $monto,
			'forma_pago' => $forma_pago,
			'estatus' => $estatus,
			'tkt' => 0,
		);

		$this->classfactura->addCollection($datos);
		$this->classfactura->updateCollectionPTE($_POST['id_reserva']);

		$this->enviarCorreoUsuario($_POST['id_reserva']);
	}

	public function deleteCollection()
	{
		$cobro_id = $_POST['id'];

		$this->classfactura->deleteCollection($cobro_id);
		$this->classfactura->updateCollectionPTE($_POST['id']);
	}

	public function addCollectionByRetention()
	{
		$retencion_id = $_POST['id'];
		$id_reserva = $_POST['id_reserva'];
		$fecha = $_POST['fecha'];
		$monto = $_POST['monto'];
		$forma_pago = $_POST['forma_pago'];
		$estatus = $_POST['estatus'];

		$datos = array(
			'retencion_id' => $retencion_id,
			'id_reserva' => $id_reserva,
			'fecha' => $fecha,
			'monto' => $monto,
			'forma_pago' => $forma_pago,
			'estatus' => $estatus,
			'tkt' => 0,
		);

		$this->classfactura->addCollectionByRetention($datos, $retencion_id);
		$this->classfactura->updateCollectionPTE($_POST['id_reserva']);
	}

	public function addCollectionByComission()
	{
		$comision_id = $_POST['id'];
		$id_reserva = $_POST['id_reserva'];
		$fecha = $_POST['fecha'];
		$monto = $_POST['monto'];
		$forma_pago = $_POST['forma_pago'];
		$estatus = $_POST['estatus'];

		$datos = array(
			'comision_id' => $comision_id,
			'id_reserva' => $id_reserva,
			'fecha' => $fecha,
			'monto' => $monto,
			'forma_pago' => $forma_pago,
			'estatus' => $estatus,
			'tkt' => 0,
		);

		$this->classfactura->addCollectionByComission($datos, $comision_id);
		$this->classfactura->updateCollectionPTE($_POST['id_reserva']);
	}

	//Servicio para queja
	public function addComplaint()
	{
		try {
			$nombre = $_POST['nombre'];
			$cedula = $_POST['cedula'];
			$telefono = $_POST['telefono'];
			$motivo = $_POST['motivo'];
			$descripcion = $_POST['descripcion'];
			$recomendacion = $_POST['recomendacion'];
			$email = $_POST['email'];

			$datos = array(
				'nombre' => $nombre,
				'cedula' => $cedula,
				'telefono' => $telefono,
				'motivo' => $motivo,
				'descripcion' => $descripcion,
				'recomendacion' => $recomendacion,
				'email' => $email,
			);

			$this->classfactura->addComplaint($datos);
			$this->load->library('email');
			$config['protocol'] = 'smtp';
			$config['mailpath'] = '/usr/sbin/sendmail';
			$config['smtp_host'] = 'smtp.gmail.com';
			$config['smtp_port'] = '465';
			$config['smtp_user'] = 'desarrollo.tracert2023@gmail.com';
			$config['smtp_pass'] = 'peyphzpbklgbwmwg';
			$config['smtp_crypto'] = 'ssl';
			$this->email->initialize($config);
			$this->email->from('eurolatina@eurolatina.com.ec', 'Buzón-Eurolatina');
			$this->email->to('jonathanquishpecatagna@gmail.com');
			$this->email->subject("Ha ingresado una nueva recomendación/sugerencia");
			$this->email->message("$nombre - $cedula ha llenado el formulario");
			$this->email->send();
			echo json_encode($_POST);
		} catch (Exception $e) {
			http_response_code(400);
			echo  $e->getMessage();
		}
	}
}
