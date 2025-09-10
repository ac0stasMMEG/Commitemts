<div class="levels form">
<?php echo $this->Form->create('Level'); ?>
	<fieldset>
		<legend><?php echo __('Editar Etapas'); ?></legend>
	<?php
		echo $this->Form->input('id', array('class' => 'form-control'));
		echo $this->Form->input('parent_id', array('class' => 'form-control', 'label' => 'Tipo'));
		echo $this->Form->input('name', array('class' => 'form-control'));
		echo $this->Form->input('start', array('class' => 'form-control'));
		echo $this->Form->input('end', array('class' => 'form-control'));
		echo $this->Form->input('reporting_period', array('class' => 'form-control'));
	?>
	</fieldset>
<?php echo $this->Form->end(__('Submit')); ?>
</div>
<div class="actions">
	<h3><?php echo __('Actions'); ?></h3>
	<ul>

		<li><?php //echo $this->Form->postLink(__('Delete'), array('action' => 'delete', $this->Form->value('Level.id')), array('confirm' => __('Are you sure you want to delete # %s?', $this->Form->value('Level.id')))); ?></li>
		<li><?php echo $this->Html->link(__('List Levels'), array('action' => 'index')); ?></li>
		<li><?php //echo $this->Html->link(__('List Levels'), array('controller' => 'levels', 'action' => 'index')); ?> </li>
		<li><?php //echo $this->Html->link(__('New Parent Level'), array('controller' => 'levels', 'action' => 'add')); ?> </li>
	</ul>
</div>
