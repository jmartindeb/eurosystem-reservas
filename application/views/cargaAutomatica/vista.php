<link href="<?php echo base_url(); ?>css/tabla/style.css" type="text/css" media="all" rel="stylesheet">

<div class="divTituloModulo">Carga Automática de Productos</div>
<div class="divContenidoModulo">
    <div class="divTituloModulo">Datos Reserva</div>
    <div class="divContenidoModulo">
        <table border="0" width="100%">
            <tr>
                <td width="100px">Identificador</td>
                <td><?php echo $reserva['numeroReserva']; ?></td>
                <td width="110px">Fecha RSV/CTZ</td>
                <td><?php echo $reserva['fechaReserva']; ?></td>
                <td width="80px">Cod. Producto</td>
                <td><?php echo $reserva['codigo']; ?></td>


            </tr>
            <tr>
                <td>Operadora</td>
                <td><?php echo strtoupper($reserva['operador']); ?></td>
                <td>Fecha CFM Agencia</td>
                <td><?php echo $reserva['fechaConfirmacion']; ?></td>
                <td>Producto</td>
                <td><?php echo $reserva['producto']; ?></td>

            </tr>
            <tr>
                <td>Agencia</td>
                <td><?php echo strtoupper($reserva['agencia']); ?></td>
                <td>TL Agencia</td>
                <td><?php echo $reserva['timeLimit']; ?></td>
                <td>Total Pax</td>
                <td><?php echo $reserva['pax']; ?></td>

            </tr>
            <tr>
                <td>Contacto Agencia</td>
                <td><?php echo strtoupper($reserva['contactoAgencia']); ?></td>
                <td>Email Contacto</td>
                <td><?php echo strtoupper($reserva['emailContacto']); ?></td>
                <td>Expediente</td>
                <td><?php echo strtoupper($reserva['expediente']); ?></td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td>Fecha de Inicio</td>
                <td><?php echo ($reserva['fecha_inicio']); ?></td>
            </tr>
        </table>

    </div>
    <br />
    <input type="button" id="btnReserva" class="subMenu" value="Reservas">
    <input type="button" id="btnBase" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu " value="Base">
    <input type="button" id="btnProveedor" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Proveedor">
    <input type="button" id="btnFacturacion" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Facturación">
    <input type="button" id="btnRoomingList" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="RommingList">
    <input type="button" id="btnObservacion" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Observaciones">
    <input type="button" id="btnCorreos" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Correos">
    <input type="button" id="btnSubCotizacion" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Cotizaciones">
    <input type="button" id="btnDetalle" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu" value="Detalles">
    <input type="button" id="btnCargaAutomatica" reserva="<?php echo $_GET['idReserva']; ?>" class="subMenu seleccionadoSubMenu" value="Carga Automática">


    <div class="divTituloModulo">Carga Automática de Productos
        <div class="mostrarOcultarContenido">
            <img style="cursor: pointer;" id="mostrarOcultarLineas" estado="activo" src="<?php echo base_url(); ?>imagenes/flecha_arriba.png" border="0">
        </div>
        <div class="clear"></div>
    </div>
    <div class="divContenidoModulo">
        <form method="POST" action="cargaautomatica/ingresar" id="formCargaAutomatica">

            <input type="hidden" name="idReserva" value="<?php echo $reserva['id']; ?>">
            <div class="row">
                <div class="col-md-2">
                    <label>Código Producto</label>
                    <select id="codProducto" name="codProducto" required class="form-control form-control-sm">
                        <option value="">Escoja una Opción</option>
                        <?php for ($i = 0; $i < count($programas); $i++) { ?>
                            <option value="<?php echo $programas[$i]['id']; ?>"><?php echo $programas[$i]['codigo']; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-2 d-none">
                    <label>Fecha In</label>
                    <input type="date" id="fechaIn" name="fechaIn" class="form-control form-control-sm" value="<?php echo date("Y-m-d"); ?>">
                </div>
                <div class="col-md-1">
                    <label>DBL</label>
                    <input type="number" autocomplete="off" id="dbl" value="0" name="dbl" class="form-control form-control-sm">
                </div>
                <div class="col-md-1">
                    <label>TPL</label>
                    <input type="number" autocomplete="off" id="tpl" value="0" name="tpl" class="form-control form-control-sm">
                </div>
                <div class="col-md-1">
                    <label>SGL</label>
                    <input type="number" autocomplete="off" id="sgl" value="0" name="sgl" class="form-control form-control-sm">
                </div>
                <div class="col-md-1">
                    <label>CUAD</label>
                    <input type="number" autocomplete="off" id="cuad" value="0" name="cuad" class="form-control form-control-sm">
                </div>
                <div class="col-md-1">
                    <label>CHD</label>
                    <input type="number" autocomplete="off" id="chd" value="0" name="chd" class="form-control form-control-sm">
                </div>
                <div class="col-md-1">
                    <label>JUNIOR</label>
                    <input type="number" autocomplete="off" id="junior" value="0" name="junior" class="form-control form-control-sm">
                </div>
                <div class="col-md-2">
                    <label>TERCERA EDAD</label>
                    <input type="number" autocomplete="off" id="terceraEdad" value="0" name="terceraEdad" class="form-control form-control-sm">
                </div>
                <div class="col-md-12">
                    <button type="button" id="btnVerificar" class="btn btn-primary btn-sm my-2">Verificar Vigencia</button>
                </div>
            </div>
            <div class="row my-2">
                <div class="col-md-12">
                    <div id="divHoteleria">
                    </div>
                </div>
            </div>
        </form>
    </div>



</div>
