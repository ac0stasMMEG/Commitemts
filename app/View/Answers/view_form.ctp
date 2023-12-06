<h3><?php echo $questions[0]['FormType']['name']; ?></h3><br>
<table class="table table-bordered" width="100%" cellspacing="0">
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
					<td nowrap><?php echo $value; ?></td>
				<?php endif; ?>
			</tr>
		<?php else:?>
			<tr>
				<td colspan="3"><?php echo $question['Question']['name']; ?></td>
				<td colspan="2"><?php echo $value; ?></td>
			</tr>
		<?php endif; ?>
	<?php endforeach; ?>
</table>
<?php echo $this->Html->link(__('Volver'), array('controller' => 'commitments', 'action' => 'index_sectoral'), array('class' => 'btn btn-warning')); ?>
