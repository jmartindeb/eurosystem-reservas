<form action="./reserva/<?php echo ($unico['id'] == '') ? "ingresar" : "actualizar"; ?>" method="post">
    <div class="divTituloModulo">Administración de Reservas</div>
    <div class="divContenidoModulo">
        <div class="row">
            <div class="col-md-12">
                <h6>
                    Identificador: <? $unico['numeroReserva'] ?>
                </h6>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3 mb-2">
                <label>Operadora:</label>
                <?php if ($unico['idOperador'] != "") { ?>
                    <select class="form-control form-control-sm" name="operadoraReserva">
                        <option value="0">Seleccione un Usuario</option>
                        <?php foreach ($usuario as $usu) { ?>
                            <option <?php if ($usu['id'] == $unico['idOperador']) { ?> selected="selected" <?php } ?> value="<?php echo $usu['id']; ?>"><?php echo strtoupper($usu['nombre']); ?></option>
                        <?php } ?>
                    </select>
                <?php } else { ?>
                    <select class="form-control form-control-sm" name="operadoraReserva">
                        <option value="0">Seleccione un Usuario</option>
                        <?php foreach ($usuario as $usu) { ?>
                            <option <?php if ($usu['id'] == $this->session->userdata('id')) { ?> selected="selected" <?php } ?> value="<?php echo $usu['id']; ?>"><?php echo strtoupper($usu['nombre']); ?></option>
                        <?php } ?>
                    </select>
                <?php } ?>
            </div>
            <div class="col-md-9 mb-2">
                <label>Agencia:</label>
                <select name="agenciaReserva" id="agenciaReserva" class="form-control form-control-sm select-2">
                    <option value="0">Seleccione una Agencia</option>
                    <?php foreach ($cliente as $usu) { ?>
                        <option <?php if ($usu['id'] == $unico['idAgencia']) { ?> selected="selected" <?php } ?> value="<?php echo $usu['id']; ?>"><?php echo strtoupper($usu['cliente']); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-4 mb-2">
                <label>Contacto:</label>
                <select name="contactoReserva" id="contactoReserva" class="form-control form-control-sm">
                    <option value="0">Seleccione un Contacto</option>
                    <?php foreach ($contacto as $cont) { ?>
                        <option email="<?php echo $cont['email']; ?>" <?php if ($cont['id'] == $unico['idContactoAgencia']) { ?> selected="selected" <?php } ?>value="<?php echo $cont['id']; ?>"><?php echo $cont['nombre']; ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-2 mb-2">
                <label>Formato:</label>
                <select name="formato" class="form-control form-control-sm">
                    <option value="0">Seleccione un Formato</option>
                    <option value="CTZ" <?php if ($unico['formato'] == 'CTZ') { ?> selected="selected" <?php } ?>>CTZ</option>
                    <option value="RSV" <?php if ($unico['formato'] == 'RSV') { ?> selected="selected" <?php } ?>>RSV</option>
                    <option value="CTZ/RSV" <?php if ($unico['formato'] == 'CTZ/RSV') { ?> selected="selected" <?php } ?>>CTZ/RSV</option>
                </select>
            </div>
            <div class="col-md-1 mb-2">
                <label>Tipo:</label>
                <select name="tipo" class="form-control form-control-sm">
                    <option value="IND" <?php if ($unico['tipo'] == 'IND') { ?> selected="selected" <?php } ?>>IND</option>
                    <option value="GPO" <?php if ($unico['tipo'] == 'GPO') { ?> selected="selected" <?php } ?>>GPO</option>
                </select>
            </div>
            <div class="col-md-12 mb-2">
                <label>Email Contacto:</label>
                <div style="font-size: 12px" id="email"><?= $unico['emailContacto'] ?></div>
            </div>
            <div class="col-md-2 mb-2">
                <label>Fecha Reserva:</label>
                <input type="text" name="fecha" class="form-control form-control-sm inputFecha" value="<?= $unico['fechaReserva'] ?>" autocomplete="off">
            </div>
            <div class="col-md-2 mb-2">
                <label>Fecha CFM Agencia:</label>
                <input type="text" name="fechaCR" class="form-control form-control-sm inputFecha" value="<?= $unico['fechaConfirmacion'] ?>" autocomplete="off">
            </div>
            <div class="col-md-2 mb-2">
                <label>Código Producto:</label>
                <select name="codigoProductoReserva" id="codigoProductoReserva" class="form-control form-control-sm">
                    <option value="0">Seleccione Código Producto</option>
                    <?php foreach ($codigoProducto as $cod) { ?>
                        <option <?php if ($cod['id'] == $unico['idCodigo']) { ?> selected="selected" <?php } ?> value="<?= $cod['id'] ?>"><?= $cod['codigo'] ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-2 mb-2">
                <label>Producto:</label>
                <select name="productoReserva" id="productoReserva" class="form-control form-control-sm">
                    <option value="0">Seleccione Producto</option>
                    <?php foreach ($producto as $pro) { ?>
                        <option <?php if ($pro['id'] == $unico['idProducto']) { ?>selected="selected" <?php } ?> value="<?php echo $pro['id']; ?>"><?php echo $pro['producto']; ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-2 mb-2">
                <label>Estatus Reserva:</label>
                <select name="estatus" class="form-control form-control-sm">
                    <option value="0**0">Escoja un Estatus</option>
                    <?php foreach ($estatus as $est) { ?>
                        <option <?php if ($est['id'] == $unico['idEstatus']) { ?> selected="selected" <?php } ?> value="<?= $est['id'] ?>**<?= $est['codigo']; ?>"><?= $est['codigo']; ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-2 mb-2">
                <label>Fecha Inicio:</label>
                <input type="text" name="fechaInicio" id="fechaInicio" class="form-control form-control-sm inputFecha" value="<?= $unico['fechaInicio'] ?>" autocomplete="off">
            </div>
            <div class="col-md-2 mb-2">
                <label>Expediente:</label>
                <select class="form-control form-control-sm" name="idPrograma"
                    id="idPrograma">
                    <option value="">Seleccione</option>
                    <?php foreach ($programas as $programa) { ?>
                        <option value="<?= $programa['id']; ?>"
                            <?= ($programa['id'] == $unico['programa_id']) ? 'selected' : ''; ?>>
                            <?= $programa['codigo']; ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-2 mb-2">
                <label>Fecha de CLX:</label>
                <input type="text" name="fechaClx" id="fechaClx" class="form-control form-control-sm inputFecha" value="<?= $unico['fechaClx'] ?>" autocomplete="off">
            </div>
            <div class="col-4 mb-2">
                <label>Tipo Calculo:</label>
                <div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="tipoCalculo" id="tipoCalculo" value="internacional" checked>
                        <label>Internacional</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="tipoCalculo" id="tipoCalculo" value="nacional">
                        <label>Nacional</label>
                    </div>
                </div>
            </div>
        </div>
        <input type="hidden" id="idReserva" name="idReserva" value="<?= $unico['id']; ?>">
        <div class="divBotones">
            <button type="submit" class="btn btn-sm">
                <?= ($unico['id'] == '') ? 'Ingresar' : 'Actualizar' ?>
            </button>
        </div>
    </div>
</form>


<div class="divTituloModulo">Mis Reservas</div>
<div class="divContenidoModulo">
    <div class="row">
        <div class="col-md-12">
            <a href="<?php echo base_url() . index_page(); ?>reserva/exportReservas">
                Exportar
            </a>
        </div>
        <div class="col-md-12 table-responsive">
            <table border="0" width="100%" id="tablaMisReservas">
                <thead>
                    <tr>
                        <th width='20px;'></th>
                        <th width='20px;'></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th>#Reserva</th>
                        <th>Tipo Calculo</th>
                        <th>#Reserva Online</th>
                        <th>Fecha Inicio</th>
                        <th>Estatus</th>
                        <th>Formato</th>
                        <th>Tipo</th>
                        <th>Operador</th>
                        <th>Agencia</th>
                        <th>Contacto</th>
                        <th>Pasajero</th>
                        <th>Fecha Reserva</th>
                        <th>CFM Agencia</th>
                        <th>TL Agencia</th>
                        <th>TL Proveedor</th>
                        <th>CLX</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($misReservas as $res) { ?>
                        <tr>
                            <td align="center"><a title="Editar" href="?id=<?php echo $res['id']; ?>"><img src="<?php echo base_url() . 'imagenes/editar.png'; ?>" border="0"></a></td>
                            <td align="center"><a title="Eliminar" href=""><img src="<?php echo base_url() . 'imagenes/eliminar.png'; ?>" border="0"></a></td>
                            <td><a href="./lineareserva?idReserva=<?php echo $res['id']; ?>">Base</a></td>
                            <td><a href="./proveedor/pagoProveedor?idReserva=<?php echo $res['id']; ?>&idPago=0">Proveedor</a></td>
                            <td><a href="./reserva/facturacioncliente?idReserva=<?php echo $res['id']; ?>&pago=0">Facturación</a></td>
                            <td><a href="./pasajero?idReserva=<?php echo $res['id']; ?>&idPasajero=0">Rooming List</a></td>
                            <td><a href="./observacion?idReserva=<?php echo $res['id']; ?>&idObservacion=0">Observación</a></td>
                            <td><a href="./correos?idReserva=<?php echo $res['id']; ?>">Correos</a></td>
                            <td><?php echo $res['numeroReserva']; ?></td>
                            <td><?php echo strtoupper($res['tipoCalculo']); ?></td>
                            <td><?php echo $res['reservaOnline']; ?></td>
                            <td><?php echo $res['fechaIn']; ?></td>
                            <td><?php echo $res['estatus']; ?></td>
                            <td><?php echo $res['formato']; ?></td>
                            <td><?php echo $res['tipo']; ?></td>
                            <td><?php echo $res['operador']; ?></td>
                            <td><?php echo $res['agencia']; ?></td>
                            <td><?php echo $res['contactoAgencia']; ?></td>
                            <td><?php echo $res['pasajero']; ?></td>
                            <td><?php echo $res['fechaReserva']; ?></td>
                            <td><?php echo $res['fechaConfirmacion']; ?></td>
                            <td><?php echo $res['timeLimit']; ?></td>
                            <td><?php echo $res['tlProveedor']; ?></td>
                            <td><?php echo $res['fechaClx']; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th width='20px;'></th>
                        <th width='20px;'></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th>#Reserva</th>
                        <th>Fecha Inicio</th>
                        <th>Estatus</th>
                        <th>Formato</th>
                        <th>Tipo</th>
                        <th>Operador</th>
                        <th>Agencia</th>
                        <th>Contacto</th>
                        <th>Pasajero</th>
                        <th>Fecha Reserva</th>
                        <th>CFM Agencia</th>
                        <th>TL Agencia</th>
                        <th>TL Proveedor</th>
                        <th>CLX</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>



<div class="divTituloModulo">Mis Cotizaciones</div>
<div class="divContenidoModulo">
    <div class="row">
        <div class="col-md-12 table-responsive">
            <table border="0" width="100%" id="tablaMisCotizaciones">
                <thead>
                    <tr>
                        <th width='20px;'></th>
                        <th width='20px;'></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th>#Reserva</th>
                        <th>Fecha Inicio</th>
                        <th>Estatus</th>
                        <th>Formato</th>
                        <th>Tipo</th>
                        <th>Operador</th>
                        <th>Agencia</th>
                        <th>Contacto</th>
                        <th>Pasajero</th>
                        <th>Fecha Reserva</th>
                        <th>CFM Agencia</th>
                        <th>TL Agencia</th>
                        <th>TL Proveedor</th>
                        <th>CLX</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($misCotizaciones as $res) { ?>
                        <tr>
                            <td align="center"><a title="Editar" href="?id=<?php echo $res['id']; ?>"><img src="<?php echo base_url() . 'imagenes/editar.png'; ?>" border="0"></a></td>
                            <td align="center"><a title="Eliminar" href=""><img src="<?php echo base_url() . 'imagenes/eliminar.png'; ?>" border="0"></a></td>
                            <td><a href="./lineareserva?idReserva=<?php echo $res['id']; ?>">Base</a></td>
                            <td><a href="./proveedor/pagoProveedor?idReserva=<?php echo $res['id']; ?>&idPago=0">Proveedor</a></td>
                            <td><a href="./reserva/facturacioncliente?idReserva=<?php echo $res['id']; ?>&pago=0">Facturación</a></td>
                            <td><a href="./pasajero?idReserva=<?php echo $res['id']; ?>&idPasajero=0">Rooming List</a></td>
                            <td><a href="./observacion?idReserva=<?php echo $res['id']; ?>&idObservacion=0">Observación</a></td>
                            <td><a href="./correos?idReserva=<?php echo $res['id']; ?>">Correos</a></td>
                            <td><?php echo $res['numeroReserva']; ?></td>
                            <td><?php echo $res['fechaIn']; ?></td>
                            <td><?php echo $res['estatus']; ?></td>
                            <td><?php echo $res['formato']; ?></td>
                            <td><?php echo $res['tipo']; ?></td>
                            <td><?php echo $res['operador']; ?></td>
                            <td><?php echo $res['agencia']; ?></td>
                            <td><?php echo $res['contactoAgencia']; ?></td>
                            <td><?php echo $res['pasajero']; ?></td>
                            <td><?php echo $res['fechaReserva']; ?></td>
                            <td><?php echo $res['fechaConfirmacion']; ?></td>
                            <td><?php echo $res['timeLimit']; ?></td>
                            <td><?php echo $res['tlProveedor']; ?></td>
                            <td><?php echo $res['fechaClx']; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th width='20px;'></th>
                        <th width='20px;'></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th>#Reserva</th>
                        <th>Fecha Inicio</th>
                        <th>Estatus</th>
                        <th>Formato</th>
                        <th>Tipo</th>
                        <th>Operador</th>
                        <th>Agencia</th>
                        <th>Contacto</th>
                        <th>Pasajero</th>
                        <th>Fecha Reserva</th>
                        <th>CFM Agencia</th>
                        <th>TL Agencia</th>
                        <th>TL Proveedor</th>
                        <th>CLX</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<!--
<div class='divTituloModulo'>Lista de Reservas</div>
<div class='divContenidoModulo'>

    <table border="0" width="100%"  id="tablaReserva">
        <thead>
            <tr>
                <th width='20px;'></th>
                <th width='20px;'></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th>#Reserva</th>
                <th>Fecha Inicio</th>
                <th>Estatus</th>
                <th>Formato</th>
                <th>Tipo</th>
                <th>Operador</th>
                <th>Agencia</th>
                <th>Contacto</th>
                <th>Pasajero</th>
                <th>Fecha Reserva</th>
                <th>CFM Agencia</th>
                <th>TL Agencia</th>
                <th>TL Proveedor</th>
                <th>CLX</th>
              


            </tr>
        </thead>
        <tbody>
<?php foreach ($reserva as $res) { ?>
                                    <tr>
                                        <td align="center"><a title="Editar" href="?id=<?php echo $res['id']; ?>"><img src="<?php echo base_url() . 'imagenes/editar.png'; ?>" border="0"></a></td>
                                        <td align="center"><a title="Eliminar" href=""><img src="<?php echo base_url() . 'imagenes/eliminar.png'; ?>" border="0"></a></td>

                                        <td><a href="./lineareserva?idReserva=<?php echo $res['id']; ?>">Base</a></td>
                                       
                                        <td><a href="./proveedor/pagoProveedor?idReserva=<?php echo $res['id']; ?>&idPago=0">Proveedor</a></td>
                                        <td><a href="./reserva/facturacioncliente?idReserva=<?php echo $res['id']; ?>&pago=0">Facturación</a></td>
                                        <td><a href="./pasajero?idReserva=<?php echo $res['id']; ?>&idPasajero=0">Rooming List</a></td>
                                        <td><a href="./observacion?idReserva=<?php echo $res['id']; ?>&idObservacion=0">Observación</a></td>
                                        <td><a href="./correos?idReserva=<?php echo $res['id']; ?>">Correos</a></td>
                                        <td><?php echo $res['numeroReserva']; ?></td>
                                        <td><?php echo $res['fechaIn']; ?></td>
                                        <td><?php echo $res['estatus']; ?></td>
                                        <td><?php echo $res['formato']; ?></td>
                                        <td><?php echo $res['tipo']; ?></td>
                                        <td><?php echo $res['operador']; ?></td>
                                        <td><?php echo $res['agencia']; ?></td>
                                        <td><?php echo $res['contactoAgencia']; ?></td>
                                        <td><?php echo $res['pasajero']; ?></td>
                                        <td><?php echo $res['fechaReserva']; ?></td>
                                        <td><?php echo $res['fechaConfirmacion']; ?></td>
                                        <td><?php echo $res['timeLimit']; ?></td>
                                        <td><?php echo $res['tlProveedor']; ?></td>
                                        <td><?php echo $res['fechaClx']; ?></td>

                                    </tr>
<?php } ?>
        </tbody>
        <tfoot>
            <tr>
                <th width='20px;'></th>
                <th width='20px;'></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th>#Reserva</th>
                <th>Fecha Inicio</th>
                <th>Estatus</th>
                <th>Formato</th>
                <th>Tipo</th>
                <th>Operador</th>
                <th>Agencia</th>
                <th>Contacto</th>
                <th>Pasajero</th>
                <th>Fecha Reserva</th>
                <th>CFM Agencia</th>
                <th>TL Agencia</th>
                <th>TL Proveedor</th>
            </tr>
        </tfoot>
    </table>
    <br/>
</div>
-->