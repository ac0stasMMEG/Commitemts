<div class="categoryQuestions view">
<h2><?php echo __('Ver Información Dimensión'); ?></h2>
	<dl>
		<dt><?php echo __('Sub tipo Compromiso'); ?></dt>
		<dd>
			<?php echo $this->Html->link($categoryQuestion['Category']['name'], array('controller' => 'categories', 'action' => 'view', $categoryQuestion['Category']['id'])); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Dimensión'); ?></dt>
		<dd>
			<?php echo $this->Html->link($categoryQuestion['Question']['name'], array('controller' => 'questions', 'action' => 'view', $categoryQuestion['Question']['id'])); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Created'); ?></dt>
		<dd>
			<?php echo h($categoryQuestion['CategoryQuestion']['created']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Modified'); ?></dt>
		<dd>
			<?php echo h($categoryQuestion['CategoryQuestion']['modified']); ?>
			&nbsp;
		</dd>
	</dl>
</div>

