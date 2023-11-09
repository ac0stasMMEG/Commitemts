<div class="commitments index">
	<h2><?php echo __('Commitments'); ?></h2>
	<table cellpadding="0" cellspacing="0">
	<thead>
	<tr>
			<th><?php echo $this->Paginator->sort('id'); ?></th>
			<th><?php echo $this->Paginator->sort('category_id'); ?></th>
			<th><?php echo $this->Paginator->sort('ministry_id'); ?></th>
			<th><?php echo $this->Paginator->sort('name'); ?></th>
			<th><?php echo $this->Paginator->sort('order'); ?></th>
			<th><?php echo $this->Paginator->sort('year'); ?></th>
			<th><?php echo $this->Paginator->sort('created'); ?></th>
			<th><?php echo $this->Paginator->sort('modified'); ?></th>
			<th class="actions"><?php echo __('Actions'); ?></th>
	</tr>
	</thead>
	<tbody>
	<?php foreach ($commitments as $commitment): ?>
	<tr>
		<td><?php echo h($commitment['Commitment']['id']); ?>&nbsp;</td>
		<td>
			<?php echo $this->Html->link($commitment['Category']['name'], array('controller' => 'categories', 'action' => 'view', $commitment['Category']['id'])); ?>
		</td>
		<td>
			<?php echo $this->Html->link($commitment['Ministry']['name'], array('controller' => 'ministries', 'action' => 'view', $commitment['Ministry']['id'])); ?>
		</td>
		<td><?php echo h($commitment['Commitment']['name']); ?>&nbsp;</td>
		<td><?php echo h($commitment['Commitment']['order']); ?>&nbsp;</td>
		<td><?php echo h($commitment['Commitment']['year']); ?>&nbsp;</td>
		<td><?php echo h($commitment['Commitment']['created']); ?>&nbsp;</td>
		<td><?php echo h($commitment['Commitment']['modified']); ?>&nbsp;</td>
		<td class="actions">
			<?php echo $this->Html->link(__('View'), array('action' => 'view', $commitment['Commitment']['id'])); ?>
			<?php echo $this->Html->link(__('Edit'), array('action' => 'edit', $commitment['Commitment']['id'])); ?>
			<?php echo $this->Form->postLink(__('Delete'), array('action' => 'delete', $commitment['Commitment']['id']), array('confirm' => __('Are you sure you want to delete # %s?', $commitment['Commitment']['id']))); ?>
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
<div class="actions">
	<h3><?php echo __('Actions'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__('New Commitment'), array('action' => 'add')); ?></li>
		<li><?php echo $this->Html->link(__('List Categories'), array('controller' => 'categories', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Category'), array('controller' => 'categories', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Ministries'), array('controller' => 'ministries', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Ministry'), array('controller' => 'ministries', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Answers'), array('controller' => 'answers', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Answer'), array('controller' => 'answers', 'action' => 'add')); ?> </li>
	</ul>
</div>
