<h3>
	<?php
		echo __('Minuta Reporte final Compromisos Transversales y Sectoriales ');
		echo $period;
	?>
</h3><br>
<table class="table table-bordered" width="100%" cellspacing="0">
	<?php foreach ($questions as $count => $question) : ?>
		<?php
			$value = $this->requestAction('/answers/get_value/' . $question['Question']['id'] .'/NULL/' . $period . '/'. $ministryId . '/name');
		?>
		<tr>
			<td><?php echo $question['Question']['name']; ?></td>
			<td colspan="2">
				<?php echo $value; ?>
			</td>
		</tr>
	<?php endforeach; ?>
	<?php if (!empty($attach)) : ?>
		<tr>
			<td><?php echo __('Archivo Adjunto'); ?></td>
			<td>
				<a target="_blank" href="<?php echo $this->Html->url('/files/' . $attach['Attachment']['id'] . '/' . $attach['Attachment']['name']); ?>"><button type="button" class="btn btn-info"><?php echo __('Ver Adjunto'); ?></button></a>
			</td>
			<td><?php echo __('<b>Descripción: </b>') . $attach['Attachment']['description']; ?></td>
		</tr>
	<?php else : ?>
		<tr>
			<td><?php echo __('Archivo Adjunto'); ?></td>
			<td><?php echo __('Sin Información...'); ?></td>
		</tr>
	<?php endif; ?>
</table>
<?php debug($this->Session->read('Auth.User.Group.id'));

	if($this->Session->read('Auth.User.Group.id') == 7):
		echo $this->Html->link(__('Volver'), array('controller' => 'commitments', 'action' => 'index_minister_sector_evaluation', $period), array('class' => 'btn btn-warning'));
	elseif($this->Session->read('Auth.User.Group.id') == 4):
			echo $this->Html->link(__('Volver'), array('controller' => 'commitments', 'action' => 'index_sectorialist_evaluation', $ministryId), array('class' => 'btn btn-warning'));
	else:
		echo $this->Html->link(__('Volver'), array('controller' => 'commitments', 'action' => 'index_sectoral_evaluation', $period), array('class' => 'btn btn-warning'));
	endif;

?>