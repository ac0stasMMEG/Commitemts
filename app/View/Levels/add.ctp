<div class="levels form">
<?php echo $this->Form->create('Level'); ?>
	<fieldset>
		<legend><?php echo __('Add Level'); ?></legend>
	<?php
		echo $this->Form->input('parent_id', array('class' => 'form-control', 'class' => 'form-control'));
		echo $this->Form->input('name', array('class' => 'form-control', 'class' => 'form-control'));
		echo $this->Form->input('start', array('class' => 'form-control', 'class' => 'form-control'));
		echo $this->Form->input('end', array('class' => 'form-control', 'class' => 'form-control'));
		echo $this->Form->input('reporting_period', array('class' => 'form-control', 'class' => 'form-control'));
	?>
	</fieldset>
<?php echo $this->Form->end(__('Submit')); ?>
</div>
<div class="actions">
	<h3><?php echo __('Actions'); ?></h3>
	<ul>

		<li><?php echo $this->Html->link(__('List Levels'), array('action' => 'index'), array('class' => 'btn btn-success btn-block')); ?></li>
		<li><?php echo $this->Html->link(__('List Levels'), array('controller' => 'levels', 'action' => 'index'), array('class' => 'btn btn-success btn-block')); ?> </li>
		<li><?php echo $this->Html->link(__('New Parent Level'), array('controller' => 'levels', 'action' => 'add'), array('class' => 'btn btn-success btn-block')); ?> </li>
	</ul>
</div>
<script>
$(document).ready(function() {
		$('.submit input').addClass('btn btn-primary');
    });
</script>