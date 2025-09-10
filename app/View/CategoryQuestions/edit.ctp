<div class="categoryQuestions form">
<?php echo $this->Form->create('CategoryQuestion'); ?>
	<fieldset>
		<legend><?php echo __('Editar Dimensión de Compromiso'); ?></legend>
	<?php
		echo $this->Form->input('id');
		echo $this->Form->input('category_id', ['label' => 'Sub Tipo Compromiso' ,'class'=>'form-control w-50']);
		echo $this->Form->input('question_id', ['label' => 'Dimensión' ,'class'=>'form-control w-50']);
	?>
	</fieldset>
	<br>
<?php echo $this->Form->end(__('Submit')); ?>
</div>
<script>
$(document).ready(function() {
		$('.submit input').addClass('btn btn-primary');
    });
</script>

