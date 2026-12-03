$(document).ready(function () {
	$("#btnVerificar").click(function () {
		var codigo = $("#codProducto").val();
		var fechaIn = $("#fechaIn").val();
		$("#divHoteleria").html("");

		if (!codigo) {
			swal("Aviso", "Elija un código de producto", "warning");
			return;
		}

		var dbl = $("#dbl").val();
		var sgl = $("#sgl").val();
		var tpl = $("#tpl").val();
		var cuad = $("#cuad").val();
		var chd = $("#chd").val();
		var junior = $("#junior").val();
		var terceraEdad = $("#terceraEdad").val();
		$.ajax({
			type: "POST",
			dataType: "text",
			url: "cargaautomatica/verificarVigenciaAjax",
			data: {
				codigo: codigo,
				fechaIn: fechaIn,
				dbl: dbl,
				tpl: tpl,
				sgl: sgl,
				cuad: cuad,
				chd: chd,
				junior: junior,
				terceraEdad: terceraEdad,
			},
			beforeSend: function () {
				showLoading();
			},
			success: function (datos) {
				swal.close();
				if (!datos) {
					swal(
						"Aviso",
						"No existen vigencias para los parámetros seleccionados",
						"warning",
					);
					return;
				}
				$("#divHoteleria").html(datos);
			},
			error: function () {
				swal.close();
				swal("Error", "Ocurrió un error en el servidor", "error");
			},
		});
	});

	$("#formCargaAutomatica").on("submit", async function (e) {
		e.preventDefault();

		const $form = $(this);
		const $checks = $("input[name='servicio[]']");
		const $fechas = $("input[name='fechaIn[]']");
		const $habitaciones = $(
			"#dbl, #tpl, #sgl, #cuad, #chd, #junior, #terceraEdad",
		);

		const seleccionados = $checks.filter(":checked").length;

		if (seleccionados === 0) {
			swal("Aviso", "Debe seleccionar al menos un servicio", "warning");
			return;
		}

		const fechasSeleccionadas = [];

		$checks.each(function (index) {
			if (this.checked) {
				const fecha = $fechas.eq(index).val();
				if (fecha) fechasSeleccionadas.push(fecha);
			}
		});

		const todasIguales =
			fechasSeleccionadas.length > 0 &&
			fechasSeleccionadas.every((f) => f === fechasSeleccionadas[0]);

		if (!todasIguales) {
			const confirmar = await question();
			if (!confirmar) return;
		}

		const algunoMayor = $habitaciones
			.toArray()
			.some((el) => parseInt(el.value) > 0);

		if (!algunoMayor) {
			swal(
				"Aviso",
				"Debe ingresar un valor mayor a 0 en el tipo de habitación",
				"warning",
			);
			return;
		}

		showLoading();
		this.submit();
	});

	async function question() {
		return swal({
			title: "Confirmación",
			text: "Todas las líneas seleccionadas deben tener la misma Fecha IN. ¿Deseas continuar con el procesamiento?",
			icon: "warning",
			buttons: ["Cancelar", "Continuar"],
		});
	}
});
