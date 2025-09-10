<div class="approvals form">
<?php echo $this->Form->create('Approval'); ?>
	<fieldset>
		<legend><?php echo __('Add Approval'); ?></legend>
	<?php
		echo $this->Form->input('approval_type_id');
		echo $this->Form->input('person_id');
		echo $this->Form->input('ministry_id');
		echo $this->Form->input('level');
		echo $this->Form->input('status');
		echo $this->Form->input('active');
	?>
	</fieldset>
<?php echo $this->Form->end(__('Submit')); ?>
</div>
<div class="actions">
	<h3><?php echo __('Actions'); ?></h3>
	<ul>

		<li><?php echo $this->Html->link(__('List Approvals'), array('action' => 'index')); ?></li>
		<li><?php echo $this->Html->link(__('List Approval Types'), array('controller' => 'approval_types', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Approval Type'), array('controller' => 'approval_types', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List People'), array('controller' => 'people', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Person'), array('controller' => 'people', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Ministries'), array('controller' => 'ministries', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Ministry'), array('controller' => 'ministries', 'action' => 'add')); ?> </li>
	</ul>
</div>
<script>
$(document).ready(function() {
		$('.submit input').addClass('btn btn-primary');
    });
</script>