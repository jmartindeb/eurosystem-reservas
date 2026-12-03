<!doctype html>
<html lang="es">

<head>
	<meta charset="utf-8">
	<title>Eurosystem::Iniciar Sesión</title>
	<link rel="icon" type="image/x-icon" href="<?= base_url() ?>imagenes/isotipo.png">
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
	<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.3.1/css/all.css">
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
	<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

	<style>
		html,
		body {
			background-color: white;
			background-image: linear-gradient(to bottom right, white, white, skyblue, blue);
			background-repeat: no-repeat;
			height: 100%;
			font-family: 'Verdana', sans-serif;
		}

		.container {
			height: 100%;
		}

		.card {
			height: 320px;
			margin-top: auto;
			margin-bottom: auto;
			width: 400px;
			background-color: rgba(0, 0, 0, 0.5) !important;
		}

		.card-header h3 {
			color: white;
		}

		.input-group-prepend span {
			width: 50px;
			background-color: #6398f0;
			color: black;
			border: 0 !important;
		}
	</style>
</head>

<body>
	<div class="container">
		<br>
		<div class="row">
			<div class="col-4"></div>
			<div class="col-8">
				<img src="<?php echo base_url(); ?>imagenes/logoeurosystem.png" alt="Logo de Eurolatina">
			</div>
		</div>
		<br>
		<div class="row">
			<div class="col-4"></div>
			<div class="col-8">
				<div class="card">
					<div class="card-header">
						<h3>Sistema de Reservas</h3>
						<div class="form-group">
							<?php
							if (isset($_SESSION["error"])) {
								$error = $_SESSION["error"];
								echo '<div class="alert alert-danger alert-dismissible fade show" id="success-alert">' .
									$error
									. '</div>';
							}
							?>
						</div>
					</div>
					<div class="card-body">
						<form action="<?php echo base_url(); ?>index.php/login/verificarLogin" method="post" autocomplete="off">
							<div class="input-group form-group">
								<div class="input-group-prepend">
									<span class="input-group-text"><i class="fas fa-user"></i></span>
								</div>
								<input type="text" class="form-control" placeholder="Usuario" name="usuario" required="">

							</div>
							<div class="input-group form-group">
								<div class="input-group-prepend">
									<span class="input-group-text"><i class="fas fa-key"></i></span>
								</div>
								<input type="password" class="form-control" placeholder="Password" name="password" required="" autocomplete="new-password">
							</div>
							<div class="form-group">
								<button type="submit" class="btn btn-primary btn-rounded float-right"><i class="fas fa-sign-in-alt"></i>
									Ingresar
								</button>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
	<script>
		var error = '<?php
						if (isset($error)) {
							echo $error;
						} else {
							echo "";
						}
						?>';
		if (error !== '') {
			$("#success-alert").fadeTo(600, 500).slideUp(500, function() {
				$("#success-alert").slideUp();
			});
		}
	</script>
</body>

</html>
