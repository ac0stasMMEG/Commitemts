<div class="commitments form">
<?php echo $this->Form->create('Commitment'); ?>
	<fieldset>
		<legend><?php echo __('Ingresar Compromiso Sectorial'); ?></legend>
	<?php
		echo $this->Form->input('category_id', array('class' => 'form-control', 'empty' => __('Seleccione una opción...'), 'label' => __('SubTipo')));
		echo $this->Form->hidden('ministry_id', array('value' => $ministryId));
		echo $this->Form->input('name', array('class' => 'form-control'));
		echo $this->Form->hidden('order', array('class' => 'form-control', 'value' => 0));
	?>
	</fieldset>
<?php echo $this->Form->end(__('Submit')); ?>
</div>
