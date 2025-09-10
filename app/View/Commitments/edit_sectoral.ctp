<div class="commitments form">
<?php echo $this->Form->create('Commitment'); ?>
	<fieldset>
		<legend><?php echo __('Editar Compromiso Sectorial'); ?></legend>
	<?php
		echo $this->Form->input('id', array('class' => 'form-control'));
		echo $this->Form->input('name', array('class' => 'form-control', 'label' => __('Nombre')));
		echo $this->Form->input('order', array('class' => 'form-control', 'label' => __('Orden')));
	?>
	</fieldset><br>
<?php echo $this->Form->end(__('Submit')); ?>
</div>
<script>
$(document).ready(function() {
		$('.submit input').addClass('btn btn-primary');
    });
</script>