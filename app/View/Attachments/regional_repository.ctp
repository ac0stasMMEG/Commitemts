<style>
	.btn-guardar {
		background-color: #28a745;
		/* Color verde */
		color: white;
		border: none;
		padding: 10px 15px;
		border-radius: 5px;
		font-size: 16px;
		cursor: pointer;
		transition: background-color 0.3s ease;
	}

	.btn-guardar:hover {
		background-color: #218838;
		/* Un verde más oscuro al pasar el mouse */
	}
</style>

<div class="attachments form">

	<!-- 🔹 Mostrar Nombre de la Región y Período -->
	<?php if (!empty($regionName)): ?>
		<h4><?php echo __('') . h($regionName) . ' - ' . __('Período ') . h($period); ?></h4>
	<?php endif; ?>

	<?php //echo $this->Form->create('Answer', array('type' => 'file')); 
	echo $this->Form->create('Data', array('type' => 'file'));?>

	<fieldset>
		<legend><?php echo __('Adjuntar Archivo'); ?></legend>

		<table class="table table-bordered" width="100%" cellspacing="0">
			<tr>
				<td><?php echo __('Adjuntar'); ?></td>
				<td>
					<?php
					echo $this->Form->input('Data.file', array(
						'label' => false,
						'type' => 'file'
					));
					?>
				</td>
				<td>
					<?php
					echo $this->Form->input('Data.file.description', array(
						'label' => false,
						'type' => 'textarea',
						'cols' => 75,
						'placeholder' => __('Ingrese una descripción...')
					));
					?>
				</td>
			</tr>
		</table>

		<!-- Campo oculto para el período de reporte -->
		<?php
		echo $this->Form->hidden('Data.file.reporting_period', array(
			'value' => $period, // Se asume que $period ya está definido en el controlador
			'type' => 'text'
		));
		?>

	</fieldset>

	<?php echo $this->Form->end(__('Guardar'), array('class' => 'btn-guardar')); ?>

	<h3><?php echo __('Historial de Documentos'); ?></h3>

	<table class="table table-striped table-bordered">
		<thead>
			<tr>
				<th><?php echo __('Número'); ?></th>
				<th><?php echo __('Nombre'); ?></th>
				<th><?php echo __('Descripción'); ?></th>
				<th><?php echo __('Período'); ?></th> <!-- 🔹 Nueva columna Período -->
				<th><?php echo __('Acciones'); ?></th>
			</tr>
		</thead>
		<tbody>
			<?php if (!empty($documents)): ?>
				<?php foreach ($documents as $index => $attachment): ?>
					<tr>
						<td><?php echo $index + 1; ?></td>
						<td><?php echo h($attachment['Attachment']['name']); ?></td>
						<td><?php echo h($attachment['Attachment']['description']); ?></td>
						<td><?php echo h($attachment['Attachment']['reporting_period']); ?></td>
						<!-- 🔹 Nueva columna Período -->
						<td class="actions">
							<?php
							/*echo $this->Html->link(
								__('View'),
								array('action' => 'view', $attachment['Attachment']['id']),
								array('class' => 'btn btn-primary')
							);
							echo ' ';
							echo $this->Html->link(
								__('Edit'),
								array('action' => 'edit', $attachment['Attachment']['id']),
								array('class' => 'btn btn-warning')
							);
							echo ' ';*/
							echo $this->Form->postLink(
								__('Eliminar'),
								array('action' => 'delete', $attachment['Attachment']['id']),
								array(
									'class' => 'btn btn-danger',
									'confirm' => __('¿Estás seguro de que deseas eliminar el archivo "%s"?', $attachment['Attachment']['name'])
								)
							);
							echo ' ';
							?>
							<a target="_blank"
								href="<?php echo $this->Html->url('/files_regional/' . $attachment['Attachment']['id'] . '/' . $attachment['Attachment']['name']); ?>">
								<button type="button" class="btn btn-info"><?php echo __('Ver Adjunto'); ?></button>
							</a>
						</td>
					</tr>
				<?php endforeach; ?>
			<?php else: ?>
				<tr>
					<td colspan="5" class="text-center"><?php echo __('Sin información cargada'); ?></td>
				</tr>
			<?php endif; ?>
		</tbody>
	</table>

</div>