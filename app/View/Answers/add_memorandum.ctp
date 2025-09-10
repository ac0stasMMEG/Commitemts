<h3>
	<?php
		echo __('Minuta Reporte final Compromisos Transversales y Sectoriales ');
		echo $period;
	?>
</h3><br>
<?php echo $this->Form->create('Answer', array('type' => 'file')); ?>
<table class="table table-bordered" width="100%" cellspacing="0">
<tr>
		<td><?php echo __('Nombre del Sector'); ?></td>
		<td colspan="2"><?php echo $ministryName; ?></td>
	</tr>
	<tr>
		<td><?php echo __('Año Reporte'); ?></td>
		<td colspan="2"><?php echo $period; ?></td>
	</tr>
	<?php foreach ($questions as $count => $question) : ?>
		<?php
		$id = $this->requestAction('/answers/get_value/' . $question['Question']['id'] . '/NULL/' . $period . '/'. $ministryId . '/id');
		$value = $this->requestAction('/answers/get_value/' . $question['Question']['id'] .'/NULL/' . $period . '/'. $ministryId . '/name');
		?>
		<tr>
			<td><?php echo $question['Question']['name']; ?></td>
			<td colspan="2">
				<?php

					echo $this->Form->hidden($count . '.id', array('label' => false, 'class' => 'form-control', 'type' => 'text', 'value' => $id));
					echo $this->Form->hidden($count . '.question_id', array('label' => false, 'value' => $question['Question']['id'], 'class' => 'form-control', 'type' => 'text'));
					echo $this->Form->hidden($count . '.ministry_id', array('label' => false, 'value' => $ministryId, 'class' => 'form-control', 'type' => 'text'));
					echo $this->Form->hidden($count . '.period', array('label' => false, 'value' => $period, 'class' => 'form-control', 'type' => 'text'));
					$cadena =str_replace(' ', '', $question['Question']['name']);
					echo $this->Form->input($count . '.name', array('label' => false, 'type' => $question['QuestionType']['name'], 'maxlength' => $question['QuestionType']['limit'], 'class' => 'form-control', 'value' => $value, 'required' => false));
					?>   <div class="l<?php echo $cadena.$count ?>">Caracteres restantes: 100</div><?php
				?>
			</td>
		</tr>
	<?php endforeach; ?>
	<?php if (!empty($attach)) : ?>
		<tr>
			<td><?php echo __('Archivo Adjunto'); ?></td>
			<td>
				<a target="_blank" href="<?php echo $this->Html->url('/files/' . $attach['Attachment']['id'] . '/' . $attach['Attachment']['name']); ?>"><button type="button" class="btn btn-info"><?php echo __('Ver Adjunto'); ?></button></a>
			</td>
			<td><?php echo __('<b>Descripción: </b>') . $attach['Attachment']['description']; ?></td>
		</tr>
	<?php else : ?>
		<tr>
			<td><?php echo __('Archivo Adjunto'); ?></td>
			<td>
				<?php
				echo $this->Form->input('Data.file', array('label' => false, 'type' => 'file'));
				echo $this->Form->hidden('Data.file.attachment_type_id', array('label' => false, 'value' => 'fcd29638-8960-4134-8e0f-2e8c58cc2f29', 'type' => 'text'));
				echo $this->Form->hidden('Data.file.ministry_id', array('label' => false, 'value' => $ministryId, 'type' => 'text'));
				?>
			</td>
			<td><?php echo $this->Form->input('Data.file.description', array('label' => false, 'type' => 'textarea', 'cols' => 69, 'placeholder' => __('Ingrese una descripción...'))); ?></td>
		</tr>
	<?php endif; ?>
</table>
<?php echo $this->Form->end(__('Guardar')); ?>
<div class="modal fade" id="year" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog modal-xl" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title"><?php echo __('Periodo ').$period; ?></h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
				</button>
			</div>
			<div class="modal-body">
				<?php
					echo $this->requestAction('/answers/view_period_html/'.$commitmentId.'/'.$ministryId.'/'.$period);
				?>
			</div>
			<div class="modal-footer">
			</div>
		</div>
	</div>
</div>
<?php echo $this->Html->script('bootstrap.js'); ?>
<script>
	$(document).ready(function() {
	var maxLength = $('#Answer0Name').attr('maxlength');
			var longitud = $('#Answer0Name').val().length;
			var caracteresRestantes = maxLength - longitud;
			$('.lAvancedelSector0').text('Caracteres restantes: ' + caracteresRestantes);
			$('#Answer0Name').on('input', function () {
                var longitud = $(this).val().length;
				var caracteresRestantes = maxLength - longitud;
                $('.lAvancedelSector0').text('Caracteres restantes: ' + caracteresRestantes);
            });


			var maxLength2 = $('#Answer1Name').attr('maxlength');
			var longitud2 = $('#Answer1Name').val().length;
			var caracteresRestantes2 = maxLength2 - longitud2;
			$('.lPrincipalesActividadesaDestacar1').text('Caracteres restantes: ' + caracteresRestantes2);
			$('#Answer1Name').on('input', function () {
                var longitud2 = $(this).val().length;
				var caracteresRestantes2 = maxLength2 - longitud2;
                $('.lPrincipalesActividadesaDestacar1').text('Caracteres restantes: ' + caracteresRestantes2);
            });


			var maxLength3 = $('#Answer2Name').attr('maxlength');
			var longitud3 = $('#Answer2Name').val().length;
			var caracteresRestantes3 = maxLength3 - longitud3;
			$('.lNudosCríticos2').text('Caracteres restantes: ' + caracteresRestantes3);
			$('#Answer2Name').on('input', function () {
                var longitud3 = $(this).val().length;
				var caracteresRestantes3 = maxLength3 - longitud3;
                $('.lNudosCríticos2').text('Caracteres restantes: ' + caracteresRestantes3);
            });


			var maxLength4 = $('#Answer3Name').attr('maxlength');
			var longitud4 = $('#Answer3Name').val().length;
			var caracteresRestantes4 = maxLength4 - longitud4;
			$('.lRecomendaciones3').text('Caracteres restantes: ' + caracteresRestantes4);
			$('#Answer3Name').on('input', function () {
                var longitud4 = $(this).val().length;
				var caracteresRestantes4 = maxLength4 - longitud4;
                $('.lRecomendaciones3').text('Caracteres restantes: ' + caracteresRestantes4);
            });
		});
</script>