<div class="row">
	
	<div class="col-xl-10 col-lg-7">
		<?php echo $this->Form->create('Commitment'); ?>
		<fieldset>
			<legend><?php echo __('Agregar Compromiso'); ?></legend>
			<?php
			echo $this->Form->input('category_id', array('class' => 'form-control', 'label' => __('Tipo')));
			echo $this->Form->input('name', array('class' => 'form-control'));
			echo $this->Form->input('order', array('class' => 'form-control'));
			?>
		</fieldset>
		<?php echo $this->Form->end(__('Submit')); ?>
	</div>
</div>
<script>
$(document).ready(function() {
		$('.submit input').addClass('btn btn-primary');
    });
</script>