<div class="row">
	<div class="col-xl-2 col-lg-5">
		<div class="actions">
			<h3><?php echo __('Acciones'); ?></h3>
				<?php echo $this->Html->link(__('List Commitments'), array('action' => 'index'), array('class' => 'btn btn-success btn-block')); ?>
				<?php echo $this->Html->link(__('List Categories'), array('controller' => 'categories', 'action' => 'index'), array('class' => 'btn btn-success btn-block')); ?>
				<?php echo $this->Html->link(__('New Category'), array('controller' => 'categories', 'action' => 'add'), array('class' => 'btn btn-success btn-block')); ?>
				<?php echo $this->Html->link(__('List Ministries'), array('controller' => 'ministries', 'action' => 'index'), array('class' => 'btn btn-success btn-block')); ?>
				<?php echo $this->Html->link(__('New Ministry'), array('controller' => 'ministries', 'action' => 'add'), array('class' => 'btn btn-success btn-block')); ?>
				<?php echo $this->Html->link(__('List Answers'), array('controller' => 'answers', 'action' => 'index'), array('class' => 'btn btn-success btn-block')); ?>
				<?php echo $this->Html->link(__('New Answer'), array('controller' => 'answers', 'action' => 'add'), array('class' => 'btn btn-success btn-block')); ?>
		</div>
	</div>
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