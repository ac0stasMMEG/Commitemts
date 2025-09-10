<div class="categories form">
<?php echo $this->Form->create('Category'); ?>
	<fieldset>
		<legend><?php echo __('Editar Tipo-Sub tipo'); ?></legend>
	<?php
		echo $this->Form->input('id');
		echo $this->Form->input('parent_id', ['label' => 'Tipo' ,'class'=>'form-control w-50']);
		echo $this->Form->input('period_id', ['Periodo' => 'Tipo' ,'class'=>'form-control w-50']);
		echo $this->Form->input('name', ['Nombre' => 'Tipo' ,'class'=>'form-control w-50']);
		echo $this->Form->input('all',array('class'=>'form-control w-50','options' => array(1 => __('Yes'), 0 => __('No'))));
	?>
	</fieldset><br>
<?php echo $this->Form->end(__('Submit')); ?>
</div>

<script>
$(document).ready(function() {
		$('.submit input').addClass('btn btn-primary');
    });
</script>

