<div class="row">
	<div class="col-xl-12 col-lg-12">
		<h2><?php echo __('Periodos de Gobierno'); ?></h2>
		<table class="table table-bordered" id="dataTable" cellpadding="0" cellspacing="0">
			<thead>
				<tr>
					<th><?php echo __('Inicio'); ?></th>
					<th><?php echo __('Fin'); ?></th>
					<th><?php echo __('Activo'); ?></th>
					<th><?php echo __('Periodo Compromiso'); ?></th>
					<th class="actions"><?php echo __('Actions'); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($periods as $period) : ?>
					<tr>
						<td><?php echo h($period['Period']['start']); ?>&nbsp;</td>
						<td><?php echo h($period['Period']['end']); ?>&nbsp;</td>
						<td><?php echo ($period['Period']['active']) ? __('Si') : __('No'); ?>&nbsp;</td>
						<td><?php echo ($period['Period']['period_var']) ? $period['Period']['period_var'] : 'Sin Definir'; ?>&nbsp;</td>
						<td class="actions">
							<?php //echo $this->Html->link(__('View'), array('action' => 'view', $period['Period']['id']), array('class' => 'btn btn-info')); ?>
							<?php echo $this->Html->link(__('Edit'), array('action' => 'edit', $period['Period']['id']), array('class' => 'btn btn-info')); ?>
							<?php //echo $this->Form->postLink(__('Eliminar'), array('action' => 'delete', $period['Period']['id']), array('class' => 'btn btn-info', 'confirm' => __('Are you sure you want to delete # %s?', $period['Period']['id']))); ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
</div>