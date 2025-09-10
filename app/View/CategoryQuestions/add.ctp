<div class="row">
	<div class="col-xl-10 col-lg-7">
		<?php echo $this->Form->create('CategoryQuestion'); ?>
		<fieldset>
			<legend><?php echo __('Asociar Dimensiones'); ?></legend>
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
<script>
$(document).ready(function() {
		$('.submit input').addClass('btn btn-primary');
    });
</script>