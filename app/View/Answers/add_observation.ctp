<h3>
	<?php //Observaciones ministra Ministerio de la Mujer
	if($groupId == 4):
		echo __('Compromisos ');
		($commitment['Category']['parent_id']) ? __('Sectoriales') : $commitment['Category']['name'] ; 
	elseif($groupId == 5):
		echo __('Observaciones Jefatura DPI Ministerio de la Mujer ');
		elseif($groupId == 6):
			echo __('Observaciones ministra Ministerio de la Mujer ');
		endif;
	?>
</h3><br>

<?php if($groupId == 4): //Sectorialista ?>
	<?php echo $this->Form->create('Answer'); ?>
	<table class="table table-bordered" width="100%" cellspacing="0">
		<tr>
			<th colspan="2"><h3><?php echo __('Observación'); ?></h3></th>
		</tr>
		<tr>
			<td><?php echo __('Jefatura DPI'); ?></td>
			<td><?php echo $nameDPI['Person']['name'].' '.$nameDPI['Person']['lastname']; ?></td>
		</tr>
		<tr>
			<td><?php echo __('Observación'); ?></td>
			<td><?php echo $obsDPI; ?></td>
		</tr>
		<tr>
			<th colspan="2"><h3><?php echo __('Observación'); ?></h3></th>
		</tr>
		<tr>
			<td><?php echo __('Ministra'); ?></td>
			<td><?php echo $nameMinister['Person']['name'].' '.$nameMinister['Person']['lastname']; ?></td>
		</tr>
		<tr>
			<td><?php echo __('Observación'); ?></td>
			<td><?php echo $obsMinister; ?></td>
		</tr>
		<tr>
			<th><h3><?php echo __('Análisis'); ?></h3></th>
		</tr>
		<tr>
			<td><?php echo __('Sectorialista'); ?></td>
			<td><?php echo $name; ?></td>
		</tr>
		<tr>
			<?php foreach($questions as $count => $question): ?>
				<?php 
					$id = $this->requestAction('/answers/get_value/' . $question['Question']['id'] . '/' . $commitmentId . '/NULL/' . $ministryId . '/id');
					$value = $this->requestAction('/answers/get_value/' . $question['Question']['id'] . '/' . $commitmentId . '/NULL/' . $ministryId . '/name');	
				?>
				<td><?php echo $question['Question']['name']; ?></td>
				<td>
					<?php

						echo $this->Form->hidden($count.'.id', array('label' => false, 'class' => 'form-control', 'type' => 'text', 'value' => $id));
						echo $this->Form->hidden($count.'.commitment_id', array('label' => false, 'value' => $commitmentId, 'class' => 'form-control', 'type' => 'text'));
						echo $this->Form->hidden($count.'.question_id', array('label' => false, 'value' => $question['Question']['id'], 'class' => 'form-control', 'type' => 'text'));
						echo $this->Form->hidden($count.'.ministry_id', array('label' => false, 'value' => $ministryId, 'class' => 'form-control', 'type' => 'text'));

						echo $this->Form->input($count.'.name', array('label' => false, 'type' => $question['QuestionType']['name'], 'limit' => $question['QuestionType']['limit'], 'class' => 'form-control', 'value' => $value));
					?>
				</td>
			<?php endforeach; ?>
		</tr>
	</table>
	<?php echo $this->Form->end(__('Guardar')); ?>
<?php else: ?>
	<?php echo $this->Form->create('Answer'); ?>
	<table class="table table-bordered" width="100%" cellspacing="0">
		<?php foreach($questions as $count => $question): ?>
			<?php 
				$id = $this->requestAction('/answers/get_value/' . $question['Question']['id'] . '/' . $commitmentId . '/NULL/' . $ministryId . '/id');
				$value = $this->requestAction('/answers/get_value/' . $question['Question']['id'] . '/' . $commitmentId . '/NULL/' . $ministryId . '/name');	
			?>
				<tr>
					<td colspan="3"><?php echo $question['Question']['name']; ?></td>
					<td colspan="2">
						<?php

							echo $this->Form->hidden($count.'.id', array('label' => false, 'class' => 'form-control', 'type' => 'text', 'value' => $id));
							echo $this->Form->hidden($count.'.commitment_id', array('label' => false, 'value' => $commitmentId, 'class' => 'form-control', 'type' => 'text'));
							echo $this->Form->hidden($count.'.question_id', array('label' => false, 'value' => $question['Question']['id'], 'class' => 'form-control', 'type' => 'text'));
							echo $this->Form->hidden($count.'.ministry_id', array('label' => false, 'value' => $ministryId, 'class' => 'form-control', 'type' => 'text'));

							echo $this->Form->input($count.'.name', array('label' => false, 'type' => $question['QuestionType']['name'], 'limit' => $question['QuestionType']['limit'], 'class' => 'form-control', 'value' => $value));
						?>
					</td>
				</tr>
		<?php endforeach; ?>
	</table>
	<?php echo $this->Form->end(__('Guardar')); ?>
<?php endif; ?>
