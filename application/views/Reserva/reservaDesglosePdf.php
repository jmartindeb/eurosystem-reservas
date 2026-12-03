<!DOCTYPE html>
<html lang="es">

<head>
	<meta charset="utf-8">
	<title>Confirmación y liquidación de reserva {{RESERVA_NRO}}</title>
	<!--
  ESTILOS ADAPTADOS A TCPDF:
  - Sin position:fixed, flexbox ni grid.
  - background-color / bgcolor (TCPDF no entiende "background:").
  - Relleno con cellpadding en <table> (TCPDF ignora padding en td).
  - Todas las celdas con width explícito (también en tablas anidadas).
  - Estilos críticos en línea; las clases solo para color/peso.
-->
	<style>
		body {
			font-family: dejavusans;
			font-size: 9pt;
			color: #13263A;
		}

		.muted {
			color: #4A5A6A;
		}

		.h2 {
			font-size: 8.5pt;
			font-weight: bold;
			color: #1F6FB2;
			text-transform: uppercase;
		}

		.ok {
			color: #166534;
			font-weight: bold;
		}

		.th {
			font-weight: bold;
			background-color: #EEF4F9;
			border-bottom: 0.5px solid #C9D6E2;
		}

		.td {
			border-bottom: 0.5px solid #E1E8EF;
		}

		.footer {
			font-size: 7.5pt;
			color: #4A5A6A;
			border-top: 0.5px solid #C9D6E2;
		}
	</style>
</head>

<body>
	<?php
	$utf8 = function ($s) {
		$s = (string) $s;
		return mb_check_encoding($s, 'UTF-8') ? $s : mb_convert_encoding($s, 'UTF-8', 'ISO-8859-1');
	};
	$h = function ($s) use ($utf8) {
		return htmlspecialchars($utf8($s), ENT_QUOTES, 'UTF-8');
	};
	$money = function ($v) {
		return number_format(round((float) $v, 2), 2, '.', ',');
	};
	$totalRCB = 0;
	foreach ($pagos as $pag) {
		if ($pag['estatus'] == 'RCB') {
			$totalRCB += round($pag['monto'], 2);
		}
	}
	$saldo = $servicios['total'] - $totalRCB;
	$saldo = round($saldo, 2);
	$partesAgencia = preg_split('/\s+[-–]\s+/u', $utf8($datosReserva['agencia']));
	$agenciaCorto  = $partesAgencia[0];
	$pax          = (int) $datosReserva['pax'];
	$porPax       = $pax > 0 ? $factura['totalServicio'] / $pax : 0;
	$comisionPorc = $servicios['comisionable'] > 0 ? round($servicios['totalComision'] * 100 / $servicios['comisionable']) : 0;
	$logo = base_url() . 'imagenes/logoAzul.png';

	// Colores reutilizados
	$cBorde = '#C9D6E2';
	$cLinea = '#E1E8EF';
	$cHead  = '#EEF4F9';
	$cAzul  = '#1F6FB2';
	$cMuted = '#4A5A6A';
	$tdGrid = 'border-bottom:0.5px solid ' . $cLinea . ';';
	?>

	<!-- ======================= PÁGINA 1 ======================= -->

	<table width="100%" cellpadding="0">
		<tr>
			<td width="60%">
				<img src="<?php echo $logo; ?>" alt="EuroLatina" width="85"><br>
				<span style="font-size: 13pt; font-weight: bold;">Confirmación y liquidación de reserva desglose</span><br>
				<span class="muted" style="font-size: 8pt;">Documento para la agencia de viajes · Valores en USD</span>
			</td>
			<td width="40%" align="right">
				<span class="muted" style="font-size: 8pt;">Reserva Nro.</span><br>
				<span style="font-size: 20pt; font-weight: bold;"><?php echo $datosReserva['numeroReserva']; ?></span><br>
				<span style="font-size: 7.5pt; font-weight: bold; background-color: #E3EEF8; color: #174F80;">&nbsp;<?php echo $datosReserva['nombre_estatus']; ?>&nbsp;</span>
				&nbsp;
				<span style="font-size: 7.5pt; font-weight: bold; background-color: <?php echo $saldo > 0 ? '#FEF3C7' : '#DCFCE7'; ?>; color: <?php echo $saldo > 0 ? '#B45309' : '#166534'; ?>;">&nbsp;<?php echo $saldo > 0 ? 'Pendiente' : 'Pagada'; ?>&nbsp;</span><br>
				<span class="muted" style="font-size: 8pt;">Emitido: <?php echo date('d/m/Y'); ?></span>
			</td>
		</tr>
	</table>
	<table width="100%" cellpadding="0">
		<tr>
			<td width="100%" style="border-bottom: 1.5px solid #1F6FB2; font-size: 3pt;">&nbsp;</td>
		</tr>
	</table>
	<br>

	<table width="100%" cellpadding="2">
		<tr>
			<td width="17%" class="muted">Agencia</td>
			<td width="35%" style="font-weight: bold;"><?php echo strtoupper($datosReserva['agencia']); ?></td>
			<td width="17%" class="muted">Fecha de reserva</td>
			<td width="31%" style="font-weight: bold;"><?php echo $datosReserva['fechaReserva']; ?></td>
		</tr>
		<tr>
			<td width="17%" class="muted">Contacto agencia</td>
			<td width="35%" style="font-weight: bold;"><?php echo strtoupper($datosReserva['contactoAgencia']); ?></td>
			<td width="17%" class="muted">Fechas de viaje</td>
			<td width="31%" style="font-weight: bold;"><?php echo $datosReserva['fecha_inicio']; ?></td>
		</tr>
		<tr>
			<td width="17%" class="muted">Ejecutiva Eurolatina</td>
			<td width="35%" style="font-weight: bold;"><?php echo strtoupper($datosReserva['operador']); ?></td>
			<td width="17%" class="muted">Destino · Pasajeros</td>
			<td width="31%" style="font-weight: bold;"><?php echo strtoupper($datosReserva['producto']); ?> · <?php echo $datosReserva['pax']; ?> Adultos</td>
		</tr>
	</table>

	<br>
	<div class="h2">Pasajeros</div>
	<table width="100%" cellpadding="4">
		<tr>
			<td width="6%" class="th" bgcolor="#EEF4F9">#</td>
			<td width="44%" class="th" bgcolor="#EEF4F9">Apellidos y nombres</td>
			<td width="18%" class="th" bgcolor="#EEF4F9">Documento</td>
			<td width="14%" class="th" bgcolor="#EEF4F9">Tipo</td>
			<td width="18%" class="th" bgcolor="#EEF4F9">Habitación</td>
		</tr>
		<?php
		$i = 1;
		foreach ($rooming as $room) {
		?>
			<tr>
				<td width="6%" style="<?php echo $tdGrid; ?>"><?php echo $i; ?></td>
				<td width="44%" style="<?php echo $tdGrid; ?>">
					<?php echo $h(mb_strtoupper($utf8($room['apellido']) . ', ' . $utf8($room['nombre']), 'UTF-8')); ?>
				</td>
				<?php if (trim($room['cedula']) == '') { ?>
					<td width="18%" style="<?php echo $tdGrid; ?>">Pendiente</td>
				<?php } else { ?>
					<td width="18%" style="<?php echo $tdGrid; ?>"><?php echo $h($room['cedula']); ?></td>
				<?php } ?>
				<td width="14%" style="<?php echo $tdGrid; ?>"><?php echo $room['tipoPax']; ?></td>
				<td width="18%" style="<?php echo $tdGrid; ?>"><?php echo $room['habitacion']; ?></td>
			</tr>
		<?php
			$i++;
		}
		?>
	</table>

	<br>
	<div class="h2">Servicios confirmados</div>
	<table width="100%" cellpadding="4">
		<tr>
			<td width="10%" class="th" bgcolor="#EEF4F9">Estado</td>
			<td width="8%" class="th" bgcolor="#EEF4F9">Tipo</td>
			<td width="42%" class="th" bgcolor="#EEF4F9">Servicio</td>
			<td width="20%" class="th" bgcolor="#EEF4F9">Inicio</td>
			<td width="20%" class="th" bgcolor="#EEF4F9">Fin</td>
		</tr>
		<?php
		foreach ($linea as $lin) {
		?>
			<tr>
				<td width="10%" style="<?php echo $tdGrid; ?>"><?php echo $lin['estatus']; ?></td>
				<td width="8%" style="<?php echo $tdGrid; ?>"><?php echo $lin['tipoServicio']; ?></td>
				<td width="42%" style="<?php echo $tdGrid; ?>"><?php echo $lin['servicio']; ?></td>
				<td width="20%" style="<?php echo $tdGrid; ?>"><?php echo $lin['ciudadIn'] ? $lin['ciudadIn'] . '-' : ''; ?><?php echo $lin['fechaIn']; ?></td>
				<td width="20%" style="<?php echo $tdGrid; ?>"><?php echo $lin['ciudadOut'] ? $lin['ciudadOut'] . '-' : ''; ?><?php echo $lin['fechaOut']; ?></td>
			</tr>
		<?php
		}
		?>
	</table>

	<br><br>
	<!-- Cajas: tabla externa 49% | 2% | 49%; tablas internas con anchos fijos -->
	<table width="100%" cellpadding="7">
		<tr>
			<td width="49%" style="border: 0.5px solid #C9D6E2;">
				<table width="100%" cellpadding="2">
					<tr>
						<td width="100%" colspan="2" style="font-size: 10pt; font-weight: bold;">PRECIO SUGERIDO</td>
					</tr>
					<tr>
						<td width="100%" colspan="2" class="muted" style="font-size: 8pt;">Venta al público · referencial · IVA incluido</td>
					</tr>
					<tr>
						<td width="65%" class="td">Por pasajero</td>
						<td width="35%" class="td" align="right" style="font-weight: bold;"><?php echo $money($porPax); ?></td>
					</tr>
					<tr>
						<td width="65%" class="muted">Tarifa 0%</td>
						<td width="35%" align="right"><?php echo number_format(round($factura['tarifa0'], 2), 2, '.', ','); ?></td>
					</tr>
					<tr>
						<td width="65%" class="muted">No objeto de IVA</td>
						<td width="35%" align="right"><?php echo number_format(round($factura['tarifaNoObjetoIva'], 2), 2, '.', ','); ?></td>
					</tr>
					<tr>
						<td width="65%" class="muted">Base tarifa 15%</td>
						<td width="35%" align="right"><?php echo number_format(round($factura['tarifa1'], 2), 2, '.', ','); ?></td>
					</tr>
					<tr>
						<td width="65%" class="muted">IVA 15%</td>
						<td width="35%" align="right"><?php echo number_format(round($factura['ivaServicio'], 2), 2, '.', ','); ?></td>
					</tr>
					<tr>
						<td width="65%" style="font-weight: bold; border-top: 0.8px solid #13263A;">Total sugerido (<?php echo $datosReserva['pax']; ?> pax)</td>
						<td width="35%" align="right" style="font-weight: bold; font-size: 12pt; border-top: 0.8px solid #13263A;"><?php echo number_format(round($factura['totalServicio'], 2), 2, '.', ','); ?></td>
					</tr>
					<tr>
						<td width="100%" colspan="2" class="muted" style="font-size: 7.5pt;">Precio recomendado. La agencia fija libremente el precio final a su cliente.</td>
					</tr>
				</table>
			</td>
			<td width="2%"></td>
			<td width="49%" bgcolor="#F5F9FD" style="border: 1.5px solid #1F6FB2;">
				<table width="100%" cellpadding="2">
					<tr>
						<td width="100%" colspan="2" style="font-size: 10pt; font-weight: bold; color: #1F6FB2;">VALORES NETOS A PAGAR AGENCIA</td>
					</tr>
					<tr>
						<td width="100%" colspan="2" class="muted" style="font-size: 8pt;">Monto que la agencia paga a Eurolatina</td>
					</tr>
					<tr>
						<td width="65%" class="td">Valores comisionables</td>
						<td width="35%" class="td" align="right"><?php echo $money($servicios['comisionable']); ?></td>
					</tr>
					<tr>
						<td width="65%" class="muted">(−) Comisión agencia <?php echo $comisionPorc; ?>%</td>
						<td width="35%" align="right">−<?php echo $money($servicios['totalComision']); ?></td>
					</tr>
					<tr>
						<td width="65%" class="muted">(+) Valores no comisionables</td>
						<td width="35%" align="right"><?php echo $money($servicios['noComisionable']); ?></td>
					</tr>
					<tr>
						<td width="65%" class="muted">Subtotal</td>
						<td width="35%" align="right"><?php echo $money($servicios['subtotal']); ?></td>
					</tr>
					<tr>
						<td width="65%" class="muted">IVA</td>
						<td width="35%" align="right"><?php echo $money($servicios['ivaTotal']); ?></td>
					</tr>
					<tr>
						<td width="65%" style="font-weight: bold; border-top: 0.8px solid #13263A;">Total neto a pagar</td>
						<td width="35%" align="right" style="font-weight: bold; font-size: 12pt; color: #1F6FB2; border-top: 0.8px solid #13263A;"><?php echo $money($servicios['total']); ?></td>
					</tr>
				</table>
			</td>
		</tr>
	</table>

	<br><br>
	<div class="h2">Pagos recibidos</div>
	<table width="100%" cellpadding="4">
		<tr>
			<td width="18%" class="th" bgcolor="#EEF4F9">Fecha</td>
			<td width="50%" class="th" bgcolor="#EEF4F9">Forma de pago</td>
			<td width="16%" class="th" bgcolor="#EEF4F9">Estado</td>
			<td width="16%" class="th" bgcolor="#EEF4F9" align="right">Valor</td>
		</tr>
		<?php
		foreach ($pagos as $pag) {
		?>
			<tr>
				<td width="18%" class="td"><?php echo $pag['fecha']; ?></td>
				<td width="50%" class="td"><?php echo $pag['formaPago']; ?></td>
				<td width="16%" class="td"><?php echo $pag['estatus']; ?></td>
				<td width="16%" class="td" align="right"><?php echo $money($pag['monto']); ?></td>
			</tr>
		<?php
		}
		?>
		<?php if (count($pagos) == 0) { ?>
			<tr>
				<td width="100%" colspan="4" class="muted">Aún no se registran pagos.</td>
			</tr>
		<?php } ?>
	</table>
	<table width="100%" cellpadding="4">
		<tr>
			<td width="100%" align="right" style="font-size: 9.5pt;">
				Total pagado <b><?php echo $money($totalRCB); ?></b>
				&nbsp;&nbsp;&nbsp;&nbsp;
				Saldo pendiente <b style="color: <?php echo $saldo > 0 ? '#B45309' : '#166534'; ?>;"><?php echo $money($saldo); ?></b>
			</td>
		</tr>
	</table>

	<!-- Pie (TCPDF no soporta position:fixed: va como contenido normal) -->
	<br><br>
	<table width="100%" cellpadding="3">
		<tr>
			<td width="100%" class="footer">Eurolatina Cía. Ltda. · Roca E6-09 y Juan León Mera, Quito · (593-2) 2545881 · eurolatina.travel</td>
		</tr>
	</table>


	<!-- ======================= PÁGINA 2 ======================= -->
	<br pagebreak="true" />

	<table width="100%" cellpadding="0">
		<tr>
			<td width="50%"><img src="<?php echo $logo; ?>" alt="EuroLatina" width="85"></td>
			<td width="50%" align="right" class="muted" style="font-size: 8.5pt;">Reserva <?php echo $h($datosReserva['numeroReserva']); ?> · <?php echo strtoupper($h($agenciaCorto)); ?></td>
		</tr>
	</table>
	<table width="100%" cellpadding="0">
		<tr>
			<td width="100%" style="border-bottom: 1.5px solid #1F6FB2; font-size: 3pt;">&nbsp;</td>
		</tr>
	</table>

	<br>
	<div class="h2">Cómo pagar</div>
	<table width="100%" cellpadding="6">
		<tr>
			<td width="32%" style="border: 0.5px solid #C9D6E2;">
				<b>Transferencia</b><br>
				<span class="muted">Banco Internacional<br>Cuenta corriente Nº 185662<br>Eurolatina Cía. Ltda. · RUC 1791143388001</span>
			</td>
			<td width="2%"></td>
			<td width="32%" style="border: 0.5px solid #C9D6E2;">
				<b>Tarjeta de crédito o débito</b><br>
				<span class="muted">Botón de pagos en línea:</span><br>
				<a href="<?php echo $urlPagoTarjeta; ?>" style="color: #1F6FB2;">Pagar con tarjeta</a><br>
				<span style="font-size: 8pt; font-weight: bold; color: #92400E;">Si usa este medio se cobrará el precio de venta sugerido.</span>
			</td>
			<td width="2%"></td>
			<td width="32%" style="border: 0.5px solid #C9D6E2;">
				<b>Cheque</b><br>
				<span class="muted">En dólares, a nombre de Eurolatina Cía. Ltda., de banco ecuatoriano.</span>
			</td>
		</tr>
	</table>
	<br><br>
	<table width="100%" cellpadding="6">
		<tr>
			<td width="100%" bgcolor="#EEF4F9" style="font-size: 8.5pt;">
				Los <b>valores netos a pagar por la agencia</b>, al no ser precios de venta final, deben ser abonados por transferencia, cheque o efectivo.
			</td>
		</tr>
	</table>
	<br><br>

	<table width="100%" cellpadding="0">
		<tr>
			<td width="48%">
				<b>1. Pago y documentos de viaje</b>
				<ul>
					<li>Los vouchers se entregan una vez recibido el pago total, en la fecha que la agencia los requiera.</li>
					<li>La prestación de los servicios está condicionada a recibir el pago antes de su inicio.</li>
					<li>Si el pasajero pierde el voucher, el servicio se cobrará directamente en destino.</li>
				</ul>
			</td>
			<td width="4%"></td>
			<td width="48%">
				<b>2. Cancelaciones y cambios</b>
				<ul>
					<li>Anulación el día anterior o el día de llegada: gastos de no-show según la política de cada operador.</li>
					<li>Circuitos: anulación dentro de los 30 días previos a la salida genera gastos según el proveedor, más el 100% de boletos aéreos, de tren o barco ya emitidos.</li>
					<li>Salidas especiales o grupales: penalidades indicadas en cada caso.</li>
					<li>Reservas <b>no reembolsables</b>: no admiten cambios (nombres, fechas u otros) y su anulación tiene 100% de gastos.</li>
					<li>Cambios o cancelaciones voluntarios del pasajero, una vez contratados los servicios, no generan devolución.</li>
				</ul>
			</td>
		</tr>
		<tr>
			<td width="48%">
				<b>3. Documentación, visados y salud</b>
				<ul>
					<li>La entrada a cada país es decisión de sus autoridades migratorias; Eurolatina no tramita reclamos por este concepto.</li>
					<li>Obtener visados es responsabilidad de la agencia y los pasajeros. Eurolatina entrega, a través de la agencia, la carta de confirmación de servicios con fechas de ingreso y salida.</li>
					<li>Consulte en cada embajada los requisitos de visado y salud, incluida la vacuna contra la fiebre amarilla.</li>
					<li>Los precios son para pasajeros de nacionalidad ecuatoriana. Informe con antelación cualquier otra nacionalidad.</li>
				</ul>
			</td>
			<td width="4%"></td>
			<td width="48%">
				<b>4. En destino</b>
				<ul>
					<li>Algunas ciudades cobran tasas locales que el hotel cobra directamente al pasajero a su llegada.</li>
					<li>Los traslados incluyen 1 maleta por persona. Equipaje adicional se cotiza aparte y se paga en destino.</li>
					<li>La cama matrimonial depende de la disponibilidad del hotel al momento del check-in; si no es posible, se asigna habitación con 2 camas.</li>
				</ul>
			</td>
		</tr>
	</table>

	<br>
	<table width="100%" cellpadding="7">
		<tr>
			<td width="100%" bgcolor="#FFF7EE" style="border: 0.5px solid #E8B98A;">
				<b style="color: #92400E;">5. Responsabilidad de la agencia</b>
				<ul>
					<li>Lea este documento en su totalidad: al recibirlo se entienden aceptados los servicios, las políticas de pago y de cancelación.</li>
					<li>Transmita toda esta información a su cliente y asegúrese de su aceptación.</li>
					<li>Verifique los datos de pasajeros y servicios (y el itinerario adjunto). Informe cualquier discrepancia de inmediato; de lo contrario, se emitirá la documentación con estos datos.</li>
				</ul>
			</td>
		</tr>
	</table>

	<br><br>
	<table width="100%" cellpadding="3">
		<tr>
			<td width="100%" class="footer">Eurolatina Cía. Ltda. · Roca E6-09 y Juan León Mera, Quito · (593-2) 2545881 · eurolatina.travel</td>
		</tr>
	</table>

</body>

</html>
