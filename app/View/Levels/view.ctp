<div class="levels view">
<h2><?php echo __('Level'); ?></h2>
	<dl>
		<dt><?php echo __('Id'); ?></dt>
		<dd>
			<?php echo h($level['Level']['id']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Parent Level'); ?></dt>
		<dd>
			<?php echo $this->Html->link($level['ParentLevel']['name'], array('controller' => 'levels', 'action' => 'view', $level['ParentLevel']['id'])); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Name'); ?></dt>
		<dd>
			<?php echo h($level['Level']['name']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Start'); ?></dt>
		<dd>
			<?php echo h($level['Level']['start']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('End'); ?></dt>
		<dd>
			<?php echo h($level['Level']['end']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Created'); ?></dt>
		<dd>
			<?php echo h($level['Level']['created']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Modified'); ?></dt>
		<dd>
			<?php echo h($level['Level']['modified']); ?>
			&nbsp;
		</dd>
	</dl>
</div>
<div class="actions">
	<h3><?php echo __('Actions'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__('Edit Level'), array('action' => 'edit', $level['Level']['id'])); ?> </li>
		<li><?php echo $this->Form->postLink(__('Delete Level'), array('action' => 'delete', $level['Level']['id']), array('confirm' => __('Are you sure you want to delete # %s?', $level['Level']['id']))); ?> </li>
		<li><?php echo $this->Html->link(__('List Levels'), array('action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Level'), array('action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Levels'), array('controller' => 'levels', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Parent Level'), array('controller' => 'levels', 'action' => 'add')); ?> </li>
	</ul>
</div>
<div class="related">
	<h3><?php echo __('Related Levels'); ?></h3>
	<?php if (!empty($level['ChildLevel'])): ?>
	<table cellpadding = "0" cellspacing = "0">
	<tr>
		<th><?php echo __('Id'); ?></th>
		<th><?php echo __('Parent Id'); ?></th>
		<th><?php echo __('Name'); ?></th>
		<th><?php echo __('Start'); ?></th>
		<th><?php echo __('End'); ?></th>
		<th><?php echo __('Created'); ?></th>
		<th><?php echo __('Modified'); ?></th>
		<th class="actions"><?php echo __('Actions'); ?></th>
	</tr>
	<?php foreach ($level['ChildLevel'] as $childLevel): ?>
		<tr>
			<td><?php echo $childLevel['id']; ?></td>
			<td><?php echo $childLevel['parent_id']; ?></td>
			<td><?php echo $childLevel['name']; ?></td>
			<td><?php echo $childLevel['start']; ?></td>
			<td><?php echo $childLevel['end']; ?></td>
			<td><?php echo $childLevel['created']; ?></td>
			<td><?php echo $childLevel['modified']; ?></td>
			<td class="actions">
				<?php echo $this->Html->link(__('View'), array('controller' => 'levels', 'action' => 'view', $childLevel['id'])); ?>
				<?php echo $this->Html->link(__('Edit'), array('controller' => 'levels', 'action' => 'edit', $childLevel['id'])); ?>
				<?php echo $this->Form->postLink(__('Delete'), array('controller' => 'levels', 'action' => 'delete', $childLevel['id']), array('confirm' => __('Are you sure you want to delete # %s?', $childLevel['id']))); ?>
			</td>
		</tr>
	<?php endforeach; ?>
	</table>
<?php endif; ?>

	<div class="actions">
		<ul>
			<li><?php echo $this->Html->link(__('New Child Level'), array('controller' => 'levels', 'action' => 'add')); ?> </li>
		</ul>
	</div>
</div>
