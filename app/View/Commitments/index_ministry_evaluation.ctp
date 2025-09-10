<div class="row">
	<div class="col-xl-2 col-lg-5">
		<div class="actions">
			<h3><?php echo __('Actions'); ?></h3>
			<?php
				//echo $this->Html->link(__('Ver Minuta'), array('controller' => 'answers', 'action' => 'view_memorandum', $year, $ministryId), array('class' => 'btn btn-warning'));
				echo $this->Html->link(__('Descargar Minuta'), array('controller' => 'answers', 'action' => 'pdf_memorandum', $year, $ministryId, 'ext' => 'pdf'), array('class' => 'btn btn-warning' , 'target' => '_blank'));
			?>
		</div>
	</div>
	<div class="col-xl-10 col-lg-7">
		<h3><?php echo __('Reportes Finales Compromisos Ministeriales de Género.'); ?></h3><br>
		<table>
			<tr>
				<td>
					<h3><?php echo __('Compromisos: '); ?></h3>
				</td>
				<td>
					<?php echo $this->Form->create('Data', array('role' => 'form')); ?>
					<?php echo $this->Form->input('ministry_id', array('class' => 'form-control', 'label' => false, 'empty' => __('Seleccione un Sector ...'), 'label' => false, 'default' => $ministryId)); ?>
					<?php echo $this->Form->end(); ?>
				</td>
			</tr>
		</table>
		<div style="text-align: right;">
			<?php echo $this->Html->link(__('Reportes Finales Compromisos de Género (PDF)'), array('controller' => 'answers', 'action' => 'pdf_final', $year, $ministryId, 'ext' => 'pdf'), array('class' => 'btn btn-primary', 'target' => '_blank')); ?>
		</div><br>
		<fieldset>
			<a href="#collapseCardExample1" class="d-block card-header py-3 collapsed" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="collapseCardExample">
				<h6 class="m-0 font-weight-bold text-primary"><?php echo __('Transversales ') . '(' . count($transversalCommitments) . ')'; ?></h6>
			</a>
			<div class="collapse " id="collapseCardExample1">
				<div class="card-body">
					<table class="table table-bordered" width="100%" cellspacing="0">
						<thead>
							<tr>
								<th><?php echo __('Nro'); ?></th>
								<th><?php echo __('Compromiso'); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ($transversalCommitments  as $commitment) : ?>
								<tr>
									<td><?php echo h($commitment['Commitment']['order']); ?>&nbsp;</td>
									<td>
										<p class="contenido"><?php echo h($commitment['Commitment']['name']); ?> </p>
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			</div>
		</fieldset>
		<hr>
		<fieldset>
			<a href="#collapseCardExample" class="d-block card-header py-3 collapsed" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="collapseCardExample">
				<h6 class="m-0 font-weight-bold text-primary"><?php echo __('Sectoriales ') . '(' . count($sectoralCommitments) . ')'; ?></h6>
			</a>
			<div class="collapse " id="collapseCardExample">
				<div class="card-body">
					<table class="table table-bordered " width="100%" cellspacing="0">
						<thead>
							<tr>
								<th><?php echo __('Nro'); ?></th>
								<th><?php echo __('Sub-Tipo'); ?></th>
								<th><?php echo __('Compromiso'); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ($sectoralCommitments as $num => $commitment) : ?>
								<tr>
									<td><?php echo ++$num; ?>&nbsp;</td>
									<td><?php echo h($commitment['Category']['name']); ?>&nbsp;</td>
									<td>
										<p class=" contenido"><?php echo $commitment['Commitment']['name']; ?></p>
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			</div>
		</fieldset>
	</div>
</div>
<script>
	$("#DataMinistryId").change(function() {
		this.form.submit();
	});

	$(".contenido").each(function() {
		var texto = $(this).html();
		$(this).data("texto", texto);
		if (texto.length > 75) {
			$(this).html(texto.substr(0, 75) + "...")
				.append($("<label class='mas text-danger'>Ver más</label>"));
		}
	});

	$(document).on("click", ".mas", function() {
		var padre = $(this).parent();
		var texto = padre.data("texto");
		$(padre).html(texto)
			.append($("<label class='menos text-danger'>Ver menos</label>"));
	});

	$(document).on("click", ".menos", function() {
		var padre = $(this).parent();
		var texto = padre.data("texto");
		$(padre).html(texto.substr(0, 75) + "...")
			.append($("<label class='mas text-danger'>Ver más</label>"));
	});
</script>