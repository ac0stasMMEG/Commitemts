<h3>Retroalimentacion <?php echo $questions[0]['FormType']['name']; ?></h3><br>
<?php echo $this->Form->create('Answer'); ?>
<table class="table table-bordered" id="tabla" width="100%" cellspacing="0">
<tr>
<td colspan="3">Ministerio</td><td colspan="3"></td></tr>
	<?php foreach($questions as $count => $question): ?>
		<?php 
			$commitmentId = $commitment['Commitment'][0]['id'];

			$id = $this->requestAction('/answers/get_value/' . $question['Question']['id'] . '/' . $commitmentId . '/NULL/' . $ministryId . '/id');
			$value = $this->requestAction('/answers/get_value/' . $question['Question']['id'] . '/' . $commitmentId . '/NULL/' . $ministryId . '/name');	
		?>
		<?php if(($question['QuestionType']['name'] == 'table') OR ($question['QuestionType']['name'] == 'table option')): ?>
			<?php $data = explode('/', $question['Question']['name']); ?>
			<tr>
				<?php foreach($data as $name): ?>
					<?php if($count == 0):?>
						<th><?php echo $name; ?></th>
					<?php else: ?>
						<td><?php echo $name; ?></td>
					<?php endif; ?>
				<?php endforeach; ?>
				<?php if($count == 0):?>
					<th><?php echo __('Respuesta'); ?></th>
				<?php else: ?>
					<td nowrap>
						<?php

							echo $this->Form->hidden($count.'.id', array('label' => false, 'class' => 'form-control', 'type' => 'text', 'value' => $id));
							echo $this->Form->hidden($count.'.commitment_id', array('label' => false, 'value' => $commitmentId, 'class' => 'form-control', 'type' => 'text'));
							echo $this->Form->hidden($count.'.question_id', array('label' => false, 'value' => $question['Question']['id'], 'class' => 'form-control', 'type' => 'text'));
							echo $this->Form->hidden($count.'.ministry_id', array('label' => false, 'value' => $ministryId, 'class' => 'form-control', 'type' => 'text'));

							if($question['QuestionType']['name'] == 'table option'):
								$values = explode('/', $question['QuestionType']['options']);
								$options = null;
								foreach($values as $option):
									$options[$option] = $option;
								endforeach;
								echo $this->Form->input($count.'.name', array('label' => false, 'options' => $options, 'empty' => __('Seleccione una opción ...'), 'class' => 'form-control', 'default' => $value));
							else:
								echo $this->Form->input($count.'.name', array('label' => false, 'options' => array(__('Si') => __('Si'), __('No') => __('No')), 'empty' => __('Seleccione una opción ...'), 'class' => 'form-control', 'default' => $value));
							endif;
						?>
					</td>
				<?php endif; ?>
			</tr>
		<?php else:?>
			<tr>
				<td colspan="3"><?php echo $question['Question']['name']; ?></td>
				<td colspan="2">
					<?php

						echo $this->Form->hidden($count.'.id', array('label' => false, 'class' => 'form-control', 'type' => 'text', 'value' => $id));
						echo $this->Form->hidden($count.'.commitment_id', array('label' => false, 'value' => $commitmentId, 'class' => 'form-control', 'type' => 'text'));
						echo $this->Form->hidden($count.'.question_id', array('label' => false, 'value' => $question['Question']['id'], 'class' => 'form-control', 'type' => 'text'));
						echo $this->Form->hidden($count.'.ministry_id', array('label' => false, 'value' => $ministryId, 'class' => 'form-control', 'type' => 'text'));

						if($question['QuestionType']['name'] == 'option'):
							echo $this->Form->input($count.'.name', array('label' => false, 'options' => array(__('Si') => __('Si'), __('No') => __('No')), 'empty' => __('Seleccione una opción ...'), 'class' => 'form-control', 'default' => $value));
						elseif($question['QuestionType']['name'] == 'int'):
							echo $this->Form->input($count.'.name', array('label' => false, 'value' => $countRow, 'class' => 'form-control', 'disabled'));
						else:
							echo $this->Form->input($count.'.name', array('label' => false, 'type' => $question['QuestionType']['name'],'maxlength'=>$question['QuestionType']['limit'] ,'limit' => $question['QuestionType']['limit'], 'class' => 'form-control', 'value' => $value));
						endif;
					?>
				</td>
			</tr>
		<?php endif; ?>
	<?php endforeach; ?>
</table>
<?php echo $this->Form->end(__('Guardar')); ?>

<script>
	function SummerizeTable(table) {
		$(table).each(function() {
			$(table).find('td').each(function() {
				var $this = $(this);
				var col = $this.index();
				var html = $this.html();
				var row = $(this).parent()[0].rowIndex;
				var span = 1;
				var cell_above = $($this.parent().prev().children()[col]);

				if(col === 0){
					// look for cells one above another with the same text
					while (cell_above.html() === html) { // if the text is the same
						span += 1; // increase the span
						cell_above_old = cell_above; // store this cell
						cell_above = $(cell_above.parent().prev().children()[col]); // and go to the next cell above
					}

					// if there are at least two columns with the same value, 
					// set a new span to the first and hide the other
					if (span > 1) {
						// console.log(span);
						$(cell_above_old).attr('rowspan', span);
						$this.hide();
					}
				}
					
			});
		});
	}

	$( document ).ready(function() {
        SummerizeTable('#tabla');
    });
</script>
