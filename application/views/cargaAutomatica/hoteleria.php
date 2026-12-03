 <h4>Valores</h4>
 <table width="100%" class="tablesorter">
 	<thead>
 		<tr>
 			<th></th>
 			<th>Opcional</th>
 			<th>Tipo Servicio</th>
 			<th>Fecha In</th>
 			<th>Fecha Out</th>
 			<th>Servicio</th>
 			<th>DBL</th>
 			<th>SGL</th>
 			<th>TPL</th>
 			<th>CUAD</th>
 			<th>CHD</th>
 			<th>JUNIOR</th>
 			<th>TERCERA EDAD</th>
 		</tr>
 	</thead>
 	<tbody>
 		<?php foreach ($vigencias as $vig) { ?>
 			<tr>
 				<input type="hidden" name="fechaIn[]" value="<?php echo $vig->fechaIn; ?>">
 				<td>
 					<input
 						<?= isset($vig->opcional) && $vig->opcional == 0 ? 'readonly checked hidden' : ''; ?>
 						type="checkbox" name="servicio[]"
 						value="<?php echo $vig->id; ?>">
 				</td>
 				<td><?= isset($vig->opcional) && $vig->opcional == 0 ? 'NO' : 'SI'; ?></td>
 				<td><?php echo $vig->tipoServicio; ?></td>
 				<td><?php echo $vig->fechaIn; ?></td>
 				<td><?php echo $vig->fechaOut; ?></td>
 				<td><?php echo $vig->nombreServicio; ?></td>
 				<td><?php echo $vig->valores->dbl; ?></td>
 				<td><?php echo $vig->valores->sgl; ?></td>
 				<td><?php echo $vig->valores->tpl; ?></td>
 				<td><?php echo $vig->valores->cuad; ?></td>
 				<td><?php echo $vig->valores->chd; ?></td>
 				<td><?php echo $vig->valores->junior; ?></td>
 				<td><?php echo $vig->valores->terceraEdad; ?></td>

 			</tr>
 		<?php } ?>
 	</tbody>
 </table>

 <input type="hidden" name="codigo" value="<?php echo $codigo; ?>">
 <input type="hidden" name="fechaIn" value="<?php echo $fechaIn; ?>">


 <button type="submit" class="btn btn-primary btn-sm">Guardar</button>
