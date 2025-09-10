<h3>
	<?php 
		echo __('Minuta Compromisos Transversales y Sectoriales.');
	?>
</h3><br>
<table class="table table-bordered" width="100%" cellspacing="0">
	<?php foreach($questions as $count => $question): ?>
		<?php
			$value = $this->requestAction('/answers/get_value/' . $question['Question']['id'] . '/NULL/'.$period.'/'. $ministryId . '/name');	
		?>
			<tr>
				<td><?php echo $question['Question']['name']; ?></td>
				<td><?php echo $value; ?></td>
			</tr>
	<?php endforeach; ?>
	<tr>
		<td><?php echo __('Adjuntar'); ?></td>
		<td>
			<a target="_blank" href="<?php echo $this->Html->url('/files/'.$attach['Attachment']['id'].'/'.$attach['Attachment']['name']); ?>"><button type="button" class="btn btn-info" ><?php echo __('Ver Adjunto'); ?></button></a>
		</td>
	</tr>	
	<tr>
		<td><?php echo __('Descripción'); ?></td>
		<td><?php echo $attach['Attachment']['description']; ?></td>
	</tr>
</table>
<?php echo $this->Html->link(__('Volver'), array('controller' => 'commitments', 'action' => 'index_sectorialist_implementation', $period, $phase, $ministryId), array('class' => 'btn btn-warning')); ?> 
