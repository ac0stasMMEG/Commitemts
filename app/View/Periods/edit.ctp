<div class="row">
	<div class="col-xl-2 col-lg-5">
		<div class="actions">
			<h3><?php echo __('Actions'); ?></h3>
			<?php echo $this->Html->link(__('List Periods'), array('action' => 'index'), array('class' => 'btn btn-success btn-block')); ?>
			<?php echo $this->Html->link(__('List Categories'), array('controller' => 'categories', 'action' => 'index'), array('class' => 'btn btn-success btn-block')); ?>
			<?php echo $this->Html->link(__('New Category'), array('controller' => 'categories', 'action' => 'add'), array('class' => 'btn btn-success btn-block')); ?>
		</div>
	</div>
	<div class="col-xl-10 col-lg-7">
		<?php echo $this->Form->create('Period'); ?>
			<fieldset>
				<legend><?php echo __('Edit Period'); ?></legend>
			<?php
				echo $this->Form->input('id', array('class' => 'form-control'));
				echo $this->Form->input('start', array('class' => 'form-control'));
				echo $this->Form->input('end', array('class' => 'form-control'));
				echo $this->Form->input('active',array('options' => array(1 => __('Yes'), 0 => __('No')), 'class' => 'form-control'));
			?>
			</fieldset>
		<?php echo $this->Form->end(__('Submit')); ?>
	</div>
</div>
