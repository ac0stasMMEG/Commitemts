<div class="answers">
	<?php echo $this->Form->create('Answer', array('type' => 'file')); ?>
	<legend><?php echo __('Reporte Compromisos ') . $commitment['Category']['name']; ?></legend><br>
	<table class="table table-bordered" cellspacing="0">
		<tr>
			<th><?php echo __('Ministerio'); ?></th>
			<td><?php echo $ministryName; ?></td>
		</tr>
		<tr>
			<th><?php echo __('Sectorialista'); ?></th>
			<td><?php echo $sectorialist['Person']['name'] . ' ' . $sectorialist['Person']['lastname']; ?></td>
		</tr>
		<tr>
			<th><?php echo __('Asesora Ministerial de Género'); ?></th>
			<td><?php echo $this->Session->read('Auth.User.Person.name') . ' ' . $this->Session->read('Auth.User.Person.lastname') ?>
			</td>
		</tr>
		<tr>
			<th><?php echo __('Compromiso'); ?></th>
			<td><?php echo $commitment['Commitment']['name']; ?></td>
		</tr>
		<tr>
			<th><?php echo __('Periodo ' . $year); ?></th>
			<td><?php echo $this->Html->link(__('Ver Detalle'), array(), array('class' => 'btn btn-success', 'data-bs-toggle' => 'modal', 'data-bs-target' => '#year')); ?>
			</td>
		</tr>
	</table><br>
	<?php $count = 0; ?>
	<table class="table table-bordered" cellspacing="0">
		<?php foreach ($questions as $question): ?>
			<tr>
				<td style="width:30%"><b><label><?php echo h($question['Question']['name']); ?></label></b></td>
				<td colspan="2">
					<?php
					$id = $this->requestAction('/answers/get_value/' . $question['Question']['id'] . '/' . $commitmentId . '/' . $year . '/' . $ministryId . '/id');
					$value = $this->requestAction('/answers/get_value/' . $question['Question']['id'] . '/' . $commitmentId . '/' . $year . '/' . $ministryId . '/name');

					echo $this->Form->hidden($count . '.id', array('value' => $id));
					echo $this->Form->hidden($count . '.commitment_id', array('value' => $commitmentId));
					echo $this->Form->hidden($count . '.question_id', array('value' => $question['Question']['id']));
					echo $this->Form->hidden($count . '.ministry_id', array('value' => $ministryId));
					echo $this->Form->hidden($count . '.period', array('value' => $year));

					if ($question['QuestionType']['name'] == 'option'):
						$options = null;
						$data = explode("/", $question['QuestionType']['options']); //debug($data);
				
						foreach ($data as $name):
							$options[$name] = $name;
						endforeach;

						echo $this->Form->input($count . '.name', array('label' => false, 'options' => $options, 'empty' => __('Seleccione una opción ...'), 'default' => $value, 'class' => 'form-control'));
					else:
						$name = str_replace(' ', '', $question['Question']['name']);
						echo $this->Form->input($count . '.name', array('label' => false, 'type' => $question['QuestionType']['name'], 'value' => $value, 'maxlength' => $question['QuestionType']['limit'], 'class' => 'form-control ' . $name));
						?>
						<div class="l<?php echo $name ?>">Caracteres restantes: 100</div>
					<?php endif;

					$count++;
					?>
				</td>
			</tr>
		<?php endforeach; ?>
		<tr>
			<th><?php echo __('Adjuntar Archivo'); ?></th>
			<td>
				<?php
				if (!empty($attach)):
					?>
					<a target="_blank"
						href="<?php echo $this->Html->url('/files/' . $attach['Attachment']['id'] . '/' . $attach['Attachment']['name']); ?>"><button
							type="button" class="btn btn-info"><?php echo $attach['Attachment']['name']; ?></button></a>
					<?php
					/*else:
									   $value = ($phase == 1) ? 'e975ee48-1391-4341-8537-d4b5bdd52950' : '012e5825-43ea-4295-a5ff-9ff41b3c92ee';
									   //						Reporte Transversal  1er Periodo     :		Reporte Transversal 2do Periodo

									   echo $this->Form->hidden('Data.file.ministry_id', array('value' => $ministryId));
									   echo $this->Form->hidden('Data.file.commitment_id', array('value' => $commitmentId));
									   echo $this->Form->hidden('Data.file.attachment_type_id', array('value' => $value)); 
									   echo $this->Form->hidden('Data.file.reporting_period', array('value' => $year)); 

									   echo $this->Form->input('Data.file', array('class' => 'form-control', 'label' => false, 'required' => true, 'type' => 'file', 'after' => __('(*) Este campo es requerido.')));
								   endif;*/
				else:
					if ($phase == 1) {
						$value = 'e975ee48-1391-4341-8537-d4b5bdd52950'; // Reporte Transversal 1er Periodo
					} elseif ($phase == 2) {
						$value = '012e5825-43ea-4295-a5ff-9ff41b3c92ee'; // Reporte Transversal 2do Periodo
					} elseif ($phase == 3) {
						$value = 'c19b4759-37fb-471b-bdae-88b114666afa'; // Reporte Transversal 3er Periodo
					}

					echo $this->Form->hidden('Data.file.ministry_id', array('value' => $ministryId));
					echo $this->Form->hidden('Data.file.commitment_id', array('value' => $commitmentId));
					echo $this->Form->hidden('Data.file.attachment_type_id', array('value' => $value));
					echo $this->Form->hidden('Data.file.reporting_period', array('value' => $year));

					echo $this->Form->input('Data.file', array(
						'class' => 'form-control',
						'label' => false,
						'required' => true,
						'type' => 'file',
						'after' => __('(*) Este campo es requerido.')
					));
				endif;

				?>
			</td>
			<td>
				<?php
				if (!empty($attach)):
					echo __('<b>Descripción: </b>') . $attach['Attachment']['description'];
				else:
					echo $this->Form->input('Data.file.description', array('type' => 'textarea', 'label' => false, 'cols' => 50, 'placeholder' => __('Ingrese una descripción...')));
				endif;
				?>
			</td>
		</tr>
	</table>
</div>
<div class="row">
	<div class="col-md-6"><br>
		<?php
		echo $this->Html->link(__('Volver'), array('controller' => 'commitments', 'action' => 'index_sectoral_implementation', $year, $phase), array('class' => 'btn btn-warning'));
		?>
	</div>
	<div class="col-md-6 text-right">
		<?php echo $this->Form->end(__('Guardar')); ?>
	</div>
</div>
<div class="modal fade" id="year" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog modal-xl" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title"><?php echo __('Periodo ') . $year; ?></h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
				</button>
			</div>
			<div class="modal-body">
				<?php
				echo $this->requestAction('/answers/view_period_html/' . $commitmentId . '/' . $ministryId . '/' . $year);
				?>
			</div>
			<div class="modal-footer">
			</div>
		</div>
	</div>
</div>
<?php echo $this->Html->script('bootstrap.js'); ?>


<script>
	$(document).ready(function () {
		var maxLength = $('.Descripcióndelavancealameta').attr('maxlength');
		var longitud = $('.Descripcióndelavancealameta').val().length;
		var caracteresRestantes = maxLength - longitud;
		$('.lDescripcióndelavancealameta').text('Caracteres restantes: ' + caracteresRestantes);
		$('.Descripcióndelavancealameta').on('input', function () {
			var longitud = $(this).val().length;
			var caracteresRestantes = maxLength - longitud;
			$('.lDescripcióndelavancealameta').text('Caracteres restantes: ' + caracteresRestantes);
		});


		var maxLength2 = $('.DescripciónavancedelIndicador').attr('maxlength');
		var longitud2 = $('.DescripciónavancedelIndicador').val().length;
		var caracteresRestantes2 = maxLength2 - longitud2;
		$('.lDescripciónavancedelIndicador').text('Caracteres restantes: ' + caracteresRestantes2);
		$('.DescripciónavancedelIndicador').on('input', function () {
			var longitud2 = $(this).val().length;
			var caracteresRestantes2 = maxLength2 - longitud2;
			$('.lDescripciónavancedelIndicador').text('Caracteres restantes: ' + caracteresRestantes2);
		});


		var maxLength3 = $('.Dificultad\\/nudosdeimplementaciónporcadacompromiso').attr('maxlength');
		var longitud3 = $('.Dificultad\\/nudosdeimplementaciónporcadacompromiso').val().length;
		var caracteresRestantes3 = maxLength3 - longitud3;
		$('.lDificultad\\/nudosdeimplementaciónporcadacompromiso').text('Caracteres restantes: ' + caracteresRestantes3);
		$('.Dificultad\\/nudosdeimplementaciónporcadacompromiso').on('input', function () {
			var longitud3 = $(this).val().length;
			var caracteresRestantes3 = maxLength3 - longitud3;
			$('.lDificultad\\/nudosdeimplementaciónporcadacompromiso').text('Caracteres restantes: ' + caracteresRestantes3);
		});


		var maxLength4 = $('.DescripcióndelaactividaddedifusióndelosCompromisosSectoriales').attr('maxlength');
		var longitud4 = $('.DescripcióndelaactividaddedifusióndelosCompromisosSectoriales').val().length;
		var caracteresRestantes4 = maxLength4 - longitud4;
		$('.lDescripcióndelaactividaddedifusióndelosCompromisosSectoriales').text('Caracteres restantes: ' + caracteresRestantes4);
		$('.DescripcióndelaactividaddedifusióndelosCompromisosSectoriales').on('input', function () {
			var longitud4 = $(this).val().length;
			var caracteresRestantes4 = maxLength4 - longitud4;
			$('.lDescripcióndelaactividaddedifusióndelosCompromisosSectoriales').text('Caracteres restantes: ' + caracteresRestantes4);
		});

		var maxLength5 = $('.Meta').attr('maxlength');
		var longitud5 = $('.Meta').val().length;
		var caracteresRestantes5 = maxLength5 - longitud5;
		$('.lMeta').text('Caracteres restantes: ' + caracteresRestantes5);
		$('.Meta').on('input', function () {
			var longitud5 = $(this).val().length;
			var caracteresRestantes5 = maxLength5 - longitud5;
			$('.lMeta').text('Caracteres restantes: ' + caracteresRestantes5);
		});
	});
</script>