<div class="row">
	<div class="col-xl-10 col-lg-7">
	<?php echo $this->Form->create('Category'); ?>
		<fieldset>
			<legend><?php echo __('Asociar Periodo/Tipo'); ?></legend>
		<?php
			echo $this->Form->input('parent_id', array('class' => 'form-control', 'label' => __('Tipo')));
			echo $this->Form->input('period_id', array('class' => 'form-control'));
			echo $this->Form->input('name', array('class' => 'form-control', 'label' => __('Sub-Tipo')));
			echo $this->Form->input('all',array('options' => array(1 => __('Si'), 0 => __('No')), 'class' => 'form-control'));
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
<script>
$(document).ready(function() {
		$('.submit input').addClass('btn btn-primary');
    });
</script>