<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of classreserva
 *
 * @author sebastiantroya
 */
class Classreserva extends CI_Model
{

	//put your code here

	private $numeroReserva;
	private $fechaReserva;
	private $fechaConfirmacion;
	private $timeLimit;
	private $tipo;
	private $formato;
	private $fechaClx;
	private $expediente;
	private $fechaInicio;
	private $idReservaOnline;
	private $numeroReservaOnline;
	private $tipoCalculo;

	function __construct()
	{
		$this->numeroReserva = "";
		$this->fechaReserva = "";
		$this->fechaConfirmacion = "";
		$this->timeLimit = "";
		$this->tipo = "";
		$this->formato = "";

		$this->fechaClx = "";
		$this->expediente = "";
		$this->fechaInicio = "";

		$this->idReservaOnline = 0;
		$this->numeroReservaOnline = '000000';
		$this->tipoCalculo = 'internacional';

		parent::__construct();
		$this->load->model('classdb');
	}

	public function getNumeroReserva()
	{
		return $this->numeroReserva;
	}

	public function setNumeroReserva($numeroReserva)
	{
		$this->numeroReserva = $numeroReserva;
	}

	public function getFechaReserva()
	{
		return $this->fechaReserva;
	}

	public function setFechaReserva($fechaReserva)
	{
		$this->fechaReserva = $fechaReserva;
	}

	public function getFechaConfirmacion()
	{
		return $this->fechaConfirmacion;
	}

	public function setFechaConfirmacion($fechaConfirmacion)
	{
		$this->fechaConfirmacion = $fechaConfirmacion;
	}

	public function getTimeLimit()
	{
		return $this->timeLimit;
	}

	public function setTimeLimit($timeLimit)
	{
		$this->timeLimit = $timeLimit;
	}

	public function getTipo()
	{
		return $this->tipo;
	}

	public function setTipo($tipo)
	{
		$this->tipo = $tipo;
	}

	public function getFormato()
	{
		return $this->formato;
	}

	public function setFormato($formato)
	{
		$this->formato = $formato;
	}

	public function getClx()
	{
		return $this->clx;
	}

	public function getFechaClx()
	{
		return $this->fechaClx;
	}

	public function setFechaClx($fecha)
	{
		$this->fechaClx = $fecha;
	}

	public function setExpediente($expediente)
	{
		$this->expediente = $expediente;
	}

	public function getExpediente()
	{
		return $this->expediente;
	}

	function getFechaInicio()
	{
		return $this->fechaInicio;
	}

	function setFechaInicio($fechaInicio)
	{
		$this->fechaInicio = $fechaInicio;
	}

	function getIdReservaOnline()
	{
		return $this->idReservaOnline;
	}

	function getNumeroReservaOnline()
	{
		return $this->numeroReservaOnline;
	}

	function setIdReservaOnline($idReservaOnline)
	{
		$this->idReservaOnline = $idReservaOnline;
	}

	function setNumeroReservaOnline($numeroReservaOnline)
	{
		$this->numeroReservaOnline = $numeroReservaOnline;
	}

	public function getTipoCalculo()
	{
		return $this->tipoCalculo;
	}

	public function setTipoCalculo($tipoCalculo)
	{
		$this->tipoCalculo = $tipoCalculo;
	}

	public function ingresar($idAgencia, $idContacto, $idCodigo, $idProducto, $idOperadora, $estatus, $idPrograma = '')
	{
		$this->classconfiguracion->verNumeroReserva();
		$numeroReserva = (int) ($this->classconfiguracion->getNumeroReserva()) + 1;
		$datos = array(
			'numero_reserva' => $numeroReserva,
			'id_cliente_reserva' => $idAgencia,
			'id_contacto_reserva' => $idContacto,
			'id_codigo_producto_reserva' => $idCodigo,
			'id_producto_reserva' => $idProducto,
			'fecha_reserva' => $this->fechaReserva,
			'id_usuario_reserva' => $idOperadora,
			'fecha_confirmacion_reserva' => $this->fechaConfirmacion,
			'tl_agencia_reserva' => $this->timeLimit,
			'id_estatus' => $estatus,
			'tipo_reserva' => $this->tipo,
			'formato_reserva' => $this->formato,
			'fecha_clx' => $this->fechaClx,
			'expediente' => $this->expediente,
			'fecha_inicio' => $this->fechaInicio,
			'reserva_online_id' => $this->idReservaOnline,
			'numero_reserva_online' => $this->numeroReservaOnline,
			'tipo_calculo' => $this->tipoCalculo,
			'programa_id' => $idPrograma
		);
		$this->classdb->insert('reserva', $datos);
		$this->classconfiguracion->actualizarReserva($numeroReserva);
	}

	public function actualizar($idReserva, $idAgencia, $idContacto, $idCodigo, $idProducto, $idOperadora, $estatus)
	{

		$datos = array(
			'id_cliente_reserva' => $idAgencia,
			'id_contacto_reserva' => $idContacto,
			'id_codigo_producto_reserva' => $idCodigo,
			'id_producto_reserva' => $idProducto,
			'fecha_reserva' => $this->fechaReserva,
			'id_usuario_reserva' => $idOperadora,
			'fecha_confirmacion_reserva' => $this->fechaConfirmacion,
			'tl_agencia_reserva' => $this->timeLimit,
			'id_estatus' => $estatus,
			'tipo_reserva' => $this->tipo,
			'formato_reserva' => $this->formato,
			'fecha_clx' => $this->fechaClx,
			'expediente' => $this->expediente,
			'fecha_inicio' => $this->fechaInicio,
			'tipo_calculo' => $this->tipoCalculo
			/* 'reserva_online_id' => $this->idReservaOnline,
                  'numero_reserva_online' => $this->numeroReservaOnline */
		);

		$where = array('id_reserva' => $idReserva);
		$this->classdb->update('reserva', $datos, $where);
	}

	//Actualizar estado reserva
	public function updateStatus($idReserva, $idEstatus)
	{
		$datos = array(
			'id_estatus' => $idEstatus
		);
		$where = array('id_reserva' => $idReserva);
		$this->classdb->update('reserva', $datos, $where);
	}

	public function updatePrograma($idReserva, $idPrograma)
	{
		$datos = array(
			'programa_id' => $idPrograma
		);
		$where = array('id_reserva' => $idReserva);
		$this->classdb->update('reserva', $datos, $where);
	}

	public function verUltimoId()
	{
		$sql = "select id_reserva from reserva order by id_reserva desc limit 0,1";
		$result = $this->classdb->select($sql);
		return $result;
	}

	public function verUnico($id)
	{
		$sql = "select R.id_reserva,
R.numero_reserva,
R.id_cliente_reserva,
(select nombre_cliente from cliente where id_cliente=R.id_cliente_reserva) as'nombre_cliente',
R.id_contacto_reserva,
(select nombre_contacto from contacto where id_contacto=R.id_contacto_reserva) as 'nombre_contacto',
(select email_contacto  from contacto where id_contacto=R.id_contacto_reserva) as 'email_contacto',
R.id_codigo_producto_reserva,
(select codigo from codigo_producto_reserva where id=R.id_codigo_producto_reserva) as 'codigo_producto',
R.id_producto_reserva,(select producto from producto_reserva where id=R.id_producto_reserva) as 'producto',
R.fecha_reserva,R.id_usuario_reserva,
(select nombre_usuario from usuario where id_usuario=R.id_usuario_reserva) as 'usuario',
(select iniciales_usuario from usuario where id_usuario=R.id_usuario_reserva) as 'iniciales_usuario',
R.fecha_confirmacion_reserva,R.tl_agencia_reserva,
(select apellido_contacto from contacto where id_contacto=R.id_contacto_reserva) as 'apellido_contacto',
R.id_estatus,
(select codigo from estatus_servicio where id=R.id_estatus) as 'estatus_servicio',
R.tipo_reserva,R.tl_proveedor_reserva,
R.formato_reserva,
(select apellido from pasajero where principal= 'SI' AND id_reserva=R.id_reserva) as paxPrincipal,
(select count(id) from pasajero where id_reserva=R.id_reserva) as 'pax'
,fecha_clx,expediente,fecha_inicio,primera_carga
,(select logo from cliente where id_cliente=R.id_cliente_reserva) as 'logo'
,R.numero_reserva_online as 'numeroReservaOnline', 
ES.codigo as 'nombre_estatus', 
R.tipo_calculo, R.programa_id
from reserva R 
LEFT JOIN estatus_servicio ES ON ES.id = R.id_estatus
where id_reserva=" . $id;

		$result = $this->classdb->select($sql);
		return $result;
	}

	public function verTodos($idUsuario = '0')
	{
		$anio = date("Y");
		$mes = date("m");

		$fecha = $anio . "-" . $mes . "-01";
		$sql = "select id_reserva,numero_reserva,id_cliente_reserva,
      (select nombre_cliente from cliente where id_cliente=id_cliente_reserva) as 'cliente',
      id_contacto_reserva,(select nombre_contacto from contacto where id_contacto=id_contacto_reserva) as 'contacto',
      (select email_contacto  from contacto where id_contacto=id_contacto_reserva) as 'emailContacto',
      id_codigo_producto_reserva,(select codigo from codigo_producto_reserva where id=id_codigo_producto_reserva) as 'codigoProducto',
      id_producto_reserva,(select producto from producto_reserva where id=id_producto_reserva) as 'producto',
      fecha_reserva as 'fechaReserva',id_usuario_reserva,(select nombre_usuario from usuario where id_usuario=id_usuario_reserva) as 'usuarioReserva',
      fecha_confirmacion_reserva as 'fechaConfirmacion',tl_agencia_reserva as 'tlAgencia',(select apellido_contacto from contacto where id_contacto=id_contacto_reserva),

      id_estatus,(select codigo from estatus_servicio where id=id_estatus) as 'estatus',tipo_reserva as 'tipo',tl_proveedor_reserva as 'tlProveedor',

      (select P.apellido from pasajero P where P.principal='SI' and P.id_reserva=reserva.id_reserva) as 'pasajero',formato_reserva as 'formato', fecha_clx as 'fechaClx',
      fecha_inicio as 'fechaIn', numero_reserva_online, tipo_calculo";

		if ($idUsuario == '0') {
			$sql .= " from reserva where id_usuario_reserva not in(" . $this->session->userdata('id') . ")";
		} else {
			$sql .= " from reserva where id_usuario_reserva=" . $this->session->userdata('id');
		}

		//$sql.=" and (tl_agencia_reserva!='' or tl_proveedor_reserva!='')";

		$sql .= " and formato_reserva not in('CTZ') and  fecha_inicio>='" . $fecha . "'         order by id_producto_reserva";

		$result = $this->classdb->select($sql);

		return $result;
	}

	public function verTodosCotizaciones($idUsuario = '0')
	{
		$anio = date("Y");
		$mes = date("m");

		$fecha = $anio . "-" . $mes . "-01";

		$sql = "select id_reserva,numero_reserva,id_cliente_reserva,
      (select nombre_cliente from cliente where id_cliente=id_cliente_reserva) as 'cliente',
      id_contacto_reserva,(select nombre_contacto from contacto where id_contacto=id_contacto_reserva) as 'contacto',
      (select email_contacto  from contacto where id_contacto=id_contacto_reserva) as 'emailContacto',
      id_codigo_producto_reserva,(select codigo from codigo_producto_reserva where id=id_codigo_producto_reserva) as 'codigoProducto',
      id_producto_reserva,(select producto from producto_reserva where id=id_producto_reserva) as 'producto',
      fecha_reserva as 'fechaReserva',id_usuario_reserva,(select nombre_usuario from usuario where id_usuario=id_usuario_reserva) as 'usuarioReserva',
      fecha_confirmacion_reserva as 'fechaConfirmacion',tl_agencia_reserva as 'tlAgencia',(select apellido_contacto from contacto where id_contacto=id_contacto_reserva),

      id_estatus,(select codigo from estatus_servicio where id=id_estatus) as 'estatus',tipo_reserva as 'tipo',tl_proveedor_reserva as 'tlProveedor',

      (select P.apellido from pasajero P where P.principal='SI' and P.id_reserva=reserva.id_reserva) as 'pasajero',formato_reserva as 'formato', fecha_clx as 'fechaClx',
      fecha_inicio as 'fechaIn'";

		if ($idUsuario == '0') {
			$sql .= " from reserva where id_usuario_reserva not in(" . $this->session->userdata('id') . ")";
		} else {
			$sql .= " from reserva where id_usuario_reserva=" . $this->session->userdata('id');
		}

		//$sql .= " and (tl_agencia_reserva!='' or tl_proveedor_reserva!='')";

		$sql .= " and formato_reserva='CTZ' and  fecha_inicio>'" . $fecha . "'         order by id_producto_reserva";

		$result = $this->classdb->select($sql);

		return $result;
	}

	/* public function verTodos($idUsuario = '0') {

      $anio = date("Y");
      $mes = date("m");

      $fecha = strtotime($anio . "-" . $mes . "-01 00:00:00");

      $sql = "select L.id, min(L.fecha_in)as 'fechaIn',L.id_reserva";
      $sql.=",(select numero_reserva from reserva where id_reserva=L.id_reserva) as 'numero_reserva'";
      $sql.=",(select nombre_cliente from cliente where id_cliente =(select id_cliente_reserva from reserva where id_reserva=L.id_reserva )) as 'cliente'";
      $sql.=",(select concat_ws(nombre_contacto,' ',apellido_contacto) from contacto where id_contacto =(select id_contacto_reserva from reserva where id_reserva=L.id_reserva )) as 'contacto'";

      $sql.=",(select email_contacto from contacto where id_contacto =(select id_contacto_reserva from reserva where id_reserva=L.id_reserva )) as 'emailContacto'";
      $sql.=",(select codigo from codigo_producto_reserva where id =(select id_codigo_producto_reserva from reserva where id_reserva=L.id_reserva )) as 'codigoProducto'";
      $sql.=",(select producto from producto_reserva where id =(select id_producto_reserva from reserva where id_reserva=L.id_reserva )) as 'producto'";
      $sql.=",(select fecha_reserva from reserva where id_reserva=L.id_reserva) as 'fechaReserva'";
      $sql.=",(select nombre_usuario from usuario where id_usuario =(select id_usuario_reserva from reserva where id_reserva=L.id_reserva )) as 'usuarioReserva'";
      $sql.=",(select fecha_confirmacion_reserva from reserva where id_reserva=L.id_reserva) as 'fechaConfirmacion'";
      $sql.=",(select tl_agencia_reserva from reserva where id_reserva=L.id_reserva) as 'tlAgencia'";
      $sql.=",(select codigo from estatus_servicio where id =(select id_estatus from reserva where id_reserva=L.id_reserva )) as 'estatus'";
      $sql.=",(select concat_ws(nombre,' ',apellido) from pasajero where principal='SI' and id_reserva=L.id_reserva ) as 'pasajero'";
      $sql.=",(select formato_reserva from reserva where id_reserva=L.id_reserva) as 'formato'";
      $sql.=",(select fecha_clx from reserva where id_reserva=L.id_reserva) as 'fechaClx'";
      $sql.=",(select tipo_reserva from reserva where id_reserva=L.id_reserva) as 'tipo'";
      $sql.=",(select tl_proveedor_reserva from reserva where id_reserva=L.id_reserva) as 'tlProveedor'";


      $sql.=" from linea_reserva L";

      if ($idUsuario == '0') {
      $sql.=" where (select id_usuario from usuario where id_usuario =(select id_usuario_reserva from reserva where id_reserva=L.id_reserva )) not in (" . $this->session->userdata('id') . ") ";
      } else {
      $sql.=" where (select id_usuario from usuario where id_usuario =(select id_usuario_reserva from reserva where id_reserva=L.id_reserva )) in (" . $this->session->userdata('id') . ") ";
      }

      $sql.="and ((select tl_agencia_reserva from reserva where id_reserva=L.id_reserva)!='' or (select tl_proveedor_reserva from reserva where id_reserva=L.id_reserva)!='')";


      $sql.=" and (L.fecha_in>'" . $fecha . "' or fecha_in='0') group by L.id_reserva";



      $result = $this->classdb->select($sql);
      return $result;
      } */

	public function verUltimo()
	{
		$sql = "select id_reserva from reserva order by id_reserva desc limit 0,1";
		$result = $this->classdb->select($sql);
		return $result;
	}

	public function eliminarTotalesReserva($idReserva)
	{
		$sql = "delete from totales_reserva where id_reserva=" . $idReserva;
		//$where = array('id_reserva' => $idReserva);
		//$this->classdb->delete('totales_reserva', $where);
		$this->classdb->select($sql);
	}

	public function eliminarTotalesCotizacion($idReserva, $numeroCotizacion)
	{
		$sql = "delete from totales_cotizacion where id_reserva=" . $idReserva . " and numero_cotizacion=" . $numeroCotizacion;
		//$where = array('id_reserva' => $idReserva);
		//$this->classdb->delete('totales_reserva', $where);
		$this->classdb->select($sql);
	}

	public function verTotalesReserva($id)
	{
		$sql = "select habitacion,precio_persona,isd,margen,iva,efectivo,ct,iva_total,total_x_pax from totales_reserva where id_reserva=" . $id;

		$result = $this->classdb->select($sql);
		return $result;
	}

	public function verTotalesCotizacion($id, $numeroCotizacion)
	{
		$sql = "select habitacion,precio_persona,isd,margen,iva,efectivo,ct,iva_total,total_x_pax from totales_cotizacion where id_reserva=" . $id . " and numero_cotizacion=" . $numeroCotizacion;

		$result = $this->classdb->select($sql);
		return $result;
	}

	public function actualizarTotalesProveedor($id, $proveedor, $isd, $margen, $iva, $ct, $comisionables, $noComisionables, $netoAgencia, $totalProveedorExcentoIva, $isdExcentoIva)
	{
		$datos = array(
			'total_proveedor' => $proveedor,
			'total_isd' => $isd,
			'total_margen' => $margen,
			'total_iva' => $iva,
			'total_ct' => $ct,
			'total_comisionable' => $comisionables,
			'total_no_comisionable' => $noComisionables,
			'total_neto_agencia' => $netoAgencia,
			'total_proveedor_no_objeto_iva' => $totalProveedorExcentoIva,
			'total_isd_no_objeto_iva' => $isdExcentoIva
		);

		$where = array('id_reserva' => $id);
		$this->classdb->update('reserva', $datos, $where);
	}

	public function verDatosFacturacionCliente($id)
	{
		$sql = "SELECT total_proveedor,
total_isd,
total_margen,
total_iva,
total_ct,
total_comisionable,
total_no_comisionable,
total_neto_agencia,
(SELECT SUM(iva_agencia) FROM linea_reserva WHERE id_reserva=reserva.id_reserva AND facturacion='SI' AND cotizacion=0 AND numero_cotizacion=0) AS 'ivaAgencia',
(SELECT SUM(total_comision_agencia) FROM linea_reserva WHERE id_reserva=reserva.id_reserva AND facturacion='SI' AND cotizacion=0 AND numero_cotizacion=0) AS 'comisionAgencia',
total_proveedor_no_objeto_iva,
total_isd_no_objeto_iva 
from reserva where id_reserva=" . $id;
		$result = $this->classdb->select($sql);
		return $result;
	}

	public function verDatosFacturacionClienteTkt($idReserva)
	{
		$sql = "select 
            sum(total_proveedor) as 'totalProveedor',
            sum(valor_isd) as 'isd',
            sum(valor_margen) as 'margen',
            sum(valor_iva) as 'iva',
            sum(valores_no_comisionables) as 'noComisionables',
            sum(valores_comisionables) as 'comisionables',
            sum(precio_ef_ch),
            sum(valor_ct) as 'ct',
            sum(iva_total),
            sum(precio_total),
            sum(comision_agencia) as 'comisionAgencia',
            sum(neto_agencia) as 'netoAgencia',
            sum(giftcard),
            sum(porcentaje),            
            sum(iva_agencia) as 'ivaAgencia',
            sum(total_comision_agencia) as 'totalComisionAgencia'

            from linea_reserva where facturacion='SI' and  id_reserva=" . $idReserva . " and numero_cotizacion=0 and tarifa_no_objeto_iva=0 and id_tipo_servicio =11";
		$result = $this->classdb->select($sql);
		return $result;
	}

	public function verDatosFacturacionClienteTktNoObjetoIva($idReserva)
	{
		$sql = "select 
            sum(total_proveedor) as 'totalProveedor',
            sum(valor_isd) as 'isd',
            sum(valor_margen) as 'margen',
            sum(valor_iva) as 'iva',
            sum(valores_no_comisionables) as 'noComisionables',
            sum(valores_comisionables) as 'comisionables',
            sum(precio_ef_ch),
            sum(valor_ct) as 'ct',
            sum(iva_total),
            sum(precio_total),
            sum(comision_agencia) as 'comisionAgencia',
            sum(neto_agencia) as 'netoAgencia',
            sum(giftcard),
            sum(porcentaje),            
            sum(iva_agencia) as 'ivaAgencia',
            sum(total_comision_agencia) as 'totalComisionAgencia'

            from linea_reserva where facturacion='SI' and  id_reserva=" . $idReserva . " and numero_cotizacion=0 and tarifa_no_objeto_iva=1 and id_tipo_servicio =11";
		$result = $this->classdb->select($sql);
		return $result;
	}

	public function verDatosFacturacionClienteIva0($id)
	{
		$sql = "select total_proveedor,total_isd,total_margen,total_iva,total_ct,total_comisionable,total_no_comisionable,total_neto_agencia,
            (select sum(iva_agencia) from linea_reserva where id_reserva=reserva.id_reserva and facturacion='SI' and cotizacion=0 and numero_cotizacion=0),(select sum(total_comision_agencia) from linea_reserva where id_reserva=reserva.id_reserva and facturacion='SI' and cotizacion=0 and numero_cotizacion=0)
            from reserva where id_reserva=" . $id;
		$result = $this->classdb->select($sql);
		return $result;
	}

	public function verDatosFacturacionClienteExcentoIva($id)
	{
		$sql = "select total_proveedor,total_isd,total_margen,total_iva,total_ct,total_comisionable,total_no_comisionable,total_neto_agencia,
            (select sum(iva_agencia) from linea_reserva where id_reserva=reserva.id_reserva and facturacion='SI' and cotizacion=0 and numero_cotizacion=0),(select sum(total_comision_agencia) from linea_reserva where id_reserva=reserva.id_reserva and facturacion='SI' and cotizacion=0 and numero_cotizacion=0)
            from reserva where id_reserva=" . $id;
		$result = $this->classdb->select($sql);
		return $result;
	}

	public function actualizarTlProveedor($idReserva, $fecha)
	{
		$datos = array(
			'tl_proveedor_reserva' => $fecha
		);
		$where = array(
			'id_reserva' => $idReserva
		);
		$this->classdb->update('reserva', $datos, $where);
	}

	public function verTlAgencia($idReserva)
	{
		$sql = "select min(fecha) as 'fecha' from pagos_reserva where id_reserva=" . $idReserva . " and estatus='PTE'";
		$result = $this->classdb->select($sql);
		return $result;
	}

	public function actualizarTlAgencia($idReserva, $fecha)
	{
		$datos = array(
			'tl_agencia_reserva' => $fecha
		);
		$where = array(
			'id_reserva' => $idReserva
		);
		$this->classdb->update('reserva', $datos, $where);
	}

	public function verNotificacionTlAgencia()
	{
		$sql = "SELECT
(SELECT numero_reserva FROM reserva WHERE id_reserva=P.id_reserva)AS 'numero_reserva',
P.id_reserva,
P.monto,
(SELECT nombre_usuario FROM usuario WHERE id_usuario IN(SELECT id_usuario_reserva FROM reserva WHERE id_reserva=P.id_reserva)) AS 'usuario',
(SELECT nombre_cliente FROM cliente WHERE id_cliente IN(SELECT id_cliente_reserva FROM reserva WHERE id_reserva=P.id_reserva))AS 'cliente',
P.fecha,
(SELECT MIN(fecha_in) FROM linea_reserva WHERE id_reserva=P.id_reserva)AS 'fechaIn'
from pagos_reserva P where P.estatus='PTE' and P.fecha<='" . date("Y-m-d", time()) . "' and (select id_usuario_reserva from reserva where id_reserva=P.id_reserva)=" . $this->session->userdata('id') . " order by P.fecha";
		$result = $this->classdb->select($sql);
		return $result;
	}

	public function verNotificacionTlAgenciaAdministrador()
	{

		$sql = "SELECT
(SELECT numero_reserva FROM reserva WHERE id_reserva=P.id_reserva)AS 'numero_reserva',
P.id_reserva,
P.monto,
(SELECT nombre_usuario FROM usuario WHERE id_usuario IN(SELECT id_usuario_reserva FROM reserva WHERE id_reserva=P.id_reserva)) AS 'usuario',
(SELECT nombre_cliente FROM cliente WHERE id_cliente IN(SELECT id_cliente_reserva FROM reserva WHERE id_reserva=P.id_reserva))AS 'cliente',
P.fecha,
(SELECT MIN(fecha_in) FROM linea_reserva WHERE id_reserva=P.id_reserva)AS 'fechaIn'
from pagos_reserva P where P.estatus='PTE' and P.fecha<='" . date("Y-m-d", time()) . "' and id_reserva in(select id_reserva from reserva where id_usuario_reserva not in(" . $this->session->userdata('id') . "))  order by (select id_usuario_reserva from reserva where id_reserva=P.id_reserva),P.fecha";

		$result = $this->classdb->select($sql);
		return $result;
	}

	public function verNotificacionTlProveedor()
	{

		$sql = "SELECT
(SELECT numero_reserva FROM reserva WHERE id_reserva=P.id_reserva)AS 'numero_reserva',
P.id_reserva,
P.monto,
(SELECT nombre_usuario FROM usuario WHERE id_usuario IN(SELECT id_usuario_reserva FROM reserva WHERE id_reserva=P.id_reserva)) AS 'usuario',
(select nombre_proveedor from proveedor where id_proveedor =P.id_proveedor)as 'proveedor',
P.fecha_pago,
(SELECT MIN(fecha_in) FROM linea_reserva WHERE id_reserva=P.id_reserva)AS 'fechaIn'
from pago_proveedor P where P.estatus='PTE'  and P.fecha_pago<='" . date("Y-m-d", time()) . "' and (select id_usuario_reserva from reserva where id_reserva=P.id_reserva)=" . $this->session->userdata('id') . " order by P.fecha_pago";

		$result = $this->classdb->select($sql);
		return $result;
	}

	public function verNotificacionTlProveedorAdministrador()
	{

		$sql = "SELECT
(SELECT numero_reserva FROM reserva WHERE id_reserva=P.id_reserva)AS 'numero_reserva',
P.id_reserva,
P.monto,
(SELECT nombre_usuario FROM usuario WHERE id_usuario IN(SELECT id_usuario_reserva FROM reserva WHERE id_reserva=P.id_reserva)) AS 'usuario',
(select nombre_proveedor from proveedor where id_proveedor =P.id_proveedor) as 'proveedor',
P.fecha_pago,
(SELECT MIN(fecha_in) FROM linea_reserva WHERE id_reserva=P.id_reserva)AS 'fechaIn'
from pago_proveedor P where P.estatus='PTE'  and P.fecha_pago<='" . date("Y-m-d", time()) . "' and id_reserva in(select id_reserva from reserva where id_usuario_reserva not in(" . $this->session->userdata('id') . "))  order by (select id_usuario_reserva from reserva where id_reserva=P.id_reserva),P.fecha_pago";

		$result = $this->classdb->select($sql);
		return $result;
	}

	public function ingresarFactura($idReserva, $fecha, $tipo, $numero, $tarifa0, $tarifa12, $importe, $estatus, $iva, $tarifaNoObjetoIva)
	{
		$datos = array(
			'id_reserva' => $idReserva,
			'fecha' => $fecha,
			'tipo' => $tipo,
			'tarifa0' => $tarifa0,
			'tarifa12' => $tarifa12,
			'importe' => $importe,
			'estatus' => $estatus,
			'iva' => $iva,
			'numero_factura' => $numero,
			'tarifa_no_objeto_iva' => $tarifaNoObjetoIva
		);
		$result = $this->classdb->insert('factura_reserva', $datos);
	}

	public function actualizarFactura($id, $fecha, $tipo, $numero, $tarifa0, $tarifa12, $importe, $estatus, $iva, $tarifaNoObjetoIva)
	{
		$datos = array(
			'fecha' => $fecha,
			'tipo' => $tipo,
			'tarifa0' => $tarifa0,
			'tarifa12' => $tarifa12,
			'importe' => $importe,
			'estatus' => $estatus,
			'iva' => $iva,
			'numero_factura' => $numero,
			'tarifa_no_objeto_iva' => $tarifaNoObjetoIva
		);
		$where = array(
			'id' => $id
		);
		$result = $this->classdb->update('factura_reserva', $datos, $where);
	}

	public function eliminarFactura($id)
	{
		$where = array('id' => $id);
		$this->classdb->delete('factura_reserva', $where);
	}

	public function verFacturaPorReserva($idReserva)
	{
		$sql = "select id,id_reserva,fecha,tipo,numero_factura,tarifa0,tarifa12,iva,importe,estatus,tarifa_no_objeto_iva, (select path from documento_electronico where id_reserva=factura_reserva.id_reserva and concat(estab,'-',ptoEmi,'-',secuencial)=factura_reserva.numero_factura ORDER BY PATH DESC LIMIT 1) as 'path' from factura_reserva where id_reserva=" . $idReserva;

		/*$sql = "select id,id_reserva,fecha,tipo,numero_factura,tarifa0,tarifa12,iva,importe,estatus,tarifa_no_objeto_iva";
		$sql.=",(select path from documento_electronico where conca)";
		$sql.=" from factura_reserva where id_reserva=" . $idReserva;*/




		$result = $this->classdb->select($sql);
		return $result;
	}

	public function verEstatusTotalesPorUsuario($idUsuario)
	{
		/* $sql = "select E.id_estatus,E.nombre_estatus, 
          (select count(id_reserva) from reserva where id_estatus=E.id_estatus and formato_reserva='CTZ' and id_usuario_reserva=" . $idUsuario . "),
          (select count(id_reserva) from reserva where id_estatus=E.id_estatus and formato_reserva='RSV' and id_usuario_reserva=" . $idUsuario . "),
          (select count(id_reserva) from reserva where id_estatus=E.id_estatus and formato_reserva='CTZ/RSV' and id_usuario_reserva=" . $idUsuario . ")
          from estatus E"; */
		$sql = "select E.id,E.codigo, 
(select count(id_reserva) from reserva where id_estatus=E.id and formato_reserva='CTZ' and id_usuario_reserva=" . $idUsuario . ") as 'total_cotizacion',
(select count(id_reserva) from reserva where id_estatus=E.id and (formato_reserva='RSV' or formato_reserva='CTZ/RSV') and id_usuario_reserva=" . $idUsuario . ")as 'total_reserva'
from estatus_servicio E where codigo not in('RCFMC')";

		$result = $this->classdb->select($sql);
		return $result;
	}

	public function verTotalGiftCard($idReserva)
	{
		$sql = "select sum(giftcard) as 'total' from linea_reserva where id_reserva=" . $idReserva . " and visible='SI' and cotizacion=0 and numero_cotizacion=0";
		$result = $this->classdb->select($sql);
		return $result;
	}

	public function verDatosMail($idReserva)
	{
		$sql = "SELECT id_reserva, 
numero_reserva,
(SELECT nombre_cliente FROM cliente WHERE id_cliente=id_cliente_reserva) AS 'cliente', 
(SELECT CONCAT(nombre_contacto,' ',apellido_contacto) FROM contacto WHERE id_contacto=id_contacto_reserva)AS 'contacto',
expediente,
(SELECT codigo FROM codigo_producto_reserva WHERE id=id_codigo_producto_reserva)AS 'codigo_producto_reserva',
(SELECT producto FROM producto_reserva WHERE id=reserva.id_producto_reserva)AS 'producto',
(SELECT COUNT(id) FROM pasajero WHERE id_reserva=reserva.id_reserva)AS 'pax',
fecha_inicio,
(SELECT codigo FROM estatus_servicio WHERE id=id_estatus)AS 'estatus',
(SELECT nombre_usuario FROM usuario WHERE id_usuario=id_usuario_reserva)AS 'usuario',
(SELECT email_contacto FROM contacto WHERE id_contacto=id_contacto_reserva)AS 'emailContacto'
from reserva where id_reserva=" . $idReserva;
		$result = $this->classdb->select($sql);
		return $result;
	}

	public function ingresarDetalle($id, $detalle)
	{
		$datos = array(
			'detalle' => $detalle
		);
		$where = array(
			'id_reserva' => $id
		);
		$this->classdb->update('reserva', $datos, $where);
	}

	public function verDetalle($idReserva)
	{
		$sql = "select detalle from reserva where id_reserva=" . $idReserva;
		$result = $this->classdb->select($sql);
		$detalle = '';
		foreach ($result as $row) {
			$detalle = $row['detalle'];
		}
		return $detalle;
	}

	/* public function verTodosConsulta($fechaInicio,$fechaFin) {
      $sql = "select id_reserva,numero_reserva,id_cliente_reserva,
      (select nombre_cliente from cliente where id_cliente=id_cliente_reserva),
      id_contacto_reserva,(select nombre_contacto from contacto where id_contacto=id_contacto_reserva),
      (select email_contacto  from contacto where id_contacto=id_contacto_reserva),
      id_codigo_producto_reserva,(select codigo from codigo_producto_reserva where id=id_codigo_producto_reserva),
      id_producto_reserva,(select producto from producto_reserva where id=id_producto_reserva) as 'producto',
      fecha_reserva,id_usuario_reserva,(select nombre_usuario from usuario where id_usuario=id_usuario_reserva),
      fecha_confirmacion_reserva,tl_agencia_reserva,(select apellido_contacto from contacto where id_contacto=id_contacto_reserva),

      id_estatus,(select codigo from estatus_servicio where id=id_estatus),tipo_reserva,tl_proveedor_reserva,

      (select P.apellido from pasajero P where P.principal='SI' and P.id_reserva=reserva.id_reserva),formato_reserva, fecha_clx,
      (select min(fecha_in) from linea_reserva where id_reserva=reserva.id_reserva)";



      $sql.=" from reserva where (tl_agencia_reserva!='' or tl_proveedor_reserva!='') order by id_producto_reserva";


      $result = $this->classdb->select($sql);
      return $result;
      } */

	public function verTodosConsulta($fechaInicio = '', $fechaFin = '')
	{
		$sql = "select id_reserva,numero_reserva,id_cliente_reserva,
      (select nombre_cliente from cliente where id_cliente=id_cliente_reserva) as 'cliente',
      id_contacto_reserva,(select nombre_contacto from contacto where id_contacto=id_contacto_reserva) as 'contacto',
      (select email_contacto  from contacto where id_contacto=id_contacto_reserva) as 'emailContacto',
      id_codigo_producto_reserva,(select codigo from codigo_producto_reserva where id=id_codigo_producto_reserva) as 'codigoProducto',
      id_producto_reserva,(select producto from producto_reserva where id=id_producto_reserva) as 'producto',
      fecha_reserva as 'fechaReserva',id_usuario_reserva,(select nombre_usuario from usuario where id_usuario=id_usuario_reserva) as 'usuarioReserva',
      fecha_confirmacion_reserva as 'fechaConfirmacion',tl_agencia_reserva as 'tlAgencia',(select apellido_contacto from contacto where id_contacto=id_contacto_reserva),

      id_estatus,(select codigo from estatus_servicio where id=id_estatus) as 'estatus',tipo_reserva as 'tipo',tl_proveedor_reserva as 'tlProveedor',

      (select P.apellido from pasajero P where P.principal='SI' and P.id_reserva=reserva.id_reserva) as 'pasajero',formato_reserva as 'formato', fecha_clx as 'fechaClx',
      fecha_inicio as 'fechaIn', numero_reserva_online";

		/* if ($idUsuario == '0') {
          $sql.=" from reserva where id_usuario_reserva not in(" . $this->session->userdata('id') . ")";
          } else {
          $sql.=" from reserva where id_usuario_reserva=" . $this->session->userdata('id');
          } */

		$sql .= " from reserva where  (tl_agencia_reserva!='' or tl_proveedor_reserva!='')";

		$sql .= " and fecha_inicio between '" . $fechaInicio . "' and '" . $fechaFin . "'         order by id_producto_reserva";

		$result = $this->classdb->select($sql);
		return $result;
	}

	public function verTodosConsultaReserva($fechaInicio = '', $fechaFin = '', $pasajero = '', $tipoFecha = 'ingreso', $operador = '', $numeroReserva = '', $reservaOnline = '', $agencia = '')
	{
		$sql = "select id_reserva,numero_reserva,id_cliente_reserva,
      (select nombre_cliente from cliente where id_cliente=id_cliente_reserva) as 'cliente',
      id_contacto_reserva,(select nombre_contacto from contacto where id_contacto=id_contacto_reserva) as 'contacto',
      (select email_contacto  from contacto where id_contacto=id_contacto_reserva) as 'emailContacto',
      id_codigo_producto_reserva,(select codigo from codigo_producto_reserva where id=id_codigo_producto_reserva) as 'codigoProducto',
      id_producto_reserva,(select producto from producto_reserva where id=id_producto_reserva) as 'producto',
      fecha_reserva as 'fechaReserva',id_usuario_reserva,(select nombre_usuario from usuario where id_usuario=id_usuario_reserva) as 'usuarioReserva',
      fecha_confirmacion_reserva as 'fechaConfirmacion',tl_agencia_reserva as 'tlAgencia',(select apellido_contacto from contacto where id_contacto=id_contacto_reserva),

      id_estatus,(select codigo from estatus_servicio where id=id_estatus) as 'estatus',tipo_reserva as 'tipo',tl_proveedor_reserva as 'tlProveedor',

      (select P.apellido from pasajero P where P.principal='SI' and P.id_reserva=reserva.id_reserva) as 'pasajero',formato_reserva as 'formato', fecha_clx as 'fechaClx',
      fecha_inicio as 'fechaIn', numero_reserva_online";

		/* if ($idUsuario == '0') {
          $sql.=" from reserva where id_usuario_reserva not in(" . $this->session->userdata('id') . ")";
          } else {
          $sql.=" from reserva where id_usuario_reserva=" . $this->session->userdata('id');
          } */

		$sql .= " from reserva where id_reserva<>0";

		//$sql.="  (tl_agencia_reserva!='' or tl_proveedor_reserva!='')";

		$sql .= " and formato_reserva in('RSV','CTZ/RSV')";

		if ($pasajero) {
			$sql .= " and (select P.apellido from pasajero P where P.principal='SI' and P.id_reserva=reserva.id_reserva) like '%" . $pasajero . "%'";
		}

		if ($operador) {
			$sql .= " and id_usuario_reserva = " . $operador;
		}

		if ($agencia) {
			$sql .= " and id_cliente_reserva = " . $agencia;
		}

		if ($numeroReserva) {
			$sql .= " and numero_reserva like '%" . $numeroReserva . "%'";
		}

		if ($reservaOnline) {
			$sql .= " and numero_reserva_online like '%" . $reservaOnline . "%'";
		}

		if ($tipoFecha == 'inicio') {
			$sql .= " and fecha_inicio between '" . $fechaInicio . "' and '" . $fechaFin . "' order by id_producto_reserva";
		}

		if ($tipoFecha == 'reserva') {
			$sql .= " and fecha_reserva between '" . $fechaInicio . "' and '" . $fechaFin . "' order by id_producto_reserva";
		}



		$result = $this->classdb->select($sql);
		return $result;
	}

	public function verTodosConsultaCotizacion($fechaInicio = '', $fechaFin = '', $pasajero = '', $tipoFecha = 'ingreso', $operador = '', $numeroReserva = '', $reservaOnline = '', $agencia = '')
	{
		$sql = "select id_reserva,numero_reserva,id_cliente_reserva,
      (select nombre_cliente from cliente where id_cliente=id_cliente_reserva) as 'cliente',
      id_contacto_reserva,(select nombre_contacto from contacto where id_contacto=id_contacto_reserva) as 'contacto',
      (select email_contacto  from contacto where id_contacto=id_contacto_reserva) as 'emailContacto',
      id_codigo_producto_reserva,(select codigo from codigo_producto_reserva where id=id_codigo_producto_reserva) as 'codigoProducto',
      id_producto_reserva,(select producto from producto_reserva where id=id_producto_reserva) as 'producto',
      fecha_reserva as 'fechaReserva',id_usuario_reserva,(select nombre_usuario from usuario where id_usuario=id_usuario_reserva) as 'usuarioReserva',
      fecha_confirmacion_reserva as 'fechaConfirmacion',tl_agencia_reserva as 'tlAgencia',(select apellido_contacto from contacto where id_contacto=id_contacto_reserva),

      id_estatus,(select codigo from estatus_servicio where id=id_estatus) as 'estatus',tipo_reserva as 'tipo',tl_proveedor_reserva as 'tlProveedor',

      (select P.apellido from pasajero P where P.principal='SI' and P.id_reserva=reserva.id_reserva) as 'pasajero',formato_reserva as 'formato', fecha_clx as 'fechaClx',
      fecha_inicio as 'fechaIn'";

		/* if ($idUsuario == '0') {
          $sql.=" from reserva where id_usuario_reserva not in(" . $this->session->userdata('id') . ")";
          } else {
          $sql.=" from reserva where id_usuario_reserva=" . $this->session->userdata('id');
          } */

		$sql .= " from reserva where  (tl_agencia_reserva is not null or tl_proveedor_reserva is not null)";

		$sql .= " and formato_reserva='CTZ' ";

		if ($pasajero) {
			$sql .= " and (select P.apellido from pasajero P where P.principal='SI' and P.id_reserva=reserva.id_reserva) like '%" . $pasajero . "%'";
		}

		if ($operador) {
			$sql .= " and id_usuario_reserva = " . $operador;
		}

		if ($agencia) {
			$sql .= " and id_cliente_reserva = " . $agencia;
		}

		if ($numeroReserva) {
			$sql .= " and numero_reserva like '%" . $numeroReserva . "%'";
		}

		if ($reservaOnline) {
			$sql .= " and numero_reserva_online like '%" . $reservaOnline . "%'";
		}

		if ($tipoFecha == 'inicio') {
			$sql .= " and fecha_inicio between '" . $fechaInicio . "' and '" . $fechaFin . "' order by id_producto_reserva";
		}

		if ($tipoFecha == 'reserva') {
			$sql .= " and fecha_reserva between '" . $fechaInicio . "' and '" . $fechaFin . "' order by id_producto_reserva";
		}

		//$sql .= "and  fecha_inicio between '" . $fechaInicio . "' and '" . $fechaFin . "'         order by id_producto_reserva";

		$result = $this->classdb->select($sql);
		return $result;
	}

	public function cambiarFechaInicio($idReserva, $fechaIn)
	{
		$fecha = strtotime($fechaIn);

		/*$datos = array(
			'fecha_inicio' => date("Y-m-d", $fecha)
		);
		$where = array(
			'id_reserva' => $idReserva
		);
		$this->classdb->update('reserva', $datos, $where);*/

		$sql = "select fecha_inicio from reserva where id_reserva=" . $idReserva;
        $result = $this->classdb->select($sql);
        $fechaInicio = '';
        foreach ($result as $row) {
            $fechaInicio = strtotime($row['fecha_inicio']);
        }
        if ($fecha < $fechaInicio) {
            $datos = array(
                'fecha_inicio' => date("Y-m-d", $fecha)
            );
            $where = array(
                'id_reserva' => $idReserva
            );
            $this->classdb->update('reserva', $datos, $where);
        }
	}

	public function verTlAgenciaReporte($desde, $hasta, $estatus)
	{

		$whereEstatus = '';
		if ($estatus != -1) {
			$whereEstatus = " and estatus='" . $estatus . "'";
		}

		$sql = "SELECT 
(SELECT numero_reserva FROM reserva WHERE id_reserva=pagos_reserva.id_reserva)AS 'numero_reserva',
id_reserva, 
monto,
(SELECT nombre_usuario FROM usuario WHERE usuario.id_usuario =(SELECT id_usuario_reserva FROM reserva WHERE reserva.id_reserva=pagos_reserva.id_reserva)) AS 'usuario',
(SELECT nombre_cliente FROM cliente WHERE cliente.id_cliente =(SELECT id_cliente_reserva FROM reserva WHERE reserva.id_reserva=pagos_reserva.id_reserva))AS 'cliente',
fecha, 
(SELECT fecha_inicio FROM reserva WHERE reserva.id_reserva=pagos_reserva.id_reserva) AS 'fecha_inicio',
estatus, 
(SELECT CONCAT(nombre,' ',apellido) FROM pasajero WHERE  pasajero.principal='SI' AND pasajero.id_reserva =pagos_reserva.id_reserva) AS 'pasajero',
(SELECT CONCAT(nombre_contacto,' ',apellido_contacto) FROM contacto WHERE contacto.id_contacto=(SELECT id_contacto_reserva FROM reserva WHERE reserva.id_reserva=pagos_reserva.id_reserva)) AS 'contacto'
from pagos_reserva  where  fecha between '" . $desde . "' and '" . $hasta . "'" . $whereEstatus;

		$result = $this->classdb->select($sql);

		return $result;
	}

	public function verPagoAgencia($desde, $hasta, $estatus)
	{

		$whereEstatus = '';
		if ($estatus != -1) {
			$whereEstatus = " and estatus='" . $estatus . "'";
		}

		$sql = " SELECT *,
(SELECT numero_reserva FROM reserva WHERE reserva.id_reserva=pagos_reserva.id_reserva) AS 'reserva',
(SELECT nombre_usuario FROM usuario WHERE id_usuario=(SELECT id_usuario_reserva FROM reserva WHERE reserva.id_reserva=pagos_reserva.id_reserva)) AS 'operador',
(SELECT nombre_cliente FROM cliente WHERE id_cliente=(SELECT id_cliente_reserva FROM reserva WHERE reserva.id_reserva=pagos_reserva.id_reserva)) AS 'agencia',
(SELECT descripcion FROM forma_pago WHERE forma_pago.id=pagos_reserva.forma_pago) AS 'formaPago',
(SELECT fecha_inicio FROM reserva WHERE reserva.id_reserva=pagos_reserva.id_reserva) AS 'fechaInicio',
(SELECT CONCAT(nombre,' ',apellido) FROM pasajero WHERE pasajero.id_reserva =pagos_reserva.id_reserva AND principal='SI') AS 'pasajero'
from pagos_reserva where fecha between '" . $desde . "' and '" . $hasta . "'" . $whereEstatus;

		$result = $this->classdb->select($sql);
		return $result;
	}

	public function verTlProveedorReporte()
	{




		$sql = "SELECT 
(SELECT numero_reserva FROM reserva WHERE id_reserva=P.id_reserva) AS 'numero_reserva',
P.id_reserva,
P.monto,
(SELECT nombre_usuario FROM usuario WHERE id_usuario IN(SELECT id_usuario_reserva FROM reserva WHERE id_reserva=P.id_reserva))AS 'usuario',
(SELECT nombre_proveedor FROM proveedor WHERE id_proveedor =P.id_proveedor)AS 'proveedor',
P.fecha_pago,
(SELECT MIN(fecha_in) FROM linea_reserva WHERE id_reserva=P.id_reserva)AS 'fecha_in',
P.estatus,
(SELECT CONCAT(nombre,' ',apellido) FROM pasajero WHERE pasajero.id_reserva =P.id_reserva AND principal='SI') AS 'pasajero'
from pago_proveedor P where P.estatus='PTE'  and P.fecha_pago<='" . date("Y-m-d", time()) . "'";

		$result = $this->classdb->select($sql);
		return $result;
	}

	public function verPagoProveedor($desde, $hasta, $estatus)
	{

		$whereEstatus = '';
		if ($estatus != -1) {
			$whereEstatus = " and estatus='" . $estatus . "'";
		}

		$sql = "select *, (select numero_reserva from reserva where reserva.id_reserva=pago_proveedor.id_reserva) as 'reserva'";
		$sql .= ", (select nombre_usuario from usuario where id_usuario=(select id_usuario_reserva from reserva where reserva.id_reserva=pago_proveedor.id_reserva)) as 'operador' ";
		$sql .= ", (select nombre_proveedor from proveedor where proveedor.id_proveedor=pago_proveedor.id_proveedor) as 'proveedor' ";

		$sql .= ", (select concat(nombre,' ',apellido) from pasajero where pasajero.id_reserva =pago_proveedor.id_reserva and principal='SI') as 'pasajero' ";

		$sql .= "from pago_proveedor where fecha_pago between '" . $desde . "' and '" . $hasta . "'" . $whereEstatus;

		$result = $this->classdb->select($sql);
		return $result;
	}

	public function verFacturaReporte($desde, $hasta, $estatus)
	{
		$whereEstatus = '';
		if ($estatus != -1) {
			$whereEstatus = " and estatus='" . $estatus . "'";
		}
		$sql = "select *";
		$sql .= ",(select numero_reserva from reserva where reserva.id_reserva=factura_reserva.id_reserva)as 'reserva'";
		$sql .= ", (select nombre_usuario from usuario where id_usuario=(select id_usuario_reserva from reserva where reserva.id_reserva=factura_reserva.id_reserva)) as 'operador' ";
		$sql .= ", (select nombre_cliente from cliente where id_cliente=(select id_cliente_reserva from reserva where reserva.id_reserva=factura_reserva.id_reserva)) as 'agencia' ";
		$sql .= ", (select fecha_inicio from reserva where reserva.id_reserva=factura_reserva.id_reserva) as 'fechaInicio' ";

		$sql .= ", (select concat(nombre,' ',apellido) from pasajero where pasajero.id_reserva =factura_reserva.id_reserva and principal='SI') as 'pasajero' ";

		$sql .= ", (select concat(nombre_contacto,' ',apellido_contacto) from contacto where contacto.id_contacto=(select id_contacto_reserva from reserva where reserva.id_reserva=factura_reserva.id_reserva)) as 'contacto'";

		$sql .= " from factura_reserva where fecha between '" . $desde . "' and '" . $hasta . "'" . $whereEstatus;

		$result = $this->classdb->select($sql);

		return $result;
	}

	public function getPrimeraCarga($id)
	{
		$sql = "select *  from reserva where id_reserva=" . $id;
		$result = $this->classdb->select($sql);
		return $result;
	}

	public function actualizarNumero($idReserva)
	{

		$datos = array(
			'numero_reserva' => $idReserva
		);
		$where = array(
			'id_reserva' => $idReserva
		);
		$this->classdb->update('reserva', $datos, $where);
	}
}
