<div class="row">
	<div class="col-xl-2 col-lg-5">
		<div class="actions">
			<h3><?php echo __('Actions'); ?></h3>
			<?php
			$buttonSend = $this->requestAction('/commitments/get_button_send'); //debug($status);

			echo $buttonSend;
			?>
		</div>
	</div>
	<div class="col-xl-10 col-lg-7">
		<h3><?php echo __('Compromisos: ').$ministryName; ?></h3>
		<fieldset>
			<a href="#collapseCardExample1" class="d-block card-header py-3 collapsed" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="collapseCardExample">
				<h6 class="m-0 font-weight-bold text-primary"><?php echo __('Transversales ').'('.count($transversalCommitments).')'; ?></h6>
			</a>
			<div class="collapse " id="collapseCardExample1">
				<div class="card-body">
					<label><?php echo __('(*) Todos los compromisos Transversales deben ser ingresados.'); ?></label>
					<table class="table table-bordered" width="100%" cellspacing="0">
						<thead>
							<tr>
								<th><?php echo __('Nro'); ?></th>
								<th><?php echo __('Compromiso'); ?></th>
								<th><?php echo __('Estado'); ?></th>
								<th class="actions"><?php echo __('Acciones'); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ($transversalCommitments  as $commitment) : ?>
								<tr>
									<td><?php echo h($commitment['Commitment']['order']); ?>&nbsp;</td>
									<td>
										<p class="contenido"><?php echo h($commitment['Commitment']['name']); ?> </p>
									</td>
									<td style="text-align: center">
										<?php
										$status = $this->requestAction('/commitments/get_status/' . $commitment['Commitment']['id']); //debug($status);

										echo $status;
										?>
									</td>
									<td class="actions" nowrap>
										<?php
										$buttons = $this->requestAction('/commitments/get_buttons/' . $commitment['Commitment']['id'] . '/1'); //debug($status);

										echo $buttons;
										?>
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
				<h6 class="m-0 font-weight-bold text-primary"><?php echo __('Sectoriales ').'('.count($sectoralCommitments).')'; ?></h6>
			</a>
			<div class="collapse " id="collapseCardExample">
				<div class="card-body">
					<div style="text-align:right">
						<?php if(empty($approval)): ?>
							<a class="btn  btn-aviso btn-warning observation" data-toggle="modal" data-target="#exampleModal"><?php echo __('Agregar Compromiso'); ?></a>
						<?php endif; ?>
					</div><br>
					<label><?php echo __('(*) Al menos 1 compromiso Sectorial debe ser ingresado por cada subtipo de compromiso.'); ?></label>
					<table class="table table-bordered " width="100%" cellspacing="0">
						<thead>
							<tr>
								<th><?php echo __('Nro'); ?></th>
								<th><?php echo __('Sub-Tipo'); ?></th>
								<th><?php echo __('Compromiso'); ?></th>
								<th><?php echo __('Estado'); ?></th>
								<th class="actions"><?php echo __('Acciones'); ?></th>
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
									<td style="text-align: center">
										<?php
										$status = $this->requestAction('/commitments/get_status/' . $commitment['Commitment']['id']); //debug($status);

										echo $status;
										?>
									</td>
									<td class="actions">
										<?php
										$buttons = $this->requestAction('/commitments/get_buttons/' . $commitment['Commitment']['id'] . '/'); //debug($status);

										echo $buttons;
										?>
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			</div>
		</fieldset>
		<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
			<div class="modal-dialog modal-lg" role="document" style="overflow-y: scroll;">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						<h5 class="modal-title"><?php echo __('Compromiso Sectorial'); ?></h5>
					</div>
					<div class="modal-body">
						<div class="commitments">
							<?php echo $this->Form->create('Commitment'); ?>
							<fieldset>
								<?php
								echo $this->Form->input('category_id', array('class' => 'form-control', 'label' => __('Sub-Tipo'), 'empty' => __('Seleccione una opción...')));
								echo $this->Form->hidden('ministry_id', array('value' => $ministryId));
								echo $this->Form->input('name', array('class' => 'form-control', 'label' => __('Compromiso')));
								echo $this->Form->hidden('order', array('value' => 0));
								?>
							</fieldset>

						</div>
					</div>
					<div class="modal-footer">
						<?php echo $this->Form->end(__('Guardar'), array('class' => 'btn btn-large btn-secondary')); ?>
						<button type="button" class="btn btn-large btn-secondary" data-dismiss="modal"><?php echo __('Cerrar'); ?></button>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
	<script>
		$(".contenido").each(function() {
			texto = $(this).html();
			this.setAttribute("data-texto", texto);
			if ($(this).html().length > 75) {
				$(this)
					.html(texto.substr(0, 75) + "...")
					.append($("<label class = 'mas text-danger'>Ver más</label>"));
			}
		});
		$(".mas").on("click", function() {
			padre = $(this).parent();
			texto = padre.data("texto");
			$(padre)
				.html(texto)
				.css({
					width: "100%",
					height: "5rem"
				});
		});
	</script>