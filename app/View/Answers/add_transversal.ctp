<div class="answers">
	<?php echo $this->Form->create('Answer'); ?>
	<fieldset>
		<legend><?php echo __('Ministerial Transversal Gender Commitments '); ?></legend>
		<?php echo __('Commitment: ').$commitment['Commitment']['name']; ?><br><br>
		<table class="table table-bordered" width="100%" cellspacing="0">
			<?php $count = 0; ?>
			<?php for($year=$periodStart;$year<=$periodEnd;$year++):?>
				<tr>
					<td colspan="2">
						<h3><?php echo __('Period ').' '.$year; ?></h3>
					</td>
				</tr>
				<?php foreach($questions as $question): ?>
					<tr>
						<td style="width:30%"><?php echo h($question['Question']['name']); ?></td>
						<td>
							<?php							
								$id = $this->requestAction('/answers/get_value/'.$question['Question']['id'].'/'.$commitmentId.'/'.$year.'/'.$ministryId.'/id');
								$value = $this->requestAction('/answers/get_value/'.$question['Question']['id'].'/'.$commitmentId.'/'.$year.'/'.$ministryId.'/name');

								echo $this->Form->hidden($count.'.id', array('value' => $id));							
								echo $this->Form->hidden($count.'.commitment_id', array('value' => $commitmentId));
								echo $this->Form->hidden($count.'.question_id', array('value' => $question['Question']['id']));
								echo $this->Form->hidden($count.'.ministry_id', array('value' => $ministryId));
								echo $this->Form->hidden($count.'.period', array('value' => $year));

								if($question['Question']['order'] == 1):
									echo $this->Form->input($count.'.name', array('label' => false, 'value' => $year, 'type' => $question['Question']['QuestionType']['name']));
								else:
									if($question['Question']['QuestionType']['name'] == 'option'):
										$data = explode("/", $question['Question']['QuestionType']['options']);

										foreach($data as $name):
											$options[$name] = $name;
										endforeach;

										echo $this->Form->input($count.'.name', array('label' => false, 'options' => $options, 'empty' => __('Select an option ...'), 'default' => $value));
									else:
										echo $this->Form->input($count.'.name', array('label' => false, 'type' => $question['Question']['QuestionType']['name'], 'value' => $value));
									endif;
								endif;

								$count++;	
							?>
						</td>
					</tr>
				<?php endforeach; ?>
			<?php endfor; ?>
		</table>	
	</fieldset>
	<?php echo $this->Form->end(__('Submit')); ?>
</div>
