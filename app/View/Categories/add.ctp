<div class="row">
	<div class="col-xl-2 col-lg-5">
		<div class="actions">
			<h3><?php echo __('Acciones'); ?></h3>
			<?php echo $this->Html->link(__('List Categories'), array('controller' => 'categories', 'action' => 'index'), array('class' => 'btn btn-success btn-block')); ?>
			<?php echo $this->Html->link(__('New Parent Category'), array('controller' => 'categories', 'action' => 'add'), array('class' => 'btn btn-success btn-block')); ?>
			<?php echo $this->Html->link(__('List Periods'), array('controller' => 'periods', 'action' => 'index'), array('class' => 'btn btn-success btn-block')); ?>
			<?php echo $this->Html->link(__('New Period'), array('controller' => 'periods', 'action' => 'add'),  array('class' => 'btn btn-success btn-block')); ?>
			<?php echo $this->Html->link(__('List Commitments'), array('controller' => 'commitments', 'action' => 'index'),  array('class' => 'btn btn-success btn-block')); ?>
			<?php echo $this->Html->link(__('New Commitment'), array('controller' => 'commitments', 'action' => 'add'), array('class' => 'btn btn-success btn-block')); ?>
		</div>
	</div>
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
