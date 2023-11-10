<h2><?php echo __('Dashboard'); ?></h2>
<div class="actions">
	<h3><?php echo __('Menu');?></h3>
	<?php $groupId = $this->Session->read('Auth.User.group_id');?>
	<ul>
		<?php if($groupId == '1'): ?>
			<li><?php echo $this->Html->link(__('List Category'), array('controller' => 'categories', 'action' => 'index')); ?></li>
			<li><?php echo $this->Html->link(__('List Periods'), array('controller' => 'periods', 'action' => 'index')); ?> </li>
			<li><?php echo $this->Html->link(__('List Users'), array('controller' => 'users', 'action' => 'index')); ?> </li>
			<li><?php echo $this->Html->link(__('List Groups'), array('controller' => 'groups', 'action' => 'index')); ?> </li>
			<li><?php echo $this->Html->link(__('List Commitments'), array('controller' => 'commitments', 'action' => 'add')); ?> </li>
		<?php elseif($groupId == '2'): ?>
			<li><?php echo $this->Html->link(__('Formulacion'), array('controller' => 'commitments', 'action' => 'index_sectoral')); ?></li>
		<?php endif; ?>

		<li><?php echo $this->Html->link(__('Landing Page'), array('controller' => 'users', 'action' => 'home')); ?></li>
		<li><?php echo $this->Html->link(__('Logout'), array('controller' => 'users', 'action' => 'logout')); ?></li>
	</ul>
</div>
