<div class="commitments">
<?php echo $this->Form->create('Commitment'); ?>
	<fieldset>
		<legend><?php echo __('Add Commitment'); ?></legend>
	<?php
		echo $this->Form->input('category_id');
		echo $this->Form->hidden('ministry_id', array('value' => $ministryId));
		echo $this->Form->input('name');
		echo $this->Form->hidden('order', array('value' => 0));
	?>
	</fieldset>
<?php echo $this->Form->end(__('Submit')); ?>
</div>
