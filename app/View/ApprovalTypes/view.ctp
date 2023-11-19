<div class="approvalTypes view">
<h2><?php echo __('Approval Type'); ?></h2>
	<dl>
		<dt><?php echo __('Id'); ?></dt>
		<dd>
			<?php echo h($approvalType['ApprovalType']['id']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Name'); ?></dt>
		<dd>
			<?php echo h($approvalType['ApprovalType']['name']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Created'); ?></dt>
		<dd>
			<?php echo h($approvalType['ApprovalType']['created']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Modified'); ?></dt>
		<dd>
			<?php echo h($approvalType['ApprovalType']['modified']); ?>
			&nbsp;
		</dd>
	</dl>
</div>
<div class="actions">
	<h3><?php echo __('Actions'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__('Edit Approval Type'), array('action' => 'edit', $approvalType['ApprovalType']['id'])); ?> </li>
		<li><?php echo $this->Form->postLink(__('Delete Approval Type'), array('action' => 'delete', $approvalType['ApprovalType']['id']), array('confirm' => __('Are you sure you want to delete # %s?', $approvalType['ApprovalType']['id']))); ?> </li>
		<li><?php echo $this->Html->link(__('List Approval Types'), array('action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Approval Type'), array('action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Approvals'), array('controller' => 'approvals', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Approval'), array('controller' => 'approvals', 'action' => 'add')); ?> </li>
	</ul>
</div>
<div class="related">
	<h3><?php echo __('Related Approvals'); ?></h3>
	<?php if (!empty($approvalType['Approval'])): ?>
	<table cellpadding = "0" cellspacing = "0">
	<tr>
		<th><?php echo __('Id'); ?></th>
		<th><?php echo __('Approval Type Id'); ?></th>
		<th><?php echo __('Person Id'); ?></th>
		<th><?php echo __('Ministry Id'); ?></th>
		<th><?php echo __('Level'); ?></th>
		<th><?php echo __('Status'); ?></th>
		<th><?php echo __('Active'); ?></th>
		<th><?php echo __('Created'); ?></th>
		<th><?php echo __('Modified'); ?></th>
		<th class="actions"><?php echo __('Actions'); ?></th>
	</tr>
	<?php foreach ($approvalType['Approval'] as $approval): ?>
		<tr>
			<td><?php echo $approval['id']; ?></td>
			<td><?php echo $approval['approval_type_id']; ?></td>
			<td><?php echo $approval['person_id']; ?></td>
			<td><?php echo $approval['ministry_id']; ?></td>
			<td><?php echo $approval['level']; ?></td>
			<td><?php echo $approval['status']; ?></td>
			<td><?php echo $approval['active']; ?></td>
			<td><?php echo $approval['created']; ?></td>
			<td><?php echo $approval['modified']; ?></td>
			<td class="actions">
				<?php echo $this->Html->link(__('View'), array('controller' => 'approvals', 'action' => 'view', $approval['id'])); ?>
				<?php echo $this->Html->link(__('Edit'), array('controller' => 'approvals', 'action' => 'edit', $approval['id'])); ?>
				<?php echo $this->Form->postLink(__('Delete'), array('controller' => 'approvals', 'action' => 'delete', $approval['id']), array('confirm' => __('Are you sure you want to delete # %s?', $approval['id']))); ?>
			</td>
		</tr>
	<?php endforeach; ?>
	</table>
<?php endif; ?>

	<div class="actions">
		<ul>
			<li><?php echo $this->Html->link(__('New Approval'), array('controller' => 'approvals', 'action' => 'add')); ?> </li>
		</ul>
	</div>
</div>
