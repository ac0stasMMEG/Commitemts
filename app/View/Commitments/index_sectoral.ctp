<div class="commitments">
	<h2><?php echo $ministryName; ?></h2>
	<fieldset>
		<h3><?php echo __('Transversals'); ?></h3>
		<table class="table table-bordered" width="100%" cellspacing="0">
			<thead>
				<tr>
					<th><?php echo $this->Paginator->sort('order'); ?></th>
					<th><?php echo $this->Paginator->sort('name'); ?></th>
					<th class="actions"><?php echo __('Actions'); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($transversalCommitments  as $commitment): ?>
					<tr>
						<td><?php echo h($commitment['Commitment']['order']); ?>&nbsp;</td>
						<td><?php echo h($commitment['Commitment']['name']); ?>&nbsp;</td>
						<td class="actions">
							<?php echo $this->Html->link(__('Add'), array('controller' => 'answers', 'action' => 'add_transversal', $commitment['Commitment']['id'])); ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</fieldset><hr>
	<fieldset>
		<h3><?php echo __('Sectorals'); ?></h3>
		<table class="table table-bordered" width="100%" cellspacing="0">
			<thead>
				<tr>
					<th><?php echo __('Order'); ?></th>
					<th><?php echo __('Category'); ?></th>
					<th><?php echo $this->Paginator->sort('name'); ?></th>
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
						<td class="actions">
							<?php echo $this->Html->link(__('Add'), array('controller' => 'answers', 'action' => 'add_sectoral', $commitment['Commitment']['id'])); ?>
						</td>
						<td></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</fieldset>
</div>
