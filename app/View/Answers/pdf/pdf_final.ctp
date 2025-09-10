<style>
    hr {
        page-break-before: always;
        border: 0;
        margin: 0;
        padding: 0;
    }
</style>

<h3><?php echo __('Reportes Finales Compromisos Ministeriales de Género ').$period; ?></h3><br>

<h3><?php echo __('Compromisos Transversales ') . '(' . count($transversalCommitments) . ')'; ?></h3>

<?php foreach ($transversalCommitments  as $num => $commitment) : ?>

	<h5><?php echo ++$num.') '.$commitment['Commitment']['name']; ?></h5><br><br>

	<table width="100%" cellspacing="0">
		<tr>
			<th><?php echo __('Pregunta'); ?></th>
			<th><?php echo __('Respuesta'); ?></th>
		</tr>
		<?php foreach ($questions as $count => $question) : ?>
			<?php
				$value = $this->requestAction('/answers/get_value/' . $question['Question']['id'] . '/'.$commitment['Commitment']['id'].'/' . $period . '/'. $ministryId . '/name');
			?>
			<tr>
				<td style="width:40%"><?php echo $question['Question']['name']; ?></td>
				<td>
					<?php echo $value; ?>
				</td>
			</tr>
		<?php endforeach; ?>
	</table>
<?php endforeach; ?>

<hr>

<h3><?php echo __('Compromisos Sectoriales ') . '(' . count($sectoralCommitments) . ')'; ?></h3>

<?php foreach ($sectoralCommitments as $num => $commitment) : ?>

		<h5><?php echo ++$num.') '.$commitment['Category']['name'].' - '.$commitment['Commitment']['name']; ?></h5><br><br>

		<table width="100%" cellspacing="0">
			<tr>
				<th><?php echo __('Pregunta'); ?></th>
				<th><?php echo __('Respuesta'); ?></th>
			</tr>
			<?php foreach ($questions as $count => $question) : ?>
				<?php
					$value = $this->requestAction('/answers/get_value/' . $question['Question']['id'] . '/'.$commitment['Commitment']['id'].'/' . $period . '/'. $ministryId . '/name');
				?>
				<tr>
					<td style="width:40%"><?php echo $question['Question']['name']; ?></td>
					<td>
						<?php echo $value; ?>
					</td>
				</tr>
			<?php endforeach; ?>
		</table>
<?php endforeach; ?>