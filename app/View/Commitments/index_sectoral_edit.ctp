<div style="text-align: center;">
	<?php echo $this->Form->create('Data', array('role' => 'form')); ?>
	<?php echo $this->Form->input('ministry_id', array('class' => 'form-control', 'label' => false, 'empty' => __('Seleccione un Sector ...'), 'label' => false, 'default' => $ministryId, 'before' => __('Sector:'))); ?>
	<?php echo $this->Form->end(); ?>
</div><br>
<div class="row">
	<div class="col-xl-2 col-lg-5">
		<h3><?php echo __('Acciones'); ?></h3>
		<?php echo ($ministryId) ? $this->Html->link(__('Nuevo Compromiso Sectorial'), array('action' => 'add_sectoral', $ministryId), array('class' => 'btn btn-success btn-block')) : NULL; ?>
	</div>
	<div class="col-xl-10 col-lg-7">
		<h3><?php echo __('Compromisos Sectoriales'); ?></h3><br>
		<table class="table table-bordered" id="dataTable" cellpadding="0" cellspacing="0">
			<thead>
				<tr>
					<th><?php echo __('Tipo'); ?></th>
					<th><?php echo __('SubTipo'); ?></th>
					<th><?php echo __('Nombre'); ?></th>
					<th><?php echo __('Orden'); ?></th>
					<th class="actions"><?php echo __('Actions'); ?></th>
					<th class="actions"><?php echo __('Acciones Formulación'); ?></th>
					<th class="actions"><?php echo __('Acciones Implementación'); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($commitments as $commitment) : ?>
					<tr>
						<td><?php echo __('Sectorial'); ?></td>
						<td>
							<?php echo $this->Html->link($commitment['Category']['name'], array('controller' => 'categories', 'action' => 'view', $commitment['Category']['id'])); ?>
						</td>
						<td><?php echo h($commitment['Commitment']['name']); ?>&nbsp;</td>
						<td><?php echo h($commitment['Commitment']['order']); ?>&nbsp;</td>
						<td class="actions" nowrap>
							<?php echo $this->Html->link(__('Edit'), array('action' => 'edit_sectoral', $commitment['Commitment']['id'], $ministryId), array('class' => 'btn btn-info')); ?>
						</td>
						<td nowrap>
							<?php echo $this->Html->link(__('Periodos'), array('controller' => 'answers', 'action' => 'add_sectoral', $commitment['Commitment']['id'], $ministryId), array('class' => 'btn btn-success')); ?>
						</td>
						<td nowrap>
							<?php echo $this->Html->link(__('1er Reporte'), array('controller' => 'answers', 'action' => 'report_sectoral_admin', $ministryId, $commitment['Commitment']['id'], $firstReportPeriod, 1), array('class' => 'btn btn-warning')); ?>
							<?php echo $this->Html->link(__('2do Reporte'), array('controller' => 'answers', 'action' => 'report_sectoral_admin', $ministryId, $commitment['Commitment']['id'], $secondReportPeriod, 2), array('class' => 'btn btn-warning')); ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
</div>
<script>
	$("#DataMinistryId").change(function() {
		this.form.submit();
	});
</script>