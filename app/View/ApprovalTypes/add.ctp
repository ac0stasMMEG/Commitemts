<div class="approvalTypes form">
<?php echo $this->Form->create('ApprovalType'); ?>
	<fieldset>
		<legend><?php echo __('Add Approval Type'); ?></legend>
	<?php
		echo $this->Form->input('name');
	?>
	</fieldset>
<?php echo $this->Form->end(__('Submit')); ?>
</div>
<div class="actions">
	<h3><?php echo __('Actions'); ?></h3>
	<ul>

		<li><?php echo $this->Html->link(__('List Approval Types'), array('action' => 'index')); ?></li>
		<li><?php echo $this->Html->link(__('List Approvals'), array('controller' => 'approvals', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Approval'), array('controller' => 'approvals', 'action' => 'add')); ?> </li>
	</ul>
</div>
<script>
$(document).ready(function() {
		$('.submit input').addClass('btn btn-primary');
    });
</script>