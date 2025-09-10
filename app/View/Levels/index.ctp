<div class="row">

	<div class="col-xl-12 col-lg-7">
		<h2><?php echo __('Etapas'); ?></h2>
		<table class="table table-bordered" id="dataTable" cellpadding="0" cellspacing="0">
			<thead>
				<tr>
					<th><?php echo __('Tipo'); ?></th>
					<th><?php echo __('Nombre'); ?></th>
					<th><?php echo __('Inicio'); ?></th>
					<th><?php echo __('Termnino'); ?></th>
					<th><?php echo __('Año Reporte'); ?></th>
					<th><?php echo __('Creado'); ?></th>
					<th><?php echo __('Modificado'); ?></th>
					<th class="actions"><?php echo __('Acciones'); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($levels as $level) : ?>
					<tr>
						<td>
							<?php echo $this->Html->link($level['ParentLevel']['name'], array('controller' => 'levels', 'action' => 'view', $level['ParentLevel']['id'])); ?>
						</td>
						<td><?php echo h($level['Level']['name']); ?>&nbsp;</td>
						<td><?php echo h($level['Level']['start']); ?>&nbsp;</td>
						<td><?php echo h($level['Level']['end']); ?>&nbsp;</td>
						<td><?php echo h($level['Level']['reporting_period']); ?>&nbsp;</td>
						<td><?php echo h($level['Level']['created']); ?>&nbsp;</td>
						<td><?php echo h($level['Level']['modified']); ?>&nbsp;</td>
						<td class="actions">
							<?php //echo $this->Html->link(__('View'), array('action' => 'view', $level['Level']['id'])); ?>
							<?php echo $this->Html->link(__('Edit'), array('action' => 'edit', $level['Level']['id'])); ?>
							<?php //echo $this->Form->postLink(__('Delete'), array('action' => 'delete', $level['Level']['id']), array('confirm' => __('Are you sure you want to delete # %s?', $level['Level']['id']))); ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
</div>