<div class="row">
	<div class="col-xl-10 col-lg-7">
		<?php echo $this->Form->create('Period'); ?>
			<fieldset>
				<legend><?php echo __('Edit Period'); ?></legend>
			<?php
				echo $this->Form->input('id', array('class' => 'form-control'));
				echo $this->Form->input('start', array('class' => 'form-control'));
				echo $this->Form->input('end', array('class' => 'form-control'));
				echo $this->Form->input('period_var', array('class' => 'form-control', 'label' => __('Periodo Compromisos'), 'required' => true, 'options' => $years, 'empty' => __('Seleccione un periodo...')));
				echo $this->Form->input('active',array('options' => array(1 => __('Si'), 0 => __('No')), 'class' => 'form-control'));
			?>
			</fieldset><br>
		<?php echo $this->Form->end(__('Submit')); ?>
	</div>
</div>
<script>
$(document).ready(function() {
		$('.submit input').addClass('btn btn-primary');
    });
</script>