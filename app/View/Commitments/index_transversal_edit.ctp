<div style="text-align: center;">
	<?php echo $this->Form->create('Data', array('role' => 'form')); ?>
	<?php echo $this->Form->input('ministry_id', array('class' => 'form-control', 'label' => false, 'empty' => __('Seleccione un Sector ...'), 'label' => false, 'default' => $ministryId, 'before' => __('Sector:'))); ?>
	<?php echo $this->Form->end(); ?>
</div><br>
<div class="row">
	<div class="col-xl-2 col-lg-5">
		<h3><?php echo __('Acciones'); ?></h3>
	</div>
	<div class="col-xl-10 col-lg-7">
		<?php if(!empty($ministryId)): ?>
			<h3><?php echo __('Compromisos Sectoriales'); ?></h3><br>
			<table class="table table-bordered" cellpadding="0" cellspacing="0">
				<thead>
					<tr>
						<th><?php echo __('Tipo'); ?></th>
						<th><?php echo __('Nombre'); ?></th>
						<th><?php echo __('Orden'); ?></th>
						<th class="actions"><?php echo __('Actions'); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($commitments as $commitment) : ?>
						<tr>
							<td>
								<?php echo $this->Html->link($commitment['Category']['name'], array('controller' => 'categories', 'action' => 'view', $commitment['Category']['id'])); ?>
							</td>
							<td><?php echo h($commitment['Commitment']['name']); ?>&nbsp;</td>
							<td><?php echo h($commitment['Commitment']['order']); ?>&nbsp;</td>
							<td class="actions" nowrap>
								<?php echo $this->Html->link(__('Periodos'), array('controller' => 'answers', 'action' => 'add_transversal', $commitment['Commitment']['id'], $ministryId), array('class' => 'btn btn-info')); ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		<?php endif; ?>
	</div>
</div>
<script>
	$("#DataMinistryId").change(function() {
		this.form.submit();
	});
</script>