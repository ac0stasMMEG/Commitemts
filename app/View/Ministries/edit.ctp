<div class="ministries form">
<?php echo $this->Form->create('Ministry'); ?>
	<fieldset>
		<legend><?php echo __('Edit Ministry'); ?></legend>
	<?php
		echo $this->Form->input('id');
		echo $this->Form->input('name');
		echo $this->Form->input('regional', array('class' => 'form-control', 'type' => 'select', 'options' => array( 0 => 'No', 1 => 'Si')));
	?>
	</fieldset>
<?php echo $this->Form->end(__('Submit')); ?>
</div>
<div class="actions">
	<h3><?php echo __('Actions'); ?></h3>
	<ul>

		<li><?php echo $this->Form->postLink(__('Delete'), array('action' => 'delete', $this->Form->value('Ministry.id')), array('confirm' => __('Are you sure you want to delete # %s?', $this->Form->value('Ministry.id')))); ?></li>
		<li><?php echo $this->Html->link(__('List Ministries'), array('action' => 'index')); ?></li>
		<li><?php echo $this->Html->link(__('List People'), array('controller' => 'people', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Person'), array('controller' => 'people', 'action' => 'add')); ?> </li>
	</ul>
</div>
