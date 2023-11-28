<div class="row">
	<div class="col-xl-2 col-lg-5">
		<div class="actions">
			<h3><?php echo __('Actions'); ?></h3>
			<?php echo $this->Html->link(__('Asociar Tipo Compromiso/Preguntas'), array('action' => 'add'), array('class' => 'btn btn-success btn-block')); ?>
			<?php echo $this->Html->link(__('List Categories'), array('controller' => 'categories', 'action' => 'index'), array('class' => 'btn btn-success btn-block')); ?>
			<?php echo $this->Html->link(__('New Category'), array('controller' => 'categories', 'action' => 'add'), array('class' => 'btn btn-success btn-block')); ?>
			<?php echo $this->Html->link(__('List Questions'), array('controller' => 'questions', 'action' => 'index'), array('class' => 'btn btn-success btn-block')); ?>
			<?php echo $this->Html->link(__('New Question'), array('controller' => 'questions', 'action' => 'add'), array('class' => 'btn btn-success btn-block')); ?>
		</div>
	</div>
	<div class="col-xl-10 col-lg-7">
		<h2><?php echo __('Asociar Tipo Compromiso/Pregunta'); ?></h2>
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
							<?php echo $this->Form->postLink(__('Delete'), array('action' => 'delete', $categoryQuestion['CategoryQuestion']['id']), array('confirm' => __('Are you sure you want to delete # %s?', $categoryQuestion['CategoryQuestion']['id']), 'class' => 'btn btn-info')); ?>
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
			echo $this->Paginator->prev('< ' . __('previous'), array(), null, array('class' => 'prev disabled'));
			echo $this->Paginator->numbers(array('separator' => ''));
			echo $this->Paginator->next(__('next') . ' >', array(), null, array('class' => 'next disabled'));
			?>
		</div>
	</div>
</div>