<div class="approvalTypes form">
<?php echo $this->Form->create('ApprovalType'); ?>
	<fieldset>
		<legend><?php echo __('Edit Approval Type'); ?></legend>
	<?php
		echo $this->Form->input('id');
		echo $this->Form->input('name');
	?>
	</fieldset>
<?php echo $this->Form->end(__('Submit')); ?>
</div>
<div class="actions">
	<h3><?php echo __('Actions'); ?></h3>
	<ul>

		<li><?php echo $this->Form->postLink(__('Delete'), array('action' => 'delete', $this->Form->value('ApprovalType.id')), array('confirm' => __('Are you sure you want to delete # %s?', $this->Form->value('ApprovalType.id')))); ?></li>
		<li><?php echo $this->Html->link(__('List Approval Types'), array('action' => 'index')); ?></li>
		<li><?php echo $this->Html->link(__('List Approvals'), array('controller' => 'approvals', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Approval'), array('controller' => 'approvals', 'action' => 'add')); ?> </li>
	</ul>
</div>
