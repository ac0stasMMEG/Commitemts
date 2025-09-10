<div class="row">
	<div class="col-xl-10 col-lg-7">
		<h2><?php echo __('Lista Asociaciones'); ?></h2>
		<table class="table table-bordered" id="dataTable" cellpadding="0" cellspacing="0">
			<thead>
				<tr>
					<th><?php echo $this->Paginator->sort('category_id', __('Tipo/Sub-Tipo')); ?></th>
					<th><?php echo $this->Paginator->sort('question_id'); ?></th>
					<th class="actions"><?php echo __('Actions'); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($categoryQuestions as $categoryQuestion) : ?>
					<tr>
						<td>
							<?php echo $this->Html->link($categoryQuestion['Category']['name'], array('controller' => 'categories', 'action' => 'view', $categoryQuestion['Category']['id'])); ?>
						</td>
						<td>
							<?php echo $this->Html->link($categoryQuestion['Question']['name'], array('controller' => 'questions', 'action' => 'view', $categoryQuestion['Question']['id'])); ?>
						</td>
						<td class="actions" nowrap>
							<?php echo $this->Html->link(__('View'), array('action' => 'view', $categoryQuestion['CategoryQuestion']['id']), array('class' => 'btn btn-info')); ?>
							<?php echo $this->Html->link(__('Edit'), array('action' => 'edit', $categoryQuestion['CategoryQuestion']['id']), array('class' => 'btn btn-info')); ?>
							<?php echo $this->Form->postLink(__('Eliminar'), array('action' => 'delete', $categoryQuestion['CategoryQuestion']['id']), array('confirm' => __('Are you sure you want to delete # %s?', $categoryQuestion['CategoryQuestion']['id']), 'class' => 'btn btn-info')); ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		<p>
			<?php
			echo $this->Paginator->counter(array(
				'format' => __('Page {:page} of {:pages}, showing {:current} records out of {:count} total, starting on record {:start}, ending on {:end}')
			));
			?> </p>
		<div class="paging">
			<?php
			echo $this->Paginator->prev('< ' . __('Anterior'), array(), null, array('class' => 'prev disabled'));
			echo $this->Paginator->numbers(array('separator' => ''));
			echo $this->Paginator->next(__('Siguiente') . ' >', array(), null, array('class' => 'next disabled'));
			?>
		</div>
	</div>
</div>