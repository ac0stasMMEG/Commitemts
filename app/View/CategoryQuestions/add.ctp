<div class="row">
	<div class="col-xl-2 col-lg-5">
		<div class="actions">
			<h3><?php echo __('Actions'); ?></h3>
			<?php echo $this->Html->link(__('Listar Tipo Compromiso/Preguntas'), array('action' => 'index'), array('class' => 'btn btn-success btn-block')); ?>
			<?php echo $this->Html->link(__('List Categories'), array('controller' => 'categories', 'action' => 'index'), array('class' => 'btn btn-success btn-block')); ?>
			<?php echo $this->Html->link(__('New Category'), array('controller' => 'categories', 'action' => 'add'), array('class' => 'btn btn-success btn-block')); ?>
			<?php echo $this->Html->link(__('List Questions'), array('controller' => 'questions', 'action' => 'index'), array('class' => 'btn btn-success btn-block')); ?>
			<?php echo $this->Html->link(__('New Question'), array('controller' => 'questions', 'action' => 'add'), array('class' => 'btn btn-success btn-block')); ?>
		</div>
	</div>
	<div class="col-xl-10 col-lg-7">
		<?php echo $this->Form->create('CategoryQuestion'); ?>
		<fieldset>
			<legend><?php echo __('Asociar Tipo Compromiso/Preguntas	'); ?></legend>
			<?php
				echo $this->Form->input('Category.category_id', array('class' => 'form-control', 'label' => __('Tipo/Sub-Tipo'), 'empty' => __('Seleccione una opción...')));
			?>
			<div id="select">
				<?php 
					echo $this->Form->input('Question.question_id', array('multiple' => 'multiple', 'class' => 'form-control', 'label' => false, 'style' => 'height:500px', 'before' => __('(*) Para seleccionar más de un campo. Por favor, presione la tecla CTRL.')));
				?>
			</div>
		</fieldset>
		<?php echo $this->Form->end(__('Submit')); ?>
	</div>
</div>
<script>

	/*$('#CategoryCategoryId').on('change', function() {
		var questionID = $(this).val();
		// send ajax
		$.get("../category_questions/select",questionID,function(result){
            $("#select").html(result);
          });
	});*/

</script>