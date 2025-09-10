<div class="answers">
	<?php echo $this->Form->create('Answer'); ?>
	<fieldset>
		<legend><?php echo __('Compromiso Ministerial de Género Sectoriales (' . $commitment['Category']['name'] . ').'); ?></legend><br>
		<?php
		echo $this->Form->hidden('Commitment.id', array('value' => $commitment['Commitment']['id']));
		echo $this->Form->input('Commitment.name', array('value' => $commitment['Commitment']['name'], 'label' => false, 'class' => 'form-control', 'label' => __('Compromiso:')));
		?>
		<?php
		$count = 0;

		for ($year = $periodStart; $year <= $periodEnd; $year++) :
			$id = 'collapseCard' . $year;
		?>
			<a href="<?php echo '#' . $id; ?>" class="d-block card-header py-3 collapsed" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="collapseCardExample">
				<h4 class="m-0 font-weight-bold text-primary"><?php echo __('Periodo ') . $year; ?></h4>
			</a>
			<div class="collapse " id="<?php echo $id; ?>">
				<?php foreach ($questions as $question) : ?>
					<table class="table table-bordered" cellspacing="0">
						<tr>
							<td style="width:30%"><b><label><?php echo h($question['Question']['name']); ?></label></b></td>
							<td>
								<?php
								$id = $this->requestAction('/answers/get_value/' . $question['Question']['id'] . '/' . $commitmentId . '/' . $year . '/' . $ministryId . '/id');
								$value = $this->requestAction('/answers/get_value/' . $question['Question']['id'] . '/' . $commitmentId . '/' . $year . '/' . $ministryId . '/name');
								echo $this->Form->hidden($count . '.id', array('value' => $id));
								echo $this->Form->hidden($count . '.commitment_id', array('value' => $commitmentId));
								echo $this->Form->hidden($count . '.question_id', array('value' => $question['Question']['id']));
								echo $this->Form->hidden($count . '.ministry_id', array('value' => $ministryId));
								echo $this->Form->hidden($count . '.period', array('value' => $year));

								//if ($question['Question']['order'] == 1) :
								//	echo $this->Form->input($count . '.name', array('label' => false, 'value' => $year, 'type' => $question['Question']['QuestionType']['name'], 'class' => 'form-control'));
								//else :
								if ($question['Question']['QuestionType']['name'] == 'option') :
									$options = NULL;
									$data = explode("/", $question['Question']['QuestionType']['options']);

									foreach ($data as $name) :
										$options[$name] = $name;
									endforeach;
									$cadena = str_replace(' ', '', $question['Question']['name']);
									if ($question['Question']['id'] == 'ff4a5f36-7cb0-4388-8c84-89b24331a9d9') :
										$values = explode('/', $value);
										$options1 = null;
										foreach ($values as $option) :
											$options1[$option] = $option;
										endforeach;
										echo $this->Form->input($count . '.name', array('label' => false, 'options' => $options, 'multiple' => true, 'default' => $value, 'class' => 'form-control ' . $cadena . '', 'default' => @$options1));
									else :
										echo $this->Form->input($count . '.name', array('label' => false, 'options' => $options, 'empty' => __('Select an option ...'), 'default' => $value, 'class' => 'form-control ' . $cadena . ''));

									endif;
								else :
									if ($question['Question']['QuestionType']['name'] == 'int') :
										$cadena = str_replace(' ', '', $question['Question']['name']);
										echo $this->Form->input($count . '.name', array('label' => false, 'type' => $question['Question']['QuestionType']['name'], 'value' => $value, 'class' => 'form-control ' . $cadena . '1'));
									else :
										$cadena = str_replace(' ', '', $question['Question']['name']);
										echo $this->Form->input($count . '.name', array('label' => false, 'type' => $question['Question']['QuestionType']['name'], 'maxlength' => $question['Question']['QuestionType']['limit'], 'value' => $value, 'class' => 'form-control ' . $cadena . '1'));
									endif;
								endif;

								$count++;
								?>
							</td>
						</tr>
					<?php endforeach; ?>
					</table>
			</div>
		<?php endfor; ?>
	</fieldset>
</div>
<div class="row">
	<div class="col-md-6"><br>
		<?php
		if ($this->Session->read('Auth.User.Group.id') == 8) :
			echo $this->Html->link(__('Volver'), array('controller' => 'commitments', 'action' => 'index_sectoral_edit', $ministryId), array('class' => 'btn btn-warning'));
		else :
			echo $this->Html->link(__('Volver'), array('controller' => 'commitments', 'action' => 'index_sectoral'), array('class' => 'btn btn-warning'));
		endif;
		?>
	</div>
	<div class="col-md-6 text-right">
		<?php echo $this->Form->end(__('Guardar')); ?>
	</div>
</div>
<script>
	$(document).ready(function() {
		$('.submit input').addClass('btn btn-primary');
		$('.NúmerodepersonasimpactadasdirectamentedelaDiversidadyDisidenciassexogenérica1').attr('disabled', 'disabled');
		$(".NúmerodepersonasimpactadasdirectamentedelaDiversidadyDisidenciassexogenérica").on("change", function() {
			var valor = $(this).val();
			if (valor == "Aplica") {
				$('.NúmerodepersonasimpactadasdirectamentedelaDiversidadyDisidenciassexogenérica1').removeAttr('disabled', 'disabled');
			} else {
				$('.NúmerodepersonasimpactadasdirectamentedelaDiversidadyDisidenciassexogenérica1').attr('disabled', 'disabled');
			}
		});
	});
</script>