<h3><?php echo __('Reporte'); ?></h3>
<table>
	<tr>
		<th><?php echo __('Ministerio'); ?></th>
		<td><?php echo $ministryName; ?></td>
	</tr>
	<tr>
		<th><?php echo __('Sectorialista'); ?></th>
		<td><?php echo $sectorialist['Person']['name'] . ' ' . $sectorialist['Person']['lastname']; ?></td>
	</tr>
	<tr>
		<th><?php echo __('Asesora Ministerial de Género'); ?></th>
		<td><?php echo $advisor['Person']['name'] . ' ' . $advisor['Person']['lastname']; ?></td>
	</tr>
	<tr>
		<th><?php echo __('Periodo'); ?></th>
		<td><?php echo $year; ?></td>
	</tr>
</table>
<br>
<h3><?php echo __('Compromisos Transversales.'); ?></h3>
<?php foreach ($transversalCommitments  as $commitment) : ?>
	<table>
		<tr>
			<th><?php echo __('Compromiso'); ?></th>
		</tr>
		<tr>
			<td>
				<p class="contenido"><?php echo h($commitment['Commitment']['name']); ?> </p>
			</td>
		</tr>
	</table>
	<table>
		<tr>
			<th><?php echo __('Pregunta'); ?></th>
			<th><?php echo __('Respuesta'); ?></th>
		</tr>
		<?php foreach ($questionsTransversal as $question) : ?>
			<tr>
				<td><b><?php echo h($question['Question']['name']); ?></b></td>
				<td>
					<?php
					$value = $this->requestAction('/answers/get_value/' . $question['Question']['id'] . '/' . $commitment['Commitment']['id'] . '/' . $year . '/' . $ministryId . '/name');

					echo $value;
					?>
				</td>
			</tr>
		<?php endforeach; ?>
	</table>
<?php endforeach; ?>
<br><br>
<h3><?php echo __('Compromisos Sectoriales.'); ?></h3>
<?php foreach ($sectoralCommitments  as $commitment) : ?>
	<table>
		<tr>
			<th><?php echo __('Sub-Tipo'); ?></th>
			<th><?php echo __('Compromiso'); ?></th>
		</tr>
		<tr>
			<td>
				<p class="contenido"><?php echo h($commitment['Category']['name']); ?></p>
			</td>
			<td>
				<p class="contenido"><?php echo h($commitment['Commitment']['name']); ?> </p>
			</td>
		</tr>
	</table>
	<table>
		<tr>
			<th><?php echo __('Pregunta'); ?></th>
			<th><?php echo __('Respuesta'); ?></th>
		</tr>
		<?php foreach ($questionsSectoral as $question) : ?>
			<tr>
				<td><b><?php echo h($question['Question']['name']); ?></b></td>
				<td>
					<?php
					$value = $this->requestAction('/answers/get_value/' . $question['Question']['id'] . '/' . $commitment['Commitment']['id'] . '/' . $year . '/' . $ministryId . '/name');

					echo $value;
					?>
				</td>
			</tr>
		<?php endforeach; ?>
	</table>
<?php endforeach; ?>