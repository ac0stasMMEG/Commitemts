<div class="users form">
	<?php echo $this->Form->create('User'); ?>
	<fieldset>
		<legend><?php echo __('Add User'); ?></legend>
		<?php
		echo $this->Form->input('person_id', array('class' => 'form-control'));
		echo $this->Form->input('group_id', array('class' => 'form-control'));
		echo $this->Form->input('username', array('class' => 'form-control username'));
		echo $this->Form->input('password', array('class' => 'form-control'));
		?>
	</fieldset>
	<?php echo $this->Form->end(__('Submit')); ?>
</div>
<div class="actions">
	<h3><?php echo __('Actions'); ?></h3>
	<ul>

		<li><?php echo $this->Html->link(__('List Users'), array('action' => 'index')); ?></li>
		<li><?php echo $this->Html->link(__('List People'), array('controller' => 'people', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Person'), array('controller' => 'people', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Groups'), array('controller' => 'groups', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Group'), array('controller' => 'groups', 'action' => 'add')); ?> </li>
	</ul>
</div>
<script>
	$(document).ready(function() {

		$('.submit input').addClass('btn btn-primary');

		$(".username").keyup(function() {
			let string = $(".username").val();
			$(".username").val(string.replace(/ /g, ""))
		})
	});
</script>