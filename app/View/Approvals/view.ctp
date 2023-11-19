<div class="approvals view">
<h2><?php echo __('Approval'); ?></h2>
	<dl>
		<dt><?php echo __('Id'); ?></dt>
		<dd>
			<?php echo h($approval['Approval']['id']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Approval Type'); ?></dt>
		<dd>
			<?php echo $this->Html->link($approval['ApprovalType']['name'], array('controller' => 'approval_types', 'action' => 'view', $approval['ApprovalType']['id'])); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Person'); ?></dt>
		<dd>
			<?php echo $this->Html->link($approval['Person']['name'], array('controller' => 'people', 'action' => 'view', $approval['Person']['id'])); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Ministry'); ?></dt>
		<dd>
			<?php echo $this->Html->link($approval['Ministry']['name'], array('controller' => 'ministries', 'action' => 'view', $approval['Ministry']['id'])); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Level'); ?></dt>
		<dd>
			<?php echo h($approval['Approval']['level']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Status'); ?></dt>
		<dd>
			<?php echo h($approval['Approval']['status']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Active'); ?></dt>
		<dd>
			<?php echo h($approval['Approval']['active']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Created'); ?></dt>
		<dd>
			<?php echo h($approval['Approval']['created']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Modified'); ?></dt>
		<dd>
			<?php echo h($approval['Approval']['modified']); ?>
			&nbsp;
		</dd>
	</dl>
</div>
<div class="actions">
	<h3><?php echo __('Actions'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__('Edit Approval'), array('action' => 'edit', $approval['Approval']['id'])); ?> </li>
		<li><?php echo $this->Form->postLink(__('Delete Approval'), array('action' => 'delete', $approval['Approval']['id']), array('confirm' => __('Are you sure you want to delete # %s?', $approval['Approval']['id']))); ?> </li>
		<li><?php echo $this->Html->link(__('List Approvals'), array('action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Approval'), array('action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Approval Types'), array('controller' => 'approval_types', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Approval Type'), array('controller' => 'approval_types', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List People'), array('controller' => 'people', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Person'), array('controller' => 'people', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Ministries'), array('controller' => 'ministries', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Ministry'), array('controller' => 'ministries', 'action' => 'add')); ?> </li>
	</ul>
</div>
