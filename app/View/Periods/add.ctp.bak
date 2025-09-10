<div class="row">
	<div class="col-xl-2 col-lg-5">
		<div class="actions">
			<h3><?php echo __('Actions'); ?></h3>
				<?php echo $this->Html->link(__('List Periods'), array('action' => 'index'), array('class' => 'btn btn-success btn-block')); ?>
				<?php echo $this->Html->link(__('List Categories'), array('controller' => 'categories', 'action' => 'index'), array('class' => 'btn btn-success btn-block')); ?>
				<?php echo $this->Html->link(__('New Category'), array('controller' => 'categories', 'action' => 'add'), array('class' => 'btn btn-success btn-block')); ?>
			</ul>
		</div>
	</div>
	<div class="col-xl-10 col-lg-7">
		<?php echo $this->Form->create('Period'); ?>
			<fieldset>
				<legend><?php echo __('Add Period'); ?></legend>
			<?php
				echo $this->Form->input('start', array('class' => 'form-control'));
				echo $this->Form->input('end', array('class' => 'form-control'));
				echo $this->Form->input('period_var', array('class' => 'form-control', 'after' => __('(*) El valor a ingresar debe estar entre el año de "Inicio" y "Fin".'), 'label' => __('Periodo Compromisos'), 'required' => true));
				echo $this->Form->input('active',array('options' => array(1 => __('Si'), 0 => __('No')), 'class' => 'form-control', 'default' => 0));
			?>
			</fieldset>
		<?php echo $this->Form->end(__('Submit'), array('class' => 'btn')); ?>
	</div>
</div>
<script>
$(document).ready(function() {
		$('.submit input').addClass('btn btn-primary');
    });
</script>
