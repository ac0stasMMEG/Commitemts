<div class="answers">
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
			<td><?php echo $this->Session->read('Auth.User.Person.name').' '.$this->Session->read('Auth.User.Person.lastname') ?></td>
		</tr>
		<tr>
			<th><?php echo __('Compromiso'); ?></th>
			<td><?php echo $commitment['Commitment']['name']; ?></td>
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
			<td>
				<a target="_blank" href="<?php echo $this->Html->url('/files/'.$attach['Attachment']['id'].'/'.$attach['Attachment']['name']); ?>"><button type="button" class="btn btn-info" ><?php echo $attach['Attachment']['name']; ?></button></a>
			</td>
			<td>
				<?php echo __('<b>Descripción: </b>').$attach['Attachment']['description']; ?>
			</td>
		</tr>
	</table>
</div>