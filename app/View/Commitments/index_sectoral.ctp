<div class="commitments">
	<h3><?php echo $ministryName; ?></h3>
	<fieldset>
		<a href="#collapseCardExample1" class="d-block card-header py-3 collapsed" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="collapseCardExample">
			<h6 class="m-0 font-weight-bold text-primary"><?php echo __('Compromisos Transversales'); ?></h6>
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
									<?php echo h($commitment['Commitment']['name']); ?>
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
			<h6 class="m-0 font-weight-bold text-primary"><?php echo __('Compromisos Sectoriales'); ?></h6>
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
							<th class="actions" style="text-align:center">
								<?php echo $this->Html->link(__('Agregar Compromiso'), array('action' => 'add_sectoral'), array('class' => 'btn btn-info')); ?>
							</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ($sectoralCommitments as $num => $commitment) : ?>
							<tr>
								<td><?php echo ++$num; ?>&nbsp;</td>
								<td><?php echo h($commitment['Category']['name']); ?>&nbsp;</td>
								<td>
									<?php echo $commitment['Commitment']['name']; ?>
								</td>
								<td style="text-align: center">
									<?php
									$status = $this->requestAction('/commitments/get_status/' . $commitment['Commitment']['id']); //debug($status);

									echo $status;
									?>
								</td>
								<td class="actions" colspan="2">
									<?php
									$buttons = $this->requestAction('/commitments/get_buttons/' . $commitment['Commitment']['id'] . '/'); //debug($status);

									echo $buttons;
									?>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
				<div>
					<?php
					$buttonSend = $this->requestAction('/commitments/get_button_send'); //debug($status);

					echo $buttonSend;
					?>
				</div>
			</div>
		</div>
	</fieldset>
</div>