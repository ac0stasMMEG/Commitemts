<h3>
	<?php
		echo __('Minuta Reporte final Compromisos Transversales y Sectoriales ');
		echo $period;
	?>
</h3><br>
<table>
	<?php foreach ($questions as $count => $question) : ?>
		<?php
			$value = $this->requestAction('/answers/get_value/' . $question['Question']['id'] .'/NULL/' . $period . '/'. $ministryId . '/name');
		?>
		<tr>
			<td><?php echo $question['Question']['name']; ?></td>
			<td>
				<?php echo $value; ?>
			</td>
		</tr>
	<?php endforeach; ?>
	<?php if (!empty($attach)) : ?>
		<tr>
			<td><?php echo __('Archivo Adjunto'); ?></td>
			<td>
				<a href="<?php echo Router::url('/files/' . $attach['Attachment']['id'] . '/' . $attach['Attachment']['name'], true); ?>"><?php echo __('Ver Adjunto'); ?></a>
			</td>
		</tr>
		<tr>
			<td><?php echo __('Descripción Archivo Adjunto'); ?></td>
			<td><?php echo $attach['Attachment']['description']; ?></td>
		</tr>
	<?php else : ?>
		<tr>
			<td><?php echo __('Archivo Adjunto'); ?></td>
			<td><?php echo __('Sin Información...'); ?></td>
		</tr>
		<tr>
			<td><?php echo __('Descripción Archivo Adjunto'); ?></td>
			<td><?php echo __('Sin Información...'); ?></td>
		</tr>
	<?php endif; ?>
</table>