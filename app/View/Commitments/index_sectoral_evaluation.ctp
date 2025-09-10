<div class="row">
	<div class="col-xl-2 col-lg-5">
		<div class="actions">
			<h3><?php echo __('Actions'); ?></h3>
			<?php
			$buttonSend = $this->requestAction('/commitments/get_button_send_evaluation/'.$year); //debug($status);

			echo $buttonSend;
			?>
		</div>
	</div>
	<div class="col-xl-10 col-lg-7">
		<h3>
			<?php echo __('Reportes Finales Compromisos Ministeriales de Género.'); ?>
		</h3>
		<fieldset>
			<a href="#collapseCardExample1" class="d-block card-header py-3 collapsed" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="collapseCardExample">
				<h6 class="m-0 font-weight-bold text-primary"><?php echo __('Transversales ').'('.count($transversalCommitments).')'; ?></h6>
			</a>
			<div class="collapse " id="collapseCardExample1">
				<div class="card-body">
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
										$status = $this->requestAction('/commitments/get_status_evaluation/' . $commitment['Commitment']['id'].'/'.$year); //debug($status);

										echo $status;
										?>
									</td>
									<td class="actions" nowrap>
										<?php
										$buttons = $this->requestAction('/commitments/get_buttons_evaluation/' . $commitment['Commitment']['id'] . '/1/'.$year); //debug($status);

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
										$status = $this->requestAction('/commitments/get_status_evaluation/' . $commitment['Commitment']['id'].'/'.$year); //debug($status);

										echo $status;
										?>
									</td>
									<td class="actions">
										<?php
										$buttons = $this->requestAction('/commitments/get_buttons_evaluation/' . $commitment['Commitment']['id'] . '/2/'.$year); //debug($status);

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
	</div>
</div>
<div class="modal fade" id="observation" tabindex="-1" aria-hidden="true">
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