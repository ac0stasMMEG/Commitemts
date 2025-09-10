<h3>
	<?php 
		echo __('Compromisos ');
		echo ($commitment['Category']['parent_id']) ? __('Sectoriales') : $commitment['Category']['name'] ; 
	?>
</h3><br>
<table class="table table-bordered" width="100%" cellspacing="0">
	<tr>
		<th colspan=2><h3><?php echo __('Anáslisis'); ?></h3></th>
	</tr>
	<tr>
		<th><?php echo __('Sectorialista'); ?></th>
		<td><?php echo $name; ?></td>
	</tr>
	<tr>
		<?php foreach($questions as $count => $question): ?>
			<?php 
				$id = $this->requestAction('/answers/get_value/' . $question['Question']['id'] . '/' . $commitmentId . '/NULL/' . $ministryId . '/id');
				$value = $this->requestAction('/answers/get_value/' . $question['Question']['id'] . '/' . $commitmentId . '/NULL/' . $ministryId . '/name');	
			?>
			<th><?php echo $question['Question']['name']; ?></th>
			<td>
				<?php

					echo $value;
				?>
			</td>
		<?php endforeach; ?>
	</tr>
</table>
<?php echo $this->Html->link(__('Volver'), array('controller' => 'commitments', 'action' => 'index_sectoral'), array('class' => 'btn btn-warning')); ?>
