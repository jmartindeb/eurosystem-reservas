<?php

$year = date("Y");
$mes = (int) (date("m")) - 3;
if ($mes < 10) {
    $mes = "0" . $mes;
}
$fechaInicio = $year . "-" . $mes . "-01";
?>
<!--
To change this template, choose Tools | Templates
and open the template in the editor.
-->
<!DOCTYPE html>
<html>

<head>
    <title>Eurolatina::Eurosystem</title>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <!-- link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous" -->
    <link href="<?php echo base_url(); ?>css/style.css" type="text/css" rel="stylesheet" media="all" />
    <script src="<?php echo base_url(); ?>js/jquery.js"></script>

    <link rel="stylesheet" href="<?php echo base_url(); ?>css/jqueryUi.css">
    <script src="<?php echo base_url(); ?>js/jqueryUi.js"></script>
    <script src="<?php echo base_url(); ?>js/jquery.dataTables.min.js"></script>
    <script src="<?php echo base_url(); ?>js/jquery.tablesorter.js"></script>
    <link href="<?php echo base_url(); ?>css/jquery.dataTables.css" type="text/css" rel="stylesheet" media="all" />
    <script src="<?php echo base_url(); ?>js/funcionesGlobales.js?v=20261203"></script>
    <script src="<?php echo base_url(); ?>js/<?php echo $controller; ?>/funciones.js?v=<?php echo (int) @filemtime(FCPATH . 'js/' . $controller . '/funciones.js'); ?>"></script>
    <script src="<?php echo base_url(); ?>js/jquery.preloaders.js"></script>
    <link rel="icon" type="image/x-icon" href="<?= base_url() ?>imagenes/isotipo.png">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <!--Bootstrap-->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto">
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
    <style>
        body {
            font-family: "Roboto", sans-serif !important;
        }

        .nav-link {
            color: black !important;
        }

        .table-borderless td,
        .table-borderless tr,
        .table-borderless th {
            border: none;
            margin: 0 !important;
            padding: 0.1rem !important;
        }

        .modal-xl {
            min-width: 80% !important;
        }

        .modal-header {
            background: #e9ecef;
        }
    </style>

</head>

<body>
    <div class="container-fluid">
        <nav class="navbar navbar-expand-lg navbar-light" style="background-color: #e3f2fd; color:black;">
            <a class="navbar-brand" href="#">
                <img src="<?= base_url() ?>imagenes/logoAzul.png" width="130" height="48" alt="euro">
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavDropdown">
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Administración
                        </a>
                        <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                            <a class="dropdown-item" href="<?= base_url() . 'index.php/tiposervicio?id=0' ?>">
                                Tipo de Servicio
                            </a>
                            <a class="dropdown-item" href="<?= base_url() . 'index.php/estatusservicio?id=0' ?>">
                                Estatus Servicio
                            </a>
                            <a class="dropdown-item" href="<?= base_url() . 'index.php/transfer?id=0' ?>">
                                Transfer
                            </a>
                            <a class="dropdown-item" href="<?= base_url() . 'index.php/codigoproducto?id=0' ?>">
                                Código Producto
                            </a>
                            <a class="dropdown-item" href="<?= base_url() . 'index.php/productoreserva?id=0' ?>">
                                Producto Reserva
                            </a>
                            <a class="dropdown-item" href="<?= base_url() . 'index.php/circulares?id=0' ?>">
                                Circulares
                            </a>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url() . 'index.php/reserva?id=0' ?>">Reserva</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url() . 'index.php/reserva/estatusTotales' ?>">Estatus Totales</a>
                    </li>
                    <li class="nav-item">
                        <?php if ($this->classnotificaciones->getNotificacion() == "1") { ?>
                            <a class="nav-link" href="<?= base_url() . 'index.php/notificacion' ?>">Tiene Pendientes</a>
                        <?php } else { ?>
                            <a class="nav-link" href="<?= base_url() . 'index.php/notificacion' ?>">Sin Pendientes</a>
                        <?php } ?>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url() . 'index.php/giftcard' ?>">Gift Card</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Consultas
                        </a>
                        <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                            <a class="dropdown-item" href="<?= base_url() .  'index.php/reserva/consulta?fechaInicio=' . date("Y-m-d") . '&fechaFin=' . date("Y-m-d") ?>">
                                Consulta Reservas
                            </a>
                            <a class="dropdown-item" href="<?= base_url() .  'index.php/reserva/consultaCotizacion?fechaInicio=' . date("Y-m-d") . '&fechaFin=' . date("Y-m-d") ?>">
                                Consulta Cotización
                            </a>
                            <a class="dropdown-item" href="<?= base_url() . 'index.php/reporte/timeLimitAgencia' ?>">
                                Time Limit Agencia
                            </a>
                            <a class="dropdown-item" href="<?= base_url() . 'index.php/reporte/factura' ?>">
                                Reporte Facturas
                            </a>
                            <a class="dropdown-item" href="<?= base_url() . 'index.php/reporte/timeLimitProveedor' ?>">
                                Time Limit Proveedor
                            </a>
                            <a class="dropdown-item" href="<?= base_url() . 'index.php/reporte/pagoProveedor' ?>">
                                Pago Proveedor
                            </a>
                            <a class="dropdown-item" href="<?= base_url() . 'index.php/reporte/emisionBoletos' ?>">
                                Emisión de Boletos
                            </a>
                            <a class="dropdown-item" href="<?= base_url() . 'index.php/reporte/idenproveedor' ?>">
                                Iden Proveedor
                            </a>
                            <a class="dropdown-item" href="<?= base_url() . 'index.php/reporte/localizadorAgencia' ?>">
                                Localizador Agencia
                            </a>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" target="_blank" href="<?= base_url() . 'index.php/expediente' ?>">Expediente</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <?= strtoupper($this->session->userdata('usuario')) ?>
                        <a class="nav-link" href="<?= base_url() . 'index.php/login/cerrarSesion' ?>" style="padding: 0; color:blue !important;">
                            Cerrar Sesión
                        </a>
                    </li>
                </ul>
            </div>
        </nav>