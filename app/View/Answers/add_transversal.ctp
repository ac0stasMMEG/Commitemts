<div class="answers form">
<?php echo $this->Form->create('Answer'); ?>
	<fieldset>
		<legend><?php echo __('Ministerial Transversal Gender Commitments ').$basePeriod.'-'.($basePeriod + 3); ?></legend>
		<table>
			<?php foreach($commitments as $commitment):?>
				<tr>
					<th><?php echo __('N°'); ?></th>
					<th><?php echo $commitment['Category']['name']; ?></th>
					<?php foreach($questions as $question): ?>
						<th><?php echo $question['Question']['name']; ?></th>
					<?php endforeach; ?>
				</tr>
				<?php foreach($commitment['Commitment'] as $data):?>
					<tr>
						<td><?php echo $data['order']; ?></td>
						<td><?php echo $data['name']; ?></td>
						<?php foreach($questions as $question): ?>
							<td>
								<table>
									<?php $year = $basePeriod;?>
									<?php for($i=0;$i<4;$i++):?>
										<tr>
											<td>
												<?php
												
													echo $this->Form->hidden('person_id');
													echo $this->Form->hidden('commitment_id');
													echo $this->Form->hidden('question_id');

													if($question['Question']['order'] == 1):
														echo $this->Form->input('name', array('label' => false, 'style' => 'width:100px', 'value' => $year++));
													else:
														echo $this->Form->input('name', array('label' => false, 'style' => 'width:100px'));
													endif;
												?>
											</td>
										</tr>
									<?php endfor; ?>
								</table>
							</td>
						<?php endforeach; ?>
					</tr>
				<?php endforeach; ?>
			<?php endforeach; ?>
		</table>
	</fieldset>
<?php echo $this->Form->end(__('Submit')); ?>
</div>
<div class="actions">
	<h3><?php echo __('Actions'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__('Sectorial'), array('action' => 'add_sectoral')); ?></li>
	</ul>
</div>
