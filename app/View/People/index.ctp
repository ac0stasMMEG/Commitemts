<div class="people index">
	<h2><?php echo __('People'); ?></h2>
	<table class="table table-bordered" id="dataTable" cellpadding="0" cellspacing="0">
		<thead>
			<tr>
				<th><?php echo __('Sectorialista'); ?></th>
				<th><?php echo __('Sector'); ?></th>
				<th><?php echo __('Nombre'); ?></th>
				<th><?php echo __('Apellido'); ?></th>
				<th><?php echo __('Correo'); ?></th>
				<th><?php echo __('Teléfono'); ?></th>
				<th><?php echo __('RUN'); ?></th>
				<th><?php echo __('DIV'); ?></th>
				<th><?php echo __('Creado'); ?></th>
				<th><?php echo __('Modificado'); ?></th>
				<th class="actions"><?php echo __('Actions'); ?></th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($people as $person) : ?>
				<tr>
					<td>
						<?php echo $this->Html->link($person['ParentPerson']['name'].' '.$person['ParentPerson']['lastname'], array('controller' => 'people', 'action' => 'view', $person['ParentPerson']['id'])); ?>
					</td>
					<td>
						<?php echo $this->Html->link($person['Ministry']['name'], array('controller' => 'ministries', 'action' => 'view', $person['Ministry']['id'])); ?>
					</td>
					<td><?php echo h($person['Person']['name']); ?>&nbsp;</td>
					<td><?php echo h($person['Person']['lastname']); ?>&nbsp;</td>
					<td><?php echo h($person['Person']['email']); ?>&nbsp;</td>
					<td><?php echo h($person['Person']['phone']); ?>&nbsp;</td>
					<td><?php echo h($person['Person']['run']); ?>&nbsp;</td>
					<td><?php echo h($person['Person']['div']); ?>&nbsp;</td>
					<td><?php echo h($person['Person']['created']); ?>&nbsp;</td>
					<td><?php echo h($person['Person']['modified']); ?>&nbsp;</td>
					<td class="actions">
						<?php //echo $this->Html->link(__('View'), array('action' => 'view', $person['Person']['id'])); ?>
						<?php echo $this->Html->link(__('Edit'), array('action' => 'edit', $person['Person']['id'])); ?>
						<?php echo $this->Form->postLink(__('Eliminar'), array('action' => 'delete', $person['Person']['id']), array('confirm' => __('Are you sure you want to delete # %s?', $person['Person']['id']))); ?>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
</div>
<div class="actions">
	<h3><?php echo __('Actions'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__('New Person'), array('action' => 'add')); ?></li>
		<li><?php echo $this->Html->link(__('List People'), array('controller' => 'people', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Parent Person'), array('controller' => 'people', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Ministries'), array('controller' => 'ministries', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Ministry'), array('controller' => 'ministries', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Answers'), array('controller' => 'answers', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Answer'), array('controller' => 'answers', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Users'), array('controller' => 'users', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New User'), array('controller' => 'users', 'action' => 'add')); ?> </li>
	</ul>
</div>