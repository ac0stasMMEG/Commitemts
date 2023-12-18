<div class="answers">
	<?php echo $this->Form->create('Answer'); ?>
	<legend><?php echo __('Compromiso Ministerial de Género Transversales.'); ?></legend><br>
	<label><?php echo __('Compromiso:'); ?></label><br>
	<?php echo $commitment['Commitment']['name']; ?><br><br>
	<?php $count = 0; ?>
	<?php for ($year = $periodStart; $year <= $periodEnd; $year++) : ?>
		<?php $id = 'collapseCard'.$year; ?>
		<a href="<?php echo '#'.$id; ?>" class="d-block card-header py-3 collapsed" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="collapseCardExample">
		<h4 class="m-0 font-weight-bold text-primary"><?php echo __('Periodo ').$year; ?></h4></a>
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

							if ($question['Question']['order'] == 1) :
								echo $this->Form->input($count . '.name', array('label' => false, 'value' => $year, 'type' => $question['Question']['QuestionType']['name'], 'class' => 'form-control'));
							else :
								if ($question['Question']['QuestionType']['name'] == 'option') :
									$data = explode("/", $question['Question']['QuestionType']['options']);

									foreach ($data as $name) :
										$options[$name] = $name;
									endforeach;

									echo $this->Form->input($count . '.name', array('label' => false, 'options' => $options, 'empty' => __('Seleccione una opción ...'), 'default' => $value, 'class' => 'form-control'));
								else :
									echo $this->Form->input($count . '.name', array('label' => false, 'type' => $question['Question']['QuestionType']['name'], 'value' => $value,'maxlength'=>$question['QuestionType']['limit'] , 'class' => 'form-control'));
								endif;
							endif;

							$count++;
							?>
						</td>
					</tr>
				</table>
			<?php endforeach; ?>
		</div>
	<?php endfor; ?>
	<?php echo $this->Form->end(__('Guardar')); ?>
	<?php echo $this->Html->link(__('Volver'), array('controller' => 'commitments', 'action' => 'index_sectoral'), array('class' => 'btn btn-warning')); ?>
</div>
<script>
$(document).ready(function() {
		$('.submit input').addClass('btn btn-primary');
    });
</script>