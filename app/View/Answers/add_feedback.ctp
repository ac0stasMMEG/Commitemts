<h3>
	<?php 
		echo __('Observaciones/Recomendaciones y Nudos Críticos de Reportes Compromisos ');
		echo ($type == 1) ? __('Transversales') : __('Sectoriales') ; 
	?>
</h3><br>
	<?php echo $this->Form->create('Answer', array('type' => 'file')); ?>
	<table class="table table-bordered" width="100%" cellspacing="0">
		<?php foreach($questions as $count => $question): ?>
			<?php
				$id = $this->requestAction('/answers/get_value/' . $question['Question']['id'] . '/' . $commitmentId . '/'.$period.'/'. $ministryId . '/id');
				$value = $this->requestAction('/answers/get_value/' . $question['Question']['id'] . '/' . $commitmentId .'/'.$period.'/'. $ministryId . '/name');	
			?>
				<tr>
					<td><?php echo $question['Question']['name']; ?></td>
					<td colspan="2">
						<?php
							$name=str_replace(' ', '', $question['Question']['name']);

							echo $this->Form->hidden($count.'.id', array('label' => false, 'class' => 'form-control', 'type' => 'text', 'value' => $id));
							echo $this->Form->hidden($count.'.commitment_id', array('label' => false, 'value' => $commitmentId, 'class' => 'form-control', 'type' => 'text'));
							echo $this->Form->hidden($count.'.question_id', array('label' => false, 'value' => $question['Question']['id'], 'class' => 'form-control', 'type' => 'text'));
							echo $this->Form->hidden($count.'.ministry_id', array('label' => false, 'value' => $ministryId, 'class' => 'form-control', 'type' => 'text'));
							echo $this->Form->hidden($count.'.period', array('label' => false, 'value' => $period, 'class' => 'form-control', 'type' => 'text'));

							echo $this->Form->input($count.'.name', array('label' => false, 'type' => $question['QuestionType']['name'], 'maxlength' => $question['QuestionType']['limit'], 'class' => 'form-control '.$name, 'value' => $value, 'required' => true));
						?>
						<div class="l<?php echo $name ?>">Caracteres restantes: 100</div>

					</td>
				</tr>
		<?php endforeach; ?>
		<?php if(!empty($attach)):?>
			<tr>
				<td><?php echo __('Adjuntar'); ?></td>
				<td>
					<a target="_blank" href="<?php echo $this->Html->url('/files/'.$attach['Attachment']['id'].'/'.$attach['Attachment']['name']); ?>"><button type="button" class="btn btn-info" ><?php echo __('Ver Adjunto'); ?></button></a>
				</td>
				<td>
					<?php echo __('<b> Descripción: </b>').$attach['Attachment']['description']; ?>
				</td>
			</tr>
		<?php else:?>
			<tr>
				<td><?php echo __('Adjuntar'); ?></td>
				<td>
					<?php 
						echo $this->Form->input('Data.file', array('label' => false, 'type' => 'file')); 
						echo $this->Form->hidden('Data.file.attachment_type_id', array('label' => false, 'value' => $attachTypeId, 'type' => 'text')); 
						echo $this->Form->hidden('Data.file.ministry_id', array('label' => false, 'value' => $ministryId, 'type' => 'text'));
						echo $this->Form->hidden('Data.file.commitment_id', array('label' => false, 'value' => $commitmentId, 'type' => 'text'));
					?>
				</td>
				<td><?php echo $this->Form->input('Data.file.description', array('label' => false, 'type' => 'textarea', 'cols' => 67, 'placeholder' => __('Ingrese una descripción...'))); ?></td>
			</tr>
		<?php endif; ?>
	</table>
	<?php echo $this->Form->end(__('Guardar')); ?>
	<script>
		$(document).ready(function() {
			var maxLength = $('.Observaciones\\/Recomendaciones').attr('maxlength');
			var longitud = $('.Observaciones\\/Recomendaciones').val().length;
			var caracteresRestantes = maxLength - longitud;
			$('.lObservaciones\\/Recomendaciones').text('Caracteres restantes: ' + caracteresRestantes);
			$('.Observaciones\\/Recomendaciones').on('input', function () {
                var longitud = $(this).val().length;
				var caracteresRestantes = maxLength - longitud;
                $('.lObservaciones\\/Recomendaciones').text('Caracteres restantes: ' + caracteresRestantes);
            });


			var maxLength2 = $('.NudosCríticos').attr('maxlength');
			var longitud2 = $('.NudosCríticos').val().length;
			var caracteresRestantes2 = maxLength2 - longitud2;
			$('.lNudosCríticos').text('Caracteres restantes: ' + caracteresRestantes2);
			$('.NudosCríticos').on('input', function () {
                var longitud2 = $(this).val().length;
				var caracteresRestantes2 = maxLength2 - longitud2;
                $('.lNudosCríticos').text('Caracteres restantes: ' + caracteresRestantes2);
            });
		});



		$(".contenido").each(function() {
    var texto = $(this).html();
    $(this).data("texto", texto);
    if (texto.length > 75) {
        $(this).html(texto.substr(0, 75) + "...")
            .append($("<label class='mas text-danger'>Ver más</label>"));
    }
});

$(document).on("click", ".mas", function() {
    var padre = $(this).parent();
    var texto = padre.data("texto");
        $(padre).html(texto)
            .append($("<label class='menos text-danger'>Ver menos</label>"));
});

$(document).on("click", ".menos", function() {
    var padre = $(this).parent();
    var texto = padre.data("texto");
    $(padre).html(texto.substr(0, 75) + "...")
        .append($("<label class='mas text-danger'>Ver más</label>"));
});
	</script>
