<div class="row">
	<div class="col-xl-2 col-lg-5">
		<div class="actions">
			<h3><?php echo __('Actions'); ?></h3>
			<?php
			$buttonSend = $this->requestAction('/commitments/get_button_send2_evaluation/' . $year); //debug($status);

			echo $buttonSend;
			?>
		</div>
	</div>
	<div class="col-xl-10 col-lg-7">
		<h3>
			<?php echo __('Reportes Finales Compromisos Ministeriales de Género.'); ?>
		</h3>
		<div style="text-align: right;">
			<?php echo $this->Html->link(__('Reportes Finales Compromisos de Género (PDF)'), array('controller' => 'answers', 'action' => 'pdf_final', $year, $ministryId, 'ext' => 'pdf'), array('class' => 'btn btn-primary', 'target' => '_blank')); ?>
		</div><br>
		<fieldset>
			<a href="#collapseCardExample1" class="d-block card-header py-3 collapsed" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="collapseCardExample">
				<h6 class="m-0 font-weight-bold text-primary"><?php echo __('Transversales ') . '(' . count($transversalCommitments) . ')'; ?></h6>
			</a>
			<div class="collapse " id="collapseCardExample1">
				<div class="card-body">
					<?php foreach ($transversalCommitments  as $num => $commitment) : ?>
						<?php $id = 'collapseCard_' . $num; ?>
						<a href="<?php echo '#' . $id; ?>" class="d-block card-header py-3 collapsed" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="collapseCardExample">
							<h6 class="m-0 font-weight-bold text-primary"><?php echo $commitment['Commitment']['order'] . ') ' . $commitment['Commitment']['name']; ?></h6>
						</a>
						<div class="collapse " id="<?php echo $id; ?>">
							<div class="card-body">
								<table class="table table-bordered" width="100%" cellspacing="0">
									<tr>
										<th><?php echo __('Pregunta'); ?></th>
										<th><?php echo __('Respuesta'); ?></th>
									</tr>
									<?php foreach ($questions as $count => $question) : ?>
										<?php
										$value = $this->requestAction('/answers/get_value/' . $question['Question']['id'] . '/' . $commitment['Commitment']['id'] . '/' . $year . '/' . $ministryId . '/name');
										?>
										<tr>
											<td style="width:40%"><?php echo $question['Question']['name']; ?></td>
											<td>
												<?php echo $value; ?>
											</td>
										</tr>
									<?php endforeach; ?>
								</table>
							</div>
						</div>

						<?php
						//$status = $this->requestAction('/commitments/get_status2_evaluation/' . $commitment['Commitment']['id'] . '/' . $year); //debug($status);

						//$buttons = $this->requestAction('/commitments/get_buttons2_evaluation/' . $commitment['Commitment']['id'] . '/1/' . $year); //debug($status);
						?>
					<?php endforeach; ?>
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
					<?php foreach ($sectoralCommitments as $num => $commitment) : ?>
						<?php $id = 'collapseCard2_' . $num; ?>
						<a href="<?php echo '#' . $id; ?>" class="d-block card-header py-3 collapsed" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="collapseCardExample">
							<h6 class="m-0 font-weight-bold text-primary"><?php echo ($num + 1). ') ' . $commitment['Category']['name'].' - '.$commitment['Commitment']['name']; ?></h6>
						</a>
						<div class="collapse " id="<?php echo $id; ?>">
							<div class="card-body">
								<table class="table table-bordered" width="100%" cellspacing="0">
									<tr>
										<th><?php echo __('Pregunta'); ?></th>
										<th><?php echo __('Respuesta'); ?></th>
									</tr>
									<?php foreach ($questions as $count => $question) : ?>
										<?php
										$value = $this->requestAction('/answers/get_value/' . $question['Question']['id'] . '/' . $commitment['Commitment']['id'] . '/' . $year . '/' . $ministryId . '/name');
										?>
										<tr>
											<td style="width:40%"><?php echo $question['Question']['name']; ?></td>
											<td>
												<?php echo $value; ?>
											</td>
										</tr>
									<?php endforeach; ?>
								</table>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</fieldset>
	</div>
</div>
<div class="modal fade" id="observation" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog modal-xl" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel"><?php echo __('Observaciones Reporte Final.'); ?></h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
				</button>
			</div>
			<div class="modal-body">
				<?php
				echo $this->Form->create('Data', array('url' => array('controller' => 'approvals', 'action' => 'add_evaluation'), 'onsubmit' => "return confirm(\"¿Está segura/o de devolver el reporte final?\");"));

				echo $this->Form->hidden('level', array('value' => 2));
				echo $this->Form->hidden('ministry_id', array('value' => $ministryId));
				echo $this->Form->hidden('status', array('value' => 0));

				echo $this->Form->input('observation', array('class' => 'form-control', 'label' => false, 'required' => false, 'rows' => 5,'maxlength' => 1000, 'before' => __('(*) No es necesario incluir una observación para devolder los compromisos.')));
				?>
			</div>
			<div class="modal-footer">
				<?php echo $this->Form->end(__('Devolver Reportes')); ?>
			</div>
		</div>
	</div>
</div>
<div class="modal fade" id="observation_minister" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog modal-l" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel"><?php echo __('Observaciones Ministra/o'); ?></h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
				</button>
			</div>
			<div class="modal-body">
				<?php echo $observation; ?>
			</div>
		</div>
	</div>
</div>
<?php echo $this->Html->script('bootstrap.js'); ?>
<script>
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