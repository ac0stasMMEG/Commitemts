<h3>
	<?php 
		echo __(' Ver Observaciones/Recomendaciones y Nudos Críticos de Reportes Compromisos ');
		echo ($type == 1) ? __('Transversales') : __('Sectoriales') ; 
	?>
</h3><br>
	<table class="table table-bordered" width="100%" cellspacing="0">
		<?php foreach($questions as $count => $question): ?>
			<?php
				$value = $this->requestAction('/answers/get_value/' . $question['Question']['id'] . '/' . $commitmentId .'/'.$period.'/'. $ministryId . '/name');	
			?>
				<tr>
					<td><?php echo $question['Question']['name']; ?></td>
					<td><?php echo $value; ?></td>
				</tr>
		<?php endforeach; ?>
		<tr>
			<td><?php echo __('Adjuntar'); ?></td>
			<td>
				<?php if(!empty($attach['Attachment'])): ?>
					<a target="_blank" href="<?php echo $this->Html->url('/files/'.$attach['Attachment']['id'].'/'.$attach['Attachment']['name']); ?>"><button type="button" class="btn btn-info" ><?php echo __('Ver Adjunto'); ?></button></a>
				<?php else: ?>
					<?php echo __('Sin información.'); ?>
				<?php endif; ?>
			</td>
		</tr>	
		<tr>
			<td><?php echo __('Descripción'); ?></td>
			<td>
				<?php 
					if(!empty($attach['Attachment'])):
						echo $attach['Attachment']['description']; 
					else:
						echo __('Sin información.');
					endif;
				?>
			</td>
		</tr>
	</table>
	<?php //debug($this->Session->read('Auth.User.Group.id'));
		if($this->Session->read('Auth.User.Group.id') == 2):
			echo $this->Html->link(__('Volver'), array('controller' => 'commitments', 'action' => 'index_sectoral_implementation', $period, $phase), array('class' => 'btn btn-warning')); 
		else:
			echo $this->Html->link(__('Volver'), array('controller' => 'commitments', 'action' => 'index_sectorialist_implementation', $period, $phase, $ministryId), array('class' => 'btn btn-warning')); 
		endif;
	?>
