<div class="commitments view">
<h2><?php echo __('Commitment'); ?></h2>
	<dl>
		<dt><?php echo __('Category'); ?></dt>
		<dd>
			<?php echo $this->Html->link($commitment['Category']['name'], array('controller' => 'categories', 'action' => 'view', $commitment['Category']['id'])); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Ministry'); ?></dt>
		<dd>
			<?php echo $this->Html->link($commitment['Ministry']['name'], array('controller' => 'ministries', 'action' => 'view', $commitment['Ministry']['id'])); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Name'); ?></dt>
		<dd>
			<?php echo h($commitment['Commitment']['name']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Order'); ?></dt>
		<dd>
			<?php echo h($commitment['Commitment']['order']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Year'); ?></dt>
		<dd>
			<?php echo h($commitment['Commitment']['year']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Created'); ?></dt>
		<dd>
			<?php echo h($commitment['Commitment']['created']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Modified'); ?></dt>
		<dd>
			<?php echo h($commitment['Commitment']['modified']); ?>
			&nbsp;
		</dd>
	</dl>
</div>

</div>
