<div class="row">
	<div class="col-xl-2 col-lg-5">
		<div class="actions">
			<h3><?php echo __('Actions'); ?></h3>
			<?php echo $this->Html->link(__('New Question'), array('action' => 'add'),	 array('class' => 'btn btn-success btn-block')); ?>
			<?php echo $this->Html->link(__('List Question Types'), array('controller' => 'question_types', 'action' => 'index'), array('class' => 'btn btn-success btn-block')); ?>
			<?php echo $this->Html->link(__('New Question Type'), array('controller' => 'question_types', 'action' => 'add'), array('class' => 'btn btn-success btn-block')); ?>
			<?php echo $this->Html->link(__('List Form Types'), array('controller' => 'form_types', 'action' => 'index'), array('class' => 'btn btn-success btn-block')); ?>
			<?php echo $this->Html->link(__('New Form Type'), array('controller' => 'form_types', 'action' => 'add'), array('class' => 'btn btn-success btn-block')); ?>
			<?php echo $this->Html->link(__('List Answers'), array('controller' => 'answers', 'action' => 'index'), array('class' => 'btn btn-success btn-block')); ?>
			<?php echo $this->Html->link(__('New Answer'), array('controller' => 'answers', 'action' => 'add'), array('class' => 'btn btn-success btn-block')); ?>
		</div>
	</div>
	<div class="col-xl-10 col-lg-7">
		<h2><?php echo __('Questions'); ?></h2>
		<table class="table table-bordered" id="dataTable" cellpadding="0" cellspacing="0">
			<thead>
				<tr>
					<th><?php echo $this->Paginator->sort('question_type_id', __('Tipo Pregunta')); ?></th>
					<th><?php echo $this->Paginator->sort('form_type_id', __('Formulario')); ?></th>
					<th><?php echo $this->Paginator->sort('name'); ?></th>
					<th><?php echo $this->Paginator->sort('order'); ?></th>
					<th class="actions"><?php echo __('Actions'); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($questions as $question) : ?>
					<tr>
						<td>
							<?php echo $this->Html->link($question['QuestionType']['name'], array('controller' => 'question_types', 'action' => 'view', $question['QuestionType']['id'])); ?>
						</td>
						<td>
							<?php echo $this->Html->link($question['FormType']['name'], array('controller' => 'form_types', 'action' => 'view', $question['FormType']['id'])); ?>
						</td>
						<td><?php echo h($question['Question']['name']); ?>&nbsp;</td>
						<td><?php echo h($question['Question']['order']); ?>&nbsp;</td>
						<td class="actions" nowrap>
							<?php echo $this->Html->link(__('View'), array('action' => 'view', $question['Question']['id']), array('class' => 'btn btn-info')); ?>
							<?php echo $this->Html->link(__('Edit'), array('action' => 'edit', $question['Question']['id']), array('class' => 'btn btn-info')); ?>
							<?php echo $this->Form->postLink(__('Delete'), array('action' => 'delete', $question['Question']['id']), array('confirm' => __('Are you sure you want to delete # %s?', $question['Question']['id']), 'class' => 'btn btn-info')); ?>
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