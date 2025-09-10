<h3>
	<?php 
		echo __('Observaciones Generales Reportes Compromisos ');
		echo ($type == 1) ? __('Transversales') : __('Sectoriales') ; 
	?>
</h3><br>
	<?php echo $this->Form->create('Answer', array('type' => 'file')); ?>
	<table class="table table-bordered" width="100%" cellspacing="0">
		<?php foreach($questions as $count => $question): ?>
			<?php
				$commitmentId = $commitment['Commitment'][0]['id'];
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
				<td><?php echo __('<b>Descripción: </b>').$attach['Attachment']['description']; ?></td>
			</tr>
		<?php else:?>
			<tr>
				<td><?php echo __('Adjuntar'); ?></td>
				<td>
					<?php 
						echo $this->Form->input('Data.file', array('label' => false, 'type' => 'file')); 
						echo $this->Form->hidden('Data.file.attachment_type_id', array('label' => false, 'value' => $attachTypeId, 'type' => 'text')); 
						echo $this->Form->hidden('Data.file.ministry_id', array('label' => false, 'value' => $ministryId, 'type' => 'text'));
					?>
				</td>
				<td><?php echo $this->Form->input('Data.file.description', array('label' => false, 'type' => 'textarea', 'cols' => 75, 'placeholder' => __('Ingrese una descripción...'))); ?></td>
			</tr>
		<?php endif; ?>
	</table>
	<?php echo $this->Form->end(__('Guardar')); ?>

	<script>
		$(document).ready(function() {
			var maxLength = $('.ObservacionesGenerales').attr('maxlength');
			var longitud = $('.ObservacionesGenerales').val().length;
			var caracteresRestantes = maxLength - longitud;
			$('.lObservacionesGenerales').text('Caracteres restantes: ' + caracteresRestantes);
			$('.ObservacionesGenerales').on('input', function () {
                var longitud = $(this).val().length;
				var caracteresRestantes = maxLength - longitud;
                $('.lObservacionesGenerales').text('Caracteres restantes: ' + caracteresRestantes);
            });
		});
	</script>
