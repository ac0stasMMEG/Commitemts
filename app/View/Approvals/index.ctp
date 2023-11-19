<div class="approvals index">
	<h2><?php echo __('Approvals'); ?></h2>
	<table cellpadding="0" cellspacing="0">
	<thead>
	<tr>
			<th><?php echo $this->Paginator->sort('id'); ?></th>
			<th><?php echo $this->Paginator->sort('approval_type_id'); ?></th>
			<th><?php echo $this->Paginator->sort('person_id'); ?></th>
			<th><?php echo $this->Paginator->sort('ministry_id'); ?></th>
			<th><?php echo $this->Paginator->sort('level'); ?></th>
			<th><?php echo $this->Paginator->sort('status'); ?></th>
			<th><?php echo $this->Paginator->sort('active'); ?></th>
			<th><?php echo $this->Paginator->sort('created'); ?></th>
			<th><?php echo $this->Paginator->sort('modified'); ?></th>
			<th class="actions"><?php echo __('Actions'); ?></th>
	</tr>
	</thead>
	<tbody>
	<?php foreach ($approvals as $approval): ?>
	<tr>
		<td><?php echo h($approval['Approval']['id']); ?>&nbsp;</td>
		<td>
			<?php echo $this->Html->link($approval['ApprovalType']['name'], array('controller' => 'approval_types', 'action' => 'view', $approval['ApprovalType']['id'])); ?>
		</td>
		<td>
			<?php echo $this->Html->link($approval['Person']['name'], array('controller' => 'people', 'action' => 'view', $approval['Person']['id'])); ?>
		</td>
		<td>
			<?php echo $this->Html->link($approval['Ministry']['name'], array('controller' => 'ministries', 'action' => 'view', $approval['Ministry']['id'])); ?>
		</td>
		<td><?php echo h($approval['Approval']['level']); ?>&nbsp;</td>
		<td><?php echo h($approval['Approval']['status']); ?>&nbsp;</td>
		<td><?php echo h($approval['Approval']['active']); ?>&nbsp;</td>
		<td><?php echo h($approval['Approval']['created']); ?>&nbsp;</td>
		<td><?php echo h($approval['Approval']['modified']); ?>&nbsp;</td>
		<td class="actions">
			<?php echo $this->Html->link(__('View'), array('action' => 'view', $approval['Approval']['id'])); ?>
			<?php echo $this->Html->link(__('Edit'), array('action' => 'edit', $approval['Approval']['id'])); ?>
			<?php echo $this->Form->postLink(__('Delete'), array('action' => 'delete', $approval['Approval']['id']), array('confirm' => __('Are you sure you want to delete # %s?', $approval['Approval']['id']))); ?>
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
		<li><?php echo $this->Html->link(__('New Approval'), array('action' => 'add')); ?></li>
		<li><?php echo $this->Html->link(__('List Approval Types'), array('controller' => 'approval_types', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Approval Type'), array('controller' => 'approval_types', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List People'), array('controller' => 'people', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Person'), array('controller' => 'people', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Ministries'), array('controller' => 'ministries', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Ministry'), array('controller' => 'ministries', 'action' => 'add')); ?> </li>
	</ul>
</div>
