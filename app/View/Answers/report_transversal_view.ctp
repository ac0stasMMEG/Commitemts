<div class="answers">
	<?php echo $this->Form->create('Answer', array('type' => 'file')); ?>
	<legend><?php echo __('Reporte Compromisos ').$commitment['Category']['name']; ?></legend><br>
	<table class="table table-bordered" cellspacing="0">
		<tr>
			<th><?php echo __('Ministerio'); ?></th>
			<td><?php echo $ministryName; ?></td>
		</tr>
		<tr>
			<th><?php echo __('Sectorialista'); ?></th>
			<td><?php echo $sectorialist['Person']['name'].' '.$sectorialist['Person']['lastname']; ?></td>
		</tr>
		<tr>
			<th><?php echo __('Asesora Ministerial de Género'); ?></th>
			<td><?php echo !empty($advisor) ? $advisor['Person']['name'].' '.$advisor['Person']['lastname'] : $this->Session->read('Auth.User.Person.name').' '.$this->Session->read('Auth.User.Person.lastname') ?></td>
		</tr>
		<tr>
			<th><?php echo __('Compromiso'); ?></th>
			<td><?php echo $commitment['Commitment']['name']; ?></td>
		</tr>
		<tr>
			<th><?php echo __('Periodo '.$year); ?></th>
			<td><?php echo $this->Html->link(__('Ver Detalle'), array(), array('class' => 'btn btn-success', 'data-bs-toggle' => 'modal',  'data-bs-target' => '#year')); ?></td>
		</tr>
	</table><br>
	<?php $count = 0; ?>
	<table class="table table-bordered" cellspacing="0">
		<?php foreach ($questions as $question) : ?>
			<tr>
				<td style="width:30%"><b><label><?php echo h($question['Question']['name']); ?></label></b></td>
				<td colspan="2">
					<?php
						$value = $this->requestAction('/answers/get_value/' . $question['Question']['id'] . '/' . $commitmentId . '/' . $year . '/' . $ministryId . '/name');

						echo $value;
					?>
				</td>
			</tr>
		<?php endforeach; ?>
		<tr>
			<th><?php echo __('Adjuntar Archivo'); ?></th>
			<?php if($attach['Attachment']['id']): ?>
				<td>
					<a target="_blank" href="<?php echo $this->Html->url('/files/'.$attach['Attachment']['id'].'/'.$attach['Attachment']['name']); ?>"><button type="button" class="btn btn-info" ><?php echo $attach['Attachment']['name']; ?></button></a>
				</td>
				<td>
					<?php echo __('<b>Descripción: </b>').$attach['Attachment']['description']; ?>
				</td>
			<?php else: ?>
				<td colspan="2">
					<?php echo __('Sin Información...'); ?>
				</td>
			<?php endif; ?>	
		</tr>
	</table>
	<?php
		/*if($this->Session->read('Auth.User.group_id') == 4):
			echo $this->Html->link(__('Volver'), array('controller' => 'commitments', 'action' => 'index_sectorialist_implementation', $year, $phase, $ministryId), array('class' => 'btn btn-warning')); 
		else:
			echo $this->Html->link(__('Volver'), array('controller' => 'commitments', 'action' => 'index_sectoral_implementation', $year, $phase), array('class' => 'btn btn-warning')); 
		endif;*/

		echo $this->Html->link(__('Volver'), $this->request->referer(), array('class' => 'btn btn-warning'));
		
	?>
</div><br>
<div class="modal fade" id="year" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog modal-xl" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title"><?php echo __('Periodo ').$year; ?></h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
				</button>
			</div>
			<div class="modal-body">
				<?php
					echo $this->requestAction('/answers/view_period_html/'.$commitmentId.'/'.$ministryId.'/'.$year);
				?>
			</div>
			<div class="modal-footer">
			</div>
		</div>
	</div>
</div>
<?php echo $this->Html->script('bootstrap.js'); ?>