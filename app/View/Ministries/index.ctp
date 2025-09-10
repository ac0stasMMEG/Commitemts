<div class="row">
<div class="col-xl-2 col-lg-5">
<h3><?php echo __('Acciones'); ?></h3>
<?php echo $this->Html->link(__('New Ministry'), array('action' => 'add'), array('class' => 'btn btn-success btn-block')); ?>
		<?php echo $this->Html->link(__('List People'), array('controller' => 'people', 'action' => 'index'), array('class' => 'btn btn-success btn-block')); ?> 
		<?php echo $this->Html->link(__('New Person'), array('controller' => 'people', 'action' => 'add'), array('class' => 'btn btn-success btn-block')); ?> 
</div>
<div class="col-xl-10 col-lg-7">
	<h2><?php echo __('Ministries'); ?></h2>
	<table class="table table-bordered" cellspacing="0">
	<thead>
	<tr>
			<th><?php echo $this->Paginator->sort('id'); ?></th>
			<th><?php echo $this->Paginator->sort('name'); ?></th>
			<th><?php echo $this->Paginator->sort('regional'); ?></th>
			<th><?php echo $this->Paginator->sort('created'); ?></th>
			<th><?php echo $this->Paginator->sort('modified'); ?></th>
			<th class="actions"><?php echo __('Actions'); ?></th>
	</tr>
	</thead>
	<tbody>
	<?php foreach ($ministries as $ministry): ?>
	<tr>
		<td><?php echo h($ministry['Ministry']['id']); ?>&nbsp;</td>
		<td><?php echo h($ministry['Ministry']['name']); ?>&nbsp;</td>
		<td><?php echo ($ministry['Ministry']['regional']) ? 'Si' : 'No'; ?>&nbsp;</td>
		<td><?php echo h($ministry['Ministry']['created']); ?>&nbsp;</td>
		<td><?php echo h($ministry['Ministry']['modified']); ?>&nbsp;</td>
		<td class="actions">
			<?php echo $this->Html->link(__('View'), array('action' => 'view', $ministry['Ministry']['id'])); ?>
			<?php echo $this->Html->link(__('Edit'), array('action' => 'edit', $ministry['Ministry']['id'])); ?>
			<?php echo $this->Form->postLink(__('Delete'), array('action' => 'delete', $ministry['Ministry']['id']), array('confirm' => __('Are you sure you want to delete # %s?', $ministry['Ministry']['id']))); ?>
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
	?>	</p>
	<div class="paging">
	<?php
		echo $this->Paginator->prev('< ' . __('previous'), array(), null, array('class' => 'prev disabled'));
		echo $this->Paginator->numbers(array('separator' => ''));
		echo $this->Paginator->next(__('next') . ' >', array(), null, array('class' => 'next disabled'));
	?>
	</div>
</div>
</div>
