<div class="commitments form">
<?php echo $this->Form->create('Commitment'); ?>
	<fieldset>
		<legend><?php echo __('Edit Commitment'); ?></legend>
	<?php
		echo $this->Form->input('id', array('class' => 'form-control'));
		echo $this->Form->input('category_id', array('class' => 'form-control', 'label' => __('Tipo-Sub Tipo')));
		echo $this->Form->input('ministry_id', array('class' => 'form-control', 'label' => __('Ministerio')));
		echo $this->Form->input('name', array('class' => 'form-control', 'label' => __('Nombre')));
		echo $this->Form->input('order', array('class' => 'form-control', 'label' => __('Orden')));
		echo $this->Form->input('year', array('class' => 'form-control', 'label' => __('Año')));
	?>
	</fieldset><br>
<?php echo $this->Form->end(__('Submit')); ?>
</div>
<script>
$(document).ready(function() {
		$('.submit input').addClass('btn btn-primary');
    });
</script>