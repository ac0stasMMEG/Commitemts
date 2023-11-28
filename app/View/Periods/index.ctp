<div class="row">
	<div class="col-xl-2 col-lg-5">
		<h3><?php echo __('Acciones'); ?></h3>
		<?php echo $this->Html->link(__('Nuevo Periodo de Gobierno'), array('action' => 'add'), array('class' => 'btn btn-success btn-block')); ?>
		<?php echo $this->Html->link(__('Listar Tipos/Sub-Tipos'), array('controller' => 'categories', 'action' => 'index'), array('class' => 'btn btn-success btn-block')); ?>
		<?php echo $this->Html->link(__('Nuevo Tipo/Sub-Tipo'), array('controller' => 'categories', 'action' => 'add'), array('class' => 'btn btn-success btn-block')); ?>
	</div>
	<div class="col-xl-10 col-lg-7">
		<h2><?php echo __('Periodos de Gobierno'); ?></h2>
		<table class="table table-bordered" id="dataTable" cellpadding="0" cellspacing="0">
			<thead>
				<tr>
					<th><?php echo $this->Paginator->sort('start'); ?></th>
					<th><?php echo $this->Paginator->sort('end'); ?></th>
					<th><?php echo $this->Paginator->sort('active'); ?></th>
					<th class="actions"><?php echo __('Actions'); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($periods as $period) : ?>
					<tr>
						<td><?php echo h($period['Period']['start']); ?>&nbsp;</td>
						<td><?php echo h($period['Period']['end']); ?>&nbsp;</td>
						<td><?php echo ($period['Period']['active']) ? __('Si') : __('No'); ?>&nbsp;</td>
						<td class="actions">
							<?php echo $this->Html->link(__('View'), array('action' => 'view', $period['Period']['id']), array('class' => 'btn btn-info')); ?>
							<?php echo $this->Html->link(__('Edit'), array('action' => 'edit', $period['Period']['id']), array('class' => 'btn btn-info')); ?>
							<?php echo $this->Form->postLink(__('Delete'), array('action' => 'delete', $period['Period']['id']), array('class' => 'btn btn-info', 'confirm' => __('Are you sure you want to delete # %s?', $period['Period']['id']))); ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		<p>
			<?php
			echo $this->Paginator->counter(array(
				'format' => __('Page {:page} of {:pages}, showing {:current} records out of {:count} total, starting on record {:start}, ending on {:end}')
			));
			?> </p>
		<div class="paging">
			<?php
			echo $this->Paginator->prev('< ' . __('previous'), array(), null, array('class' => 'prev disabled'));
			echo $this->Paginator->numbers(array('separator' => ''));
			echo $this->Paginator->next(__('next') . ' >', array(), null, array('class' => 'next disabled'));
			?>
		</div>
	</div>
</div>