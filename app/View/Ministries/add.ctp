<div class="ministries form">
<?php echo $this->Form->create('Ministry'); ?>
	<fieldset>
		<legend><?php echo __('Add Ministry'); ?></legend>
	<?php
		echo $this->Form->input('name', array('class' => 'form-control',));
		echo $this->Form->input('regional', array('class' => 'form-control', 'type' => 'select', 'options' => array( 0 => 'No', 1 => 'Si')));
	?>
	</fieldset>
<?php echo $this->Form->end(__('Submit')); ?>
</div>
<div class="actions">
	<h3><?php echo __('Actions'); ?></h3>
	<ul>

		<li><?php echo $this->Html->link(__('List Ministries'), array('action' => 'index')); ?></li>
		<li><?php echo $this->Html->link(__('List People'), array('controller' => 'people', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Person'), array('controller' => 'people', 'action' => 'add')); ?> </li>
	</ul>
</div>
<script>
$(document).ready(function() {
		$('.submit input').addClass('btn btn-primary');
    });
</script>