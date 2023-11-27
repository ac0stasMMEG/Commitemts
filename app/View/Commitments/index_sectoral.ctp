<div class="commitments">
	<h2><?php echo $ministryName; ?></h2>
	<fieldset>
	<a href="#collapseCardExample1" class="d-block card-header py-3 collapsed" data-toggle="collapse"
        role="button" aria-expanded="false" aria-controls="collapseCardExample"><h3><?php echo __('Transversals'); ?></h3></a>
		<div class="collapse " id="collapseCardExample1">
                                    <div class="card-body">
		<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
			<thead>
				<tr>
					<th><?php echo $this->Paginator->sort('order'); ?></th>
					<th><?php echo $this->Paginator->sort('name'); ?></th>
					<th><?php echo __('Status'); ?></th>
					<th class="actions"><?php echo __('Actions'); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($transversalCommitments  as $commitment): ?>
					<tr>
						<td><?php echo h($commitment['Commitment']['order']); ?>&nbsp;</td>
						<td><?php echo h($commitment['Commitment']['name']); ?>&nbsp;</td>
						<td>
							<?php 
								$status = $this->requestAction('/commitments/get_status/'.$commitment['Commitment']['id']); //debug($status);

								echo $status;
							?>
						</td>
						<td class="actions">
							<?php 
								$buttons = $this->requestAction('/commitments/get_buttons/'.$commitment['Commitment']['id'].'/1'); //debug($status);

								echo $buttons;
							?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		</div>
</div>
	</fieldset><hr>
	<fieldset>
		<a href="#collapseCardExample" class="d-block card-header py-3 collapsed" data-toggle="collapse"
        role="button" aria-expanded="false" aria-controls="collapseCardExample"><h3><?php echo __('Sectorals'); ?></h3> </a>
		<div class="collapse " id="collapseCardExample">
                                    <div class="card-body">
		<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
			<thead>
				<tr>
					<th><?php echo __('Order'); ?></th>
					<th><?php echo __('Category'); ?></th>
					<th><?php echo $this->Paginator->sort('name'); ?></th>
					<th><?php echo __('Status'); ?></th>
					<th class="actions"><?php echo __('Actions'); ?></th>
					<th class="actions" style="text-align:center">
						<?php echo $this->Html->link(__('Add Commitments'), array('action' => 'add_sectoral')); ?>
					</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($sectoralCommitments as $num => $commitment): ?>
					<tr>
						<td><?php echo ++$num; ?>&nbsp;</td>
						<td><?php echo h($commitment['Category']['name']); ?>&nbsp;</td>
						<td><?php echo h($commitment['Commitment']['name']); ?>&nbsp;</td>
						<td>
							<?php 
								$status = $this->requestAction('/commitments/get_status/'.$commitment['Commitment']['id']); //debug($status);

								echo $status;
							?>
						</td>
						<td class="actions">
						<?php 
								$buttons = $this->requestAction('/commitments/get_buttons/'.$commitment['Commitment']['id'].'/'); //debug($status);

								echo $buttons;
							?>
						</td>
						<td></td>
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
